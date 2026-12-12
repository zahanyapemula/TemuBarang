<?php
/**
 * HALAMAN CARI BARANG
 * Pencarian & filter dari GET, diproses via cariBarang() (prepared statement).
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$pdo = koneksiDatabase();

$cari = trim((string) ($_GET['cari'] ?? ''));
$jenis = trim((string) ($_GET['jenis'] ?? ''));
$kategori = trim((string) ($_GET['kategori'] ?? ''));
$lokasi = trim((string) ($_GET['lokasi'] ?? ''));
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));

$filter = [
    'cari'     => $cari,
    'jenis'    => $jenis,
    'kategori' => $kategori,
    'lokasi'   => $lokasi,
];
$hasil = cariBarang($pdo, $filter, $halaman, 9);

// Menyimpan filter pada link paginasi agar tidak hilang.
$baseQuery = array_filter([
    'cari'     => $cari,
    'jenis'    => $jenis,
    'kategori' => $kategori,
    'lokasi'   => $lokasi,
], fn ($value) => $value !== '');

$urlWithPage = static function (int $page) use ($baseQuery): string {
    $params = $baseQuery;
    $params['halaman'] = $page;
    return 'cari.php?' . http_build_query($params);
};

$aktifMenu = 'cari';
$titulHalaman = 'Cari Barang - TemuBarang';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h1 class="h2 fw-bold mb-1">Cari Barang</h1>
      <p class="section-subtitle mb-0">Cari berdasarkan nama, kategori, jenis laporan, atau lokasi.</p>
    </div>

    <form class="card border-0 shadow-sm mb-4" method="get" action="cari.php">
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-3">
            <label for="cari" class="form-label">Nama / kata kunci barang</label>
            <input type="search" class="form-control" id="cari" name="cari" value="<?= h($cari) ?>"
                   placeholder="cth. Airpods, tas, buku" maxlength="100">
          </div>
          <div class="col-md-3">
            <label for="jenis" class="form-label">Jenis laporan</label>
            <select class="form-select" id="jenis" name="jenis" onchange="this.form.submit()">
              <option value="">Semua</option>
              <option value="hilang" <?= $jenis === 'hilang' ? 'selected' : '' ?>>Barang Hilang</option>
              <option value="ditemukan" <?= $jenis === 'ditemukan' ? 'selected' : '' ?>>Barang Ditemukan</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="kategori" class="form-label">Kategori</label>
            <select class="form-select" id="kategori" name="kategori" onchange="this.form.submit()">
              <option value="">Semua kategori</option>
              <?php foreach (KATEGORI as $kategoriItem): ?>
                <option value="<?= h($kategoriItem) ?>" <?= $kategori === $kategoriItem ? 'selected' : '' ?>>
                  <?= h($kategoriItem) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= h($lokasi) ?>"
                   placeholder="cth. Gedung Teknik" maxlength="255">
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
          <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button>
          <a href="cari.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
        </div>
      </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <p class="text-muted-slate mb-0 small">
        <?php if ($hasil['total'] === 0): ?>
          Tidak ada hasil untuk filter saat ini.
        <?php else: ?>
          Menampilkan <?= number_format(count($hasil['data']), 0, ',', '.') ?> dari
          <?= number_format($hasil['total'], 0, ',', '.') ?> laporan
          <?php if ($hasil['totalHalaman'] > 1): ?>
            (halaman <?= (int) $hasil['halaman'] ?> dari <?= (int) $hasil['totalHalaman'] ?>)
          <?php endif; ?>.
        <?php endif; ?>
      </p>
      <?php if ($cari !== '' || $jenis !== '' || $kategori !== '' || $lokasi !== ''): ?>
        <span class="badge text-bg-light border">
          Filter aktif: <?= h($cari !== '' ? '"' . $cari . '"' : '') ?>
          <?= h(JENIS_LAPORAN[$jenis] ?? '') ?>
          <?= h($kategori !== '' ? $kategori : '') ?>
          <?= h($lokasi !== '' ? 'lokasi: ' . $lokasi : '') ?>
        </span>
      <?php endif; ?>
    </div>

    <?php if ($hasil['data'] === []): ?>
      <div class="empty-state">
        <span class="empty-icon"><i class="bi bi-search"></i></span>
        <h2 class="h4 fw-bold">Barang tidak ditemukan</h2>
        <p class="text-muted-slate mb-3">
          Coba kata kunci yang lebih umum, hapus salah satu filter, atau laporkan barang yang hilang/ditemukan.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <a href="cari.php" class="btn btn-outline-primary"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
          <a href="lapor.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Laporkan Barang</a>
        </div>
      </div>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($hasil['data'] as $laporan): ?>
          <?php $item = $laporan; require __DIR__ . '/includes/item-card.php'; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($hasil['totalHalaman'] > 1): ?>
        <nav aria-label="Paginasi hasil pencarian" class="mt-4">
          <ul class="pagination justify-content-center">
            <li class="page-item <?= $hasil['halaman'] <= 1 ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= h($urlWithPage($hasil['halaman'] - 1)) ?>"><i class="bi bi-chevron-left"></i></a>
            </li>
            <?php for ($i = 1; $i <= $hasil['totalHalaman']; $i++): ?>
              <li class="page-item <?= $i === $hasil['halaman'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= h($urlWithPage($i)) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= $hasil['halaman'] >= $hasil['totalHalaman'] ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= h($urlWithPage($hasil['halaman'] + 1)) ?>"><i class="bi bi-chevron-right"></i></a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= h('assets/js/script.js?v=3') ?>"></script>
</body>
</html>
