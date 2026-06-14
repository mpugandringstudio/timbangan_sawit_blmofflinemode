CREATE DATABASE IF NOT EXISTS timbangan_sawit;
USE timbangan_sawit;

-- --------------------------------------------------------
-- Table structure for table `supir`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `supir` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `no_ktp` VARCHAR(20) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `kendaraan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kendaraan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no_polisi` VARCHAR(20) NOT NULL UNIQUE,
  `jenis` VARCHAR(50) NOT NULL,
  `kapasitas` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `supplier`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `supplier` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `alamat` TEXT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `tipe` ENUM('plasma', 'swadaya') NOT NULL DEFAULT 'swadaya',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `timbangan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `timbangan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no_tiket` VARCHAR(20) NOT NULL UNIQUE,
  `tanggal_masuk` DATETIME NOT NULL,
  `tanggal_keluar` DATETIME NULL,
  `supir_id` INT NOT NULL,
  `kendaraan_id` INT NOT NULL,
  `supplier_id` INT NOT NULL,
  `berat_bruto` DECIMAL(10,2) NOT NULL,
  `berat_tara` DECIMAL(10,2) NULL,
  `berat_netto` DECIMAL(10,2) NULL,
  `catatan` TEXT NULL,
  `status` ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`supir_id`) REFERENCES `supir` (`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `pengaturan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_perusahaan` VARCHAR(200) NOT NULL,
  `alamat` TEXT NULL,
  `telepon` VARCHAR(20) NULL,
  `harga_tbs` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Seed data for table `pengaturan`
-- --------------------------------------------------------
INSERT INTO `pengaturan` (`id`, `nama_perusahaan`, `alamat`, `telepon`, `harga_tbs`) 
VALUES (1, 'PT. Sawit Jaya Mandiri', 'Jl. Trans Sumatera KM. 45, Riau', '0812-3456-7890', 2450.00)
ON DUPLICATE KEY UPDATE id=1;

-- --------------------------------------------------------
-- Seed data for table `supir`
-- --------------------------------------------------------
INSERT INTO `supir` (`id`, `nama`, `no_ktp`, `no_hp`, `alamat`) VALUES
(1, 'Budi Santoso', '1234567890123456', '0813-1111-2222', 'Pekanbaru, Riau'),
(2, 'Agus Setiawan', '1234567890123457', '0813-3333-4444', 'Kampar, Riau'),
(3, 'Hendro Prabowo', '1234567890123458', '0813-5555-6666', 'Siak, Riau'),
(4, 'Dedi Kurniawan', '1234567890123459', '0813-7777-8888', 'Dumai, Riau'),
(5, 'Rian Hidayat', '1234567890123460', '0813-9999-0000', 'Pelalawan, Riau')
ON DUPLICATE KEY UPDATE id=id;

-- --------------------------------------------------------
-- Seed data for table `kendaraan`
-- --------------------------------------------------------
INSERT INTO `kendaraan` (`id`, `no_polisi`, `jenis`, `kapasitas`) VALUES
(1, 'BM 9123 AA', 'Colt Diesel', 8.50),
(2, 'BM 8456 CD', 'Fuso', 16.00),
(3, 'BM 7890 EF', 'Tronton', 25.00),
(4, 'BM 1234 GH', 'Colt Diesel', 8.00),
(5, 'BM 5678 IJ', 'Fuso', 15.00)
ON DUPLICATE KEY UPDATE id=id;

-- --------------------------------------------------------
-- Seed data for table `supplier`
-- --------------------------------------------------------
INSERT INTO `supplier` (`id`, `nama`, `alamat`, `no_hp`, `tipe`) VALUES
(1, 'Koperasi Tani Makmur', 'Siak', '0811-123-456', 'plasma'),
(2, 'H. Slamet', 'Kampar', '0811-234-567', 'swadaya'),
(3, 'UD. Tani Sejahtera', 'Pelalawan', '0811-345-678', 'plasma'),
(4, 'Kelompok Tani Sawit Subur', 'Bengkalis', '0811-456-789', 'swadaya'),
(5, 'CV. Palm Lestari', 'Rokan Hulu', '0811-567-890', 'plasma')
ON DUPLICATE KEY UPDATE id=id;

-- --------------------------------------------------------
-- Seed data for table `timbangan`
-- --------------------------------------------------------
INSERT INTO `timbangan` (`id`, `no_tiket`, `tanggal_masuk`, `tanggal_keluar`, `supir_id`, `kendaraan_id`, `supplier_id`, `berat_bruto`, `berat_tara`, `berat_netto`, `catatan`, `status`) VALUES
(1, 'T-202606140001', '2026-06-14 08:30:00', '2026-06-14 09:00:00', 1, 1, 1, 8500.00, 3200.00, 5300.00, 'TBS kualitas Super', 'completed'),
(2, 'T-202606140002', '2026-06-14 09:15:00', '2026-06-14 09:45:00', 2, 2, 2, 16200.00, 6100.00, 10100.00, 'TBS sedikit basah', 'completed'),
(3, 'T-202606140003', '2026-06-14 10:00:00', '2026-06-14 10:30:00', 3, 3, 3, 24800.00, 9500.00, 15300.00, 'Kualitas Ok', 'completed'),
(4, 'T-202606140004', '2026-06-14 11:30:00', NULL, 4, 4, 4, 7800.00, NULL, NULL, 'Masuk siang', 'pending'),
(5, 'T-202606140005', '2026-06-14 13:00:00', NULL, 5, 5, 5, 15000.00, NULL, NULL, 'Antri lama', 'pending')
ON DUPLICATE KEY UPDATE id=id;
