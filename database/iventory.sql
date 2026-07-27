-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table iventory.bahan_baku: ~0 rows (approximately)

-- Dumping data for table iventory.barang: ~20 rows (approximately)
INSERT INTO `barang` (`id`, `nama`, `kategori`, `gambar`, `deskripsi`, `harga_jual`, `harga_beli`, `stok`, `created_at`, `updated_at`) VALUES
	(2, 'Es Teh Manis', 'Minuman Dingin', 'barang/7iJK0kO5slNZTvOpT8fZdNjJDTP748I2xOhF360f.jpg', 'Teh manis dingin dengan es batu segar.', 8000.00, 2000.00, 50, '2026-07-17 06:10:31', '2026-07-17 16:45:13'),
	(3, 'Es Jeruk', 'Minuman Dingin', 'barang/Ygw5Q3zvtd8bZNv40mJ62QeqCxqkWBm7ALS4w9Wn.jpg', 'Minuman jeruk segar dengan rasa manis dan asam yang menyegarkan.', 10000.00, 4000.00, 76, '2026-07-17 16:44:37', '2026-07-18 18:11:47'),
	(4, 'Es Lemon Tea', 'Minuman Dingin', 'barang/qbvsM8EnDOOnjzIzVRJB9WhidjQFyrus3DefRGnL.jpg', 'Perpaduan teh hitam dan perasan lemon segar dengan es batu.', 12000.00, 5000.00, 70, '2026-07-17 16:54:19', '2026-07-17 16:54:19'),
	(5, 'Es Coklat', 'Minuman Dingin', 'barang/jOtfaaarEsIWbt4AlUUzF1GIxV1oSwdgo5KJdrT4.jpg', 'Minuman coklat dingin dengan rasa manis dan creamy.', 15000.00, 6000.00, 60, '2026-07-17 16:56:24', '2026-07-17 16:56:24'),
	(6, 'Es Matcha Latte', 'Minuman Dingin', 'barang/TBxtXf0tX2IpKmliYE2FJkx9WhFjVTVSPoDTwuNM.jpg', 'Minuman matcha premium dengan susu dan es batu.', 18000.00, 8000.00, 45, '2026-07-17 16:58:09', '2026-07-17 16:58:09'),
	(7, 'Teh Hangat', 'Minuman Hangat', 'barang/oK4uRxEv3uSj17KxPIKFHVz9TA21nepZT0KKSPRk.jpg', 'Teh hangat dengan aroma khas yang menenangkan.', 7000.00, 2000.00, 85, '2026-07-17 17:00:12', '2026-07-17 18:03:11'),
	(8, 'Susu Hangat', 'Minuman Hangat', 'barang/6nuKiujKLhEi0AwO9KNdrQNEvYY9a2XgIqAUhbzJ.jpg', 'Susu hangat yang lembut dan menyehatkan.', 10000.00, 4000.00, 70, '2026-07-17 17:01:52', '2026-07-17 17:01:52'),
	(9, 'Jahe Hangat', 'Minuman Hangat', 'barang/fSLLESjDwQzhSVSsRY8Vj74DoQdDQPLDGc8mBtFH.jpg', 'Minuman jahe hangat yang cocok dinikmati saat cuaca dingin.', 12000.00, 4500.00, 60, '2026-07-17 17:03:39', '2026-07-17 17:03:39'),
	(10, 'Wedang Uwuh', 'Minuman Hangat', 'barang/Q2xHbB56n4Mo0Y6tV7oNXXkowmK3oclBueBNyOF8.jpg', 'Minuman tradisional rempah-rempah khas Yogyakarta.', 15000.00, 5500.00, 40, '2026-07-17 17:04:59', '2026-07-17 17:04:59'),
	(11, 'Coklat Panas', 'Minuman Hangat', 'barang/dEeqaV0yjtwdgzwauNv3jMdpZiRVKVxRkuXOJfJw.jpg', 'Minuman coklat hangat dengan rasa coklat yang pekat.', 16000.00, 6500.00, 50, '2026-07-17 17:06:29', '2026-07-17 17:06:29'),
	(12, 'Espresso', 'Minuman Kopi', 'barang/xbXq3cE80eyAlN3Ip2Hk0Pxb1OJ3cil7fYeMBSmG.jpg', 'Kopi espresso dengan cita rasa kuat dan aroma khas.', 18000.00, 6000.00, 60, '2026-07-17 17:08:00', '2026-07-17 17:10:08'),
	(13, 'Americano', 'Minuman Kopi', 'barang/yxrInaQjmZnVZbU8wIZZW8p1zxqHQ20nmEOUozwD.jpg', 'Espresso dengan tambahan air panas sehingga lebih ringan.', 18000.00, 6500.00, 70, '2026-07-17 17:09:50', '2026-07-17 17:09:50'),
	(14, 'Cappucino', 'Minuman Kopi', 'barang/7IsrvJYMO7F6b30O8jWjtxvKoh5SOqhDTxYx8SUw.jpg', 'Espresso dengan susu dan foam lembut.', 25000.00, 8000.00, 60, '2026-07-17 17:11:44', '2026-07-17 17:11:44'),
	(15, 'Caffe Latte', 'Minuman Kopi', 'barang/qly2IeTQVzZmsGyJ1GipaDpYazSlzSB7oTxaF2VE.jpg', 'Espresso dipadukan dengan susu segar yang creamy.', 27000.00, 9000.00, 60, '2026-07-17 17:13:56', '2026-07-17 17:13:56'),
	(16, 'Caramel Macchiato', 'Minuman Kopi', 'barang/ZlpZzIvL62Dg66f7SJEvioROV1qacmyudEoWWJyN.jpg', 'Espresso, susu, dan sirup karamel dengan rasa manis khas.', 30000.00, 10000.00, 50, '2026-07-17 17:15:18', '2026-07-17 17:15:18'),
	(17, 'Mie Goreng', 'Makanan', 'barang/lBpRvlkXe9ReGTHzR4XWJg4PBJt94pL9WmOhN4u1.jpg', 'Mie goreng dengan telur, sayuran, dan bumbu spesial.', 20000.00, 10000.00, 35, '2026-07-17 17:18:48', '2026-07-17 18:03:11'),
	(18, 'Nasi Goreng', 'Makanan', 'barang/VS345Pu7tTT5NxFZLvzavGkhtxkY3my7Rpy6pmfx.jpg', 'Nasi goreng spesial dengan telur dan pelengkap.', 25000.00, 12000.00, 40, '2026-07-17 17:20:10', '2026-07-17 17:20:10'),
	(19, 'Sosis Bakar', 'Makanan', 'barang/QLFup0uhWfTASULMQB66Mlm5RLXOEHX0UQgKyAGN.jpg', 'Sosis bakar dengan saus barbeque dan mayones.', 15000.00, 7000.00, 48, '2026-07-17 17:21:49', '2026-07-18 18:11:47'),
	(20, 'Kentang Goreng', 'Makanan', 'barang/GkRNFl7JpvSJriN8AiPsR2U89ag9A7JbP6rf2g0R.jpg', 'Kentang goreng renyah disajikan dengan saus sambal dan tomat.', 18000.00, 8000.00, 50, '2026-07-17 17:23:07', '2026-07-17 17:23:07'),
	(21, 'Roti Bakar', 'Makanan', 'barang/McUXOkMHgvkYgDninfX3zom3Lor7glwTIu3r6wFS.jpg', 'Roti bakar dengan pilihan topping coklat, keju, atau stroberi.', 16000.00, 7000.00, 45, '2026-07-17 17:24:24', '2026-07-17 17:24:24');

