<?php
/*
| Cấu hình chung của website TRI ÂN. Sửa thông tin thương hiệu, liên hệ và menu TẠI ĐÂY.
| Nội dung lấy theo tài liệu "TRI ÂN PITCH DESK" và "Giới thiệu GS206".
*/
return [
    'name' => 'TRI ÂN',
    'tagline' => 'Cùng bạn chăm sóc đấng sinh thành',
    // Đoạn giới thiệu ngắn dưới logo ở footer.
    'footer_about' => 'TRI ÂN CARE là ứng dụng kết nối đồng hồ thông minh, giúp theo dõi sức khỏe và chia sẻ với người thân.',

    // Domain chính thức, KHÔNG có dấu / ở cuối. Ví dụ: 'https://triangroup.vn'.
    // Để trống khi chưa chốt: website vẫn chạy, chỉ không in canonical/og:url cố định.
    'site_url' => 'https://triancare.danava.com.vn',

    // Chỉ điền khi tự động nhận diện thư mục con bị sai. Ví dụ: '/tri-an/'. Bình thường để trống.
    'base_path' => '',

    'contact' => [
        'person' => 'Gia Bách',
        'person_title' => 'Founder & CEO',
        'hotline_display' => '0941632899',
        'hotline_tel' => '+84941632899',
        'email' => 'huongmin25@gmail.com',
        'zalo_display' => '0941632899',
        'zalo_url' => 'https://zalo.me/0941632899',
        'address' => '15 Lạc Long Quân, phường Nam Phong, Thành phố Nam Định',
        'company_url' => 'https://triangroup.vn/',
    ],

    // Menu chính: [nhãn, đường dẫn, khóa trang để tô sáng]
    'nav' => [
        ['Đồng hồ GS206', 'dong-ho-gs206/', 'gs206'],
        ['Tri Ân Store', 'tri-an-store/', 'store'],
        ['Tri Ân Complex', 'tri-an-complex/', 'complex'],
        ['Kinh doanh', 'mo-hinh-kinh-doanh/', 'kinh-doanh'],
        ['Nhà đầu tư', 'nha-dau-tu/', 'dau-tu'],
    ],

    'footer_nav' => [
        'Hệ sinh thái' => [
            ['Tri Ân Care', 'tri-an-care/'],
            ['Đồng hồ GS206', 'dong-ho-gs206/'],
            ['Tri Ân Store', 'tri-an-store/'],
            ['Tri Ân Complex', 'tri-an-complex/'],
        ],
        'Về TRI ÂN' => [
            ['Giới thiệu', 'gioi-thieu/'],
            ['Mô hình kinh doanh', 'mo-hinh-kinh-doanh/'],
            ['Nhà đầu tư', 'nha-dau-tu/'],
            ['Liên hệ', 'lien-he/'],
        ],
    ],
];
