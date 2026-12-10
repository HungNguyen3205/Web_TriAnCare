<?php

namespace App\Modules\Loyalty\Services;

use App\Models\User;
use App\Modules\Commerce\Models\Order;
use App\Modules\Loyalty\Models\CommissionEntry;
use App\Modules\Loyalty\Models\PayoutRequest;
use App\Modules\Loyalty\Models\ReferralAttribution;
use App\Modules\Loyalty\Models\ReferralCode;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Giới thiệu MỘT cấp. Hoa hồng chỉ phát sinh từ đơn hàng thật đã thanh toán của người được giới thiệu;
 * không thưởng vì tuyển người, không có tầng hoa hồng thứ hai.
 */
class ReferralService
{
    /** Gắn người dùng với mã giới thiệu (mỗi người tối đa một lần; không tự giới thiệu). */
    public function attribute(User $user, string $code, string $source = 'link'): bool
    {
        $referral = ReferralCode::where('code', strtoupper(trim($code)))->where('status', 'active')->first();
        if (! $referral || (int) $referral->user_id === (int) $user->id) {
            return false;
        }
        if (ReferralAttribution::where('referred_user_id', $user->id)->exists()) {
            return false;
        }

        try {
            ReferralAttribution::create([
                'referral_code_id' => $referral->id,
                'referred_user_id' => $user->id,
                'source' => $source,
                'attributed_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            return false;
        }

        return true;
    }

    /** Mã giới thiệu áp dụng cho đơn của người dùng (null nếu không có hoặc là mã của chính họ). */
    public function codeForOrder(User $user): ?ReferralCode
    {
        $attribution = ReferralAttribution::where('referred_user_id', $user->id)->first();
        if (! $attribution) {
            return null;
        }
        $code = ReferralCode::where('id', $attribution->referral_code_id)->where('status', 'active')->first();

        return $code && (int) $code->user_id !== (int) $user->id ? $code : null;
    }

    /** Ghi hoa hồng chờ xác nhận khi đơn đã thanh toán. Idempotent nhờ unique(order_id, type). */
    public function recordCommission(Order $order): ?CommissionEntry
    {
        if (! $order->referral_code_id) {
            return null;
        }
        $code = ReferralCode::find($order->referral_code_id);
        if (! $code || (int) $code->user_id === (int) $order->user_id) {
            return null; // chống tự giới thiệu ở cả bước ghi sổ
        }

        // Tính trên giá trị hàng thực trả (không gồm phí giao).
        $base = max(0, (int) $order->subtotal_vnd - (int) $order->discount_vnd - (int) $order->points_discount_vnd);
        $amount = intdiv($base * (int) $code->commission_rate_bps, 10000);
        if ($amount <= 0) {
            return null;
        }

        try {
            return CommissionEntry::create([
                'partner_user_id' => $code->user_id,
                'referral_code_id' => $code->id,
                'order_id' => $order->id,
                'type' => 'commission',
                'amount_vnd' => $amount,
                'rate_bps' => $code->commission_rate_bps,
                'status' => 'pending',
            ]);
        } catch (UniqueConstraintViolationException) {
            return CommissionEntry::where('order_id', $order->id)->where('type', 'commission')->first();
        }
    }

    /** Đảo hoa hồng khi đơn bị hủy/hoàn. Gọi nhiều lần vẫn chỉ đảo một lần. */
    public function reverseCommission(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $entry = CommissionEntry::where('order_id', $order->id)->where('type', 'commission')->lockForUpdate()->first();
            if (! $entry || $entry->status === 'reversed') {
                return;
            }
            if (CommissionEntry::where('order_id', $order->id)->where('type', 'reversal')->exists()) {
                return;
            }

            $alreadyPaid = $entry->status === 'paid';
            CommissionEntry::create([
                'partner_user_id' => $entry->partner_user_id,
                'referral_code_id' => $entry->referral_code_id,
                'order_id' => $order->id,
                'type' => 'reversal',
                'amount_vnd' => -1 * (int) $entry->amount_vnd,
                'rate_bps' => $entry->rate_bps,
                // Nếu hoa hồng đã chi: bút toán âm ở trạng thái confirmed để khấu trừ kỳ đối soát sau.
                'status' => $alreadyPaid ? 'confirmed' : 'reversed',
            ]);
            if (! $alreadyPaid) {
                $entry->update(['status' => 'reversed', 'payout_request_id' => null]);
            }
        });
    }

