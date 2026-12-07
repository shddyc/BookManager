<?php
declare(strict_types=1);

final class Database
{
    private ?PDO $connection = null;

    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $localConfigPath = __DIR__ . '/database.local.php';
        $localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
        if (!is_array($localConfig)) {
            throw new RuntimeException('La configuración local de la base de datos debe devolver un arreglo.');
        }

        $host = getenv('DB_HOST') ?: ($localConfig['host'] ?? 'sql213.infinityfree.com');
        $database = getenv('DB_NAME') ?: ($localConfig['database'] ?? 'dblibreria');
        $username = getenv('DB_USER') ?: ($localConfig['username'] ?? 'if0_43631765');
        $password = getenv('DB_PASS') ?: ($localConfig['password'] ?? '600816Sa');
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$database};charset={$charset}";
        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return $this->connection;
    }
}
