<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Please enter a valid email address.');
} else {
    $stmt = db()->prepare("INSERT INTO newsletter_subscribers (email, status) VALUES (?, 'subscribed') ON DUPLICATE KEY UPDATE status = 'subscribed'");
    $stmt->execute([$email]);
    flash('success', 'Thanks for subscribing to Vérano Men.');
}
redirect('index.php');
