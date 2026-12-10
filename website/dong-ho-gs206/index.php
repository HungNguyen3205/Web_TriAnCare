<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'gs206',
    'path' => 'dong-ho-gs206/',
    'title' => 'GS206 — đồng hồ thông minh 4G đo huyết áp bằng túi khí',
    'description' => 'GS206: đồng hồ thông minh 4G đo huyết áp bằng túi khí, dành cho người cao tuổi. Gọi 4G độc lập, nút SOS, nhịp tim 24h, SpO2, ECG, người thân cùng theo dõi.',
    'breadcrumbs' => [['Đồng hồ GS206', 'dong-ho-gs206/']],
];
// Nội dung theo tài liệu "Giới thiệu GS206". Sửa các bảng tại đây.
$parts = [
    'Màn hình' => 'AMOLED cảm ứng toàn màn',
    'Bơm khí' => 'Murata MZB3007',
    'Cảm biến áp suất' => 'MZB3004',
    'Chip xử lý' => 'JL7013A7',
    'Kết nối 4G' => 'SCS527E',
    'Cảm biến quang, ECG' => 'TI AFE4950 + RA3220',
    'Mặt đáy' => 'Kính dẫn điện cho đo ECG',
];
$specs = [
    'Màn hình' => 'AMOLED 1,56", 480×480',
    'Hệ điều hành' => 'uC/OS',
    'Bluetooth' => 'BLE 5.3',
    'Mạng 4G' => 'FDD B1/3/5/8; TDD B34/38/39/40/41',
    'Đo huyết áp' => 'Dao động, bơm khí + túi khí',
    'Ứng dụng' => 'G Band (Android 8+, iOS 13+)',
    'Pin' => 'Li-polymer 390 mAh',
    'Thời gian dùng' => '3–7 ngày, chờ 20 ngày',
    'Sạc' => 'Nam châm, chống đoản mạch',
    'Kích thước' => '56 × 50 × 15 mm',
    'Vỏ' => 'Nhựa PC+ABS, phím ECG thép',
    'Dây đeo' => 'Silicon hoặc da',
];
$health = [
    ['heart-pulse', 'Nhịp tim 24h', 'Theo dõi liên tục cả ngày'],
    ['droplet', 'SpO2', 'Nồng độ oxy trong máu'],
    ['activity', 'Điện tâm đồ', 'Chạm phím thép để ghi ECG'],
    ['thermometer', 'Nhiệt độ', 'Nhiệt độ bề mặt da'],
    ['moon', 'Giấc ngủ', 'Phân tích các giai đoạn ngủ'],
    ['brain', 'Căng thẳng, HRV', 'Mức độ stress và mệt mỏi'],
    ['wind', 'Hít thở', 'Bài tập thư giãn có hướng dẫn'],
    ['bell', 'Nhắc nhở', 'Ngồi lâu, uống thuốc, báo thức'],
];
$certs = [
    ['FCC', 'Mỹ · ID 2AX6R-ET474', 'Cấp 26/06/2026'],
    ['CE-RED', 'EU · an toàn, EMC, vô tuyến', 'Cấp 11/06/2026'],
    ['CE-RoHS', 'EU · hạn chế chất độc hại', 'Cấp 10/06/2026'],
    ['ISO 9001', 'Nhà máy · số 205003', 'Hiệu lực đến 15/07/2027'],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Giới thiệu sản phẩm</p>
            <h1>GS206</h1>
            <p class="lead">Đồng hồ thông minh 4G đo huyết áp bằng túi khí, dành cho người cao tuổi.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('lien-he/')) ?>">Liên hệ <?= icon('arrow-right') ?></a>
                <a class="btn btn-secondary" href="#thong-so">Thông số kỹ thuật</a>
            </div>
        </div>
        <figure class="photo" style="max-height:560px"><img src="<?= e(asset('images/gs206-hero.jpg')) ?>" alt="Đồng hồ GS206 dây silicon xanh đặt trên mỏm đá cạnh mặt nước, màn hình hiển thị huyết áp 108/78 và nhịp tim 76 bpm" width="1100" height="1314"></figure>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Tổng quan</p><h2>Một chiếc đồng hồ, ba lớp an tâm</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('phone-call') ?></span><h3>Gọi 4G độc lập</h3><p class="muted">Lắp Nano SIM là nghe gọi được, không cần mang theo điện thoại.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h3>Đo huyết áp túi khí</h3><p class="muted">Bơm khí vi áp và túi khí kín ôm cổ tay, đo như máy đo bắp tay thu nhỏ.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('users') ?></span><h3>Người thân cùng theo dõi</h3><p class="muted">Con cháu xem chỉ số của cha mẹ qua ứng dụng, dù ở xa.</p></div>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Kết nối</p>
            <h2>Ra ngoài vẫn gọi được, không cần điện thoại</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Khe Nano SIM, gọi thoại HD qua mạng 4G</span></li>
                <li><?= icon('check') ?><span>Gọi qua Bluetooth khi đang ghép với điện thoại</span></li>
                <li><?= icon('check') ?><span>Nút SOS gọi nhanh cho người thân khi cần</span></li>
                <li><?= icon('check') ?><span>Hỗ trợ băng tần 4G FDD và TDD phổ biến</span></li>
            </ul>
        </div>
        <figure class="photo reveal"><img src="<?= e(asset('images/gs206-goi-4g.jpg')) ?>" alt="Đồng hồ GS206 đang hiển thị màn hình cuộc gọi, bên cạnh là khay và thẻ Nano SIM" width="900" height="805" loading="lazy"></figure>
    </div>
