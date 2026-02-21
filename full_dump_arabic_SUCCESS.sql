SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `movements`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `companies`;
DROP TABLE IF EXISTS `users`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2026 at 06:35 PM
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
-- Database: `zamzam_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `created_at`) VALUES
(13, 'Perfect', '2026-02-06 15:10:59'),
(14, 'Golf', '2026-02-06 16:14:14'),
(15, 'zmzm', '2026-02-06 17:16:08'),
(16, 'ظٹظˆط¯ ظ„ط§ظ…', '2026-02-06 17:16:29'),
(17, 'ط´ظ†ظٹظپ ط§ظ„ط¹ط§ط¯ظٹ', '2026-02-06 17:16:38'),
(18, 'ط´ظ†ظٹظپ ط§ظƒط³ط¨ظˆ', '2026-02-06 17:16:48'),
(19, 'ط±ط§ظ…ظٹ ظ„ظٹظپظٹ', '2026-02-06 17:16:58'),
(20, 'طھط§ط±ط§', '2026-02-06 17:17:09'),
(21, 'ط§ظٹظپظ„ ظ‡ظˆظ… ظƒظ„ظٹظ†', '2026-02-06 17:17:19'),
(22, 'ط§ظˆط±ط´ظ†ظٹ', '2026-02-06 17:17:29'),
(23, 'ط´ط§ظٹظ†ظٹ', '2026-02-06 17:17:39'),
(24, 'ط³ط§ظ‡ط± ط§ط¨ظˆ ظˆط±ط¯ط©', '2026-02-06 17:17:48'),
(25, 'ظ…ظˆط´ظ„ط§ظ…', '2026-02-06 17:18:00'),
(26, 'ط§ظٹط´ط± ط¨طھط³ط§ط¯', '2026-02-06 17:18:09'),
(27, 'ط´ظ… طھظˆظپ', '2026-02-06 17:18:18'),
(28, 'طµظˆط§ظپط·ط©', '2026-02-06 17:18:25'),
(29, 'ط§ظ„ط¹ظˆط¯ط© ط¬ط±ظˆط¨', '2026-02-06 17:18:33'),
(30, 'طµط§ظ„ط­ ظ†ظˆط§ط¨ظٹطھ', '2026-02-06 17:18:40'),
(32, 'smart', '2026-02-08 18:04:44');

-- --------------------------------------------------------

--
-- Table structure for table `movements`
--

CREATE TABLE `movements` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `movement_type` enum('add','withdraw','edit') NOT NULL,
  `quantity` int(11) NOT NULL,
  `previous_quantity` int(11) DEFAULT NULL,
  `new_quantity` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movements`
--

