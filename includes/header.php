<?php
$pageTitle = $pageTitle ?? 'Sweety Bakery — Roti hangat, hati senang';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f2e8">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<div class="topbar">Freshly baked with love <span>•</span> Pesan sebelum pukul 10.00 untuk pengiriman hari ini</div>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="<?= e(url()) ?>" aria-label="Sweety Bakery beranda">
            <span class="brand-mark">S</span>
            <span><strong>Sweety</strong><small>BAKERY & PATISSERIE</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Buka navigasi">☰</button>
        <nav class="main-nav">
            <a href="<?= e(url()) ?>">Beranda</a>
            <a href="<?= e(url('index.php#koleksi')) ?>">Koleksi</a>
            <?php if (is_logged_in() && !is_admin()): ?>
                <a href="<?= e(url('orders.php')) ?>">Pesanan saya</a>
            <?php endif; ?>
            <?php if (is_admin()): ?>
                <a href="<?= e(url('admin/dashboard.php')) ?>">Dashboard</a>
            <?php endif; ?>
        </nav>
        <div class="nav-actions">
            <a class="icon-link cart-link" href="<?= e(url('cart.php')) ?>" aria-label="Keranjang">♧<span class="cart-count"><?= count($_SESSION['cart'] ?? []) ?></span></a>
            <?php if (is_logged_in()): ?>
                <span class="nav-user">Hai, <?= e(explode(' ', $_SESSION['user']['nama_lengkap'])[0]) ?></span>
                <form class="logout-form" method="post" action="<?= e(url('logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="button button-outline button-small" type="submit">Keluar</button></form>
            <?php else: ?>
                <a class="button button-outline button-small" href="<?= e(url('login.php')) ?>">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php if ($flashMessage): ?>
    <div class="flash flash-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></div>
<?php endif; ?>
<main>
