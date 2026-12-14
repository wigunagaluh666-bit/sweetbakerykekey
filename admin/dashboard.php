<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$stats = [
    'products' => (int) $db->query('SELECT COUNT(*) AS n FROM produk')->fetch_assoc()['n'],
    'orders' => (int) $db->query('SELECT COUNT(*) AS n FROM transaksi')->fetch_assoc()['n'],
    'pending' => (int) $db->query("SELECT COUNT(*) AS n FROM transaksi WHERE status = 'Menunggu Konfirmasi'")->fetch_assoc()['n'],
    'revenue' => (float) $db->query("SELECT COALESCE(SUM(total_bayar),0) AS n FROM transaksi WHERE status = 'Selesai'")->fetch_assoc()['n'],
];
$recentOrders = $db->query('SELECT t.id_transaksi, t.tgl_transaksi, t.total_bayar, t.status, u.nama_lengkap FROM transaksi t JOIN users u ON u.id_user = t.id_user ORDER BY t.tgl_transaksi DESC LIMIT 6')->fetch_all(MYSQLI_ASSOC);
$lowStock = $db->query('SELECT id_produk, nama_produk, kategori, stok FROM produk ORDER BY stok ASC, nama_produk LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$adminTitle = 'Ringkasan toko';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-welcome"><div><span class="eyebrow">HARI YANG MANIS UNTUK BERJUALAN</span><h1>Halo, <?= e(explode(' ', $_SESSION['user']['nama_lengkap'])[0]) ?> <span>✦</span></h1><p>Ini ringkasan aktivitas toko kamu hari ini.</p></div><a class="button button-brown button-small" href="<?= e(url('admin/product-form.php')) ?>">＋ Tambah produk</a></section>
<section class="stat-grid"><article class="stat-card"><span class="stat-icon">▧</span><small>Total produk</small><strong><?= $stats['products'] ?></strong><span>Produk aktif di katalog</span></article><article class="stat-card"><span class="stat-icon stat-icon-green">▤</span><small>Total pesanan</small><strong><?= $stats['orders'] ?></strong><span>Seluruh transaksi masuk</span></article><article class="stat-card"><span class="stat-icon stat-icon-amber">◷</span><small>Perlu diproses</small><strong><?= $stats['pending'] ?></strong><span>Pesanan menunggu konfirmasi</span></article><article class="stat-card"><span class="stat-icon stat-icon-pink">♡</span><small>Penjualan selesai</small><strong class="stat-revenue"><?= e(rupiah($stats['revenue'])) ?></strong><span>Dari pesanan berstatus selesai</span></article></section>
<section class="admin-panels"><article class="admin-panel panel-wide"><div class="panel-heading"><div><h2>Pesanan terbaru</h2><p>Pantau pesanan yang masuk ke tokomu.</p></div><a href="<?= e(url('admin/orders.php')) ?>">Semua pesanan →</a></div><?php if (!$recentOrders): ?><div class="admin-empty">Belum ada pesanan masuk.</div><?php else: ?><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>No. pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($recentOrders as $order): ?><tr><td>#<?= (int) $order['id_transaksi'] ?></td><td><?= e($order['nama_lengkap']) ?></td><td><?= e(date('d M Y', strtotime($order['tgl_transaksi']))) ?></td><td><?= e(rupiah($order['total_bayar'])) ?></td><td><span class="status-pill status-<?= e(strtolower(str_replace(' ', '-', $order['status']))) ?>"><?= e($order['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></article>
<article class="admin-panel stock-panel"><div class="panel-heading"><div><h2>Stok produk</h2><p>Produk dengan stok terendah.</p></div><a href="<?= e(url('admin/products.php')) ?>">Kelola →</a></div><?php foreach ($lowStock as $product): ?><div class="stock-item"><div><strong><?= e($product['nama_produk']) ?></strong><small><?= e($product['kategori']) ?></small></div><span class="<?= (int) $product['stok'] < 5 ? 'stock-low' : '' ?>"><?= (int) $product['stok'] ?> pcs</span></div><?php endforeach; ?></article></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
