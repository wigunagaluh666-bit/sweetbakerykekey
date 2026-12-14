<?php
require_once __DIR__ . '/includes/bootstrap.php';

$search = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['kategori'] ?? ''));
$categories = $db->query('SELECT DISTINCT kategori FROM produk ORDER BY kategori')->fetch_all(MYSQLI_ASSOC);

$sql = 'SELECT id_produk, nama_produk, kategori, harga, stok, deskripsi, gambar FROM produk WHERE 1=1';
$params = [];
$types = '';
if ($search !== '') {
    $sql .= ' AND nama_produk LIKE ?';
    $params[] = '%' . $search . '%';
    $types .= 's';
}
if ($category !== '') {
    $sql .= ' AND kategori = ?';
    $params[] = $category;
    $types .= 's';
}
$sql .= ' ORDER BY id_produk DESC';
$stmt = $db->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Sweety Bakery — Roti hangat, hati senang';
require __DIR__ . '/includes/header.php';
?>
<section class="hero hero-editorial">
    <div class="hero-slide active" style="--hero-image:url('<?= e(url('assets/images/heroes/hero-bread.jpg')) ?>')">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <span class="eyebrow">CATATAN DARI OVEN · NO. 01</span>
            <h1>Pagi punya<br><em>aroma</em> favorit.</h1>
            <p>Adonan beristirahat semalaman. Pagi-pagi, oven menyala. Roti hangatmu dibuat dengan waktu dan bahan yang layak.</p>
            <a class="button button-brown" href="#koleksi">Pilih teman sarapan <span>↗</span></a>
            <span class="hero-footnote">SMALL BATCH · SUKABUMI, INDONESIA</span>
        </div>
    </div>
    <div class="hero-slide" style="--hero-image:url('<?= e(url('assets/images/heroes/hero-pastry.jpg')) ?>')">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <span class="eyebrow">KELUAR DARI OVEN · NO. 02</span>
            <h1>Renyah di luar,<br><em>lembut</em> ceritanya.</h1>
            <p>Lapisan pastry keemasan, mentega harum, dan gigitan pertama yang bikin ingin duduk lebih lama.</p>
            <a class="button button-brown" href="#koleksi">Temukan pastry <span>↗</span></a>
            <span class="hero-footnote">DILIPAT TANGAN · DIPANGGANG SEGAR</span>
        </div>
    </div>
    <div class="hero-slide" style="--hero-image:url('<?= e(url('assets/images/heroes/hero-celebration.jpg')) ?>')">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <span class="eyebrow">DIBUAT UNTUK DIBAGI · NO. 03</span>
            <h1>Yang manis<br>selalu <em>lebih seru</em> bersama.</h1>
            <p>Satu kotak kecil berisi cerita baru—untuk teman, keluarga, atau dirimu sendiri.</p>
            <a class="button button-brown" href="#koleksi">Cari yang manis <span>↗</span></a>
            <span class="hero-footnote">BUAT HARI BIASA TERASA SPESIAL</span>
        </div>
    </div>
    <div class="carousel-controls"><button type="button" class="carousel-prev" aria-label="Banner sebelumnya">‹</button><div class="carousel-dots"><button class="active" aria-label="Banner 1"></button><button aria-label="Banner 2"></button><button aria-label="Banner 3"></button></div><button type="button" class="carousel-next" aria-label="Banner selanjutnya">›</button></div>
</section>
<section class="benefits wrap">
    <div><span class="benefit-index">01</span><span><strong>Adonan pelan-pelan</strong><small>Waktu adalah bahan rahasia kami.</small></span></div>
    <div><span class="benefit-index">02</span><span><strong>Batch kecil, selalu segar</strong><small>Bukan stok kemarin yang dipanaskan.</small></span></div>
    <div><span class="benefit-index">03</span><span><strong>Dari Sukabumi, pakai hati</strong><small>Dikirim dengan aman sampai rumahmu.</small></span></div>
</section>
<section class="collection-section wrap" id="koleksi">
    <div class="section-heading">
        <div><span class="eyebrow">DAFTAR PANGGANG HARI INI</span><h2>Baunya enak.<br><em>Rasanya lebih.</em></h2><p>Pilihan kecil dari oven kami—dibuat untuk menemani harimu.</p></div>
        <span class="product-count"><?= count($products) ?> produk pilihan</span>
    </div>
    <form class="filter-bar" method="get" action="<?= e(url()) ?>">
        <label class="search-field"><span>⌕</span><input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari roti favoritmu..."></label>
        <select name="kategori" aria-label="Filter kategori"><option value="">Semua kategori</option><?php foreach ($categories as $item): ?><option value="<?= e($item['kategori']) ?>" <?= $category === $item['kategori'] ? 'selected' : '' ?>><?= e($item['kategori']) ?></option><?php endforeach; ?></select>
        <button class="button button-brown button-small" type="submit">Cari produk</button>
        <?php if ($search !== '' || $category !== ''): ?><a class="clear-filter" href="<?= e(url('index.php#koleksi')) ?>">Reset</a><?php endif; ?>
    </form>
    <?php if (!$products): ?>
        <div class="empty-state"><span>☕</span><h3>Belum menemukan yang kamu cari</h3><p>Coba kata kunci atau kategori yang berbeda, ya.</p><a class="button button-brown" href="<?= e(url('index.php#koleksi')) ?>">Lihat semua produk</a></div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <a class="product-image" href="<?= e(url('product.php?id=' . (int) $product['id_produk'])) ?>"><img src="<?= e(product_image($product['gambar'])) ?>" alt="<?= e($product['nama_produk']) ?>" loading="lazy"><span class="product-category"><?= e($product['kategori']) ?></span><?php if ((int) $product['stok'] < 1): ?><span class="sold-out">Habis</span><?php endif; ?></a>
                    <div class="product-info"><a href="<?= e(url('product.php?id=' . (int) $product['id_produk'])) ?>" class="product-name"><?= e($product['nama_produk']) ?></a><p class="product-description"><?= e($product['deskripsi']) ?></p><div class="product-bottom"><div><strong><?= e(rupiah($product['harga'])) ?></strong><small>Stok <?= (int) $product['stok'] ?></small></div>
                        <?php if ((int) $product['stok'] > 0): ?><form action="<?= e(url('cart.php')) ?>" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int) $product['id_produk'] ?>"><button class="add-cart" type="submit" aria-label="Tambah <?= e($product['nama_produk']) ?> ke keranjang">+</button></form><?php else: ?><button class="add-cart disabled" disabled>+</button><?php endif; ?>
                    </div></div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<section class="story-banner wrap"><div><span class="eyebrow eyebrow-light">KISAH DI BALIK SETIAP GIGITAN</span><h2>Rasa rumahan,<br><em>dibuat istimewa.</em></h2><p>Setiap adonan diberi waktu untuk tumbuh, setiap roti dipanggang dalam jumlah kecil, dan setiap pesanan kami siapkan dengan perhatian.</p><a class="text-link light-link" href="#koleksi">Temukan cerita rasanya <span>→</span></a></div><div class="story-decoration"><span>BAKED<br>WITH<br>LOVE</span><i>✿</i></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
