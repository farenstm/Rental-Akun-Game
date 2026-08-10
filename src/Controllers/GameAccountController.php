<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\GameAccount;
use Models\Category;
use Models\Rental;

class GameAccountController {
    // User Public/Catalog view
    public function catalog(): void {
        Auth::requireAuth();

        $search = trim($_GET['search'] ?? '');
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 9;
        $offset = ($page - 1) * $limit;

        $accounts = GameAccount::search($search, $categoryId, null, $limit, $offset);
        $totalAccounts = GameAccount::countSearch($search, $categoryId, null);
        $totalPages = ceil($totalAccounts / $limit);
        $categories = Category::getAll();

        View::render('user/catalog', [
            'title' => 'Katalog Akun Game — GameRent',
            'accounts' => $accounts,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalAccounts' => $totalAccounts
        ]);
    }

    // Detail view
    public function detail(string $id): void {
        Auth::requireAuth();
        $account = GameAccount::findById((int)$id);
        if (!$account) {
            $_SESSION['flash_error'] = 'Akun game tidak ditemukan.';
            header('Location: /catalog');
            exit();
        }

        $userActiveRentals = 0;
        if (Auth::isUser()) {
            $userActiveRentals = Rental::countActiveByUser(Auth::id());
        }

        View::render('user/detail', [
            'title' => htmlspecialchars($account['nama_game']) . ' - ' . htmlspecialchars($account['nama_akun']) . ' — GameRent',
            'account' => $account,
            'userActiveRentals' => $userActiveRentals,
            'maxRentals' => MAX_ACTIVE_RENTALS,
            'maxDays' => MAX_RENTAL_DAYS
        ]);
    }

    // Admin Index
    public function adminIndex(): void {
        Auth::requireAdmin();
        $search = trim($_GET['search'] ?? '');
        $accounts = GameAccount::search($search, null, null, 100, 0);

        View::render('admin/accounts/index', [
            'title' => 'Kelola Akun Game — Admin GameRent',
            'accounts' => $accounts,
            'search' => $search
        ]);
    }

    // Admin Create Form
    public function adminCreate(): void {
        Auth::requireAdmin();
        $categories = Category::getAll();

        View::render('admin/accounts/create', [
            'title' => 'Tambah Akun Game — Admin GameRent',
            'categories' => $categories
        ]);
    }

    // Admin Store Process
    public function adminStore(): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/accounts/create');
            exit();
        }

        $kodeUnit = strtoupper(trim($_POST['kode_unit'] ?? ''));
        $namaGame = trim($_POST['nama_game'] ?? '');
        $namaAkun = trim($_POST['nama_akun'] ?? '');
        $usernameAkun = trim($_POST['username_akun'] ?? '');
        $passwordAkun = trim($_POST['password_akun'] ?? '');
        $hargaPerHari = trim($_POST['harga_per_hari'] ?? '');
        $status = $_POST['status'] ?? 'available';
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $categoryIds = $_POST['categories'] ?? [];

        $validator = new Validator();
        $isValid = $validator->validate([
            'kode_unit' => $kodeUnit,
            'nama_game' => $namaGame,
            'nama_akun' => $namaAkun,
            'username_akun' => $usernameAkun,
            'harga_per_hari' => $hargaPerHari,
            'status' => $status
        ], [
            'kode_unit' => ['required', 'unique:game_accounts,kode_unit'],
            'nama_game' => ['required'],
            'nama_akun' => ['required'],
            'username_akun' => ['required'],
            'harga_per_hari' => ['required', 'numeric', 'min:0'],
            'status' => ['required']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header('Location: /admin/accounts/create');
            exit();
        }

        GameAccount::create([
            'kode_unit' => $kodeUnit,
            'nama_game' => $namaGame,
            'nama_akun' => $namaAkun,
            'username_akun' => $usernameAkun,
            'password_akun' => $passwordAkun,
            'harga_per_hari' => (float)$hargaPerHari,
            'status' => $status,
            'deskripsi' => $deskripsi
        ], $categoryIds);

        $_SESSION['flash_success'] = "Akun game [{$kodeUnit}] berhasil ditambahkan!";
        header('Location: /admin/accounts');
        exit();
    }

    // Admin Edit Form
    public function adminEdit(string $id): void {
        Auth::requireAdmin();
        $account = GameAccount::findById((int)$id);
        if (!$account) {
            $_SESSION['flash_error'] = 'Akun game tidak ditemukan.';
            header('Location: /admin/accounts');
            exit();
        }

        $categories = Category::getAll();
        $selectedCatIds = array_column($account['categories'], 'id');

        View::render('admin/accounts/edit', [
            'title' => 'Edit Akun Game — Admin GameRent',
            'account' => $account,
            'categories' => $categories,
            'selectedCatIds' => $selectedCatIds
        ]);
    }

    // Admin Update Process
    public function adminUpdate(string $id): void {
        Auth::requireAdmin();
        $accId = (int)$id;

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header("Location: /admin/accounts/{$accId}/edit");
            exit();
        }

        $kodeUnit = strtoupper(trim($_POST['kode_unit'] ?? ''));
        $namaGame = trim($_POST['nama_game'] ?? '');
        $namaAkun = trim($_POST['nama_akun'] ?? '');
        $usernameAkun = trim($_POST['username_akun'] ?? '');
        $passwordAkun = trim($_POST['password_akun'] ?? '');
        $hargaPerHari = trim($_POST['harga_per_hari'] ?? '');
        $status = $_POST['status'] ?? 'available';
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $categoryIds = $_POST['categories'] ?? [];

        $validator = new Validator();
        $isValid = $validator->validate([
            'kode_unit' => $kodeUnit,
            'nama_game' => $namaGame,
            'nama_akun' => $namaAkun,
            'username_akun' => $usernameAkun,
            'harga_per_hari' => $hargaPerHari,
            'status' => $status
        ], [
            'kode_unit' => ['required', "unique:game_accounts,kode_unit,{$accId},id"],
            'nama_game' => ['required'],
            'nama_akun' => ['required'],
            'username_akun' => ['required'],
            'harga_per_hari' => ['required', 'numeric', 'min:0'],
            'status' => ['required']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header("Location: /admin/accounts/{$accId}/edit");
            exit();
        }

        GameAccount::update($accId, [
            'kode_unit' => $kodeUnit,
            'nama_game' => $namaGame,
            'nama_akun' => $namaAkun,
            'username_akun' => $usernameAkun,
            'password_akun' => $passwordAkun,
            'harga_per_hari' => (float)$hargaPerHari,
            'status' => $status,
            'deskripsi' => $deskripsi
        ], $categoryIds);

        $_SESSION['flash_success'] = "Akun game [{$kodeUnit}] berhasil diperbarui!";
        header('Location: /admin/accounts');
        exit();
    }

    // Admin Delete Process
    public function adminDelete(string $id): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/accounts');
            exit();
        }

        $accId = (int)$id;
        $account = GameAccount::findById($accId);
        if ($account) {
            GameAccount::delete($accId);
            $_SESSION['flash_success'] = "Akun game [{$account['kode_unit']}] berhasil dihapus.";
        }

        header('Location: /admin/accounts');
        exit();
    }
}
