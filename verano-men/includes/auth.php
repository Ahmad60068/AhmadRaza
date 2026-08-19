<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function current_user(): ?array
{
    if (empty($_SESSION['customer_user_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND status = ?');
    $stmt->execute([(int) $_SESSION['customer_user_id'], 'active']);
    return $stmt->fetch() ?: null;
}

function register_user(array $data): array
{
    $name = trim((string) ($data['full_name'] ?? ''));
    $email = strtolower(trim((string) ($data['email'] ?? '')));
    $password = (string) ($data['password'] ?? '');
    $errors = [];
    if (mb_strlen($name) < 2) $errors['full_name'] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
    if (strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
    if ($errors) return ['success' => false, 'errors' => $errors];
    $check = db()->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) return ['success' => false, 'errors' => ['email' => 'An account with this email already exists.']];
    $stmt = db()->prepare('INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), trim((string) ($data['phone'] ?? '')) ?: null]);
    $_SESSION['customer_user_id'] = (int) db()->lastInsertId();
    session_regenerate_id(true);
    return ['success' => true, 'errors' => []];
}

function login_user(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, password FROM users WHERE email = ? AND status = ?');
    $stmt->execute([strtolower(trim($email)), 'active']);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) return false;
    $_SESSION['customer_user_id'] = (int) $user['id'];
    session_regenerate_id(true);
    merge_guest_cart((int) $user['id']);
    return true;
}

function merge_guest_cart(int $userId): void
{
    $guestKey = $_SESSION['cart_key'] ?? null;
    if (!$guestKey) return;
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $find = $pdo->prepare('SELECT id FROM cart WHERE session_id = ?');
        $find->execute([$guestKey]);
        $guestId = $find->fetchColumn();
        if ($guestId) {
            $userCart = $pdo->prepare('SELECT id FROM cart WHERE user_id = ?');
            $userCart->execute([$userId]);
            $userCartId = $userCart->fetchColumn();
            if (!$userCartId) {
                $create = $pdo->prepare('INSERT INTO cart (user_id) VALUES (?)');
                $create->execute([$userId]);
                $userCartId = $pdo->lastInsertId();
            }
            $items = $pdo->prepare('SELECT product_id, quantity, size, color FROM cart_items WHERE cart_id = ?');
            $items->execute([$guestId]);
            $add = $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)');
            foreach ($items as $item) $add->execute([$userCartId, $item['product_id'], $item['quantity'], $item['size'], $item['color']]);
            $pdo->prepare('DELETE FROM cart WHERE id = ?')->execute([$guestId]);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
    }
}

function logout_user(): void
{
    unset($_SESSION['customer_user_id']);
    session_regenerate_id(true);
}

function require_login(): void
{
    if (!current_user()) {
        flash('error', 'Please sign in to continue.');
        redirect('login.php');
    }
}
