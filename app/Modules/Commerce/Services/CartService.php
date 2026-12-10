<?php

namespace App\Modules\Commerce\Services;

use App\Models\User;
use App\Modules\Commerce\Exceptions\CheckoutException;
use App\Modules\Commerce\Models\Cart;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\ProductVariant;
use App\Modules\Loyalty\Services\PointsService;

class CartService
{
    public function __construct(private VoucherService $vouchers, private PointsService $points) {}

    public function cartFor(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function count(User $user): int
    {
        return (int) CartItem::whereIn('cart_id', Cart::where('user_id', $user->id)->select('id'))->sum('quantity');
    }

    /** @throws CheckoutException */
    public function add(User $user, int $variantId, int $quantity): void
    {
        $variant = ProductVariant::with('product')->find($variantId);
        if (! $variant || ! $variant->active || $variant->product?->status !== 'published') {
            throw new CheckoutException('Sản phẩm này hiện không bán.');
        }

        $cart = $this->cartFor($user);
        $item = CartItem::firstOrNew(['cart_id' => $cart->id, 'product_variant_id' => $variant->id]);
        $item->quantity = $this->clamp(($item->exists ? (int) $item->quantity : 0) + $quantity, $variant);
        $item->save();
    }

    /** @throws CheckoutException */
    public function setQuantity(User $user, int $itemId, int $quantity): void
    {
        $item = CartItem::where('id', $itemId)->where('cart_id', $this->cartFor($user)->id)->with('productVariant')->first();
        if (! $item) {
            return;
        }
        if ($quantity <= 0) {
            $item->delete();

            return;
        }
        $item->update(['quantity' => $this->clamp($quantity, $item->productVariant)]);
    }

    public function remove(User $user, int $itemId): void
    {
        CartItem::where('id', $itemId)->where('cart_id', $this->cartFor($user)->id)->delete();
    }

    private function clamp(int $quantity, ProductVariant $variant): int
    {
        $max = min((int) config('commerce.max_quantity_per_line'), $variant->available());
        if ($max < 1) {
            throw new CheckoutException('Sản phẩm đã hết hàng.');
        }

        return max(1, min($quantity, $max));
    }

    /**
     * Bảng tính giỏ hàng — mọi con số tính ở server từ giá hiện hành trong DB.
     *
     * @return array{items:\Illuminate\Support\Collection, lines:array, subtotal:int, voucher:?\App\Modules\Commerce\Models\Voucher, voucher_error:?string,
     *               discount:int, points_balance:int, points_max:int, points_used:int, points_discount:int, shipping:int, total:int, has_issue:bool}
     */
    public function summary(User $user, ?int $pointsRequested = 0): array
    {
        $cart = $this->cartFor($user);
        $items = $cart->items()->with('productVariant.product')->orderBy('id')->get();

        $lines = [];
        $hasIssue = false;
        foreach ($items as $item) {
            $variant = $item->productVariant;
            $sellable = $variant && $variant->active && $variant->product?->status === 'published';
            $item->issue = ! $sellable ? 'Sản phẩm đã ngừng bán' : ($variant->available() < $item->quantity ? ($variant->available() > 0 ? 'Chỉ còn '.$variant->available().' sản phẩm' : 'Hết hàng') : null);
            $hasIssue = $hasIssue || $item->issue !== null;
            if ($sellable) {
                $item->line_total = (int) $variant->price_vnd * (int) $item->quantity;
                $lines[] = ['product_id' => (int) $variant->product_id, 'line_total' => $item->line_total];
            } else {
                $item->line_total = 0;
            }
        }
        $subtotal = array_sum(array_column($lines, 'line_total'));

        $voucher = $this->vouchers->find($cart->voucher_code);
        $discount = 0;
        $voucherError = null;
        if ($cart->voucher_code && ! $voucher) {
            $voucherError = 'Mã giảm giá không tồn tại.';
        } elseif ($voucher && $lines) {
            try {
                $discount = $this->vouchers->discountFor($voucher, $user->id, $lines);
            } catch (CheckoutException $e) {
                $voucherError = $e->getMessage();
                $voucher = null;
            }
        }

        [$pointsUsed, $pointsDiscount, $pointsMax, $balance] = $this->pointsFor($user->id, $subtotal - $discount, (int) $pointsRequested);
        $shipping = $this->shippingFor($subtotal);

        return [
            'items' => $items, 'lines' => $lines, 'subtotal' => $subtotal,
            'voucher' => $voucher, 'voucher_error' => $voucherError, 'discount' => $discount,
            'points_balance' => $balance, 'points_max' => $pointsMax, 'points_used' => $pointsUsed, 'points_discount' => $pointsDiscount,
            'shipping' => $shipping, 'total' => max(0, $subtotal - $discount - $pointsDiscount) + $shipping,
            'has_issue' => $hasIssue,
        ];
    }

    public function shippingFor(int $subtotal): int
    {
        if ($subtotal <= 0 || $subtotal >= (int) config('commerce.shipping.free_from_vnd')) {
            return 0;
        }

        return (int) config('commerce.shipping.flat_fee_vnd');
    }

    /** @return array{0:int,1:int,2:int,3:int} [điểm dùng, tiền giảm, điểm tối đa dùng được, số dư] */
    public function pointsFor(int $userId, int $payableGoods, int $requested): array
    {
        $value = (int) config('commerce.points.redeem_value_vnd');
        $balance = $this->points->balance($userId);
        $cap = intdiv(max(0, $payableGoods) * (int) config('commerce.points.max_redeem_percent'), 100);
        $max = min($balance, intdiv($cap, max(1, $value)));
        $used = max(0, min($requested, $max));

        return [$used, $used * $value, $max, $balance];
    }
}
