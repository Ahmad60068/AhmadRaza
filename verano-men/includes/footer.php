<?php declare(strict_types=1); ?>
</main>
<footer class="border-top mt-5 py-4 bg-light">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. <?= e(SITE_TAGLINE) ?></span>
        <span><?= e(CONTACT_EMAIL) ?> &middot; <?= e(CONTACT_PHONE) ?></span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
