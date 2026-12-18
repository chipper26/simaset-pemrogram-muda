<?php
/**
 * File        : update_produk.php
 * Deskripsi   : Form dan pemroses pembaruan data Produk berdasarkan ID.
 *               Menolak harga non-numerik, stok negatif (-1), serta menangani
 *               ID yang tidak ditemukan secara aman.
 * Kebutuhan   : FR-P.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10
 */

require_once 'koneksi.php';

// Memvalidasi parameter ID dari query string (GET)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID produk tidak valid atau tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// Mengambil data produk dari database berdasarkan ID
$produk = $repo->getProdukById($id);
if ($produk === null) {
    setFlash('error', 'Data Tidak Ditemukan', 'Data produk dengan ID #' . $id . ' tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors     = [];
$namaProduk = (string) $produk['nama_produk'];
$harga      = (string) $produk['harga'];
$stok       = (string) $produk['stok'];

// Memproses pembaruan data ketika form dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
    $harga      = trim((string) ($_POST['harga'] ?? ''));
    $stok       = trim((string) ($_POST['stok'] ?? ''));

    // Validasi nama produk
    if ($namaProduk === '') {
        $errors[] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($namaProduk) > 100) {
        $errors[] = 'Nama produk maksimal 100 karakter.';
    }

    // Validasi harga numerik non-negatif
    if ($harga === '' || filter_var($harga, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Harga produk harus berupa angka bulat yang valid.';
    } elseif ((int) $harga < 0) {
        $errors[] = 'Harga produk tidak boleh bernilai negatif.';
    }

    // Validasi stok numerik non-negatif (mencegah input -1 pada skenario uji)
    if ($stok === '' || filter_var($stok, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Stok produk harus berupa angka bulat yang valid.';
    } elseif ((int) $stok < 0) {
        $errors[] = 'Stok produk tidak boleh bernilai negatif.';
    }

    // Menyimpan perubahan menggunakan Prepared Statement
    if (empty($errors)) {
        if ($repo->updateProduk($id, $namaProduk, (int) $harga, (int) $stok)) {
            setFlash('success', 'Berhasil!', 'Data produk berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data produk.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SIMASET</title>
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
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Produk (#<?= (int) $id ?>)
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

                    <form method="POST" action="update_produk.php?id=<?= (int) $id ?>" novalidate>
                        <div class="mb-3">
                            <label for="nama_produk" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control"
                                   id="nama_produk"
                                   name="nama_produk"
                                   maxlength="100"
                                   value="<?= e($namaProduk) ?>"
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
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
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
