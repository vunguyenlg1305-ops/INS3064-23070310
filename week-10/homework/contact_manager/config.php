<?php
// ============================================================================
// Contact Manager — Database Configuration & Shared Helpers
// INS3064 · Homework 10 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'contact_manager');
define('DB_USER', 'root');
define('DB_PASS', '');

define('CONTACT_GROUPS', ['General', 'Family', 'Friends', 'Work', 'Other']);

$pdo = null;
$dbConnectionError = '';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $ex) {
    $dbConnectionError = 'Database connection failed. Please make sure MySQL is running and setup.sql has been imported.';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function renderHeader(string $title, string $subtitle = 'INS3064 · Contact Manager'): void
{
    echo '<!DOCTYPE html>' . "\n";
    echo '<html lang="en">' . "\n";
    echo '<head>' . "\n";
    echo '    <meta charset="UTF-8">' . "\n";
    echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
    echo '    <title>' . e($title) . ' — Contact Manager</title>' . "\n";
    echo '    <link rel="stylesheet" href="style.css">' . "\n";
    echo '</head>' . "\n";
    echo '<body>' . "\n";
    echo '<div class="container">' . "\n";
    echo '    <header class="site-header">' . "\n";
    echo '        <div>' . "\n";
    echo '            <h1><a href="index.php">' . e($title) . '</a></h1>' . "\n";
    echo '            <p class="subtitle">' . e($subtitle) . '</p>' . "\n";
    echo '        </div>' . "\n";
    echo '        <nav class="nav-links">' . "\n";
    echo '            <a href="index.php" class="btn btn-secondary">All Contacts</a>' . "\n";
    echo '            <a href="add.php" class="btn btn-primary">+ Add New Contact</a>' . "\n";
    echo '        </nav>' . "\n";
    echo '    </header>' . "\n";

    $flash = getFlash();
    if ($flash !== null) {
        $type = e((string) ($flash['type'] ?? 'info'));
        $msg = e((string) ($flash['message'] ?? ''));
        echo '    <div class="alert alert-' . $type . '" role="status">' . $msg . '</div>' . "\n";
    }
}

function renderFooter(): void
{
    echo '    <footer class="site-footer">' . "\n";
    echo '        <p>Contact Manager · INS3064 Homework 10 · Nguyen Long Vu (23070310)</p>' . "\n";
    echo '    </footer>' . "\n";
    echo '</div>' . "\n";
    echo '</body>' . "\n";
    echo '</html>' . "\n";
}
