<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function cart_owner(): array
{
    if (!empty($_SESSION['customer_user_id'])) {
        return ['user_id' => (int) $_SESSION['customer_user_id'], 'session_id' => null];
    }
    return ['user_id' => null, 'session_id' => cart_session_key()];
}

function resolve_cart(bool $create = true): ?array
{
    $owner = cart_owner();
    $pdo = db();
    if ($owner['user_id'] !== null) {
        $stmt = $pdo->prepare('SELECT * FROM cart WHERE user_id = ? LIMIT 1');
        $stmt->execute([$owner['user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM cart WHERE session_id = ? LIMIT 1');
        $stmt->execute([$owner['session_id']]);
    }
    $cart = $stmt->fetch();
    if ($cart || !$create) {
        return $cart ?: null;
    }
    if ($owner['user_id'] !== null) {
        $stmt = $pdo->prepare('INSERT INTO cart (user_id) VALUES (?)');
        $stmt->execute([$owner['user_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO cart (session_id) VALUES (?)');
        $stmt->execute([$owner['session_id']]);
    }
    $stmt = $pdo->prepare('SELECT * FROM cart WHERE id = ?');
    $stmt->execute([(int) $pdo->lastInsertId()]);
    return $stmt->fetch() ?: null;
}

function product_option_valid(?string $choice, ?string $options): bool
{
    if (!$options) return true;
    if (!$choice) return false;
    $allowed = array_map('trim', explode(',', $options));
    return in_array($choice, $allowed, true);
}

function add_to_cart(int $productId, int $quantity = 1, ?string $size = null, ?string $color = null): array
{
    $quantity = max(1, $quantity);
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) return ['success' => false, 'message' => 'That product is no longer available.'];
    if ((int) $product['stock'] < 1) return ['success' => false, 'message' => 'That product is currently out of stock.'];
    if (!product_option_valid($size, $product['sizes']) || !product_option_valid($color, $product['colors'])) {
        return ['success' => false, 'message' => 'Please choose a valid size and color.'];
    }
    $cart = resolve_cart(true);
    $find = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND (size <=> ?) AND (color <=> ?) LIMIT 1');
    $find->execute([(int) $cart['id'], $productId, $size, $color]);
    $existing = $find->fetch();
    $newQuantity = $quantity + (int) ($existing['quantity'] ?? 0);
    if ($newQuantity > (int) $product['stock']) {
        return ['success' => false, 'message' => 'Only ' . (int) $product['stock'] . ' item(s) are available.'];
    }
    if ($existing) {
        $update = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?');
        $update->execute([$newQuantity, (int) $existing['id']]);
    } else {
        $insert = $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)');
        $insert->execute([(int) $cart['id'], $productId, $quantity, $size, $color]);
    }
    return ['success' => true, 'message' => $product['name'] . ' was added to your cart.'];
}

function update_cart_item(int $itemId, int $quantity): array
{
    $cart = resolve_cart(false);
    if (!$cart) return ['success' => false, 'message' => 'Your cart is empty.'];
    $pdo = db();
    $stmt = $pdo->prepare('SELECT ci.id, p.stock FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.id = ? AND ci.cart_id = ?');
    $stmt->execute([$itemId, (int) $cart['id']]);
    $item = $stmt->fetch();
    if (!$item) return ['success' => false, 'message' => 'Cart item not found.'];
    if ($quantity <= 0) {
        $pdo->prepare('DELETE FROM cart_items WHERE id = ?')->execute([$itemId]);
        return ['success' => true, 'message' => 'Item removed from your cart.'];
    }
    if ($quantity > (int) $item['stock']) return ['success' => false, 'message' => 'Only ' . (int) $item['stock'] . ' item(s) are available.'];
    $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?')->execute([$quantity, $itemId]);
    return ['success' => true, 'message' => 'Cart updated.'];
}

function remove_cart_item(int $itemId): array
{
    $cart = resolve_cart(false);
    if (!$cart) return ['success' => false, 'message' => 'Your cart is empty.'];
    $stmt = db()->prepare('DELETE FROM cart_items WHERE id = ? AND cart_id = ?');
    $stmt->execute([$itemId, (int) $cart['id']]);
    return ['success' => true, 'message' => 'Item removed from your cart.'];
}

function cart_items(): array
{
    $cart = resolve_cart(false);
    if (!$cart) return [];
    $stmt = db()->prepare('SELECT ci.*, p.name, p.slug, p.image, p.price, p.sale_price, p.stock, p.status, COALESCE(p.sale_price, p.price) AS unit_price, (ci.quantity * COALESCE(p.sale_price, p.price)) AS line_total FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.cart_id = ? ORDER BY ci.created_at DESC');
    $stmt->execute([(int) $cart['id']]);
    return $stmt->fetchAll();
}

function cart_totals(?array $items = null): array
{
    $items = $items ?? cart_items();
    $subtotal = array_reduce($items, static fn(float $total, array $item): float => $total + (float) $item['line_total'], 0.0);
    $shipping = $subtotal > 0 && $subtotal < free_shipping_threshold() ? shipping_fee() : 0.0;
    return ['subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping];
}
