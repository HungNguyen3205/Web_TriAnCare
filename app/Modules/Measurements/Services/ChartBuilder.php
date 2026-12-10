<?php

namespace App\Modules\Measurements\Services;

use Illuminate\Support\Carbon;

/**
 * Tính hình học SVG cho biểu đồ render phía server.
 * Nguyên tắc: không nối đường qua khoảng mất dữ liệu; vùng không có dữ liệu để trống và được đánh dấu.
 */
class ChartBuilder
{
    public const W = 720;

    public const H = 280;

    private const PAD = ['l' => 46, 'r' => 16, 't' => 16, 'b' => 34];

    /**
     * @param  array<int, array{t:int, v:?float, v2?:?float, poor?:bool, label?:string}>  $points  tăng dần theo t
     * @param  int  $from  timestamp bắt đầu trục X
     * @param  int  $to  timestamp kết thúc trục X
     * @param  int  $maxGap  khoảng cách (giây) lớn hơn mức này giữa hai điểm được coi là mất dữ liệu
     * @return array<string, mixed>
     */
    public static function line(array $points, int $from, int $to, int $maxGap, string $timezone, bool $daily = false): array
    {
        $plotW = self::W - self::PAD['l'] - self::PAD['r'];
        $plotH = self::H - self::PAD['t'] - self::PAD['b'];
        $span = max(1, $to - $from);

        $values = [];
        foreach ($points as $p) {
            foreach (['v', 'v2'] as $key) {
                if (($p[$key] ?? null) !== null) {
                    $values[] = (float) $p[$key];
                }
            }
        }

        $x = fn (int $t) => round(self::PAD['l'] + ($t - $from) / $span * $plotW, 1);
        $xTicks = self::xTicks($from, $to, $timezone, $daily, $x);

        if (! $values) {
            return ['empty' => true, 'w' => self::W, 'h' => self::H, 'xTicks' => $xTicks, 'yTicks' => [], 'series' => [], 'dots' => [], 'gaps' => [], 'pad' => self::PAD];
        }

        [$yMin, $yMax, $ticks] = self::scale(min($values), max($values));
        $y = fn (float $v) => round(self::PAD['t'] + (1 - ($v - $yMin) / max(0.0001, $yMax - $yMin)) * $plotH, 1);

        $series = [];
        $dots = [];
        $gaps = [];
        foreach (['v', 'v2'] as $si => $key) {
            $segments = [];
            $current = [];
            $prevT = null;
            foreach ($points as $p) {
                $v = $p[$key] ?? null;
                if ($v === null) {
                    if ($current) {
                        $segments[] = $current;
                        $current = [];
                    }
                    $prevT = null;

                    continue;
                }
                if ($prevT !== null && $p['t'] - $prevT > $maxGap) {
                    if ($current) {
                        $segments[] = $current;
                    }
                    if ($si === 0) {
                        $gaps[] = ['x' => $x($prevT), 'w' => max(0, $x($p['t']) - $x($prevT))];
                    }
                    $current = [];
                }
                $current[] = [$x($p['t']), $y((float) $v)];
                $prevT = $p['t'];
                $dots[] = ['x' => $x($p['t']), 'y' => $y((float) $v), 'series' => $si, 'poor' => (bool) ($p['poor'] ?? false), 'label' => $p['label'] ?? ''];
            }
            if ($current) {
                $segments[] = $current;
            }
            if (! $segments) {
                continue;
            }
            $paths = [];
            $areas = [];
            foreach ($segments as $segment) {
                $d = '';
                foreach ($segment as $i => [$px, $py]) {
                    $d .= ($i === 0 ? 'M' : 'L').$px.' '.$py.' ';
                }
                $paths[] = trim($d);
                if ($si === 0 && count($segment) > 1) {
                    $base = self::PAD['t'] + $plotH;
                    $areas[] = trim($d).' L'.end($segment)[0].' '.$base.' L'.$segment[0][0].' '.$base.' Z';
                }
            }
            $series[] = ['paths' => $paths, 'areas' => $areas, 'index' => $si];
        }

        // Khoảng trống ở đầu/cuối trục cũng là "không có dữ liệu".
        $first = null;
        $last = null;
        foreach ($points as $p) {
            if (($p['v'] ?? null) !== null) {
                $first ??= $p['t'];
                $last = $p['t'];
            }
        }
        if ($first !== null && $first - $from > $maxGap) {
            $gaps[] = ['x' => $x($from), 'w' => $x($first) - $x($from)];
        }
        if ($last !== null && $to - $last > $maxGap) {
            $gaps[] = ['x' => $x($last), 'w' => $x($to) - $x($last)];
        }

        return [
            'empty' => false, 'w' => self::W, 'h' => self::H, 'pad' => self::PAD,
            'xTicks' => $xTicks,
            'yTicks' => array_map(fn ($t) => ['y' => $y($t), 'label' => fmt_number($t, 1)], $ticks),
            'series' => $series, 'dots' => count($dots) > 400 ? [] : $dots, 'gaps' => $gaps,
        ];
    }

