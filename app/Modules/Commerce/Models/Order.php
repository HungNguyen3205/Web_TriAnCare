<?php

namespace App\Modules\Commerce\Models;

use App\Models\User;
use App\Modules\Loyalty\Models\ReferralCode;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasPublicUuid;

    protected $table = 'orders';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function referralCode(): BelongsTo
    {
        return $this->belongsTo(ReferralCode::class, 'referral_code_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function lines(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderLine::class, 'order_id');
    }

    public function reservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InventoryReservation::class, 'order_id');
    }

    public function returnRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReturnRequest::class, 'order_id');
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payment::class, 'payable_id')->where('payable_type', 'order');
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'paid', 'processing'], true);
    }

    public function statusLabel(): string
    {
        return [
            'pending' => 'Chờ thanh toán', 'paid' => 'Đã thanh toán', 'processing' => 'Đang chuẩn bị', 'shipped' => 'Đang giao',
            'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy', 'return_requested' => 'Yêu cầu đổi trả', 'returned' => 'Đã trả hàng', 'refunded' => 'Đã hoàn tiền',
        ][$this->status] ?? $this->status;
    }

    public function statusTone(): string
    {
        return [
            'pending' => 'warning', 'paid' => 'info', 'processing' => 'info', 'shipped' => 'info', 'delivered' => 'success',
            'cancelled' => 'neutral', 'return_requested' => 'warning', 'returned' => 'neutral', 'refunded' => 'neutral',
        ][$this->status] ?? 'neutral';
    }
}
