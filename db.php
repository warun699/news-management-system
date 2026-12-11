<?php
declare(strict_types=1);

// Load optional local settings. The defaults are for a stock local XAMPP installation.
function db(): mysqli
{
    static $connection = null;
    if ($connection instanceof mysqli) {
        return $connection;
    }

    $localFile = __DIR__ . '/config/local.php';
    $config = is_file($localFile) ? require $localFile : [];
    $connection = new mysqli(
        $config['host'] ?? '127.0.0.1',
        $config['user'] ?? 'root',
        $config['password'] ?? '',
        $config['database'] ?? 'news_app',
        $config['port'] ?? 3306
    );
    $connection->set_charset('utf8mb4');
    return $connection;
}
