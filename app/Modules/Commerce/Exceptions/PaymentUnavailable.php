<?php

namespace App\Modules\Commerce\Exceptions;

use RuntimeException;

/** Chưa có cổng thanh toán được cấu hình: báo đúng lý do, không giả lập thành công. */
class PaymentUnavailable extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Hệ thống chưa cấu hình cổng thanh toán trực tuyến nên chưa nhận thanh toán online. Vui lòng liên hệ hỗ trợ.');
    }
}
