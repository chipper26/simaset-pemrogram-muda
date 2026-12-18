# DOKUMEN SPESIFIKASI DATABASE (ERD & LRS) — SIMASET
**Skema Sertifikasi:** Pemrogram Muda (LSP Universitas IPWIJA)  
**Nama Basis Data:** `db_simasetcontoh` (MySQL / MariaDB, Engine: InnoDB, Charset: `utf8mb4`)

---

## 1. Entity Relationship Diagram (ERD)

Sesuai `Dokumen Kebutuhan Perangkat Lunak.pdf`, aplikasi SIMASET mengelola dua entitas mandiri (**Pengguna** dan **Produk**) yang dikelola oleh aktor Admin tanpa relasi transaksi antar-tabel.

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
        int harga "NOT NULL"
        int stok "NOT NULL"
    }
```

**Keterangan ERD:**
- **Entitas Kuat `tbl_pengguna`**: Menyimpan identitas pengguna sistem dengan atribut kunci `id_pengguna` (PK) dan atribut unik `email`.
- **Entitas Kuat `tbl_produk`**: Menyimpan katalog aset/produk dengan atribut kunci `id_produk` (PK) serta atribut numerik `harga` dan `stok`.

---

## 2. Logical Record Structure (LRS)

```mermaid
flowchart LR
    subgraph LRS["Logical Record Structure — db_simasetcontoh"]
        P["tbl_pengguna\nPK: id_pengguna (INT)\nnama (VARCHAR 100)\nemail (VARCHAR 100, UNIQUE)"]
        R["tbl_produk\nPK: id_produk (INT)\nnama_produk (VARCHAR 100)\nharga (INT)\nstok (INT)"]
    end
```

---

## 3. Kamus Data (Data Dictionary)

### A. Tabel `tbl_pengguna`
| No | Nama Field | Tipe Data | Panjang | Constraint | Keterangan |
| :-: | :--- | :--- | :-: | :--- | :--- |
| 1 | `id_pengguna` | `INT` | 11 | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | ID unik pengguna |
| 2 | `nama` | `VARCHAR` | 100 | `NOT NULL` | Nama lengkap pengguna |
| 3 | `email` | `VARCHAR` | 100 | `NOT NULL`, `UNIQUE` | Alamat email unik pengguna |

### B. Tabel `tbl_produk`
| No | Nama Field | Tipe Data | Panjang | Constraint | Keterangan |
| :-: | :--- | :--- | :-: | :--- | :--- |
| 1 | `id_produk` | `INT` | 11 | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | ID unik produk |
| 2 | `nama_produk` | `VARCHAR` | 100 | `NOT NULL` | Nama aset atau produk |
| 3 | `harga` | `INT` | 11 | `NOT NULL` | Harga satuan dalam Rupiah (>= 0) |
| 4 | `stok` | `INT` | 11 | `NOT NULL` | Jumlah ketersediaan stok (>= 0) |
