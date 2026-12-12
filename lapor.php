<?php
/**
 * HALAMAN LAPOR BARANG
 * - Menangani POST: cek CSRF -> validasi server -> simpan foto -> INSERT ke DB
 * - Batas pengiriman per sesi (anti-spam) dan notifikasi sukses/gagal.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$pdo = koneksiDatabase();

$jenisDefault = ($_GET['jenis'] ?? 'hilang') === 'ditemukan' ? 'ditemukan' : 'hilang';
$errors = [];
$nilai = [
    'jenis_laporan' => $jenisDefault,
    'nama_barang'   => '',
    'kategori'      => '',
    'lokasi'        => '',
    'tanggal'       => date('Y-m-d'),
    'deskripsi'     => '',
    'nama_pelapor'  => '',
    'no_whatsapp'   => '',
];
$pesan = '';
$kodeBaru = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST;

    /* 1) Proteksi CSRF */
    if (!csrfValid()) {
        http_response_code(403);
        $errors['form'] = 'Sesi/formular tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (!bolehKirimLaporan($pdo, $_SERVER['REMOTE_ADDR'] ?? '')) {
        $errors['form'] = 'Terlalu banyak laporan dikirim dalam 10 menit terakhir. Coba lagi setelah beberapa saat.';
    } else {
        /* 2) Validasi server + validasi foto (termasuk upload) */
        $hasilValidasi = validasiLaporan($input, $_FILES);
        $errors = $hasilValidasi['errors'];
        $nilai = $hasilValidasi['nilai'];

        if ($errors === []) {
            /* 3) Simpan ke database */
            try {
                $disimpan = simpanLaporan($pdo, $nilai);
                catatPengiriman($pdo);

                // Redirect PRG (Post/Redirect/Get) supaya F5 tidak mengirim ulang.
                $_SESSION['flash'] = [
                    'type'    => 'success',
                    'message' => 'Laporan berhasil dikirim! Kode laporan Anda: <strong>' . h($disimpan['kode_laporan']) . '</strong>.',
                ];
                header('Location: detail.php?id=' . $disimpan['id'], true, 303);
                exit;
            } catch (PDOException $e) {
                error_log('[TemuBarang] Gagal simpan laporan: ' . $e->getMessage());
                $errors['form'] = 'Gagal menyimpan laporan ke database. Coba lagi beberapa saat.';
            }
        }
    }
}

