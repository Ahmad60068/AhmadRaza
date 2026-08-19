<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (current_user()) redirect('account/dashboard.php');
$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !login_user($email, (string) ($_POST['password'] ?? ''))) {
        $errors['form'] = 'The email or password is incorrect.';
    } else {
        flash('success', 'Welcome back.');
        redirect('account/dashboard.php');
    }
}
$pageTitle = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-5">
    <h1 class="mb-4">Sign in</h1>
    <?php if (!empty($errors['form'])): ?><div class="alert alert-danger"><?= e($errors['form']) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input autocomplete="username" class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input autocomplete="current-password" class="form-control" id="password" name="password" type="password" required></div>
        <button class="btn btn-gold w-100" type="submit">Sign in</button>
    </form>
    <p class="mt-4">New here? <a href="<?= e(url('register.php')) ?>">Create an account</a></p>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
