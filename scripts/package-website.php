<?php
/* Đóng gói website giới thiệu thành ZIP cho cPanel (index.php nằm ở cấp gốc của ZIP), rồi kiểm tra gói.
   Dùng: php scripts/package-website.php */
$root = dirname(__DIR__);
// Dùng: php scripts/package-website.php [thư-mục-nguồn] [tên-zip]
$source = $root . '/' . ($argv[1] ?? 'website');
$target = $root . '/dist/' . ($argv[2] ?? 'TRI_AN_Website_cPanel.zip');
@mkdir(dirname($target), 0777, true);
@unlink($target);
$zip = new ZipArchive;
$zip->open($target, ZipArchive::CREATE) === true or exit("Không tạo được ZIP\n");
$count = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
    if (preg_match('#(^|/)(\.env|\.git|node_modules|.*\.(bak|log|zip))#', $relative)) {
        continue;
    }
    $zip->addFile($file->getPathname(), $relative);
    $count++;
}
$zip->close();

$check = new ZipArchive;
$check->open($target);
$names = [];
for ($i = 0; $i < $check->numFiles; $i++) {
    $names[] = $check->getNameIndex($i);
}
$check->close();
$required = ['index.php', '.htaccess', '404.php', 'sitemap.php', 'robots.txt', 'config/site.php', 'includes/header.php', 'assets/css/style.css', 'assets/js/main.js', 'assets/fonts/be-vietnam-pro-vietnamese-400-normal.woff2', 'README_CPANEL.md', 'PAGES.md'];
$missing = array_diff($required, $names);
echo "ZIP: {$target}\nSố file: {$count}, dung lượng: " . round(filesize($target) / 1024) . " KB\nSHA-256: " . hash_file('sha256', $target) . "\n";
echo $missing ? 'THIẾU: ' . implode(', ', $missing) . "\n" : "Đủ các file bắt buộc; index.php ở cấp gốc.\n";
exit($missing ? 1 : 0);
