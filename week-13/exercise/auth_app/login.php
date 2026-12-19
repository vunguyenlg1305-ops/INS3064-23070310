<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$username = '';
$error = '';

if ($pdo !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember_me']);

    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, (string) $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['role']     = (string) $user['role'];

        if ($remember) {
            issueRememberToken($pdo, (int) $user['id']);
        }

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<h1>Login</h1>
<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form class="form-card" method="POST" action="login.php" novalidate>
    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <label class="checkbox-row">
        <input type="checkbox" name="remember_me" value="1">
        Remember me for 30 days
    </label>
    <button type="submit" class="btn btn-primary">Login</button>
    <p>Don't have an account? <a href="register.php">Register here</a>.</p>
    <p style="font-size:0.85rem;color:#64748b;">Demo accounts: <code>admin / admin123</code> · <code>student / student123</code></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
