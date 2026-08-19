<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
require_login();
$productId = (int) ($_POST['product_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$title = trim((string) ($_POST['title'] ?? ''));
$comment = trim((string) ($_POST['comment'] ?? ''));
$errors = [];
if ($productId < 1) $errors[] = 'Product not found.';
if ($rating < 1 || $rating > 5) $errors[] = 'Please choose a rating from 1 to 5.';
if ($title === '' || mb_strlen($title) > 180) $errors[] = 'Please enter a review title.';
if ($comment === '') $errors[] = 'Please enter your review.';
if (!$errors) {
    $product = db()->prepare("SELECT id FROM products WHERE id = ? AND status = 'active'");
    $product->execute([$productId]);
    if (!$product->fetch()) $errors[] = 'Product not found.';
}
if ($errors) {
    flash('error', implode(' ', $errors));
} else {
    $stmt = db()->prepare("INSERT INTO reviews (product_id, user_id, rating, title, comment, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$productId, (int) $_SESSION['customer_user_id'], $rating, $title, $comment]);
    flash('success', 'Thanks for your review. It is awaiting approval.');
}
redirect($productId > 0 ? 'product.php?id=' . $productId : 'shop.php');
