-- =====================================================
-- DATABASE: db_mutusaranaku
-- =====================================================

DROP DATABASE IF EXISTS `db_mutusaranaku`;
CREATE DATABASE `db_mutusaranaku`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `db_mutusaranaku`;

-- =====================================================
-- TABEL USERS
-- =====================================================

CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nis` VARCHAR(50) NOT NULL,
  `nama_lengkap` VARCHAR(255) NOT NULL,
  `kelas` VARCHAR(50) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','siswa') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis_unique` (`nis`)
) ENGINE=InnoDB;

-- =====================================================
-- TABEL KATEGORI
-- =====================================================

CREATE TABLE `kategori` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kategori_unique` (`nama_kategori`)
) ENGINE=InnoDB;

-- =====================================================
-- TABEL ASPIRASI
-- =====================================================

CREATE TABLE `aspirasi` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  `id_kategori` INT NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `isi_aspirasi` TEXT NOT NULL,
  `tanggal_submit` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`id_user`),
  INDEX (`id_kategori`),
  CONSTRAINT `fk_user`
    FOREIGN KEY (`id_user`)
    REFERENCES `users`(`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_kategori`
    FOREIGN KEY (`id_kategori`)
    REFERENCES `kategori`(`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABEL PROGRES
-- =====================================================

CREATE TABLE `progres` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_aspirasi` INT NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `keterangan` TEXT,
  `tanggal_progres` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`id_aspirasi`),
  CONSTRAINT `fk_aspirasi`
    FOREIGN KEY (`id_aspirasi`)
    REFERENCES `aspirasi`(`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DATA AWAL (DUMMY DATA)
-- =====================================================

-- USERS
-- Password:
-- admin  : admin123
-- siswa  : siswa123

INSERT INTO `users` (`nis`, `nama_lengkap`, `kelas`, `password`, `role`) VALUES
('admin123', 'Administrator Sekolah', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('2023001', 'Ahmad Fadillah', 'X IPA 1', '$2y$10$v/x9d2T2Kz5jX5n5n5n5nO8O8O8O8O8O8O8O8O8O8O8O8O8O8O8', 'siswa'),
('2023002', 'Siti Nurhaliza', 'X IPS 2', '$2y$10$v/x9d2T2Kz5jX5n5n5n5nO8O8O8O8O8O8O8O8O8O8O8O8O8O8O8', 'siswa'),
('2023003', 'Budi Santoso', 'XI IPA 1', '$2y$10$v/x9d2T2Kz5jX5n5n5n5nO8O8O8O8O8O8O8O8O8O8O8O8O8O8O8', 'siswa');

-- KATEGORI
INSERT INTO `kategori` (`nama_kategori`) VALUES
('ELEKTRONIK'),
('LABORATORIUM'),
('KEBERSIHAN'),
('EKSTRAKURIKULER');

-- ASPIRASI
INSERT INTO `aspirasi` (`id_user`, `id_kategori`, `judul`, `isi_aspirasi`) VALUES
(2, 1, 'Perbaikan Lampu Koridor Kelas X',
'Beberapa lampu di koridor kelas X sudah mati dan berkedip, sehingga mengganggu aktivitas siswa. Mohon segera diperbaiki.'),

(3, 4, 'Usul Penambahan Ekstrakurikuler Robotika',
'Banyak siswa tertarik pada teknologi dan robotika. Kami mengusulkan agar sekolah membuka ekstrakurikuler robotika.'),

(2, 3, 'Pengadaan Jaket Almamater Baru',
'Jaket almamater saat ini sudah tipis dan ukurannya kurang sesuai. Mohon pengadaan jaket baru dengan kualitas lebih baik.');

-- PROGRES
INSERT INTO `progres` (`id_aspirasi`, `status`, `keterangan`) VALUES
(1, 'Menunggu', 'Aspirasi telah diajukan dan menunggu tinjauan.'),
(2, 'Diproses', 'Usulan sedang ditinjau oleh pihak sekolah.'),
(3, 'Selesai', 'Pengadaan jaket almamater telah selesai.');
