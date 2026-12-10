<?php
/*
| Danh sách bài viết (mới nhất đứng đầu). Thêm bài mới:
|   1) Thêm một phần tử vào mảng dưới đây (slug không dấu, nối bằng gạch ngang).
|   2) Tạo thư mục tin-tuc/<slug>/ và sao chép file index.php từ một bài có sẵn, đổi slug trong đó.
|   3) Sitemap tự lấy từ file này. Trường 'sources' (tùy chọn): [[tên nguồn, URL], ...] hiển thị cuối bài.
| 'tone': rose | plum | charcoal.  'icon': tên icon trong includes/icons.
| 'body' là HTML do biên tập viên soạn (h2, h3, p, ul, ol, a).
*/
return [
    [
        'slug' => 'theo-doi-huyet-ap-tai-nha',
        'title' => 'Theo dõi huyết áp tại nhà: những điều gia đình nên biết',
        'category' => 'Kiến thức',
        'date' => '2026-12-10',
        'author' => 'Ban biên tập DANAVA Care',
        'minutes' => 5,
        'tone' => 'rose',
        'icon' => 'stethoscope',
        'cover_alt' => 'Hình minh họa biểu tượng ống nghe trên nền chuyển sắc đỏ hồng',
        'summary' => 'Tóm tắt hướng dẫn của Hiệp hội Tim mạch Hoa Kỳ về chọn máy đo, cách đo đúng và vị trí của đồng hồ đo huyết áp cổ tay.',
        'sources' => [
            ['American Heart Association — Monitoring Your Blood Pressure at Home (rà soát lần cuối 14/08/2025)', 'https://www.heart.org/en/health-topics/high-blood-pressure/understanding-blood-pressure-readings/monitoring-your-blood-pressure-at-home'],
        ],
        'body' => <<<'HTML'
<p>Đo huyết áp tại nhà giúp gia đình và bác sĩ có thêm thông tin giữa các lần khám. Bài này tóm tắt hướng dẫn phổ thông của Hiệp hội Tim mạch Hoa Kỳ (AHA); việc theo dõi cụ thể cho từng người nên theo lời dặn của bác sĩ điều trị.</p>
<h2>Chọn loại máy nào</h2>
<p>AHA khuyến nghị dùng máy đo tự động, loại quấn ở bắp tay, đã được thẩm định độ chính xác và có vòng bít vừa với tay người đo. AHA không khuyến nghị máy đo ở cổ tay và ngón tay vì cho kết quả kém tin cậy hơn.</p>
<h2>Cách đo theo hướng dẫn của AHA</h2>
<ol>
<li>Trong 30 phút trước khi đo: không hút thuốc, không uống đồ có caffeine, không tập thể dục; đi vệ sinh trước.</li>
<li>Ngồi yên ít nhất 5 phút, không nói chuyện hay dùng điện thoại.</li>
<li>Ngồi tựa lưng, tay được đỡ ngang mức tim; quấn vòng bít trực tiếp lên da ở bắp tay, mép dưới ngay trên nếp khuỷu.</li>
<li>Đo vào cùng thời điểm mỗi ngày.</li>
<li>Đo hai lần cách nhau một phút và ghi lại kết quả.</li>
</ol>
<p>AHA cũng gợi ý mỗi năm mang máy đến cơ sở y tế một lần để đối chiếu với thiết bị tại phòng khám.</p>
<h2>Vậy đồng hồ đo huyết áp cổ tay thì sao</h2>
<p>Một số đồng hồ như <a href="../../thiet-bi/gs206/">GS206</a> dùng túi khí bơm hơi quanh cổ tay và đo theo phương pháp dao động, khác với đồng hồ chỉ ước tính bằng cảm biến quang. Tuy vậy đây vẫn là thiết bị đo ở cổ tay và tài liệu của chính thiết bị ghi rõ sản phẩm không phải thiết bị y tế. Gia đình nên xem số đo trên đồng hồ là thông tin tham khảo để nhận ra xu hướng, và dùng máy đo bắp tay đã được thẩm định khi cần con số để trao đổi với bác sĩ.</p>
<h2>Khi nào cần gọi trợ giúp</h2>
<p>Bài viết này không đưa ra ngưỡng huyết áp để tự xử trí. Nếu người thân có triệu chứng bất thường như đau ngực, khó thở, yếu liệt hay nói khó, hãy gọi cấp cứu tại địa phương ngay thay vì chờ đo lại.</p>
HTML,
    ],
    [
        'slug' => 'danava-care-dong-hanh-cung-gia-dinh',
        'title' => 'DANAVA Care và định hướng đồng hành cùng gia đình',
        'category' => 'Giới thiệu',
        'date' => '2026-12-10',
        'author' => 'Ban biên tập DANAVA Care',
        'minutes' => 4,
        'tone' => 'rose',
        'icon' => 'heart-handshake',
        'cover_alt' => 'Hình minh họa biểu tượng bàn tay nâng trái tim trên nền chuyển sắc đỏ hồng',
        'summary' => 'Vì sao chúng tôi làm DANAVA Care, sản phẩm hướng đến ai và những nguyên tắc chúng tôi giữ khi phát triển.',
        'sources' => [
            ['WHO — Ageing and health (01/10/2025)', 'https://www.who.int/news-room/fact-sheets/detail/ageing-and-health'],
            ['DANAVA Solutions — Về chúng tôi', 'https://danava.com.vn/about/'],
        ],
        'body' => <<<'HTML'
<h2>Bắt đầu từ một câu hỏi quen thuộc</h2>
<p>“Ba mẹ dạo này khỏe không?” là câu hỏi hầu như người con nào ở xa cũng hỏi, và câu trả lời thường là “Khỏe, con đừng lo”. DANAVA Care ra đời từ mong muốn giúp câu trả lời ấy có thêm thông tin phía sau: cha mẹ có đo huyết áp không, có nhớ uống thuốc không, lịch tái khám là khi nào.</p>
<p>Câu chuyện này không riêng gia đình nào. Tổ chức Y tế Thế giới (WHO) ghi nhận từ năm 2020 số người từ 60 tuổi trở lên trên thế giới đã nhiều hơn số trẻ dưới 5 tuổi, và những năm sống thêm chỉ thật sự có giá trị khi được sống khỏe, trong một môi trường nâng đỡ.</p>
<h2>Đơn vị đứng sau</h2>
<p>DANAVA Care do DANAVA Solutions (Công ty Cổ phần Giải pháp DANAVA, Đà Nẵng) phát triển. DANAVA Solutions tự giới thiệu là hệ sinh thái giải pháp số cho ngành Wellness tại Việt Nam, với phương châm “Công nghệ tạo khả năng, con người tạo giá trị”. DANAVA Care là hướng sản phẩm mới về chăm sóc gia đình, đang trong giai đoạn giới thiệu.</p>
<h2>Sản phẩm hướng đến ai</h2>
<ul>
<li><strong>Con cái sống xa cha mẹ</strong> muốn quan tâm đều đặn hơn.</li>
<li><strong>Người lớn tuổi</strong> muốn tự chủ, có công cụ nhắc việc và liên lạc dễ dùng.</li>
<li><strong>Người chăm sóc trực tiếp</strong> cần chia sẻ thông tin với cả nhà.</li>
</ul>
<h2>Ba nguyên tắc khi phát triển</h2>
<h3>Tôn trọng người được chăm sóc</h3>
<p>Thông tin sức khỏe thuộc về chính người đó. Định hướng của sản phẩm là chia sẻ theo từng quyền và theo sự đồng ý, thay vì mặc định ai trong nhóm cũng thấy hết.</p>
<h3>Trung thực với dữ liệu</h3>
<p>Mỗi con số nên đi kèm nguồn và thời điểm ghi nhận. Chỉ số từ thiết bị đeo là thông tin tham khảo, không phải kết luận y khoa.</p>
<h3>Hỗ trợ chứ không thay thế</h3>
<p>Công nghệ giúp gia đình chuẩn bị tốt hơn; việc chẩn đoán và điều trị vẫn là của bác sĩ.</p>
<h2>Giai đoạn hiện tại</h2>
<p>DANAVA Care đang được phát triển và giới thiệu. Website này trình bày định hướng sản phẩm; chúng tôi sẽ thông báo phạm vi tính năng và dịch vụ khi sẵn sàng. Bạn có thể xem thêm tại trang <a href="../../giai-phap/">Giải pháp</a> và <a href="../../tinh-nang/">Tính năng</a>.</p>
HTML,
    ],
    [
        'slug' => 'chon-thiet-bi-theo-doi-suc-khoe',
        'title' => 'Những thông tin nên tìm hiểu khi lựa chọn thiết bị theo dõi sức khỏe',
        'category' => 'Thiết bị',
        'date' => '2026-12-08',
        'author' => 'Ban biên tập DANAVA Care',
        'minutes' => 5,
        'tone' => 'charcoal',
        'icon' => 'watch',
        'cover_alt' => 'Hình minh họa biểu tượng đồng hồ đeo tay trên nền tối',
        'summary' => 'Một danh sách câu hỏi thực tế để gia đình tự đánh giá trước khi mua đồng hồ hay thiết bị đeo cho cha mẹ.',
        'sources' => [
            ['FDA — Do Not Use Smartwatches or Smart Rings to Measure Blood Glucose Levels (21/02/2024)', 'https://www.fda.gov/medical-devices/safety-communications/do-not-use-smartwatches-or-smart-rings-measure-blood-glucose-levels-fda-safety-communication'],
            ['American Heart Association — Monitoring Your Blood Pressure at Home (rà soát lần cuối 14/08/2025)', 'https://www.heart.org/en/health-topics/high-blood-pressure/understanding-blood-pressure-readings/monitoring-your-blood-pressure-at-home'],
        ],
        'body' => <<<'HTML'
<p>Thị trường có rất nhiều đồng hồ và vòng đeo quảng cáo theo dõi sức khỏe. Thay vì so sánh số lượng tính năng, gia đình có thể đi qua vài câu hỏi dưới đây.</p>
<h2>1. Đây có phải thiết bị y tế không?</h2>
<p>Phần lớn đồng hồ thông minh là thiết bị tiêu dùng, chỉ số mang tính tham khảo. Hãy đọc kỹ tài liệu của nhà sản xuất xem họ tự mô tả sản phẩm thế nào. Nếu cha mẹ đang điều trị bệnh, nên hỏi bác sĩ về loại máy đo phù hợp.</p>
<h2>2. Thiết bị đo bằng cách nào?</h2>
<p>Cùng tên một chỉ số nhưng cách đo có thể khác nhau. Ví dụ huyết áp đo bằng túi khí bơm hơi khác với cách ước tính bằng cảm biến quang. Nhiệt độ da ở cổ tay cũng khác nhiệt độ cơ thể đo bằng nhiệt kế.</p>
<p>Với huyết áp, Hiệp hội Tim mạch Hoa Kỳ khuyến nghị máy đo tự động quấn bắp tay đã được thẩm định và cho rằng máy đo ở cổ tay kém tin cậy hơn — xem thêm bài <a href="../theo-doi-huyet-ap-tai-nha/">Theo dõi huyết áp tại nhà</a>.</p>
<h3>Cẩn trọng với quảng cáo đo đường huyết không cần lấy máu</h3>
<p>Ngày 21/02/2024, Cơ quan Quản lý Thực phẩm và Dược phẩm Hoa Kỳ (FDA) cảnh báo người dùng không sử dụng đồng hồ hay nhẫn thông minh tự tuyên bố đo đường huyết mà không chích qua da; FDA cho biết chưa cấp phép cho thiết bị nào như vậy và kết quả sai có thể dẫn đến dùng sai liều thuốc. Cảnh báo này không áp dụng cho ứng dụng trên đồng hồ chỉ hiển thị dữ liệu từ thiết bị đo đường huyết đã được cấp phép.</p>
<h2>3. Người lớn tuổi có tự dùng được không?</h2>
<ul>
<li>Màn hình và chữ có đủ lớn, có tiếng Việt không?</li>
<li>Thao tác đo có đơn giản không, đeo có thoải mái không?</li>
<li>Pin dùng được mấy ngày, sạc có dễ không?</li>
</ul>
<h2>4. Liên lạc khi cần thế nào?</h2>
<p>Thiết bị gọi độc lập bằng SIM giúp cha mẹ liên lạc mà không cần điện thoại bên cạnh. Nên kiểm tra nút gọi nhanh hoạt động ra sao và gọi đến số nào.</p>
<h2>5. Dữ liệu đi đâu?</h2>
<p>Dữ liệu thường nằm trong ứng dụng của hãng. Nếu muốn dùng với một ứng dụng khác, cần hỏi rõ hai bên đã tích hợp chưa — việc thiết bị đo được không có nghĩa ứng dụng nào cũng đọc được.</p>
<h2>6. Bảo hành và hỗ trợ</h2>
<p>Hỏi về thời gian bảo hành, nơi bảo hành và chính sách đổi trả trước khi mua.</p>
<p>Bạn có thể xem cách chúng tôi trình bày thông tin một thiết bị cụ thể tại trang <a href="../../thiet-bi/gs206/">GS206</a>.</p>
HTML,
    ],
    [
        'slug' => 'phoi-hop-quan-tam-cha-me-khi-song-xa',
        'title' => 'Cách gia đình phối hợp quan tâm cha mẹ khi sống xa nhau',
        'category' => 'Gia đình',
        'date' => '2026-12-05',
        'author' => 'Ban biên tập DANAVA Care',
        'minutes' => 5,
        'tone' => 'plum',
        'icon' => 'users',
        'cover_alt' => 'Hình minh họa biểu tượng nhóm người trên nền chuyển sắc hồng tím',
        'summary' => 'Vài thói quen nhỏ giúp anh chị em chia việc rõ ràng và giữ liên lạc đều đặn với cha mẹ, dù mỗi người một nơi.',
        'sources' => [
            ['UNFPA Việt Nam — Già hóa dân số (trang chủ đề)', 'https://vietnam.unfpa.org/vi/topics/gi%C3%A0-h%C3%B3a-d%C3%A2n-s%E1%BB%91'],
            ['UNFPA Việt Nam — Già hóa dân số tại Việt Nam: Từ chuyển đổi nhân khẩu học đến cơ hội phát triển (10/02/2026)', 'https://vietnam.unfpa.org/vi/news/gi%C3%A0-h%C3%B3a-d%C3%A2n-s%E1%BB%91-t%E1%BA%A1i-vi%E1%BB%87t-nam-t%E1%BB%AB-chuy%E1%BB%83n-%C4%91%E1%BB%95i-nh%C3%A2n-kh%E1%BA%A9u-h%E1%BB%8Dc-%C4%91%E1%BA%BFn-c%C6%A1-h%E1%BB%99i-ph%C3%A1t-tri%E1%BB%83n'],
        ],
        'body' => <<<'HTML'
<p>Quan tâm cha mẹ từ xa không cần những việc lớn lao. Điều quan trọng là đều đặn và cả nhà cùng biết ai đang lo việc gì.</p>
<h2>Vì sao chuyện này ngày càng phổ biến</h2>
<p>Theo UNFPA Việt Nam, Việt Nam là một trong những nước có tốc độ già hóa dân số nhanh nhất thế giới: người từ 60 tuổi trở lên chiếm 11,9% dân số vào năm 2019 và được dự báo vượt 25% vào năm 2050. Người cao tuổi chủ yếu được gia đình chăm sóc, trong khi việc hỗ trợ từ gia đình ngày càng khó hơn, nhất là ở đô thị. Bài viết của UNFPA ngày 10/02/2026 cho biết khoảng 99% người cao tuổi phụ thuộc vào sự chăm sóc của gia đình và phụ nữ gánh phần lớn công việc này.</p>
<h2>Thống nhất một nơi ghi thông tin</h2>
<p>Thuốc đang dùng, lịch tái khám, số điện thoại bác sĩ, kết quả khám gần nhất — nên có một nơi chung mà anh chị em đều xem được, thay vì nằm trong điện thoại của một người.</p>
<h2>Chia việc cụ thể</h2>
<ul>
<li>Ai gọi điện hỏi thăm vào những ngày nào.</li>
<li>Ai theo dõi lịch khám và đưa cha mẹ đi.</li>
<li>Ai lo việc mua thuốc theo đơn của bác sĩ.</li>
</ul>
<p>Việc có tên người phụ trách thì ít bị quên hơn việc “ai rảnh thì làm”.</p>
<h2>Giữ nhịp liên lạc nhẹ nhàng</h2>
<p>Những cuộc gọi ngắn nhưng đều thường dễ chịu hơn một cuộc gọi dài đầy câu hỏi. Hãy hỏi về bữa cơm, giấc ngủ, hàng xóm — sức khỏe sẽ hiện ra trong câu chuyện.</p>
<h2>Tôn trọng sự tự chủ của cha mẹ</h2>
<p>Trước khi dùng bất kỳ công cụ theo dõi nào, hãy nói rõ với cha mẹ: con muốn biết những gì, ai được xem và cha mẹ có thể tắt lúc nào. Sự đồng ý làm cho việc quan tâm trở nên thoải mái cho cả hai phía.</p>
<h2>Chuẩn bị sẵn cho lúc cần</h2>
<p>Ghi sẵn số điện thoại người thân gần nhà, hàng xóm tin cậy và số cấp cứu tại địa phương ở nơi cha mẹ dễ thấy. Khi có dấu hiệu nguy cấp, gọi cấp cứu luôn là việc đầu tiên.</p>
<p>Xem thêm định hướng của chúng tôi tại trang <a href="../../giai-phap/cham-soc-cha-me-tu-xa/">Chăm sóc cha mẹ từ xa</a>.</p>
HTML,
    ],
];
