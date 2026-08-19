<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$product = admin_product($id);
if (!$product) { require __DIR__ . '/../404.php'; exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (['name','description','brand','sizes','colors','status'] as $field) $product[$field] = trim((string) ($_POST[$field] ?? ''));
    $product['category_id'] = (int) ($_POST['category_id'] ?? 0); $product['price'] = (float) ($_POST['price'] ?? 0); $product['sale_price'] = trim((string) ($_POST['sale_price'] ?? '')); $product['stock'] = (int) ($_POST['stock'] ?? 0);
    foreach (['name','description','brand'] as $field) if ($product[$field] === '') $errors[] = ucfirst($field) . ' is required.';
    if (!$product['category_id']) $errors[] = 'Category is required.';
    if ($product['price'] < 0 || ($product['sale_price'] !== '' && (!is_numeric($product['sale_price']) || (float) $product['sale_price'] > $product['price']))) $errors[] = 'Price values are invalid.';
    $newImage = null;
    if (!$errors && !empty($_FILES['image']['name'])) { $upload = admin_upload_product_image($_FILES['image']); if (!$upload['valid']) $errors[] = $upload['error']; else $newImage = $upload['path']; }
    $gallery = [];
    if (!$errors) foreach (($_FILES['gallery_images']['name'] ?? []) as $index => $name) { if (!$name) continue; $file = ['name'=>$_FILES['gallery_images']['name'][$index],'type'=>$_FILES['gallery_images']['type'][$index],'tmp_name'=>$_FILES['gallery_images']['tmp_name'][$index],'error'=>$_FILES['gallery_images']['error'][$index],'size'=>$_FILES['gallery_images']['size'][$index]]; $upload = admin_upload_product_image($file); if (!$upload['valid']) $errors[]=$upload['error']; else $gallery[]=$upload['path']; }
    if (!$errors) {
        $stmt = db()->prepare('UPDATE products SET name=?, slug=?, category_id=?, description=?, price=?, sale_price=?, stock=?, sizes=?, colors=?, brand=?, image=?, is_featured=?, is_new_arrival=?, is_best_seller=?, status=? WHERE id=?');
        $slug = slugify($product['name']); $exists = db()->prepare('SELECT id FROM products WHERE slug=? AND id<>?'); $exists->execute([$slug,$id]); if ($exists->fetch()) $slug .= '-' . $id;
        $image = $newImage ?: $product['image'];
        $stmt->execute([$product['name'],$slug,$product['category_id'],$product['description'],$product['price'],$product['sale_price']===''?null:(float)$product['sale_price'],$product['stock'],$product['sizes'],$product['colors'],$product['brand'],$image,!empty($_POST['is_featured'])?1:0,!empty($_POST['is_new_arrival'])?1:0,!empty($_POST['is_best_seller'])?1:0,in_array($product['status'],['active','inactive'],true)?$product['status']:'active',$id]);
        if ($newImage) admin_delete_local_image($product['image']);
        $galleryStmt = db()->prepare('INSERT INTO product_images (product_id, image_path, alt_text, sort_order) VALUES (?, ?, ?, ?)');
        foreach ($gallery as $sort => $path) $galleryStmt->execute([$id,$path,$product['name'],$sort]);
        flash('success','Product updated.'); redirect('admin/edit-product.php?id='.$id);
    }
}
$pageTitle = 'Edit product';
require __DIR__ . '/../includes/admin-header.php';
?>
<h1 class="h2 mb-4">Edit product</h1><?php require __DIR__ . '/_product-form.php'; ?><?php require __DIR__ . '/../includes/admin-footer.php'; ?>
