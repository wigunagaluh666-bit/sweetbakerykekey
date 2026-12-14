CREATE DATABASE IF NOT EXISTS db_ecommerce_sweetybakery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ecommerce_sweetybakery;

CREATE TABLE IF NOT EXISTS users (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(120) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    alamat VARCHAR(255) NOT NULL DEFAULT '',
    no_hp VARCHAR(30) NOT NULL DEFAULT '',
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    kategori VARCHAR(80) NOT NULL,
    harga DECIMAL(12,2) UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL DEFAULT '',
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_produk_kategori (kategori),
    INDEX idx_produk_nama (nama_produk)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNSIGNED NOT NULL,
    tgl_transaksi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_bayar DECIMAL(12,2) UNSIGNED NOT NULL,
    alamat_kirim VARCHAR(255) NOT NULL,
    no_hp_kirim VARCHAR(30) NOT NULL,
    status ENUM('Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai') NOT NULL DEFAULT 'Menunggu Konfirmasi',
    CONSTRAINT fk_transaksi_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_transaksi_tanggal (tgl_transaksi),
    INDEX idx_transaksi_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT UNSIGNED NOT NULL,
    id_produk INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    subtotal DECIMAL(12,2) UNSIGNED NOT NULL,
    CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE KEY uq_transaksi_produk (id_transaksi, id_produk),
    INDEX idx_detail_produk (id_produk)
) ENGINE=InnoDB;

-- Akun lokal yang diminta untuk pengujian: username admin, password 12345678.
INSERT INTO users (nama_lengkap, username, password, role, alamat, no_hp)
SELECT 'Admin Sweety Bakery', 'admin', '$2y$10$CpWczt4sJhIsmPBJV9vrqOwqqtN.e/uNcUvvqNENDveYtIZX8Kfxy', 'admin', 'Purwasari, Sukabumi', '080000000000'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Croissant Butter klasik', 'Pastry', 22000, 18, 'Croissant berlapis renyah di luar, lembut dan buttery di dalam. Dipanggang segar setiap pagi.', 'bakery-croissant.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Croissant Butter klasik');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Sourdough Artisan', 'Roti artisan', 48000, 12, 'Roti sourdough dengan kulit keemasan, bagian dalam chewy, dan aroma fermentasi alami yang khas.', 'bakery-sourdough.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Sourdough Artisan');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Cinnamon Roll Cream Cheese', 'Pastry', 26000, 14, 'Gulungan cinnamon lembut dengan kayu manis hangat dan frosting cream cheese yang lumer.', 'bakery-cinnamon.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Cinnamon Roll Cream Cheese');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Banana Bread klasik', 'Cake & loaf', 38000, 10, 'Banana bread moist dengan pisang matang pilihan, cocok dinikmati bersama kopi atau teh.', 'bakery-sourdough.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Banana Bread klasik');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Chocolate Fudge Brownies', 'Cake & loaf', 32000, 16, 'Brownies cokelat pekat dengan tekstur fudgy, taburan chocolate chips, dan sedikit sentuhan garam.', 'bakery-brownies.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Chocolate Fudge Brownies');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Milk Bun lembut', 'Roti manis', 18000, 20, 'Roti susu ala Jepang yang super lembut, ringan, dan harum susu. Teman manis segala suasana.', 'bakery-bun.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Milk Bun lembut');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Pain au Chocolat', 'Pastry', 25000, 12, 'Pastry berlapis buttery dengan batang cokelat premium yang meleleh di setiap gigitan.', 'bakery-croissant.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Pain au Chocolat');
INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi, gambar)
SELECT 'Tiramisu Slice', 'Cake & loaf', 35000, 8, 'Tiramisu lembut berlapis sponge, mascarpone cream, dan aroma kopi yang elegan.', 'bakery-cake.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Tiramisu Slice');
