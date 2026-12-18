<?php
/**
 * File        : koneksi.php
 * Deskripsi   : Konfigurasi koneksi database MySQL (mysqli), inisialisasi session,
 *               serta fungsi helper untuk sanitasi XSS dan flash message SweetAlert2.
 * Standar     : Coding Guidelines & Best Practices (J.620100.016.01)
 */

// Memulai session untuk menyimpan pesan notifikasi (flash message) antar halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konstanta konfigurasi koneksi basis data (UPPER_SNAKE_CASE sesuai guidelines)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_simasetcontoh');

// Menonaktifkan exception otomatis mysqli agar error ditangani secara terkontrol
mysqli_report(MYSQLI_REPORT_OFF);

// Membuat instance koneksi database menggunakan ekstensi mysqli (OOP)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Memeriksa status koneksi database dan menghentikan eksekusi jika gagal
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error . '. Pastikan MySQL aktif dan database db_simasetcontoh sudah diimpor dari database.sql.');
}

// Mengatur charset koneksi ke utf8mb4 untuk keamanan encoding karakter
$conn->set_charset('utf8mb4');

// Memuat kelas repository OOP untuk operasi CRUD berbasis Prepared Statements
require_once __DIR__ . '/classes/SimasetRepository.php';
$repo = new SimasetRepository($conn);

/**
 * Fungsi helper e() untuk mencegah serangan XSS (Cross-Site Scripting)
 * dengan mengonversi karakter khusus HTML menjadi entitas HTML aman.
 *
 * @param mixed $string Teks atau nilai yang akan ditampilkan ke browser
 * @return string Teks yang sudah disanitasi
 */
function e($string): string
{
    return htmlspecialchars((string) ($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan pesan notifikasi sementara ke dalam session untuk ditampilkan
 * menggunakan SweetAlert2 pada halaman tujuan.
 *
 * @param string $icon  Tipe ikon SweetAlert2 ('success', 'error', 'warning', 'info')
 * @param string $title Judul notifikasi
 * @param string $text  Isi pesan notifikasi
 * @return void
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Mengambil dan langsung menghapus pesan flash dari session (sekali tampil).
 *
 * @return array|null Data flash message atau null jika tidak ada
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Memformat angka nominal harga ke format mata uang Rupiah Indonesia.
 *
 * @param int|float $angka Nilai nominal harga
 * @return string Format Rupiah (contoh: Rp 15.000.000)
 */
function formatRupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
