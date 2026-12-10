<?php

namespace App\Modules\Measurements\Services;

use App\Modules\Devices\Models\Device;
use App\Modules\Measurements\Events\MeasurementsIngested;
use App\Modules\Measurements\Models\BloodPressureReading;
use App\Modules\Measurements\Models\EcgSession;
use App\Modules\Measurements\Models\Measurement;
use App\Modules\Measurements\Models\SleepSession;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

/**
 * Pipeline chuẩn hóa chung cho MỌI nguồn dữ liệu (nhập tay, CSV, simulator, gateway, cloud hãng).
 *
 * Mỗi mẫu đầu vào là mảng:
 *   metric_type, value?, unit?, measured_at (ISO 8601/Carbon), timezone_offset? (phút), external_id?,
 *   context?, note?, quality_status? (ok|poor|unknown), quality_flags?[], provenance?[]
 *   blood_pressure: systolic, diastolic, pulse?, position?, arm?, method?
 *   sleep: started_at, ended_at, total_minutes?, stages?[]  (không có stages thì KHÔNG bịa phân kỳ)
 *   ecg: duration_seconds?, sample_rate_hz?, lead?, device_summary?, waveform_path?, document_id?
 *
 * Tùy chọn ($options): source_type (bắt buộc: device|manual|platform_import|simulator), device?, entered_by_user_id?,
 *   is_demo?, sync_session_id?, received_at?, provenance? (gộp vào từng mẫu).
 *
 * Kết quả: mỗi mẫu là accepted | duplicate | rejected (kèm mã lỗi). Giá trị thiếu bị từ chối, KHÔNG lưu thành 0.
 * Sau khi commit: phát MeasurementsIngested riêng cho mẫu hiện tại và mẫu backfill.
 */
class MeasurementIngestor
{
    public const SOURCES = ['device', 'manual', 'platform_import', 'simulator'];

    /**
     * @param  array<int, array<string, mixed>>  $samples
     * @param  array<string, mixed>  $options
     */
    public function ingest(int $careProfileId, array $samples, array $options): IngestResult
    {
        $sourceType = $options['source_type'] ?? null;
        if (! in_array($sourceType, self::SOURCES, true)) {
            throw new InvalidArgumentException('source_type không hợp lệ.');
        }
        /** @var Device|null $device */
        $device = $options['device'] ?? null;
        $receivedAt = isset($options['received_at']) ? Carbon::parse($options['received_at'])->utc() : now()->utc();
        $isDemo = (bool) ($options['is_demo'] ?? ($sourceType === 'simulator'));

        $result = new IngestResult;
        $prepared = [];

        foreach (array_values($samples) as $index => $sample) {
            try {
                $row = $this->prepare($careProfileId, (array) $sample, $sourceType, $device, $receivedAt, $isDemo, $options);
                $prepared[$index] = $row;
            } catch (SampleRejected $e) {
                $result->reject($index, $e->errorCode, $e->getMessage());
            }
        }

        if ($prepared) {
            // Loại trùng trong chính lô này và với dữ liệu đã có.
            $seen = [];
            foreach ($prepared as $index => $row) {
                $key = $row['measurement']['dedupe_key'];
                if (isset($seen[$key])) {
                    $result->duplicate($index);
                    unset($prepared[$index]);
                } else {
                    $seen[$key] = true;
                }
            }
            $existing = Measurement::whereIn('dedupe_key', array_keys($seen))->pluck('dedupe_key')->flip();
            foreach ($prepared as $index => $row) {
                if (isset($existing[$row['measurement']['dedupe_key']])) {
                    $result->duplicate($index);
                    unset($prepared[$index]);
                }
            }
        }

        if ($prepared) {
            DB::transaction(function () use ($prepared, $result) {
                foreach ($prepared as $index => $row) {
                    try {
                        // Savepoint riêng để một mẫu trùng (race) không làm hỏng cả lô.
                        $measurement = DB::transaction(function () use ($row) {
                            $measurement = Measurement::create($row['measurement']);
                            if ($row['bp']) {
                                BloodPressureReading::create($row['bp'] + ['measurement_id' => $measurement->id]);
                            }
                            if ($row['sleep']) {
                                SleepSession::create($row['sleep'] + ['measurement_id' => $measurement->id]);
                            }
                            if ($row['ecg']) {
                                EcgSession::create($row['ecg'] + ['measurement_id' => $measurement->id]);
                            }

                            return $measurement;
                        });
                        $result->accept($index, $measurement);
                    } catch (UniqueConstraintViolationException) {
                        $result->duplicate($index);
                    }
                }
            });
        }

        // Phát sự kiện sau commit. Mẫu cũ/đồng bộ bù được đánh dấu để bên nghe KHÔNG tạo cảnh báo hiện tại.
        $current = [];
        $backfill = [];
        foreach ($result->accepted as $measurement) {
            if ($measurement->is_backfill) {
                $backfill[] = (int) $measurement->id;
            } else {
                $current[] = (int) $measurement->id;
            }
        }
        foreach ([[$current, false], [$backfill, true]] as [$ids, $flag]) {
            if ($ids) {
                try {
                    MeasurementsIngested::dispatch($careProfileId, $ids, $flag, $sourceType);
                } catch (Throwable $e) {
                    // Lỗi ở bên nghe (rule/cảnh báo) không được làm mất dữ liệu đã lưu.
                    report($e);
                }
            }
        }

        return $result;
    }

