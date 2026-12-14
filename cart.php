<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
        flash('success', 'Produk dihapus dari keranjang.');
    } elseif ($action === 'update' && $id) {
        $qty = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT);
        $stmt = $db->prepare('SELECT stok FROM produk WHERE id_produk = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if (!$product || !$qty || $qty < 1 || $qty > (int) $product['stok']) {
            flash('error', 'Jumlah tidak valid atau stok tidak mencukupi.');
        } else {
            $_SESSION['cart'][$id] = $qty;
            flash('success', 'Jumlah produk berhasil diperbarui.');
        }
    } elseif ($action === 'add' && $id) {
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $stmt = $db->prepare('SELECT stok FROM produk WHERE id_produk = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if (!$product || (int) $product['stok'] < 1) {
            flash('error', 'Maaf, produk sedang tidak tersedia.');
        } elseif ($qty + (int) ($_SESSION['cart'][$id] ?? 0) > (int) $product['stok']) {
            flash('error', 'Jumlah melebihi stok yang tersedia.');
        } else {
            $_SESSION['cart'][$id] = $qty + (int) ($_SESSION['cart'][$id] ?? 0);
            flash('success', 'Produk berhasil ditambahkan ke keranjang.');
        }
    } else {
        flash('error', 'Permintaan keranjang tidak valid.');
    }
    header('Location: ' . url('cart.php'));
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if ($cart) {
    $ids = array_values(array_filter(array_map('intval', array_keys($cart))));
    if ($ids) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare("SELECT id_produk, nama_produk, kategori, harga, stok, gambar FROM produk WHERE id_produk IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
        $stmt->execute();
        foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $product) {
            $qty = min((int) $cart[$product['id_produk']], (int) $product['stok']);
            if ($qty < 1) {
                unset($_SESSION['cart'][$product['id_produk']]);
                continue;
            }
            $product['qty'] = $qty;
            $product['subtotal'] = $qty * (float) $product['harga'];
            $items[] = $product;
            $total += $product['subtotal'];
        }
    }
}
$pageTitle = 'Keranjang belanja — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading wrap"><span class="eyebrow">PILIHAN MANISMU</span><h1>Keranjang <em>belanja</em></h1><p>Periksa kembali pesanan sebelum melanjutkan ke pembayaran.</p></section>
<section class="cart-layout wrap">
    <?php if (!$items): ?><div class="empty-state cart-empty"><span>♡</span><h2>Keranjangmu masih kosong</h2><p>Yuk, temukan roti favorit yang bikin harimu lebih manis.</p><a class="button button-brown" href="<?= e(url('index.php#koleksi')) ?>">Mulai belanja <span>→</span></a></div>
    <?php else: ?>
    <div class="cart-items"><div class="cart-table-head"><span>Produk</span><span>Harga</span><span>Jumlah</span><span>Subtotal</span></div>
        <?php foreach ($items as $item): ?><div class="cart-row"><div class="cart-product"><img src="<?= e(product_image($item['gambar'])) ?>" alt=""><div><a href="<?= e(url('product.php?id=' . $item['id_produk'])) ?>"><?= e($item['nama_produk']) ?></a><small><?= e($item['kategori']) ?></small></div></div><strong><?= e(rupiah($item['harga'])) ?></strong><form class="qty-form" action="<?= e(url('cart.php')) ?>" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int) $item['id_produk'] ?>"><input type="number" name="qty" value="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $item['stok'] ?>"><button type="submit" aria-label="Perbarui jumlah">↻</button></form><div class="row-subtotal"><strong><?= e(rupiah($item['subtotal'])) ?></strong><form action="<?= e(url('cart.php')) ?>" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int) $item['id_produk'] ?>"><button class="remove-link" type="submit">Hapus</button></form></div></div><?php endforeach; ?>
        <a class="text-link" href="<?= e(url('index.php#koleksi')) ?>">← Lanjutkan belanja</a>
    </div>
    <aside class="order-summary"><h2>Ringkasan pesanan</h2><div class="summary-line"><span>Subtotal produk</span><span><?= e(rupiah($total)) ?></span></div><div class="summary-line"><span>Pengiriman</span><span>Dihitung saat konfirmasi</span></div><div class="summary-total"><span>Total sementara</span><strong><?= e(rupiah($total)) ?></strong></div><a class="button button-brown button-full" href="<?= e(url('checkout.php')) ?>">Lanjut ke checkout <span>→</span></a><p class="secure-note">♡ Pesanan disiapkan segar setelah konfirmasi.</p></aside>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
