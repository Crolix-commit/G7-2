-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 25, 2025 at 06:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user_auth`
--

-- --------------------------------------------------------

--
-- Table structure for table `reset_tokens`
--

CREATE TABLE `reset_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expiry` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reset_tokens`
--

INSERT INTO `reset_tokens` (`id`, `user_id`, `token`, `expiry`, `created_at`) VALUES
(24, 8, '014f72e1dbf414c50be423984a8c70700cb58e78cfed2b165ddaf6ae42955380', '2025-05-19 08:16:53', '2025-05-19 08:01:53'),
(29, 6, 'd519f2ef60ebdbfbd5ff75a07186b6c01dda0c4981f977cab418e17b42240748', '2025-05-22 09:03:06', '2025-05-22 08:48:06'),
(33, 9, '45c83087abc297a7a1eaeda7e1d250051faf7f1d1a60ec3c5cfad3ba2232e192', '2025-05-23 14:36:36', '2025-05-23 14:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `travelog_comments`
--

CREATE TABLE `travelog_comments` (
  `id` int(11) NOT NULL,
  `story_type` enum('kayak','climb','bike') NOT NULL,
  `author_name` varchar(100) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `travelog_comments`
--

INSERT INTO `travelog_comments` (`id`, `story_type`, `author_name`, `comment_text`, `created_at`, `email`, `is_approved`) VALUES
(1, 'kayak', 'Nizched', 'SQL Test', '2025-05-22 06:28:55', 'nizched@gmail.com', 1),
(2, 'kayak', 'Nizched', 'test 2', '2025-05-22 06:31:05', 'nizched@gmail.com', 1),
(3, 'kayak', 'Nizched', 'HAHAHAHAHa', '2025-05-22 06:44:22', NULL, 1),
(4, 'climb', 'Merry32', 'Hello Sir Noel This is Final  Project ', '2025-05-22 06:49:04', NULL, 1),
(5, 'bike', 'Merry32', 'Tung Tung Sahuur!!!', '2025-05-22 06:50:06', NULL, 1),
(6, 'kayak', 'Merry32', 'lois pogi', '2025-05-22 06:57:05', NULL, 1),
(7, 'kayak', 'Merry32', 'Hello Raph!!!!', '2025-05-23 06:38:04', NULL, 1),
(8, 'kayak', 'Kovac32', 'asdf', '2025-05-23 07:47:31', 'kovac.milize696@gmail.com', 0);

-- --------------------------------------------------------

--
-- Table structure for table `trip_plans`
--

CREATE TABLE `trip_plans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `activities` text NOT NULL,
  `preferred_dates` date DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `group_size` int(11) DEFAULT NULL,
  `experience_level` varchar(50) DEFAULT NULL,
  `special_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trip_plans`
--

INSERT INTO `trip_plans` (`id`, `user_id`, `city`, `country`, `activities`, `preferred_dates`, `duration`, `group_size`, `experience_level`, `special_notes`, `created_at`) VALUES
(7, 7, 'Zabaykalsky Krai', 'Russia', 'rock-climbing', '2025-05-22', 'week', 3, 'intermediate', '13', '2025-05-22 06:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `birthday` date NOT NULL,
  `contact_type` enum('email','phone') NOT NULL,
  `contact_info` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `failed_attempts` int(11) DEFAULT 0,
  `lockout_time` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `birthday`, `contact_type`, `contact_info`, `username`, `password`, `failed_attempts`, `lockout_time`, `created_at`) VALUES
(6, 'Nizched', '2004-03-18', 'email', 'nizched@gmail.com', 'Nizched', '$2y$10$koUgjoHffaIs3xaokZueXuffk6h/eUNd.5LI7ic2X1P.t02JxiL0e', 0, 0, '2025-05-18 05:08:34'),
(7, 'Merry Sister', '2003-05-21', 'email', 'sistermerrynerlyn@gmail.com', 'Merry32', '$2y$10$RDeNVSu2rQ9MEhkpFbRPlesnX6mvjWDObwQV94gb7BXDCQO5Mnn/O', 0, 0, '2025-05-19 06:52:55'),
(8, 'Erlin Sister', '1975-12-20', 'email', 'erlindamanzande17@gmail.com', 'Erlin32', '$2y$10$lhGmm4XCUQzwrQYHe6lid.CR198/0H7rnowhnirU4YYCSktt6q0Q2', 0, 0, '2025-05-19 08:01:30'),
(9, 'Kovac Milize', '2004-02-02', 'email', 'kovac.milize696@gmail.com', 'Kovac32', '$2y$10$YKNBbLtvsGdJVuI7pCciPe8e2HUZUxAguL4ey722WrP2ThKn0XTq.', 0, 0, '2025-05-23 07:26:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `travelog_comments`
--
ALTER TABLE `travelog_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trip_plans`
--
ALTER TABLE `trip_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `unique_contact` (`contact_type`,`contact_info`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `travelog_comments`
--
ALTER TABLE `travelog_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trip_plans`
--
ALTER TABLE `trip_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD CONSTRAINT `reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_plans`
--
ALTER TABLE `trip_plans`
  ADD CONSTRAINT `trip_plans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
