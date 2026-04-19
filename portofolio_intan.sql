-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 08:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portofolio_intan`
--

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` int(11) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `is_current` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `posisi`, `perusahaan`, `deskripsi`, `tahun_mulai`, `tahun_selesai`, `is_current`) VALUES
(1, 'CEO', 'PT Brillant Avenir Herb', '', '2022', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(200) DEFAULT NULL,
  `pesan` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `nama`, `email`, `subjek`, `pesan`, `is_read`, `created_at`) VALUES
(1, 'INTAN NUR PUTRI ERVIANI', 'bimqabimbel@gmail.com', 'jijij', 'uu0[ikn', 0, '2026-04-17 15:46:17'),
(2, 'INTAN NUR PUTRI ERVIANI', 'bimqabimbel@gmail.com', 'apa aja we', 'kiw', 1, '2026-04-17 15:46:34');

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `gelar` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `nama_lengkap`, `gelar`, `deskripsi`, `foto`, `email`, `telepon`, `alamat`, `linkedin`, `github`, `instagram`, `updated_at`) VALUES
(1, 'Intan Nur Putri Erviani, S,Pd.', 'S.Pd.', 'Professional dengan multi-talenta di bidang design, content creation, marketing, programming, copywriting, dan voice over.', 'profile_1776442468.jpeg', 'inurputrierviani@gmail.com', '+62 83862094149', 'Jl. Jupiter Barat, Sekejati, Bandung City, West Java', '', '', 'https://www.instagram.com/intan_npe?igsh=YXZsNGNhbTBiejdr', '2026-04-17 16:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tipe_file` enum('image','document','video','other') DEFAULT 'image',
  `nama_file` varchar(255) DEFAULT NULL,
  `ukuran_file` varchar(50) DEFAULT NULL,
  `link_project` varchar(255) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `skill_id`, `judul`, `deskripsi`, `gambar`, `tipe_file`, `nama_file`, `ukuran_file`, `link_project`, `tahun`, `created_at`) VALUES
(1, 4, 'Sitem Informasi Aqilla Academics', 'Membuat sistem informasi untuk sebuah lembaga pendidikan non-formal lengkap dengan sistem multi cabang, support laporan keuangan, data siswa dan guru, absen siswa dan guru, laporan harian siswa dan guru, data program dan otomatis hitung pembayaran guru freelance     (username: 15052001, pass: guru123)', 'WhatsApp_Image_2026-04-16_at_11_09_52.jpeg', 'document', 'project_file_1776449596_7004.pdf', '444.3 B', 'https://ujianaqilla.id/auth', '2026', '2026-04-17 15:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `nama_skill` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `short_desc` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `warna_bg` varchar(20) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `hero_title` varchar(200) DEFAULT NULL,
  `hero_subtitle` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `slug`, `nama_skill`, `deskripsi`, `short_desc`, `icon`, `icon_class`, `warna_bg`, `hero_image`, `hero_title`, `hero_subtitle`) VALUES
(1, 'design', 'Design', 'UI/UX Design, Graphic Design, Brand Identity', 'UI/UX & Graphic Design', '🎨', 'fas fa-paint-brush', '#4A90E2', NULL, NULL, NULL),
(2, 'content-creator', 'Content Creator', 'Social Media Content, Video Production, Storytelling', 'Content Creation & Storytelling', '📱', 'fas fa-video', '#50C878', NULL, NULL, NULL),
(3, 'marketing', 'Marketing', 'Digital Marketing Strategy, SEO, Social Media Marketing', 'Digital Marketing Strategy', '📊', 'fas fa-chart-line', '#FF6B6B', NULL, NULL, NULL),
(4, 'programmer', 'Programmer', 'Full Stack Developer, Sistem Informasi, Web Application', 'Full Stack Development', '💻', 'fas fa-code', '#6C5CE7', NULL, NULL, NULL),
(5, 'copywriting', 'Copywriting', 'Creative Writing, Brand Voice, Content Strategy', 'Creative & Technical Writing', '✍️', 'fas fa-pen-fancy', '#F39C12', NULL, NULL, NULL),
(6, 'pengisi-suara', 'Pengisi Suara', 'Voice Over, Narration, Character Voices', 'Voice Over & Narration', '🎙️', 'fas fa-microphone-alt', '#E74C3C', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guest') DEFAULT 'guest'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'intan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
