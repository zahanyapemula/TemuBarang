<?php
/**
 * Fungsi-fungsi inti TemuBarang.
 *
 * Setiap fungsi punya satu tanggung jawab agar mudah diuji:
 *   - validasiLaporan()      : mengecek input formulir laporan.
 *   - simpanLaporan()        : menyimpan laporan + foto yang sudah valid.
 *   - cariBarang()           : mengambil laporan dengan filter & paginasi.
 *   - generateKodeLaporan()  : membuat kode laporan unik.
 *   - hitungStatistik()      : menghitung angka di halaman beranda.
 *   - detailBarang()         : mengambil satu laporan berdasarkan id.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/* ---------- Kategori & konstanta ---------- */

const KATEGORI = [
    'Elektronik',
    'Aksesori',
    'Dokumen',
    'Tas dan Dompet',
    'Pakaian',
    'Lainnya',
];

const MAX_UKURAN_FOTO = 2 * 1024 * 1024;      // 2 MB
const DITOLAK_PENGIRIMAN = 3;                 // maks 3 laporan / 10 menit / IP

const JENIS_LAPORAN = [
    'hilang'    => 'Barang Hilang',
    'ditemukan' => 'Barang Ditemukan',
];

const STATUS_LABEL = [
    'aktif'    => 'Aktif',
    'selesai'  => 'Selesai',
];

const STATUS_BADGE = [
    'aktif'    => 'bg-success-subtle text-success-emphasis border border-success-subtle',
    'selesai'  => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
];

/* ---------- Utilitas umum ---------- */

