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
<section class="section-space">
    <div class="container">
        <div class="mb-5">
            <p class="eyebrow">Customer account</p>
            <h1 class="display-4 mb-2">Welcome, <?= e($user['full_name']) ?>.</h1>
            <p class="text-muted mb-0">Your personal space for orders, profile details, and saved pieces.</p>
        </div>
        <div class="row g-5">
            <?php require __DIR__ . '/_sidebar.php'; ?>
            <div class="col-lg-9">
                <div class="row g-3 mb-5">
                    <?php foreach ([['Orders', $stats['total']], ['Pending', $stats['pending']], ['Delivered', $stats['completed']], ['Wishlist', $stats['wishlist']]] as [$label, $value]): ?>
                        <div class="col-6 col-xl-3">
                            <div class="stat-card h-100">
                                <div class="eyebrow text-muted mb-2"><?= e($label) ?></div>
                                <strong><?= (int) $value ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="card border-0 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">Recent orders</h2>
                        <a class="link-underline" href="<?= e(url('account/orders.php')) ?>">View all</a>
                    </div>
                    <?php if (!$recent): ?>
                        <p class="text-muted mb-0">You have not placed an order yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
                                <tbody>
                                <?php foreach ($recent as $order): ?>
                                    <tr>
                                        <td><?= e($order['order_number']) ?></td>
                                        <td><?= e(date('M j, Y', strtotime($order['created_at']))) ?></td>
                                        <td><?= money($order['total']) ?></td>
                                        <td><span class="badge text-bg-secondary"><?= e($order['status']) ?></span></td>
                                        <td><a href="<?= e(url('account/order-details.php?id=' . (int) $order['id'])) ?>">Details</a></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
