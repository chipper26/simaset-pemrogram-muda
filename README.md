# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

> **Proyek Uji Kompetensi Sertifikasi BNSP — Skema Pemrogram Muda (`003/Dok.SKM-03/UNIP-2025`)**  
> **LSP P1 Universitas IPWIJA — Tahun 2026**

| Informasi | Keterangan |
| :--- | :--- |
| **Nama Peserta** | TRI IRAWAN |
| **NIM** | `202302110012` |
| **Program Studi** | S1 Sistem Informasi — Universitas IPWIJA |
| **Skema Sertifikasi** | Pemrogram Muda (SKKNI No. 282 Tahun 2016 — Bidang Software Development Subbidang Pemrograman) |
| **Repository** | https://github.com/chipper26/simaset-pemrogram-muda |
| **Live Demo (Online)** | http://simaset-ujikom.rf.gd |

---

## 1. Gambaran Umum Aplikasi

**SIMASET (Sistem Manajemen Multi-Tabel Sederhana)** adalah aplikasi web CRUD (*Create, Read, Update, Delete*) responsif yang dirancang untuk mengelola dua entitas utama secara terpisah dalam satu basis data relasional:
1. **Manajemen Data Pengguna** (`tbl_pengguna`: `id_pengguna`, `nama`, `email` unik).
2. **Manajemen Data Produk** (`tbl_produk`: `id_produk`, `nama_produk`, `harga`, `stok`).

Aplikasi dikembangkan mengikuti model **Simple Waterfall** (*Requirements → Design [Flowchart, Activity, Use Case, Class, ERD, LRS] → Implementation → Testing*) dengan mengutamakan:
- **Keamanan Aplikasi (`NFR-I.6` / `NFR-S.1`)**: Seluruh query DML menggunakan **Prepared Statements** (`mysqli::prepare` + `bind_param`) untuk mencegah *SQL Injection*, serta sanitasi output `htmlspecialchars()` melalui fungsi `e()` untuk mencegah *Cross-Site Scripting (XSS)*.
- **Pengalaman Pengguna (`NFR-I.7` & `NFR-I.8`)**: Antarmuka responsif menggunakan **Bootstrap 5.3.2** & **Bootstrap Icons 1.11.1**, dilengkapi notifikasi status dan dialog konfirmasi hapus interaktif menggunakan **SweetAlert2 v11**.
- **Standar Kode & Dokumentasi (`J.620100.016.01` & `J.620100.023.02`)**: Mematuhi *coding guidelines* (`camelCase` untuk fungsi/variabel, `UPPER_SNAKE_CASE` untuk konstanta, pemisahan lapisan OOP & view) serta dilengkapi komentar PHPDoc pada setiap kelas, fungsi, dan proses validasi.

---

## 2. Pemetaan 9 Unit Kompetensi BNSP pada Proyek

| No | Kode Unit | Judul Unit Kompetensi | Implementasi Nyata di Proyek SIMASET |
| :-: | :--- | :--- | :--- |
| 1 | `J.620100.009.01` | Menggunakan spesifikasi program | Perancangan mengikuti SRS SIMASET + dokumentasi Flowchart & UML di [`docs/01_DOKUMEN_FLOWCHART_DAN_UML.md`](docs/01_DOKUMEN_FLOWCHART_DAN_UML.md). |
| 2 | `J.620100.016.01` | Menulis kode dengan prinsip sesuai *guidelines* dan *best practices* | Penamaan konsisten (`camelCase`, `UPPER_SNAKE_CASE`), indentasi 4 spasi, pola *Post-Redirect-Get (PRG)*, validasi server-side, dan penanganan error terkontrol. |
| 3 | `J.620100.017.02` | Mengimplementasikan pemrograman terstruktur | Penggunaan tipe data eksplisit (`int`, `string`, `array`, `bool`), kontrol percabangan (`if/elseif/else`), perulangan (`foreach`), fungsi helper di `koneksi.php`, dan pemrosesan form `$_POST`/`$_GET`. |
| 4 | `J.620100.018.02` | Mengimplementasikan pemrograman berorientasi objek | Enkapsulasi akses basis data dalam kelas OOP `SimasetRepository` (`classes/SimasetRepository.php`) dengan properti `private mysqli $conn` dan 11 method `public`. |
| 5 | `J.620100.019.02` | Menggunakan *library* atau komponen *pre-existing* | Integrasi **Bootstrap 5.3.2**, **Bootstrap Icons 1.11.1**, dan **SweetAlert2 v11** (CDN jsDelivr) serta ekstensi bawaan PHP `mysqli`. |
| 6 | `J.620100.021.02` | Menerapkan akses basis data | Koneksi `mysqli` OOP (`utf8mb4`), skema `database.sql` (Engine InnoDB, PK `AUTO_INCREMENT`, `UNIQUE` index pada email), serta seluruh operasi CRUD berbasis Prepared Statements. |
| 7 | `J.620100.023.02` | Membuat dokumen kode program | Komentar header file, PHPDoc (`@param`, `@return`) di setiap fungsi & method, serta komentar inline di tiap blok logika. |
| 8 | `J.620100.025.02` | Melakukan *debugging* | Pemeriksaan sintaks menyeluruh via `php -l`, penanganan kesalahan koneksi DB, validasi ID non-eksisten (`?id=99999`), dan akses langsung `delete.php` tanpa parameter. |
| 9 | `J.620100.033.02` | Melaksanakan pengujian unit program | Pelaksanaan 17 skenario pengujian Black-Box (Create, Read, Update, Delete, Security & Error Handling) terdokumentasi di [`docs/03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md`](docs/03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md). |

