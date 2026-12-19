<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

$product = null;
if ($pdo !== null) {
    $stmt = $pdo->prepare('SELECT id, name, price, stock, image FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
}

if ($pdo !== null && $product && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $del->execute([':id' => $id]);
    removeUploadedImage($product['image'] ?: null);
    setFlash('success', 'Product "' . $product['name'] . '" deleted successfully.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div><h1>Delete Product</h1></div>
        <nav><a class="btn btn-secondary" href="index.php">&larr; Back to List</a></nav>
    </header>

    <?php if (!$product): ?>
        <div class="alert alert-error">Product not found.</div>
    <?php else: ?>
        <div class="form-card">
            <p>Are you sure you want to delete <strong><?= e((string) $product['name']) ?></strong> ($<?= e(number_format((float) $product['price'], 2)) ?>)?</p>
            <form method="POST" action="delete.php?id=<?= (int) $id ?>" class="actions">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <button type="submit" class="btn btn-danger">Confirm Delete</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
