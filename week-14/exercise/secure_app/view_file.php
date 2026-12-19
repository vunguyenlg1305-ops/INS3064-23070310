<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuth();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(404);
    exit('File not found.');
}

$stmt = $pdo->prepare(
    'SELECT stored_name, mime_type, file_size FROM uploaded_files WHERE id = :id AND user_id = :uid LIMIT 1'
);
$stmt->execute([':id' => $id, ':uid' => (int) $_SESSION['user_id']]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    exit('File not found.');
}

$path = SECURE_UPLOAD_DIR . basename((string) $file['stored_name']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}

header('Content-Type: ' . $file['mime_type']);
header('Content-Length: ' . (int) $file['file_size']);
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