-- Dumping data for table iventory.cache: ~0 rows (approximately)

-- Dumping data for table iventory.cache_locks: ~0 rows (approximately)

-- Dumping data for table iventory.detail_transaksi: ~4 rows (approximately)
INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `barang_id`, `harga`, `jumlah`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 7, 7000.00, 5, 35000.00, '2026-07-17 18:03:11', '2026-07-17 18:03:11'),
	(2, 1, 17, 20000.00, 5, 100000.00, '2026-07-17 18:03:11', '2026-07-17 18:03:11'),
	(7, 2, 3, 10000.00, 4, 40000.00, '2026-07-18 18:11:47', '2026-07-18 18:11:47'),
	(8, 2, 19, 15000.00, 2, 30000.00, '2026-07-18 18:11:47', '2026-07-18 18:11:47');

-- Dumping data for table iventory.failed_jobs: ~0 rows (approximately)

-- Dumping data for table iventory.jobs: ~0 rows (approximately)

-- Dumping data for table iventory.job_batches: ~0 rows (approximately)

-- Dumping data for table iventory.migrations: ~5 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_07_03_082931_create_barang_table', 1),
	(5, '2026_07_03_091801_create_personal_access_tokens_table', 1);

-- Dumping data for table iventory.password_reset_tokens: ~0 rows (approximately)

