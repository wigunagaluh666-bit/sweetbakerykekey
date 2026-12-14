<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Silakan gunakan tombol Keluar untuk mengakhiri sesi.');
}

verify_csrf();
logout_user();
header('Location: ' . url());
exit;
