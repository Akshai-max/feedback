<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || strlen($full_name) > 100) {
        $errors[] = 'Full name is required and must be under 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'A valid email is required.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $pdo = getPDO();
        try {
            $pdo->beginTransaction();
            $userId = generate_uuid();
            $stmt = $pdo->prepare('INSERT INTO users (id, full_name, email, password_hash) VALUES (:id, :full_name, :email, :password_hash)');
            $stmt->execute([
                ':id' => $userId,
                ':full_name' => $full_name,
                ':email' => $email,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            $roleStmt = $pdo->prepare('INSERT INTO user_roles (id, user_id, role) VALUES (:id, :user_id, :role)');
            $roleStmt->execute([
                ':id' => generate_uuid(),
                ':user_id' => $userId,
                ':role' => 'USER',
            ]);
            $pdo->commit();

            set_flash('success', 'Registration successful. Please login.');
            header('Location: ' . base_url('auth/login.php'));
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() === '23505') { // unique_violation
                $errors[] = 'Email already registered.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Feedback App</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script defer src="<?= base_url('assets/js/validation.js') ?>"></script>
</head>
<body>
<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <section class="page-hero">
        <h1>Create Account</h1>
        <p>Register to submit feedback.</p>
    </section>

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

    <form id="registerForm" class="card" method="POST" novalidate>
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required maxlength="100" value="<?= e($_POST['full_name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="150" value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
        </div>
        <button type="submit" class="btn">Register</button>
        <p class="muted">Already have an account? <a href="<?= base_url('auth/login.php') ?>">Login</a></p>
    </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>

