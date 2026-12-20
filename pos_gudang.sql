-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 01:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_gudang`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_bon` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `pemohon` varchar(255) NOT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bon_permintaan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `approve_admin` tinyint(1) NOT NULL DEFAULT 0,
  `approve_kasie_ppic` tinyint(1) NOT NULL DEFAULT 0,
  `approve_kasie_pemohon` tinyint(1) NOT NULL DEFAULT 0,
  `approve_manager` tinyint(1) NOT NULL DEFAULT 0,
  `signed_admin_at` timestamp NULL DEFAULT NULL,
  `signed_kasie_ppic_at` timestamp NULL DEFAULT NULL,
  `signed_kasie_pemohon_at` timestamp NULL DEFAULT NULL,
  `signed_manager_at` timestamp NULL DEFAULT NULL,
  `admin_gudang` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id`, `no_bon`, `tanggal`, `pemohon`, `status`, `approved_by`, `approved_at`, `user_id`, `created_at`, `updated_at`, `bon_permintaan_id`, `approve_admin`, `approve_kasie_ppic`, `approve_kasie_pemohon`, `approve_manager`, `signed_admin_at`, `signed_kasie_ppic_at`, `signed_kasie_pemohon_at`, `signed_manager_at`, `admin_gudang`) VALUES
(52, 'BON-1772559855', '2026-03-04', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-03 17:44:15', '2026-03-03 17:44:15', NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(54, 'SPT/GSG/20260306/BPLBG/598', '2026-03-06', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 16:54:13', '2026-03-06 16:54:13', NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(55, NULL, '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 18:18:31', '2026-03-06 18:18:31', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(56, NULL, '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 18:18:52', '2026-03-06 18:18:52', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(57, NULL, '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 18:20:12', '2026-03-06 18:20:12', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(58, NULL, '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 18:20:27', '2026-03-06 18:20:27', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(59, NULL, '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 18:31:17', '2026-03-06 18:31:17', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(60, 'BON-GSG-20260305-423', '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 22:09:19', '2026-03-06 22:09:19', 2, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(62, 'BON-GSG-20260305-560', '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 22:14:02', '2026-03-06 22:14:02', 1, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(63, 'SPT/GSG/20260305/BPMBG/537', '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 22:19:26', '2026-03-06 22:19:26', 4, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(64, 'SPT/GSG/20260307/BPLBG/474', '2026-03-07', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-06 22:24:45', '2026-03-06 22:24:45', NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(65, 'SPT/GSG/20260307/BPLBG/169', '2026-03-07', 'ARWIN', 'PENDING', NULL, NULL, 1, '2026-03-06 22:26:29', '2026-03-06 22:26:29', NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(66, 'SPT/GSG/20260309/BPLBG/001', '2026-03-09', 'Admin Gudang', 'PENDING', NULL, NULL, 1, '2026-03-09 06:38:06', '2026-03-09 06:38:06', 20, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(67, 'SPT/GSG/20260309/BPLBG/013', '2026-03-09', 'Hamo', 'PENDING', NULL, NULL, 1, '2026-03-09 09:20:18', '2026-03-09 09:20:18', 18, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(68, 'SPT/GSG/20260309/BPLBG/ 135', '2026-03-09', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-03-09 14:31:23', '2026-03-09 14:31:23', 3, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL),
(69, 'SPT/GSG/20260310/BPLBG/001', '2026-03-09', 'Hamo', 'PENDING', NULL, NULL, 1, '2026-03-09 17:41:50', '2026-12-17 13:56:15', 21, 1, 0, 0, 0, '2026-12-17 13:56:15', NULL, NULL, NULL, NULL),
(70, 'SPT/GSG/20260310/BPLBG/002', '2026-03-09', 'Hamo', 'PENDING', NULL, NULL, 1, '2026-03-09 18:11:29', '2026-04-24 04:50:21', 22, 1, 0, 0, 0, '2026-04-24 04:50:21', NULL, NULL, NULL, NULL),
(71, 'SPT/GSG/20260310/BPLBG/003', '2026-03-09', 'Hamo', 'APPROVED', NULL, '2026-03-10 18:04:57', 1, '2026-03-09 18:23:11', '2026-03-10 18:04:57', 23, 1, 1, 1, 1, '2026-03-10 17:56:28', '2026-03-10 18:01:44', '2026-03-10 18:03:56', '2026-03-10 18:04:57', NULL),
(72, 'SPT/GSG/20260310/BPLBG/004', '2026-03-10', 'Hamo', 'APPROVED', NULL, '2026-03-10 18:04:52', 1, '2026-03-09 18:27:38', '2026-03-10 18:04:52', 24, 1, 1, 1, 1, '2026-03-10 17:46:09', '2026-03-10 18:01:41', '2026-03-10 18:03:52', '2026-03-10 18:04:52', 'wbp'),
(73, 'SPT/GSG/20260312/BPLBG/003', '2026-03-12', 'MAMAN', 'APPROVED', NULL, '2026-03-12 15:23:34', 1, '2026-03-12 15:10:56', '2026-03-12 15:23:34', 27, 1, 1, 1, 1, '2026-03-12 15:13:52', '2026-03-12 15:17:56', '2026-03-12 15:21:55', '2026-03-12 15:23:34', 'wbp'),
(74, 'SPT/GSG/20260519/BPLBG/001', '2026-05-19', 'Admin Gudang', 'PENDING', NULL, NULL, 1, '2026-05-19 04:53:52', '2026-12-20 11:00:05', 28, 1, 0, 0, 0, '2026-12-20 11:00:05', NULL, NULL, NULL, 'wbp'),
(75, 'SPT/GSG/20261119/BPLBG/001', '2026-11-19', 'Hamo', 'PENDING', NULL, NULL, 1, '2026-11-19 03:42:20', '2026-11-19 06:57:33', 29, 1, 0, 0, 0, '2026-11-19 06:57:33', NULL, NULL, NULL, 'wbp'),
(81, 'SPT/GSG/20261120/BPLBG/001', '2026-11-20', 'Hamo', 'APPROVED', NULL, '2026-11-20 15:09:57', 1, '2026-11-20 13:46:24', '2026-11-20 15:09:57', 30, 1, 1, 1, 1, '2026-11-20 14:10:20', '2026-11-20 14:23:03', '2026-11-20 15:08:12', '2026-11-20 15:09:57', 'wbp'),
(82, 'SPT/GSG/20261209/BPLBG/001', '2026-12-09', 'MAMAN', 'PENDING', NULL, NULL, 1, '2026-12-09 04:58:47', '2026-12-17 10:31:01', 31, 1, 0, 0, 0, '2026-12-17 10:31:01', NULL, NULL, NULL, 'wbp'),
(83, 'SPT/GSG/20261211/BPLBG/001', '2026-12-11', 'Hamo', 'APPROVED', NULL, '2026-12-10 17:40:29', 1, '2026-12-10 17:38:26', '2026-12-10 17:40:29', 32, 1, 1, 1, 1, '2026-12-10 17:38:33', '2026-12-10 17:39:16', '2026-12-10 17:39:53', '2026-12-10 17:40:29', 'wbp'),
(87, 'SPT/GSG/20261220/BPLBG/001', '2026-12-20', 'Hamo', 'APPROVED', NULL, '2026-12-20 10:26:31', 1, '2026-12-20 10:22:16', '2026-12-20 10:26:31', 45, 1, 1, 1, 1, '2026-12-20 10:23:33', '2026-12-20 10:24:36', '2026-12-20 10:25:56', '2026-12-20 10:26:31', 'wbp');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar_details`
--

