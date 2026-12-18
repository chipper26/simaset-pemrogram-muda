-- ============================================================================
-- Database: db_simasetcontoh
-- Proyek  : SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Skema   : BNSP Pemrogram Muda - LSP Universitas IPWIJA
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_simasetcontoh`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_simasetcontoh`;

-- ----------------------------------------------------------------------------
-- Tabel 1: tbl_pengguna
-- Menyimpan data pengguna dengan email unik
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_pengguna` (
    `id_pengguna` INT(11) NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 2: tbl_produk
-- Menyimpan data produk beserta harga dan jumlah stok
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_produk` (
    `id_produk` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT(11) NOT NULL,
    `stok` INT(11) NOT NULL,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Data Awal (Seed Data) untuk Pengujian
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `tbl_pengguna` (`nama`, `email`) VALUES
    ('Andi Pratama', 'andi.pratama@ipwija.ac.id'),
    ('Siti Rahmawati', 'siti.rahma@ipwija.ac.id');

INSERT INTO `tbl_produk` (`nama_produk`, `harga`, `stok`)
SELECT * FROM (
    SELECT 'Laptop ASUS Vivobook 14' AS nama_produk, 8500000 AS harga, 12 AS stok
    UNION ALL
    SELECT 'Mouse Wireless Logitech', 250000, 35
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `tbl_produk` LIMIT 1);
