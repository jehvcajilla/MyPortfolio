-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 04:24 PM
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
-- Database: `booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `arrival_date` date NOT NULL,
  `departure_date` date NOT NULL,
  `total_guests` int(11) NOT NULL,
  `total_rooms` int(11) NOT NULL,
  `accommodation_type` varchar(100) DEFAULT 'No preference',
  `additional_requirements` text DEFAULT NULL,
  `primary_guest_name` varchar(150) NOT NULL,
  `email_address` varchar(150) NOT NULL,
  `contact_number` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `arrival_date`, `departure_date`, `total_guests`, `total_rooms`, `accommodation_type`, `additional_requirements`, `primary_guest_name`, `email_address`, `contact_number`, `created_at`) VALUES
(1, '2025-12-11', '2025-12-18', 1, 1, '0', 'none', 'jehv', 'jehv@gmail.com', '12', '2025-12-04 06:43:02'),
(2, '2025-12-24', '2025-12-30', 2, 1, '0', 'one old lady and one grandchild', 'venkyle', 'venkyle@gmail.com', '12765356', '2025-12-10 06:20:26'),
(3, '2026-01-10', '2026-01-15', 4, 2, '0', 'none', 'Jessel', 'jessel@gmail.com', '1236752', '2025-12-10 06:26:14'),
(4, '2025-12-18', '2025-12-11', 1, 1, '0', 'extra bed', 'Brian', 'brian@gmail.com', '123456', '2025-12-10 06:33:14'),
(5, '2025-12-18', '2025-12-11', 1, 1, '0', 'extra bed', 'Brian', 'brian@gmail.com', '123456', '2025-12-10 07:03:47'),
(6, '2025-12-11', '2025-12-19', 4, 3, '0', '', 'Jan-ridge', 'jan-ridge@gmail.com', '12847635', '2025-12-10 07:12:26'),
(7, '2025-12-30', '2025-12-22', 2, 1, '0', '', 'Trixy', 'trixy@gmail.com', '1237604986', '2025-12-10 07:13:02'),
(8, '2025-12-31', '2026-01-09', 1, 1, '0', '', 'Kenji', 'kenji@gmail.com', '3879734', '2025-12-10 07:15:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
