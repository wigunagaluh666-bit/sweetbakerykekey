<?php
declare(strict_types=1);

$httpHost = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost', 2)[0]);
$isLocal = in_array($httpHost, ['localhost', '127.0.0.1', '::1'], true);

if ($isLocal) {
    $dbHost = 'localhost';
    $dbName = 'db_ecommerce_sweetybakery';
    $dbUser = 'root';
    $dbPass = '';
} else {
    $hostingConfigFile = __DIR__ . '/database.hosting.php';
    if (!is_file($hostingConfigFile)) {
        http_response_code(500);
        exit('Konfigurasi database hosting belum dibuat. Buat config/database.hosting.php dengan detail database dari panel hosting.');
    }

    $hostingConfig = require $hostingConfigFile;
    if (
        !is_array($hostingConfig)
        || !isset($hostingConfig['host'], $hostingConfig['name'], $hostingConfig['user'], $hostingConfig['password'])
        || !is_string($hostingConfig['host'])
        || !is_string($hostingConfig['name'])
        || !is_string($hostingConfig['user'])
        || !is_string($hostingConfig['password'])
    ) {
        http_response_code(500);
        exit('Format config/database.hosting.php tidak valid.');
    }

    $dbHost = $hostingConfig['host'];
    $dbName = $hostingConfig['name'];
    $dbUser = $hostingConfig['user'];
    $dbPass = $hostingConfig['password'];
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi database untuk lingkungan ini.');
}
