<?php
/* Sitemap động: /sitemap.xml được .htaccess trỏ về file này. Dùng site_url trong config nếu có. */
require __DIR__ . '/includes/helpers.php';
$paths = ['', 'gioi-thieu/', 'tri-an-care/', 'dong-ho-gs206/', 'tri-an-store/', 'tri-an-complex/', 'mo-hinh-kinh-doanh/', 'nha-dau-tu/', 'lien-he/'];
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paths as $path) {
    echo '  <url><loc>' . e(absolute_url($path)) . '</loc></url>' . "\n";
}
echo '</urlset>' . "\n";
