<?php

namespace App\Modules\Measurements\Services;

use App\Modules\Measurements\Models\Measurement;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Đọc dữ liệu đo: giá trị mới nhất + độ mới, chuỗi cho biểu đồ (giữ khoảng trống), thống kê đúng bản chất.
 *
 * QUYỀN: lớp này KHÔNG kiểm quyền. Bên gọi phải kiểm `metrics.view` qua care_access() trước.
 *
 * Quy tắc nhiều nguồn (minh bạch, hiển thị cho người dùng): khi nhiều nguồn có cùng chỉ số trong cùng
 * một khung thời gian, biểu đồ/thống kê dùng nguồn ưu tiên theo config metrics.source_precedence
 * (Thiết bị > Nền tảng > Nhập tay > Mô phỏng). Mọi mẫu vẫn được giữ nguyên trong Lịch sử kèm nguồn.
 */
class MeasurementQuery
{
    public const FRESH = 'fresh';

    public const STALE = 'stale';

    public const NO_DATA = 'no_data';

    public const POOR = 'poor_quality';

    /** Khung gộp nguồn (giây) cho chỉ số tức thời. */
    private const SOURCE_BUCKET_SECONDS = 300;

    public static function tz(?string $timezone = null): string
    {
        return $timezone ?: config('danava.display_timezone');
    }

    // ------------------------------------------------------------------
    // Định dạng
    // ------------------------------------------------------------------

    public static function formatValue(string $metric, ?float $value, ?array $structured = null): string
    {
        if ($metric === 'blood_pressure') {
            return isset($structured['systolic'], $structured['diastolic'])
                ? ((int) $structured['systolic']).'/'.((int) $structured['diastolic'])
                : '—';
        }
        if ($metric === 'ecg') {
            return isset($structured['duration_seconds']) ? ((int) $structured['duration_seconds']).' giây' : 'Phiên đo';
        }
        if ($value === null) {
            return '—';
        }
        if ($metric === 'sleep') {
            return self::formatMinutes((int) round($value));
        }

        return fmt_number($value, (int) config("metrics.types.{$metric}.decimals", 1));
    }

    public static function formatMinutes(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return $h > 0 ? "{$h} giờ".($m > 0 ? " {$m} phút" : '') : "{$m} phút";
    }

    public static function freshnessLabel(string $state): string
    {
        return [
            self::FRESH => 'Dữ liệu mới',
            self::STALE => 'Dữ liệu cũ',
            self::NO_DATA => 'Không đủ dữ liệu',
            self::POOR => 'Chất lượng chưa đạt',
        ][$state] ?? $state;
    }

    // ------------------------------------------------------------------
    // Giá trị mới nhất
    // ------------------------------------------------------------------

    /**
     * @return array{measurement: ?Measurement, freshness: string, age_minutes: ?int}
     */
    public function latest(int $profileId, string $metric, ?CarbonInterface $now = null): array
    {
        $measurement = Measurement::valid()
            ->where('care_profile_id', $profileId)
            ->where('metric_type', $metric)
            ->orderByDesc('measured_at')->orderByDesc('id')
            ->first();

        return $this->describeLatest($measurement, $metric, $now);
    }

    private function describeLatest(?Measurement $measurement, string $metric, ?CarbonInterface $now = null): array
    {
        if (! $measurement) {
            return ['measurement' => null, 'freshness' => self::NO_DATA, 'age_minutes' => null];
        }
        $now ??= now();
        $age = (int) $measurement->measured_at->diffInMinutes($now);
        $staleAfter = config("metrics.types.{$metric}.stale_after_hours");

        $freshness = match (true) {
            $measurement->quality_status === 'poor' => self::POOR,
            $staleAfter !== null && $age > $staleAfter * 60 => self::STALE,
            default => self::FRESH,
        };

        return ['measurement' => $measurement, 'freshness' => $freshness, 'age_minutes' => $age];
    }

