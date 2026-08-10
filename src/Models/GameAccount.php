<?php

namespace Models;

use Core\Database;

class GameAccount {
    public static function findById(int $id): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM game_accounts WHERE id = :id AND is_deleted = 0");
        $stmt->execute([':id' => $id]);
        $account = $stmt->fetch();
        if ($account) {
            $account['categories'] = self::getCategories($id);
        }
        return $account ?: null;
    }

    public static function findByKodeUnit(string $kodeUnit): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM game_accounts WHERE kode_unit = :kode_unit AND is_deleted = 0");
        $stmt->execute([':kode_unit' => $kodeUnit]);
        return $stmt->fetch() ?: null;
    }

    public static function getCategories(int $gameAccountId): array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT c.* FROM categories c 
                              JOIN category_game_account cga ON c.id = cga.category_id 
                              WHERE cga.game_account_id = :id 
                              ORDER BY c.nama_kategori ASC");
        $stmt->execute([':id' => $gameAccountId]);
        return $stmt->fetchAll();
    }

    public static function search(string $keyword = '', ?int $categoryId = null, ?string $status = null, int $limit = 12, int $offset = 0): array {
        $db = Database::getInstance();
        $sql = "SELECT DISTINCT ga.* FROM game_accounts ga";
        $params = [];
        $whereClauses = ["ga.is_deleted = 0"];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " JOIN category_game_account cga ON ga.id = cga.game_account_id";
            $whereClauses[] = "cga.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        if (!empty($keyword)) {
            $whereClauses[] = "(ga.nama_game ILIKE :kw OR ga.nama_akun ILIKE :kw OR ga.kode_unit ILIKE :kw OR ga.deskripsi ILIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }

        if (!empty($status)) {
            $whereClauses[] = "ga.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " WHERE " . implode(' AND ', $whereClauses);
        $sql .= " ORDER BY ga.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        $accounts = $stmt->fetchAll();
        foreach ($accounts as &$account) {
            $account['categories'] = self::getCategories($account['id']);
        }
        return $accounts;
    }

    public static function countSearch(string $keyword = '', ?int $categoryId = null, ?string $status = null): int {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(DISTINCT ga.id) FROM game_accounts ga";
        $params = [];
        $whereClauses = ["ga.is_deleted = 0"];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " JOIN category_game_account cga ON ga.id = cga.game_account_id";
            $whereClauses[] = "cga.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        if (!empty($keyword)) {
            $whereClauses[] = "(ga.nama_game ILIKE :kw OR ga.nama_akun ILIKE :kw OR ga.kode_unit ILIKE :kw OR ga.deskripsi ILIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }

        if (!empty($status)) {
            $whereClauses[] = "ga.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " WHERE " . implode(' AND ', $whereClauses);
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function create(array $data, array $categoryIds = []): int {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO game_accounts 
            (kode_unit, nama_game, nama_akun, username_akun, password_akun, deskripsi, harga_per_hari, status, is_deleted, created_at, updated_at) 
            VALUES (:kode_unit, :nama_game, :nama_akun, :username_akun, :password_akun, :deskripsi, :harga_per_hari, :status, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        
        $stmt->execute([
            ':kode_unit' => strtoupper(trim($data['kode_unit'])),
            ':nama_game' => trim($data['nama_game']),
            ':nama_akun' => trim($data['nama_akun']),
            ':username_akun' => trim($data['username_akun']),
            ':password_akun' => trim($data['password_akun'] ?? ''),
            ':deskripsi' => trim($data['deskripsi'] ?? ''),
            ':harga_per_hari' => (float)$data['harga_per_hari'],
            ':status' => $data['status'] ?? 'available'
        ]);

        $gameAccountId = (int)$db->lastInsertId('game_accounts_id_seq');
        self::syncCategories($gameAccountId, $categoryIds);
        return $gameAccountId;
    }

    public static function update(int $id, array $data, array $categoryIds = []): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE game_accounts 
            SET kode_unit = :kode_unit, 
                nama_game = :nama_game, 
                nama_akun = :nama_akun, 
                username_akun = :username_akun, 
                password_akun = :password_akun, 
                deskripsi = :deskripsi, 
                harga_per_hari = :harga_per_hari, 
                status = :status, 
                updated_at = CURRENT_TIMESTAMP 
            WHERE id = :id AND is_deleted = 0");

        $result = $stmt->execute([
            ':id' => $id,
            ':kode_unit' => strtoupper(trim($data['kode_unit'])),
            ':nama_game' => trim($data['nama_game']),
            ':nama_akun' => trim($data['nama_akun']),
            ':username_akun' => trim($data['username_akun']),
            ':password_akun' => trim($data['password_akun'] ?? ''),
            ':deskripsi' => trim($data['deskripsi'] ?? ''),
            ':harga_per_hari' => (float)$data['harga_per_hari'],
            ':status' => $data['status'] ?? 'available'
        ]);

        self::syncCategories($id, $categoryIds);
        return $result;
    }

    public static function syncCategories(int $gameAccountId, array $categoryIds): void {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM category_game_account WHERE game_account_id = :id");
        $stmt->execute([':id' => $gameAccountId]);

        if (!empty($categoryIds)) {
            $stmtInsert = $db->prepare("INSERT INTO category_game_account (game_account_id, category_id) VALUES (:ga_id, :cat_id)");
            foreach ($categoryIds as $catId) {
                $stmtInsert->execute([
                    ':ga_id' => $gameAccountId,
                    ':cat_id' => (int)$catId
                ]);
            }
        }
    }

    public static function updateStatus(int $id, string $status): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE game_accounts SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        return $stmt->execute([':id' => $id, ':status' => $status]);
    }

    public static function delete(int $id): bool {
        $db = Database::getInstance();
        // Check if has rental history
        $stmt = $db->prepare("SELECT COUNT(*) FROM rentals WHERE game_account_id = :id");
        $stmt->execute([':id' => $id]);
        $hasRentals = $stmt->fetchColumn() > 0;

        if ($hasRentals) {
            // Soft delete to protect rental history integrity
            $stmt = $db->prepare("UPDATE game_accounts SET is_deleted = 1, status = 'inactive', updated_at = CURRENT_TIMESTAMP WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        } else {
            // Hard delete
            $stmt = $db->prepare("DELETE FROM category_game_account WHERE game_account_id = :id");
            $stmt->execute([':id' => $id]);

            $stmt = $db->prepare("DELETE FROM game_accounts WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        }
    }

    public static function countTotal(): int {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM game_accounts WHERE is_deleted = 0")->fetchColumn();
    }
}
