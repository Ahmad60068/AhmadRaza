<?php
declare(strict_types=1);
$pageTitle = 'Services';
$services = [['bi-gem', 'Premium Quality', 'Materials and construction selected for a wardrobe that lasts.'], ['bi-truck', 'Fast Delivery', 'Reliable delivery across Pakistan with clear order updates.'], ['bi-arrow-repeat', 'Easy Returns', 'A straightforward returns experience when something is not quite right.'], ['bi-shield-check', 'Secure Shopping', 'Secure sessions, prepared queries, and trusted payment choices.'], ['bi-headset', 'Customer Support', 'Real people ready to help with fit, orders, and product questions.'], ['bi-grid', 'Curated Collections', 'A focused edit that makes building your personal uniform simple.']];
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><p class="text-uppercase small text-muted">The Vérano standard</p><h1>Designed around your day.</h1><p class="lead col-lg-7">Everything we do is built to make modern menswear feel effortless.</p><div class="row g-4 mt-4"><?php foreach ($services as [$icon, $name, $description]): ?><div class="col-md-6 col-lg-4"><div class="card border-0 bg-light h-100 p-4"><i class="bi <?= e($icon) ?> display-6 text-warning"></i><h2 class="h4 mt-3"><?= e($name) ?></h2><p class="mb-0"><?= e($description) ?></p></div></div><?php endforeach; ?></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
