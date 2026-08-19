<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){require_valid_csrf();$id=(int)($_POST['id']??0);$action=$_POST['action']??'';if($action==='read')db()->prepare("UPDATE contact_messages SET status='read' WHERE id=?")->execute([$id]);elseif($action==='delete')db()->prepare('DELETE FROM contact_messages WHERE id=?')->execute([$id]);flash('success','Message updated.');redirect('admin/messages.php');}
$messages=db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();$pageTitle='Messages';require __DIR__.'/../includes/admin-header.php';
?>
<h1 class="h2 mb-4">Contact messages</h1><div class="table-responsive bg-white"><table class="table"><thead><tr><th>From</th><th>Subject</th><th>Message</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($messages as $message): ?><tr><td><?= e($message['name']) ?><br><small><?= e($message['email']) ?></small></td><td><?= e($message['subject']) ?></td><td><?= e($message['message']) ?></td><td><?= e($message['status']) ?></td><td><?php if($message['status']==='new'): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="action" value="read"><button class="btn btn-sm btn-outline-dark">Mark read</button></form><?php endif; ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-link text-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__.'/../includes/admin-footer.php'; ?>
