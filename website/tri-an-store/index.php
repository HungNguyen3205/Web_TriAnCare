<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'store',
    'path' => 'tri-an-store/',
    'title' => 'Tri Ân Store — Affiliate & Dropship',
    'description' => 'Tri Ân Store: hệ thống bán hàng tích hợp với các sàn TMĐT, tích điểm & voucher, giới thiệu & hoa hồng cho sản phẩm chăm sóc sức khỏe người cao tuổi.',
    'breadcrumbs' => [['Tri Ân Store', 'tri-an-store/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Giải pháp của TRI ÂN</p>
        <h1>Tri Ân Store – Affiliate & Dropship: <span class="text-gradient">Tiện lợi & ưu đãi</span></h1>
        <p class="lead">Hệ thống bán hàng tích hợp với các sàn TMĐT, dễ dàng mua sắm các sản phẩm hỗ trợ chăm sóc sức khỏe người cao tuổi.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container card-grid">
        <div class="card reveal"><span class="icon-tile"><?= icon('shopping-bag') ?></span><h2 style="font-size:1.3rem">Tích hợp mua sắm</h2><p class="muted">Hệ thống bán hàng tích hợp với các sàn TMĐT, dễ dàng mua sắm các sản phẩm hỗ trợ chăm sóc sức khỏe người cao tuổi.</p></div>
        <div class="card reveal"><span class="icon-tile"><?= icon('gift') ?></span><h2 style="font-size:1.3rem">Tích điểm & voucher</h2><p class="muted">Tích lũy điểm thưởng, đổi voucher mua hàng, dịch vụ.</p></div>
        <div class="card reveal"><span class="icon-tile"><?= icon('hand-coins') ?></span><h2 style="font-size:1.3rem">Giới thiệu & hoa hồng</h2><p class="muted">Nhận hoa hồng khi giới thiệu thành viên mới tham gia.</p></div>
    </div>
</section>

<section class="section section-rose">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Affiliate Dropship</p>
            <h2>Mô hình phân phối</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Phân phối thiết bị y tế, thực phẩm hỗ trợ sức khoẻ.</span></li>
                <li><?= icon('check') ?><span>Người dùng giới thiệu, nhận hoa hồng.</span></li>
            </ul>
        </div>
        <div class="reveal">
            <h3>Nhóm sản phẩm</h3>
            <ul class="feature-list">
                <li><?= icon('heart-pulse') ?><span>Chăm sóc sức khoẻ cá nhân</span></li>
                <li><?= icon('footprints') ?><span>Hỗ trợ vận động & di chuyển</span></li>
                <li><?= icon('pill') ?><span>Vật tư y tế & chăm sóc hằng ngày</span></li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container card-grid two">
        <a class="card" href="<?= e(url('gioi-thieu/#tien-do')) ?>"><span class="icon-tile"><?= icon('activity') ?></span><h3>Tiến độ: Tri Ân Store 100%</h3><p class="muted">Xem tiến độ triển khai hệ thống công nghệ và đường dẫn ứng dụng.</p><span class="link-arrow">Xem tiến độ <?= icon('arrow-right') ?></span></a>
        <a class="card" href="<?= e(url('mo-hinh-kinh-doanh/#forecast-store')) ?>"><span class="icon-tile"><?= icon('chart-line') ?></span><h3>Forecast Tri Ân Store</h3><p class="muted">Dự báo nhà cung cấp, sản phẩm, CTV/đại lý và doanh thu 2025–2029.</p><span class="link-arrow">Xem dự báo <?= icon('arrow-right') ?></span></a>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
