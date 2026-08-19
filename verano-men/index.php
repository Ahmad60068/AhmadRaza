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
<section class="hero section-space" data-hero>
    <div class="container py-5">
        <p class="eyebrow hero-line" data-hero-line>Vérano Men / Spring Edit</p>
        <h1 class="hero-line" data-hero-line>DEFINE<br>YOUR STYLE</h1>
        <p class="lead hero-line" data-hero-line>Premium men's fashion designed for confidence, comfort and modern living.</p>
        <div class="d-flex flex-wrap gap-2 hero-line" data-hero-line>
            <a class="btn btn-gold" href="<?= e(url('shop.php')) ?>">Shop collection</a>
            <a class="btn btn-outline-light" href="<?= e(url('shop.php?sort=newest')) ?>">Explore new arrivals</a>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="section-heading mb-5" data-reveal>
            <p class="eyebrow">The collection</p>
            <h2>Essential pieces.<br>Considered details.</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($homeCategories as $category): ?>
                <div class="col-6 col-lg-3" data-reveal>
                    <a class="text-decoration-none" href="<?= e(url('shop.php?category_id=' . $category['id'])) ?>">
                        <div class="card border-0 category-tile h-100">
                            <img src="<?= e(url($category['image'])) ?>" alt="<?= e($category['name']) ?>" loading="lazy">
                            <div class="card-body">
                                <p class="eyebrow mb-2">Explore</p>
                                <h3 class="mb-0"><?= e($category['name']) ?></h3>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php foreach ([['Featured selection', 'A sharper edit for every setting.', $featured], ['New arrivals', 'Fresh silhouettes, familiar confidence.', $newArrivals], ['Best sellers', 'The pieces our community returns to.', $bestSellers]] as $collection): ?>
    <section class="section-space pt-0">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 section-heading" data-reveal>
                <div>
                    <p class="eyebrow"><?= e($collection[0]) ?></p>
                    <h2 class="mb-0"><?= e($collection[1]) ?></h2>
                </div>
                <a class="link-underline" href="<?= e(url('shop.php')) ?>">View all <span aria-hidden="true">↗</span></a>
            </div>
            <div class="row g-4 product-grid">
                <?php foreach ($collection[2] as $product): ?>
                    <div class="col-12 col-md-6 col-lg-3" data-reveal>
                        <?php require __DIR__ . '/includes/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<section class="section-space bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-reveal>
                <p class="eyebrow">The Vérano edit</p>
                <h2>Clothes for the life you lead.</h2>
                <p class="lead">From first meetings to late dinners, our considered wardrobe brings clarity to every day.</p>
                <a class="btn btn-dark mt-3" href="<?= e(url('about.php')) ?>">Read our story</a>
            </div>
            <div class="col-lg-7" data-reveal>
                <img class="img-fluid w-100" src="<?= e(url('assets/images/products/category-casual.jpg')) ?>" alt="Vérano Men casual collection" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="section-heading mb-5" data-reveal>
            <p class="eyebrow">Why Vérano</p>
            <h2>Quiet confidence, built in.</h2>
        </div>
        <div class="row g-4">
            <?php foreach ([['bi-gem', 'Quality first', 'Thoughtful fabrics and durable construction made for repeated wear.'], ['bi-scissors', 'Considered design', 'Clean lines and purposeful details that reward a closer look.'], ['bi-heart', 'Human service', 'Helpful support from discovery through delivery and beyond.']] as [$icon, $title, $copy]): ?>
                <div class="col-md-4" data-reveal>
                    <div class="border-top border-dark pt-4">
                        <i class="bi <?= e($icon) ?> fs-2 text-warning" aria-hidden="true"></i>
                        <h3 class="mt-4"><?= e($title) ?></h3>
                        <p class="text-muted mb-0"><?= e($copy) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-dark text-light">
    <div class="container py-4">
        <div class="row text-center g-4">
            <?php foreach ([[$stats['products'], 'Active styles'], [$stats['customers'], 'Customers'], [$stats['orders'], 'Orders placed'], [$stats['delivered'], 'Delivered']] as [$value, $label]): ?>
                <div class="col-6 col-lg-3" data-reveal>
                    <strong class="display-5 text-white" data-counter="<?= (int) $value ?>">0</strong><span class="text-warning fs-3">+</span>
                    <p class="small text-white-50 mb-0"><?= e($label) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 section-heading" data-reveal>
            <div>
                <p class="eyebrow">From our community</p>
                <h2>What customers say.</h2>
            </div>
            <a class="link-underline" href="<?= e(url('shop.php')) ?>">Find your fit <span aria-hidden="true">↗</span></a>
        </div>
        <div class="row g-4">
            <?php foreach ($homeReviews as $review): ?>
                <div class="col-md-4" data-reveal>
                    <figure class="review-card h-100 mb-0">
                        <div class="text-warning"><?= str_repeat('★', (int) $review['rating']) ?></div>
                        <blockquote class="my-4">“<?= e($review['comment']) ?>”</blockquote>
                        <figcaption class="small text-muted"><?= e($review['full_name'] ?: 'Vérano customer') ?> · <?= e($review['product_name']) ?></figcaption>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="newsletter-band section-space bg-dark text-light">
    <div class="container text-center">
        <p class="eyebrow">The private edit</p>
        <h2 class="text-white">Stay ahead of the curve.</h2>
        <p class="text-white-50">New drops, thoughtful edits, and private offers. Nothing noisy.</p>
        <form class="row justify-content-center g-2 mt-4" method="post" action="<?= e(url('actions/newsletter-subscribe.php')) ?>">
            <div class="col-md-5">
                <?= csrf_field() ?>
                <label class="visually-hidden" for="home-email">Email</label>
                <input class="form-control" id="home-email" name="email" type="email" placeholder="Your email address" required>
            </div>
            <div class="col-auto"><button class="btn btn-gold" type="submit">Subscribe</button></div>
        </form>
    </div>
</section>

<section class="section-space text-center">
    <div class="container" data-reveal>
        <p class="eyebrow">Your next uniform</p>
        <h2>Ready to define your style?</h2>
        <a class="btn btn-gold mt-3" href="<?= e(url('shop.php')) ?>">Shop the collection</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
