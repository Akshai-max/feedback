<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT u.id, u.full_name, u.email, u.password_hash, ur.role FROM users u LEFT JOIN user_roles ur ON ur.user_id = u.id WHERE u.email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'] ?? 'USER',
            ];
            session_regenerate_id(true);
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            if (($_SESSION['user']['role'] ?? 'USER') === 'ADMIN') {
                header('Location: ' . base_url('admin/dashboard.php'));
            } else {
                header('Location: ' . base_url('user/dashboard.php'));
            }
            exit;
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Feedback App</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script defer src="<?= base_url('assets/js/validation.js') ?>"></script>
</head>
<body>
<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <section class="page-hero">
        <h1>Login</h1>
        <p>Access your account.</p>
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
        <form id="loginForm" class="card" method="POST" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
            <p class="muted">No account? <a href="<?= base_url('auth/register.php') ?>">Register</a></p>
        </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>

