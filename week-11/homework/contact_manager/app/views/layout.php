<?php
// Shared HTML Layout — INS3064 Homework 11 (OOP MVC Contact Manager)
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e((string) ($pageTitle ?? 'Contact Manager')) ?> — Contact Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header class="site-header">
        <div>
            <h1><a href="index.php?route=/"><?= $e((string) ($pageTitle ?? 'Contact Manager')) ?></a></h1>
            <p class="subtitle"><?= $e((string) ($pageSubtitle ?? 'INS3064 · Homework 11')) ?></p>
        </div>
        <nav class="nav-links">
            <a href="index.php?route=/" class="btn btn-secondary">All Contacts</a>
            <a href="index.php?route=/create" class="btn btn-primary">+ Add New Contact</a>
        </nav>
    </header>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $e((string) $flash['type']) ?>" role="status">
            <?= $e((string) $flash['message']) ?>
        </div>
    <?php endif; ?>

    <main>
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <p>Contact Manager (OOP &amp; MVC) · INS3064 Homework 11 · Nguyen Long Vu (23070310)</p>
    </footer>
</div>
</body>
</html>
