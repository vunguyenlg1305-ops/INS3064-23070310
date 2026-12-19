<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$flash = $_SESSION['sec_flash'] ?? null;
unset($_SESSION['sec_flash']);
$username = '';
$error = '';

if ($pdo !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, email, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, (string) $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['email']    = (string) $user['email'];
        generateCSRFToken();
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login — INS3064 Week 14</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <nav><strong>Secure App (Week 14)</strong><div><a href="login.php">Login</a><a href="register.php">Register</a></div></nav>
    <h1>Secure Login</h1>
    <?php if ($dbError !== ''): ?><div class="alert alert-error"><?= e($dbError) ?></div><?php endif; ?>
    <?php if ($flash): ?><div class="alert alert-<?= e((string) $flash['type']) ?>"><?= e((string) $flash['message']) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST" action="login.php" novalidate>
        <?= csrfField() ?>
        <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($username) ?>" required></div>
        <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
</body>
</html>
