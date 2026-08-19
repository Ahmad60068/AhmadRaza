<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
$filters = ['search'=>trim((string)($_GET['q']??'')),'category_id'=>(int)($_GET['category_id']??0),'status'=>(string)($_GET['status']??''),'page'=>(int)($_GET['page']??1),'per_page'=>15];
$result = admin_products($filters);
$pageTitle = 'Products';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="eyebrow mb-2">Catalog management</p>
        <h1 class="h2 mb-0">Products</h1>
    </div>
    <a class="btn btn-gold" href="<?= e(url('admin/add-product.php')) ?>">Add product</a>
</div>
<form class="row g-2 mb-4" method="get">
    <div class="col-md-5">
        <input class="form-control" name="q" placeholder="Search products" value="<?= e($filters['search']) ?>">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="category_id">
            <option value="0">All categories</option>
            <?php foreach (categories() as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= $filters['category_id'] == $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="status">
            <option value="">All statuses</option>
            <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-dark w-100">Filter</button>
    </div>
</form>
<div class="table-responsive bg-white">
    <table class="table align-middle">
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($result['products'] as $product): ?>
            <tr>
                <td><?= e($product['name']) ?></td>
                <td><?= e($product['category_name']) ?></td>
                <td><?= money($product['sale_price'] ?: $product['price']) ?></td>
                <td><?= (int) $product['stock'] ?></td>
                <td><span class="badge <?= $product['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($product['status']) ?></span></td>
                <td>
                    <a href="<?= e(url('admin/edit-product.php?id=' . $product['id'])) ?>">Edit</a>
                    <form class="d-inline" method="post" action="<?= e(url('admin/delete-product.php')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                        <button class="btn btn-link btn-sm text-danger" type="submit">Delete / deactivate</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
