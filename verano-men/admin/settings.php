<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin.php';
require_admin();
$keys=['site_name','site_tagline','contact_email','contact_phone','contact_address','shipping_fee','free_shipping_threshold','map_query','map_latitude','map_longitude'];$values=[];$rows=db()->query('SELECT setting_key,setting_value FROM settings')->fetchAll();foreach($rows as $row)$values[$row['setting_key']]=$row['setting_value'];
if($_SERVER['REQUEST_METHOD']==='POST'){require_valid_csrf();foreach($keys as $key)save_site_value($key,trim((string)($_POST[$key]??'')));flash('success','Store settings saved.');redirect('admin/settings.php');}
$labels=['site_name'=>'Store name','site_tagline'=>'Tagline','contact_email'=>'Contact email','contact_phone'=>'Contact phone','contact_address'=>'Address','shipping_fee'=>'Shipping fee','free_shipping_threshold'=>'Free shipping threshold','map_query'=>'Map query','map_latitude'=>'Map latitude','map_longitude'=>'Map longitude'];$pageTitle='Settings';require __DIR__.'/../includes/admin-header.php';
?>
<h1 class="h2 mb-4">Store settings</h1><form method="post" class="card border-0 p-4 col-xl-8"><?= csrf_field() ?><?php foreach($keys as $key): ?><div class="mb-3"><label class="form-label" for="<?= e($key) ?>"><?= e($labels[$key]) ?></label><input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e((string)($values[$key]??site_value($key,''))) ?>" required></div><?php endforeach; ?><button class="btn btn-gold">Save settings</button></form>
<?php require __DIR__.'/../includes/admin-footer.php'; ?>
