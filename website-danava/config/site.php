<?php
/*
| Cấu hình chung của website. Sửa thông tin thương hiệu, liên hệ và menu TẠI ĐÂY.
*/
return [
    'name' => 'DANAVA Care',
    'company' => 'DANAVA Solutions',
    'tagline' => 'Gần bên người thân. An tâm mỗi ngày.',
    'assistant' => 'ANNA Care',

    // Domain chính thức, KHÔNG có dấu / ở cuối. Ví dụ: 'https://care.danava.com.vn'.
    // Để trống khi chưa chốt domain: website vẫn chạy, chỉ không in canonical/og:url cố định.
    'site_url' => '',

    // Chỉ điền khi tự động nhận diện thư mục con bị sai. Ví dụ: '/danava-care/'. Bình thường để trống.
    'base_path' => '',

    // Thông tin doanh nghiệp theo danava.com.vn (đối chiếu 10/12/2026).
    'legal' => [
        'name' => 'Công ty Cổ phần Giải pháp DANAVA',
        'tax_code' => '0401883105',
        'registered' => 'Sở KH&ĐT TP. Đà Nẵng cấp lần đầu 08/03/2018',
        'representative' => 'Ông Lê Tấn Thành — Founder & CEO',
    ],

    'contact' => [
        'hotline_display' => '0935 91 7677',
        'hotline_tel' => '+84935917677',
        'email' => 'hello@danava.vn',
        'company_url' => 'https://danava.com.vn/',
        'zalo_url' => 'https://zalo.me/2414102904298043993',   // Zalo chính thức của DANAVA Solutions
        'address' => '08 Đặng Vũ Hỷ, Phường An Hải, TP. Đà Nẵng',
        'map_url' => 'https://maps.google.com/?q=08+%C4%90%E1%BA%B7ng+V%C5%A9+H%E1%BB%B7,+An+H%E1%BA%A3i,+%C4%90%C3%A0+N%E1%BA%B5ng',
        'hours' => 'Thứ Hai – Thứ Bảy, 08:00 – 17:30 (nghỉ trưa 11:30 – 14:00)',
        'facebook_url' => 'https://www.facebook.com/danava.com.vn',
    ],

    // Menu chính: [nhãn, đường dẫn, khóa trang để tô sáng]
    'nav' => [
        ['Giới thiệu', 'gioi-thieu/', 'gioi-thieu'],
        ['Giải pháp', 'giai-phap/', 'giai-phap'],
        ['Tính năng', 'tinh-nang/', 'tinh-nang'],
        ['Thiết bị', 'thiet-bi/', 'thiet-bi'],
        ['Tin tức', 'tin-tuc/', 'tin-tuc'],
        ['Liên hệ', 'lien-he/', 'lien-he'],
    ],

    'footer_nav' => [
        'Khám phá' => [
            ['Giới thiệu', 'gioi-thieu/'],
            ['Giải pháp', 'giai-phap/'],
            ['Chăm sóc cha mẹ từ xa', 'giai-phap/cham-soc-cha-me-tu-xa/'],
            ['Tính năng', 'tinh-nang/'],
            ['Trợ lý ANNA Care', 'tinh-nang/tro-ly-anna-care/'],
        ],
        'Tìm hiểu thêm' => [
            ['Thiết bị', 'thiet-bi/'],
            ['Đồng hồ GS206', 'thiet-bi/gs206/'],
            ['Tin tức & kiến thức', 'tin-tuc/'],
            ['Câu hỏi thường gặp', 'cau-hoi-thuong-gap/'],
            ['Liên hệ', 'lien-he/'],
        ],
    ],
];
