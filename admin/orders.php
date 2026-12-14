<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$allowedStatuses = ['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $orderId = filter_input(INPUT_POST, 'id_transaksi', FILTER_VALIDATE_INT);
    $status = (string) ($_POST['status'] ?? '');
    if (!$orderId || !in_array($status, $allowedStatuses, true)) {
        flash('error', 'Nomor pesanan atau status tidak valid.');
    } else {
        $stmt = $db->prepare('UPDATE transaksi SET status = ? WHERE id_transaksi = ?');
        $stmt->bind_param('si', $status, $orderId);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            $check = $db->prepare('SELECT id_transaksi FROM transaksi WHERE id_transaksi = ?');
            $check->bind_param('i', $orderId);
            $check->execute();
            if (!$check->get_result()->fetch_assoc()) {
                flash('error', 'Pesanan #' . $orderId . ' tidak ditemukan.');
                header('Location: ' . url('admin/orders.php'));
                exit;
            }
        }
        flash('success', 'Status pesanan #' . $orderId . ' berhasil diperbarui.');
    }
    header('Location: ' . url('admin/orders.php'));
    exit;
}
$orders = $db->query('SELECT t.id_transaksi, t.tgl_transaksi, t.total_bayar, t.alamat_kirim, t.no_hp_kirim, t.status, u.nama_lengkap, u.username, COUNT(d.id_detail) AS jumlah_item FROM transaksi t JOIN users u ON u.id_user = t.id_user JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi GROUP BY t.id_transaksi ORDER BY t.tgl_transaksi DESC')->fetch_all(MYSQLI_ASSOC);
$adminTitle = 'Kelola pesanan';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-page-heading"><div><span class="eyebrow">PESANAN PELANGGAN</span><h1>Kelola <em>pesanan</em></h1><p>Perbarui status dan siapkan setiap pesanan dengan sepenuh hati.</p></div></section>
<section class="admin-panel orders-panel"><div class="panel-heading"><div><h2>Semua pesanan <span class="table-count"><?= count($orders) ?></span></h2><p>Perubahan status akan terlihat langsung di riwayat pembeli.</p></div></div><?php if (!$orders): ?><div class="admin-empty">Belum ada pesanan masuk.</div><?php else: ?><div class="admin-table-wrap"><table class="admin-table orders-admin-table"><thead><tr><th>Pesanan / Pelanggan</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Alamat kirim</th><th>Status pesanan</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td><strong>#<?= (int) $order['id_transaksi'] ?></strong><small class="table-sub"><?= e($order['nama_lengkap']) ?> · <?= e($order['username']) ?></small></td><td><?= e(date('d M Y, H:i', strtotime($order['tgl_transaksi']))) ?></td><td><?= (int) $order['jumlah_item'] ?> item</td><td><?= e(rupiah($order['total_bayar'])) ?></td><td class="address-cell"><?= e($order['alamat_kirim']) ?><small class="table-sub"><?= e($order['no_hp_kirim']) ?></small></td><td><form class="status-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_transaksi" value="<?= (int) $order['id_transaksi'] ?>"><select name="status" aria-label="Status pesanan #<?= (int) $order['id_transaksi'] ?>"><?php foreach ($allowedStatuses as $status): ?><option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select><button type="submit">Simpan</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
