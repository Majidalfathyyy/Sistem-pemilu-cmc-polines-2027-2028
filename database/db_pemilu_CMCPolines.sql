-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 05:18 AM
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
-- Database: `db_pemilu`
--

-- --------------------------------------------------------

--
-- Table structure for table `ballots`
--

CREATE TABLE `ballots` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `voted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ballots`
--

INSERT INTO `ballots` (`id`, `user_id`, `candidate_id`, `voted_at`) VALUES
(1, 2, 1, '2026-12-04 18:14:25'),
(2, 3, 2, '2026-12-04 18:15:26'),
(3, 5, 2, '2026-12-04 18:16:03'),
(4, 6, 2, '2026-12-11 14:27:55'),
(5, 7, 1, '2026-12-11 14:28:11'),
(6, 8, 2, '2026-12-11 14:28:28');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `votes` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `director_image` varchar(255) DEFAULT NULL,
  `deputy_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `slogan`, `vision`, `mission`, `votes`, `image`, `director_image`, `deputy_image`) VALUES
(1, 'Muhammad Mulia Wiguna Hadi & Andina Nur Isma Putri', '', 'Menjadi Center of Education mengenai pasar modal di Politeknik Negeri Semarang.', '1. Meningkatkan literasi dan kompetensi anggota di bidang pasar modal melalui edukasi yang terarah dan berkelanjutan.\r\n2. Mendorong prestasi dan pengembangan potensi anggota melalui partisipasi dalam kompetisi untuk meningkatkan kemampuan dan daya saing.\r\n3. Memperluas pengetahuan anggota CMC tentang dunia kerja dan peluang karier di masa depan.\r\n4. Memperluas wawasan dan peluang pengembangan anggota melalui kolaborasi dengan akademisi, praktisi, alumni, dan berbagai pihak terkait.', 2, 'img/Paslon1-cowok.png', 'img/Paslon1-cowok.png', 'img/Paslon1-cewe.jpeg'),
(2, 'Idham Zahwa Syaputra & Oktavia Fitriastuti', '', 'Menjadi Center of Education mengenai pasar modal di Politeknik Negeri Semarang.', '1. Menumbuhkan budaya belajar dengan ruang terbuka serta mendorong kebiasaanberbagi ilmu.\r\n2. Membangun budaya diskusi dan kolaborasi sehingga dapat memahami serta sejalan dengan dinamika pasar.\r\n3. Menjaga relevansi serta kebermanfaatan setiap program divisi yg berdampak nyata\r\n4. Menghargai setiap proses belajar dan konsistensi untuk menoreh prestasi', 4, 'img/Paslon2-cowo.jpeg', 'img/Paslon2-cowo.jpeg', 'img/Paslon2-cewe.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `has_voted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `has_voted`) VALUES
(1, 'admin', '123', 'admin', 0),
(2, 'user1', '123', 'user', 1),
(3, 'user2', '123', 'user', 1),
(4, '43124311', 'CMCPolines', 'user', 0),
(5, 'amal', '123', 'user', 1),
(6, 'user3', '123', 'user', 1),
(7, 'user4', '123', 'user', 1),
(8, 'user5', '123', 'user', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ballots`
--
ALTER TABLE `ballots`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ballots_user` (`user_id`),
  ADD KEY `ix_ballots_candidate` (`candidate_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ballots`
--
ALTER TABLE `ballots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ballots`
--
ALTER TABLE `ballots`
  ADD CONSTRAINT `fk_ballots_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ballots_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
