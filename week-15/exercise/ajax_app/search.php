<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';
    $q = trim((string) ($_GET['q'] ?? ''));

    if ($q === '') {
        $stmt = $pdo->prepare('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare('SELECT id, name, price, stock, created_at FROM products WHERE name LIKE :q ORDER BY id DESC');
        $stmt->execute([':q' => '%' . $q . '%']);
    }

    $products = $stmt->fetchAll();
    echo json_encode([
        'success'  => true,
        'products' => $products,
        'count'    => count($products),
        'query'    => $q,
    ]);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Search failed.']);
}
