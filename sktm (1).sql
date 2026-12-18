-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2026 at 03:57 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sktm`
--

-- --------------------------------------------------------

--
-- Table structure for table `log_desil`
--

CREATE TABLE `log_desil` (
  `id_log` int NOT NULL,
  `nik` varchar(16) NOT NULL,
  `desil_lama` int NOT NULL,
  `desil_baru` int NOT NULL,
  `petugas` varchar(100) NOT NULL,
  `waktu` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_desil`
--

INSERT INTO `log_desil` (`id_log`, `nik`, `desil_lama`, `desil_baru`, `petugas`, `waktu`) VALUES
(1, '3303010704060008', 4, 9, 'Budi Santoso', '2026-12-13 05:28:11'),
(2, '3303010704060008', 9, 6, 'Budi Santoso', '2026-12-18 07:00:39'),
(3, '3301010101010001', 1, 2, 'Budi Santoso', '2026-12-18 09:57:07');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_sktm`
--

CREATE TABLE `pengajuan_sktm` (
  `id_pengajuan` int NOT NULL,
  `nik` char(16) NOT NULL,
  `desil_saat_pengajuan` tinyint NOT NULL,
  `keperluan` varchar(150) NOT NULL,
  `alasan_detail` text,
  `file_kk` varchar(255) DEFAULT NULL,
  `file_surat_rt_rw` varchar(255) DEFAULT NULL,
  `file_bukti_tambahan` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
  `nomor_surat` varchar(50) DEFAULT NULL,
  `catatan_admin` text,
  `id_verifikator` int DEFAULT NULL,
  `tanggal_pengajuan` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `tanggal_verifikasi` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengajuan_sktm`
--

INSERT INTO `pengajuan_sktm` (`id_pengajuan`, `nik`, `desil_saat_pengajuan`, `keperluan`, `alasan_detail`, `file_kk`, `file_surat_rt_rw`, `file_bukti_tambahan`, `status`, `nomor_surat`, `catatan_admin`, `id_verifikator`, `tanggal_pengajuan`, `tanggal_verifikasi`) VALUES
(9, '3303029984456573', 2, 'Pendidikan / Beasiswa / KIP', 'Mendaftar beasiswa KIPK', 'kk_3303029984456573-6b24ef1d5d6ce.png', '', '', 'Menunggu', NULL, NULL, NULL, '2026-12-18 08:30:21', NULL),
(10, '3303010704060008', 6, 'Pendidikan / Beasiswa / KIP', 'Mendaftar Beasiswa Bank Syariah Indonesia', 'kk_3303010704060008-6b24ef8172481.png', 'rtrw_3303010704060008-6b24ef8172714.jpeg', '', 'Disetujui', '400/001/XII/2026', '', NULL, '2026-12-18 08:32:01', '2026-12-18 15:33:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','warga') NOT NULL DEFAULT 'warga',
  `nik` char(16) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `nik`, `created_at`) VALUES
(2, '3301010101010001', '$2y$10$35Mojj0dUecP0JpGWE8y0.xFonERK4HoYtQQw/f6Wo.RqDzM9Fqr.', 'Siti Aminah', 'warga', '3301010101010001', '2026-12-09 12:12:39'),
(3, '3303010704060008', '$2y$10$ve.pU5pwbOTzsEJgegTq..Bebw4q1M3H.8iEqXsp/DrDW/Tz692oS', 'Farel Saputra', 'warga', '3303010704060008', '2026-12-13 14:35:38'),
(7, 'firman', '$2y$10$2IVR3YKiNsP6rkEHK7RPQeN6yLyT4oT.mNwe3bkEY3LqTSrXaJImq', 'Firman Setiadi', 'admin', '3303010706020003', '2026-12-18 07:26:48'),
(9, '3303010704060004', '$2y$10$EJ.sviFRrysw0R0XSN.16.Z49u570RXHS9QzuSqpL0FT1Vvys3OSu', 'Herman', 'warga', '3303010704060004', '2026-12-18 08:01:59'),
(10, 'budi', '$2y$10$2IVR3YKiNsP6rkEHK7RPQeN6yLyT4oT.mNwe3bkEY3LqTSrXaJImq', 'Budi Santoso', 'admin', '3303010706020004', '2026-12-18 08:13:52'),
(11, '3303029984456573', '$2y$10$ve.pU5pwbOTzsEJgegTq..Bebw4q1M3H.8iEqXsp/DrDW/Tz692oS', 'Brilliant Amru', 'warga', '3303029984456573', '2026-12-18 08:18:07');

-- --------------------------------------------------------

--
-- Table structure for table `warga`
--

CREATE TABLE `warga` (
  `nik` char(16) NOT NULL,
  `no_kk` char(16) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` varchar(20) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `desil` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `warga`
--

INSERT INTO `warga` (`nik`, `no_kk`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `pekerjaan`, `alamat`, `desil`) VALUES
('3301010101010001', '3301011001010008', 'Siti Aminah', 'Purwokerto', '1985-04-12', 'Perempuan', 'Islam', 'Buruh Harian Lepas', 'Dusun 1, RT 01/RW 01', 2),
('3301010101010002', '3303020705080002', 'Ahmad Fauzi', 'Purbalingga', '2004-08-20', 'Laki-laki', 'Islam', 'Mahasiswa', 'Dusun 1, RT 02/RW 01', 2),
('3303010704060004', '3303010704060006', 'Herman', 'Purbalingga', '2026-12-11', 'Laki-laki', 'Islam', '-', 'Dusun 1, RT 01/RW 01', 5),
('3303010704060008', '3303010704061118', 'Farel Saputra', 'Purbalingga', '2007-04-07', 'Laki-laki', 'Islam', 'Mahasiswa', 'Dusun 1, RT 01/RW 01\r\n', 6),
('3303010706020003', '3303010706020001', 'Firman Setiadi', 'Purbalingga', '2001-05-06', 'Laki-laki', 'Islam', 'ASN', 'Dusun 3 RT 15/ RW 05', 9),
('3303010706020004', '3303010704060006', 'Budi Santoso', 'Purbalingga', '1997-01-05', 'Laki-laki', 'Kristen', 'ASN', 'Dusun 3, RT 01/RW 01', 9),
('3303029984456573', '3303029984456575', 'Brilliant Amru', 'Purbalingga', '2007-05-07', 'Laki-laki', 'Islam', 'Mahasiswa', 'Dusun 1, RT 01/ RW 01', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `log_desil`
--
ALTER TABLE `log_desil`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `pengajuan_sktm`
--
ALTER TABLE `pengajuan_sktm`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD UNIQUE KEY `nomor_surat` (`nomor_surat`),
  ADD KEY `fk_pengajuan_warga` (`nik`),
  ADD KEY `fk_pengajuan_verifikator` (`id_verifikator`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `log_desil`
--
ALTER TABLE `log_desil`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengajuan_sktm`
--
ALTER TABLE `pengajuan_sktm`
  MODIFY `id_pengajuan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengajuan_sktm`
--
ALTER TABLE `pengajuan_sktm`
  ADD CONSTRAINT `fk_pengajuan_verifikator` FOREIGN KEY (`id_verifikator`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pengajuan_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