---

## 3. Tech Stack & Spesifikasi Lingkungan

| Komponen | Teknologi / Versi | Fungsi |
| :--- | :--- | :--- |
| **Backend** | PHP 8.2 Native (tanpa framework) | Logika bisnis, validasi server-side, session flash, & routing halaman |
| **Database** | MySQL / MariaDB (Engine InnoDB, `utf8mb4_unicode_ci`) | Penyimpanan persisten multi-tabel (`db_simasetcontoh`) |
| **Driver DB** | `mysqli` (Object-Oriented + Prepared Statements) | Koneksi & eksekusi query aman anti-SQL Injection |
| **Frontend UI** | HTML5, CSS3, JavaScript, Bootstrap 5.3.2, Bootstrap Icons 1.11.1 | Tampilan modern & tabel responsif desktop/mobile |
| **Notifikasi** | SweetAlert2 v11 | Dialog konfirmasi hapus (`Ya, Hapus!` / `Batal`) & alert status |
| **Web Server Lokal** | XAMPP (Apache + MySQL) / PHP Built-in Server | Lingkungan pengembangan & demo lokal |

---

## 4. Arsitektur Sistem

Aplikasi menerapkan **Arsitektur 2-Layer Sederhana (Presentation/Controller Pages + OOP Data Access Repository)** dengan pola **Post-Redirect-Get (PRG)** untuk mencegah duplikasi pengiriman form saat halaman di-refresh.

```mermaid
flowchart LR
    subgraph Client["Client (Browser)"]
        UI["Antarmuka Responsif\nBootstrap 5 + SweetAlert2"]
    end

    subgraph Server["Web Server (PHP 8 Native)"]
        Pages["Halaman Controller & View\nindex.php | create_*.php\nupdate_*.php | delete.php"]
        Config["koneksi.php\nSession, Helper e() XSS,\nFlash Message, formatRupiah()"]
        Repo["classes/SimasetRepository.php\nKelas OOP CRUD\n(Prepared Statements)"]
    end

    subgraph DB["Database Server (MySQL / MariaDB)"]
        T1[("tbl_pengguna\nPK: id_pengguna\nUK: email")]
        T2[("tbl_produk\nPK: id_produk\nharga, stok")]
    end

    UI -- "HTTP GET / POST" --> Pages
    Pages -- "require_once" --> Config
    Config -- "Inisialisasi $repo" --> Repo
    Pages -- "Panggil Method CRUD" --> Repo
    Repo -- "Prepared Statements\n(prepare + bind_param)" --> T1
    Repo -- "Prepared Statements\n(prepare + bind_param)" --> T2
    Pages -- "HTML + Flash SweetAlert2" --> UI
```

### Diagram Kelas (OOP — `SimasetRepository`)

```mermaid
classDiagram
    class SimasetRepository {
        -mysqli conn
        +__construct(mysqli conn)
        +getAllPengguna() array
        +getPenggunaById(int id) array|null
        +isEmailExists(string email, int|null excludeId) bool
        +createPengguna(string nama, string email) bool
        +updatePengguna(int id, string nama, string email) bool
        +deletePengguna(int id) bool
        +getAllProduk() array
        +getProdukById(int id) array|null
        +createProduk(string namaProduk, int harga, int stok) bool
        +updateProduk(int id, string namaProduk, int harga, int stok) bool
        +deleteProduk(int id) bool
    }

    class tbl_pengguna {
        +int id_pengguna [PK, AI]
        +varchar(100) nama
        +varchar(100) email [UNIQUE]
    }

    class tbl_produk {
        +int id_produk [PK, AI]
        +varchar(100) nama_produk
        +int harga
        +int stok
    }

    SimasetRepository "1" --> "0..*" tbl_pengguna : mengelola
    SimasetRepository "1" --> "0..*" tbl_produk : mengelola
```

