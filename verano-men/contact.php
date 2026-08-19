<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><h1>Contact Vérano Men</h1><p><?= e(CONTACT_ADDRESS) ?> · <?= e(CONTACT_EMAIL) ?></p></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
