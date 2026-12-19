<?php
// ============================================================================
// INS3064 - Session 11: MVC Mini App — Database Configuration
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$pdo->exec('CREATE DATABASE IF NOT EXISTS mvc_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$pdo->exec('USE mvc_store');

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        description TEXT NULL,
        price DECIMAL(10,2) NOT NULL,
        stock INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
);

// Seed 5 sample products if empty
$count = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
if ($count === 0) {
    $seed = $pdo->prepare(
        'INSERT INTO products (name, description, price, stock) VALUES (:name, :description, :price, :stock)'
    );
    $samples = [
        ['Ultrabook Pro 14',    '14-inch developer laptop with 16GB RAM.', 1199.99, 12],
        ['Mechanical Keyboard', '75% tactile mechanical keyboard.',           89.00, 35],
        ['Wireless Mouse',      'Ergonomic multi-device Bluetooth mouse.',    29.50, 80],
        ['USB-C Docking Hub',   '8-in-1 4K HDMI and 100W PD hub.',            49.99, 45],
        ['Noise-Cancel Headset','Studio-grade wireless headphones.',         159.00, 20],
    ];
    foreach ($samples as [$name, $desc, $price, $stock]) {
        $seed->execute([
            ':name' => $name,
            ':description' => $desc,
            ':price' => $price,
            ':stock' => $stock,
        ]);
    }
}
