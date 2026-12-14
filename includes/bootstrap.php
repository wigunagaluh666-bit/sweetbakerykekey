<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$scriptDir = rtrim($scriptDir, '/.');
if (str_ends_with($scriptDir, '/admin')) {
    $scriptDir = substr($scriptDir, 0, -6);
}
define('BASE_URL', $scriptDir === '' ? '' : $scriptDir);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
