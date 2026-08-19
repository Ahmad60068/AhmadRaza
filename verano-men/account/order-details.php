<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_login();
$order = account_order((int) current_user()['id'], (int) ($_GET['id'] ?? 0));
if (!$order) {
    require __DIR__ . '/../404.php';
    exit;
}
$pageTitle = 'Order ' . $order['order_number'];
$timeline = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered'];
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><h1><?= e($order['order_number']) ?></h1><p class="text-muted"><?= e(date('M j, Y g:i A', strtotime($order['created_at']))) ?></p></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><div class="mb-4"><?php foreach ($timeline as $step): ?><span class="badge <?= $step === $order['status'] ? 'text-bg-warning' : 'text-bg-light' ?> me-1"><?= e($step) ?></span><?php if ($step === $order['status']) break; ?><?php endforeach; ?><?php if ($order['status'] === 'Cancelled'): ?><span class="badge text-bg-danger">Cancelled</span><?php endif; ?></div><div class="card border-0 shadow-sm mb-4"><div class="card-body"><?php foreach ($order['items'] as $item): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= e($item['product_name']) ?> × <?= (int) $item['quantity'] ?></span><strong><?= money((float) $item['unit_price'] * (int) $item['quantity']) ?></strong></div><?php endforeach; ?><div class="d-flex justify-content-between mt-3"><span>Subtotal</span><strong><?= money($order['subtotal']) ?></strong></div><div class="d-flex justify-content-between"><span>Shipping</span><strong><?= $order['shipping'] ? money($order['shipping']) : 'Free' ?></strong></div><div class="d-flex justify-content-between h5"><span>Total</span><strong><?= money($order['total']) ?></strong></div></div></div><h2 class="h4">Shipping details</h2><p><?= e($order['full_name']) ?><br><?= e($order['address']) ?><br><?= e($order['city']) ?>, <?= e($order['postal_code']) ?><br><?= e($order['country']) ?><br><?= e($order['phone']) ?> · <?= e($order['email']) ?></p></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