    /**
     * Thẻ chỉ số cho trang tổng quan / danh sách chỉ số.
     *
     * @param  array<int, string>|null  $metrics  mặc định config metrics.dashboard
     * @return array<int, array{metric:string,label:string,short:string,unit:?string,icon:string,value:string,has_value:bool,
     *   measured_at:?Carbon,source_type:?string,is_demo:bool,freshness:string,freshness_label:string,age_minutes:?int,
     *   sparkline:array<int, ?float>,note:?string,uuid:?string}>
     */
    public function dashboardCards(int $profileId, ?array $metrics = null, ?string $timezone = null): array
    {
        $metrics ??= config('metrics.dashboard');
        $cards = [];
        foreach ($metrics as $metric) {
            $config = config("metrics.types.{$metric}");
            if (! $config) {
                continue;
            }
            $latest = $this->latest($profileId, $metric);
            $m = $latest['measurement'];
            $cards[] = [
                'metric' => $metric,
                'label' => $config['label'],
                'short' => $config['short'] ?? $config['label'],
                'unit' => $m?->unitLabel() ?? (in_array($metric, ['sleep', 'ecg'], true) ? null : $config['unit']),
                'icon' => $config['icon'],
                'value' => $m ? $m->displayValue() : '—',
                'has_value' => $m !== null,
                'measured_at' => $m?->measured_at,
                'source_type' => $m?->source_type,
                'is_demo' => (bool) $m?->is_demo,
                'freshness' => $latest['freshness'],
                'freshness_label' => self::freshnessLabel($latest['freshness']),
                'age_minutes' => $latest['age_minutes'],
                'sparkline' => $this->sparkline($profileId, $metric, $timezone),
                'note' => $config['note'] ?? null,
                'uuid' => $m?->uuid,
            ];
        }

        return $cards;
    }

    /**
     * Điểm sparkline: chỉ số tức thời = 24 khung giờ gần nhất (trung bình theo giờ); tích lũy/giấc ngủ = 7 ngày gần nhất.
     * Khung không có dữ liệu là null (không nội suy).
     *
     * @return array<int, ?float>
     */
    public function sparkline(int $profileId, string $metric, ?string $timezone = null): array
    {
        $aggregation = config("metrics.types.{$metric}.aggregation");
        $tz = self::tz($timezone);

        if (in_array($aggregation, ['cumulative', 'session'], true)) {
            $to = now($tz)->endOfDay();
            $from = now($tz)->subDays(6)->startOfDay();

            return array_map(fn ($d) => $d['value'], $this->daily($profileId, $metric, $from, $to, $tz));
        }

        $to = now();
        $from = now()->subHours(24);
        $rows = $this->preferred($this->rows($profileId, $metric, $from, $to), $metric);
        $buckets = array_fill(0, 24, []);
        foreach ($rows as $row) {
            if ($row->quality_status === 'poor') {
                continue;
            }
            $index = min(23, (int) floor($from->diffInMinutes($row->measured_at) / 60));
            $v = $metric === 'blood_pressure' ? ($row->structured_value['systolic'] ?? null) : $row->value;
            if ($v !== null) {
                $buckets[$index][] = (float) $v;
            }
        }

        return array_map(fn ($b) => $b ? round(array_sum($b) / count($b), 1) : null, $buckets);
    }

    // ------------------------------------------------------------------
    // Chuỗi dữ liệu
    // ------------------------------------------------------------------

    /** @return Collection<int, Measurement> các mẫu còn hiệu lực trong khoảng, tăng dần theo thời gian */
    public function rows(int $profileId, string $metric, CarbonInterface $from, CarbonInterface $to): Collection
    {
        return Measurement::valid()
            ->where('care_profile_id', $profileId)
            ->where('metric_type', $metric)
            ->whereBetween('measured_at', [$from->copy()->utc(), $to->copy()->utc()])
            ->orderBy('measured_at')->orderBy('id')
            ->limit(20000)
            ->get();
    }

    /**
     * Áp quy tắc ưu tiên nguồn: trong mỗi khung 5 phút (hoặc mỗi ngày với chỉ số tích lũy do daily() xử lý),
     * chỉ giữ mẫu của nguồn ưu tiên cao nhất.
     *
     * @param  Collection<int, Measurement>  $rows
     * @return Collection<int, Measurement>
     */
    public function preferred(Collection $rows, string $metric): Collection
    {
        $order = array_flip(config('metrics.source_precedence'));
        $best = [];
        foreach ($rows as $row) {
            $bucket = intdiv($row->measured_at->getTimestamp(), self::SOURCE_BUCKET_SECONDS);
            $rank = $order[$row->source_type] ?? 99;
            if (! isset($best[$bucket]) || $rank < $best[$bucket]) {
                $best[$bucket] = $rank;
            }
        }

        return $rows->filter(function ($row) use ($best, $order) {
            $bucket = intdiv($row->measured_at->getTimestamp(), self::SOURCE_BUCKET_SECONDS);

            return ($order[$row->source_type] ?? 99) === $best[$bucket];
        })->values();
    }

