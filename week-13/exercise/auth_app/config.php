<?php
// ============================================================================
// INS3064 - Session 13: Exercise A, B, C — Auth App Config & Helpers
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'auth_app_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('REMEMBER_COOKIE_NAME', 'remember_me');
define('REMEMBER_COOKIE_DAYS', 30);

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
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(30) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token_hash VARCHAR(64) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_remember_user
                FOREIGN KEY (user_id) REFERENCES users(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    // Seed default admin & student accounts if missing
    $seedUsers = [
        ['admin',   'admin@vnu.edu.vn',   'admin123',   'admin'],
        ['student', 'student@vnu.edu.vn', 'student123', 'user'],
    ];
    $checkUser = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
    $insertUser = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)'
    );
    foreach ($seedUsers as [$u, $email, $pass, $role]) {
        $checkUser->execute([':u' => $u]);
        if (!$checkUser->fetch()) {
            $insertUser->execute([
                ':u' => $u,
                ':e' => $email,
                ':p' => password_hash($pass, PASSWORD_DEFAULT),
                ':r' => $role,
            ]);
        }
    }

    // Exercise B: Auto-login with remember_me cookie + token rotation
    if (!isset($_SESSION['user_id']) && !empty($_COOKIE[REMEMBER_COOKIE_NAME])) {
        $rawToken = (string) $_COOKIE[REMEMBER_COOKIE_NAME];
        $tokenHash = hash('sha256', $rawToken);

        $stmt = $pdo->prepare(
            'SELECT rt.id AS token_id, rt.user_id, rt.expires_at, u.username, u.role
             FROM remember_tokens rt
             INNER JOIN users u ON rt.user_id = u.id
             WHERE rt.token_hash = :hash AND rt.expires_at > NOW()
             LIMIT 1'
        );
        $stmt->execute([':hash' => $tokenHash]);
        $row = $stmt->fetch();

        if ($row) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int) $row['user_id'];
            $_SESSION['username'] = (string) $row['username'];
            $_SESSION['role']     = (string) $row['role'];

            // Rotate token: delete used token and issue a fresh one
            $del = $pdo->prepare('DELETE FROM remember_tokens WHERE id = :id');
            $del->execute([':id' => (int) $row['token_id']]);
            issueRememberToken($pdo, (int) $row['user_id']);
        } else {
            clearRememberCookie();
        }
    }
} catch (PDOException $ex) {
    $dbError = 'Database connection failed. Please ensure MySQL is running in XAMPP.';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['auth_flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['auth_flash'])) {
        return null;
    }
    $flash = $_SESSION['auth_flash'];
    unset($_SESSION['auth_flash']);
    return $flash;
}

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
}

function issueRememberToken(PDO $pdo, int $userId): void
{
    $rawToken = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $expiresTimestamp = time() + (86400 * REMEMBER_COOKIE_DAYS);
    $expiresAt = date('Y-m-d H:i:s', $expiresTimestamp);

    $stmt = $pdo->prepare(
        'INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:uid, :hash, :exp)'
    );
    $stmt->execute([':uid' => $userId, ':hash' => $tokenHash, ':exp' => $expiresAt]);

    setcookie(REMEMBER_COOKIE_NAME, $rawToken, [
        'expires'  => $expiresTimestamp,
        'path'     => '/',
        'secure'   => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearRememberCookie(): void
{
    setcookie(REMEMBER_COOKIE_NAME, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        setFlash('error', 'Please log in to access this page.');
        header('Location: login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: unauthorized.php');
        exit;
    }
}
