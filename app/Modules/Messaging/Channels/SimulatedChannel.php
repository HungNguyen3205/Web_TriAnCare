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

/** Mô phỏng có nhãn, CHỈ ở môi trường demo. Không gọi provider thật. */
class SimulatedChannel implements AlertChannel
{
    public function __construct(private string $key, private bool $fail = false) {}

    public function key(): string
    {
        return $this->key;
    }

    public function send(User $recipient, ChannelMessage $message): ChannelResult
    {
        return $this->fail
            ? ChannelResult::simulated(false, 'Mô phỏng: provider thất bại (timeout)')
            : ChannelResult::simulated();
    }
}
