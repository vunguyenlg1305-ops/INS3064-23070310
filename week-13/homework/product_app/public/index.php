<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');
session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    $className = array_pop($parts);
    $subDir = strtolower(implode('/', $parts));
    $file = __DIR__ . '/../app/' . ($subDir !== '' ? $subDir . '/' : '') . $className . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use App\Core\Router;

try {
    (new Router())->dispatch();
} catch (Throwable $ex) {
    http_response_code(500);
    $safe = htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Application Error</title>'
        . '<link rel="stylesheet" href="css/style.css"></head><body><main class="container">'
        . '<div class="alert alert-error"><strong>Application Error:</strong> ' . $safe . '</div>'
        . '</main></body></html>';
}
