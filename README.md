# SIMASET — Proyek Persiapan Uji Kompetensi Pemrogram Muda (BNSP)

Aplikasi web CRUD responsif **Sistem Manajemen Multi-Tabel Sederhana (SIMASET)** yang dibangun sesuai spesifikasi `Dokumen Kebutuhan Perangkat Lunak.pdf` dan standar asesmen **LSP Universitas IPWIJA**.

## Struktur Folder
```text
simaset-ujikom/
├── classes/
│   └── SimasetRepository.php      # Kelas OOP CRUD berbasis Prepared Statements
├── docs/
│   ├── 01_DOKUMEN_FLOWCHART_DAN_UML.md
│   ├── 02_DOKUMEN_SPESIFIKASI_ERD_DAN_LRS.md
│   └── 03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md
├── database.sql                   # Skema database db_simasetcontoh + seed data
├── koneksi.php                    # Koneksi mysqli, helper XSS e(), & flash SweetAlert2
├── index.php                      # Halaman Rekap Data (Pengguna & Produk)
├── create_pengguna.php            # Tambah data pengguna
├── update_pengguna.php            # Ubah data pengguna
├── create_produk.php              # Tambah data produk
├── update_produk.php              # Ubah data produk
├── delete.php                     # Hapus data terpusat (whitelist + Prepared Statement)
└── README.md
```

## Cara Menjalankan di Lokal
1. **Aktifkan MySQL** melalui Laragon / XAMPP.
2. **Impor Database**: Buka PhpMyAdmin lalu impor file `database.sql` (akan otomatis membuat database `db_simasetcontoh` beserta tabel `tbl_pengguna` dan `tbl_produk`).
3. **Jalankan Server Lokal** dari folder `simaset-ujikom`:
   ```bash
   php -S localhost:8000
   ```
4. Buka browser dan akses `http://localhost:8000`.
