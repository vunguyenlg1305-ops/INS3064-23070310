<?php
use App\Core\Auth;
use App\Core\Csrf;

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$active = $activeNav ?? 'products';
$isLoggedIn = Auth::check();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $e(Csrf::getToken()) ?>">
    <title><?= $e((string) ($pageTitle ?? 'Product App')) ?> — Product Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="wrapper">
    <header class="navbar">
        <div class="brand">
            <a href="index.php?route=/">Product App</a>
            <span class="brand-sub">INS3064 · Week 15 (AJAX)</span>
        </div>
        <nav class="nav-links">
            <?php if ($isLoggedIn): ?>
                <a href="index.php?route=/" class="<?= $active === 'products' ? 'active' : '' ?>">Products</a>
                <a href="index.php?route=/categories" class="<?= $active === 'categories' ? 'active' : '' ?>">Categories</a>
                <a href="index.php?route=/profile" class="<?= $active === 'profile' ? 'active' : '' ?>">
                    <?= $e((string) ($_SESSION['username'] ?? 'Profile')) ?>
                </a>
                <a href="index.php?route=/logout" style="color:#fca5a5;">Logout</a>
            <?php else: ?>
                <a href="index.php?route=/login" class="<?= $active === 'login' ? 'active' : '' ?>">Login</a>
                <a href="index.php?route=/register" class="<?= $active === 'register' ? 'active' : '' ?>">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <div id="toast-container" class="toast-container" aria-live="polite"></div>

    <div id="loading-overlay" class="loading-overlay" aria-hidden="true">
        <div class="spinner"></div>
    </div>

    <main class="container">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $e((string) $flash['type']) ?>" role="status">
                <?= $e((string) $flash['message']) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="footer">
        <p>Product Management System (jQuery &amp; AJAX Edition) · INS3064 Homework 15 · Nguyen Long Vu (23070310)</p>
    </footer>
</div>
<script src="js/app.js"></script>
</body>
</html>
