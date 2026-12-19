<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\UserModel;

class Auth
{
    private const COOKIE_NAME = 'remember_me';
    private const COOKIE_DAYS = 30;

    public static function check(): bool
    {
        if (isset($_SESSION['user_id']) && is_int($_SESSION['user_id'])) {
            return true;
        }
        return self::validateRememberMe();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'email'    => $_SESSION['email'] ?? '',
        ];
    }

    /**
     * @param array<string, mixed> $user
     */
    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['email']    = (string) ($user['email'] ?? '');

        if ($remember) {
            self::rememberMe((int) $user['id']);
        }
    }

    public static function rememberMe(int $userId): void
    {
        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        (new UserModel())->setRememberToken($userId, $tokenHash);

        setcookie(self::COOKIE_NAME, $rawToken, [
            'expires'  => time() + (86400 * self::COOKIE_DAYS),
            'path'     => '/',
            'domain'   => '',
            'secure'   => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): bool
    {
        if (empty($_COOKIE[self::COOKIE_NAME]) || !is_string($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }

        $tokenHash = hash('sha256', $_COOKIE[self::COOKIE_NAME]);
        $user = (new UserModel())->findByRememberToken($tokenHash);

        if ($user === null) {
            self::clearCookie();
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['email']    = (string) $user['email'];
        return true;
    }

    public static function logout(): void
    {
        if (isset($_SESSION['user_id'])) {
            (new UserModel())->setRememberToken((int) $_SESSION['user_id'], null);
        } elseif (!empty($_COOKIE[self::COOKIE_NAME]) && is_string($_COOKIE[self::COOKIE_NAME])) {
            $hash = hash('sha256', $_COOKIE[self::COOKIE_NAME]);
            $user = (new UserModel())->findByRememberToken($hash);
            if ($user !== null) {
                (new UserModel())->setRememberToken((int) $user['id'], null);
            }
        }

        self::clearCookie();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please log in to continue.'];
            header('Location: index.php?route=/login');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            header('Location: index.php?route=/');
            exit;
        }
    }

    private static function clearCookie(): void
    {
        setcookie(self::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    }
}
