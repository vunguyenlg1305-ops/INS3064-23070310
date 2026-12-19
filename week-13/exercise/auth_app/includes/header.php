<?php
$pageTitle = $pageTitle ?? 'Auth App';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Auth App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <header class="navbar">
        <div class="brand">INS3064 Auth App</div>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-pill">Hi, <?= e((string) $_SESSION['username']) ?> (<?= e((string) $_SESSION['role']) ?>)</span>
                <a href="dashboard.php">Dashboard</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($dbError)): ?>
            <div class="alert alert-error"><?= e($dbError) ?></div>
        <?php endif; ?>
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
