<?php
/**
 * File        : create_produk.php
 * Deskripsi   : Form dan pemroses penambahan data Produk baru dengan validasi
 *               ketat untuk nama produk, harga numerik (>= 0), dan stok bulat (>= 0).
 * Kebutuhan   : FR-P.2, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10
 */

require_once 'koneksi.php';

$errors     = [];
$namaProduk = '';
$harga      = '';
$stok       = '';

// Memproses form ketika dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
    $harga      = trim((string) ($_POST['harga'] ?? ''));
    $stok       = trim((string) ($_POST['stok'] ?? ''));

    // Validasi 1: Nama produk wajib diisi
    if ($namaProduk === '') {
        $errors[] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($namaProduk) > 100) {
        $errors[] = 'Nama produk maksimal 100 karakter.';
    }

    // Validasi 2: Harga wajib berupa angka bulat non-negatif (menolak input teks seperti "Sepuluh Ribu")
    if ($harga === '' || filter_var($harga, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Harga produk harus berupa angka bulat yang valid.';
    } elseif ((int) $harga < 0) {
        $errors[] = 'Harga produk tidak boleh bernilai negatif.';
    }

    // Validasi 3: Stok wajib berupa angka bulat non-negatif (menolak stok negatif seperti -1)
    if ($stok === '' || filter_var($stok, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Stok produk harus berupa angka bulat yang valid.';
    } elseif ((int) $stok < 0) {
        $errors[] = 'Stok produk tidak boleh bernilai negatif.';
    }

    // Menyimpan data produk menggunakan Prepared Statement jika valid
    if (empty($errors)) {
        if ($repo->createProduk($namaProduk, (int) $harga, (int) $stok)) {
            setFlash('success', 'Berhasil!', 'Data produk "' . $namaProduk . '" berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data produk ke database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-boxes me-2"></i>SIMASET
        </a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-bag-plus-fill text-success me-2"></i>Tambah Data Produk
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Validasi Gagal:</strong>
                            <ul class="mb-0 mt-1">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="create_produk.php" novalidate>
                        <div class="mb-3">
                            <label for="nama_produk" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control"
                                   id="nama_produk"
                                   name="nama_produk"
                                   maxlength="100"
                                   value="<?= e($namaProduk) ?>"
                                   placeholder="Contoh: Macbook Pro 1 Tb"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control"
                                   id="harga"
                                   name="harga"
                                   min="0"
                                   step="1"
                                   value="<?= e($harga) ?>"
                                   placeholder="Contoh: 25000000"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="form-label fw-medium">Stok <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control"
                                   id="stok"
                                   name="stok"
                                   min="0"
                                   step="1"
                                   value="<?= e($stok) ?>"
                                   placeholder="Contoh: 10"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-1"></i>Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
