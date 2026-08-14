-- =====================================================================
-- database.sql
-- Skema database Website Lelang Online (skala kecil/personal)
-- Sesuai dokumen "Desain Infrastruktur & Aplikasi - Website Lelang Online"
-- Database: MySQL 8.x
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `db_lelang` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_lelang`;

-- ---------------------------------------------------------------------
-- A. Tabel users
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `no_hp` VARCHAR(20) NULL,
  `role` ENUM('admin','penjual','pembeli') NOT NULL DEFAULT 'pembeli',
  `status_verifikasi` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- B. Tabel kategori
-- ---------------------------------------------------------------------
CREATE TABLE `kategori` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- C. Tabel barang_lelang
-- ---------------------------------------------------------------------
CREATE TABLE `barang_lelang` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_penjual` INT NOT NULL,
  `id_kategori` INT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NULL,
  `foto_utama` VARCHAR(255) NULL,
  `harga_awal` DECIMAL(15,2) NOT NULL,
  `kelipatan_bid` DECIMAL(15,2) NOT NULL DEFAULT 10000,
  `harga_saat_ini` DECIMAL(15,2) NOT NULL,
  `waktu_mulai` DATETIME NOT NULL,
  `waktu_selesai` DATETIME NOT NULL,
  `status` ENUM('draft','berjalan','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
  `id_pemenang` INT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_barang_penjual` (`id_penjual`),
  KEY `idx_barang_kategori` (`id_kategori`),
  KEY `idx_barang_status` (`status`),
  KEY `idx_barang_pemenang` (`id_pemenang`),
  CONSTRAINT `fk_barang_penjual` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`),
  CONSTRAINT `fk_barang_pemenang` FOREIGN KEY (`id_pemenang`) REFERENCES `users` (`id`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- D. Tabel barang_foto (opsional, galeri multi-foto)
-- ---------------------------------------------------------------------
CREATE TABLE `barang_foto` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_barang` INT NOT NULL,
  `path_foto` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_foto_barang` (`id_barang`),
  CONSTRAINT `fk_foto_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang_lelang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- E. Tabel bid
-- ---------------------------------------------------------------------
CREATE TABLE `bid` (
  `id` BIGINT NOT NULL AUTO_INCREMENT,
  `id_barang` INT NOT NULL,
  `id_user` INT NOT NULL,
  `nominal_bid` DECIMAL(15,2) NOT NULL,
  `waktu_bid` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bid_barang` (`id_barang`),
  KEY `idx_bid_user` (`id_user`),
  CONSTRAINT `fk_bid_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang_lelang` (`id`),
  CONSTRAINT `fk_bid_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- F. Tabel transaksi
-- ---------------------------------------------------------------------
CREATE TABLE `transaksi` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_barang` INT NOT NULL,
  `id_pembeli` INT NOT NULL,
  `total_bayar` DECIMAL(15,2) NOT NULL,
  `metode_bayar` VARCHAR(50) NULL,
  `status_bayar` ENUM('menunggu','lunas','gagal','kadaluarsa') NOT NULL DEFAULT 'menunggu',
  `id_referensi_gateway` VARCHAR(100) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_transaksi_barang` (`id_barang`),
  KEY `idx_transaksi_pembeli` (`id_pembeli`),
  CONSTRAINT `fk_transaksi_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang_lelang` (`id`),
  CONSTRAINT `fk_transaksi_pembeli` FOREIGN KEY (`id_pembeli`) REFERENCES `users` (`id`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- G. Tabel notifikasi
-- ---------------------------------------------------------------------
CREATE TABLE `notifikasi` (
  `id` BIGINT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `pesan` TEXT NOT NULL,
  `dibaca` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`id_user`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Data awal (seed) - opsional, memudahkan testing
-- ---------------------------------------------------------------------
INSERT INTO `kategori` (`nama_kategori`) VALUES
('Elektronik'), ('Barang Antik'), ('Fashion'), ('Otomotif'), ('Lainnya');

-- Password default 'admin123' (hash bcrypt) - GANTI setelah instalasi
INSERT INTO `users` (`nama`, `email`, `password`, `role`, `status_verifikasi`, `created_at`, `updated_at`) VALUES
('Administrator', 'admin@lelang.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW(), NOW());
-- Catatan: hash di atas adalah contoh untuk password "password" (bcrypt cost 10).
-- Ganti dengan hash yang dihasilkan password_hash() PHP Anda sendiri sebelum digunakan di produksi.