/** Escape untuk output HTML (cegah XSS). */
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format tanggal Indonesia, mis. "06 Desember 2026". */
function formatTanggal(string $tanggal): string
{
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return h($tanggal);
    }
    return (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Nomor WhatsApp normalisasi: 0812... -> 62812... (format international). */
function nomorWhatsAppInternal(string $no): string
{
    $no = preg_replace('/\D+/', '', $no) ?? '';
    if (str_starts_with($no, '0')) {
        $no = '62' . substr($no, 1);
    } elseif (str_starts_with($no, '8')) {
        $no = '62' . $no;
    }
    return $no;
}

/** URL chat WhatsApp untuk nomor yang tersimpan. */
function urlWhatsApp(string $no): string
{
    return 'https://wa.me/' . nomorWhatsAppInternal($no);
}

/** Ambil foto laporan, atau placeholder bila belum ada. */
function fotoLaporan(?string $foto): string
{
    if ($foto !== null && $foto !== '') {
        $nama = basename($foto);
        if (is_file(__DIR__ . '/../uploads/' . $nama)) {
            return 'uploads/' . $nama;
        }
        if (is_file(__DIR__ . '/../assets/images/' . $nama)) {
            return 'assets/images/' . $nama;
        }
    }

    return 'assets/images/placeholder.svg';
}

/* ---------- CSRF ---------- */

function mulaiSesi(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Token CSRF untuk form saat ini (simpan di sesi). */
function tokenCsrf(): string
{
    mulaiSesi();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input CSRF untuk dipakai di dalam <form>. */
function hiddenCsrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(tokenCsrf()) . '">';
}

/** Validasi token CSRF; mengembalikan true bila sah. */
function csrfValid(): bool
{
    mulaiSesi();
    $kiriman = $_POST['csrf_token'] ?? '';
    return is_string($kiriman)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $kiriman);
}

/* ---------- Validasi input ---------- */

/**
 * Memvalidasi seluruh input formulir laporan.
 *
 * @param array<string,mixed> $input  Data $_POST yang dibersihkan terlebih dahulu.
 * @param array<string,mixed> $file   Data $_FILES (bisa kosong bila tanpa foto).
 * @return array<string,mixed> ['errors' => field => pesan, 'nilai' => data bersih]
 */
function validasiLaporan(array $input, array $file = []): array
{
    $errors = [];
    $nilai  = [
        'jenis_laporan'   => $input['jenis_laporan'] ?? '',
        'nama_barang'     => trim((string) ($input['nama_barang'] ?? '')),
        'kategori'        => trim((string) ($input['kategori'] ?? '')),
        'lokasi'          => trim((string) ($input['lokasi'] ?? '')),
        'tanggal'         => trim((string) ($input['tanggal_kejadian'] ?? '')),
        'deskripsi'       => trim((string) ($input['deskripsi'] ?? '')),
        'nama_pelapor'    => trim((string) ($input['nama_pelapor'] ?? '')),
        'no_whatsapp'     => trim((string) ($input['no_whatsapp'] ?? '')),
        'foto'            => $file['foto'] ?? null,
    ];

    /* --- Jenis laporan --- */
    if (!array_key_exists($nilai['jenis_laporan'], JENIS_LAPORAN)) {
        $errors['jenis_laporan'] = 'Pilih jenis laporan yang benar.';
    }

    /* --- Nama barang: wajib, 3-50 karakter --- */
    $panjangNama = mb_strlen($nilai['nama_barang']);
    if ($panjangNama === 0) {
        $errors['nama_barang'] = 'Nama barang wajib diisi.';
    } elseif ($panjangNama < 3) {
        $errors['nama_barang'] = 'Nama barang minimal 3 karakter.';
    } elseif ($panjangNama > 50) {
        $errors['nama_barang'] = 'Nama barang maksimal 50 karakter.';
    }

    /* --- Kategori --- */
    if (!in_array($nilai['kategori'], KATEGORI, true)) {
        $errors['kategori'] = 'Kategori barang tidak valid.';
    }

    /* --- Lokasi: wajib, maks 255 karakter --- */
    $panjangLokasi = mb_strlen($nilai['lokasi']);
    if ($panjangLokasi === 0) {
        $errors['lokasi'] = 'Lokasi kejadian wajib diisi.';
    } elseif ($panjangLokasi > 255) {
        $errors['lokasi'] = 'Lokasi maksimal 255 karakter.';
    }

    /* --- Tanggal kejadian: wajib, valid, bukan masa depan --- */
    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai['tanggal']);
    $validTanggal = $tanggal !== false && $tanggal->format('Y-m-d') === $nilai['tanggal'];
    if ($nilai['tanggal'] === '') {
        $errors['tanggal_kejadian'] = 'Tanggal kejadian wajib diisi.';
    } elseif (!$validTanggal) {
        $errors['tanggal_kejadian'] = 'Format tanggal tidak valid (gunakan YYYY-MM-DD).';
    } elseif ($tanggal > new DateTimeImmutable('today')) {
        $errors['tanggal_kejadian'] = 'Tanggal kejadian tidak boleh di masa depan.';
    }

    /* --- Deskripsi: wajib --- */
    $panjangDeskripsi = mb_strlen($nilai['deskripsi']);
    if ($panjangDeskripsi === 0) {
        $errors['deskripsi'] = 'Deskripsi barang wajib diisi.';
    } elseif ($panjangDeskripsi > 2000) {
        $errors['deskripsi'] = 'Deskripsi maksimal 2000 karakter.';
    }

    /* --- Nama pelapor: wajib, maks 100 karakter --- */
    if ($nilai['nama_pelapor'] === '') {
        $errors['nama_pelapor'] = 'Nama pelapor wajib diisi.';
    } elseif (mb_strlen($nilai['nama_pelapor']) > 100) {
        $errors['nama_pelapor'] = 'Nama pelapor maksimal 100 karakter.';
    }

    /* --- Nomor WhatsApp: wajib, valid --- */
    $digit = preg_replace('/\D+/', '', $nilai['no_whatsapp']) ?? '';
    if ($nilai['no_whatsapp'] === '') {
        $errors['no_whatsapp'] = 'Nomor WhatsApp wajib diisi.';
    } elseif (strlen($digit) < 8 || strlen($digit) > 15) {
        $errors['no_whatsapp'] = 'Nomor WhatsApp tidak valid (8-15 digit angka, contoh 081234567890).';
    } elseif (!str_starts_with($digit, '62') && !str_starts_with($digit, '08') && !str_starts_with($digit, '8')) {
        $errors['no_whatsapp'] = 'Nomor WhatsApp harus diawali 08, 62, atau 8.';
    }

    /* --- Foto: opsional, harus gambar JPG/JPEG/PNG/WEBP, maks 2 MB --- */
    $fotoSimpan = null;
    if (isset($file['foto']) && is_array($file['foto'])) {
        $fotoSimpan = validasiFoto($file['foto'], $errors);
    }
    $nilai['foto_simpan'] = $fotoSimpan;

    return ['errors' => $errors, 'nilai' => $nilai];
}

/**
 * Memvalidasi berkas foto yang diunggah (ekstensi, MIME, ukuran, isi file).
 * Mengembalikan nama file baru bila lolos, atau null bila tidak ada berkas.
 */