CREATE TABLE `barang_keluar_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_keluar_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` decimal(15,3) DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `good_issue` varchar(255) DEFAULT NULL,
  `no_batch` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `barang_masuk_detail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `requirement` varchar(255) DEFAULT NULL,
  `modul` varchar(255) DEFAULT NULL,
  `order_rsv` varchar(255) DEFAULT NULL,
  `cc` varchar(255) DEFAULT NULL,
  `gl` varchar(255) DEFAULT NULL,
  `material_sap` varchar(255) DEFAULT NULL,
  `sloc` varchar(255) DEFAULT NULL,
  `nkp` varchar(255) DEFAULT NULL,
  `kode_sap` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_keluar_details`
--

INSERT INTO `barang_keluar_details` (`id`, `barang_keluar_id`, `material_id`, `qty`, `satuan`, `good_issue`, `no_batch`, `created_at`, `updated_at`, `barang_masuk_detail_id`, `requirement`, `modul`, `order_rsv`, `cc`, `gl`, `material_sap`, `sloc`, `nkp`, `kode_sap`) VALUES
(23, 52, 5, 100000000.000, 'LITER', 'Reservation', '11233456REWQXX', '2026-03-03 17:44:15', '2026-03-03 17:44:15', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx8', NULL),
(24, 54, 5, 100000000.000, 'LITER', 'Reservation', '11233456REWQXX', '2026-03-06 16:54:13', '2026-03-06 16:54:13', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx8', NULL),
(30, 64, 4, 100.000, 'TON', 'Reservation', '11233456REWQXX', '2026-03-06 22:24:45', '2026-03-06 22:24:45', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx8', NULL),
(31, 65, 5, 100.000, 'LITER', 'Not Reservation', '11233456REWQXX', '2026-03-06 22:26:29', '2026-03-06 22:26:29', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx8', NULL),
(32, 66, 5, 10.000, 'TON', 'Reservation', NULL, '2026-03-09 06:38:06', '2026-03-09 06:38:06', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx8', NULL),
(33, 67, 5, 12.000, 'LITER', 'Reservation', 'BATCH123123123', '2026-03-09 09:20:18', '2026-03-09 09:20:18', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(34, 68, 4, 12.000, 'TON', 'Reservation', 'BATCH123123123', '2026-03-09 14:31:23', '2026-03-09 14:31:23', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(35, 69, 4, 12.000, 'TON', 'Not Reservation', '11233456REWQXX', '2026-03-09 17:41:50', '2026-03-09 17:41:50', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(36, 70, 4, 1212.000, 'PCS', 'Reservation', NULL, '2026-03-09 18:11:29', '2026-03-09 18:11:29', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(37, 71, 4, 1212.000, 'BOX', 'Reservation', NULL, '2026-03-09 18:23:11', '2026-03-09 18:23:11', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(38, 72, 5, 1213.000, 'TON', 'Not Reservation', NULL, '2026-03-09 18:27:38', '2026-03-09 18:27:38', NULL, 'xx1', 'xxx2', 'xx3', 'xx4', 'xx5', 'xx6', 'xx7', 'xx82', 'SAP117781021'),
(39, 73, 5, 11.000, 'TON', 'Reservation', NULL, '2026-03-12 15:10:57', '2026-03-12 15:10:57', NULL, 'X', 'XX', 'XX', 'XX', 'XX', 'XX', 'XX', 'XX', 'XXX'),
(40, 74, 4, 6.000, 'PCS', 'Not Reservation', '11233456REWQXX', '2026-05-19 04:53:52', '2026-05-19 04:53:52', NULL, 'xx1', 'XX', 'XX', 'AA', 'XX', 'XX', 'XX', 'ASASXX', 'SAP117781022'),
(41, 75, 7, 6.000, 'PCS', 'Reservation', '11233456REWQXX', '2026-11-19 03:42:20', '2026-11-19 03:42:20', NULL, 'TEST', 'TEST', 'TEST', 'TEST', 'TEST', 'TEST', 'TEST', 'TEST', 'TEST'),
(44, 81, 7, 5.000, 'PCS', 'Reservation', '11233456REWQXX', '2026-11-20 13:46:24', '2026-11-20 13:46:24', NULL, 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING'),
(45, 82, 7, 9.000, 'PCS', 'Reservation', 'TESTING123', '2026-12-09 04:58:47', '2026-12-09 04:58:47', NULL, 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING'),
(46, 83, 7, 9.000, 'PCS', 'Not Reservation', '11233456REWQ', '2026-12-10 17:38:26', '2026-12-10 17:38:26', NULL, 'TESTING', 'TESTING', 'xxx', 'TESTING', 'xxx', 'xxx', 'xxx', 'xx', 'xx'),
(48, 87, 6, 50.000, 'PCS', 'Not Reservation', '11233456R3WQ', '2026-12-20 10:22:16', '2026-12-20 10:22:16', 74, 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'TESTING', 'SAP117781021');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `no_surat_jalan` varchar(255) NOT NULL,
  `no_po` varchar(255) DEFAULT NULL,
  `no_batch` varchar(255) DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id`, `tanggal`, `no_surat_jalan`, `no_po`, `no_batch`, `supplier_id`, `user_id`, `created_at`, `updated_at`) VALUES
(72, '2026-03-02', '8/SJ-PTJ-WBP-GSG/I/2026', '41000137202', NULL, 6, 1, '2026-03-01 17:50:55', '2026-03-01 17:50:55'),
(73, '2026-03-02', 'WBP0011', '1212121222211177', NULL, 6, 1, '2026-03-01 17:53:43', '2026-03-01 17:53:43'),
(74, '2026-03-03', '129318321983', '9182392183921', NULL, 5, 1, '2026-03-03 15:51:00', '2026-03-03 15:51:00'),
(75, '2026-03-04', '1232131', '11231321', NULL, 6, 1, '2026-03-03 18:04:55', '2026-03-03 18:04:55'),
(76, '2026-03-24', 'WBP0011', '1212121222211177', NULL, 5, 1, '2026-03-24 12:37:24', '2026-03-24 12:37:24'),
(80, '2026-03-24', 'WBP001112', '1212121222211177', NULL, 5, 1, '2026-03-24 13:48:46', '2026-03-24 13:48:46'),
(81, '2026-04-24', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 5, 1, '2026-04-24 04:25:50', '2026-04-24 04:25:50'),
(84, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 6, 1, '2026-05-18 09:49:42', '2026-05-18 09:49:42'),
(85, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 6, 1, '2026-05-18 09:51:12', '2026-05-18 09:51:12'),
(86, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 6, 1, '2026-05-18 09:52:20', '2026-05-18 09:52:20'),
(87, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 6, 1, '2026-05-18 10:00:32', '2026-05-18 10:00:32'),
(88, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 5, 1, '2026-05-18 10:12:26', '2026-05-18 10:12:26'),
(89, '2026-05-18', '8/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 5, 1, '2026-11-07 11:53:35', '2026-11-07 11:53:35'),
(90, '2026-11-19', '8/SJ-PTJ-WBP-GSG/I/2027', '121212122221119998', NULL, 6, 1, '2026-11-19 00:56:07', '2026-11-19 00:56:07'),
(91, '2026-11-20', '12', '1234', NULL, 6, 6, '2026-11-20 15:19:12', '2026-11-20 15:19:12'),
(92, '2026-11-20', 'SJ012', 'PO21', NULL, 5, 11, '2026-11-20 15:52:18', '2026-11-20 15:52:18'),
(93, '2026-11-21', '8/SJ-PTJ-WBP-GSG/I/2027', '121212122221119998', NULL, 6, 1, '2026-11-20 19:37:14', '2026-11-20 19:37:14'),
(94, '2026-11-21', '8/SJ-PTJ-WBP-GSG/I/2027', '121212122221119998', NULL, 6, 1, '2026-11-21 08:20:51', '2026-11-21 08:20:51'),
(95, '2026-11-21', 'SJ12345678', 'PO123456789', NULL, 6, 1, '2026-11-21 10:31:50', '2026-11-21 10:31:50'),
(96, '2026-11-21', '8/SJ-PTJ-WBP-GSG/I/2026', '12121212222111098', NULL, 5, 1, '2026-11-21 11:31:07', '2026-11-21 11:31:07'),
(97, '2026-11-21', '7/SJ-PTJ-WBP-GSG/I/2026', '121212122232', NULL, 5, 1, '2026-11-21 11:35:42', '2026-11-21 11:35:42'),
(98, '2026-11-21', '7/SJ-PTJ-WBP-GSG/I/2026', '1212121222211177', NULL, 5, 1, '2026-11-21 11:36:51', '2026-11-21 11:36:51');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk_details`
--

CREATE TABLE `barang_masuk_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_masuk_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `kode_sap` varchar(255) DEFAULT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `qty` decimal(15,3) DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `timbangan` double DEFAULT NULL,
  `panjang` decimal(15,3) DEFAULT NULL,
  `lebar` decimal(15,3) DEFAULT NULL,
  `tinggi` decimal(15,3) DEFAULT NULL,
  `total_vol` decimal(10,2) DEFAULT NULL,
  `input_sap` double DEFAULT NULL,
  `good_recipt` varchar(255) NOT NULL,
  `no_batch` varchar(255) DEFAULT NULL,
  `bill_of_landing` varchar(255) DEFAULT NULL,
  `delivery_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_masuk_details`
--

INSERT INTO `barang_masuk_details` (`id`, `barang_masuk_id`, `material_id`, `kode_sap`, `barcode`, `qty`, `satuan`, `timbangan`, `panjang`, `lebar`, `tinggi`, `total_vol`, `input_sap`, `good_recipt`, `no_batch`, `bill_of_landing`, `delivery_note`, `created_at`, `updated_at`) VALUES
(71, 76, 5, '0', 'BM-20260324-FVTmg', 0.000, 'LITER', 12345, 11.000, 11.000, 11.000, NULL, 12345, '5000819288', '11233456REWQXX', 'BG 6117 ABB', NULL, '2026-03-24 12:37:24', '2026-03-24 12:37:24'),
(72, 80, 4, '117781021', 'BM-20260324-klZol', 2904.000, 'TON', 12345, 11.000, 12.000, 22.000, 2904.00, 12345, '5000819288', '11233456REWQXX', 'BG 6117 ABB', NULL, '2026-03-24 13:48:46', '2026-03-24 13:48:46'),
(73, 81, 4, NULL, 'BM-20260424-H6Mm7', 1728.000, 'TON', 19, 12.000, 12.000, 12.000, 1728.00, 0, '123132', NULL, 'BG 6118 ABB', NULL, '2026-04-24 04:25:50', '2026-04-24 04:25:50'),
(74, 84, 6, 'SAP117781021', 'BM-20260518-vZK94', 0.000, 'PCS', 0, NULL, NULL, NULL, NULL, 103293, 'PPP21204', '11233456R3WQ', 'BG 6118 ABB', NULL, '2026-05-18 09:49:42', '2026-05-18 09:49:42'),
(75, 85, 6, 'SAP117781022', 'BM-20260518-PjaNk', 0.000, 'PCS', 0, NULL, NULL, NULL, NULL, 103293, 'PPP2204', '112334563WQ', 'BG 6118 ABB', NULL, '2026-05-18 09:51:12', '2026-05-18 09:51:12'),
(76, 86, 6, 'SAP117781022', 'BM-20260518-0DHf7', 0.000, 'PCS', 0, NULL, NULL, NULL, NULL, 103293, 'PPP2204', '112334563Q', 'BG 6218 ABB', NULL, '2026-05-18 09:52:20', '2026-05-18 09:52:20'),
(77, 87, 6, 'SAP117781022', 'BM-20260518-yPSSw', 103293.000, 'PCS', 0, NULL, NULL, NULL, NULL, 103293, 'PPP2204', '112334563Q', 'BG 6218 ABB', NULL, '2026-05-18 10:00:32', '2026-05-18 10:00:32'),
(78, 88, 4, 'SAP117781022', 'BM-20260518-g6uAB', 5.000, 'PCS', 0, NULL, NULL, NULL, NULL, 103293, 'PPP2205', '112334563QE', 'BG 6218 ABB', NULL, '2026-05-18 10:12:26', '2026-05-18 10:12:26'),
(79, 89, 4, 'SAP117781022', 'BM-20261107-4fXG3', 10.000, 'KG', 1283721, 10.000, 50.000, 30.000, 15000.00, 192839183, 'PPP2205', '112334563QE', 'BG 6218 ABB', NULL, '2026-11-07 11:53:35', '2026-11-07 11:53:35'),
(80, 90, 7, 'SAP117781022', 'BM-20261119-B5IDP', 3.000, 'PCS', 100, 10.000, 50.000, 30.000, NULL, 220129123, 'PPP2205', '112334563QE', 'BG 6218 ABB', NULL, '2026-11-19 00:56:07', '2026-11-19 00:56:07'),
(81, 91, 7, '123', 'BM-20261120-GbHAe', 9.000, 'PCS', 26, NULL, NULL, NULL, NULL, 1, '23', 'testing', 'testing', NULL, '2026-11-20 15:19:12', '2026-11-20 15:19:12'),
(82, 91, 4, '1', 'BM-20261120-pjwOP', 10.000, 'KG', 100, NULL, NULL, NULL, NULL, 1, '22', 'testing', 'testing', NULL, '2026-11-20 15:19:12', '2026-11-20 15:19:12'),
(83, 92, 8, '999', 'BM-20261120-C0PYN', 0.000, 'M3', 10, 9.000, 9.000, 9.000, 729.00, 2000, '909', '101', 'BOL269', NULL, '2026-11-20 15:52:18', '2026-11-20 15:52:18'),
(84, 93, 9, 'SAP117781022', 'BM-20261121-bLZsc', 15.000, 'PCS', 500, 10.000, 50.000, 30.000, NULL, 7777, 'PPP2205', '112334563QE', 'BG 6218 ABB', NULL, '2026-11-20 19:37:14', '2026-11-20 19:37:14'),
(85, 94, 8, 'SAP117781022', 'BM-20261121-Batyg', 550.000, 'M3', 550, 20.000, 77.000, 20.000, 28987.00, 7777, 'PPP2205', '112334563QE', 'BG 6218 ABB', NULL, '2026-11-21 08:20:52', '2026-11-21 08:20:52'),
(86, 95, 8, 'SAP117789', 'BM-20261121-sHozK', 0.000, 'M3', 250, 28.000, 2.000, 6.000, 336.00, 9981292, 'GR1232123123', '11233456REWQ', 'BG 6218 ABB', NULL, '2026-11-21 10:31:50', '2026-11-21 10:31:50'),
(87, 96, 8, 'TESTING1234', 'BM-20261121-Gwpar', 0.000, 'M3', 600, 10.180, 18.290, 29.400, 5474.05, NULL, '5000819288', 'TESTING123', 'BG 6218 ABB', NULL, '2026-11-21 11:31:07', '2026-11-21 11:31:07'),
(88, 97, 8, NULL, 'BM-20261121-6hX8q', 0.000, 'M3', 5.55, 10.890, 89.200, 20.100, 19524.90, 199102, 'PPP21204', NULL, 'BG 6118 ABB', NULL, '2026-11-21 11:35:42', '2026-11-21 11:35:42'),
(89, 98, 7, 'SAP117781022', 'BM-20261121-7YLzi', 0.000, 'PCS', 5.55, 10.800, 90.750, 10.780, 10565.48, 10.56, 'PPP21204', '11233456R3WQ', 'BG 6118 ABB', NULL, '2026-11-21 11:36:51', '2026-11-21 11:36:51');

-- --------------------------------------------------------

--
-- Table structure for table `bon_permintaan`
--

CREATE TABLE `bon_permintaan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `pemohon` varchar(255) DEFAULT NULL,
  `kepala_seksi` varchar(255) DEFAULT NULL,
  `ppic` varchar(255) DEFAULT NULL,
  `manager` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `approve_pemohon` tinyint(1) NOT NULL DEFAULT 0,
  `approve_kasie_pemohon` tinyint(1) NOT NULL DEFAULT 0,
  `approve_kasie_ppic` tinyint(1) NOT NULL DEFAULT 0,
  `approve_manager` tinyint(1) NOT NULL DEFAULT 0,
  `signed_pemohon_at` timestamp NULL DEFAULT NULL,
  `signed_kasie_pemohon_at` timestamp NULL DEFAULT NULL,
  `signed_kasie_ppic_at` timestamp NULL DEFAULT NULL,
  `signed_manager_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bon_permintaan`
--

INSERT INTO `bon_permintaan` (`id`, `nomor`, `tanggal`, `pemohon`, `kepala_seksi`, `ppic`, `manager`, `user_id`, `created_at`, `updated_at`, `status`, `approve_pemohon`, `approve_kasie_pemohon`, `approve_kasie_ppic`, `approve_manager`, `signed_pemohon_at`, `signed_kasie_pemohon_at`, `signed_kasie_ppic_at`, `signed_manager_at`) VALUES
(14, 'SPT/GSG/20260308/BPMBG/009', '2026-03-08', 'Admin Gudang', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-03-08 10:32:08', '2026-03-08 10:32:08', 'pending', 0, 0, 0, 0, NULL, NULL, NULL, NULL),
(15, 'SPT/GSG/20260308/BPMBG/010', '2026-03-07', 'MAMAN', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-03-08 10:41:26', '2026-03-08 10:50:19', 'pending', 1, 1, 1, 0, NULL, NULL, NULL, NULL),
(16, 'SPT/GSG/20260308/BPMBG/011', '2026-03-08', 'MAMAN', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-03-08 10:59:55', '2026-03-08 11:00:19', 'pending', 1, 0, 0, 0, '2026-03-08 11:00:19', NULL, NULL, NULL),
(17, 'SPT/GSG/20260308/BPMBG/012', '2026-03-08', 'Admin Gudang', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-08 12:55:55', '2026-03-08 12:55:55', 'pending', 0, 0, 0, 0, NULL, NULL, NULL, NULL),
(18, 'SPT/GSG/20260308/BPMBG/013', '2026-03-08', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-08 13:05:57', '2026-03-08 15:11:15', 'processed', 1, 1, 1, 1, '2026-03-08 13:20:26', '2026-03-08 15:09:28', '2026-03-08 15:10:24', '2026-03-08 15:11:15'),
(19, 'SPT/GSG/20260308/BPMBG/014', '2026-03-08', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 10, '2026-03-08 13:14:04', '2026-03-08 13:14:04', 'pending', 0, 0, 0, 0, NULL, NULL, NULL, NULL),
(20, 'SPT/GSG/20260309/BPMBG/001', '2026-03-09', 'Admin Gudang', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-08 19:02:10', '2026-03-08 19:05:04', 'processed', 1, 1, 1, 1, '2026-03-08 19:03:08', '2026-03-08 19:03:48', '2026-03-08 19:04:18', '2026-03-08 19:05:04'),
(21, 'SPT/GSG/20260310/BPMBG/001', '2026-03-10', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-09 17:39:14', '2026-03-09 17:40:57', 'processed', 1, 1, 1, 1, '2026-03-09 17:39:46', '2026-03-09 17:40:23', '2026-03-09 17:40:39', '2026-03-09 17:40:57'),
(22, 'SPT/GSG/20260310/BPMBG/002', '2026-03-10', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-09 18:07:11', '2026-03-09 18:20:47', 'processed', 1, 1, 1, 1, '2026-03-09 18:07:57', '2026-03-09 18:08:24', '2026-03-09 18:08:43', '2026-03-09 18:20:47'),
(23, 'SPT/GSG/20260310/BPMBG/003', '2026-03-10', 'Hamo', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-03-09 18:21:36', '2026-03-09 18:21:36', 'completed', 1, 1, 1, 1, NULL, NULL, NULL, NULL),
(24, 'SPT/GSG/20260310/BPMBG/004', '2026-03-10', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-09 18:26:29', '2026-03-09 18:26:29', 'completed', 1, 1, 1, 1, NULL, NULL, NULL, NULL),
(25, 'SPT/GSG/20260312/BPMBG/001', '2026-03-12', 'MAMAN', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-12 14:43:15', '2026-03-12 14:43:15', 'pending', 0, 0, 0, 0, NULL, NULL, NULL, NULL),
(26, 'SPT/GSG/20260312/BPMBG/002', '2026-03-12', 'MAMAN', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-03-12 14:43:26', '2026-03-12 14:43:26', 'pending', 0, 0, 0, 0, NULL, NULL, NULL, NULL),
(27, 'SPT/GSG/20260312/BPMBG/003', '2026-03-12', 'MAMAN', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-03-12 14:44:34', '2026-03-12 14:54:28', 'completed', 1, 1, 1, 1, '2026-03-12 14:48:51', '2026-03-12 14:51:32', '2026-03-12 14:52:54', '2026-03-12 14:54:28'),
(28, 'SPT/GSG/20260518/BPMBG/001', '2026-05-18', 'Admin Gudang', 'Rasyid', 'Zilza', 'Fadhal', 1, '2026-05-18 13:52:44', '2026-05-18 13:57:28', 'processed', 1, 1, 1, 1, '2026-05-18 13:54:39', '2026-05-18 13:55:46', '2026-05-18 13:56:33', '2026-05-18 13:57:28'),
(29, 'SPT/GSG/20261119/BPMBG/001', '2026-11-19', 'Hamo', 'Rasyid', 'Zilza', 'Arwin', 1, '2026-11-19 01:02:09', '2026-11-19 03:30:45', 'processed', 1, 1, 1, 1, '2026-11-19 01:04:00', '2026-11-19 03:28:28', '2026-11-19 03:29:33', '2026-11-19 03:30:45'),
(30, 'SPT/GSG/20261120/BPMBG/001', '2026-11-20', 'Hamo', 'Rasyid', 'Zilza', 'Fadhal', 10, '2026-11-20 10:43:07', '2026-11-20 10:47:44', 'completed', 1, 1, 1, 1, '2026-11-20 10:45:19', '2026-11-20 10:45:49', '2026-11-20 10:47:17', '2026-11-20 10:47:44'),
(31, 'SPT/GSG/20261209/BPMBG/001', '2026-12-09', 'MAMAN', 'Rasyid', 'Zilza', 'Morphie', 1, '2026-12-09 04:46:42', '2026-12-09 04:55:39', 'processed', 1, 1, 1, 1, '2026-12-09 04:49:04', '2026-12-09 04:50:23', '2026-12-09 04:54:56', '2026-12-09 04:55:39'),
(32, 'SPT/GSG/20261211/BPMBG/001', '2026-12-11', 'Hamo', 'Rasyid', 'Zilza', 'Morphie', 10, '2026-12-10 17:30:22', '2026-12-10 17:36:00', 'completed', 1, 1, 1, 1, '2026-12-10 17:30:27', '2026-12-10 17:35:13', '2026-12-10 17:35:34', '2026-12-10 17:36:00'),
(45, 'SPT/GSG/20261220/BPMBG/001', '2026-12-20', 'Hamo', 'Rasyid', 'Zilza', 'Morphie', 10, '2026-12-20 10:09:02', '2026-12-20 10:16:12', 'completed', 1, 1, 1, 1, '2026-12-20 10:09:35', '2026-12-20 10:11:10', '2026-12-20 10:15:14', '2026-12-20 10:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `bon_permintaan_details`
--

CREATE TABLE `bon_permintaan_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bon_permintaan_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` int(11) DEFAULT NULL,
  `kode_barang_sap` varchar(255) DEFAULT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `volume` decimal(12,3) DEFAULT NULL,
  `production_order` varchar(255) DEFAULT NULL,
  `keperluan_produk` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bon_permintaan_details`
--

INSERT INTO `bon_permintaan_details` (`id`, `bon_permintaan_id`, `material_id`, `kode_barang_sap`, `nama_barang`, `satuan`, `volume`, `production_order`, `keperluan_produk`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, '112233', 'BESI 4X5', 'PCS', 0.000, 'WBP00112234', 'BESI SATUAN', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-04 17:57:39', '2026-03-04 17:57:39'),
(2, 2, NULL, '112233', 'BESI 4X6', 'M3', 0.000, 'WBP00112234', 'BESI SATUAN', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-04 18:04:56', '2026-03-04 18:04:56'),
(3, 3, NULL, '112233', 'BESI 4X6', 'PCS', 0.000, 'WBP00112234', 'BESI SATUAN', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-05 06:39:18', '2026-03-05 06:39:18'),
(4, 4, NULL, '112233', 'BESI 4X9', 'PCS', 0.000, 'WBP00112234', 'BESI SATUAN', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-05 06:44:10', '2026-03-05 06:44:10'),
(5, 5, NULL, '112233', 'BESI 4X6', 'KG', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 09:58:10', '2026-03-08 09:58:10'),
(6, 6, NULL, '112233', 'BESI 4X6', 'KG', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:10:12', '2026-03-08 10:10:12'),
(7, 7, NULL, '112233', 'BESI 4X6', 'M3', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:11:45', '2026-03-08 10:11:45'),
(8, 8, NULL, '112233', 'BESI 4X6', 'LITER', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:13:35', '2026-03-08 10:13:35'),
(9, 9, NULL, '112233', 'BESI 4X6', 'KG', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:14:56', '2026-03-08 10:14:56'),
(10, 11, NULL, '112233', 'BESI 4X61', 'LITER', 12.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:25:06', '2026-03-08 10:25:06'),
(11, 12, NULL, '112233', 'BESI 4X612', 'M3', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:26:49', '2026-03-08 10:26:49'),
(12, 13, NULL, '112233', 'BESI 4X6121', 'M3', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:28:22', '2026-03-08 10:28:22'),
(13, 14, NULL, '112233', 'BESI 4X61212', 'LITER', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:32:08', '2026-03-08 10:32:08'),
(14, 15, NULL, '112233', 'BESI 4X1', 'KG', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:41:26', '2026-03-08 10:41:26'),
(15, 16, NULL, '112233', 'BESTAT', 'KG', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 10:59:55', '2026-03-08 10:59:55'),
(16, 17, NULL, '112233', 'PC Strand', 'PCS', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 12:55:55', '2026-03-08 12:55:55'),
(17, 18, NULL, '112233', 'PC BAR', 'TON', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 13:05:58', '2026-03-08 13:05:58'),
(18, 19, NULL, '112233', '1bar', 'LITER', 7.000, '121212', 'BETON', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 13:14:04', '2026-03-08 13:14:04'),
(19, 20, NULL, '112233', 'SAPU LIDI', 'PCS', 1.000, '121212', 'SIDU', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-08 19:02:10', '2026-03-08 19:02:10'),
(20, 21, NULL, '112233', 'BESI GILA', 'TON', 1.000, '121212', 'SIDU', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-09 17:39:14', '2026-03-09 17:39:14'),
(21, 22, NULL, '112233', 'SAPU EMAK', 'PCS', 1.000, '121212', 'SIDU', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-09 18:07:11', '2026-03-09 18:07:11'),
(22, 23, NULL, '112233', 'xxx', 'M3', 1.000, '121212', 'SIDU', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-09 18:21:36', '2026-03-09 18:21:36'),
(23, 24, NULL, '112233', '121212', 'KG', 1.000, '121212', 'SIDU', 'PERMINTAAN BARANG UNTUK KEBERSIHAN', '2026-03-09 18:26:29', '2026-03-09 18:26:29'),
(24, 25, NULL, 'WBP1231231', 'CANGKIR', 'PCS', 15.000, 'WBP089630786868', 'CANGKIR GELAS', 'UNTUK MINUM', '2026-03-12 14:43:15', '2026-03-12 14:43:15'),
(25, 26, NULL, 'WBP1231231', 'CANGKIR', 'PCS', 15.000, 'WBP089630786868', 'CANGKIR GELAS', 'UNTUK MINUM', '2026-03-12 14:43:26', '2026-03-12 14:43:26'),
(26, 27, NULL, 'XX', 'XXX', 'TON', 12.000, 'CXXX', 'XXX', 'XXX', '2026-03-12 14:44:34', '2026-03-12 14:44:34'),
(27, 28, NULL, 'WBP1231231', 'BESI 4X612', 'PCS', NULL, 'WBP089630786868', 'KOPI ABC', NULL, '2026-05-18 13:52:44', '2026-05-18 13:52:44'),
(28, 29, NULL, 'WBP1231231', 'BESI 4X612', 'PCS', NULL, 'WBP089630786868', 'Adidas Adizero', 'Permintaan Sepatu Roda', '2026-11-19 01:02:09', '2026-11-19 01:02:09'),
(29, 30, NULL, 'WBP1231231TEST', 'KSK', 'PCS', NULL, 'WBP089630786868', 'TUKU', 'Pembuatan Kopi yang nikmat', '2026-11-20 10:43:07', '2026-11-20 10:43:07'),
(30, 31, NULL, 'WBP1231231TEST', 'Adizero Speed', 'PCS', NULL, 'WBP089630786874', 'ADidas', 'Sepatu tercepat mau dipakai', '2026-12-09 04:46:42', '2026-12-09 04:46:42'),
(31, 32, NULL, 'WBP1231231TEST', 'Adizero SpeedTest', 'PCS', 15.000, 'WBP089630786874', 'ADidas', 'Sepatu tercepat mau dipakai', '2026-12-10 17:30:22', '2026-12-10 17:30:22'),
(42, 45, 6, '1671100710000006', 'KSK', 'PCS', 150.000, '16711', 'KOPI', 'PEMAKAIAN BIJI KOPI', '2026-12-20 10:09:02', '2026-12-20 10:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@gudang.com|127.0.0.1', 'i:1;', 1796924243),
('laravel-cache-admin@gudang.com|127.0.0.1:timer', 'i:1796924243;', 1796924243),
('laravel-cache-kasieppic@gudang.com|127.0.0.1', 'i:1;', 1797761741),
('laravel-cache-kasieppic@gudang.com|127.0.0.1:timer', 'i:1797761741;', 1797761741);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_material` varchar(255) NOT NULL,
  `nama_material` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `minimum_stock` decimal(15,3) NOT NULL DEFAULT 0.000,
  `minimum_stock_notified` tinyint(1) NOT NULL DEFAULT 0,
  `stok` decimal(15,3) NOT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `no_material`, `nama_material`, `kategori`, `lokasi`, `minimum_stock`, `minimum_stock_notified`, `stok`, `satuan`, `created_at`, `updated_at`) VALUES
(4, '0918231', 'BESI', 'SENTO', 'GUDANG 1', 150.000, 0, 170.000, 'KG', '2026-02-12 12:32:16', '2026-11-20 15:19:12'),
(5, '111', 'CAT', 'CAIRAN', 'GUDANG KANTOR', 5.000, 0, 4.000, 'LITER', '2026-02-13 02:11:50', '2026-05-17 10:33:27'),
(6, '091823122', 'KSK', 'KOPI', 'TUKU', 99.000, 1, 50.000, 'PCS', '2026-05-17 10:27:33', '2026-12-20 10:26:38'),
(7, '0078129', 'Adidas Adizero', 'Sepatu Running', 'Gudang F', 550.000, 0, 559.000, 'PCS', '2026-11-18 23:59:57', '2026-12-13 09:12:47'),
(8, '269', 'PASIR', 'Material alam', 'Stock pile 1', 5000.000, 0, 551.000, 'M3', '2026-11-20 15:46:51', '2026-11-21 11:35:42'),
(9, '0830', 'Nike', 'Sepatu bola', 'Gudang A', 110.000, 0, 15.000, NULL, '2026-11-20 19:26:08', '2026-11-20 19:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_11_141725_create_materials_table', 1),
(5, '2026_02_11_141725_create_suppliers_table', 1),
(6, '2026_02_11_141733_create_barang_masuks_table', 1),
(7, '2026_02_11_141735_create_barang_masuk_details_table', 1),
(8, '2026_02_11_141736_create_barang_keluars_table', 1),
(9, '2026_02_11_141738_create_barang_keluar_details_table', 1),
(10, '2026_02_11_141739_create_stock_opnames_table', 1),
(11, '2026_02_11_141740_add_role_to_users_table', 1),
(12, '2026_02_11_141740_create_stock_logs_table', 1),
(13, '2026_02_17_055244_modify_good_issue_nullable_on_barang_keluar_details', 2),
(14, '2026_02_17_160113_add_barang_masuk_detail_id_to_barang_keluar_details', 3),
(16, '2026_02_20_060023_change_qty_type_barang_masuk_details', 4),
(17, '2026_02_20_201229_add_fields_to_barang_keluar_details', 5),
(18, '2026_03_04_160210_create_bon_permintaan_table', 6),
(19, '2026_03_07_050208_add_status_to_bon_permintaans', 7),
(20, '2026_03_07_055253_add_approval_columns_to_bon_permintaans_table', 8),
(21, '2026_03_07_055410_add_approval_columns_to_barang_keluars_table', 8),
(22, '2026_03_07_055546_add_signature_to_users_table', 8),
(23, '2026_03_07_131252_create_permission_tables', 9),
(24, '2026_03_07_205046_add_jabatan_to_users', 10),
(25, '2026_03_10_011804_add_admin_gudang_to_barang_keluars', 11),
(26, '2026_11_21_022203_add_satuan_to_materials_table', 12),
(27, '2026_12_09_001525_add_minumum_stock_notified_to_materials_table', 13),
(28, '2026_12_17_000001_improve_stock_logs_for_kartu_stok', 14),
(29, '2026_12_17_000002_improve_stock_opnames_table', 15),
(30, '2026_12_20_000001_sinkron_status_barang_keluar', 16),
(31, '2026_12_20_000002_sinkron_status_bon_permintaan', 17);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-03-07 06:17:33', '2026-03-07 06:17:33'),
(2, 'pemohon', 'web', '2026-03-07 06:17:33', '2026-03-07 06:17:33'),
(3, 'kasie_pemohon', 'web', '2026-03-07 06:17:33', '2026-03-07 06:17:33'),
(4, 'kasie_ppic', 'web', '2026-03-07 06:17:33', '2026-03-07 06:17:33'),
(5, 'manager', 'web', '2026-03-07 06:17:43', '2026-03-07 06:17:43');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2NaoVQqPvoWxz9PKoPZKFUyCgcedawkmF0FhbYEV', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRGVubVlhcDlwYW84RzVPSXVyWU11b0xUQWk1Z1g5NWpYUlE0bHA5ZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi93YnAvdXNlcnMiO3M6NToicm91dGUiO3M6MTc6ImFkbWluLnVzZXJzLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1797768009),
('5atobTGWEtXmKc3pmFZwb6IrAbCd3saHyvXRt2dW', 1, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkhETUw1NXJab3U0azViNzBUYWJUS2x3VVJpMEhsbFBlZ25xZ3JiZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3QvYWRtaW4vd2JwL2Jvbi1wZXJtaW50YWFuIjtzOjU6InJvdXRlIjtzOjI2OiJhZG1pbi5ib24tcGVybWludGFhbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797767031),
('F51mu3IWzbHzp3P9quQJkmo4cQKyvmTSqyiJJrF0', 1, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicld2eTVjTEN3OHhHV0V4cTV2VDdOOFlLYmJJeFBOQlpUdnRRdWh5OSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797767021),
('Il7dE6WB5EN5xZXVMBM4uJ7RAZylVehgz6v7Hlzo', 1, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGdvTXY1Tm12Y0I0MTNzRnpMZkROYm1OQVVKOW5JZktwV3dBR1dvSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797763986),
('M4aPQepxY0tVkgAC6BPvmI4qM5rp70XRyPLu3cbO', 2, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTTNpdWRMZzFKUlNHaDJQN2VPc2VBRVJhbGQ2Y3RNR2NlcGs0MHVVcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHA6Ly9sb2NhbGhvc3Qvc3RhZmYvYWRtaW4tZ3VkYW5nL2Jvbi1wZXJtaW50YWFuIjtzOjU6InJvdXRlIjtzOjI2OiJzdGFmZi5ib24tcGVybWludGFhbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797764064);

-- --------------------------------------------------------

--
-- Table structure for table `stock_logs`
--

CREATE TABLE `stock_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `tipe` enum('MASUK','KELUAR','OPNAME') NOT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_keluar_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_masuk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stock_opname_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stok_sebelum` decimal(15,3) NOT NULL,
  `qty` decimal(15,3) NOT NULL,
  `stok_sesudah` decimal(15,3) NOT NULL,
  `no_batch` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_logs`
--

INSERT INTO `stock_logs` (`id`, `material_id`, `tipe`, `reference_id`, `barang_keluar_id`, `barang_masuk_id`, `stock_opname_id`, `stok_sebelum`, `qty`, `stok_sesudah`, `no_batch`, `keterangan`, `user_id`, `created_at`, `updated_at`) VALUES
(74, 5, 'MASUK', NULL, NULL, NULL, NULL, 1081617728.000, 1331.000, 1081619059.000, NULL, NULL, 1, '2026-03-01 17:50:55', '2026-03-01 17:50:55'),
(75, 5, 'MASUK', NULL, NULL, NULL, NULL, 1081619059.000, 1331.000, 1081620390.000, NULL, NULL, 1, '2026-03-01 17:53:43', '2026-03-01 17:53:43'),
(76, 5, 'MASUK', NULL, NULL, NULL, NULL, 1081620390.000, 1000.000, 1081621390.000, NULL, NULL, 1, '2026-03-03 15:51:00', '2026-03-03 15:51:00'),
(77, 4, 'MASUK', NULL, NULL, NULL, NULL, 97220586.000, 2.000, 97220588.000, NULL, NULL, 1, '2026-03-03 15:51:00', '2026-03-03 15:51:00'),
(78, 5, 'KELUAR', NULL, 52, NULL, NULL, 1081621390.000, 100000000.000, 981621390.000, '11233456REWQXX', NULL, 1, '2026-03-03 17:44:15', '2026-03-03 17:44:15'),
(79, 4, 'MASUK', NULL, NULL, NULL, NULL, 97220588.000, 1728.000, 97222316.000, NULL, NULL, 1, '2026-03-03 18:04:55', '2026-03-03 18:04:55'),
(80, 5, 'KELUAR', NULL, 54, NULL, NULL, 981621320.000, 100000000.000, 881621320.000, '11233456REWQXX', NULL, 1, '2026-03-06 16:54:14', '2026-03-06 16:54:14'),
(81, 4, 'KELUAR', NULL, 64, NULL, NULL, 97222326.000, 100.000, 97222226.000, '11233456REWQXX', NULL, 1, '2026-03-06 22:24:45', '2026-03-06 22:24:45'),
(82, 5, 'KELUAR', NULL, 65, NULL, NULL, 881621320.000, 100.000, 881621220.000, '11233456REWQXX', NULL, 1, '2026-03-06 22:26:29', '2026-03-06 22:26:29'),
(83, 5, 'KELUAR', NULL, 66, NULL, NULL, 881621220.000, 10.000, 881621210.000, NULL, NULL, 1, '2026-03-09 06:38:06', '2026-03-09 06:38:06'),
(84, 5, 'KELUAR', NULL, 67, NULL, NULL, 881621210.000, 12.000, 881621198.000, 'BATCH123123123', NULL, 1, '2026-03-09 09:20:18', '2026-03-09 09:20:18'),
(85, 4, 'KELUAR', NULL, 68, NULL, NULL, 97222226.000, 12.000, 97222214.000, 'BATCH123123123', NULL, 1, '2026-03-09 14:31:23', '2026-03-09 14:31:23'),
(86, 4, 'KELUAR', NULL, 69, NULL, NULL, 97222214.000, 12.000, 97222202.000, '11233456REWQXX', NULL, 1, '2026-03-09 17:41:50', '2026-03-09 17:41:50'),
(87, 4, 'KELUAR', NULL, 70, NULL, NULL, 97222202.000, 1212.000, 97220990.000, NULL, NULL, 1, '2026-03-09 18:11:29', '2026-03-09 18:11:29'),
(88, 4, 'KELUAR', NULL, 71, NULL, NULL, 97220990.000, 1212.000, 97219778.000, NULL, NULL, 1, '2026-03-09 18:23:11', '2026-03-09 18:23:11'),
(89, 5, 'KELUAR', NULL, 72, NULL, NULL, 881621198.000, 1213.000, 881619985.000, NULL, NULL, 1, '2026-03-09 18:27:38', '2026-03-09 18:27:38'),
(90, 5, 'KELUAR', NULL, 73, NULL, NULL, 881619985.000, 11.000, 881619974.000, NULL, NULL, 1, '2026-03-12 15:10:57', '2026-03-12 15:10:57'),
(91, 5, 'MASUK', NULL, NULL, 76, NULL, 881619974.000, 0.000, 881619974.000, '11233456REWQXX', NULL, 1, '2026-03-24 12:37:24', '2026-03-24 12:37:24'),
(92, 4, 'MASUK', NULL, NULL, 80, NULL, 97219778.000, 2904.000, 97222682.000, '11233456REWQXX', NULL, 1, '2026-03-24 13:48:46', '2026-03-24 13:48:46'),
(93, 4, 'MASUK', NULL, NULL, 81, NULL, 97222682.000, 1728.000, 97224410.000, NULL, NULL, 1, '2026-04-24 04:25:50', '2026-04-24 04:25:50'),
(94, 6, 'MASUK', NULL, NULL, 84, NULL, 15.000, 0.000, 15.000, '11233456R3WQ', NULL, 1, '2026-05-18 09:49:42', '2026-05-18 09:49:42'),
(95, 6, 'MASUK', NULL, NULL, 85, NULL, 15.000, 0.000, 15.000, '112334563WQ', NULL, 1, '2026-05-18 09:51:12', '2026-05-18 09:51:12'),
(96, 6, 'MASUK', NULL, NULL, 86, NULL, 15.000, 0.000, 15.000, '112334563Q', NULL, 1, '2026-05-18 09:52:20', '2026-05-18 09:52:20'),
(97, 6, 'MASUK', NULL, NULL, 87, NULL, 15.000, 103293.000, 103308.000, '112334563Q', NULL, 1, '2026-05-18 10:00:32', '2026-05-18 10:00:32'),
(98, 4, 'MASUK', NULL, NULL, 88, NULL, 151.000, 5.000, 156.000, '112334563QE', NULL, 1, '2026-05-18 10:12:26', '2026-05-18 10:12:26'),
(99, 4, 'KELUAR', NULL, 74, NULL, NULL, 156.000, 6.000, 150.000, '11233456REWQXX', NULL, 1, '2026-05-19 04:53:52', '2026-05-19 04:53:52'),
(100, 4, 'MASUK', NULL, NULL, 89, NULL, 150.000, 10.000, 160.000, '112334563QE', NULL, 1, '2026-11-07 11:53:35', '2026-11-07 11:53:35'),
(101, 7, 'MASUK', NULL, NULL, 90, NULL, 553.000, 3.000, 556.000, '112334563QE', NULL, 1, '2026-11-19 00:56:07', '2026-11-19 00:56:07'),
(102, 7, 'KELUAR', NULL, 75, NULL, NULL, 556.000, 6.000, 550.000, '11233456REWQXX', NULL, 1, '2026-11-19 03:42:21', '2026-11-19 03:42:21'),
(103, 7, 'KELUAR', NULL, NULL, NULL, NULL, 555.000, 5.000, 550.000, NULL, NULL, 1, '2026-11-20 13:25:51', '2026-11-20 13:25:51'),
(104, 7, 'KELUAR', NULL, NULL, NULL, NULL, 555.000, 5.000, 550.000, NULL, NULL, 1, '2026-11-20 13:41:26', '2026-11-20 13:41:26'),
(105, 7, 'KELUAR', NULL, 81, NULL, NULL, 555.000, 5.000, 550.000, '11233456REWQXX', NULL, 1, '2026-11-20 13:46:24', '2026-11-20 13:46:24'),
(106, 7, 'MASUK', NULL, NULL, 91, NULL, 550.000, 9.000, 559.000, 'testing', NULL, 6, '2026-11-20 15:19:12', '2026-11-20 15:19:12'),
(107, 4, 'MASUK', NULL, NULL, 91, NULL, 160.000, 10.000, 170.000, 'testing', NULL, 6, '2026-11-20 15:19:12', '2026-11-20 15:19:12'),
(108, 8, 'MASUK', NULL, NULL, 92, NULL, 0.000, 0.000, 0.000, '101', NULL, 11, '2026-11-20 15:52:18', '2026-11-20 15:52:18'),
(109, 9, 'MASUK', NULL, NULL, 93, NULL, 0.000, 15.000, 15.000, '112334563QE', NULL, 1, '2026-11-20 19:37:14', '2026-11-20 19:37:14'),
(110, 8, 'MASUK', NULL, NULL, 94, NULL, 1.000, 550.000, 551.000, '112334563QE', NULL, 1, '2026-11-21 08:20:52', '2026-11-21 08:20:52'),
(111, 8, 'MASUK', NULL, NULL, 95, NULL, 551.000, 0.000, 551.000, '11233456REWQ', NULL, 1, '2026-11-21 10:31:50', '2026-11-21 10:31:50'),
(112, 8, 'MASUK', NULL, NULL, 96, NULL, 551.000, 0.000, 551.000, 'TESTING123', NULL, 1, '2026-11-21 11:31:07', '2026-11-21 11:31:07'),
(113, 8, 'MASUK', NULL, NULL, 97, NULL, 551.000, 0.000, 551.000, NULL, NULL, 1, '2026-11-21 11:35:42', '2026-11-21 11:35:42'),
(114, 7, 'MASUK', NULL, NULL, 98, NULL, 559.000, 0.000, 559.000, '11233456R3WQ', NULL, 1, '2026-11-21 11:36:51', '2026-11-21 11:36:51'),
(115, 7, 'KELUAR', NULL, 82, NULL, NULL, 559.000, 9.000, 550.000, 'TESTING123', NULL, 1, '2026-12-09 04:58:47', '2026-12-09 04:58:47'),
(116, 7, 'KELUAR', NULL, 83, NULL, NULL, 559.000, 9.000, 550.000, '11233456REWQ', NULL, 11, '2026-12-10 17:40:29', '2026-12-10 17:40:29'),
(121, 6, 'KELUAR', NULL, 87, NULL, NULL, 100.000, 50.000, 50.000, '11233456R3WQ', 'GI Not Reservation', 11, '2026-12-20 10:26:31', '2026-12-20 10:26:31');

-- --------------------------------------------------------

--
-- Table structure for table `stock_opnames`
--

CREATE TABLE `stock_opnames` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `qty_sistem` decimal(15,3) NOT NULL DEFAULT 0.000,
  `qty_fisik` decimal(15,3) NOT NULL DEFAULT 0.000,
  `selisih` decimal(15,3) NOT NULL DEFAULT 0.000,
  `lokasi` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `catatan_approval` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_opnames`
--

INSERT INTO `stock_opnames` (`id`, `nomor`, `material_id`, `qty_sistem`, `qty_fisik`, `selisih`, `lokasi`, `keterangan`, `status`, `approved_by`, `approved_at`, `catatan_approval`, `user_id`, `created_at`, `updated_at`) VALUES
(9, 'SO/20261220/001', 6, 50.000, 30.000, -20.000, 'TUKU', NULL, 'PENDING', NULL, NULL, NULL, 1, '2026-12-20 11:03:59', '2026-12-20 11:03:59');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `alamat`, `telp`, `created_at`, `updated_at`) VALUES
(5, 'SEMEN PADANG', 'JAKARTA', '089630786852', '2026-02-13 01:43:58', '2026-02-13 20:39:31'),
(6, 'TIGA SEMEN', 'PALEMBANG', '089630786858', '2026-02-13 01:48:18', '2026-02-13 20:39:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('ADMIN','STAFF','SUPERVISOR','SUPERVISORPPIC','MANAGER') DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `signature`, `jabatan`) VALUES
(1, 'wbp', 'wbp@dump.com', NULL, '$2y$12$x4qwtgHrAZ2SVGtXFNCfAuIibbZvFBmLEw1h7iG8N9EJrGb/GaSty', 'lVCrZOT9ojBAKTdDlMGe6zzP8vSrFtY9UbAWRSaXrLZdEvEX90jvaQqshHhV', NULL, '2026-03-08 09:32:16', 'ADMIN', NULL, 'ADMIN'),
(2, 'Admin Gudang', 'admin@gudang.com', NULL, '$2y$12$pg0ixzrTzeVCLqthzp5X.O7HMWrNsCCJKRSV7sB.ZmNlM.TMaxF6q', NULL, '2026-03-07 06:55:43', '2026-03-08 12:59:24', 'STAFF', NULL, 'Admin'),
(3, 'MAMAN', 'pemohon@gudang.com', NULL, '$2y$12$RhOjcYhjPsQDbWpbRM7cGePaXjRdjEe/NsA.6TAlU3yiSg3wNQAcy', NULL, '2026-03-07 06:56:36', '2026-03-07 09:24:09', 'STAFF', NULL, NULL),
(4, 'Rasyid', 'kasiepemohon@gudang.com', NULL, '$2y$12$bfjYf1Oxb4Bof7NvrVg/lu/ZUaeVK7Em1B/k2yJ71CUKoejS/qJOS', NULL, '2026-03-07 06:57:54', '2026-11-19 03:28:15', 'SUPERVISOR', NULL, NULL),
(5, 'Zilza', 'ppic@gudang.com', NULL, '$2y$12$YhLR4orR4s/zJW5IGO357.6JH6EUQlfZFViogjQfwi0isYj1p.zES', NULL, '2026-03-07 06:59:08', '2026-11-19 03:29:24', 'SUPERVISORPPIC', NULL, NULL),
(6, 'Fadhal', 'manager@gudang.com', NULL, '$2y$12$AEmkNfwPMTOOACoWHmt0GuhgKiGaKk1FNGe9sJbiVcOKU7DF9yw6K', NULL, '2026-03-07 06:59:37', '2026-11-19 03:30:37', 'MANAGER', NULL, NULL),
(8, 'IMAN', 'iman@gudang.com', NULL, '$2y$12$q6iiXPuvuXObF8zsGojHp.rH5CWygGleJfzaogvbD1e9tHLNaWXlO', NULL, '2026-03-08 01:08:22', '2026-03-08 01:08:22', 'ADMIN', NULL, 'ADMIN GUDANG'),
(9, 'Arwin', 'arwin@dump.com', NULL, '$2y$12$PrWTaCTYnbB5VVELIw80rufxZBJ1LlhG62zEvm8kK5r4ir781Jq5q', NULL, '2026-03-08 01:10:11', '2026-03-08 01:10:11', 'MANAGER', NULL, 'Manager Plant'),
(10, 'Hamo', 'hamo@gudang.com', NULL, '$2y$12$qOhStLwLJbR//KZ5CwXHM.4mypv9/XOjIywazfDvg8AyBB16YqbR6', NULL, '2026-03-08 13:05:26', '2026-03-08 13:05:26', 'STAFF', NULL, 'Staff PPIC'),
(11, 'Morphie', 'morphie.morp@gmail.com', NULL, '$2y$12$UQ66qexEuzDNuLbz8sz..u24LDzYsTfsYPJFmroMkq4kL4Sbi/dmO', NULL, '2026-11-20 15:25:43', '2026-11-20 15:25:43', 'MANAGER', NULL, 'Manager Bukit');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_keluar_no_bon_unique` (`no_bon`),
  ADD KEY `barang_keluar_approved_by_foreign` (`approved_by`),
  ADD KEY `barang_keluar_user_id_foreign` (`user_id`);

--
-- Indexes for table `barang_keluar_details`
--
ALTER TABLE `barang_keluar_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_keluar_details_barang_keluar_id_foreign` (`barang_keluar_id`),
  ADD KEY `barang_keluar_details_material_id_foreign` (`material_id`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_masuk_supplier_id_foreign` (`supplier_id`),
  ADD KEY `barang_masuk_user_id_foreign` (`user_id`);

--
-- Indexes for table `barang_masuk_details`
--
ALTER TABLE `barang_masuk_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_masuk_details_barang_masuk_id_foreign` (`barang_masuk_id`),
  ADD KEY `barang_masuk_details_material_id_foreign` (`material_id`);

--
-- Indexes for table `bon_permintaan`
--
ALTER TABLE `bon_permintaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bon_permintaan_nomor_unique` (`nomor`);

--
-- Indexes for table `bon_permintaan_details`
--
ALTER TABLE `bon_permintaan_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_no_material_unique` (`no_material`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_logs_user_id_foreign` (`user_id`),
  ADD KEY `stock_logs_barang_masuk_id_index` (`barang_masuk_id`),
  ADD KEY `stock_logs_barang_keluar_id_index` (`barang_keluar_id`),
  ADD KEY `stock_logs_stock_opname_id_index` (`stock_opname_id`),
  ADD KEY `stock_logs_material_id_created_at_index` (`material_id`,`created_at`);

--
-- Indexes for table `stock_opnames`
--
ALTER TABLE `stock_opnames`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_opnames_approved_by_foreign` (`approved_by`),
  ADD KEY `stock_opnames_user_id_foreign` (`user_id`),
  ADD KEY `stock_opnames_material_id_status_index` (`material_id`,`status`),
  ADD KEY `stock_opnames_nomor_index` (`nomor`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `barang_keluar_details`
--
ALTER TABLE `barang_keluar_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `barang_masuk_details`
--
ALTER TABLE `barang_masuk_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `bon_permintaan`
--
ALTER TABLE `bon_permintaan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `bon_permintaan_details`
--
ALTER TABLE `bon_permintaan_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stock_logs`
--
ALTER TABLE `stock_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `stock_opnames`
--
ALTER TABLE `stock_opnames`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `barang_keluar_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang_keluar_details`
--
ALTER TABLE `barang_keluar_details`
  ADD CONSTRAINT `barang_keluar_details_barang_keluar_id_foreign` FOREIGN KEY (`barang_keluar_id`) REFERENCES `barang_keluar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_keluar_details_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_masuk_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang_masuk_details`
--
ALTER TABLE `barang_masuk_details`
  ADD CONSTRAINT `barang_masuk_details_barang_masuk_id_foreign` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_masuk_details_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD CONSTRAINT `stock_logs_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_opnames`
--
ALTER TABLE `stock_opnames`
  ADD CONSTRAINT `stock_opnames_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_opnames_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_opnames_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
