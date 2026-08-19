<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Modern Menswear';
$featured = product_query(['per_page' => 6, 'sort' => 'newest'])['products'];
require __DIR__ . '/includes/header.php';
?>
<section class="py-5 bg-light">
    <div class="container py-5">
        <p class="text-uppercase small letter-spacing">Vérano Men</p>
        <h1 class="display-3 fw-bold">Modern style.<br>Timeless confidence.</h1>
        <p class="lead col-lg-6"><?= e(SITE_TAGLINE) ?> Discover considered essentials, tailored layers, and everyday icons.</p>
        <a class="btn btn-gold px-4" href="<?= e(url('shop.php')) ?>">Explore the collection</a>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><h2>Selected arrivals</h2><a href="<?= e(url('shop.php')) ?>">View all</a></div>
    <div class="row g-4">
        <?php foreach ($featured as $product): ?>
            <div class="col-12 col-md-6 col-lg-4" data-reveal>
                <article class="card h-100 border-0 shadow-sm">
                    <img class="card-img-top" src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                    <div class="card-body"><p class="small text-muted mb-1"><?= e($product['category_name']) ?></p><h3 class="h5"><?= e($product['name']) ?></h3><p class="mb-0"><?= money($product['sale_price'] ?: $product['price']) ?></p></div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
