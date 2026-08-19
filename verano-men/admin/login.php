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
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?></title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700&family=Poppins:wght@500;600;700&display=swap"><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"></head><body class="bg-dark admin-login"><div class="container py-5"><div class="row justify-content-center"><div class="col-lg-5 bg-white rounded p-4">
    <h1 class="mb-4">Administration</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="identity">Username or email</label><input autocomplete="username" class="form-control" id="identity" name="identity" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input autocomplete="current-password" class="form-control" id="password" name="password" type="password" required></div>
        <button class="btn btn-gold w-100" type="submit">Sign in</button>
    </form>
</div></div></div></body></html>
