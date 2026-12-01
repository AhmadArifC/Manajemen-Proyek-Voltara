-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 06:42 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `voltara`
--
CREATE DATABASE IF NOT EXISTS `voltara` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `voltara`;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail_pesanan` int UNSIGNED NOT NULL,
  `id_pesanan` int UNSIGNED NOT NULL,
  `waktu_jemput` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `total_bayar` int UNSIGNED NOT NULL,
  `metode_bayar` enum('tunai','transfer','qris','e_wallet') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tunai',
  `catatan` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail_pesanan`, `id_pesanan`, `waktu_jemput`, `waktu_selesai`, `total_bayar`, `metode_bayar`, `catatan`) VALUES
(1, 1, '2026-11-18 09:05:00', '2026-11-18 09:30:00', 38000, 'tunai', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id_drivers` int UNSIGNED NOT NULL,
  `id_users` int UNSIGNED NOT NULL,
  `merek_tipe` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plat_nomor` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_verifikasi` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `status_online` enum('online','offline') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id_drivers`, `id_users`, `merek_tipe`, `plat_nomor`, `status_verifikasi`, `status_online`, `lat`, `lng`, `updated_at`) VALUES
(1, 2, 'Contoh EV Roda 4', 'L 1234 AB', 'disetujui', 'online', -7.3230000, 112.7410000, '2026-11-18 15:10:20'),
(2, 5, 'Wuling Air EV', 'W 5678 CD', 'menunggu', 'offline', -7.2800000, 112.7500000, '2026-11-18 15:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `driver_dokumen`
--

CREATE TABLE `driver_dokumen` (
  `id_driver_dokumen` int UNSIGNED NOT NULL,
  `id_drivers` int UNSIGNED NOT NULL,
  `jenis_dokumen` enum('ktp','sim','stnk','foto_kendaraan','foto_selfie') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_dokumen` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `masa_berlaku` date DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `diverifikasi_oleh` int UNSIGNED DEFAULT NULL,
  `diverifikasi_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_dokumen`
--

INSERT INTO `driver_dokumen` (`id_driver_dokumen`, `id_drivers`, `jenis_dokumen`, `nomor_dokumen`, `file_path`, `masa_berlaku`, `status`, `catatan_admin`, `diverifikasi_oleh`, `diverifikasi_at`, `created_at`) VALUES
(1, 1, 'ktp', '3578012345670001', 'uploads/dokumen/driver1_ktp.jpg', NULL, 'disetujui', NULL, 4, '2026-11-16 13:00:00', '2026-11-16 10:05:00'),
(2, 1, 'sim', '123456789012', 'uploads/dokumen/driver1_sim.jpg', '2029-05-20', 'disetujui', NULL, 4, '2026-11-16 13:01:00', '2026-11-16 10:06:00'),
(3, 1, 'stnk', 'L 1234 AB', 'uploads/dokumen/driver1_stnk.jpg', '2027-08-15', 'disetujui', NULL, 4, '2026-11-16 13:02:00', '2026-11-16 10:07:00'),
(4, 2, 'ktp', '3578019876540002', 'uploads/dokumen/driver2_ktp.jpg', NULL, 'menunggu', NULL, NULL, NULL, '2026-11-18 15:02:00'),
(5, 2, 'sim', '987654321098', 'uploads/dokumen/driver2_sim.jpg', '2028-11-02', 'ditolak', 'Foto SIM buram, mohon unggah ulang', 4, '2026-11-18 15:20:00', '2026-11-18 15:03:00');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id_otp_codes` int UNSIGNED NOT NULL,
  `id_users` int UNSIGNED NOT NULL,
  `kode_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `expired_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id_otp_codes`, `id_users`, `kode_hash`, `attempts`, `expired_at`, `used_at`, `created_at`) VALUES
(1, 3, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2026-11-18 14:54:19', '2026-11-18 14:49:33', '2026-11-18 14:49:19'),
(2, 3, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2026-11-18 14:55:02', '2026-11-18 14:50:08', '2026-11-18 14:50:02'),
(3, 2, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2026-11-16 10:05:20', '2026-11-16 10:00:45', '2026-11-16 10:00:20'),
(4, 1, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2026-11-17 19:35:20', '2026-11-17 19:30:48', '2026-11-17 19:30:20'),
(5, 5, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2026-11-18 15:05:10', '2026-11-18 15:00:31', '2026-11-18 15:00:10');

-- --------------------------------------------------------

--
-- Table structure for table `penawaran`
--

CREATE TABLE `penawaran` (
  `id_penawaran` int UNSIGNED NOT NULL,
  `id_pesanan` int UNSIGNED NOT NULL,
  `id_drivers` int UNSIGNED NOT NULL,
  `harga_tawar` int UNSIGNED NOT NULL,
  `jarak_jemput_km` decimal(5,2) NOT NULL,
  `status` enum('menunggu','dipilih','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penawaran`
--

INSERT INTO `penawaran` (`id_penawaran`, `id_pesanan`, `id_drivers`, `harga_tawar`, `jarak_jemput_km`, `status`, `created_at`) VALUES
(1, 1, 1, 38000, 1.20, 'dipilih', '2026-11-18 08:59:00'),
(2, 2, 1, 36000, 2.10, 'menunggu', '2026-11-18 15:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int UNSIGNED NOT NULL,
  `id_penumpang` int UNSIGNED NOT NULL,
  `id_drivers` int UNSIGNED DEFAULT NULL,
  `alamat_jemput` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jemput_lat` decimal(10,7) NOT NULL,
  `jemput_lng` decimal(10,7) NOT NULL,
  `alamat_tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan_lat` decimal(10,7) NOT NULL,
  `tujuan_lng` decimal(10,7) NOT NULL,
  `jarak_km` decimal(6,2) NOT NULL,
  `tarif_min` int UNSIGNED NOT NULL,
  `tarif_max` int UNSIGNED NOT NULL,
  `harga_awal` int UNSIGNED NOT NULL,
  `harga_sepakat` int UNSIGNED DEFAULT NULL,
  `status` enum('mencari','menawar','diterima','tiba','berjalan','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mencari',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_penumpang`, `id_drivers`, `alamat_jemput`, `jemput_lat`, `jemput_lng`, `alamat_tujuan`, `tujuan_lat`, `tujuan_lng`, `jarak_km`, `tarif_min`, `tarif_max`, `harga_awal`, `harga_sepakat`, `status`, `created_at`) VALUES
(1, 1, 1, 'Jl. Manyar Kertoadi No. 15, Surabaya', -7.2900000, 112.7600000, 'UPN Veteran Jawa Timur', -7.3335000, 112.7898000, 8.50, 30000, 45000, 35000, 38000, 'selesai', '2026-11-18 08:58:00'),
(2, 3, NULL, 'Jl. Ahmad Yani No. 10, Surabaya', -7.3130000, 112.7330000, 'Tunjungan Plaza, Surabaya', -7.2625000, 112.7400000, 8.20, 30000, 44000, 34000, NULL, 'menawar', '2026-11-18 15:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int UNSIGNED NOT NULL,
  `id_pesanan` int UNSIGNED NOT NULL,
  `id_penumpang` int UNSIGNED NOT NULL,
  `id_drivers` int UNSIGNED NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pesanan`, `id_penumpang`, `id_drivers`, `rating`, `komentar`, `created_at`) VALUES
(1, 1, 1, 1, 5, 'Ramah dan tepat waktu', '2026-11-18 09:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'hanya untuk admin; penumpang/driver masuk via OTP',
  `role` enum('penumpang','driver','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penumpang',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `nama`, `email`, `no_hp`, `password_hash`, `role`, `foto`, `is_verified`, `created_at`) VALUES
(1, 'Dimas Pratama', NULL, '6281200000001', NULL, 'penumpang', NULL, 1, '2026-11-17 19:30:00'),
(2, 'Hendra Gunawan', NULL, '6281200000002', NULL, 'driver', NULL, 1, '2026-11-16 10:00:00'),
(3, 'Nabila', NULL, '6285856565199', NULL, 'penumpang', NULL, 1, '2026-11-18 14:49:00'),
(4, 'Admin Voltara', 'admin@voltara.com', '6281200000099', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, '2026-11-16 09:00:00'),
(5, 'Rudi Hartono', NULL, '6281200000005', NULL, 'driver', NULL, 1, '2026-11-18 15:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail_pesanan`),
  ADD UNIQUE KEY `uq_detail_pesanan` (`id_pesanan`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id_drivers`),
  ADD UNIQUE KEY `uq_drivers_user` (`id_users`),
  ADD UNIQUE KEY `uq_drivers_plat` (`plat_nomor`);

--
-- Indexes for table `driver_dokumen`
--
ALTER TABLE `driver_dokumen`
  ADD PRIMARY KEY (`id_driver_dokumen`),
  ADD KEY `idx_dokumen_driver` (`id_drivers`),
  ADD KEY `idx_dokumen_admin` (`diverifikasi_oleh`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id_otp_codes`),
  ADD KEY `idx_otp_user` (`id_users`);

--
-- Indexes for table `penawaran`
--
ALTER TABLE `penawaran`
  ADD PRIMARY KEY (`id_penawaran`),
  ADD KEY `idx_penawaran_pesanan` (`id_pesanan`),
  ADD KEY `idx_penawaran_driver` (`id_drivers`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `idx_pesanan_penumpang` (`id_penumpang`),
  ADD KEY `idx_pesanan_driver` (`id_drivers`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD UNIQUE KEY `uq_ulasan_pesanan` (`id_pesanan`),
  ADD KEY `idx_ulasan_penumpang` (`id_penumpang`),
  ADD KEY `idx_ulasan_driver` (`id_drivers`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `uq_users_no_hp` (`no_hp`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail_pesanan` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id_drivers` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `driver_dokumen`
--
ALTER TABLE `driver_dokumen`
  MODIFY `id_driver_dokumen` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id_otp_codes` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `penawaran`
--
ALTER TABLE `penawaran`
  MODIFY `id_penawaran` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `fk_drivers_user` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `driver_dokumen`
--
ALTER TABLE `driver_dokumen`
  ADD CONSTRAINT `fk_dokumen_admin` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id_users`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dokumen_driver` FOREIGN KEY (`id_drivers`) REFERENCES `drivers` (`id_drivers`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD CONSTRAINT `fk_otp_user` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `penawaran`
--
ALTER TABLE `penawaran`
  ADD CONSTRAINT `fk_penawaran_driver` FOREIGN KEY (`id_drivers`) REFERENCES `drivers` (`id_drivers`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penawaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_driver` FOREIGN KEY (`id_drivers`) REFERENCES `drivers` (`id_drivers`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_penumpang` FOREIGN KEY (`id_penumpang`) REFERENCES `users` (`id_users`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_ulasan_driver` FOREIGN KEY (`id_drivers`) REFERENCES `drivers` (`id_drivers`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ulasan_penumpang` FOREIGN KEY (`id_penumpang`) REFERENCES `users` (`id_users`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ulasan_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
