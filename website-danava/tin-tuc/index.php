<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'tin-tuc',
    'path' => 'tin-tuc/',
    'title' => 'Tin tức & kiến thức',
    'description' => 'Bài viết giới thiệu DANAVA Care và kiến thức phổ thông về chăm sóc người thân, lựa chọn thiết bị theo dõi sức khỏe.',
    'breadcrumbs' => [['Tin tức & kiến thức', 'tin-tuc/']],
];
require SITE_ROOT . '/includes/header.php';
$items = articles();
$featured = $items[0];
$categories = array_values(array_unique(array_map(function ($item) { return $item['category']; }, $items)));
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Tin tức & kiến thức</p>
        <h1>Góc đọc cho gia đình</h1>
        <p class="lead">Bài giới thiệu sản phẩm và kiến thức phổ thông do đội ngũ DANAVA Care biên soạn.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <a class="post-card post-featured" href="<?= e(url('tin-tuc/' . $featured['slug'] . '/')) ?>">
            <span class="post-thumb tone-<?= e($featured['tone']) ?>"><?= icon($featured['icon'], 'icon cover-icon') ?></span>
            <span class="post-body"><span class="tag">Mới nhất · <?= e($featured['category']) ?></span><strong><?= e($featured['title']) ?></strong><span class="muted"><?= e($featured['summary']) ?></span><span class="link-arrow">Đọc bài <?= icon('arrow-right') ?></span></span>
        </a>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <h2 class="section-title">Tất cả bài viết</h2>
        <div class="filters" data-filters role="group" aria-label="Lọc theo chuyên mục">
            <button type="button" data-filter="all" aria-pressed="true">Tất cả</button>
<?php foreach ($categories as $category): ?>
            <button type="button" data-filter="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button>
<?php endforeach; ?>
        </div>
        <p class="sr-only" aria-live="polite" data-filter-status></p>
        <div class="card-grid">
<?php foreach ($items as $item): ?>
            <a class="post-card" data-category="<?= e($item['category']) ?>" href="<?= e(url('tin-tuc/' . $item['slug'] . '/')) ?>">
                <span class="post-thumb tone-<?= e($item['tone']) ?>"><?= icon($item['icon'], 'icon cover-icon') ?></span>
                <span class="post-body"><span class="tag"><?= e($item['category']) ?></span><strong><?= e($item['title']) ?></strong><span class="muted"><?= e($item['summary']) ?></span><span class="muted" style="font-size:.86rem"><?= e(format_date($item['date'])) ?> · <?= (int) $item['minutes'] ?> phút đọc</span></span>
            </a>
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
