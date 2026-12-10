<?php

namespace App\Modules\Commerce\Services;

use App\Models\User;
use App\Modules\Commerce\Exceptions\CheckoutException;
use App\Modules\Commerce\Models\Address;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\InventoryReservation;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\OrderLine;
use App\Modules\Commerce\Models\ProductVariant;
use App\Modules\Loyalty\Services\PointsService;
use App\Modules\Loyalty\Services\ReferralService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        private CartService $carts,
        private VoucherService $vouchers,
        private PointsService $points,
        private ReferralService $referrals,
    ) {}

    public static function orderKey(User $user, string $clientKey): string
    {
        return 'ord_'.sha1($user->id.'|'.$clientKey);
    }

    /**
     * Tạo đơn từ giỏ hàng. Client chỉ gửi: địa chỉ, mã voucher, số điểm muốn dùng và idempotency key.
     * Giá, giảm giá, phí giao, tồn kho đều lấy/kiểm lại từ DB bên trong transaction có khóa dòng.
     *
     * @throws CheckoutException
     */
    public function place(User $user, Address $address, int $pointsRequested, string $clientKey, ?string $note = null): Order
    {
        if ((int) $address->user_id !== (int) $user->id) {
            throw new CheckoutException('Địa chỉ giao hàng không hợp lệ.');
        }

        $key = self::orderKey($user, $clientKey);
        if ($existing = Order::where('idempotency_key', $key)->first()) {
            return $existing;
        }

        try {
            return DB::transaction(function () use ($user, $address, $pointsRequested, $key, $note) {
                $cart = $this->carts->cartFor($user);
                $items = CartItem::where('cart_id', $cart->id)->orderBy('product_variant_id')->get();
                if ($items->isEmpty()) {
                    throw new CheckoutException('Giỏ hàng đang trống.');
                }

                // Khóa các biến thể theo thứ tự id cố định để tránh deadlock và bán quá tồn kho.
                $variants = ProductVariant::whereIn('id', $items->pluck('product_variant_id'))
                    ->orderBy('id')->lockForUpdate()->with('product')->get()->keyBy('id');

                $lines = [];
                foreach ($items as $item) {
                    $variant = $variants->get($item->product_variant_id);
                    if (! $variant || ! $variant->active || $variant->product?->status !== 'published') {
                        throw new CheckoutException('Một sản phẩm trong giỏ đã ngừng bán. Vui lòng kiểm tra lại giỏ hàng.');
                    }
                    $quantity = (int) $item->quantity;
                    if ($quantity < 1 || $quantity > (int) config('commerce.max_quantity_per_line')) {
                        throw new CheckoutException('Số lượng không hợp lệ.');
                    }
                    if ($variant->available() < $quantity) {
                        throw new CheckoutException($variant->available() > 0
                            ? "“{$variant->product->name}” chỉ còn {$variant->available()} sản phẩm."
                            : "“{$variant->product->name}” vừa hết hàng.");
                    }
                    $lines[] = [
                        'variant' => $variant, 'quantity' => $quantity,
                        'product_id' => (int) $variant->product_id,
                        'line_total' => (int) $variant->price_vnd * $quantity,
                    ];
                }
                $subtotal = array_sum(array_column($lines, 'line_total'));
                $shipping = $this->carts->shippingFor($subtotal);

                $order = Order::create([
                    'code' => $this->newCode(),
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'subtotal_vnd' => $subtotal,
                    'shipping_vnd' => $shipping,
                    'total_vnd' => $subtotal + $shipping,
                    'shipping_address' => [
                        'recipient_name' => $address->recipient_name, 'phone' => $address->phone, 'line' => $address->line,
                        'ward' => $address->ward, 'district' => $address->district, 'province' => $address->province,
                    ],
                    'referral_code_id' => $this->referrals->codeForOrder($user)?->id,
                    'note' => $note ? mb_substr($note, 0, 500) : null,
                    'idempotency_key' => $key,
                    'is_demo' => (bool) $user->is_demo,
                ]);

                $expiresAt = now()->addMinutes((int) config('commerce.reservation_ttl_minutes'));
                foreach ($lines as $line) {
                    /** @var ProductVariant $variant */
                    $variant = $line['variant'];
                    OrderLine::create([
                        'order_id' => $order->id, 'product_variant_id' => $variant->id,
                        'product_name' => $variant->product->name, 'variant_name' => $variant->name, 'sku' => $variant->sku,
                        'unit_price_vnd' => $variant->price_vnd, 'quantity' => $line['quantity'], 'line_total_vnd' => $line['line_total'],
                    ]);
                    InventoryReservation::create([
                        'product_variant_id' => $variant->id, 'order_id' => $order->id,
                        'quantity' => $line['quantity'], 'status' => 'reserved', 'expires_at' => $expiresAt,
                    ]);
                    $variant->increment('reserved_quantity', $line['quantity']);
                }

                $discount = 0;
                $voucherId = null;
                if ($cart->voucher_code) {
                    $voucher = $this->vouchers->find($cart->voucher_code);
                    if (! $voucher) {
                        throw new CheckoutException('Mã giảm giá không tồn tại.');
                    }
                    $voucherLines = array_map(fn ($l) => ['product_id' => $l['product_id'], 'line_total' => $l['line_total']], $lines);
                    [, $discount] = $this->vouchers->redeemLocked($voucher->id, $user->id, $voucherLines, $order->id);
                    $voucherId = $voucher->id;
                }

                [$pointsUsed, $pointsDiscount] = $this->carts->pointsFor($user->id, $subtotal - $discount, $pointsRequested);
                if ($pointsUsed > 0) {
                    $this->points->record($user->id, -$pointsUsed, 'redeem', "Dùng điểm cho đơn {$order->code}", "order:{$order->id}:redeem", 'order', $order->id);
                }

                $order->update([
                    'voucher_id' => $voucherId,
                    'discount_vnd' => $discount,
                    'points_discount_vnd' => $pointsDiscount,
                    'total_vnd' => max(0, $subtotal - $discount - $pointsDiscount) + $shipping,
                ]);

                CartItem::where('cart_id', $cart->id)->delete();
                $cart->update(['voucher_code' => null]);

                return $order;
            });
        } catch (UniqueConstraintViolationException $e) {
            // Gửi trùng cùng idempotency key: trả về đơn đã tạo thay vì tạo đơn thứ hai.
            if ($existing = Order::where('idempotency_key', $key)->first()) {
                return $existing;
            }
            throw $e;
        }
    }

    private function newCode(): string
    {
        do {
            $code = 'DH'.now()->format('ymd').strtoupper(Str::random(5));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
