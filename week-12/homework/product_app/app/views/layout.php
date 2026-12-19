<?php
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$active = $activeNav ?? 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e((string) ($pageTitle ?? 'Product App')) ?> — Product Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="wrapper">
    <header class="navbar">
        <div class="brand">
            <a href="index.php?route=/">Product App</a>
            <span class="brand-sub">INS3064 · Week 12</span>
        </div>
        <nav class="nav-links">
            <a href="index.php?route=/" class="<?= $active === 'products' ? 'active' : '' ?>">Products</a>
            <a href="index.php?route=/categories" class="<?= $active === 'categories' ? 'active' : '' ?>">Categories</a>
            <a href="index.php?route=/products/create" class="btn btn-primary btn-sm">+ Add Product</a>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $e((string) $flash['type']) ?>" role="status">
                <?= $e((string) $flash['message']) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="footer">
        <p>Product Management System · INS3064 Homework 12 · Nguyen Long Vu (23070310)</p>
    </footer>
</div>
</body>
</html>
