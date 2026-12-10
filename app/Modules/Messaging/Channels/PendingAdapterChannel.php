<?php

namespace App\Modules\Messaging\Channels;

use App\Models\User;
use App\Modules\Messaging\Contracts\AlertChannel;
use App\Modules\Messaging\Contracts\SmsGateway;
use App\Modules\Messaging\Services\Notifier;
use App\Modules\Platform\Models\ProviderConfiguration;
use App\Support\Demo;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Kênh cần SDK/tài khoản riêng (Web Push, Zalo OA/ZNS, cuộc gọi tự động).
 * Hiện CHƯA có adapter gửi thật: kể cả khi quản trị bật provider, kết quả là "failed" kèm lý do,
 * không bao giờ ghi "sent".
 */
class PendingAdapterChannel implements AlertChannel
{
    public function __construct(private string $key, private string $requirement) {}

    public function key(): string
    {
        return $this->key;
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        return ChannelResult::failed($this->key, 'Chưa có adapter gửi thật: '.$this->requirement);
    }
}
