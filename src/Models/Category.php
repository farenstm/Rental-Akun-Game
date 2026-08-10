<?php

namespace Models;

use Core\Database;

class Category {
    public static function getAll(): array {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT categories.*, 
                                  (SELECT COUNT(*) FROM category_game_account 
                                   JOIN game_accounts ON category_game_account.game_account_id = game_accounts.id 
                                   WHERE category_game_account.category_id = categories.id AND game_accounts.is_deleted = 0) as total_accounts 
                            FROM categories ORDER BY nama_kategori ASC");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int {
        $db = Database::getInstance();
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['nama_kategori'])));
        $stmt = $db->prepare("INSERT INTO categories (nama_kategori, slug, created_at, updated_at) 
                              VALUES (:nama_kategori, :slug, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        $stmt->execute([
            ':nama_kategori' => $data['nama_kategori'],
            ':slug' => $slug
        ]);
        return (int)$db->lastInsertId('categories_id_seq');
    }

    public static function update(int $id, array $data): bool {
        $db = Database::getInstance();
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['nama_kategori'])));
        $stmt = $db->prepare("UPDATE categories 
                              SET nama_kategori = :nama_kategori, slug = :slug, updated_at = CURRENT_TIMESTAMP 
                              WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $data['nama_kategori'],
            ':slug' => $slug
        ]);
    }

    public static function delete(int $id): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM category_game_account WHERE category_id = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function countTotal(): int {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
