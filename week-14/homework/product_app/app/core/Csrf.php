<?php
declare(strict_types=1);

namespace App\Core;

class Csrf
{
    public static function getToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function regenerate(): string
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        $token = htmlspecialchars(self::getToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function validate(string $submittedToken): bool
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $submittedToken === '') {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $submittedToken);
    }

    public static function enforceOnPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return;
        }

        $token = (string) ($_POST['csrf_token'] ?? '');
        if (!self::validate($token)) {
            http_response_code(403);
            echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title>'
                . '<link rel="stylesheet" href="css/style.css"></head><body><main class="container">'
                . '<div class="alert alert-error"><h1>403 Forbidden</h1>'
                . '<p>Invalid or missing CSRF token. Please go back, reload the form, and try again.</p></div>'
                . '<a class="btn btn-secondary" href="index.php?route=/">Return to App</a>'
                . '</main></body></html>';
            exit;
        }
    }
}