function validasiFoto(array $file, array &$errors): ?string
{
    if (!isset($file['name']) || $file['name'] === '') {
        return null; // tidak ada foto diunggah
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors['foto'] = 'Gagal mengunggah foto (kode: ' . (int) ($file['error'] ?? 0) . '). Coba lagi.';
        return null;
    }
    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        $errors['foto'] = 'Berkas tidak valid.';
        return null;
    }
    $ukuran = (int) ($file['size'] ?? 0);
    if ($ukuran <= 0) {
        $errors['foto'] = 'Ukuran foto tidak boleh kosong.';
        return null;
    }
    if ($ukuran > MAX_UKURAN_FOTO) {
        $errors['foto'] = 'Ukuran foto maksimal 2 MB.';
        return null;
    }

    // Cek MIME asli (bukan hanya ekstensi) dengan finfo.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) $finfo->file($file['tmp_name']);
    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMime[$mime])) {
        $errors['foto'] = 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.';
        return null;
    }
    // Pastikan benar-benar gambar terbaca (cegah file palsu bernama .jpg).
    $gambar = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
    if ($gambar === false) {
        $errors['foto'] = 'File bukan gambar yang valid.';
        return null;
    }
    imagedestroy($gambar);

    // Pastikan folder uploads tersedia.
    $uploadDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        $errors['foto'] = 'Folder uploads tidak dapat dibuat.';
        return null;
    }

    // Nama file acak agar tidak menimpa file lain.
    $namaBaru = date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $allowedMime[$mime];
    $target   = $uploadDir . '/' . $namaBaru;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $errors['foto'] = 'Gagal menyimpan foto ke folder uploads.';
        return null;
    }
    return $namaBaru;
}

/* ---------- Kode laporan ---------- */

/**
 * Membuat kode laporan unik: TAMBARH-NNN (hilang) / TAMBARD-NNN (ditemukan).
 */
function generateKodeLaporan(PDO $pdo, string $jenisLaporan): string
{
    $prefix = $jenisLaporan === 'ditemukan' ? 'TAMBARD' : 'TAMBARH';
    $stmt   = $pdo->prepare("SELECT COUNT(*) FROM laporan_barang WHERE kode_laporan LIKE ?");
    $stmt->execute([$prefix . '-%']);
    $nomor  = (int) $stmt->fetchColumn() + 1;

    $cek = $pdo->prepare('SELECT id FROM laporan_barang WHERE kode_laporan = ?');
    do {
        $kode = sprintf('%s-%03d', $prefix, $nomor);
        $cek->execute([$kode]);
        $nomor++;
    } while ($cek->fetchColumn() !== false);

    return $kode;
}

/* ---------- Penyimpanan ---------- */

/**
 * Menyimpan laporan yang sudah tervalidasi ke database.
 * @return array{id:int, kode_laporan:string}
 */
function simpanLaporan(PDO $pdo, array $nilai): array
{
    $kode = generateKodeLaporan($pdo, $nilai['jenis_laporan']);

    $sql = 'INSERT INTO laporan_barang
        (kode_laporan, jenis_laporan, nama_barang, kategori, lokasi, tanggal_kejadian, deskripsi, foto, nama_pelapor, no_whatsapp, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'aktif\')';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $kode,
        $nilai['jenis_laporan'],
        $nilai['nama_barang'],
        $nilai['kategori'],
        $nilai['lokasi'],
        $nilai['tanggal'],
        $nilai['deskripsi'],
        $nilai['foto_simpan'],
        $nilai['nama_pelapor'],
        $nilai['no_whatsapp'],
    ]);

    return ['id' => (int) $pdo->lastInsertId(), 'kode_laporan' => $kode];
}

/* ---------- Pencarian & kumpulan data ---------- */

/**
 * Mengambil laporan dengan filter & paginasi.
 * Semua filter dipakai lewat prepared statement (aman dari SQL injection).
 *
 * @return array{data: array<int,array<string,mixed>>, total:int, halaman:int, perHalaman:int, totalHalaman:int}
 */
