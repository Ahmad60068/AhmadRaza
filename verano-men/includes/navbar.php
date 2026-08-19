<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$user = current_user();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" aria-label="Primary navigation">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>">VÉRANO <span>MEN</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('shop.php')) ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('contact.php')) ?>">Contact</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('wishlist.php')) ?>"><i class="bi bi-heart"></i> Wishlist <span class="badge text-bg-warning"><?= wishlist_count() ?></span></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('cart.php')) ?>"><i class="bi bi-bag"></i> Cart <span class="badge text-bg-warning"><?= cart_count() ?></span></a></li>
                <?php if ($user): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('account/dashboard.php')) ?>"><i class="bi bi-person"></i> <?= e($user['full_name']) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('logout.php')) ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('login.php')) ?>">Sign in</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
