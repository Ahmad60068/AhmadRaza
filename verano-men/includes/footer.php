<?php declare(strict_types=1); ?>
</main>
<footer class="border-top mt-5 py-5 bg-dark text-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4"><h2 class="h5"><?= e(site_value('site_name', SITE_NAME)) ?></h2><p class="text-white-50"><?= e(site_value('site_tagline', SITE_TAGLINE)) ?></p><p class="small text-white-50"><?= e(site_value('contact_address', CONTACT_ADDRESS)) ?><br><?= e(site_value('contact_phone', CONTACT_PHONE)) ?><br><?= e(site_value('contact_email', CONTACT_EMAIL)) ?></p></div>
            <div class="col-6 col-lg-2"><h3 class="h6">Quick Links</h3><ul class="list-unstyled small"><li><a class="link-light" href="<?= e(url('about.php')) ?>">About</a></li><li><a class="link-light" href="<?= e(url('services.php')) ?>">Services</a></li><li><a class="link-light" href="<?= e(url('shop.php')) ?>">Shop</a></li><li><a class="link-light" href="<?= e(url('contact.php')) ?>">Contact</a></li></ul></div>
            <div class="col-6 col-lg-2"><h3 class="h6">Categories</h3><ul class="list-unstyled small"><?php foreach (array_slice(categories(), 0, 5) as $category): ?><li><a class="link-light" href="<?= e(url('shop.php?category_id=' . $category['id'])) ?>"><?= e($category['name']) ?></a></li><?php endforeach; ?></ul></div>
            <div class="col-6 col-lg-2"><h3 class="h6">Customer Service</h3><ul class="list-unstyled small"><li><a class="link-light" href="<?= e(url('account/dashboard.php')) ?>">My Account</a></li><li><a class="link-light" href="<?= e(url('cart.php')) ?>">Cart</a></li><li><a class="link-light" href="<?= e(url('wishlist.php')) ?>">Wishlist</a></li><li><a class="link-light" href="<?= e(url('contact.php')) ?>">Help &amp; Contact</a></li></ul></div>
            <div class="col-lg-2">
                <h3 class="h6">Stay in the know</h3>
                <form method="post" action="<?= e(url('actions/newsletter-subscribe.php')) ?>">
                    <?= csrf_field() ?>
                    <label class="visually-hidden" for="footer-email">Email address</label>
                    <input class="form-control form-control-sm mb-2" id="footer-email" name="email" type="email" placeholder="Email address" required>
                    <button class="btn btn-gold btn-sm" type="submit">Subscribe</button>
                </form>
                <div class="mt-3">
                    <a class="link-light me-2" href="https://www.instagram.com/" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
                    <a class="link-light me-2" href="https://www.facebook.com/" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
                    <a class="link-light" href="https://www.pinterest.com/" aria-label="Pinterest" target="_blank" rel="noopener"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>
        </div>
        <div class="border-top border-secondary mt-4 pt-3 small text-white-50">&copy; <?= date('Y') ?> <?= e(site_value('site_name', SITE_NAME)) ?>. All rights reserved.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
