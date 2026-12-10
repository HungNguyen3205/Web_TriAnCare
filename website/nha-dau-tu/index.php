<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'dau-tu',
    'path' => 'nha-dau-tu/',
    'title' => 'Nhà đầu tư — huy động vốn và roadmap',
    'description' => 'Thông tin cho nhà đầu tư TRI ÂN: các vòng huy động vốn, nhu cầu vốn 20 tỷ VNĐ và kế hoạch sử dụng, cấu trúc deal và roadmap 2025–2030.',
    'breadcrumbs' => [['Nhà đầu tư', 'nha-dau-tu/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Nhà đầu tư</p>
        <h1>Huy động vốn để <span class="text-gradient">hoàn thành hệ sinh thái Tri Ân</span></h1>
        <p class="lead">HealthTech phục vụ chăm sóc người cao tuổi – thị trường tăng trưởng mạnh.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <h2 class="section-title">Huy động vốn</h2>
        <div class="rounds">
            <div><strong>2025</strong><span class="bubble-amt">$0.8M</span><p><strong>$2M</strong> valuation</p></div>
            <div><strong>2026</strong><span class="bubble-amt">$5M</span><p><strong>20M</strong> valuation</p></div>
            <div><strong>2030</strong><span class="bubble-amt">$50M</span><p><strong>200M</strong> valuation</p></div>
        </div>
        <ul class="feature-list" style="max-width:900px;margin-inline:auto">
            <li><?= icon('check') ?><span>Huy động vốn đầu tiên với 20 tỷ ($800K USD) cho mở rộng thị trường Tri Ân Care và phân khu đầu của Tri Ân Complex.</span></li>
            <li><?= icon('check') ?><span>Gọi vốn vòng Serie A $5 triệu USD để xây dựng Tri Ân Complex (với tổng đầu tư 1 phân khu là $20 triệu USD).</span></li>
            <li><?= icon('check') ?><span>Gọi vốn vòng Serie B $50 triệu USD để hoàn thành chuỗi hệ sinh thái Tri Ân và sẵn sàng IPO.</span></li>
        </ul>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Vòng hiện tại</p><h2>Nhu cầu vốn & kế hoạch sử dụng</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="tag">Valuation</span><h3 style="margin-top:12px;font-size:1.5rem">50 tỷ VNĐ</h3>
                <ul class="feature-list">
                    <li><?= icon('check') ?><span>HealthTech phục vụ chăm sóc người cao tuổi – thị trường tăng trưởng mạnh.</span></li>
                    <li><?= icon('check') ?><span>Hệ sinh thái công nghệ đang vận hành và tiếp tục mở rộng.</span></li>
                    <li><?= icon('check') ?><span>Đã có chủ trương đầu tư Tri Ân Complex tại Lào Cai, Lâm Đồng, Nam Định (3–5ha/khu).</span></li>
                    <li><?= icon('check') ?><span>Đội ngũ sáng lập + mạng lưới đối tác chiến lược.</span></li>
                </ul>
            </div>
            <div class="card reveal"><span class="tag">Capital Raise</span><h3 style="margin-top:12px;font-size:1.5rem">20 tỷ VNĐ</h3>
                <ul class="feature-list">
                    <li><?= icon('check') ?><span><strong>5 tỷ:</strong> R&D + thương mại hóa + marketing.</span></li>
                    <li><?= icon('check') ?><span><strong>5 tỷ:</strong> Triển khai 1.700 thiết bị tại 34 tỉnh để mở rộng quan hệ & quỹ đất.</span></li>
                    <li><?= icon('check') ?><span><strong>10 tỷ:</strong> Pháp lý & bước đầu triển khai 3 dự án Tri Ân Complex.</span></li>
                </ul>
            </div>
            <div class="card reveal"><span class="tag">Deal Structure</span><h3 style="margin-top:12px;font-size:1.5rem">Cấu trúc deal</h3>
                <ul class="feature-list">
                    <li><?= icon('check') ?><span>Pre-money: 50 tỷ VNĐ</span></li>
                    <li><?= icon('check') ?><span>Investment: 20 tỷ VNĐ (2 đợt giải ngân)</span></li>
                    <li><?= icon('check') ?><span>Equity offered: 30% (Preferred Shares)</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="roadmap">
    <div class="container split" style="align-items:start">
        <div>
            <p class="eyebrow">Roadmap TRI ÂN</p>
            <h2>Lộ trình 2025–2030</h2>
            <ol class="timeline" style="margin-top:28px">
                <li><small>2025 – MVP & MARKET VALIDATION</small><h3>Ra mắt Tri Ân Care và Tri Ân Store</h3></li>
                <li><small>2026–2027 – PLATFORM SCALING</small><h3>Mở rộng nền tảng chăm sóc người cao tuổi trên toàn quốc</h3><p class="muted">50.000 users | 500 caregivers | 10+ tỉnh thành</p></li>
                <li><small>2027–2028 – PHYSICAL HUB</small><h3>Phát triển Tri Ân Complex – trung tâm chăm sóc & nghỉ dưỡng</h3><p class="muted">200+ phòng | 1.000 khách hàng dài hạn</p></li>
                <li><small>2028–2030 – SENIOR ECONOMY ECOSYSTEM</small><h3>Xây dựng hệ sinh thái toàn diện cho người cao tuổi</h3><p class="muted">300.000 users | 2 Tri Ân Complex | $30M+ doanh thu</p></li>
            </ol>
        </div>
        <div>
            <figure class="photo"><img src="<?= e(asset('images/complex-3.jpg')) ?>" alt="Phối cảnh khu phức hợp Tri Ân Complex ven biển" width="1300" height="867" loading="lazy"></figure>
            <div class="card-grid two" style="margin-top:22px">
                <a class="card" href="<?= e(url('mo-hinh-kinh-doanh/')) ?>"><h3>Mô hình kinh doanh & forecast</h3><span class="link-arrow">Xem số liệu <?= icon('arrow-right') ?></span></a>
                <a class="card" href="<?= e(url('gioi-thieu/#doi-ngu')) ?>"><h3>Đội ngũ sáng lập</h3><span class="link-arrow">Xem đội ngũ <?= icon('arrow-right') ?></span></a>
            </div>
        </div>
    </div>
</section>
<?php
cta_band('Trao đổi cơ hội đầu tư cùng TRI ÂN', 'Liên hệ ' . site('contact.person') . ' – ' . site('contact.person_title') . ' để nhận thông tin chi tiết.');
require SITE_ROOT . '/includes/footer.php';