</section>

<section class="section">
    <div class="container split">
        <figure class="photo reveal"><img src="<?= e(asset('images/gs206-tui-khi.jpg')) ?>" alt="Đồng hồ GS206 nhìn nghiêng với túi khí bên trong dây đeo đang bơm phồng, màn hình hiển thị 150 mmHg đang đo" width="900" height="956" loading="lazy"></figure>
        <div class="reveal">
            <p class="eyebrow">Huyết áp</p>
            <h2>Túi khí thật, bơm khí thật</h2>
            <p class="muted">Khác với đồng hồ chỉ ước tính bằng ánh sáng, GS206 bơm phồng túi khí quanh cổ tay và đo theo phương pháp dao động, cùng nguyên lý với máy đo huyết áp điện tử.</p>
            <div class="card-grid two" style="margin-top:22px">
                <div class="card" style="padding:22px;border-left:4px solid var(--brand)"><h3>Bơm Murata</h3><p class="muted">Bơm vi áp gốm nhập khẩu Nhật Bản</p></div>
                <div class="card" style="padding:22px;border-left:4px solid var(--brand)"><h3>Túi khí kín</h3><p class="muted">Ôm sát cổ tay, tạo áp ổn định</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container split" style="align-items:start">
        <div class="reveal">
            <p class="eyebrow">Cấu tạo</p>
            <h2>Linh kiện chọn lọc bên trong</h2>
            <table class="spec-table" style="margin-top:22px">
                <thead class="sr-only"><tr><th scope="col">Bộ phận</th><th scope="col">Linh kiện</th></tr></thead>
                <tbody>
<?php foreach ($parts as $label => $value): ?>
                    <tr><th scope="row"><?= e($label) ?></th><td><?= e($value) ?></td></tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <figure class="photo reveal" style="max-width:420px;margin-inline:auto"><img src="<?= e(asset('images/gs206-cau-tao.jpg')) ?>" alt="Hình bung các lớp linh kiện của GS206: cụm màn hình cảm ứng, bơm gốm Murata, cảm biến huyết áp, bộ xử lý, cảm biến quang và kính ECG" width="700" height="1222" loading="lazy"></figure>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Theo dõi sức khỏe</p><h2>Đồng hành cùng cơ thể suốt 24 giờ</h2></div>
        <div class="stat-grid">
<?php foreach ($health as [$healthIcon, $healthTitle, $healthText]): ?>
            <div class="card reveal" style="padding:22px"><span class="icon-tile" style="width:44px;height:44px;margin-bottom:12px"><?= icon($healthIcon) ?></span><h3 style="font-size:1.1rem"><?= e($healthTitle) ?></h3><p class="muted" style="font-size:.95rem"><?= e($healthText) ?></p></div>
<?php endforeach; ?>
        </div>
        <p class="note" style="margin-top:24px"><?= icon('info') ?><span>Sản phẩm không phải thiết bị y tế. Các chỉ số chỉ mang tính tham khảo, không dùng để chẩn đoán hay điều trị.</span></p>
    </div>
</section>

<section class="section section-dark">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Chăm sóc từ xa</p>
            <h2>Con ở xa vẫn biết cha mẹ thế nào</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Chia sẻ dữ liệu sức khỏe cho cả gia đình qua ứng dụng</span></li>
                <li><?= icon('check') ?><span>Xem chỉ số mới nhất theo thời gian thực</span></li>
                <li><?= icon('check') ?><span>Nhận thông báo khi chỉ số vượt ngưỡng cài đặt</span></li>
                <li><?= icon('check') ?><span>Kết hợp gọi 4G để liên lạc ngay khi cần</span></li>
            </ul>
            <p style="margin-top:22px"><a class="link-arrow" style="color:var(--pink)" href="<?= e(url('tri-an-care/')) ?>">Xem Tri Ân Care <?= icon('arrow-right') ?></a></p>
        </div>
        <figure class="photo reveal" style="max-width:480px;margin-inline:auto"><img src="<?= e(asset('images/gs206-gia-dinh.jpg')) ?>" alt="Hai ông bà lớn tuổi tươi cười, phía trước là đồng hồ GS206 và điện thoại hiển thị màn hình chia sẻ sức khỏe" width="900" height="1030" loading="lazy"></figure>
    </div>
