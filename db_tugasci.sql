-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2026 at 04:50 AM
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
-- Database: `db_tugasci`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `status` enum('publish','draft') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `status`, `created_at`) VALUES
(4, 'Apa itu Big Data? Kumpulan Data Raksasa yang Mengubah Bisnis', 'Big Data didefinisikan sebagai sekumpulan data masif dan kompleks yang melampaui kemampuan pemrosesan konvensional, ditandai oleh 5V: Volume, Velocity, Variety, Value, dan Veracity', 'publish', '2026-07-15 14:27:36'),
(5, 'Apa itu Phishing? Modus Penipuan Digital yang Harus Dihindari', 'Phishing adalah modus penipuan digital yang menyamar sebagai pihak resmi untuk mencuri data sensitif seperti password dan OTP, seringkali melalui pesan mendesak dan tautan berbahaya. Pencegahan utama melibatkan kewaspadaan terhadap pesan mencurigakan, verifikasi URL, dan pengaktifan autentikasi dua langkah untuk melindungi akun.', 'publish', '2026-07-15 14:29:50'),
(6, 'Cara Kerja Smart Home: Mengontrol Lampu Rumah Lewat HP', 'Smart home membuat Anda bisa mengontrol lampu rumah memakai HP dari jarak jauh. Lampu pintar (smart bulb) terhubung ke WiFi rumah. Anda memakai aplikasi di HP untuk mengirim perintah. Perintah ini mengubah nyala atau mati lampu secara instan', 'publish', '2026-07-15 14:33:35'),
(7, 'Analisis Kinerja Algoritma Machine Learning dalam Deteksi Anomali Jaringan', 'Seiring organisasi mengumpulkan kumpulan data yang lebih besar dengan insight potensial ke dalam aktivitas bisnis, deteksi data anomali, atau outlier dalam kumpulan data ini, sangat penting untuk menemukan ketidakefisienan, kejadian langka, akar masalah, atau peluang untuk perbaikan operasional.', 'publish', '2026-07-15 14:37:08');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(3, 'Zetta', 'zett@dpd.go.id', 'Bagus', '2026-07-13 11:48:20'),
(5, 'Linggih', 'linggih@gmail.com', 'Ide nya sangat menarik dan dapat menambah wawasan saya', '2026-07-16 09:24:37'),
(6, 'endah', 'endah@gmail.com', 'sangat inspiratif artikel-artikelnya ', '2026-07-16 09:25:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
