</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand-lockup footer-brand" href="<?= e(url('/')) ?>">
                <span class="brand-mark" aria-hidden="true">K<span class="spark">✦</span></span>
                <span class="brand-text"><span>Kennetic</span><span>Concepts</span></span>
            </a>
            <p><?= e($site['tagline']) ?></p>
        </div>
        <div>
            <h2>Services</h2>
            <ul>
                <?php foreach ($services as $service): ?>
                    <li><a href="<?= e(url($service['path'])) ?>"><?= e($service['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2>Products</h2>
            <ul>
                <?php foreach ($products as $product): ?>
                    <li><a href="<?= e(url($product['path'])) ?>"><?= e($product['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2>Contact</h2>
            <p><a href="mailto:<?= e($site['contact_email']) ?>"><?= e($site['contact_email']) ?></a></p>
            <p><?= e($site['location']) ?></p>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> Kennetic Concepts. All rights reserved.</p>
        <p class="footer-spark">✦</p>
    </div>
</footer>
<script src="<?= e(url('/assets/js/main.js')) ?>" defer></script>
</body>
</html>
