<aside class="bg-dark text-light p-3" style="width:260px">
    <a class="navbar-brand text-light d-block mb-4" href="<?= e(url('admin/index.php')) ?>"><?= e(site_value('site_name', SITE_NAME)) ?> <small>ADMIN</small></a>
    <nav class="nav flex-column gap-1">
        <a class="nav-link text-light" href="<?= e(url('admin/index.php')) ?>">Dashboard</a>
        <a class="nav-link text-light" href="<?= e(url('admin/products.php')) ?>">Products</a>
        <a class="nav-link text-light" href="<?= e(url('admin/categories.php')) ?>">Categories</a>
        <a class="nav-link text-light" href="<?= e(url('admin/orders.php')) ?>">Orders</a>
        <a class="nav-link text-light" href="<?= e(url('admin/customers.php')) ?>">Customers</a>
        <a class="nav-link text-light" href="<?= e(url('admin/messages.php')) ?>">Messages</a>
        <a class="nav-link text-light" href="<?= e(url('admin/reviews.php')) ?>">Reviews</a>
        <a class="nav-link text-light" href="<?= e(url('admin/settings.php')) ?>">Settings</a>
    </nav>
</aside>
