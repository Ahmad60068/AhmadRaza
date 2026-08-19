<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/cart.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$result = remove_cart_item((int) ($_POST['item_id'] ?? 0));
flash($result['success'] ? 'success' : 'error', $result['message']);
redirect('cart.php');
