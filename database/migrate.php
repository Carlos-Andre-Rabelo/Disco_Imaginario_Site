<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Core/Env.php';
\App\Core\Env::load(__DIR__ . '/../.env');

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'ekhos';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';

echo "=== Executando Migração do Banco de Dados ēkhos ===\n";
echo "Conectando ao MySQL em {$host}:{$port}...\n";

try {
    // Conecta primeiro sem selecionar banco para poder criá-lo se não existir
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $pdo->exec("USE `{$database}`;");
    echo "Banco de dados '{$database}' selecionado com sucesso.\n";

    $sqlFile = __DIR__ . '/schema.sql';
    if (!file_exists($sqlFile)) {
        throw new RuntimeException("Arquivo schema.sql não encontrado!");
    }

    $sql = file_get_contents($sqlFile);
    $pdo->exec($sql);
    echo "Schema SQL executado com sucesso! Todas as tabelas foram criadas.\n";

} catch (PDOException $e) {
    echo "Erro na migração: " . $e->getMessage() . "\n";
    exit(1);
}
