<?php

namespace App\Modules\Assistant\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Tóm tắt dữ liệu sức khỏe theo ngày/tuần bằng phép tính xác định (không dùng AI).
 * Chỉ dựa trên phép đo có thật: chỉ số không có dữ liệu được liệt kê ở `missing`, không bịa số,
 * không đánh giá y khoa. Thống kê đúng bản chất: bước chân lấy giá trị tích lũy cuối ngày,
 * huyết áp giữ nguyên cặp, giấc ngủ theo phiên. Mẫu chất lượng kém bị loại khỏi thống kê và được đếm riêng.
 *
 * NGƯỜI GỌI phải kiểm scope `metrics.view` trước.
 */
class HealthDigest
{
    private const SOURCE_LABELS = [
        'device' => 'thiết bị', 'manual' => 'nhập tay', 'platform_import' => 'nhập từ nền tảng', 'simulator' => 'mô phỏng',
    ];

    /**
     * @return array{days:int, from:Carbon, to:Carbon, metrics:array<string,array<string,mixed>>, missing:array<int,string>, has_demo:bool, poor_count:int}
     */
    public function build(int $profileId, int $days = 7, ?string $timezone = null): array
    {
        $timezone ??= config('danava.display_timezone');
        $to = now();
        $from = now($timezone)->subDays($days - 1)->startOfDay()->utc();
        $types = config('metrics.types');

        $rows = DB::table('measurements as m')
            ->leftJoin('blood_pressure_readings as bp', 'bp.measurement_id', '=', 'm.id')
            ->leftJoin('sleep_sessions as sl', 'sl.measurement_id', '=', 'm.id')
            ->where('m.care_profile_id', $profileId)
            ->whereNull('m.voided_at')
            ->whereBetween('m.measured_at', [$from, $to])
            ->orderBy('m.measured_at')
            ->get(['m.metric_type', 'm.value', 'm.normalized_unit', 'm.original_unit', 'm.measured_at', 'm.source_type', 'm.quality_status', 'm.is_demo', 'm.timezone_offset',
                'bp.systolic', 'bp.diastolic', 'sl.total_minutes']);

        $metrics = [];
        $poor = 0;
        $hasDemo = false;

        foreach ($rows->groupBy('metric_type') as $type => $group) {
            $definition = $types[$type] ?? null;
            if (! $definition) {
                continue;
            }
            $poor += $group->where('quality_status', 'poor')->count();
            $valid = $group->where('quality_status', '!=', 'poor')->values();
            if ($valid->isEmpty()) {
                continue;
            }
            $hasDemo = $hasDemo || $valid->contains(fn ($r) => (bool) $r->is_demo || $r->source_type === 'simulator');
            $latest = $valid->last();
            $unit = $definition['unit'];
            $decimals = $definition['decimals'] ?? 0;

            $entry = [
                'label' => $definition['short'] ?? $definition['label'],
                'unit' => $unit,
                'count' => $valid->count(),
                'latest_at' => Carbon::parse($latest->measured_at, 'UTC'),
                'latest_source' => self::SOURCE_LABELS[$latest->source_type] ?? 'không rõ nguồn',
                'sources' => $valid->pluck('source_type')->unique()->map(fn ($s) => self::SOURCE_LABELS[$s] ?? $s)->values()->all(),
                'latest_text' => null,
                'range_text' => null,
                'note' => $definition['note'] ?? null,
            ];

            switch ($definition['aggregation']) {
                case 'pair':
                    $pairs = $valid->filter(fn ($r) => $r->systolic !== null && $r->diastolic !== null);
                    if ($pairs->isEmpty()) {
                        continue 2;
                    }
                    $last = $pairs->last();
                    $entry['latest_text'] = "{$last->systolic}/{$last->diastolic} {$unit}";
                    $entry['range_text'] = 'Tâm thu '.$pairs->min('systolic').'–'.$pairs->max('systolic').', tâm trương '.$pairs->min('diastolic').'–'.$pairs->max('diastolic')." {$unit}";
                    break;

                case 'session':
                    $sessions = $valid->filter(fn ($r) => $r->total_minutes !== null);
                    if ($sessions->isEmpty()) {
                        if ($type !== 'ecg') {
                            continue 2;
                        }
                        $entry['latest_text'] = $valid->count().' phiên đo';
                        break;
                    }
                    $entry['latest_text'] = $this->duration((int) $sessions->last()->total_minutes);
                    $entry['range_text'] = 'Trung bình '.$this->duration((int) round($sessions->avg('total_minutes'))).' mỗi phiên ('.$sessions->count().' phiên)';
                    break;

                case 'cumulative':
                    // Giá trị tích lũy: tổng ngày = giá trị lớn nhất trong ngày (theo giờ địa phương), không cộng dồn các mẫu.
                    $daily = $valid->filter(fn ($r) => $r->value !== null)
                        ->groupBy(fn ($r) => Carbon::parse($r->measured_at, 'UTC')->setTimezone($timezone)->toDateString())
                        ->map(fn ($day) => (float) $day->max('value'));
                    if ($daily->isEmpty()) {
                        continue 2;
                    }
                    $entry['latest_text'] = fmt_number($daily->last(), 0)." {$unit} (ngày gần nhất có dữ liệu)";
                    $entry['range_text'] = 'Trung bình '.fmt_number($daily->avg(), 0)." {$unit}/ngày trên ".$daily->count().' ngày có dữ liệu';
                    break;

                default:
                    $values = $valid->filter(fn ($r) => $r->value !== null);
                    if ($values->isEmpty()) {
                        continue 2;
                    }
                    $entry['latest_text'] = fmt_number($values->last()->value, $decimals)." {$unit}";
                    $entry['range_text'] = 'Thấp nhất '.fmt_number($values->min('value'), $decimals).', cao nhất '.fmt_number($values->max('value'), $decimals)
                        .', trung bình '.fmt_number($values->avg('value'), max(1, $decimals))." {$unit}";
            }

            $metrics[$type] = $entry;
        }

        $missing = [];
        foreach (config('metrics.dashboard') as $type) {
            if (! isset($metrics[$type])) {
                $missing[] = $types[$type]['short'] ?? $types[$type]['label'];
            }
        }

        return ['days' => $days, 'from' => $from, 'to' => $to, 'metrics' => $metrics, 'missing' => $missing, 'has_demo' => $hasDemo, 'poor_count' => $poor];
    }

