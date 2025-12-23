<?php
require_once __DIR__ . '/config/db.php';
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Application</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <section class="landing-hero">
        <div class="bg-wheel"></div>
        <div class="hero-split">
            <div class="hero-left">
                <div class="hero-badges">
                    <span class="chip">Digital India Initiative</span>
                </div>
                <div class="hero-subheadline">Empowering Citizens Through Feedback</div>
                <h1>National Feedback & Experience Portal</h1>
                <p>Share your voice, help improve services, and contribute to a better experience for everyone.</p>
                <div class="hero-actions">
                    <a class="btn" href="<?= $user ? ($user['role'] === 'ADMIN' ? base_url('admin/dashboard.php') : base_url('user/dashboard.php')) : base_url('auth/register.php') ?>">
                        <?= $user ? 'Go to Dashboard' : 'Register' ?>
                    </a>
                    <?php if (!$user): ?>
                        <a class="btn outline-btn" href="<?= base_url('auth/login.php') ?>">Login</a>
                    <?php else: ?>
                        <a class="btn outline-btn" href="<?= base_url('auth/logout.php') ?>">Logout</a>
                    <?php endif; ?>
                </div>
                <div class="metrics-bar">
                    <div class="metric">
                        <div class="metric-value">10,000+</div>
                        <div class="metric-label">Active Users</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">50+</div>
                        <div class="metric-label">Feedback Topics</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">5,000+</div>
                        <div class="metric-label">Resolved Inputs</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card">
        <h2>How it works</h2>
        <ol class="list">
            <li>Create an account or login.</li>
            <li>Submit feedback with a rating.</li>
            <li>Admins review all submissions.</li>
        </ol>
    </section>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>

