<?php

return [

    /*
    | Thương hiệu mặc định. Quản trị có thể ghi đè trong bảng `settings`
    | (khóa brand.*) qua CMS; không rải cứng các giá trị này trong view.
    */
    'brand' => [
        'product_name' => env('DANAVA_PRODUCT_NAME', 'DANAVA Care'),
        'company_name' => env('DANAVA_COMPANY_NAME', 'DANAVA Solutions'),
        'assistant_name' => env('DANAVA_ASSISTANT_NAME', 'ANNA Care'),
        'tagline' => 'Gần bên người thân. An tâm mỗi ngày.',
        'support_email' => env('DANAVA_SUPPORT_EMAIL', 'hello@danava.vn'),
        'support_phone' => env('DANAVA_SUPPORT_PHONE', '0935 91 7677'),
        'company_url' => env('DANAVA_COMPANY_URL', 'https://danava.com.vn'),
    ],

    'display_timezone' => env('DANAVA_DISPLAY_TIMEZONE', 'Asia/Ho_Chi_Minh'),

    /*
    | Chế độ demo: bật demo switcher, hiển thị mã OTP mô phỏng có nhãn, cho phép
    | simulator. KHÔNG BAO GIỜ có hiệu lực khi APP_ENV=production
    | (xem App\Support\Demo::enabled()).
    */
    'demo_mode' => (bool) env('DANAVA_DEMO_MODE', false),

    'otp' => [
        'ttl_seconds' => 300,
        'max_attempts' => 5,
        'resend_cooldown_seconds' => 60,
        'max_sends_per_hour' => 5,
    ],

    'invitation_ttl_hours' => 72,
    'device_link_ttl_minutes' => 15,
    'share_link_default_hours' => 24,

    /*
    | Các scope chia sẻ hồ sơ. Mỗi scope là một quyền riêng; vào nhóm gia đình
    | KHÔNG mặc nhiên có tất cả. Vị trí và xuất dữ liệu luôn phải cấp riêng.
    */
    'scopes' => [
        'metrics.view' => ['label' => 'Xem chỉ số sức khỏe', 'hint' => 'Nhịp tim, huyết áp, SpO2, giấc ngủ…', 'sensitive' => false],
        'records.view' => ['label' => 'Xem hồ sơ và tài liệu', 'hint' => 'Bệnh sử, dị ứng, kết quả khám, đơn thuốc', 'sensitive' => true],
        'alerts.receive' => ['label' => 'Nhận cảnh báo và SOS', 'hint' => 'Được thông báo và tham gia hỗ trợ khi có sự việc', 'sensitive' => false],
        'medications.manage' => ['label' => 'Quản lý thuốc và lịch nhắc', 'hint' => 'Thêm, sửa lịch thuốc; ghi nhận liều', 'sensitive' => false],
        'tasks.manage' => ['label' => 'Quản lý lịch chăm sóc và tác vụ', 'hint' => 'Tạo, nhận và hoàn thành việc chăm sóc', 'sensitive' => false],
        'devices.manage' => ['label' => 'Quản lý thiết bị', 'hint' => 'Thêm, gỡ thiết bị và xem nhật ký đồng bộ', 'sensitive' => false],
        'appointments.manage' => ['label' => 'Đặt và quản lý lịch hẹn', 'hint' => 'Đặt, đổi, hủy lịch với bác sĩ', 'sensitive' => false],
        'profile.manage' => ['label' => 'Chỉnh sửa hồ sơ', 'hint' => 'Cập nhật thông tin cá nhân và liên hệ khẩn cấp', 'sensitive' => false],
        'location.view' => ['label' => 'Xem vị trí khi có sự việc', 'hint' => 'Chỉ kèm theo SOS khi có dữ liệu; không theo dõi nền', 'sensitive' => true],
        'data.export' => ['label' => 'Xuất dữ liệu', 'hint' => 'Tải báo cáo PDF/CSV của hồ sơ', 'sensitive' => true],
    ],

    // Gợi ý scope mặc định khi mời (người mời vẫn phải xác nhận từng mục).
    'scope_presets' => [
        'family_close' => ['metrics.view', 'alerts.receive', 'medications.manage', 'tasks.manage', 'appointments.manage'],
        'family_light' => ['metrics.view', 'alerts.receive'],
        'supporter' => ['alerts.receive'],
        'doctor' => ['metrics.view', 'records.view'],
    ],

    'uploads' => [
        'max_kb' => 8192,
        'mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'webp'],
    ],

    'ingestion' => [
        'max_batch' => 200,
        'rate_per_minute' => 60,
        'max_clock_skew_seconds' => 300,
        // Mẫu cũ hơn ngưỡng này là backfill: lưu lịch sử nhưng không tạo cảnh báo hiện tại.
        'backfill_after_minutes' => 30,
    ],

    'cron' => [
        // Chu kỳ cron thực tế của hosting (phút). Dùng để tính ngưỡng "hệ thống nền không chạy".
        'expected_interval_minutes' => (int) env('DANAVA_CRON_INTERVAL_MINUTES', 1),
        'worker_max_seconds' => (int) env('DANAVA_WORKER_MAX_SECONDS', 45),
    ],
];
