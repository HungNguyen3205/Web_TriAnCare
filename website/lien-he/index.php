<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'lien-he',
    'path' => 'lien-he/',
    'title' => 'Liên hệ TRI ÂN',
    'description' => 'Liên hệ TRI ÂN: Gia Bách – Founder & CEO. Hotline/Zalo 0941632899, email huongmin25@gmail.com, 15 Lạc Long Quân, phường Nam Phong, Thành phố Nam Định.',
    'breadcrumbs' => [['Liên hệ', 'lien-he/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Liên hệ</p>
            <h1>Thank you — <span class="text-gradient">hãy kết nối với TRI ÂN</span></h1>
            <p class="lead"><strong><?= e(site('contact.person')) ?></strong> · <?= e(site('contact.person_title')) ?></p>
        </div>
        <div style="text-align:center">
            <img src="<?= e(asset('images/logo-tri-an.png')) ?>" alt="Logo TRI ÂN" width="276" height="344" style="width:min(200px,50vw);height:auto">
            <p class="quote" style="font-size:1.2rem;margin-top:10px"><?= e(site('tagline')) ?></p>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container contact-grid">
        <a class="card contact-card primary" href="tel:<?= e(site('contact.hotline_tel')) ?>">
            <span class="icon-tile"><?= icon('phone-call') ?></span>
            <span class="muted">Hotline</span>
            <strong><?= e(site('contact.hotline_display')) ?></strong>
            <span class="link-arrow" style="color:#fff">Gọi ngay <?= icon('arrow-right') ?></span>
        </a>
        <a class="card contact-card" href="mailto:<?= e(site('contact.email')) ?>">
            <span class="icon-tile"><?= icon('mail') ?></span>
            <span class="muted">Email</span>
            <strong><?= e(site('contact.email')) ?></strong>
            <span class="link-arrow">Soạn email <?= icon('arrow-right') ?></span>
        </a>
        <a class="card contact-card" href="<?= e(site('contact.zalo_url')) ?>" target="_blank" rel="noopener">
            <span class="icon-tile"><?= icon('message-circle') ?></span>
            <span class="muted">Zalo</span>
            <strong><?= e(site('contact.zalo_display')) ?></strong>
            <span class="link-arrow">Nhắn Zalo <?= icon('arrow-up-right') ?></span>
        </a>
    </div>
    <div class="container" style="margin-top:22px">
        <div class="card" style="display:flex;gap:16px;align-items:flex-start">
            <span class="icon-tile" style="margin:0"><?= icon('map-pin') ?></span>
            <div><p class="muted" style="margin:0">Address</p><p style="margin:0;font-size:1.2rem;font-weight:600"><?= e(site('contact.address')) ?></p>
                <p style="margin:8px 0 0"><?= icon('globe') ?> <a href="<?= e(site('contact.company_url')) ?>" target="_blank" rel="noopener">triangroup.vn</a></p></div>
        </div>
    </div>
</section>
<?php require SITE_ROOT . '/includes/footer.php';
