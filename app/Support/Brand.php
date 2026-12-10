<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Cấu hình thương hiệu: config/danava.php là mặc định, bảng `settings` (khóa "brand") ghi đè từ CMS.
 */
class Brand
{
    private static ?array $resolved = null;

    public static function all(): array
    {
        if (self::$resolved !== null) {
            return self::$resolved;
        }

        $overrides = [];
        try {
            $overrides = Cache::remember('danava.brand', 300, function () {
                $row = DB::table('settings')->where('key', 'brand')->value('value');

                return $row ? (json_decode($row, true) ?: []) : [];
            });
        } catch (Throwable) {
            // Chưa có bảng (đang cài đặt) hoặc cache chưa sẵn sàng: dùng mặc định.
        }

        return self::$resolved = array_merge(config('danava.brand'), array_filter($overrides, fn ($v) => $v !== null && $v !== ''));
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::all()[$key] ?? $default;
    }

    public static function forget(): void
    {
        self::$resolved = null;
        Cache::forget('danava.brand');
    }
}
