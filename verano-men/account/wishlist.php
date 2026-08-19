<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_once __DIR__ . '/../includes/wishlist.php';
require_login();
$items = wishlist_items();
$pageTitle = 'Wishlist';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><h1>Wishlist</h1></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><div class="row g-3"><?php foreach ($items as $item): ?><div class="col-md-6"><div class="card h-100 border-0 shadow-sm"><div class="card-body d-flex justify-content-between gap-3"><div><div class="small text-muted"><?= e($item['category_name']) ?></div><h2 class="h5"><?= e($item['name']) ?></h2><p><?= money($item['sale_price'] ?: $item['price']) ?></p></div><div class="text-end"><form method="post" action="<?= e(url('actions/wishlist-move-to-cart.php')) ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>"><button class="btn btn-sm btn-gold">Move to cart</button></form><form method="post" action="<?= e(url('actions/wishlist-toggle.php')) ?>" class="mt-2"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>"><button class="btn btn-sm btn-outline-danger">Remove</button></form></div></div></div></div><?php endforeach; ?></div><?php if (!$items): ?><p class="text-muted">Your wishlist is empty.</p><?php endif; ?></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
