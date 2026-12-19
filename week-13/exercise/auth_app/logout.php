<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($pdo !== null && !empty($_COOKIE[REMEMBER_COOKIE_NAME])) {
    $hash = hash('sha256', (string) $_COOKIE[REMEMBER_COOKIE_NAME]);
    $del = $pdo->prepare('DELETE FROM remember_tokens WHERE token_hash = :hash');
    $del->execute([':hash' => $hash]);
}

clearRememberCookie();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

session_start();
setFlash('success', 'You have been logged out safely.');
header('Location: login.php');
exit;