$aktifMenu = 'lapor';
$titulHalaman = 'Laporkan Barang - TemuBarang';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5 form-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">
        <h1 class="h2 fw-bold mb-1">Laporkan Barang</h1>
        <p class="text-muted-slate mb-4">
          Isi formulir di bawah. Semua field bertanda <span class="text-danger">*</span> wajib diisi.
          Tanpa perlu akun — laporan langsung tersimpan di database.
        </p>

        <?php if (isset($errors['form'])): ?>
          <div class="alert alert-soft-error" role="alert"><?= $errors['form'] ?></div>
        <?php endif; ?>

        <div class="card form-card">
          <div class="card-body p-4 p-md-5">
            <form method="post" action="lapor.php" enctype="multipart/form-data" id="formLaporan" novalidate>
              <?= hiddenCsrf() ?>

              <!-- Jenis laporan -->
              <div class="mb-4">
                <span class="form-label d-block mb-2">Jenis laporan <span class="text-danger">*</span></span>
                <div class="laporan-type" role="radiogroup" aria-label="Jenis laporan">
                  <div class="type-option">
                    <input type="radio" class="btn-check" name="jenis_laporan" value="hilang"
                           id="jenisHilang" <?= $nilai['jenis_laporan'] === 'hilang' ? 'checked' : '' ?>>
                    <label for="jenisHilang" class="btn-type <?= $nilai['jenis_laporan'] === 'hilang' ? 'is-active' : '' ?>">
                      <span class="type-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                      <span class="type-icon"><i class="bi bi-exclamation-triangle text-danger"></i></span>
                      <span class="d-block fw-semibold type-text">Barang Hilang</span>
                      <small class="d-block">Saya kehilangan barang.</small>
                    </label>
                  </div>
                  <div class="type-option">
                    <input type="radio" class="btn-check" name="jenis_laporan" value="ditemukan"
                           id="jenisDitemukan" <?= $nilai['jenis_laporan'] === 'ditemukan' ? 'checked' : '' ?>>
                    <label for="jenisDitemukan" class="btn-type <?= $nilai['jenis_laporan'] === 'ditemukan' ? 'is-active' : '' ?>">
                      <span class="type-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                      <span class="type-icon"><i class="bi bi-check2-circle text-success"></i></span>
                      <span class="d-block fw-semibold type-text">Barang Ditemukan</span>
                      <small class="d-block">Saya menemukan barang orang lain.</small>
                    </label>
                  </div>
                </div>
                <?php if (isset($errors['jenis_laporan'])): ?>
                  <div class="field-error mt-2"><?= h($errors['jenis_laporan']) ?></div>
                <?php endif; ?>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nama_barang" class="form-label">Nama barang <span class="text-danger">*</span></label>
                  <input type="text" class="form-control <?= isset($errors['nama_barang']) ? 'is-invalid' : '' ?>"
                         id="nama_barang" name="nama_barang" maxlength="50"
                         value="<?= h($nilai['nama_barang']) ?>" required
                         placeholder="cth. Airpods Pro 2">
                  <div class="form-text">Minimal 3, maksimal 50 karakter.</div>
                  <?php if (isset($errors['nama_barang'])): ?>
                    <div class="field-error"><?= h($errors['nama_barang']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="kategori" class="form-label">Kategori barang <span class="text-danger">*</span></label>
                  <select class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>"
                          id="kategori" name="kategori" required>
                    <option value="">-- Pilih kategori --</option>
                    <?php foreach (KATEGORI as $kategoriItem): ?>
                      <option value="<?= h($kategoriItem) ?>" <?= $nilai['kategori'] === $kategoriItem ? 'selected' : '' ?>>
                        <?= h($kategoriItem) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <?php if (isset($errors['kategori'])): ?>
                    <div class="field-error"><?= h($errors['kategori']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="lokasi" class="form-label">
                    Lokasi <?= $nilai['jenis_laporan'] === 'hilang' ? 'kehilangan' : 'penemuan' ?> <span class="text-danger">*</span>
                  </label>
                  <input type="text" class="form-control <?= isset($errors['lokasi']) ? 'is-invalid' : '' ?>"
                         id="lokasi" name="lokasi" maxlength="255"
                         value="<?= h($nilai['lokasi']) ?>" required
                         placeholder="cth. Gedung Teknik, Lantai 2">
                  <?php if (isset($errors['lokasi'])): ?>
                    <div class="field-error"><?= h($errors['lokasi']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="tanggal_kejadian" class="form-label">
                    Tanggal <?= $nilai['jenis_laporan'] === 'hilang' ? 'kehilangan' : 'penemuan' ?> <span class="text-danger">*</span>
                  </label>
                  <input type="date" class="form-control <?= isset($errors['tanggal_kejadian']) ? 'is-invalid' : '' ?>"
                         id="tanggal_kejadian" name="tanggal_kejadian"
                         value="<?= h($nilai['tanggal']) ?>" required
                         max="<?= date('Y-m-d') ?>">
                  <div class="form-text">Tanggal tidak boleh masa depan.</div>
                  <?php if (isset($errors['tanggal_kejadian'])): ?>
                    <div class="field-error"><?= h($errors['tanggal_kejadian']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-12">
                  <label for="deskripsi" class="form-label">Deskripsi barang <span class="text-danger">*</span></label>
                  <textarea class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>"
                            id="deskripsi" name="deskripsi" rows="4" maxlength="2000" required
                            placeholder="Ciri-ciri barang, kondisi, penemuan/kehilangan terakhir, dll."><?= h($nilai['deskripsi']) ?></textarea>
                  <?php if (isset($errors['deskripsi'])): ?>
                    <div class="field-error"><?= h($errors['deskripsi']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="nama_pelapor" class="form-label">Nama pelapor <span class="text-danger">*</span></label>
                  <input type="text" class="form-control <?= isset($errors['nama_pelapor']) ? 'is-invalid' : '' ?>"
                         id="nama_pelapor" name="nama_pelapor" maxlength="100"
                         value="<?= h($nilai['nama_pelapor']) ?>" required
                         placeholder="cth. Budi Pratama">
                  <?php if (isset($errors['nama_pelapor'])): ?>
                    <div class="field-error"><?= h($errors['nama_pelapor']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="no_whatsapp" class="form-label">Nomor WhatsApp pelapor <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control <?= isset($errors['no_whatsapp']) ? 'is-invalid' : '' ?>"
                         id="no_whatsapp" name="no_whatsapp" maxlength="20"
                         value="<?= h($nilai['no_whatsapp']) ?>" required
                         placeholder="081234567890">
                  <div class="form-text">Contoh: 081234567890 (8-15 digit angka).</div>
                  <?php if (isset($errors['no_whatsapp'])): ?>
                    <div class="field-error"><?= h($errors['no_whatsapp']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-12">
                  <label for="foto" class="form-label">Foto barang (opsional)</label>
                  <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <div class="flex-grow-1">
                      <input type="file" class="form-control <?= isset($errors['foto']) ? 'is-invalid' : '' ?>" id="foto" name="foto"
                             accept="image/jpeg,image/png,image/webp">
                      <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                      <?php if (isset($errors['foto'])): ?>
                        <div class="field-error"><?= h($errors['foto']) ?></div>
                      <?php endif; ?>
                    </div>
                    <img id="previewFoto" src="assets/images/placeholder.svg" alt="Pratinjau foto"
                         class="img-thumbnail flex-shrink-0" style="width: 140px; height: 96px; object-fit: cover;">
                  </div>
                </div>
              </div>

              <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="bi bi-send me-1"></i> Kirim Laporan
                </button>
                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
              </div>
              <p class="text-muted-slate small mt-3 mb-0">
                <i class="bi bi-shield-lock me-1"></i>
                Data hanya digunakan untuk membantu pencarian barang. Tidak ada akun atau login.
              </p>
            </form>
          </div>
        </div>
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
