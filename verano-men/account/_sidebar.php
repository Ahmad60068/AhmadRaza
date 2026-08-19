<?php
declare(strict_types=1);
$accountUser = current_user();
?>
<aside class="col-lg-3"><div class="list-group">
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/dashboard.php')) ?>">Dashboard</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/profile.php')) ?>">My Profile</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/orders.php')) ?>">My Orders</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/wishlist.php')) ?>">Wishlist</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/profile.php#address')) ?>">Address</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('account/change-password.php')) ?>">Change Password</a>
    <a class="list-group-item list-group-item-action" href="<?= e(url('logout.php')) ?>">Logout</a>
</div></aside>
