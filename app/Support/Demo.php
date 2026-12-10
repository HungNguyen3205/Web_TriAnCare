<?php

namespace App\Support;

use App\Models\User;

/**
 * Môi trường demo. Không bao giờ bật ở production dù biến môi trường bị đặt nhầm.
 */
class Demo
{
    public const DOMAIN = 'demo.danava.test'; // TLD .test được dành riêng, không gửi tới người thật

    /** persona => [email, nhãn, khu vực mặc định] */
    public const PERSONAS = [
        'caregiver' => ['thanh@'.self::DOMAIN, 'Người thân', 'app.dashboard'],
        'elder' => ['hoa@'.self::DOMAIN, 'Người cao tuổi', 'app.today'],
        'doctor' => ['bs.an@'.self::DOMAIN, 'Bác sĩ', 'doctor.dashboard'],
        'dispatch' => ['dieuphoi@'.self::DOMAIN, 'Điều phối', 'dispatch.dashboard'],
        'admin' => ['admin@'.self::DOMAIN, 'Admin', 'admin.dashboard'],
        'partner' => ['ctv@'.self::DOMAIN, 'CTV', 'partner.dashboard'],
    ];

    /** Các tài khoản demo khác dùng trong seed/test. */
    public const EXTRA = [
        'sister' => 'ha@'.self::DOMAIN,
        'neighbor' => 'mai@'.self::DOMAIN,
        'doctor2' => 'bs.lan@'.self::DOMAIN,
        'org_admin' => 'quanly@'.self::DOMAIN,
        'other_doctor' => 'bs.khac@'.self::DOMAIN,
        'other_caregiver' => 'giadinh.khac@'.self::DOMAIN,
        'commerce_admin' => 'thuongmai@'.self::DOMAIN,
    ];

    public static function enabled(): bool
    {
        return (bool) config('danava.demo_mode') && ! app()->environment('production');
    }

    public static function email(string $persona): ?string
    {
        return self::PERSONAS[$persona][0] ?? self::EXTRA[$persona] ?? null;
    }

    public static function user(string $persona): ?User
    {
        $email = self::email($persona);

        return $email ? User::where('email', $email)->where('is_demo', true)->first() : null;
    }
}
