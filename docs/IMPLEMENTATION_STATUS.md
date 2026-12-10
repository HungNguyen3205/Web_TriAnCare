# IMPLEMENTATION_STATUS — DANAVA Care

Cập nhật: 10/12/2026. Trạng thái THẬT, không tô vẽ. Phiên làm việc dừng do chạm giới hạn sử dụng của mô hình
khi 5 nhóm module đang viết dở. **Sản phẩm CHƯA hoàn thành; chưa có gói ZIP cPanel.**

## Môi trường đã dùng
- Laravel 13 + Livewire 4 + Tailwind 4 (Vite 8), PHP 8.3.37 portable tại `.tools/php83` (XAMPP chỉ có PHP 8.2).
- MariaDB 10.4.32 của XAMPP chạy instance riêng cổng 3307, data ở `.tools/mariadb-data` (không đụng dữ liệu XAMPP).
- Hai PDF tham chiếu KHÔNG có trên máy; chỉ dùng phần tóm tắt trong prompt.
- Chưa có cPanel thật: chưa kiểm thử gì trên cPanel.

## Đã chạy/kiểm thử
| Hạng mục | Ghi chú |
|---|---|
| Schema 133 bảng (12 migration) | `migrate:fresh` chạy trên MariaDB 10.4, InnoDB, utf8mb4_unicode_ci |
| 119 model khung | sinh từ schema bằng `scripts/dev/generate-models.php` |
| Phân quyền hồ sơ theo scope/consent (`CareAccess`) | 7 test pass trên MariaDB (`tests/Feature/Care/CareAccessTest.php`): chủ hồ sơ, người thân theo scope, đại diện chờ xác nhận, bác sĩ cần consent + phân công, cách ly tenant, thu hồi quyền, IDOR |
| Seeder hệ thống + demo lõi | role/permission, provider “chưa cấu hình”, 13 tài khoản demo, 3 hồ sơ, 2 tổ chức |
| Smoke test trang lõi (`tests/Feature/SmokeTest.php`, 4 test) | trang công khai/auth, tổng quan (placeholder), gia đình, liên hệ khẩn cấp, cài đặt, hồ sơ, MFA render 200; đăng nhập mật khẩu; lời mời cấp đúng scope và chỉ dùng một lần. Tổng cộng 11 test, 64 assertion pass trên MariaDB |
| Build asset production | `npm run build` (font Be Vietnam Pro tự host, không CDN) |

## Đã viết, mới qua smoke test HTTP — CHƯA kiểm thử bằng trình duyệt (giao diện, responsive, JS)
- Đăng nhập mật khẩu/OTP, đăng ký, khôi phục, xác thực hai lớp TOTP, đăng xuất, demo switcher.
- Onboarding 4 bước; tạo/sửa/chọn hồ sơ; khai nhận tư cách đại diện.
- Gia đình: lời mời link/QR dùng một lần, chấp nhận/từ chối, cấp/sửa/thu hồi quyền theo scope, lịch sử consent, thành viên nhóm, liên hệ khẩn cấp và thứ tự nhận cảnh báo.
- Cài đặt: tài khoản, hiển thị/trợ năng, đổi mật khẩu, phiên đăng nhập, MFA, yêu cầu xóa tài khoản (mới ghi nhận yêu cầu; job xử lý xóa CHƯA viết). OTP/đăng ký/khôi phục chưa có test riêng.
- Layout app / cổng theo vai trò / auth, design system, trang lỗi.

## Viết dở bởi các nhóm chạy nền — CHƯA review, CHƯA có route/giao diện, CHƯA test
Chỉ là mảnh service/model trong `app/Modules/{Measurements,Assistant,Clinical,Commerce,Loyalty,Messaging,Alerts}`
và 1 migration `2026_12_11_000400_community_create_assistant_action_proposals_table.php`.
Phải đọc lại toàn bộ trước khi dùng.

## CHƯA làm (placeholder hoặc chưa có gì)
- Trang tổng quan `/app` và “Hôm nay” (đang là placeholder), website công khai (placeholder); điều khoản/quyền riêng tư là bản nháp ngắn cần rà soát pháp lý.
- Toàn bộ giao diện + route của: chỉ số/biểu đồ/nhập tay, thiết bị/ingestion API/simulator, tài liệu, báo cáo PDF/CSV,
  SOS/incident/leo thang/outbox/cron, thuốc/lịch/tác vụ, thông báo, bác sĩ/đặt lịch/tin nhắn/video, ANNA, cộng đồng/thư viện/trò chơi,
  store/checkout/thanh toán sandbox/gói/điểm/CTV, cổng bác sĩ/điều phối/đối tác/admin, API `/api/v1`.
- PWA (`public/sw.js`, icon PNG), script đóng gói cPanel, ZIP, SQL bootstrap, các tài liệu cPanel/kiến trúc/FEATURE_MATRIX/TEST_RESULTS.

## Tích hợp cần SDK/tài khoản (chưa có cái nào được tích hợp thật)
GS206 (SDK/protocol hãng), SMS, Zalo OA/ZNS, cuộc gọi tự động, Web Push (VAPID), mô hình AI/TTS/STT, video WebRTC,
cổng thanh toán, OCR, SMTP production. Tất cả đang ở trạng thái `not_configured` trong `provider_configurations`.
