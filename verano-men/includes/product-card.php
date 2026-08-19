<?php
declare(strict_types=1);
$cardProduct = $product ?? [];
$defaultSize = trim(explode(',', (string) ($cardProduct['sizes'] ?? ''))[0] ?? '');
$defaultColor = trim(explode(',', (string) ($cardProduct['colors'] ?? ''))[0] ?? '');
?>
<article class="card product-card h-100 border-0 shadow-sm">
    <a href="<?= e(url('product.php?slug=' . urlencode($cardProduct['slug']))) ?>" class="product-card-image"><img src="<?= e(url($cardProduct['image'])) ?>" alt="<?= e($cardProduct['name']) ?>" loading="lazy"></a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between gap-2"><span class="small text-muted"><?= e($cardProduct['category_name'] ?? '') ?></span><?php if ((float) ($cardProduct['sale_price'] ?? 0) > 0): ?><span class="badge text-bg-warning">Sale</span><?php endif; ?></div>
        <h2 class="h5 mt-2"><a class="text-decoration-none text-dark" href="<?= e(url('product.php?slug=' . urlencode($cardProduct['slug']))) ?>"><?= e($cardProduct['name']) ?></a></h2>
        <p class="small mb-2"><span class="text-warning"><?= str_repeat('★', (int) round((float) ($cardProduct['average_rating'] ?? 0))) ?></span> <span class="text-muted">(<?= (int) ($cardProduct['review_count'] ?? 0) ?>)</span></p>
        <p class="mb-3"><strong><?= money($cardProduct['sale_price'] ?: $cardProduct['price']) ?></strong><?php if ((float) ($cardProduct['sale_price'] ?? 0) > 0): ?><del class="small text-muted ms-2"><?= money($cardProduct['price']) ?></del><?php endif; ?></p>
        <div class="mt-auto d-flex gap-2">
            <form method="post" action="<?= e(url('actions/cart-add.php')) ?>" class="flex-grow-1"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $cardProduct['id'] ?>"><input type="hidden" name="quantity" value="1"><input type="hidden" name="size" value="<?= e($defaultSize) ?>"><input type="hidden" name="color" value="<?= e($defaultColor) ?>"><button class="btn btn-gold btn-sm w-100" type="submit">Add to cart</button></form>
            <form method="post" action="<?= e(url('actions/wishlist-toggle.php')) ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $cardProduct['id'] ?>"><button class="btn btn-outline-dark btn-sm" type="submit" aria-label="Add <?= e($cardProduct['name']) ?> to wishlist"><i class="bi bi-heart"></i></button></form>
        </div>
    </div>
</article>
