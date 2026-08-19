<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'verano_men';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';

    try {
        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (PDOException $exception) {
        http_response_code(503);
        $safeMessage = 'We are unable to connect to the store right now. Please try again shortly.';
        if (PHP_SAPI === 'cli') {
            throw new RuntimeException($safeMessage, 0, $exception);
        }
        exit('<!doctype html><html lang="en"><head><meta charset="utf-8"><title>' . SITE_NAME . '</title></head><body><main><h1>' . SITE_NAME . '</h1><p>' . $safeMessage . '</p></main></body></html>');
    }
}
