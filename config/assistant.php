<?php

/*
| Cấu hình ANNA Care. Khóa API và endpoint thật nằm ở provider_configurations.settings (mã hóa),
| KHÔNG nằm ở đây, không nằm trong JavaScript.
*/

return [

    // Phiên bản system prompt, lưu kèm từng tin trả lời để audit.
    'prompt_version' => '2026-12-a',

    // Chống SSRF: HttpChatProvider chỉ gọi tới host HTTPS thuộc danh sách này.
    // Quản trị thêm host qua biến môi trường, không nhập URL tùy ý trên giao diện.
    'allowed_hosts' => array_values(array_filter(array_map('trim', explode(',', (string) env('ASSISTANT_ALLOWED_HOSTS', 'api.anthropic.com,api.openai.com'))))),

    // Timeout ngắn hơn giới hạn PHP của shared hosting; không để request treo.
    'timeout_seconds' => (int) env('ASSISTANT_TIMEOUT_SECONDS', 20),
    'connect_timeout_seconds' => 5,

    'max_input_chars' => 2000,
    'max_history_messages' => 12,
    'max_output_tokens' => 700,

    // Giới hạn tần suất theo người dùng (ngoài quota theo gói).
    'rate_per_minute' => 8,

    'knowledge_results' => 3,
    'knowledge_excerpt_chars' => 900,

    /*
    | Cụm từ gợi ý tình huống khẩn. Kiểm tra TRƯỚC khi gọi provider; khi khớp, ANNA không
    | trò chuyện như thường mà hướng tới liên hệ trợ giúp/SOS. Danh sách này là lưới an toàn
    | về giao tiếp, không phải công cụ chẩn đoán và không thay luồng SOS/rule đã duyệt.
    */
    'emergency_phrases' => [
        'đau ngực', 'tức ngực', 'khó thở', 'không thở được', 'ngạt thở', 'ngất', 'bất tỉnh', 'hôn mê',
        'bị ngã', 'té ngã', 'vừa ngã', 'ngã rồi', 'không dậy được', 'co giật', 'méo miệng', 'liệt nửa người',
        'yếu nửa người', 'nói ngọng đột ngột', 'chảy máu nhiều', 'nôn ra máu', 'đột quỵ', 'nhồi máu',
        'muốn chết', 'tự tử', 'tự sát', 'không muốn sống', 'kết thúc cuộc đời', 'cấp cứu', 'cứu tôi', 'cứu với',
        'uống quá liều', 'ngộ độc',
    ],

    // Gợi ý mở đầu hội thoại.
    'suggestions' => [
        'Tóm tắt chỉ số tuần này giúp tôi',
        'Giúp tôi chuẩn bị câu hỏi cho buổi khám sắp tới',
        'mmHg trong huyết áp nghĩa là gì?',
        'Gợi ý vài hoạt động nhẹ buổi sáng',
    ],
];
