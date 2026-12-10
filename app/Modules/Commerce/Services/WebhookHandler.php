<?php

namespace App\Modules\Commerce\Services;

use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Models\WebhookEvent;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Xử lý webhook thanh toán: chữ ký -> chống lặp (unique provider+event_id) -> chống replay (timestamp)
 * -> đối soát payment/số tiền/đơn vị tiền -> chuyển trạng thái nguyên tử.
 * Sai ở bước nào thì ghi `rejected` và KHÔNG cấp quyền lợi.
 */
class WebhookHandler
{
    public function __construct(private PaymentProviderManager $providers, private PaymentService $payments) {}

    /** @return array{0:int, 1:string} [HTTP status, kết quả] */
    public function handle(string $providerKey, Request $request): array
    {
        $provider = $this->providers->get($providerKey);
        if ($provider === null) {
            return [404, 'unknown_provider'];
        }

        $purgeAfter = now()->addDays((int) config('commerce.payment.webhook_payload_retention_days'));
        $payload = $provider->parseWebhook($request);

        if ($payload === null) {
            WebhookEvent::create([
                'provider' => $providerKey, 'event_id' => 'invalid_'.Str::ulid(), 'signature_valid' => false,
                'status' => 'rejected', 'error' => 'invalid_signature_or_payload', 'purge_after' => $purgeAfter,
            ]);

            return [400, 'invalid_signature'];
        }

        try {
            $event = WebhookEvent::create([
                'provider' => $providerKey,
                'event_id' => $payload->eventId,
                'event_type' => $payload->eventType,
                'signature_valid' => true,
                'payload' => json_encode($payload->redacted, JSON_UNESCAPED_UNICODE),
                'status' => 'received',
                'purge_after' => $purgeAfter,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Provider gửi lại cùng sự kiện: trả 200 để họ dừng retry, không xử lý lần hai.
            return [200, 'ignored_duplicate'];
        }

        $reject = function (string $reason) use ($event): array {
            $event->update(['status' => 'rejected', 'error' => $reason, 'processed_at' => now()]);

            return [422, $reason];
        };

        if (abs(time() - $payload->timestamp) > (int) config('commerce.payment.webhook_tolerance_seconds')) {
            return $reject('stale_timestamp');
        }

        $payment = Payment::where('uuid', $payload->paymentUuid)->first();
        if (! $payment || $payment->provider !== $providerKey) {
            return $reject('payment_not_found');
        }
        if ($payload->currency !== $payment->currency || $payload->amountVnd !== (int) $payment->amount_vnd) {
            return $reject('amount_mismatch');
        }

        $changed = match ($payload->eventType) {
            'payment.succeeded' => $this->payments->markPaid($payment, $payload->providerRef),
            'payment.failed' => $this->payments->markFailed($payment, 'failed'),
            'payment.cancelled' => $this->payments->markFailed($payment, 'cancelled'),
            default => null,
        };

        if ($changed === null) {
            return $reject('unsupported_event');
        }

        $event->update([
            'status' => 'processed',
            'error' => $changed ? null : 'no_state_change',
            'processed_at' => now(),
        ]);

        return [200, $changed ? 'processed' : 'no_state_change'];
    }
}
