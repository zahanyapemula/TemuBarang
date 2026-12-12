<?php
/**
 * Navbar global. Dapat dipakai di halaman mana saja.
 * $aktifMenu (opsional) menandai menu yang sedang dibuka: beranda|cari|hilang|ditemukan|lapor|tentang
 */
$mungkinAktif = $aktifMenu ?? '';
?>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <span class="brand-badge"><i class="bi bi-search-heart"></i></span>
      <span class="brand-text">Temu<strong>Barang</strong></span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navTemuBarang"
            aria-controls="navTemuBarang" aria-expanded="false" aria-label="Buka menu navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navTemuBarang">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 nav-menu">
        <li class="nav-item">
          <a class="nav-link <?= $mungkinAktif === 'beranda' ? 'active' : '' ?>" href="index.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $mungkinAktif === 'cari' ? 'active' : '' ?>" href="cari.php">Cari Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $mungkinAktif === 'tentang' ? 'active' : '' ?>" href="tentang.php">Tentang Kami</a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
        <button type="button" class="btn btn-outline-secondary btn-sm theme-toggle-btn" id="themeToggle"
                aria-label="Ubah mode gelap atau terang" title="Mode gelap">
          <i class="bi bi-moon-stars" id="themeIcon"></i>
        </button>
        <a class="btn btn-primary btn-sm px-3 fw-semibold nav-cta mt-0" href="lapor.php">
          <i class="bi bi-plus-lg me-1"></i> Laporkan Barang
        </a>
      </div>
    </div>
  </div>
</nav>
