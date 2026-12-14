<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_admin()) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $stmt = $db->prepare("SELECT id_user, nama_lengkap, username, password, role, alamat, no_hp FROM users WHERE username = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        login_user($user);
        flash('success', 'Berhasil masuk ke dashboard admin.');
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    }
    $error = 'Username atau kata sandi admin tidak sesuai.';
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin masuk — Sweety Bakery</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"></head>
<body class="admin-login-page"><div class="admin-login-card"><a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">S</span><span><strong>Sweety</strong><small>BAKERY ADMIN</small></span></a><span class="eyebrow">AREA TERBATAS</span><h1>Selamat datang,<br><em>Admin.</em></h1><p>Masuk untuk mengelola produk dan pesanan Sweety Bakery.</p><?php if ($error !== ''): ?><div class="form-errors" role="alert"><p><?= e($error) ?></p></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username admin<input name="username" value="<?= e($username) ?>" required maxlength="40" autofocus autocomplete="username" autocapitalize="none" spellcheck="false"></label><label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-brown button-full" type="submit">Masuk ke dashboard <span>→</span></button></form><a class="admin-back-link" href="<?= e(url()) ?>">← Kembali ke toko</a></div></body></html>
