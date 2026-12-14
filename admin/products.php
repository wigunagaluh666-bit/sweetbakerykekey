<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'delete') {
        $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
        if (!$id) {
            flash('error', 'Produk tidak valid.');
        } else {
            $stmt = $db->prepare('SELECT gambar FROM produk WHERE id_produk = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $product = $stmt->get_result()->fetch_assoc();
            if (!$product) {
                flash('error', 'Produk tidak ditemukan.');
            } else {
                try {
                    $delete = $db->prepare('DELETE FROM produk WHERE id_produk = ?');
                    $delete->bind_param('i', $id);
                    $delete->execute();
                    if ($product['gambar'] && !str_starts_with($product['gambar'], 'https://')) {
                        $file = __DIR__ . '/../uploads/' . basename($product['gambar']);
                        if (is_file($file)) unlink($file);
                    }
                    flash('success', 'Produk berhasil dihapus.');
                } catch (mysqli_sql_exception $exception) {
                    if ($exception->getCode() === 1451) {
                        flash('error', 'Produk tidak dapat dihapus karena sudah tercatat pada transaksi. Kamu dapat mengubah stok menjadi 0.');
                    } else {
                        throw $exception;
                    }
                }
            }
        }
        header('Location: ' . url('admin/products.php'));
        exit;
    }
}
$products = $db->query('SELECT id_produk, nama_produk, kategori, harga, stok, gambar FROM produk ORDER BY dibuat_pada DESC')->fetch_all(MYSQLI_ASSOC);
$adminTitle = 'Kelola produk';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-page-heading"><div><span class="eyebrow">KATALOG TOKO</span><h1>Kelola <em>produk</em></h1><p>Atur koleksi, harga, stok, dan foto produk bakery.</p></div><a class="button button-brown button-small" href="<?= e(url('admin/product-form.php')) ?>">＋ Tambah produk</a></section>
<section class="admin-panel products-panel"><div class="panel-heading"><div><h2>Semua produk <span class="table-count"><?= count($products) ?></span></h2><p>Produk yang tampil di halaman toko.</p></div></div><?php if (!$products): ?><div class="admin-empty">Belum ada produk. Tambahkan produk pertamamu.</div><?php else: ?><div class="admin-table-wrap"><table class="admin-table product-admin-table"><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody><?php foreach ($products as $product): ?><tr><td><div class="table-product"><img src="<?= e(product_image($product['gambar'])) ?>" alt=""><strong><?= e($product['nama_produk']) ?></strong></div></td><td><?= e($product['kategori']) ?></td><td><?= e(rupiah($product['harga'])) ?></td><td><span class="<?= (int) $product['stok'] < 5 ? 'stock-low' : '' ?>"><?= (int) $product['stok'] ?></span></td><td><div class="table-actions"><a class="edit-action" href="<?= e(url('admin/product-form.php?id=' . (int) $product['id_produk'])) ?>">Edit</a><form method="post" onsubmit="return confirm('Yakin ingin menghapus produk ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_produk" value="<?= (int) $product['id_produk'] ?>"><button class="delete-action" type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
