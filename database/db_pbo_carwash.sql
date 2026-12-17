-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2026 pada 20.17
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pbo_carwash`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `memberships`
--

CREATE TABLE `memberships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_code` varchar(25) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `tier` varchar(255) NOT NULL DEFAULT 'silver',
  `total_visits` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `memberships`
--

INSERT INTO `memberships` (`id`, `member_code`, `customer_name`, `phone`, `plate_number`, `tier`, `total_visits`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'ANG-PLT001', 'Bagas Wijaya', '0811-9001-2211', 'B 1928 KJH', 'platinum', 15, '2027-08-15', '2026-12-15 11:49:05', '2026-12-16 19:12:21'),
(2, 'ANG-EMS002', 'Nadia Kusuma', '0812-7733-4510', 'BE 1402 AM', 'gold', 7, '2027-05-15', '2026-12-15 11:49:05', '2026-12-15 11:49:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_12_15_150841_create_users_table', 1),
(4, '2026_12_15_150842_create_vehicle_types_table', 1),
(5, '2026_12_15_150843_create_service_packages_table', 1),
(6, '2026_12_15_150844_create_wash_bays_table', 1),
(7, '2026_12_15_150845_create_memberships_table', 1),
(8, '2026_12_15_150846_create_wash_orders_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_packages`
--

CREATE TABLE `service_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `duration_minutes` int(10) UNSIGNED NOT NULL,
  `coating_layers` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_packages`
--

