<section class="hero section section--top">
    <div class="container hero-grid">
        <div class="hero-copy reveal">
            <p class="eyebrow">Kennetic Concepts</p>
            <h1>We don’t write software. <span>We forge solutions.</span></h1>
            <p class="lead">Custom software systems. Managed web. Civic platforms. Forged for the real world. Built to last.</p>
            <div class="button-row">
                <a class="btn btn--primary" href="<?= e(url('/services')) ?>">What we do <span>→</span></a>
                <a class="btn btn--ghost" href="<?= e(url('/contact')) ?>">Let’s talk <span>→</span></a>
            </div>
        </div>
        <div class="hero-mark reveal" aria-hidden="true">
            <div class="forge-orb"></div>
            <div class="metal-k">K<span>✦</span></div>
        </div>
    </div>
</section>

<section class="section section--panel">
    <div class="container">
        <p class="eyebrow">What we do</p>
        <div class="card-grid card-grid--four">
            <?php foreach ($services as $service): ?>
                <article class="service-card reveal">
                    <div class="service-card__icon" aria-hidden="true"><?= $service['icon'] ?></div>
                    <h2><?= e($service['title']) ?></h2>
                    <p><?= e($service['summary']) ?></p>
                    <a class="text-link" href="<?= e(url($service['path'])) ?>">Explore <span>→</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section split-section">
    <div class="container split">
        <div class="reveal">
            <p class="eyebrow">About Kennetic Concepts</p>
            <h2>We forge what others patch.</h2>
            <p>I build systems that solve real problems. I step into the chaos, untangle what’s broken, and forge solutions that hold up under pressure.</p>
            <p>Clean code. Clear systems. No shortcuts. Just results.</p>
            <a class="text-link" href="<?= e(url('/about')) ?>">Read the founder notes <span>→</span></a>
        </div>
        <div class="forge-panel reveal">
            <p class="eyebrow">Proof, not puffery</p>
            <h3>Civic Anvil is the big shiny proof that your site problems do not scare us.</h3>
            <p>Civic Anvil is Kennetic’s flagship platform project: events, stories, campaigns, directories, public information, and place-based experiences under one modular roof.</p>
            <a class="btn btn--ghost" href="<?= e(url('/products/civic-anvil')) ?>">View Civic Anvil teaser <span>→</span></a>
        </div>
    </div>
</section>

<?php require app_path('partials/cta-band.php'); ?>
