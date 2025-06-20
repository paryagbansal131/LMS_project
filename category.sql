-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2025 at 12:55 PM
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
-- Database: `lms_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `sub_category` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `parent_id` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `sub_category`, `link`, `icon`, `parent_id`, `updated_at`) VALUES
(1, 'cat1', NULL, NULL, ' ri-home-4-line', NULL, '2025-06-20 10:16:04'),
(2, 'cat2', '1', NULL, ' ri-home-4-line', '14', '2025-06-20 06:46:41'),
(3, 'cat31', '1', NULL, ' ri-home-4-line', '1', '2025-06-20 10:16:06'),
(7, 'cat test', '0', NULL, NULL, NULL, '2025-06-19 08:09:07'),
(9, 'cat32', '0', NULL, ' ri-home-4-line', NULL, '2025-06-20 10:16:08'),
(13, 'catt', '0', NULL, NULL, NULL, '2025-06-19 08:12:09'),
(14, 'home Select', '0', NULL, ' ri-home-4-line', NULL, '2025-06-20 10:12:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
