<?php
declare(strict_types=1);

$cardProduct = $product ?? [];
$defaultSize = trim(explode(',', (string) ($cardProduct['sizes'] ?? ''))[0] ?? '');
$defaultColor = trim(explode(',', (string) ($cardProduct['colors'] ?? ''))[0] ?? '');
$isSale = (float) ($cardProduct['sale_price'] ?? 0) > 0;
$isOutOfStock = (int) ($cardProduct['stock'] ?? 0) < 1;
$reviewCount = (int) ($cardProduct['review_count'] ?? 0);
$rating = (int) round((float) ($cardProduct['average_rating'] ?? 0));
?>
<article class="card product-card h-100 border-0">
    <a href="<?= e(url('product.php?slug=' . urlencode($cardProduct['slug']))) ?>" class="product-card-image">
        <img src="<?= e(url($cardProduct['image'])) ?>" alt="<?= e($cardProduct['name']) ?>" loading="lazy">
        <?php if ($isOutOfStock): ?>
            <span class="product-stock-badge">Out of stock</span>
        <?php elseif ($isSale): ?>
            <span class="product-stock-badge">Sale</span>
        <?php endif; ?>
    </a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between gap-2">
            <span class="small text-muted"><?= e($cardProduct['category_name'] ?? '') ?></span>
        </div>
        <h2 class="h5 mt-2">
            <a class="text-decoration-none text-dark" href="<?= e(url('product.php?slug=' . urlencode($cardProduct['slug']))) ?>">
                <?= e($cardProduct['name']) ?>
            </a>
        </h2>
        <p class="product-rating small mb-2" aria-label="<?= $reviewCount ? $rating . ' out of 5 stars' : 'No reviews yet' ?>">
            <span class="rating-stars" aria-hidden="true"><?= str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?></span>
            <?php if ($reviewCount): ?>
                <span class="text-muted"><?= number_format((float) ($cardProduct['average_rating'] ?? 0), 1) ?> (<?= $reviewCount ?>)</span>
            <?php else: ?>
                <span class="text-muted">No reviews yet</span>
            <?php endif; ?>
        </p>
        <p class="mb-3">
            <strong><?= money($cardProduct['sale_price'] ?: $cardProduct['price']) ?></strong>
            <?php if ($isSale): ?><del class="small text-muted ms-2"><?= money($cardProduct['price']) ?></del><?php endif; ?>
        </p>
        <div class="mt-auto d-flex gap-2">
            <?php if ($isOutOfStock): ?>
                <a class="btn btn-outline-dark btn-sm flex-grow-1" href="<?= e(url('product.php?slug=' . urlencode($cardProduct['slug']))) ?>">View details</a>
            <?php else: ?>
                <form method="post" action="<?= e(url('actions/cart-add.php')) ?>" class="flex-grow-1">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $cardProduct['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="size" value="<?= e($defaultSize) ?>">
                    <input type="hidden" name="color" value="<?= e($defaultColor) ?>">
                    <button class="btn btn-gold btn-sm w-100" type="submit">Add to cart</button>
                </form>
            <?php endif; ?>
            <form method="post" action="<?= e(url('actions/wishlist-toggle.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $cardProduct['id'] ?>">
                <button class="btn btn-outline-dark btn-sm" type="submit" aria-label="Add <?= e($cardProduct['name']) ?> to wishlist"><i class="bi bi-heart"></i></button>
            </form>
        </div>
    </div>
</article>
