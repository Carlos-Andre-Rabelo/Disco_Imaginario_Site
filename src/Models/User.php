<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, street, number, neighborhood)
            VALUES (:name, :email, :password, :role, :street, :number, :neighborhood)
        ");

        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':role' => $data['role'] ?? 'client',
            ':street' => $data['street'] ?? null,
            ':number' => $data['number'] ?? null,
            ':neighborhood' => $data['neighborhood'] ?? null,
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function updateAddress(int $id, string $street, string $number, string $neighborhood): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE users
            SET street = :street, number = :number, neighborhood = :neighborhood, updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':street' => $street,
            ':number' => $number,
            ':neighborhood' => $neighborhood
        ]);
    }

    public static function getPhones(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT phone FROM user_phones WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    public static function addPhone(int $userId, string $phone): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO user_phones (user_id, phone) VALUES (:user_id, :phone)");
        return $stmt->execute([':user_id' => $userId, ':phone' => $phone]);
    }
}
