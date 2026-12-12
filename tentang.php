<?php
/**
 * HALAMAN TENTANG KAMI
 * Informasi mengenai platform TemuBarang dan cara penggunaannya.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$aktifMenu = 'tentang';
$titulHalaman = 'Tentang Kami - TemuBarang';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5 about-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="hero-badge mb-3"><i class="bi bi-info-circle"></i> Tentang TemuBarang</span>
      <h1 class="h2 fw-bold mb-2">Menghubungkan Pemilik dan Penemu Barang di Kampus</h1>
      <p class="section-subtitle mx-auto" style="max-width: 60ch;">
        TemuBarang adalah sistem informasi pelaporan barang hilang dan ditemukan yang dirancang sederhana,
        cepat, dan terbuka tanpa kewajiban membuat akun.
      </p>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="about-card">
          <div class="feature-icon mb-3"><i class="bi bi-lightning-charge"></i></div>
          <h2 class="h5 fw-bold">Cepat &amp; Tanpa Login</h2>
          <p class="text-muted-slate small mb-0">
            Siapa pun di lingkungan kampus dapat langsung melaporkan barang hilang atau ditemukan dalam hitungan menit
            tanpa perlu registrasi atau kata sandi.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="about-card">
          <div class="feature-icon mb-3"><i class="bi bi-funnel"></i></div>
          <h2 class="h5 fw-bold">Pencarian Terstruktur</h2>
          <p class="text-muted-slate small mb-0">
            Laporan dikelompokkan berdasarkan jenis (hilang/ditemukan), kategori, lokasi, serta dilengkapi kode laporan unik
            untuk memudahkan pencocokan.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="about-card">
          <div class="feature-icon mb-3"><i class="bi bi-shield-check"></i></div>
          <h2 class="h5 fw-bold">Kontak Langsung Aman</h2>
          <p class="text-muted-slate small mb-0">
            Koordinasi pengembalian barang dilakukan langsung melalui tautan WhatsApp pelapor dengan dialog konfirmasi
            sebelum membuka aplikasi chat.
          </p>
        </div>
      </div>
    </div>

    <div class="about-card p-4 p-md-5 text-center">
      <h2 class="h4 fw-bold mb-2">Kehilangan atau Menemukan Sesuatu?</h2>
      <p class="text-muted-slate mb-4">
        Bantu sesama warga kampus dengan melaporkan barang yang Anda temukan, atau cari barang Anda yang hilang sekarang.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="lapor.php" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-1"></i> Laporkan Barang</a>
        <a href="cari.php" class="btn btn-outline-primary px-4"><i class="bi bi-search me-1"></i> Cari Barang</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= h('assets/js/script.js?v=3') ?>"></script>
</body>
</html>
