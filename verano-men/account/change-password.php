<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_login();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    $user = current_user();
    if (!$user || !password_verify($current, $user['password'])) $errors[] = 'Current password is incorrect.';
    if (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
    if ($new !== $confirm) $errors[] = 'New passwords do not match.';
    if (!$errors) {
        $stmt = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), (int) $user['id']]);
        flash('success', 'Your password has been changed.');
        redirect('account/change-password.php');
    }
}
$pageTitle = 'Change Password';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><h1>Change Password</h1></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="col-lg-7"><?= csrf_field() ?><div class="mb-3"><label class="form-label" for="current_password">Current password</label><input autocomplete="current-password" class="form-control" id="current_password" name="current_password" type="password" required></div><div class="mb-3"><label class="form-label" for="new_password">New password</label><input autocomplete="new-password" class="form-control" id="new_password" name="new_password" type="password" required></div><div class="mb-3"><label class="form-label" for="confirm_password">Confirm new password</label><input autocomplete="new-password" class="form-control" id="confirm_password" name="confirm_password" type="password" required></div><button class="btn btn-gold" type="submit">Update password</button></form></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
