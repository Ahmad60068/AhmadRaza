<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = current_user();
$pageTitle = 'My account';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-8">
    <p class="text-uppercase small text-muted">Customer account</p><h1>Welcome, <?= e($user['full_name']) ?>.</h1>
    <p class="lead">Your account dashboard is ready for order history, saved addresses, and profile preferences.</p>
    <div class="card border-0 bg-light p-4"><p class="mb-1"><strong>Email</strong></p><p><?= e($user['email']) ?></p><p class="mb-1"><strong>Account status</strong></p><p class="mb-0"><?= e(ucfirst($user['status'])) ?></p></div>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
