<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'care',
    'path' => 'tri-an-care/',
    'title' => 'Tri Ân Care — giải pháp chăm sóc người cao tuổi',
    'description' => 'Tri Ân Care: hồ sơ y tế cá nhân hoá, đồng bộ chỉ số từ thiết bị, bác sỹ và AI phân tích, cảnh báo SOS 3 level đa kênh, kết nối gia đình & cộng đồng, trợ lý ảo AI.',
    'breadcrumbs' => [['Tri Ân Care', 'tri-an-care/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Giải pháp của Tri Ân Care</p>
        <h1>Tri Ân Care: <span class="text-gradient">an tâm & kịp thời</span></h1>
        <p class="lead">TRI ÂN giúp con cháu quản lý sức khỏe của cha mẹ từ xa thông qua hệ thống cảnh báo thông minh và kết nối y tế tức thì, mang lại sự an tâm và kết nối gia đình chặt chẽ hơn.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container card-grid">
        <div class="card reveal"><span class="icon-tile"><?= icon('clipboard-list') ?></span><h2 style="font-size:1.3rem">Hồ sơ y tế cá nhân hoá</h2><p class="muted">Thu thập thông tin cá nhân, bệnh lý, thói quen hàng ngày.</p></div>
        <div class="card reveal"><span class="icon-tile"><?= icon('refresh-cw') ?></span><h2 style="font-size:1.3rem">Đồng bộ chỉ số từ thiết bị</h2><p class="muted">Đồng bộ các chỉ số sức khỏe như huyết áp, nhịp tim, đường huyết, SpO2.</p></div>
        <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h2 style="font-size:1.3rem">Bác sỹ, AI phân tích — lời khuyên cá nhân</h2><p class="muted">Người dùng được hỗ trợ bởi bác sĩ riêng. Gợi ý chế độ ăn uống, luyện tập phù hợp.</p></div>
    </div>
</section>

<section class="section section-rose" id="sos">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Cảnh báo SOS</p>
            <h2>Cảnh báo SOS: An tâm & kịp thời</h2>
        </div>
        <ol class="steps">
            <li class="reveal"><h3>Đa kênh</h3><p class="muted">Tích hợp cảnh báo qua Zalo, SMS, noti app, auto call cho người thân khi có biến động về chỉ số sức khỏe.</p></li>
            <li class="reveal"><h3>Kịch bản xử lý</h3><p class="muted">Kịch bản xử lý sự cố được chuẩn bị trước, đảm bảo phản ứng nhanh chóng.</p></li>
            <li class="reveal"><h3>Thông báo</h3><p class="muted">Gửi thông báo tới người thân và cơ quan y tế gần nhất.</p></li>
        </ol>

        <h3 style="margin:48px 0 18px;font-size:1.5rem">Cảnh báo SOS 3 level</h3>
        <ol class="levels">
            <li class="reveal"><small>Level 1</small><strong>Thay đổi chỉ số sức khỏe nhẹ</strong><span><?= icon('bell') ?> Thông báo cho Gia đình</span></li>
            <li class="reveal"><small>Level 2</small><strong>Thay đổi chỉ số sức khỏe đáng lo ngại</strong><span><?= icon('bell') ?> Thông báo cho Hàng xóm</span></li>
            <li class="reveal"><small>Level 3</small><strong>Tình trạng sức khỏe nguy hiểm</strong><span><?= icon('phone-call') ?> Thông báo cho Bệnh viện</span></li>
        </ol>
    </div>
</section>

<section class="section" id="cong-dong">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Kết nối gia đình & cộng đồng</p>
            <h2>Không ai phải chăm sóc một mình</h2>
        </div>
        <div class="photo-grid" style="margin-bottom:26px">
            <figure class="photo reveal"><img src="<?= e(asset('images/gia-dinh.jpg')) ?>" alt="Gia đình ba thế hệ ngồi quây quần cùng xem máy tính bảng" width="806" height="499" loading="lazy"></figure>
            <figure class="photo reveal"><img src="<?= e(asset('images/hoi-nguoi-cao-tuoi.jpg')) ?>" alt="Nhóm người cao tuổi ngồi quanh bàn sinh hoạt cùng nhau" width="900" height="900" loading="lazy"></figure>
        </div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('users') ?></span><h3>Nhóm gia đình</h3><p class="muted">Tạo nhóm gia đình, quản lý thông tin các thành viên.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('handshake') ?></span><h3>Hội người cao tuổi</h3><p class="muted">Tham gia hoạt động. Kết nối với hội người cao tuổi cùng thế hệ.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h3>Bác sỹ gia đình</h3><p class="muted">Bác sỹ riêng cho từng khách hàng. Chăm sóc sức khoẻ liên tục, nhanh chóng, tối ưu chi phí.</p></div>
        </div>
    </div>
</section>

<section class="section section-dark" id="tro-ly-ao">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Trợ lý ảo AI</p>
            <h2>Trợ lý ảo AI – Tâm sự, sẻ chia & thấu hiểu</h2>
        </div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('message-circle') ?></span><h3>Hỏi đáp AI</h3><p class="muted">Tích hợp AI giải đáp thắc mắc, chủ động trò chuyện, chia sẻ tâm tư.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('mic') ?></span><h3>Trợ lý ảo</h3><p class="muted">Cá nhân hóa, AI sử dụng giọng nói của thành viên trong gia đình để tạo sự gần gũi. Train AI theo thông tin được cung cấp.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('heart') ?></span><h3>Kết nối tình cảm</h3><p class="muted">Trò chuyện, xoa dịu nỗi cô đơn người cao tuổi.</p></div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container card-grid">
        <a class="card" href="<?= e(url('dong-ho-gs206/')) ?>"><span class="icon-tile"><?= icon('watch') ?></span><h3>Đồng hồ GS206</h3><p class="muted">Đồng hồ thông minh 4G đo huyết áp bằng túi khí, dành cho người cao tuổi.</p><span class="link-arrow">Xem sản phẩm <?= icon('arrow-right') ?></span></a>
        <a class="card" href="<?= e(url('gioi-thieu/#tien-do')) ?>"><span class="icon-tile"><?= icon('activity') ?></span><h3>Tiến độ: Tri Ân Care 98%</h3><p class="muted">Xem tiến độ triển khai hệ thống công nghệ và đường dẫn ứng dụng.</p><span class="link-arrow">Xem tiến độ <?= icon('arrow-right') ?></span></a>
        <a class="card" href="<?= e(url('mo-hinh-kinh-doanh/#forecast-care')) ?>"><span class="icon-tile"><?= icon('chart-line') ?></span><h3>Forecast Tri Ân Care</h3><p class="muted">Dự báo người dùng, doanh thu thiết bị và phí thành viên 2025–2029.</p><span class="link-arrow">Xem dự báo <?= icon('arrow-right') ?></span></a>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
