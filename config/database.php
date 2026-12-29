<?php
declare(strict_types=1);

$deploymentConfig = [];
$deploymentConfigFile = __DIR__ . '/deployment.local.php';
if (is_file($deploymentConfigFile)) {
    $loadedConfig = require $deploymentConfigFile;
    if (is_array($loadedConfig)) $deploymentConfig = $loadedConfig;
}
$databaseConfig = is_array($deploymentConfig['database'] ?? null) ? $deploymentConfig['database'] : [];

define('DB_HOST', (string)($databaseConfig['host'] ?? getenv('DB_HOST') ?: '127.0.0.1'));
define('DB_PORT', (string)($databaseConfig['port'] ?? getenv('DB_PORT') ?: '3306'));
define('DB_NAME', (string)($databaseConfig['name'] ?? getenv('DB_NAME') ?: 'ambika_industries'));
define('DB_USER', (string)($databaseConfig['user'] ?? getenv('DB_USER') ?: 'root'));
define('DB_PASS', (string)($databaseConfig['password'] ?? getenv('DB_PASS') ?: ''));

function getDatabaseConnection(): ?PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (Throwable $e) {
        return null;
    }
    return $pdo;
}
