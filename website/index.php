<?php
require __DIR__ . '/includes/helpers.php';
$page = [
    'key' => 'home',
    'path' => '',
    'title' => 'Cùng bạn chăm sóc đấng sinh thành',
    'description' => 'TRI ÂN là nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi, giúp con cháu quản lý sức khỏe của cha mẹ từ xa.',
];
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container split">
        <div>
            <img class="hero-logo" src="<?= e(asset('images/logo-tri-an.png')) ?>" alt="Logo TRI ÂN" width="276" height="344">
            <h1>Cùng bạn chăm sóc <span class="text-gradient">đấng sinh thành</span></h1>
            <p class="lead">TRI ÂN là nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('tri-an-care/')) ?>">Giải pháp của TRI ÂN <?= icon('arrow-right') ?></a>
                <a class="btn btn-secondary" href="<?= e(url('lien-he/')) ?>">Liên hệ</a>
            </div>
        </div>
        <figure class="photo"><img src="<?= e(asset('images/ong-ba.jpg')) ?>" alt="Hai ông bà lớn tuổi nắm tay nhau cười vui trong nắng" width="1200" height="662"></figure>
    </div>
</section>

<section class="section section-tight">
    <div class="container split">
        <figure class="photo reveal"><img src="<?= e(asset('images/nguoi-cao-tuoi-1.jpg')) ?>" alt="Một cụ ông ngồi xe lăn nhìn ra cửa sổ" width="423" height="357" loading="lazy"></figure>
        <blockquote class="quote reveal">“Bạn có bao giờ lo lắng về sức khỏe và tinh thần của cha mẹ khi không thể ở bên họ mỗi ngày? Bạn có sợ rằng một cơn đau tim, một cú ngã có thể ảnh hưởng nghiêm trọng đến họ mà bạn không hề hay biết?”</blockquote>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Thực trạng báo động</p>
            <h2>Việt Nam đang đối mặt với tốc độ già hóa dân số nhanh chóng</h2>
            <p class="muted">Hơn 11 triệu người cao tuổi, nhưng:</p>
        </div>
        <div class="stat-grid">
            <div class="stat reveal"><b>87,8%</b><span>người cao tuổi mắc đồng thời hai bệnh lý mãn tính trở lên</span></div>
            <div class="stat reveal"><b>78,1%</b><span>bị cao huyết áp</span></div>
            <div class="stat reveal"><b>Hơn 80%</b><span>sống xa con cháu, thiếu sự chăm sóc thường xuyên</span></div>
            <div class="stat reveal"><b>67,2%</b><span>sống ở nông thôn, đối mặt với nhiều khó khăn về kinh tế và tiếp cận dịch vụ y tế</span></div>
        </div>
        <p style="margin-top:26px"><a class="link-arrow" href="<?= e(url('gioi-thieu/')) ?>">Xem giới thiệu TRI ÂN <?= icon('arrow-right') ?></a></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Giải pháp của TRI ÂN</p>
            <h2>Kết nối người dùng, y tế, cộng đồng và trợ lý ảo</h2>
        </div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('cpu') ?></span><h3>AI và IoT</h3><p class="muted">TRI ÂN là nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('heart-handshake') ?></span><h3>Cải thiện chất lượng cuộc sống</h3><p class="muted">Kết nối người dùng, y tế, cộng đồng và trợ lý ảo, TRI ÂN cải thiện chất lượng cuộc sống và giảm tải cho hệ thống y tế truyền thống.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('siren') ?></span><h3>An tâm từ xa</h3><p class="muted">TRI ÂN giúp con cháu quản lý sức khỏe của cha mẹ từ xa thông qua hệ thống cảnh báo thông minh và kết nối y tế tức thì, mang lại sự an tâm và kết nối gia đình chặt chẽ hơn.</p></div>
        </div>
    </div>
</section>

