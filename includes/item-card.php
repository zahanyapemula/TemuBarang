<?php
/**
 * Kartu satu laporan barang.
 * Butuh variabel: $laporan (array dari tabel laporan_barang)
 * Dan opsi: $showTanggalLabel (label "Tanggal kehilangan"/"Tanggal ditemukan")
 */
$item = $laporan ?? null;
if (!is_array($item)) {
    return;
}

$isHilang = ($item['jenis_laporan'] ?? '') === 'hilang';
$tanggalLabel = $isHilang ? 'Tanggal kehilangan' : 'Tanggal ditemukan';
$locasiLabel = $isHilang ? 'Lokasi kehilangan' : 'Lokasi ditemukan';
$foto = fotoLaporan($item['foto'] ?? null);
$badge = STATUS_BADGE[$item['status'] ?? 'aktif'] ?? STATUS_BADGE['aktif'];
$statusLabel = STATUS_LABEL[$item['status'] ?? 'aktif'] ?? 'Aktif';
$kategori = $item['kategori'] ?? '';
$nama = $item['nama_barang'] ?? '';
$kode = $item['kode_laporan'] ?? '';
$lokasi = $item['lokasi'] ?? '';
$tanggal = $item['tanggal_kejadian'] ?? '';
$deskripsi = $item['deskripsi'] ?? '';
?>
<div class="col">
  <article class="item-card">
    <a href="detail.php?id=<?= (int) $item['id'] ?>" class="text-decoration-none">
      <img src="<?= h($foto) ?>" class="item-thumb" alt="Foto <?= h($nama) ?>" loading="lazy">
    </a>
    <div class="item-body">
      <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
        <span class="badge rounded-pill text-bg-light border small fw-semibold">
          <?= h(JENIS_LAPORAN[$item['jenis_laporan'] ?? ''] ?? 'Laporan') ?>
        </span>
        <span class="badge-status <?= $badge ?>">
          <span class="dot"></span><?= h($statusLabel) ?>
        </span>
      </div>
      <a href="detail.php?id=<?= (int) $item['id'] ?>" class="item-title text-decoration-none d-block mb-1"><?= h($nama) ?></a>
      <p class="item-meta mb-1"><i class="bi bi-tag"></i><?= h($kategori) ?></p>
      <p class="item-meta mb-1"><i class="bi bi-geo-alt"></i><?= h($lokasi) ?></p>
      <p class="item-meta mb-2"><i class="bi bi-calendar3"></i><?= h($tanggalLabel) ?>: <?= h(formatTanggal($tanggal)) ?></p>
      <p class="small text-slate mb-3 flex-grow-1">
        <?= h(mb_strlen($deskripsi) > 160 ? mb_substr($deskripsi, 0, 160) . '…' : $deskripsi) ?>
      </p>
      <div class="d-flex justify-content-between align-items-center mt-auto">
        <span class="small text-muted-slate"><?= h($kode) ?></span>
        <a href="detail.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline-primary btn-sm">
          Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </article>
</div>
