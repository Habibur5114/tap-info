-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2024 at 04:40 AM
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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(124) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group_name` varchar(124) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `group_name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin.user.index', 'admin', 'admin', '2023-01-24 01:52:41', '2023-01-24 01:52:41'),
(2, 'admin.user.create', 'admin', 'admin', '2023-01-24 01:52:50', '2023-01-24 01:52:50'),
(3, 'admin.user.edit', 'admin', 'admin', NULL, NULL),
(4, 'admin.user.destroy', 'admin', 'admin', NULL, NULL),
(5, 'admin.cpage.index', 'custom-page', 'admin', NULL, NULL),
(6, 'admin.cpage.create', 'custom-page', 'admin', NULL, NULL),
(7, 'admin.cpage.store', 'custom-page', 'admin', NULL, NULL),
(8, 'admin.cpage.edit', 'custom-page', 'admin', NULL, NULL),
(9, 'admin.cpage.view', 'custom-page', 'admin', NULL, NULL),
(10, 'admin.cpage.update', 'custom-page', 'admin', NULL, NULL),
(11, 'admin.cpage.delete', 'custom-page', 'admin', NULL, NULL),
(16, 'admin.faq.index', 'faq', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(17, 'admin.faq.create', 'faq', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(18, 'admin.faq.store', 'faq', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(19, 'admin.faq.edit', 'faq', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(20, 'admin.faq.view', 'faq', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(21, 'admin.faq.update', 'faq', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(22, 'admin.blog-category.index', 'blog-category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(23, 'admin.blog-category.create', 'blog-category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(24, 'admin.blog-category.store', 'blog-category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(25, 'admin.blog-category.edit', 'blog-category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(26, 'admin.blog-category.view', 'blog-category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(27, 'admin.blog-category.update', 'blog-category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(28, 'admin.blog-category.delete', 'blog-category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(29, 'admin.blog-post.index', 'blog-post', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(30, 'admin.blog-post.create', 'blog-post', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(31, 'admin.blog-post.store', 'blog-post', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(32, 'admin.blog-post.edit', 'blog-post', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(33, 'admin.blog-post.view', 'blog-post', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(34, 'admin.blog-post.update', 'blog-post', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(35, 'admin.blog-post.delete', 'blog-post', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(36, 'admin.contact.index', 'contact', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(37, 'admin.contact.create', 'contact', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(38, 'admin.contact.store', 'contact', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(39, 'admin.contact.edit', 'contact', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(40, 'admin.contact.view', 'contact', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(41, 'admin.contact.update', 'contact', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(42, 'admin.contact.delete', 'contact', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(43, 'admin.category.index', 'category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(44, 'admin.category.create', 'category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(45, 'admin.category.store', 'category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(46, 'admin.category.edit', 'category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(47, 'admin.category.view', 'category', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(48, 'admin.category.update', 'category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(49, 'admin.category.delete', 'category', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(50, 'admin.subcategory.index', 'subcategory', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(51, 'admin.subcategory.create', 'subcategory', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(52, 'admin.subcategory.store', 'subcategory', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(53, 'admin.subcategory.edit', 'subcategory', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(54, 'admin.subcategory.view', 'subcategory', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(55, 'admin.subcategory.update', 'subcategory', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(56, 'admin.subcategory.delete', 'subcategory', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(57, 'admin.faq.delete', 'faq', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(58, 'admin.customer.index', 'customer', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(59, 'admin.customer.create', 'customer', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(60, 'admin.customer.store', 'customer', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(61, 'admin.customer.edit', 'customer', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(62, 'admin.customer.view', 'customer', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(63, 'admin.customer.update', 'customer', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(64, 'admin.customer.delete', 'customer', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(65, 'admin.country.index', 'country', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(66, 'admin.country.create', 'country', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(67, 'admin.country.store', 'country', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(68, 'admin.country.edit', 'country', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(69, 'admin.country.view', 'country', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(70, 'admin.country.update', 'country', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(71, 'admin.country.delete', 'country', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(72, 'admin.region.index', 'region', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(73, 'admin.region.create', 'region', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(74, 'admin.region.store', 'region', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(75, 'admin.region.edit', 'region', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(76, 'admin.region.view', 'region', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(77, 'admin.region.update', 'region', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(78, 'admin.region.delete', 'region', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(79, 'admin.city.index', 'city', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(80, 'admin.city.create', 'city', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(81, 'admin.city.store', 'city', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(82, 'admin.city.edit', 'city', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(83, 'admin.city.view', 'city', 'admin', '2023-01-23 19:52:41', '2023-01-23 19:52:41'),
(84, 'admin.city.update', 'city', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(85, 'admin.city.delete', 'city', 'admin', '2023-01-23 19:52:50', '2023-01-23 19:52:50'),
(86, 'admin.permissions.index', 'admin', 'admin', '2024-10-16 00:15:45', '2024-10-16 00:15:45'),
(87, 'admin.settings.general', 'settings', 'admin', '2024-10-16 00:16:35', '2024-10-16 00:16:35'),
(88, 'admin.roles.index', 'admin', 'admin', '2024-10-16 00:18:50', '2024-10-16 00:18:50'),
(89, 'admin.settings.language', 'settings', 'admin', '2024-10-17 06:05:27', '2024-10-17 06:05:27'),
(90, 'admin.settings.language.store', 'settings', 'admin', '2024-10-17 06:05:50', '2024-10-17 06:05:50'),
(91, 'admin.settings.language.edit', 'settings', 'admin', '2024-10-17 06:06:52', '2024-10-17 06:06:52'),
(92, 'admin.settings.language.delete', 'settings', 'admin', '2024-10-17 06:07:19', '2024-10-17 06:07:19'),
(96, 'admin.faq-category.index', 'faq-category', 'admin', '2024-10-17 06:07:19', '2024-10-17 06:07:19'),
(97, 'admin.faq-category.create', 'faq-category', 'admin', '2024-10-31 10:36:53', '2024-10-31 10:36:53'),
(98, 'admin.faq-category.edit', 'faq-category', 'admin', '2024-10-31 10:36:53', '2024-10-31 10:36:53'),
(99, 'admin.faq-category.delete', 'faq-category', 'admin', '2024-10-31 10:38:31', '2024-10-31 10:38:31'),
(100, 'admin.help-center.view', 'help-center', 'admin', '2023-01-23 07:52:41', '2023-01-23 07:52:41'),
(101, 'admin.help-center.create', 'help-center', 'admin', '2023-01-23 07:52:50', '2023-01-23 07:52:50'),
(102, 'admin.help-center.edit', 'help-center', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(103, 'admin.help-center.delete', 'help-center', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(104, 'admin.product.view', 'product', 'admin', '2023-01-23 07:52:41', '2023-01-23 07:52:41'),
(105, 'admin.product.create', 'product', 'admin', '2023-01-23 07:52:50', '2023-01-23 07:52:50'),
(106, 'admin.product.edit', 'product', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(107, 'admin.product.delete', 'product', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(108, 'admin.plan.view', 'plan', 'admin', '2023-01-23 07:52:41', '2023-01-23 07:52:41'),
(109, 'admin.plan.create', 'plan', 'admin', '2023-01-23 07:52:50', '2023-01-23 07:52:50'),
(110, 'admin.plan.edit', 'plan', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(111, 'admin.plan.delete', 'plan', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(112, 'admin.transaction.view', 'transaction', 'admin', '2023-04-10 12:12:33', '2023-01-23 01:52:41'),
(113, 'admin.order.view', 'order', 'admin', '2023-01-23 07:52:41', '2023-01-23 07:52:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
