<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_login();
$user = current_user();
$stats = account_order_stats((int) $user['id']);
$recent = account_orders((int) $user['id'], 1, 5)['orders'];
$pageTitle = 'My account';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><p class="text-uppercase small text-muted">Customer account</p><h1>Welcome, <?= e($user['full_name']) ?>.</h1></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><div class="row g-3 mb-4"><?php foreach ([['Orders', $stats['total']], ['Pending', $stats['pending']], ['Delivered', $stats['completed']], ['Wishlist', $stats['wishlist']]] as [$label, $value]): ?><div class="col-6 col-xl-3"><div class="card border-0 bg-light p-3"><div class="small text-muted"><?= e($label) ?></div><strong class="h3 mb-0"><?= (int) $value ?></strong></div></div><?php endforeach; ?></div><div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h4">Recent orders</h2><?php if (!$recent): ?><p class="text-muted">You have not placed an order yet.</p><?php else: ?><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($recent as $order): ?><tr><td><?= e($order['order_number']) ?></td><td><?= e(date('M j, Y', strtotime($order['created_at']))) ?></td><td><?= money($order['total']) ?></td><td><span class="badge text-bg-secondary"><?= e($order['status']) ?></span></td><td><a href="<?= e(url('account/order-details.php?id=' . (int) $order['id'])) ?>">Details</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div></div></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
