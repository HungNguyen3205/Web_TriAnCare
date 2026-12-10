<?php
require dirname(__DIR__, 2) . '/includes/helpers.php';
$page = [
    'key' => 'thiet-bi',
    'path' => 'thiet-bi/gs206/',
    'title' => 'Đồng hồ GS206: gọi 4G, đo huyết áp bằng túi khí — thông tin thiết bị',
    'description' => 'Thông tin đồng hồ GS206 theo tài liệu thiết bị: gọi 4G Nano SIM, nút SOS, huyết áp túi khí, nhịp tim, SpO2, ECG, nhiệt độ da, màn AMOLED 1,56 inch, pin 390 mAh, ứng dụng G Band.',
    'breadcrumbs' => [['Thiết bị', 'thiet-bi/'], ['GS206', '']],
];
// Toàn bộ số liệu dưới đây theo tài liệu "Giới thiệu GS206" (brochure). Sửa tại đây khi có tài liệu mới.
$specs = [
    'Màn hình' => 'AMOLED 1,56 inch, độ phân giải 480 × 480, cảm ứng toàn màn',
    'Hệ điều hành' => 'uC/OS',
    'Bluetooth' => 'BLE 5.3',
    'Mạng 4G' => 'FDD B1/3/5/8; TDD B34/38/39/40/41',
    'Gọi điện' => 'Gọi 4G độc lập bằng Nano SIM; gọi qua Bluetooth khi ghép với điện thoại; nút SOS gọi nhanh',
    'Đo huyết áp' => 'Phương pháp dao động, bơm khí + túi khí cổ tay',
    'Ứng dụng đi kèm theo tài liệu' => 'G Band (Android 8 trở lên, iOS 13 trở lên)',
    'Pin' => 'Li-polymer 390 mAh',
    'Thời gian dùng được nêu' => '3–7 ngày, chờ khoảng 20 ngày',
    'Sạc' => 'Nam châm, chống đoản mạch',
    'Kích thước' => '56 × 50 × 15 mm',
    'Vỏ' => 'Nhựa PC+ABS, phím ECG bằng thép',
    'Dây đeo' => 'Silicon (đen, đỏ, xanh) hoặc da (đen, nâu)',
    'Trong hộp' => 'Đồng hồ, túi khí, dây đeo, cáp sạc, thước đo cổ tay, sách hướng dẫn',
    'Giá và phân phối' => 'Liên hệ để tìm hiểu',
];
$parts = [
    'Bơm khí' => 'Murata MZB3007 (bơm vi áp gốm)',
    'Cảm biến áp suất' => 'MZB3004',
    'Chip xử lý' => 'JL7013A7',
    'Kết nối 4G' => 'SCS527E',
    'Cảm biến quang, ECG' => 'TI AFE4950 + RA3220',
    'Mặt đáy' => 'Kính dẫn điện cho đo ECG',
];
$health = [
    ['heart-pulse', 'Nhịp tim', 'Theo dõi trong ngày'],
    ['droplet', 'SpO2', 'Ước tính nồng độ oxy trong máu'],
    ['activity', 'Điện tâm đồ (ECG)', 'Chạm phím thép để ghi'],
    ['thermometer', 'Nhiệt độ bề mặt da', 'Khác nhiệt độ cơ thể đo bằng nhiệt kế'],
    ['moon', 'Giấc ngủ', 'Các giai đoạn ngủ theo thiết bị'],
    ['brain', 'Căng thẳng, HRV', 'Thang đo của nhà sản xuất'],
    ['wind', 'Hít thở', 'Bài tập thư giãn có hướng dẫn'],
    ['bell', 'Nhắc nhở', 'Ngồi lâu, uống thuốc, báo thức'],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Thiết bị đồng hành</p>
            <h1>Đồng hồ GS206</h1>
            <p class="lead">Đồng hồ thông minh 4G đo huyết áp bằng túi khí, hướng đến người lớn tuổi: gọi điện độc lập bằng SIM, nút SOS gọi nhanh và các phép đo sức khỏe tham khảo ngay trên cổ tay.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('lien-he/')) ?>">Tư vấn thiết bị <?= icon('arrow-right') ?></a>
                <a class="btn btn-secondary" href="#thong-so">Xem thông số</a>
            </div>
            <p class="muted" style="margin-top:18px;font-size:.94rem"><?= icon('info') ?> Nội dung trang dựa trên tài liệu giới thiệu thiết bị, chưa phải kết quả kiểm chứng độc lập của DANAVA.</p>
        </div>
        <figure class="watch-figure"><img src="<?= e(asset('images/gs206-hero.jpg')) ?>" alt="Đồng hồ GS206 dây silicon xanh, màn hình hiển thị huyết áp, nhịp tim và SpO2" width="1100" height="1314" style="width:100%;max-height:540px;object-fit:cover;border-radius:22px"><figcaption><?= icon('info') ?> Ảnh từ tài liệu giới thiệu thiết bị</figcaption></figure>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Tổng quan</p><h2>Ba điểm chính theo tài liệu thiết bị</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('phone-call') ?></span><h3>Gọi 4G độc lập</h3><p class="muted">Lắp Nano SIM là nghe gọi được, không cần mang theo điện thoại. Có thêm gọi qua Bluetooth và nút SOS gọi nhanh cho người thân.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h3>Huyết áp bằng túi khí</h3><p class="muted">Bơm khí vi áp làm phồng túi khí quanh cổ tay và đo theo phương pháp dao động — cùng nguyên lý với máy đo huyết áp điện tử.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('users') ?></span><h3>Chia sẻ cho người thân</h3><p class="muted">Tài liệu mô tả việc chia sẻ dữ liệu cho gia đình qua ứng dụng G Band của hãng.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <figure class="watch-figure reveal"><img src="<?= e(asset('images/gs206-goi-4g.jpg')) ?>" alt="GS206 hiển thị màn hình cuộc gọi, bên cạnh là khay và thẻ Nano SIM" width="900" height="805" loading="lazy" style="width:100%;border-radius:22px"></figure>
        <div class="reveal">
            <p class="eyebrow">Kết nối</p>
            <h2>Ra ngoài vẫn gọi được</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Khe Nano SIM, gọi thoại qua mạng 4G.</span></li>
                <li><?= icon('check') ?><span>Gọi qua Bluetooth khi đang ghép với điện thoại.</span></li>
                <li><?= icon('check') ?><span>Nút SOS gọi nhanh đến số đã cài. Đây là cuộc gọi qua SIM của đồng hồ.</span></li>
                <li><?= icon('check') ?><span>Băng tần 4G: FDD B1/3/5/8; TDD B34/38/39/40/41.</span></li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Theo dõi sức khỏe</p><h2>Các phép đo và tiện ích được tài liệu nêu</h2></div>
        <div class="card-grid" style="grid-template-columns:repeat(auto-fill,minmax(230px,1fr))">
