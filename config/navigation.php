<?php

/*
| Điều hướng theo khu vực. Mỗi mục: [nhãn, route name, icon (Lucide), pattern routeIs để tô sáng].
| Mục có route chưa đăng ký sẽ tự ẩn (Route::has), nên module có thể bật dần.
*/

return [

    // Người thân — bottom nav di động (tối đa 5) và nhóm chính của sidebar.
    'app_primary' => [
        ['Tổng quan', 'app.dashboard', 'house', 'app.dashboard'],
        ['Sức khỏe', 'app.health.index', 'heart-pulse', 'app.health.*'],
        ['Gia đình', 'app.family.index', 'users', 'app.family.*'],
        ['ANNA', 'app.assistant.index', 'bot-message-square', 'app.assistant.*'],
        ['Cá nhân', 'app.settings.index', 'user', 'app.settings.*'],
    ],

    // Người cao tuổi — ít lựa chọn, SOS luôn hiển thị riêng.
    'app_elder' => [
        ['Hôm nay', 'app.today', 'sun', 'app.today'],
        ['Nhắc thuốc', 'app.medications.index', 'pill', 'app.medications.*'],
        ['Gia đình', 'app.family.index', 'users', 'app.family.*'],
        ['ANNA', 'app.assistant.index', 'bot-message-square', 'app.assistant.*'],
    ],

    // Sidebar desktop + trang "Dịch vụ" trên di động.
    'app_sections' => [
        'Chăm sóc' => [
            ['Thuốc & lịch nhắc', 'app.medications.index', 'pill', 'app.medications.*'],
            ['Lịch chăm sóc', 'app.schedule.index', 'calendar-check', 'app.schedule.*'],
            ['Cảnh báo', 'app.incidents.index', 'siren', 'app.incidents.*'],
            ['Thiết bị', 'app.devices.index', 'watch', 'app.devices.*'],
            ['Hồ sơ & tài liệu', 'app.record.index', 'folder-heart', ['app.record.*', 'app.documents.*']],
            ['Báo cáo', 'app.reports.index', 'file-chart-column', 'app.reports.*'],
        ],
        'Bác sĩ' => [
            ['Bác sĩ & dịch vụ', 'app.doctors.index', 'stethoscope', 'app.doctors.*'],
            ['Lịch hẹn', 'app.appointments.index', 'calendar-clock', 'app.appointments.*'],
            ['Tin nhắn', 'app.inbox.index', 'messages-square', 'app.inbox.*'],
        ],
        'Sống vui' => [
            ['Cộng đồng', 'app.community.index', 'handshake', 'app.community.*'],
            ['Thư viện', 'app.library.index', 'book-open', 'app.library.*'],
            ['Sự kiện & lớp học', 'app.events.index', 'calendar-heart', 'app.events.*'],
            ['Trò chơi', 'app.games.index', 'puzzle', 'app.games.*'],
        ],
        'Dịch vụ' => [
            ['Cửa hàng', 'app.store.index', 'shopping-bag', ['app.store.*', 'app.cart.*']],
            ['Đơn hàng', 'app.orders.index', 'package', 'app.orders.*'],
            ['Gói thành viên', 'app.plans.index', 'crown', ['app.plans.*', 'app.subscription.*']],
            ['Điểm & voucher', 'app.rewards.index', 'gift', 'app.rewards.*'],
        ],
    ],

    'doctor' => [
        ['Tổng quan', 'doctor.dashboard', 'layout-dashboard', 'doctor.dashboard'],
        ['Người theo dõi', 'doctor.patients.index', 'users', 'doctor.patients.*'],
        ['Lịch hẹn', 'doctor.appointments.index', 'calendar-clock', 'doctor.appointments.*'],
        ['Lịch làm việc', 'doctor.availability.index', 'calendar-range', 'doctor.availability.*'],
        ['Tin nhắn', 'doctor.inbox.index', 'messages-square', 'doctor.inbox.*'],
        ['Báo cáo', 'doctor.reports.index', 'file-chart-column', 'doctor.reports.*'],
        ['Hồ sơ chuyên môn', 'doctor.profile.edit', 'badge-check', 'doctor.profile.*'],
    ],

    'dispatch' => [
        ['Tổng quan', 'dispatch.dashboard', 'layout-dashboard', 'dispatch.dashboard'],
        ['Vụ việc', 'dispatch.incidents.index', 'siren', 'dispatch.incidents.*'],
        ['Liên hệ hỗ trợ', 'dispatch.contacts.index', 'phone-call', 'dispatch.contacts.*'],
    ],

    'partner' => [
        ['Tổng quan', 'partner.dashboard', 'layout-dashboard', 'partner.dashboard'],
        ['Sản phẩm', 'partner.products.index', 'shopping-bag', 'partner.products.*'],
        ['Liên kết giới thiệu', 'partner.links.index', 'link', 'partner.links.*'],
        ['Đơn hàng', 'partner.orders.index', 'package', 'partner.orders.*'],
        ['Hoa hồng', 'partner.commissions.index', 'hand-coins', ['partner.commissions.*', 'partner.payouts.*']],
    ],

    // Admin: [nhãn, route, icon, pattern, permission cần có]
    'admin' => [
        'Vận hành' => [
            ['Tổng quan', 'admin.dashboard', 'layout-dashboard', 'admin.dashboard', null],
            ['Sức khỏe hệ thống', 'admin.system.health', 'activity', 'admin.system.*', 'platform.operate'],
            ['Cảnh báo & vụ việc', 'admin.incidents.index', 'siren', 'admin.incidents.*', 'alerts.manage'],
            ['Rule & leo thang', 'admin.rules.index', 'git-branch', ['admin.rules.*', 'admin.policies.*'], 'alerts.manage'],
        ],
        'Người dùng' => [
            ['Tài khoản', 'admin.users.index', 'users', 'admin.users.*', 'users.manage'],
            ['Hồ sơ & consent', 'admin.profiles.index', 'shield-check', 'admin.profiles.*', 'users.manage'],
            ['Tổ chức', 'admin.organizations.index', 'building-2', 'admin.organizations.*', 'platform.operate'],
            ['Bác sĩ & xác minh', 'admin.doctors.index', 'stethoscope', 'admin.doctors.*', 'clinical.manage'],
            ['Lịch hẹn & dịch vụ', 'admin.appointments.index', 'calendar-clock', ['admin.appointments.*', 'admin.services.*'], 'clinical.manage'],
        ],
        'Thiết bị' => [
            ['Model & capability', 'admin.device-models.index', 'watch', 'admin.device-models.*', 'devices.manage'],
            ['Thiết bị & đồng bộ', 'admin.devices.index', 'refresh-cw', 'admin.devices.*', 'devices.manage'],
        ],
        'Nội dung' => [
            ['Thư viện bài viết', 'admin.articles.index', 'book-open', 'admin.articles.*', 'content.manage'],
            ['Kiến thức ANNA', 'admin.knowledge.index', 'brain', 'admin.knowledge.*', 'content.manage'],
            ['Kiểm duyệt cộng đồng', 'admin.moderation.index', 'flag', 'admin.moderation.*', 'content.manage'],
            ['Sự kiện', 'admin.events.index', 'calendar-heart', 'admin.events.*', 'content.manage'],
        ],
        'Thương mại' => [
            ['Sản phẩm & kho', 'admin.products.index', 'shopping-bag', 'admin.products.*', 'commerce.manage'],
            ['Đơn hàng', 'admin.orders.index', 'package', 'admin.orders.*', 'commerce.manage'],
            ['Voucher & điểm', 'admin.vouchers.index', 'gift', 'admin.vouchers.*', 'commerce.manage'],
            ['Gói & subscription', 'admin.plans.index', 'crown', ['admin.plans.*', 'admin.subscriptions.*'], 'commerce.manage'],
            ['Thanh toán & đối soát', 'admin.payments.index', 'receipt', 'admin.payments.*', 'commerce.manage'],
            ['CTV & hoa hồng', 'admin.referrals.index', 'hand-coins', 'admin.referrals.*', 'commerce.manage'],
        ],
        'Nền tảng' => [
            ['Kênh & provider', 'admin.providers.index', 'plug', 'admin.providers.*', 'platform.operate'],
            ['Mẫu thông báo', 'admin.templates.index', 'mail', 'admin.templates.*', 'platform.operate'],
            ['Thương hiệu & cờ tính năng', 'admin.settings.index', 'sliders-horizontal', 'admin.settings.*', 'platform.operate'],
            ['Audit & truy cập', 'admin.audit.index', 'scroll-text', 'admin.audit.*', 'platform.audit'],
            ['Yêu cầu xuất/xóa', 'admin.privacy.index', 'file-lock-2', 'admin.privacy.*', 'platform.audit'],
            ['Simulator QA', 'admin.simulator.index', 'flask-conical', 'admin.simulator.*', 'platform.operate'],
        ],
    ],
];
