-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 24, 2026 at 08:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_221011700858`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2026_08_24_072200_create_pelatihan_onlines_table', 1);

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
-- Table structure for table `pelatihan_onlines`
--

CREATE TABLE `pelatihan_onlines` (
  `id_pelatihan` bigint(20) UNSIGNED NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tema` varchar(255) NOT NULL,
  `mentor` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelatihan_onlines`
--

INSERT INTO `pelatihan_onlines` (`id_pelatihan`, `gambar`, `tema`, `mentor`, `platform`, `waktu`, `created_at`, `updated_at`) VALUES
(1, 'pelatihan_images/0cLmUwT2qAFnGGR9GtxTTmLbjulMeweRfFukOl2T.jpg', 'Fundamental Framework Laravel 12 untuk Pemula', 'Reza Pahlevi, M.Kom.', 'Zoom Meeting', '2026-09-05 19:00:00', '2026-08-24 01:07:24', '2026-08-24 10:53:50'),
(2, 'pelatihan_images/IyCrfGGhz7hVyZKrIiPAWCU3BbsqIITHCKNT9cxu.jpg', 'Membangun Aplikasi SaaS (Point of Sale) Berbasis Cloud', 'Budi Santoso, S.Kom.', 'Google Meet', '2026-09-09 14:54:00', '2026-08-24 10:55:49', '2026-08-24 10:55:49'),
(3, 'pelatihan_images/szWYBfukVdy0kp1DBevp7zuS9D4tEQK1dE4OyNUI.jpg', 'Panduan Praktis Vue.js dan Inertia.js', 'Dimas Pratama', 'Google Meet', '2026-09-12 06:01:00', '2026-08-24 11:01:30', '2026-08-24 11:01:30'),
(4, 'pelatihan_images/7TwfUjPYcpbodZgV8dmyBN1edeN2b7wHKUiNX4Ye.jpg', 'DevOps Basic: Manajemen Ubuntu Server & Docker', 'Hendra Gunawan, S.T.', 'Microsoft Teams', '2026-09-15 18:00:00', '2026-08-24 11:04:04', '2026-08-24 11:04:04'),
(5, 'pelatihan_images/5knqE2JUcVdTcneOf6ex9WiQr5pWD9WWboK2kUeg.jpg', 'Optimasi SEO Teknis & Manajemen Domain', 'Sarah Wijaya', 'Google Meet', '2026-09-18 03:06:00', '2026-08-24 11:07:15', '2026-08-24 11:07:15'),
(6, 'pelatihan_images/4XFG1A7UrbxgTNbplL3ubivAG1cY4qSo87BgpHqJ.png', 'Monitoring Infrastruktur dengan Prometheus & Grafana', 'Antonius Setiawan', 'Zoom Meeting', '2026-09-20 16:10:00', '2026-08-24 11:11:56', '2026-08-24 11:11:56'),
(7, 'pelatihan_images/9H2TmMYdP7PPsJ3NrjeoH3vhJ7AAJYtkX6fJ2tQ4.jpg', 'Implementasi Database NoSQL dengan MongoDB', 'Rina Amelia, M.TI.', 'Zoom Meeting', '2026-09-22 14:18:00', '2026-08-24 11:18:59', '2026-08-24 11:18:59'),
(8, 'pelatihan_images/XJdDrYuUnGGWs1elXQiPij3azSFXY5T4DbzJleO1.jpg', 'Manajemen Proyek IT & Sistem Ticketing Helpdesk', 'Fajar Nugroho', 'Microsoft Teams', '2026-09-25 04:19:00', '2026-08-24 11:20:24', '2026-08-24 11:20:24'),
(9, 'pelatihan_images/i9eg1TtiHY9a1qpApDBytvgfq4YR9ojkY91dvc9M.jpg', 'Cybersecurity: Keamanan Jaringan & Aplikasi Web', 'Dr. Alan Saputra', 'Microsoft Teams', '2026-09-30 07:21:00', '2026-08-24 11:23:30', '2026-08-24 11:23:30'),
(10, 'pelatihan_images/F6wwkwXiu6hLBYzWmKMdQ3R6M1NZSUgDDyHIjX1Z.jpg', 'Menguasai Git dan Kolaborasi via GitHub', 'Dinda Puspita', 'Zoom Meeting', '2026-10-02 03:24:00', '2026-08-24 11:25:08', '2026-08-24 11:25:08');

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
('k9RM59S9CialuIhltKMzlB2ekjGJxoAKYQPiG1ol', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoia0t3cGhrUGpZSjdPMEswcHV2bFlJSlo5R2U4WUZRT3Z5V21qU2pObSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vbG9jYWxob3N0OjgwMDAiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1787595956);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$12$rptbcs.ZM2ix/xc1wj8CfO/6G0TywwKyDZwjh7TOb/EaJfhc1oN8y', NULL, '2026-08-24 00:34:53', '2026-08-24 00:34:53');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelatihan_onlines`
--
ALTER TABLE `pelatihan_onlines`
  ADD PRIMARY KEY (`id_pelatihan`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pelatihan_onlines`
--
ALTER TABLE `pelatihan_onlines`
  MODIFY `id_pelatihan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
