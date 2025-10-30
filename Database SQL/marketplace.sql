-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2024 at 06:09 AM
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
-- Database: `marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `name`, `address`, `phone`, `total_amount`, `status`, `created_at`) VALUES
(1, 1, 'ssdas', 'sadads', '1233', 0.00, 'pending', '2024-12-09 12:34:51'),
(2, 1, 'ssdas', 'sadads', '1233', 0.00, 'pending', '2024-12-09 12:36:16'),
(3, 1, 'ssdas', 'sadadsd', '213132', 6684010.00, 'pending', '2024-12-09 12:36:41'),
(4, 1, 'ssdas', 'sadadsd', '213132', 0.00, 'pending', '2024-12-09 12:37:52'),
(5, 1, 'asdasd', '1231', 'asdads', 99999999.99, 'pending', '2024-12-09 12:39:07'),
(6, 1, 'sadasd', 'sadjjasdaw e', '123123123', 99999999.99, 'pending', '2024-12-09 12:39:42'),
(7, 1, 'ss', 'sss', '123', 350000.00, 'pending', '2024-12-09 12:41:12'),
(8, 1, 'ss', 'ss', 'ss', 99999999.99, 'pending', '2024-12-09 12:41:36'),
(9, 1, 'ssdas', 'sdasad', '123123', 26850000.00, 'pending', '2024-12-09 13:16:47'),
(10, 1, 'ada', 'sada', '123213', 26850000.00, 'pending', '2024-12-09 15:22:14'),
(11, 1, 'dsda', '1231', '213123', 350000.00, 'pending', '2024-12-10 03:10:51'),
(12, 1, 'jjj', 'hhhh', '22', 1000000.00, 'pending', '2024-12-10 03:11:28'),
(13, 1, 'mm', 'lllll', '0000', 1000000.00, 'pending', '2024-12-10 04:09:53'),
(14, 1, 'Meldean Jonathan', 'UMN', '081944999500', 1000000.00, 'pending', '2024-12-10 12:25:02'),
(15, 1, 'Dena', 'yyy', '123123', 35000000.00, 'pending', '2024-12-10 12:27:15'),
(16, 1, 'ss', 'ss', '123', 1000000.00, 'pending', '2024-12-10 12:27:40'),
(17, 1, 'sde', '123', '132', 26500000.00, 'pending', '2024-12-10 12:28:38'),
(18, 1, 'Dena', 'Griya Dadap', '081944999500', 26500000.00, 'pending', '2024-12-10 12:31:10'),
(19, 1, 'Dena', 'Griya Dadap', '081944999500', 0.00, 'pending', '2024-12-10 12:31:59'),
(20, 1, 'Dena', 'Griya Dadap', '081944999500', 0.00, 'pending', '2024-12-10 12:32:16'),
(22, 1, 'Meldean Jonathan', 'Griya Dadap', '081944999500', 69434000.00, 'pending', '2024-12-10 12:51:35'),
(23, 1, 'Dena', 'ddd', '111', 35000000.00, 'pending', '2024-12-10 13:20:11'),
(24, 1, 'ssdas', 'sss', '112233', 250000.00, 'pending', '2024-12-10 13:21:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Available','Sold') NOT NULL,
  `seller_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password`, `address`, `phone`) VALUES
(1, 'Juanito', 'Arvin', 'juanito@marketplace.com', 'password123', '123 Main St, City, Country', '123-456-7890'),
(2, 'Jonathan', 'Sutandi', 'jonathan@marketplace.com', 'password123', '456 Elm St, City, Country', '123-555-7890'),
(3, 'Darren', 'Chikal Setiawan', 'darren@marketplace.com', 'password123', '789 Oak St, City, Country', '123-666-7890'),
(4, 'Meldean', 'Jonathan', 'meldean@marketplace.com', 'password123', '321 Pine St, City, Country', '123-777-7890'),
(5, 'Reva', 'Fakhrana Athira', 'reva@marketplace.com', 'password123', '654 Maple St, City, Country', '123-888-7890'),
(6, 'Ronald', 'Ramlian', 'ronald@marketplace.com', 'password123', '987 Birch St, City, Country', '123-999-7890'),
(7, 'Vinny', 'Gitawa', 'vinny@marketplace.com', 'password123', '111 Cedar St, City, Country', '123-444-7890'),
(8, 'Calvin', 'Yoananda', 'calvin@marketplace.com', 'password123', '222 Oakwood St, City, Country', '123-333-7890');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `order_items_ibfk_2` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
