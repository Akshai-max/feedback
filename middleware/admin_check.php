<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth_check.php';

if (($_SESSION['user']['role'] ?? 'USER') !== 'ADMIN') {
    set_flash('error', 'Unauthorized: admin access required.');
    header('Location: ' . base_url('user/dashboard.php'));
    exit;
}

