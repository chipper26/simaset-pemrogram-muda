# DOKUMEN HASIL PENGUJIAN PROGRAM & DOKUMENTASI KODE — SIMASET
**Skema Sertifikasi:** Pemrogram Muda (LSP Universitas IPWIJA)  
**Metode Pengujian:** Black-Box Testing (Manual, Top-Down) sesuai `Dokumen Kebutuhan Perangkat Lunak.pdf` (Bagian 8A–8E)

---

## 1. Skenario Pengujian Black-Box (17 Kasus Uji)

### A. Pengujian Create (Tambah Data)
| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 1 | `create_pengguna.php` | Input data pengguna valid (`nama`: `"Wawan"`, `email`: `"wawan@ipwija.ac.id"`) | Data tersimpan di `tbl_pengguna`, redirect ke `index.php`, muncul SweetAlert2 sukses | **Lulus** |
| 2 | `create_pengguna.php` | Submit form dengan field `nama` dikosongkan | Data ditolak, muncul pesan error `"Nama pengguna wajib diisi."` | **Lulus** |
| 3 | `create_pengguna.php` | Input email tidak valid (`"Wawan@ipwija"`) | Data ditolak oleh `FILTER_VALIDATE_EMAIL`, muncul pesan format email tidak valid | **Lulus** |
| 4 | `create_produk.php` | Input produk valid (`nama_produk`: `"Macbook Pro 1 Tb"`, `harga`: `25000000`, `stok`: `5`) | Data tersimpan di `tbl_produk`, redirect ke `index.php`, muncul SweetAlert2 sukses | **Lulus** |
| 5 | `create_produk.php` | Input harga non-numerik (`"Sepuluh Ribu"`) | Data ditolak oleh `FILTER_VALIDATE_INT`, muncul pesan harga harus angka bulat | **Lulus** |

### B. Pengujian Read (Tampil Data)
| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 6 | `index.php` | Membuka halaman utama `index.php` saat data tersedia | Menampilkan tabel `Data Pengguna` dan `Data Produk` dengan styling Bootstrap 5 | **Lulus** |
| 7 | `index.php` | Membuka `index.php` saat salah satu/kedua tabel kosong | Menampilkan pesan `"Tidak ada data pengguna/produk yang tersimpan."` tanpa error | **Lulus** |
| 8 | `index.php` | Mengecek tampilan pada layar mobile (responsive viewport) | Tabel dapat di-scroll horizontal (`.table-responsive`) dan layout tetap rapi | **Lulus** |

### C. Pengujian Update (Ubah Data)
| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 9 | `update_pengguna.php` | Mengubah nama pengguna menjadi `"Budi Santoso"` lalu klik Simpan | Nama terupdate di database & `index.php`, muncul notifikasi SweetAlert2 sukses | **Lulus** |
| 10 | `update_produk.php` | Mengubah stok produk menjadi nilai negatif (`-1`) | Data ditolak, muncul pesan `"Stok produk tidak boleh bernilai negatif."` | **Lulus** |
| 11 | `update_pengguna.php` / `update_produk.php` | Mengklik tombol `"Batal"` pada form edit | Kembali ke `index.php` tanpa mengubah data di database | **Lulus** |

### D. Pengujian Delete (Hapus Data)
| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 12 | `index.php` | Mengklik tombol `"Hapus"` pada baris data | Muncul dialog konfirmasi SweetAlert2 dengan tombol `"Ya, Hapus!"` dan `"Batal"` | **Lulus** |
| 13 | `index.php` | Mengklik `"Batal"` pada dialog SweetAlert2 | Dialog tertutup dan data tidak terhapus dari database | **Lulus** |
| 14 | `delete.php` | Mengklik `"Ya, Hapus!"` pada dialog SweetAlert2 | Data terhapus via Prepared Statement, redirect ke `index.php` dengan notifikasi sukses | **Lulus** |

### E. Pengujian Security & Error Handling
| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 15 | `create_pengguna.php` | Input string SQL Injection `' OR '1'='1 -- ` pada field `nama` | Diperlakukan sebagai teks literal berkat Prepared Statements & di-escape oleh `e()` saat tampil | **Lulus** |
| 16 | `delete.php` | Akses langsung URL `delete.php` tanpa parameter `table` dan `id` | Redirect aman ke `index.php` dengan SweetAlert2 `"Permintaan Tidak Valid"`, tanpa fatal error | **Lulus** |
| 17 | `update_pengguna.php` | Akses URL dengan ID tidak ada (`update_pengguna.php?id=99999`) | Redirect aman ke `index.php` dengan SweetAlert2 `"Data Tidak Ditemukan"` | **Lulus** |

---

## 2. Dokumentasi Bahasa Pemrograman (Ringkasan Per File)

| No | File / Modul | Keterangan & Penjelasan Komentar Kode |
| :-: | :--- | :--- |
| 1 | `koneksi.php` | Inisialisasi session, konstanta koneksi DB (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`), koneksi `mysqli` OOP, fungsi `e()` anti-XSS (`htmlspecialchars`), `setFlash()`/`getFlash()` untuk SweetAlert2, dan `formatRupiah()`. |
| 2 | `classes/SimasetRepository.php` | Kelas OOP `SimasetRepository` yang mengenkapsulasi seluruh query SELECT, INSERT, UPDATE, DELETE untuk `tbl_pengguna` dan `tbl_produk` menggunakan `prepare()` dan `bind_param()`. |
| 3 | `index.php` | Halaman rekap data responsif (Bootstrap 5.3.2 & Bootstrap Icons) untuk menampilkan tabel Pengguna & Produk, statistik ringkas, konfirmasi hapus SweetAlert2, dan notifikasi flash. |
| 4 | `create_pengguna.php` & `update_pengguna.php` | Form & handler validasi server-side untuk Pengguna (cek wajib isi, panjang maks 100, `FILTER_VALIDATE_EMAIL`, cek email unik, penanganan ID tidak ditemukan). |
| 5 | `create_produk.php` & `update_produk.php` | Form & handler validasi server-side untuk Produk (cek wajib isi, `FILTER_VALIDATE_INT` untuk harga & stok, menolak angka negatif). |
| 6 | `delete.php` | Handler hapus terpusat dengan whitelist nama tabel (`pengguna`, `produk`), validasi ID integer positif, dan eksekusi Prepared Statement DELETE. |
