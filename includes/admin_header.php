<?php
$adminTitle = $adminTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($adminTitle) ?> — Sweety Bakery Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
<aside class="admin-sidebar">
    <a class="brand brand-light" href="<?= e(url('admin/dashboard.php')) ?>"><span class="brand-mark">S</span><span><strong>Sweety</strong><small>ADMIN PANEL</small></span></a>
    <div class="sidebar-label">MENU TOKO</div>
    <nav class="admin-nav">
        <a class="<?= str_contains($_SERVER['SCRIPT_NAME'], 'dashboard') ? 'active' : '' ?>" href="<?= e(url('admin/dashboard.php')) ?>"><span>◫</span> Ringkasan</a>
        <a class="<?= str_contains($_SERVER['SCRIPT_NAME'], 'products') ? 'active' : '' ?>" href="<?= e(url('admin/products.php')) ?>"><span>▧</span> Produk</a>
        <a class="<?= str_contains($_SERVER['SCRIPT_NAME'], 'orders') ? 'active' : '' ?>" href="<?= e(url('admin/orders.php')) ?>"><span>▤</span> Pesanan</a>
    </nav>
    <div class="sidebar-bottom"><a href="<?= e(url()) ?>" target="_blank" rel="noopener"><span>↗</span> Lihat toko</a><form class="logout-form" method="post" action="<?= e(url('logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button type="submit"><span>⇥</span> Keluar</button></form></div>
</aside>
<div class="admin-main">
    <header class="admin-topbar"><div><span class="admin-top-eyebrow">SWEETY BAKERY</span><strong><?= e($adminTitle) ?></strong></div><div class="admin-profile"><span class="admin-avatar"><?= e(strtoupper(substr($_SESSION['user']['nama_lengkap'], 0, 1))) ?></span><span><?= e($_SESSION['user']['nama_lengkap']) ?><small>Administrator</small></span><form class="logout-form" method="post" action="<?= e(url('logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="button button-outline button-small" type="submit">Keluar</button></form></div></header>
    <?php if ($flashMessage): ?><div class="flash flash-<?= e($flashMessage['type']) ?> admin-flash" role="status"><?= e($flashMessage['message']) ?></div><?php endif; ?>
    <main class="admin-content">
