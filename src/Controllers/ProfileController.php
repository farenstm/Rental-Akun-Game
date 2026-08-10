<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\User;
use Models\Profile;

class ProfileController {
    public function show(): void {
        Auth::requireAuth();
        $user = User::findById(Auth::id());
        $profile = Profile::findByUserId(Auth::id());

        View::render('user/profile', [
            'title' => 'Profil Saya — GameRent',
            'user' => $user,
            'profile' => $profile
        ]);
    }

    public function update(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /profile');
            exit();
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $validator = new Validator();
        $rules = [
            'full_name' => ['required'],
            'email' => ['required', 'email', "unique:users,email,{$userId},id"]
        ];

        if (!$validator->validate(['full_name' => $fullName, 'email' => $email], $rules)) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header('Location: /profile');
            exit();
        }

        // Update User name & email (and optionally password)
        $userData = [
            'name' => $fullName,
            'email' => $email
        ];
        if (!empty($password)) {
            $userData['password'] = Auth::hashPassword($password);
        }
        User::update($userId, $userData);

        // Update Profile
        Profile::createOrUpdate($userId, [
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address
        ]);

        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_email'] = $email;
        $_SESSION['flash_success'] = 'Profil berhasil diperbarui!';
        header('Location: /profile');
        exit();
    }
}
