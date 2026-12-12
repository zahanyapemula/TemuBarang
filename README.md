# TemuBarang

**TemuBarang** adalah aplikasi web sistem informasi pelaporan **barang hilang** dan **barang ditemukan** di lingkungan kampus. Aplikasi ini dirancang agar cepat digunakan tanpa perlu login atau membuat akun.

## Fitur Utama

- **Beranda & Statistik**: Menampilkan ringkasan jumlah laporan (hilang, ditemukan, selesai, total), daftar kategori, serta laporan terbaru.
- **Pelaporan Barang (`lapor.php`)**: Formulir pelaporan barang hilang/ditemukan dengan validasi server-side, proteksi CSRF, batas anti-spam berbasis sesi (maksimal 3 laporan per 10 menit), serta unggah foto opsional (JPG, JPEG, PNG, WEBP maksimal 2 MB).
- **Pencarian & Filter (`cari.php`)**: Pencarian berdasarkan kata kunci (nama, deskripsi, kode laporan), jenis laporan, kategori, dan lokasi dengan paginasi.
- **Daftar Barang Hilang & Ditemukan (`barang-hilang.php`, `barang-ditemukan.php`)**: Menampilkan seluruh laporan per jenis dengan paginasi.
- **Detail Laporan (`detail.php`)**: Menampilkan informasi lengkap barang, kode laporan unik (`TAMBARH-NNN` / `TAMBARD-NNN`), dan tombol hubungi pelapor via WhatsApp dengan dialog konfirmasi.
- **Tentang Kami (`tentang.php`)**: Informasi singkat mengenai platform dan cara kerjanya.

## Struktur Folder

```text
TemuBarang/
├── assets/
│   ├── css/style.css          # Stylesheet utama
│   ├── images/placeholder.svg # Gambar default jika laporan tanpa foto
│   └── js/script.js           # Interaksi klien (pratinjau foto, konfirmasi WA, dll.)
├── config/
│   └── database.php           # Konfigurasi koneksi PDO MySQL
├── includes/
│   ├── footer.php             # Footer global
│   ├── functions.php          # Fungsi validasi, upload, query, CSRF, anti-spam
│   ├── header.php             # Head HTML, Bootstrap, CSS, flash message
│   ├── item-card.php          # Komponen kartu laporan
│   └── navbar.php             # Navbar global
├── uploads/                   # Penyimpanan foto laporan yang diunggah
├── barang-ditemukan.php       # Halaman daftar barang ditemukan
├── barang-hilang.php          # Halaman daftar barang hilang
├── cari.php                   # Halaman pencarian & filter
├── database.sql               # Skema tabel & data contoh
├── detail.php                 # Halaman detail laporan
├── index.php                  # Halaman beranda
├── lapor.php                  # Halaman formulir laporan
├── tentang.php                # Halaman tentang kami
└── README.md
```

## Persyaratan Sistem

- PHP 8.1 atau lebih baru (dengan ekstensi `pdo_mysql`, `gd`, `fileinfo`, `mbstring`)
- MySQL / MariaDB
- Web server (Laragon, XAMPP, Apache, Nginx, atau PHP built-in server)

## Cara Instalasi

1. **Letakkan proyek di direktori web server**
   Misalnya pada Laragon: `C:\laragon\www\TemuBarang`.

2. **Buat dan impor database**
   - Buka **phpMyAdmin** (atau jalankan lewat CLI MySQL).
   - Impor file `database.sql` — file ini akan otomatis membuat database `temubarang_db`, tabel `laporan_barang`, serta 12 data contoh.

3. **Sesuaikan konfigurasi database (opsional)**
   Pengaturan default di `config/database.php` mengikuti Laragon/XAMPP:
   - Host: `127.0.0.1`
   - Port: `3306`
   - Database: `temubarang_db`
   - User: `root`
   - Password: *(kosong)*

   Anda dapat mengubah konstanta di `config/database.php` atau mengatur variabel lingkungan:
   `TEMUBARANG_DB_HOST`, `TEMUBARANG_DB_PORT`, `TEMUBARANG_DB_NAME`, `TEMUBARANG_DB_USER`, `TEMUBARANG_DB_PASS`.

4. **Pastikan folder `uploads/` dapat ditulisi**
   Foto yang diunggah melalui formulir akan disimpan di folder `uploads/`.

5. **Jalankan aplikasi**
   - Via Laragon: buka `http://localhost/TemuBarang` (atau `http://temubarang.test`).
   - Via PHP built-in server:
     ```bash
     php -S 127.0.0.1:8000
     ```
     Lalu buka `http://127.0.0.1:8000` di browser.
