<?php
/* Khung trang bài viết. Biến $article do render_article() cung cấp. */
$page = [
    'key' => 'tin-tuc',
    'path' => 'tin-tuc/' . $article['slug'] . '/',
    'title' => $article['title'],
    'description' => $article['summary'],
    'og_type' => 'article',
    'breadcrumbs' => [['Tin tức & kiến thức', 'tin-tuc/'], [$article['title'], '']],
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['title'],
        'description' => $article['summary'],
        'datePublished' => $article['date'],
        'author' => ['@type' => 'Organization', 'name' => $article['author']],
        'publisher' => ['@type' => 'Organization', 'name' => site('company')],
    ],
];
require SITE_ROOT . '/includes/header.php';
$related = array_values(array_filter(articles(), function ($item) use ($article) {
    return $item['slug'] !== $article['slug'];
}));
?>
<article class="article">
    <header class="container article-head">
        <p class="eyebrow"><?= e($article['category']) ?></p>
        <h1><?= e($article['title']) ?></h1>
        <p class="article-meta"><?= e($article['author']) ?> · <time datetime="<?= e($article['date']) ?>"><?= e(format_date($article['date'])) ?></time> · <?= (int) $article['minutes'] ?> phút đọc</p>
    </header>
    <div class="container"><div class="article-cover tone-<?= e($article['tone']) ?>" role="img" aria-label="<?= e($article['cover_alt']) ?>"><?= icon($article['icon'], 'icon cover-icon') ?></div></div>
    <div class="container article-body prose">
        <p class="lead"><?= e($article['summary']) ?></p>
        <?= $article['body'] /* HTML do biên tập viên soạn trong content/articles.php */ ?>
<?php if (!empty($article['sources'])): ?>
        <h2>Nguồn tham khảo</h2>
        <ul>
<?php foreach ($article['sources'] as [$sourceName, $sourceUrl]): ?>
            <li><a href="<?= e($sourceUrl) ?>" target="_blank" rel="noopener nofollow"><?= e($sourceName) ?></a></li>
<?php endforeach; ?>
        </ul>
        <p class="muted" style="font-size:.92rem">Các nguồn được truy cập ngày 10/12/2026. Việc dẫn nguồn không có nghĩa các tổ chức này chứng nhận hay hợp tác với DANAVA Care.</p>
<?php endif; ?>
        <p class="article-note"><?= icon('info') ?> Nội dung mang tính giới thiệu và kiến thức phổ thông, không thay thế tư vấn của bác sĩ hoặc nhân viên y tế.</p>
    </div>
</article>

<section class="section">
    <div class="container">
        <h2 class="section-title">Bài viết liên quan</h2>
        <div class="card-grid two">
<?php foreach ($related as $item): ?>
            <a class="post-card" href="<?= e(url('tin-tuc/' . $item['slug'] . '/')) ?>">
                <span class="post-thumb tone-<?= e($item['tone']) ?>"><?= icon($item['icon'], 'icon cover-icon') ?></span>
                <span class="post-body"><span class="tag"><?= e($item['category']) ?></span><strong><?= e($item['title']) ?></strong><span class="muted"><?= e($item['summary']) ?></span></span>
            </a>
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php
cta_band('Cần trao đổi thêm về nhu cầu của gia đình?', 'Liên hệ để được giới thiệu định hướng giải pháp và thiết bị đồng hành.');
require SITE_ROOT . '/includes/footer.php';
