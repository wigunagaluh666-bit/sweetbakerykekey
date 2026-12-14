<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) {
    header('Location: ' . url());
    exit;
}
$errors = [];
$nama = $username = $alamat = $noHp = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $alamat = trim((string) ($_POST['alamat'] ?? ''));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($nama === '' || mb_strlen($nama) > 120) $errors[] = 'Nama lengkap wajib diisi (maksimal 120 karakter).';
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/', $username)) $errors[] = 'Username harus 3–40 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    if (mb_strlen($alamat) < 8 || mb_strlen($alamat) > 255) $errors[] = 'Alamat wajib diisi (8–255 karakter).';
    if ($noHp === '' || mb_strlen($noHp) > 30) $errors[] = 'Nomor HP wajib diisi.';
    if (strlen($password) < 8) $errors[] = 'Kata sandi minimal 8 karakter.';
    if (!$errors) {
        $check = $db->prepare('SELECT id_user FROM users WHERE username = ?');
        $check->bind_param('s', $username);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';
            $insert = $db->prepare('INSERT INTO users (nama_lengkap, username, password, role, alamat, no_hp) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->bind_param('ssssss', $nama, $username, $hash, $role, $alamat, $noHp);
            $insert->execute();
            flash('success', 'Akun berhasil dibuat. Silakan masuk untuk mulai berbelanja.');
            header('Location: ' . url('login.php'));
            exit;
        }
    }
}
$pageTitle = 'Daftar akun — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section wrap"><div class="auth-aside"><span class="eyebrow eyebrow-light">SELAMAT DATANG DI SWEETY</span><h1>Belanja manis,<br><em>lebih mudah.</em></h1><p>Buat akun untuk menikmati pengalaman belanja yang lebih personal dan melacak pesananmu.</p><div class="auth-aside-mark">♡</div></div><div class="auth-card"><span class="eyebrow">AKUN BARU</span><h2>Buat akun pembeli</h2><p>Isi data diri kamu untuk mulai menikmati bakery favorit.</p>
<?php if ($errors): ?><div class="form-errors"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Nama lengkap<input name="nama_lengkap" value="<?= e($nama) ?>" required maxlength="120" autocomplete="name"></label><label>Username<input name="username" value="<?= e($username) ?>" required minlength="3" maxlength="40" autocomplete="username"></label><label>Alamat lengkap<textarea name="alamat" required minlength="8" maxlength="255" rows="3"><?= e($alamat) ?></textarea></label><label>Nomor HP<input name="no_hp" value="<?= e($noHp) ?>" required maxlength="30" autocomplete="tel"></label><label>Kata sandi<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><button class="button button-brown button-full" type="submit">Buat akun</button></form><p class="auth-switch">Sudah punya akun? <a href="<?= e(url('login.php')) ?>">Masuk di sini</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
