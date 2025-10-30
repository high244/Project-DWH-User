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
-- Database: `clush`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `text`, `created_at`) VALUES
(4, 'Berita Pemadaman Lampu Di Blok Magnolia', 'Akan ada pemadaman lampu di jam 20.00 WIB nanti malam', '2024-12-09 14:14:10'),
(6, 'Dena', 'Hi ini dena', '2024-12-09 14:20:10'),
(7, 'hai bang', 'testing', '2024-12-09 14:48:01'),
(8, 'bang', 'bang', '2024-12-09 14:48:15'),
(11, 'Update 10 December 2024', 'Ada kecelakaan disekitar daerah Gading Serpong. Dimohon untuk tetap hati hati Residents !\r\n- Denaaa', '2024-12-10 02:50:47');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_price` int(200) NOT NULL,
  `product_description` varchar(500) NOT NULL,
  `product_image` varchar(200) NOT NULL,
  `seller_name` varchar(100) NOT NULL,
  `seller_phone` varchar(20) NOT NULL,
  `seller_accountnum` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `product_price`, `product_description`, `product_image`, `seller_name`, `seller_phone`, `seller_accountnum`) VALUES
(1, 'Kasur Lipat', 400000, 'Kondisi bagus, pemakaian sekitar 3 bulan', 'uploads/kasur-lipat-size-80-90-1.jpg', 'Renhardi', '0862671783982', '8672727872'),
(2, 'Kursi Gaming', 800000, 'Pemakaian sekitar 4 bulan', 'uploads/images.jpeg', 'Farah', '086177273882', '7271627871'),
(3, 'Jam Rolex KW Super', 1500000, 'Kw Super kualitas seperti original', 'uploads/Rolex Submariner.jpg', 'Agus ', '083727718338', '7287372871'),
(4, 'Kipas Angin Xiomi', 700000, 'Kipas bladeless merk xiomi', 'uploads/id-11134201-7r98u-lnnvkhgew5h6da.jpeg', 'Gunadi ', '08272782001', '7218237837');

-- --------------------------------------------------------

--
-- Table structure for table `userdata`
--

CREATE TABLE `userdata` (
  `id` int(11) NOT NULL,
  `username` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `bio` varchar(500) NOT NULL,
  `profile_pic` varchar(500) NOT NULL,
  `status` enum('lessee','owner') DEFAULT 'lessee',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userdata`
--

INSERT INTO `userdata` (`id`, `username`, `email`, `password`, `bio`, `profile_pic`, `status`, `created_at`) VALUES
(1, 'Juanito', 'juanitoarvn@gmail.com', '12345', '', 'uploads/WIN_20231021_15_34_49_Pro.jpg', 'owner', '2024-12-12 16:48:24'),
(2, 'deankebo', 'deankebo@gmail.com', 'aaa', '', '', 'owner', '2024-12-10 02:00:11'),
(4, 'cluster_admin_1', 'admin_cluster@gmail.com', '12345', '', '', 'owner', '2024-12-10 02:00:11'),
(5, 'Jonathan', 'jonathansutandi@gmail.com', '12345', '', '', 'owner', '2024-12-10 02:00:11'),
(10, 'den', 'malden@gmail.com', '123', '', '', 'owner', '2024-12-10 02:00:11'),
(11, 'Meld', 'dendena@gmail.com', '123', 'Hai gw jawur', 'uploads/Screenshot 2024-03-06 164515.png', 'owner', '2024-12-10 13:25:21'),
(12, 'Den', 'dendenden@gmail.com', '$2y$10$R6owgUf8LCnJ1y9EfjMDie0VXzhq31Pl1EH4Ae', '', '', 'owner', '2024-12-10 02:46:11'),
(13, 'de', 'g@gmail.com', '$2y$10$1eAAAzVdwCpeU5snhG/AQ.M4hTIyJ1WUbUboaM', '', '', 'lessee', '2024-12-10 02:46:00'),
(16, 'chikal', 'chikal@gmail.com', '123', '', '', 'owner', '2024-12-09 20:47:12'),
(17, 'Meldean Jonathan', 'imeldean@gmail.com', '112233', 'Halo, Aku Manusia', 'uploads/Screenshot 2024-03-04 212247.png', 'lessee', '2024-12-10 06:32:17'),
(18, 'wilsen', 'wilsen@gmail.com', 'jawa', 'memek ayam', 'uploads/Chikal.jpg', 'owner', '2024-12-10 13:25:30'),
(19, 'Meldena', 'danu@gmail.com', '123123', '', '', 'lessee', '2024-12-10 07:14:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `userdata`
--
ALTER TABLE `userdata`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_UNIQUE` (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `userdata`
--
ALTER TABLE `userdata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
