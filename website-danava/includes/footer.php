</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="logo logo-light" href="<?= e(url()) ?>" aria-label="<?= e(site('name')) ?> — Trang chủ"><?php $logoTone = 'light'; require __DIR__ . '/parts/logo.php'; unset($logoTone); ?></a>
            <p><?= e(site('tagline')) ?></p>
            <p class="footer-note">Một sản phẩm đang được phát triển bởi <a href="<?= e(site('contact.company_url')) ?>" rel="noopener" target="_blank"><?= e(site('company')) ?></a>.</p>
        </div>
<?php foreach (site('footer_nav') as $heading => $links): ?>
        <nav aria-label="<?= e($heading) ?>">
            <h2><?= e($heading) ?></h2>
            <ul>
<?php foreach ($links as [$label, $path]): ?>
                <li><a href="<?= e(url($path)) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>
<?php endforeach; ?>
        <div>
            <h2>Liên hệ tư vấn</h2>
            <ul class="footer-contact">
                <li><?= icon('phone') ?><a href="tel:<?= e(site('contact.hotline_tel')) ?>"><?= e(site('contact.hotline_display')) ?></a></li>
                <li><?= icon('mail') ?><a href="mailto:<?= e(site('contact.email')) ?>"><?= e(site('contact.email')) ?></a></li>
                <li><?= icon('globe') ?><a href="<?= e(site('contact.company_url')) ?>" rel="noopener" target="_blank">danava.com.vn</a></li>
<?php if (site('contact.zalo_url')): ?>
                <li><?= icon('message-circle') ?><a href="<?= e(site('contact.zalo_url')) ?>" rel="noopener" target="_blank">Zalo</a></li>
<?php endif; ?>
<?php if (site('contact.address')): ?>
                <li><?= icon('map-pin') ?><span><?= e(site('contact.address')) ?></span></li>
<?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> <?= e(site('legal.name')) ?> · MST <?= e(site('legal.tax_code')) ?>. Website giới thiệu sản phẩm.</p>
        <p>Hotline tư vấn không phải tổng đài cấp cứu. Chỉ số từ thiết bị đeo mang tính tham khảo, không thay thế thăm khám.</p>
    </div>
</footer>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
