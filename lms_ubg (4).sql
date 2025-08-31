-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 11:58 AM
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
-- Database: `lms_ubg`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `course_id`, `tanggal`) VALUES
(5, 32, '2025-07-21'),
(8, 43, '2025-07-22'),
(9, 44, '2025-07-22'),
(10, 34, '2025-07-23'),
(11, 45, '2025-07-23');

-- --------------------------------------------------------

--
-- Table structure for table `absensi_mahasiswa`
--

CREATE TABLE `absensi_mahasiswa` (
  `id` int(11) NOT NULL,
  `absen_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `tanggal` datetime NOT NULL,
  `pertemuan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_mahasiswa`
--

INSERT INTO `absensi_mahasiswa` (`id`, `absen_id`, `user_id`, `status`, `tanggal`, `pertemuan`) VALUES
(5, 5, 1, 'Hadir', '2025-07-20 10:59:12', NULL),
(7, 9, 1, 'Hadir', '2025-07-21 00:23:58', NULL),
(8, 10, 1, 'Hadir', '2025-07-21 00:57:27', NULL),
(9, 11, 1, 'Hadir', '2025-07-21 02:29:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `kode_matkul` varchar(50) NOT NULL,
  `nama_matkul` varchar(100) NOT NULL,
  `semester` varchar(10) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `sks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `kode_matkul`, `nama_matkul`, `semester`, `thumbnail`, `username`, `fullname`, `sks`) VALUES
(32, 'PWAG', 'Kecerdasan Buatan', '7', '687c6086423a9.png', 'dosen7', 'Pak tomiii', 3),
(33, 'UBGRTI', 'Riset Teknologi dan Informasi', '6', '687c6be9d0e5a.png', 'dosen3', 'BUK DYAH', 2),
(34, 'UBGETIK', 'Etika Profesi dan Pendidikan anti korupsi', '6', '687c85d36cbe8.png', 'dosen3', 'BUK DYAH', 2),
(36, 'UBGJK', 'Jaringan Komputer', '4', '687c87643aa5d.png', 'dosen6', 'Pak Naufal', 3),
(37, 'UBGMTK', 'Matematika Diskrit', '4', '687c88d523804.png', 'dosen4', 'Buk Siti Soraya', 3),
(41, 'IF123', 'Netwok security', '4', '687d19fca4025.png', 'dosen10', 'Pak adi', 4),
(42, 'IF21', 'Network Security', '2', '687d1aede458e.png', 'dosen8', 'Pak Syahril', 3),
(43, 'IF25', 'Keamanan Data dan Informasi', '5', '687d695361515.png', 'dosen9', 'Buk lilik M. Kom', 2),
(44, 'IF251', 'Pemrograman Web', '4', '687d6bb47e83d.png', 'dosen', 'Pak Tomi M. Kom', 4),
(45, 'IF29', 'Biologi', '7', '687d8943c4f33.png', 'dosen10', 'PAK jek', 3);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`) VALUES
(26, 1, 32, '2025-07-19 21:21:06'),
(27, 1, 33, '2025-07-19 22:09:45'),
(28, 1, 34, '2025-07-20 00:01:38'),
(29, 1, 36, '2025-07-20 00:07:27'),
(30, 1, 37, '2025-07-20 00:24:43'),
(32, 15, 32, '2025-07-20 03:02:09'),
(35, 1, 43, '2025-07-20 16:11:20'),
(36, 1, 44, '2025-07-20 16:21:13'),
(37, 1, 45, '2025-07-20 18:27:44');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `isi` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pertemuan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `course_id`, `judul`, `isi`, `file`, `created_at`, `pertemuan`) VALUES
(17, 37, 'Belajar Aljabar Boolean', 'belajar dengan benar dan semangat', '1752998325_materi_aljabar_bolean_1.pdf', '2025-07-20 01:58:45', NULL),
(18, 37, 'Belajar Aljabar Boolean bang', 'ya semangat', '1752998342_materi_aljabar_bolean_1.pdf', '2025-07-20 01:59:02', NULL),
(19, 32, 'Mengenal Kecerdasan Buatan', 'rtificial Intelligence (AI) atau kecerdasan buatan adalah salah satu bidang ilmu komputer yang mempelajari cara membuat sistem komputer yang dapat berpikir, belajar, memecahkan masalah, dan mengerjakan suatu hal layaknya manusia.', '1753001814_ARTIFICIAL_INTELLIGENCE_by_adi.docx', '2025-07-20 02:56:54', NULL),
(21, 43, 'Belajar Dasar Hacking', 'yaaa semangat materi nya', '1753049530_UAS_MAKALAH_AdiSaputra_2301010016.pdf', '2025-07-20 16:12:10', NULL),
(22, 44, 'Php dan mysql dasar', 'belajar yang rajin', '1753050115_Bukti_Bebas_Plagiasi_AdiSaputra_2301010016.pdf', '2025-07-20 16:21:55', NULL),
(23, 34, 'Belajar Etika profesi IT', 'yaaaa', '1753052176_BUKTI_SUBMIT_AdiSaputra_2301010016.pdf', '2025-07-20 16:56:16', NULL),
(24, 45, 'Biologi', 'ehqwirq', '1753057696_UAS_MAKALAH_AdiSaputra_2301010016__4_.pdf', '2025-07-20 18:28:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengumpulan_tugas`
--

