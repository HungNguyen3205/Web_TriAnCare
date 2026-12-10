<?php
/*
| Đầu trang dùng chung. Trang gọi cần đặt trước:
| $page = ['key' => 'giai-phap', 'path' => 'giai-phap/', 'title' => '...', 'description' => '...',
|          'breadcrumbs' => [['Giải pháp', 'giai-phap/']], 'og_type' => 'website', 'body_class' => ''];
*/
$page = $page ?? [];
$pageKey = $page['key'] ?? '';
$pagePath = $page['path'] ?? '';
$fullTitle = !empty($page['title']) ? $page['title'] . ' | ' . site('name') : site('name') . ' — ' . site('tagline');
$description = $page['description'] ?? 'TRI ÂN — nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi.';
$hasSiteUrl = trim((string) site('site_url', '')) !== '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($description) ?>">
<?php if (!empty($page['noindex'])): ?>
    <meta name="robots" content="noindex">
<?php endif; ?>
<?php if ($hasSiteUrl && empty($page['noindex'])): ?>
    <link rel="canonical" href="<?= e(absolute_url($pagePath)) ?>">
    <meta property="og:url" content="<?= e(absolute_url($pagePath)) ?>">
<?php endif; ?>
    <meta property="og:type" content="<?= e($page['og_type'] ?? 'website') ?>">
    <meta property="og:site_name" content="<?= e(site('name')) ?>">
    <meta property="og:locale" content="vi_VN">
    <meta property="og:title" content="<?= e($page['title'] ?? site('name')) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e(absolute_url('assets/images/og-image.jpg')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#F4516C">
    <link rel="icon" href="<?= e(asset('images/favicon.png')) ?>" type="image/png">
    <link rel="preload" href="<?= e(url('assets/fonts/be-vietnam-pro-vietnamese-400-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if (!empty($page['schema'])): ?>
    <script type="application/ld+json"><?= json_encode($page['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
</head>
<body class="<?= e($page['body_class'] ?? '') ?>">
<a class="skip-link" href="#noi-dung">Bỏ qua, tới nội dung chính</a>

<header class="site-header" data-header>
    <div class="container header-inner">
        <a class="logo" href="<?= e(url()) ?>" aria-label="<?= e(site('name')) ?> — Trang chủ">
            <?php require __DIR__ . '/parts/logo.php'; ?>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính" data-nav>
            <ul>
<?php foreach (site('nav') as [$label, $path, $key]): ?>
                <li><a href="<?= e(url($path)) ?>"<?= $pageKey === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
            <a class="btn btn-primary nav-cta" href="<?= e(url('lien-he/')) ?>">Liên hệ</a>
        </nav>

        <a class="btn btn-primary header-cta" href="<?= e(url('lien-he/')) ?>"><?= icon('phone') ?> Liên hệ</a>
        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" data-nav-toggle>
            <span class="sr-only">Mở menu</span>
            <span class="nav-toggle-bars" aria-hidden="true"></span>
        </button>
    </div>
</header>

<main id="noi-dung">
