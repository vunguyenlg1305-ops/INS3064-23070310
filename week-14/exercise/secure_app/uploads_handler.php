<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: uploads_form.php');
    exit;
}

verifyCSRF();

if (!isset($_FILES['product_image']) || ($_FILES['product_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'Upload failed or no file selected.'];
    header('Location: uploads_form.php');
    exit;
}

$file = $_FILES['product_image'];
if ((int) $file['size'] > MAX_UPLOAD_SIZE) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'File exceeds the 2 MB size limit.'];
    header('Location: uploads_form.php');
    exit;
}

$tmpPath = (string) $file['tmp_name'];
if (!is_uploaded_file($tmpPath)) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'Invalid upload source.'];
    header('Location: uploads_form.php');
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($tmpPath);
$allowed = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png'  => ['png'],
    'image/gif'  => ['gif'],
    'image/webp' => ['webp'],
];

if (!is_string($mime) || !isset($allowed[$mime]) || @getimagesize($tmpPath) === false) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'Only valid JPEG, PNG, GIF, or WebP images are permitted.'];
    header('Location: uploads_form.php');
    exit;
}

$origName = basename((string) $file['name']);
$ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed[$mime], true)) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'File extension does not match its detected image MIME type.'];
    header('Location: uploads_form.php');
    exit;
}

$storedName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime][0];
if (!move_uploaded_file($tmpPath, SECURE_UPLOAD_DIR . $storedName)) {
    $_SESSION['sec_flash'] = ['type' => 'error', 'message' => 'Failed to save uploaded file.'];
    header('Location: uploads_form.php');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
     VALUES (:uid, :orig, :stored, :mime, :size)'
);
$stmt->execute([
    ':uid'    => (int) $_SESSION['user_id'],
    ':orig'   => $origName,
    ':stored' => $storedName,
    ':mime'   => $mime,
    ':size'   => (int) $file['size'],
]);

$_SESSION['sec_flash'] = ['type' => 'success', 'message' => 'Image uploaded securely!'];
header('Location: uploads_form.php');
exit;
