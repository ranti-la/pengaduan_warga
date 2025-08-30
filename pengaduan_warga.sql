-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 30, 2025 at 04:07 AM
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
-- Database: `pengaduan_warga`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_published` tinyint(1) DEFAULT 0,
  `publish_date` timestamp NULL DEFAULT NULL,
  `expiration_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `admin_id`, `title`, `content`, `is_published`, `publish_date`, `expiration_date`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kerja Bakti Lingkungan', 'Akan diadakan kerja bakti lingkungan pada hari Minggu, 29 Oktober 2023 pukul 07.00-10.00 WIB. Diimbau seluruh warga RT 01-05 untuk hadir dan membawa peralatan kebersihan.', 1, '2023-10-24 23:00:00', '2023-10-29 03:00:00', '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(2, 1, 'Pembagian Sembako', 'Pembagian sembako untuk warga kurang mampu akan dilaksanakan pada hari Sabtu, 28 Oktober 2023 pukul 13.00-15.00 WIB di balai RW. Harap membawa KTP dan kartu keluarga.', 1, '2023-10-24 01:00:00', '2023-10-28 07:00:00', '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(3, 1, 'Pemadaman Listrik Bergilir', 'Akan dilakukan pemadaman listrik bergilir pada tanggal 27 Oktober 2023 pukul 09.00-12.00 WIB untuk perawatan jaringan. Wilayah yang terkena: RT 03 dan RT 04.', 1, '2023-10-26 05:00:00', '2023-10-27 04:00:00', '2025-08-24 01:59:09', '2025-08-24 01:59:09');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'fas fa-folder',
  `color` varchar(7) DEFAULT '#007bff',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `color`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Infrastruktur', 'Keluhan terkait infrastruktur seperti jalan, jembatan, drainase, trotoar, dan fasilitas umum lainnya', 'fas fa-road', '#007bff', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(3, 'Lingkungan', 'Keluhan terkait kebersihan lingkungan, sampah, polusi, drainase, dan masalah lingkungan lainnya', 'fas fa-leaf', '#20c997', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(4, 'Sosial', 'Keluhan terkait masalah sosial masyarakat, bantuan sosial, dan kegiatan kemasyarakatan', 'fas fa-hands-helping', '#fd7e14', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(5, 'Kesehatan', 'Keluhan terkait pelayanan kesehatan, fasilitas kesehatan, dan masalah kesehatan lingkungan', 'fas fa-hospital', '#dc3545', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(6, 'Transportasi', 'Keluhan terkait transportasi umum, parkir, kemacetan, dan masalah transportasi lainnya', 'fas fa-bus', '#6f42c1', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(7, 'Listrik dan Air', 'Keluhan terkait listrik, air bersih, PDAM, PLN, dan masalah utilitas lainnya', 'fas fa-bolt', '#ffc107', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(8, 'Layanan Publik', 'Keluhan terkait pelayanan publik, administrasi, dan pelayanan pemerintah setempat', 'fas fa-building', '#17a2b8', 1, '2025-08-24 01:59:09', '2025-08-24 01:59:09'),
(9, 'Keamanan', 'Keluhan terkait keamanan lingkungan, pencurian, vandalisme, dan gangguan keamanan lainnya', 'fas fa-folder', '#007bff', 1, '2025-08-28 04:32:10', '2025-08-28 04:32:10'),
(10, 'sisko mabuk', 'pamabok skali', 'fas fa-folder', '#007bff', 1, '2025-08-30 02:03:47', '2025-08-30 02:03:47');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category_id` int(11) NOT NULL,
  `address` text NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Ditolak') DEFAULT 'Menunggu',
  `priority` enum('Rendah','Sedang','Tinggi','Darurat') DEFAULT 'Sedang',
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_id`, `title`, `description`, `category_id`, `address`, `latitude`, `longitude`, `status`, `priority`, `attachment`, `created_at`, `updated_at`) VALUES
(13, 11, 'jalan', 'hancur bangat tolong di perbaiki', 1, 'batugantung dalam', NULL, NULL, 'Selesai', 'Sedang', NULL, '2025-08-29 18:19:30', '2025-08-30 01:15:58'),
(15, 13, 'bak penampungan pecah', 'bap penampungan di bagian jembatan dekat gereja pecah tolong di tangani', 7, 'batugantung dalam', NULL, NULL, 'Diproses', 'Sedang', NULL, '2025-08-30 01:13:47', '2025-08-30 01:16:23'),
(16, 12, 'listrik mati 2 jam', 'listrik pada komplek asbak telah padam sejak 2 jam yang lalu tolong di tangani', 7, 'AMACHI', NULL, NULL, 'Menunggu', 'Sedang', NULL, '2025-08-30 01:15:11', '2025-08-30 01:15:11'),
(17, 13, 'beberapa warga terkena malaria', 'ada sekitar 10 orang 6 dewasa 3remaja dan 1 balita terkena malaria,di komplek asbak pono', 5, 'batugantung dalam', NULL, NULL, 'Selesai', 'Sedang', NULL, '2025-08-30 02:01:34', '2025-08-30 02:03:13');

