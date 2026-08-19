<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/orders.php';
$items = cart_items();
if (!$items) {
    flash('error', 'Add an item to your cart before checking out.');
    redirect('cart.php');
}
$user = current_user();
$values = ['full_name' => $user['full_name'] ?? '', 'email' => $user['email'] ?? '', 'phone' => $user['phone'] ?? '', 'address' => $user['address'] ?? '', 'city' => $user['city'] ?? '', 'postal_code' => $user['postal_code'] ?? '', 'country' => $user['country'] ?? 'Pakistan', 'payment_method' => 'Cash on Delivery', 'notes' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach ($values as $key => $value) $values[$key] = trim((string) ($_POST[$key] ?? $value));
    foreach (['full_name', 'email', 'phone', 'address', 'city', 'postal_code', 'country', 'payment_method'] as $field) if ($values[$field] === '') $errors[$field] = 'This field is required.';
    if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
    if (!in_array($values['payment_method'], ['Cash on Delivery', 'Demo Payment'], true)) $errors['payment_method'] = 'Please choose a valid payment method.';
    if (!$errors) {
        $result = create_order($values);
        if ($result['success']) redirect('order-success.php');
        $errors['form'] = $result['message'];
    }
}
$totals = cart_totals($items);
$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><h1>Checkout</h1><div class="row g-5"><div class="col-lg-7"><?php if (isset($errors['form'])): ?><div class="alert alert-danger"><?= e($errors['form']) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="row g-3"><?php foreach (['full_name' => 'Full Name', 'email' => 'Email', 'phone' => 'Phone', 'address' => 'Address', 'city' => 'City', 'postal_code' => 'Postal Code', 'country' => 'Country'] as $field => $label): ?><div class="<?= $field === 'address' ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="<?= e($field) ?>"><?= e($label) ?></label><input class="form-control <?= isset($errors[$field]) ? 'is-invalid' : '' ?>" id="<?= e($field) ?>" name="<?= e($field) ?>" type="<?= $field === 'email' ? 'email' : 'text' ?>" value="<?= e($values[$field]) ?>" required><?php if (isset($errors[$field])): ?><div class="invalid-feedback"><?= e($errors[$field]) ?></div><?php endif; ?></div><?php endforeach; ?><div class="col-12"><label class="form-label" for="payment_method">Payment Method</label><select class="form-select <?= isset($errors['payment_method']) ? 'is-invalid' : '' ?>" id="payment_method" name="payment_method" required><option <?= $values['payment_method'] === 'Cash on Delivery' ? 'selected' : '' ?>>Cash on Delivery</option><option <?= $values['payment_method'] === 'Demo Payment' ? 'selected' : '' ?>>Demo Payment</option></select></div><div class="col-12"><label class="form-label" for="notes">Order notes <span class="text-muted">(optional)</span></label><textarea class="form-control" id="notes" name="notes" rows="3"><?= e($values['notes']) ?></textarea></div></div><button class="btn btn-gold mt-4" type="submit">Place order</button></form></div><aside class="col-lg-5"><div class="card bg-light border-0 p-4"><h2 class="h4">Order summary</h2><?php foreach ($items as $item): ?><div class="d-flex justify-content-between small mb-2"><span><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></span><strong><?= money($item['line_total']) ?></strong></div><?php endforeach; ?><hr><div class="d-flex justify-content-between"><span>Subtotal</span><strong><?= money($totals['subtotal']) ?></strong></div><div class="d-flex justify-content-between"><span>Shipping</span><strong><?= $totals['shipping'] ? money($totals['shipping']) : 'Free' ?></strong></div><div class="d-flex justify-content-between h5 mt-2"><span>Total</span><strong><?= money($totals['total']) ?></strong></div></div></aside></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
