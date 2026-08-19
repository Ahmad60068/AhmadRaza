<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/cart.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$result = add_to_cart((int) ($_POST['product_id'] ?? 0), (int) ($_POST['quantity'] ?? 1), trim((string) ($_POST['size'] ?? '')) ?: null, trim((string) ($_POST['color'] ?? '')) ?: null);
flash($result['success'] ? 'success' : 'error', $result['message']);
redirect('cart.php');
