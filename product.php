<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $db->prepare('SELECT * FROM produk WHERE id_produk = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Produk tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty-state wrap"><h2>Produk tidak ditemukan</h2><a class="button button-brown" href="' . e(url()) . '">Kembali ke toko</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$pageTitle = $product['nama_produk'] . ' — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<div class="breadcrumbs wrap"><a href="<?= e(url()) ?>">Beranda</a><span>/</span><a href="<?= e(url('index.php#koleksi')) ?>">Koleksi</a><span>/</span><span><?= e($product['nama_produk']) ?></span></div>
<section class="product-detail wrap">
    <div class="detail-image"><img src="<?= e(product_image($product['gambar'])) ?>" alt="<?= e($product['nama_produk']) ?>"></div>
    <div class="detail-content"><span class="eyebrow"><?= e($product['kategori']) ?></span><h1><?= e($product['nama_produk']) ?></h1><p class="detail-price"><?= e(rupiah($product['harga'])) ?></p><p class="detail-description"><?= e($product['deskripsi']) ?></p><p class="stock-note"><?= (int) $product['stok'] > 0 ? '✦ Tersedia ' . (int) $product['stok'] . ' produk' : 'Produk sedang habis' ?></p>
        <?php if ((int) $product['stok'] > 0): ?><form class="detail-buy" action="<?= e(url('cart.php')) ?>" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int) $product['id_produk'] ?>"><label>Jumlah <input type="number" name="qty" value="1" min="1" max="<?= (int) $product['stok'] ?>"></label><button class="button button-brown" type="submit">Tambah ke keranjang <span>→</span></button></form><?php endif; ?>
        <div class="detail-promises"><span>♡ Dibuat segar setiap hari</span><span>⌂ Pengiriman area Sukabumi</span></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