    /**
     * @return array{measurement: array<string, mixed>, bp: ?array, sleep: ?array, ecg: ?array}
     *
     * @throws SampleRejected
     */
    private function prepare(int $profileId, array $sample, string $sourceType, ?Device $device, Carbon $receivedAt, bool $isDemo, array $options): array
    {
        $metric = (string) ($sample['metric_type'] ?? '');
        $config = config("metrics.types.{$metric}");
        if (! $config) {
            throw new SampleRejected('unknown_metric', 'Loại chỉ số không được hỗ trợ.');
        }

        $bp = $sleep = $ecg = null;
        $value = null;
        $originalValue = null;
        $originalUnit = UnitConverter::canonicalUnit($sample['unit'] ?? null);
        $structured = null;
        $range = $config['technical_range'] ?? null;

        // ----- Thời điểm đo -----
        $measuredRaw = $sample['measured_at'] ?? ($metric === 'sleep' ? ($sample['ended_at'] ?? null) : null);
        if ($measuredRaw === null || $measuredRaw === '') {
            throw new SampleRejected('missing_timestamp', 'Thiếu thời điểm đo.');
        }
        try {
            $parsed = Carbon::parse($measuredRaw);
        } catch (Throwable) {
            throw new SampleRejected('invalid_timestamp', 'Thời điểm đo không hợp lệ.');
        }
        $offset = isset($sample['timezone_offset']) && is_numeric($sample['timezone_offset'])
            ? (int) $sample['timezone_offset']
            : (int) ($parsed->utcOffset());
        if ($offset < -720 || $offset > 840) {
            throw new SampleRejected('invalid_timezone_offset', 'Độ lệch múi giờ không hợp lệ.');
        }
        $measuredAt = $parsed->copy()->utc();
        $skew = (int) config('danava.ingestion.max_clock_skew_seconds', 300);
        if ($measuredAt->gt($receivedAt->copy()->addSeconds($skew))) {
            throw new SampleRejected('timestamp_in_future', 'Thời điểm đo ở tương lai.');
        }
        if ($measuredAt->lt($receivedAt->copy()->subYears(5))) {
            throw new SampleRejected('timestamp_too_old', 'Thời điểm đo quá cũ.');
        }

        // ----- Giá trị theo bản chất chỉ số -----
        if ($metric === 'blood_pressure') {
            $sys = $this->number($sample['systolic'] ?? null);
            $dia = $this->number($sample['diastolic'] ?? null);
            if ($sys === null || $dia === null) {
                throw new SampleRejected('missing_value', 'Huyết áp cần đủ cặp tâm thu/tâm trương.');
            }
            if ($originalUnit !== null && $originalUnit !== 'mmHg') {
                throw new SampleRejected('unsupported_unit', 'Huyết áp chỉ nhận đơn vị mmHg.');
            }
            if ($sys < $range['systolic'][0] || $sys > $range['systolic'][1] || $dia < $range['diastolic'][0] || $dia > $range['diastolic'][1] || $dia >= $sys) {
                throw new SampleRejected('out_of_technical_range', 'Giá trị huyết áp nằm ngoài khoảng hợp lệ kỹ thuật.');
            }
            $pulse = $this->number($sample['pulse'] ?? null);
            if ($pulse !== null && ($pulse < 20 || $pulse > 250)) {
                $pulse = null; // nhịp đi kèm vô lý: bỏ, không bịa
            }
            $bp = [
                'systolic' => (int) round($sys), 'diastolic' => (int) round($dia), 'pulse' => $pulse !== null ? (int) round($pulse) : null,
                'position' => $this->text($sample['position'] ?? null, 20), 'arm' => $this->text($sample['arm'] ?? null, 10),
                'method' => $this->text($sample['method'] ?? null, 40),
            ];
            $structured = ['systolic' => $bp['systolic'], 'diastolic' => $bp['diastolic'], 'pulse' => $bp['pulse']];
            $originalUnit = 'mmHg';
        } elseif ($metric === 'sleep') {
            try {
                $start = isset($sample['started_at']) ? Carbon::parse($sample['started_at'])->utc() : null;
                $end = isset($sample['ended_at']) ? Carbon::parse($sample['ended_at'])->utc() : $measuredAt;
            } catch (Throwable) {
                throw new SampleRejected('invalid_timestamp', 'Thời gian phiên ngủ không hợp lệ.');
            }
            $total = $this->number($sample['total_minutes'] ?? $sample['value'] ?? null);
            if ($total !== null && isset($sample['value']) && ! isset($sample['total_minutes'])) {
                try {
                    [$total] = UnitConverter::normalize('sleep', $total, $originalUnit);
                } catch (InvalidArgumentException) {
                    throw new SampleRejected('unsupported_unit', 'Đơn vị không được hỗ trợ cho giấc ngủ.');
                }
            }
            if ($total === null && $start) {
                $total = $start->diffInMinutes($end);
            }
            if ($total === null) {
                throw new SampleRejected('missing_value', 'Thiếu thời lượng giấc ngủ.');
            }
            $start ??= $end->copy()->subMinutes((int) round($total));
            if ($start->gte($end) || $total < $range[0] || $total > $range[1] || $total > $start->diffInMinutes($end) + 1) {
                throw new SampleRejected('out_of_technical_range', 'Thời lượng giấc ngủ không hợp lệ.');
            }
            $stages = isset($sample['stages']) && is_array($sample['stages']) && $sample['stages'] ? $sample['stages'] : null;
            $sleep = [
                'started_at' => $start, 'ended_at' => $end, 'total_minutes' => (int) round($total),
                'has_stages' => $stages !== null, 'stages' => $stages,
            ];
            $value = (float) round($total);
            $originalValue = $value;
            $originalUnit = 'phút';
            $measuredAt = $end;
        } elseif ($metric === 'ecg') {
            $duration = $this->number($sample['duration_seconds'] ?? null);
            $ecg = [
                'duration_seconds' => $duration !== null ? (int) $duration : null,
                'sample_rate_hz' => ($rate = $this->number($sample['sample_rate_hz'] ?? null)) !== null ? (int) $rate : null,
                'lead' => $this->text($sample['lead'] ?? null, 20),
                'waveform_path' => $this->text($sample['waveform_path'] ?? null, 255),
                'document_id' => isset($sample['document_id']) ? (int) $sample['document_id'] : null,
                'device_summary' => $this->text($sample['device_summary'] ?? null, 255), // nguyên văn từ thiết bị
                'note' => $this->text($sample['note'] ?? null, 2000),
            ];
            $structured = ['duration_seconds' => $ecg['duration_seconds'], 'sample_rate_hz' => $ecg['sample_rate_hz']];
        } else {
            $raw = $this->number($sample['value'] ?? null);
            if ($raw === null) {
                // Không có giá trị là "thiếu", tuyệt đối không lưu thành 0.
                throw new SampleRejected('missing_value', 'Thiếu giá trị đo.');
            }
            try {
                [$value, ] = UnitConverter::normalize($metric, $raw, $originalUnit);
            } catch (InvalidArgumentException $e) {
                throw new SampleRejected('unsupported_unit', $e->getMessage());
            }
            $originalValue = $raw;
            $originalUnit ??= $config['unit'];
            if ($range && ($value < $range[0] || $value > $range[1])) {
                throw new SampleRejected('out_of_technical_range', 'Giá trị nằm ngoài khoảng hợp lệ kỹ thuật.');
            }
        }

        // ----- Chất lượng -----
        $quality = in_array($sample['quality_status'] ?? 'ok', ['ok', 'poor', 'unknown'], true) ? ($sample['quality_status'] ?? 'ok') : 'unknown';
        $flags = array_values(array_filter(array_map(fn ($f) => $this->text($f, 40), (array) ($sample['quality_flags'] ?? []))));
        if ($flags && $quality === 'ok' && array_intersect($flags, ['motion', 'low_perfusion', 'poor_contact', 'incomplete'])) {
            $quality = 'poor';
        }

        $backfillAfter = (int) config('danava.ingestion.backfill_after_minutes', 30);
        $isBackfill = (bool) ($sample['is_backfill'] ?? false) || $measuredAt->lt($receivedAt->copy()->subMinutes($backfillAfter));

        $externalId = $this->text($sample['external_id'] ?? null, 120);
        $context = $this->text($sample['context'] ?? null, 40);
        if ($context !== null && ! isset(config('metrics.contexts')[$context])) {
            $context = null;
        }

        $provenance = array_filter(array_merge(
            (array) ($options['provenance'] ?? []),
            (array) ($sample['provenance'] ?? []),
            $device ? ['device_model' => $device->deviceModel?->key, 'firmware' => $device->firmware_version, 'transport' => $device->transport] : [],
        ), fn ($v) => $v !== null && $v !== '');

        $sourceKey = $device ? 'device:'.$device->id : $sourceType;
        $signature = $externalId !== null
            ? 'ext:'.$externalId
            : $measuredAt->format('Y-m-d\TH:i:s').'|'.json_encode($structured ?? $value);

        return [
            'measurement' => [
                'care_profile_id' => $profileId,
                'metric_type' => $metric,
                'value' => $value,
                'structured_value' => $structured,
                'original_value' => $originalValue,
                'original_unit' => $originalUnit,
                'normalized_unit' => $config['unit'],
                'measured_at' => $measuredAt,
                'received_at' => $receivedAt,
                'timezone_offset' => $offset,
                'source_type' => $sourceType,
                'source_device_id' => $device?->id,
                'external_measurement_id' => $externalId,
                'context' => $context,
                'note' => $metric === 'ecg' ? null : $this->text($sample['note'] ?? null, 500),
                'quality_status' => $quality,
                'quality_flags' => $flags ?: null,
                'provenance' => $provenance ?: null,
                'is_backfill' => $isBackfill,
                'is_demo' => $isDemo,
                'entered_by_user_id' => $options['entered_by_user_id'] ?? null,
                'sync_session_id' => $options['sync_session_id'] ?? null,
                'dedupe_key' => hash('sha256', implode('|', [$profileId, $metric, $sourceKey, $signature])),
            ],
            'bp' => $bp,
            'sleep' => $sleep,
            'ecg' => $ecg,
        ];
    }

    private function number(mixed $value): ?float
    {
        if ($value === null || $value === '' || is_bool($value) || is_array($value)) {
            return null;
        }
        if (is_string($value)) {
            $value = str_replace(',', '.', trim($value));
        }

        return is_numeric($value) && is_finite((float) $value) ? (float) $value : null;
    }

    private function text(mixed $value, int $max): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }
        $value = trim(strip_tags((string) $value));

        return $value === '' ? null : mb_substr($value, 0, $max);
    }
}