    /**
     * Điểm cho biểu đồ theo thời gian (khoảng ngắn: từng mẫu).
     *
     * @return array<int, array{t:int, v:?float, v2:?float, poor:bool, source:string, label:string}>
     */
    public function timePoints(int $profileId, string $metric, CarbonInterface $from, CarbonInterface $to, ?string $timezone = null): array
    {
        $tz = self::tz($timezone);
        $points = [];
        foreach ($this->preferred($this->rows($profileId, $metric, $from, $to), $metric) as $row) {
            $isBp = $metric === 'blood_pressure';
            $points[] = [
                't' => $row->measured_at->getTimestamp(),
                'v' => $isBp ? (isset($row->structured_value['systolic']) ? (float) $row->structured_value['systolic'] : null) : $row->value,
                'v2' => $isBp && isset($row->structured_value['diastolic']) ? (float) $row->structured_value['diastolic'] : null,
                'poor' => $row->quality_status === 'poor',
                'source' => $row->source_type,
                'label' => $row->measured_at->copy()->setTimezone($tz)->format('H:i d/m').' · '.$row->displayValue(),
            ];
        }

        return $points;
    }

    /**
     * Giá trị theo từng ngày (theo múi giờ hiển thị). Ngày không có dữ liệu hợp lệ => value null.
     *  - instant: trung bình (kèm min/max, count) của mẫu chất lượng đạt
     *  - pair   : trung bình tâm thu (value) / tâm trương (value2)
     *  - cumulative (bước chân): giá trị tích lũy CUỐI ngày của nguồn ưu tiên — không cộng dồn, không lấy trung bình
     *  - session (giấc ngủ): tổng phút các phiên kết thúc trong ngày, theo nguồn ưu tiên
     *
     * @return array<int, array{date:string, t:int, value:?float, value2:?float, min:?float, max:?float, count:int, source:?string}>
     */
    public function daily(int $profileId, string $metric, CarbonInterface $from, CarbonInterface $to, ?string $timezone = null): array
    {
        $tz = self::tz($timezone);
        $aggregation = config("metrics.types.{$metric}.aggregation");
        $order = array_flip(config('metrics.source_precedence'));
        $start = Carbon::parse($from)->setTimezone($tz)->startOfDay();
        $end = Carbon::parse($to)->setTimezone($tz)->endOfDay();

        $byDay = [];
        foreach ($this->rows($profileId, $metric, $start, $end) as $row) {
            if ($row->quality_status === 'poor') {
                continue; // mẫu chất lượng kém không vào thống kê
            }
            $byDay[$row->measured_at->copy()->setTimezone($tz)->toDateString()][] = $row;
        }

        $days = [];
        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $date = $day->toDateString();
            $rows = collect($byDay[$date] ?? []);
            $entry = ['date' => $date, 't' => $day->copy()->addHours(12)->getTimestamp(), 'value' => null, 'value2' => null, 'min' => null, 'max' => null, 'count' => 0, 'source' => null];

            if ($rows->isNotEmpty()) {
                if (in_array($aggregation, ['cumulative', 'session'], true)) {
                    // Chọn MỘT nguồn ưu tiên cho cả ngày để không cộng trùng giữa các nguồn.
                    $source = $rows->pluck('source_type')->unique()->sortBy(fn ($s) => $order[$s] ?? 99)->first();
                    $rows = $rows->where('source_type', $source)->values();
                    $entry['source'] = $source;
                    $entry['count'] = $rows->count();
                    if ($aggregation === 'cumulative') {
                        // Bộ đếm tích lũy trong ngày: tổng ngày = giá trị tích lũy lớn nhất (cuối ngày), không cộng các mẫu với nhau.
                        $entry['value'] = (float) $rows->max('value');
                    } else {
                        $entry['value'] = (float) $rows->sum('value');
                    }
                    $entry['min'] = $entry['max'] = $entry['value'];
                } else {
                    $rows = $this->preferred($rows, $metric);
                    $entry['count'] = $rows->count();
                    if ($aggregation === 'pair') {
                        $sys = $rows->map(fn ($r) => $r->structured_value['systolic'] ?? null)->filter(fn ($v) => $v !== null);
                        $dia = $rows->map(fn ($r) => $r->structured_value['diastolic'] ?? null)->filter(fn ($v) => $v !== null);
                        if ($sys->isNotEmpty()) {
                            $entry['value'] = round($sys->avg(), 0);
                            $entry['value2'] = $dia->isNotEmpty() ? round($dia->avg(), 0) : null;
                            $entry['min'] = (float) $sys->min();
                            $entry['max'] = (float) $sys->max();
                        }
                    } else {
                        $values = $rows->pluck('value')->filter(fn ($v) => $v !== null);
                        if ($values->isNotEmpty()) {
                            $entry['value'] = round($values->avg(), 2);
                            $entry['min'] = (float) $values->min();
                            $entry['max'] = (float) $values->max();
                        }
                    }
                }
            }
            $days[] = $entry;
        }

