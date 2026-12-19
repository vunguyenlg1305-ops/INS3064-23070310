<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT username, email, role, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => (int) $_SESSION['user_id']]);
$account = $stmt->fetch();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Welcome, <?= e((string) $_SESSION['username']) ?>!</h1>
<p>You are logged in with role: <strong><?= e((string) $_SESSION['role']) ?></strong>.</p>

<?php if ($account): ?>
    <table>
        <tbody>
            <tr><th>Username</th><td><?= e((string) $account['username']) ?></td></tr>
            <tr><th>Email</th><td><?= e((string) $account['email']) ?></td></tr>
            <tr><th>Role</th><td><?= e((string) $account['role']) ?></td></tr>
            <tr><th>Registered</th><td><?= e((string) $account['created_at']) ?></td></tr>
        </tbody>
    </table>
<?php endif; ?>

<p style="margin-top: 20px;">
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a class="btn btn-primary" href="admin_dashboard.php">Open Admin Panel</a>
    <?php endif; ?>
    <a class="btn btn-secondary" href="logout.php">Logout</a>
</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
