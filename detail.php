<?php
/**
 * HALAMAN DETAIL LAPORAN BARANG
 * Menampilkan informasi lengkap satu laporan beserta tombol hubungi pelapor via WhatsApp.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$pdo = koneksiDatabase();
$id = (int) ($_GET['id'] ?? 0);
$item = $id > 0 ? detailBarang($pdo, $id) : null;

if ($item === null) {
    http_response_code(404);
    $titulHalaman = 'Laporan Tidak Ditemukan - TemuBarang';
} else {
    $isHilang = ($item['jenis_laporan'] ?? '') === 'hilang';
    $aktifMenu = $isHilang ? 'hilang' : 'ditemukan';
    $titulHalaman = ($item['nama_barang'] ?? 'Detail Barang') . ' - TemuBarang';
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-5 bg-soft">
  <div class="container">
    <?php if ($item === null): ?>
      <div class="empty-state">
        <span class="empty-icon"><i class="bi bi-question-circle"></i></span>
        <h1 class="h4 fw-bold">Laporan tidak ditemukan</h1>
        <p class="text-muted-slate mb-3">
          Data laporan yang Anda cari mungkin sudah dihapus atau tautan tidak valid.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <a href="cari.php" class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari Barang</a>
          <a href="index.php" class="btn btn-outline-secondary">Kembali ke Beranda</a>
        </div>
      </div>
    <?php else: ?>
      <?php
      $isHilang = ($item['jenis_laporan'] ?? '') === 'hilang';
      $jenisLabel = JENIS_LAPORAN[$item['jenis_laporan'] ?? ''] ?? 'Laporan';
      $status = $item['status'] ?? 'aktif';
      $badge = STATUS_BADGE[$status] ?? STATUS_BADGE['aktif'];
      $statusLabel = STATUS_LABEL[$status] ?? 'Aktif';
      $foto = fotoLaporan($item['foto'] ?? null);
      $tanggalLabel = $isHilang ? 'Tanggal kehilangan' : 'Tanggal ditemukan';
      $lokasiLabel = $isHilang ? 'Lokasi kehilangan' : 'Lokasi ditemukan';
      $waUrl = urlWhatsApp((string) ($item['no_whatsapp'] ?? ''));
      $pesanWa = rawurlencode(
          'Halo ' . ($item['nama_pelapor'] ?? '') .
          ', saya melihat laporan TemuBarang (' . ($item['kode_laporan'] ?? '') .
          ') mengenai "' . ($item['nama_barang'] ?? '') . '".'
      );
      ?>

      <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
          <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
          <li class="breadcrumb-item">
            <a href="<?= $isHilang ? 'barang-hilang.php' : 'barang-ditemukan.php' ?>"><?= h($jenisLabel) ?></a>
          </li>
          <li class="breadcrumb-item active" aria-current="page"><?= h($item['nama_barang'] ?? '') ?></li>
        </ol>
      </nav>

      <div class="detail-card shadow-sm">
        <div class="row g-0">
          <div class="col-lg-5 bg-soft">
            <img src="<?= h($foto) ?>" alt="Foto <?= h($item['nama_barang'] ?? '') ?>" class="detail-image">
          </div>
          <div class="col-lg-7">
            <div class="detail-info">
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <span class="badge rounded-pill text-bg-light border fw-semibold">
                    <?= h($jenisLabel) ?>
                  </span>
                  <span class="badge-status <?= $badge ?>">
                    <span class="dot"></span><?= h($statusLabel) ?>
                  </span>
                </div>
                <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
                  Kode: <?= h($item['kode_laporan'] ?? '') ?>
                </span>
              </div>

              <h1 class="h2 fw-bold mb-3"><?= h($item['nama_barang'] ?? '') ?></h1>

              <div class="row g-3 mb-4">
                <div class="col-sm-6">
                  <div class="p-3 rounded-3 bg-soft border">
                    <div class="small text-muted-slate mb-1"><i class="bi bi-tag me-1 text-primary"></i> Kategori</div>
                    <div class="fw-semibold"><?= h($item['kategori'] ?? '') ?></div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="p-3 rounded-3 bg-soft border">
                    <div class="small text-muted-slate mb-1"><i class="bi bi-geo-alt me-1 text-primary"></i> <?= h($lokasiLabel) ?></div>
                    <div class="fw-semibold"><?= h($item['lokasi'] ?? '') ?></div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="p-3 rounded-3 bg-soft border">
                    <div class="small text-muted-slate mb-1"><i class="bi bi-calendar3 me-1 text-primary"></i> <?= h($tanggalLabel) ?></div>
                    <div class="fw-semibold"><?= h(formatTanggal((string) ($item['tanggal_kejadian'] ?? ''))) ?></div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="p-3 rounded-3 bg-soft border">
                    <div class="small text-muted-slate mb-1"><i class="bi bi-person me-1 text-primary"></i> Pelapor</div>
                    <div class="fw-semibold"><?= h($item['nama_pelapor'] ?? '') ?></div>
                  </div>
                </div>
              </div>

              <div class="mb-4">
                <h2 class="h6 fw-bold text-uppercase text-muted-slate mb-2">Deskripsi Barang</h2>
                <p class="mb-0"><?= nl2br(h($item['deskripsi'] ?? '')) ?></p>
              </div>

              <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                <a href="<?= h($waUrl . '?text=' . $pesanWa) ?>"
                   class="btn btn-success px-4"
                   target="_blank"
                   rel="noopener"
                   data-confirm-wa>
                  <i class="bi bi-whatsapp me-2"></i> Hubungi Pelapor via WhatsApp
                </a>
                <a href="<?= $isHilang ? 'barang-hilang.php' : 'barang-ditemukan.php' ?>"
                   class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= h('assets/js/script.js?v=3') ?>"></script>
</body>
</html>
