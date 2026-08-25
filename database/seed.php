<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Core/Env.php';
\App\Core\Env::load(__DIR__ . '/../.env');

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'ekhos';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';

echo "=== Populando Banco de Dados com Dados Iniciais (Seeds) ===\n";

function parseMongoDate(mixed $dateVal): ?string {
    if (empty($dateVal)) return null;
    if (is_string($dateVal)) {
        return substr($dateVal, 0, 10);
    }
    if (is_array($dateVal)) {
        if (!empty($dateVal['$date'])) {
            if (is_string($dateVal['$date'])) {
                return substr($dateVal['$date'], 0, 10);
            }
            if (is_array($dateVal['$date']) && !empty($dateVal['$date']['$numberLong'])) {
                $ms = (int)$dateVal['$date']['$numberLong'];
                return date('Y-m-d', (int)($ms / 1000));
            }
        }
        if (!empty($dateVal['$numberLong'])) {
            $ms = (int)$dateVal['$numberLong'];
            return date('Y-m-d', (int)($ms / 1000));
        }
    }
    return null;
}

try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE order_items;");
    $pdo->exec("TRUNCATE TABLE orders;");
    $pdo->exec("TRUNCATE TABLE cart_items;");
    $pdo->exec("TRUNCATE TABLE album_formats;");
    $pdo->exec("TRUNCATE TABLE album_genres;");
    $pdo->exec("TRUNCATE TABLE album_artists;");
    $pdo->exec("TRUNCATE TABLE albums;");
    $pdo->exec("TRUNCATE TABLE suppliers;");
    $pdo->exec("TRUNCATE TABLE genres;");
    $pdo->exec("TRUNCATE TABLE artists;");
    $pdo->exec("TRUNCATE TABLE labels;");
    $pdo->exec("TRUNCATE TABLE user_phones;");
    $pdo->exec("TRUNCATE TABLE users;");

    $seedsDir = __DIR__ . '/seeds';

    // 1. Gravadoras
    if (file_exists("{$seedsDir}/gravadora.json")) {
        $labels = json_decode(file_get_contents("{$seedsDir}/gravadora.json"), true) ?: [];
        $stmt = $pdo->prepare("INSERT INTO labels (id, name, email) VALUES (:id, :name, :email)");
        foreach ($labels as $label) {
            $stmt->execute([
                ':id' => $label['_id'],
                ':name' => $label['nome_gravadora'],
                ':email' => $label['email_gravadora'] ?? null
            ]);
        }
        echo "✓ " . count($labels) . " gravadoras importadas.\n";
    }

    // 2. Artistas
    if (file_exists("{$seedsDir}/artista.json")) {
        $artists = json_decode(file_get_contents("{$seedsDir}/artista.json"), true) ?: [];
        $stmt = $pdo->prepare("INSERT INTO artists (id, name, birth_date) VALUES (:id, :name, :birth_date)");
        foreach ($artists as $artist) {
            $birthDate = parseMongoDate($artist['data_nascimento'] ?? null);
            $stmt->execute([
                ':id' => $artist['_id'],
                ':name' => $artist['nome_artista'],
                ':birth_date' => $birthDate
            ]);
        }
        echo "✓ " . count($artists) . " artistas importados.\n";
    }

    // 3. Gêneros Musicais
    if (file_exists("{$seedsDir}/generos_musicais.json")) {
        $genres = json_decode(file_get_contents("{$seedsDir}/generos_musicais.json"), true) ?: [];
        $stmt = $pdo->prepare("INSERT INTO genres (id, name) VALUES (:id, :name)");
        foreach ($genres as $genre) {
            $stmt->execute([
                ':id' => $genre['_id'],
                ':name' => $genre['nome_genero_musical']
            ]);
        }
        echo "✓ " . count($genres) . " gêneros musicais importados.\n";
    }

    // 4. Fornecedores
    if (file_exists("{$seedsDir}/fornecedores.json")) {
        $suppliers = json_decode(file_get_contents("{$seedsDir}/fornecedores.json"), true) ?: [];
        $stmt = $pdo->prepare("INSERT INTO suppliers (cnpj, name, email, phone) VALUES (:cnpj, :name, :email, :phone)");
        foreach ($suppliers as $sup) {
            $cnpj = is_array($sup['_id']) ? ($sup['_id']['$numberLong'] ?? (string)$sup['_id']) : (string)$sup['_id'];
            $phone = null;
            if (!empty($sup['telefones'][0])) {
                $phone = is_array($sup['telefones'][0]) ? ($sup['telefones'][0]['$numberLong'] ?? (string)$sup['telefones'][0]) : (string)$sup['telefones'][0];
            }
            $stmt->execute([
                ':cnpj' => $cnpj,
                ':name' => $sup['nome_fornecedor'],
                ':email' => $sup['email_fornecedor'] ?? null,
                ':phone' => $phone
            ]);
        }
        echo "✓ " . count($suppliers) . " fornecedores importados.\n";
    }

    // 5. Álbuns, Formatos e Relações N:N (Importados ANTES dos pedidos)
    if (file_exists("{$seedsDir}/albuns.json")) {
        $albuns = json_decode(file_get_contents("{$seedsDir}/albuns.json"), true) ?: [];
        $albumStmt = $pdo->prepare("INSERT INTO albums (id, title, release_date, track_count, duration, cover_image, label_id) VALUES (:id, :title, :release_date, :track_count, :duration, :cover_image, :label_id)");
        $albumArtistStmt = $pdo->prepare("INSERT IGNORE INTO album_artists (album_id, artist_id) VALUES (:album_id, :artist_id)");
        $albumGenreStmt = $pdo->prepare("INSERT IGNORE INTO album_genres (album_id, genre_id) VALUES (:album_id, :genre_id)");
        $albumFormatStmt = $pdo->prepare("INSERT INTO album_formats (album_id, type, price, stock_quantity, supplier_cnpj) VALUES (:album_id, :type, :price, :stock_quantity, :supplier_cnpj)");

        foreach ($albuns as $album) {
            $albumId = (int)$album['_id'];
            $releaseDate = parseMongoDate($album['data_lancamento'] ?? null);

            $coverImage = null;
            if (!empty($album['imagens_capas'][0])) {
                $coverImage = str_replace('imagens/', 'uploads/', (string)$album['imagens_capas'][0]);
            }

            $albumStmt->execute([
                ':id' => $albumId,
                ':title' => $album['titulo_album'],
                ':release_date' => $releaseDate,
                ':track_count' => (int)($album['numero_faixas'] ?? 0),
                ':duration' => $album['duracao'] ?? null,
                ':cover_image' => $coverImage,
                ':label_id' => !empty($album['gravadora_id']) ? (int)$album['gravadora_id'] : null
            ]);

            // Artistas N:N
            if (!empty($album['artistas_ids']) && is_array($album['artistas_ids'])) {
                foreach ($album['artistas_ids'] as $artId) {
                    $albumArtistStmt->execute([':album_id' => $albumId, ':artist_id' => (int)$artId]);
                }
            }

            // Gêneros N:N
            if (!empty($album['generos_ids']) && is_array($album['generos_ids'])) {
                foreach ($album['generos_ids'] as $genId) {
                    $albumGenreStmt->execute([':album_id' => $albumId, ':genre_id' => (int)$genId]);
                }
            }

            // Formatos (CD, Vinil 7", 10", 12")
            if (!empty($album['formatos']) && is_array($album['formatos'])) {
                foreach ($album['formatos'] as $formato) {
                    $supplierCnpj = null;
                    if (!empty($formato['fornecedores_cnpjs'][0])) {
                        $sup = $formato['fornecedores_cnpjs'][0];
                        $supplierCnpj = is_array($sup) ? ($sup['$numberLong'] ?? (string)$sup) : (string)$sup;
                    }

                    $albumFormatStmt->execute([
                        ':album_id' => $albumId,
                        ':type' => $formato['tipo'],
                        ':price' => (float)$formato['preco'],
                        ':stock_quantity' => (int)$formato['quantidade_estoque'],
                        ':supplier_cnpj' => $supplierCnpj
                    ]);
                }
            }
        }
        echo "✓ " . count($albuns) . " álbuns com formatos, artistas e gêneros importados com sucesso.\n";
    }

    // 6. Clientes, Telefones e Histórico de Pedidos
    $defaultPasswordHash = password_hash('senha123', PASSWORD_BCRYPT);
    $userStmt = $pdo->prepare("INSERT INTO users (id, name, email, password, role, street, number, neighborhood) VALUES (:id, :name, :email, :password, :role, :street, :number, :neighborhood)");
    $phoneStmt = $pdo->prepare("INSERT INTO user_phones (user_id, phone) VALUES (:user_id, :phone)");
    $orderStmt = $pdo->prepare("INSERT INTO orders (id, user_id, total_amount, status, created_at, shipping_street, shipping_number, shipping_neighborhood) VALUES (:id, :user_id, :total_amount, :status, :created_at, :street, :number, :neighborhood)");
    $orderItemStmt = $pdo->prepare("INSERT INTO order_items (order_id, album_id, album_title, format_type, unit_price, quantity) VALUES (:order_id, :album_id, :album_title, :format_type, :unit_price, :quantity)");

    $orderCounter = 1;

    if (file_exists("{$seedsDir}/clientes.json")) {
        $clients = json_decode(file_get_contents("{$seedsDir}/clientes.json"), true) ?: [];
        foreach ($clients as $client) {
            $userId = is_array($client['_id']) ? (int)($client['_id']['$numberLong'] ?? 0) : (int)$client['_id'];
            $name = $client['nome_cliente'] ?? 'Cliente';
            $email = $client['email_cliente'] ?? "cliente_{$userId}@ekhos.com";
            
            // Tratamento de senha
            $rawPass = $client['senha_cliente'] ?? $client['senha'] ?? '';
            $pass = (str_starts_with($rawPass, '$2y$')) ? $rawPass : $defaultPasswordHash;

            $role = (!empty($client['adm']) && $client['adm'] === true) ? 'admin' : 'client';
            if (isset($client['role']) && $client['role'] === 'client') {
                $role = 'client';
            }

            $street = $client['endereco']['logradouro'] ?? null;
            $number = isset($client['endereco']['numero']) ? (string)$client['endereco']['numero'] : null;
            $neighborhood = $client['endereco']['nome_bairro'] ?? null;

            $userStmt->execute([
                ':id' => $userId,
                ':name' => $name,
                ':email' => $email,
                ':password' => $pass,
                ':role' => $role,
                ':street' => $street,
                ':number' => $number,
                ':neighborhood' => $neighborhood
            ]);

            // Telefones
            if (!empty($client['telefones']) && is_array($client['telefones'])) {
                foreach ($client['telefones'] as $tel) {
                    $p = is_array($tel) ? ($tel['$numberLong'] ?? (string)$tel) : (string)$tel;
                    if (!empty($p)) {
                        $phoneStmt->execute([':user_id' => $userId, ':phone' => $p]);
                    }
                }
            }

            // Compras / Pedidos
            if (!empty($client['compras']) && is_array($client['compras'])) {
                foreach ($client['compras'] as $compra) {
                    $orderId = $orderCounter++;
                    $total = (float)($compra['valor_total'] ?? 0.0);
                    $status = $compra['status'] ?? 'processando';
                    $createdAt = date('Y-m-d H:i:s');
                    $parsedDate = parseMongoDate($compra['data_compra'] ?? null);
                    if ($parsedDate) {
                        $createdAt = $parsedDate . ' 12:00:00';
                    }

                    $orderStmt->execute([
                        ':id' => $orderId,
                        ':user_id' => $userId,
                        ':total_amount' => $total,
                        ':status' => $status,
                        ':created_at' => $createdAt,
                        ':street' => $street,
                        ':number' => $number,
                        ':neighborhood' => $neighborhood
                    ]);

                    if (!empty($compra['itens_comprados']) && is_array($compra['itens_comprados'])) {
                        foreach ($compra['itens_comprados'] as $item) {
                            $orderItemStmt->execute([
                                ':order_id' => $orderId,
                                ':album_id' => (int)($item['album_id'] ?? 0),
                                ':album_title' => 'Álbum #' . ($item['album_id'] ?? ''),
                                ':format_type' => (string)($item['tipo_formato'] ?? 'cd'),
                                ':unit_price' => (float)($item['preco_unitario'] ?? 59.90),
                                ':quantity' => (int)($item['quantidade'] ?? 1)
                            ]);
                        }
                    }
                }
            }
        }
        echo "✓ " . count($clients) . " usuários e seus pedidos importados.\n";
    }

    // Garante que o administrador padrão (adm@gmail.com) exista
    $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE email = 'adm@gmail.com'");
    $checkAdmin->execute();
    if (!$checkAdmin->fetch()) {
        $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES ('Administrador ēkhos', 'adm@gmail.com', :pass, 'admin')")
            ->execute([':pass' => $defaultPasswordHash]);
        echo "✓ Administrador padrão 'adm@gmail.com' criado (senha: senha123).\n";
    }

    // Atualiza os títulos reais dos álbuns nos itens de pedidos
    $pdo->exec("
        UPDATE order_items oi
        JOIN albums a ON oi.album_id = a.id
        SET oi.album_title = a.title;
    ");

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "=== Carga inicial de dados (Seeds) concluída com sucesso! ===\n";

} catch (PDOException $e) {
    echo "Erro na execução das seeds: " . $e->getMessage() . "\n";
    exit(1);
}
