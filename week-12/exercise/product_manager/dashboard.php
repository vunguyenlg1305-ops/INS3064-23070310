<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$stats = ['total' => 0, 'value' => 0.0, 'avg_price' => 0.0];
$byCategory = [];
$lowStock = [];
$mostExpensive = null;

if ($pdo !== null) {
    $stats = $pdo->query(
        'SELECT COUNT(*) AS total,
                COALESCE(SUM(price * stock), 0) AS value,
                COALESCE(AVG(price), 0) AS avg_price
         FROM products'
    )->fetch();

    $byCategory = $pdo->query(
        'SELECT c.name AS category_name, COUNT(p.id) AS product_count
         FROM categories c
         LEFT JOIN products p ON c.id = p.category_id
         GROUP BY c.id, c.name
         ORDER BY product_count DESC, c.name'
    )->fetchAll();

    $lowStock = $pdo->query(
        'SELECT id, name, stock, price
         FROM products
         WHERE stock < 10
         ORDER BY stock ASC, name'
    )->fetchAll();

    $mostExpensive = $pdo->query(
        'SELECT name, price, stock
         FROM products
         ORDER BY price DESC
         LIMIT 1'
    )->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Inventory Dashboard</h1>
            <p class="subtitle">INS3064 Week 12 Exercise C — Aggregate SQL Statistics</p>
        </div>
        <nav>
            <a class="btn btn-secondary" href="index.php">&larr; Product List</a>
            <a class="btn btn-primary" href="create.php">+ Add Product</a>
        </nav>
    </header>

    <?php if ($dbError !== ''): ?>
        <div class="alert alert-error"><?= e($dbError) ?></div>
    <?php else: ?>
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?= number_format((int) $stats['total']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Inventory Value</div>
                <div class="stat-value">$<?= number_format((float) $stats['value'], 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Average Price</div>
                <div class="stat-value">$<?= number_format((float) $stats['avg_price'], 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Low Stock Items (&lt; 10)</div>
                <div class="stat-value"><?= number_format(count($lowStock)) ?></div>
            </div>
        </section>

        <?php if ($mostExpensive !== null): ?>
            <div class="highlight">
                <strong>Most Expensive Product:</strong>
                <?= e((string) $mostExpensive['name']) ?> &mdash;
                <strong>$<?= number_format((float) $mostExpensive['price'], 2) ?></strong>
                (Stock: <?= (int) $mostExpensive['stock'] ?>)
            </div>
        <?php endif; ?>

        <h2>Products per Category</h2>
        <table>
            <thead><tr><th>Category</th><th>Product Count</th></tr></thead>
            <tbody>
                <?php foreach ($byCategory as $row): ?>
                    <tr>
                        <td><?= e((string) $row['category_name']) ?></td>
                        <td><?= number_format((int) $row['product_count']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2 style="margin-top: 24px;">Low Stock Alert (stock &lt; 10)</h2>
        <?php if (empty($lowStock)): ?>
            <p>All products have healthy stock levels.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Product</th><th>Price</th><th>Stock</th></tr></thead>
                <tbody>
                    <?php foreach ($lowStock as $item): ?>
                        <tr>
                            <td><?= e((string) $item['name']) ?></td>
                            <td>$<?= number_format((float) $item['price'], 2) ?></td>
                            <td class="low-stock"><?= (int) $item['stock'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
