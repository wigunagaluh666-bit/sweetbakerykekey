<?php
declare(strict_types=1);

function url(string $path = ''): string
{
    if ($path === '') {
        return BASE_URL === '' ? '/' : BASE_URL . '/';
    }

    return BASE_URL . '/' . ltrim($path, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(int|float|string $amount): string
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function is_logged_in(): bool
{
    $user = $_SESSION['user'] ?? null;
    return is_array($user)
        && (int) ($user['id_user'] ?? 0) > 0
        && is_string($user['nama_lengkap'] ?? null)
        && in_array($user['role'] ?? null, ['admin', 'customer'], true);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function login_user(array $user): void
{
    unset($user['password']);
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    $_SESSION['user'] = $user;
    csrf_token();
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        header('Location: ' . url('login.php'));
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        if (!is_logged_in()) {
            header('Location: ' . url('admin/login.php'));
            exit;
        }
        exit('Akses ditolak. Halaman ini hanya untuk admin.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.');
    }
}

function logout_user(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'Kamu berhasil keluar dari akun.');
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($message) ? $message : null;
}

function product_image(string|null $image): string
{
    if ($image && preg_match('~^https://images\.unsplash\.com/[a-zA-Z0-9?=&,_-]+$~', $image)) {
        return $image;
    }
    if ($image && preg_match('~^bakery-[a-zA-Z0-9._-]+$~', $image)) {
        return url('assets/images/products/' . rawurlencode($image));
    }
    if ($image && preg_match('~^[a-zA-Z0-9._-]+$~', $image)) {
        return url('uploads/' . rawurlencode($image));
    }
    return url('assets/images/product-placeholder.svg');
}

function current_user_id(): int
{
    return (int) ($_SESSION['user']['id_user'] ?? 0);
}
