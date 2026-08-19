<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}
require_valid_csrf();
$data = [
    'name' => trim((string) ($_POST['name'] ?? '')),
    'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
    'phone' => trim((string) ($_POST['phone'] ?? '')),
    'subject' => trim((string) ($_POST['subject'] ?? '')),
    'message' => trim((string) ($_POST['message'] ?? '')),
];
$errors = [];
if ($data['name'] === '') $errors[] = 'Please enter your name.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
if ($data['subject'] === '') $errors[] = 'Please enter a subject.';
if ($data['message'] === '') $errors[] = 'Please enter a message.';
if ($errors) {
    flash('error', implode(' ', $errors));
} else {
    $stmt = db()->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$data['name'], $data['email'], $data['phone'] ?: null, $data['subject'], $data['message']]);
    flash('success', 'Thanks for reaching out. Our team will be in touch soon.');
}
redirect('contact.php');
