<?php
/**
 * Header umum: HTML head, CSS/JS, flash message, dan navbar.
 *
 * Penggunaan di awal halaman:
 *   $aktifMenu = 'cari';   // opsional
 *   require __DIR__ . '/../includes/header.php';
 */
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
mulaiSesi();

$aktifMenu = $aktifMenu ?? '';
$titulHalaman = $titulHalaman ?? 'TemuBarang - Pelaporan Barang Hilang & Ditemukan';
$deskripsi = $deskripsi ?? 'TemuBarang adalah sistem informasi pelaporan barang hilang dan barang ditemukan di lingkungan kampus.';
$cssPath = 'assets/css/style.css?v=6';
$jsPath = 'assets/js/script.js?v=6';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($titulHalaman) ?></title>
  <meta name="description" content="<?= h($deskripsi) ?>">
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('temubarang-theme');
        var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', theme);
      } catch (e) {}
    })();
  </script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h($cssPath) ?>">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232563eb'/%3E%3Ctext x='16' y='22' font-size='18' text-anchor='middle' fill='white'%3ET%3C/text%3E%3C/svg%3E">
</head>
<body class="d-flex flex-column min-vh-100">
<?php require __DIR__ . '/navbar.php'; ?>

<?php if (isset($_SESSION['flash'])): ?>
  <div class="container mt-3">
    <?php $flash = $_SESSION['flash']; ?>
    <?php unset($_SESSION['flash']); ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-soft-success' : 'alert-soft-error' ?> d-flex justify-content-between align-items-start gap-3 py-3 px-3 mb-3"
         role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
      <span><?= $flash['message'] ?></span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  </div>
<?php endif; ?>

<main class="flex-grow-1">
