<?php
// ============================================================================
// INS3064 - Session 11: Exercise A Test Runner (Model & ProductModel)
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/product_model.php';

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$log = [];
$dbError = '';
$products = [];

try {
    // Auto-setup test_db so this file runs standalone in XAMPP
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS test_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE test_db');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $model = new ProductModel($pdo);

    // 1. Test create() with valid data
    $newId = $model->create([
        'name' => 'Campus Hoodie',
        'price' => 39.99,
        'stock' => 25,
    ]);
    $log[] = ['ok', "create(): Inserted 'Campus Hoodie' with ID #{$newId}."];

    // 2. Test findById()
    $found = $model->findById($newId);
    $log[] = ['ok', 'findById(): Found ' . ($found ? $found['name'] . ' ($' . $found['price'] . ')' : 'nothing') . '.'];

    // 3. Test update()
    $model->update($newId, [
        'name' => 'Campus Hoodie (Limited)',
        'price' => 44.50,
        'stock' => 20,
    ]);
    $updated = $model->findById($newId);
    $log[] = ['ok', 'update(): Updated to ' . ($updated ? $updated['name'] . ' ($' . $updated['price'] . ')' : 'error') . '.'];

    // 4. Test validation failure (InvalidArgumentException)
    try {
        $model->create(['name' => '   ', 'price' => -10, 'stock' => -5]);
        $log[] = ['err', 'Validation test failed: exception was not thrown.'];
    } catch (InvalidArgumentException $ex) {
        $log[] = ['warn', 'Caught InvalidArgumentException as expected: ' . $ex->getMessage()];
    }

    // 5. Test findAll()
    $products = $model->findAll();
    $log[] = ['ok', 'findAll(): Retrieved ' . count($products) . ' product(s) before cleanup.'];

    // 6. Test delete()
    $model->delete($newId);
    $log[] = ['ok', "delete(): Deleted test record ID #{$newId}."];
} catch (PDOException $ex) {
    $dbError = 'Database connection failed. Please make sure MySQL is running in XAMPP.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 11 — Exercise A (ProductModel)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 28px 16px; color: #1e293b; }
        .card { max-width: 780px; margin: 0 auto; background: #fff; padding: 24px 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.45rem; }
        .item { padding: 10px 14px; border-radius: 6px; margin-bottom: 10px; font-size: 0.94rem; }
        .ok { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .warn { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; }
        .err { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .nav { margin-top: 18px; }
        a.btn { display: inline-block; padding: 9px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Week 11 — Exercise A: <code>Model</code> &amp; <code>ProductModel</code> Test</h1>
        <?php if ($dbError !== ''): ?>
            <div class="item err"><?= e($dbError) ?></div>
        <?php else: ?>
            <?php foreach ($log as [$type, $msg]): ?>
                <div class="item <?= e($type) ?>"><?= e($msg) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        <div class="nav">
            <a class="btn" href="mvc_app/index.php">Open Exercises B &amp; C (MVC Mini App) &rarr;</a>
        </div>
    </div>
</body>
</html>
