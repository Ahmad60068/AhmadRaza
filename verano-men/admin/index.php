<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-auth.php';
require_admin();
$admin = current_admin();
$pageTitle = 'Admin dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><p class="text-uppercase small text-muted">Administration</p><h1>Dashboard</h1><p class="lead">Welcome, <?= e($admin['name']) ?>. Store management modules will be added here.</p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
