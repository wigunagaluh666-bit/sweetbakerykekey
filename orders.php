<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
if (is_admin()) {
    header('Location: ' . url('admin/orders.php'));
    exit;
}
$stmt = $db->prepare('SELECT t.id_transaksi, t.tgl_transaksi, t.total_bayar, t.alamat_kirim, t.status, d.jumlah, d.subtotal, p.nama_produk, p.gambar FROM transaksi t JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi JOIN produk p ON p.id_produk = d.id_produk WHERE t.id_user = ? ORDER BY t.tgl_transaksi DESC, t.id_transaksi DESC');
$userId = current_user_id();
$stmt->bind_param('i', $userId);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$orders = [];
foreach ($rows as $row) {
    $id = (int) $row['id_transaksi'];
    if (!isset($orders[$id])) {
        $orders[$id] = ['info' => $row, 'items' => []];
    }
    $orders[$id]['items'][] = $row;
}
$pageTitle = 'Pesanan saya — Sweety Bakery';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading wrap"><span class="eyebrow">JEJAK PESANANMU</span><h1>Pesanan <em>saya</em></h1><p>Semua cerita manis yang sudah kamu pesan, ada di sini.</p></section>
<section class="orders-list wrap"><?php if (!$orders): ?><div class="empty-state"><span>☕</span><h2>Belum ada pesanan</h2><p>Temukan sesuatu yang lezat dan mulai cerita manismu.</p><a class="button button-brown" href="<?= e(url('index.php#koleksi')) ?>">Jelajahi koleksi</a></div><?php else: foreach ($orders as $order): ?><article class="order-card"><div class="order-card-head"><div><span class="eyebrow">PESANAN #<?= (int) $order['info']['id_transaksi'] ?></span><p><?= e(date('d M Y, H:i', strtotime($order['info']['tgl_transaksi']))) ?></p></div><span class="status-pill status-<?= e(strtolower(str_replace(' ', '-', $order['info']['status']))) ?>"><?= e($order['info']['status']) ?></span></div><div class="order-card-items"><?php foreach ($order['items'] as $item): ?><div><img src="<?= e(product_image($item['gambar'])) ?>" alt=""><span><?= e($item['nama_produk']) ?> <small>× <?= (int) $item['jumlah'] ?></small></span><strong><?= e(rupiah($item['subtotal'])) ?></strong></div><?php endforeach; ?></div><div class="order-card-foot"><span>Dikirim ke: <?= e($order['info']['alamat_kirim']) ?></span><strong>Total <?= e(rupiah($order['info']['total_bayar'])) ?></strong></div></article><?php endforeach; endif; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
