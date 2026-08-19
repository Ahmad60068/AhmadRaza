<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$filters = ['search' => trim((string) ($_GET['q'] ?? '')), 'category_id' => (int) ($_GET['category_id'] ?? 0), 'min_price' => $_GET['min_price'] ?? '', 'max_price' => $_GET['max_price'] ?? '', 'sort' => $_GET['sort'] ?? 'newest', 'page' => (int) ($_GET['page'] ?? 1)];
$result = product_query($filters);
$pageTitle = 'Shop';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><h1>Shop</h1><p class="text-muted">Explore the current Vérano Men collection.</p><div class="row g-4">
<?php foreach ($result['products'] as $product): ?><div class="col-md-4"><article class="card h-100 border-0 shadow-sm"><img class="card-img-top" src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?>"><div class="card-body"><h2 class="h5"><?= e($product['name']) ?></h2><p><?= money($product['sale_price'] ?: $product['price']) ?></p></div></article></div><?php endforeach; ?>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