INSERT INTO `service_packages` (`id`, `code`, `name`, `category`, `base_price`, `duration_minutes`, `coating_layers`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CC-01', 'Cuci Cepat Busa Salju', 'express_wash', 65000.00, 35, 0, 'Cuci eksterior dengan busa salju pH netral, kolong rangka, dan sedot debu kabin cepat.', 1, '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(2, 'CC-02', 'Cuci Hidrolik, Pelindung Cat & Sterilisasi Kabin', 'express_wash', 115000.00, 55, 0, 'Cuci hidrolik, semprotan pelindung anti air, dan pengasapan sterilisasi kabin.', 1, '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(3, 'KRM-02', 'Lapisan Keramik Nano 9H (2 Lapis)', 'ceramic_coating', 1250000.00, 180, 2, 'Koreksi cat 2 tahap dan aplikasi 2 lapis keramik nano 9H dengan garansi 2 tahun.', 1, '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(4, 'KRM-03', 'Lapisan Keramik Grafena Berlian (3 Lapis)', 'ceramic_coating', 1850000.00, 240, 3, 'Perlindungan keramik grafena 3 lapis untuk seluruh eksterior dan kaca beserta pengeringan inframerah.', 1, '2026-12-15 11:49:05', '2026-12-15 11:49:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('05n3w9UqM3BFAOB58Lmw2CLp0eONR9daufUSXDrB', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQUs5MFpNbW0xdE10ak0ycVNiT2JYT3lzOWtyYW1ZQllrRnY3bHVlUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiN2NhZTFjMTliMGViYzFlNjU1N2RlNGMzMjM3NmJiOTllMzA4M2Q5OWYxZDIxZjA1MTljODhkOWJjYzEwNWJlNiI7fQ==', 1797448465),
('b6ojZiHLx5pRlyzQJMX9aceFylQmioA5FsxPsOJI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmRBZDFqUEw4V2ZOR081ZkdzUDFUQVVqUlhoeldUMG1HQk9uMXpNOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797422213);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'petugas',
  `shift` varchar(255) NOT NULL DEFAULT 'Pagi (08:00 - 16:00)',
  `phone` varchar(20) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `shift`, `phone`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Revianda Yulistyo', 'admin19@rv.id', '$2y$12$maEuYAE0VenNGo9kPVTz6.9ZnyxKRUHYGMQ7e.SytsDYrmPnyUHRK', 'admin', 'Penuh Waktu (Manajemen)', '0812-8890-1067', NULL, '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(2, 'Dimas Pratama', 'petugas@hydroshield.test', '$2y$12$L5kwljYqulBjwelpgoOacepVKf1mBhbFijDQwHS.Ksc1Opoid53IW', 'petugas', 'Pagi (08:00 - 16:00)', '0813-4421-9012', NULL, '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(3, 'Raka Mahendra', 'raka@hydroshield.test', '$2y$12$6bXrRsif2ztiVkLIFCAkLewOYcKFAfVc9zwiBLYtAn86kFuP.cQ7y', 'petugas', 'Siang (13:00 - 21:00)', '0857-1102-3344', NULL, '2026-12-15 11:49:05', '2026-12-15 11:49:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vehicle_types`
--

CREATE TABLE `vehicle_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price_multiplier` decimal(4,2) NOT NULL DEFAULT 1.00,
  `extra_minutes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vehicle_types`
--

INSERT INTO `vehicle_types` (`id`, `code`, `name`, `price_multiplier`, `extra_minutes`, `description`, `created_at`, `updated_at`) VALUES
(1, 'KND-K', 'Mobil Kota & Kompak (Brio, Yaris, Jazz)', 1.00, 0, 'Dimensi bodi kompak standar.', '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(2, 'KND-S', 'Sedan & Menengah (Civic, HR-V, Camry)', 1.15, 10, 'Permukaan panel bodi berukuran menengah.', '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(3, 'KND-B', 'Mobil Besar & Keluarga (Fortuner, Pajero, Alphard)', 1.35, 20, 'Dimensi bodi besar dan atap tinggi.', '2026-12-15 11:49:05', '2026-12-15 11:49:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wash_bays`
--

CREATE TABLE `wash_bays` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bay_code` varchar(15) NOT NULL,
  `name` varchar(255) NOT NULL,
  `bay_type` varchar(50) NOT NULL DEFAULT 'wash',
  `status` varchar(50) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `wash_bays`
--

INSERT INTO `wash_bays` (`id`, `bay_code`, `name`, `bay_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'BLK-01', 'Bilik Cuci Hidrolik 1', 'wash', 'occupied', '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(2, 'BLK-02', 'Bilik Cuci Hidrolik 2', 'wash', 'available', '2026-12-15 11:49:05', '2026-12-15 11:49:05'),
(3, 'BLK-03', 'Ruang Poles Bebas Debu A', 'detailing', 'available', '2026-12-15 11:49:05', '2026-12-16 19:12:21'),
(4, 'BLK-04', 'Ruang Pengeringan Inframerah B', 'detailing', 'available', '2026-12-15 11:49:05', '2026-12-15 11:49:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wash_orders`
--

CREATE TABLE `wash_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue_number` varchar(25) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `vehicle_type_id` bigint(20) UNSIGNED NOT NULL,
  `service_package_id` bigint(20) UNSIGNED NOT NULL,
  `wash_bay_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED DEFAULT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(12,2) NOT NULL,
  `estimated_minutes` int(10) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'waiting',
  `notes` text DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `wash_orders`
--

INSERT INTO `wash_orders` (`id`, `queue_number`, `plate_number`, `customer_name`, `vehicle_type_id`, `service_package_id`, `wash_bay_id`, `membership_id`, `staff_id`, `subtotal`, `discount_amount`, `total_price`, `estimated_minutes`, `status`, `notes`, `started_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 'HS-261215-A101', 'B 1928 KJH', 'Bagas Wijaya', 3, 3, 3, 1, 2, 2037500.00, 407500.00, 1630000.00, 270, 'completed', 'Fokus hilangkan goresan halus melingkar pada kap mesin.', '2026-12-15 11:09:05', '2026-12-16 19:12:21', '2026-12-16 17:08:39', '2026-12-16 19:12:21'),
(2, 'HS-261215-A102', 'BE 1402 AM', 'Nadia Kusuma', 2, 1, 1, 2, 3, 84750.00, 10170.00, 74580.00, 45, 'waiting', 'Semir ban tampilan redup alami.', NULL, NULL, '2026-12-16 17:08:39', '2026-12-16 17:08:39'),
(3, 'HS-261215-A100', 'B 2741 TYX', 'Fajar Nugroho', 1, 2, 2, NULL, 1, 125000.00, 0.00, 125000.00, 55, 'completed', NULL, '2026-12-15 09:49:05', '2026-12-15 10:49:05', '2026-12-16 17:08:39', '2026-12-16 17:08:39');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `memberships_member_code_unique` (`member_code`),
  ADD KEY `memberships_plate_number_index` (`plate_number`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `service_packages`
--
ALTER TABLE `service_packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_packages_code_unique` (`code`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `vehicle_types`
--
ALTER TABLE `vehicle_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicle_types_code_unique` (`code`);

--
-- Indeks untuk tabel `wash_bays`
--
ALTER TABLE `wash_bays`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wash_bays_bay_code_unique` (`bay_code`);

--
-- Indeks untuk tabel `wash_orders`
--
ALTER TABLE `wash_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wash_orders_queue_number_unique` (`queue_number`),
  ADD KEY `wash_orders_vehicle_type_id_foreign` (`vehicle_type_id`),
  ADD KEY `wash_orders_service_package_id_foreign` (`service_package_id`),
  ADD KEY `wash_orders_wash_bay_id_foreign` (`wash_bay_id`),
  ADD KEY `wash_orders_membership_id_foreign` (`membership_id`),
  ADD KEY `wash_orders_staff_id_foreign` (`staff_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `service_packages`
--
ALTER TABLE `service_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `vehicle_types`
--
ALTER TABLE `vehicle_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `wash_bays`
--
ALTER TABLE `wash_bays`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `wash_orders`
--
ALTER TABLE `wash_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `wash_orders`
--
ALTER TABLE `wash_orders`
  ADD CONSTRAINT `wash_orders_membership_id_foreign` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `wash_orders_service_package_id_foreign` FOREIGN KEY (`service_package_id`) REFERENCES `service_packages` (`id`),
  ADD CONSTRAINT `wash_orders_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wash_orders_vehicle_type_id_foreign` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`),
  ADD CONSTRAINT `wash_orders_wash_bay_id_foreign` FOREIGN KEY (`wash_bay_id`) REFERENCES `wash_bays` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
