<?php

namespace App\Modules\Commerce\Exceptions;

use RuntimeException;

/** Lỗi nghiệp vụ khi đặt hàng (hết hàng, voucher không hợp lệ…): thông điệp hiển thị được cho người dùng. */
class CheckoutException extends RuntimeException {}
