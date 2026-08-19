<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Modern Menswear';
$pdo = db();
$featured = product_query(['per_page' => 8, 'featured' => 1, 'sort' => 'featured'])['products'];
$newArrivals = product_query(['per_page' => 8, 'new_arrival' => 1, 'sort' => 'newest'])['products'];
$bestSellers = product_query(['per_page' => 8, 'best_seller' => 1, 'sort' => 'newest'])['products'];
$homeCategories = array_slice(categories(), 0, 4);
$stats = [
    'products' => (int) $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn(),
    'customers' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn(),
    'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'delivered' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Delivered'")->fetchColumn(),
];
$reviewsStmt = $pdo->query("SELECT r.*, u.full_name, p.name AS product_name FROM reviews r LEFT JOIN users u ON u.id = r.user_id JOIN products p ON p.id = r.product_id WHERE r.status = 'approved' ORDER BY r.created_at DESC LIMIT 6");
$homeReviews = $reviewsStmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="py-5 bg-dark text-light">
    <div class="container py-5"><p class="text-uppercase small text-warning">Vérano Men</p><h1 class="display-2 fw-bold">DEFINE YOUR STYLE</h1><p class="lead col-lg-7">Premium men's fashion designed for confidence, comfort and modern living.</p><div class="d-flex flex-wrap gap-2"><a class="btn btn-gold px-4" href="<?= e(url('shop.php')) ?>">SHOP COLLECTION</a><a class="btn btn-outline-light px-4" href="<?= e(url('shop.php?sort=newest')) ?>">EXPLORE NEW ARRIVALS</a></div>
    </div>
</section>
<section class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><h2>Featured categories</h2><a href="<?= e(url('shop.php')) ?>">View collection</a></div><div class="row g-4"><?php foreach ($homeCategories as $category): ?><div class="col-6 col-lg-3"><a class="text-decoration-none" href="<?= e(url('shop.php?category_id=' . $category['id'])) ?>"><div class="card border-0 bg-light h-100"><img class="card-img-top" src="<?= e(url($category['image'])) ?>" alt="<?= e($category['name']) ?>"><div class="card-body"><h3 class="h5 text-dark"><?= e($category['name']) ?></h3></div></div></a></div><?php endforeach; ?></div></section>
<?php foreach ([['Featured selection', $featured], ['New arrivals', $newArrivals], ['Best sellers', $bestSellers]] as $collection): ?>
<section class="container py-4"><div class="d-flex justify-content-between align-items-center mb-4"><h2><?= e($collection[0]) ?></h2><a href="<?= e(url('shop.php')) ?>">View all</a></div><div class="row g-4"><?php foreach ($collection[1] as $product): ?><div class="col-12 col-md-6 col-lg-3" data-reveal><?php require __DIR__ . '/includes/product-card.php'; ?></div><?php endforeach; ?></div></section>
<?php endforeach; ?>
<section class="py-5 bg-light"><div class="container py-4"><div class="row align-items-center g-4"><div class="col-lg-6"><p class="text-uppercase small text-muted">The Vérano edit</p><h2>Clothes for the life you lead.</h2><p class="lead">From first meetings to late dinners, our considered wardrobe brings clarity to every day.</p><a class="btn btn-dark" href="<?= e(url('about.php')) ?>">Read our story</a></div><div class="col-lg-6"><img class="img-fluid rounded" src="<?= e(url('assets/images/products/category-casual.jpg')) ?>" alt="Vérano Men casual collection"></div></div></div></section>
<section class="container py-5"><div class="row text-center g-4"><?php foreach ([$stats['products'] . '+' => 'Active styles', $stats['customers'] . '+' => 'Customers', $stats['orders'] . '+' => 'Orders placed', $stats['delivered'] . '+' => 'Delivered'] as $value => $label): ?><div class="col-6 col-lg-3"><strong class="display-6"><?= e($value) ?></strong><p class="text-muted"><?= e($label) ?></p></div><?php endforeach; ?></div></section>
<section class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><h2>What customers say</h2><a href="<?= e(url('shop.php')) ?>">Find your fit</a></div><div class="row g-4"><?php foreach ($homeReviews as $review): ?><div class="col-md-4"><figure class="p-4 bg-light h-100 mb-0"><div class="text-warning"><?= str_repeat('★', (int) $review['rating']) ?></div><blockquote class="my-3">“<?= e($review['comment']) ?>”</blockquote><figcaption class="small text-muted"><?= e($review['full_name'] ?: 'Vérano customer') ?> · <?= e($review['product_name']) ?></figcaption></figure></div><?php endforeach; ?></div></section>
<section class="py-5 bg-dark text-light"><div class="container py-3 text-center"><h2>Stay ahead of the curve</h2><p>Join our newsletter for new drops, thoughtful edits, and private offers.</p><form class="row justify-content-center g-2" method="post" action="<?= e(url('actions/newsletter-subscribe.php')) ?>"><div class="col-md-5"><?= csrf_field() ?><label class="visually-hidden" for="home-email">Email</label><input class="form-control" id="home-email" name="email" type="email" placeholder="Your email address" required></div><div class="col-auto"><button class="btn btn-gold" type="submit">Subscribe</button></div></form></div></section>
<section class="container py-5 text-center"><h2>Ready to define your style?</h2><a class="btn btn-gold mt-2" href="<?= e(url('shop.php')) ?>">Shop the collection</a></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
