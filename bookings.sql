-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 04:44 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `room207_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `booking_code` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `people` int(11) NOT NULL DEFAULT 1,
  `purpose` text NOT NULL,
  `additional_details` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `admin_remark` text DEFAULT NULL,
  `tracking_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `computer_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_code`, `student_id`, `fullname`, `department`, `email`, `booking_date`, `start_time`, `end_time`, `people`, `purpose`, `additional_details`, `status`, `admin_remark`, `tracking_token`, `created_at`, `updated_at`, `computer_no`) VALUES
(9, '207-20261215-FF5B19', '116610206876', 'phattarathida', 'Liit', 'pinjieamphutsar@gmail.com', '2027-01-09', '15:01:00', '16:02:00', 8, 'work', NULL, 'Approved', '', '248e12f0dea442e50245c3bf011dad30e9fb82f04733a243aba5b4abdf73826b', '2026-12-15 07:00:56', '2026-12-15 07:10:01', NULL),
(10, '207-20261215-F3703C', '116610206876', 'phattarathida', 'liit', 'pinjieamphutsar@gmail.com', '2027-01-09', '16:41:00', '18:43:00', 1, 'work', NULL, 'Rejected', '', '84d3c34fd6b86756aa1bb5b165dd905d22c4a5b646c805fc7d16c7bc7c9d4c24', '2026-12-15 07:40:08', '2026-12-15 07:40:43', NULL),
(11, '207-20261217-6B6311', '116610206876', 'phattarathida', 'liit', 'pinjieamphutsar@gmail.com', '2026-12-24', '12:19:00', '14:22:00', 1, 'konbib', NULL, 'Approved', '', '003271559a29b0d11940eca861d3006fa3a40e8f07ddef099e8df6caf67b5418', '2026-12-17 02:17:14', '2026-12-17 02:44:44', 1),
(12, '207-20261217-055CE7', '116610206876', 'phattarathida', 'liit', 'pinjieamphutsar@gmail.com', '2026-12-22', '12:50:00', '14:52:00', 4, 'าืกอจหริ', NULL, 'Rejected', 'เต็ม', 'a8b8e662df1d7a74674811b45b47b9776fb9c2c011a646bcb84c8ced3c51390b', '2026-12-17 02:47:37', '2026-12-17 02:51:31', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `idx_booking_date` (`booking_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
