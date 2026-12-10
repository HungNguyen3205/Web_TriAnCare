<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'tinh-nang',
    'path' => 'tinh-nang/',
    'title' => 'Tính năng định hướng của DANAVA Care',
    'description' => 'Sáu nhóm tính năng DANAVA Care hướng đến: hồ sơ và chỉ số sức khỏe, kết nối người thân, nhắc thuốc, SOS, trợ lý ANNA Care và tư vấn chuyên môn.',
    'breadcrumbs' => [['Tính năng', 'tinh-nang/']],
];
// Sửa nội dung các nhóm tính năng tại đây.
$features = [
    ['ho-so', 'activity', 'Hồ sơ & chỉ số', 'Hồ sơ và chỉ số sức khỏe', 'Thông tin sức khỏe của người thân nằm ở một nơi, mỗi con số đi kèm nguồn và thời điểm ghi nhận.',
        ['Chỉ số như nhịp tim, huyết áp, SpO2, giấc ngủ được trình bày dễ đọc.', 'Lịch sử theo ngày, tuần để nhìn xu hướng thay vì một con số lẻ.', 'Phân biệt dữ liệu từ thiết bị và dữ liệu nhập tay.'],
        [['heart-pulse', 'Nhịp tim · 72 bpm', '09:39 · Thiết bị'], ['stethoscope', 'Huyết áp · 122/78 mmHg', '09:37 · Thiết bị'], ['pencil-line', 'Đường huyết · 6,1 mmol/L', 'Hôm qua · Nhập tay']]],
    ['nguoi-than', 'users', 'Người thân', 'Kết nối người thân', 'Định hướng chia sẻ thông tin theo từng quyền, để mỗi người thấy đúng phần mình cần.',
        ['Mời anh chị em, người chăm sóc cùng theo dõi một hồ sơ.', 'Quyền xem chỉ số, xem hồ sơ, nhận cảnh báo được tách riêng.', 'Người được chăm sóc biết ai đang có quyền với thông tin của mình.'],
        [['user-round', 'Anh Thành · Con trai', 'Chăm sóc hằng ngày'], ['user-round', 'Chị Hà · Con gái', 'Xem chỉ số'], ['user-round', 'Cô Mai · Hàng xóm', 'Nhận cảnh báo']]],
    ['nhac-thuoc', 'pill', 'Nhắc thuốc', 'Nhắc thuốc và lịch chăm sóc', 'Sắp xếp những việc cần nhớ trong ngày: giờ thuốc, lịch khám, việc cần ai đó làm.',
        ['Lời nhắc theo giờ do gia đình hoặc bác sĩ thiết lập.', 'Xác nhận Đã dùng, Hoãn hoặc Bỏ qua bằng một chạm.', 'Ứng dụng không tự thay đổi liều hay hướng dẫn uống bù.'],
        [['pill', '08:00 · Thuốc buổi sáng', 'Đã xác nhận'], ['calendar-check', '15:30 · Hẹn bác sĩ', 'Hôm nay'], ['footprints', '17:00 · Đi bộ nhẹ', 'Sắp tới']]],
    ['sos', 'siren', 'SOS', 'SOS và liên hệ hỗ trợ', 'Định hướng một nút trợ giúp dễ tìm và danh sách người nhận theo thứ tự gia đình chọn.',
        ['Gửi tín hiệu đến người thân đã được thiết lập.', 'Mọi người biết ai đã nhận hỗ trợ để tránh trùng lặp.', 'Khả năng thông báo phụ thuộc kênh được triển khai thực tế; đây không phải dịch vụ cấp cứu.'],
        [['siren', 'Mẹ vừa bấm trợ giúp', '10:02'], ['check', 'Anh Thành: Tôi đang hỗ trợ', '10:03'], ['phone', 'Gọi trực tiếp cho mẹ', 'Luôn sẵn sàng']]],
    ['anna', 'sparkles', 'ANNA Care', 'Trợ lý ANNA Care', 'Định hướng trợ lý trò chuyện bằng tiếng Việt, giúp giải thích thông tin và gợi ý câu hỏi cho buổi khám.',
        ['Hỏi đáp thông tin phổ thông bằng ngôn ngữ gần gũi.', 'Gợi ý chuẩn bị câu hỏi trước khi gặp bác sĩ.', 'Không chẩn đoán, không kê đơn, không thay bác sĩ.'],
        [['message-circle', 'SpO2 là gì vậy ANNA?', 'Câu hỏi'], ['sparkles', 'Là chỉ số ước tính độ bão hòa oxy trong máu…', 'Trả lời'], ['info', 'Thông tin tham khảo', 'Không thay tư vấn y tế']]],
    ['bac-si', 'stethoscope', 'Bác sĩ', 'Bác sĩ và tư vấn', 'Định hướng kết nối hỗ trợ chuyên môn khi có điều kiện phục vụ phù hợp.',
        ['Chuẩn bị thông tin gọn gàng để buổi tư vấn hiệu quả hơn.', 'Đặt lịch và lưu lại lời dặn sau buổi khám.', 'Phạm vi, khu vực và chi phí dịch vụ sẽ được thông báo khi triển khai.'],
        [['calendar-check', 'Lịch tư vấn', 'Theo khung giờ bác sĩ'], ['file-text', 'Ghi chú sau buổi khám', 'Chia sẻ cho gia đình'], ['info', 'Dịch vụ theo khu vực', 'Thông báo khi sẵn sàng']]],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Tính năng</p>
        <h1>Sáu nhóm tính năng, <span class="text-gradient">một mục tiêu: dễ quan tâm hơn</span></h1>
        <p class="lead">Trang này giới thiệu cách sản phẩm hướng đến hỗ trợ gia đình. Các hình là giao diện minh họa với dữ liệu mẫu; website không thực hiện các chức năng này.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container" data-tabs>
        <div class="tabs" role="tablist" aria-label="Nhóm tính năng">
<?php foreach ($features as $index => $feature): ?>
            <button type="button" role="tab" id="tab-<?= e($feature[0]) ?>" aria-controls="<?= e($feature[0]) ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"><?= icon($feature[1]) ?> <?= e($feature[2]) ?></button>
<?php endforeach; ?>
        </div>
<?php foreach ($features as $feature): ?>
        <section class="tab-panel" role="tabpanel" id="<?= e($feature[0]) ?>" aria-labelledby="tab-<?= e($feature[0]) ?>" tabindex="0" style="margin-bottom:20px">
            <div class="split">
                <div>
                    <span class="tag tag-neutral">Định hướng sản phẩm</span>
                    <h2 style="margin-top:14px"><?= e($feature[3]) ?></h2>
                    <p class="muted"><?= e($feature[4]) ?></p>
                    <ul class="feature-list">
<?php foreach ($feature[5] as $point): ?>
                        <li><?= icon('check') ?><span><?= e($point) ?></span></li>
<?php endforeach; ?>
                    </ul>
<?php if ($feature[0] === 'anna'): ?>
                    <p style="margin-top:22px"><a class="link-arrow" href="<?= e(url('tinh-nang/tro-ly-anna-care/')) ?>">Tìm hiểu ANNA Care <?= icon('arrow-right') ?></a></p>
<?php endif; ?>
                </div>
                <div class="mini-mock" role="img" aria-label="Minh họa giao diện: <?= e($feature[3]) ?>">
<?php foreach ($feature[6] as [$rowIcon, $rowText, $rowMeta]): ?>
                    <div class="row" aria-hidden="true"><?= icon($rowIcon) ?><span><?= e($rowText) ?></span><span><?= e($rowMeta) ?></span></div>
<?php endforeach; ?>
                    <small><?= icon('info') ?> Giao diện và dữ liệu minh họa</small>
                </div>
            </div>
        </section>
<?php endforeach; ?>
    </div>
</section>

<section class="section section-rose">
    <div class="container split">
        <div class="reveal">
            <h2>Thiết bị là một nguồn dữ liệu, không phải tất cả</h2>
            <p class="muted">Gia đình có thể bắt đầu bằng việc ghi chép tay. Thiết bị đeo như GS206 giúp việc ghi nhận đều đặn hơn và có thêm nút gọi nhanh.</p>
            <a class="link-arrow" href="<?= e(url('thiet-bi/')) ?>">Xem thiết bị đồng hành <?= icon('arrow-right') ?></a>
        </div>
        <div class="note reveal"><?= icon('info') ?><p>Các tính năng trên là định hướng và đang được phát triển. Phạm vi phát hành thực tế sẽ được thông báo chính thức; hiện chưa có đường dẫn tải ứng dụng.</p></div>
    </div>
</section>
<?php
cta_band('Muốn biết tính năng nào hợp với gia đình bạn?', 'Trao đổi với chúng tôi để được giới thiệu kỹ hơn về từng nhóm tính năng.');
require SITE_ROOT . '/includes/footer.php';
