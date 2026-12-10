<?php
/* Mockup giao diện ỨNG DỤNG MINH HỌA (HTML/CSS). Không phải dữ liệu thật. $phoneVariant: 'home' | 'chat' */
$phoneVariant = $phoneVariant ?? 'home';
?>
<figure class="phone" role="img" aria-label="<?= $phoneVariant === 'chat' ? 'Minh họa giao diện trò chuyện với ANNA Care' : 'Minh họa giao diện tổng quan DANAVA Care với các chỉ số mẫu' ?>">
    <div class="phone-screen" aria-hidden="true">
<?php if ($phoneVariant === 'chat'): ?>
        <div class="phone-top"><span class="anna-orb sm"></span><div><b>ANNA Care</b><small>Trợ lý thông tin</small></div></div>
        <p class="bubble me">Mẹ hay quên uống thuốc buổi tối, con nên làm gì?</p>
        <p class="bubble">Anh có thể đặt lịch nhắc vào giờ cố định và nhờ một người thân cùng theo dõi. Nếu cần đổi thuốc hay liều, anh hãy hỏi bác sĩ của mẹ nhé.</p>
        <p class="bubble me">Gợi ý giúp con vài câu hỏi cho buổi tái khám.</p>
        <p class="bubble">Em gợi ý ba câu: thuốc hiện tại có cần điều chỉnh không, chỉ số nào nên theo dõi tại nhà, và khi nào cần tái khám sớm hơn.</p>
        <div class="phone-input">Nhập câu hỏi…<span><?= icon('mic') ?></span></div>
<?php else: ?>
        <div class="phone-top"><span class="logo-dot"></span><div><b>DANAVA Care</b><small>Chào anh Thành</small></div><?= icon('bell') ?></div>
        <div class="phone-hero"><b>Mẹ · 68 tuổi</b><small>Cùng mẹ khỏe mỗi ngày</small></div>
        <div class="phone-grid">
            <div><small><?= icon('heart-pulse') ?> Nhịp tim</small><b>72 <i>bpm</i></b></div>
            <div><small><?= icon('droplet') ?> SpO2</small><b>98 <i>%</i></b></div>
            <div><small><?= icon('stethoscope') ?> Huyết áp</small><b>122/78</b></div>
            <div><small><?= icon('moon') ?> Giấc ngủ</small><b>7<i>g</i> 20<i>p</i></b></div>
        </div>
        <div class="phone-row"><span class="chip">08:00</span> Thuốc buổi sáng <em><?= icon('check') ?> Đã xác nhận</em></div>
        <div class="phone-row"><span class="chip">15:30</span> Hẹn bác sĩ</div>
        <div class="phone-anna"><span class="anna-orb sm"></span><div><b>ANNA Care</b><small>Anh muốn hỏi gì hôm nay?</small></div></div>
<?php endif; ?>
    </div>
    <figcaption><?= icon('info') ?> Giao diện và dữ liệu minh họa</figcaption>
</figure>
<?php unset($phoneVariant); ?>
