# DANAVA Care — Website giới thiệu: hướng dẫn cPanel

Website PHP template nhẹ, **không cần database, Composer, Node hay cron**. Mọi font, icon, CSS, JS nằm sẵn trong gói.

## 1. Yêu cầu
- PHP **7.4 trở lên** (đã chạy thử trên PHP 8.2 qua Apache và PHP 8.3). Apache hoặc LiteSpeed có `.htaccess` (mod_rewrite, mod_authz_core).
- Thư mục triển khai chính là nội dung gói ZIP: `index.php` phải nằm ngay cấp document root.

## 2. Chọn nơi đặt website
- Domain chính: `public_html/`. Subdomain/addon domain: thư mục document root mà cPanel hiển thị ở mục **Domains**.
- Chạy trong thư mục con (ví dụ `public_html/care/`) cũng được: website tự nhận đường dẫn gốc.

## 3. Sao lưu trước
Nếu thư mục đích đang có website, vào **File Manager → Compress** toàn bộ rồi tải bản nén về máy, hoặc dùng **Backup** của cPanel. Không ghi đè khi chưa có bản sao lưu.

## 4. Upload và giải nén
1. File Manager → vào document root → **Upload** file `DANAVA_Care_Website_Gioi_Thieu_cPanel.zip` → **Extract**.
2. Kiểm tra `index.php`, `.htaccess`, `assets/`, `includes/` nằm đúng cấp (bật **Settings → Show Hidden Files** để thấy `.htaccess`).
3. Nếu có `index.html`/`index.php` cũ: đổi tên thành `index.old.html` (khôi phục được) thay vì xóa. Nếu đã có `.htaccess` cũ, hãy gộp nội dung thay vì ghi đè.

## 5. Base URL, HTTPS và metadata
- Mở `config/site.php`:
  - `site_url`: điền domain thật khi đã chốt, ví dụ `https://care.danava.com.vn` (không có `/` cuối). Khi để trống, website vẫn chạy nhưng không in canonical/og:url cố định; sitemap dùng domain đang truy cập.
  - `base_path`: chỉ điền khi tự nhận thư mục con bị sai.
- Bật SSL (AutoSSL) trong cPanel và bật **Force HTTPS Redirect** ở mục Domains.
- Chạy trong thư mục con: sửa dòng `ErrorDocument 404 /404.php` trong `.htaccess` thành `/ten-thu-muc/404.php`.
- `robots.txt`: bỏ dấu `#` và điền domain thật ở dòng `Sitemap:`.

## 6. Kiểm tra sau khi upload
- Mở lần lượt các URL trong `PAGES.md`, bấm thử menu, breadcrumb, thẻ bài viết.
- Mở trực tiếp một trang sâu, ví dụ `/thiet-bi/gs206/`, rồi tải lại trang.
- Chữ tiếng Việt hiển thị đúng font; ảnh/icon không vỡ.
- Nút gọi (`tel:`) và email (`mailto:`) hoạt động trên điện thoại.
- Gõ một URL sai → thấy trang 404 theo thương hiệu.
- `/includes/helpers.php`, `/config/site.php` phải bị chặn (403).

## 7. Chỉnh sửa nội dung
| Muốn sửa | Sửa ở đâu |
|---|---|
| Hotline, email, Zalo, địa chỉ, menu, footer | `config/site.php` (Zalo/địa chỉ chỉ hiện khi điền) |
| Màu, font, bo góc | biến trong `:root` ở đầu `assets/css/style.css` |
| Nội dung một trang | file `index.php` trong thư mục của trang đó |
| Nhóm tính năng | mảng `$features` đầu file `tinh-nang/index.php` |
| Thông số GS206 | mảng `$specs` đầu file `thiet-bi/gs206/index.php` |
| Câu hỏi thường gặp | mảng `$faq` đầu file `cau-hoi-thuong-gap/index.php` |
| Thêm bài viết | thêm phần tử vào `content/articles.php`, tạo `tin-tuc/<slug>/index.php` (sao chép từ bài có sẵn, đổi slug). Trang danh sách, trang chủ và sitemap tự cập nhật |
| Header/footer | `includes/header.php`, `includes/footer.php` (dùng chung mọi trang) |
| Logo | `includes/parts/logo.php` (thay bằng logo gốc khi có) |
| Hình đồng hồ, mockup | `includes/parts/watch.php`, `includes/parts/phone.php`. Có ảnh GS206 thật (có quyền dùng) thì đặt vào `assets/images/` và thay trong `watch.php` |
| Icon | file SVG trong `includes/icons/` (bộ Lucide, giấy phép ISC) |

Không có bước build: sửa file là xong.

## 8. Giới hạn hiện tại
- Chưa có form liên hệ (chỉ gọi điện/email) — thêm form cần SMTP hoặc endpoint nhận dữ liệu thật.
- Ảnh GS206 cắt từ tài liệu thiết bị (cần xác nhận quyền dùng); giao diện ứng dụng là **mockup minh họa**; chưa có ảnh gia đình có bản quyền.
- Nguồn nội dung và danh sách dữ kiện cần xác nhận: xem `docs/danava-website/` trong mã nguồn dự án.
- Đã kiểm thử cục bộ trên Apache (XAMPP); **chưa triển khai trên cPanel thật**.
