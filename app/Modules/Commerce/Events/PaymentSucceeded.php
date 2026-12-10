<?php

namespace App\Modules\Commerce\Events;

use App\Modules\Commerce\Models\Payment;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Phát đúng MỘT lần khi payment chuyển sang `paid` từ nguồn đáng tin cậy (webhook đã kiểm chữ ký/đối soát).
 * Bên nghe lọc theo $payment->payable_type: order | subscription | appointment.
 */
class PaymentSucceeded
{
    use Dispatchable;

    public function __construct(public Payment $payment) {}
}
