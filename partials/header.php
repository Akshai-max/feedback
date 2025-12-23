<?php
require_once __DIR__ . '/../config/db.php';
$currentUser = $_SESSION['user'] ?? null;
?>
<header class="site-header">
    <div class="container header-bar">
        <div class="brand">
            <div class="brand-icon">FP</div>
            <div>
                <div class="brand-title">Feedback Portal</div>
                <div class="brand-subtitle">Empowering voices <span class="flag">🇮🇳</span></div>
            </div>
        </div>
        <nav class="nav-links">
            <a href="<?= base_url('index.php') ?>">Home</a>
            <?php if ($currentUser): ?>
                <?php if (($currentUser['role'] ?? 'USER') === 'ADMIN'): ?>
                    <a href="<?= base_url('admin/dashboard.php') ?>">Admin</a>
                <?php endif; ?>
                <a href="<?= base_url('user/dashboard.php') ?>">Dashboard</a>
                <a class="btn btn-ghost" href="<?= base_url('auth/logout.php') ?>">Logout</a>
            <?php else: ?>
                <a class="btn btn-ghost" href="<?= base_url('auth/login.php') ?>">Login</a>
                <a class="btn btn-accent" href="<?= base_url('auth/register.php') ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

