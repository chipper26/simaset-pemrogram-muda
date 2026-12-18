<?php
/**
 * File        : index.php
 * Deskripsi   : Halaman utama (Rekap Data) aplikasi SIMASET yang menampilkan
 *               tabel data Pengguna dan Produk secara responsif dengan Bootstrap 5
 *               serta konfirmasi hapus interaktif menggunakan SweetAlert2.
 * Kebutuhan   : FR-U.1, FR-P.1, FR-C.1, FR-C.2, NFR-I.7, NFR-I.8
 */

require_once 'koneksi.php';

// Mengambil seluruh data pengguna dan produk dari repository (diurutkan terbaru)
$daftarPengguna = $repo->getAllPengguna();
$daftarProduk   = $repo->getAllProduk();

// Mengambil pesan flash (jika ada) untuk ditampilkan melalui SweetAlert2
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Data - SIMASET</title>
    <!-- Bootstrap 5.3.2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 v11 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }
        .card-header {
            border-radius: 12px 12px 0 0 !important;
        }
    </style>
</head>
<body>

<!-- Navbar Utama -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-boxes me-2"></i>SIMASET
        </a>
        <span class="navbar-text text-white-50 small d-none d-md-inline">
            Sistem Manajemen Multi-Tabel Sederhana — Skema Pemrogram Muda BNSP
        </span>
    </div>
</nav>

<div class="container pb-5">
    <!-- Ringkasan Statistik Cepat -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Pengguna</div>
                        <h3 class="mb-0 fw-bold text-primary"><?= count($daftarPengguna) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Produk</div>
                        <h3 class="mb-0 fw-bold text-success"><?= count($daftarProduk) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="bi bi-box-seam-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- CARD 1: TABEL DATA PENGGUNA (tbl_pengguna)                          -->
    <!-- =================================================================== -->
    <div class="card mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>Data Pengguna
            </h5>
            <a href="create_pengguna.php" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarPengguna)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada data pengguna yang tersimpan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarPengguna as $pengguna): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= e($pengguna['id_pengguna']) ?></span></td>
                                    <td class="fw-medium"><?= e($pengguna['nama']) ?></td>
                                    <td><?= e($pengguna['email']) ?></td>
                                    <td class="text-center">
                                        <a href="update_pengguna.php?id=<?= (int) $pengguna['id_pengguna'] ?>"
                                           class="btn btn-warning btn-sm me-1"
                                           title="Edit Pengguna">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm btn-hapus"
                                                data-table="pengguna"
                                                data-id="<?= (int) $pengguna['id_pengguna'] ?>"
                                                data-nama="<?= e($pengguna['nama']) ?>"
                                                title="Hapus Pengguna">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- CARD 2: TABEL DATA PRODUK (tbl_produk)                              -->
    <!-- =================================================================== -->
    <div class="card">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-bag-check-fill text-success me-2"></i>Data Produk
            </h5>
            <a href="create_produk.php" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th style="width: 110px;">Stok</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarProduk)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ada data produk yang tersimpan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarProduk as $produk): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= e($produk['id_produk']) ?></span></td>
                                    <td class="fw-medium"><?= e($produk['nama_produk']) ?></td>
                                    <td><?= e(formatRupiah($produk['harga'])) ?></td>
                                    <td>
                                        <span class="badge <?= ((int) $produk['stok'] > 0) ? 'bg-info text-dark' : 'bg-danger' ?>">
                                            <?= e($produk['stok']) ?> unit
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="update_produk.php?id=<?= (int) $produk['id_produk'] ?>"
                                           class="btn btn-warning btn-sm me-1"
                                           title="Edit Produk">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm btn-hapus"
                                                data-table="produk"
                                                data-id="<?= (int) $produk['id_produk'] ?>"
                                                data-nama="<?= e($produk['nama_produk']) ?>"
                                                title="Hapus Produk">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3.2 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 v11 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Menangani klik tombol Hapus dengan dialog konfirmasi interaktif SweetAlert2 (FR-C.2)
document.querySelectorAll('.btn-hapus').forEach(function (button) {
    button.addEventListener('click', function () {
        const table = this.getAttribute('data-table');
        const id    = this.getAttribute('data-id');
        const nama  = this.getAttribute('data-nama');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus data "' + nama + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = 'delete.php?table=' + encodeURIComponent(table) + '&id=' + encodeURIComponent(id);
            }
        });
    });
});

<?php if ($flash !== null): ?>
// Menampilkan notifikasi hasil operasi (Create/Update/Delete/Error) via SweetAlert2 (FR-C.1)
Swal.fire({
    icon: <?= json_encode($flash['icon']) ?>,
    title: <?= json_encode($flash['title']) ?>,
    text: <?= json_encode($flash['text']) ?>,
    confirmButtonColor: '#0d6efd'
});
<?php endif; ?>
</script>
</body>
</html>