function cariBarang(
    PDO $pdo,
    array $filter = [],
    int $halaman = 1,
    int $perHalaman = 9
): array {
    $where  = [];
    $params = [];

    $jenis  = $filter['jenis'] ?? '';
    $kategori = $filter['kategori'] ?? '';
    $lokasi = $filter['lokasi'] ?? '';
    $cari  = $filter['cari'] ?? '';

    if (isset(JENIS_LAPORAN[$jenis])) {
        $where[] = 'jenis_laporan = ?';
        $params[] = $jenis;
    }
    if ($kategori !== '' && in_array($kategori, KATEGORI, true)) {
        $where[] = 'kategori = ?';
        $params[] = $kategori;
    }
    if ($lokasi !== '') {
        $where[] = 'lokasi LIKE ?';
        $params[] = '%' . $lokasi . '%';
    }
    if ($cari !== '') {
        $where[] = '(nama_barang LIKE ? OR deskripsi LIKE ? OR kode_laporan LIKE ?)';
        $params[] = '%' . $cari . '%';
        $params[] = '%' . $cari . '%';
        $params[] = '%' . $cari . '%';
    }

    $kondisi = $where === [] ? '' : 'WHERE ' . implode(' AND ', $where);

    $stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM laporan_barang $kondisi");
    $stmtTotal->execute($params);
    $total = (int) $stmtTotal->fetchColumn();

    $halaman = max(1, $halaman);
    $totalHalaman = max(1, (int) ceil($total / max(1, $perHalaman)));
    $halaman = min($halaman, $totalHalaman);
    $offset = ($halaman - 1) * $perHalaman;

    $sql = "SELECT * FROM laporan_barang $kondisi
            ORDER BY created_at DESC, id DESC
            LIMIT ? OFFSET ?";
    $stmt = $pdo->prepare($sql);
    foreach ($params as $i => $value) {
        $stmt->bindValue($i + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    // LIMIT/OFFSET harus berupa integer
    $stmt->bindValue(count($params) + 1, $perHalaman, PDO::PARAM_INT);
    $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'data'        => $stmt->fetchAll(),
        'total'       => $total,
        'halaman'     => $halaman,
        'perHalaman'  => $perHalaman,
        'totalHalaman'=> $totalHalaman,
    ];
}

/** Mengambil satu laporan berdasarkan id (untuk halaman detail). */
function detailBarang(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM laporan_barang WHERE id = ?');
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    return $data === false ? null : $data;
}

/** Mengambil sejumlah laporan terbaru (mis. 6 terbaru per jenis di beranda). */
function laporanTerbaru(PDO $pdo, string $jenisLaporan, int $batas = 6): array
{
    $stmt = $pdo->prepare(
        "SELECT * FROM laporan_barang WHERE jenis_laporan = ?
         ORDER BY created_at DESC, id DESC LIMIT ?"
    );
    $stmt->bindValue(1, $jenisLaporan, PDO::PARAM_STR);
    $stmt->bindValue(2, $batas, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/* ---------- Statistik ---------- */

/**
 * Menghitung statistik halaman beranda dari database.
 */
function hitungStatistik(PDO $pdo): array
{
    $totalHilang  = (int) $pdo->query("SELECT COUNT(*) FROM laporan_barang WHERE jenis_laporan = 'hilang'")->fetchColumn();
    $totalDitemukan = (int) $pdo->query("SELECT COUNT(*) FROM laporan_barang WHERE jenis_laporan = 'ditemukan'")->fetchColumn();
    $totalSelesai = (int) $pdo->query("SELECT COUNT(*) FROM laporan_barang WHERE status = 'selesai'")->fetchColumn();
    $totalSemua   = $totalHilang + $totalDitemukan;

    return [
        'hilang'       => $totalHilang,
        'ditemukan'    => $totalDitemukan,
        'selesai'      => $totalSelesai,
        'total'        => $totalSemua,
    ];
}

/* ---------- Anti-spam ---------- */

/** Mengecek apakah pengunjung boleh mengirim laporan lagi (batas 3 laporan per 10 menit per sesi). */
function bolehKirimLaporan(PDO $pdo, string $ip = ''): bool
{
    mulaiSesi();
    // Anti-spam berbasis sesi (maks 3 pengiriman per 10 menit per browser).
    $riwayat = $_SESSION['laporan_riwayat'] ?? [];
    $riwayat = array_values(array_filter($riwayat, fn ($t) => (time() - (int) $t) < 10 * 60));
    $_SESSION['laporan_riwayat'] = $riwayat;

    return count($riwayat) < DITOLAK_PENGIRIMAN;
}

function catatPengiriman(PDO $pdo): void
{
    mulaiSesi();
    $riwayat = $_SESSION['laporan_riwayat'] ?? [];
    $riwayat[] = time();
    $_SESSION['laporan_riwayat'] = array_values(array_filter(
        $riwayat,
        fn ($t) => (time() - (int) $t) < 10 * 60
    ));
}
