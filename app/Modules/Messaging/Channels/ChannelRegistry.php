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
 * Chọn adapter theo provider_configurations. Trạng thái:
 *  - not_configured/error  -> NotConfiguredChannel
 *  - simulated             -> SimulatedChannel (chỉ khi Demo::enabled(); production bỏ qua)
 *  - active/sandbox        -> adapter thật nếu có
 */
class ChannelRegistry
{
    public const KEYS = ['in_app', 'push', 'email', 'sms', 'zalo', 'call'];

    public const LABELS = [
        'in_app' => 'Trong ứng dụng', 'push' => 'Thông báo đẩy', 'email' => 'Email',
        'sms' => 'SMS', 'zalo' => 'Zalo', 'call' => 'Cuộc gọi tự động',
    ];

    /** kênh => khóa provider_configurations */
    private const PROVIDER = ['push' => 'push', 'email' => 'mail', 'sms' => 'sms', 'zalo' => 'zalo', 'call' => 'call'];

    /** @var array<string, ?ProviderConfiguration> */
    private array $configs = [];

    public function flush(): void
    {
        $this->configs = [];
    }

    public function resolve(string $key): AlertChannel
    {
        if ($key === 'in_app') {
            return app(InAppChannel::class);
        }
        $state = $this->state($key);
        if ($state === 'simulated') {
            return new SimulatedChannel($key, (bool) ($this->config($key)?->settings['simulate_failure'] ?? false));
        }
        if ($state !== 'active') {
            return new NotConfiguredChannel($key);
        }

        return match ($key) {
            'email' => new EmailChannel,
            'sms' => new SmsChannel,
            'push' => new PendingAdapterChannel('push', 'cần thư viện Web Push (VAPID + mã hóa payload) và khóa VAPID'),
            'zalo' => new PendingAdapterChannel('zalo', 'cần tài khoản Zalo OA/ZNS, template được duyệt và opt-in của người nhận'),
            'call' => new PendingAdapterChannel('call', 'cần provider cuộc gọi tự động có hợp đồng và kịch bản được duyệt'),
            default => new NotConfiguredChannel($key),
        };
    }

    /** in_app luôn "active". Kênh khác: not_configured | simulated | active. */
    public function state(string $key): string
    {
        if ($key === 'in_app') {
            return 'active';
        }
        $config = $this->config($key);
        if (! $config) {
            return 'not_configured';
        }
        if ($config->status === 'simulated') {
            return Demo::enabled() ? 'simulated' : 'not_configured';
        }

        return in_array($config->status, ['active', 'sandbox'], true) ? 'active' : 'not_configured';
    }

    private function config(string $key): ?ProviderConfiguration
    {
        $providerKey = self::PROVIDER[$key] ?? $key;
        if (! array_key_exists($providerKey, $this->configs)) {
            $this->configs[$providerKey] = ProviderConfiguration::where('key', $providerKey)->first();
        }

        return $this->configs[$providerKey];
    }

    public function recordFailure(string $key): void
    {
        $providerKey = self::PROVIDER[$key] ?? null;
        if ($providerKey) {
            ProviderConfiguration::where('key', $providerKey)->increment('failure_count');
        }
    }
}