</section>

<section class="section">
    <div class="container split">
        <figure class="photo reveal" style="max-width:440px;margin-inline:auto"><img src="<?= e(asset('images/gs206-man-hinh.jpg')) ?>" alt="Cận cảnh màn hình AMOLED tròn của GS206 với hình nền cá mập dưới biển" width="800" height="1042" loading="lazy"></figure>
        <div class="reveal">
            <p class="eyebrow">Dễ dùng hằng ngày</p>
            <h2>Thiết kế cho người lớn tuổi</h2>
            <div class="stat-grid" style="grid-template-columns:repeat(2,1fr);margin-top:22px">
                <div class="stat"><b>1,56"</b><span>Màn AMOLED 480×480, chữ to rõ</span></div>
                <div class="stat"><b>3–7 ngày</b><span>Pin 390 mAh, chờ tới 20 ngày</span></div>
                <div class="stat"><b>Tiếng Việt</b><span>Giao diện đồng hồ và ứng dụng</span></div>
                <div class="stat"><b>Sạc từ</b><span>Hít nam châm, không cần cắm chân</span></div>
            </div>
            <p class="muted" style="margin-top:20px">Có thêm đọc kết quả bằng giọng nói, đếm bước, báo thức, thời tiết, nghe nhạc và chụp ảnh từ xa.</p>
        </div>
    </div>
</section>

<section class="section section-rose" id="thong-so">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Thông số kỹ thuật</p><h2>GS206 trong một bảng</h2></div>
        <div class="card-grid two">
<?php foreach (array_chunk($specs, 6, true) as $chunk): ?>
            <table class="spec-table">
                <thead class="sr-only"><tr><th scope="col">Hạng mục</th><th scope="col">Thông số</th></tr></thead>
                <tbody>
<?php foreach ($chunk as $label => $value): ?>
                    <tr><th scope="row"><?= e($label) ?></th><td><?= e($value) ?></td></tr>
<?php endforeach; ?>
                </tbody>
            </table>
<?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Kiểu dáng</p><h2>Thân đen, năm lựa chọn dây đeo</h2></div>
        <div class="card-grid two">
            <div class="reveal">
                <figure class="photo"><img src="<?= e(asset('images/gs206-day-deo.jpg')) ?>" alt="Ba chiếc GS206 với dây silicon đỏ, đen và xanh" width="1100" height="455" loading="lazy"></figure>
                <p style="margin-top:16px"><strong>Dây silicon:</strong> đen, đỏ, xanh<br><strong>Dây da:</strong> đen, nâu</p>
            </div>
            <div class="reveal">
                <figure class="photo" style="background:#fff"><img src="<?= e(asset('images/gs206-kich-thuoc.jpg')) ?>" alt="Bản vẽ kích thước GS206: mặt rộng 48 mm, dày 13 mm, chu vi dây 265 mm" width="700" height="530" loading="lazy" style="object-fit:contain;max-height:330px"></figure>
                <p style="margin-top:16px"><strong>Trong hộp:</strong> đồng hồ, túi khí, dây đeo, cáp sạc, thước đo cổ tay, sách hướng dẫn</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Chứng nhận và nhà sản xuất</p><h2>Đạt chuẩn cho thị trường Mỹ và châu Âu</h2></div>
        <div class="stat-grid">
<?php foreach ($certs as [$certName, $certScope, $certDate]): ?>
            <div class="stat" style="border-top:4px solid var(--brand)"><b style="font-size:1.6rem"><?= e($certName) ?></b><span><?= e($certScope) ?><br><?= e($certDate) ?></span></div>
<?php endforeach; ?>
        </div>
        <div class="card" style="background:var(--charcoal);color:#fff;border:0;margin-top:22px">
            <p class="eyebrow" style="color:var(--pink)">Nhà sản xuất</p>
            <p style="margin:0;font-size:1.1rem"><strong>Shenzhen Xiangmingda Technology Co., Ltd</strong> — chuyên nghiên cứu và sản xuất đồng hồ, vòng đeo tay thông minh tại Thâm Quyến, Trung Quốc.</p>
        </div>
    </div>
</section>
<?php
cta_band('Cùng bạn chăm sóc đấng sinh thành', 'Liên hệ: ' . site('contact.person') . ' · ' . site('contact.hotline_display') . ' · ' . site('contact.email'));
require SITE_ROOT . '/includes/footer.php';
