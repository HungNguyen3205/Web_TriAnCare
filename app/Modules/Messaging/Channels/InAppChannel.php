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

/** Trong ứng dụng: ghi database notification (kênh thật, luôn sẵn sàng). */
class InAppChannel implements AlertChannel
{
    public function __construct(private Notifier $notifier) {}

    public function key(): string
    {
        return 'in_app';
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        $this->notifier->send($recipient, $message->category, $message->title, $message->body, $message->url, $message->options);

        // "sent" = đã ghi vào hộp thông báo; KHÔNG khẳng định người nhận đã xem.
        return ChannelResult::sent('database');
    }
}
