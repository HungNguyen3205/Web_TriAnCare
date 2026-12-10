<?php
/*
| Kiểm tra website giới thiệu: tải từng trang trong sitemap, rồi kiểm mọi link nội bộ và asset.
| Dùng: php scripts/site-check.php http://127.0.0.1:8090/        (chạy ở root)
|       php scripts/site-check.php http://127.0.0.1:8091/website/ (chạy ở thư mục con)
*/
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8090/', '/') . '/';
$origin = preg_replace('#^(https?://[^/]+).*$#', '$1', $base);

function fetch(string $url): array
{
    $context = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 10]]);
    $body = @file_get_contents($url, false, $context);
    preg_match('#\s(\d{3})\s#', $http_response_header[0] ?? '', $m);
    return [(int) ($m[1] ?? 0), (string) $body];
}

[$status, $xml] = fetch($base . 'sitemap.php');
preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);
$pages = $m[1];
echo "sitemap: HTTP {$status}, " . count($pages) . " URL\n";

$checked = [];
$errors = [];
$titles = [];
foreach ($pages as $page) {
    $page = html_entity_decode($page);
    [$status, $html] = fetch($page);
    if ($status !== 200) {
        $errors[] = "PAGE {$status} {$page}";
        continue;
    }
    preg_match('#<title>(.*?)</title>#s', $html, $t);
    preg_match('#<meta name="description" content="(.*?)"#s', $html, $d);
    $h1 = preg_match_all('#<h1[\s>]#', $html);
    $titles[$t[1] ?? ''][] = $page;
    if ($h1 !== 1) {
        $errors[] = "H1 x{$h1} {$page}";
    }
    if (empty($d[1])) {
        $errors[] = "NO DESCRIPTION {$page}";
    }
    // Tham số 2 (tùy chọn): danh sách từ cấm cách nhau bởi dấu phẩy, ví dụ "DANAVA,ANNA Care" khi kiểm website TRI ÂN.
    $extra = array_filter(explode(',', $argv[2] ?? ''));
    foreach (array_merge(['lorem', 'Lorem', 'href="#"', 'localhost', 'Notice:', 'Warning:', 'Fatal error'], $extra) as $bad) {
        if (strpos($html, $bad) !== false) {
            $errors[] = "FOUND '{$bad}' in {$page}";
        }
    }
    preg_match_all('#(?:href|src)="([^"]+)"#', $html, $links);
    foreach (array_unique($links[1]) as $link) {
        $link = html_entity_decode($link);
        if (preg_match('#^(mailto:|tel:|https?://(?!127\.0\.0\.1)|\#)#', $link)) {
            continue;
        }
        if ($link[0] === '/') {
            $target = $origin . $link;
        } elseif (strpos($link, 'http') === 0) {
            $target = $link;
        } else {
            $target = rtrim($page, '/') . '/' . $link; // link tương đối trong bài viết
        }
        $target = preg_replace('/#.*$/', '', $target);
        if (isset($checked[$target])) {
            continue;
        }
        [$code] = fetch($target);
        $checked[$target] = $code;
        if ($code !== 200) {
            $errors[] = "LINK {$code} {$target} (từ {$page})";
        }
    }
}
foreach ($titles as $title => $urls) {
    if (count($urls) > 1) {
        $errors[] = "DUPLICATE TITLE '{$title}'";
    }
}
[$notFound] = fetch($base . 'trang-khong-ton-tai/');
echo 'trang không tồn tại: HTTP ' . $notFound . "\n";
echo 'link/asset đã kiểm: ' . count($checked) . "\n";
echo $errors ? "LỖI:\n - " . implode("\n - ", $errors) . "\n" : "KHÔNG CÓ LỖI\n";
exit($errors ? 1 : 0);