---

## 5. Struktur Direktori & Penjelasan File

```text
simaset-pemrogram-muda/
├── classes/
│   └── SimasetRepository.php              # Kelas OOP enkapsulasi seluruh query CRUD (Prepared Statements)
├── docs/
│   ├── 01_DOKUMEN_FLOWCHART_DAN_UML.md    # Dokumentasi Flowchart, Activity Diagram, & Class Diagram
│   ├── 02_DOKUMEN_SPESIFIKASI_ERD_DAN_LRS.md # Dokumentasi ERD, LRS, & Kamus Data
│   └── 03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md # Laporan 17 kasus uji Black-Box & dokumentasi kode
├── database.sql                           # DDL pembuatan database db_simasetcontoh, tabel, & seed data
├── koneksi.php                            # Konfigurasi DB, session_start(), e() XSS, flash SweetAlert2
├── index.php                              # Halaman Rekap Data (statistik + tabel Pengguna & Produk)
├── create_pengguna.php                    # Form & validasi tambah data Pengguna
├── update_pengguna.php                    # Form & validasi ubah data Pengguna (?id=...)
├── create_produk.php                      # Form & validasi tambah data Produk
├── update_produk.php                      # Form & validasi ubah data Produk (?id=...)
├── delete.php                             # Handler hapus terpusat (whitelist tabel + validasi ID)
└── README.md                              # Dokumentasi proyek lengkap
```

---

## 6. Spesifikasi Basis Data (ERD & Kamus Data)

**Nama Database:** `db_simasetcontoh` | **Engine:** `InnoDB` | **Charset:** `utf8mb4_unicode_ci`

```mermaid
erDiagram
    TBL_PENGGUNA {
        int id_pengguna PK "AUTO_INCREMENT"
        varchar_100 nama "NOT NULL"
        varchar_100 email UK "NOT NULL, UNIQUE"
    }

    TBL_PRODUK {
        int id_produk PK "AUTO_INCREMENT"
        varchar_100 nama_produk "NOT NULL"
        int harga "NOT NULL (>= 0)"
        int stok "NOT NULL (>= 0)"
    }
```

### Tabel 1: `tbl_pengguna`
| Field | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id_pengguna` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | Identitas unik pengguna |
| `nama` | `VARCHAR(100)` | `NOT NULL` | Nama lengkap pengguna |
| `email` | `VARCHAR(100)` | `NOT NULL`, `UNIQUE` (`uq_pengguna_email`) | Alamat email unik pengguna |

### Tabel 2: `tbl_produk`
| Field | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id_produk` | `INT(11)` | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | Identitas unik produk |
| `nama_produk` | `VARCHAR(100)` | `NOT NULL` | Nama produk/aset |
| `harga` | `INT(11)` | `NOT NULL` | Harga satuan dalam Rupiah (`>= 0`) |
| `stok` | `INT(11)` | `NOT NULL` | Jumlah ketersediaan stok (`>= 0`) |

---

## 7. Mekanisme Keamanan & Validasi

1. **Anti SQL Injection (`NFR-S.1`)**:
   - Seluruh query berparameter (`SELECT WHERE id = ?`, `INSERT`, `UPDATE`, `DELETE`, dan cek duplikasi email) menggunakan **Prepared Statements** (`prepare()` + `bind_param()`), sehingga payload seperti `' OR '1'='1 -- ` diperlakukan sebagai string literal biasa.
2. **Anti Cross-Site Scripting / XSS**:
   - Seluruh data yang ditampilkan ke HTML dibungkus fungsi `e($string)` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
3. **Validasi Input Server-Side (`NFR-I.10`)**:
   - **Pengguna**: Wajib isi nama & email, batas panjang 100 karakter, validasi format email (`FILTER_VALIDATE_EMAIL`), dan pengecekan email unik (`isEmailExists`).
   - **Produk**: Wajib isi nama produk, validasi bilangan bulat (`FILTER_VALIDATE_INT`) untuk harga & stok (menolak teks seperti `"Sepuluh Ribu"`), serta menolak nilai negatif (`< 0`, misal stok `-1`).
4. **Proteksi Penghapusan & Error Handling**:
   - `delete.php` menerapkan **whitelist nama tabel** (`['pengguna', 'produk']`) dan `FILTER_VALIDATE_INT` untuk `id > 0`.
   - Akses langsung `delete.php` tanpa parameter atau akses `update_pengguna.php?id=99999` (ID tidak ada) tidak memunculkan *Fatal Error*, melainkan redirect aman ke `index.php` disertai notifikasi **SweetAlert2**.

---

## 8. Panduan Instalasi & Menjalankan di Lokal

