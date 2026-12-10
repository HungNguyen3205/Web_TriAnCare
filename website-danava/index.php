<?php
require __DIR__ . '/includes/helpers.php';
$page = [
    'key' => 'home',
    'path' => '',
    'title' => 'Chăm sóc người thân từ xa cho gia đình Việt',
    'description' => 'DANAVA Care hướng đến việc giúp gia đình quan tâm, theo dõi và phối hợp chăm sóc người thân từ xa, kết hợp thông tin sức khỏe, thiết bị thông minh và công cụ hỗ trợ.',
];
require __DIR__ . '/includes/header.php';
$latest = array_slice(articles(), 0, 3);
?>
<section class="hero">
    <div class="container split">
        <div>
            <p class="eyebrow">DANAVA Care · Công nghệ chăm sóc gia đình</p>
            <h1>Gần bên người thân. <span class="text-gradient">An tâm mỗi ngày.</span></h1>
            <p class="lead">DANAVA Care hướng đến việc giúp gia đình quan tâm, theo dõi và phối hợp chăm sóc người thân từ xa — kết hợp thông tin sức khỏe, thiết bị thông minh và các công cụ hỗ trợ trong một trải nghiệm dễ tiếp cận.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('lien-he/')) ?>">Nhận tư vấn <?= icon('arrow-right') ?></a>
                <a class="btn btn-secondary" href="<?= e(url('giai-phap/')) ?>">Tìm hiểu giải pháp</a>
            </div>
            <ul class="hero-points">
                <li><?= icon('heart-handshake') ?> Dành cho gia đình có cha mẹ lớn tuổi</li>
                <li><?= icon('watch') ?> Thiết bị đồng hành GS206</li>
                <li><?= icon('sparkles') ?> Trợ lý ANNA Care</li>
            </ul>
        </div>
        <div class="hero-visual">
            <span class="blob" aria-hidden="true"></span>
            <div class="float-card fc-1" aria-hidden="true"><?= icon('users') ?><div>Cả nhà cùng theo dõi<small>Mỗi người một phần việc</small></div></div>
            <?php require __DIR__ . '/includes/parts/phone.php'; ?>
            <div class="float-card fc-2" aria-hidden="true"><?= icon('calendar-check') ?><div>Lịch chăm sóc<small>Việc cần nhớ trong ngày</small></div></div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">DANAVA Care là gì</p>
            <h2>Một cách nhẹ nhàng hơn để quan tâm cha mẹ khi ở xa</h2>
        </div>
        <div class="reveal">
            <p>Con cái đi làm xa, cha mẹ ở quê hoặc sống riêng — sự quan tâm thường dừng lại ở những cuộc gọi vội. DANAVA Care là sản phẩm do DANAVA Solutions phát triển, định hướng gom những thông tin quan trọng về sức khỏe và sinh hoạt của người thân vào một nơi, để cả gia đình cùng nắm và cùng chia việc.</p>
            <a class="link-arrow" href="<?= e(url('gioi-thieu/')) ?>">Xem giới thiệu <?= icon('arrow-right') ?></a>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="benefits">
            <div class="reveal"><p class="num">01</p><h3>Dễ theo dõi</h3><p class="muted">Thông tin trình bày rõ ràng, kèm nguồn và thời điểm ghi nhận, để người không rành công nghệ vẫn đọc được.</p></div>
            <div class="reveal"><p class="num">02</p><h3>Gắn kết người thân</h3><p class="muted">Anh chị em cùng nhìn một bức tranh chung thay vì hỏi nhau qua nhiều nhóm chat rời rạc.</p></div>
            <div class="reveal"><p class="num">03</p><h3>Chủ động phối hợp</h3><p class="muted">Lịch thuốc, lịch khám và việc cần làm được sắp xếp để mỗi người biết phần của mình.</p></div>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Giải pháp và tính năng</p>
            <h2>Những phần chính của DANAVA Care</h2>
            <p class="muted">Các nhóm nội dung dưới đây là định hướng sản phẩm. Mỗi phần có trang riêng để bạn tìm hiểu kỹ hơn.</p>
        </div>
        <div class="card-grid">
            <a class="card reveal" href="<?= e(url('giai-phap/cham-soc-cha-me-tu-xa/')) ?>"><span class="icon-tile"><?= icon('heart-handshake') ?></span><h3>Chăm sóc cha mẹ từ xa</h3><p class="muted">Bối cảnh, nhu cầu và cách gia đình phối hợp khi không sống cùng nhau.</p></a>
            <a class="card reveal" href="<?= e(url('tinh-nang/')) ?>"><span class="icon-tile"><?= icon('activity') ?></span><h3>Hồ sơ và chỉ số sức khỏe</h3><p class="muted">Thông tin tập trung, có lịch sử, trình bày dễ hiểu cho cả nhà.</p></a>
            <a class="card reveal" href="<?= e(url('tinh-nang/tro-ly-anna-care/')) ?>"><span class="icon-tile"><?= icon('sparkles') ?></span><h3>Trợ lý ANNA Care</h3><p class="muted">Định hướng trợ lý thông tin và trò chuyện thân thiện, không thay bác sĩ.</p></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split reverse">
        <div class="reveal" style="display:flex;justify-content:center"><?php $phoneVariant = 'chat'; require __DIR__ . '/includes/parts/phone.php'; ?></div>
        <div class="reveal">
            <p class="eyebrow">Xem trước giao diện</p>
            <h2>Thiết kế cho cả con cái bận rộn lẫn cha mẹ lớn tuổi</h2>
            <p class="muted">Chữ lớn, ít thao tác, màu sắc ấm. Hình bên là giao diện minh họa với dữ liệu mẫu nhằm thể hiện định hướng trải nghiệm, không phải ứng dụng đang vận hành trên website này.</p>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Tổng quan trong một màn hình: ai, chỉ số gì, đo lúc nào.</span></li>
                <li><?= icon('check') ?><span>Lịch thuốc và lịch hẹn trong ngày.</span></li>
                <li><?= icon('check') ?><span>Trò chuyện với ANNA Care để hỏi thông tin phổ thông.</span></li>
            </ul>
            <p style="margin-top:22px"><a class="link-arrow" href="<?= e(url('tinh-nang/')) ?>">Xem các nhóm tính năng <?= icon('arrow-right') ?></a></p>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Thiết bị đồng hành</p>
            <h2>Đồng hồ GS206</h2>
            <p class="lead">Theo tài liệu thiết bị, GS206 có gọi 4G bằng Nano SIM, nút SOS gọi nhanh, đo huyết áp bằng túi khí cổ tay cùng nhịp tim, SpO2, ECG, nhiệt độ da và giấc ngủ.</p>
            <div class="note"><?= icon('info') ?><p>Thông tin trích từ tài liệu giới thiệu thiết bị. Tài liệu ghi sản phẩm không phải thiết bị y tế; chỉ số mang tính tham khảo.</p></div>
            <p style="margin-top:24px"><a class="btn btn-light" href="<?= e(url('thiet-bi/gs206/')) ?>">Xem chi tiết thiết bị <?= icon('arrow-right') ?></a></p>
        </div>
        <div class="reveal"><?php require __DIR__ . '/includes/parts/watch.php'; ?></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Tin tức & kiến thức</p>
            <h2>Bài viết mới</h2>
        </div>
        <div class="card-grid">
<?php foreach ($latest as $item): ?>
            <a class="post-card reveal" href="<?= e(url('tin-tuc/' . $item['slug'] . '/')) ?>">
                <span class="post-thumb tone-<?= e($item['tone']) ?>"><?= icon($item['icon'], 'icon cover-icon') ?></span>
                <span class="post-body"><span class="tag"><?= e($item['category']) ?></span><strong><?= e($item['title']) ?></strong><span class="muted"><?= e($item['summary']) ?></span></span>
            </a>
<?php endforeach; ?>
        </div>
        <p style="margin-top:28px"><a class="link-arrow" href="<?= e(url('tin-tuc/')) ?>">Xem tất cả bài viết <?= icon('arrow-right') ?></a></p>
    </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/footer.php';
