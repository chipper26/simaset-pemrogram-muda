<?php
/**
 * File        : classes/SimasetRepository.php
 * Deskripsi   : Kelas OOP untuk mengelola seluruh operasi CRUD pada tabel
 *               tbl_pengguna dan tbl_produk menggunakan Prepared Statements
 *               guna mencegah SQL Injection (NFR-I.6 / NFR-S.1).
 * Kompetensi  : J.620100.018.02 (OOP) & J.620100.021.02 (Akses Basis Data)
 */

class SimasetRepository
{
    /** @var mysqli Objek koneksi database aktif */
    private mysqli $conn;

    /**
     * Konstruktor kelas SimasetRepository.
     *
     * @param mysqli $conn Koneksi mysqli aktif
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // =========================================================================
    // MODUL PENGGUNA (tbl_pengguna)
    // =========================================================================

    /**
     * Mengambil seluruh data pengguna diurutkan dari ID terbaru.
     *
     * @return array Daftar baris data pengguna
     */
    public function getAllPengguna(): array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM tbl_pengguna ORDER BY id_pengguna DESC';
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil satu data pengguna berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID pengguna yang dicari
     * @return array|null Data pengguna jika ditemukan, atau null jika tidak ada
     */
    public function getPenggunaById(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id_pengguna, nama, email FROM tbl_pengguna WHERE id_pengguna = ?');
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }

    /**
     * Memeriksa apakah email sudah terdaftar di tbl_pengguna.
     *
     * @param string   $email     Alamat email yang diperiksa
     * @param int|null $excludeId ID pengguna yang dikecualikan (untuk proses update)
     * @return bool True jika email sudah digunakan, false jika belum
     */
    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare('SELECT id_pengguna FROM tbl_pengguna WHERE email = ? AND id_pengguna != ? LIMIT 1');
            $stmt->bind_param('si', $email, $excludeId);
        } else {
            $stmt = $this->conn->prepare('SELECT id_pengguna FROM tbl_pengguna WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
        }

        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    /**
     * Menambahkan data pengguna baru dengan Prepared Statement.
     *
     * @param string $nama  Nama lengkap pengguna
     * @param string $email Alamat email unik pengguna
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function createPengguna(string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO tbl_pengguna (nama, email) VALUES (?, ?)');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ss', $nama, $email);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data pengguna berdasarkan ID dengan Prepared Statement.
     *
     * @param int    $id    ID pengguna
     * @param string $nama  Nama baru pengguna
     * @param string $email Email baru pengguna
     * @return bool True jika berhasil diperbarui, false jika gagal
     */
    public function updatePengguna(int $id, string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare('UPDATE tbl_pengguna SET nama = ?, email = ? WHERE id_pengguna = ?');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssi', $nama, $email, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus data pengguna berdasarkan ID dengan Prepared Statement.
     *
     * @param int $id ID pengguna yang akan dihapus
     * @return bool True jika ada baris yang terhapus, false jika tidak ditemukan/gagal
     */
    public function deletePengguna(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM tbl_pengguna WHERE id_pengguna = ?');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $id);
        $executed = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $executed && $affected > 0;
    }

    // =========================================================================
    // MODUL PRODUK (tbl_produk)
    // =========================================================================

    /**
     * Mengambil seluruh data produk diurutkan dari ID terbaru.
     *
     * @return array Daftar baris data produk
     */
    public function getAllProduk(): array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM tbl_produk ORDER BY id_produk DESC';
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil satu data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID produk yang dicari
     * @return array|null Data produk jika ditemukan, atau null jika tidak ada
     */
    public function getProdukById(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id_produk, nama_produk, harga, stok FROM tbl_produk WHERE id_produk = ?');
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }

    /**
     * Menambahkan data produk baru dengan Prepared Statement.
     *
     * @param string $namaProduk Nama produk
     * @param int    $harga      Harga satuan (bilangan bulat non-negatif)
     * @param int    $stok       Jumlah stok (bilangan bulat non-negatif)
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function createProduk(string $namaProduk, int $harga, int $stok): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO tbl_produk (nama_produk, harga, stok) VALUES (?, ?, ?)');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('sii', $namaProduk, $harga, $stok);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data produk berdasarkan ID dengan Prepared Statement.
     *
     * @param int    $id         ID produk
     * @param string $namaProduk Nama baru produk
     * @param int    $harga      Harga baru produk
     * @param int    $stok       Stok baru produk
     * @return bool True jika berhasil diperbarui, false jika gagal
     */
    public function updateProduk(int $id, string $namaProduk, int $harga, int $stok): bool
    {
        $stmt = $this->conn->prepare('UPDATE tbl_produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('siii', $namaProduk, $harga, $stok, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus data produk berdasarkan ID dengan Prepared Statement.
     *
     * @param int $id ID produk yang akan dihapus
     * @return bool True jika ada baris yang terhapus, false jika tidak ditemukan/gagal
     */
    public function deleteProduk(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM tbl_produk WHERE id_produk = ?');
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $id);
        $executed = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $executed && $affected > 0;
    }
}
