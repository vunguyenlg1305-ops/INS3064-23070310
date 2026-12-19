<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');

$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);

$pdo->exec('CREATE DATABASE IF NOT EXISTS ajax_demo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$pdo->exec('USE ajax_demo_db');

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        stock INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
    $seed = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (:n, :p, :s)');
    foreach ([
        ['Wireless Keyboard', 49.99, 30],
        ['USB-C Monitor Hub', 39.50, 50],
        ['PHP & MySQL Book',  35.00, 22],
        ['Ergonomic Mouse',   24.99, 65],
    ] as [$n, $p, $s]) {
        $seed->execute([':n' => $n, ':p' => $p, ':s' => $s]);
    }
}
