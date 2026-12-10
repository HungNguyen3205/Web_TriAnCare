<?php
/*
| Khởi tạo dùng chung. Mỗi trang: require helpers.php -> đặt $page -> require header.php ... footer.php
| Tương thích PHP 7.4 trở lên. Không có include theo tham số URL.
*/

define('SITE_ROOT', dirname(__DIR__));

$GLOBALS['site'] = require SITE_ROOT . '/config/site.php';

function site(string $key, $default = null)
{
    $value = $GLOBALS['site'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Đường dẫn gốc của website tính từ document root: "/" hoặc "/thu-muc-con/". */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configured = trim((string) site('base_path', ''));
    if ($configured !== '') {
        return $base = '/' . trim($configured, '/') . ($configured === '/' ? '' : '/');
    }
    $root = str_replace('\\', '/', (string) realpath(SITE_ROOT));
    $doc = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $relative = '';
    if ($doc !== '' && stripos($root, $doc) === 0) {
        $relative = trim(substr($root, strlen($doc)), '/');
    }
    return $base = $relative === '' ? '/' : '/' . $relative . '/';
}

/** Link nội bộ: url('giai-phap/') */
function url(string $path = ''): string
{
    return base_path() . ltrim($path, '/');
}

/** File tĩnh kèm phiên bản theo thời điểm sửa để tránh cache cũ. */
function asset(string $path): string
{
    $file = SITE_ROOT . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return base_path() . 'assets/' . ltrim($path, '/') . $version;
}

/** URL tuyệt đối: dùng site_url đã cấu hình; nếu chưa có thì lấy theo request hiện tại. */
function absolute_url(string $path = ''): string
{
    $configured = rtrim((string) site('site_url', ''), '/');
    if ($configured !== '') {
        return $configured . '/' . ltrim($path, '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return ($https ? 'https' : 'http') . '://' . $host . url($path);
}

/** Icon Lucide inline từ includes/icons (chỉ tên file cố định trong source). */
function icon(string $name, string $class = 'icon'): string
{
    static $cache = [];
    $name = preg_replace('/[^a-z0-9\-]/', '', $name);
    if (!isset($cache[$name])) {
        $file = __DIR__ . '/icons/' . $name . '.svg';
        $cache[$name] = is_file($file) ? trim((string) file_get_contents($file)) : '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/></svg>';
    }
    // Chỉ bỏ class/width/height ở thẻ <svg> mở đầu; giữ nguyên thuộc tính của các hình con (rect, circle...).
    return preg_replace_callback('/^<svg\b[^>]*>/', function ($m) use ($class) {
        $tag = preg_replace('/\s(class|width|height)="[^"]*"/', '', $m[0]);
        return preg_replace('/^<svg/', '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"', $tag, 1);
    }, $cache[$name], 1);
}

function articles(): array
{
    static $items = null;
    return $items ?? ($items = require SITE_ROOT . '/content/articles.php');
}

function article(string $slug): ?array
{
    foreach (articles() as $item) {
        if ($item['slug'] === $slug) {
            return $item;
        }
    }
    return null;
}

function format_date(string $ymd): string
{
    $time = strtotime($ymd);
    return $time ? date('d/m/Y', $time) : $ymd;
}

/** Khối kêu gọi liên hệ dùng lại ở cuối các trang. */
function cta_band(string $title = 'Bạn muốn tìm hiểu DANAVA Care cho gia đình mình?', string $text = 'Trao đổi với chúng tôi về nhu cầu của gia đình hoặc đơn vị bạn. Đội ngũ tư vấn sẽ giải thích định hướng giải pháp và thiết bị phù hợp.'): void
{
    require __DIR__ . '/parts/cta.php';
}

function render_article(string $slug): void
{
    $article = article($slug);
    if ($article === null) {
        http_response_code(404);
        require SITE_ROOT . '/404.php';
        return;
    }
    require __DIR__ . '/parts/article.php';
}
