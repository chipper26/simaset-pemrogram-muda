<?php
/**
 * File        : update_pengguna.php
 * Deskripsi   : Form dan pemroses pembaruan data Pengguna berdasarkan ID.
 *               Menangani ID tidak valid/tidak ditemukan secara aman (TC-8E).
 * Kebutuhan   : FR-U.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10
 */

require_once 'koneksi.php';

// Memvalidasi parameter ID dari query string (GET)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID pengguna tidak valid atau tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// Mengambil data pengguna dari database berdasarkan ID
$pengguna = $repo->getPenggunaById($id);
if ($pengguna === null) {
    setFlash('error', 'Data Tidak Ditemukan', 'Data pengguna dengan ID #' . $id . ' tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];
$nama   = $pengguna['nama'];
$email  = $pengguna['email'];

// Memproses pembaruan data ketika form dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    // Validasi nama
    if ($nama === '') {
        $errors[] = 'Nama pengguna wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Nama pengguna maksimal 100 karakter.';
    }

    // Validasi email (mengecualikan ID pengguna saat ini dari cek duplikasi)
    if ($email === '') {
        $errors[] = 'Alamat email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid (contoh: nama@domain.com).';
    } elseif (mb_strlen($email) > 100) {
        $errors[] = 'Alamat email maksimal 100 karakter.';
    } elseif ($repo->isEmailExists($email, $id)) {
        $errors[] = 'Alamat email sudah digunakan oleh pengguna lain.';
    }

    // Menyimpan perubahan menggunakan Prepared Statement
    if (empty($errors)) {
        if ($repo->updatePengguna($id, $nama, $email)) {
            setFlash('success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data pengguna.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - SIMASET</title>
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
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Pengguna (#<?= (int) $id ?>)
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

                    <form method="POST" action="update_pengguna.php?id=<?= (int) $id ?>" novalidate>
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control"
                                   id="nama"
                                   name="nama"
                                   maxlength="100"
                                   value="<?= e($nama) ?>"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   maxlength="100"
                                   value="<?= e($email) ?>"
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
