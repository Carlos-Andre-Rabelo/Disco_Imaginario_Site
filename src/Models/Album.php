<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Album
{
    public static function all(array $filters = []): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT DISTINCT 
                a.id, 
                a.title, 
                a.release_date, 
                a.track_count, 
                a.duration, 
                a.cover_image, 
                a.label_id,
                l.name AS label_name
            FROM albums a
            LEFT JOIN labels l ON a.label_id = l.id
            LEFT JOIN album_artists aa ON a.id = aa.album_id
            LEFT JOIN artists art ON aa.artist_id = art.id
            LEFT JOIN album_genres ag ON a.id = ag.album_id
            LEFT JOIN genres g ON ag.genre_id = g.id
            WHERE 1=1
        ";

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (a.title LIKE :search OR art.name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['genre_id'])) {
            $sql .= " AND ag.genre_id = :genre_id";
            $params[':genre_id'] = (int)$filters['genre_id'];
        }

        if (!empty($filters['artist_id'])) {
            $sql .= " AND aa.artist_id = :artist_id";
            $params[':artist_id'] = (int)$filters['artist_id'];
        }

        $sql .= " ORDER BY a.id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $albums = $stmt->fetchAll();

        // Anexa artistas, gêneros e formatos a cada álbum
        foreach ($albums as &$album) {
            $album['artists'] = self::getArtists((int)$album['id']);
            $album['genres'] = self::getGenres((int)$album['id']);
            $album['formats'] = self::getFormats((int)$album['id']);
            
            // Preço mínimo para exibição rápida nos cards
            $minPrice = null;
            foreach ($album['formats'] as $f) {
                if ($minPrice === null || $f['price'] < $minPrice) {
                    $minPrice = $f['price'];
                }
            }
            $album['min_price'] = $minPrice ?? 0.00;
        }

        return $albums;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT a.*, l.name AS label_name, l.email AS label_email
            FROM albums a
            LEFT JOIN labels l ON a.label_id = l.id
            WHERE a.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $album = $stmt->fetch();

        if (!$album) {
            return null;
        }

        $album['artists'] = self::getArtists($id);
        $album['genres'] = self::getGenres($id);
        $album['formats'] = self::getFormats($id);

        return $album;
    }

    public static function getArtists(int $albumId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT art.*
            FROM artists art
            INNER JOIN album_artists aa ON art.id = aa.artist_id
            WHERE aa.album_id = :album_id
        ");
        $stmt->execute([':album_id' => $albumId]);
        return $stmt->fetchAll() ?: [];
    }

    public static function getGenres(int $albumId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT g.*
            FROM genres g
            INNER JOIN album_genres ag ON g.id = ag.genre_id
            WHERE ag.album_id = :album_id
        ");
        $stmt->execute([':album_id' => $albumId]);
        return $stmt->fetchAll() ?: [];
    }

    public static function getFormats(int $albumId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT f.*, s.name AS supplier_name
            FROM album_formats f
            LEFT JOIN suppliers s ON f.supplier_cnpj = s.cnpj
            WHERE f.album_id = :album_id
            ORDER BY f.price ASC
        ");
        $stmt->execute([':album_id' => $albumId]);
        return $stmt->fetchAll() ?: [];
    }

    public static function getFormat(int $albumId, string $type): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM album_formats
            WHERE album_id = :album_id AND type = :type
            LIMIT 1
        ");
        $stmt->execute([':album_id' => $albumId, ':type' => $type]);
        $format = $stmt->fetch();
        return $format ?: null;
    }

    public static function create(array $data, array $artistIds, array $genreIds, array $formats): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO albums (title, release_date, track_count, duration, cover_image, label_id)
                VALUES (:title, :release_date, :track_count, :duration, :cover_image, :label_id)
            ");

            $stmt->execute([
                ':title' => $data['title'],
                ':release_date' => !empty($data['release_date']) ? $data['release_date'] : null,
                ':track_count' => (int)($data['track_count'] ?? 0),
                ':duration' => !empty($data['duration']) ? $data['duration'] : null,
                ':cover_image' => !empty($data['cover_image']) ? $data['cover_image'] : null,
                ':label_id' => !empty($data['label_id']) ? (int)$data['label_id'] : null,
            ]);

            $albumId = (int)$pdo->lastInsertId();

            // Relacionamentos com Artistas
            $artistStmt = $pdo->prepare("INSERT INTO album_artists (album_id, artist_id) VALUES (:album_id, :artist_id)");
            foreach ($artistIds as $artId) {
                if (!empty($artId)) {
                    $artistStmt->execute([':album_id' => $albumId, ':artist_id' => (int)$artId]);
                }
            }

            // Relacionamentos com Gêneros
            $genreStmt = $pdo->prepare("INSERT INTO album_genres (album_id, genre_id) VALUES (:album_id, :genre_id)");
            foreach ($genreIds as $genId) {
                if (!empty($genId)) {
                    $genreStmt->execute([':album_id' => $albumId, ':genre_id' => (int)$genId]);
                }
            }

            // Formatos
            $formatStmt = $pdo->prepare("
                INSERT INTO album_formats (album_id, type, price, stock_quantity, supplier_cnpj)
                VALUES (:album_id, :type, :price, :stock_quantity, :supplier_cnpj)
            ");

            foreach ($formats as $fmt) {
                if (!empty($fmt['type'])) {
                    $formatStmt->execute([
                        ':album_id' => $albumId,
                        ':type' => $fmt['type'],
                        ':price' => (float)($fmt['price'] ?? 0.0),
                        ':stock_quantity' => (int)($fmt['stock_quantity'] ?? 0),
                        ':supplier_cnpj' => !empty($fmt['supplier_cnpj']) ? $fmt['supplier_cnpj'] : null
                    ]);
                }
            }

            $pdo->commit();
            return $albumId;

        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function update(int $id, array $data, array $artistIds, array $genreIds, array $formats): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $sql = "UPDATE albums SET title = :title, release_date = :release_date, track_count = :track_count, duration = :duration, label_id = :label_id";
            $params = [
                ':id' => $id,
                ':title' => $data['title'],
                ':release_date' => !empty($data['release_date']) ? $data['release_date'] : null,
                ':track_count' => (int)($data['track_count'] ?? 0),
                ':duration' => !empty($data['duration']) ? $data['duration'] : null,
                ':label_id' => !empty($data['label_id']) ? (int)$data['label_id'] : null,
            ];

            if (isset($data['cover_image'])) {
                $sql .= ", cover_image = :cover_image";
                $params[':cover_image'] = $data['cover_image'];
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Atualiza artistas (remove antigos e insere novos)
            $pdo->prepare("DELETE FROM album_artists WHERE album_id = :album_id")->execute([':album_id' => $id]);
            $artistStmt = $pdo->prepare("INSERT INTO album_artists (album_id, artist_id) VALUES (:album_id, :artist_id)");
            foreach ($artistIds as $artId) {
                if (!empty($artId)) {
                    $artistStmt->execute([':album_id' => $id, ':artist_id' => (int)$artId]);
                }
            }

            // Atualiza gêneros
            $pdo->prepare("DELETE FROM album_genres WHERE album_id = :album_id")->execute([':album_id' => $id]);
            $genreStmt = $pdo->prepare("INSERT INTO album_genres (album_id, genre_id) VALUES (:album_id, :genre_id)");
            foreach ($genreIds as $genId) {
                if (!empty($genId)) {
                    $genreStmt->execute([':album_id' => $id, ':genre_id' => (int)$genId]);
                }
            }

            // Atualiza formatos
            $pdo->prepare("DELETE FROM album_formats WHERE album_id = :album_id")->execute([':album_id' => $id]);
            $formatStmt = $pdo->prepare("
                INSERT INTO album_formats (album_id, type, price, stock_quantity, supplier_cnpj)
                VALUES (:album_id, :type, :price, :stock_quantity, :supplier_cnpj)
            ");

            foreach ($formats as $fmt) {
                if (!empty($fmt['type'])) {
                    $formatStmt->execute([
                        ':album_id' => $id,
                        ':type' => $fmt['type'],
                        ':price' => (float)($fmt['price'] ?? 0.0),
                        ':stock_quantity' => (int)($fmt['stock_quantity'] ?? 0),
                        ':supplier_cnpj' => !empty($fmt['supplier_cnpj']) ? $fmt['supplier_cnpj'] : null
                    ]);
                }
            }

            $pdo->commit();
            return true;

        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM albums WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function decrementStock(int $albumId, string $formatType, int $quantity): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE album_formats
            SET stock_quantity = GREATEST(0, stock_quantity - :quantity)
            WHERE album_id = :album_id AND type = :type
        ");
        return $stmt->execute([
            ':quantity' => $quantity,
            ':album_id' => $albumId,
            ':type' => $formatType
        ]);
    }
}
