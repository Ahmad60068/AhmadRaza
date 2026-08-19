<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){require_valid_csrf();$id=(int)($_POST['id']??0);$status=$_POST['status']==='active'?'active':'inactive';db()->prepare('UPDATE users SET status=? WHERE id=?')->execute([$status,$id]);flash('success','Customer status updated.');redirect('admin/customers.php');}
$customers=db()->query("SELECT u.id,u.full_name,u.email,u.status,u.created_at,COUNT(o.id) order_count,COALESCE(SUM(CASE WHEN o.status<>'Cancelled' THEN o.total ELSE 0 END),0) total_spend FROM users u LEFT JOIN orders o ON o.user_id=u.id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();$pageTitle='Customers';require __DIR__.'/../includes/admin-header.php';
?>
<h1 class="h2 mb-4">Customers</h1><div class="table-responsive bg-white"><table class="table"><thead><tr><th>Customer</th><th>Status</th><th>Orders</th><th>Total spend</th><th></th></tr></thead><tbody><?php foreach($customers as $customer): ?><tr><td><?= e($customer['full_name']) ?><br><small><?= e($customer['email']) ?></small></td><td><?= e($customer['status']) ?></td><td><?= (int)$customer['order_count'] ?></td><td><?= money($customer['total_spend']) ?></td><td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$customer['id'] ?>"><input type="hidden" name="status" value="<?= $customer['status']==='active'?'inactive':'active' ?>"><button class="btn btn-sm btn-outline-dark"><?= $customer['status']==='active'?'Deactivate':'Activate' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__.'/../includes/admin-footer.php'; ?>
