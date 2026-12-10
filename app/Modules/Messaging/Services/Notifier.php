<?php

namespace App\Modules\Messaging\Services;

use App\Models\User;
use App\Modules\Messaging\Notifications\InAppNotification;
use Illuminate\Support\Facades\DB;

/**
 * Cửa ngõ thông báo dùng chung cho mọi module.
 *
 * Mặc định ghi thông báo trong ứng dụng (database notifications). Các kênh ngoài
 * (push/email/SMS/Zalo/cuộc gọi) do module Alerts/Messaging phân phối qua adapter
 * và CHỈ khi kênh đã cấu hình; không bao giờ giả trạng thái đã gửi.
 *
 * $category: incident|medication|appointment|message|community|commerce|system
 * $options : ['icon' => 'bell', 'tone' => 'info|success|warning|danger', 'care_profile_id' => int,
 *             'lock_screen' => 'Nội dung tối thiểu cho màn hình khóa', 'dedupe_key' => string]
 */
class Notifier
{
    public function send(User $user, string $category, string $title, string $body, ?string $url = null, array $options = []): bool
    {
        if (! $this->enabled($user, $category, 'in_app')) {
            return false;
        }

        // Chống thông báo trùng (cron chạy lặp, retry...).
        if (! empty($options['dedupe_key'])) {
            $exists = DB::table('notifications')
                ->where('notifiable_type', $user->getMorphClass())
                ->where('notifiable_id', $user->id)
                ->where('data', 'like', '%"dedupe_key":"'.addcslashes($options['dedupe_key'], '%_\\"').'"%')
                ->exists();
            if ($exists) {
                return false;
            }
        }

        $user->notify(new InAppNotification($category, $title, $body, $url, $options));

        return true;
    }

    /** Người dùng có bật kênh cho loại thông báo này không (mặc định bật; SOS/incident in-app luôn bật). */
    public function enabled(User $user, string $category, string $channel): bool
    {
        if ($category === 'incident' && $channel === 'in_app') {
            return true;
        }

        $preference = DB::table('notification_preferences')
            ->where('user_id', $user->id)->where('category', $category)->where('channel', $channel)
            ->value('enabled');

        return $preference === null ? true : (bool) $preference;
    }
}
