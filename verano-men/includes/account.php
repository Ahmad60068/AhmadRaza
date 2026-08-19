<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

function account_order_stats(int $userId): array
{
    $stmt = db()->prepare("SELECT COUNT(*) AS total, SUM(status IN ('Pending','Confirmed','Processing','Shipped')) AS pending, SUM(status IN ('Delivered')) AS completed FROM orders WHERE user_id = ?");
    $stmt->execute([$userId]);
    $stats = $stmt->fetch() ?: ['total' => 0, 'pending' => 0, 'completed' => 0];
    $wish = db()->prepare('SELECT COUNT(*) FROM wishlist_items wi JOIN wishlist w ON w.id = wi.wishlist_id WHERE w.user_id = ?');
    $wish->execute([$userId]);
    $stats['wishlist'] = (int) $wish->fetchColumn();
    return array_map('intval', $stats);
}

function account_orders(int $userId, int $page = 1, int $perPage = 10): array
{
    $count = db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
    $count->execute([$userId]);
    $pagination = paginate((int) $count->fetchColumn(), $perPage, $page);
    $stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?');
    $stmt->execute([$userId, $pagination['per_page'], $pagination['offset']]);
    return ['orders' => $stmt->fetchAll(), 'pagination' => $pagination];
}

function account_order(int $userId, int $orderId): ?array
{
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch();
    if (!$order) return null;
    $items = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
    $items->execute([$orderId]);
    $order['items'] = $items->fetchAll();
    return $order;
}
