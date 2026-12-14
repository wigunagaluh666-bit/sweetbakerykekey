<?php
require_once __DIR__ . '/../includes/bootstrap.php';
header('Location: ' . url(is_admin() ? 'admin/dashboard.php' : 'admin/login.php'));
exit;
