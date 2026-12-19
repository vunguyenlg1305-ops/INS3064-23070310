<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register(): void
    {
        $username = '';
        $email = '';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string) ($_POST['username'] ?? ''));
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $confirm  = (string) ($_POST['confirm_password'] ?? '');

            if ($username === '' || strlen($username) < 3 || strlen($username) > 50 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                $errors[] = 'Username must be 3–50 characters (letters, numbers, underscore only).';
            } elseif ($this->userModel->usernameExists($username)) {
                $errors[] = 'Username is already taken.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            } elseif ($this->userModel->emailExists($email)) {
                $errors[] = 'Email address is already registered.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Password must be at least 8 characters.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }

            if (empty($errors)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $this->userModel->create($username, $email, $hash);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Registration successful! Please log in.'];
                header('Location: index.php?route=/login');
                exit;
            }
        }

        $this->render('auth/register', [
            'pageTitle' => 'Register',
            'activeNav' => 'register',
            'username'  => $username,
            'email'     => $email,
            'errors'    => $errors,
        ]);
    }

    public function login(): void
    {
        $identifier = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim((string) ($_POST['identifier'] ?? ''));
            $password   = (string) ($_POST['password'] ?? '');
            $remember   = isset($_POST['remember_me']);

            $user = $this->userModel->findByIdentifier($identifier);
            if ($user !== null && password_verify($password, (string) $user['password'])) {
                Auth::login($user, $remember);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Welcome back, ' . $user['username'] . '!'];
                header('Location: index.php?route=/');
                exit;
            }

            $error = 'Invalid username/email or password.';
        }

        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'activeNav'  => 'login',
            'identifier' => $identifier,
            'error'      => $error,
        ]);
    }

    public function logout(): never
    {
        Auth::logout();
        session_start();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'You have been logged out safely.'];
        header('Location: index.php?route=/login');
        exit;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $viewName, array $data = []): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../views/' . $viewName . '.php';
        $content = (string) ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}
