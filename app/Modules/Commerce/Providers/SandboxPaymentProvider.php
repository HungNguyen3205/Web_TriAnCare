<?php

namespace App\Modules\Commerce\Providers;

use App\Modules\Commerce\Contracts\PaymentProvider;
use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Support\WebhookPayload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Cổng SANDBOX nội bộ: không có tiền thật, không lưu thẻ.
 * Trang sandbox không tự đánh dấu đã thanh toán; nó phát webhook có chữ ký HMAC giống provider thật
 * và trạng thái chỉ đổi qua WebhookHandler.
 */
class SandboxPaymentProvider implements PaymentProvider
{
    public const SIGNATURE_HEADER = 'X-Sandbox-Signature';

    public function key(): string
    {
        return 'sandbox';
    }

    public function checkoutUrl(Payment $payment): string
    {
        return route('app.payments.sandbox.show', $payment);
    }

    public function secret(): string
    {
        $secret = config('commerce.payment.sandbox_secret');
        if ($secret) {
            return (string) $secret;
        }
        if (app()->environment('production')) {
            throw new RuntimeException('Sandbox thanh toán không dùng ở production khi chưa đặt PAYMENT_SANDBOX_SECRET.');
        }

        // Môi trường thử: sinh ngẫu nhiên, giữ trong cache (không ghi vào source/log).
        return Cache::rememberForever('commerce.sandbox_secret', fn () => Str::random(48));
    }

    public function sign(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, $this->secret());
    }

    /** Tạo body + chữ ký cho một sự kiện sandbox (dùng bởi trang sandbox và test). */
    public function buildEvent(Payment $payment, string $type, ?int $amountVnd = null, ?string $eventId = null, ?int $timestamp = null): array
    {
        $body = json_encode([
            'id' => $eventId ?? 'evt_'.Str::ulid(),
            'type' => $type,
            'created' => $timestamp ?? time(),
            'data' => [
                'payment' => $payment->uuid,
                'amount' => $amountVnd ?? (int) $payment->amount_vnd,
                'currency' => 'VND',
                'reference' => 'sbx_'.Str::lower(Str::random(16)),
            ],
        ], JSON_UNESCAPED_SLASHES);

        return ['body' => $body, 'signature' => $this->sign($body)];
    }

    public function parseWebhook(Request $request): ?WebhookPayload
    {
        $raw = $request->getContent();
        $signature = (string) $request->header(self::SIGNATURE_HEADER, '');

        if ($signature === '' || ! hash_equals($this->sign($raw), $signature)) {
            return null;
        }

        $data = json_decode($raw, true);
        if (! is_array($data) || ! isset($data['id'], $data['type'], $data['created'], $data['data']['payment'], $data['data']['amount'])) {
            return null;
        }

        return new WebhookPayload(
            eventId: (string) $data['id'],
            eventType: (string) $data['type'],
            paymentUuid: (string) $data['data']['payment'],
            amountVnd: (int) $data['data']['amount'],
            currency: (string) ($data['data']['currency'] ?? ''),
            providerRef: isset($data['data']['reference']) ? (string) $data['data']['reference'] : null,
            timestamp: (int) $data['created'],
            redacted: [
                'id' => $data['id'], 'type' => $data['type'], 'created' => $data['created'],
                'amount' => $data['data']['amount'], 'currency' => $data['data']['currency'] ?? null,
            ],
        );
    }

    public function refund(Payment $payment, int $amountVnd): ?string
    {
        return 'sbx_rf_'.Str::lower(Str::random(16));
    }
}
