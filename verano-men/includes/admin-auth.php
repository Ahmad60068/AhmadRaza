<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) return null;
    $stmt = db()->prepare('SELECT * FROM admins WHERE id = ? AND status = ?');
    $stmt->execute([(int) $_SESSION['admin_id'], 'active']);
    return $stmt->fetch() ?: null;
}

function login_admin(string $identity, string $password): bool
{
    $stmt = db()->prepare('SELECT id, password FROM admins WHERE (username = ? OR email = ?) AND status = ?');
    $stmt->execute([trim($identity), strtolower(trim($identity)), 'active']);
    $admin = $stmt->fetch();
    if (!$admin || !password_verify($password, $admin['password'])) return false;
    $_SESSION['admin_id'] = (int) $admin['id'];
    session_regenerate_id(true);
    return true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_id']);
    session_regenerate_id(true);
}

function require_admin(): void
{
    if (current_user() && !current_admin()) {
        flash('error', 'Customer accounts cannot access the administration area.');
        redirect('index.php');
    }
    if (!current_admin()) {
        flash('error', 'Administrator access is required.');
        redirect('admin/login.php');
    }
}
