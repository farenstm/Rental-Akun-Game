<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\User;
use Models\Profile;
use Models\Rental;

class UserController {
    public function index(): void {
        Auth::requireAdmin();
        $members = User::getAllMembers();

        View::render('admin/members/index', [
            'title' => 'Kelola Anggota — Admin GameRent',
            'members' => $members
        ]);
    }

    public function create(): void {
        Auth::requireAdmin();
        View::render('admin/members/create', [
            'title' => 'Tambah Anggota — Admin GameRent'
        ]);
    }

    public function store(): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/members/create');
            exit();
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $validator = new Validator();
        $isValid = $validator->validate([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ], [
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header('Location: /admin/members/create');
            exit();
        }

        $userId = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Auth::hashPassword($password),
            'role' => $role
        ]);

        Profile::createOrUpdate($userId, [
            'full_name' => $name,
            'phone' => $phone,
            'address' => $address
        ]);

        $_SESSION['flash_success'] = "Anggota '{$name}' berhasil ditambahkan!";
        header('Location: /admin/members');
        exit();
    }

    public function show(string $id): void {
        Auth::requireAdmin();
        $memberId = (int)$id;
        $member = User::findById($memberId);
        if (!$member) {
            $_SESSION['flash_error'] = 'Anggota tidak ditemukan.';
            header('Location: /admin/members');
            exit();
        }

        $rentals = Rental::getHistoryByUser($memberId);
        $activeRentals = Rental::countActiveByUser($memberId);

        View::render('admin/members/show', [
            'title' => "Detail Anggota {$member['name']} — Admin GameRent",
            'member' => $member,
            'rentals' => $rentals,
            'activeRentals' => $activeRentals
        ]);
    }

    public function edit(string $id): void {
        Auth::requireAdmin();
        $memberId = (int)$id;
        $member = User::findById($memberId);
        if (!$member) {
            $_SESSION['flash_error'] = 'Anggota tidak ditemukan.';
            header('Location: /admin/members');
            exit();
        }

        View::render('admin/members/edit', [
            'title' => "Edit Anggota {$member['name']} — Admin GameRent",
            'member' => $member
        ]);
    }

    public function update(string $id): void {
        Auth::requireAdmin();
        $memberId = (int)$id;

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header("Location: /admin/members/{$memberId}/edit");
            exit();
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $validator = new Validator();
        $isValid = $validator->validate([
            'name' => $name,
            'email' => $email,
            'role' => $role
        ], [
            'name' => ['required'],
            'email' => ['required', 'email', "unique:users,email,{$memberId},id"],
            'role' => ['required']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header("Location: /admin/members/{$memberId}/edit");
            exit();
        }

        $userData = [
            'name' => $name,
            'email' => $email,
            'role' => $role
        ];
        if (!empty($password)) {
            $userData['password'] = Auth::hashPassword($password);
        }
        User::update($memberId, $userData);

        Profile::createOrUpdate($memberId, [
            'full_name' => $name,
            'phone' => $phone,
            'address' => $address
        ]);

        $_SESSION['flash_success'] = "Data anggota '{$name}' berhasil diperbarui!";
        header('Location: /admin/members');
        exit();
    }

    public function delete(string $id): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/members');
            exit();
        }

        $memberId = (int)$id;
        $member = User::findById($memberId);
        if ($member) {
            if ($member['id'] === Auth::id()) {
                $_SESSION['flash_error'] = 'Anda tidak dapat menghapus akun Anda sendiri.';
            } else {
                User::delete($memberId);
                $_SESSION['flash_success'] = "Anggota '{$member['name']}' berhasil dihapus.";
            }
        }

        header('Location: /admin/members');
        exit();
    }
}
