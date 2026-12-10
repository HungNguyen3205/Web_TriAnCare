<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'lien-he',
    'path' => 'lien-he/',
    'title' => 'Liên hệ tư vấn và hợp tác',
    'description' => 'Liên hệ DANAVA Care: hotline tư vấn 0935 91 7677, email hello@danava.vn, 08 Đặng Vũ Hỷ, Phường An Hải, TP. Đà Nẵng. Tư vấn giải pháp chăm sóc người thân từ xa, thiết bị và hợp tác.',
    'breadcrumbs' => [['Liên hệ', 'lien-he/']],
];
require SITE_ROOT . '/includes/header.php';
$subject = rawurlencode('Nhờ tư vấn về DANAVA Care');
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Liên hệ</p>
        <h1>Hãy kể cho chúng tôi <span class="text-gradient">về gia đình bạn</span></h1>
        <p class="lead">Dù bạn đang tìm cách quan tâm cha mẹ ở xa, muốn hỏi về thiết bị hay tìm hiểu hợp tác — chúng tôi sẵn lòng trao đổi.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container contact-grid">
        <a class="card contact-card primary" href="tel:<?= e(site('contact.hotline_tel')) ?>">
            <span class="icon-tile"><?= icon('phone') ?></span>
            <span class="muted">Hotline tư vấn</span>
            <strong><?= e(site('contact.hotline_display')) ?></strong>
            <span class="link-arrow" style="color:#fff">Gọi ngay <?= icon('arrow-right') ?></span>
        </a>
        <a class="card contact-card" href="mailto:<?= e(site('contact.email')) ?>?subject=<?= $subject ?>">
            <span class="icon-tile"><?= icon('mail') ?></span>
            <span class="muted">Email</span>
            <strong><?= e(site('contact.email')) ?></strong>
            <span class="link-arrow">Soạn email <?= icon('arrow-right') ?></span>
        </a>
        <a class="card contact-card" href="<?= e(site('contact.company_url')) ?>" target="_blank" rel="noopener">
            <span class="icon-tile"><?= icon('globe') ?></span>
            <span class="muted">Website công ty</span>
            <strong>danava.com.vn</strong>
            <span class="link-arrow">Mở website <?= icon('arrow-up-right') ?></span>
        </a>
<?php if (site('contact.zalo_url')): ?>
        <a class="card contact-card" href="<?= e(site('contact.zalo_url')) ?>" target="_blank" rel="noopener">
            <span class="icon-tile"><?= icon('message-circle') ?></span><span class="muted">Zalo DANAVA Solutions</span><strong>Nhắn Zalo</strong>
        </a>
<?php endif; ?>
    </div>
    <div class="container card-grid two" style="margin-top:22px">
        <div class="card">
            <span class="icon-tile"><?= icon('map-pin') ?></span>
            <h2 style="font-size:1.2rem">Văn phòng</h2>
            <p><?= e(site('contact.address')) ?></p>
            <p><a class="link-arrow" href="<?= e(site('contact.map_url')) ?>" target="_blank" rel="noopener">Xem trên Google Maps <?= icon('arrow-up-right') ?></a></p>
            <p class="muted" style="margin:0"><?= icon('clock') ?> Giờ tư vấn: <?= e(site('contact.hours')) ?>. Đây là giờ làm việc của doanh nghiệp, không phải lịch trực y tế.</p>
        </div>
        <div class="card">
            <span class="icon-tile"><?= icon('building-2') ?></span>
            <h2 style="font-size:1.2rem">Pháp nhân</h2>
            <p><strong><?= e(site('legal.name')) ?></strong><br>MST <?= e(site('legal.tax_code')) ?> · <?= e(site('legal.registered')) ?></p>
            <p class="muted" style="margin:0">Đại diện: <?= e(site('legal.representative')) ?></p>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container split">
        <div>
            <h2>Để buổi trao đổi hiệu quả</h2>
            <p class="muted">Khi gọi hoặc viết email, bạn có thể chia sẻ vài điều sau. Không cần gửi hồ sơ bệnh án hay kết quả xét nghiệm.</p>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Bạn đang quan tâm cho ai, người đó sống ở đâu so với bạn.</span></li>
                <li><?= icon('check') ?><span>Điều bạn thấy khó nhất hiện nay: nhắc thuốc, theo dõi chỉ số, liên lạc…</span></li>
                <li><?= icon('check') ?><span>Bạn muốn tìm hiểu ứng dụng, thiết bị hay hợp tác.</span></li>
            </ul>
        </div>
        <div class="card">
            <h3>Dành cho đơn vị hợp tác</h3>
            <p class="muted">Phòng khám, cơ sở chăm sóc, đơn vị phân phối thiết bị: vui lòng gửi email giới thiệu ngắn về đơn vị và mong muốn hợp tác.</p>
            <a class="btn btn-primary" href="mailto:<?= e(site('contact.email')) ?>?subject=<?= rawurlencode('Trao đổi hợp tác với DANAVA Care') ?>"><?= icon('mail') ?> Gửi email hợp tác</a>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="note"><?= icon('triangle-alert') ?><p>Hotline là kênh tư vấn sản phẩm, <strong>không phải tổng đài cấp cứu</strong>. Trong tình huống nguy cấp về sức khỏe, hãy gọi số cấp cứu tại địa phương.</p></div>
        <p style="margin-top:22px"><a class="link-arrow" href="<?= e(url('cau-hoi-thuong-gap/')) ?>">Xem câu hỏi thường gặp <?= icon('arrow-right') ?></a></p>
    </div>
</section>
<?php require SITE_ROOT . '/includes/footer.php';
