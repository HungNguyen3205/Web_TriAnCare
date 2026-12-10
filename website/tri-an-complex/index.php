<?php
require dirname(__DIR__) . '/includes/helpers.php';
$page = [
    'key' => 'complex',
    'path' => 'tri-an-complex/',
    'title' => 'Tri Ân Complex — khu phức hợp chăm sóc & nghỉ dưỡng',
    'description' => 'Tri Ân Complex: viện dưỡng lão chuyên sâu, chăm sóc sức khỏe vật lý trị liệu, trạm dừng nghỉ, nhà hàng, trung tâm thương mại mini. Cấu trúc mỗi khu 3 ha và mô hình kinh doanh.',
    'breadcrumbs' => [['Tri Ân Complex', 'tri-an-complex/']],
];
require SITE_ROOT . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container split">
        <div>
            <p class="eyebrow">Tri Ân Complex</p>
            <h1>Tri Ân Complex — <span class="text-gradient">doanh thu dịch vụ lâu dài</span></h1>
            <p class="lead">Tổng cộng 28 khu: 84 ha, hình thành một “vành đai chăm sóc & du lịch ven biển”.</p>
        </div>
        <figure class="photo"><img src="<?= e(asset('images/complex-1.jpg')) ?>" alt="Phối cảnh tòa nhà Tri Ân Health & Wellness và trạm dừng nghỉ ven biển" width="987" height="853"></figure>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <div class="section-head"><p class="eyebrow">Thành phần</p><h2>Năm mảng dịch vụ trong một khu phức hợp</h2></div>
        <div class="card-grid">
            <div class="card reveal"><span class="icon-tile"><?= icon('heart-handshake') ?></span><h3>Viện dưỡng lão chuyên sâu</h3><p class="muted">Kết hợp với Tri Ân Care cung cấp các gói dịch vụ chăm sóc chuyên biệt cho người cao tuổi.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('activity') ?></span><h3>Chăm sóc sức khỏe vật lý trị liệu</h3><p class="muted">Cùng Tri Ân Care cung cấp các dịch vụ phục hồi và trị liệu.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('map-pin') ?></span><h3>Trạm dừng nghỉ</h3><p class="muted">Cung cấp một điểm dừng chân thoải mái cho du khách, kích cầu du lịch.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('utensils') ?></span><h3>Nhà hàng</h3><p class="muted">Cung cấp trải nghiệm ẩm thực đa dạng.</p></div>
            <div class="card reveal"><span class="icon-tile"><?= icon('shopping-bag') ?></span><h3>Trung tâm thương mại mini</h3><p class="muted">Các gian hàng offline của Tri Ân Store và cung cấp các lựa chọn đặc sản vùng miền đa dạng cho khách hàng mua sắm tiện lợi.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <figure class="photo reveal" style="margin-bottom:36px"><img src="<?= e(asset('images/complex-2.jpg')) ?>" alt="Phối cảnh tổng thể khu phức hợp ven biển với nhà thấp tầng mái xanh và hai tòa tháp" width="1366" height="1024" loading="lazy"></figure>
        <h2 class="section-title">Cấu trúc mỗi khu phức hợp (3 ha)</h2>
        <div class="table-scroll">
            <table class="data-table text">
                <thead><tr><th scope="col">Phân khu</th><th scope="col">Diện tích</th><th scope="col">Chức năng chính</th></tr></thead>
                <tbody>
                    <tr><th scope="row">BĐS dưỡng lão cao cấp</th><td>1.2 ha</td><td>Căn hộ tiện nghi, dịch vụ chăm sóc 24/7, sinh hoạt cộng đồng cho người già</td></tr>
                    <tr><th scope="row">Viện dưỡng lão</th><td>0.8 ha</td><td>Khám chữa bệnh, phục hồi chức năng, trị liệu truyền thống</td></tr>
                    <tr><th scope="row">Trạm dừng nghỉ hiện đại</th><td>0.7 ha</td><td>Nhà hàng, cà phê, bãi xe, trạm sạc điện, điểm dừng chân ven biển</td></tr>
                    <tr><th scope="row">Trung tâm thương mại</th><td>0.3 ha</td><td>Bán và quảng bá đặc sản vùng miền, trải nghiệm văn hóa</td></tr>
                </tbody>
            </table>
        </div>
        <p class="muted" style="margin-top:14px">Tổng cộng 28 khu: 84 ha, hình thành một “vành đai chăm sóc & du lịch ven biển”.</p>
    </div>
</section>

<section class="section section-rose">
    <div class="container">
        <h2 class="section-title">Mô hình kinh doanh Tri Ân Complex</h2>
        <div class="split" style="align-items:start">
            <div class="table-scroll">
                <table class="data-table text" style="min-width:0">
                    <thead><tr><th scope="col">Hoạt động</th><th scope="col">Nguồn doanh thu</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Bán bất động sản dưỡng lão</th><td>Căn hộ cao tầng, biệt thự đơn lập.<br>40 nhà đất đơn lập: Khoảng 6 tỷ VND/căn<br>300 căn hộ dưỡng lão: 1,75 tỷ VND/căn</td></tr>
                        <tr><th scope="row">Vận hành dịch vụ cho thuê</th><td>Chia sẻ doanh thu cho thuê (45% cho công ty, 55% cho nhà đầu tư)</td></tr>
                        <tr><th scope="row">Dịch vụ chăm sóc, y tế · Trung tâm thương mại</th><td>Doanh thu từ viện dưỡng lão, chăm sóc sức khỏe, nhà hàng, đặc sản vùng miền</td></tr>
                    </tbody>
                </table>
            </div>
            <figure class="photo"><img src="<?= e(asset('images/complex-3.jpg')) ?>" alt="Phối cảnh khu phức hợp Tri Ân ven biển lúc hoàng hôn" width="1300" height="867" loading="lazy"></figure>
        </div>
        <p class="note" style="margin-top:22px"><?= icon('info') ?><span>Mô hình tài chính bền vững: bán sinh lời nhanh – vận hành tạo dòng tiền dài hạn.</span></p>

        <h3 style="margin:44px 0 18px;font-size:1.5rem">Vận hành, chia sẻ lợi nhuận</h3>
        <div class="card-grid two">
            <div class="card reveal"><span class="tag">1</span><h3 style="margin-top:12px">Chia lợi nhuận</h3><p class="muted">Chủ sở hữu cho thuê lại - vận hành, chia 85% cho nhà đầu tư. Tri Ân 15%.</p></div>
            <div class="card reveal"><span class="tag">2</span><h3 style="margin-top:12px">Quản lý tập trung</h3><p class="muted">Hệ thống xử lý bảo trì, chăm sóc khách hàng và AI Tri Ân Care giám sát sức khoẻ các cụ từ xa.</p></div>
        </div>
        <p style="margin-top:26px"><a class="link-arrow" href="<?= e(url('mo-hinh-kinh-doanh/#forecast-complex')) ?>">Xem Forecast Tri Ân Complex <?= icon('arrow-right') ?></a></p>
    </div>
</section>
<?php
cta_band();
require SITE_ROOT . '/includes/footer.php';
