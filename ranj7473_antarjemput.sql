-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 28, 2025 at 09:39 AM
-- Server version: 10.6.22-MariaDB-cll-lve
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ranj7473_antarjemput`
--

-- --------------------------------------------------------

--
-- Table structure for table `ajapi_wa`
--

CREATE TABLE `ajapi_wa` (
  `idapiwa` int(1) NOT NULL,
  `apiwa` varchar(200) NOT NULL,
  `telepon` varchar(200) NOT NULL,
  `status` enum('aktif','nonaktif','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajapi_wa`
--

INSERT INTO `ajapi_wa` (`idapiwa`, `apiwa`, `telepon`, `status`) VALUES
(2, '0413c593-bcdc-4cd9-aceb-ad480c15efc3', '6281938076600', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `ajbanner`
--

CREATE TABLE `ajbanner` (
  `idbanner` int(10) NOT NULL,
  `uuidbanner` varchar(200) NOT NULL,
  `nama_banner` varchar(200) NOT NULL,
  `ukuran` varchar(200) NOT NULL,
  `status_banner` enum('1','2','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ajbatal`
--

CREATE TABLE `ajbatal` (
  `idbatal` int(10) NOT NULL,
  `kode_booking` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `kode_hotel` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajbatal`
--

INSERT INTO `ajbatal` (`idbatal`, `kode_booking`, `kode_driver`, `kode_hotel`, `created_at`) VALUES
(1, 'AJORD20250906005', 'AJD20250904002', 'AJH20250827002', '2025-09-06 18:00:40');

-- --------------------------------------------------------

--
-- Table structure for table `ajcs`
--

CREATE TABLE `ajcs` (
  `idcs` int(1) NOT NULL,
  `uuid_cs` varchar(200) NOT NULL,
  `telepon` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajcs`
--

INSERT INTO `ajcs` (`idcs`, `uuid_cs`, `telepon`) VALUES
(1, 'd1f76662-80f5-11f0-9984-246e962869c8', ' 6281938076600');

-- --------------------------------------------------------

--
-- Table structure for table `ajdeviden`
--

CREATE TABLE `ajdeviden` (
  `iddeviden` int(1) NOT NULL,
  `platform` int(10) NOT NULL,
  `hotel` int(10) NOT NULL,
  `driver` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajdeviden`
--

INSERT INTO `ajdeviden` (`iddeviden`, `platform`, `hotel`, `driver`) VALUES
(1, 50, 10, 30);

-- --------------------------------------------------------

--
-- Table structure for table `ajdrivers`
--

CREATE TABLE `ajdrivers` (
  `iddriver` int(11) NOT NULL,
  `uuid_driver` varchar(36) NOT NULL,
  `jenis_kendaraan` varchar(200) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `kode_driver` varchar(20) NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `nomor_unit` varchar(20) NOT NULL,
  `akun_verifikasi` enum('Terverifikasi','Belum Terverifikasi','Ditolak') DEFAULT 'Belum Terverifikasi',
  `status_akun` enum('Aktif','Nonaktif','Suspend','Blokir') DEFAULT 'Aktif',
  `kode_referral` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remember_token` varchar(64) DEFAULT NULL,
  `remember_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajdrivers`
--

INSERT INTO `ajdrivers` (`iddriver`, `uuid_driver`, `jenis_kendaraan`, `nama`, `telepon`, `password`, `kode_driver`, `tanggal_daftar`, `nomor_unit`, `akun_verifikasi`, `status_akun`, `kode_referral`, `created_at`, `updated_at`, `remember_token`, `remember_expire`) VALUES
(48, '9e0c5c5a-d535-46f5-bf8f-384b3af8d1e8', 'avansa', 'kk', '6285715593330', '$2y$10$NdN3kFP/r0TdSZdLa2ubPOVBAhNpg0ZxuhU6g4nTKJa9xZnk0GXS2', 'AJD20251021001', '2025-10-21', 'h 2342 r', 'Terverifikasi', 'Aktif', '', '2025-10-20 20:13:21', '2025-10-20 20:13:56', '7805d98eeb14a45ae7c599bf1f78788e7a5fdebf31cf375c03dc34d4cb7efe2a', '2025-11-21 03:13:39'),
(49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', 'Toyota Rush', 'Kingkin Dhyas', '6282144795760', '$2y$10$5TpLcMKsiMwEAFpE1IACPOH/Cz8vdV0z9TUl9hljQ99/.s/TLCdY.', 'AJD20251024001', '2025-10-24', 'DK 94 LER', 'Terverifikasi', 'Aktif', '', '2025-10-23 18:03:48', '2025-10-23 18:26:17', 'd4647795e3931f261ac2016e7e6fa4153cc0653526257b78102bc80113a5a47b', '2025-11-24 01:26:17'),
(50, '1163483e-9ebe-49fb-bfde-4ad2c1b76598', 'Inova', 'Kingkin Dhyas', '62817288830', '$2y$10$Q5ZRM/A4K9P.tn9W2ZEvmudF6B2QyfYSgd2DCMKhTCLh6EFBGQP82', 'AJD20251124001', '2025-11-24', 'DK1111LS', 'Terverifikasi', 'Aktif', '', '2025-11-24 04:46:51', '2025-11-24 04:55:33', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ajhotels`
--

CREATE TABLE `ajhotels` (
  `idhotel` int(11) NOT NULL,
  `uuid_hotel` varchar(36) NOT NULL,
  `kode_hotel` varchar(20) NOT NULL COMMENT 'Kode unik untuk hotel, bisa menggunakan singkatan nama',
  `nama_hotel` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `kode_zona` varchar(20) NOT NULL,
  `kabupaten` varchar(200) DEFAULT NULL,
  `kecamatan` varchar(200) DEFAULT NULL,
  `desa` varchar(200) DEFAULT NULL,
  `bintang` int(11) DEFAULT 0 COMMENT '0 untuk non-bintang, 1-5 untuk bintang',
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `kode_referral` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `img` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajhotels`
--

INSERT INTO `ajhotels` (`idhotel`, `uuid_hotel`, `kode_hotel`, `nama_hotel`, `alamat`, `telepon`, `email`, `kode_zona`, `kabupaten`, `kecamatan`, `desa`, `bintang`, `username`, `password`, `kode_referral`, `is_active`, `created_at`, `updated_at`, `img`) VALUES
(44, '68ec3a20d2cef', 'AJH20251013001', 'khotel', 'q', '085715593330', 'khotel@gmail.com', 'BDG026', 'Badung', 'Kuta Utara', 'Canggu', 2, 'khotel123', '$2y$10$HvtbNSUH.p5.cavGqV3vtOXW33QL/YxtkJhJO2I/qZ7RXJ.SpjbsK', '', 1, '2025-10-12 23:30:40', '2025-10-23 18:13:49', ''),
(45, '19b35e3e-a092-41a0-a71f-141e827204be', 'AJH20251023001', 'Bali Mandira Resort', 'Jl. Padma No.2, Legian, Kec. Kuta, Kabupaten Badung, Bali 80361', '0361751381', 'info@balimandira.com', 'BDG020', 'Badung', 'Kuta', 'Legian', 4, 'balimandira', '$2y$10$/iYU351Me/XpPt0QQKHj3.qe493JGhKacSIzoUoewMBnDkweQ6LPi', '', 1, '2025-10-23 14:05:58', '2025-11-24 04:52:12', ''),
(46, '6913e60a1f839', 'AJH20251112001', '6560190284', 'sBWsSLdujIonUsagkMQz', '2681886593', 'apenohuduxi44@gmail.com', '', NULL, NULL, NULL, 0, '', '', '', 0, '2025-11-12 01:42:34', '2025-11-12 01:42:34', '');

-- --------------------------------------------------------

--
-- Table structure for table `ajkomisi`
--

CREATE TABLE `ajkomisi` (
  `idkomisi` int(11) NOT NULL,
  `uuid_komisi` varchar(50) NOT NULL,
  `kode_booking` varchar(100) NOT NULL,
  `kode_referral` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ajkomisi`
--

INSERT INTO `ajkomisi` (`idkomisi`, `uuid_komisi`, `kode_booking`, `kode_referral`, `jumlah`, `created_at`) VALUES
(16, '68cd07b1c639f', 'AJORD20250916001', 'AJD20250919003', 1000, '2025-09-19 07:35:13'),
(17, '68cfe7ecde201', 'AJORD20250921001', 'AJD20250921001', 1000, '2025-09-21 11:56:28'),
(18, '68d038e118d91', 'AJORD20250921002', 'AJD20250922001', 1000, '2025-09-21 17:41:53'),
(19, '68d0390034e48', 'AJORD20250921001', 'AJD20250922001', 1000, '2025-09-21 17:42:24'),
(20, '68deba3f344b5', 'AJORD20251002001', 'AJD20250921001', 1000, '2025-10-02 17:45:35'),
(21, '68df619860d8d', 'AJORD20251003001', 'AJD20250921001', 1000, '2025-10-03 05:39:36'),
(22, '68e8951d6bc61', 'AJORD20251007001', 'AJD20250919001', 1000, '2025-10-10 05:09:49'),
(23, '68e9c10cb0c0d', 'AJORD20251011003', 'AJD20251011001', 1000, '2025-10-11 02:29:32'),
(24, '68ea1c97b07a4', 'AJORD20251011006', 'AJD20251011001', 1000, '2025-10-11 09:00:07'),
(25, '68ea1f142732d', 'AJORD20251011005', 'AJD20251011001', 1000, '2025-10-11 09:10:44'),
(26, '68ea21efbd933', 'AJORD20251011003', 'AJD20251011001', 1000, '2025-10-11 09:22:55'),
(27, '68eb4c0a15343', 'AJORD20251012001', 'AJD20251012001', 1000, '2025-10-12 06:34:50'),
(28, '68ebc3d58198b', 'AJORD20251012001', 'AJD20251012002', 1000, '2025-10-12 15:05:57'),
(29, '68ee75806bf19', 'AJORD20251014007', 'AJD20251014001', 1000, '2025-10-14 16:08:32'),
(30, '68f698478f3ef', 'AJORD20251021002', 'AJD20251021001', 1000, '2025-10-20 20:15:03'),
(31, '68f69c84e18c9', 'AJORD20251021001', 'AJD20251021001', 1000, '2025-10-20 20:33:08'),
(32, '68f69ca4360e3', 'AJORD20251020002', 'AJD20251021001', 1000, '2025-10-20 20:33:40'),
(33, '68fa729a198ea', 'AJORD20251024002', 'AJD20251024001', 1000, '2025-10-23 18:23:22'),
(34, '68fa7319e6232', 'AJORD20251024001', 'AJD20251024001', 1000, '2025-10-23 18:25:29'),
(35, '68fa75c5b565a', 'AJORD20251024003', 'AJD20251024001', 1000, '2025-10-23 18:36:53'),
(36, '68fafc52ec3c6', 'AJORD20251024004', 'AJD20251024001', 1000, '2025-10-24 04:10:58'),
(37, '68fdea96bc9f6', 'AJORD20251026001', 'AJD20251024001', 1000, '2025-10-26 09:32:06'),
(38, '69021c040a02c', 'AJORD20251029001', 'AJD20251024001', 1000, '2025-10-29 13:52:04');

-- --------------------------------------------------------

--
-- Table structure for table `ajlocations`
--

CREATE TABLE `ajlocations` (
  `idlocations` int(11) NOT NULL,
  `uuid_location` varchar(36) NOT NULL,
  `idzonas` int(10) DEFAULT NULL,
  `nama_lokasi` text NOT NULL,
  `kode_zona` varchar(200) NOT NULL,
  `alamat_detail` text DEFAULT NULL,
  `kategori` enum('Hotel','Wisata','Bandara','Pelabuhan','Restoran','Mal','Rumah Sakit','Villa','Lainnya') DEFAULT 'Lainnya',
  `kabupaten` varchar(200) DEFAULT NULL,
  `kecamatan` varchar(200) DEFAULT NULL,
  `desa` varchar(200) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajlocations`
--

INSERT INTO `ajlocations` (`idlocations`, `uuid_location`, `idzonas`, `nama_lokasi`, `kode_zona`, `alamat_detail`, `kategori`, `kabupaten`, `kecamatan`, `desa`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'f25eaac9-2881-4dcc-b0e9-c139f2298917', 550, 'Bandar Udara Internasional I Gusti Ngurah Rai', 'BADUNG', 'Tuban, Kuta, Kabupaten Badung, Bali, Indonesia', 'Bandara', 'Badung', 'Kuta', 'Tuban', 1, '2025-10-14 00:46:06', '2025-10-14 00:46:06'),
(2, '22a3f537-bcaf-4169-bcd7-345069d5c947', 6, 'Seminyak', 'BADUNG', 'Seminyak', 'Lainnya', 'Badung', 'Kuta', 'Seminyak', 1, '2025-10-14 00:47:11', '2025-10-14 00:47:11'),
(3, '085d96cd-30d8-40ea-b55a-9161d009768b', 550, 'Kartika Plaza', 'BADUNG', 'Jl. Kartika Plaza, Kuta, Kec. Kuta', 'Lainnya', 'Badung', 'Kuta', 'Tuban', 1, '2025-10-14 00:48:15', '2025-10-14 00:48:45'),
(4, 'ee0ea480-4acd-413e-918f-1a479867a9d0', 551, 'Petitenget', 'BADUNG', 'Petitenget', 'Lainnya', 'Badung', 'Kuta Utara', 'Kerobokan Kelod', 1, '2025-10-14 00:50:35', '2025-10-14 00:50:35'),
(5, 'cc9557dd-bc72-4566-bfb8-be4f459f47f3', 551, 'Umalas', 'BADUNG', 'Umalas', 'Lainnya', 'Badung', 'Kuta Utara', 'Kerobokan Kelod', 1, '2025-10-14 00:53:38', '2025-10-14 00:53:38'),
(6, 'a897441d-1bc2-421c-8ba0-701ea5acef68', 8, 'Canggu', 'BADUNG', 'Canggu', 'Lainnya', 'Badung', 'Kuta Utara', 'Canggu', 1, '2025-10-14 00:55:20', '2025-10-14 00:55:20'),
(7, '76634810-0fac-4c26-9bd6-888e6ccd97c7', 552, 'Pererenan', 'BADUNG', 'Pererenan', 'Lainnya', 'Badung', 'Mengwi', 'Pererenan', 1, '2025-10-14 00:56:37', '2025-10-14 00:56:37'),
(8, '2158f66f-98cc-4fc1-9de9-1b86277cc099', 8, 'Free Bali Hotel', 'BADUNG', 'Jalan Mundu Catu n.32 Canggu', 'Hotel', 'Badung', 'Kuta Utara', 'Canggu', 1, '2025-10-14 03:48:57', '2025-10-14 03:48:57');

-- --------------------------------------------------------

--
-- Table structure for table `ajloginadmin_logs`
--

CREATE TABLE `ajloginadmin_logs` (
  `idlog` int(11) NOT NULL,
  `uuid_log` varchar(36) NOT NULL,
  `username` varchar(100) NOT NULL,
  `login_time` datetime NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login_status` enum('success','failed') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajloginadmin_logs`
--

INSERT INTO `ajloginadmin_logs` (`idlog`, `uuid_log`, `username`, `login_time`, `ip_address`, `login_status`, `created_at`) VALUES
(6, '3d0ed8c0-291f-4fb8-8d72-b7011a6a4dd9', 'admin', '2025-10-19 12:57:01', '43.243.187.110', 'success', '2025-10-19 05:57:01'),
(7, 'dc93f235-ae4d-412d-8da5-b6a97a7ba139', 'admin', '2025-10-19 13:21:01', '43.243.187.110', 'success', '2025-10-19 06:21:01'),
(8, '0d2dbddf-5648-4827-96c9-9c38b972a4d0', 'admin', '2025-10-19 13:28:24', '43.243.187.110', 'success', '2025-10-19 06:28:24'),
(9, '8e12b145-f754-4144-a605-f773d3a9d020', 'admin', '2025-10-19 18:11:36', '43.243.187.110', 'success', '2025-10-19 11:11:36'),
(10, 'd8c3aadd-9a76-43b7-ba6c-7b0f1484f3a9', 'admin', '2025-10-20 22:12:45', '43.243.187.110', 'success', '2025-10-20 15:12:45'),
(11, '3ab1ed92-5028-42a9-88d0-708a724630d5', 'admin', '2025-10-21 02:31:25', '43.243.187.110', 'success', '2025-10-20 19:31:25'),
(12, '83994668-2b0b-4964-afa1-6a9cbcf5f282', 'admin', '2025-10-21 15:24:06', '59.153.130.148', 'success', '2025-10-21 08:24:06'),
(13, '16f2e68a-5552-4dd5-bf40-0e5d7da533d0', 'admin', '2025-10-23 20:04:13', '59.153.130.148', 'success', '2025-10-23 13:04:13'),
(14, '822820c0-9ea0-4aa2-a72d-b045dc09bad0', 'admin', '2025-10-23 23:21:56', '43.243.187.110', 'success', '2025-10-23 16:21:56'),
(15, '65f68bbb-6fc3-4674-8251-ea86f7edfb44', 'admin', '2025-10-24 00:37:26', '43.243.187.110', 'success', '2025-10-23 17:37:26'),
(16, '10d90770-9acf-4ca0-b75d-801758c08639', 'admin', '2025-10-24 11:09:22', '43.243.187.110', 'success', '2025-10-24 04:09:22'),
(17, '8df7ae8f-2698-45ff-b2a9-a6407eb9bd4f', 'admin', '2025-10-24 18:05:33', '43.243.187.110', 'success', '2025-10-24 11:05:33'),
(18, '2a00dc34-7117-44a3-a266-16c22a80d947', 'admin', '2025-11-24 11:50:27', '202.58.204.29', 'success', '2025-11-24 04:50:27'),
(19, 'e78f04fb-12fd-427b-b612-e6830d6b4841', 'admin', '2025-11-24 20:44:10', '43.243.187.110', 'failed', '2025-11-24 13:44:10'),
(20, '07c047a2-b64c-462b-aa57-4c4182570249', 'admin', '2025-11-24 20:44:20', '43.243.187.110', 'failed', '2025-11-24 13:44:20'),
(21, '302a904f-3cf9-4339-8963-931ea8410ea0', 'admin', '2025-11-24 20:44:38', '43.243.187.110', 'failed', '2025-11-24 13:44:38'),
(22, 'd256f1bb-563f-440c-86ac-9d3f9c3c4c4f', 'admin1234', '2025-11-24 20:46:23', '43.243.187.110', 'failed', '2025-11-24 13:46:23'),
(23, '2d5dc9aa-bae9-43ff-a5ae-9314b4cb8a1c', 'admin', '2025-11-24 20:49:22', '43.243.187.110', 'failed', '2025-11-24 13:49:22'),
(24, '72555ef1-1e37-4b50-b674-0a3aeff0dfb0', 'admin', '2025-11-24 20:49:57', '43.243.187.110', 'failed', '2025-11-24 13:49:57'),
(25, '157dab29-51b4-4014-82b4-83e0fbe462c3', 'admin', '2025-11-24 20:50:02', '43.243.187.110', 'success', '2025-11-24 13:50:02'),
(26, '1470aea3-3eb5-4180-8211-fd0957d95f5b', 'admin', '2025-11-24 21:16:57', '43.243.187.110', 'success', '2025-11-24 14:16:57'),
(27, '4b51df8d-655e-4441-8934-4f449b350113', 'admin', '2025-11-26 12:44:25', '43.243.187.110', 'success', '2025-11-26 05:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `ajlog_hotel`
--

CREATE TABLE `ajlog_hotel` (
  `idlog` int(11) NOT NULL,
  `idhotel` int(11) DEFAULT NULL,
  `uuid_hotel` varchar(36) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `waktu_login` datetime DEFAULT current_timestamp(),
  `status` enum('success','failed') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajlog_hotel`
--

INSERT INTO `ajlog_hotel` (`idlog`, `idhotel`, `uuid_hotel`, `username`, `waktu_login`, `status`, `keterangan`, `ip_address`, `user_agent`) VALUES
(1, 44, '68ec3a20d2cef', 'khotel', '2025-10-14 14:27:05', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(2, 44, '68ec3a20d2cef', 'khotel', '2025-10-14 15:13:57', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(3, 44, '68ec3a20d2cef', 'khotel', '2025-10-14 18:30:03', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(4, 44, '68ec3a20d2cef', 'khotel', '2025-10-14 19:38:31', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(5, 44, '68ec3a20d2cef', 'khotel', '2025-10-14 20:58:23', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(6, 44, '68ec3a20d2cef', 'khotel', '2025-10-15 01:59:07', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(7, 44, '68ec3a20d2cef', 'khotel', '2025-10-15 10:01:34', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(8, 44, '68ec3a20d2cef', 'khotel', '2025-10-15 11:25:14', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(9, 44, '68ec3a20d2cef', 'khotel', '2025-10-15 11:32:57', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(10, 44, '68ec3a20d2cef', 'khotel', '2025-10-15 11:56:29', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(11, 44, '68ec3a20d2cef', 'khotel', '2025-10-18 14:26:55', 'success', 'Login berhasil', '103.146.189.130', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(12, 44, '68ec3a20d2cef', 'khotel', '2025-10-19 09:56:58', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(13, 44, '68ec3a20d2cef', 'khotel', '2025-10-19 11:34:47', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(14, 44, '68ec3a20d2cef', 'khotel', '2025-10-19 14:20:49', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(15, 44, '68ec3a20d2cef', 'khotel', '2025-10-19 18:19:49', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(16, 44, '68ec3a20d2cef', 'khotel', '2025-10-19 19:08:52', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(17, 44, '68ec3a20d2cef', 'khotel', '2025-10-20 21:24:18', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(18, 44, '68ec3a20d2cef', 'khotel', '2025-10-21 00:28:42', 'success', 'Login berhasil', '43.243.187.83', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(19, 44, '68ec3a20d2cef', 'khotel', '2025-10-21 02:30:38', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(20, 44, '68ec3a20d2cef', 'khotel123', '2025-10-21 03:42:29', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(21, 0, '', 'khotel', '2025-10-21 15:26:41', 'failed', 'User tidak ditemukan atau tidak aktif', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(22, 0, '', 'khotel', '2025-10-21 15:27:27', 'failed', 'User tidak ditemukan atau tidak aktif', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(23, 0, '', 'khotel', '2025-10-21 15:27:37', 'failed', 'User tidak ditemukan atau tidak aktif', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(24, 0, '', 'khotel', '2025-10-23 20:56:47', 'failed', 'User tidak ditemukan atau tidak aktif', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(25, 0, '', 'balimandira', '2025-10-23 21:06:26', 'failed', 'User tidak ditemukan atau tidak aktif', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(26, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-10-23 21:07:27', 'success', 'Login berhasil', '59.153.130.148', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(27, 0, '', 'khotel', '2025-10-24 01:11:30', 'failed', 'User tidak ditemukan atau tidak aktif', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(28, 0, '', 'khotel', '2025-10-24 01:11:43', 'failed', 'User tidak ditemukan atau tidak aktif', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(29, 0, '', 'khotel', '2025-10-24 01:11:50', 'failed', 'User tidak ditemukan atau tidak aktif', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(30, 0, '', 'khotel', '2025-10-24 01:12:06', 'failed', 'User tidak ditemukan atau tidak aktif', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(31, 0, '', 'Khotel123', '2025-10-24 01:12:45', 'failed', 'Password salah', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(32, 44, '68ec3a20d2cef', 'khotel123', '2025-10-24 01:14:15', 'success', 'Login berhasil', '202.58.198.186', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(33, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-10-24 01:16:02', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(34, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-10-24 01:32:53', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(35, 0, '', 'balimandira', '2025-10-24 11:06:38', 'failed', 'Password salah', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(36, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-10-24 11:06:55', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(37, 44, '68ec3a20d2cef', 'khotel123', '2025-10-26 08:35:14', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(38, 0, '', 'khotel', '2025-10-26 21:14:59', 'failed', 'User tidak ditemukan atau tidak aktif', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(39, 44, '68ec3a20d2cef', 'khotel123', '2025-10-26 21:15:07', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(40, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'Balimandira', '2025-10-29 20:48:17', 'success', 'Login berhasil', '180.254.227.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Mobile Safari/537.36'),
(41, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-10-30 02:47:53', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(42, 0, '', 'balimandira', '2025-11-24 11:51:49', 'failed', 'Password salah', '202.58.204.29', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),
(43, 45, '19b35e3e-a092-41a0-a71f-141e827204be', 'balimandira', '2025-11-24 11:52:25', 'success', 'Login berhasil', '202.58.204.29', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),
(44, 0, '', 'khotel', '2025-11-24 20:53:01', 'failed', 'User tidak ditemukan atau tidak aktif', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),
(45, 44, '68ec3a20d2cef', 'khotel123', '2025-11-24 20:53:17', 'success', 'Login berhasil', '43.243.187.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `ajlog_login`
--

CREATE TABLE `ajlog_login` (
  `idlog` int(11) NOT NULL,
  `iddriver` int(11) DEFAULT NULL,
  `uuid_driver` varchar(36) DEFAULT NULL,
  `telepon` varchar(15) NOT NULL,
  `waktu_login` datetime DEFAULT current_timestamp(),
  `status` enum('success','failed') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajlog_login`
--

INSERT INTO `ajlog_login` (`idlog`, `iddriver`, `uuid_driver`, `telepon`, `waktu_login`, `status`, `keterangan`, `ip_address`) VALUES
(1, NULL, NULL, '6285715593330', '2025-10-14 22:41:46', 'failed', 'Akun tidak ditemukan atau tidak aktif', '43.243.187.110'),
(2, 47, 'eccf5721-d0a5-4c32-9908-0f604d296860', '6285715593330', '2025-10-14 22:42:53', 'success', 'Login berhasil dengan kata sandi', '43.243.187.110'),
(3, NULL, NULL, '6285715593330', '2025-10-21 03:11:12', 'failed', 'Kata sandi tidak valid', '43.243.187.110'),
(4, NULL, NULL, '6285715593330', '2025-10-21 03:11:51', 'failed', 'Kata sandi tidak valid', '43.243.187.110'),
(5, NULL, NULL, '6285715593330', '2025-10-21 03:12:05', 'failed', 'Kata sandi tidak valid', '43.243.187.110'),
(6, 48, '9e0c5c5a-d535-46f5-bf8f-384b3af8d1e8', '6285715593330', '2025-10-21 03:13:39', 'success', 'Login berhasil dengan kata sandi', '43.243.187.110'),
(7, 48, '9e0c5c5a-d535-46f5-bf8f-384b3af8d1e8', '6285715593330', '2025-10-21 03:47:00', 'success', 'Auto-login dengan remember token', '43.243.187.110'),
(8, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-24 01:04:38', 'success', 'Login berhasil dengan kata sandi', '43.243.187.110'),
(9, NULL, NULL, '6282144795760', '2025-10-24 01:07:56', 'success', 'Logout berhasil', '43.243.187.110'),
(10, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-24 01:10:54', 'success', 'Login berhasil dengan kata sandi', '43.243.187.110'),
(11, NULL, NULL, '6282144795760', '2025-10-24 01:25:59', 'success', 'Logout berhasil', '43.243.187.110'),
(12, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-24 01:26:17', 'success', 'Login berhasil dengan kata sandi', '43.243.187.110'),
(13, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-24 11:10:24', 'success', 'Auto-login dengan remember token', '43.243.187.110'),
(14, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-26 16:31:35', 'success', 'Auto-login dengan remember token', '43.243.187.110'),
(15, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-10-29 20:50:37', 'success', 'Auto-login dengan remember token', '180.254.227.18'),
(16, 49, '9ef4b38f-e2c8-473e-84a7-5082a8acf475', '6282144795760', '2025-11-04 13:41:12', 'success', 'Auto-login dengan remember token', '114.122.165.172'),
(17, NULL, NULL, '62817288830', '2025-11-24 11:49:11', 'failed', 'Kata sandi tidak valid', '202.58.204.29');

-- --------------------------------------------------------

--
-- Table structure for table `ajmatrix_price`
--

CREATE TABLE `ajmatrix_price` (
  `idprice` int(11) NOT NULL,
  `uuid_matrix` varchar(36) NOT NULL,
  `kode_matrix` varchar(20) NOT NULL,
  `kode_zona_asal` varchar(200) NOT NULL,
  `idzonas_asal` int(10) NOT NULL,
  `kabupaten_asal` varchar(200) DEFAULT NULL,
  `kecamatan_asal` varchar(200) DEFAULT NULL,
  `desa_asal` varchar(200) DEFAULT NULL,
  `kode_zona_tujuan` varchar(200) NOT NULL,
  `idzonas_tujuan` int(10) NOT NULL,
  `kabupaten_tujuan` varchar(200) DEFAULT NULL,
  `kecamatan_tujuan` varchar(200) DEFAULT NULL,
  `desa_tujuan` varchar(200) DEFAULT NULL,
  `harga_driver` decimal(12,0) NOT NULL,
  `komisi` int(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajmatrix_price`
--

INSERT INTO `ajmatrix_price` (`idprice`, `uuid_matrix`, `kode_matrix`, `kode_zona_asal`, `idzonas_asal`, `kabupaten_asal`, `kecamatan_asal`, `desa_asal`, `kode_zona_tujuan`, `idzonas_tujuan`, `kabupaten_tujuan`, `kecamatan_tujuan`, `desa_tujuan`, `harga_driver`, `komisi`, `is_active`, `created_at`, `updated_at`) VALUES
(69, 'c16db96d-9f24-4623-99fa-ed1cc6db26cc', 'AJH001', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 100000, 10, 1, '2025-10-23 16:31:10', '2025-10-23 16:31:10'),
(70, 'e026f15e-18c2-4c18-b10f-335036f43dc0', 'AJH002', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 100000, 10, 1, '2025-10-23 16:31:29', '2025-10-23 16:31:29'),
(71, 'f583f15f-90b9-4a0f-ae1d-81bc9fc78c68', 'AJH003', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 150000, 10, 1, '2025-10-23 16:31:59', '2025-10-23 18:15:39'),
(72, '23d7be2d-1ef2-4290-83f9-688feaf12047', 'AJH004', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 150000, 10, 1, '2025-10-23 16:32:31', '2025-10-23 18:15:34'),
(73, '09a17a3c-09ee-4af5-b2cd-118940379519', 'AJH005', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 100000, 10, 1, '2025-10-23 16:33:12', '2025-10-23 16:33:12'),
(74, 'a19b606c-a264-407c-bbef-ab109a8249d2', 'AJH006', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 100000, 10, 1, '2025-10-23 16:33:30', '2025-10-23 16:33:30'),
(75, 'ceaaa60b-fac0-42a9-9066-a4dcb2274645', 'AJH007', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 100000, 10, 1, '2025-10-23 16:33:47', '2025-10-23 16:33:47'),
(76, '41910f31-bd29-4ca8-8749-d78f8f44dbe8', 'AJH008', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 100000, 10, 1, '2025-10-23 16:34:01', '2025-10-23 16:34:01'),
(77, '71ade97c-c45a-4aca-b17d-e6dedc88e516', 'AJH009', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG019', 4, 'Badung', 'Kuta', 'Kuta', 150000, 10, 1, '2025-10-23 16:39:13', '2025-10-23 16:39:13'),
(78, '28040bce-4fc5-43da-8b5f-bb67177c21c7', 'AJH010', 'BDG019', 4, 'Badung', 'Kuta', 'Kuta', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 150000, 10, 1, '2025-10-23 16:39:27', '2025-10-23 16:39:27'),
(79, '3ca62b87-dc83-46c6-8534-c4564d978005', 'AJH011', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG024', 2, 'Badung', 'Kuta Selatan', 'Pecatu', 250000, 10, 1, '2025-10-23 17:18:53', '2025-10-23 17:18:53'),
(80, '6e8caf25-680b-4fbe-aac4-a07b87d1321f', 'AJH012', 'BDG024', 2, 'Badung', 'Kuta Selatan', 'Pecatu', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 250000, 10, 1, '2025-10-23 17:19:08', '2025-10-23 17:19:08'),
(81, '04bdb5d7-c4fa-4bc8-833e-52d6380c5e9b', 'AJH013', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG025', 3, 'Badung', 'Kuta Selatan', 'Ungasan', 250000, 10, 1, '2025-10-23 17:19:31', '2025-10-23 17:19:31'),
(82, 'be46c16d-ebf6-41e5-b94f-a4822ec03020', 'AJH014', 'BDG025', 3, 'Badung', 'Kuta Selatan', 'Ungasan', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 250000, 10, 1, '2025-10-23 17:19:45', '2025-10-23 17:19:45'),
(83, 'a697deb1-6b36-4f08-80d5-a8df0052986d', 'AJH015', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG023', 1, 'Badung', 'Kuta Selatan', 'Kutuh', 250000, 10, 1, '2025-10-23 17:20:22', '2025-10-23 17:20:22'),
(84, '873a65d5-f358-4777-96cf-f4b3112e2265', 'AJH016', 'BDG023', 1, 'Badung', 'Kuta Selatan', 'Kutuh', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 250000, 10, 1, '2025-10-23 17:20:38', '2025-10-23 17:20:38'),
(85, '451ba498-e240-4474-946b-d163d0b78c18', 'AJH017', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG045', 557, 'Badung', 'Kuta Selatan', 'Tanjung Benoa', 200000, 10, 1, '2025-10-23 17:21:49', '2025-10-23 17:21:49'),
(86, '901f4fa4-5da8-42f7-ad52-f39aa164ccff', 'AJH018', 'BDG045', 557, 'Badung', 'Kuta Selatan', 'Tanjung Benoa', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 200000, 10, 1, '2025-10-23 17:22:07', '2025-10-23 17:22:07'),
(87, 'd50d6bbb-b619-4be5-844c-132e3289a27a', 'AJH019', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG044', 556, 'Badung', 'Kuta Selatan', 'Jimbaran', 150000, 10, 1, '2025-10-23 17:22:23', '2025-10-23 17:22:23'),
(88, '69b89f7e-f90a-4324-aace-1ec6b42a8203', 'AJH020', 'BDG044', 556, 'Badung', 'Kuta Selatan', 'Jimbaran', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 150000, 10, 1, '2025-10-23 17:22:36', '2025-10-23 17:22:36'),
(89, 'b55606d3-bde8-4330-9b0d-ca5a4a23dd42', 'AJH021', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG026', 8, 'Badung', 'Kuta Utara', 'Canggu', 250000, 10, 1, '2025-10-23 17:23:04', '2025-10-23 17:23:04'),
(90, 'a1779640-f43f-4576-bd48-a904198951d7', 'AJH022', 'BDG026', 8, 'Badung', 'Kuta Utara', 'Canggu', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 250000, 10, 1, '2025-10-23 17:23:17', '2025-10-23 17:23:17'),
(91, '6d35120f-ad8b-4d3d-bcea-fc2582491a6c', 'AJH023', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG027', 9, 'Badung', 'Kuta Utara', 'Dalung', 200000, 10, 1, '2025-10-23 17:23:46', '2025-10-23 17:23:46'),
(92, '50ce9c76-aa0b-4f9a-bcc6-cb8945e75d11', 'AJH024', 'BDG027', 9, 'Badung', 'Kuta Utara', 'Dalung', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 200000, 10, 1, '2025-10-23 17:23:58', '2025-10-23 17:23:58'),
(93, '20c9deed-cf3b-43b1-b610-3ab5ad845468', 'AJH025', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG029', 7, 'Badung', 'Kuta Utara', 'Tibubeneng', 200000, 10, 1, '2025-10-23 17:24:23', '2025-10-23 17:24:23'),
(94, 'c887fea8-25f0-4468-a18c-9de1119ec94d', 'AJH026', 'BDG029', 7, 'Badung', 'Kuta Utara', 'Tibubeneng', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 200000, 10, 1, '2025-10-23 17:24:36', '2025-10-23 17:24:36'),
(95, 'f163979c-9e67-4498-bb41-a60f89ff8989', 'AJH027', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG046', 558, 'Badung', 'Kuta Utara', 'kerobokan Kaja', 200000, 10, 1, '2025-10-23 17:25:21', '2025-10-23 17:25:21'),
(96, '6251b004-6ad6-41f8-b970-c15ced62cd34', 'AJH028', 'BDG046', 558, 'Badung', 'Kuta Utara', 'kerobokan Kaja', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 200000, 10, 1, '2025-10-23 17:25:36', '2025-10-23 17:25:36'),
(97, '731769bf-2cdf-4144-965b-76ff4874d2c3', 'AJH029', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG028', 551, 'Badung', 'Kuta Utara', 'Kerobokan Kelod', 200000, 10, 1, '2025-10-23 17:25:54', '2025-10-23 17:25:54'),
(98, 'e3cfc754-562b-4455-b3a9-50ac1b3495ac', 'AJH030', 'BDG028', 551, 'Badung', 'Kuta Utara', 'Kerobokan Kelod', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 200000, 10, 1, '2025-10-23 17:26:05', '2025-10-23 17:26:05'),
(99, '2e75bc5a-84c3-4215-b7d5-4b0cbbbc3544', 'AJH031', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG047', 559, 'Badung', 'Mengwi', 'Buduk', 250000, 10, 1, '2025-10-23 17:39:12', '2025-10-23 17:39:12'),
(100, '1f1610ac-935e-4e74-b192-cfa713e936e3', 'AJH032', 'BDG047', 559, 'Badung', 'Mengwi', 'Buduk', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 250000, 10, 1, '2025-10-23 17:39:24', '2025-10-23 17:39:24'),
(101, '1f71a2ce-1fd0-4625-ae52-6b9a6942d52c', 'AJH033', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG048', 560, 'Badung', 'Mengwi', 'Cemagi', 350000, 10, 1, '2025-10-23 17:40:29', '2025-10-23 17:41:08'),
(102, '1ae778ef-a1d0-47a8-8555-0de7d3067fbd', 'AJH034', 'BDG048', 560, 'Badung', 'Mengwi', 'Cemagi', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 350000, 10, 1, '2025-10-23 17:40:42', '2025-10-23 17:41:02'),
(103, 'b453cf36-0042-4ab9-b79a-4237a9d6d417', 'AJH035', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG032', 10, 'Badung', 'Mengwi', 'Mengwi', 300000, 10, 1, '2025-10-23 17:42:27', '2025-10-23 17:42:27'),
(104, '2bdc09db-d2a7-4e83-96d0-b5b027338940', 'AJH036', 'BDG032', 10, 'Badung', 'Mengwi', 'Mengwi', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 300000, 10, 1, '2025-10-23 17:42:42', '2025-10-23 17:42:42'),
(105, 'ca65d82b-533d-4ffd-b9d0-54c2d4b7f7fe', 'AJH037', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG033', 552, 'Badung', 'Mengwi', 'Pererenan', 300000, 10, 1, '2025-10-23 17:43:06', '2025-10-23 17:43:06'),
(106, '241cc643-fb40-4c87-9be6-2079bb235f80', 'AJH038', 'BDG033', 552, 'Badung', 'Mengwi', 'Pererenan', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 300000, 10, 1, '2025-10-23 17:43:20', '2025-10-23 17:43:20'),
(107, '33c40ece-062f-4fd6-82f6-60e6f44900eb', 'AJH039', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG035', 14, 'Badung', 'Mengwi', 'Tumbak Bayuh', 300000, 10, 1, '2025-10-23 17:43:47', '2025-10-23 17:43:47'),
(108, 'b4224f74-07bc-4b57-8de9-254933e75df1', 'AJH040', 'BDG035', 14, 'Badung', 'Mengwi', 'Tumbak Bayuh', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 300000, 10, 1, '2025-10-23 17:44:05', '2025-10-23 17:44:05'),
(109, 'feb30609-0213-4827-94d0-48597fa18d99', 'AJH041', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG012', 33, 'Badung', 'Abiansemal', 'Sangeh', 350000, 10, 1, '2025-10-23 17:45:39', '2025-10-23 17:45:39'),
(110, '5810875e-f9d7-4f16-811a-67a950de0e2c', 'AJH042', 'BDG012', 33, 'Badung', 'Abiansemal', 'Sangeh', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 350000, 10, 1, '2025-10-23 17:45:57', '2025-10-23 17:45:57'),
(111, 'f280f07d-40fb-4e9e-ba30-70502b354b17', 'AJH043', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 150000, 10, 1, '2025-10-23 17:48:29', '2025-10-23 17:48:29'),
(112, '39c878e6-fcef-4335-877f-b78813e1306d', 'AJH044', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 150000, 10, 1, '2025-10-23 17:48:45', '2025-10-23 17:48:45'),
(113, '794aacac-4938-4de2-a358-1b60f0d4b3d5', 'AJH045', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 150000, 10, 1, '2025-10-23 17:49:13', '2025-10-23 17:49:13'),
(114, '7008f505-2907-49e2-ae4b-43aca3afec60', 'AJH046', 'BDG018', 553, 'Badung', 'Kuta', 'Kedonganan', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 150000, 10, 1, '2025-10-23 17:49:32', '2025-10-23 17:49:32'),
(115, '954049d7-85ac-44e4-885f-4f27a172afa8', 'AJH047', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG024', 2, 'Badung', 'Kuta Selatan', 'Pecatu', 300000, 10, 1, '2025-10-23 17:50:19', '2025-10-23 17:50:19'),
(116, 'a53396cb-6fdb-467e-bac0-744169b3b97f', 'AJH048', 'BDG024', 2, 'Badung', 'Kuta Selatan', 'Pecatu', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 300000, 10, 1, '2025-10-23 17:50:33', '2025-10-23 17:50:33'),
(117, '9a5b5889-651d-4a48-89b1-010af0c71e3a', 'AJH049', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG025', 3, 'Badung', 'Kuta Selatan', 'Ungasan', 300000, 10, 1, '2025-10-23 17:50:53', '2025-10-23 17:50:53'),
(118, 'fb830479-78e2-4acf-9503-22fc8596cf73', 'AJH050', 'BDG025', 3, 'Badung', 'Kuta Selatan', 'Ungasan', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 300000, 10, 1, '2025-10-23 17:51:12', '2025-10-23 17:51:12'),
(119, 'bbd4cdfe-89bc-46a7-9cff-11b71619b4ab', 'AJH051', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG045', 557, 'Badung', 'Kuta Selatan', 'Tanjung Benoa', 250000, 10, 1, '2025-10-23 17:51:31', '2025-10-23 17:51:31'),
(120, 'eaceec09-9b02-416c-a7f2-4763d2ddc260', 'AJH052', 'BDG045', 557, 'Badung', 'Kuta Selatan', 'Tanjung Benoa', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 250000, 10, 1, '2025-10-23 17:51:59', '2025-10-23 17:51:59'),
(121, 'f385caa3-56ae-4f60-b160-fd61eacb7705', 'AJH053', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG044', 556, 'Badung', 'Kuta Selatan', 'Jimbaran', 200000, 10, 1, '2025-10-23 17:52:36', '2025-10-23 17:52:36'),
(122, '43b7313b-0061-455a-a0ab-7f70e2527270', 'AJH054', 'BDG044', 556, 'Badung', 'Kuta Selatan', 'Jimbaran', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 200000, 10, 1, '2025-10-23 17:52:48', '2025-10-23 17:52:48'),
(123, '5af5326a-8a40-4751-8d72-8655ce10885b', 'AJH055', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG023', 1, 'Badung', 'Kuta Selatan', 'Kutuh', 300000, 10, 1, '2025-10-23 17:53:05', '2025-10-23 17:53:05'),
(124, '31fdb971-ede0-4a0f-b77b-78648c2c63a2', 'AJH056', 'BDG023', 1, 'Badung', 'Kuta Selatan', 'Kutuh', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 300000, 10, 1, '2025-10-23 17:53:18', '2025-10-23 17:53:18'),
(125, '13dee324-6555-4b91-9759-28d4af6b4073', 'AJH057', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG026', 8, 'Badung', 'Kuta Utara', 'Canggu', 200000, 10, 1, '2025-10-23 17:53:59', '2025-10-23 17:53:59'),
(126, '429a7d66-eb1f-4866-a78c-109cb401ea39', 'AJH058', 'BDG026', 8, 'Badung', 'Kuta Utara', 'Canggu', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 200000, 10, 1, '2025-10-23 17:54:11', '2025-10-23 17:54:11'),
(127, 'c041dc62-0a2e-4347-9563-65ccc0e74b5a', 'AJH059', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG029', 7, 'Badung', 'Kuta Utara', 'Tibubeneng', 200000, 10, 1, '2025-10-23 17:54:32', '2025-10-23 17:54:32'),
(128, 'beb4eda3-6f19-477f-b7bc-e4b4dfd87e03', 'AJH060', 'BDG029', 7, 'Badung', 'Kuta Utara', 'Tibubeneng', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 200000, 10, 1, '2025-10-23 17:54:49', '2025-10-23 17:54:49'),
(129, '445cba98-fde1-4757-adf6-dc1ca257942e', 'AJH061', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG033', 552, 'Badung', 'Mengwi', 'Pererenan', 250000, 10, 1, '2025-10-23 17:55:42', '2025-10-23 17:55:42'),
(130, 'f0378170-bccf-4ed7-9175-bd411cbd795c', 'AJH062', 'BDG033', 552, 'Badung', 'Mengwi', 'Pererenan', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 250000, 10, 1, '2025-10-23 17:55:54', '2025-10-23 17:55:54'),
(131, 'bd75974b-14ea-454f-b1c7-0905b884b5a9', 'AJH063', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG048', 560, 'Badung', 'Mengwi', 'Cemagi', 250000, 10, 1, '2025-10-23 17:56:10', '2025-10-23 17:56:10'),
(132, '8a583040-3518-4613-934c-a2286bb5e4c6', 'AJH064', 'BDG048', 560, 'Badung', 'Mengwi', 'Cemagi', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 250000, 10, 1, '2025-10-23 17:56:26', '2025-10-23 17:56:26'),
(133, '7c2f36a9-281b-45a7-bef2-20ae2b221019', 'AJH065', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'BDG049', 561, 'Badung', 'Mengwi', 'Munggu', 300000, 10, 1, '2025-10-23 17:57:36', '2025-10-23 17:57:36'),
(134, 'a068c714-e751-4e2c-8788-dde9af5b2902', 'AJH066', 'BDG049', 561, 'Badung', 'Mengwi', 'Munggu', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 300000, 10, 1, '2025-10-23 17:57:53', '2025-10-23 17:57:53'),
(135, 'e97fe8f6-4b9c-4166-aa2a-ae4dd9e22d51', 'AJH067', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 'BDG049', 561, 'Badung', 'Mengwi', 'Munggu', 250000, 10, 1, '2025-10-23 17:58:12', '2025-10-23 17:58:12'),
(136, 'f175c685-92f0-4054-bee1-0889d96dc19a', 'AJH068', 'BDG049', 561, 'Badung', 'Mengwi', 'Munggu', 'BDG021', 6, 'Badung', 'Kuta', 'Seminyak', 250000, 10, 1, '2025-10-23 17:58:27', '2025-10-23 17:58:27'),
(137, '35a4fc9d-f91d-4a09-af4c-dc68c57d95ff', 'AJH069', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 'KRS067', 562, 'Karangasem', 'Manggis', 'Candidasa', 750000, 5, 1, '2025-10-23 18:31:56', '2025-10-23 18:31:56'),
(138, '1976b7b4-21fa-4b7d-852d-21114f349859', 'AJH070', 'KRS067', 562, 'Karangasem', 'Manggis', 'Candidasa', 'BDG022', 550, 'Badung', 'Kuta', 'Tuban', 750000, 5, 1, '2025-10-23 18:32:40', '2025-10-23 18:32:40'),
(139, 'bf235076-95e0-4340-a1cc-cf5ab8336067', 'AJH071', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 'KRS067', 562, 'Karangasem', 'Manggis', 'Candidasa', 750000, 5, 1, '2025-10-23 18:33:42', '2025-10-23 18:33:42'),
(140, 'f2755230-813f-4c02-aac3-633252b2364d', 'AJH072', 'KRS067', 562, 'Karangasem', 'Manggis', 'Candidasa', 'BDG020', 5, 'Badung', 'Kuta', 'Legian', 750000, 5, 1, '2025-10-23 18:34:00', '2025-10-24 11:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `ajorders`
--

CREATE TABLE `ajorders` (
  `idorder` int(11) NOT NULL,
  `uuid_order` varchar(36) NOT NULL,
  `kode_booking` varchar(25) NOT NULL COMMENT 'Kode booking untuk customer',
  `idhotel` int(11) NOT NULL,
  `kode_hotel` varchar(20) NOT NULL,
  `nama_hotel` varchar(255) NOT NULL,
  `nama_customer` varchar(255) NOT NULL,
  `telepon_customer` varchar(20) NOT NULL,
  `jumlah_penumpang` int(11) DEFAULT 1,
  `catatan_khusus` text NOT NULL,
  `kode_zona_asal` varchar(200) NOT NULL,
  `kode_zona_tujuan` varchar(200) NOT NULL,
  `lokasi_asal` text NOT NULL,
  `lokasi_tujuan` text NOT NULL,
  `alamat_asal` text NOT NULL,
  `alamat_tujuan` text NOT NULL,
  `tanggal_pickup` date NOT NULL,
  `waktu_pickup` time NOT NULL,
  `harga_driver` decimal(12,2) NOT NULL,
  `harga_driver_ori` decimal(12,2) DEFAULT NULL,
  `harga_hotel` decimal(12,2) NOT NULL,
  `platform_fee` decimal(12,2) DEFAULT NULL,
  `platform_driver` decimal(12,2) NOT NULL,
  `metode_pembayaran` enum('Transfer','Tunai','Kartu Kredit','Debit','Invoice Hotel') DEFAULT 'Tunai',
  `status_pembayaran` enum('Pending','Lunas','Dibatalkan') DEFAULT 'Pending',
  `status_order` enum('Menunggu','Diterima','Dibatalkan','Dalam Perjalanan','Selesai','','') DEFAULT 'Menunggu',
  `is_active` tinyint(1) DEFAULT 1,
  `status_pesanan` int(2) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kode_driver` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajorders`
--

INSERT INTO `ajorders` (`idorder`, `uuid_order`, `kode_booking`, `idhotel`, `kode_hotel`, `nama_hotel`, `nama_customer`, `telepon_customer`, `jumlah_penumpang`, `catatan_khusus`, `kode_zona_asal`, `kode_zona_tujuan`, `lokasi_asal`, `lokasi_tujuan`, `alamat_asal`, `alamat_tujuan`, `tanggal_pickup`, `waktu_pickup`, `harga_driver`, `harga_driver_ori`, `harga_hotel`, `platform_fee`, `platform_driver`, `metode_pembayaran`, `status_pembayaran`, `status_order`, `is_active`, `status_pesanan`, `created_at`, `updated_at`, `kode_driver`) VALUES
(2, '2f19db0e-609a-45ec-b5c7-8af00e2df5c3', 'AJORD20251014007', 44, 'AJH20251013001', 'khotel', 'aaa', '', 1, 'aaa', 'BDG026', 'GYR025', 'aa', 'aaa', 'aa', 'aa', '2025-10-14', '00:00:08', 405000.00, 450000.00, 450000.00, 45000.00, 45000.00, 'Tunai', 'Pending', 'Selesai', 0, 4, '2025-10-14 15:06:21', '2025-10-14 16:08:32', 'AJD20251014001'),
(3, '8ae39ea7-8da3-4d00-9931-d6caca86b73e', 'AJORD20251014008', 44, 'AJH20251013001', 'khotel', 'sadsadsa', '0857188922', 1, 'sdsadsa', 'BDG001', 'BDG006', 'sadsa', 'sadsa', 'sadsad', 'sadsad', '2025-10-14', '00:00:08', 153000.00, 170000.00, 170000.00, 17000.00, 17000.00, 'Tunai', 'Pending', 'Diterima', 1, 2, '2025-10-14 16:37:02', '2025-10-20 20:47:06', 'AJD20251021001'),
(11, 'e6043387-56de-4c6f-88ce-3491e4d797d1', 'AJORD20251020001', 44, 'AJH20251013001', 'khotel', 'tes kostumer', '', 2, 'catatan customer', 'BDG001', 'BDG003', 'lokasi 1', 'lokasi 2', 'alamat lokasi 1``', 'alamat lokasi 2', '2025-10-20', '00:00:08', 167400.00, 180000.00, 216000.00, 21600.00, 12600.00, 'Tunai', 'Pending', 'Dalam Perjalanan', 1, 3, '2025-10-20 15:21:34', '2025-10-20 20:34:33', 'AJD20251021001'),
(12, '8c1cc695-9a01-465b-a591-64c04f2bc766', 'AJORD20251020002', 44, 'AJH20251013001', 'khotel', 'cs 2', '', 1, '', 'BDG001', 'BDG003', 'lokasi 1', 'lokasi 2', 'alamat 1', 'alamat 2', '2025-10-20', '00:00:08', 90000.00, 100000.00, 120000.00, 12000.00, 10000.00, 'Tunai', 'Lunas', 'Selesai', 0, 4, '2025-10-20 16:48:54', '2025-10-20 20:33:40', 'AJD20251021001'),
(13, 'cc174f3c-19c9-4881-bda2-3d887aeb3fa6', 'AJORD20251021001', 44, 'AJH20251013001', 'khotel', 'dd', '', 1, 'dd', 'BDG043', 'BGL055', 'test1', 'test2', 'a1', 'a2', '2025-10-21', '00:00:08', 90000.00, 100000.00, 120000.00, 12000.00, 10000.00, 'Tunai', 'Pending', 'Selesai', 0, 4, '2025-10-20 20:03:51', '2025-10-20 20:33:08', 'AJD20251021001'),
(14, '0c230973-5735-44d4-b8f0-cf4a9ead0d31', 'AJORD20251021002', 44, 'AJH20251013001', 'khotel', 'xx', '', 1, 'sdsad', 'BDG001', 'BDG003', 'sdsa', 'sadsa', 'sadsa', 'dsaas', '2025-10-21', '00:00:08', 180000.00, 200000.00, 240000.00, 24000.00, 20000.00, 'Tunai', 'Lunas', 'Selesai', 0, 4, '2025-10-20 20:05:08', '2025-10-20 20:15:03', 'AJD20251021001'),
(15, '7d56520e-8f25-4bcb-9031-ac61c16aa348', 'AJORD20251024001', 44, 'AJH20251013001', 'khotel', 'Test customer', '', 1, '', 'BDG021', 'BDG022', 'Seminyak 1', 'Tuban 2', 'Alamat 1', 'Alamat 2', '2025-10-24', '00:00:08', 135000.00, 150000.00, 180000.00, 18000.00, 15000.00, 'Tunai', 'Lunas', 'Selesai', 0, 4, '2025-10-23 18:16:32', '2025-10-23 18:25:29', 'AJD20251024001'),
(16, '1928d397-67e8-43d9-9066-f70754db6664', 'AJORD20251024002', 45, 'AJH20251023001', 'Bali Mandira Resort', 'hadi', '0812224645', 2, '', 'BDG020', 'BDG022', 'Hotel', 'bandara', 'legian', 'tuban', '2025-10-26', '00:00:11', 90000.00, 100000.00, 120000.00, 12000.00, 10000.00, 'Transfer', 'Lunas', 'Selesai', 0, 4, '2025-10-23 18:21:00', '2025-10-23 18:23:22', 'AJD20251024001'),
(17, '333eae7f-f825-41c8-b535-ab6e5d251f33', 'AJORD20251024003', 45, 'AJH20251023001', 'Bali Mandira Resort', 'david blenger', '', 3, '', 'BDG020', 'KRS067', 'Hotel Bali Mandira', 'hotel candidasa resort', 'padma legian', 'candidasa', '2025-10-25', '00:00:08', 712500.00, 750000.00, 900000.00, 90000.00, 37500.00, 'Transfer', 'Lunas', 'Selesai', 0, 4, '2025-10-23 18:35:45', '2025-10-23 18:36:53', 'AJD20251024001'),
(18, 'f128ab6e-700b-49aa-956a-2ad69eedac9c', 'AJORD20251024004', 45, 'AJH20251023001', 'Bali Mandira Resort', 'sadsadsa', '0812224645', 2, '', 'BDG020', 'KRS067', 'Hotel Bali Mandira', 'hotel candidasa resort', 'hfhhg', 'gfgfdgfd', '2025-10-25', '00:00:08', 712500.00, 750000.00, 900000.00, 90000.00, 37500.00, 'Transfer', 'Lunas', 'Selesai', 0, 4, '2025-10-24 04:08:53', '2025-10-24 04:10:58', 'AJD20251024001'),
(19, '874e6394-ac4e-47b9-83ee-be68cfe38285', 'AJORD20251026001', 44, 'AJH20251013001', 'khotel', 'kk', '085715593330', 1, '', 'BDG022', 'BDG021', 'dd1', 'xx2', 'dd1', 'xx2', '2025-10-26', '00:00:08', 135000.00, 150000.00, 180000.00, 18000.00, 15000.00, 'Tunai', 'Lunas', 'Selesai', 0, 4, '2025-10-26 01:36:45', '2025-10-26 09:32:06', 'AJD20251024001'),
(20, 'd941f21d-8a56-446d-bf9c-a6bf34236417', 'AJORD20251029001', 45, 'AJH20251023001', 'Bali Mandira Resort', 'Kevin', '0817288830', 3, 'Bawa bayi', 'BDG020', 'BDG022', 'Hotel', 'Bandara', 'Legian', 'Bandara', '2025-10-30', '00:00:10', 90000.00, 100000.00, 120000.00, 12000.00, 10000.00, 'Transfer', 'Lunas', 'Selesai', 0, 4, '2025-10-29 13:50:17', '2025-10-29 13:52:04', 'AJD20251024001');

-- --------------------------------------------------------

--
-- Table structure for table `ajotp`
--

CREATE TABLE `ajotp` (
  `idotp` int(11) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `kode_otp` varchar(4) NOT NULL,
  `waktu_dibuat` datetime DEFAULT current_timestamp(),
  `waktu_kadaluarsa` datetime NOT NULL,
  `digunakan` tinyint(1) DEFAULT 0,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajotp`
--

INSERT INTO `ajotp` (`idotp`, `telepon`, `kode_otp`, `waktu_dibuat`, `waktu_kadaluarsa`, `digunakan`, `keterangan`) VALUES
(56, '6282142712287', '7660', '2025-09-16 07:59:59', '2025-09-16 08:04:59', 1, 'lupa password'),
(57, '6282142712287', '9961', '2025-09-16 08:06:20', '2025-09-16 08:11:20', 0, 'lupa password'),
(58, '6282142712287', '8798', '2025-09-16 08:07:18', '2025-09-16 08:12:18', 0, 'lupa password'),
(59, '6282142712287', '0114', '2025-09-16 08:12:34', '2025-09-16 08:17:34', 1, 'lupa password'),
(60, '6282142712287', '2366', '2025-09-16 08:36:08', '2025-09-16 08:41:08', 1, 'lupa password hotel'),
(61, '6282142712287', '4569', '2025-09-16 08:40:23', '2025-09-16 08:45:23', 1, 'lupa password hotel'),
(62, '6282142712287', '8181', '2025-09-16 08:43:52', '2025-09-16 08:48:52', 1, 'lupa password hotel'),
(63, '6282142712287', '7368', '2025-09-16 09:31:05', '2025-09-16 09:36:05', 1, 'lupa password hotel'),
(64, '6282142712287', '1984', '2025-09-16 19:44:06', '2025-09-16 19:49:06', 0, 'lupa password hotel'),
(65, '62817288830', '6594', '2025-09-17 15:49:54', '2025-09-17 15:54:54', 0, 'lupa password'),
(66, '6282142712287', '0758', '2025-09-17 19:22:17', '2025-09-17 19:27:17', 0, 'lupa password'),
(67, '6282142712287', '1710', '2025-09-17 19:23:08', '2025-09-17 19:28:08', 0, 'lupa password'),
(68, '6282142712287', '8088', '2025-09-17 19:23:36', '2025-09-17 19:28:36', 0, 'lupa password'),
(69, '6288200619456', '7544', '2025-09-17 19:24:23', '2025-09-17 19:29:23', 0, 'lupa password'),
(70, '6281938076600', '6314', '2025-09-17 19:26:08', '2025-09-17 19:31:08', 0, 'lupa password'),
(71, '6282142712287', '5702', '2025-09-17 19:27:21', '2025-09-17 19:32:21', 1, 'lupa password hotel'),
(72, '6282142712287', '2430', '2025-09-17 19:28:06', '2025-09-17 19:33:06', 0, 'lupa password'),
(73, '62817288830', '5617', '2025-09-17 19:55:44', '2025-09-17 20:00:44', 0, 'lupa password'),
(74, '6285715593330', '1618', '2025-10-04 06:25:19', '2025-10-04 06:30:19', 0, 'lupa password hotel'),
(75, '6285715593330', '9622', '2025-10-04 06:30:06', '2025-10-04 06:35:06', 0, 'lupa password hotel'),
(76, '6285715593330', '5938', '2025-10-04 06:30:56', '2025-10-04 06:35:56', 0, 'lupa password hotel'),
(77, '6285715593330', '8504', '2025-10-04 06:36:35', '2025-10-04 06:41:35', 0, 'lupa password hotel'),
(78, '6285715593330', '7157', '2025-10-04 06:36:56', '2025-10-04 06:41:56', 0, 'lupa password hotel');

-- --------------------------------------------------------

--
-- Table structure for table `ajotpdriver`
--

CREATE TABLE `ajotpdriver` (
  `idotp` int(11) NOT NULL COMMENT 'Primary Key',
  `telepon` varchar(15) NOT NULL COMMENT 'Nomor telepon driver',
  `kode_otp` varchar(4) NOT NULL COMMENT 'Kode OTP 4 digit',
  `waktu_dibuat` datetime DEFAULT current_timestamp() COMMENT 'Waktu OTP dibuat',
  `waktu_kadaluarsa` datetime NOT NULL COMMENT 'Waktu kadaluarsa OTP',
  `digunakan` tinyint(1) DEFAULT 0 COMMENT '0 = belum digunakan, 1 = sudah digunakan',
  `keterangan` varchar(200) DEFAULT NULL COMMENT 'Catatan opsional'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajotpdriver`
--

INSERT INTO `ajotpdriver` (`idotp`, `telepon`, `kode_otp`, `waktu_dibuat`, `waktu_kadaluarsa`, `digunakan`, `keterangan`) VALUES
(1, '62882006194560', '5906', '2025-09-18 19:51:55', '2025-09-18 19:56:55', 0, 'lupa password'),
(2, '62882006194560', '6962', '2025-09-18 19:57:01', '2025-09-18 20:02:01', 1, 'lupa password'),
(3, '62882006194560', '2034', '2025-09-18 20:03:12', '2025-09-18 20:08:12', 1, 'lupa password Driver'),
(4, '6282142712287', '7358', '2025-09-19 09:48:46', '2025-09-19 09:53:46', 1, 'lupa password Driver'),
(5, '6282142712287', '8304', '2025-09-19 14:08:06', '2025-09-19 14:13:06', 0, 'lupa password Driver'),
(6, '62817288830', '2973', '2025-09-19 14:09:16', '2025-09-19 14:14:16', 0, 'lupa password Driver'),
(7, '62817288830', '1645', '2025-09-19 14:10:07', '2025-09-19 14:15:07', 0, 'lupa password Driver'),
(8, '62817288830', '7438', '2025-09-19 14:21:51', '2025-09-19 14:26:51', 0, 'lupa password Driver'),
(9, '6282142712287', '8212', '2025-09-21 15:45:06', '2025-09-21 15:50:06', 1, 'lupa password Driver'),
(10, '6282142712287', '9271', '2025-09-21 18:56:49', '2025-09-21 19:01:49', 1, 'lupa password Driver'),
(11, '62817288830', '9190', '2025-09-22 00:32:20', '2025-09-22 00:37:20', 1, 'lupa password Driver'),
(12, '6282142712287', '3229', '2025-10-02 23:42:28', '2025-10-02 23:47:28', 1, 'lupa password Driver'),
(13, '6282142712287', '8894', '2025-10-04 05:46:35', '2025-10-04 05:51:35', 0, 'lupa password Driver'),
(14, '6282142712287', '8857', '2025-10-04 05:50:18', '2025-10-04 05:55:18', 0, 'lupa password Driver'),
(15, '6282142712287', '1434', '2025-10-04 05:52:14', '2025-10-04 05:57:14', 0, 'lupa password Driver'),
(16, '6282142712287', '0691', '2025-10-04 05:54:51', '2025-10-04 05:59:51', 0, 'lupa password Driver'),
(17, '6282142712287', '1425', '2025-10-04 05:55:58', '2025-10-04 06:00:58', 0, 'lupa password Driver'),
(18, '6285715593330', '2619', '2025-10-04 05:56:35', '2025-10-04 06:01:35', 0, 'lupa password Driver'),
(19, '6282142712287', '3374', '2025-10-04 05:59:10', '2025-10-04 06:04:10', 0, 'lupa password Driver'),
(20, '6285715593330', '1365', '2025-10-04 06:00:08', '2025-10-04 06:05:08', 0, 'lupa password Driver'),
(21, '6285715593330', '3046', '2025-10-04 06:01:16', '2025-10-04 06:06:16', 0, 'lupa password Driver'),
(22, '6285715593330', '6228', '2025-10-04 06:19:39', '2025-10-04 06:24:39', 0, 'lupa password Driver'),
(23, '6285715593330', '3871', '2025-10-04 06:20:59', '2025-10-04 06:25:59', 0, 'lupa password Driver'),
(24, '6285715593330', '1906', '2025-10-04 06:27:58', '2025-10-04 06:32:58', 0, 'lupa password Driver'),
(25, '6285715593330', '6264', '2025-10-04 06:35:38', '2025-10-04 06:40:38', 0, 'lupa password Driver'),
(26, '6285715593330', '6715', '2025-10-04 06:36:04', '2025-10-04 06:41:04', 0, 'lupa password Driver'),
(27, '6289670477277', '6972', '2025-10-07 12:23:32', '2025-10-07 12:28:32', 1, 'lupa password Driver'),
(28, '62817288830', '0303', '2025-10-07 12:31:48', '2025-10-07 12:36:48', 1, 'lupa password Driver'),
(29, '6285715593330', '2142', '2025-10-11 17:32:57', '2025-10-11 17:37:57', 1, 'lupa password Driver'),
(30, '6285715593330', '4259', '2025-10-15 11:46:51', '2025-10-15 11:51:51', 0, 'lupa password Driver'),
(31, '6282144795760', '1308', '2025-10-24 01:08:36', '2025-10-24 01:13:36', 0, 'lupa password Driver');

-- --------------------------------------------------------

--
-- Table structure for table `ajpenarikan`
--

CREATE TABLE `ajpenarikan` (
  `kode_penarikan` varchar(50) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `status` enum('Menunggu','Selesai','Ditolak') DEFAULT 'Menunggu',
  `tanggal_penarikan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ajprofil`
--

CREATE TABLE `ajprofil` (
  `idprofil` int(10) NOT NULL,
  `uuid_profil` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `img` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajprofil`
--

INSERT INTO `ajprofil` (`idprofil`, `uuid_profil`, `kode_driver`, `img`) VALUES
(1, 'profil_68b87a491eddb', 'AJD20250828001', 'profile_68b87cf36cdb5.jpg'),
(2, 'profil_68b888c0706c3', 'AJD20250904001', 'profile_68b888c070464.jpg'),
(3, 'profil_68b88f51954d9', 'AJD20250904002', 'profile_68b88f5195287.jpeg'),
(4, 'profil_68c2e6688a489', 'AJD20250829004', 'profile_68c2e6688a1e5.jpg'),
(5, 'profil_68c6d421042ad', 'AJD20250910001', 'profile_68c6d42036b46.jpg'),
(6, 'profil_68c7ce456e9cf', 'AJD20250915001', 'profile_68c7ce44e7b44.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ajproses`
--

CREATE TABLE `ajproses` (
  `idproses` int(20) NOT NULL,
  `uuid_proses` varchar(20) NOT NULL,
  `kode_booking` varchar(50) NOT NULL,
  `kode_hotel` varchar(50) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `status_order` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_proses` int(2) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajproses`
--

INSERT INTO `ajproses` (`idproses`, `uuid_proses`, `kode_booking`, `kode_hotel`, `kode_driver`, `status_order`, `created_at`, `status_proses`) VALUES
(72, '68ee7408e2bda', 'AJORD20251014007', 'AJH20251013001', 'AJD20251014001', 'Diterima', '2025-10-14 16:02:16', 1),
(73, '68f6981598ecd', 'AJORD20251021002', 'AJH20251013001', 'AJD20251021001', 'Diterima', '2025-10-20 20:14:13', 1),
(74, '68f699000c52e', 'AJORD20251021001', 'AJH20251013001', 'AJD20251021001', 'Diterima', '2025-10-20 20:18:08', 1),
(75, '68f69c941ad7d', 'AJORD20251020002', 'AJH20251013001', 'AJD20251021001', 'Diterima', '2025-10-20 20:33:24', 1),
(76, '68f69cd2cb66b', 'AJORD20251020001', 'AJH20251013001', 'AJD20251021001', 'Diterima', '2025-10-20 20:34:26', 1),
(77, '68f69fca52444', 'AJORD20251014008', 'AJH20251013001', 'AJD20251021001', 'Diterima', '2025-10-20 20:47:06', 1),
(78, '68fa72547e495', 'AJORD20251024001', 'AJH20251013001', 'AJD20251024001', 'Diterima', '2025-10-23 18:22:12', 1),
(79, '68fa726515aa0', 'AJORD20251024002', 'AJH20251023001', 'AJD20251024001', 'Diterima', '2025-10-23 18:22:29', 1),
(80, '68fa75b873393', 'AJORD20251024003', 'AJH20251023001', 'AJD20251024001', 'Diterima', '2025-10-23 18:36:40', 1),
(81, '68fafc4952099', 'AJORD20251024004', 'AJH20251023001', 'AJD20251024001', 'Diterima', '2025-10-24 04:10:49', 1),
(82, '68fdea873d2a5', 'AJORD20251026001', 'AJH20251013001', 'AJD20251024001', 'Diterima', '2025-10-26 09:31:51', 1),
(83, '69021bd6d15ff', 'AJORD20251029001', 'AJH20251023001', 'AJD20251024001', 'Diterima', '2025-10-29 13:51:18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ajprosesdua`
--

CREATE TABLE `ajprosesdua` (
  `idprosesdua` int(10) NOT NULL,
  `uuid_prosesdua` varchar(200) NOT NULL,
  `kode_booking` varchar(200) NOT NULL,
  `kode_hotel` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `status_order` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_proses` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajprosesdua`
--

INSERT INTO `ajprosesdua` (`idprosesdua`, `uuid_prosesdua`, `kode_booking`, `kode_hotel`, `kode_driver`, `status_order`, `created_at`, `status_proses`) VALUES
(68, '68ee7505a2238', 'AJORD20251014007', 'AJH20251013001', 'AJD20251014001', 'Dalam Perjalanan', '2025-10-14 16:06:29', 1),
(69, '68f6982c9e16d', 'AJORD20251021002', 'AJH20251013001', 'AJD20251021001', 'Dalam Perjalanan', '2025-10-20 20:14:36', 1),
(70, '68f69c04b2b50', 'AJORD20251021001', 'AJH20251013001', 'AJD20251021001', 'Dalam Perjalanan', '2025-10-20 20:31:00', 1),
(71, '68f69c9cb48ff', 'AJORD20251020002', 'AJH20251013001', 'AJD20251021001', 'Dalam Perjalanan', '2025-10-20 20:33:32', 1),
(72, '68f69cd941f08', 'AJORD20251020001', 'AJH20251013001', 'AJD20251021001', 'Dalam Perjalanan', '2025-10-20 20:34:33', 1),
(73, '68fa727bc31bb', 'AJORD20251024002', 'AJH20251023001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-23 18:22:51', 1),
(74, '68fa7289f0e5e', 'AJORD20251024001', 'AJH20251013001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-23 18:23:05', 1),
(75, '68fa75bedda4a', 'AJORD20251024003', 'AJH20251023001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-23 18:36:46', 1),
(76, '68fafc4fda3b9', 'AJORD20251024004', 'AJH20251023001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-24 04:10:55', 1),
(77, '68fdea92df1ac', 'AJORD20251026001', 'AJH20251013001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-26 09:32:02', 1),
(78, '69021bf96a997', 'AJORD20251029001', 'AJH20251023001', 'AJD20251024001', 'Dalam Perjalanan', '2025-10-29 13:51:53', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ajprosestiga`
--

CREATE TABLE `ajprosestiga` (
  `idprosestiga` int(10) NOT NULL,
  `uuid_prosestiga` varchar(200) NOT NULL,
  `kode_booking` varchar(200) NOT NULL,
  `kode_hotel` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `status_order` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_proses` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajprosestiga`
--

INSERT INTO `ajprosestiga` (`idprosestiga`, `uuid_prosestiga`, `kode_booking`, `kode_hotel`, `kode_driver`, `status_order`, `created_at`, `status_proses`) VALUES
(53, '68ee75806bf17', 'AJORD20251014007', 'AJH20251013001', 'AJD20251014001', 'Selesai', '2025-10-14 16:08:32', 1),
(54, '68f698478f3ee', 'AJORD20251021002', 'AJH20251013001', 'AJD20251021001', 'Selesai', '2025-10-20 20:15:03', 1),
(55, '68f69c84e18c7', 'AJORD20251021001', 'AJH20251013001', 'AJD20251021001', 'Selesai', '2025-10-20 20:33:08', 1),
(56, '68f69ca4360e2', 'AJORD20251020002', 'AJH20251013001', 'AJD20251021001', 'Selesai', '2025-10-20 20:33:40', 1),
(57, '68fa729a198e8', 'AJORD20251024002', 'AJH20251023001', 'AJD20251024001', 'Selesai', '2025-10-23 18:23:22', 1),
(58, '68fa7319e6231', 'AJORD20251024001', 'AJH20251013001', 'AJD20251024001', 'Selesai', '2025-10-23 18:25:29', 1),
(59, '68fa75c5b5659', 'AJORD20251024003', 'AJH20251023001', 'AJD20251024001', 'Selesai', '2025-10-23 18:36:53', 1),
(60, '68fafc52ec3c4', 'AJORD20251024004', 'AJH20251023001', 'AJD20251024001', 'Selesai', '2025-10-24 04:10:58', 1),
(61, '68fdea96bc9f4', 'AJORD20251026001', 'AJH20251013001', 'AJD20251024001', 'Selesai', '2025-10-26 09:32:06', 1),
(62, '69021c040a02b', 'AJORD20251029001', 'AJH20251023001', 'AJD20251024001', 'Selesai', '2025-10-29 13:52:04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ajrekening`
--

CREATE TABLE `ajrekening` (
  `idrekening` int(1) NOT NULL,
  `nama_rekening` varchar(200) NOT NULL,
  `nomor_rekening` varchar(200) NOT NULL,
  `bank_rekening` varchar(200) NOT NULL,
  `uuid_rekening` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajrekening`
--

INSERT INTO `ajrekening` (`idrekening`, `nama_rekening`, `nomor_rekening`, `bank_rekening`, `uuid_rekening`) VALUES
(1, 'xxxx', '213131', 'xxxx', 'sadadasdasdas');

-- --------------------------------------------------------

--
-- Table structure for table `ajrekeningdriver`
--

CREATE TABLE `ajrekeningdriver` (
  `idrekening` int(10) NOT NULL,
  `uuid_rekening` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `nama_rekening` varchar(200) NOT NULL,
  `nomor_rekening` varchar(200) NOT NULL,
  `bank_rekening` varchar(200) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ajrekeninghotel`
--

CREATE TABLE `ajrekeninghotel` (
  `idrekeninghotel` int(10) NOT NULL,
  `uuid_rekeninghotel` varchar(200) NOT NULL,
  `kode_hotel` varchar(200) NOT NULL,
  `nama_rekening` varchar(200) NOT NULL,
  `nomor_rekening` varchar(200) NOT NULL,
  `bank_rekening` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajrekeninghotel`
--

INSERT INTO `ajrekeninghotel` (`idrekeninghotel`, `uuid_rekeninghotel`, `kode_hotel`, `nama_rekening`, `nomor_rekening`, `bank_rekening`, `created_at`) VALUES
(2, 'rek_68c8c3dc2b4b17.31294081', '', 'sdf', '23423', 'BCA', '2025-09-16 01:56:44'),
(4, 'rek_68f69deea28847.19666186', 'AJH20251013001', 'sadsada', '13121', 'wqewq', '2025-10-20 20:39:10');

-- --------------------------------------------------------

--
-- Table structure for table `ajroot`
--

CREATE TABLE `ajroot` (
  `idroot` int(11) NOT NULL,
  `uuid_root` varchar(36) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('0','1') DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajroot`
--

INSERT INTO `ajroot` (`idroot`, `uuid_root`, `username`, `password`, `status`) VALUES
(4, '98178ed4-80fd-11f0-9984-246e962869c8', 'admin', '$2y$10$gc2daQUHnhrQTwpXBswFmOSQxZQOySMyDzWmCbVZ55IMiihkIHhhy', '1');

-- --------------------------------------------------------

--
-- Table structure for table `ajsetting`
--

CREATE TABLE `ajsetting` (
  `idsetting` int(10) NOT NULL,
  `setting` varchar(200) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajsetting`
--

INSERT INTO `ajsetting` (`idsetting`, `setting`, `keterangan`) VALUES
(1, '08231323331', 'telepon');

-- --------------------------------------------------------

--
-- Table structure for table `ajtestimony`
--

CREATE TABLE `ajtestimony` (
  `idtestimony` int(10) NOT NULL,
  `nama_testimony` varchar(200) NOT NULL,
  `testimony` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajtestimony`
--

INSERT INTO `ajtestimony` (`idtestimony`, `nama_testimony`, `testimony`) VALUES
(12, 'Director Hotel Santika', 'Sistem yang mudah digunakan dan responsif. Customer service juga sangat membantu ketika ada kendala.'),
(13, 'Director Hotel Santika', 'Sistem yang mudah digunakan dan responsif. Customer service juga sangat membantu ketika ada kendala.'),
(14, 'Tono, Mitra Driver', 'Sebagai driver, saya sangat terbantu dengan aplikasi ini. Penghasilan lebih terjamin dan rute yang diberikan sangat efisien.'),
(15, 'Budi, Driver', 'Layanan antarjemput.id sangat membantu operasional hotel kami. Tamu merasa lebih nyaman dengan layanan transportasi yang terintegrasi');

-- --------------------------------------------------------

--
-- Table structure for table `ajvehicle_types`
--

CREATE TABLE `ajvehicle_types` (
  `idtype` int(11) NOT NULL,
  `kode_unit` varchar(20) NOT NULL,
  `jenis_kendaraan` varchar(100) NOT NULL,
  `kapasitas_penumpang` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajvehicle_types`
--

INSERT INTO `ajvehicle_types` (`idtype`, `kode_unit`, `jenis_kendaraan`, `kapasitas_penumpang`, `is_active`, `created_at`) VALUES
(1, 'SPD_MOTOR', 'Sepeda Motor', 2, 1, '2025-08-24 14:18:34'),
(2, 'MOBIL_SEDAN', 'Mobil Sedan', 4, 1, '2025-08-24 14:18:34'),
(3, 'MOBIL_MPV', 'Mobil MPV', 6, 1, '2025-08-24 14:18:34'),
(4, 'MOBIL_SUV', 'Mobil SUV', 6, 1, '2025-08-24 14:18:34'),
(5, 'MOBIL_VAN', 'Mobil Van', 8, 1, '2025-08-24 14:18:34'),
(6, 'MOBIL_XX2', 'AVANXI2', 2, 1, '2025-08-25 12:26:20');

-- --------------------------------------------------------

--
-- Table structure for table `ajverifikasi`
--

CREATE TABLE `ajverifikasi` (
  `idverifikasi` int(11) NOT NULL,
  `uuid_verifikasi` varchar(200) NOT NULL,
  `kode_driver` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `foto_wajah` varchar(200) NOT NULL,
  `foto_ktp` varchar(200) NOT NULL,
  `foto_tabungan` varchar(200) NOT NULL,
  `foto_kendaraan` varchar(200) NOT NULL,
  `status_verifikasi` int(2) DEFAULT 1,
  `catatan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajverifikasi`
--

INSERT INTO `ajverifikasi` (`idverifikasi`, `uuid_verifikasi`, `kode_driver`, `nama`, `foto_wajah`, `foto_ktp`, `foto_tabungan`, `foto_kendaraan`, `status_verifikasi`, `catatan`, `created_at`) VALUES
(2, 'verif_68b738b5f3a08', 'AJD20250828001', 'xx123415', '', '68b7399cdd86c_1.jpg', '68b7399cdda4b_2.jpg', '68b7399cddb29_3.jpg', 1, '', '2025-09-02 18:56:24'),
(3, 'verif_68b88d98a2aaf', 'AJD20250904002', 'Kinz', '', '68b88e172e6fd_image.jpg', '68b88e186434b_image.jpg', '68b88e1aad82d_IMG_6986.jpeg', 2, 'test', '2025-09-04 16:03:00'),
(25, 'db406f9b-654c-445b-8c25-f0b7a75d504a', 'AJD20251014001', 'kk', '', '', '', '', 2, '', '2025-10-14 15:57:25'),
(26, '3d0a05f0-ab56-4028-92cc-489da93ef6e1', 'AJD20251021001', 'kk', '', '', '', '', 2, '', '2025-10-20 20:13:56'),
(27, '21673be4-08a8-4ec4-a34f-b2e28fc78150', 'AJD20251024001', 'Kingkin Dhyas', '', '', '', '', 2, '', '2025-10-23 18:09:32'),
(28, 'b8a9d540-9098-4c2c-bd51-350ffb176a8a', 'AJD20251124001', 'Kingkin Dhyas', '', '', '', '', 2, '', '2025-11-24 04:55:33');

-- --------------------------------------------------------

--
-- Table structure for table `ajzonas`
--

CREATE TABLE `ajzonas` (
  `idzonas` int(10) NOT NULL,
  `uuid_zona` varchar(100) NOT NULL,
  `kode_zona` varchar(200) NOT NULL,
  `kabupaten` varchar(200) DEFAULT NULL,
  `kecamatan` text DEFAULT NULL,
  `desa` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ajzonas`
--

INSERT INTO `ajzonas` (`idzonas`, `uuid_zona`, `kode_zona`, `kabupaten`, `kecamatan`, `desa`) VALUES
(1, 'd381e279-a75b-11f0-aca1-246e962869c8', 'BDG023', 'Badung', 'Kuta Selatan', 'Kutuh'),
(2, 'd381e4f9-a75b-11f0-aca1-246e962869c8', 'BDG024', 'Badung', 'Kuta Selatan', 'Pecatu'),
(3, 'd381e572-a75b-11f0-aca1-246e962869c8', 'BDG025', 'Badung', 'Kuta Selatan', 'Ungasan'),
(4, 'd381e593-a75b-11f0-aca1-246e962869c8', 'BDG019', 'Badung', 'Kuta', 'Kuta'),
(5, 'd381e5b7-a75b-11f0-aca1-246e962869c8', 'BDG020', 'Badung', 'Kuta', 'Legian'),
(6, 'd381e5d0-a75b-11f0-aca1-246e962869c8', 'BDG021', 'Badung', 'Kuta', 'Seminyak'),
(7, 'd381e5ec-a75b-11f0-aca1-246e962869c8', 'BDG029', 'Badung', 'Kuta Utara', 'Tibubeneng'),
(8, 'd381e604-a75b-11f0-aca1-246e962869c8', 'BDG026', 'Badung', 'Kuta Utara', 'Canggu'),
(9, 'd381e620-a75b-11f0-aca1-246e962869c8', 'BDG027', 'Badung', 'Kuta Utara', 'Dalung'),
(10, 'd381e638-a75b-11f0-aca1-246e962869c8', 'BDG032', 'Badung', 'Mengwi', 'Mengwi'),
(11, 'd381e64e-a75b-11f0-aca1-246e962869c8', 'BDG030', 'Badung', 'Mengwi', 'Abianbase'),
(12, 'd381e664-a75b-11f0-aca1-246e962869c8', 'BDG031', 'Badung', 'Mengwi', 'Kapal'),
(13, 'd381e67a-a75b-11f0-aca1-246e962869c8', 'BDG034', 'Badung', 'Mengwi', 'Sembung'),
(14, 'd381e690-a75b-11f0-aca1-246e962869c8', 'BDG035', 'Badung', 'Mengwi', 'Tumbak Bayuh'),
(15, 'd381e6a7-a75b-11f0-aca1-246e962869c8', 'BDG041', 'Badung', 'Petang', 'Petang'),
(16, 'd381e6bc-a75b-11f0-aca1-246e962869c8', 'BDG036', 'Badung', 'Petang', 'Belok'),
(17, 'd381e6d2-a75b-11f0-aca1-246e962869c8', 'BDG037', 'Badung', 'Petang', 'Carangsari'),
(18, 'd381e6e9-a75b-11f0-aca1-246e962869c8', 'BDG038', 'Badung', 'Petang', 'Getasan'),
(19, 'd381e6ff-a75b-11f0-aca1-246e962869c8', 'BDG039', 'Badung', 'Petang', 'Pangsan'),
(20, 'd381e724-a75b-11f0-aca1-246e962869c8', 'BDG040', 'Badung', 'Petang', 'Pelaga'),
(21, 'd381e748-a75b-11f0-aca1-246e962869c8', 'BDG042', 'Badung', 'Petang', 'Sulangai'),
(22, 'd381e77d-a75b-11f0-aca1-246e962869c8', 'BDG001', 'Badung', 'Abiansemal', 'Abiansemal'),
(23, 'd381e796-a75b-11f0-aca1-246e962869c8', 'BDG002', 'Badung', 'Abiansemal', 'Ayunan'),
(24, 'd381e7ad-a75b-11f0-aca1-246e962869c8', 'BDG003', 'Badung', 'Abiansemal', 'Blahkiuh'),
(25, 'd381e7c5-a75b-11f0-aca1-246e962869c8', 'BDG004', 'Badung', 'Abiansemal', 'Bongkasa'),
(26, 'd381e7dc-a75b-11f0-aca1-246e962869c8', 'BDG005', 'Badung', 'Abiansemal', 'Bongkasa Pertiwi'),
(27, 'd381e7f4-a75b-11f0-aca1-246e962869c8', 'BDG006', 'Badung', 'Abiansemal', 'Darmasaba'),
(28, 'd381e80b-a75b-11f0-aca1-246e962869c8', 'BDG007', 'Badung', 'Abiansemal', 'Dauh Yeh Cani'),
(29, 'd381e822-a75b-11f0-aca1-246e962869c8', 'BDG008', 'Badung', 'Abiansemal', 'Jagapati'),
(30, 'd381e838-a75b-11f0-aca1-246e962869c8', 'BDG009', 'Badung', 'Abiansemal', 'Mambal'),
(31, 'd381e84d-a75b-11f0-aca1-246e962869c8', 'BDG010', 'Badung', 'Abiansemal', 'Mekar Bhuwana'),
(32, 'd381e864-a75b-11f0-aca1-246e962869c8', 'BDG011', 'Badung', 'Abiansemal', 'Punggul'),
(33, 'd381e87b-a75b-11f0-aca1-246e962869c8', 'BDG012', 'Badung', 'Abiansemal', 'Sangeh'),
(34, 'd381e891-a75b-11f0-aca1-246e962869c8', 'BDG013', 'Badung', 'Abiansemal', 'Sedang'),
(35, 'd381e8a8-a75b-11f0-aca1-246e962869c8', 'BDG014', 'Badung', 'Abiansemal', 'Selat'),
(36, 'd381e8be-a75b-11f0-aca1-246e962869c8', 'BDG015', 'Badung', 'Abiansemal', 'Sibang Gede'),
(37, 'd381e8d5-a75b-11f0-aca1-246e962869c8', 'BDG016', 'Badung', 'Abiansemal', 'Sibang Kaja'),
(38, 'd381e8eb-a75b-11f0-aca1-246e962869c8', 'BDG017', 'Badung', 'Abiansemal', 'Taman'),
(39, 'd3838f31-a75b-11f0-aca1-246e962869c8', 'BGL001', 'Bangli', 'Bangli', 'Bangli'),
(40, 'd383903b-a75b-11f0-aca1-246e962869c8', 'BGL002', 'Bangli', 'Bangli', 'Bunutin'),
(41, 'd383906a-a75b-11f0-aca1-246e962869c8', 'BGL003', 'Bangli', 'Bangli', 'Kayubihi'),
(42, 'd3839083-a75b-11f0-aca1-246e962869c8', 'BGL004', 'Bangli', 'Bangli', 'Landih'),
(43, 'd383909b-a75b-11f0-aca1-246e962869c8', 'BGL005', 'Bangli', 'Bangli', 'Pengotan'),
(44, 'd38390b1-a75b-11f0-aca1-246e962869c8', 'BGL006', 'Bangli', 'Bangli', 'Tamanbali'),
(45, 'd38390fb-a75b-11f0-aca1-246e962869c8', 'BGL027', 'Bangli', 'Kintamani', 'Kintamani'),
(46, 'd383911a-a75b-11f0-aca1-246e962869c8', 'BGL007', 'Bangli', 'Kintamani', 'Abuan'),
(47, 'd3839132-a75b-11f0-aca1-246e962869c8', 'BGL008', 'Bangli', 'Kintamani', 'Awan'),
(48, 'd3839149-a75b-11f0-aca1-246e962869c8', 'BGL009', 'Bangli', 'Kintamani', 'Bantang'),
(49, 'd3839161-a75b-11f0-aca1-246e962869c8', 'BGL010', 'Bangli', 'Kintamani', 'Banua'),
(50, 'd3839177-a75b-11f0-aca1-246e962869c8', 'BGL011', 'Bangli', 'Kintamani', 'Batudinding'),
(51, 'd383918e-a75b-11f0-aca1-246e962869c8', 'BGL012', 'Bangli', 'Kintamani', 'Batur Selatan'),
(52, 'd38391a5-a75b-11f0-aca1-246e962869c8', 'BGL013', 'Bangli', 'Kintamani', 'Batur Tengah'),
(53, 'd38391bb-a75b-11f0-aca1-246e962869c8', 'BGL014', 'Bangli', 'Kintamani', 'Batur Utara'),
(54, 'd38391d1-a75b-11f0-aca1-246e962869c8', 'BGL016', 'Bangli', 'Kintamani', 'Bayungcerik'),
(55, 'd38391e8-a75b-11f0-aca1-246e962869c8', 'BGL015', 'Bangli', 'Kintamani', 'Bayung Gede'),
(56, 'd38391fc-a75b-11f0-aca1-246e962869c8', 'BGL017', 'Bangli', 'Kintamani', 'Belancan'),
(57, 'd3839213-a75b-11f0-aca1-246e962869c8', 'BGL018', 'Bangli', 'Kintamani', 'Belandingan'),
(58, 'd3839229-a75b-11f0-aca1-246e962869c8', 'BGL019', 'Bangli', 'Kintamani', 'Binyan'),
(59, 'd383923f-a75b-11f0-aca1-246e962869c8', 'BGL020', 'Bangli', 'Kintamani', 'Bunutin'),
(60, 'd3839255-a75b-11f0-aca1-246e962869c8', 'BGL021', 'Bangli', 'Kintamani', 'Catur'),
(61, 'd383926a-a75b-11f0-aca1-246e962869c8', 'BGL022', 'Bangli', 'Kintamani', 'Daup'),
(62, 'd383927e-a75b-11f0-aca1-246e962869c8', 'BGL023', 'Bangli', 'Kintamani', 'Dausa'),
(63, 'd3839294-a75b-11f0-aca1-246e962869c8', 'BGL024', 'Bangli', 'Kintamani', 'Gunungbau'),
(64, 'd38392a8-a75b-11f0-aca1-246e962869c8', 'BGL025', 'Bangli', 'Kintamani', 'Katung'),
(65, 'd38392bf-a75b-11f0-aca1-246e962869c8', 'BGL026', 'Bangli', 'Kintamani', 'Kedisan'),
(66, 'd38392d5-a75b-11f0-aca1-246e962869c8', 'BGL028', 'Bangli', 'Kintamani', 'Kintamani'),
(67, 'd38392ea-a75b-11f0-aca1-246e962869c8', 'BGL029', 'Bangli', 'Kintamani', 'Kutuh'),
(68, 'd38392ff-a75b-11f0-aca1-246e962869c8', 'BGL030', 'Bangli', 'Kintamani', 'Langgahan'),
(69, 'd3839314-a75b-11f0-aca1-246e962869c8', 'BGL031', 'Bangli', 'Kintamani', 'Lembean'),
(70, 'd383932a-a75b-11f0-aca1-246e962869c8', 'BGL032', 'Bangli', 'Kintamani', 'Mangguh'),
(71, 'd383933f-a75b-11f0-aca1-246e962869c8', 'BGL033', 'Bangli', 'Kintamani', 'Manikliyu'),
(72, 'd3839354-a75b-11f0-aca1-246e962869c8', 'BGL034', 'Bangli', 'Kintamani', 'Mengani'),
(73, 'd3839369-a75b-11f0-aca1-246e962869c8', 'BGL035', 'Bangli', 'Kintamani', 'Pinggan'),
(74, 'd383937e-a75b-11f0-aca1-246e962869c8', 'BGL036', 'Bangli', 'Kintamani', 'Satra'),
(75, 'd3839393-a75b-11f0-aca1-246e962869c8', 'BGL037', 'Bangli', 'Kintamani', 'Sekardadi'),
(76, 'd38393a8-a75b-11f0-aca1-246e962869c8', 'BGL038', 'Bangli', 'Kintamani', 'Selulung'),
(77, 'd38393be-a75b-11f0-aca1-246e962869c8', 'BGL039', 'Bangli', 'Kintamani', 'Serai'),
(78, 'd38393d3-a75b-11f0-aca1-246e962869c8', 'BGL040', 'Bangli', 'Kintamani', 'Sulahan'),
(79, 'd38393e8-a75b-11f0-aca1-246e962869c8', 'BGL041', 'Bangli', 'Kintamani', 'Terunyan'),
(80, 'd38393fd-a75b-11f0-aca1-246e962869c8', 'BGL042', 'Bangli', 'Kintamani', 'Ulian'),
(81, 'd3839412-a75b-11f0-aca1-246e962869c8', 'BGL048', 'Bangli', 'Susut', 'Susut'),
(82, 'd3839426-a75b-11f0-aca1-246e962869c8', 'BGL043', 'Bangli', 'Susut', 'Abuan'),
(83, 'd383943b-a75b-11f0-aca1-246e962869c8', 'BGL044', 'Bangli', 'Susut', 'Apuan'),
(84, 'd3839450-a75b-11f0-aca1-246e962869c8', 'BGL045', 'Bangli', 'Susut', 'Demulih'),
(85, 'd3839465-a75b-11f0-aca1-246e962869c8', 'BGL046', 'Bangli', 'Susut', 'Penglumbaran'),
(86, 'd383947a-a75b-11f0-aca1-246e962869c8', 'BGL047', 'Bangli', 'Susut', 'Selat'),
(87, 'd383948e-a75b-11f0-aca1-246e962869c8', 'BGL052', 'Bangli', 'Tembuku', 'Tembuku'),
(88, 'd38394a4-a75b-11f0-aca1-246e962869c8', 'BGL049', 'Bangli', 'Tembuku', 'Bangbang'),
(89, 'd38394bb-a75b-11f0-aca1-246e962869c8', 'BGL050', 'Bangli', 'Tembuku', 'Jehem'),
(90, 'd38394d0-a75b-11f0-aca1-246e962869c8', 'BGL051', 'Bangli', 'Tembuku', 'Peninjoan'),
(91, 'd38394e4-a75b-11f0-aca1-246e962869c8', 'BGL053', 'Bangli', 'Tembuku', 'Tembuku'),
(92, 'd38394f9-a75b-11f0-aca1-246e962869c8', 'BGL054', 'Bangli', 'Tembuku', 'Undisan'),
(93, 'd385c266-a75b-11f0-aca1-246e962869c8', 'BLL044', 'Buleleng', 'Gerokgak', 'Gerokgak'),
(94, 'd385c370-a75b-11f0-aca1-246e962869c8', 'BLL042', 'Buleleng', 'Gerokgak', 'Banyupoh'),
(95, 'd385c398-a75b-11f0-aca1-246e962869c8', 'BLL043', 'Buleleng', 'Gerokgak', 'Celukanbawang'),
(96, 'd385c3b4-a75b-11f0-aca1-246e962869c8', 'BLL045', 'Buleleng', 'Gerokgak', 'Musi'),
(97, 'd385c3d0-a75b-11f0-aca1-246e962869c8', 'BLL046', 'Buleleng', 'Gerokgak', 'Patas'),
(98, 'd385c3e7-a75b-11f0-aca1-246e962869c8', 'BLL047', 'Buleleng', 'Gerokgak', 'Pejarakan'),
(99, 'd385c3fd-a75b-11f0-aca1-246e962869c8', 'BLL048', 'Buleleng', 'Gerokgak', 'Pemuteran'),
(100, 'd385c414-a75b-11f0-aca1-246e962869c8', 'BLL049', 'Buleleng', 'Gerokgak', 'Penglatan'),
(101, 'd385c479-a75b-11f0-aca1-246e962869c8', 'BLL050', 'Buleleng', 'Gerokgak', 'Sanggalangit'),
(102, 'd385c490-a75b-11f0-aca1-246e962869c8', 'BLL051', 'Buleleng', 'Gerokgak', 'Sumberklima'),
(103, 'd385c4a6-a75b-11f0-aca1-246e962869c8', 'BLL052', 'Buleleng', 'Gerokgak', 'Tinga Tinga'),
(104, 'd385c4bd-a75b-11f0-aca1-246e962869c8', 'BLL053', 'Buleleng', 'Gerokgak', 'Tukad Sumaga'),
(105, 'd385c4d5-a75b-11f0-aca1-246e962869c8', 'BLL089', 'Buleleng', 'Seririt', 'Seririt'),
(106, 'd385c4eb-a75b-11f0-aca1-246e962869c8', 'BLL075', 'Buleleng', 'Seririt', 'Banjar Asem'),
(107, 'd385c500-a75b-11f0-aca1-246e962869c8', 'BLL076', 'Buleleng', 'Seririt', 'Bestala'),
(108, 'd385c516-a75b-11f0-aca1-246e962869c8', 'BLL077', 'Buleleng', 'Seririt', 'Bubunan'),
(109, 'd385c52d-a75b-11f0-aca1-246e962869c8', 'BLL078', 'Buleleng', 'Seririt', 'Gunungsari'),
(110, 'd385c544-a75b-11f0-aca1-246e962869c8', 'BLL079', 'Buleleng', 'Seririt', 'Joanyar'),
(111, 'd385c559-a75b-11f0-aca1-246e962869c8', 'BLL080', 'Buleleng', 'Seririt', 'Kalianget'),
(112, 'd385c56e-a75b-11f0-aca1-246e962869c8', 'BLL081', 'Buleleng', 'Seririt', 'Kendisan'),
(113, 'd385c585-a75b-11f0-aca1-246e962869c8', 'BLL082', 'Buleleng', 'Seririt', 'Kubutambahan'),
(114, 'd385c59b-a75b-11f0-aca1-246e962869c8', 'BLL083', 'Buleleng', 'Seririt', 'Munduk Bestala'),
(115, 'd385c5b1-a75b-11f0-aca1-246e962869c8', 'BLL084', 'Buleleng', 'Seririt', 'Pangkung Paruk'),
(116, 'd385c5c7-a75b-11f0-aca1-246e962869c8', 'BLL085', 'Buleleng', 'Seririt', 'Patemon'),
(117, 'd385c5dd-a75b-11f0-aca1-246e962869c8', 'BLL086', 'Buleleng', 'Seririt', 'Pengastulan'),
(118, 'd385c5f2-a75b-11f0-aca1-246e962869c8', 'BLL087', 'Buleleng', 'Seririt', 'Rangdu'),
(119, 'd385c608-a75b-11f0-aca1-246e962869c8', 'BLL088', 'Buleleng', 'Seririt', 'Ringdikit'),
(120, 'd385c61d-a75b-11f0-aca1-246e962869c8', 'BLL090', 'Buleleng', 'Seririt', 'Sulanyah'),
(121, 'd385c632-a75b-11f0-aca1-246e962869c8', 'BLL091', 'Buleleng', 'Seririt', 'Tangguwisia'),
(122, 'd385c648-a75b-11f0-aca1-246e962869c8', 'BLL092', 'Buleleng', 'Seririt', 'Umeanyar'),
(123, 'd385c65e-a75b-11f0-aca1-246e962869c8', 'BLL093', 'Buleleng', 'Seririt', 'Unggahan'),
(124, 'd385c673-a75b-11f0-aca1-246e962869c8', 'BLL033', 'Buleleng', 'Busung Biu', 'Busung Biu'),
(125, 'd385c68a-a75b-11f0-aca1-246e962869c8', 'BLL031', 'Buleleng', 'Busung Biu', 'Bebetin'),
(126, 'd385c6a3-a75b-11f0-aca1-246e962869c8', 'BLL032', 'Buleleng', 'Busung Biu', 'Bongancina'),
(127, 'd385c6b8-a75b-11f0-aca1-246e962869c8', 'BLL034', 'Buleleng', 'Busung Biu', 'Kedis'),
(128, 'd385c6cd-a75b-11f0-aca1-246e962869c8', 'BLL035', 'Buleleng', 'Busung Biu', 'Kekeran'),
(129, 'd385c6e3-a75b-11f0-aca1-246e962869c8', 'BLL036', 'Buleleng', 'Busung Biu', 'Pelapuan'),
(130, 'd385c6fa-a75b-11f0-aca1-246e962869c8', 'BLL037', 'Buleleng', 'Busung Biu', 'Pucaksari'),
(131, 'd385c70f-a75b-11f0-aca1-246e962869c8', 'BLL038', 'Buleleng', 'Busung Biu', 'Sepang'),
(132, 'd385c724-a75b-11f0-aca1-246e962869c8', 'BLL039', 'Buleleng', 'Busung Biu', 'Tista'),
(133, 'd385c73a-a75b-11f0-aca1-246e962869c8', 'BLL040', 'Buleleng', 'Busung Biu', 'Titab'),
(134, 'd385c74f-a75b-11f0-aca1-246e962869c8', 'BLL041', 'Buleleng', 'Busung Biu', 'Umejero'),
(135, 'd385c765-a75b-11f0-aca1-246e962869c8', 'BLL001', 'Buleleng', 'Banjar', 'Banjar'),
(136, 'd385c77a-a75b-11f0-aca1-246e962869c8', 'BLL002', 'Buleleng', 'Banjar', 'Banyuatis'),
(137, 'd385c78f-a75b-11f0-aca1-246e962869c8', 'BLL003', 'Buleleng', 'Banjar', 'Banyuseri'),
(138, 'd385c7a6-a75b-11f0-aca1-246e962869c8', 'BLL004', 'Buleleng', 'Banjar', 'Cempaga'),
(139, 'd385c7bb-a75b-11f0-aca1-246e962869c8', 'BLL005', 'Buleleng', 'Banjar', 'Dencarik'),
(140, 'd385c7d0-a75b-11f0-aca1-246e962869c8', 'BLL006', 'Buleleng', 'Banjar', 'Gesing'),
(141, 'd385c7e5-a75b-11f0-aca1-246e962869c8', 'BLL007', 'Buleleng', 'Banjar', 'Gobleg'),
(142, 'd385c7fa-a75b-11f0-aca1-246e962869c8', 'BLL008', 'Buleleng', 'Banjar', 'Kaliasem'),
(143, 'd385c810-a75b-11f0-aca1-246e962869c8', 'BLL009', 'Buleleng', 'Banjar', 'Kayuputih'),
(144, 'd385c825-a75b-11f0-aca1-246e962869c8', 'BLL010', 'Buleleng', 'Banjar', 'Munduk'),
(145, 'd385c83a-a75b-11f0-aca1-246e962869c8', 'BLL011', 'Buleleng', 'Banjar', 'Pedawa'),
(146, 'd385c84f-a75b-11f0-aca1-246e962869c8', 'BLL012', 'Buleleng', 'Banjar', 'Sidetapa'),
(147, 'd385c865-a75b-11f0-aca1-246e962869c8', 'BLL013', 'Buleleng', 'Banjar', 'Tampekan'),
(148, 'd385c87a-a75b-11f0-aca1-246e962869c8', 'BLL014', 'Buleleng', 'Banjar', 'Temukus'),
(149, 'd385c890-a75b-11f0-aca1-246e962869c8', 'BLL015', 'Buleleng', 'Banjar', 'Tigawasa'),
(150, 'd385c8a5-a75b-11f0-aca1-246e962869c8', 'BLL019', 'Buleleng', 'Buleleng', 'Buleleng'),
(151, 'd385c8ba-a75b-11f0-aca1-246e962869c8', 'BLL016', 'Buleleng', 'Buleleng', 'Alasangker'),
(152, 'd385c8d0-a75b-11f0-aca1-246e962869c8', 'BLL017', 'Buleleng', 'Buleleng', 'Anturan'),
(153, 'd385c8e5-a75b-11f0-aca1-246e962869c8', 'BLL018', 'Buleleng', 'Buleleng', 'Bakti Seraga'),
(154, 'd385c8fb-a75b-11f0-aca1-246e962869c8', 'BLL020', 'Buleleng', 'Buleleng', 'Jinengdalem'),
(155, 'd385c910-a75b-11f0-aca1-246e962869c8', 'BLL021', 'Buleleng', 'Buleleng', 'Kaliuntu'),
(156, 'd385c926-a75b-11f0-aca1-246e962869c8', 'BLL022', 'Buleleng', 'Buleleng', 'Kampung Anyar'),
(157, 'd385c93c-a75b-11f0-aca1-246e962869c8', 'BLL023', 'Buleleng', 'Buleleng', 'Kampung Baru'),
(158, 'd385c951-a75b-11f0-aca1-246e962869c8', 'BLL024', 'Buleleng', 'Buleleng', 'Kampung Bugis'),
(159, 'd385c966-a75b-11f0-aca1-246e962869c8', 'BLL025', 'Buleleng', 'Buleleng', 'Kampung Kajanan'),
(160, 'd385c97b-a75b-11f0-aca1-246e962869c8', 'BLL026', 'Buleleng', 'Buleleng', 'Kendran'),
(161, 'd385c992-a75b-11f0-aca1-246e962869c8', 'BLL027', 'Buleleng', 'Buleleng', 'Liligundi'),
(162, 'd385c9a6-a75b-11f0-aca1-246e962869c8', 'BLL028', 'Buleleng', 'Buleleng', 'Penarukan'),
(163, 'd385eae2-a75b-11f0-aca1-246e962869c8', 'BLL029', 'Buleleng', 'Buleleng', 'Penglatan'),
(164, 'd385eb60-a75b-11f0-aca1-246e962869c8', 'BLL030', 'Buleleng', 'Buleleng', 'Petandakan'),
(165, 'd385eb84-a75b-11f0-aca1-246e962869c8', 'BLL105', 'Buleleng', 'Sukasada', 'Sukasada'),
(166, 'd385eba0-a75b-11f0-aca1-246e962869c8', 'BLL094', 'Buleleng', 'Sukasada', 'Banyuning'),
(167, 'd385ebbb-a75b-11f0-aca1-246e962869c8', 'BLL095', 'Buleleng', 'Sukasada', 'Bengkel'),
(168, 'd385ebd4-a75b-11f0-aca1-246e962869c8', 'BLL096', 'Buleleng', 'Sukasada', 'Bungkulan'),
(169, 'd385ebec-a75b-11f0-aca1-246e962869c8', 'BLL097', 'Buleleng', 'Sukasada', 'Galungan'),
(170, 'd385ec04-a75b-11f0-aca1-246e962869c8', 'BLL098', 'Buleleng', 'Sukasada', 'Giri Emas'),
(171, 'd385ec1b-a75b-11f0-aca1-246e962869c8', 'BLL099', 'Buleleng', 'Sukasada', 'Panji'),
(172, 'd385ec33-a75b-11f0-aca1-246e962869c8', 'BLL100', 'Buleleng', 'Sukasada', 'Panji Anom'),
(173, 'd385ec4b-a75b-11f0-aca1-246e962869c8', 'BLL101', 'Buleleng', 'Sukasada', 'Pegadungan'),
(174, 'd385ec66-a75b-11f0-aca1-246e962869c8', 'BLL102', 'Buleleng', 'Sukasada', 'Sambangan'),
(175, 'd385ec7f-a75b-11f0-aca1-246e962869c8', 'BLL103', 'Buleleng', 'Sukasada', 'Selat'),
(176, 'd385ec98-a75b-11f0-aca1-246e962869c8', 'BLL104', 'Buleleng', 'Sukasada', 'Silangjana'),
(177, 'd385ecb3-a75b-11f0-aca1-246e962869c8', 'BLL106', 'Buleleng', 'Sukasada', 'Tegal Badeng'),
(178, 'd385eccd-a75b-11f0-aca1-246e962869c8', 'BLL070', 'Buleleng', 'Sawan', 'Sawan'),
(179, 'd385ece8-a75b-11f0-aca1-246e962869c8', 'BLL061', 'Buleleng', 'Sawan', 'Bebetin'),
(180, 'd385ed01-a75b-11f0-aca1-246e962869c8', 'BLL062', 'Buleleng', 'Sawan', 'Bungkulan'),
(181, 'd385ed1b-a75b-11f0-aca1-246e962869c8', 'BLL063', 'Buleleng', 'Sawan', 'Galungan'),
(182, 'd385ed35-a75b-11f0-aca1-246e962869c8', 'BLL064', 'Buleleng', 'Sawan', 'Giri Emas'),
(183, 'd385ed4c-a75b-11f0-aca1-246e962869c8', 'BLL065', 'Buleleng', 'Sawan', 'Jagaraga'),
(184, 'd385ed64-a75b-11f0-aca1-246e962869c8', 'BLL066', 'Buleleng', 'Sawan', 'Kerobokan'),
(185, 'd385ed7c-a75b-11f0-aca1-246e962869c8', 'BLL067', 'Buleleng', 'Sawan', 'Lemukih'),
(186, 'd385ed93-a75b-11f0-aca1-246e962869c8', 'BLL068', 'Buleleng', 'Sawan', 'Menyali'),
(187, 'd385edaa-a75b-11f0-aca1-246e962869c8', 'BLL069', 'Buleleng', 'Sawan', 'Sangsit'),
(188, 'd385edc1-a75b-11f0-aca1-246e962869c8', 'BLL071', 'Buleleng', 'Sawan', 'Sekumpul'),
(189, 'd385edda-a75b-11f0-aca1-246e962869c8', 'BLL072', 'Buleleng', 'Sawan', 'Sinabun'),
(190, 'd385edf2-a75b-11f0-aca1-246e962869c8', 'BLL073', 'Buleleng', 'Sawan', 'Sudaji'),
(191, 'd385ee09-a75b-11f0-aca1-246e962869c8', 'BLL074', 'Buleleng', 'Sawan', 'Suwug'),
(192, 'd385ee20-a75b-11f0-aca1-246e962869c8', 'BLL055', 'Buleleng', 'Kubutambahan', 'Kubutambahan'),
(193, 'd385ee3a-a75b-11f0-aca1-246e962869c8', 'BLL054', 'Buleleng', 'Kubutambahan', 'Bukti'),
(194, 'd385ee52-a75b-11f0-aca1-246e962869c8', 'BLL056', 'Buleleng', 'Kubutambahan', 'Mengening'),
(195, 'd385ee6b-a75b-11f0-aca1-246e962869c8', 'BLL057', 'Buleleng', 'Kubutambahan', 'Pakisan'),
(196, 'd385ee82-a75b-11f0-aca1-246e962869c8', 'BLL058', 'Buleleng', 'Kubutambahan', 'Tambakan'),
(197, 'd385ee9a-a75b-11f0-aca1-246e962869c8', 'BLL059', 'Buleleng', 'Kubutambahan', 'Tamblang'),
(198, 'd385eeb2-a75b-11f0-aca1-246e962869c8', 'BLL060', 'Buleleng', 'Kubutambahan', 'Tunjung'),
(199, 'd385eec9-a75b-11f0-aca1-246e962869c8', 'BLL115', 'Buleleng', 'Tejakula', 'Tejakula'),
(200, 'd385eee1-a75b-11f0-aca1-246e962869c8', 'BLL107', 'Buleleng', 'Tejakula', 'Bondalem'),
(201, 'd385eefa-a75b-11f0-aca1-246e962869c8', 'BLL108', 'Buleleng', 'Tejakula', 'Julah'),
(202, 'd385ef11-a75b-11f0-aca1-246e962869c8', 'BLL109', 'Buleleng', 'Tejakula', 'Les'),
(203, 'd385ef29-a75b-11f0-aca1-246e962869c8', 'BLL110', 'Buleleng', 'Tejakula', 'Madenan'),
(204, 'd385ef40-a75b-11f0-aca1-246e962869c8', 'BLL111', 'Buleleng', 'Tejakula', 'Pacung'),
(205, 'd385ef58-a75b-11f0-aca1-246e962869c8', 'BLL112', 'Buleleng', 'Tejakula', 'Penuktukan'),
(206, 'd385ef70-a75b-11f0-aca1-246e962869c8', 'BLL113', 'Buleleng', 'Tejakula', 'Sambirenteng'),
(207, 'd385ef88-a75b-11f0-aca1-246e962869c8', 'BLL114', 'Buleleng', 'Tejakula', 'Sembiran'),
(208, 'd385ef9f-a75b-11f0-aca1-246e962869c8', 'BLL117', 'Buleleng', 'Tejakula', 'Tembok'),
(209, 'd385efb6-a75b-11f0-aca1-246e962869c8', 'BLL116', 'Buleleng', 'Tejakula', 'Tejakula'),
(210, 'd386c263-a75b-11f0-aca1-246e962869c8', 'DPS009', 'Denpasar', 'Denpasar Selatan', 'Sanur'),
(211, 'd386c364-a75b-11f0-aca1-246e962869c8', 'DPS010', 'Denpasar', 'Denpasar Selatan', 'Sanur Kaja'),
(212, 'd386c393-a75b-11f0-aca1-246e962869c8', 'DPS011', 'Denpasar', 'Denpasar Selatan', 'Sanur Kauh'),
(213, 'd386c3b4-a75b-11f0-aca1-246e962869c8', 'DPS012', 'Denpasar', 'Denpasar Selatan', 'Serangan'),
(214, 'd386c3cd-a75b-11f0-aca1-246e962869c8', 'DPS014', 'Denpasar', 'Denpasar Selatan', 'Sidakarya'),
(215, 'd386c3e5-a75b-11f0-aca1-246e962869c8', 'DPS006', 'Denpasar', 'Denpasar Selatan', 'Pedungan'),
(216, 'd386c3ff-a75b-11f0-aca1-246e962869c8', 'DPS007', 'Denpasar', 'Denpasar Selatan', 'Pemogan'),
(217, 'd386c419-a75b-11f0-aca1-246e962869c8', 'DPS008', 'Denpasar', 'Denpasar Selatan', 'Renon'),
(218, 'd386c433-a75b-11f0-aca1-246e962869c8', 'DPS013', 'Denpasar', 'Denpasar Selatan', 'Sesetan'),
(219, 'd386c44b-a75b-11f0-aca1-246e962869c8', 'DPS015', 'Denpasar', 'Denpasar Timur', 'Dangin Puri'),
(220, 'd386c464-a75b-11f0-aca1-246e962869c8', 'DPS019', 'Denpasar', 'Denpasar Timur', 'Sumerta'),
(221, 'd386c47d-a75b-11f0-aca1-246e962869c8', 'DPS016', 'Denpasar', 'Denpasar Timur', 'Kesiman'),
(222, 'd386c495-a75b-11f0-aca1-246e962869c8', 'DPS018', 'Denpasar', 'Denpasar Timur', 'Penatih'),
(223, 'd386c4ad-a75b-11f0-aca1-246e962869c8', 'DPS017', 'Denpasar', 'Denpasar Timur', 'Kesiman Petilan'),
(224, 'd386c4cb-a75b-11f0-aca1-246e962869c8', 'DPS003', 'Denpasar', 'Denpasar Barat', 'Pemecutan'),
(225, 'd386c4e5-a75b-11f0-aca1-246e962869c8', 'DPS004', 'Denpasar', 'Denpasar Barat', 'Tegal Harum'),
(226, 'd386c4fd-a75b-11f0-aca1-246e962869c8', 'DPS002', 'Denpasar', 'Denpasar Barat', 'Padangsambian'),
(227, 'd386c515-a75b-11f0-aca1-246e962869c8', 'DPS001', 'Denpasar', 'Denpasar Barat', 'Dauh Puri'),
(228, 'd386c52d-a75b-11f0-aca1-246e962869c8', 'DPS005', 'Denpasar', 'Denpasar Barat', 'Tegal Kertha'),
(229, 'd386c547-a75b-11f0-aca1-246e962869c8', 'DPS023', 'Denpasar', 'Denpasar Utara', 'Tegal Jaya'),
(230, 'd386c55f-a75b-11f0-aca1-246e962869c8', 'DPS024', 'Denpasar', 'Denpasar Utara', 'Tonja'),
(231, 'd386c576-a75b-11f0-aca1-246e962869c8', 'DPS020', 'Denpasar', 'Denpasar Utara', 'Peguyangan'),
(232, 'd386c58f-a75b-11f0-aca1-246e962869c8', 'DPS021', 'Denpasar', 'Denpasar Utara', 'Peguyangan Kangin'),
(233, 'd386c5a8-a75b-11f0-aca1-246e962869c8', 'DPS022', 'Denpasar', 'Denpasar Utara', 'Pemecutan Kaja'),
(234, 'd3885192-a75b-11f0-aca1-246e962869c8', 'GYR011', 'Gianyar', 'Gianyar', 'Gianyar'),
(235, 'd388528d-a75b-11f0-aca1-246e962869c8', 'GYR009', 'Gianyar', 'Gianyar', 'Abianbase'),
(236, 'd38852bd-a75b-11f0-aca1-246e962869c8', 'GYR010', 'Gianyar', 'Gianyar', 'Bakbakan'),
(237, 'd38852dd-a75b-11f0-aca1-246e962869c8', 'GYR012', 'Gianyar', 'Gianyar', 'Lemet'),
(238, 'd3885af5-a75b-11f0-aca1-246e962869c8', 'GYR013', 'Gianyar', 'Gianyar', 'Samplangan'),
(239, 'd3885b2f-a75b-11f0-aca1-246e962869c8', 'GYR014', 'Gianyar', 'Gianyar', 'Serongga'),
(240, 'd3885b4b-a75b-11f0-aca1-246e962869c8', 'GYR015', 'Gianyar', 'Gianyar', 'Sumita'),
(241, 'd3885b66-a75b-11f0-aca1-246e962869c8', 'GYR016', 'Gianyar', 'Gianyar', 'Tegal Tugu'),
(242, 'd3885b81-a75b-11f0-aca1-246e962869c8', 'GYR017', 'Gianyar', 'Gianyar', 'Temesi'),
(243, 'd3885b9b-a75b-11f0-aca1-246e962869c8', 'GYR018', 'Gianyar', 'Gianyar', 'Tulikup'),
(244, 'd3885bb6-a75b-11f0-aca1-246e962869c8', 'GYR019', 'Gianyar', 'Gianyar', 'Tumbak Bayuh'),
(245, 'd3885bd2-a75b-11f0-aca1-246e962869c8', 'GYR037', 'Gianyar', 'Sukawati', 'Sukawati'),
(246, 'd3885bea-a75b-11f0-aca1-246e962869c8', 'GYR027', 'Gianyar', 'Sukawati', 'Batuan'),
(247, 'd3885c04-a75b-11f0-aca1-246e962869c8', 'GYR028', 'Gianyar', 'Sukawati', 'Batubulan'),
(248, 'd3885c1d-a75b-11f0-aca1-246e962869c8', 'GYR029', 'Gianyar', 'Sukawati', 'Batubulan Kangin'),
(249, 'd3885c9a-a75b-11f0-aca1-246e962869c8', 'GYR030', 'Gianyar', 'Sukawati', 'Celuk'),
(250, 'd3885cb6-a75b-11f0-aca1-246e962869c8', 'GYR031', 'Gianyar', 'Sukawati', 'Guwang'),
(251, 'd3885ccf-a75b-11f0-aca1-246e962869c8', 'GYR032', 'Gianyar', 'Sukawati', 'Kemenuh'),
(252, 'd3885ce7-a75b-11f0-aca1-246e962869c8', 'GYR033', 'Gianyar', 'Sukawati', 'Ketewel'),
(253, 'd3885d00-a75b-11f0-aca1-246e962869c8', 'GYR034', 'Gianyar', 'Sukawati', 'Singapadu'),
(254, 'd3885d1a-a75b-11f0-aca1-246e962869c8', 'GYR035', 'Gianyar', 'Sukawati', 'Singapadu Kaler'),
(255, 'd3885d33-a75b-11f0-aca1-246e962869c8', 'GYR036', 'Gianyar', 'Sukawati', 'Singapadu Tengah'),
(256, 'd3885d4c-a75b-11f0-aca1-246e962869c8', 'GYR003', 'Gianyar', 'Blahbatuh', 'Blahbatuh'),
(257, 'd3885d66-a75b-11f0-aca1-246e962869c8', 'GYR001', 'Gianyar', 'Blahbatuh', 'Bedulu'),
(258, 'd3885d7e-a75b-11f0-aca1-246e962869c8', 'GYR002', 'Gianyar', 'Blahbatuh', 'Belega'),
(259, 'd3885d96-a75b-11f0-aca1-246e962869c8', 'GYR004', 'Gianyar', 'Blahbatuh', 'Bona'),
(260, 'd3885daf-a75b-11f0-aca1-246e962869c8', 'GYR005', 'Gianyar', 'Blahbatuh', 'Buruan'),
(261, 'd3885dc7-a75b-11f0-aca1-246e962869c8', 'GYR006', 'Gianyar', 'Blahbatuh', 'Keramas'),
(262, 'd3885ddf-a75b-11f0-aca1-246e962869c8', 'GYR007', 'Gianyar', 'Blahbatuh', 'Medahan'),
(263, 'd3885df7-a75b-11f0-aca1-246e962869c8', 'GYR008', 'Gianyar', 'Blahbatuh', 'Pering'),
(264, 'd3885e0f-a75b-11f0-aca1-246e962869c8', 'GYR044', 'Gianyar', 'Tampaksiring', 'Tampaksiring'),
(265, 'd3885e28-a75b-11f0-aca1-246e962869c8', 'GYR038', 'Gianyar', 'Tampaksiring', 'Manukaya'),
(266, 'd3885e42-a75b-11f0-aca1-246e962869c8', 'GYR039', 'Gianyar', 'Tampaksiring', 'Pejeng'),
(267, 'd3885e5a-a75b-11f0-aca1-246e962869c8', 'GYR040', 'Gianyar', 'Tampaksiring', 'Pejeng Kaja'),
(268, 'd3885e73-a75b-11f0-aca1-246e962869c8', 'GYR041', 'Gianyar', 'Tampaksiring', 'Pejeng Kangin'),
(269, 'd3885e8d-a75b-11f0-aca1-246e962869c8', 'GYR042', 'Gianyar', 'Tampaksiring', 'Pejeng Kawan'),
(270, 'd3885ea7-a75b-11f0-aca1-246e962869c8', 'GYR043', 'Gianyar', 'Tampaksiring', 'Sanding'),
(271, 'd3885ebe-a75b-11f0-aca1-246e962869c8', 'GYR057', 'Gianyar', 'Ubud', 'Ubud'),
(272, 'd3885ed7-a75b-11f0-aca1-246e962869c8', 'GYR051', 'Gianyar', 'Ubud', 'Kedewatan'),
(273, 'd3885ef0-a75b-11f0-aca1-246e962869c8', 'GYR052', 'Gianyar', 'Ubud', 'Lodtunduh'),
(274, 'd3885f07-a75b-11f0-aca1-246e962869c8', 'GYR053', 'Gianyar', 'Ubud', 'Mas'),
(275, 'd3885f1f-a75b-11f0-aca1-246e962869c8', 'GYR054', 'Gianyar', 'Ubud', 'Peliatan'),
(276, 'd3885f37-a75b-11f0-aca1-246e962869c8', 'GYR055', 'Gianyar', 'Ubud', 'Petulu'),
(277, 'd3885f4f-a75b-11f0-aca1-246e962869c8', 'GYR056', 'Gianyar', 'Ubud', 'Sayan'),
(278, 'd3885f66-a75b-11f0-aca1-246e962869c8', 'GYR049', 'Gianyar', 'Tegallalang', 'Tegallalang'),
(279, 'd3885f7f-a75b-11f0-aca1-246e962869c8', 'GYR046', 'Gianyar', 'Tegallalang', 'Kenderan'),
(280, 'd3885f96-a75b-11f0-aca1-246e962869c8', 'GYR045', 'Gianyar', 'Tegallalang', 'Kedisan'),
(281, 'd3885faf-a75b-11f0-aca1-246e962869c8', 'GYR047', 'Gianyar', 'Tegallalang', 'Pupuan'),
(282, 'd3885fc7-a75b-11f0-aca1-246e962869c8', 'GYR048', 'Gianyar', 'Tegallalang', 'Taro'),
(283, 'd3885fde-a75b-11f0-aca1-246e962869c8', 'GYR050', 'Gianyar', 'Tegallalang', 'Tegallalang'),
(284, 'd3885ff6-a75b-11f0-aca1-246e962869c8', 'GYR025', 'Gianyar', 'Payangan', 'Payangan'),
(285, 'd3886010-a75b-11f0-aca1-246e962869c8', 'GYR020', 'Gianyar', 'Payangan', 'Buahan'),
(286, 'd3886027-a75b-11f0-aca1-246e962869c8', 'GYR021', 'Gianyar', 'Payangan', 'Keliki'),
(287, 'd388603e-a75b-11f0-aca1-246e962869c8', 'GYR022', 'Gianyar', 'Payangan', 'Kerta'),
(288, 'd3886056-a75b-11f0-aca1-246e962869c8', 'GYR023', 'Gianyar', 'Payangan', 'Melinggih'),
(289, 'd388606e-a75b-11f0-aca1-246e962869c8', 'GYR024', 'Gianyar', 'Payangan', 'Melinggih Kelod'),
(290, 'd3886086-a75b-11f0-aca1-246e962869c8', 'GYR026', 'Gianyar', 'Payangan', 'Puhu'),
(291, 'd3895f46-a75b-11f0-aca1-246e962869c8', 'JBR030', 'Jembrana', 'Negara', 'Negara'),
(292, 'd3896037-a75b-11f0-aca1-246e962869c8', 'JBR022', 'Jembrana', 'Negara', 'Baler Bale Agung'),
(293, 'd3896069-a75b-11f0-aca1-246e962869c8', 'JBR023', 'Jembrana', 'Negara', 'Banjar Tengah'),
(294, 'd3896085-a75b-11f0-aca1-246e962869c8', 'JBR024', 'Jembrana', 'Negara', 'Banyubiru'),
(295, 'd389609e-a75b-11f0-aca1-246e962869c8', 'JBR025', 'Jembrana', 'Negara', 'Berangbang'),
(296, 'd38960b8-a75b-11f0-aca1-246e962869c8', 'JBR026', 'Jembrana', 'Negara', 'Cupel'),
(297, 'd38960d2-a75b-11f0-aca1-246e962869c8', 'JBR027', 'Jembrana', 'Negara', 'Kaliakah'),
(298, 'd38960eb-a75b-11f0-aca1-246e962869c8', 'JBR028', 'Jembrana', 'Negara', 'Loloan Barat'),
(299, 'd3896103-a75b-11f0-aca1-246e962869c8', 'JBR029', 'Jembrana', 'Negara', 'Loloan Timur'),
(300, 'd389611c-a75b-11f0-aca1-246e962869c8', 'JBR031', 'Jembrana', 'Negara', 'Pendem'),
(301, 'd3896135-a75b-11f0-aca1-246e962869c8', 'JBR032', 'Jembrana', 'Negara', 'Tegal Badeng Barat'),
(302, 'd389614d-a75b-11f0-aca1-246e962869c8', 'JBR033', 'Jembrana', 'Negara', 'Tegal Badeng Timur'),
(303, 'd3896165-a75b-11f0-aca1-246e962869c8', 'JBR013', 'Jembrana', 'Melaya', 'Melaya'),
(304, 'd389617e-a75b-11f0-aca1-246e962869c8', 'JBR008', 'Jembrana', 'Melaya', 'Blimbing Sari'),
(305, 'd3896198-a75b-11f0-aca1-246e962869c8', 'JBR009', 'Jembrana', 'Melaya', 'Candikusuma'),
(306, 'd38961b0-a75b-11f0-aca1-246e962869c8', 'JBR010', 'Jembrana', 'Melaya', 'Ekasari'),
(307, 'd38961c8-a75b-11f0-aca1-246e962869c8', 'JBR011', 'Jembrana', 'Melaya', 'Gilimanuk'),
(308, 'd38961e0-a75b-11f0-aca1-246e962869c8', 'JBR012', 'Jembrana', 'Melaya', 'Manistutu'),
(309, 'd38961f8-a75b-11f0-aca1-246e962869c8', 'JBR014', 'Jembrana', 'Melaya', 'Nusasari'),
(310, 'd3896210-a75b-11f0-aca1-246e962869c8', 'JBR015', 'Jembrana', 'Melaya', 'Tuwed'),
(311, 'd3896227-a75b-11f0-aca1-246e962869c8', 'JBR016', 'Jembrana', 'Melaya', 'Warnasari'),
(312, 'd389623f-a75b-11f0-aca1-246e962869c8', 'JBR039', 'Jembrana', 'Pekutatan', 'Pekutatan'),
(313, 'd3896258-a75b-11f0-aca1-246e962869c8', 'JBR034', 'Jembrana', 'Pekutatan', 'Asah Duren'),
(314, 'd3896270-a75b-11f0-aca1-246e962869c8', 'JBR035', 'Jembrana', 'Pekutatan', 'Gumbrih'),
(315, 'd3896288-a75b-11f0-aca1-246e962869c8', 'JBR036', 'Jembrana', 'Pekutatan', 'Manggissari'),
(316, 'd38962a1-a75b-11f0-aca1-246e962869c8', 'JBR037', 'Jembrana', 'Pekutatan', 'Medewi'),
(317, 'd38962b9-a75b-11f0-aca1-246e962869c8', 'JBR038', 'Jembrana', 'Pekutatan', 'Pangyangan'),
(318, 'd38962d1-a75b-11f0-aca1-246e962869c8', 'JBR040', 'Jembrana', 'Pekutatan', 'Pulukan'),
(319, 'd38962e9-a75b-11f0-aca1-246e962869c8', 'JBR018', 'Jembrana', 'Mendoyo', 'Mendoyo'),
(320, 'd3896301-a75b-11f0-aca1-246e962869c8', 'JBR017', 'Jembrana', 'Mendoyo', 'Delod Berawah'),
(321, 'd389631b-a75b-11f0-aca1-246e962869c8', 'JBR019', 'Jembrana', 'Mendoyo', 'Pohsanten'),
(322, 'd3896333-a75b-11f0-aca1-246e962869c8', 'JBR020', 'Jembrana', 'Mendoyo', 'Yeh Embang'),
(323, 'd389634b-a75b-11f0-aca1-246e962869c8', 'JBR021', 'Jembrana', 'Mendoyo', 'Yeh Sumbul'),
(324, 'd3896362-a75b-11f0-aca1-246e962869c8', 'JBR005', 'Jembrana', 'Jembrana', 'Jembrana'),
(325, 'd389637c-a75b-11f0-aca1-246e962869c8', 'JBR001', 'Jembrana', 'Jembrana', 'Air Kuning'),
(326, 'd3896393-a75b-11f0-aca1-246e962869c8', 'JBR002', 'Jembrana', 'Jembrana', 'Batuagung'),
(327, 'd38963ab-a75b-11f0-aca1-246e962869c8', 'JBR003', 'Jembrana', 'Jembrana', 'Budeng'),
(328, 'd38963c2-a75b-11f0-aca1-246e962869c8', 'JBR004', 'Jembrana', 'Jembrana', 'Dangin Tukadaya'),
(329, 'd38963db-a75b-11f0-aca1-246e962869c8', 'JBR006', 'Jembrana', 'Jembrana', 'Perancak'),
(330, 'd38963f3-a75b-11f0-aca1-246e962869c8', 'JBR007', 'Jembrana', 'Jembrana', 'Yeh Kuning'),
(331, 'd38ac027-a75b-11f0-aca1-246e962869c8', 'KRS021', 'Karangasem', 'Karangasem', 'Karangasem'),
(332, 'd38ac127-a75b-11f0-aca1-246e962869c8', 'KRS019', 'Karangasem', 'Karangasem', 'Bugbug'),
(333, 'd38ac159-a75b-11f0-aca1-246e962869c8', 'KRS020', 'Karangasem', 'Karangasem', 'Bukit'),
(334, 'd38ac174-a75b-11f0-aca1-246e962869c8', 'KRS022', 'Karangasem', 'Karangasem', 'Padang Kerta'),
(335, 'd38ac18e-a75b-11f0-aca1-246e962869c8', 'KRS023', 'Karangasem', 'Karangasem', 'Pertima'),
(336, 'd38ac1a7-a75b-11f0-aca1-246e962869c8', 'KRS024', 'Karangasem', 'Karangasem', 'Seraya'),
(337, 'd38ac1c0-a75b-11f0-aca1-246e962869c8', 'KRS025', 'Karangasem', 'Karangasem', 'Seraya Barat'),
(338, 'd38ac1d9-a75b-11f0-aca1-246e962869c8', 'KRS026', 'Karangasem', 'Karangasem', 'Seraya Timur'),
(339, 'd38ac1f2-a75b-11f0-aca1-246e962869c8', 'KRS027', 'Karangasem', 'Karangasem', 'Subagan'),
(340, 'd38ac20d-a75b-11f0-aca1-246e962869c8', 'KRS028', 'Karangasem', 'Karangasem', 'Tegallinggah'),
(341, 'd38ac227-a75b-11f0-aca1-246e962869c8', 'KRS029', 'Karangasem', 'Karangasem', 'Tumbu'),
(342, 'd38ac23e-a75b-11f0-aca1-246e962869c8', 'KRS013', 'Karangasem', 'Bebandem', 'Bebandem'),
(343, 'd38ac257-a75b-11f0-aca1-246e962869c8', 'KRS014', 'Karangasem', 'Bebandem', 'Bungaya'),
(344, 'd38ac270-a75b-11f0-aca1-246e962869c8', 'KRS015', 'Karangasem', 'Bebandem', 'Bungaya Kangin'),
(345, 'd38ac289-a75b-11f0-aca1-246e962869c8', 'KRS016', 'Karangasem', 'Bebandem', 'Jungutan'),
(346, 'd38ac2a1-a75b-11f0-aca1-246e962869c8', 'KRS017', 'Karangasem', 'Bebandem', 'Macang'),
(347, 'd38ac2b9-a75b-11f0-aca1-246e962869c8', 'KRS018', 'Karangasem', 'Bebandem', 'Sibetan'),
(348, 'd38ac2d2-a75b-11f0-aca1-246e962869c8', 'KRS032', 'Karangasem', 'Kubu', 'Kubu'),
(349, 'd38ac2eb-a75b-11f0-aca1-246e962869c8', 'KRS030', 'Karangasem', 'Kubu', 'Batu Ringgit'),
(350, 'd38ac304-a75b-11f0-aca1-246e962869c8', 'KRS031', 'Karangasem', 'Kubu', 'Dukuh'),
(351, 'd38ac31c-a75b-11f0-aca1-246e962869c8', 'KRS033', 'Karangasem', 'Kubu', 'Kubu'),
(352, 'd38ac333-a75b-11f0-aca1-246e962869c8', 'KRS034', 'Karangasem', 'Kubu', 'Sukadana'),
(353, 'd38ac34c-a75b-11f0-aca1-246e962869c8', 'KRS035', 'Karangasem', 'Kubu', 'Tianyar'),
(354, 'd38ac363-a75b-11f0-aca1-246e962869c8', 'KRS036', 'Karangasem', 'Kubu', 'Tianyar Barat'),
(355, 'd38ac37c-a75b-11f0-aca1-246e962869c8', 'KRS037', 'Karangasem', 'Kubu', 'Tianyar Tengah'),
(356, 'd38ac395-a75b-11f0-aca1-246e962869c8', 'KRS041', 'Karangasem', 'Manggis', 'Manggis'),
(357, 'd38ac3ad-a75b-11f0-aca1-246e962869c8', 'KRS038', 'Karangasem', 'Manggis', 'Antiga'),
(358, 'd38ac3c5-a75b-11f0-aca1-246e962869c8', 'KRS039', 'Karangasem', 'Manggis', 'Antiga Kelod'),
(359, 'd38ac3df-a75b-11f0-aca1-246e962869c8', 'KRS040', 'Karangasem', 'Manggis', 'Lembongan'),
(360, 'd38ac3f6-a75b-11f0-aca1-246e962869c8', 'KRS042', 'Karangasem', 'Manggis', 'Padangbai'),
(361, 'd38ac40e-a75b-11f0-aca1-246e962869c8', 'KRS043', 'Karangasem', 'Manggis', 'Pesedahan'),
(362, 'd38ac426-a75b-11f0-aca1-246e962869c8', 'KRS044', 'Karangasem', 'Manggis', 'Selumbung'),
(363, 'd38ac43d-a75b-11f0-aca1-246e962869c8', 'KRS045', 'Karangasem', 'Manggis', 'Sengkidu'),
(364, 'd38ac456-a75b-11f0-aca1-246e962869c8', 'KRS046', 'Karangasem', 'Manggis', 'Tenganan'),
(365, 'd38ac46f-a75b-11f0-aca1-246e962869c8', 'KRS047', 'Karangasem', 'Manggis', 'Ungasan'),
(366, 'd38ac487-a75b-11f0-aca1-246e962869c8', 'KRS050', 'Karangasem', 'Rendang', 'Rendang'),
(367, 'd38ac49e-a75b-11f0-aca1-246e962869c8', 'KRS048', 'Karangasem', 'Rendang', 'Muncan'),
(368, 'd38ac4b7-a75b-11f0-aca1-246e962869c8', 'KRS049', 'Karangasem', 'Rendang', 'Pidpid'),
(369, 'd38ac4cf-a75b-11f0-aca1-246e962869c8', 'KRS051', 'Karangasem', 'Rendang', 'Sekaan'),
(370, 'd38ac4e6-a75b-11f0-aca1-246e962869c8', 'KRS052', 'Karangasem', 'Rendang', 'Sekardadi'),
(371, 'd38ac4fe-a75b-11f0-aca1-246e962869c8', 'KRS057', 'Karangasem', 'Selat', 'Selat'),
(372, 'd38ac516-a75b-11f0-aca1-246e962869c8', 'KRS053', 'Karangasem', 'Selat', 'Duda'),
(373, 'd38ac52e-a75b-11f0-aca1-246e962869c8', 'KRS054', 'Karangasem', 'Selat', 'Duda Timur'),
(374, 'd38ac546-a75b-11f0-aca1-246e962869c8', 'KRS055', 'Karangasem', 'Selat', 'Duda Utara'),
(375, 'd38ac55e-a75b-11f0-aca1-246e962869c8', 'KRS056', 'Karangasem', 'Selat', 'Pering Sari'),
(376, 'd38ac577-a75b-11f0-aca1-246e962869c8', 'KRS058', 'Karangasem', 'Selat', 'Selat'),
(377, 'd38ac58f-a75b-11f0-aca1-246e962869c8', 'KRS062', 'Karangasem', 'Sidemen', 'Sidemen'),
(378, 'd38ac5a7-a75b-11f0-aca1-246e962869c8', 'KRS059', 'Karangasem', 'Sidemen', 'Kertha Buana'),
(379, 'd38ac5bf-a75b-11f0-aca1-246e962869c8', 'KRS060', 'Karangasem', 'Sidemen', 'Lokasari'),
(380, 'd38ac5d8-a75b-11f0-aca1-246e962869c8', 'KRS061', 'Karangasem', 'Sidemen', 'Sangkan Gunung'),
(381, 'd38ac5f1-a75b-11f0-aca1-246e962869c8', 'KRS063', 'Karangasem', 'Sidemen', 'Sidemen'),
(382, 'd38ac608-a75b-11f0-aca1-246e962869c8', 'KRS064', 'Karangasem', 'Sidemen', 'Telaga Tawang'),
(383, 'd38ac621-a75b-11f0-aca1-246e962869c8', 'KRS065', 'Karangasem', 'Sidemen', 'Tri Eka Buana'),
(384, 'd38ac639-a75b-11f0-aca1-246e962869c8', 'KRS066', 'Karangasem', 'Sidemen', 'Wisma Kerta'),
(385, 'd38ac652-a75b-11f0-aca1-246e962869c8', 'KRS001', 'Karangasem', 'Abang', 'Abang'),
(386, 'd38ac66a-a75b-11f0-aca1-246e962869c8', 'KRS002', 'Karangasem', 'Abang', 'Abang'),
(387, 'd38ac682-a75b-11f0-aca1-246e962869c8', 'KRS003', 'Karangasem', 'Abang', 'Culik'),
(388, 'd38ac69b-a75b-11f0-aca1-246e962869c8', 'KRS004', 'Karangasem', 'Abang', 'Datah'),
(389, 'd38ac6b3-a75b-11f0-aca1-246e962869c8', 'KRS005', 'Karangasem', 'Abang', 'Kerta Mandala'),
(390, 'd38ac6cb-a75b-11f0-aca1-246e962869c8', 'KRS006', 'Karangasem', 'Abang', 'Labasari'),
(391, 'd38ac6e3-a75b-11f0-aca1-246e962869c8', 'KRS007', 'Karangasem', 'Abang', 'Nawa Kerti'),
(392, 'd38ac6fb-a75b-11f0-aca1-246e962869c8', 'KRS008', 'Karangasem', 'Abang', 'Pidpid'),
(393, 'd38ac713-a75b-11f0-aca1-246e962869c8', 'KRS009', 'Karangasem', 'Abang', 'Purwakerti'),
(394, 'd38acf3b-a75b-11f0-aca1-246e962869c8', 'KRS010', 'Karangasem', 'Abang', 'Tista'),
(395, 'd38acf73-a75b-11f0-aca1-246e962869c8', 'KRS011', 'Karangasem', 'Abang', 'Tiyingtali'),
(396, 'd38acf8f-a75b-11f0-aca1-246e962869c8', 'KRS012', 'Karangasem', 'Abang', 'Trunyan'),
(397, 'd38bd1d9-a75b-11f0-aca1-246e962869c8', 'KLG020', 'Klungkung', 'Klungkung', 'Klungkung'),
(398, 'd38bd2dc-a75b-11f0-aca1-246e962869c8', 'KLG015', 'Klungkung', 'Klungkung', 'Aan'),
(399, 'd38bd30c-a75b-11f0-aca1-246e962869c8', 'KLG016', 'Klungkung', 'Klungkung', 'Gelgel'),
(400, 'd38bd329-a75b-11f0-aca1-246e962869c8', 'KLG017', 'Klungkung', 'Klungkung', 'Jumpai'),
(401, 'd38bd345-a75b-11f0-aca1-246e962869c8', 'KLG018', 'Klungkung', 'Klungkung', 'Kamasan'),
(402, 'd38bd361-a75b-11f0-aca1-246e962869c8', 'KLG019', 'Klungkung', 'Klungkung', 'Kampung Gelgel'),
(403, 'd38bd37a-a75b-11f0-aca1-246e962869c8', 'KLG021', 'Klungkung', 'Klungkung', 'Manduang'),
(404, 'd38bd394-a75b-11f0-aca1-246e962869c8', 'KLG022', 'Klungkung', 'Klungkung', 'Satra'),
(405, 'd38bd3ae-a75b-11f0-aca1-246e962869c8', 'KLG023', 'Klungkung', 'Klungkung', 'Selat'),
(406, 'd38bd3c6-a75b-11f0-aca1-246e962869c8', 'KLG024', 'Klungkung', 'Klungkung', 'Takmung'),
(407, 'd38bd3de-a75b-11f0-aca1-246e962869c8', 'KLG025', 'Klungkung', 'Klungkung', 'Tojan'),
(408, 'd38bd3f7-a75b-11f0-aca1-246e962869c8', 'KLG001', 'Klungkung', 'Banjarangkan', 'Banjarangkan'),
(409, 'd38bd411-a75b-11f0-aca1-246e962869c8', 'KLG002', 'Klungkung', 'Banjarangkan', 'Bungbungan'),
(410, 'd38bd42a-a75b-11f0-aca1-246e962869c8', 'KLG003', 'Klungkung', 'Banjarangkan', 'Nyalian'),
(411, 'd38bd443-a75b-11f0-aca1-246e962869c8', 'KLG004', 'Klungkung', 'Banjarangkan', 'Takmung'),
(412, 'd38bd45b-a75b-11f0-aca1-246e962869c8', 'KLG005', 'Klungkung', 'Banjarangkan', 'Tihingan'),
(413, 'd38bd474-a75b-11f0-aca1-246e962869c8', 'KLG006', 'Klungkung', 'Banjarangkan', 'Tusan'),
(414, 'd38bd48d-a75b-11f0-aca1-246e962869c8', 'KLG008', 'Klungkung', 'Dawan', 'Dawan'),
(415, 'd38bd4a6-a75b-11f0-aca1-246e962869c8', 'KLG007', 'Klungkung', 'Dawan', 'Besan'),
(416, 'd38bd4bd-a75b-11f0-aca1-246e962869c8', 'KLG009', 'Klungkung', 'Dawan', 'Dawan'),
(417, 'd38bd4d6-a75b-11f0-aca1-246e962869c8', 'KLG010', 'Klungkung', 'Dawan', 'Dawan Kaler'),
(418, 'd38bd4f0-a75b-11f0-aca1-246e962869c8', 'KLG011', 'Klungkung', 'Dawan', 'Gunaksa'),
(419, 'd38bd509-a75b-11f0-aca1-246e962869c8', 'KLG012', 'Klungkung', 'Dawan', 'Kusamba'),
(420, 'd38bd521-a75b-11f0-aca1-246e962869c8', 'KLG013', 'Klungkung', 'Dawan', 'Paksebali'),
(421, 'd38bd53a-a75b-11f0-aca1-246e962869c8', 'KLG014', 'Klungkung', 'Dawan', 'Pesinggahan'),
(422, 'd38bd553-a75b-11f0-aca1-246e962869c8', 'KLG034', 'Klungkung', 'Nusapenida', 'Nusapenida'),
(423, 'd38bd56e-a75b-11f0-aca1-246e962869c8', 'KLG026', 'Klungkung', 'Nusapenida', 'Batumadeg'),
(424, 'd38bd587-a75b-11f0-aca1-246e962869c8', 'KLG027', 'Klungkung', 'Nusapenida', 'Batununggul'),
(425, 'd38bd5a0-a75b-11f0-aca1-246e962869c8', 'KLG028', 'Klungkung', 'Nusapenida', 'Bunga Mekar'),
(426, 'd38bd5ba-a75b-11f0-aca1-246e962869c8', 'KLG029', 'Klungkung', 'Nusapenida', 'Jungutbatu'),
(427, 'd38bd5d2-a75b-11f0-aca1-246e962869c8', 'KLG030', 'Klungkung', 'Nusapenida', 'Klumpu'),
(428, 'd38bd5ea-a75b-11f0-aca1-246e962869c8', 'KLG031', 'Klungkung', 'Nusapenida', 'Kutampi'),
(429, 'd38bd603-a75b-11f0-aca1-246e962869c8', 'KLG032', 'Klungkung', 'Nusapenida', 'Kutampi Kaler'),
(430, 'd38bd61b-a75b-11f0-aca1-246e962869c8', 'KLG033', 'Klungkung', 'Nusapenida', 'Lembongan'),
(431, 'd38bd634-a75b-11f0-aca1-246e962869c8', 'KLG035', 'Klungkung', 'Nusapenida', 'Ped'),
(432, 'd38bd64c-a75b-11f0-aca1-246e962869c8', 'KLG036', 'Klungkung', 'Nusapenida', 'Pejukutan'),
(433, 'd38bd666-a75b-11f0-aca1-246e962869c8', 'KLG037', 'Klungkung', 'Nusapenida', 'Sakti'),
(434, 'd38bd67f-a75b-11f0-aca1-246e962869c8', 'KLG038', 'Klungkung', 'Nusapenida', 'Sekartaji'),
(435, 'd38bd697-a75b-11f0-aca1-246e962869c8', 'KLG039', 'Klungkung', 'Nusapenida', 'Suana'),
(436, 'd38bd6af-a75b-11f0-aca1-246e962869c8', 'KLG040', 'Klungkung', 'Nusapenida', 'Tanglad'),
(437, 'd38ddbb5-a75b-11f0-aca1-246e962869c8', 'TBN112', 'Tabanan', 'Tabanan', 'Tabanan'),
(438, 'd38ddcd4-a75b-11f0-aca1-246e962869c8', 'TBN104', 'Tabanan', 'Tabanan', 'Bongan'),
(439, 'd38ddd01-a75b-11f0-aca1-246e962869c8', 'TBN106', 'Tabanan', 'Tabanan', 'Dauh Peken'),
(440, 'd38ddd1e-a75b-11f0-aca1-246e962869c8', 'TBN105', 'Tabanan', 'Tabanan', 'Dajan Peken'),
(441, 'd38ddd3c-a75b-11f0-aca1-246e962869c8', 'TBN107', 'Tabanan', 'Tabanan', 'Delod Peken'),
(442, 'd38ddd56-a75b-11f0-aca1-246e962869c8', 'TBN108', 'Tabanan', 'Tabanan', 'Denbantas'),
(443, 'd38ddd6f-a75b-11f0-aca1-246e962869c8', 'TBN109', 'Tabanan', 'Tabanan', 'Gubug'),
(444, 'd38ddd87-a75b-11f0-aca1-246e962869c8', 'TBN110', 'Tabanan', 'Tabanan', 'Sesandan'),
(445, 'd38ddda2-a75b-11f0-aca1-246e962869c8', 'TBN111', 'Tabanan', 'Tabanan', 'Subami'),
(446, 'd38dddba-a75b-11f0-aca1-246e962869c8', 'TBN113', 'Tabanan', 'Tabanan', 'Wanasari'),
(447, 'd38dddd1-a75b-11f0-aca1-246e962869c8', 'TBN019', 'Tabanan', 'Kediri', 'Kediri'),
(448, 'd38ddde9-a75b-11f0-aca1-246e962869c8', 'TBN014', 'Tabanan', 'Kediri', 'Abian Tuwung'),
(449, 'd38dde03-a75b-11f0-aca1-246e962869c8', 'TBN015', 'Tabanan', 'Kediri', 'Banjar Anyar'),
(450, 'd38dde1d-a75b-11f0-aca1-246e962869c8', 'TBN016', 'Tabanan', 'Kediri', 'Belalang'),
(451, 'd38dde35-a75b-11f0-aca1-246e962869c8', 'TBN017', 'Tabanan', 'Kediri', 'Bengkel'),
(452, 'd38dde4c-a75b-11f0-aca1-246e962869c8', 'TBN018', 'Tabanan', 'Kediri', 'Beraban'),
(453, 'd38dde65-a75b-11f0-aca1-246e962869c8', 'TBN020', 'Tabanan', 'Kediri', 'Pandak Bandung'),
(454, 'd38dde7f-a75b-11f0-aca1-246e962869c8', 'TBN021', 'Tabanan', 'Kediri', 'Pandak Gede'),
(455, 'd38dde98-a75b-11f0-aca1-246e962869c8', 'TBN054', 'Tabanan', 'Penebel', 'Penebel'),
(456, 'd38ddeb0-a75b-11f0-aca1-246e962869c8', 'TBN047', 'Tabanan', 'Penebel', 'Babahan'),
(457, 'd38ddec8-a75b-11f0-aca1-246e962869c8', 'TBN048', 'Tabanan', 'Penebel', 'Biaung'),
(458, 'd38ddee1-a75b-11f0-aca1-246e962869c8', 'TBN049', 'Tabanan', 'Penebel', 'Buruan'),
(459, 'd38ddef9-a75b-11f0-aca1-246e962869c8', 'TBN050', 'Tabanan', 'Penebel', 'Jatiluwih'),
(460, 'd38ddf11-a75b-11f0-aca1-246e962869c8', 'TBN051', 'Tabanan', 'Penebel', 'Jegu'),
(461, 'd38ddf2a-a75b-11f0-aca1-246e962869c8', 'TBN052', 'Tabanan', 'Penebel', 'Mengesta'),
(462, 'd38ddf43-a75b-11f0-aca1-246e962869c8', 'TBN053', 'Tabanan', 'Penebel', 'Penatahan'),
(463, 'd38ddf5b-a75b-11f0-aca1-246e962869c8', 'TBN055', 'Tabanan', 'Penebel', 'Pesagi'),
(464, 'd38ddf73-a75b-11f0-aca1-246e962869c8', 'TBN056', 'Tabanan', 'Penebel', 'Pitra'),
(465, 'd38ddf8c-a75b-11f0-aca1-246e962869c8', 'TBN057', 'Tabanan', 'Penebel', 'Rejasa'),
(466, 'd38ddfa4-a75b-11f0-aca1-246e962869c8', 'TBN058', 'Tabanan', 'Penebel', 'Riang Gede'),
(467, 'd38ddfbc-a75b-11f0-aca1-246e962869c8', 'TBN059', 'Tabanan', 'Penebel', 'Sangketan'),
(468, 'd38ddfd5-a75b-11f0-aca1-246e962869c8', 'TBN060', 'Tabanan', 'Penebel', 'Senganan'),
(469, 'd38ddfee-a75b-11f0-aca1-246e962869c8', 'TBN061', 'Tabanan', 'Penebel', 'Tajen'),
(470, 'd38de005-a75b-11f0-aca1-246e962869c8', 'TBN062', 'Tabanan', 'Penebel', 'Tegallinggah'),
(471, 'd38de01d-a75b-11f0-aca1-246e962869c8', 'TBN063', 'Tabanan', 'Penebel', 'Tengkudak'),
(472, 'd38de037-a75b-11f0-aca1-246e962869c8', 'TBN064', 'Tabanan', 'Penebel', 'Wongaya Gede'),
(473, 'd38de04f-a75b-11f0-aca1-246e962869c8', 'TBN042', 'Tabanan', 'Margarana', 'Margarana'),
(474, 'd38de067-a75b-11f0-aca1-246e962869c8', 'TBN038', 'Tabanan', 'Margarana', 'Baturiti'),
(475, 'd38de080-a75b-11f0-aca1-246e962869c8', 'TBN039', 'Tabanan', 'Margarana', 'Belumbang'),
(476, 'd38de098-a75b-11f0-aca1-246e962869c8', 'TBN040', 'Tabanan', 'Margarana', 'Kelating'),
(477, 'd38de0b0-a75b-11f0-aca1-246e962869c8', 'TBN041', 'Tabanan', 'Margarana', 'Kerambitan'),
(478, 'd38de0ca-a75b-11f0-aca1-246e962869c8', 'TBN043', 'Tabanan', 'Margarana', 'Samsam'),
(479, 'd38de0e2-a75b-11f0-aca1-246e962869c8', 'TBN044', 'Tabanan', 'Margarana', 'Sembung Gede'),
(480, 'd38de0fa-a75b-11f0-aca1-246e962869c8', 'TBN045', 'Tabanan', 'Margarana', 'Tibubiu'),
(481, 'd38de112-a75b-11f0-aca1-246e962869c8', 'TBN046', 'Tabanan', 'Margarana', 'Timpag'),
(482, 'd38de12a-a75b-11f0-aca1-246e962869c8', 'TBN006', 'Tabanan', 'Baturiti', 'Baturiti'),
(483, 'd38de142-a75b-11f0-aca1-246e962869c8', 'TBN001', 'Tabanan', 'Baturiti', 'Angseri'),
(484, 'd38de15a-a75b-11f0-aca1-246e962869c8', 'TBN002', 'Tabanan', 'Baturiti', 'Antapan'),
(485, 'd38de172-a75b-11f0-aca1-246e962869c8', 'TBN003', 'Tabanan', 'Baturiti', 'Apuan'),
(486, 'd38de18a-a75b-11f0-aca1-246e962869c8', 'TBN004', 'Tabanan', 'Baturiti', 'Bangli'),
(487, 'd38de1a1-a75b-11f0-aca1-246e962869c8', 'TBN005', 'Tabanan', 'Baturiti', 'Batunya'),
(488, 'd38de1b9-a75b-11f0-aca1-246e962869c8', 'TBN007', 'Tabanan', 'Baturiti', 'Baturiti'),
(489, 'd38de1d2-a75b-11f0-aca1-246e962869c8', 'TBN008', 'Tabanan', 'Baturiti', 'Candikuning'),
(490, 'd38de1e9-a75b-11f0-aca1-246e962869c8', 'TBN009', 'Tabanan', 'Baturiti', 'Luwus'),
(491, 'd38de202-a75b-11f0-aca1-246e962869c8', 'TBN010', 'Tabanan', 'Baturiti', 'Mekarsari'),
(492, 'd38de21a-a75b-11f0-aca1-246e962869c8', 'TBN011', 'Tabanan', 'Baturiti', 'Perean'),
(493, 'd38de232-a75b-11f0-aca1-246e962869c8', 'TBN012', 'Tabanan', 'Baturiti', 'Perean Kangin'),
(494, 'd38de24a-a75b-11f0-aca1-246e962869c8', 'TBN013', 'Tabanan', 'Baturiti', 'Perean Tengah'),
(495, 'd38de262-a75b-11f0-aca1-246e962869c8', 'TBN073', 'Tabanan', 'Pupuan', 'Pupuan'),
(496, 'd38de27b-a75b-11f0-aca1-246e962869c8', 'TBN065', 'Tabanan', 'Pupuan', 'Belatungan'),
(497, 'd38de293-a75b-11f0-aca1-246e962869c8', 'TBN066', 'Tabanan', 'Pupuan', 'Jelijih Punggang'),
(498, 'd38de2ac-a75b-11f0-aca1-246e962869c8', 'TBN067', 'Tabanan', 'Pupuan', 'Karya Sari'),
(499, 'd38de2c4-a75b-11f0-aca1-246e962869c8', 'TBN068', 'Tabanan', 'Pupuan', 'Kebon Padangan'),
(500, 'd38de2dd-a75b-11f0-aca1-246e962869c8', 'TBN069', 'Tabanan', 'Pupuan', 'Munduk Temu'),
(501, 'd38de2f6-a75b-11f0-aca1-246e962869c8', 'TBN070', 'Tabanan', 'Pupuan', 'Padangan'),
(502, 'd38de30d-a75b-11f0-aca1-246e962869c8', 'TBN071', 'Tabanan', 'Pupuan', 'Pajahan'),
(503, 'd38de324-a75b-11f0-aca1-246e962869c8', 'TBN072', 'Tabanan', 'Pupuan', 'Pujungan'),
(504, 'd38de33c-a75b-11f0-aca1-246e962869c8', 'TBN074', 'Tabanan', 'Pupuan', 'Pupuan'),
(505, 'd38de355-a75b-11f0-aca1-246e962869c8', 'TBN075', 'Tabanan', 'Pupuan', 'Sanda'),
(506, 'd38de36c-a75b-11f0-aca1-246e962869c8', 'TBN028', 'Tabanan', 'Kerambitan', 'Kerambitan'),
(507, 'd38de385-a75b-11f0-aca1-246e962869c8', 'TBN022', 'Tabanan', 'Kerambitan', 'Batuaji'),
(508, 'd38de39c-a75b-11f0-aca1-246e962869c8', 'TBN023', 'Tabanan', 'Kerambitan', 'Baturiti'),
(509, 'd38de3b6-a75b-11f0-aca1-246e962869c8', 'TBN024', 'Tabanan', 'Kerambitan', 'Belatungan'),
(510, 'd38de3ce-a75b-11f0-aca1-246e962869c8', 'TBN025', 'Tabanan', 'Kerambitan', 'Belumbang'),
(511, 'd38de3e6-a75b-11f0-aca1-246e962869c8', 'TBN026', 'Tabanan', 'Kerambitan', 'Kelating'),
(512, 'd38de3fd-a75b-11f0-aca1-246e962869c8', 'TBN027', 'Tabanan', 'Kerambitan', 'Kerambitan'),
(513, 'd38de417-a75b-11f0-aca1-246e962869c8', 'TBN029', 'Tabanan', 'Kerambitan', 'Kesiut'),
(514, 'd38de42f-a75b-11f0-aca1-246e962869c8', 'TBN030', 'Tabanan', 'Kerambitan', 'Kukuh'),
(515, 'd38de446-a75b-11f0-aca1-246e962869c8', 'TBN031', 'Tabanan', 'Kerambitan', 'Meliling'),
(516, 'd38de45e-a75b-11f0-aca1-246e962869c8', 'TBN032', 'Tabanan', 'Kerambitan', 'Pangkung Karung'),
(517, 'd38de477-a75b-11f0-aca1-246e962869c8', 'TBN033', 'Tabanan', 'Kerambitan', 'Penarukan'),
(518, 'd38de48f-a75b-11f0-aca1-246e962869c8', 'TBN034', 'Tabanan', 'Kerambitan', 'Samsam'),
(519, 'd38de4a6-a75b-11f0-aca1-246e962869c8', 'TBN035', 'Tabanan', 'Kerambitan', 'Sembung Gede'),
(520, 'd38de4be-a75b-11f0-aca1-246e962869c8', 'TBN036', 'Tabanan', 'Kerambitan', 'Tibubiu'),
(521, 'd38de4d8-a75b-11f0-aca1-246e962869c8', 'TBN037', 'Tabanan', 'Kerambitan', 'Timpag'),
(522, 'd38de4ef-a75b-11f0-aca1-246e962869c8', 'TBN082', 'Tabanan', 'Selemadeg', 'Selemadeg'),
(523, 'd38de508-a75b-11f0-aca1-246e962869c8', 'TBN076', 'Tabanan', 'Selemadeg', 'Antap'),
(524, 'd38de520-a75b-11f0-aca1-246e962869c8', 'TBN077', 'Tabanan', 'Selemadeg', 'Bajera'),
(525, 'd38de539-a75b-11f0-aca1-246e962869c8', 'TBN078', 'Tabanan', 'Selemadeg', 'Bajera Utara'),
(526, 'd38de553-a75b-11f0-aca1-246e962869c8', 'TBN079', 'Tabanan', 'Selemadeg', 'Berembeng'),
(527, 'd38de56b-a75b-11f0-aca1-246e962869c8', 'TBN080', 'Tabanan', 'Selemadeg', 'Manikyang'),
(528, 'd38de583-a75b-11f0-aca1-246e962869c8', 'TBN081', 'Tabanan', 'Selemadeg', 'Pupuan Sawah'),
(529, 'd38de59b-a75b-11f0-aca1-246e962869c8', 'TBN083', 'Tabanan', 'Selemadeg', 'Selemadeg'),
(530, 'd38de5b4-a75b-11f0-aca1-246e962869c8', 'TBN084', 'Tabanan', 'Selemadeg', 'Serampingan'),
(531, 'd38de5cc-a75b-11f0-aca1-246e962869c8', 'TBN085', 'Tabanan', 'Selemadeg', 'Wanagiri'),
(532, 'd38de5e3-a75b-11f0-aca1-246e962869c8', 'TBN089', 'Tabanan', 'Selemadeg Barat', 'Selemadeg Barat'),
(533, 'd38de5fd-a75b-11f0-aca1-246e962869c8', 'TBN086', 'Tabanan', 'Selemadeg Barat', 'Gadungan'),
(534, 'd38de617-a75b-11f0-aca1-246e962869c8', 'TBN087', 'Tabanan', 'Selemadeg Barat', 'Gadungan Selatan'),
(535, 'd38de636-a75b-11f0-aca1-246e962869c8', 'TBN088', 'Tabanan', 'Selemadeg Barat', 'Mambang'),
(536, 'd38de64e-a75b-11f0-aca1-246e962869c8', 'TBN090', 'Tabanan', 'Selemadeg Barat', 'Selemadeg Barat'),
(537, 'd38de668-a75b-11f0-aca1-246e962869c8', 'TBN091', 'Tabanan', 'Selemadeg Barat', 'Soka'),
(538, 'd38de681-a75b-11f0-aca1-246e962869c8', 'TBN092', 'Tabanan', 'Selemadeg Barat', 'Tegal Badeng'),
(539, 'd38de699-a75b-11f0-aca1-246e962869c8', 'TBN093', 'Tabanan', 'Selemadeg Barat', 'Tegal Badeng Timur'),
(540, 'd38de6b2-a75b-11f0-aca1-246e962869c8', 'TBN103', 'Tabanan', 'Selemadeg Timur', 'Selemadeg Timur'),
(541, 'd38de6cb-a75b-11f0-aca1-246e962869c8', 'TBN094', 'Tabanan', 'Selemadeg Timur', 'Batuagung'),
(542, 'd38de6e3-a75b-11f0-aca1-246e962869c8', 'TBN095', 'Tabanan', 'Selemadeg Timur', 'Beraban'),
(543, 'd38de6fc-a75b-11f0-aca1-246e962869c8', 'TBN096', 'Tabanan', 'Selemadeg Timur', 'Buwit'),
(544, 'd38de714-a75b-11f0-aca1-246e962869c8', 'TBN097', 'Tabanan', 'Selemadeg Timur', 'Cepaka'),
(545, 'd38de72d-a75b-11f0-aca1-246e962869c8', 'TBN098', 'Tabanan', 'Selemadeg Timur', 'Kediri'),
(546, 'd38de746-a75b-11f0-aca1-246e962869c8', 'TBN099', 'Tabanan', 'Selemadeg Timur', 'Nyambu'),
(547, 'd38de75f-a75b-11f0-aca1-246e962869c8', 'TBN100', 'Tabanan', 'Selemadeg Timur', 'Nyitdah');
INSERT INTO `ajzonas` (`idzonas`, `uuid_zona`, `kode_zona`, `kabupaten`, `kecamatan`, `desa`) VALUES
(548, 'd38de777-a75b-11f0-aca1-246e962869c8', 'TBN101', 'Tabanan', 'Selemadeg Timur', 'Pandak Bandung'),
(549, 'd38de790-a75b-11f0-aca1-246e962869c8', 'TBN102', 'Tabanan', 'Selemadeg Timur', 'Pandak Gede'),
(550, '71963770-69e7-4a6c-b731-3192568d9619', 'BDG022', 'Badung', 'Kuta', 'Tuban'),
(551, '3fda6d94-6edd-49bb-afb7-335845f22237', 'BDG028', 'Badung', 'Kuta Utara', 'Kerobokan Kelod'),
(552, '17eb9c0c-99e6-4d74-a367-a87e10e9ada4', 'BDG033', 'Badung', 'Mengwi', 'Pererenan'),
(553, 'b82127c3-404a-4bed-87cb-bf264e0d5c28', 'BDG018', 'Badung', 'Kuta', 'Kedonganan'),
(554, '8816f73f-3a31-4a9c-8a9d-9cf224666267', 'BDG043', 'Badung', 'Kuta Selatan', 'dummy'),
(555, '21df3fc2-3123-43a6-9732-1aae3276e932', 'BGL055', 'Bangli', 'Bangli', 'dummy1'),
(556, '6074fcb8-abac-4e20-988b-0a8082fe8c7e', 'BDG044', 'Badung', 'Kuta Selatan', 'Jimbaran'),
(557, '02c07e8f-fdb7-40f6-ba69-31ff552e037d', 'BDG045', 'Badung', 'Kuta Selatan', 'Tanjung Benoa'),
(558, 'bb6bf5b3-cb74-4fc2-8852-9263330dca07', 'BDG046', 'Badung', 'Kuta Utara', 'kerobokan Kaja'),
(559, '62308886-f8de-425b-b6dd-e51c63ec0b0c', 'BDG047', 'Badung', 'Mengwi', 'Buduk'),
(560, '904920b9-0163-4ee5-8561-fdf248fc9981', 'BDG048', 'Badung', 'Mengwi', 'Cemagi'),
(561, '094d3bad-30f6-4d9d-952b-e9fc766888ed', 'BDG049', 'Badung', 'Mengwi', 'Munggu'),
(562, '7c736af3-91f6-4619-a2b6-29e7d72eb7ba', 'KRS067', 'Karangasem', 'Manggis', 'Candidasa'),
(563, '1713f2b9-dbb2-4660-a6ba-f4fecfb39e10', 'KRS068', 'Karangasem', 'Manggis', 'Manggis');

-- --------------------------------------------------------

--
-- Table structure for table `landingadmin`
--

CREATE TABLE `landingadmin` (
  `idadmin` int(10) NOT NULL,
  `nama_admin` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `status` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landingadmin`
--

INSERT INTO `landingadmin` (`idadmin`, `nama_admin`, `username`, `password`, `status`) VALUES
(1, 'adminkonten', 'adminkonten', 'ea7fa31b6b888e89d3e51e4acb738610', 1);

-- --------------------------------------------------------

--
-- Table structure for table `landingfooter`
--

CREATE TABLE `landingfooter` (
  `idfooter` int(10) NOT NULL,
  `footer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landingfooter`
--

INSERT INTO `landingfooter` (`idfooter`, `footer`) VALUES
(1, 'Perjalanan Nyaman, Lebih Mudah Dari Sebelumnya'),
(2, ' 6281938076600'),
(3, 'Grand Srikandi Mansion, Jl. Cemp. Blk. III No. 88, Buduk, Kec. Mengwi, Kabupaten Badung, Bali 80351');

-- --------------------------------------------------------

--
-- Table structure for table `landinghero`
--

CREATE TABLE `landinghero` (
  `idhero` int(10) NOT NULL,
  `judul` text NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landinghero`
--

INSERT INTO `landinghero` (`idhero`, `judul`, `keterangan`) VALUES
(1, 'Perjalanan Aman, Nyaman, dan Tepat Waktu bersama antarjemput.id', 'Nikmati perjalanan tanpa khawatir dari hotel ke bandara, atau sebaliknya dengan standar pelayanan yang konsisten. Bekerja sama langsung dengan hotel dan komunitas driver yang profesional.');

-- --------------------------------------------------------

--
-- Table structure for table `landingimgheader`
--

CREATE TABLE `landingimgheader` (
  `id` int(10) NOT NULL,
  `img` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landingimgheader`
--

INSERT INTO `landingimgheader` (`id`, `img`) VALUES
(6, 'header_1758463910.jpg'),
(7, 'header_1758464108.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `landingkeunggulan`
--

CREATE TABLE `landingkeunggulan` (
  `idkeunggulan` int(10) NOT NULL,
  `nama_keunggulan` varchar(100) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landingkeunggulan`
--

INSERT INTO `landingkeunggulan` (`idkeunggulan`, `nama_keunggulan`, `keterangan`) VALUES
(1, 'Efisiensi Maksimal', 'Pemesanan cepat, penjemputan tepat waktu, dan pengelolaan yang terintegrasi.'),
(2, 'Mitra Terpercaya', 'Jaringan driver profesional dan hotel terpercaya di seluruh Indonesia.'),
(3, 'Layanan Fleksibel', 'Antar jemput bandara, check in/out hotel, sesuai kebutuhan Anda.');

-- --------------------------------------------------------

--
-- Table structure for table `landinglayanan`
--

CREATE TABLE `landinglayanan` (
  `idlayanan` int(10) NOT NULL,
  `nama_layanan` varchar(200) NOT NULL,
  `layanan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landinglayanan`
--

INSERT INTO `landinglayanan` (`idlayanan`, `nama_layanan`, `layanan`) VALUES
(1, 'Solusi Transportasi Hotel Mudah', 'Optimalkan Layanan Tamu via Sistem Transportasi Terpercaya.'),
(2, 'Penghasilan Ekstra untuk Driver Mitra', 'Bergabunglah dengan jaringan driver profesional dan dapatkan penghasilan tambahan.');

-- --------------------------------------------------------

--
-- Table structure for table `landinglayanandriver`
--

CREATE TABLE `landinglayanandriver` (
  `idlayanandriver` int(5) NOT NULL,
  `layanandriver` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landinglayanandriver`
--

INSERT INTO `landinglayanandriver` (`idlayanandriver`, `layanandriver`) VALUES
(1, 'Manajemen transportasi yang efisien1'),
(2, 'Laporan dan analisis lengkap'),
(3, 'Integrasi dengan sistem hotel');

-- --------------------------------------------------------

--
-- Table structure for table `landinglayananhotel`
--

CREATE TABLE `landinglayananhotel` (
  `idlayananhotel` int(10) NOT NULL,
  `layananhotel` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `landinglayananhotel`
--

INSERT INTO `landinglayananhotel` (`idlayananhotel`, `layananhotel`) VALUES
(1, 'Pendapatan transparan1'),
(2, 'Dukungan komunitas'),
(3, 'Rute efisien');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ajapi_wa`
--
ALTER TABLE `ajapi_wa`
  ADD PRIMARY KEY (`idapiwa`);

--
-- Indexes for table `ajbanner`
--
ALTER TABLE `ajbanner`
  ADD PRIMARY KEY (`idbanner`);

--
-- Indexes for table `ajbatal`
--
ALTER TABLE `ajbatal`
  ADD PRIMARY KEY (`idbatal`);

--
-- Indexes for table `ajcs`
--
ALTER TABLE `ajcs`
  ADD PRIMARY KEY (`idcs`);

--
-- Indexes for table `ajdeviden`
--
ALTER TABLE `ajdeviden`
  ADD PRIMARY KEY (`iddeviden`);

--
-- Indexes for table `ajdrivers`
--
ALTER TABLE `ajdrivers`
  ADD PRIMARY KEY (`iddriver`),
  ADD UNIQUE KEY `uuid_driver` (`uuid_driver`),
  ADD UNIQUE KEY `kode_driver` (`kode_driver`),
  ADD KEY `idx_driver_kode` (`kode_driver`),
  ADD KEY `idx_driver_verifikasi` (`akun_verifikasi`),
  ADD KEY `idx_driver_status` (`status_akun`),
  ADD KEY `idx_driver_tanggal` (`tanggal_daftar`);

--
-- Indexes for table `ajhotels`
--
ALTER TABLE `ajhotels`
  ADD PRIMARY KEY (`idhotel`),
  ADD UNIQUE KEY `uuid_hotel` (`uuid_hotel`),
  ADD UNIQUE KEY `kode_hotel` (`kode_hotel`),
  ADD KEY `idx_hotel_kode` (`kode_hotel`),
  ADD KEY `idx_hotel_zona` (`kode_zona`),
  ADD KEY `idx_hotel_nama` (`nama_hotel`),
  ADD KEY `idx_hotel_active` (`is_active`),
  ADD KEY `idx_hotel_bintang` (`bintang`);

--
-- Indexes for table `ajkomisi`
--
ALTER TABLE `ajkomisi`
  ADD PRIMARY KEY (`idkomisi`),
  ADD KEY `idx_kode_booking` (`kode_booking`),
  ADD KEY `idx_uuid_komisi` (`uuid_komisi`);

--
-- Indexes for table `ajlocations`
--
ALTER TABLE `ajlocations`
  ADD PRIMARY KEY (`idlocations`),
  ADD UNIQUE KEY `uuid_location` (`uuid_location`),
  ADD UNIQUE KEY `unique_uuid_location` (`uuid_location`);

--
-- Indexes for table `ajloginadmin_logs`
--
ALTER TABLE `ajloginadmin_logs`
  ADD PRIMARY KEY (`idlog`),
  ADD KEY `idx_login_time` (`login_time`),
  ADD KEY `idx_login_status` (`login_status`);

--
-- Indexes for table `ajlog_hotel`
--
ALTER TABLE `ajlog_hotel`
  ADD PRIMARY KEY (`idlog`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_waktu` (`waktu_login`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_hotel` (`idhotel`);

--
-- Indexes for table `ajlog_login`
--
ALTER TABLE `ajlog_login`
  ADD PRIMARY KEY (`idlog`),
  ADD KEY `idx_telepon` (`telepon`),
  ADD KEY `idx_waktu` (`waktu_login`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `ajmatrix_price`
--
ALTER TABLE `ajmatrix_price`
  ADD PRIMARY KEY (`idprice`),
  ADD UNIQUE KEY `uuid_matrix` (`uuid_matrix`),
  ADD KEY `idx_matrix_asal` (`kode_zona_asal`),
  ADD KEY `idx_matrix_tujuan` (`kode_zona_tujuan`),
  ADD KEY `idx_matrix_active` (`is_active`);

--
-- Indexes for table `ajorders`
--
ALTER TABLE `ajorders`
  ADD PRIMARY KEY (`idorder`),
  ADD UNIQUE KEY `uuid_order` (`uuid_order`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `idx_order_booking` (`kode_booking`),
  ADD KEY `idx_order_hotel` (`idhotel`),
  ADD KEY `idx_order_status` (`status_order`),
  ADD KEY `idx_order_payment` (`status_pembayaran`),
  ADD KEY `idx_order_tanggal` (`tanggal_pickup`),
  ADD KEY `idx_order_created` (`created_at`);

--
-- Indexes for table `ajotp`
--
ALTER TABLE `ajotp`
  ADD PRIMARY KEY (`idotp`),
  ADD KEY `idx_telepon` (`telepon`),
  ADD KEY `idx_kadaluarsa` (`waktu_kadaluarsa`);

--
-- Indexes for table `ajotpdriver`
--
ALTER TABLE `ajotpdriver`
  ADD PRIMARY KEY (`idotp`),
  ADD KEY `idx_telepon` (`telepon`),
  ADD KEY `idx_waktu_kadaluarsa` (`waktu_kadaluarsa`);

--
-- Indexes for table `ajpenarikan`
--
ALTER TABLE `ajpenarikan`
  ADD PRIMARY KEY (`kode_penarikan`),
  ADD KEY `idx_kode_driver` (`kode_driver`);

--
-- Indexes for table `ajprofil`
--
ALTER TABLE `ajprofil`
  ADD PRIMARY KEY (`idprofil`);

--
-- Indexes for table `ajproses`
--
ALTER TABLE `ajproses`
  ADD PRIMARY KEY (`idproses`);

--
-- Indexes for table `ajprosesdua`
--
ALTER TABLE `ajprosesdua`
  ADD PRIMARY KEY (`idprosesdua`);

--
-- Indexes for table `ajprosestiga`
--
ALTER TABLE `ajprosestiga`
  ADD PRIMARY KEY (`idprosestiga`);

--
-- Indexes for table `ajrekening`
--
ALTER TABLE `ajrekening`
  ADD PRIMARY KEY (`idrekening`);

--
-- Indexes for table `ajrekeningdriver`
--
ALTER TABLE `ajrekeningdriver`
  ADD PRIMARY KEY (`idrekening`);

--
-- Indexes for table `ajrekeninghotel`
--
ALTER TABLE `ajrekeninghotel`
  ADD PRIMARY KEY (`idrekeninghotel`);

--
-- Indexes for table `ajroot`
--
ALTER TABLE `ajroot`
  ADD PRIMARY KEY (`idroot`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `ajsetting`
--
ALTER TABLE `ajsetting`
  ADD PRIMARY KEY (`idsetting`);

--
-- Indexes for table `ajtestimony`
--
ALTER TABLE `ajtestimony`
  ADD PRIMARY KEY (`idtestimony`);

--
-- Indexes for table `ajvehicle_types`
--
ALTER TABLE `ajvehicle_types`
  ADD PRIMARY KEY (`idtype`),
  ADD UNIQUE KEY `kode_unit` (`kode_unit`);

--
-- Indexes for table `ajverifikasi`
--
ALTER TABLE `ajverifikasi`
  ADD PRIMARY KEY (`idverifikasi`);

--
-- Indexes for table `ajzonas`
--
ALTER TABLE `ajzonas`
  ADD PRIMARY KEY (`idzonas`);

--
-- Indexes for table `landingadmin`
--
ALTER TABLE `landingadmin`
  ADD PRIMARY KEY (`idadmin`);

--
-- Indexes for table `landingfooter`
--
ALTER TABLE `landingfooter`
  ADD PRIMARY KEY (`idfooter`);

--
-- Indexes for table `landinghero`
--
ALTER TABLE `landinghero`
  ADD PRIMARY KEY (`idhero`);

--
-- Indexes for table `landingimgheader`
--
ALTER TABLE `landingimgheader`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `landingkeunggulan`
--
ALTER TABLE `landingkeunggulan`
  ADD PRIMARY KEY (`idkeunggulan`);

--
-- Indexes for table `landinglayanan`
--
ALTER TABLE `landinglayanan`
  ADD PRIMARY KEY (`idlayanan`);

--
-- Indexes for table `landinglayanandriver`
--
ALTER TABLE `landinglayanandriver`
  ADD PRIMARY KEY (`idlayanandriver`);

--
-- Indexes for table `landinglayananhotel`
--
ALTER TABLE `landinglayananhotel`
  ADD PRIMARY KEY (`idlayananhotel`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ajapi_wa`
--
ALTER TABLE `ajapi_wa`
  MODIFY `idapiwa` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ajbanner`
--
ALTER TABLE `ajbanner`
  MODIFY `idbanner` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ajbatal`
--
ALTER TABLE `ajbatal`
  MODIFY `idbatal` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ajcs`
--
ALTER TABLE `ajcs`
  MODIFY `idcs` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ajdeviden`
--
ALTER TABLE `ajdeviden`
  MODIFY `iddeviden` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ajdrivers`
--
ALTER TABLE `ajdrivers`
  MODIFY `iddriver` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `ajhotels`
--
ALTER TABLE `ajhotels`
  MODIFY `idhotel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `ajkomisi`
--
ALTER TABLE `ajkomisi`
  MODIFY `idkomisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `ajlocations`
--
ALTER TABLE `ajlocations`
  MODIFY `idlocations` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ajloginadmin_logs`
--
ALTER TABLE `ajloginadmin_logs`
  MODIFY `idlog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `ajlog_hotel`
--
ALTER TABLE `ajlog_hotel`
  MODIFY `idlog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `ajlog_login`
--
ALTER TABLE `ajlog_login`
  MODIFY `idlog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `ajmatrix_price`
--
ALTER TABLE `ajmatrix_price`
  MODIFY `idprice` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `ajorders`
--
ALTER TABLE `ajorders`
  MODIFY `idorder` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ajotp`
--
ALTER TABLE `ajotp`
  MODIFY `idotp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `ajotpdriver`
--
ALTER TABLE `ajotpdriver`
  MODIFY `idotp` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `ajprofil`
--
ALTER TABLE `ajprofil`
  MODIFY `idprofil` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ajproses`
--
ALTER TABLE `ajproses`
  MODIFY `idproses` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `ajprosesdua`
--
ALTER TABLE `ajprosesdua`
  MODIFY `idprosesdua` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `ajprosestiga`
--
ALTER TABLE `ajprosestiga`
  MODIFY `idprosestiga` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `ajrekening`
--
ALTER TABLE `ajrekening`
  MODIFY `idrekening` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ajrekeningdriver`
--
ALTER TABLE `ajrekeningdriver`
  MODIFY `idrekening` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ajrekeninghotel`
--
ALTER TABLE `ajrekeninghotel`
  MODIFY `idrekeninghotel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ajroot`
--
ALTER TABLE `ajroot`
  MODIFY `idroot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ajsetting`
--
ALTER TABLE `ajsetting`
  MODIFY `idsetting` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ajtestimony`
--
ALTER TABLE `ajtestimony`
  MODIFY `idtestimony` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `ajvehicle_types`
--
ALTER TABLE `ajvehicle_types`
  MODIFY `idtype` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ajverifikasi`
--
ALTER TABLE `ajverifikasi`
  MODIFY `idverifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `ajzonas`
--
ALTER TABLE `ajzonas`
  MODIFY `idzonas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=564;

--
-- AUTO_INCREMENT for table `landingadmin`
--
ALTER TABLE `landingadmin`
  MODIFY `idadmin` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landingfooter`
--
ALTER TABLE `landingfooter`
  MODIFY `idfooter` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `landinghero`
--
ALTER TABLE `landinghero`
  MODIFY `idhero` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landingimgheader`
--
ALTER TABLE `landingimgheader`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `landingkeunggulan`
--
ALTER TABLE `landingkeunggulan`
  MODIFY `idkeunggulan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `landinglayanan`
--
ALTER TABLE `landinglayanan`
  MODIFY `idlayanan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `landinglayanandriver`
--
ALTER TABLE `landinglayanandriver`
  MODIFY `idlayanandriver` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `landinglayananhotel`
--
ALTER TABLE `landinglayananhotel`
  MODIFY `idlayananhotel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