    /**
     * Biểu đồ cột theo ngày (bước chân, giấc ngủ). Ngày không có dữ liệu không có cột.
     *
     * @param  array<int, array{date:string, value:?float}>  $days
     * @return array<string, mixed>
     */
    public static function bars(array $days, ?callable $formatter = null): array
    {
        $plotW = self::W - self::PAD['l'] - self::PAD['r'];
        $plotH = self::H - self::PAD['t'] - self::PAD['b'];
        $values = array_values(array_filter(array_column($days, 'value'), fn ($v) => $v !== null));
        $n = max(1, count($days));
        $slot = $plotW / $n;
        $barW = max(3, min(34, $slot * 0.62));
        $labelEvery = (int) ceil($n / 8);

        $xTicks = [];
        foreach ($days as $i => $day) {
            if ($i % $labelEvery === 0) {
                $xTicks[] = ['x' => round(self::PAD['l'] + $slot * ($i + 0.5), 1), 'label' => Carbon::parse($day['date'])->format('d/m')];
            }
        }
        if (! $values) {
            return ['empty' => true, 'w' => self::W, 'h' => self::H, 'pad' => self::PAD, 'xTicks' => $xTicks, 'yTicks' => [], 'bars' => [], 'missing' => []];
        }

        [, $yMax, $ticks] = self::scale(0, max($values), true);
        $bars = [];
        $missing = [];
        foreach ($days as $i => $day) {
            $cx = self::PAD['l'] + $slot * ($i + 0.5);
            if ($day['value'] === null) {
                $missing[] = ['x' => round($cx, 1), 'label' => Carbon::parse($day['date'])->format('d/m').' · không có dữ liệu'];

                continue;
            }
            $h = round($day['value'] / max(0.0001, $yMax) * $plotH, 1);
            $bars[] = [
                'x' => round($cx - $barW / 2, 1), 'y' => round(self::PAD['t'] + $plotH - $h, 1), 'w' => round($barW, 1), 'h' => max(1, $h),
                'label' => Carbon::parse($day['date'])->format('d/m').' · '.($formatter ? $formatter($day['value']) : fmt_number($day['value'], 0)),
            ];
        }

        return [
            'empty' => false, 'w' => self::W, 'h' => self::H, 'pad' => self::PAD, 'xTicks' => $xTicks,
            'yTicks' => array_map(fn ($t) => ['y' => round(self::PAD['t'] + (1 - $t / max(0.0001, $yMax)) * $plotH, 1), 'label' => $formatter ? $formatter($t) : fmt_number($t, 0)], $ticks),
            'bars' => $bars, 'missing' => $missing,
        ];
    }

