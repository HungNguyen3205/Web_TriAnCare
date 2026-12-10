<?php

return [

    'shipping' => [
        'flat_fee_vnd' => (int) env('COMMERCE_SHIPPING_FEE', 30000),
        'free_from_vnd' => (int) env('COMMERCE_FREE_SHIPPING_FROM', 1000000),
    ],

    // Giữ tồn kho cho đơn chờ thanh toán; quá hạn lệnh commerce:release-expired sẽ nhả.
    'reservation_ttl_minutes' => 30,

    'max_quantity_per_line' => 5,

    // Thời hạn yêu cầu đổi trả tính từ lúc thanh toán; cũng là thời điểm hoa hồng chuyển từ chờ sang xác nhận.
    'return_window_days' => 7,

    'points' => [
        // Điểm là ưu đãi khách hàng thân thiết: không phải tiền điện tử, không chuyển, không rút.
        'earn_per_vnd' => 1000,      // mỗi 1.000 đ thanh toán = 1 điểm
        'redeem_value_vnd' => 100,   // 1 điểm giảm 100 đ khi mua hàng
        'max_redeem_percent' => 20,  // tối đa 20% tạm tính
        'expire_months' => 12,
    ],

    'referral' => [
        'cookie' => 'danava_ref',
        'cookie_days' => 30,
        'default_rate_bps' => 500, // 5% mẫu, MỘT cấp
    ],

    'payment' => [
        'sandbox_secret' => env('PAYMENT_SANDBOX_SECRET'),
        // Từ chối webhook có timestamp lệch quá ngưỡng (chống replay).
        'webhook_tolerance_seconds' => 300,
        'webhook_payload_retention_days' => 30,
        'pending_expire_minutes' => 30,
    ],
];
