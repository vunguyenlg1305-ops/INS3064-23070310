<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$username = '';
$email = '';
$errors = [];

if ($pdo !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    if ($username === '' || strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username must be at least 3 characters (letters, numbers, underscore).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
        $check->execute([':u' => $username, ':e' => $email]);
        if ($check->fetch()) {
            $errors[] = 'Username or email already exists.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)');
        $ins->execute([':u' => $username, ':e' => $email, ':p' => $hash]);
        $_SESSION['sec_flash'] = ['type' => 'success', 'message' => 'Account created! Please log in.'];
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Register — INS3064 Week 14</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <nav><strong>Secure App (Week 14)</strong><div><a href="login.php">Login</a><a href="register.php">Register</a></div></nav>
    <h1>Secure Registration</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="POST" action="register.php" novalidate>
        <?= csrfField() ?>
        <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($username) ?>" required></div>
        <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($email) ?>" required></div>
        <div class="field"><label for="password">Password (min 8 chars)</label><input type="password" id="password" name="password" required></div>
        <div class="field"><label for="confirm_password">Confirm Password</label><input type="password" id="confirm_password" name="confirm_password" required></div>
        <button class="btn" type="submit">Register</button>
    </form>
</div>
</body>
</html>
