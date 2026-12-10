<?php

namespace App\Modules\Membership\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Quyền lợi theo gói, luôn xác nhận phía server (không tin biến ở frontend).
 * Người dùng không có subscription đang hiệu lực dùng gói `basic`.
 *
 * LƯU Ý: SOS, xem liên hệ trợ giúp, xem và xuất dữ liệu của chính mình KHÔNG phụ thuộc gói.
 */
class Entitlements
{
    /** Giá trị dự phòng khi CMS chưa cấu hình gói. */
    private const FALLBACK = [
        'max_profiles' => '2',
        'family_members' => '3',
        'storage_mb' => '200',
        'ai_daily_quota' => '10',
        'pdf_export' => '1',
        'priority_support' => '0',
    ];

    /** @var array<int, array<string, string>> */
    private array $cache = [];

    /** @return array<string, string> */
    public function all(User $user): array
    {
        if (isset($this->cache[$user->id])) {
            return $this->cache[$user->id];
        }

        $planId = DB::table('subscriptions')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->orderByDesc('id')
            ->value('plan_id')
            ?? DB::table('plans')->where('key', 'basic')->value('id');

        $values = $planId ? DB::table('entitlements')->where('plan_id', $planId)->pluck('value', 'key')->all() : [];

        return $this->cache[$user->id] = $values + self::FALLBACK;
    }

    public function value(User $user, string $key, ?string $default = null): ?string
    {
        return $this->all($user)[$key] ?? $default;
    }

    public function int(User $user, string $key, int $default = 0): int
    {
        return (int) ($this->value($user, $key) ?? $default);
    }

    public function allows(User $user, string $key): bool
    {
        return (bool) (int) $this->value($user, $key, '0');
    }

    public function flush(?int $userId = null): void
    {
        if ($userId === null) {
            $this->cache = [];
        } else {
            unset($this->cache[$userId]);
        }
    }
}
