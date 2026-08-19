<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
$product = ['name'=>'','category_id'=>'','description'=>'','price'=>'','sale_price'=>'','stock'=>0,'sizes'=>'S,M,L,XL','colors'=>'Black,White','brand'=>'Vérano Men','image'=>'','status'=>'active','is_featured'=>0,'is_new_arrival'=>0,'is_best_seller'=>0];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (array_keys($product) as $field) if (isset($_POST[$field])) $product[$field] = is_array($_POST[$field]) ? '' : trim((string) $_POST[$field]);
    $product['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $product['stock'] = (int) ($_POST['stock'] ?? 0);
    foreach (['name','description','brand'] as $field) if ($product[$field] === '') $errors[] = ucfirst($field) . ' is required.';
    if (!$product['category_id']) $errors[] = 'Category is required.';
    if (!is_numeric($_POST['price'] ?? '') || (float) $_POST['price'] < 0) $errors[] = 'Price is invalid.';
    if ($product['sale_price'] !== '' && (!is_numeric($product['sale_price']) || (float) $product['sale_price'] > (float) $product['price'])) $errors[] = 'Sale price is invalid.';
    if (!$errors) {
        $slug = slugify($product['name']);
        $check = db()->prepare('SELECT id FROM products WHERE slug = ?');
        $check->execute([$slug]);
        if ($check->fetch()) $slug .= '-' . time();
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = admin_upload_product_image($_FILES['image']);
            if (!$upload['valid']) $errors[] = $upload['error']; else $imagePath = $upload['path'];
        }
        $gallery = [];
        foreach (($_FILES['gallery_images']['name'] ?? []) as $index => $name) {
            if (!$name) continue;
            $file = ['name' => $_FILES['gallery_images']['name'][$index], 'type' => $_FILES['gallery_images']['type'][$index], 'tmp_name' => $_FILES['gallery_images']['tmp_name'][$index], 'error' => $_FILES['gallery_images']['error'][$index], 'size' => $_FILES['gallery_images']['size'][$index]];
            $upload = admin_upload_product_image($file);
            if (!$upload['valid']) $errors[] = $upload['error']; else $gallery[] = $upload['path'];
        }
        if (!$errors) {
            $stmt = db()->prepare('INSERT INTO products (name, slug, category_id, description, price, sale_price, stock, sizes, colors, brand, image, is_featured, is_new_arrival, is_best_seller, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$product['name'], $slug, $product['category_id'], $product['description'], (float) $product['price'], $product['sale_price'] === '' ? null : (float) $product['sale_price'], $product['stock'], $product['sizes'], $product['colors'], $product['brand'], $imagePath, !empty($_POST['is_featured']) ? 1 : 0, !empty($_POST['is_new_arrival']) ? 1 : 0, !empty($_POST['is_best_seller']) ? 1 : 0, in_array($product['status'], ['active','inactive'], true) ? $product['status'] : 'active']);
            $id = (int) db()->lastInsertId();
            $galleryStmt = db()->prepare('INSERT INTO product_images (product_id, image_path, alt_text, sort_order) VALUES (?, ?, ?, ?)');
            foreach ($gallery as $sort => $path) $galleryStmt->execute([$id, $path, $product['name'], $sort]);
            flash('success', 'Product created.');
            redirect('admin/edit-product.php?id=' . $id);
        }
    }
}
$pageTitle = 'Add product';
require __DIR__ . '/../includes/admin-header.php';
?>
<h1 class="h2 mb-4">Add product</h1><?php require __DIR__ . '/_product-form.php'; ?><?php require __DIR__ . '/../includes/admin-footer.php'; ?>
