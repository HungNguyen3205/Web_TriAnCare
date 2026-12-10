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

/** SMS: chỉ gửi khi có implementation SmsGateway được bind cho driver đã cấu hình. */
class SmsChannel implements AlertChannel
{
    public function key(): string
    {
        return 'sms';
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        if (! $recipient->phone) {
            return ChannelResult::failed('sms', 'Người nhận không có số điện thoại');
        }
        if (! app()->bound(SmsGateway::class)) {
            return ChannelResult::failed('sms', 'Provider SMS được đánh dấu active nhưng chưa có adapter SmsGateway cho driver này');
        }
        try {
            $id = app(SmsGateway::class)->send($recipient->phone, $message->lockScreen);

            return ChannelResult::sent('sms', $id);
        } catch (Throwable $e) {
            return ChannelResult::failed('sms', class_basename($e).': '.$e->getMessage());
        }
    }
}
