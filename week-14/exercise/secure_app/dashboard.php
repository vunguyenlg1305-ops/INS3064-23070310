<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuth();

$stmt = $pdo->prepare('SELECT username, email, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => (int) $_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <nav>
        <strong>Welcome, <?= e((string) $_SESSION['username']) ?></strong>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Secure Upload</a>
            <a href="secure_version.php">Exercise C</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    <h1>Protected Dashboard</h1>
    <?php if ($user): ?>
        <table>
            <tr><th>Username</th><td><?= e((string) $user['username']) ?></td></tr>
            <tr><th>Email</th><td><?= e((string) $user['email']) ?></td></tr>
            <tr><th>Created</th><td><?= e((string) $user['created_at']) ?></td></tr>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