<section class="section section-rose">
    <div class="container split">
        <figure class="photo reveal" style="max-width:460px;margin-inline:auto"><img src="<?= e(asset('images/gs206-tui-khi.jpg')) ?>" alt="Đồng hồ GS206 với túi khí đo huyết áp trong dây đeo" width="900" height="956" loading="lazy"></figure>
        <div class="reveal">
            <p class="eyebrow">Giới thiệu sản phẩm</p>
            <h2>GS206 — đồng hồ thông minh 4G đo huyết áp bằng túi khí</h2>
            <p class="muted">Dành cho người cao tuổi. Một chiếc đồng hồ, ba lớp an tâm:</p>
            <ul class="feature-list">
                <li><?= icon('phone-call') ?><span><strong>Gọi 4G độc lập.</strong> Lắp Nano SIM là nghe gọi được, không cần mang theo điện thoại.</span></li>
                <li><?= icon('stethoscope') ?><span><strong>Đo huyết áp túi khí.</strong> Bơm khí vi áp và túi khí kín ôm cổ tay.</span></li>
                <li><?= icon('users') ?><span><strong>Người thân cùng theo dõi.</strong> Con cháu xem chỉ số của cha mẹ qua ứng dụng, dù ở xa.</span></li>
            </ul>
            <p style="margin-top:22px"><a class="btn btn-primary" href="<?= e(url('dong-ho-gs206/')) ?>">Xem chi tiết GS206 <?= icon('arrow-right') ?></a></p>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Hệ sinh thái Tri Ân</p>
            <h2>Bốn lớp cùng chăm sóc người cao tuổi</h2>
        </div>
        <div class="card-grid two">
            <a class="card reveal" href="<?= e(url('tri-an-care/')) ?>"><span class="icon-tile"><?= icon('heart-pulse') ?></span><h3>Tri Ân Care</h3><p class="muted">Hồ sơ y tế cá nhân hoá, đồng bộ chỉ số từ thiết bị, cảnh báo SOS 3 level, kết nối gia đình và trợ lý ảo AI.</p><span class="link-arrow" style="color:var(--pink)">Xem Tri Ân Care <?= icon('arrow-right') ?></span></a>
            <a class="card reveal" href="<?= e(url('tri-an-complex/')) ?>"><span class="icon-tile"><?= icon('building-2') ?></span><h3>Tri Ân Complex</h3><p class="muted">Khu phức hợp viện dưỡng lão chuyên sâu, chăm sóc sức khỏe vật lý trị liệu, trạm dừng nghỉ, nhà hàng và trung tâm thương mại mini.</p><span class="link-arrow" style="color:var(--pink)">Xem Tri Ân Complex <?= icon('arrow-right') ?></span></a>
            <a class="card reveal" href="<?= e(url('tri-an-store/')) ?>"><span class="icon-tile"><?= icon('shopping-bag') ?></span><h3>Tri Ân Store</h3><p class="muted">Affiliate & Dropship: mua sắm sản phẩm hỗ trợ chăm sóc sức khỏe người cao tuổi, tích điểm, voucher và hoa hồng giới thiệu.</p><span class="link-arrow" style="color:var(--pink)">Xem Tri Ân Store <?= icon('arrow-right') ?></span></a>
            <a class="card reveal" href="<?= e(url('tri-an-care/#cong-dong')) ?>"><span class="icon-tile"><?= icon('users') ?></span><h3>Cộng đồng hỗ trợ</h3><p class="muted">Nhóm gia đình, hội người cao tuổi cùng thế hệ và bác sỹ gia đình riêng cho từng khách hàng.</p><span class="link-arrow" style="color:var(--pink)">Xem kết nối cộng đồng <?= icon('arrow-right') ?></span></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <figure class="photo reveal"><img src="<?= e(asset('images/complex-2.jpg')) ?>" alt="Phối cảnh khu phức hợp Tri Ân Complex ven biển với các tòa nhà phủ xanh" width="1366" height="1024" loading="lazy"></figure>
        <div class="reveal">
            <p class="eyebrow">Roadmap TRI ÂN</p>
            <h2>Từ nền tảng công nghệ đến hệ sinh thái cho người cao tuổi</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span><strong>2025</strong> — Ra mắt Tri Ân Care và Tri Ân Store.</span></li>
                <li><?= icon('check') ?><span><strong>2026–2027</strong> — Mở rộng nền tảng chăm sóc người cao tuổi trên toàn quốc.</span></li>
                <li><?= icon('check') ?><span><strong>2027–2028</strong> — Phát triển Tri Ân Complex.</span></li>
                <li><?= icon('check') ?><span><strong>2028–2030</strong> — Xây dựng hệ sinh thái toàn diện cho người cao tuổi.</span></li>
            </ul>
            <p style="margin-top:22px"><a class="link-arrow" href="<?= e(url('nha-dau-tu/')) ?>">Thông tin cho nhà đầu tư <?= icon('arrow-right') ?></a></p>
        </div>
    </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/footer.php';
