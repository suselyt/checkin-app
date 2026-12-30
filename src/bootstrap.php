<?php

declare(strict_types=1);

/*
 * Shared bootstrap: configuration, timezone, session and PDO connection.
 * Include from any page with:
 *
 *   require __DIR__ . '/src/bootstrap.php';
 *
 * Afterwards $config and $pdo are available in the page scope.
 */

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

$configFile = APP_ROOT . '/config/config.php';

if (!is_file($configFile)) {
    http_response_code(500);
    exit('Falta config/config.php. Copia config/config.example.php y ajusta los datos de conexión.');
}

/** @var array<string, mixed> $config */
$config = require $configFile;

/* ---------- Timezone ---------- */

$timezone = (string) ($config['app']['timezone'] ?? 'America/Matamoros');

if (!in_array($timezone, timezone_identifiers_list(), true)) {
    http_response_code(500);
    exit('La zona horaria configurada no es válida.');
}

date_default_timezone_set($timezone);

/* ---------- Application time helpers ---------- */

if (!function_exists('app_now')) {
    /**
     * Current local datetime for application records, in the configured timezone.
     */
    function app_now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('app_today')) {
    /**
     * Current local work date for attendance records.
     */
    function app_today(): string
    {
        return date('Y-m-d');
    }
}

/* ---------- Errors and logging ---------- */

$debug = (bool) ($config['app']['debug'] ?? false);
$logDir = APP_ROOT . '/storage/logs';

if (!is_dir($logDir) && !mkdir($logDir, 0775, true) && !is_dir($logDir)) {
    // Do not expose filesystem details to the user.
    error_log('No se pudo crear el directorio de logs: ' . $logDir);
}

error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

if (is_dir($logDir)) {
    ini_set('error_log', $logDir . '/php-error.log');
}

/* ---------- Session ---------- */

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

    session_name((string) ($config['session']['name'] ?? 'checkin_session'));

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/* ---------- Database ---------- */

$db = $config['db'] ?? [];

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $db['host'] ?? 'localhost',
        (int) ($db['port'] ?? 3306),
        $db['name'] ?? '',
        $db['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO(
        $dsn,
        (string) ($db['user'] ?? ''),
        (string) ($db['password'] ?? ''),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());

    http_response_code(500);
    exit(
        $debug
            ? 'Error de conexión a la base de datos: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8')
            : 'No se pudo conectar a la base de datos. Intenta más tarde.'
    );
}
