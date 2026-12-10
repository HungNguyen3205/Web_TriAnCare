# NEXT_STEPS — tiếp tục từ đây

Đọc `docs/IMPLEMENTATION_STATUS.md` và `docs/dev/CONVENTIONS.md` trước.

## Khởi động lại môi trường
```powershell
$root='d:\NamHung\Projects\Code\TriAnCare'; $php="$root\.tools\php83\php.exe"
# MariaDB riêng (cổng 3307)
Start-Process C:\xampp\mysql\bin\mysqld.exe -ArgumentList "--defaults-file=`"$root\.tools\mariadb-data\my.ini`"","--port=3307","--bind-address=127.0.0.1","--character-set-server=utf8mb4","--collation-server=utf8mb4_unicode_ci" -WindowStyle Hidden
& $php artisan migrate:fresh --seed     # DB danava_care, có dữ liệu demo (DANAVA_DEMO_MODE=true)
npm run build
& $php artisan serve                    # http://127.0.0.1:8000
$env:DB_DATABASE='danava_test_main'; & $php artisan test
```
Đăng nhập demo: thanh demo trên cùng → “Đổi vai trò demo”, hoặc `thanh@demo.danava.test` / `Demo@2026!`.

## Việc cần làm, theo thứ tự
1. Mở từng trang auth/onboarding/gia đình bằng trình duyệt và sửa lỗi.
2. **Review mã viết dở** trong `app/Modules/{Measurements,Assistant,Clinical,Commerce,Loyalty,Messaging,Alerts}`:
   giữ phần đúng, xóa phần thừa; kiểm migration `2026_12_11_000400_*`.
3. Làm lần lượt từng module theo đề bài đã soạn sẵn (phạm vi, tên route, hợp đồng giữa module) — nội dung năm đề bài
   nằm trong lịch sử phiên; tóm tắt: A sức khỏe/thiết bị/ingestion/báo cáo · B SOS/leo thang/outbox/cron/thuốc/điều phối ·
   C bác sĩ/đặt lịch/tin nhắn/video · D ANNA/cộng đồng/thư viện/trò chơi · E store/thanh toán sandbox/gói/điểm/CTV.
   Tên route phải khớp `config/navigation.php` (menu tự hiện khi route tồn tại).
4. Trang tổng quan + “Hôm nay”, website công khai, PWA (`public/sw.js` chỉ cache asset công khai, icon PNG).
5. Cổng admin (mục 18 của prompt), API `/api/v1` + OpenAPI, simulator QA 10 kịch bản.
6. Đóng gói: `scripts/package-cpanel`, biến thể split-root, SQL bootstrap, `.env.example` production,
   docs cPanel (DEPLOYMENT, NO_TERMINAL, CRON, RELEASE_AND_UPGRADE), ARCHITECTURE, FEATURE_MATRIX, TEST_RESULTS.

## Lưu ý kỹ thuật đã gặp
- MariaDB: cột `timestamp` NOT NULL thứ hai trong bảng bị lỗi default → dùng `dateTime`.
- Tên scope có dấu chấm (`metrics.view`) nên không đọc bằng `config('danava.scopes.metrics.view')`; dùng `config('danava.scopes')[$scope]`.
- Shell Windows chặn lệnh heredoc quá dài → tạo file bằng công cụ ghi file.
- `CLAUDE.md`/`AGENTS.md` ở gốc là file mẫu của Laravel (hướng dẫn cài Laravel Boost) — chưa áp dụng, nên thay bằng nội dung dự án.
