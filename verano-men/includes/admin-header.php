<?php
declare(strict_types=1);
require_once __DIR__ . '/admin.php';
$adminUser = current_admin();
$adminTitle = $pageTitle ?? 'Admin';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($adminTitle) ?> | <?= e(site_value('site_name', SITE_NAME)) ?> Admin</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700&family=Poppins:wght@500;600;700&display=swap"><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"><script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script></head><body class="admin-shell">
<div class="d-flex min-vh-100"><?php require __DIR__ . '/admin-sidebar.php'; ?><div class="flex-grow-1"><header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center"><strong><?= e($adminTitle) ?></strong><span class="small"><?= e($adminUser['name'] ?? '') ?> · <a href="<?= e(url('admin/logout.php')) ?>">Logout</a></span></header><main class="p-4"><?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?><?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
