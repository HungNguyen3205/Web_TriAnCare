<?php

namespace App\Modules\Commerce\Services;

use App\Models\User;
use App\Modules\Commerce\Events\PaymentRefunded;
use App\Modules\Commerce\Events\PaymentSucceeded;
use App\Modules\Commerce\Exceptions\PaymentUnavailable;
use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Models\Refund;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/**
 * Hợp đồng thanh toán dùng chung cho order | subscription | appointment.
 *
 * Trạng thái payment chỉ đổi bằng UPDATE có điều kiện (nguyên tử), nên dù webhook lặp hay
 * hai tiến trình cùng xử lý, PaymentSucceeded / PaymentRefunded được phát ĐÚNG MỘT LẦN.
 */
class PaymentService
{
    public const PAYABLE_TYPES = ['order', 'subscription', 'appointment'];

    public function __construct(private PaymentProviderManager $providers) {}

    /** Tạo (hoặc trả lại) payment theo idempotency key. Số tiền do server của module gọi tính, không lấy từ client. */
    public function create(User $user, string $payableType, int $payableId, int $amountVnd, string $idempotencyKey): Payment
    {
        if (! in_array($payableType, self::PAYABLE_TYPES, true)) {
            throw new InvalidArgumentException("payableType không hợp lệ: {$payableType}");
        }
        if ($amountVnd <= 0) {
            throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
        }

        $existing = Payment::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $this->assertSame($existing, $user, $payableType, $payableId, $amountVnd);
        }

        $provider = $this->providers->active();
        if ($provider === null) {
            throw new PaymentUnavailable;
        }

        try {
            return Payment::create([
                'payable_type' => $payableType,
                'payable_id' => $payableId,
                'user_id' => $user->id,
                'provider' => $provider->key(),
                'amount_vnd' => $amountVnd,
                'currency' => 'VND',
                'status' => 'pending',
                'idempotency_key' => $idempotencyKey,
                'expires_at' => now()->addMinutes((int) config('commerce.payment.pending_expire_minutes')),
                'is_sandbox' => $provider->key() === 'sandbox',
            ]);
        } catch (UniqueConstraintViolationException) {
            // Hai request cùng key chạy đồng thời: lấy bản đã tạo.
            return $this->assertSame(Payment::where('idempotency_key', $idempotencyKey)->firstOrFail(), $user, $payableType, $payableId, $amountVnd);
        }
    }

    public function checkoutUrl(Payment $payment): string
    {
        $provider = $this->providers->get($payment->provider);
        if ($provider === null) {
            throw new PaymentUnavailable;
        }

        return $provider->checkoutUrl($payment);
    }

    /** Chỉ gọi từ nguồn đáng tin cậy (WebhookHandler sau khi kiểm chữ ký và đối soát). */
    public function markPaid(Payment $payment, ?string $providerRef = null): bool
    {
        $affected = DB::table('payments')
            ->where('id', $payment->id)
            ->where('status', 'pending')
            ->update(['status' => 'paid', 'paid_at' => now(), 'provider_ref' => $providerRef, 'updated_at' => now()]);

        if ($affected !== 1) {
            return false;
        }

        event(new PaymentSucceeded($payment->fresh()));

        return true;
    }

    public function markFailed(Payment $payment, string $status = 'failed'): bool
    {
        if (! in_array($status, ['failed', 'cancelled'], true)) {
            throw new InvalidArgumentException('Trạng thái không hợp lệ.');
        }

        return DB::table('payments')->where('id', $payment->id)->where('status', 'pending')
            ->update(['status' => $status, 'updated_at' => now()]) === 1;
    }

    /** Hoàn toàn phần. Phát PaymentRefunded đúng một lần; gọi lại trả về refund đã có. */
    public function refund(Payment $payment, string $reason, ?User $by = null): Refund
    {
        $affected = DB::table('payments')
            ->where('id', $payment->id)
            ->where('status', 'paid')
            ->update(['status' => 'refunded', 'updated_at' => now()]);

        if ($affected !== 1) {
            $existing = Refund::where('payment_id', $payment->id)->latest('id')->first();
            if ($existing) {
                return $existing;
            }
            throw new RuntimeException('Chỉ hoàn được thanh toán đã ghi nhận thành công.');
        }

        $provider = $this->providers->get($payment->provider);
        $ref = $provider?->refund($payment, (int) $payment->amount_vnd);

        $refund = Refund::create([
            'payment_id' => $payment->id,
            'amount_vnd' => $payment->amount_vnd,
            'reason' => mb_substr($reason, 0, 500),
            // Chỉ ghi succeeded khi provider trả mã tham chiếu; nếu không, để pending cho đối soát thủ công.
            'status' => $ref ? 'succeeded' : 'pending',
            'provider_ref' => $ref,
            'requested_by_user_id' => $by?->id,
        ]);

        audit('payment.refunded', $payment, ['amount_vnd' => (int) $payment->amount_vnd, 'payable_type' => $payment->payable_type]);
        event(new PaymentRefunded($payment->fresh()));

        return $refund;
    }

    private function assertSame(Payment $payment, User $user, string $type, int $id, int $amount): Payment
    {
        if ((int) $payment->user_id !== (int) $user->id || $payment->payable_type !== $type
            || (int) $payment->payable_id !== $id || (int) $payment->amount_vnd !== $amount) {
            throw new RuntimeException('Idempotency key đã được dùng cho một thanh toán khác.');
        }

        return $payment;
    }
}
