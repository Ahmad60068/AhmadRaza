<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
require_valid_csrf();
$id = (int) ($_POST['id'] ?? 0);
$product = admin_product($id);
if (!$product) { flash('error', 'Product not found.'); redirect('admin/products.php'); }
db()->prepare("UPDATE products SET status='inactive' WHERE id=?")->execute([$id]);
flash('success', 'Product deactivated to protect order history.');
redirect('admin/products.php');