INSERT INTO `movements` (`id`, `product_id`, `movement_type`, `quantity`, `previous_quantity`, `new_quantity`, `notes`, `created_at`) VALUES
(2, 2, 'add', 40000, NULL, 40000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-06 15:28:08'),
(3, 2, 'withdraw', 100, 40000, 39900, '', '2026-02-06 15:31:26'),
(4, 2, 'withdraw', 15000, 39900, 24900, '', '2026-02-06 15:32:47'),
(5, 2, 'withdraw', 20000, 24900, 4900, '', '2026-02-06 15:33:16'),
(6, 2, 'withdraw', 4000, 4900, 900, '', '2026-02-06 15:33:41'),
(9, 5, 'add', 8000, NULL, 8000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-06 17:34:43'),
(13, 10, 'add', 50000, NULL, 50000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 06:42:01'),
(14, 11, 'add', 5000, NULL, 5000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 06:47:23'),
(15, 12, 'add', 5000, NULL, 5000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 06:51:48'),
(17, 14, 'add', 5000, NULL, 5000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 06:58:00'),
(18, 15, 'add', 50000, NULL, 50000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 07:02:16'),
(20, 17, 'add', 50000, NULL, 50000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-07 07:07:57'),
(22, 17, 'withdraw', 1000, 48500, 47500, '', '2026-02-07 16:50:40'),
(23, 16, 'add', 1000, 5000, 6000, '', '2026-02-08 07:37:20'),
(24, 16, 'withdraw', 5000, 6000, 1000, '', '2026-02-08 07:37:30'),
(25, 18, 'add', 10000, NULL, 10000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-08 18:09:34'),
(26, 19, 'add', 60000, NULL, 60000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-09 06:10:21'),
(27, 19, 'withdraw', 500, 60000, 59500, '', '2026-02-09 06:55:11'),
(28, 18, 'add', 1500, 10000, 11500, '', '2026-02-09 06:55:34'),
(29, 20, 'add', 60000, NULL, 60000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 06:48:30'),
(30, 22, 'add', 10000, NULL, 10000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:00:54'),
(31, 23, 'add', 10000, NULL, 10000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:07:08'),
(32, 24, 'add', 10000, NULL, 10000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:10:24'),
(33, 25, 'add', 5000, NULL, 5000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:15:52'),
(34, 26, 'add', 15000, NULL, 15000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:20:12'),
(35, 27, 'add', 10000, NULL, 10000, 'ط§ظ„ط±طµظٹط¯ ط§ظ„ط§ظپطھطھط§ط­ظٹ', '2026-02-10 07:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `min_quantity` int(11) DEFAULT 2500,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `barcode`, `company_id`, `image`, `quantity`, `min_quantity`, `created_at`) VALUES
(2, '25/18ظ…ط§ط²ظˆظ† ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '6032', 13, '1770391688_6986088861015.jpeg', 900, 2500, '2026-02-06 15:28:08'),
(5, '65/52ط³ط±ظˆط®طھ ط§ط²ط±ظ‚ ط¹ط¯ط§ط¯ 100 ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7   290103707163', 13, '1770399283_69862633bc3c3.jpeg', 8000, 2500, '2026-02-06 17:34:43'),
(6, '25/35 ط±ظˆظ„ ظ„ط­ظ…ط© 300 ظ†ط§ط´ظپ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7  2901037071700', 13, '1770406480_69864250edddd.jpeg', 50000, 2500, '2026-02-06 19:34:40'),
(10, '90/75 ظƒظˆط­ط§ظپ ط§ط²ط±ظ‚ ط¹ط¯ط§ط¯ 50 ظ†ط§ط´ظپ ط¨ظٹط±ظپظƒطھ/ ط´ظ†ظٹظپ', '7  290103707187', 13, '1770446521_6986deb94540e.jpeg', 50000, 2500, '2026-02-07 06:42:01'),
(11, '90/75 ظƒظˆط­ط§ظپ ط§ط²ط±ظ‚ ط¹ط¯ط§ط¯ 50 ظ†ط§ط´ظپ ط¨ظٹط±ظپظƒطھ/ ط´ظ†ظٹظپ', '7  290103707194', 13, '1770446843_6986dffb43684.jpeg', 5000, 2500, '2026-02-07 06:47:23'),
(12, '65/52 ط³ط±ظˆط®طھ ط§ط²ط±ظ‚ ط¹ط¯ط§ط¯ 50 ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7   290103707200', 13, '1770447108_6986e104df04e.jpeg', 5000, 2500, '2026-02-07 06:51:48'),
(13, '65/52 ط³ط±ظˆط®طھ ط§ط¨ظٹط¶ ط¹ط¯ط§ط¯ 40 ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7   290103707217', 13, '1770447300_6986e1c419015.jpeg', 5000, 2500, '2026-02-07 06:55:00'),
(14, '90/75 ط´ظ†طھط© ط³ظƒظ†ظٹ ط·ط±ظٹ  ط¹ط¯ط§ط¯ 25 ظƒظٹط³ ط¨ظٹط±ظپظƒطھ ط´ظ†ظٹظپ', '7    290103707231', 13, '1770447480_6986e278c4ed1.jpeg', 1000, 2500, '2026-02-07 06:58:00'),
(15, '65/52 ط³ط±ظˆط®طھ ط§ط²ط±ظ‚ ط¹ط¯ط§ط¯ 30 ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7   290103707248', 13, '1770447736_6986e3782a534.jpeg', 50000, 2500, '2026-02-07 07:02:16'),
(16, '90/75 ط´ظ†طھط© ط·ط±ظٹ ط¨ط±طھظ‚ط§ظ„ظٹ ط¹ط¯ط§ط¯ 20 ط¨ظٹط±ظپظƒطھ ط´ظ†ظٹظپ', '7   290103707262', 13, '1770447878_6986e406d00ba.jpeg', 1000, 2500, '2026-02-07 07:04:38'),
(17, '90/75 ط³ط±ظˆط®طھ ط§ط¨ظٹط¶ ط¹ط¯ط§ط¯ 20 ط·ط±ظٹ ط¨ظٹط±ظپظƒطھ /ط´ظ†ظٹظپ', '7    290103707255', 13, '1770448077_6986e4cd39904.jpeg', 50000, 2500, '2026-02-07 07:07:57'),
(18, 'ط£ظƒظٹط§ط³ ظ†ظپط§ظٹط§طھ ظ…ط¹ ط±ط¨ط§ط·  -Smart', '6  253344    003693', 32, '1770574174_6988d15e92bd8.jpeg', 11500, 2500, '2026-02-08 18:09:34'),
(19, 'ط´ظ†طھط© ط³ظ…ط§ط±طھ ط§ظ„ط¨ط±ظٹظ‚ ط´ظپط§ظپ ', '6  253506   160547', 32, '1770617421_69897a4d709c0.jpeg', 59500, 2500, '2026-02-09 06:10:21'),
(20, '1', '6  253506  160578', 32, '1770706110_698ad4be8ad82.jpeg', 60000, 2500, '2026-02-10 06:48:30'),
(21, 'ط§ظƒظٹط§ط³ ط¨ظˆظƒط³ط©  ط³ظ…ط§ط±طھ', '6    253506   160806', 32, '1770706555_698ad67bc1418.jpeg', 0, 2500, '2026-02-10 06:55:55'),
(22, 'ط´ظ†طھط© ط¨ظƒط³ط© ط³ظ…ط§ط±طھ ط§ط³ظˆط¯', '6   253506   160592', 32, '1770706854_698ad7a6cfd8d.jpeg', 10000, 5000, '2026-02-10 07:00:54'),
(23, 'ط´ظ†طھط© ط¨ظƒط³ط© ط³ظ…ط§ط±طھ ط§ط³ظˆط¯', '6   253506    160554', 32, '1770707228_698ad91c80b8c.jpeg', 10000, 2500, '2026-02-10 07:07:08'),
(24, 'ط´ظ†طھط© ظٹظƒط³ط© ط³ظ…ط§ط±طھ ظ…ظ„ظˆظ†', '6   253506  160585', 32, '1770707424_698ad9e0d8b38.jpeg', 10000, 5000, '2026-02-10 07:10:24'),
(25, 'ط£ظƒظٹط§ط³ ط­ظپط¸ ط§ظ„ط·ط¹ط§ظ…   25*35  -ط³ظ…ط§ط±طھ', '6    253506    16444', 32, '1770707752_698adb288b397.jpeg', 5000, 2500, '2026-02-10 07:15:52'),
(26, 'ط£ظƒظٹط§ط³ ظ†ظپظٹط§طھ ط³ظ…ط§ط±طھ   75/90', '6   253804   499141', 32, '1770708012_698adc2c29c8b.jpeg', 15000, 5000, '2026-02-10 07:20:12'),
(27, 'ط£ظƒظٹط§ط³ ظ†ظپط§ظٹط§طھ ط³ظ…ط§ط±طھ 75/90 ', '6   253804   493026', 32, '1770708290_698add423ec47.jpeg', 10000, 2500, '2026-02-10 07:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `role`, `created_at`) VALUES
(1, 'Ibrahim', '$2y$10$saMgllYHhG06hIX.Nb3Y/O6XffMrjDdfCO1v3rmmFkY1KmCPKHC.m', 'ط¥ط¨ط±ط§ظ‡ظٹظ… ظ…ط³ظˆط¯ظ‡', 'admin', '2026-02-06 15:26:11'),
(2, 'User1', '$2y$10$/sy1.WiGresH2P.VLkboeulD.OZzwK4fkfevmB1B7dAaE8chJThr6', 'ظ…ط³طھط®ط¯ظ… ط¹ط§ط¯ظٹ', 'user', '2026-02-06 19:24:47'),
(3, 'zmzm', '$2y$10$8aK2jcOOTZeMCm8nErJiN.9gDRkyPY2VOnt9QMIM/qCnEfABrAKUC', 'ظ…ط³طھط®ط¯ظ… ط¹ط§ط¯ظٹ - ط²ظ…ط²ظ…', 'user', '2026-02-06 19:26:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movements`
--
ALTER TABLE `movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `movements`
--
ALTER TABLE `movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `movements`
--
ALTER TABLE `movements`
  ADD CONSTRAINT `movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
SET FOREIGN_KEY_CHECKS = 1;
