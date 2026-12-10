<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'gioi-thieu',
    'path' => 'gioi-thieu/',
    'title' => 'Giới thiệu TRI ÂN',
    'description' => 'TRI ÂN: thực trạng già hóa dân số, giải pháp AI và IoT cho người cao tuổi, hệ sinh thái Tri Ân, tiến độ triển khai hệ thống công nghệ và đội ngũ sáng lập.',
    'breadcrumbs' => [['Giới thiệu', 'gioi-thieu/']],
];
// Tiến độ triển khai hệ thống công nghệ (theo pitch deck).
$progress = [
    ['Tri Ân Care', '98%', 'App', 'https://play.google.com/store/apps/details?id=com.trianwatch&hl=vi'],
    ['Tri Ân Store', '100%', 'App', 'https://play.google.com/store/apps/details?id=com.com.trian&hl=vi'],
    ['Tri Ân Doctor', '100%', 'App: Đang phát triển', ''],
    ['Website', '100%', 'Web', 'https://triangroup.vn/'],
    ['Tri Ân Watch', '90%', '', ''],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Giới thiệu</p>
            <h1>TRI ÂN — <span class="text-gradient">Cùng bạn chăm sóc đấng sinh thành</span></h1>
            <p class="lead">TRI ÂN là nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi.</p>
        </div>
        <figure class="photo"><img src="<?= e(asset('images/gia-dinh.jpg')) ?>" alt="Một gia đình ba thế hệ ngồi quây quần trên sofa cùng xem máy tính bảng" width="806" height="499"></figure>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <blockquote class="quote" style="max-width:900px">“Bạn có bao giờ lo lắng về sức khỏe và tinh thần của cha mẹ khi không thể ở bên họ mỗi ngày? Bạn có sợ rằng một cơn đau tim, một cú ngã có thể ảnh hưởng nghiêm trọng đến họ mà bạn không hề hay biết?”</blockquote>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Thực trạng báo động</p>
            <h2>Tăng tỷ lệ người cao tuổi sống một mình</h2>
            <p class="muted">Việt Nam đang đối mặt với tốc độ già hóa dân số nhanh chóng. Hơn 11 triệu người cao tuổi, nhưng:</p>
        </div>
        <div class="stat-grid">
            <div class="stat"><b>87,8%</b><span>người cao tuổi mắc đồng thời hai bệnh lý mãn tính trở lên — phổ biến trong người cao tuổi</span></div>
            <div class="stat"><b>78,1%</b><span>bị cao huyết áp — phổ biến nhất trong các bệnh mãn tính</span></div>
            <div class="stat"><b>Hơn 80%</b><span>sống xa con cháu, thiếu sự chăm sóc thường xuyên</span></div>
            <div class="stat"><b>67,2%</b><span>người cao tuổi sống ở nông thôn, đối mặt với nhiều khó khăn về kinh tế và tiếp cận dịch vụ y tế</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Giải pháp của TRI ÂN</p>
            <h2>Nền tảng tích hợp AI và IoT</h2>
            <p>TRI ÂN là nền tảng tích hợp AI và IoT, hỗ trợ cảnh báo sức khỏe và nâng cao tinh thần cho người cao tuổi.</p>
            <p>Kết nối người dùng, y tế, cộng đồng và trợ lý ảo, TRI ÂN cải thiện chất lượng cuộc sống và giảm tải cho hệ thống y tế truyền thống.</p>
            <p>TRI ÂN giúp con cháu quản lý sức khỏe của cha mẹ từ xa thông qua hệ thống cảnh báo thông minh và kết nối y tế tức thì, mang lại sự an tâm và kết nối gia đình chặt chẽ hơn.</p>
            <a class="link-arrow" href="<?= e(url('tri-an-care/')) ?>">Xem chi tiết Tri Ân Care <?= icon('arrow-right') ?></a>
        </div>
        <div class="reveal">
            <h3 style="text-align:center;margin-bottom:18px">Hệ sinh thái Tri Ân</h3>
            <svg viewBox="0 0 360 340" role="img" aria-label="Sơ đồ hệ sinh thái Tri Ân gồm bốn vòng lồng nhau: Tri Ân Care ở trung tâm, tiếp đến Tri Ân Complex, Tri Ân Store và ngoài cùng là Cộng đồng hỗ trợ" style="display:block;width:min(380px,100%);margin-inline:auto;font-family:inherit;font-weight:600;font-size:15px">
                <circle cx="180" cy="170" r="165" fill="#B05A78"/>
                <circle cx="180" cy="203" r="132" fill="#CE6C93"/>
                <circle cx="180" cy="237" r="98" fill="#E68AAD"/>
                <circle cx="180" cy="271" r="64" fill="#FCC0C0"/>
                <text x="180" y="44" text-anchor="middle" fill="#fff">Cộng đồng hỗ trợ</text>
                <text x="180" y="106" text-anchor="middle" fill="#fff">Tri Ân Store</text>
                <text x="180" y="172" text-anchor="middle" fill="#3b2030">Tri Ân Complex</text>
                <text x="180" y="276" text-anchor="middle" fill="#3b2030">Tri Ân Care</text>
            </svg>
        </div>
    </div>
</section>

<section class="section section-rose" id="tien-do">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Tiến độ</p><h2>Tiến độ triển khai hệ thống công nghệ</h2></div>
        <div class="table-scroll">
            <table class="data-table text">
                <thead><tr><th scope="col">Hệ thống</th><th scope="col">Hoàn thành</th><th scope="col">Link chi tiết</th></tr></thead>
                <tbody>
<?php foreach ($progress as [$system, $percent, $label, $link]): ?>
                    <tr>
                        <th scope="row"><?= e($system) ?></th>
                        <td><strong><?= e($percent) ?></strong></td>
                        <td><?php if ($link): ?><?= e($label) ?>: <a href="<?= e($link) ?>" target="_blank" rel="noopener" style="word-break:break-all"><?= e($link) ?></a><?php else: ?><?= e($label) ?><?php endif; ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section" id="doi-ngu">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">Tri Ân Team</p>
            <h2>Đội ngũ lãnh đạo</h2>
            <p class="muted">Đội ngũ lãnh đạo tài năng và nhiệt huyết, luôn mong muốn đóng góp vào sự nghiệp xây dựng hệ sinh thái kết nối thị trường healthcare.</p>
        </div>
        <div class="team" style="max-width:860px;margin-inline:auto">
            <article class="reveal">
                <img src="<?= e(asset('images/tran-gia-bach.jpg')) ?>" alt="Ông Trần Gia Bách" width="640" height="645" loading="lazy">
                <div><h3>Ông Trần Gia Bách</h3><p class="role">Founder - CEO</p><p class="muted">4 năm trong ngành Marketing, healthcare. Cựu sinh viên RMIT, hoàn thành xuất sắc học viện doanh nhân CEO Việt Nam.</p></div>
            </article>
            <article class="reveal">
                <img src="<?= e(asset('images/nguyen-kim-cuong.jpg')) ?>" alt="Ông Nguyễn Kim Cương" width="640" height="640" loading="lazy">
                <div><h3>Ông Nguyễn Kim Cương</h3><p class="role">Founder</p><p class="muted">Hơn 14 năm kinh nghiệm trong lĩnh vực công nghệ, được hơn 10.000 người dùng tin tưởng.</p></div>
            </article>
        </div>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