    /**
     * Sparkline nhỏ: trả về các đoạn path, ngắt tại điểm null.
     *
     * @param  array<int, ?float>  $points
     * @return array{paths: array<int, string>, last: ?array{0: float, 1: float}, w: int, h: int, empty: bool, singles: array<int, array{0: float, 1: float}>}
     */
    public static function sparkline(array $points, int $w = 160, int $h = 44): array
    {
        $values = array_values(array_filter($points, fn ($v) => $v !== null));
        if (! $values) {
            return ['paths' => [], 'last' => null, 'w' => $w, 'h' => $h, 'empty' => true, 'singles' => []];
        }
        $min = min($values);
        $max = max($values);
        $range = max(0.0001, $max - $min);
        $n = max(2, count($points));
        $paths = [];
        $singles = [];
        $segment = [];
        $last = null;
        $flush = function () use (&$segment, &$paths, &$singles) {
            if (count($segment) === 1) {
                $singles[] = $segment[0];
            } elseif ($segment) {
                $d = '';
                foreach ($segment as $i => [$px, $py]) {
                    $d .= ($i === 0 ? 'M' : 'L').$px.' '.$py.' ';
                }
                $paths[] = trim($d);
            }
            $segment = [];
        };
        foreach (array_values($points) as $i => $v) {
            if ($v === null) {
                $flush();

                continue;
            }
            $px = round(3 + $i / ($n - 1) * ($w - 6), 1);
            $py = round(4 + (1 - ($v - $min) / $range) * ($h - 8), 1);
            if ($max === $min) {
                $py = round($h / 2, 1);
            }
            $segment[] = [$px, $py];
            $last = [$px, $py];
        }
        $flush();

        return ['paths' => $paths, 'last' => $last, 'w' => $w, 'h' => $h, 'empty' => false, 'singles' => $singles];
    }

    /** @return array{0: float, 1: float, 2: array<int, float>} */
    private static function scale(float $min, float $max, bool $zeroBased = false): array
    {
        if ($zeroBased) {
            $min = 0;
        }
        if ($max - $min < 0.0001) {
            $min -= 1;
            $max += 1;
        }
        $pad = $zeroBased ? 0 : ($max - $min) * 0.12;
        $lo = $min - $pad;
        $hi = $max + ($max - $min) * 0.12;
        $rough = ($hi - $lo) / 4;
        $mag = 10 ** floor(log10($rough));
        $step = $mag;
        foreach ([1, 2, 2.5, 5, 10] as $m) {
            if ($rough <= $m * $mag) {
                $step = $m * $mag;
                break;
            }
        }
        $lo = floor($lo / $step) * $step;
        $hi = ceil($hi / $step) * $step;
        $ticks = [];
        for ($t = $lo; $t <= $hi + $step / 2; $t += $step) {
            $ticks[] = round($t, 4);
        }

        return [$lo, $hi, $ticks];
    }

    /** @return array<int, array{x: float, label: string}> */
    private static function xTicks(int $from, int $to, string $timezone, bool $daily, callable $x): array
    {
        $ticks = [];
        $span = $to - $from;
        if ($daily || $span > 3 * 86400) {
            $days = (int) ceil($span / 86400);
            $every = max(1, (int) ceil($days / 7));
            $cursor = Carbon::createFromTimestamp($from, $timezone)->startOfDay()->addHours(12);
            $i = 0;
            while ($cursor->getTimestamp() <= $to) {
                if ($cursor->getTimestamp() >= $from && $i % $every === 0) {
                    $ticks[] = ['x' => $x($cursor->getTimestamp()), 'label' => $cursor->format('d/m')];
                }
                $cursor->addDay();
                $i++;
            }
        } else {
            $stepHours = $span <= 26 * 3600 ? 4 : 12;
            $cursor = Carbon::createFromTimestamp($from, $timezone)->startOfHour();
            $cursor->addHours(($stepHours - $cursor->hour % $stepHours) % $stepHours);
            while ($cursor->getTimestamp() <= $to) {
                if ($cursor->getTimestamp() >= $from) {
                    $ticks[] = ['x' => $x($cursor->getTimestamp()), 'label' => $cursor->format($stepHours === 4 ? 'H:i' : 'H\h d/m')];
                }
                $cursor->addHours($stepHours);
            }
        }

        return $ticks;
    }
}
