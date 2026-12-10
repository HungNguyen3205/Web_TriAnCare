<?php

namespace App\Modules\Commerce\Services;

use App\Modules\Commerce\Contracts\PaymentProvider;
use App\Modules\Commerce\Providers\SandboxPaymentProvider;
use Illuminate\Support\Facades\DB;

class PaymentProviderManager
{
    /** @var array<string, class-string<PaymentProvider>> adapter đã viết */
    private array $drivers = [
        'sandbox' => SandboxPaymentProvider::class,
    ];

    /**
     * Provider dùng để tạo thanh toán mới.
     * - Production: chỉ dùng provider mà quản trị đã cấu hình `active` (hoặc chủ động đặt `sandbox`); chưa cấu hình => null.
     *   Không tự rơi về sandbox rồi trình bày như thanh toán thật.
     * - Môi trường thử/demo: sandbox.
     */
    public function active(): ?PaymentProvider
    {
        $row = DB::table('provider_configurations')->where('key', 'payment')->first(['driver', 'status']);

        if ($row && in_array($row->status, ['active', 'sandbox'], true) && isset($this->drivers[$row->driver])) {
            return app($this->drivers[$row->driver]);
        }

        return app()->environment('production') ? null : app(SandboxPaymentProvider::class);
    }

    public function get(string $key): ?PaymentProvider
    {
        if (! isset($this->drivers[$key])) {
            return null;
        }
        if ($key === 'sandbox' && app()->environment('production')) {
            $row = DB::table('provider_configurations')->where('key', 'payment')->first(['driver', 'status']);
            if (! $row || $row->driver !== 'sandbox' || $row->status !== 'sandbox') {
                return null;
            }
        }

        return app($this->drivers[$key]);
    }

    public function available(): bool
    {
        return $this->active() !== null;
    }

    public function isSandbox(): bool
    {
        return $this->active()?->key() === 'sandbox';
    }
}
