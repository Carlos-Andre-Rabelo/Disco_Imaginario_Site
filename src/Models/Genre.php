<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Genre
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM genres ORDER BY name ASC");
        return $stmt->fetchAll() ?: [];
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM genres WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function create(string $name): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (:name)");
        $stmt->execute([':name' => $name]);
        return (int)$pdo->lastInsertId();
    }
}
