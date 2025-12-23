<?php
require_once __DIR__ . '/../middleware/admin_check.php';
$pdo = getPDO();

// Summary metrics
$metrics = [
    'users' => 0,
    'feedback' => 0,
    'avg_rating' => null,
    'admins' => 0,
];

$userCount = $pdo->query('SELECT COUNT(*) AS c FROM users')->fetch();
$fbCount = $pdo->query('SELECT COUNT(*) AS c, ROUND(AVG(rating),2) AS avg_rating FROM feedback')->fetch();
$adminCount = $pdo->query("SELECT COUNT(*) AS c FROM user_roles WHERE role = 'ADMIN'")->fetch();

$metrics['users'] = $userCount['c'] ?? 0;
$metrics['feedback'] = $fbCount['c'] ?? 0;
$metrics['avg_rating'] = $fbCount['avg_rating'];
$metrics['admins'] = $adminCount['c'] ?? 0;

$stmt = $pdo->query('
    SELECT f.rating, f.message, f.created_at, u.full_name, u.email
    FROM feedback f
    INNER JOIN users u ON u.id = f.user_id
    ORDER BY f.created_at DESC
');
$feedback = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feedback App</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <section class="page-hero">
        <h1>Admin Dashboard</h1>
        <p>Review all submitted feedback.</p>
    </section>

    <section class="summary-grid">
        <div class="summary-card accent-orange">
            <div class="summary-label">Total Users</div>
            <div class="summary-value"><?= e((string)$metrics['users']) ?></div>
            <div class="summary-note">People registered</div>
        </div>
        <div class="summary-card accent-green">
            <div class="summary-label">Total Feedback</div>
            <div class="summary-value"><?= e((string)$metrics['feedback']) ?></div>
            <div class="summary-note">Submitted entries</div>
        </div>
        <div class="summary-card accent-purple">
            <div class="summary-label">Average Rating</div>
            <div class="summary-value"><?= $metrics['avg_rating'] !== null ? e((string)$metrics['avg_rating']) : '—' ?></div>
            <div class="summary-note">Overall satisfaction</div>
        </div>
        <div class="summary-card accent-peach">
            <div class="summary-label">Admins</div>
            <div class="summary-value"><?= e((string)$metrics['admins']) ?></div>
            <div class="summary-note">Active admins</div>
        </div>
    </section>

    <?php if ($msg = get_flash('success')): ?>
        <div class="alert alert-success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = get_flash('error')): ?>
        <div class="alert alert-error"><?= e($msg) ?></div>
    <?php endif; ?>

    <section class="card">
        <h2>All Feedback</h2>
        <?php if (empty($feedback)): ?>
            <p class="muted">No feedback submitted yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Rating</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedback as $row): ?>
                            <tr>
                                <td><?= e($row['full_name']) ?></td>
                                <td><?= e($row['email']) ?></td>
                                <td><?= e((string)$row['rating']) ?></td>
                                <td><?= e($row['message']) ?></td>
                                <td><?= e($row['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>

