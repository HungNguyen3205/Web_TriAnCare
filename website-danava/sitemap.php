<?php
/* Sitemap động: /sitemap.xml được .htaccess trỏ về file này. Dùng site_url trong config nếu có. */
require __DIR__ . '/includes/helpers.php';
$paths = ['', 'gioi-thieu/', 'giai-phap/', 'giai-phap/cham-soc-cha-me-tu-xa/', 'tinh-nang/', 'tinh-nang/tro-ly-anna-care/', 'thiet-bi/', 'thiet-bi/gs206/', 'tin-tuc/', 'cau-hoi-thuong-gap/', 'lien-he/'];
foreach (articles() as $item) {
    $paths[] = 'tin-tuc/' . $item['slug'] . '/';
}
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paths as $path) {
    echo '  <url><loc>' . e(absolute_url($path)) . '</loc></url>' . "\n";
}
echo '</urlset>' . "\n";
