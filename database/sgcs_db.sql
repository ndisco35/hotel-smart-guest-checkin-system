-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 10:10 AM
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
-- Database: `sgcs_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `checkin_tb`
--

CREATE TABLE `checkin_tb` (
  `id` int(55) NOT NULL,
  `Guest_name` varchar(100) NOT NULL,
  `Occupant` int(55) NOT NULL,
  `Room` varchar(15) NOT NULL,
  `Duration` int(30) NOT NULL,
  `Bill` int(200) NOT NULL,
  `Checkin_date` varchar(60) NOT NULL,
  `Receptionist` varchar(100) NOT NULL,
  `Status` varchar(100) NOT NULL,
  `Checkout_id` varchar(100) NOT NULL,
  `Checkout_date` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `earnings`
--

CREATE TABLE `earnings` (
  `id` int(55) NOT NULL,
  `Checkin_id` varchar(255) NOT NULL,
  `Checkin_date` text NOT NULL,
  `Bill` int(200) NOT NULL,
  `Receptionist` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms_tb`
--

CREATE TABLE `rooms_tb` (
  `id` int(255) NOT NULL,
  `Room_num` varchar(255) NOT NULL,
  `Room_type` varchar(300) NOT NULL,
  `Price` int(200) NOT NULL,
  `Status` varchar(55) NOT NULL,
  `Reg_date` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_tb`
--

INSERT INTO `rooms_tb` (`id`, `Room_num`, `Room_type`, `Price`, `Status`, `Reg_date`) VALUES
(1, 'RM 003', 'REGULAR', 10000, 'available', '2025-12-05'),
(2, 'RM 001', 'REGULAR', 10000, 'available', '2025-12-05'),
(3, 'RM 002', 'SUIT', 15000, 'available', '2025-12-05'),
(4, 'RM 005', 'REGULAR', 15000, 'available', '2025-12-05'),
(5, 'RM 007', 'REGULAR', 15000, 'available', '2025-12-05'),
(6, 'RM 008', 'VIP', 50000, 'available', '2025-12-05'),
(7, 'RM 015', 'REGULAR', 50000, 'occupied', '2025-12-05'),
(8, 'RM 012', 'REGULAR', 50000, 'available', '2025-12-05'),
(9, 'RM 013', 'REGULAR', 50000, 'available', '2025-12-05'),
(10, 'RM 015', 'REGULAR', 50000, 'occupied', '2025-12-05');

-- --------------------------------------------------------

--
-- Table structure for table `timebook`
--

CREATE TABLE `timebook` (
  `id` int(55) NOT NULL,
  `Receptionist` varchar(255) NOT NULL,
  `Sign_inTime` varchar(100) NOT NULL,
  `Sign_outTime` varchar(100) NOT NULL,
  `Comment` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `FullName` varchar(255) NOT NULL,
  `Gender` varchar(55) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(400) NOT NULL,
  `Role` varchar(100) NOT NULL,
  `Reg_date` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `FullName`, `Gender`, `Username`, `Password`, `Role`, `Reg_date`) VALUES
(1, 'Angela Larry', 'Female', 'angel25', '1234566', 'Admin', '2025-12-03'),
(2, 'Uduak johnson', 'Female', 'udy34', '13455364', 'Receptionist', '2025-12-03'),
(5, 'Angela Ime', 'Female', 'agel35', 'gbyhnyny', 'Admin', '2025-12-04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `checkin_tb`
--
ALTER TABLE `checkin_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `earnings`
--
ALTER TABLE `earnings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms_tb`
--
ALTER TABLE `rooms_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timebook`
--
ALTER TABLE `timebook`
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
-- AUTO_INCREMENT for table `checkin_tb`
--
ALTER TABLE `checkin_tb`
  MODIFY `id` int(55) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `earnings`
--
ALTER TABLE `earnings`
  MODIFY `id` int(55) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms_tb`
--
ALTER TABLE `rooms_tb`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `timebook`
--
ALTER TABLE `timebook`
  MODIFY `id` int(55) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
