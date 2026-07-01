<header class="site-header" data-site-header>
    <div class="container header-inner">
        <a class="brand-lockup" href="<?= e(url('/')) ?>" aria-label="Kennetic Concepts home">
            <span class="brand-mark" aria-hidden="true">K<span class="spark">✦</span></span>
            <span class="brand-text"><span>Kennetic</span><span>Concepts</span></span>
        </a>

        <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">
            <span></span><span></span><span></span>
            <span class="sr-only">Toggle navigation</span>
        </button>

        <nav class="site-nav" id="site-nav" data-site-nav aria-label="Primary navigation">
            <?php foreach ($navigation as $item): ?>
                <a class="nav-link <?= !empty($item['button']) ? 'nav-link--button' : '' ?> <?= is_active($currentPath, $item['path']) ? 'is-active' : '' ?>" href="<?= e(url($item['path'])) ?>">
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main id="main">
