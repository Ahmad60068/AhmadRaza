<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin.php';
require_admin();

$pdo = db();
$stats = [
    'products' => (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'customers' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'pending' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Pending','Confirmed','Processing','Shipped')")->fetchColumn(),
    'delivered' => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Delivered'")->fetchColumn(),
    'sales' => (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'Cancelled'")->fetchColumn(),
];
$recentOrders = $pdo->query('SELECT order_number, full_name, total, status, created_at FROM orders ORDER BY created_at DESC, id DESC LIMIT 6')->fetchAll();
$recentMessages = $pdo->query('SELECT id, name, subject, status, created_at FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();
$chartRows = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS orders, COALESCE(SUM(CASE WHEN status <> 'Cancelled' THEN total ELSE 0 END), 0) AS sales FROM orders WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH) GROUP BY month ORDER BY month")->fetchAll();
$pageTitle = 'Admin dashboard';

require __DIR__ . '/../includes/admin-header.php';
?>
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <p class="eyebrow">Administration</p>
        <h1 class="mb-0">Dashboard</h1>
    </div>
</div>
<div class="row g-3 mb-4">
    <?php foreach ([['Products', $stats['products']], ['Customers', $stats['customers']], ['Orders', $stats['orders']], ['Pending', $stats['pending']], ['Delivered', $stats['delivered']], ['Sales', money($stats['sales'])]] as [$label, $value]): ?>
        <div class="col-6 col-xl-2">
            <div class="stat-card h-100">
                <div class="eyebrow text-muted mb-2"><?= e($label) ?></div>
                <strong class="h4 mb-0"><?= e((string) $value) ?></strong>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-xl-7">
        <div class="card border-0 p-4 h-100">
            <h2 class="h5">Orders and sales</h2>
            <canvas id="salesChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card border-0 p-4 h-100">
            <h2 class="h5">Recent orders</h2>
            <?php foreach ($recentOrders as $order): ?>
                <div class="d-flex justify-content-between gap-3 border-bottom py-3 small">
                    <span><?= e($order['order_number']) ?><br><?= e($order['full_name']) ?></span>
                    <span class="text-end"><?= money($order['total']) ?><br><?= e($order['status']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card border-0 p-4">
            <h2 class="h5">Recent messages</h2>
            <?php foreach ($recentMessages as $message): ?>
                <div class="border-bottom py-3 small"><?= e($message['name']) ?> — <?= e($message['subject']) ?> <span class="text-muted">(<?= e($message['status']) ?>)</span></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($chartRows, 'month')) ?>,
        datasets: [
            {label: 'Sales', data: <?= json_encode(array_map('floatval', array_column($chartRows, 'sales'))) ?>, backgroundColor: '#c9a24a'},
            {label: 'Orders', data: <?= json_encode(array_map('intval', array_column($chartRows, 'orders'))) ?>, backgroundColor: '#1c1c1c'}
        ]
    },
    options: {responsive: true, plugins: {legend: {labels: {usePointStyle: true}}}}
});
</script>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
