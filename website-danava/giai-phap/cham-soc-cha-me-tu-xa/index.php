<?php
require dirname(__DIR__, 2) . '/includes/helpers.php';
$page = [
    'key' => 'giai-phap',
    'path' => 'giai-phap/cham-soc-cha-me-tu-xa/',
    'title' => 'Chăm sóc cha mẹ từ xa',
    'description' => 'Cách DANAVA Care định hướng giúp con cái ở xa quan tâm cha mẹ: nắm thông tin, chia việc giữa anh chị em và giữ liên lạc, cùng những giới hạn cần biết.',
    'breadcrumbs' => [['Giải pháp', 'giai-phap/'], ['Chăm sóc cha mẹ từ xa', '']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Giải pháp cho gia đình</p>
            <h1>Chăm sóc cha mẹ từ xa</h1>
            <p class="lead">Ở xa không có nghĩa là đứng ngoài. Giải pháp này dành cho những người con muốn quan tâm cha mẹ đều đặn hơn mà không làm cha mẹ thấy bị kiểm soát.</p>
            <div class="hero-actions"><a class="btn btn-primary" href="<?= e(url('lien-he/')) ?>">Nhận tư vấn</a></div>
        </div>
        <div class="card" style="background:var(--gradient);color:#fff;border:0">
            <?= icon('quote', 'icon cover-icon') ?>
            <p style="font-size:1.3rem;font-weight:600;line-height:1.45;margin-top:12px">“Mẹ lúc nào cũng nói mẹ khỏe. Tôi chỉ mong biết khi nào thì nên về.”</p>
            <p style="opacity:.85;margin:0">Một tình huống quen thuộc mà giải pháp hướng đến — câu minh họa, không phải lời chứng thực của khách hàng.</p>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container prose" style="max-width:820px">
        <h2>Bối cảnh</h2>
        <p>Nhiều gia đình hiện nay sống ở hai, ba nơi khác nhau. Cha mẹ quen tự lo, ngại làm phiền con. Con cái bận rộn, thương cha mẹ nhưng thông tin có được chỉ là vài câu qua điện thoại. Khi có việc, cả nhà mới vội vàng hỏi nhau: thuốc đang uống là gì, lần khám gần nhất bác sĩ dặn sao.</p>
        <p>Bối cảnh ấy đang phổ biến hơn. Bài viết của UNFPA Việt Nam ngày 10/02/2026 cho biết khoảng 99% người cao tuổi phụ thuộc vào sự chăm sóc của gia đình, và phụ nữ gánh phần lớn công việc này. <a href="<?= e(url('tin-tuc/phoi-hop-quan-tam-cha-me-khi-song-xa/')) ?>">Đọc thêm về cách gia đình phối hợp</a>.</p>
        <h2>Gia đình thường cần gì</h2>
        <ul>
            <li><strong>Biết tình hình chung</strong> mà không phải hỏi dồn: các chỉ số cha mẹ có đo, đo lúc nào, bằng gì.</li>
            <li><strong>Không quên việc:</strong> giờ thuốc, ngày tái khám, ai đưa đi.</li>
            <li><strong>Chia việc công bằng</strong> giữa anh chị em và người chăm sóc tại chỗ.</li>
            <li><strong>Có cách liên lạc nhanh</strong> khi cha mẹ cần trợ giúp.</li>
        </ul>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Cách phối hợp</p><h2>Một ngày với DANAVA Care, theo định hướng</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="tag">Buổi sáng</span><h3 style="margin-top:14px">Cha mẹ đo và xác nhận thuốc</h3><p class="muted">Cha mẹ đeo đồng hồ hoặc tự ghi chỉ số. Lời nhắc thuốc hiện đúng giờ, chỉ cần một chạm để xác nhận.</p></div>
            <div class="card reveal"><span class="tag">Trong ngày</span><h3 style="margin-top:14px">Con cái xem tổng quan</h3><p class="muted">Người con mở ứng dụng lúc nghỉ trưa, thấy thông tin mới nhất kèm thời điểm ghi nhận, và những việc còn dang dở.</p></div>
            <div class="card reveal"><span class="tag">Khi cần</span><h3 style="margin-top:14px">Cả nhà cùng biết ai đang lo</h3><p class="muted">Lịch khám, việc lấy thuốc được giao rõ người. Khi có việc gấp, mọi người biết ai đã nhận hỗ trợ.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Tính năng liên quan</p>
            <h2>Những phần của sản phẩm phục vụ giải pháp này</h2>
            <ul class="feature-list">
                <li><?= icon('activity') ?><span><a href="<?= e(url('tinh-nang/#ho-so')) ?>">Hồ sơ và chỉ số sức khỏe</a> — thông tin tập trung, có lịch sử.</span></li>
                <li><?= icon('users') ?><span><a href="<?= e(url('tinh-nang/#nguoi-than')) ?>">Kết nối người thân</a> — chia sẻ theo từng quyền.</span></li>
                <li><?= icon('pill') ?><span><a href="<?= e(url('tinh-nang/#nhac-thuoc')) ?>">Nhắc thuốc và lịch chăm sóc</a> — việc cần nhớ trong ngày.</span></li>
                <li><?= icon('watch') ?><span><a href="<?= e(url('thiet-bi/gs206/')) ?>">Đồng hồ GS206</a> — thiết bị đồng hành có nút SOS gọi nhanh.</span></li>
            </ul>
        </div>
        <div class="reveal">
            <h3>Giá trị và giới hạn</h3>
            <p class="muted">Giải pháp giúp gia đình nắm thông tin và phối hợp tốt hơn. Nó không thay thế việc về thăm, không thay thế bác sĩ, và không phải dịch vụ cấp cứu.</p>
            <div class="note"><?= icon('triangle-alert') ?><p>Khi cha mẹ có dấu hiệu nguy cấp, hãy gọi ngay số cấp cứu tại địa phương hoặc đưa đến cơ sở y tế gần nhất. Thông báo qua ứng dụng phụ thuộc mạng và thiết bị nên không bảo đảm đến tức thì.</p></div>
        </div>
    </div>
</section>
<?php
cta_band('Bạn đang chăm sóc cha mẹ từ xa?', 'Hãy kể hoàn cảnh của gia đình, chúng tôi sẽ giới thiệu phương án và thiết bị phù hợp.');
require SITE_ROOT . '/includes/footer.php';
