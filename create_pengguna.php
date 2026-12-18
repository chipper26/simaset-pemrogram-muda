<?php
/**
 * File        : create_pengguna.php
 * Deskripsi   : Form dan pemroses penambahan data Pengguna baru dengan validasi
 *               server-side (nama wajib diisi, format email valid, email unik)
 *               serta penyimpanan aman menggunakan Prepared Statement.
 * Kebutuhan   : FR-U.2, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10
 */

require_once 'koneksi.php';

$errors = [];
$nama   = '';
$email  = '';

// Memproses form ketika dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Membersihkan spasi berlebih pada input pengguna
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    // Validasi 1: Nama wajib diisi dan maksimal 100 karakter
    if ($nama === '') {
        $errors[] = 'Nama pengguna wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Nama pengguna maksimal 100 karakter.';
    }

    // Validasi 2: Email wajib diisi, harus sesuai format email valid, dan belum terdaftar
    if ($email === '') {
        $errors[] = 'Alamat email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid (contoh: nama@domain.com).';
    } elseif (mb_strlen($email) > 100) {
        $errors[] = 'Alamat email maksimal 100 karakter.';
    } elseif ($repo->isEmailExists($email)) {
        $errors[] = 'Alamat email sudah terdaftar. Gunakan email lain.';
    }

    // Jika tidak ada error validasi, simpan data melalui Prepared Statement
    if (empty($errors)) {
        if ($repo->createPengguna($nama, $email)) {
            setFlash('success', 'Berhasil!', 'Data pengguna "' . $nama . '" berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data pengguna ke database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - SIMASET</title>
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
                        <i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Data Pengguna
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

                    <form method="POST" action="create_pengguna.php" novalidate>
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control"
                                   id="nama"
                                   name="nama"
                                   maxlength="100"
                                   value="<?= e($nama) ?>"
                                   placeholder="Contoh: Wawan Setiawan"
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
                                   placeholder="Contoh: wawan@ipwija.ac.id"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Simpan Pengguna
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
