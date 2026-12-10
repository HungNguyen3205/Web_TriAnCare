<?php
require dirname(__DIR__) . '/includes/helpers.php';
// Sửa câu hỏi/trả lời tại đây. Câu trả lời là văn bản thuần.
$faq = [
    'gioi-thieu' => ['Giới thiệu', [
        ['DANAVA Care dành cho ai?', 'Cho gia đình có cha mẹ, người thân lớn tuổi sống xa; cho người lớn tuổi muốn có công cụ nhắc việc và liên lạc dễ dùng; và cho người chăm sóc cần chia sẻ thông tin với cả nhà.'],
        ['DANAVA Care do ai phát triển?', 'DANAVA Care là sản phẩm của DANAVA Solutions — Công ty Cổ phần Giải pháp DANAVA (MST 0401883105), trụ sở tại 08 Đặng Vũ Hỷ, Phường An Hải, TP. Đà Nẵng. Thông tin về công ty có tại danava.com.vn.'],
        ['Website này khác gì ứng dụng DANAVA Care?', 'Đây là website giới thiệu: trình bày định hướng sản phẩm, tính năng và thiết bị. Website không có tài khoản, không ghi nhận chỉ số và không cung cấp dịch vụ chăm sóc. Hình giao diện trên website là minh họa với dữ liệu mẫu.'],
        ['Ứng dụng đã phát hành chưa, tải ở đâu?', 'Sản phẩm đang được phát triển. Chúng tôi chưa công bố thời điểm phát hành và hiện chưa có đường dẫn tải chính thức. Bạn có thể liên hệ để được cập nhật.'],
    ]],
    'tinh-nang' => ['Tính năng', [
        ['Các tính năng trên website đã dùng được hết chưa?', 'Các nhóm tính năng được mô tả là định hướng sản phẩm. Phạm vi thực tế ở từng giai đoạn sẽ được thông báo chính thức.'],
        ['Chỉ số trong ứng dụng có thay việc đi khám không?', 'Không. Chỉ số từ thiết bị đeo và thông tin trong ứng dụng mang tính tham khảo, giúp gia đình trao đổi với bác sĩ tốt hơn. Chẩn đoán và điều trị thuộc về bác sĩ.'],
        ['ANNA Care có tư vấn y tế không?', 'ANNA Care được định hướng là trợ lý thông tin và trò chuyện. ANNA không chẩn đoán, không kê đơn và không thay bác sĩ.'],
        ['ANNA Care trên website này có phải trợ lý ANNA trên danava.com.vn không?', 'Trên website DANAVA Solutions, ANNA là trợ lý AI tư vấn về dịch vụ doanh nghiệp. ANNA Care là tên trợ lý được định hướng cho sản phẩm DANAVA Care và đang được phát triển; website này không có ô trò chuyện.'],
        ['Tính năng SOS có phải dịch vụ cấp cứu không?', 'Không. SOS là định hướng giúp báo cho người thân đã được thiết lập. Khi nguy cấp, hãy gọi số cấp cứu tại địa phương.'],
    ]],
    'thiet-bi' => ['Thiết bị', [
        ['Khi tìm hiểu thiết bị nên chú ý điều gì?', 'Nên xem thiết bị có phải thiết bị y tế không, đo bằng phương pháp nào, người lớn tuổi có tự dùng được không, pin và cách liên lạc, dữ liệu nằm ở ứng dụng nào và chính sách bảo hành.'],
        ['GS206 có phải thiết bị y tế không?', 'Theo tài liệu thiết bị, GS206 không phải thiết bị y tế; chỉ số mang tính tham khảo.'],
        ['GS206 đã kết nối với DANAVA Care chưa?', 'Chúng tôi chưa công bố việc tích hợp. Thiết bị đo được một chỉ số và ứng dụng nhận được dữ liệu đó là hai việc khác nhau; phần tích hợp phụ thuộc tài liệu kỹ thuật từ hãng.'],
        ['GS206 có đo đường huyết không?', 'Tài liệu thiết bị chúng tôi có không nêu chức năng đo đường huyết. Nói chung, FDA (Hoa Kỳ) đã cảnh báo ngày 21/02/2024 rằng không nên dùng đồng hồ hay nhẫn thông minh tự tuyên bố đo đường huyết mà không chích qua da.'],
        ['Huyết áp đo trên đồng hồ cổ tay có thay máy đo bắp tay không?', 'Không nên coi là thay thế. Hiệp hội Tim mạch Hoa Kỳ khuyến nghị máy đo tự động quấn bắp tay đã được thẩm định để theo dõi tại nhà và cho rằng máy đo ở cổ tay kém tin cậy hơn. Số đo trên đồng hồ nên dùng để tham khảo xu hướng; hãy hỏi bác sĩ về cách theo dõi phù hợp.'],
        ['Các chứng nhận nêu trong tài liệu GS206 có ý nghĩa gì?', 'Tài liệu thiết bị nêu các tuyên bố FCC, CE-RED, CE-RoHS và ISO 9001 của nhà máy. Đây là các chứng nhận về vô tuyến, an toàn điện, hạn chế chất độc hại và quản lý chất lượng, không phải chứng nhận thiết bị y tế. DANAVA chưa thẩm tra độc lập các chứng nhận này.'],
    ]],
    'tu-van' => ['Tư vấn & hợp tác', [
        ['Làm sao để nhận tư vấn?', 'Gọi hotline 0935 91 7677, nhắn Zalo chính thức của DANAVA Solutions hoặc gửi email đến hello@danava.vn. Giờ tư vấn: Thứ Hai – Thứ Bảy, 08:00 – 17:30 (nghỉ trưa 11:30 – 14:00). Hotline là kênh tư vấn sản phẩm, không phải tổng đài cấp cứu.'],
        ['Chi phí thế nào?', 'Chúng tôi chưa công bố bảng giá cho sản phẩm và thiết bị. Vui lòng liên hệ để được thông tin phù hợp với nhu cầu.'],
        ['Đơn vị của tôi muốn hợp tác thì bắt đầu từ đâu?', 'Hãy gửi email giới thiệu ngắn về đơn vị và mong muốn hợp tác. Chúng tôi sẽ liên hệ lại để trao đổi.'],
    ]],
];
$schemaItems = [];
foreach ($faq as [$groupTitle, $questions]) {
    foreach ($questions as [$question, $answer]) {
        $schemaItems[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
    }
}
$page = [
    'key' => 'faq',
    'path' => 'cau-hoi-thuong-gap/',
    'title' => 'Câu hỏi thường gặp',
    'description' => 'Giải đáp về DANAVA Care: sản phẩm dành cho ai, website giới thiệu khác gì ứng dụng, thiết bị GS206, chỉ số có thay khám bác sĩ không và cách nhận tư vấn.',
    'breadcrumbs' => [['Câu hỏi thường gặp', 'cau-hoi-thuong-gap/']],
    'schema' => ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schemaItems],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Hỗ trợ</p>
        <h1>Câu hỏi thường gặp</h1>
        <p class="lead">Chưa thấy câu trả lời bạn cần? <a href="<?= e(url('lien-he/')) ?>">Liên hệ với chúng tôi</a>.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container faq-layout">
        <nav class="faq-nav" aria-label="Nhóm câu hỏi">
<?php foreach ($faq as $id => [$groupTitle]): ?>
            <a href="#<?= e($id) ?>"><?= e($groupTitle) ?></a>
<?php endforeach; ?>
        </nav>
        <div class="faq">
<?php foreach ($faq as $id => [$groupTitle, $questions]): ?>
            <section class="faq-group" id="<?= e($id) ?>" style="scroll-margin-top:100px">
                <h2><?= e($groupTitle) ?></h2>
<?php foreach ($questions as [$question, $answer]): ?>
                <details>
                    <summary><?= e($question) ?></summary>
                    <div><p><?= e($answer) ?></p></div>
                </details>
<?php endforeach; ?>
            </section>
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php
cta_band('Vẫn còn thắc mắc?', 'Gọi hoặc gửi email, chúng tôi sẵn lòng giải thích thêm.');
require SITE_ROOT . '/includes/footer.php';
