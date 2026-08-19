<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('verano_session');
    session_start();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}

function money(float|int|string $amount): string
{
    return CURRENCY_SYMBOL . ' ' . number_format((float) $amount, 0);
}

function site_value(string $key, string $fallback = ''): string
{
    if (!isset($GLOBALS['verano_site_settings'])) {
        $GLOBALS['verano_site_settings'] = [];
        try {
            foreach (db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll() as $row) {
                $GLOBALS['verano_site_settings'][$row['setting_key']] = (string) $row['setting_value'];
            }
        } catch (Throwable $exception) {
            $GLOBALS['verano_site_settings'] = [];
        }
    }
    return array_key_exists($key, $GLOBALS['verano_site_settings']) ? $GLOBALS['verano_site_settings'][$key] : $fallback;
}

function save_site_value(string $key, string $value): void
{
    $stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute([$key, $value]);
    $GLOBALS['verano_site_settings'][$key] = $value;
}

function shipping_fee(): float
{
    return (float) site_value('shipping_fee', (string) SHIPPING_FEE);
}

function free_shipping_threshold(): float
{
    return (float) site_value('free_shipping_threshold', (string) FREE_SHIPPING_THRESHOLD);
}

function slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $token = $token ?? ($_POST['csrf_token'] ?? null);
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function require_valid_csrf(): void
{
    if (!verify_csrf()) {
        http_response_code(419);
        exit('Invalid or missing CSRF token.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function paginate(int $total, int $perPage = 12, int $current = 1): array
{
    $perPage = max(1, $perPage);
    $pages = max(1, (int) ceil($total / $perPage));
    $current = min(max(1, $current), $pages);
    return ['total' => $total, 'per_page' => $perPage, 'current' => $current, 'pages' => $pages, 'offset' => ($current - 1) * $perPage];
}

function validate_image_upload(array $file, int $maxBytes = 2097152): array
{
    $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError === UPLOAD_ERR_INI_SIZE) {
        return ['valid' => false, 'error' => 'The image must be smaller than 2 MB.'];
    }
    if ($uploadError !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Please choose an image.'];
    }
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['valid' => false, 'error' => 'The image must be smaller than 2 MB.'];
    }
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
    if (!isset($allowed[$extension]) || $allowed[$extension] !== $mime) {
        return ['valid' => false, 'error' => 'Please upload a JPG, PNG, or WebP image.'];
    }
    return ['valid' => true, 'filename' => bin2hex(random_bytes(16)) . '.' . $extension, 'mime' => $mime];
}

function cart_session_key(): string
{
    if (empty($_SESSION['cart_key'])) {
        $_SESSION['cart_key'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['cart_key'];
}

function cart_count(): int
{
    $pdo = db();
    if (!empty($_SESSION['customer_user_id'])) {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(ci.quantity), 0) FROM cart c JOIN cart_items ci ON ci.cart_id = c.id WHERE c.user_id = ?');
        $stmt->execute([(int) $_SESSION['customer_user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(ci.quantity), 0) FROM cart c JOIN cart_items ci ON ci.cart_id = c.id WHERE c.session_id = ?');
        $stmt->execute([cart_session_key()]);
    }
    return (int) $stmt->fetchColumn();
}

function wishlist_count(): int
{
    $pdo = db();
    if (!empty($_SESSION['customer_user_id'])) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlist w JOIN wishlist_items wi ON wi.wishlist_id = w.id WHERE w.user_id = ?');
        $stmt->execute([(int) $_SESSION['customer_user_id']]);
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlist w JOIN wishlist_items wi ON wi.wishlist_id = w.id WHERE w.session_id = ?');
        $stmt->execute([cart_session_key()]);
    }
    return (int) $stmt->fetchColumn();
}

function product_query(array $filters = []): array
{
    $pdo = db();
    $where = ["p.status = 'active'"];
    $params = [];
    if (!empty($filters['search'])) {
        $where[] = '(p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)';
        $term = '%' . $filters['search'] . '%';
        array_push($params, $term, $term, $term);
    }
    if (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['category_id'];
    }
    foreach (['featured' => 'is_featured', 'new_arrival' => 'is_new_arrival', 'best_seller' => 'is_best_seller'] as $filterKey => $column) {
        if (!empty($filters[$filterKey])) {
            $where[] = "p.{$column} = 1";
        }
    }
    if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
        $where[] = 'COALESCE(p.sale_price, p.price) >= ?';
        $params[] = (float) $filters['min_price'];
    }
    if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
        $where[] = 'COALESCE(p.sale_price, p.price) <= ?';
        $params[] = (float) $filters['max_price'];
    }
    $sorts = ['newest' => 'p.created_at DESC, p.id DESC', 'price_low' => 'COALESCE(p.sale_price,p.price) ASC, p.id ASC', 'price_high' => 'COALESCE(p.sale_price,p.price) DESC, p.id ASC', 'name' => 'p.name ASC, p.id ASC', 'featured' => 'p.is_featured DESC, p.created_at DESC, p.id DESC'];
    $order = $sorts[$filters['sort'] ?? 'newest'] ?? $sorts['newest'];
    $count = $pdo->prepare('SELECT COUNT(*) FROM products p WHERE ' . implode(' AND ', $where));
    $count->execute($params);
    $pagination = paginate((int) $count->fetchColumn(), (int) ($filters['per_page'] ?? 12), (int) ($filters['page'] ?? 1));
    $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, COALESCE(ROUND(AVG(CASE WHEN r.status = "approved" THEN r.rating END), 1), 0) AS average_rating, COUNT(CASE WHEN r.status = "approved" THEN r.id END) AS review_count FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN reviews r ON r.product_id = p.id WHERE ' . implode(' AND ', $where) . " GROUP BY p.id ORDER BY {$order} LIMIT ? OFFSET ?");
    $values = $params;
    $values[] = $pagination['per_page'];
    $values[] = $pagination['offset'];
    $stmt->execute($values);
    return ['products' => $stmt->fetchAll(), 'pagination' => $pagination];
}

function categories(): array
{
    return db()->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name")->fetchAll();
}
