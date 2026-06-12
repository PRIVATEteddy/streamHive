-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2026 at 11:38 PM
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
-- Database: `corn-hivedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `Id` int(10) UNSIGNED NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`Id`, `Name`) VALUES
(1, 'Gaming'),
(3, 'Music'),
(2, 'School');

-- --------------------------------------------------------

--
-- Table structure for table `commentlikes`
--

CREATE TABLE `commentlikes` (
  `User_id` int(10) UNSIGNED NOT NULL,
  `Comment_id` int(10) UNSIGNED NOT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commentlikes`
--

INSERT INTO `commentlikes` (`User_id`, `Comment_id`, `Created_at`) VALUES
(17, 1, '2026-06-12 13:18:37'),
(17, 2, '2026-06-12 13:18:45');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `Id` int(10) UNSIGNED NOT NULL,
  `User_id` int(10) UNSIGNED NOT NULL,
  `Video_id` int(10) UNSIGNED NOT NULL,
  `Content` text NOT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`Id`, `User_id`, `Video_id`, `Content`, `Created_at`) VALUES
(1, 17, 2, 'dada', '2026-06-11 21:23:45'),
(2, 17, 1, 'dsczxc', '2026-06-11 23:31:58'),
(3, 17, 2, 'comment test', '2026-06-12 13:18:52');

-- --------------------------------------------------------

--
-- Table structure for table `passwordresets`
--

CREATE TABLE `passwordresets` (
  `Id` int(10) UNSIGNED NOT NULL,
  `User_id` int(10) UNSIGNED NOT NULL,
  `Token` varchar(255) NOT NULL,
  `Expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `Id` int(10) UNSIGNED NOT NULL,
  `Subscriber_id` int(10) UNSIGNED NOT NULL,
  `Channel_id` int(10) UNSIGNED NOT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(10) UNSIGNED NOT NULL,
  `Email` varchar(255) NOT NULL,
  `UserPassword` varchar(255) NOT NULL,
  `Role` enum('user','admin') DEFAULT 'user',
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `Email`, `UserPassword`, `Role`, `Created_at`) VALUES
(1, '', '', 'user', '2026-05-21 09:01:43'),
(10, 'hallo.@gmail.com', 'Hallo', 'user', '2026-05-21 09:15:27'),
(12, 'Mike@gmail.com', '$2y$10$JVmZPYuvzNIzDSA..qF6e.rx4SvjTe7M1We81KwEgs20bwQd5Qf9m', 'user', '2026-05-21 09:20:13'),
(17, 'mike123@gmail.com', '$2y$10$o9W/0XEBLvaDI9oWF91ikuUz5FPjm6qb8j1upECGpPrm9pOMv9I2G', 'user', '2026-05-27 12:34:12'),
(23, 'henk@gmail.com', '$2y$10$ggx/AnvvFgXhJmHY/qWQEOIJHvWcGRMBPf8x16c37IxKM2wpTjmWC', 'user', '2026-06-03 12:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `videocategory`
--

CREATE TABLE `videocategory` (
  `Video_id` int(10) UNSIGNED NOT NULL,
  `Category_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videocategory`
--

INSERT INTO `videocategory` (`Video_id`, `Category_id`) VALUES
(1, 1),
(2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `videolikes`
--

CREATE TABLE `videolikes` (
  `User_id` int(10) UNSIGNED NOT NULL,
  `Video_id` int(10) UNSIGNED NOT NULL,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videolikes`
--

INSERT INTO `videolikes` (`User_id`, `Video_id`, `Created_at`) VALUES
(17, 1, '2026-06-11 21:44:49'),
(17, 2, '2026-06-11 21:44:35');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `Id` int(10) UNSIGNED NOT NULL,
  `User_id` int(10) UNSIGNED NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Filename` varchar(255) NOT NULL,
  `VideoViews` int(10) UNSIGNED DEFAULT 0,
  `Created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`Id`, `User_id`, `Title`, `Description`, `Filename`, `VideoViews`, `Created_at`) VALUES
(1, 1, 'dada', 'dada', '1781100630_js_week_5.mp4', 0, '2026-06-10 16:10:30'),
(2, 17, 'da', 'dada', '1781161038_js week 5.mp4', 0, '2026-06-11 08:57:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Name` (`Name`);

--
-- Indexes for table `commentlikes`
--
ALTER TABLE `commentlikes`
  ADD PRIMARY KEY (`User_id`,`Comment_id`),
  ADD KEY `Comment_id` (`Comment_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `User_id` (`User_id`),
  ADD KEY `Video_id` (`Video_id`);

--
-- Indexes for table `passwordresets`
--
ALTER TABLE `passwordresets`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Token` (`Token`),
  ADD KEY `User_id` (`User_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Subscriber_id` (`Subscriber_id`,`Channel_id`),
  ADD KEY `Channel_id` (`Channel_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `videocategory`
--
ALTER TABLE `videocategory`
  ADD PRIMARY KEY (`Video_id`,`Category_id`),
  ADD KEY `Category_id` (`Category_id`);

--
-- Indexes for table `videolikes`
--
ALTER TABLE `videolikes`
  ADD PRIMARY KEY (`User_id`,`Video_id`),
  ADD KEY `Video_id` (`Video_id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `User_id` (`User_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `passwordresets`
--
ALTER TABLE `passwordresets`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `Id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commentlikes`
--
ALTER TABLE `commentlikes`
  ADD CONSTRAINT `commentlikes_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `users` (`Id`),
  ADD CONSTRAINT `commentlikes_ibfk_2` FOREIGN KEY (`Comment_id`) REFERENCES `comments` (`Id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `users` (`Id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`Video_id`) REFERENCES `videos` (`Id`);

--
-- Constraints for table `passwordresets`
--
ALTER TABLE `passwordresets`
  ADD CONSTRAINT `passwordresets_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `users` (`Id`);

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`Subscriber_id`) REFERENCES `users` (`Id`),
  ADD CONSTRAINT `subscriptions_ibfk_2` FOREIGN KEY (`Channel_id`) REFERENCES `users` (`Id`);

--
-- Constraints for table `videocategory`
--
ALTER TABLE `videocategory`
  ADD CONSTRAINT `videocategory_ibfk_1` FOREIGN KEY (`Video_id`) REFERENCES `videos` (`Id`),
  ADD CONSTRAINT `videocategory_ibfk_2` FOREIGN KEY (`Category_id`) REFERENCES `categories` (`Id`);

--
-- Constraints for table `videolikes`
--
ALTER TABLE `videolikes`
  ADD CONSTRAINT `videolikes_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `users` (`Id`),
  ADD CONSTRAINT `videolikes_ibfk_2` FOREIGN KEY (`Video_id`) REFERENCES `videos` (`Id`);

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `users` (`Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
