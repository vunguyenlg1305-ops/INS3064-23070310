<?php
// ============================================================================
// INS3064 - Session 14: Exercise A & B — Secure App Config & Helpers
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'");

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'secure_app_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SECURE_UPLOAD_DIR', __DIR__ . '/secure_uploads/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

$pdo = null;
$dbError = '';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            bio TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS uploaded_files (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            stored_name VARCHAR(100) NOT NULL UNIQUE,
            mime_type VARCHAR(100) NOT NULL,
            file_size INT UNSIGNED NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_uploads_user
                FOREIGN KEY (user_id) REFERENCES users(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    if (!is_dir(SECURE_UPLOAD_DIR)) {
        @mkdir(SECURE_UPLOAD_DIR, 0755, true);
    }
} catch (PDOException $ex) {
    $dbError = 'Database service unavailable. Please ensure MySQL is running in XAMPP.';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken(): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;
}

function getCSRFToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return generateCSRFToken();
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(getCSRFToken()) . '">';
}

function validateCSRFToken(string $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function verifyCSRF(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!validateCSRFToken($token)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title></head>'
            . '<body style="font-family:Arial,sans-serif;padding:40px;"><h1>403 Forbidden — Invalid CSRF Token</h1>'
            . '<p>Please reload the form and try again.</p></body></html>';
        exit;
    }
}

function requireAuth(): void
{
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'Please log in first.'];
        header('Location: login.php');
        exit;
    }
}
