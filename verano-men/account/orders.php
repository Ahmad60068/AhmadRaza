<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_login();
$user = current_user();
$result = account_orders((int) $user['id'], (int) ($_GET['page'] ?? 1));
$pageTitle = 'My Orders';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><h1>My Orders</h1></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($result['orders'] as $order): ?><tr><td><?= e($order['order_number']) ?></td><td><?= e(date('M j, Y', strtotime($order['created_at']))) ?></td><td><?= money($order['total']) ?></td><td><span class="badge text-bg-secondary"><?= e($order['status']) ?></span></td><td><a href="<?= e(url('account/order-details.php?id=' . (int) $order['id'])) ?>">View details</a></td></tr><?php endforeach; ?></tbody></table></div><?php if (!$result['orders']): ?><p class="text-muted">No orders yet.</p><?php endif; ?><?php if ($result['pagination']['pages'] > 1): ?><nav><ul class="pagination"><?php for ($page = 1; $page <= $result['pagination']['pages']; $page++): ?><li class="page-item <?= $page === $result['pagination']['current'] ? 'active' : '' ?>"><a class="page-link" href="<?= e(url('account/orders.php?page=' . $page)) ?>"><?= $page ?></a></li><?php endfor; ?></ul></nav><?php endif; ?></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
