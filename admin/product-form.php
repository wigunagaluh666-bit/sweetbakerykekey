<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$product = ['nama_produk' => '', 'kategori' => '', 'harga' => '', 'stok' => '', 'deskripsi' => '', 'gambar' => ''];
if ($id) {
    $stmt = $db->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) {
        http_response_code(404);
        exit('Produk yang ingin diedit tidak ditemukan.');
    }
    $product = $found;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $product['nama_produk'] = trim((string) ($_POST['nama_produk'] ?? ''));
    $product['kategori'] = trim((string) ($_POST['kategori'] ?? ''));
    $product['harga'] = trim((string) ($_POST['harga'] ?? ''));
    $product['stok'] = trim((string) ($_POST['stok'] ?? ''));
    $product['deskripsi'] = trim((string) ($_POST['deskripsi'] ?? ''));
    if ($product['nama_produk'] === '' || mb_strlen($product['nama_produk']) > 150) $errors[] = 'Nama produk wajib diisi (maksimal 150 karakter).';
    if ($product['kategori'] === '' || mb_strlen($product['kategori']) > 80) $errors[] = 'Kategori wajib diisi (maksimal 80 karakter).';
    if (!is_numeric($product['harga']) || (float) $product['harga'] <= 0 || (float) $product['harga'] > 9999999999) $errors[] = 'Harga harus berupa angka lebih dari 0.';
    if (!ctype_digit((string) $product['stok']) || (int) $product['stok'] > 1000000) $errors[] = 'Stok harus berupa bilangan bulat 0–1.000.000.';
    if ($product['deskripsi'] === '' || mb_strlen($product['deskripsi']) > 2000) $errors[] = 'Deskripsi wajib diisi (maksimal 2.000 karakter).';
    $newImage = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal. Pilih file lain dan coba kembali.';
        } elseif ((int) $_FILES['gambar']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 5 MB.';
        } else {
            $imageInfo = getimagesize($_FILES['gambar']['tmp_name']);
            $mime = $imageInfo['mime'] ?? '';
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!$imageInfo || !isset($extensions[$mime])) {
                $errors[] = 'Format gambar harus JPG, PNG, atau WEBP.';
            } else {
                $newImage = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
            }
        }
    }
    if (!$errors) {
        if ($newImage !== null && !move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $newImage)) {
            $errors[] = 'File gambar tidak dapat disimpan. Periksa izin folder uploads.';
        } else {
            $image = $newImage ?? $product['gambar'];
            $price = (float) $product['harga'];
            $stock = (int) $product['stok'];
            if ($id) {
                $stmt = $db->prepare('UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id_produk = ?');
                $stmt->bind_param('ssdissi', $product['nama_produk'], $product['kategori'], $price, $stock, $product['deskripsi'], $image, $id);
                $stmt->execute();
                if ($newImage && $product['gambar'] && !str_starts_with($product['gambar'], 'https://')) {
                    $oldFile = __DIR__ . '/../uploads/' . basename($product['gambar']);
                    if (is_file($oldFile)) unlink($oldFile);
                }
                flash('success', 'Produk berhasil diperbarui.');
            } else {
                $stmt = $db->prepare('INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ssdiss', $product['nama_produk'], $product['kategori'], $price, $stock, $product['deskripsi'], $image);
                $stmt->execute();
                flash('success', 'Produk berhasil ditambahkan ke katalog.');
            }
            header('Location: ' . url('admin/products.php'));
            exit;
        }
    }
}
$adminTitle = $id ? 'Edit produk' : 'Tambah produk';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-page-heading"><div><span class="eyebrow">KATALOG TOKO</span><h1><?= $id ? 'Edit' : 'Tambah' ?> <em>produk</em></h1><p>Lengkapi detail produk agar pelanggan tahu apa yang mereka pesan.</p></div><a class="button button-outline button-small" href="<?= e(url('admin/products.php')) ?>">← Kembali</a></section>
<section class="admin-panel product-form-panel"><div class="panel-heading"><div><h2>Informasi produk</h2><p>Kolom bertanda wajib diisi.</p></div></div><?php if ($errors): ?><div class="form-errors"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?><form class="admin-product-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid"><label>Nama produk <span>*</span><input name="nama_produk" value="<?= e($product['nama_produk']) ?>" maxlength="150" required placeholder="Contoh: Croissant Butter"></label><label>Kategori <span>*</span><input name="kategori" value="<?= e($product['kategori']) ?>" maxlength="80" required placeholder="Contoh: Pastry"></label><label>Harga (Rp) <span>*</span><input type="number" name="harga" value="<?= e($product['harga']) ?>" min="1" step="1000" required placeholder="22000"></label><label>Stok tersedia <span>*</span><input type="number" name="stok" value="<?= e($product['stok']) ?>" min="0" max="1000000" step="1" required placeholder="10"></label><label class="form-span">Deskripsi produk <span>*</span><textarea name="deskripsi" rows="5" maxlength="2000" required placeholder="Ceritakan rasa dan keistimewaan produk..."><?= e($product['deskripsi']) ?></textarea></label><label class="form-span">Foto produk <small>JPG, PNG, atau WEBP · Maksimal 5 MB <?= $id ? '· Kosongkan jika tidak ingin mengganti foto' : '' ?></small><input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"><?php if ($product['gambar']): ?><img class="form-image-preview" src="<?= e(product_image($product['gambar'])) ?>" alt="Pratinjau gambar produk"><?php endif; ?></label></div><div class="form-actions"><a class="button button-outline" href="<?= e(url('admin/products.php')) ?>">Batal</a><button class="button button-brown" type="submit"><?= $id ? 'Simpan perubahan' : 'Tambah produk' ?> <span>→</span></button></div></form></section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
