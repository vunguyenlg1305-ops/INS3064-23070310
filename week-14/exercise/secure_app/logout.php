<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

session_start();
$_SESSION['sec_flash'] = ['type' => 'success', 'message' => 'Logged out safely.'];
header('Location: login.php');
exit;
