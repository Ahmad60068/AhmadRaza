<?php
declare(strict_types=1);

$pageTitle = 'Services';
$services = [
    ['bi-gem', 'Premium quality', 'Materials and construction selected for a wardrobe that lasts.'],
    ['bi-truck', 'Fast delivery', 'Reliable delivery across Pakistan with clear order updates.'],
    ['bi-arrow-repeat', 'Easy returns', 'A straightforward returns experience when something is not quite right.'],
    ['bi-shield-check', 'Secure shopping', 'Secure sessions, prepared queries, and trusted payment choices.'],
    ['bi-headset', 'Customer support', 'Real people ready to help with fit, orders, and product questions.'],
    ['bi-grid', 'Curated collections', 'A focused edit that makes building your personal uniform simple.'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="section-space bg-dark text-light">
    <div class="container">
        <p class="eyebrow">The Vérano standard</p>
        <h1 class="text-white">Designed around your day.</h1>
        <p class="lead text-white-50 col-lg-7 mb-0">Everything we do is built to make modern menswear feel effortless.</p>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($services as [$icon, $name, $description]): ?>
                <div class="col-md-6 col-lg-4" data-reveal>
                    <div class="card border-0 bg-light h-100 p-4">
                        <i class="bi <?= e($icon) ?> display-6 text-warning" aria-hidden="true"></i>
                        <h2 class="h4 mt-4"><?= e($name) ?></h2>
                        <p class="text-muted mb-0"><?= e($description) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
