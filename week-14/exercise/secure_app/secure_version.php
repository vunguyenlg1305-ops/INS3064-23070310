<?php
// ============================================================================
// INS3064 - Session 14: Exercise C — Hardened Reference Implementation
// Fixes all 17 vulnerabilities documented in security_audit.md
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuth();

$search = trim((string) ($_GET['q'] ?? ''));
$results = [];
$message = '';
$error = '';

if ($pdo !== null) {
    // Profile bio update (CSRF + prepared statement + escaping)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bio'])) {
        verifyCSRF();
        $bio = trim((string) ($_POST['bio'] ?? ''));
        $upd = $pdo->prepare('UPDATE users SET bio = :bio WHERE id = :id');
        $upd->execute([':bio' => $bio, ':id' => (int) $_SESSION['user_id']]);
        $message = 'Profile bio updated safely.';
    }

    // Parameterized search (no SQL injection)
    if ($search !== '') {
        $stmt = $pdo->prepare('SELECT username, email, bio FROM users WHERE username LIKE :q ORDER BY username');
        $stmt->execute([':q' => '%' . $search . '%']);
        $results = $stmt->fetchAll();
    }

    $meStmt = $pdo->prepare('SELECT username, email, bio FROM users WHERE id = :id LIMIT 1');
    $meStmt->execute([':id' => (int) $_SESSION['user_id']]);
    $me = $meStmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardened Version — Exercise C</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <nav><strong>Exercise C: Hardened Version</strong><div><a href="dashboard.php">Dashboard</a><a href="uploads_form.php">Secure Upload</a></div></nav>

    <?php if ($message !== ''): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <h2>Update Bio (CSRF + Prepared Statement)</h2>
    <form method="POST" action="secure_version.php">
        <?= csrfField() ?>
        <input type="hidden" name="update_bio" value="1">
        <div class="field">
            <label for="bio">Your Bio</label>
            <textarea id="bio" name="bio" rows="3"><?= e((string) ($me['bio'] ?? '')) ?></textarea>
        </div>
        <button class="btn" type="submit">Save Bio</button>
    </form>

    <h2 style="margin-top:24px;">Search Users (Parameterized Query + XSS Escaping)</h2>
    <form method="GET" action="secure_version.php" style="display:flex;gap:8px;">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search username..." style="flex:1;padding:8px;">
        <button class="btn" type="submit">Search</button>
    </form>

    <?php if ($search !== ''): ?>
        <table>
            <thead><tr><th>Username</th><th>Email</th><th>Bio</th></tr></thead>
            <tbody>
                <?php if (empty($results)): ?>
                    <tr><td colspan="3">No users found matching "<?= e($search) ?>".</td></tr>
                <?php else: ?>
                    <?php foreach ($results as $r): ?>
                        <tr>
                            <td><?= e((string) $r['username']) ?></td>
                            <td><?= e((string) $r['email']) ?></td>
                            <td><?= e((string) ($r['bio'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
