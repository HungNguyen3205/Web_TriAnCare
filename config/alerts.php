<?php

/*
| Cấu hình engine cảnh báo & nhắc lịch. Đây là tham số VẬN HÀNH, không phải ngưỡng y khoa.
| Ngưỡng đánh giá dữ liệu nằm ở alert_rule_versions (có phiên bản, nguồn, người duyệt).
*/

return [
    // Timeout HTTP tới provider (giây) — phải ngắn hơn giới hạn PHP/job.
    'provider_timeout_seconds' => 5,

    // Chính sách dự phòng khi DB chưa seed escalation_policies.
    'fallback_policy' => [
        'steps' => [
            ['level' => 1, 'targets' => 'primary', 'channels' => ['in_app', 'push'], 'fallback_channels' => ['email'], 'wait_seconds' => 120],
            ['level' => 2, 'targets' => 'backup', 'channels' => ['in_app', 'push', 'sms'], 'fallback_channels' => ['email'], 'wait_seconds' => 180],
            ['level' => 3, 'targets' => 'dispatch', 'channels' => ['in_app', 'call'], 'fallback_channels' => ['email'], 'wait_seconds' => 300],
        ],
        'max_escalations' => 2,
        'expire_after_seconds' => 7200,
    ],

    'outbox' => [
        'lease_seconds' => 60,
        'batch' => 25,
        'backoff_seconds' => [30, 120, 300, 900],
    ],

    'doses' => [
        'generate_days_ahead' => 2,
        'remind_window_minutes' => 60,   // không nhắc liều đã quá cũ
        'missed_after_minutes' => 120,   // quá giờ này mà chưa ghi nhận => "bỏ lỡ"
        'snooze_minutes' => [10, 30, 60],
    ],

    'tasks' => [
        'remind_before_minutes' => 60,
    ],

    'devices' => [
        'offline_after_hours' => 12,
        'low_battery_percent' => 15,
    ],

    'prune' => [
        'outbox_done_days' => 14,
        'read_notifications_days' => 180,
    ],
];
