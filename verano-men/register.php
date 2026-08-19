<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (current_user()) redirect('account/dashboard.php');
$errors = [];
$values = ['full_name' => '', 'email' => '', 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $values = array_merge($values, array_intersect_key($_POST, $values));
    $result = register_user($_POST);
    $errors = $result['errors'];
    if ($result['success']) {
        flash('success', 'Your account is ready.');
        redirect('account/dashboard.php');
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-6">
    <h1 class="mb-4">Create your account</h1>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" value="<?= e($values['full_name']) ?>" required><?php if (isset($errors['full_name'])): ?><div class="text-danger small"><?= e($errors['full_name']) ?></div><?php endif; ?></div>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input autocomplete="username" class="form-control" id="email" name="email" type="email" value="<?= e($values['email']) ?>" required><?php if (isset($errors['email'])): ?><div class="text-danger small"><?= e($errors['email']) ?></div><?php endif; ?></div>
        <div class="mb-3"><label class="form-label" for="phone">Phone <span class="text-muted">(optional)</span></label><input class="form-control" id="phone" name="phone" value="<?= e($values['phone']) ?>"></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input autocomplete="new-password" class="form-control" id="password" name="password" type="password" required><?php if (isset($errors['password'])): ?><div class="text-danger small"><?= e($errors['password']) ?></div><?php endif; ?></div>
        <button class="btn btn-gold w-100" type="submit">Create account</button>
    </form>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
