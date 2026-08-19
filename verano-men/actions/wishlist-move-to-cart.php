<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/wishlist.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$result = move_wishlist_to_cart((int) ($_POST['product_id'] ?? 0));
flash($result['success'] ? 'success' : 'error', $result['message']);
redirect('wishlist.php');
