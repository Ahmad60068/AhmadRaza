<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/cart.php';

function create_order(array $data): array
{
    $pdo = db();
    $cart = resolve_cart(false);
    if (!$cart) return ['success' => false, 'message' => 'Your cart is empty.'];
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT ci.*, p.name, p.price, p.sale_price, p.stock, p.status FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.cart_id = ? FOR UPDATE');
        $stmt->execute([(int) $cart['id']]);
        $items = $stmt->fetchAll();
        if (!$items) throw new RuntimeException('Your cart is empty.');
        $subtotal = 0.0;
        foreach ($items as $item) {
            if ($item['status'] !== 'active' || (int) $item['stock'] < (int) $item['quantity']) {
                throw new RuntimeException($item['name'] . ' is no longer available in the requested quantity.');
            }
            $subtotal += (float) $item['quantity'] * (float) ($item['sale_price'] ?: $item['price']);
        }
        $shipping = $subtotal < free_shipping_threshold() ? shipping_fee() : 0.0;
        $owner = cart_owner();
        $orderNumber = '';
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = 'VM-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 5));
            $check = $pdo->prepare('SELECT id FROM orders WHERE order_number = ?');
            $check->execute([$candidate]);
            if (!$check->fetch()) {
                $orderNumber = $candidate;
                break;
            }
        }
        if (!$orderNumber) throw new RuntimeException('Unable to create a unique order number.');
        $insert = $pdo->prepare('INSERT INTO orders (order_number, user_id, session_token, full_name, email, phone, address, city, postal_code, country, payment_method, subtotal, shipping, total, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $insert->execute([
            $orderNumber, $owner['user_id'], $owner['session_id'], trim($data['full_name']), strtolower(trim($data['email'])), trim($data['phone']),
            trim($data['address']), trim($data['city']), trim($data['postal_code']), trim($data['country']), trim($data['payment_method']),
            $subtotal, $shipping, $subtotal + $shipping, 'Pending', trim((string) ($data['notes'] ?? '')) ?: null,
        ]);
        $orderId = (int) $pdo->lastInsertId();
        $addItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, size, color) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $decrement = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        foreach ($items as $item) {
            $unitPrice = (float) ($item['sale_price'] ?: $item['price']);
            $addItem->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $unitPrice, $item['size'], $item['color']]);
            $decrement->execute([$item['quantity'], $item['product_id']]);
        }
        $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([(int) $cart['id']]);
        $pdo->commit();
        $_SESSION['last_order_number'] = $orderNumber;
        return ['success' => true, 'order' => fetch_order_for_current_owner($orderNumber)];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success' => false, 'message' => $exception->getMessage() ?: 'We could not place your order. Please try again.'];
    }
}

function fetch_order_for_current_owner(string $orderNumber): ?array
{
    $owner = cart_owner();
    $pdo = db();
    if ($owner['user_id'] !== null) {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$orderNumber, $owner['user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ? AND session_token = ? AND user_id IS NULL LIMIT 1');
        $stmt->execute([$orderNumber, $owner['session_id']]);
    }
    $order = $stmt->fetch();
    if (!$order) return null;
    $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
    $stmt->execute([(int) $order['id']]);
    $order['items'] = $stmt->fetchAll();
    return $order;
}
