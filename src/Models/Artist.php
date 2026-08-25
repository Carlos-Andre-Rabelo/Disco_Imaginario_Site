<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Artist
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM artists ORDER BY name ASC");
        return $stmt->fetchAll() ?: [];
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM artists WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function create(string $name, ?string $birthDate = null): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO artists (name, birth_date) VALUES (:name, :birth_date)");
        $stmt->execute([
            ':name' => $name,
            ':birth_date' => !empty($birthDate) ? $birthDate : null
        ]);
        return (int)$pdo->lastInsertId();
    }
}
