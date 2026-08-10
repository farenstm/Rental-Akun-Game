<?php

namespace Models;

use Core\Database;
use PDO;

class User {
    public static function findById(int $id): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT users.*, profiles.full_name, profiles.phone, profiles.address, profiles.avatar 
                              FROM users 
                              LEFT JOIN profiles ON users.id = profiles.user_id 
                              WHERE users.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function getAllMembers(): array {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT users.*, profiles.full_name, profiles.phone, profiles.address,
                                  (SELECT COUNT(*) FROM rentals WHERE rentals.user_id = users.id AND rentals.status = 'active') as active_rentals
                            FROM users 
                            LEFT JOIN profiles ON users.id = profiles.user_id 
                            ORDER BY users.created_at DESC");
        return $stmt->fetchAll();
    }

    public static function create(array $data): int {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at) 
                              VALUES (:name, :email, :password, :role, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':role' => $data['role'] ?? 'user'
        ]);
        return (int)$db->lastInsertId('users_id_seq');
    }

    public static function update(int $id, array $data): bool {
        $db = Database::getInstance();
        $fields = ["name = :name", "email = :email", "updated_at = CURRENT_TIMESTAMP"];
        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':email' => $data['email']
        ];

        if (!empty($data['password'])) {
            $fields[] = "password = :password";
            $params[':password'] = $data['password'];
        }

        if (!empty($data['role'])) {
            $fields[] = "role = :role";
            $params[':role'] = $data['role'];
        }

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
    }

    public static function delete(int $id): bool {
        $db = Database::getInstance();
        // Delete profile and user
        $stmt = $db->prepare("DELETE FROM profiles WHERE user_id = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function countTotal(): int {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
    }
}
