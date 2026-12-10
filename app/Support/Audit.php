<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Audit
{
    /** Khóa meta không bao giờ được ghi (phòng khi lỡ truyền vào). */
    private const FORBIDDEN_KEYS = ['password', 'token', 'otp', 'code', 'secret', 'content', 'body', 'note', 'ocr_text', 'payload'];

    public static function log(string $action, ?Model $subject = null, array $meta = [], ?int $careProfileId = null): void
    {
        $request = app()->runningInConsole() ? null : request();

        $meta = array_filter(
            $meta,
            fn ($key) => ! in_array(strtolower((string) $key), self::FORBIDDEN_KEYS, true),
            ARRAY_FILTER_USE_KEY,
        );

        if ($careProfileId === null && $subject !== null) {
            $careProfileId = $subject->getTable() === 'care_profiles'
                ? (int) $subject->getKey()
                : ($subject->getAttribute('care_profile_id') ?: null);
        }

        DB::table('audit_logs')->insert([
            'actor_user_id' => auth()->id(),
            'action' => Str::limit($action, 80, ''),
            'subject_type' => $subject?->getTable(),
            'subject_id' => $subject && is_numeric($subject->getKey()) ? $subject->getKey() : null,
            'care_profile_id' => $careProfileId,
            'organization_id' => $subject?->getAttribute('organization_id') ?: null,
            'ip' => $request?->ip(),
            'user_agent' => $request ? Str::limit((string) $request->userAgent(), 250, '') : 'cli',
            'request_id' => $request?->attributes->get('request_id'),
            'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
            'created_at' => now(),
        ]);
    }
}
