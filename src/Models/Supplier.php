<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Supplier
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM suppliers ORDER BY name ASC");
        return $stmt->fetchAll() ?: [];
    }

    public static function findByCnpj(string $cnpj): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE cnpj = :cnpj LIMIT 1");
        $stmt->execute([':cnpj' => $cnpj]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function create(string $cnpj, string $name, ?string $email = null, ?string $phone = null): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO suppliers (cnpj, name, email, phone) VALUES (:cnpj, :name, :email, :phone)");
        return $stmt->execute([
            ':cnpj' => $cnpj,
            ':name' => $name,
            ':email' => !empty($email) ? $email : null,
            ':phone' => !empty($phone) ? $phone : null
        ]);
    }
}
