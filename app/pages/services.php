<section class="section section--top page-hero">
    <div class="container narrow reveal">
        <p class="eyebrow">Services</p>
        <h1>Repair, build, extend, host, and support digital systems.</h1>
        <p class="lead">Kennetic helps organizations stabilize broken websites, build missing tools, extend Shopify storefronts, and move toward managed web care that does not hand clients the raccoon interface.</p>
    </div>
</section>

<section class="section section--panel">
    <div class="container card-grid card-grid--two">
        <?php foreach ($services as $service): ?>
            <article class="wide-card reveal">
                <div class="service-card__icon" aria-hidden="true"><?= $service['icon'] ?></div>
                <h2><?= e($service['title']) ?></h2>
                <p><?= e($service['summary']) ?></p>
                <a class="btn btn--ghost" href="<?= e(url($service['path'])) ?>">View service <span>→</span></a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require app_path('partials/cta-band.php'); ?>