    /** pending -> confirmed sau thời hạn đổi trả, nếu đơn không bị hủy/hoàn/đang yêu cầu trả. */
    public function confirmDue(): int
    {
        $cutoff = now()->subDays((int) config('commerce.return_window_days'));

        return DB::table('commission_ledger as c')
            ->join('orders as o', 'o.id', '=', 'c.order_id')
            ->where('c.type', 'commission')
            ->where('c.status', 'pending')
            ->where('o.payment_status', 'paid')
            ->whereIn('o.status', ['paid', 'processing', 'shipped', 'delivered'])
            ->where('o.paid_at', '<=', $cutoff)
            ->update(['c.status' => 'confirmed', 'c.updated_at' => now()]);
    }

    /** @return array{pending:int, confirmed:int, requested:int, paid:int, reversed:int} */
    public function summary(int $partnerUserId): array
    {
        $sum = fn (callable $filter) => (int) $filter(DB::table('commission_ledger')->where('partner_user_id', $partnerUserId))->sum('amount_vnd');

        $out = [
            'pending' => $sum(fn ($q) => $q->where('type', 'commission')->where('status', 'pending')),
            // Gồm cả bút toán âm (khấu trừ hoa hồng đã chi của đơn bị hoàn).
            'confirmed' => max(0, $sum(fn ($q) => $q->where('status', 'confirmed')->whereNull('payout_request_id'))),
            'requested' => $sum(fn ($q) => $q->where('status', 'confirmed')->whereNotNull('payout_request_id')),
            'paid' => $sum(fn ($q) => $q->where('status', 'paid')),
            'reversed' => $sum(fn ($q) => $q->where('type', 'commission')->where('status', 'reversed')),
        ];

        return $out;
    }

    /**
     * Yêu cầu đối soát/chi trả toàn bộ hoa hồng đã xác nhận. Việc chuyển tiền thật là quy trình
     * vận hành thủ công ngoài hệ thống; hệ thống chỉ ghi nhận yêu cầu và trạng thái.
     */
    public function requestPayout(User $partner, ?string $note = null): PayoutRequest
    {
        return DB::transaction(function () use ($partner, $note) {
            DB::table('users')->where('id', $partner->id)->lockForUpdate()->value('id');

            if (PayoutRequest::where('partner_user_id', $partner->id)->whereIn('status', ['requested', 'approved'])->exists()) {
                throw new RuntimeException('Bạn đang có một yêu cầu đối soát chưa xử lý xong.');
            }

            $entries = CommissionEntry::where('partner_user_id', $partner->id)->where('status', 'confirmed')->whereNull('payout_request_id')->lockForUpdate()->get();
            $amount = (int) $entries->sum('amount_vnd');
            if ($amount <= 0) {
                throw new RuntimeException('Chưa có hoa hồng đã xác nhận để yêu cầu đối soát.');
            }

            $payout = PayoutRequest::create([
                'partner_user_id' => $partner->id,
                'amount_vnd' => $amount,
                'status' => 'requested',
                'note' => $note ? mb_substr($note, 0, 500) : null,
            ]);
            CommissionEntry::whereIn('id', $entries->pluck('id'))->update(['payout_request_id' => $payout->id]);
            audit('payout.requested', $payout, ['amount_vnd' => $amount]);

            return $payout;
        });
    }

    /** Dành cho quản trị: approved | rejected | paid_manually. */
    public function reviewPayout(PayoutRequest $payout, string $status, User $reviewer, ?string $note = null): void
    {
        if (! in_array($status, ['approved', 'rejected', 'paid_manually'], true)) {
            throw new RuntimeException('Trạng thái không hợp lệ.');
        }
        DB::transaction(function () use ($payout, $status, $reviewer, $note) {
            $locked = PayoutRequest::whereKey($payout->id)->lockForUpdate()->firstOrFail();
            $allowed = ['requested' => ['approved', 'rejected'], 'approved' => ['paid_manually', 'rejected']][$locked->status] ?? [];
            if (! in_array($status, $allowed, true)) {
                throw new RuntimeException('Không thể chuyển trạng thái yêu cầu này.');
            }
            $locked->update(['status' => $status, 'reviewed_by_user_id' => $reviewer->id, 'reviewed_at' => now(), 'note' => $note ?? $locked->note]);
            if ($status === 'rejected') {
                CommissionEntry::where('payout_request_id', $locked->id)->update(['payout_request_id' => null]);
            } elseif ($status === 'paid_manually') {
                CommissionEntry::where('payout_request_id', $locked->id)->where('status', 'confirmed')->update(['status' => 'paid']);
            }
            audit('payout.'.$status, $locked, ['amount_vnd' => (int) $locked->amount_vnd]);
        });
    }
}
