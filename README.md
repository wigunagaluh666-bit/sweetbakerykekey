# Sweety Bakery

Website e-commerce PHP & MySQL untuk katalog bakery, keranjang, checkout, riwayat transaksi, dan dashboard admin.

## Menjalankan di XAMPP

1. Salin folder proyek ke `htdocs` (sudah tersedia sebagai folder `sweet bakery`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor `database/sweety_bakery.sql`. Database `db_ecommerce_sweetybakery`, empat tabel, produk contoh, dan akun admin lokal dibuat oleh file SQL.
4. Pastikan konfigurasi di `config/database.php` sesuai pengaturan MySQL lokal (bawaan XAMPP: `root` tanpa kata sandi).
5. Buka `http://localhost/sweet%20bakery/`.

## Konfigurasi hosting

Untuk deployment non-lokal, salin `config/database.hosting.php.example` menjadi `config/database.hosting.php`, lalu isi host, nama database, username, dan password dari panel hosting. Jangan unggah file konfigurasi yang berisi kredensial ke repository publik. Rotasi password database yang pernah terekspos sebelum mengisi konfigurasi ini.

### Deploy otomatis dari GitHub ke InfinityFree

Workflow `.github/workflows/deploy.yml` mengunggah perubahan ke InfinityFree setiap ada push ke branch `main` atau `master`. Untuk mengaktifkannya:

1. Masukkan proyek ini ke repository GitHub (sebaiknya private) dan push ke branch `main` atau `master`.
2. Di **Settings → Secrets and variables → Actions** pada repository, tambahkan secrets `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, dan `FTP_SERVER_DIR` sesuai detail akun FTP serta folder website dari panel InfinityFree.
3. Di File Manager InfinityFree, buat `config/database.hosting.php` berdasarkan file contoh dan isi detail database hosting. File ini sengaja diabaikan Git dan tidak diunggah workflow; begitu juga isi folder `uploads`, sehingga konfigurasi rahasia dan foto yang sudah diunggah tetap berada di hosting.
4. Push perubahan berikutnya untuk memicu deploy. Hasilnya bisa dilihat pada tab **Actions** di GitHub.

Di macOS/XAMPP, jika Apache tidak dapat menyimpan foto upload, berikan izin tulis ke akun Apache pada folder `uploads` dari direktori proyek:

```sh
chmod +a 'daemon allow write,append,add_file,delete_child,search' uploads
```

## Akses admin

Masuk dari `http://localhost/sweet%20bakery/admin/` dengan akun lokal untuk pengujian:

- Username: `admin`
- Password: `12345678`

Kata sandi tersimpan sebagai hash `password_hash()`. Admin tambahan tidak disediakan dari halaman publik; pembuatan akun publik hanya menghasilkan role `customer`. Jika tim IT sudah menyiapkan akun admin lain, akun tersebut dapat digunakan sepanjang sudah ada pada tabel `users` dengan `role = 'admin'`.

## Fitur

- Registrasi/login/logout berbasis session dan password hash.
- Katalog produk dengan pencarian nama dan filter kategori.
- Keranjang, pembaruan kuantitas, penghapusan item, checkout transaksional, dan pengurangan stok.
- Riwayat dan status transaksi pembeli.
- Dashboard admin, CRUD produk dengan upload JPG/PNG/WEBP, dan pengelolaan status pesanan.
- Proteksi akses admin, CSRF untuk formulir perubahan, prepared statements, dan validasi upload gambar.
- Foto produk dan banner tersimpan lokal di folder `assets/images`, jadi tampilan tidak bergantung pada koneksi ke layanan gambar eksternal.
