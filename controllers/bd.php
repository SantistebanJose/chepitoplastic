<?php
declare(strict_types=1);

date_default_timezone_set('America/Lima');

function conectar_oll_BD(): PDO
{
    $hostSolicitado = strtolower((string)($_SERVER['SERVER_NAME'] ?? ''));
    $ipSolicitante = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $esLocal = in_array($hostSolicitado, ['localhost', '127.0.0.1'], true)
        && in_array($ipSolicitante, ['127.0.0.1', '::1'], true);
    $configLocal = $esLocal && is_file(__DIR__ . '/bd.local.php')
        ? require __DIR__ . '/bd.local.php'
        : [];
    if (!is_array($configLocal)) $configLocal = [];

    $host = getenv('PUB_DB_HOST') ?: ($configLocal['host'] ?? 'bi.back-mrsoft.com');
    $user = getenv('PUB_DB_USER') ?: ($configLocal['user'] ?? 'usrwebapp');
    $password = getenv('PUB_DB_PASS') ?: ($configLocal['password'] ?? '');
    $port = getenv('PUB_DB_PORT') ?: ($configLocal['port'] ?? '5432');
    $nombreBD = getenv('PUB_DB_NAME') ?: ($configLocal['name'] ?? 'bd_restaurante');

    try {
        $dsn = "pgsql:host=$host;port=$port;dbname=$nombreBD";
        $conexion = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $conexion->exec("SET TIME ZONE 'America/Lima'");
        return $conexion;
    } catch (PDOException $e) {
        error_log('Error de conexión PostgreSQL del catálogo público: ' . $e->getMessage());
        throw new RuntimeException('No se pudo conectar a la base de datos.', 0, $e);
    }
}
