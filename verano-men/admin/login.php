<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-auth.php';
if (current_user() && !current_admin()) {
    flash('error', 'Customer accounts cannot access the administration area.');
    redirect('index.php');
}
if (current_admin()) redirect('admin/index.php');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    if (!login_admin((string) ($_POST['identity'] ?? ''), (string) ($_POST['password'] ?? ''))) $error = 'The administrator credentials are incorrect.';
    else redirect('admin/index.php');
}
$pageTitle = 'Admin sign in';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-5">
    <h1 class="mb-4">Administration</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="identity">Username or email</label><input class="form-control" id="identity" name="identity" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" required></div>
        <button class="btn btn-gold w-100" type="submit">Sign in</button>
    </form>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
