<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
if (is_admin()) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    flash('error', 'Keranjang masih kosong.');
    header('Location: ' . url('cart.php'));
    exit;
}
$errors = [];
$address = trim((string) ($_SESSION['user']['alamat'] ?? ''));
$phone = trim((string) ($_SESSION['user']['no_hp'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $address = trim((string) ($_POST['alamat_kirim'] ?? ''));
    $phone = trim((string) ($_POST['no_hp'] ?? ''));
    if (mb_strlen($address) < 8 || mb_strlen($address) > 255) $errors[] = 'Alamat pengiriman harus 8–255 karakter.';
    if ($phone === '' || mb_strlen($phone) > 30) $errors[] = 'Nomor HP yang dapat dihubungi wajib diisi.';
    if (!$errors) {
        $db->begin_transaction();
        try {
            $items = [];
            $total = 0;
            $lock = $db->prepare('SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? FOR UPDATE');
            foreach ($cart as $productId => $qty) {
                $productId = (int) $productId;
                $qty = (int) $qty;
                if ($productId < 1 || $qty < 1) {
                    throw new RuntimeException('Ada item keranjang yang tidak valid.');
                }
                $lock->bind_param('i', $productId);
                $lock->execute();
                $product = $lock->get_result()->fetch_assoc();
                if (!$product || $qty > (int) $product['stok']) {
                    throw new RuntimeException('Stok ' . ($product['nama_produk'] ?? 'produk') . ' tidak mencukupi. Silakan periksa keranjang.');
                }
                $product['qty'] = $qty;
                $product['subtotal'] = $qty * (float) $product['harga'];
                $items[] = $product;
                $total += $product['subtotal'];
            }
            if (!$items) {
                throw new RuntimeException('Keranjang tidak memiliki produk yang dapat dipesan.');
            }
            $userId = current_user_id();
            $status = 'Menunggu Konfirmasi';
            $insertOrder = $db->prepare('INSERT INTO transaksi (id_user, total_bayar, alamat_kirim, no_hp_kirim, status) VALUES (?, ?, ?, ?, ?)');
            $insertOrder->bind_param('idsss', $userId, $total, $address, $phone, $status);
            $insertOrder->execute();
            $orderId = $db->insert_id;
            $insertDetail = $db->prepare('INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) VALUES (?, ?, ?, ?)');
            $updateStock = $db->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?');
            foreach ($items as $item) {
                $productId = (int) $item['id_produk'];
                $qty = (int) $item['qty'];
                $subtotal = (float) $item['subtotal'];
                $insertDetail->bind_param('iiid', $orderId, $productId, $qty, $subtotal);
                $insertDetail->execute();
                $updateStock->bind_param('iii', $qty, $productId, $qty);
                $updateStock->execute();
                if ($updateStock->affected_rows !== 1) {
                    throw new RuntimeException('Stok berubah saat checkout. Silakan coba kembali.');
                }
            }
            $db->commit();
            unset($_SESSION['cart']);
            $_SESSION['user']['alamat'] = $address;
            $_SESSION['user']['no_hp'] = $phone;
            flash('success', 'Pesanan #' . $orderId . ' berhasil dibuat. Terima kasih sudah berbelanja!');
            header('Location: ' . url('orders.php'));
            exit;
        } catch (mysqli_sql_exception | RuntimeException $exception) {
            $db->rollback();
            $errors[] = $exception instanceof RuntimeException ? $exception->getMessage() : 'Pesanan gagal disimpan karena terjadi kendala database. Silakan coba kembali.';
        }
    }
}
$pageTitle = 'Checkout — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading wrap"><span class="eyebrow">SATU LANGKAH LAGI</span><h1>Konfirmasi <em>pesanan</em></h1><p>Pastikan alamat dan nomor kontakmu sudah benar.</p></section>
<section class="checkout-layout wrap"><div class="checkout-form-card"><h2>Alamat pengiriman</h2><?php if ($errors): ?><div class="form-errors"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Alamat lengkap<textarea name="alamat_kirim" required minlength="8" maxlength="255" rows="4"><?= e($address) ?></textarea></label><label>Nomor HP penerima<input name="no_hp" value="<?= e($phone) ?>" required maxlength="30" autocomplete="tel"></label><p class="checkout-note">Pembayaran dan biaya pengiriman akan dikonfirmasi oleh admin setelah pesanan diterima.</p><button class="button button-brown button-full" type="submit">Buat pesanan <span>→</span></button></form></div><aside class="order-summary"><h2>Pesanan kamu</h2><?php $total=0; foreach ($cart as $id=>$qty): $stmt=$db->prepare('SELECT nama_produk, harga FROM produk WHERE id_produk = ?'); $id=(int)$id; $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc(); if (!$row) continue; $sub=$row['harga']*(int)$qty; $total+=$sub; ?><div class="summary-line"><span><?= e($row['nama_produk']) ?> × <?= (int)$qty ?></span><strong><?= e(rupiah($sub)) ?></strong></div><?php endforeach; ?><div class="summary-total"><span>Total</span><strong><?= e(rupiah($total)) ?></strong></div></aside></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