CREATE TABLE `pengumpulan_tugas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tugas_id` int(11) NOT NULL,
  `file` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pertemuan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumpulan_tugas`
--

INSERT INTO `pengumpulan_tugas` (`id`, `user_id`, `tugas_id`, `file`, `keterangan`, `submitted_at`, `pertemuan`) VALUES
(20, 1, 5, '1753001946_user1_ARTIFICIAL_INTELLIGENCE_by_adi.docx', '', '2025-07-20 02:59:06', NULL),
(22, 1, 8, '1753050231_user1_1753050178_bukti_submit.docx', '', '2025-07-20 16:23:51', NULL),
(23, 1, 9, '1753052243_user1_ARTIKEL_UAS_AdiSaputra_2301010016.pdf', '', '2025-07-20 16:57:23', NULL),
(24, 1, 10, '1753057788_user1_Ketentuan_Project_Akhir_UAS_Riset_Teknologi_Informasi__1_.docx', '', '2025-07-20 18:29:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `deadline` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `course_id`, `judul`, `deskripsi`, `file`, `deadline`, `created_at`) VALUES
(5, 32, 'buatkan program AI pendeteksu SUHU', 'buatkan dengan logika yang benar', '1753001868_RESUME_WEBINNAR_BY_ADI.pdf', '2025-07-21 00:00:00', '2025-07-20 08:57:48'),
(7, 43, 'Tugas individu pertemuan 1 ', 'Melakukan pembuatan app kriptografi metode AES', '1753049608_SURAT-REKOMENDASI.docx', '2025-07-23 00:00:00', '2025-07-20 22:13:28'),
(8, 44, 'Buat web E-commarce', 'ya buat dengan semangat', '1753050178_bukti_submit.docx', '2025-07-22 00:00:00', '2025-07-20 22:22:58'),
(9, 34, 'Buat Makalah Etika Profesi IT', 'yayayaa', '1753052214_ARTIKEL_UAS_AdiSaputra_2301010016.pdf', '2025-07-23 00:00:00', '2025-07-20 22:56:54'),
(10, 45, 'Tugas 1', 'wjwfifhq', '1753057729_BUKTI_SUBMIT_AdiSaputra_2301010016.pdf', '2025-07-23 00:00:00', '2025-07-21 00:28:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `fullname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `fullname`) VALUES
(1, '2301010016', 'adidev21', 'mahasiswa', 'ADI SAPUTRA'),
(2, 'dosen', 'dosen1', 'dosen', 'PAK TOMI M. Kom'),
(3, 'admin', 'admin1', 'admin', 'Administrator'),
(7, 'dosen2', 'dosen2', 'dosen', 'KAK YOUNK'),
(9, '2301010019', '2301010019', 'mahasiswa', 'JUL BULAT'),
(11, 'dosen3', 'dosen3', 'dosen', 'BUK DYAH'),
(12, 'dosen4', 'dosen4', 'dosen', 'Buk Siti soraya'),
(13, 'dosen5', 'dosen5', 'dosen', 'Pak Raisul'),
(14, 'dosen6', 'dosen6', 'dosen', 'Pak Naufal'),
(15, '2301010021', '2301010021', 'mahasiswa', 'IMAM RISMAWAN'),
(24, 'dosen7', 'dosen7', 'dosen', 'Pak tomii Dev'),
(31, '2301010008', '2301010008', 'mahasiswa', 'M Sari Rizki'),
(32, 'dosen8', 'dosen8', 'dosen', 'Pak Syahril'),
(33, '230101037', '230101037', 'mahasiswa', 'Lidia'),
(34, 'dosen9', 'dosen9', 'dosen', 'Buk lilik'),
(35, '2301010027', '2301010027', 'mahasiswa', 'JEK'),
(36, 'dosen10', 'dosen10', 'dosen', 'PAK JEK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `absensi_mahasiswa`
--
ALTER TABLE `absensi_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absen_id` (`absen_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pengumpulan_tugas_ibfk_2` (`tugas_id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `absensi_mahasiswa`
--
ALTER TABLE `absensi_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `absensi_mahasiswa`
--
ALTER TABLE `absensi_mahasiswa`
  ADD CONSTRAINT `absensi_mahasiswa_ibfk_1` FOREIGN KEY (`absen_id`) REFERENCES `absensi` (`id`),
  ADD CONSTRAINT `absensi_mahasiswa_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_2` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
