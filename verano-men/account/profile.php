<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/account.php';
require_login();
$user = current_user();
$values = ['full_name' => $user['full_name'], 'phone' => $user['phone'] ?? '', 'address' => $user['address'] ?? '', 'city' => $user['city'] ?? '', 'postal_code' => $user['postal_code'] ?? '', 'country' => $user['country'] ?? 'Pakistan'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach ($values as $key => $value) $values[$key] = trim((string) ($_POST[$key] ?? ''));
    if (mb_strlen($values['full_name']) < 2) $errors['full_name'] = 'Please enter your full name.';
    if ($values['phone'] === '') $errors['phone'] = 'Please enter your phone number.';
    if (!$errors) {
        $stmt = db()->prepare('UPDATE users SET full_name = ?, phone = ?, address = ?, city = ?, postal_code = ?, country = ? WHERE id = ?');
        $stmt->execute([$values['full_name'], $values['phone'], $values['address'] ?: null, $values['city'] ?: null, $values['postal_code'] ?: null, $values['country'] ?: null, (int) $user['id']]);
        flash('success', 'Your profile has been updated.');
        redirect('account/profile.php');
    }
}
$pageTitle = 'My Profile';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="row g-4"><div class="col-12"><h1>My Profile</h1></div><?php require __DIR__ . '/_sidebar.php'; ?><div class="col-lg-9"><?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" class="row g-3"><?= csrf_field() ?><div class="col-md-6"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" value="<?= e($values['full_name']) ?>" required></div><div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" value="<?= e($user['email']) ?>" disabled></div><div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" value="<?= e($values['phone']) ?>" required></div><div class="col-12" id="address"><label class="form-label" for="address-field">Address</label><input class="form-control" id="address-field" name="address" value="<?= e($values['address']) ?>"></div><div class="col-md-4"><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" value="<?= e($values['city']) ?>"></div><div class="col-md-4"><label class="form-label" for="postal_code">Postal code</label><input class="form-control" id="postal_code" name="postal_code" value="<?= e($values['postal_code']) ?>"></div><div class="col-md-4"><label class="form-label" for="country">Country</label><input class="form-control" id="country" name="country" value="<?= e($values['country']) ?>"></div><div class="col-12"><button class="btn btn-gold" type="submit">Save profile</button></div></form></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
