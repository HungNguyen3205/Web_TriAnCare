<?php

namespace App\Modules\Commerce\Events;

use App\Modules\Commerce\Models\Payment;
use Illuminate\Foundation\Events\Dispatchable;

/** Phát đúng MỘT lần khi payment được hoàn (toàn phần). Bên nghe đảo sổ điểm/hoa hồng/quyền lợi/lịch hẹn. */
class PaymentRefunded
{
    use Dispatchable;

    public function __construct(public Payment $payment) {}
}
