<?php

namespace Models;

use Core\Database;

class Profile {
    public static function findByUserId(int $userId): ?array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM profiles WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function createOrUpdate(int $userId, array $data): bool {
        $db = Database::getInstance();
        $profile = self::findByUserId($userId);

        if ($profile) {
            $stmt = $db->prepare("UPDATE profiles 
                                  SET full_name = :full_name, phone = :phone, address = :address, avatar = :avatar, updated_at = CURRENT_TIMESTAMP 
                                  WHERE user_id = :user_id");
            return $stmt->execute([
                ':user_id' => $userId,
                ':full_name' => $data['full_name'],
                ':phone' => $data['phone'] ?? '',
                ':address' => $data['address'] ?? '',
                ':avatar' => $data['avatar'] ?? ($profile['avatar'] ?? 'default-avatar.png')
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO profiles (user_id, full_name, phone, address, avatar, created_at, updated_at) 
                                  VALUES (:user_id, :full_name, :phone, :address, :avatar, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
            return $stmt->execute([
                ':user_id' => $userId,
                ':full_name' => $data['full_name'],
                ':phone' => $data['phone'] ?? '',
                ':address' => $data['address'] ?? '',
                ':avatar' => $data['avatar'] ?? 'default-avatar.png'
            ]);
        }
    }
}
