<?php
/**
 * Konfigurasi koneksi database TemuBarang.
 *
 * Nilai default mengikuti XAMPP/Laragon: host 127.0.0.1, user root, password kosong,
 * database temubarang_db. Bila perlu mengubah (mis. password atau port),
 * ubah variabel DB_* di bawah, atau set variabel lingkungan:
 *   TEMUBARANG_DB_HOST / TEMUBARANG_DB_PORT / TEMUBARANG_DB_NAME /
 *   TEMUBARANG_DB_USER / TEMUBARANG_DB_PASS
 */
declare(strict_types=1);

define('DB_HOST', getenv('TEMUBARANG_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('TEMUBARANG_DB_PORT') ?: '3306');
define('DB_NAME', getenv('TEMUBARANG_DB_NAME') ?: 'temubarang_db');
define('DB_USER', getenv('TEMUBARANG_DB_USER') ?: 'root');
define('DB_PASS', getenv('TEMUBARANG_DB_PASS') ?: '');

/**
 * Membuat (dan mengembalikan) koneksi PDO tunggal untuk seluruh aplikasi.
 * Semua query di aplikasi memakai prepared statement.
 */
function koneksiDatabase(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // Jangan tampilkan detail koneksi ke pengunjung publik.
        error_log('[TemuBarang] Koneksi database gagal: ' . $e->getMessage());
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL berjalan dan database temubarang_db sudah dibuat (lihat README.md).');
    }

    return $pdo;
}