-- Dumping data for table iventory.personal_access_tokens: ~7 rows (approximately)
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\User', 1, 'admin-token', '10787bbccb44431de0af458ec241296a8e85c60ab08cbdddece78bcfd8024a8e', '["*"]', '2026-07-17 06:39:55', NULL, '2026-07-17 06:06:21', '2026-07-17 06:39:55'),
	(2, 'App\\Models\\User', 1, 'admin-token', '36f2fd158cd3e0ca3534448462dfe514e2bb8360b320ea7bd0e2b1dffc5c2db7', '["*"]', '2026-07-17 06:51:45', NULL, '2026-07-17 06:51:33', '2026-07-17 06:51:45'),
	(3, 'App\\Models\\User', 1, 'admin-token', '068b20184b92392574c8d57b51eaa83e3f7c80f83c39ab74095d4bbfbe56f6c4', '["*"]', '2026-07-17 16:40:55', NULL, '2026-07-17 06:51:39', '2026-07-17 16:40:55'),
	(4, 'App\\Models\\User', 1, 'admin-token', '222ffb5e0bbf57c52581d8370ac28f6faea04caacd7f4005f3b582e25cd70c60', '["*"]', '2026-07-17 18:07:56', NULL, '2026-07-17 16:42:28', '2026-07-17 18:07:56'),
	(5, 'App\\Models\\User', 1, 'admin-token', 'c09ed95293e1ca24e49bd971c55fc90d4aa960e09cd96aae54162108cb5fe47c', '["*"]', '2026-07-23 18:37:28', NULL, '2026-07-18 16:52:38', '2026-07-23 18:37:28'),
	(6, 'App\\Models\\User', 1, 'admin-token', 'e79e48a38a58a99f714481c3818fab80903333df0f3588db4152187385373f39', '["*"]', '2026-07-23 18:39:57', NULL, '2026-07-19 17:20:40', '2026-07-23 18:39:57'),
	(7, 'App\\Models\\User', 1, 'admin-token', '2ff38ba057832834b1e1fed5dc83cd9e686a95c600c7df50c9c3326eb72d79b2', '["*"]', '2026-07-23 18:37:50', NULL, '2026-07-23 18:37:47', '2026-07-23 18:37:50');

-- Dumping data for table iventory.sessions: ~0 rows (approximately)

-- Dumping data for table iventory.transaksi: ~2 rows (approximately)
INSERT INTO `transaksi` (`id`, `kode_transaksi`, `user_id`, `tanggal`, `tipe_transaksi`, `nama_pelanggan`, `no_hp`, `alamat`, `total`, `metode_pembayaran`, `status_pembayaran`, `status_pesanan`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 'TRX-20260718-010311-0001', 1, '2026-07-18', 'Offline', 'daffa', NULL, NULL, 135000.00, 'Cash', 'Lunas', 'Diproses', 'cek dulu sebelum bayar', '2026-07-17 18:03:11', '2026-07-17 18:03:11'),
	(2, 'TRX-20260718-010730-0002', 1, '2026-07-18', 'Online', 'galang', '085859225861', 'Jalan Raya Barek,Desa Plumbangan', 70000.00, 'Cash', 'Lunas', 'Diproses', 'cek dulu sebelum bayar', '2026-07-17 18:07:30', '2026-07-18 18:11:47');

-- Dumping data for table iventory.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
	(1, 'Administrator', 'admin@gmail.com', NULL, '$2y$12$txpIeVUfkAZY3XBIUDVo9e49OwK69vo4/HKYcI9ka98e4fgPAi7iW', NULL, '2026-07-17 06:05:34', '2026-07-17 06:05:34', 'admin');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
