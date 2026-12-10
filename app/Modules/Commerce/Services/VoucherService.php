<?php

namespace App\Modules\Commerce\Services;

use App\Modules\Commerce\Exceptions\CheckoutException;
use App\Modules\Commerce\Models\Voucher;
use Illuminate\Support\Facades\DB;

class VoucherService
{
    public function find(?string $code, string $appliesTo = 'order'): ?Voucher
    {
        $code = strtoupper(trim((string) $code));

        return $code === '' ? null : Voucher::where('code', $code)->where('applies_to', $appliesTo)->first();
    }

    /**
     * Kiểm tra điều kiện và tính số tiền giảm (đồng) — luôn tính ở server.
     *
     * @param  array<int, array{product_id:int, line_total:int}>  $lines
     *
     * @throws CheckoutException
     */
    public function discountFor(Voucher $voucher, int $userId, array $lines): int
    {
        if ($voucher->status !== 'active') {
            throw new CheckoutException('Mã giảm giá không còn hiệu lực.');
        }
        if ($voucher->starts_at && $voucher->starts_at->isFuture()) {
            throw new CheckoutException('Mã giảm giá chưa đến thời gian áp dụng.');
        }
        if ($voucher->ends_at && $voucher->ends_at->isPast()) {
            throw new CheckoutException('Mã giảm giá đã hết hạn.');
        }
        if ($voucher->usage_limit !== null && (int) $voucher->used_count >= (int) $voucher->usage_limit) {
            throw new CheckoutException('Mã giảm giá đã hết lượt sử dụng.');
        }

        $usedByUser = DB::table('voucher_redemptions')->where('voucher_id', $voucher->id)->where('user_id', $userId)->where('status', 'applied')->count();
        if ($usedByUser >= (int) $voucher->per_user_limit) {
            throw new CheckoutException('Bạn đã dùng hết số lượt của mã giảm giá này.');
        }

        $subtotal = array_sum(array_column($lines, 'line_total'));
        if ($subtotal < (int) $voucher->min_order_vnd) {
            throw new CheckoutException('Đơn hàng chưa đạt giá trị tối thiểu '.vnd($voucher->min_order_vnd).' để dùng mã này.');
        }

        $base = $subtotal;
        if (! empty($voucher->product_ids)) {
            $allowed = array_map('intval', $voucher->product_ids);
            $base = array_sum(array_map(fn ($l) => in_array((int) $l['product_id'], $allowed, true) ? $l['line_total'] : 0, $lines));
            if ($base <= 0) {
                throw new CheckoutException('Mã giảm giá không áp dụng cho sản phẩm trong giỏ.');
            }
        }

        $discount = $voucher->type === 'percent'
            ? intdiv($base * min(100, (int) $voucher->value), 100)
            : min((int) $voucher->value, $base);

        if ($voucher->max_discount_vnd !== null) {
            $discount = min($discount, (int) $voucher->max_discount_vnd);
        }

        return max(0, $discount);
    }

    /**
     * Ghi nhận lượt dùng trong transaction của đơn: khóa dòng voucher rồi kiểm lại,
     * nên hai người cùng tranh lượt cuối chỉ một người thành công.
     *
     * @param  array<int, array{product_id:int, line_total:int}>  $lines
     * @return array{0:Voucher, 1:int}
     */
    public function redeemLocked(int $voucherId, int $userId, array $lines, int $orderId): array
    {
        $voucher = Voucher::whereKey($voucherId)->lockForUpdate()->firstOrFail();
        $discount = $this->discountFor($voucher, $userId, $lines);

        $voucher->increment('used_count');
        DB::table('voucher_redemptions')->insert([
            'voucher_id' => $voucher->id, 'user_id' => $userId, 'order_id' => $orderId,
            'discount_vnd' => $discount, 'status' => 'applied', 'created_at' => now(), 'updated_at' => now(),
        ]);

        return [$voucher, $discount];
    }

    /** Nhả lượt dùng khi đơn hủy/hoàn (idempotent). */
    public function releaseForOrder(int $orderId): void
    {
        DB::transaction(function () use ($orderId) {
            $redemption = DB::table('voucher_redemptions')->where('order_id', $orderId)->lockForUpdate()->first();
            if (! $redemption || $redemption->status !== 'applied') {
                return;
            }
            DB::table('voucher_redemptions')->where('id', $redemption->id)->update(['status' => 'released', 'updated_at' => now()]);
            DB::table('vouchers')->where('id', $redemption->voucher_id)->where('used_count', '>', 0)->decrement('used_count');
        });
    }
}
