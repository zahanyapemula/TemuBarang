-- ============================================================
-- TemuBarang - Database Schema & Data Contoh
-- Database: temubarang_db
-- Engine: InnoDB, charset: utf8mb4
-- Cara import: buka phpMyAdmin -> pilih database temubarang_db
--               -> tab Import -> pilih file database.sql -> Go
-- (Jika database belum ada, jalankan bagian CREATE DATABASE dulu)
-- ============================================================

CREATE DATABASE IF NOT EXISTS temubarang_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE temubarang_db;

-- ------------------------------------------------------------
-- Tabel utama laporan barang
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS laporan_barang (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode_laporan VARCHAR(30) NOT NULL,
  jenis_laporan ENUM('hilang','ditemukan') NOT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  lokasi VARCHAR(255) NOT NULL,
  tanggal_kejadian DATE NOT NULL,
  deskripsi TEXT NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  nama_pelapor VARCHAR(100) NOT NULL,
  no_whatsapp VARCHAR(20) NOT NULL,
  status ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kode_laporan (kode_laporan),
  KEY idx_jenis (jenis_laporan),
  KEY idx_status (status),
  KEY idx_tanggal (tanggal_kejadian),
  KEY idx_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Data contoh (minimal 10 data, variasi jenis & kategori)
-- Foto menggunakan gambar bawaan di assets/images (foto-barang-*).
-- Kode laporan dibuat seragam dengan generateKodeLaporan() (TAMBARH-NNN).
-- ------------------------------------------------------------
INSERT INTO laporan_barang
  (kode_laporan, jenis_laporan, nama_barang, kategori, lokasi, tanggal_kejadian, deskripsi, foto, nama_pelapor, no_whatsapp, status, created_at)
VALUES
  ('TAMBARH-001', 'hilang', 'Airpods Pro 2', 'Elektronik', 'Gedung Teknik, Lantai 2', '2026-12-03',
   'Airpods Pro 2 warna putih hilang bersama casingnya. Dilihat terakhir di lobi gedung teknik pukul 09.00 WIB. Mungkin tertinggal di dekat area parkir.',
   'foto-barang-1.jpg', 'Budi Pratama', '081234567890', 'aktif', '2026-12-03 10:15:00'),
  ('TAMBARD-001', 'ditemukan', 'Airpods Pro 2', 'Elektronik', 'Lantai 1 Rektorat', '2026-12-04',
   'Satu set Airpods ditemukan di meja lobi Rektorat. Diserahkan ke panitia keamanan kampus untuk dihubungi pemiliknya.',
   'foto-barang-2.jpg', 'Siti Rahmawati', '081398765432', 'aktif', '2026-12-04 13:40:00'),
  ('TAMBARH-002', 'hilang', 'Buku Teks Algoritma', 'Dokumen', 'Fakultas Sains, Ruang 305', '2026-11-28',
   'Buku teks Algoritma dan Pemrograman (edisi 3) hilang saat proses praktikum. Sering dibawa di dalam tas cokelat.',
   'foto-barang-3.jpg', 'Andi Wijaya', '082111222333', 'aktif', '2026-11-28 15:05:00'),
  ('TAMBARD-002', 'ditemukan', 'Kunci Darurat Motor', 'Lainnya', 'Area Parkir Besar', '2026-12-01',
   'Sebuah kunci darurat motor beserta gembok ditemukan di area parkir. Diserahkan ke pos keamanan.',
   'foto-barang-4.jpg', 'Dewi Lestari', '081277766655', 'selesai', '2026-12-01 08:20:00'),
  ('TAMBARH-003', 'hilang', 'Tas Ransel Kulit Hitam', 'Tas dan Dompet', 'Gedung Perkuliahan, Lantai 1', '2026-12-06',
   'Tas ransel kulit hitam berisi buku dan dompet hilang dari kursi dekat pintu masuk gedung perkuliahan.',
   'foto-barang-5.jpg', 'Fajar Ramadhan', '085712345678', 'aktif', '2026-12-06 11:30:00'),
  ('TAMBARD-003', 'ditemukan', 'Tas Ransel Kulit Hitam', 'Tas dan Dompet', 'Lobby Kantin Sekolah', '2026-12-07',
   'Tas ransel kulit hitam ditemukan di dekat kantin. Isi belum diketahui, namun ada buku catatan di dalamnya.',
   'foto-barang-5.jpg', 'Rina Kartika', '081355544433', 'aktif', '2026-12-07 12:10:00'),
  ('TAMBARH-004', 'hilang', 'Jam Tangan Wanita', 'Aksesori', 'Kantin Alamanda', '2026-12-02',
   'Jam tangan wanita dengan strap biru hilang dari loker kantin. Safety pin kecil juga ikut hilang.',
   'foto-barang-6.jpg', 'Citra Dewi', '081200011122', 'aktif', '2026-12-02 14:50:00'),
  ('TAMBARD-004', 'ditemukan', 'Kartu Uas Elektronika', 'Dokumen', 'Laboratorium Elektronika', '2026-11-25',
   'Satu berkas tugas bernama "Kartu Uas Elektronika" tertinggal di meja laboratorium. Dititipkan ke staf laboratorium.',
   'foto-barang-7.jpg', 'Muhammad Iqbal', '085799988877', 'aktif', '2026-11-25 16:25:00'),
  ('TAMBARH-005', 'hilang', 'Gelas Kaca Minuman', 'Lainnya', 'Kantin Alamanda', '2026-12-08',
   'Gelas kaca bermotif logo kampus terpisah dari meja kantin. Mungkin jatuh dan terkubur di sela kursi.',
   'foto-barang-8.jpg', 'Novita Sari', '081244455566', 'selesai', '2026-12-08 13:00:00'),
  ('TAMBARD-005', 'ditemukan', 'Gelas Kaca Minuman', 'Lainnya', 'Kantin Alamanda', '2026-12-08',
   'Sebuah gelas kaca dengan logo kampus ditemukan di meja kantin, tersegel dengan kain kuning.',
   'foto-barang-8.jpg', 'Yoga Pratama', '081322233344', 'aktif', '2026-12-08 13:05:00'),
  ('TAMBARH-006', 'hilang', 'Tas Perpustakaan', 'Tas dan Dompet', 'Ruang Tunggu Perpustakaan', '2026-11-30',
   'Tas perambatan latar kuning dengan gulungan selotip hilang dari ruang tunggu perpustakaan pukul 16.00.',
   'foto-barang-9.jpg', 'Maya Sari', '081188899900', 'aktif', '2026-11-30 16:40:00'),
  ('TAMBARD-006', 'ditemukan', 'Laptop Dell Inspiron 15', 'Elektronik', 'Ruang Buka IT Service Desk', '2026-12-09',
   'Laptop Dell Inspiron 15 ditemukan di ruang buka IT Service Desk. Disimpan aman sampai pemiliknya datang.',
   'foto-barang-10.jpg', 'Fandi Hermawan', '081377788899', 'selesai', '2026-12-09 09:10:00');
