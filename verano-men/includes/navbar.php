<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$user = current_user();
$navCategories = categories();
$navCategoriesBySlug = [];
foreach ($navCategories as $category) {
    $navCategoriesBySlug[$category['slug']] = $category;
}
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: 'index.php');
$shopIsActive = in_array($currentPage, ['shop.php', 'search.php', 'product.php'], true);
$shirtsCategory = $navCategoriesBySlug['mens-shirts'] ?? null;
$tshirtsCategory = $navCategoriesBySlug['mens-t-shirts'] ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top vm-navbar" aria-label="Primary navigation">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>"><?= e(site_value('site_name', SITE_NAME)) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="<?= e(url('about.php')) ?>" <?= $currentPage === 'about.php' ? 'aria-current="page"' : '' ?>>About</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'services.php' ? 'active' : '' ?>" href="<?= e(url('services.php')) ?>" <?= $currentPage === 'services.php' ? 'aria-current="page"' : '' ?>>Services</a></li>
                <li class="nav-item"><a class="nav-link <?= $shopIsActive ? 'active' : '' ?>" href="<?= e(url('shop.php')) ?>" <?= $shopIsActive ? 'aria-current="page"' : '' ?>>Shop</a></li>
                <?php if ($shirtsCategory): ?><li class="nav-item"><a class="nav-link <?= $shopIsActive && (int) ($_GET['category_id'] ?? 0) === (int) $shirtsCategory['id'] ? 'active' : '' ?>" href="<?= e(url('shop.php?category_id=' . $shirtsCategory['id'])) ?>"><?= e($shirtsCategory['name']) ?></a></li><?php endif; ?>
                <?php if ($tshirtsCategory): ?><li class="nav-item"><a class="nav-link <?= $shopIsActive && (int) ($_GET['category_id'] ?? 0) === (int) $tshirtsCategory['id'] ? 'active' : '' ?>" href="<?= e(url('shop.php?category_id=' . $tshirtsCategory['id'])) ?>"><?= e($tshirtsCategory['name']) ?></a></li><?php endif; ?>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="<?= e(url('contact.php')) ?>" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>>Contact</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><form class="d-flex" method="get" action="<?= e(url('search.php')) ?>"><label class="visually-hidden" for="nav-search">Search</label><input class="form-control form-control-sm" id="nav-search" name="q" placeholder="Search" type="search"><button class="btn btn-sm btn-outline-light ms-1" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Search</span></button></form></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('wishlist.php')) ?>"><i class="bi bi-heart"></i> Wishlist <span class="badge text-bg-warning"><?= wishlist_count() ?></span></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('cart.php')) ?>"><i class="bi bi-bag"></i> Cart <span class="badge text-bg-warning"><?= cart_count() ?></span></a></li>
                <?php if ($user): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('account/dashboard.php')) ?>"><i class="bi bi-person"></i> My Account</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('logout.php')) ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('login.php')) ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('register.php')) ?>">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
