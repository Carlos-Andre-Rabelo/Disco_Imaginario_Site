<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Order
{
    public static function createFromCart(int $userId, string $stripeSessionId = ''): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $user = User::findById($userId);
            if (!$user) {
                throw new \RuntimeException("Usuário não encontrado.");
            }

            $items = Cart::getItems($userId);
            if (empty($items)) {
                throw new \RuntimeException("O carrinho está vazio.");
            }

            $totalAmount = Cart::getTotal($userId);

            // 1. Cria o Pedido
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    user_id, total_amount, status, stripe_session_id, 
                    shipping_street, shipping_number, shipping_neighborhood
                ) VALUES (
                    :user_id, :total_amount, 'processando', :stripe_session_id,
                    :street, :number, :neighborhood
                )
            ");

            $stmt->execute([
                ':user_id' => $userId,
                ':total_amount' => $totalAmount,
                ':stripe_session_id' => !empty($stripeSessionId) ? $stripeSessionId : null,
                ':street' => $user['street'] ?? null,
                ':number' => $user['number'] ?? null,
                ':neighborhood' => $user['neighborhood'] ?? null
            ]);

            $orderId = (int)$pdo->lastInsertId();

            // 2. Insere itens e dá baixa no estoque
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, album_id, album_title, format_type, unit_price, quantity)
                VALUES (:order_id, :album_id, :album_title, :format_type, :unit_price, :quantity)
            ");

            $stockStmt = $pdo->prepare("
                UPDATE album_formats
                SET stock_quantity = GREATEST(0, stock_quantity - :quantity)
                WHERE album_id = :album_id AND type = :type
            ");

            foreach ($items as $item) {
                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':album_id' => $item['album_id'],
                    ':album_title' => $item['album_title'],
                    ':format_type' => $item['format_type'],
                    ':unit_price' => $item['unit_price'],
                    ':quantity' => $item['quantity']
                ]);

                $stockStmt->execute([
                    ':quantity' => $item['quantity'],
                    ':album_id' => $item['album_id'],
                    ':type' => $item['format_type']
                ]);
            }

            // 3. Limpa o carrinho do usuário
            Cart::clear($userId);

            $pdo->commit();
            return $orderId;

        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findById(int $orderId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT o.*, u.name AS client_name, u.email AS client_email
            FROM orders o
            INNER JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $order['items'] = self::getOrderItems($orderId);
        return $order;
    }

    public static function getByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM orders
            WHERE user_id = :user_id
            ORDER BY id DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        $orders = $stmt->fetchAll() ?: [];

        foreach ($orders as &$order) {
            $order['items'] = self::getOrderItems((int)$order['id']);
        }

        return $orders;
    }

    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT o.*, u.name AS client_name, u.email AS client_email
            FROM orders o
            INNER JOIN users u ON o.user_id = u.id
            ORDER BY o.id DESC
        ");
        $orders = $stmt->fetchAll() ?: [];

        foreach ($orders as &$order) {
            $order['items'] = self::getOrderItems((int)$order['id']);
        }

        return $orders;
    }

    public static function getOrderItems(int $orderId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT oi.*, a.cover_image
            FROM order_items oi
            LEFT JOIN albums a ON oi.album_id = a.id
            WHERE oi.order_id = :order_id
        ");
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll() ?: [];
    }

    public static function updateStatus(int $orderId, string $status, ?string $trackingCode = null): bool
    {
        $pdo = Database::getConnection();
        $sql = "UPDATE orders SET status = :status, updated_at = NOW()";
        $params = [
            ':id' => $orderId,
            ':status' => $status
        ];

        if ($trackingCode !== null) {
            $sql .= ", tracking_code = :tracking_code";
            $params[':tracking_code'] = $trackingCode;
        }

        $sql .= " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }
}
