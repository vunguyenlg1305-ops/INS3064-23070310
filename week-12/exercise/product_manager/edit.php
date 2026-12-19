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

$categories = $pdo ? $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll() : [];
$product = null;

if ($pdo !== null) {
    $stmt = $pdo->prepare('SELECT id, category_id, name, description, price, stock, image FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
}

$errors = [];
$name = $product ? (string) $product['name'] : '';
$categoryId = $product ? (string) ($product['category_id'] ?? '') : '';
$price = $product ? (string) $product['price'] : '';
$stock = $product ? (string) $product['stock'] : '0';
$description = $product ? (string) ($product['description'] ?? '') : '';
$currentImage = $product ? ($product['image'] ?: null) : null;

if ($pdo !== null && $product && $_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $newImage = $currentImage;
    $uploadedNew = null;
    if (empty($errors) && isset($_FILES['image'])) {
        $upload = handleImageUpload($_FILES['image']);
        if ($upload['error'] !== null) {
            $errors[] = $upload['error'];
        } elseif ($upload['filename'] !== null) {
            $uploadedNew = $upload['filename'];
            $newImage = $uploadedNew;
        }
    }

    if (empty($errors)) {
        $upd = $pdo->prepare(
            'UPDATE products
             SET category_id = :category_id, name = :name, description = :description,
                 price = :price, stock = :stock, image = :image
             WHERE id = :id'
        );
        $upd->execute([
            ':category_id' => (int) $categoryId,
            ':name' => $name,
            ':description' => $description !== '' ? $description : null,
            ':price' => (float) $price,
            ':stock' => (int) $stock,
            ':image' => $newImage,
            ':id' => $id,
        ]);

        if ($uploadedNew !== null && $currentImage !== null) {
            removeUploadedImage($currentImage);
        }

        setFlash('success', 'Product updated successfully!');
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
    <title>Edit Product — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Edit Product</h1>
            <p class="subtitle">Update product details or replace its image</p>
        </div>
        <nav><a class="btn btn-secondary" href="index.php">&larr; Back to List</a></nav>
    </header>

    <?php if (!$product): ?>
        <div class="alert alert-error">Product not found.</div>
        <a class="btn btn-secondary" href="index.php">&larr; Back to List</a>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0 0 0 18px; padding: 0;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="form-card" method="POST" action="edit.php?id=<?= (int) $id ?>" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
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
                <label for="image">Product Image (leave blank to keep current)</label>
                <?php if ($currentImage !== null): ?>
                    <img class="preview" src="uploads/<?= e($currentImage) ?>" alt="Current image">
                <?php endif; ?>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
