<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId ? (db()->prepare('SELECT * FROM categories WHERE id=?')->execute([$editId]) ?: null) : null;
$category = ['name'=>'','slug'=>'','description'=>'','image'=>'','status'=>'active'];
if ($editId) { $stmt=db()->prepare('SELECT * FROM categories WHERE id=?'); $stmt->execute([$editId]); $category=$stmt->fetch() ?: $category; }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $action = (string) ($_POST['action'] ?? 'save');
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $count=db()->prepare('SELECT COUNT(*) FROM products WHERE category_id=?'); $count->execute([$id]);
        if ((int)$count->fetchColumn() > 0) { flash('error','Category cannot be deleted while products reference it.'); }
        else { db()->prepare('DELETE FROM categories WHERE id=?')->execute([$id]); flash('success','Category deleted.'); }
        redirect('admin/categories.php');
    }
    $name=trim((string)($_POST['name']??'')); $slug=slugify((string)($_POST['slug']??$name)); $description=trim((string)($_POST['description']??'')); $status=in_array($_POST['status']??'', ['active','inactive'],true)?$_POST['status']:'active';
    if ($name==='') $error='Category name is required.';
    if (!$error) {
        $check=db()->prepare('SELECT id FROM categories WHERE slug=? AND id<>?'); $check->execute([$slug,$id]); if($check->fetch()) $error='That slug is already in use.';
    }
    if (!$error) {
        if($id) db()->prepare('UPDATE categories SET name=?,slug=?,description=?,status=? WHERE id=?')->execute([$name,$slug,$description,$status,$id]);
        else db()->prepare('INSERT INTO categories(name,slug,description,status) VALUES(?,?,?,?)')->execute([$name,$slug,$description,$status]);
        flash('success',$id?'Category updated.':'Category created.'); redirect('admin/categories.php');
    }
}
$rows=db()->query('SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name')->fetchAll();
$pageTitle='Categories'; require __DIR__ . '/../includes/admin-header.php';
?>
<div class="row g-4"><div class="col-lg-7"><h1 class="h2 mb-4">Categories</h1><div class="table-responsive bg-white"><table class="table"><thead><tr><th>Name</th><th>Slug</th><th>Products</th><th></th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['slug']) ?></td><td><?= (int)$row['product_count'] ?></td><td><a href="<?= e(url('admin/categories.php?edit='.$row['id'])) ?>">Edit</a> <form class="d-inline" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-link btn-sm text-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></div><div class="col-lg-5"><h2 class="h4"><?= $editId?'Edit':'Add' ?> category</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post" class="bg-white p-3"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$editId ?>"><div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($category['name']) ?>" required></div><div class="mb-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($category['slug']) ?>"></div><div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description"><?= e($category['description']) ?></textarea></div><div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= $category['status']==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= $category['status']==='inactive'?'selected':'' ?>>Inactive</option></select></div><button class="btn btn-gold">Save category</button></form></div></div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
