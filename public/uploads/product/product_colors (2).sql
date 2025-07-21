-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2024 at 07:11 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `taponlink`
--

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `name` varchar(1024) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  `order_id` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `extra_price` float(13,2) DEFAULT '0.00',
  `color_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(1025) COLLATE utf8mb4_general_ci NOT NULL,
  `stock_qty` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `name`, `status`, `order_id`, `created_at`, `updated_at`, `extra_price`, `color_code`, `image`, `stock_qty`) VALUES
(1, 1, 'Orange', 1, 1, '2024-11-27 23:25:59', '2024-12-01 06:05:55', 50.00, '#d06916', 'uploads/product/orange_dummy_600x500_ffffff_orange-674c512383b74.png', 50),
(4, 1, 'Blue', 1, 2, '2024-11-28 00:15:26', '2024-12-01 06:06:04', 500.00, '#1b3cde', 'uploads/product/blue_dummy_600x500_ffffff_503cc1-674c512cdc252.png', 50),
(5, 4, 'Sky Blue', 1, 1, '2024-11-28 02:38:28', '2024-12-02 00:57:55', 44.00, '#8aaaea', 'uploads/product/dummy_600x500_ffffff_19a5b5-674d5a735bd1c.png', 44),
(6, 4, 'Violet', 1, 6, '2024-11-28 02:39:42', '2024-12-02 00:58:34', 66.00, '#4e19e1', 'uploads/product/violet_600x500_ffffff_6544bf-674d5a9ad002d.png', 66),
(7, 1, 'Green', 1, 5, '2024-11-28 03:37:37', '2024-12-01 06:06:28', 77.00, '#47d709', 'uploads/product/green_dummy_600x500_ffffff_green-674c51447091c.png', 77),
(8, 5, 'Black', 1, 1, '2024-11-29 23:34:46', '2024-12-02 01:07:08', 45.00, '#000000', 'uploads/product/black_dummy_600x500_ffffff_cf-674d5c9c7f21c.png', 50),
(9, 5, 'Red', 1, 3, '2024-11-29 23:35:17', '2024-12-02 01:07:23', 50.00, '#c01b4d', 'uploads/product/red_dummy_600x500_ffffff_e0335e-674d5cab64923.png', 40),
(10, 5, 'Blue', 1, 3, '2024-11-29 23:35:51', '2024-12-02 01:07:35', 55.00, '#164cca', 'uploads/product/blue_dummy_600x500_ffffff_503cc1-674d5cb7342dc.png', 20),
(11, 6, 'Black', 1, 4, '2024-11-29 23:36:38', '2024-12-02 00:59:18', 35.00, '#000000', 'uploads/product/black_dummy_600x500_ffffff_cf-674d5ac64bfe5.png', 20),
(12, 6, 'Yellow', 1, 5, '2024-11-29 23:37:30', '2024-12-02 00:59:30', 566.00, '#f2f609', 'uploads/product/yellow_dummy_600x500_black_yellow-674d5ad25f02a.png', 30),
(13, 6, 'Violet', 1, 3, '2024-11-29 23:38:07', '2024-12-02 00:59:07', 45.00, '#402dd2', 'uploads/product/violet_600x500_ffffff_6544bf-674d5abbd41ee.png', 55),
(14, 1, 'Neon Green', 1, 4, '2024-11-29 23:40:18', '2024-12-01 06:06:15', 4000.00, '#9bcf2a', 'uploads/product/neon_green_dummy_600x500_000000_a5e00f-674c513738ba6.png', 5),
(15, 1, 'Neon Red', 1, 5, '2024-11-29 23:40:59', '2024-12-01 06:06:53', 6000.00, '#f46262', 'uploads/product/red_dummy_600x500_ffffff_e0335e-674c515de3de0.png', 8),
(16, 8, 'Crimson red', 1, 4, '2024-12-01 06:00:03', '2024-12-01 23:46:26', 50.00, '#e91c1c', 'uploads/product/1733054403-red_dummy_600x500_ffffff_e0335e.png', 54);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
