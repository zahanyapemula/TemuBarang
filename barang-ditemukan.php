<?php
/**
 * HALAMAN BARANG DITEMUKAN - semua laporan jenis "ditemukan" dengan paginasi.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$pdo = koneksiDatabase();
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$hasil = cariBarang($pdo, ['jenis' => 'ditemukan'], $halaman, 9);

$aktifMenu = 'ditemukan';
$titulHalaman = 'Barang Ditemukan - TemuBarang';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5 bg-soft">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <h1 class="h2 fw-bold mb-1">Barang Ditemukan</h1>
        <p class="text-muted-slate mb-0">
          <?= number_format($hasil['total'], 0, ',', '.') ?> laporan barang ditemukan tersimpan di database.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="lapor.php?jenis=ditemukan" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Laporkan Barang Ditemukan</a>
      </div>
    </div>
  </div>
</section>

<section class="py-4 pb-5">
  <div class="container">
    <?php if ($hasil['data'] === []): ?>
      <div class="empty-state">
        <span class="empty-icon"><i class="bi bi-check2-circle"></i></span>
        <h2 class="h4 fw-bold">Belum ada laporan barang ditemukan</h2>
        <p class="text-muted-slate mb-3">Temukan barang? Laporkan di sini agar pemilik bisa menghubungi Anda.</p>
        <a href="lapor.php?jenis=ditemukan" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Laporkan Barang Ditemukan</a>
      </div>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($hasil['data'] as $laporan): ?>
          <?php $item = $laporan; require __DIR__ . '/includes/item-card.php'; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($hasil['totalHalaman'] > 1): ?>
        <nav aria-label="Paginasi laporan ditemukan" class="mt-4">
          <ul class="pagination justify-content-center">
            <li class="page-item <?= $hasil['halaman'] <= 1 ? 'disabled' : '' ?>">
              <a class="page-link" href="?halaman=<?= $hasil['halaman'] - 1 ?>"><i class="bi bi-chevron-left"></i></a>
            </li>
            <?php for ($i = 1; $i <= $hasil['totalHalaman']; $i++): ?>
              <li class="page-item <?= $i === $hasil['halaman'] ? 'active' : '' ?>">
                <a class="page-link" href="?halaman=<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= $hasil['halaman'] >= $hasil['totalHalaman'] ? 'disabled' : '' ?>">
              <a class="page-link" href="?halaman=<?= $hasil['halaman'] + 1 ?>"><i class="bi bi-chevron-right"></i></a>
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
