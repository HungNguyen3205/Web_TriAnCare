<?php

namespace App\Modules\Measurements\Services;

use InvalidArgumentException;

/**
 * Chuyển đổi đơn vị về đơn vị chuẩn hóa của từng chỉ số (config/metrics.php).
 * Giá trị gốc + đơn vị gốc luôn được giữ lại ở original_value/original_unit.
 */
class UnitConverter
{
    public const MGDL_PER_MMOL = 18.0182; // glucose

    /** Bí danh đơn vị người dùng/thiết bị hay gửi. */
    private const ALIASES = [
        'mg/dl' => 'mg/dL', 'mmol/l' => 'mmol/L', 'c' => '°C', '°c' => '°C', 'celsius' => '°C',
        'f' => '°F', '°f' => '°F', 'fahrenheit' => '°F', 'lbs' => 'lb', 'kgs' => 'kg',
        'percent' => '%', 'mmhg' => 'mmHg', 'min' => 'phút', 'minutes' => 'phút', 'steps' => 'bước',
        'brpm' => 'lần/phút', 'score' => 'điểm',
    ];

    public static function canonicalUnit(?string $unit): ?string
    {
        if ($unit === null || trim($unit) === '') {
            return null;
        }
        $unit = trim($unit);

        return self::ALIASES[mb_strtolower($unit)] ?? $unit;
    }

    /**
     * @return array{0: float, 1: ?string} [giá trị chuẩn hóa, đơn vị chuẩn hóa]
     *
     * @throws InvalidArgumentException khi đơn vị không được hỗ trợ cho chỉ số
     */
    public static function normalize(string $metric, float $value, ?string $unit): array
    {
        $target = config("metrics.types.{$metric}.unit");
        $unit = self::canonicalUnit($unit) ?? $target;

        if ($unit === $target) {
            return [$value, $target];
        }

        $converted = match (true) {
            $metric === 'blood_glucose' && $unit === 'mg/dL' => round($value / self::MGDL_PER_MMOL, 2),
            in_array($metric, ['body_temperature', 'skin_temperature'], true) && $unit === '°F' => round(($value - 32) * 5 / 9, 2),
            $metric === 'weight' && $unit === 'lb' => round($value * 0.45359237, 2),
            $metric === 'sleep' && in_array($unit, ['giờ', 'h', 'hours'], true) => round($value * 60, 0),
            default => null,
        };

        if ($converted === null) {
            throw new InvalidArgumentException("Đơn vị {$unit} không được hỗ trợ cho chỉ số {$metric}.");
        }

        return [$converted, $target];
    }

    /** Chuyển từ đơn vị chuẩn hóa sang đơn vị hiển thị/xuất (ví dụ mmol/L -> mg/dL). */
    public static function fromNormalized(string $metric, float $value, string $unit): float
    {
        $target = config("metrics.types.{$metric}.unit");
        $unit = self::canonicalUnit($unit);

        return match (true) {
            $unit === $target => $value,
            $metric === 'blood_glucose' && $unit === 'mg/dL' => round($value * self::MGDL_PER_MMOL, 0),
            in_array($metric, ['body_temperature', 'skin_temperature'], true) && $unit === '°F' => round($value * 9 / 5 + 32, 1),
            $metric === 'weight' && $unit === 'lb' => round($value / 0.45359237, 1),
            default => throw new InvalidArgumentException("Đơn vị {$unit} không được hỗ trợ cho chỉ số {$metric}."),
        };
    }

    /** @return array<int, string> đơn vị được phép nhập cho chỉ số */
    public static function allowedUnits(string $metric): array
    {
        $config = config("metrics.types.{$metric}");

        return $config['units'] ?? array_filter([$config['unit'] ?? null]);
    }
}
