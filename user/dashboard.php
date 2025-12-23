<?php
require_once __DIR__ . '/../middleware/auth_check.php';
$pdo = getPDO();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $errors[] = 'Rating must be between 1 and 5.';
    }
    if ($message === '') {
        $errors[] = 'Message is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO feedback (id, user_id, rating, message) VALUES (:id, :user_id, :rating, :message)');
        $stmt->execute([
            ':id' => generate_uuid(),
            ':user_id' => $_SESSION['user']['id'],
            ':rating' => $rating,
            ':message' => $message,
        ]);
        set_flash('success', 'Feedback submitted. Thank you!');
        header('Location: ' . base_url('user/dashboard.php'));
        exit;
    }
}

$recentStmt = $pdo->prepare('SELECT rating, message, created_at FROM feedback WHERE user_id = :uid ORDER BY created_at DESC LIMIT 5');
$recentStmt->execute([':uid' => $_SESSION['user']['id']]);
$recentFeedback = $recentStmt->fetchAll();

// Summary stats for the user
$summary = [
    'total_feedback' => 0,
    'avg_rating' => null,
];

$sumStmt = $pdo->prepare('SELECT COUNT(*) AS total_feedback, ROUND(AVG(rating),2) AS avg_rating FROM feedback WHERE user_id = :uid');
$sumStmt->execute([':uid' => $_SESSION['user']['id']]);
$summary = $sumStmt->fetch() ?: $summary;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Feedback App</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script defer src="<?= base_url('assets/js/validation.js') ?>"></script>
</head>
<body>
<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <section class="page-hero">
        <h1>Hello, <?= e($_SESSION['user']['full_name']) ?></h1>
        <p>Share your feedback below. Track your contribution and ratings.</p>
    </section>

    <?php if ($msg = get_flash('success')): ?>
        <div class="alert alert-success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = get_flash('error')): ?>
        <div class="alert alert-error"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Feedback</div>
            <div class="stat-value"><?= e((string)($summary['total_feedback'] ?? 0)) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Average Rating</div>
            <div class="stat-value"><?= $summary['avg_rating'] !== null ? e((string)$summary['avg_rating']) : '—' ?></div>
        </div>
    </section>

    <section class="card">
        <h2>Submit Feedback</h2>
        <form id="feedbackForm" method="POST" novalidate>
            <div class="form-group">
                <label for="rating">Rating (1-5)</label>
                <select id="rating" name="rating" required>
                    <option value="">Choose...</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($_POST['rating']) && (int)$_POST['rating'] === $i) ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4" required><?= e($_POST['message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn">Send Feedback</button>
        </form>
    </section>

    <section class="card">
        <h2>Recent Feedback</h2>
        <?php if (empty($recentFeedback)): ?>
            <p class="muted">No feedback yet.</p>
        <?php else: ?>
            <ul class="feedback-list">
                <?php foreach ($recentFeedback as $fb): ?>
                    <li>
                        <div class="feedback-rating">Rating: <?= e((string)$fb['rating']) ?>/5</div>
                        <div><?= e($fb['message']) ?></div>
                        <div class="muted small"><?= e($fb['created_at']) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>