    /** Văn bản tối thiểu để đưa vào ngữ cảnh AI (kèm đơn vị, nguồn, thời điểm). */
    public function asContextText(array $digest, string $timezone): string
    {
        if (! $digest['metrics']) {
            return 'Không có phép đo hợp lệ nào trong '.$digest['days'].' ngày gần đây.';
        }
        $lines = [];
        foreach ($digest['metrics'] as $entry) {
            $at = $entry['latest_at']->copy()->setTimezone($timezone)->format('H:i d/m/Y');
            $lines[] = "- {$entry['label']}: mới nhất {$entry['latest_text']} lúc {$at} (nguồn: {$entry['latest_source']}); {$entry['count']} lần đo trong {$digest['days']} ngày"
                .($entry['range_text'] ? "; {$entry['range_text']}" : '').'.';
        }
        if ($digest['missing']) {
            $lines[] = '- Không có dữ liệu: '.implode(', ', $digest['missing']).'.';
        }
        if ($digest['has_demo']) {
            $lines[] = '- Lưu ý: có dữ liệu MÔ PHỎNG (demo), không phải số đo thật.';
        }

        return implode("\n", $lines);
    }

    /**
     * Gợi ý câu hỏi chuẩn bị cho buổi khám, sinh từ dữ kiện có thật (không nhận định y khoa).
     *
     * @return array<int, string>
     */
    public function doctorQuestions(array $digest): array
    {
        $questions = [];
        foreach ($digest['metrics'] as $entry) {
            if ($entry['range_text'] && $entry['count'] >= 2) {
                $questions[] = "{$entry['label']} trong {$digest['days']} ngày qua: {$entry['range_text']}. Khoảng nào là phù hợp với tôi?";
            }
        }
        foreach ($digest['missing'] as $label) {
            $questions[] = "Tôi chưa có dữ liệu {$label} gần đây. Tôi có cần theo dõi chỉ số này không, và bao lâu một lần?";
        }
        $questions[] = 'Thuốc tôi đang dùng có cần điều chỉnh giờ uống hay lưu ý gì không?';
        $questions[] = 'Khi nào tôi nên tái khám, và dấu hiệu nào cần liên hệ sớm hơn?';

        return $questions;
    }

    private function duration(int $minutes): string
    {
        return intdiv($minutes, 60).' giờ '.str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT).' phút';
    }
}
