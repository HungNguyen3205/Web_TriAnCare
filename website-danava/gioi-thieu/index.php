<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'gioi-thieu',
    'path' => 'gioi-thieu/',
    'title' => 'Giới thiệu DANAVA Care',
    'description' => 'DANAVA Care là sản phẩm của DANAVA Solutions, định hướng giúp gia đình quan tâm và phối hợp chăm sóc cha mẹ, người thân lớn tuổi từ xa.',
    'breadcrumbs' => [['Giới thiệu', 'gioi-thieu/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Giới thiệu</p>
        <h1>Công nghệ để sự quan tâm <span class="text-gradient">không bị khoảng cách làm mờ đi</span></h1>
        <p class="lead">DANAVA Care là sản phẩm do DANAVA Solutions phát triển, hướng đến việc giúp các gia đình Việt quan tâm, theo dõi và phối hợp chăm sóc người thân từ xa.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container split">
        <div class="reveal">
            <h2>Bài toán của nhiều gia đình</h2>
            <p>Cha mẹ lớn tuổi dần, còn con cái thì làm việc ở thành phố khác, có khi ở nước khác. Mỗi tối gọi về hỏi “Ba mẹ khỏe không?”, câu trả lời gần như luôn là “Khỏe, con đừng lo”.</p>
            <p>Phía sau câu trả lời ấy là những điều con cái khó biết: hôm nay mẹ có quên thuốc không, huyết áp dạo này thế nào, lịch tái khám là khi nào và ai sẽ đưa đi. Thông tin nằm rải rác trong sổ khám, tin nhắn và trí nhớ của từng người.</p>
            <p>DANAVA Care bắt đầu từ mong muốn giản dị: giúp cả nhà cùng nhìn thấy một bức tranh chung, để quan tâm đúng lúc và chia việc rõ ràng — mà vẫn tôn trọng sự riêng tư và tự chủ của người lớn tuổi.</p>
        </div>
        <div class="card reveal" style="background:var(--rose);border-color:var(--rose-line)">
            <span class="icon-tile" style="background:#fff"><?= icon('building-2') ?></span>
            <h3>Về DANAVA Solutions</h3>
            <p class="muted">DANAVA Care do DANAVA Solutions — <?= e(site('legal.name')) ?>, trụ sở tại Đà Nẵng — phát triển. DANAVA Solutions tự giới thiệu là hệ sinh thái giải pháp số dành cho ngành Wellness tại Việt Nam, kết hợp công nghệ, AI, vận hành và kết nối cộng đồng, với phương châm “Công nghệ tạo khả năng, con người tạo giá trị”.</p>
            <p class="muted">DANAVA Care là hướng sản phẩm mới về chăm sóc gia đình, kế thừa tinh thần “vì cộng đồng sống khỏe” của DANAVA và đang trong giai đoạn giới thiệu.</p>
            <a class="link-arrow" href="<?= e(site('contact.company_url')) ?>" target="_blank" rel="noopener">danava.com.vn <?= icon('arrow-up-right') ?></a>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container" style="max-width:900px">
        <h2>Bối cảnh: dân số già đi nhanh, gia đình vẫn là chỗ dựa chính</h2>
        <p>Theo UNFPA Việt Nam, người từ 60 tuổi trở lên chiếm 11,9% dân số Việt Nam vào năm 2019 và được dự báo vượt 25% vào năm 2050. Người cao tuổi chủ yếu được gia đình chăm sóc, trong khi việc này ngày càng khó hơn, nhất là ở đô thị. Tổ chức Y tế Thế giới (WHO) nhấn mạnh rằng một môi trường nâng đỡ giúp người lớn tuổi tiếp tục làm những điều quan trọng với họ dù năng lực thể chất giảm dần.</p>
        <p class="muted" style="font-size:.94rem">Nguồn: <a href="https://vietnam.unfpa.org/vi/topics/gi%C3%A0-h%C3%B3a-d%C3%A2n-s%E1%BB%91" target="_blank" rel="noopener nofollow">UNFPA Việt Nam — Già hóa dân số</a>; <a href="https://www.who.int/news-room/fact-sheets/detail/ageing-and-health" target="_blank" rel="noopener nofollow">WHO — Ageing and health (01/10/2025)</a>. Đây là bối cảnh chung, không phải số liệu về người dùng DANAVA Care.</p>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Giá trị theo đuổi</p>
            <h2>Bốn điều chúng tôi giữ khi làm sản phẩm</h2>
        </div>
        <div class="card-grid two">
            <div class="card reveal"><span class="icon-tile"><?= icon('heart') ?></span><h3>Ấm áp và tôn trọng</h3><p class="muted">Người lớn tuổi là trung tâm. Ngôn từ, cỡ chữ và cách nhắc nhở đều hướng đến sự tôn trọng, không tạo cảm giác bị giám sát.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('eye') ?></span><h3>Trung thực với dữ liệu</h3><p class="muted">Mỗi thông tin nên đi kèm nguồn và thời điểm ghi nhận. Chưa có dữ liệu thì nói là chưa có, không tô vẽ.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('shield-check') ?></span><h3>Riêng tư theo từng quyền</h3><p class="muted">Định hướng chia sẻ thông tin theo từng phần và theo sự đồng ý, thay vì “vào nhóm là thấy hết”.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h3>Hỗ trợ, không thay thế chuyên môn</h3><p class="muted">Công nghệ giúp gia đình chuẩn bị tốt hơn cho buổi khám; việc chẩn đoán và điều trị vẫn thuộc về bác sĩ.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split reverse">
        <div class="reveal" style="display:flex;justify-content:center"><?php require SITE_ROOT . '/includes/parts/phone.php'; ?></div>
        <div class="reveal">
            <p class="eyebrow">Định hướng giải pháp</p>
            <h2>Bốn yếu tố kết hợp trong một trải nghiệm</h2>
            <ul class="feature-list">
                <li><?= icon('users') ?><span><strong>Gia đình.</strong> Những người cùng quan tâm được kết nối quanh hồ sơ của người thân.</span></li>
                <li><?= icon('activity') ?><span><strong>Thông tin sức khỏe.</strong> Chỉ số, thuốc, lịch khám được ghi lại có hệ thống.</span></li>
                <li><?= icon('watch') ?><span><strong>Thiết bị.</strong> Thiết bị đeo như GS206 là nguồn dữ liệu tham khảo và kênh liên lạc.</span></li>
                <li><?= icon('stethoscope') ?><span><strong>Hỗ trợ chuyên môn.</strong> Định hướng kết nối tư vấn khi có điều kiện phục vụ phù hợp.</span></li>
            </ul>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('giai-phap/')) ?>">Tìm hiểu giải pháp</a>
                <a class="btn btn-secondary" href="<?= e(url('lien-he/')) ?>">Liên hệ</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="note"><?= icon('info') ?><p>DANAVA Care đang trong giai đoạn phát triển và giới thiệu. Nội dung trên website mô tả định hướng sản phẩm; phạm vi tính năng và dịch vụ thực tế sẽ được thông báo khi sẵn sàng. Bạn có thể <a href="<?= e(url('lien-he/')) ?>">liên hệ</a> để được cập nhật.</p></div>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
