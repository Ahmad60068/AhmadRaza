<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/wishlist.php';
$items = wishlist_items();
$pageTitle = 'Wishlist';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><h1>Your wishlist</h1><?php if (!$items): ?><div class="text-center py-5"><i class="bi bi-heart display-3 text-muted"></i><h2 class="mt-3">Your wishlist is empty</h2><p class="text-muted">Save the pieces that speak to you.</p><a class="btn btn-gold" href="<?= e(url('shop.php')) ?>">Explore the collection</a></div><?php else: ?><div class="row g-4"><?php foreach ($items as $product): ?><div class="col-12 col-md-6 col-lg-3"><article class="card h-100 border-0 shadow-sm"><a href="<?= e(url('product.php?slug=' . urlencode($product['slug']))) ?>"><img class="card-img-top" src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?>"></a><div class="card-body d-flex flex-column"><h2 class="h5"><?= e($product['name']) ?></h2><p><?= money($product['sale_price'] ?: $product['price']) ?></p><div class="mt-auto d-grid gap-2"><form method="post" action="<?= e(url('actions/wishlist-move-to-cart.php')) ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>"><button class="btn btn-gold btn-sm w-100" type="submit">Move to cart</button></form><form method="post" action="<?= e(url('actions/wishlist-toggle.php')) ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>"><button class="btn btn-outline-dark btn-sm w-100" type="submit">Remove</button></form></div></div></article></div><?php endforeach; ?></div><?php endif; ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
