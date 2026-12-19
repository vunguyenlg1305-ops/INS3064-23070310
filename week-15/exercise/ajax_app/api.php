<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';
    $action = (string) ($_GET['action'] ?? $_POST['action'] ?? 'list');

    if ($action === 'list') {
        $stmt = $pdo->prepare('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
        $stmt->execute();
        echo json_encode(['success' => true, 'products' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $price = trim((string) ($_POST['price'] ?? ''));
        $stock = trim((string) ($_POST['stock'] ?? '0'));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Product name is required.';
        }
        if ($price === '' || !is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Price must be greater than 0.';
        }
        if ($stock === '' || !ctype_digit($stock)) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (:n, :p, :s)');
        $stmt->execute([':n' => $name, ':p' => (float) $price, ':s' => (int) $stock]);
        echo json_encode(['success' => true, 'id' => (int) $pdo->lastInsertId()]);
        exit;
    }

    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid product ID.']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Unsupported action.']);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error occurred.']);
}
