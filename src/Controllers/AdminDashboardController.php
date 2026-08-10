<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Models\User;
use Models\GameAccount;
use Models\Category;
use Models\Rental;

class AdminDashboardController {
    public function dashboard(): void {
        Auth::requireAdmin();

        $totalMembers = User::countTotal();
        $totalAccounts = GameAccount::countTotal();
        $totalCategories = Category::countTotal();
        $rentalStats = Rental::getStats();
        $recentRentals = Rental::getAll();
        $recentRentals = array_slice($recentRentals, 0, 8);

        View::render('admin/dashboard', [
            'title' => 'Dashboard Admin — GameRent',
            'totalMembers' => $totalMembers,
            'totalAccounts' => $totalAccounts,
            'totalCategories' => $totalCategories,
            'rentalStats' => $rentalStats,
            'recentRentals' => $recentRentals
        ]);
    }

    public function printHistory(): void {
        Auth::requireAdmin();

        $userId = isset($_GET['user_id']) && $_GET['user_id'] !== '' ? (int)$_GET['user_id'] : null;
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $rentals = Rental::getAll([
            'user_id' => $userId,
            'status' => $status,
            'search' => $search
        ]);

        $members = User::getAllMembers();
        $selectedMember = null;
        if ($userId) {
            $selectedMember = User::findById($userId);
        }

        View::render('admin/print_history', [
            'title' => 'Laporan Riwayat Rental — GameRent',
            'rentals' => $rentals,
            'members' => $members,
            'selectedUserId' => $userId,
            'selectedMember' => $selectedMember,
            'selectedStatus' => $status,
            'search' => $search
        ], 'print');
    }
}
