<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $newRole = (string) ($_POST['role'] ?? 'user');

    if ($targetId && in_array($newRole, ['user', 'admin'], true)) {
        $upd = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $upd->execute([':role' => $newRole, ':id' => $targetId]);

        if ($targetId === (int) $_SESSION['user_id']) {
            $_SESSION['role'] = $newRole;
        }
        setFlash('success', 'User role updated successfully.');
        header('Location: admin_dashboard.php');
        exit;
    }
}

$users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$totalUsers = count($users);
$totalAdmins = count(array_filter($users, static fn(array $u): bool => $u['role'] === 'admin'));

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Admin Dashboard (RBAC)</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div>Total Users</div>
        <div class="stat-value"><?= $totalUsers ?></div>
    </div>
    <div class="stat-card">
        <div>Total Admins</div>
        <div class="stat-value"><?= $totalAdmins ?></div>
    </div>
</div>

<table>
    <thead>
        <tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Change Role</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= e((string) $u['username']) ?></strong></td>
                <td><?= e((string) $u['email']) ?></td>
                <td><?= e((string) $u['role']) ?></td>
                <td><?= e((string) $u['created_at']) ?></td>
                <td>
                    <form class="role-form" method="POST" action="admin_dashboard.php">
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <select name="role">
                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
