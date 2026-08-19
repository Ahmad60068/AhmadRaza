<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/cart.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$quantities = is_array($_POST['quantities'] ?? null) ? $_POST['quantities'] : [];
$messages = [];
$success = true;
foreach ($quantities as $itemId => $quantity) {
    if (!ctype_digit((string) $itemId)) continue;
    $result = update_cart_item((int) $itemId, (int) $quantity);
    $success = $success && $result['success'];
    $messages[] = $result['message'];
}
flash($success ? 'success' : 'error', $messages ? implode(' ', array_unique($messages)) : 'Your cart is unchanged.');
redirect('cart.php');
