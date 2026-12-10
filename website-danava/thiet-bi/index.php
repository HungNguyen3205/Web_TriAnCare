<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'thiet-bi',
    'path' => 'thiet-bi/',
    'title' => 'Thiết bị đồng hành',
    'description' => 'Vai trò của thiết bị đeo trong định hướng chăm sóc từ xa của DANAVA Care và giới thiệu đồng hồ GS206 theo tài liệu thiết bị.',
    'breadcrumbs' => [['Thiết bị', 'thiet-bi/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Thiết bị</p>
        <h1>Thiết bị đeo: <span class="text-gradient">cầu nối giữa cha mẹ và cả nhà</span></h1>
        <p class="lead">Trong định hướng chăm sóc từ xa, thiết bị đeo giúp ghi nhận chỉ số đều đặn hơn và cho người lớn tuổi một cách liên lạc nhanh ngay trên cổ tay.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="benefits">
            <div><p class="num">Ghi nhận</p><h3>Đều đặn, ít phải nhớ</h3><p class="muted">Đeo trên tay thay cho việc tự ghi sổ mỗi ngày.</p></div>
            <div><p class="num">Liên lạc</p><h3>Gọi nhanh khi cần</h3><p class="muted">Nút gọi trên đồng hồ gần hơn chiếc điện thoại để quên trong phòng.</p></div>
            <div><p class="num">Tham khảo</p><h3>Không thay thiết bị y tế</h3><p class="muted">Chỉ số từ thiết bị đeo tiêu dùng là thông tin tham khảo cho gia đình và bác sĩ.</p></div>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container split">
        <div class="reveal"><?php require SITE_ROOT . '/includes/parts/watch.php'; ?></div>
        <div class="reveal">
            <span class="tag">Thiết bị đang giới thiệu</span>
            <h2 style="margin-top:14px">Đồng hồ GS206</h2>
            <p class="lead">Đồng hồ thông minh có gọi 4G độc lập bằng Nano SIM và nút SOS gọi nhanh; theo tài liệu thiết bị có đo huyết áp bằng túi khí, nhịp tim, SpO2, ECG, nhiệt độ da và giấc ngủ.</p>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Màn hình AMOLED 1,56 inch, giao diện tiếng Việt</span></li>
                <li><?= icon('check') ?><span>Pin 390 mAh, thời gian dùng được nêu 3–7 ngày</span></li>
                <li><?= icon('check') ?><span>Dây silicon (đen, đỏ, xanh) hoặc dây da (đen, nâu)</span></li>
                <li><?= icon('check') ?><span>Giá và phân phối: liên hệ để tìm hiểu</span></li>
            </ul>
            <div class="hero-actions">
                <a class="btn btn-light" href="<?= e(url('thiet-bi/gs206/')) ?>">Xem chi tiết GS206 <?= icon('arrow-right') ?></a>
                <a class="btn btn-outline-light" href="<?= e(url('lien-he/')) ?>">Tư vấn thiết bị</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container faq" style="max-width:860px">
        <h2 class="section-title">Câu hỏi về thiết bị</h2>
        <details><summary>Có bắt buộc phải mua thiết bị mới dùng được DANAVA Care không?</summary><div><p>Định hướng sản phẩm cho phép gia đình bắt đầu bằng việc ghi chép tay. Thiết bị là lựa chọn bổ sung để việc ghi nhận đều đặn hơn.</p></div></details>
        <details><summary>Dữ liệu từ GS206 đã vào được ứng dụng DANAVA Care chưa?</summary><div><p>Việc đồng hồ đo được một chỉ số và việc DANAVA Care nhận được dữ liệu đó là hai chuyện khác nhau. Phần tích hợp phụ thuộc tài liệu kỹ thuật của hãng và đang được làm việc; chúng tôi sẽ thông báo khi có kết quả kiểm chứng.</p></div></details>
        <details><summary>Chỉ số trên đồng hồ có dùng để chẩn đoán không?</summary><div><p>Không. Tài liệu thiết bị ghi rõ sản phẩm không phải thiết bị y tế. Chỉ số mang tính tham khảo và không thay thế thăm khám.</p></div></details>
        <p style="margin-top:18px"><a class="link-arrow" href="<?= e(url('cau-hoi-thuong-gap/')) ?>">Xem tất cả câu hỏi thường gặp <?= icon('arrow-right') ?></a></p>
    </div>
</section>
<?php
cta_band('Cần tư vấn về thiết bị?', 'Liên hệ để được giới thiệu GS206 và phương án phù hợp với người thân của bạn.');
require SITE_ROOT . '/includes/footer.php';
