<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-auth.php';
logout_admin();
flash('success', 'You have been signed out.');
redirect('admin/login.php');
