<?php
declare(strict_types=1);

require_once __DIR__ . '/cart.php';

function resolve_wishlist(bool $create = true): ?array
{
    $owner = cart_owner();
    $pdo = db();
    if ($owner['user_id'] !== null) {
        $stmt = $pdo->prepare('SELECT * FROM wishlist WHERE user_id = ? LIMIT 1');
        $stmt->execute([$owner['user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM wishlist WHERE session_id = ? LIMIT 1');
        $stmt->execute([$owner['session_id']]);
    }
    $wishlist = $stmt->fetch();
    if ($wishlist || !$create) return $wishlist ?: null;
    if ($owner['user_id'] !== null) {
        $stmt = $pdo->prepare('INSERT INTO wishlist (user_id) VALUES (?)');
        $stmt->execute([$owner['user_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO wishlist (session_id) VALUES (?)');
        $stmt->execute([$owner['session_id']]);
    }
    $stmt = $pdo->prepare('SELECT * FROM wishlist WHERE id = ?');
    $stmt->execute([(int) db()->lastInsertId()]);
    return $stmt->fetch() ?: null;
}

function add_to_wishlist(int $productId): array
{
    $stmt = db()->prepare("SELECT id, name FROM products WHERE id = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$productId]);
    if (!$stmt->fetch()) return ['success' => false, 'message' => 'That product is no longer available.'];
    $wishlist = resolve_wishlist(true);
    $stmt = db()->prepare('INSERT IGNORE INTO wishlist_items (wishlist_id, product_id) VALUES (?, ?)');
    $stmt->execute([(int) $wishlist['id'], $productId]);
    return ['success' => true, 'message' => $stmt->rowCount() ? 'Added to your wishlist.' : 'That item is already in your wishlist.'];
}

function remove_from_wishlist(int $productId): array
{
    $wishlist = resolve_wishlist(false);
    if (!$wishlist) return ['success' => true, 'message' => 'Item removed from your wishlist.'];
    $stmt = db()->prepare('DELETE FROM wishlist_items WHERE wishlist_id = ? AND product_id = ?');
    $stmt->execute([(int) $wishlist['id'], $productId]);
    return ['success' => true, 'message' => 'Item removed from your wishlist.'];
}

function toggle_wishlist(int $productId): array
{
    $wishlist = resolve_wishlist(true);
    $stmt = db()->prepare('SELECT id FROM wishlist_items WHERE wishlist_id = ? AND product_id = ?');
    $stmt->execute([(int) $wishlist['id'], $productId]);
    if ($stmt->fetch()) return remove_from_wishlist($productId);
    return add_to_wishlist($productId);
}

function wishlist_items(): array
{
    $wishlist = resolve_wishlist(false);
    if (!$wishlist) return [];
    $stmt = db()->prepare('SELECT wi.id AS wishlist_item_id, wi.product_id, p.* FROM wishlist_items wi JOIN products p ON p.id = wi.product_id WHERE wi.wishlist_id = ? AND p.status = ? ORDER BY wi.created_at DESC');
    $stmt->execute([(int) $wishlist['id'], 'active']);
    return $stmt->fetchAll();
}

function move_wishlist_to_cart(int $productId): array
{
    $wishlist = resolve_wishlist(false);
    if (!$wishlist) return ['success' => false, 'message' => 'Wishlist item not found.'];
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT p.* FROM wishlist_items wi JOIN products p ON p.id = wi.product_id WHERE wi.wishlist_id = ? AND wi.product_id = ? AND p.status = ? FOR UPDATE');
        $stmt->execute([(int) $wishlist['id'], $productId, 'active']);
        $product = $stmt->fetch();
        if (!$product) throw new RuntimeException('Wishlist item not found.');
        if ((int) $product['stock'] < 1) throw new RuntimeException('That product is currently out of stock.');
        $cart = resolve_cart(true);
        $find = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND size IS NULL AND color IS NULL LIMIT 1');
        $find->execute([(int) $cart['id'], $productId]);
        $existing = $find->fetch();
        $quantity = 1 + (int) ($existing['quantity'] ?? 0);
        if ($quantity > (int) $product['stock']) throw new RuntimeException('Only ' . (int) $product['stock'] . ' item(s) are available.');
        if ($existing) {
            $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?')->execute([$quantity, (int) $existing['id']]);
        } else {
            $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, 1)')->execute([(int) $cart['id'], $productId]);
        }
        $pdo->prepare('DELETE FROM wishlist_items WHERE wishlist_id = ? AND product_id = ?')->execute([(int) $wishlist['id'], $productId]);
        $pdo->commit();
        return ['success' => true, 'message' => 'Item moved to your cart.'];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success' => false, 'message' => $exception->getMessage() ?: 'Unable to move that item right now.'];
    }
}
