<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Label
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM labels ORDER BY name ASC");
        return $stmt->fetchAll() ?: [];
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM labels WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function create(string $name, ?string $email = null): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO labels (name, email) VALUES (:name, :email)");
        $stmt->execute([
            ':name' => $name,
            ':email' => !empty($email) ? $email : null
        ]);
        return (int)$pdo->lastInsertId();
    }
}
