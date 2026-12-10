<?php
if (!defined('SITE_ROOT')) {
    require __DIR__ . '/includes/helpers.php';
}
http_response_code(404);
$page = ['key' => '', 'path' => '', 'title' => 'Không tìm thấy trang', 'description' => 'Trang bạn tìm không tồn tại hoặc đã được chuyển.', 'noindex' => true];
require SITE_ROOT . '/includes/header.php';
?>
<section class="error-page">
    <div class="container">
        <p class="error-code">404</p>
        <h1 style="font-size:2rem">Không tìm thấy trang</h1>
        <p class="lead">Đường dẫn có thể đã thay đổi hoặc gõ chưa đúng.</p>
        <div class="hero-actions" style="justify-content:center">
            <a class="btn btn-primary" href="<?= e(url()) ?>">Về trang chủ</a>
            <a class="btn btn-secondary" href="<?= e(url('lien-he/')) ?>">Liên hệ</a>
        </div>
    </div>
</section>
<?php require SITE_ROOT . '/includes/footer.php';
