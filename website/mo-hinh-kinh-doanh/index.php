<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'kinh-doanh',
    'path' => 'mo-hinh-kinh-doanh/',
    'title' => 'Mô hình kinh doanh và dự báo',
    'description' => 'Mô hình kinh doanh TRI ÂN: phí thành viên, dịch vụ y tế & tư vấn, affiliate dropship; cùng forecast Tri Ân Care, Tri Ân Store và Tri Ân Complex.',
    'breadcrumbs' => [['Mô hình kinh doanh', 'mo-hinh-kinh-doanh/']],
];

// Số liệu forecast theo pitch deck. Mỗi dòng: [nhãn, giá trị từng cột..., (tùy chọn) 'hl' để tô đậm].
$care = [
    'head' => ['Danh mục', '2025', '2026', '2027', '2028', '2029'],
    'rows' => [
        ['Tải app', '10.000', '40.000', '160.000', '640.000', '1.280.000'],
        ['Reg - Số người Đăng ký', '5.000', '20.000', '80.000', '320.000', '640.000'],
        ['Reg > Active (tỷ lệ active)', '50%', '50%', '50%', '50%', '50%'],
        ['Active người cao tuổi', '2.500', '10.000', '40.000', '160.000', '320.000'],
        ['Active người theo dõi', '10.000', '40.000', '160.000', '640.000', '1.280.000'],
        ['Tổng người dùng hoạt động', '12.500', '62.500', '262.500', '1.062.500', '2.662.500', 'hl'],
        ['Tổng người theo dõi', '10.000', '50.000', '210.000', '850.000', '2.130.000'],
        ['Tỷ lệ người theo dõi nâng cấp trả phí', '50%', '50%', '50%', '50%', '50%'],
        ['Tổng số người dùng trả phí', '5.000', '25.000', '105.000', '425.000', '1.065.000'],
        ['Doanh thu thiết bị', '11.250.000.000', '20.000.000.000', '80.000.000.000', '320.000.000.000', '640.000.000.000'],
        ['Lợi nhuận thiết bị 50%', '3.375.000.000', '6.000.000.000', '24.000.000.000', '96.000.000.000', '192.000.000.000'],
        ['Thu phí thành viên', '450.000.000', '2.250.000.000', '9.450.000.000', '38.250.000.000', '95.850.000.000'],
        ['Lợi nhuận gộp', '3.825.000.000', '8.250.000.000', '33.450.000.000', '134.250.000.000', '287.850.000.000', 'hl'],
    ],
];
$store = [
    'head' => ['Hạng mục', '2025', '2026', '2027', '2028', '2029'],
    'rows' => [
        ['@Nhà cung cấp'],
        ['Tổng NCC', '100', '200', '400', '800', '1.600'],
        ['Hỗ trợ vận động & di chuyển', '50', '100', '200', '400', '800'],
        ['Vật tư y tế & chăm sóc hằng ngày', '25', '50', '100', '200', '400'],
        ['Chăm sóc sức khoẻ cá nhân', '25', '50', '100', '200', '400'],
        ['@Sản phẩm'],
        ['Tổng SP', '500', '1.000', '2.000', '4.000', '8.000'],
        ['Chăm sóc sức khoẻ cá nhân', '250', '500', '1.000', '2.000', '4.000'],
        ['Hỗ trợ vận động & di chuyển', '125', '250', '500', '1.000', '2.000'],
        ['Vật tư y tế & chăm sóc hằng ngày', '125', '250', '500', '1.000', '2.000'],
        ['@Bán hàng CTV, Đại lý'],
        ['CTV / Đại lý Đăng ký', '1.000', '3.000', '6.000', '12.000', '24.000'],
        ['CTV / Đại lý Active', '700', '2.100', '4.200', '8.400', '16.800'],
        ['Số đơn hàng', '10.500', '73.500', '147.000', '294.000', '588.000'],
        ['Doanh thu / đơn', '1.500.000', '2.000.000', '2.000.000', '2.000.000', '2.000.000'],
        ['Doanh thu', '15.750.000.000', '147.000.000.000', '294.000.000.000', '588.000.000.000', '1.176.000.000.000'],
        ['@Doanh thu'],
        ['Biên lợi nhuận', '15%', '20%', '25%', '15%', '10%'],
        ['Lợi nhuận gộp', '2.362.500.000', '29.400.000.000', '73.500.000.000', '88.200.000.000', '117.600.000.000', 'hl'],
    ],
];
$complex = [
    'head' => ['Hạng mục tài chính', '2026 (Tỷ VND)', '2027 (Tỷ VND)', '2028 (Tỷ VND)', 'Tổng 2026–2028'],
    'rows' => [
        ['Doanh thu từ bán BĐS', '382,5', '229,5', '153', '765'],
        ['Doanh thu từ vận hành', '52,5', '74,34', '84,3', '211,14'],
        ['Tổng doanh thu (BĐS + vận hành)', '435', '303,84', '237,3', '976,14'],
        ['Giá vốn hàng bán (COGS) (chi phí xây dựng + nội thất BĐS)', '231,2', '0', '0', '231,2'],
        ['Chi phí vận hành (OPEX)', '48,2', '48,2', '48,2', '144,6'],
        ['Tổng chi phí (COGS + OPEX)', '279,4', '48,2', '48,2', '375,8'],
        ['Lợi nhuận gộp (Tổng doanh thu – COGS)', '203,8', '255,64', '189,1', '648,54'],
        ['Lợi nhuận ròng', '155,6', '207,44', '141,1', '504,14', 'hl'],
        ['Biên lợi nhuận gộp (% trên doanh thu)', '46,8%', '84,1%', '79,7%', '66,4%'],
        ['Biên lợi nhuận ròng (% trên doanh thu)', '35,8%', '68,3%', '59,5%', '51,6%'],
    ],
];

