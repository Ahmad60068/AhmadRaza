<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
require_valid_csrf();
$id = (int) ($_POST['id'] ?? 0);
$product = admin_product($id);
if (!$product) { flash('error', 'Product not found.'); redirect('admin/products.php'); }
$pdo = db();
$orderCheck = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
$orderCheck->execute([$id]);
$hasOrderHistory = (int) $orderCheck->fetchColumn() > 0;

if ($hasOrderHistory) {
    $pdo->prepare("UPDATE products SET status='inactive' WHERE id=?")->execute([$id]);
    flash('success', 'Product deactivated because order history references it.');
    redirect('admin/products.php');
}

$imagePaths = [$product['image']];
$gallery = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = ?');
$gallery->execute([$id]);
foreach ($gallery->fetchAll() as $image) {
    $imagePaths[] = $image['image_path'];
}

$pdo->beginTransaction();
try {
    $pdo->prepare('DELETE FROM cart_items WHERE product_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM wishlist_items WHERE product_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    $pdo->commit();
    foreach (array_unique($imagePaths) as $path) {
        admin_delete_local_image($path);
    }
    flash('success', 'Product and its related images were permanently deleted.');
} catch (Throwable $exception) {
    $pdo->rollBack();
    flash('error', 'The product could not be deleted.');
}
redirect('admin/products.php');
