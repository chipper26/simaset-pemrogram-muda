# DOKUMEN FLOWCHART DAN UML — SIMASET
**Skema Sertifikasi:** Pemrogram Muda (LSP Universitas IPWIJA)  
**Aplikasi:** SIMASET (Sistem Manajemen Multi-Tabel Sederhana)

---

## 1. Flowchart Alur Utama CRUD SIMASET

```mermaid
flowchart TD
    A(["Mulai"]) --> B["Buka index.php (Rekap Data)"]
    B --> C["Query SELECT tbl_pengguna & tbl_produk"]
    C --> D["Tampilkan Tabel Responsif Bootstrap 5"]
    D --> E{"Pilih Aksi Admin?"}

    E -- "Tambah" --> F["Buka Form Create (Pengguna / Produk)"]
    F --> G["Input Data & Submit POST"]
    G --> H{"Validasi Input Valid?"}
    H -- "Tidak" --> I["Tampilkan Pesan Error Validasi"] --> F
    H -- "Ya" --> J["Eksekusi Prepared Statement INSERT"]
    J --> K["Set Flash SweetAlert2 Sukses"] --> B

    E -- "Edit" --> L["Buka Form Update (?id=...)"]
    L --> M{"ID Ditemukan?"}
    M -- "Tidak" --> N["Set Flash Error & Redirect"] --> B
    M -- "Ya" --> O["Ubah Data & Submit POST"]
    O --> P{"Validasi Input Valid?"}
    P -- "Tidak" --> Q["Tampilkan Pesan Error Validasi"] --> O
    P -- "Ya" --> R["Eksekusi Prepared Statement UPDATE"]
    R --> K

    E -- "Hapus" --> S["Tampilkan Dialog SweetAlert2"]
    S --> T{"Konfirmasi 'Ya, Hapus!'?"}
    T -- "Batal" --> D
    T -- "Ya" --> U["Akses delete.php?table=...&id=..."]
    U --> V["Validasi Whitelist & Eksekusi Prepared Statement DELETE"]
    V --> K

    E -- "Selesai" --> Z(["Selesai"])
```

**Keterangan:** Flowchart di atas menggambarkan alur penuh operasi Create, Read, Update, dan Delete pada entitas `Pengguna` dan `Produk` dengan validasi input server-side, proteksi Prepared Statements, dan konfirmasi hapus interaktif SweetAlert2.

---

## 2. UML Activity Diagram (Proses Tambah & Hapus Data)

```mermaid
flowchart LR
    subgraph Admin["Swimlane: Admin"]
        A1(["Start"]) --> A2["Klik Tambah / Hapus di index.php"]
        A2 --> A3["Isi Form / Konfirmasi SweetAlert2"]
        A3 --> A6["Lihat Notifikasi SweetAlert2"]
        A6 --> A7(["End"])
    end

    subgraph Sistem["Swimlane: Sistem SIMASET (PHP + MySQL)"]
        S1["Terima Request POST / GET"] --> S2{"Validasi Input / Whitelist"}
        S2 -- "Tidak Valid" --> S3["Kembalikan Pesan Error"]
        S2 -- "Valid" --> S4["Jalankan Prepared Statement ke MySQL"]
        S4 --> S5["Simpan Flash Session & Redirect ke index.php"]
    end

    A3 --> S1
    S3 --> A3
    S5 --> A6
```

**Keterangan:** Activity Diagram memisahkan tanggung jawab antara aktor **Admin** (interaksi UI Bootstrap 5 & SweetAlert2) dan **Sistem SIMASET** (validasi, akses basis data terproteksi, serta redirect flash message).

---

## 3. UML Class Diagram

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

    class Pengguna {
        +int id_pengguna
        +string nama
        +string email
    }

    class Produk {
        +int id_produk
        +string nama_produk
        +int harga
        +int stok
    }

    SimasetRepository "1" --> "0..*" Pengguna : mengelola
    SimasetRepository "1" --> "0..*" Produk : mengelola
```

**Keterangan:**
- `SimasetRepository` mengenkapsulasi koneksi `mysqli` (`-conn`, private) dan menyediakan method publik (`+`) untuk seluruh operasi CRUD menggunakan Prepared Statements.
- Relasi menunjukkan satu objek `SimasetRepository` mengelola nol atau banyak entitas `Pengguna` dan `Produk`.
