<?php
// ============================================================================
// INS3064 - Session 12: Exercise A, B, C — Product Manager Config & Helpers
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'product_manager_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);

$pdo = null;
$dbError = '';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NULL,
            name VARCHAR(150) NOT NULL,
            description TEXT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_pm_products_category
                FOREIGN KEY (category_id) REFERENCES categories(id)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    if ((int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
        $catStmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
        foreach (['Electronics', 'Books', 'Accessories', 'Furniture'] as $catName) {
            $catStmt->execute([':name' => $catName]);
        }
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $prodStmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, stock)
             VALUES (:category_id, :name, :description, :price, :stock)'
        );
        $samples = [
            [1, 'Ultrabook Pro 14',    '14-inch developer laptop.',            1199.99, 6],
            [1, 'Wireless Mouse',      'Ergonomic Bluetooth optical mouse.',      29.50, 45],
            [2, 'PHP & MySQL Guide',   'Modern web development textbook.',        39.99, 18],
            [3, 'Laptop Backpack',     'Water-resistant 15.6-inch backpack.',     49.00, 8],
            [4, 'LED Desk Lamp',       'Dimmable warm/cool LED lamp.',            34.00, 22],
        ];
        foreach ($samples as [$cid, $name, $desc, $price, $stock]) {
            $prodStmt->execute([
                ':category_id' => $cid,
                ':name' => $name,
                ':description' => $desc,
                ':price' => $price,
                ':stock' => $stock,
            ]);
        }
    }

    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0755, true);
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
    $_SESSION['pm_flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['pm_flash'])) {
        return null;
    }
    $flash = $_SESSION['pm_flash'];
    unset($_SESSION['pm_flash']);
    return $flash;
}

/**
 * Validate and store an uploaded image file safely.
 *
 * @return array{filename: ?string, error: ?string}
 */
function handleImageUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['filename' => null, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['filename' => null, 'error' => 'Image upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > MAX_UPLOAD_BYTES) {
        return ['filename' => null, 'error' => 'Image must be 2 MB or smaller.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['filename' => null, 'error' => 'Invalid uploaded file.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    if (!is_string($mime) || !isset($allowedMimes[$mime])) {
        return ['filename' => null, 'error' => 'Only JPEG, PNG, GIF, and WebP images are allowed.'];
    }

    $ext = $allowedMimes[$mime];
    $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = UPLOAD_DIR . $safeName;

    if (!move_uploaded_file($tmpPath, $destination)) {
        return ['filename' => null, 'error' => 'Could not save uploaded image.'];
    }

    return ['filename' => $safeName, 'error' => null];
}

function removeUploadedImage(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }
    $path = UPLOAD_DIR . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}
