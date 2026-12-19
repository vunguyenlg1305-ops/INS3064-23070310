<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$categories = $pdo ? $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll() : [];
$errors = [];
$name = '';
$categoryId = '';
$price = '';
$stock = '0';
$description = '';

if ($pdo !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $categoryId = trim((string) ($_POST['category_id'] ?? ''));
    $price = trim((string) ($_POST['price'] ?? ''));
    $stock = trim((string) ($_POST['stock'] ?? '0'));
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }
    if ($price === '' || !is_numeric($price) || (float) $price <= 0) {
        $errors[] = 'Price must be greater than 0.';
    }
    if ($stock === '' || !ctype_digit($stock)) {
        $errors[] = 'Stock must be a non-negative integer.';
    }

    $validCatIds = array_map(static fn(array $c): string => (string) $c['id'], $categories);
    if ($categoryId === '' || !in_array($categoryId, $validCatIds, true)) {
        $errors[] = 'Please select a valid category.';
    }

    $uploadedFilename = null;
    if (empty($errors) && isset($_FILES['image'])) {
        $upload = handleImageUpload($_FILES['image']);
        if ($upload['error'] !== null) {
            $errors[] = $upload['error'];
        } else {
            $uploadedFilename = $upload['filename'];
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, stock, image)
             VALUES (:category_id, :name, :description, :price, :stock, :image)'
        );
        $stmt->execute([
            ':category_id' => (int) $categoryId,
            ':name' => $name,
            ':description' => $description !== '' ? $description : null,
            ':price' => (float) $price,
            ':stock' => (int) $stock,
            ':image' => $uploadedFilename,
        ]);
        setFlash('success', 'Product created successfully!');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Add New Product</h1>
            <p class="subtitle">Includes safe image upload (JPEG/PNG/GIF/WebP, max 2 MB)</p>
        </div>
        <nav><a class="btn btn-secondary" href="index.php">&larr; Back to List</a></nav>
    </header>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin: 0 0 0 18px; padding: 0;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="create.php" enctype="multipart/form-data">
        <div class="field">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
        </div>
        <div class="field">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= e((string) $cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="price">Price (USD) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($price) ?>" required>
        </div>
        <div class="field">
            <label for="stock">Stock *</label>
            <input type="number" id="stock" name="stock" step="1" min="0" value="<?= e($stock) ?>" required>
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?= e($description) ?></textarea>
        </div>
        <div class="field">
            <label for="image">Product Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Create Product</button>
            <a class="btn btn-secondary" href="index.php">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