<?php foreach ($health as [$healthIcon, $healthTitle, $healthText]): ?>
            <div class="card reveal" style="padding:22px"><span class="icon-tile" style="margin-bottom:12px"><?= icon($healthIcon) ?></span><h3 style="font-size:1.08rem"><?= e($healthTitle) ?></h3><p class="muted" style="font-size:.95rem"><?= e($healthText) ?></p></div>
<?php endforeach; ?>
        </div>
        <p class="note" style="margin-top:24px"><?= icon('triangle-alert') ?><span>Tài liệu ghi rõ: sản phẩm <strong>không phải thiết bị y tế</strong>; các chỉ số chỉ mang tính tham khảo, không dùng để chẩn đoán hay điều trị. Tài liệu không nêu chức năng đo đường huyết.</span></p>
    </div>
</section>

<section class="section">
    <div class="container split" style="align-items:start">
        <div class="reveal">
            <p class="eyebrow">Cấu tạo</p>
            <h2>Linh kiện được tài liệu liệt kê</h2>
            <table class="spec-table" style="margin-top:22px">
                <caption class="sr-only">Linh kiện GS206 theo tài liệu thiết bị</caption>
                <tbody>
<?php foreach ($parts as $label => $value): ?>
                    <tr><th scope="row"><?= e($label) ?></th><td><?= e($value) ?></td></tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <figure class="watch-figure reveal"><img src="<?= e(asset('images/gs206-cau-tao.jpg')) ?>" alt="Hình bung các lớp linh kiện của GS206" width="700" height="1222" loading="lazy" style="width:min(360px,100%);border-radius:22px;background:#fff"></figure>
    </div>
