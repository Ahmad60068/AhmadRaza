<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/orders.php';
$orderNumber = (string) ($_SESSION['last_order_number'] ?? '');
$order = $orderNumber !== '' ? fetch_order_for_current_owner($orderNumber) : null;
if (!$order) {
    require __DIR__ . '/404.php';
    exit;
}
$pageTitle = 'Order confirmed';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><div class="text-center mb-5"><i class="bi bi-check-circle display-3 text-success"></i><h1 class="mt-3">Thank you for your order.</h1><p class="lead">Your order number is <strong><?= e($order['order_number']) ?></strong>.</p></div><div class="row g-5"><div class="col-lg-7"><h2 class="h4">Items</h2><?php foreach ($order['items'] as $item): ?><div class="d-flex justify-content-between border-bottom py-3"><span><?= e($item['product_name']) ?> × <?= (int) $item['quantity'] ?></span><strong><?= money((float) $item['unit_price'] * (int) $item['quantity']) ?></strong></div><?php endforeach; ?></div><aside class="col-lg-5"><div class="card border-0 bg-light p-4"><h2 class="h4">Order summary</h2><div class="d-flex justify-content-between"><span>Subtotal</span><strong><?= money($order['subtotal']) ?></strong></div><div class="d-flex justify-content-between"><span>Shipping</span><strong><?= $order['shipping'] ? money($order['shipping']) : 'Free' ?></strong></div><hr><div class="d-flex justify-content-between h5"><span>Total</span><strong><?= money($order['total']) ?></strong></div><h3 class="h6 mt-4">Shipping to</h3><p class="small mb-0"><?= e($order['full_name']) ?><br><?= e($order['address']) ?><br><?= e($order['city']) ?>, <?= e($order['postal_code']) ?><br><?= e($order['country']) ?><br><?= e($order['phone']) ?></p></div></aside></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
