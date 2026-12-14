# Sweety Bakery

Website e-commerce PHP & MySQL untuk katalog bakery, keranjang, checkout, riwayat transaksi, dan dashboard admin. Memerlukan PHP 8.0+ dengan ekstensi `mysqli`/mysqlnd dan `mbstring`, serta MySQL atau MariaDB.

## Menjalankan di XAMPP

1. Simpan proyek sebagai folder `htdocs/sweetbakery`, lalu jalankan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin` dan impor `database/sweety_bakery.sql`. File ini membuat database `db_ecommerce_sweetybakery`, empat tabel, delapan produk contoh, dan akun admin lokal.
3. Buka `http://localhost/sweetbakery/`. Konfigurasi bawaan lokal menggunakan MySQL `root` tanpa password.
4. Untuk admin lokal, buka `http://localhost/sweetbakery/admin/` dengan username `admin` dan password `12345678`. Akun ini hanya untuk pengujian lokal.

Jika Apache macOS/XAMPP tidak dapat menyimpan foto produk, jalankan dari direktori proyek:

```sh
chmod +a 'daemon allow write,append,add_file,delete_child,search' uploads
```

## Menyiapkan InfinityFree

1. Di panel InfinityFree, buat database melalui **MySQL Databases**. Catat hostname MySQL, nama database lengkap, username, dan password yang ditampilkan panel.
2. Buka **phpMyAdmin** untuk database tersebut, pilih databasenya, lalu impor `database/sweety_bakery.hosting.sql`. Varian hosting tidak menjalankan `CREATE DATABASE`/`USE` dan tidak membuat akun admin dengan password bawaan. Tabel dan produk contoh dapat diimpor ulang tanpa menghapus data yang sudah ada.
3. Di folder website (`/htdocs/` atau `/nama-domain/htdocs/` sesuai panel), buat `config/database.hosting.php` berdasarkan `config/database.hosting.php.example`. Isi detail database dari panel, termasuk hostname MySQL yang sebenarnya; jangan gunakan `localhost` untuk database InfinityFree. File berisi kredensial ini diabaikan Git dan harus tetap disimpan langsung di hosting.
4. Jika password database pernah masuk repository atau file contoh yang dapat diakses publik, ubah password akun hosting di panel dan gunakan nilai baru pada konfigurasi database serta secret FTP.

Database InfinityFree harus diakses dari aplikasi di hosting. Mengisi detail hosting pada XAMPP lokal tidak memberikan akses MySQL jarak jauh.

## Deploy dari GitHub

Workflow `.github/workflows/deploy.yml` berjalan ketika ada push ke `main`/`master`, atau melalui **Actions → Deploy to InfinityFree → Run workflow**.

Tambahkan empat repository secrets melalui **Settings → Secrets and variables → Actions**:

| Secret | Nilai dari panel InfinityFree |
| --- | --- |
| `FTP_SERVER` | Hostname FTP, tanpa `ftp://` atau path |
| `FTP_USERNAME` | Username FTP akun hosting |
| `FTP_PASSWORD` | Password FTP akun hosting yang masih berlaku |
| `FTP_SERVER_DIR` | Folder website absolut dengan `/` di akhir, misalnya `/htdocs/` atau `/nama-domain/htdocs/` |

Workflow memeriksa konfigurasi dan sintaks PHP sebelum mengunggah melalui FTPS port 21. Hanya file aplikasi, aset, dan proteksi `.htaccess` yang disiapkan untuk deploy. SQL, README, template konfigurasi, dan kredensial database tidak masuk paket. Folder `uploads` beserta `.htaccess` disiapkan; foto yang diunggah admin dan `config/database.hosting.php` di hosting tetap dipertahankan.

Setelah workflow berhasil, buka domain InfinityFree dan periksa katalog, registrasi/login, keranjang, checkout, serta upload produk melalui admin. Hasil upload GitHub Actions tidak membuktikan database sudah diimpor atau kredensial hosting sudah benar.

## Membuat admin hosting

Gunakan password baru yang kuat, bukan password admin lokal. Cara paling mudah:

1. Daftar melalui halaman `register.php` di domain hosting menggunakan username pilihan. Aplikasi menyimpan password sebagai hash `password_hash()`.
2. Buka tabel `users` melalui phpMyAdmin, temukan akun tersebut berdasarkan username yang tepat, lalu ubah kolom `role` dari `customer` menjadi `admin`.
3. Keluar dari website, lalu masuk kembali melalui `/admin/` agar sesi memuat peran admin.

Jika database hosting pernah diisi dari SQL lokal, ganti hash password akun admin bawaan sebelum website digunakan. Daftarkan akun dengan password baru, lalu gunakan hash dari akun tersebut pada baris admin melalui phpMyAdmin; jangan menyimpan password teks biasa di kolom `password`.

## Fitur

- Registrasi/login/logout dengan session, password hash, pembatasan akses admin, dan CSRF.
- Katalog, pencarian, filter kategori, keranjang, checkout transaksional, pengurangan stok, dan riwayat pesanan.
- Dashboard admin, CRUD produk, upload JPG/PNG/WEBP, serta pembaruan status pesanan.
- Foto produk dan banner lokal di `assets/images`.
