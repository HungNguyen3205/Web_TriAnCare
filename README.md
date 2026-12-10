# TRI ÂN / DANAVA Care — website giới thiệu

Repo chỉ chứa hai website giới thiệu dạng PHP template nhẹ: **không cần database, Composer, Node hay cron**.

| Thư mục | Website | Hướng dẫn triển khai |
|---|---|---|
| `website/` | TRI ÂN | `website/README_CPANEL.md` |
| `website-danava/` | DANAVA Care | `website-danava/README_CPANEL.md` |

Yêu cầu: PHP 7.4+ và Apache/LiteSpeed có `.htaccess`. Không có bước build: sửa file là xong.

## Chạy thử trên máy

```sh
php -S 127.0.0.1:8090 -t website
php -S 127.0.0.1:8091 -t website-danava
```

## Triển khai lên cPanel

Cách 1: clone repo lên hosting rồi trỏ document root của domain/subdomain vào thư mục website tương ứng.

Cách 2: đóng gói ZIP rồi upload và giải nén vào document root:

```sh
php scripts/package-website.php website TRI_AN_Website_cPanel.zip
php scripts/package-website.php website-danava DANAVA_Care_Website_Gioi_Thieu_cPanel.zip
```

File ZIP nằm trong `dist/`. Sau khi triển khai, điền domain thật vào `site_url` trong `config/site.php`.

## Kiểm tra link và asset

```sh
php scripts/site-check.php http://127.0.0.1:8090/
```
