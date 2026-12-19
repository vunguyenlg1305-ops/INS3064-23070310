<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuth();

$flash = $_SESSION['sec_flash'] ?? null;
unset($_SESSION['sec_flash']);

$files = [];
if ($pdo !== null) {
    $stmt = $pdo->prepare('SELECT id, original_name, mime_type, file_size, uploaded_at FROM uploaded_files WHERE user_id = :uid ORDER BY id DESC');
    $stmt->execute([':uid' => (int) $_SESSION['user_id']]);
    $files = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Upload — Week 14 Exercise B</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <nav>
        <strong>Secure Upload (Exercise B)</strong>
        <div><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
    </nav>
    <h1>Upload Product Image</h1>
    <?php if ($flash): ?><div class="alert alert-<?= e((string) $flash['type']) ?>"><?= e((string) $flash['message']) ?></div><?php endif; ?>

    <form method="POST" action="uploads_handler.php" enctype="multipart/form-data">
        <?= csrfField() ?>
        <div class="field">
            <label for="product_image">Select Image (JPEG, PNG, GIF, WebP — max 2 MB)</label>
            <input type="file" id="product_image" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
        </div>
        <button class="btn" type="submit">Upload Securely</button>
    </form>

    <h2 style="margin-top:24px;">Your Uploaded Files</h2>
    <?php if (empty($files)): ?>
        <p>No files uploaded yet.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Preview</th><th>Original Name</th><th>MIME</th><th>Size</th><th>Uploaded</th></tr></thead>
            <tbody>
                <?php foreach ($files as $f): ?>
                    <tr>
                        <td><img class="thumb" src="view_file.php?id=<?= (int) $f['id'] ?>" alt="<?= e((string) $f['original_name']) ?>"></td>
                        <td><?= e((string) $f['original_name']) ?></td>
                        <td><?= e((string) $f['mime_type']) ?></td>
                        <td><?= number_format(((int) $f['file_size']) / 1024, 1) ?> KB</td>
                        <td><?= e((string) $f['uploaded_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
