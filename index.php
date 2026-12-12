<?php
/**
 * HALAMAN BERANDA
 * Statistik & data terbaru diambil langsung dari database.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$pdo = koneksiDatabase();
$statistik = hitungStatistik($pdo);
$terbaruHilang = laporanTerbaru($pdo, 'hilang', 4);
$terbaruDitemukan = laporanTerbaru($pdo, 'ditemukan', 4);
$kategoriList = KATEGORI;

$aktifMenu = 'beranda';
$titulHalaman = 'Beranda - TemuBarang';
require __DIR__ . '/includes/header.php';
?>

<!-- ==================== HERO ==================== -->
<section class="hero py-5">
  <canvas id="heroBgCanvas" class="hero-bg-canvas" aria-hidden="true"></canvas>
  <div class="hero-vignette" aria-hidden="true"></div>
  <div class="container position-relative">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="hero-badge mb-3"><i class="bi bi-megaphone"></i> Sistem pelaporan barang kampus</span>
        <h1 class="hero-title mb-3">
          Barang Hilang? Temukan Kembali di Sini.
        </h1>
        <p class="hero-text lead-slate mb-4">
          TemuBarang membantu Anda melaporkan barang yang hilang atau ditemukan dengan cepat,
          lalu melacaknya di satu tempat. Tanpa perlu akun, tanpa ribet — cukup isi formulir.
        </p>

        <form class="search-box mb-4" action="cari.php" method="get" role="search">
          <label for="heroCari" class="form-label fw-semibold">Cari barang</label>
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control border-start-0" id="heroCari" name="cari"
                   placeholder="cth. Airpods, tas ransel, buku..." maxlength="100" required>
            <button class="btn btn-primary px-4" type="submit">Cari Barang</button>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="barang-hilang.php" class="btn btn-outline-primary btn-sm">
              <i class="bi bi-search me-1"></i> Lihat Barang Hilang
            </a>
            <a href="barang-ditemukan.php" class="btn btn-outline-success btn-sm">
              <i class="bi bi-check2-circle me-1"></i> Lihat Barang Ditemukan
            </a>
          </div>
        </form>

        <a href="lapor.php" class="btn btn-brand btn-lg px-4">
          <i class="bi bi-plus-lg me-2"></i> Laporkan Barang
        </a>
      </div>

      <div class="col-lg-6">
        <div class="hero-card text-center">
          <i class="bi bi-search-heart display-5 text-primary mb-2"></i>
          <h2 class="h4 fw-bold mb-1">Cepat, mudah, dan tanpa login</h2>
          <p class="text-muted-slate mb-3">
            Laporkan dalam kurang dari 2 menit. Data tersimpan aman di database
            dan siap ditampilkan di halaman pencarian.
          </p>
          <div class="row g-2 text-start">
            <div class="col-6">
              <div class="border rounded-3 p-3 h-100">
                <div class="fw-bold text-primary"><?= number_format($statistik['total'], 0, ',', '.') ?></div>
                <div class="small text-muted-slate">Total laporan</div>
              </div>
            </div>
            <div class="col-6">
              <div class="border rounded-3 p-3 h-100">
                <div class="fw-bold text-success"><?= number_format($statistik['selesai'], 0, ',', '.') ?></div>
                <div class="small text-muted-slate">Laporan selesai</div>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <a href="barang-ditemukan.php" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-inbox me-1"></i> Barang ditemukan baru
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== STATISTIK ==================== -->
<section class="py-5 border-soft bg-white">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="h3 fw-bold section-title">Statistik TemuBarang</h2>
      <p class="section-subtitle">Angka di bawah diambil langsung dari database.</p>
    </div>
    <div class="row g-3">
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-exclamation-triangle"></i></div>
          <div class="stat-number" data-count-to="<?= (int) $statistik['hilang'] ?>"><?= (int) $statistik['hilang'] ?></div>
          <div class="text-muted-slate small">Laporan barang hilang</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-search"></i></div>
          <div class="stat-number" data-count-to="<?= (int) $statistik['ditemukan'] ?>"><?= (int) $statistik['ditemukan'] ?></div>
          <div class="text-muted-slate small">Laporan barang ditemukan</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-warning-subtle text-warning-emphasis mb-2"><i class="bi bi-check2-circle"></i></div>
          <div class="stat-number" data-count-to="<?= (int) $statistik['selesai'] ?>"><?= (int) $statistik['selesai'] ?></div>
          <div class="text-muted-slate small">Laporan selesai</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-secondary-subtle text-secondary-emphasis mb-2"><i class="bi bi-collection"></i></div>
          <div class="stat-number" data-count-to="<?= (int) $statistik['total'] ?>"><?= (int) $statistik['total'] ?></div>
          <div class="text-muted-slate small">Total laporan</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== KATEGORI ==================== -->
<section class="py-5 bg-soft">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="h3 fw-bold section-title">Kategori Barang</h2>
      <p class="section-subtitle">Pilih kategori untuk menyaring laporan.</p>
    </div>
    <div class="row g-3">
      <?php foreach ($kategoriList as $kategori): ?>
        <?php
        $urlCari = 'cari.php?' . http_build_query([
            'kategori' => $kategori,
            'jenis'    => '',
        ]);
        ?>
        <div class="col-6 col-lg-4">
          <a class="category-card" href="<?= h($urlCari) ?>">
            <span class="cat-icon"><i class="bi bi-box"></i></span>
            <span>
              <span class="d-block fw-semibold"><?= h($kategori) ?></span>
              <span class="small text-muted-slate">Lihat laporan</span>
            </span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
/** Mencetak blok laporan terbaru. */
function tampilkanLaporanTerbaru(array $daftarLaporan, string $judul, string $subJudul): void
{
    ?>
    <div class="text-center mb-4">
      <h2 class="h3 fw-bold section-title"><?= h($judul) ?></h2>
      <p class="section-subtitle"><?= h($subJudul) ?></p>
    </div>
    <?php if ($daftarLaporan === []): ?>
      <div class="empty-state">
        <span class="empty-icon"><i class="bi bi-inbox"></i></span>
        <h3 class="h5 fw-bold">Belum ada laporan <?= h($judul) ?></h3>
        <p class="text-muted-slate mb-3">Jadilah orang pertama yang melaporkan.</p>
        <a href="lapor.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Laporkan Barang</a>
      </div>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-sm-2 g-3">
        <?php foreach ($daftarLaporan as $laporan): ?>
          <?php require __DIR__ . '/includes/item-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4">
        <a href="<?= $judul === 'Barang Hilang Terbaru' ? 'barang-hilang.php' : 'barang-ditemukan.php' ?>"
           class="btn btn-outline-primary">Lihat semua</a>
      </div>
    <?php endif;
}
?>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <?php tampilkanLaporanTerbaru($terbaruHilang, 'Barang Hilang Terbaru', 'Laporan hilang terakhir yang masuk.'); ?>
      </div>
      <div class="col-lg-6">
        <?php tampilkanLaporanTerbaru($terbaruDitemukan, 'Barang Ditemukan Terbaru', 'Laporan barang ditemukan terakhir yang masuk.'); ?>
      </div>
    </div>
  </div>
