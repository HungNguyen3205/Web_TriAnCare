<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'giai-phap',
    'path' => 'giai-phap/',
    'title' => 'Giải pháp chăm sóc người thân từ xa',
    'description' => 'Các hướng phục vụ của DANAVA Care: gia đình có cha mẹ ở xa, người cao tuổi và người chăm sóc, đơn vị muốn tìm hiểu hợp tác.',
    'breadcrumbs' => [['Giải pháp', 'giai-phap/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Giải pháp</p>
        <h1>Mỗi gia đình một hoàn cảnh, <span class="text-gradient">một cách đồng hành</span></h1>
        <p class="lead">DANAVA Care định hướng phục vụ ba nhóm nhu cầu. Hãy chọn hoàn cảnh gần với bạn nhất để tìm hiểu cách tiếp cận.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container audience">
        <article class="reveal">
            <span class="icon-tile"><?= icon('heart-handshake') ?></span>
            <div>
                <span class="tag">Gia đình</span>
                <h2 style="font-size:1.5rem;margin-top:10px">Gia đình có cha mẹ ở xa</h2>
                <p class="muted"><strong>Nhu cầu:</strong> biết cha mẹ dạo này ra sao mà không phải hỏi dồn; chia việc giữa anh chị em. <strong>Lợi ích dự kiến:</strong> thông tin tập trung, lịch chăm sóc chung, người thân cùng nắm.</p>
            </div>
            <a class="btn btn-primary" href="<?= e(url('giai-phap/cham-soc-cha-me-tu-xa/')) ?>">Xem chi tiết</a>
        </article>
        <article class="reveal">
            <span class="icon-tile"><?= icon('user-round') ?></span>
            <div>
                <span class="tag">Người cao tuổi & người chăm sóc</span>
                <h2 style="font-size:1.5rem;margin-top:10px">Người lớn tuổi muốn tự chủ, người chăm sóc muốn bớt quên</h2>
                <p class="muted"><strong>Nhu cầu:</strong> nhớ giờ thuốc, lịch khám; có cách liên lạc nhanh. <strong>Cách tiếp cận:</strong> giao diện chữ lớn, ít thao tác; thiết bị đeo có nút gọi; nhắc việc trong ngày.</p>
            </div>
            <a class="btn btn-secondary" href="<?= e(url('tinh-nang/')) ?>">Xem tính năng</a>
        </article>
        <article class="reveal">
            <span class="icon-tile"><?= icon('handshake') ?></span>
            <div>
                <span class="tag">Hợp tác</span>
                <h2 style="font-size:1.5rem;margin-top:10px">Đơn vị muốn tìm hiểu hợp tác</h2>
                <p class="muted"><strong>Nhu cầu:</strong> phòng khám, cơ sở chăm sóc, đơn vị phân phối thiết bị muốn trao đổi hướng phối hợp. <strong>Cách tiếp cận:</strong> trao đổi trực tiếp để hiểu nhu cầu trước khi đề xuất.</p>
            </div>
            <a class="btn btn-secondary" href="<?= e(url('lien-he/')) ?>">Trao đổi hợp tác</a>
        </article>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Quy trình tư vấn</p>
            <h2>Ba bước đơn giản để bắt đầu</h2>
        </div>
        <ol class="steps">
            <li class="reveal"><h3>Trao đổi nhu cầu</h3><p class="muted">Bạn kể về hoàn cảnh gia đình hoặc đơn vị: ai cần được quan tâm, ai tham gia chăm sóc, điều gì đang khó.</p></li>
            <li class="reveal"><h3>Tìm hiểu giải pháp</h3><p class="muted">Chúng tôi giới thiệu định hướng tính năng và thiết bị liên quan, nói rõ phần nào đã sẵn sàng, phần nào đang phát triển.</p></li>
            <li class="reveal"><h3>Hướng dẫn phương án phù hợp</h3><p class="muted">Bạn nhận gợi ý phương án và các bước tiếp theo. Không ràng buộc mua hàng.</p></li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container card-grid two">
        <a class="card reveal" href="<?= e(url('tinh-nang/')) ?>"><span class="icon-tile"><?= icon('layout-grid') ?></span><h3>Các nhóm tính năng</h3><p class="muted">Hồ sơ sức khỏe, kết nối người thân, nhắc thuốc, SOS, ANNA Care và tư vấn chuyên môn.</p><span class="link-arrow">Xem trang Tính năng <?= icon('arrow-right') ?></span></a>
        <a class="card reveal" href="<?= e(url('thiet-bi/')) ?>"><span class="icon-tile"><?= icon('watch') ?></span><h3>Thiết bị đồng hành</h3><p class="muted">Vai trò của thiết bị đeo trong chăm sóc từ xa và thông tin về đồng hồ GS206.</p><span class="link-arrow">Xem trang Thiết bị <?= icon('arrow-right') ?></span></a>
    </div>
</section>
<?php
cta_band('Kể cho chúng tôi nghe hoàn cảnh của gia đình bạn', 'Một cuộc trao đổi ngắn giúp xác định phương án phù hợp. Hotline là kênh tư vấn, không phải tổng đài cấp cứu.');
require SITE_ROOT . '/includes/footer.php';
