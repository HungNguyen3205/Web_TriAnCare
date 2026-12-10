<?php

/*
| Danh mục chỉ số. `technical_range` CHỈ là kiểm tra hợp lệ kỹ thuật khi nhập/nhận dữ liệu
| (loại bỏ giá trị vô lý do gõ nhầm/lỗi cảm biến) — KHÔNG phải ngưỡng lâm sàng.
| Ngưỡng đánh giá y khoa nằm ở alert_rule_versions, có phiên bản, nguồn và người duyệt.
|
| aggregation: instant  -> min/max/trung bình hợp lệ
|              cumulative -> tổng theo ngày lấy giá trị tích lũy cuối ngày của mỗi nguồn (không cộng dồn, không trung bình thành tổng)
|              session  -> theo phiên (giấc ngủ, ECG)
|              pair     -> cặp giá trị (huyết áp)
*/

return [
    'types' => [
        'heart_rate' => [
            'label' => 'Nhịp tim', 'unit' => 'bpm', 'icon' => 'heart-pulse', 'aggregation' => 'instant',
            'decimals' => 0, 'technical_range' => [20, 250], 'manual' => true, 'stale_after_hours' => 24,
        ],
        'spo2' => [
            'label' => 'Oxy trong máu (SpO2)', 'short' => 'SpO2', 'unit' => '%', 'icon' => 'droplet', 'aggregation' => 'instant',
            'decimals' => 0, 'technical_range' => [50, 100], 'manual' => true, 'stale_after_hours' => 24,
        ],
        'blood_pressure' => [
            'label' => 'Huyết áp', 'unit' => 'mmHg', 'icon' => 'stethoscope', 'aggregation' => 'pair',
            'decimals' => 0, 'technical_range' => ['systolic' => [50, 280], 'diastolic' => [30, 180]], 'manual' => true, 'stale_after_hours' => 48,
        ],
        'skin_temperature' => [
            'label' => 'Nhiệt độ bề mặt da', 'unit' => '°C', 'icon' => 'thermometer', 'aggregation' => 'instant',
            'decimals' => 1, 'technical_range' => [20, 45], 'manual' => false, 'stale_after_hours' => 24,
            'note' => 'Nhiệt độ da đo ở cổ tay, khác nhiệt độ cơ thể. Không dùng để kết luận sốt.',
        ],
        'body_temperature' => [
            'label' => 'Nhiệt độ cơ thể (nhiệt kế)', 'unit' => '°C', 'icon' => 'thermometer-sun', 'aggregation' => 'instant',
            'decimals' => 1, 'technical_range' => [30, 45], 'manual' => true, 'stale_after_hours' => 48,
            'units' => ['°C', '°F'],
        ],
        'blood_glucose' => [
            'label' => 'Đường huyết', 'unit' => 'mmol/L', 'icon' => 'test-tube', 'aggregation' => 'instant',
            'decimals' => 1, 'technical_range' => [1, 40], 'manual' => true, 'stale_after_hours' => 72,
            'units' => ['mmol/L', 'mg/dL'], 'contexts' => ['fasting', 'before_meal', 'after_meal', 'bedtime', 'random'],
            'note' => 'Nhập tay hoặc từ máy đo/CGM được tích hợp hợp lệ. GS206 chưa có bằng chứng hỗ trợ đo đường huyết.',
        ],
        'hrv' => [
            'label' => 'Biến thiên nhịp tim (HRV)', 'short' => 'HRV', 'unit' => 'ms', 'icon' => 'activity', 'aggregation' => 'instant',
            'decimals' => 0, 'technical_range' => [1, 400], 'manual' => false, 'stale_after_hours' => 48,
            'note' => 'Phương pháp tính do thiết bị cung cấp; không so sánh giữa các phương pháp khác nhau.',
        ],
        'stress' => [
            'label' => 'Mức căng thẳng (thang của thiết bị)', 'short' => 'Căng thẳng', 'unit' => 'điểm', 'icon' => 'brain', 'aggregation' => 'instant',
            'decimals' => 0, 'technical_range' => [0, 100], 'manual' => false, 'stale_after_hours' => 48,
            'note' => 'Chỉ số do thiết bị cung cấp theo thang đo của nhà sản xuất.',
        ],
        'respiratory_rate' => [
            'label' => 'Nhịp thở', 'unit' => 'lần/phút', 'icon' => 'wind', 'aggregation' => 'instant',
            'decimals' => 0, 'technical_range' => [4, 60], 'manual' => true, 'stale_after_hours' => 48,
        ],
        'steps' => [
            'label' => 'Bước chân', 'unit' => 'bước', 'icon' => 'footprints', 'aggregation' => 'cumulative',
            'decimals' => 0, 'technical_range' => [0, 100000], 'manual' => true, 'stale_after_hours' => 48,
        ],
        'sleep' => [
            'label' => 'Giấc ngủ', 'unit' => 'phút', 'icon' => 'moon', 'aggregation' => 'session',
            'decimals' => 0, 'technical_range' => [10, 1440], 'manual' => true, 'stale_after_hours' => 48,
        ],
        'ecg' => [
            'label' => 'Điện tim (ECG)', 'short' => 'ECG', 'unit' => null, 'icon' => 'audio-waveform', 'aggregation' => 'session',
            'decimals' => 0, 'technical_range' => null, 'manual' => false, 'stale_after_hours' => null,
            'note' => 'Phiên đo và tệp từ thiết bị. Ứng dụng không tự chẩn đoán từ đồ thị.',
        ],
        'weight' => [
            'label' => 'Cân nặng', 'unit' => 'kg', 'icon' => 'weight', 'aggregation' => 'instant',
            'decimals' => 1, 'technical_range' => [10, 300], 'manual' => true, 'stale_after_hours' => null,
        ],
    ],

    // Thứ tự hiển thị mặc định trên trang tổng quan.
    'dashboard' => ['heart_rate', 'spo2', 'blood_pressure', 'sleep'],

    'contexts' => [
        'resting' => 'Lúc nghỉ', 'after_exercise' => 'Sau vận động', 'morning' => 'Buổi sáng', 'evening' => 'Buổi tối',
        'fasting' => 'Lúc đói', 'before_meal' => 'Trước ăn', 'after_meal' => 'Sau ăn', 'bedtime' => 'Trước ngủ', 'random' => 'Bất kỳ',
        'unwell' => 'Khi thấy không khỏe',
    ],

    // Quy tắc ưu tiên khi nhiều nguồn có cùng chỉ số cùng thời điểm (minh bạch, hiển thị cho người dùng).
    'source_precedence' => ['device', 'platform_import', 'manual', 'simulator'],
];
