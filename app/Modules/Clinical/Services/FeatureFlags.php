<?php

namespace App\Modules\Clinical\Services;

use Illuminate\Support\Facades\DB;

/** Đọc cờ tính năng nền tảng (bảng feature_flags, organization_id null). */
class FeatureFlags
{
    public static function enabled(string $key): bool
    {
        return (bool) DB::table('feature_flags')->where('key', $key)->whereNull('organization_id')->value('enabled');
    }

    /** Provider ngoài đã cấu hình và đang hoạt động chưa (ai, video, …). */
    public static function providerActive(string $key): bool
    {
        return DB::table('provider_configurations')->where('key', $key)->value('status') === 'active';
    }
}
