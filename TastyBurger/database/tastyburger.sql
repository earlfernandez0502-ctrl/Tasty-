-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 01:39 AM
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
-- Database: `tastyburger`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `items` text NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT '''pending'''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `items`, `total`, `payment_method`, `created_at`, `status`) VALUES
(17, 'clarencesales', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120}]', 120, 'Cash on Delivery', '2025-11-26 03:32:23', '\'pending\''),
(18, 'clarencesales', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120}]', 120, 'Cash on Delivery', '2025-11-28 15:00:06', 'Completed'),
(19, 'earl', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120},{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150}]', 270, 'Cash on Delivery', '2025-11-26 23:51:15', 'Completed'),
(20, 'earl', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120},{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150}]', 270, 'Cash on Delivery', '2025-11-26 23:51:13', 'Completed'),
(21, 'earl', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120},{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150},{\"name\":\"Pepperoni Pizza\",\"qty\":1,\"price\":250,\"subtotal\":250}]', 520, 'Cash on Delivery', '2025-11-27 10:39:07', 'Completed'),
(22, 'earl', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120},{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150},{\"name\":\"Pepperoni Pizza\",\"qty\":1,\"price\":250,\"subtotal\":250}]', 520, 'GCash', '2025-11-27 10:39:05', 'Completed'),
(23, 'earl', '[{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120},{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150}]', 270, 'Cash on Delivery', '2025-11-28 15:00:00', 'Completed'),
(24, 'earl', '[{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150},{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120}]', 270, 'Cash on Delivery', '2025-12-04 23:28:40', '\'pending\''),
(25, 'earl', '[{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150},{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120}]', 270, 'GCash', '2025-12-04 23:28:44', '\'pending\''),
(26, 'earl', '[{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150},{\"name\":\"Classic Burger\",\"qty\":1,\"price\":120,\"subtotal\":120}]', 270, 'GCash', '2025-12-04 23:28:50', '\'pending\''),
(27, 'earl', '[{\"name\":\"Cheese Burger\",\"qty\":1,\"price\":150,\"subtotal\":150}]', 150, 'GCash', '2025-12-04 23:31:18', '\'pending\'');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `phone`, `role`, `email`) VALUES
(18, 'catherine', '$2y$10$U3Qx52.KteA188VsCpUn0.SJqcxY06.t0iJS2qnluiljhJqclbVqe', '', 'admin', ''),
(39, 'earl', '$2y$10$TBHrp5qh1/EIMCnFE7Ov8u0dYW5m0JBtBKsLyhTBGZvMeV4M8SIzW', '09750337789', 'user', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
