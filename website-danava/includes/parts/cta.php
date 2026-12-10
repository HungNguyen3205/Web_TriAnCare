<section class="cta-band">
    <div class="container cta-inner">
        <div>
            <h2><?= e($title) ?></h2>
            <p><?= e($text) ?></p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-light" href="<?= e(url('lien-he/')) ?>">Nhận tư vấn <?= icon('arrow-right') ?></a>
            <a class="btn btn-outline-light" href="tel:<?= e(site('contact.hotline_tel')) ?>"><?= icon('phone') ?> <?= e(site('contact.hotline_display')) ?></a>
        </div>
    </div>
</section>