### Opsi A — Menggunakan XAMPP (Direkomendasikan)
1. **Clone / Download Repository** ke folder `htdocs` XAMPP Anda:
   ```bash
   cd D:\xampp\htdocs
   git clone https://github.com/chipper26/simaset-pemrogram-muda.git simaset-ujikom
   ```
2. **Aktifkan Layanan**: Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
3. **Impor Database**:
   - Buka `http://localhost/phpmyadmin`.
   - Klik tab **Impor (Import)** → pilih file `database.sql` dari dalam folder proyek → klik **Impor**.
   - Database **`db_simasetcontoh`** beserta tabel `tbl_pengguna`, `tbl_produk`, dan data awal akan otomatis terbentuk *(di sidebar phpMyAdmin, database ini berada di bawah grup `+ db`)*.
4. **Sesuaikan Konfigurasi (Opsional)**:
   - Default di `koneksi.php`: `DB_HOST = 'localhost'`, `DB_USER = 'root'`, `DB_PASS = ''`, `DB_NAME = 'db_simasetcontoh'`.
5. **Buka Aplikasi**: Akses **`http://localhost/simaset-ujikom/`** di browser.

### Opsi B — Menggunakan PHP Built-in Server
1. Pastikan layanan **MySQL** sudah aktif dan `database.sql` sudah diimpor.
2. Jalankan perintah berikut di dalam folder proyek:
   ```bash
   php -S 127.0.0.1:8000
   ```
3. Buka **`http://127.0.0.1:8000`** di browser.

---

## 9. Panduan Penggunaan Aplikasi

1. **Melihat Rekap Data (`index.php`)**:
   - Halaman utama menampilkan kartu statistik (*Total Pengguna* & *Total Produk*) serta dua tabel responsif Bootstrap 5 yang diurutkan dari data terbaru.
   - Jika tabel kosong, sistem menampilkan pesan *"Tidak ada data pengguna/produk yang tersimpan."*
2. **Menambah Data (`+ Tambah Pengguna` / `+ Tambah Produk`)**:
   - Klik tombol **Tambah Pengguna** atau **Tambah Produk**, lengkapi form, lalu klik **Simpan**.
   - Jika ada input tidak valid, alert error merah muncul di atas form tanpa menghapus isian sebelumnya. Jika valid, diarahkan ke `index.php` dengan notifikasi **SweetAlert2** sukses.
3. **Mengubah Data (`Edit`)**:
   - Klik tombol kuning **Edit** pada baris data yang diinginkan, ubah nilai pada form, lalu klik **Simpan Perubahan** (atau **Batal** untuk kembali tanpa menyimpan).
4. **Menghapus Data (`Hapus`)**:
   - Klik tombol merah **Hapus** → muncul dialog konfirmasi **SweetAlert2** (*"Apakah Anda yakin ingin menghapus data ...?"*).
   - Pilih **Batal** untuk membatalkan, atau **Ya, Hapus!** untuk menghapus permanen via Prepared Statement.

---

## 10. Ringkasan Hasil Pengujian Black-Box (17/17 Lulus)

Pengujian dilakukan secara manual mengikuti metode *Top-Down* sesuai 17 skenario uji pada SRS SIMASET (Bagian 8A–8E):

| Kategori | Jumlah Skenario | Contoh Kasus Uji Kritis | Hasil |
| :--- | :-: | :--- | :-: |
| **Create** | 5 | Input valid (`Wawan`, `Macbook Pro 1 Tb`), nama kosong, email invalid (`Wawan@ipwija`), harga teks (`Sepuluh Ribu`) | **5/5 Lulus** |
| **Read** | 3 | Tabel Bootstrap 5 terisi, tampilan pesan tabel kosong, responsivitas mobile (`.table-responsive`) | **3/3 Lulus** |
| **Update** | 3 | Ubah nama (`Budi Santoso`), tolak stok negatif (`-1`), tombol **Batal** | **3/3 Lulus** |
| **Delete** | 3 | Muncul dialog SweetAlert2, klik **Batal** (data aman), klik **Ya, Hapus!** (data terhapus + alert sukses) | **3/3 Lulus** |
| **Security & Error** | 3 | SQL Injection `' OR '1'='1 -- `, akses langsung `delete.php` tanpa parameter, akses `update_pengguna.php?id=99999` | **3/3 Lulus** |

Detail lengkap seluruh 17 skenario uji dapat dilihat pada [`docs/03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md`](docs/03_DOKUMEN_HASIL_PENGUJIAN_PROGRAM.md).

---

*Disusun oleh **TRI IRAWAN (`202302110012`)** — Program Studi Sistem Informasi, Universitas IPWIJA.*
