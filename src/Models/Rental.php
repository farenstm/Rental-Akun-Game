<?php

namespace Models;

use Core\Database;

class Rental {
    public static function findById(int $id): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT r.*, 
                                     u.name as user_name, u.email as user_email, 
                                     p.phone as user_phone, p.address as user_address,
                                     ga.kode_unit, ga.nama_game, ga.nama_akun, ga.username_akun, ga.password_akun 
                              FROM rentals r 
                              JOIN users u ON r.user_id = u.id 
                              LEFT JOIN profiles p ON u.id = p.user_id 
                              JOIN game_accounts ga ON r.game_account_id = ga.id 
                              WHERE r.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function countActiveByUser(int $userId): int {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM rentals WHERE user_id = :user_id AND status = 'active'");
        $stmt->execute([':user_id' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function getActiveByUser(int $userId): array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT r.*, ga.kode_unit, ga.nama_game, ga.nama_akun, ga.username_akun, ga.password_akun 
                              FROM rentals r 
                              JOIN game_accounts ga ON r.game_account_id = ga.id 
                              WHERE r.user_id = :user_id AND r.status = 'active' 
                              ORDER BY r.created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function getHistoryByUser(int $userId): array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT r.*, ga.kode_unit, ga.nama_game, ga.nama_akun 
                              FROM rentals r 
                              JOIN game_accounts ga ON r.game_account_id = ga.id 
                              WHERE r.user_id = :user_id 
                              ORDER BY r.created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function getAll(array $filters = []): array {
        $db = Database::getInstance();
        $sql = "SELECT r.*, 
                       u.name as user_name, u.email as user_email, 
                       ga.kode_unit, ga.nama_game, ga.nama_akun 
                FROM rentals r 
                JOIN users u ON r.user_id = u.id 
                JOIN game_accounts ga ON r.game_account_id = ga.id";
        
        $where = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = "r.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['user_id'])) {
            $where[] = "r.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(u.name ILIKE :s OR u.email ILIKE :s OR ga.kode_unit ILIKE :s OR ga.nama_game ILIKE :s)";
            $params[':s'] = '%' . $filters['search'] . '%';
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int {
        $db = Database::getInstance();
        
        // Calculate duration
        $start = strtotime($data['tanggal_mulai']);
        $due = strtotime($data['tanggal_jatuh_tempo']);
        $durasi = max(1, (int)ceil(($due - $start) / (60 * 60 * 24)));
        $totalHarga = $durasi * (float)$data['harga_per_hari'];

        $stmt = $db->prepare("INSERT INTO rentals 
            (user_id, game_account_id, tanggal_mulai, tanggal_jatuh_tempo, durasi, harga_per_hari, total_harga, jumlah_denda, status, created_at, updated_at) 
            VALUES (:user_id, :game_account_id, :tanggal_mulai, :tanggal_jatuh_tempo, :durasi, :harga_per_hari, :total_harga, 0, 'active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':game_account_id' => $data['game_account_id'],
            ':tanggal_mulai' => $data['tanggal_mulai'],
            ':tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
            ':durasi' => $durasi,
            ':harga_per_hari' => $data['harga_per_hari'],
            ':total_harga' => $totalHarga
        ]);

        $rentalId = (int)$db->lastInsertId('rentals_id_seq');

        // Update account status to rented
        GameAccount::updateStatus($data['game_account_id'], 'rented');

        return $rentalId;
    }

    public static function processReturn(int $rentalId, string $tanggalPengembalian, float $finePerDay = DEFAULT_FINE_PER_DAY): bool {
        $db = Database::getInstance();
        $rental = self::findById($rentalId);
        if (!$rental) {
            return false;
        }

        $due = strtotime($rental['tanggal_jatuh_tempo']);
        $actual = strtotime($tanggalPengembalian);
        
        $jumlahDenda = 0;
        $status = 'returned';

        if ($actual > $due) {
            $lateDays = (int)ceil(($actual - $due) / (60 * 60 * 24));
            if ($lateDays > 0) {
                $jumlahDenda = $lateDays * $finePerDay;
                $status = 'late';
            }
        }

        $stmt = $db->prepare("UPDATE rentals 
                              SET tanggal_pengembalian = :actual_date, 
                                  jumlah_denda = :denda, 
                                  status = :status, 
                                  updated_at = CURRENT_TIMESTAMP 
                              WHERE id = :id");
        $success = $stmt->execute([
            ':id' => $rentalId,
            ':actual_date' => $tanggalPengembalian,
            ':denda' => $jumlahDenda,
            ':status' => $status
        ]);

        if ($success) {
            // Restore account status to available
            GameAccount::updateStatus($rental['game_account_id'], 'available');
        }

        return $success;
    }

    // Dashboard Statistics Counters
    public static function getStats(): array {
        $db = Database::getInstance();
        $active = (int)$db->query("SELECT COUNT(*) FROM rentals WHERE status = 'active'")->fetchColumn();
        $returned = (int)$db->query("SELECT COUNT(*) FROM rentals WHERE status = 'returned'")->fetchColumn();
        $late = (int)$db->query("SELECT COUNT(*) FROM rentals WHERE status = 'late'")->fetchColumn();
        $totalFines = (float)$db->query("SELECT SUM(jumlah_denda) FROM rentals")->fetchColumn();

        return [
            'active' => $active,
            'returned' => $returned,
            'late' => $late,
            'completed' => $returned + $late,
            'total_fines' => $totalFines ?: 0
        ];
    }
}
