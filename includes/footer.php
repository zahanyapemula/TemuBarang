<?php
/**
 * Footer global (tanpa data dinamis, tetap menggunakan link yang benar-benar ada).
 */
?>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4 footer-grid">
      <div class="col-lg-4">
        <a class="footer-brand" href="index.php">
          <span class="brand-badge"><i class="bi bi-search-heart"></i></span>
          <span class="brand-text">Temu<strong>Barang</strong></span>
        </a>
        <p class="footer-desc mt-3">
          Sistem informasi pelaporan barang hilang dan barang ditemukan di lingkungan kampus.
          Satu tempat, cepat ditemukan, dan mudah dilaporkan tanpa perlu akun.
        </p>
      </div>

      <div class="col-6 col-lg-2">
        <h6 class="footer-title">Navigasi</h6>
        <ul class="footer-links">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="cari.php">Cari Barang</a></li>
          <li><a href="barang-hilang.php">Barang Hilang</a></li>
          <li><a href="barang-ditemukan.php">Barang Ditemukan</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h6 class="footer-title">Layanan</h6>
        <ul class="footer-links">
          <li><a href="lapor.php">Laporkan Barang</a></li>
          <li><a href="cari.php">Cari Laporan</a></li>
          <li><a href="tentang.php">Tentang Kami</a></li>
        </ul>
      </div>

      <div class="col-12 col-lg-3">
        <h6 class="footer-title">Kontak</h6>
        <ul class="footer-links">
          <li><a href="mailto:info@temubarang.ac.id"><i class="bi bi-envelope me-1"></i> info@temubarang.ac.id</a></li>
          <li><a href="https://wa.me/6281234567890" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i> 0812-3456-7890</a></li>
        </ul>
      </div>
    </div>

    <hr class="footer-divider">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <p class="footer-copy mb-0">&copy; <?= date('Y') ?> TemuBarang. Dibuat untuk tugas Pemrograman Web.</p>
      <p class="footer-copy mb-0">Tanpa login &bull; Tanpa data pribadi sensitif</p>
    </div>
  </div>
</footer>
