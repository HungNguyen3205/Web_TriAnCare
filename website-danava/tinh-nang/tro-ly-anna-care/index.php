<?php
require dirname(__DIR__, 2) . '/includes/helpers.php';
$page = [
    'key' => 'tinh-nang',
    'path' => 'tinh-nang/tro-ly-anna-care/',
    'title' => 'Trợ lý ANNA Care',
    'description' => 'ANNA Care là trợ lý AI được DANAVA Care định hướng để hỗ trợ thông tin và trò chuyện thân thiện với gia đình. ANNA không chẩn đoán và không thay bác sĩ.',
    'breadcrumbs' => [['Tính năng', 'tinh-nang/'], ['Trợ lý ANNA Care', '']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Trợ lý ANNA Care</p>
            <h1>Một người bạn trò chuyện <span class="text-gradient">hiểu chuyện gia đình</span></h1>
            <p class="lead">ANNA Care là trợ lý AI trong định hướng của DANAVA Care: giải thích thông tin bằng lời lẽ gần gũi, trò chuyện cùng người lớn tuổi và giúp con cái chuẩn bị cho buổi khám.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('lien-he/')) ?>">Nhận tư vấn</a>
                <a class="btn btn-secondary" href="<?= e(url('tinh-nang/')) ?>">Xem tất cả tính năng</a>
            </div>
        </div>
        <div style="display:flex;justify-content:center;align-items:center;gap:28px;flex-wrap:wrap">
            <span class="anna-orb" role="img" aria-label="Hình đại diện minh họa của ANNA Care: quả cầu màu hồng"></span>
            <?php $phoneVariant = 'chat'; require SITE_ROOT . '/includes/parts/phone.php'; ?>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="section-head"><h2>ANNA hướng đến giúp được gì</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('book-open') ?></span><h3>Giải thích dễ hiểu</h3><p class="muted">Đơn vị đo là gì, chỉ số này lấy từ đâu, ghi nhận lúc nào — bằng tiếng Việt tự nhiên.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('message-circle') ?></span><h3>Trò chuyện thường ngày</h3><p class="muted">Hỏi han, gợi ý hoạt động nhẹ nhàng, cách xưng hô tôn trọng theo mong muốn của người dùng.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('clipboard-list') ?></span><h3>Chuẩn bị cho buổi khám</h3><p class="muted">Gợi ý những câu nên hỏi bác sĩ và những thông tin nên mang theo.</p></div>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">Ranh giới rõ ràng</p>
            <h2>Những điều ANNA không làm</h2>
            <p class="muted">Một trợ lý đáng tin là trợ lý biết giới hạn của mình.</p>
        </div>
        <ul class="feature-list reveal">
            <li><?= icon('x') ?><span><strong>Không chẩn đoán bệnh</strong> từ chỉ số của thiết bị tiêu dùng.</span></li>
            <li><?= icon('x') ?><span><strong>Không kê đơn, không đổi thuốc hay liều.</strong> Việc đó thuộc về bác sĩ.</span></li>
            <li><?= icon('x') ?><span><strong>Không giả làm người thân</strong> hay nhân viên y tế đang trực.</span></li>
            <li><?= icon('x') ?><span><strong>Không thay cuộc gọi cấp cứu.</strong> Khi nguy cấp, hãy gọi số cấp cứu tại địa phương.</span></li>
        </ul>
    </div>
</section>

<section class="section section-tight">
    <div class="container" style="max-width:900px">
        <h2>Nguyên tắc chúng tôi tham chiếu</h2>
        <p>Năm 2021, Tổ chức Y tế Thế giới công bố hướng dẫn “Ethics and governance of artificial intelligence for health”, nêu sáu nguyên tắc đồng thuận để AI trong y tế phục vụ lợi ích cộng đồng. Chúng tôi lấy tinh thần đó làm định hướng khi thiết kế ANNA Care: con người giữ quyền quyết định, minh bạch về giới hạn và có trách nhiệm với dữ liệu. Việc tham chiếu này không có nghĩa ANNA Care được WHO đánh giá hay chứng nhận.</p>
        <p class="muted" style="font-size:.94rem">Nguồn: <a href="https://www.who.int/publications/i/item/9789240029200" target="_blank" rel="noopener nofollow">WHO — Ethics and governance of artificial intelligence for health (28/06/2021)</a>.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="note"><?= icon('info') ?><p>ANNA Care đang được phát triển. Đoạn hội thoại trên là minh họa do đội ngũ biên soạn, không phải phản hồi trực tiếp của AI; website này không có ô trò chuyện hay tư vấn y tế trực tuyến.</p></div>
    </div>
</section>
<?php
cta_band('Tìm hiểu thêm về ANNA Care', 'Liên hệ để được giới thiệu định hướng trợ lý và thời điểm trải nghiệm.');
require SITE_ROOT . '/includes/footer.php';