--
-- Triggers `complaints`
--
DELIMITER $$
CREATE TRIGGER `after_complaint_status_update` AFTER UPDATE ON `complaints` FOR EACH ROW BEGIN
    IF OLD.status <> NEW.status THEN
        INSERT INTO complaint_notes (complaint_id, admin_id, previous_status, new_status)
        VALUES (NEW.id, 1, OLD.status, NEW.status);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `complaint_details`
-- (See below for the actual view)
--
CREATE TABLE `complaint_details` (
`id` int(11)
,`user_id` int(11)
,`title` varchar(255)
,`description` text
,`category_id` int(11)
,`address` text
,`latitude` decimal(10,8)
,`longitude` decimal(11,8)
,`status` enum('Menunggu','Diproses','Selesai','Ditolak')
,`priority` enum('Rendah','Sedang','Tinggi','Darurat')
,`attachment` varchar(255)
,`created_at` timestamp
,`updated_at` timestamp
,`user_name` varchar(100)
,`user_nik` varchar(20)
,`user_email` varchar(100)
,`user_phone` varchar(15)
,`category_name` varchar(100)
,`category_icon` varchar(50)
,`category_color` varchar(7)
,`response_count` bigint(21)
,`last_response` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_notes`
--

CREATE TABLE `complaint_notes` (
  `id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `previous_status` enum('Menunggu','Diproses','Selesai','Ditolak') DEFAULT NULL,
  `new_status` enum('Menunggu','Diproses','Selesai','Ditolak') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_notes`
--

INSERT INTO `complaint_notes` (`id`, `complaint_id`, `admin_id`, `previous_status`, `new_status`, `notes`, `created_at`) VALUES
(27, 15, 1, 'Menunggu', 'Diproses', NULL, '2025-08-30 01:15:55'),
(28, 13, 1, 'Menunggu', 'Selesai', NULL, '2025-08-30 01:15:58'),
(29, 17, 1, 'Menunggu', 'Diproses', NULL, '2025-08-30 02:02:39'),
(30, 17, 1, 'Diproses', 'Selesai', NULL, '2025-08-30 02:03:13');

-- --------------------------------------------------------

--
-- Stand-in structure for view `complaint_stats`
-- (See below for the actual view)
--
CREATE TABLE `complaint_stats` (
`status` enum('Menunggu','Diproses','Selesai','Ditolak')
,`total` bigint(21)
,`total_all` bigint(21)
,`percentage` decimal(26,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `read_announcements`
--

CREATE TABLE `read_announcements` (
  `id` int(11) NOT NULL,
  `announcement_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `response` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `responses`
--

INSERT INTO `responses` (`id`, `complaint_id`, `admin_id`, `response`, `attachment`, `created_at`) VALUES
(4, 15, 1, 'baik terimah kasih', NULL, '2025-08-30 01:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'site_name', 'Sistem Pengaduan Warga', 'Nama website sistem pengaduan', '2025-08-24 01:59:10'),
(2, 'site_description', 'Sistem pengelolaan pengaduan dan keluhan warga secara online', 'Deskripsi website', '2025-08-24 01:59:10'),
(3, 'admin_email', 'admin@example.com', 'Email administrator sistem', '2025-08-24 01:59:10'),
(4, 'items_per_page', '10', 'Jumlah item per halaman untuk pagination', '2025-08-24 01:59:10'),
(5, 'complaint_min_length', '20', 'Panjang minimal deskripsi pengaduan', '2025-08-24 01:59:10'),
(6, 'allow_registration', '1', 'Apakah pendaftaran user baru diperbolehkan (1=ya, 0=tidak)', '2025-08-24 01:59:10'),
(7, 'max_upload_size', '2097152', 'Ukuran maksimal upload file (dalam bytes)', '2025-08-24 01:59:10'),
(8, 'allowed_file_types', 'jpg,jpeg,png,pdf,doc,docx', 'Tipe file yang diizinkan untuk diupload', '2025-08-24 01:59:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT 1,
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nik`, `name`, `email`, `password`, `phone`, `address`, `role`, `is_active`, `profile_picture`, `created_at`, `updated_at`) VALUES
(1, '1234567890123456', 'Administrator System', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'Jl. Administrasi No. 1, RT 01/RW 01, Kelurahan Admin, Kecamatan System, Kota Database', 'admin', 1, NULL, '2025-08-24 01:59:09', '2025-08-30 02:03:26'),
(11, '8108080108040001', 'GUSTAF REIMOND DAHOKLORY', 'christdanielbatuwael@gmail.com', '$2y$10$SLRVu8ONLMo1AxHsa7iuVOtJp3nqhjrusRSYlhU.u7G0MZNRdlXi2', '082144017190', 'batugantung dalam', 'user', 1, NULL, '2025-08-29 17:12:30', '2025-08-30 01:07:13'),
(12, '3456789087654456', 'ranti', 'rantilalonto6@gmail.com', '$2y$10$yufygx45NZ./ydd4kfUU4O.aYsnfYA08SryH13uGCfIkhUzoCUg0i', '082113089735', 'AMACHI', 'user', 1, NULL, '2025-08-29 18:20:56', '2025-08-30 02:04:03'),
(13, '0810102020334567', 'ETHO SADAP', 'ethogaga@gmail.com', '$2y$10$LAEAZBFIseHGbzojhnNDeuOCbYIBEvd41ceXtfLrcxKtFMdbkToVy', '082144017190', 'batugantung dalam', 'user', 1, NULL, '2025-08-30 01:11:13', '2025-08-30 02:03:18');

-- --------------------------------------------------------

--
-- Structure for view `complaint_details`
--
DROP TABLE IF EXISTS `complaint_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `complaint_details`  AS SELECT `c`.`id` AS `id`, `c`.`user_id` AS `user_id`, `c`.`title` AS `title`, `c`.`description` AS `description`, `c`.`category_id` AS `category_id`, `c`.`address` AS `address`, `c`.`latitude` AS `latitude`, `c`.`longitude` AS `longitude`, `c`.`status` AS `status`, `c`.`priority` AS `priority`, `c`.`attachment` AS `attachment`, `c`.`created_at` AS `created_at`, `c`.`updated_at` AS `updated_at`, `u`.`name` AS `user_name`, `u`.`nik` AS `user_nik`, `u`.`email` AS `user_email`, `u`.`phone` AS `user_phone`, `cat`.`name` AS `category_name`, `cat`.`icon` AS `category_icon`, `cat`.`color` AS `category_color`, (select count(0) from `responses` `r` where `r`.`complaint_id` = `c`.`id`) AS `response_count`, (select max(`r`.`created_at`) from `responses` `r` where `r`.`complaint_id` = `c`.`id`) AS `last_response` FROM ((`complaints` `c` left join `users` `u` on(`c`.`user_id` = `u`.`id`)) left join `categories` `cat` on(`c`.`category_id` = `cat`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `complaint_stats`
--
DROP TABLE IF EXISTS `complaint_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `complaint_stats`  AS SELECT `c`.`status` AS `status`, count(0) AS `total`, (select count(0) from `complaints`) AS `total_all`, round(count(0) * 100.0 / (select count(0) from `complaints`),2) AS `percentage` FROM `complaints` AS `c` GROUP BY `c`.`status` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `idx_published` (`is_published`),
  ADD KEY `idx_dates` (`publish_date`,`expiration_date`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_name` (`name`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_priority` (`priority`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `complaint_notes`
--
ALTER TABLE `complaint_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `idx_complaint` (`complaint_id`),
  ADD KEY `idx_status_change` (`previous_status`,`new_status`);

--
-- Indexes for table `read_announcements`
--
ALTER TABLE `read_announcements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_read` (`announcement_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_complaint` (`complaint_id`),
  ADD KEY `idx_admin` (`admin_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `complaint_notes`
--
ALTER TABLE `complaint_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `read_announcements`
--
ALTER TABLE `read_announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_notes`
--
ALTER TABLE `complaint_notes`
  ADD CONSTRAINT `complaint_notes_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_notes_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `read_announcements`
--
ALTER TABLE `read_announcements`
  ADD CONSTRAINT `read_announcements_ibfk_1` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `read_announcements_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `responses`
--
ALTER TABLE `responses`
  ADD CONSTRAINT `responses_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `responses_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