</section>

<section class="section section-rose" id="thong-so">
    <div class="container" style="max-width:900px">
        <h2 class="section-title">Bảng thông số</h2>
        <table class="spec-table">
            <caption class="sr-only">Thông số GS206 theo tài liệu giới thiệu thiết bị</caption>
            <tbody>
<?php foreach ($specs as $label => $value): ?>
                <tr><th scope="row"><?= e($label) ?></th><td><?= e($value) ?></td></tr>
<?php endforeach; ?>
            </tbody>
        </table>
        <figure class="watch-figure" style="margin-top:26px"><img src="<?= e(asset('images/gs206-day-deo.jpg')) ?>" alt="Ba chiếc GS206 với dây silicon đỏ, đen và xanh" width="1100" height="455" loading="lazy" style="width:100%;border-radius:22px"></figure>
        <p class="muted" style="margin-top:14px;font-size:.94rem">Nguồn: tài liệu giới thiệu GS206. Nhà sản xuất được nêu: Shenzhen Xiangmingda Technology Co., Ltd (Thâm Quyến, Trung Quốc). Tài liệu có nêu các tuyên bố FCC, CE-RED, CE-RoHS và ISO 9001 của nhà máy — DANAVA chưa thẩm tra độc lập, và đây không phải chứng nhận thiết bị y tế hay chứng nhận độ chính xác chẩn đoán.</p>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Minh bạch</p><h2>Thiết bị đo được và DANAVA Care đã tích hợp là hai việc khác nhau</h2></div>
        <div class="status-list">
            <div class="card reveal"><span class="tag">Theo tài liệu thiết bị</span><h3 style="margin-top:14px">Đồng hồ có các phép đo nêu trên</h3><p class="muted">Dữ liệu hiển thị trên đồng hồ và ứng dụng G Band của hãng.</p></div>
            <div class="card reveal"><span class="tag tag-neutral" style="background:#2e2834;color:#fff">Đang làm việc</span><h3 style="margin-top:14px">Đưa dữ liệu vào DANAVA Care</h3><p class="muted">Cần tài liệu kỹ thuật và quyền tích hợp từ hãng. Chưa công bố là đã kết nối; chưa khẳng định tương thích với mọi điện thoại.</p></div>
        </div>
        <div class="note" style="margin-top:22px"><?= icon('info') ?><p>Hiệp hội Tim mạch Hoa Kỳ (AHA) khuyến nghị dùng máy đo huyết áp tự động loại quấn bắp tay đã được thẩm định để theo dõi tại nhà và cho rằng máy đo ở cổ tay cho kết quả kém tin cậy hơn. Vì vậy số đo trên đồng hồ nên được xem là tham khảo; hãy hỏi bác sĩ về cách theo dõi phù hợp. <a href="<?= e(url('tin-tuc/theo-doi-huyet-ap-tai-nha/')) ?>" style="color:#fff">Đọc bài về theo dõi huyết áp tại nhà</a>.</p></div>
    </div>
</section>
<?php
cta_band('Tư vấn thiết bị GS206', 'Liên hệ để biết thông tin phân phối, chi phí và cách thiết bị phù hợp với người thân của bạn.');
require SITE_ROOT . '/includes/footer.php';
