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

/** Email qua mailer của Laravel, chỉ khi quản trị đã đánh dấu provider mail là active. */
class EmailChannel implements AlertChannel
{
    public function key(): string
    {
        return 'email';
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        if (! $recipient->email) {
            return ChannelResult::failed('mail', 'Người nhận không có email');
        }
        try {
            Mail::raw($message->lockScreen."\n\nMở ứng dụng để xem chi tiết: ".($message->url ?? url('/app')), function ($mail) use ($recipient, $message) {
                $mail->to($recipient->email)->subject($message->title);
            });

            return ChannelResult::sent('mail');
        } catch (Throwable $e) {
            return ChannelResult::failed('mail', class_basename($e).': '.$e->getMessage());
        }
    }
}
