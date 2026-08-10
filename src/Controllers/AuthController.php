<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\User;

class AuthController {
    public function showLogin(): void {
        if (Auth::check()) {
            if (Auth::isAdmin()) {
                header('Location: /admin/dashboard');
            } else {
                header('Location: /dashboard');
            }
            exit();
        }
        View::render('auth/login', ['title' => 'Login — GameRent'], 'none');
    }

    public function login(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid. Silakan coba lagi.';
            header('Location: /login');
            exit();
        }

        $validator = new Validator();
        $isValid = $validator->validate(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header('Location: /login');
            exit();
        }

        $user = User::findByEmail($email);
        if (!$user || !Auth::verifyPassword($password, $user['password'])) {
            $_SESSION['flash_error'] = 'Email atau password salah.';
            header('Location: /login');
            exit();
        }

        Auth::login($user);
        $_SESSION['flash_success'] = 'Selamat datang kembali, ' . htmlspecialchars($user['name']) . '!';

        if ($user['role'] === 'admin') {
            header('Location: /admin/dashboard');
        } else {
            header('Location: /dashboard');
        }
        exit();
    }

    public function logout(): void {
        Auth::logout();
        $_SESSION['flash_success'] = 'Anda telah berhasil logout.';
        header('Location: /login');
        exit();
    }
}
