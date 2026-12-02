-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int(10) unsigned NOT NULL DEFAULT '0',
  `harga` int(10) unsigned NOT NULL DEFAULT '0',
  `kondisi` enum('Baik','Perlu Cek','Rusak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produk_kategori` (`kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table produk: ~4 rows (approximately)
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` (`id`, `nama`, `kategori`, `jumlah`, `harga`, `kondisi`, `created_at`, `updated_at`) VALUES
	(1, 'Bakpao Ayam Spesial', 'Bakpao Gurih', 12, 8000, 'Baik', '2026-10-28 20:38:09', '2026-10-28 20:38:09'),
	(2, 'Bakpao Cokelat Lumer', 'Bakpao Manis', 1000, 6000, 'Baik', '2026-10-28 20:38:09', '2026-11-18 10:26:41'),
	(3, 'Bakpao Kacang Hijau', 'Bakpao Manis', 18, 6000, 'Baik', '2026-10-28 20:38:09', '2026-10-28 20:38:09'),
	(4, 'Bakpao Kacang Tanah', 'Bakpao Manis', 7, 6000, 'Perlu Cek', '2026-10-28 20:38:09', '2026-11-18 10:26:43');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;

-- Dumping structure for table users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas','viewer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'viewer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table users: ~6 rows (approximately)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `nama`, `email`, `password_hash`, `role`, `created_at`) VALUES
	(1, 'Novi Santika Pratiwi', 'novi@bakpaosukasuka.com', '$2y$10$e8w.xZ.0/7j.8z7H.z7H.e9x9Z.0/7j.8z7H.z7H.', 'admin', '2026-10-28 19:48:09'),
	(2, 'Kasir Kampung 4', 'kasir.kp4@bakpaosukasuka.com', '$2y$10$e8w.xZ.0/7j.8z7H.z7H.e9x9Z.0/7j.8z7H.z7H.', 'petugas', '2026-10-28 19:48:09'),
	(3, 'Admin SIPENSTOK', 'admin@umkm.com', '$2y$12$Fp2ykPDXLWHwf9tS.KVDoeNPamvd/uD09JvOYGkPlx/8EZXnikZS6', 'admin', '2026-11-16 21:23:50'),
	(4, 'Petugas Lapangan', 'petugas@umkm.com', '$2y$12$dx3IwS3XdT.VNY.1VQpL3..mpbt2Ym9shcl/QzMRaXvfGKua3ghU6', 'petugas', '2026-11-16 21:45:48'),
	(5, 'Nopi', 'snovi687@gmail.com', '$2y$12$PwtQ6CfNxSRTCZvXC/y2Kuid2BHCY2Rk0bjtLsB17ed3sy0ZsuQOO', 'admin', '2026-11-18 09:34:31'),
	(6, 'Viewer User', 'viewer@umkm.com', '$2y$12$xzOAmOG616Rk.lIYdCzDSOpL/NqsoeciqaBx4EipxV5Mu63JSHRLq', 'viewer', '2026-11-20 15:33:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

-- Dumping structure for table pesanan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint(20) unsigned NOT NULL,
  `nama_pembeli` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_satuan` int(10) unsigned DEFAULT NULL,
  `tanggal_ambil` date NOT NULL,
  `cabang` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kampung 4',
  `metode_bayar` enum('QRIS','Transfer','Tunai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `bukti_bayar` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Baru','Dikonfirmasi','Selesai','Dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pesanan_status` (`status`),
  KEY `fk_pesanan_produk` (`produk_id`),
  KEY `idx_pesanan_cabang_tanggal` (`cabang`,`tanggal_ambil`),
  CONSTRAINT `fk_pesanan_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pesanan: ~4 rows (approximately)
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` (`id`, `produk_id`, `nama_pembeli`, `telepon`, `jumlah`, `harga_satuan`, `tanggal_ambil`, `cabang`, `metode_bayar`, `bukti_bayar`, `status`, `created_at`) VALUES
	(1, 4, 'novi', '081234567890', 1, NULL, '2026-11-16', 'Kampung 4', 'QRIS', 'a9dd6180502458ff622182d7.png', 'Baru', '2026-11-16 20:51:33'),
	(2, 1, 'manda', '081253557345', 2, NULL, '2026-11-18', 'Kampung 4', 'Tunai', NULL, 'Baru', '2026-11-18 09:49:12'),
	(3, 3, 'alisya', '081234567890', 4, NULL, '2026-11-18', 'Kampung 4', 'QRIS', 'd412cab16e3b5bed12e84081.png', 'Baru', '2026-11-18 09:50:22'),
	(4, 3, 'syafira', '08123452345', 10, NULL, '2026-11-26', 'Kampung 4', 'QRIS', '2dd37125d5d2cdddf2c41bec.png', 'Baru', '2026-11-18 10:26:00');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;

-- Dumping structure for table transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `produk_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL DEFAULT '1',
  `tanggal_transaksi` date NOT NULL,
  `status` enum('Diajukan','Diproses','Selesai','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Diajukan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_transaksi_user` (`user_id`),
  KEY `fk_transaksi_produk` (`produk_id`),
  CONSTRAINT `fk_transaksi_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`),
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table transaksi: ~2 rows (approximately)
/*!40000 ALTER TABLE `transaksi` DISABLE KEYS */;
INSERT INTO `transaksi` (`id`, `user_id`, `produk_id`, `jumlah`, `tanggal_transaksi`, `status`, `created_at`) VALUES
	(1, 1, 1, 2, '2026-10-28', 'Selesai', '2026-10-28 20:38:09'),
	(2, 2, 2, 5, '2026-10-28', 'Diproses', '2026-10-28 20:38:09');
/*!40000 ALTER TABLE `transaksi` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;

