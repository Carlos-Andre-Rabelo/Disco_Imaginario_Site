<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Cart
{
    public static function getItems(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT 
                ci.id AS cart_item_id,
                ci.user_id,
                ci.album_id,
                ci.format_type,
                ci.quantity,
                a.title AS album_title,
                a.cover_image,
                af.price AS unit_price,
                af.stock_quantity AS available_stock,
                (af.price * ci.quantity) AS subtotal
            FROM cart_items ci
            INNER JOIN albums a ON ci.album_id = a.id
            INNER JOIN album_formats af ON ci.album_id = af.album_id AND ci.format_type = af.type
            WHERE ci.user_id = :user_id
            ORDER BY ci.id DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        $items = $stmt->fetchAll() ?: [];

        // Anexa os nomes dos artistas para cada item
        foreach ($items as &$item) {
            $artists = Album::getArtists((int)$item['album_id']);
            $item['artist_names'] = implode(', ', array_column($artists, 'name'));
        }

        return $items;
    }

    public static function getTotal(int $userId): float
    {
        $items = self::getItems($userId);
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float)$item['subtotal'];
        }
        return $total;
    }

    public static function countItems(int $userId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart_items WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return (int)($stmt->fetchColumn() ?: 0);
    }

    public static function addItem(int $userId, int $albumId, string $formatType, int $quantity = 1): bool
    {
        $pdo = Database::getConnection();

        // Verifica se o formato existe e tem estoque
        $format = Album::getFormat($albumId, $formatType);
        if (!$format) {
            return false;
        }

        // Verifica se o item já está no carrinho
        $stmt = $pdo->prepare("
            SELECT id, quantity FROM cart_items
            WHERE user_id = :user_id AND album_id = :album_id AND format_type = :format_type
            LIMIT 1
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':album_id' => $albumId,
            ':format_type' => $formatType
        ]);
        $existing = $stmt->fetch();

        if ($existing) {
            $newQuantity = $existing['quantity'] + $quantity;
            if ($newQuantity > $format['stock_quantity']) {
                $newQuantity = $format['stock_quantity'];
            }
            $updateStmt = $pdo->prepare("UPDATE cart_items SET quantity = :quantity WHERE id = :id");
            return $updateStmt->execute([':quantity' => $newQuantity, ':id' => $existing['id']]);
        }

        if ($quantity > $format['stock_quantity']) {
            $quantity = $format['stock_quantity'];
        }

        if ($quantity <= 0) {
            return false;
        }

        $insertStmt = $pdo->prepare("
            INSERT INTO cart_items (user_id, album_id, format_type, quantity)
            VALUES (:user_id, :album_id, :format_type, :quantity)
        ");
        return $insertStmt->execute([
            ':user_id' => $userId,
            ':album_id' => $albumId,
            ':format_type' => $formatType,
            ':quantity' => $quantity
        ]);
    }

    public static function updateQuantity(int $userId, int $albumId, string $formatType, int $quantity): bool
    {
        $pdo = Database::getConnection();

        if ($quantity <= 0) {
            return self::removeItem($userId, $albumId, $formatType);
        }

        $format = Album::getFormat($albumId, $formatType);
        if (!$format) {
            return false;
        }

        if ($quantity > $format['stock_quantity']) {
            $quantity = (int)$format['stock_quantity'];
        }

        $stmt = $pdo->prepare("
            UPDATE cart_items
            SET quantity = :quantity
            WHERE user_id = :user_id AND album_id = :album_id AND format_type = :format_type
        ");
        return $stmt->execute([
            ':quantity' => $quantity,
            ':user_id' => $userId,
            ':album_id' => $albumId,
            ':format_type' => $formatType
        ]);
    }

    public static function removeItem(int $userId, int $albumId, string $formatType): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            DELETE FROM cart_items
            WHERE user_id = :user_id AND album_id = :album_id AND format_type = :format_type
        ");
        return $stmt->execute([
            ':user_id' => $userId,
            ':album_id' => $albumId,
            ':format_type' => $formatType
        ]);
    }

    public static function clear(int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = :user_id");
        return $stmt->execute([':user_id' => $userId]);
    }
}
