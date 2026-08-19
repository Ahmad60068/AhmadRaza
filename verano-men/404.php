<?php
declare(strict_types=1);
http_response_code(404);
$pageTitle = 'Page not found';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5 text-center"><p class="display-1 fw-bold">404</p><h1>That page has moved on.</h1><p class="lead text-muted">Let's get you back to the collection.</p><a class="btn btn-gold" href="<?= e(url('index.php')) ?>">Return home</a></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
