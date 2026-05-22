</main>
<footer class="site-footer">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-6">
                <p class="mb-0">&copy; <?= date('Y') ?> EstateVault. Premium real estate listings.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="<?= $basePath ?? '' ?>index.php" class="footer-link">Browse Properties</a>
                <span class="mx-2 text-muted">|</span>
                <a href="<?= $basePath ?? '' ?>admin/login.php" class="footer-link">Admin Panel</a>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= ($basePath ?? '') ?>assets/js/script.js"></script>
<?php if (!empty($extraScripts)): ?>
    <?= $extraScripts ?>
<?php endif; ?>
</body>
</html>
