<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\GameAccount;
use Models\Rental;
use Models\User;

class RentalController {
    // User Dashboard
    public function userDashboard(): void {
        Auth::requireUser();
        $userId = Auth::id();
        $user = User::findById($userId);

        $activeRentals = Rental::getActiveByUser($userId);
        $activeCount = count($activeRentals);
        $remainingSlots = max(0, MAX_ACTIVE_RENTALS - $activeCount);

        $allHistory = Rental::getHistoryByUser($userId);
        $totalFines = 0;
        foreach ($allHistory as $h) {
            $totalFines += (float)$h['jumlah_denda'];
        }

        View::render('user/dashboard', [
            'title' => 'Dashboard Member — GameRent',
            'user' => $user,
            'activeRentals' => $activeRentals,
            'activeCount' => $activeCount,
            'remainingSlots' => $remainingSlots,
            'maxLimit' => MAX_ACTIVE_RENTALS,
            'totalFines' => $totalFines
        ]);
    }

    // Process Rental Submission by User
    public function store(): void {
        Auth::requireUser();
        $userId = Auth::id();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /catalog');
            exit();
        }

        $gameAccountId = (int)($_POST['game_account_id'] ?? 0);
        $tanggalMulai = trim($_POST['tanggal_mulai'] ?? '');
        $tanggalJatuhTempo = trim($_POST['tanggal_jatuh_tempo'] ?? '');

        $account = GameAccount::findById($gameAccountId);
        if (!$account) {
            $_SESSION['flash_error'] = 'Akun game tidak ditemukan.';
            header('Location: /catalog');
            exit();
        }

        // 1. Check account availability
        if ($account['status'] !== 'available') {
            $_SESSION['flash_error'] = "Akun game [{$account['kode_unit']}] sedang tidak tersedia untuk dirental.";
            header("Location: /accounts/{$gameAccountId}");
            exit();
        }

        // 2. CHECK MAX 2 ACTIVE RENTALS LIMIT CONSTRAINT
        $activeCount = Rental::countActiveByUser($userId);
        if ($activeCount >= MAX_ACTIVE_RENTALS) {
            $_SESSION['flash_error'] = 'Anda sudah memiliki maksimal 2 rental aktif. Silakan kembalikan salah satu akun terlebih dahulu.';
            header("Location: /accounts/{$gameAccountId}");
            exit();
        }

        // 3. Validation form
        $validator = new Validator();
        $isValid = $validator->validate([
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo
        ], [
            'tanggal_mulai' => ['required'],
            'tanggal_jatuh_tempo' => ['required', 'date_after_or_equal:tanggal_mulai']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header("Location: /accounts/{$gameAccountId}");
            exit();
        }

        // 4. CHECK DURATION MAX 5 DAYS CONSTRAINT
        $startTs = strtotime($tanggalMulai);
        $dueTs = strtotime($tanggalJatuhTempo);
        $durasi = max(1, (int)ceil(($dueTs - $startTs) / (60 * 60 * 24)));

        if ($durasi > MAX_RENTAL_DAYS) {
            $_SESSION['flash_error'] = 'Maksimal durasi rental adalah 5 hari. Silakan sesuaikan tanggal jatuh tempo.';
            header("Location: /accounts/{$gameAccountId}");
            exit();
        }

        // 5. Save Rental Transaction
        $rentalId = Rental::create([
            'user_id' => $userId,
            'game_account_id' => $gameAccountId,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            'harga_per_hari' => $account['harga_per_hari']
        ]);

        $_SESSION['flash_success'] = "Berhasil merental akun [{$account['kode_unit']}]! Selamat bermain.";
        header("Location: /my-rentals/{$rentalId}");
        exit();
    }

    // User "Rental Saya" List
    public function myRentals(): void {
        Auth::requireUser();
        $userId = Auth::id();
        $rentals = Rental::getHistoryByUser($userId);

        View::render('user/my_rentals', [
            'title' => 'Rental Saya — GameRent',
            'rentals' => $rentals
        ]);
    }

    // User Rental Detail
    public function rentalDetail(string $id): void {
        Auth::requireAuth();
        $rentalId = (int)$id;
        $rental = Rental::findById($rentalId);

        if (!$rental) {
            $_SESSION['flash_error'] = 'Data rental tidak ditemukan.';
            header(Auth::isAdmin() ? '/admin/rentals' : '/my-rentals');
            exit();
        }

        // Ownership validation: normal user can only view own rental
        if (Auth::isUser() && (int)$rental['user_id'] !== Auth::id()) {
            $_SESSION['flash_error'] = 'Anda tidak memiliki hak akses untuk melihat data rental ini.';
            header('/my-rentals');
            exit();
        }

        View::render(Auth::isAdmin() ? 'admin/rentals/detail' : 'user/rental_detail', [
            'title' => "Detail Rental #{$rental['id']} — GameRent",
            'rental' => $rental
        ]);
    }

    // Admin List All & Filter Rentals
    public function adminRentals(): void {
        Auth::requireAdmin();
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $rentals = Rental::getAll(['status' => $status, 'search' => $search]);
        $stats = Rental::getStats();

        View::render('admin/rentals/index', [
            'title' => 'Seluruh Histori Rental — Admin GameRent',
            'rentals' => $rentals,
            'stats' => $stats,
            'selectedStatus' => $status,
            'search' => $search
        ]);
    }

    // Admin Return Form & Process
    public function adminProcessReturnForm(string $id): void {
        Auth::requireAdmin();
        $rentalId = (int)$id;
        $rental = Rental::findById($rentalId);

        if (!$rental) {
            $_SESSION['flash_error'] = 'Data rental tidak ditemukan.';
            header('Location: /admin/rentals');
            exit();
        }

        View::render('admin/rentals/process_return', [
            'title' => "Proses Pengembalian #{$rental['id']} — Admin GameRent",
            'rental' => $rental,
            'defaultFineRate' => DEFAULT_FINE_PER_DAY
        ]);
    }

    public function adminProcessReturn(string $id): void {
        Auth::requireAdmin();
        $rentalId = (int)$id;

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header("Location: /admin/rentals/{$rentalId}/return");
            exit();
        }

        $tanggalPengembalian = trim($_POST['tanggal_pengembalian'] ?? date('Y-m-d'));

        if (empty($tanggalPengembalian)) {
            $_SESSION['flash_error'] = 'Tanggal pengembalian wajib diisi.';
            header("Location: /admin/rentals/{$rentalId}/return");
            exit();
        }

        $success = Rental::processReturn($rentalId, $tanggalPengembalian, DEFAULT_FINE_PER_DAY);
        if ($success) {
            $_SESSION['flash_success'] = "Pengembalian rental #{$rentalId} berhasil diproses!";
        } else {
            $_SESSION['flash_error'] = 'Gagal memproses pengembalian.';
        }

        header('Location: /admin/rentals');
        exit();
    }
}
