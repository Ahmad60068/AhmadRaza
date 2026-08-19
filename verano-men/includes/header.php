<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? site_value('site_name', SITE_NAME);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(site_value('site_name', SITE_NAME)) ?></title>
    <meta name="description" content="<?= e(site_value('site_tagline', SITE_TAGLINE)) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700&family=Poppins:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main>
<?php if ($message = flash('success')): ?><div class="container pt-3"><div class="alert alert-success"><?= e($message) ?></div></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="container pt-3"><div class="alert alert-danger"><?= e($message) ?></div></div><?php endif; ?>