        return $days;
    }

    // ------------------------------------------------------------------
    // Thống kê
    // ------------------------------------------------------------------

    /**
     * Thống kê trong khoảng thời gian, đúng bản chất chỉ số.
     *
     * @return array{aggregation:string, count:int, poor_count:int, days_with_data:int, days_total:int,
     *   min:?float, max:?float, avg:?float, avg2:?float, min2:?float, max2:?float, total:?float, avg_per_day:?float,
     *   sufficient:bool, sources:array<string,int>}
     */
    public function stats(int $profileId, string $metric, CarbonInterface $from, CarbonInterface $to, ?string $timezone = null): array
    {
        $aggregation = config("metrics.types.{$metric}.aggregation");
        $all = $this->rows($profileId, $metric, $from, $to);
        $poor = $all->where('quality_status', 'poor')->count();
        $daily = $this->daily($profileId, $metric, $from, $to, $timezone);
        $withData = array_values(array_filter($daily, fn ($d) => $d['value'] !== null));

        $stats = [
            'aggregation' => $aggregation, 'count' => $all->count() - $poor, 'poor_count' => $poor,
            'days_with_data' => count($withData), 'days_total' => count($daily),
            'min' => null, 'max' => null, 'avg' => null, 'avg2' => null, 'min2' => null, 'max2' => null,
            'total' => null, 'avg_per_day' => null, 'sufficient' => false,
            'sources' => $all->countBy('source_type')->all(),
        ];

        if (in_array($aggregation, ['cumulative', 'session'], true)) {
            if ($withData) {
                $values = array_column($withData, 'value');
                $stats['total'] = array_sum($values);
                $stats['avg_per_day'] = round($stats['total'] / count($values), 1); // trung bình trên những ngày CÓ dữ liệu
                $stats['min'] = min($values);
                $stats['max'] = max($values);
            }
            $stats['count'] = array_sum(array_column($withData, 'count'));
        } else {
            $ok = $this->preferred($all->where('quality_status', '!=', 'poor')->values(), $metric);
            $stats['count'] = $ok->count();
            if ($aggregation === 'pair') {
                $sys = $ok->map(fn ($r) => $r->structured_value['systolic'] ?? null)->filter(fn ($v) => $v !== null);
                $dia = $ok->map(fn ($r) => $r->structured_value['diastolic'] ?? null)->filter(fn ($v) => $v !== null);
                if ($sys->isNotEmpty()) {
                    $stats['min'] = (float) $sys->min();
                    $stats['max'] = (float) $sys->max();
                    $stats['avg'] = round($sys->avg(), 0);
                }
                if ($dia->isNotEmpty()) {
                    $stats['min2'] = (float) $dia->min();
                    $stats['max2'] = (float) $dia->max();
                    $stats['avg2'] = round($dia->avg(), 0);
                }
            } else {
                $values = $ok->pluck('value')->filter(fn ($v) => $v !== null);
                if ($values->isNotEmpty()) {
                    $stats['min'] = (float) $values->min();
                    $stats['max'] = (float) $values->max();
                    $stats['avg'] = round($values->avg(), 1);
                }
            }
        }

        // "Đủ dữ liệu để nhận xét": có ít nhất 3 mẫu/ngày hợp lệ trong khoảng. Dưới mức đó chỉ liệt kê, không tóm tắt xu hướng.
        $stats['sufficient'] = in_array($aggregation, ['cumulative', 'session'], true)
            ? $stats['days_with_data'] >= min(3, max(1, $stats['days_total']))
            : $stats['count'] >= 3;

        return $stats;
    }

    /**
     * Khoảng thời gian theo lựa chọn: day|week|month|custom.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string} [from, to, range]
     */
    public static function resolveRange(?string $range, ?string $from = null, ?string $to = null, ?string $timezone = null): array
    {
        $tz = self::tz($timezone);
        $now = now($tz);

        if ($range === 'custom' && $from && $to) {
            try {
                $start = Carbon::parse($from, $tz)->startOfDay();
                $end = Carbon::parse($to, $tz)->endOfDay();
                if ($start->lte($end) && $start->diffInDays($end) <= 366) {
                    return [$start, $end->min($now->copy()->endOfDay()), 'custom'];
                }
            } catch (\Throwable) {
                // rơi về mặc định
            }
        }

        return match ($range) {
            'week' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 'week'],
            'month' => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay(), 'month'],
            default => [$now->copy()->subHours(24), $now->copy(), 'day'],
        };
    }
}
