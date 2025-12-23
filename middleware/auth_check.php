<?php
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user'])) {
    set_flash('error', 'Please login to continue.');
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

