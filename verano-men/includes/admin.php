<?php
declare(strict_types=1);
require_once __DIR__ . '/admin-auth.php';

function admin_product(int $id): ?array
{
    $stmt = db()->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function admin_products(array $filters = []): array
{
    $where = ['1=1'];
    $params = [];
    if (($filters['search'] ?? '') !== '') {
        $where[] = '(p.name LIKE ? OR p.slug LIKE ? OR p.brand LIKE ?)';
        $term = '%' . $filters['search'] . '%';
        array_push($params, $term, $term, $term);
    }
    if (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['category_id'];
    }
    if (($filters['status'] ?? '') !== '' && in_array($filters['status'], ['active', 'inactive'], true)) {
        $where[] = 'p.status = ?';
        $params[] = $filters['status'];
    }
    $count = db()->prepare('SELECT COUNT(*) FROM products p WHERE ' . implode(' AND ', $where));
    $count->execute($params);
    $pagination = paginate((int) $count->fetchColumn(), (int) ($filters['per_page'] ?? 15), (int) ($filters['page'] ?? 1));
    $stmt = db()->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.created_at DESC, p.id DESC LIMIT ? OFFSET ?');
    $params[] = $pagination['per_page'];
    $params[] = $pagination['offset'];
    $stmt->execute($params);
    return ['products' => $stmt->fetchAll(), 'pagination' => $pagination];
}

function admin_upload_product_image(array $file): array
{
    $result = validate_image_upload($file);
    if (!$result['valid']) return $result;
    $directory = PROJECT_ROOT . '/uploads/products';
    if (!is_dir($directory)) mkdir($directory, 0775, true);
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $result['filename'])) {
        return ['valid' => false, 'error' => 'Unable to save the uploaded image.'];
    }
    return ['valid' => true, 'path' => 'uploads/products/' . $result['filename']];
}

function admin_delete_local_image(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/products/')) {
        $file = PROJECT_ROOT . '/' . $path;
        if (is_file($file)) unlink($file);
    }
}
