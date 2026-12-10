# Quy ước phát triển DANAVA Care

Tài liệu ngắn cho người (và AI) tiếp tục phát triển dự án.

## Môi trường cục bộ

- PHP 8.3: `.tools/php83/php.exe` (bản portable; XAMPP chỉ có PHP 8.2 nên không dùng cho Laravel 13).
- Composer: `.tools/php83/php.exe C:\ProgramData\ComposerSetup\bin\composer.phar <lệnh>`.
- MariaDB thử nghiệm: cổng **3307**, user `root` không mật khẩu, data ở `.tools/mariadb-data` (tách khỏi XAMPP).
- DB phát triển chính: `danava_care`. Test: `danava_care_test` (hoặc ghi đè `DB_DATABASE`).
- Build asset: `npm run build` (đồng bộ icon Lucide + Vite). Server production không cần Node.

## Cấu trúc

- `app/Modules/<Domain>/{Models,Services,Http/Controllers,Jobs,Events,Listeners,Console}`; `<Domain>ServiceProvider.php` (tự đăng ký).
- Route: `routes/modules/<module>.php` (web) và `routes/api/<module>.php` (tiền tố `/api/v1`, tên `api.v1.*`). Tự nạp.
- View: `resources/views/<khu vực>/<module>/…`; component dùng chung ở `resources/views/components/{layouts,ui,app,brand}`.
- JS theo module: `resources/js/modules/<module>.js`, đăng ký Alpine component trong sự kiện `alpine:init`.
- Seeder: `database/seeders/System/<X>SystemSeeder.php` (dữ liệu tham chiếu, an toàn cho production) và `database/seeders/Demo/<X>DemoSeeder.php` (chỉ chạy khi demo).

## Quy tắc bắt buộc

1. **Quyền**: mọi truy cập hồ sơ đi qua `care_access()` (`authorize`, `can`, `profileIds`) hoặc middleware `scope:<scope>`. Không tin ID/tenant từ client. Cổng theo vai trò dùng middleware `area:<doctor|dispatch|partner|admin|platform>`.
2. **Thời gian**: lưu UTC, hiển thị qua `fmt_time()`, `fmt_relative()`, `fmt_day()`, `local_time()`.
3. **Tiền**: số nguyên đồng (`*_vnd`), hiển thị bằng `vnd()`. Không dùng float.
4. **Dữ liệu thiếu**: `null`, hiển thị “—”/trạng thái trung thực. Không điền 0, không vẽ dữ liệu giả.
5. **Mô phỏng**: mọi dữ liệu/kênh mô phỏng có `is_demo`/`is_simulated` và nhãn trên giao diện. Dịch vụ chưa có credentials hiển thị “Chưa cấu hình”.
6. **Audit**: thao tác xem/sửa/chia sẻ dữ liệu nhạy cảm gọi `audit('hành_động', $model, [meta không chứa PHI])`.
7. **Thông báo**: `app(Notifier::class)->send($user, $category, $title, $body, $url, $options)`.
8. **Giao diện**: dùng class của design system (`btn`, `card`, `badge-*`, `input`, `table`, …) và `<x-icon name="…">` (Lucide). Tiếng Việt, câu ngắn, một hành động chính mỗi màn hình. Sau khi dùng icon mới, chạy `npm run icons`.
9. **Test**: feature test trên MariaDB với `RefreshDatabase` + `Tests\Concerns\SeedsCoreDemo`.

## Tài khoản demo (chỉ môi trường demo)

Xem `App\Support\Demo`. Mật khẩu chung cho tài khoản `is_demo`: `Demo@2026!`. Demo switcher ở thanh trên cùng.