</section>

<!-- ==================== CARA KERJA ==================== -->
<section class="py-5 bg-soft">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="h3 fw-bold section-title">Cara Kerja</h2>
      <p class="section-subtitle">Tiga langkah sederhana, tanpa akun.</p>
    </div>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-number mb-3">1</span>
          <h3 class="h5 fw-bold">Laporkan Barang</h3>
          <p class="text-muted-slate small mb-0">
            Isi nama barang, kategori, lokasi, tanggal, deskripsi, dan kontak WhatsApp.
            Boleh lengkap dengan foto (maksimal 2 MB).
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-number mb-3">2</span>
          <h3 class="h5 fw-bold">Cari Informasi Barang</h3>
          <p class="text-muted-slate small mb-0">
            Gunakan halaman Cari Barang untuk memfilter nama, kategori, jenis laporan,
            dan lokasi. Buka detail untuk melihat kode laporan.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="step-card">
          <span class="step-number mb-3">3</span>
          <h3 class="h5 fw-bold">Hubungi Pelapor</h3>
          <p class="text-muted-slate small mb-0">
            Pada halaman detail, klik tombol WhatsApp untuk menghubungi pelapor
            (konfirmasi muncul sebelum chat terbuka).
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= h($jsPath) ?>"></script>
</body>
</html>
