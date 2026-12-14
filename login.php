<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) {
    header('Location: ' . (is_admin() ? url('admin/dashboard.php') : url()));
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
    $stmt = $db->prepare('SELECT id_user, nama_lengkap, username, password, role, alamat, no_hp FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        login_user($user);
        flash('success', 'Senang melihatmu kembali, ' . $user['nama_lengkap'] . '!');
        $destination = $user['role'] === 'admin' ? url('admin/dashboard.php') : url();
        header('Location: ' . $destination);
        exit;
    }
    $error = 'Username atau kata sandi tidak sesuai.';
}
$pageTitle = 'Masuk — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section wrap"><div class="auth-aside"><span class="eyebrow eyebrow-light">SWEET MOMENTS START HERE</span><h1>Satu gigitan,<br><em>banyak bahagia.</em></h1><p>Masuk untuk melihat pesananmu dan menemukan sesuatu yang lezat hari ini.</p><div class="auth-aside-mark">✿</div></div><div class="auth-card"><span class="eyebrow">SWEETY BAKERY</span><h2>Selamat datang kembali</h2><p>Masukkan username dan kata sandi untuk melanjutkan.</p>
<?php if ($error !== ''): ?><div class="form-errors" role="alert"><p><?= e($error) ?></p></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" value="<?= e($username) ?>" required maxlength="40" autocomplete="username" autocapitalize="none" spellcheck="false"></label><label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-brown button-full" type="submit">Masuk ke akun <span>→</span></button></form><p class="auth-switch">Belum punya akun? <a href="<?= e(url('register.php')) ?>">Daftar sebagai pembeli</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
