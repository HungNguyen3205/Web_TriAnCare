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

/** Kênh chưa cấu hình. */
class NotConfiguredChannel implements AlertChannel
{
    public function __construct(private string $key) {}

    public function key(): string
    {
        return $this->key;
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        return ChannelResult::notConfigured();
    }
}
