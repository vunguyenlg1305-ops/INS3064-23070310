<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function profile(): void
    {
        $sessionUser = Auth::user();
        $user = $this->userModel->findById((int) $sessionUser['id']);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user !== null) {
            $newEmail = trim((string) ($_POST['email'] ?? ''));

            if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            } elseif ($this->userModel->emailExists($newEmail, (int) $user['id'])) {
                $errors[] = 'That email address is already used by another account.';
            }

            if (empty($errors)) {
                $this->userModel->updateEmail((int) $user['id'], $newEmail);
                $_SESSION['email'] = $newEmail;
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Email address updated successfully.'];
                header('Location: index.php?route=/profile');
                exit;
            }
            $user['email'] = $newEmail;
        }

        $this->render('user/profile', [
            'pageTitle' => 'My Profile',
            'activeNav' => 'profile',
            'user'      => $user,
            'errors'    => $errors,
        ]);
    }

    public function changePassword(): void
    {
        $sessionUser = Auth::user();
        $user = $this->userModel->findById((int) $sessionUser['id']);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user !== null) {
            $current = (string) ($_POST['current_password'] ?? '');
            $newPass = (string) ($_POST['new_password'] ?? '');
            $confirm = (string) ($_POST['confirm_password'] ?? '');

            if (!password_verify($current, (string) $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            }
            if (strlen($newPass) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }
            if ($newPass !== $confirm) {
                $errors[] = 'New password and confirmation do not match.';
            }

            if (empty($errors)) {
                $hash = password_hash($newPass, PASSWORD_DEFAULT);
                $this->userModel->updatePassword((int) $user['id'], $hash);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Password changed successfully.'];
                header('Location: index.php?route=/profile');
                exit;
            }
        }

        $this->render('user/change-password', [
            'pageTitle' => 'Change Password',
            'activeNav' => 'profile',
            'errors'    => $errors,
        ]);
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
