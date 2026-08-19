<?php
declare(strict_types=1);

$pageTitle = 'About Vérano Men';
require __DIR__ . '/includes/header.php';
?>
<section class="section-space bg-dark text-light">
    <div class="container">
        <div class="row align-items-end g-5">
            <div class="col-lg-7">
                <p class="eyebrow">Our story</p>
                <h1 class="text-white">Made for the moments that matter.</h1>
                <p class="lead text-white-50 mb-0">Vérano Men began with a simple belief: getting dressed should feel as good as it looks.</p>
            </div>
            <div class="col-lg-5"><img class="img-fluid" src="<?= e(url('assets/images/products/category-formal.jpg')) ?>" alt="Vérano Men formal collection"></div>
        </div>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5"><p class="eyebrow">The Vérano point of view</p><h2>Modern essentials, without the noise.</h2></div>
            <div class="col-lg-7"><p class="lead">We create a focused wardrobe of modern essentials, balancing refined details with the everyday ease of life in motion.</p><p>Each piece is designed to work harder: versatile enough for a full day, distinctive enough to feel like your own.</p></div>
        </div>
        <div class="row g-4 mt-5">
            <?php foreach ([['Our mission', 'To make premium, considered menswear accessible for every confident day.'], ['Our vision', 'A world where personal style is a quiet expression of confidence, not complication.'], ['Our values', 'Quality, intention, honesty, and genuine respect for the people we dress.']] as [$title, $copy]): ?>
                <div class="col-md-4" data-reveal><div class="border-top border-dark pt-4"><p class="eyebrow">0<?= (int) (array_search($title, ['Our mission', 'Our vision', 'Our values'], true) + 1) ?></p><h3><?= e($title) ?></h3><p class="text-muted"><?= e($copy) ?></p></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section-space bg-light">
    <div class="container">
        <div class="section-heading mb-5"><p class="eyebrow">Why choose Vérano</p><h2>Quiet confidence, built in.</h2></div>
        <div class="row g-4">
            <?php foreach ([['Quality', 'Thoughtful fabrics and durable construction made for repeated wear.'], ['Craftsmanship', 'Clean lines, considered proportions, and details that reward a closer look.'], ['Customer experience', 'Helpful service from discovery through delivery and beyond.']] as [$title, $copy]): ?>
                <div class="col-md-4"><div class="card border-0 p-4 h-100"><i class="bi bi-check2-circle fs-2 text-warning"></i><h3 class="mt-4"><?= e($title) ?></h3><p class="text-muted mb-0"><?= e($copy) ?></p></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