function forecast_table(array $data, string $caption): void
{
    $columns = count($data['head']);
    echo '<div class="table-scroll"><table class="data-table"><caption class="sr-only">' . e($caption) . '</caption><thead><tr>';
    foreach ($data['head'] as $head) {
        echo '<th scope="col">' . e($head) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($data['rows'] as $row) {
        if (strpos($row[0], '@') === 0) {
            echo '<tr class="group"><th scope="rowgroup" colspan="' . $columns . '">' . e(substr($row[0], 1)) . '</th></tr>';
            continue;
        }
        $highlight = end($row) === 'hl';
        if ($highlight) {
            array_pop($row);
        }
        echo '<tr' . ($highlight ? ' class="hl"' : '') . '><th scope="row">' . e($row[0]) . '</th>';
        foreach (array_slice($row, 1) as $cell) {
            echo '<td>' . e($cell) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Mô hình kinh doanh</p>
        <h1>Ba nguồn doanh thu, <span class="text-gradient">một hệ sinh thái</span></h1>
        <p class="lead">Phí thành viên, dịch vụ y tế & tư vấn, và affiliate dropship — cùng dự báo cho Tri Ân Care, Tri Ân Store và Tri Ân Complex.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container card-grid">
        <div class="card reveal"><span class="icon-tile"><?= icon('crown') ?></span><h2 style="font-size:1.3rem">Phí thành viên</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Gói miễn phí: Theo dõi sức khỏe cơ bản.</span></li>
                <li><?= icon('check') ?><span>Gói cao cấp: AI, cảnh báo nâng cao, tư vấn bác sĩ (99.000 – 299.000 VNĐ/tháng).</span></li>
                <li><?= icon('check') ?><span>Bán đồng hồ.</span></li>
            </ul>
        </div>
        <div class="card reveal"><span class="icon-tile"><?= icon('stethoscope') ?></span><h2 style="font-size:1.3rem">Dịch vụ y tế & tư vấn</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Đặt lịch khám online và tư vấn từ xa.</span></li>
                <li><?= icon('check') ?><span>Liên kết với bên thứ 3, take commission.</span></li>
            </ul>
        </div>
        <div class="card reveal"><span class="icon-tile"><?= icon('package') ?></span><h2 style="font-size:1.3rem">Affiliate Dropship</h2>
            <ul class="feature-list">
                <li><?= icon('check') ?><span>Phân phối thiết bị y tế, thực phẩm hỗ trợ sức khoẻ.</span></li>
                <li><?= icon('check') ?><span>Người dùng giới thiệu, nhận hoa hồng.</span></li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-rose" id="forecast-care">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Dự báo</p><h2>Forecast Tri Ân Care</h2></div>
        <?php forecast_table($care, 'Forecast Tri Ân Care 2025–2029'); ?>
        <p class="muted" style="margin-top:12px;font-size:.92rem">Đơn vị tiền: VNĐ. Vuốt ngang để xem đủ các năm trên điện thoại.</p>
    </div>
</section>

<section class="section" id="forecast-store">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Dự báo</p><h2>Forecast Tri Ân Store</h2></div>
        <?php forecast_table($store, 'Forecast Tri Ân Store 2025–2029'); ?>
        <p class="muted" style="margin-top:12px;font-size:.92rem">Đơn vị tiền: VNĐ.</p>
    </div>
</section>

<section class="section section-rose" id="forecast-complex">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Dự báo</p><h2>Forecast Tri Ân Complex</h2></div>
        <?php forecast_table($complex, 'Forecast Tri Ân Complex 2026–2028'); ?>
        <p style="margin-top:22px"><a class="link-arrow" href="<?= e(url('nha-dau-tu/')) ?>">Xem kế hoạch huy động vốn <?= icon('arrow-right') ?></a></p>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
