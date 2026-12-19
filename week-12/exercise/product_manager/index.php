<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$products = [];
if ($pdo !== null) {
    $stmt = $pdo->prepare(
        'SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         ORDER BY p.id DESC'
    );
    $stmt->execute();
    $products = $stmt->fetchAll();
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager — INS3064 Week 12</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Product Manager</h1>
            <p class="subtitle">INS3064 Week 12 Exercise A, B &amp; C · Total products: <strong><?= count($products) ?></strong></p>
        </div>
        <nav>
            <a class="btn btn-secondary" href="dashboard.php">Dashboard</a>
            <a class="btn btn-primary" href="create.php">+ Add New Product</a>
        </nav>
    </header>

    <?php if ($dbError !== ''): ?>
        <div class="alert alert-error"><?= e($dbError) ?></div>
    <?php endif; ?>

    <?php if ($flash !== null): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="table-wrap">
        <?php if (empty($products)): ?>
            <p>No products yet. <a href="create.php">Add your first product</a>.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td>
                                <div class="prod-cell">
                                    <?php if (!empty($p['image'])): ?>
                                        <img class="thumb" src="uploads/<?= e((string) $p['image']) ?>" alt="<?= e((string) $p['name']) ?>">
                                    <?php else: ?>
                                        <span class="thumb-placeholder">No img</span>
                                    <?php endif; ?>
                                    <strong><?= e((string) $p['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= e((string) ($p['category_name'] ?? 'Uncategorized')) ?></td>
                            <td>$<?= e(number_format((float) $p['price'], 2)) ?></td>
                            <td class="<?= (int) $p['stock'] < 10 ? 'low-stock' : '' ?>"><?= (int) $p['stock'] ?></td>
                            <td class="actions">
                                <a class="btn btn-sm btn-edit" href="edit.php?id=<?= (int) $p['id'] ?>">Edit</a>
                                <a class="btn btn-sm btn-danger" href="delete.php?id=<?= (int) $p['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
