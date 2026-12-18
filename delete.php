<?php
/**
 * File        : delete.php
 * Deskripsi   : Handler terpusat untuk menghapus data dari tbl_pengguna atau tbl_produk.
 *               Menggunakan whitelist nama tabel dan validasi ID integer agar akses
 *               langsung tanpa parameter (delete.php) atau parameter tidak valid
 *               ditangani aman tanpa error PHP.
 * Kebutuhan   : FR-U.4, FR-P.4, FR-C.1, NFR-I.6, NFR-S.1
 */

require_once 'koneksi.php';

// Membaca dan memvalidasi parameter query string `table` dan `id`
$table = trim((string) ($_GET['table'] ?? ''));
$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Daftar tabel yang diizinkan untuk dihapus (whitelist mencegah manipulasi nama tabel)
$allowedTables = ['pengguna', 'produk'];

if (!in_array($table, $allowedTables, true) || !$id || $id <= 0) {
    setFlash('error', 'Permintaan Tidak Valid', 'Parameter tabel atau ID untuk penghapusan tidak lengkap atau tidak valid.');
    header('Location: index.php');
    exit;
}

// Menjalankan penghapusan sesuai tabel tujuan menggunakan Prepared Statement
$deleted = false;
if ($table === 'pengguna') {
    $deleted = $repo->deletePengguna($id);
} elseif ($table === 'produk') {
    $deleted = $repo->deleteProduk($id);
}

// Menetapkan pesan notifikasi SweetAlert2 berdasarkan hasil eksekusi
if ($deleted) {
    setFlash('success', 'Terhapus!', 'Data ' . $table . ' berhasil dihapus dari sistem.');
} else {
    setFlash('error', 'Gagal Menghapus', 'Data ' . $table . ' dengan ID #' . $id . ' tidak ditemukan atau gagal dihapus.');
}

header('Location: index.php');
exit;
