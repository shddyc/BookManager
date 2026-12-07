<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';

$database = new Database();
try {
    $db = $database->getConnection();
} catch (PDOException $exception) {
    error_log('BookManager database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    echo '<!doctype html><html lang="es"><meta charset="utf-8"><title>Error de conexión</title>';
    echo '<main style="font:16px system-ui;max-width:640px;margin:10vh auto;padding:24px">';
    echo '<h1>No se pudo conectar con la base de datos</h1>';
    echo '<p>Verifica la configuración DB_HOST, DB_NAME, DB_USER y DB_PASS, y confirma que la base de datos esté disponible.</p>';
    echo '</main></html>';
    exit;
}
