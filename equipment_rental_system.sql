-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 12:54 PM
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
-- Database: `equipment_rental_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `equipment_condition` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `available_quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `category`, `serial_number`, `equipment_condition`, `quantity`, `available_quantity`, `created_at`) VALUES
(1, 'Dell Latitude Laptop', 'Electronics', 'DL1001', 'Good', 9, 9, '2026-04-13 08:11:49'),
(2, 'Canon DSLR Camera', 'Photography', 'CC2001', 'Excellent', 6, 6, '2026-04-13 08:11:49'),
(3, 'Epson Projector', 'Electronics', 'EP3001', 'Good', 4, 4, '2026-04-13 08:11:49'),
(4, 'HP Laser Printer', 'Office Equipment', 'HP4001', 'Fair', 5, 5, '2026-04-13 08:11:49'),
(5, 'GoPro Action Camera', 'Photography', 'GP5001', 'Excellent', 7, 7, '2026-04-13 08:11:49'),
(6, 'Lenovo Tablet', 'Electronics', 'LT6001', 'Good', 9, 9, '2026-04-13 08:11:49');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `rent_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('rented','returned','overdue') DEFAULT 'rented'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `equipment_id`, `rent_date`, `due_date`, `return_date`, `status`) VALUES
(1, 2, 1, '2026-04-01', '2026-04-05', '2026-04-13', 'returned'),
(2, 2, 2, '2026-04-06', '2026-04-12', NULL, 'rented'),
(3, 2, 3, '2026-03-25', '2026-03-30', NULL, 'overdue'),
(4, 2, 4, '2026-04-03', '2026-04-10', '2026-04-09', 'returned'),
(5, 2, 5, '2026-04-05', '2026-04-12', NULL, 'rented'),
(6, 2, 6, '2026-04-06', '2026-04-13', NULL, 'rented'),
(7, 2, 1, '2026-04-13', '2026-04-18', NULL, 'rented'),
(8, 2, 1, '2026-04-13', '2026-04-18', NULL, 'rented'),
(9, 2, 6, '2026-04-13', '2026-04-18', NULL, 'rented'),
(10, 2, 6, '2026-04-13', '2026-04-18', '2026-04-13', 'returned'),
(11, 2, 6, '2026-04-13', '2026-04-18', NULL, 'rented'),
(12, 2, 6, '2026-04-13', '2026-04-18', '2026-04-13', 'returned'),
(13, 2, 6, '2026-04-13', '2026-04-20', '2026-04-13', 'returned'),
(14, 2, 6, '2026-04-13', '2026-04-20', '2026-04-13', 'returned'),
(15, 2, 6, '2026-04-13', '2026-04-20', '2026-04-13', 'returned'),
(16, 2, 6, '2026-04-13', '2026-04-20', NULL, 'rented'),
(17, 2, 6, '2026-04-13', '2026-04-20', '2026-04-13', 'returned');

-- --------------------------------------------------------

--
-- Table structure for table `rental_limits`
--

CREATE TABLE `rental_limits` (
  `id` int(11) NOT NULL,
  `max_items_allowed` int(11) DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@email.com', 'Admin', 'Admin', 'admin', 'active', '2026-04-13 08:11:49'),
(2, 'Oliver Smith', 'oliver.smith@email.com', 'oliver', 'oliver123', 'user', 'active', '2026-04-13 08:11:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `equipment_id` (`equipment_id`);

--
-- Indexes for table `rental_limits`
--
ALTER TABLE `rental_limits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rental_limits`
--
ALTER TABLE `rental_limits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
