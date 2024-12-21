-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 07:01 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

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
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'backend/image/default-user.png',
  `status` int(11) NOT NULL DEFAULT 1 COMMENT ' 1=active,0=inactive ',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `email_verified_at`, `password`, `image`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Supper Admin', 'arobil@gmail.com', '2022-07-25 05:09:47', '$2y$10$/iBkG/TQacrA2KOj9l7XoeE85CQm6oKVCswEzsb13Mj7k2hELCcBe', 'backend/image/default-user.png', 1, 'wArU8bg7sIvacA4XN3oHVijlS7yXn2Jy6Aew70dhQ1pcTUFYqGXkF7oOWDWe', '2022-07-25 05:09:47', '2022-11-17 19:10:59'),
(2, 'Admin', 'admin@gmail.com', NULL, '$2y$10$/iBkG/TQacrA2KOj9l7XoeE85CQm6oKVCswEzsb13Mj7k2hELCcBe', 'backend/image/default-user.png', 1, NULL, '2022-08-22 05:56:33', '2022-08-22 05:56:33'),
(5, 'test', 'test@gmail.com', NULL, '$2y$10$.YF1W05XEi3Og2ncz8Zrb.O1XiREBC5ijAyLOBYIQMFELkZhUaGxm', 'backend/image/default-user.png', 1, NULL, '2024-10-29 00:56:54', '2024-10-29 00:56:54'),
(8, 'test 1', 'test1@gmail.com', NULL, '$2y$10$jkxVpd2M2/S0LidXKsSHLe459ly.elk2nz3LBKfgKQ8gSXYIGgIUW', 'uploads/admin/h1-img-1-ezgif-67208b0acc220.png', 1, NULL, '2024-10-29 01:13:14', '2024-10-29 01:13:14');

-- --------------------------------------------------------

--
-- Table structure for table `background_categories`
--

CREATE TABLE `background_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 = inactive,\r\n1 = Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `background_categories`
--

INSERT INTO `background_categories` (`id`, `name`, `slug`, `order_number`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Kelly Shelton', 'kelly-shelton', 2, 1, '2024-10-28 23:33:58', '2024-10-28 23:33:58'),
(10, 'TEST', 'test', 2, 1, '2024-12-12 01:55:13', '2024-12-12 01:55:13');

-- --------------------------------------------------------

--
-- Table structure for table `background_images`
--

CREATE TABLE `background_images` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `background_images`
--

INSERT INTO `background_images` (`id`, `category_id`, `image`, `status`, `created_at`, `updated_at`) VALUES
(10, 9, 'uploads/background_images/1_rev-6716571140221.webp', 1, '2024-10-21 07:28:49', '2024-10-29 05:43:40'),
(11, 9, 'uploads/background_images/small-background-(10)-6728a9b707e9e.jpg', 1, '2024-11-04 05:02:15', '2024-11-04 05:02:15'),
(12, 9, 'uploads/background_images/small-background-(12)-6728a9beb18a4.jpg', 1, '2024-11-04 05:02:22', '2024-11-04 05:02:22'),
(13, 9, 'uploads/background_images/small-background-(8)-6728a9c7578c1.jpg', 1, '2024-11-04 05:02:31', '2024-11-04 05:02:31'),
(14, 9, 'uploads/background_images/small-background-(6)-6728a9d053464.jpg', 1, '2024-11-04 05:02:40', '2024-11-04 05:02:40'),
(15, 9, 'uploads/background_images/small-background-(18)-6728a9d9de721.jpg', 1, '2024-11-04 05:02:49', '2024-11-04 05:02:49'),
(16, 9, 'uploads/background_images/small-background-6728a9e4b16af.jpg', 1, '2024-11-04 05:03:00', '2024-11-04 05:03:00');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `is_feature_post` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=feature',
  `is_help_center_post` tinyint(1) NOT NULL DEFAULT 0,
  `help_center_id` int(11) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `cat_slug` varchar(1024) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` longtext DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `short_description` varchar(1024) DEFAULT NULL,
  `order_id` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(1024) DEFAULT NULL,
  `meta_keyword` varchar(1024) DEFAULT NULL,
  `delete_permission` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=yes,0=no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `is_feature_post`, `is_help_center_post`, `help_center_id`, `category_id`, `cat_slug`, `title`, `slug`, `status`, `image`, `user_id`, `description`, `tags`, `created_at`, `updated_at`, `short_description`, `order_id`, `meta_title`, `meta_description`, `meta_keyword`, `delete_permission`) VALUES
(1, 0, 0, NULL, 4, 'it', 'The best digital business card', 'the-best-digital-business-card', 1, '1676184715-995ef8368efdfe1742bbfdb8f889c3da.jpeg', 1, '<p>In today’s fast-paced, digitally-driven world, having the best digital business card can set you apart, making it easier than ever to network and establish meaningful connections. Unlike traditional paper business cards that can be easily lost or forgotten, a digital business card provides an eco-friendly, interactive alternative that you can always have on hand. With just a simple tap or scan, you can instantly share your contact information, social media profiles, website, and other important links. This approach is not only more efficient but also allows for creative customization options, such as embedding videos, adding clickable links, and including images that represent your brand.</p><p>Choosing the best digital business card platform, like TapOnLink, offers unique advantages tailored to modern professionals. With TapOnLink, you can create a dynamic card that updates in real-time, so if you change jobs, phone numbers, or email addresses, you don’t need to reprint anything—you simply update your card digitally. Plus, digital business cards support seamless sharing across a variety of devices, from smartphones and tablets to laptops, making it easy to connect with clients and colleagues wherever you are. Whether you’re networking in person or online, a digital business card ensures that your details are always available and presented in a professional, memorable way.</p><p>Moreover, using the best digital business card signals that you’re forward-thinking and environmentally conscious. Paper cards often end up discarded, contributing to waste, whereas digital business cards are a sustainable choice that aligns with green initiatives. TapOnLink and similar platforms provide a versatile, practical solution for modern networking, allowing you to build and maintain connections more effectively. For professionals seeking to make an impactful first impression, a digital business card offers a convenient, polished, and eco-friendly way to share who you are and what you do.</p>', '[\"digital business card,digitally-driven world,eco-friendly\"]', '2023-02-12 00:51:56', '2024-11-04 05:12:27', 'A digital business card is an eco-friendly way to share your contact details and social profiles instantly. It\'s customizable and ensures a lasting impression.', 1, 'The best digital business card', 'A digital business card is an eco-friendly way to share your contact details and social profiles instantly. It\'s customizable and ensures a lasting impression.', 'digital business card', 0),
(2, 0, 0, NULL, 4, 'it', 'Creating an Impactful Email Signature: A Guide for Professionals', 'creating-an-impactful-email-signature-a-guide-for-professionals', 1, '1676184715-995ef8368efdfe1742bbfdb8f889c3da.jpeg', 1, '<p>In today’s digital landscape, your email signature is often the last impression you leave on a recipient. A well-designed email signature not only provides your essential contact information—such as your name, title, company, and phone number—but also serves as a powerful branding tool. Including elements like your company logo, social media links, and a professional headshot can help establish credibility and foster trust.</p><p>A cohesive and consistent email signature across your organization strengthens brand recognition and promotes a unified professional image. Furthermore, you can leverage your email signature as a marketing asset by incorporating calls-to-action, such as links to your latest blog posts, special promotions, or upcoming events. This strategic approach encourages engagement and drives traffic to your website.</p><p>Creating an effective email signature is straightforward. Use signature generators or design tools to craft a visually appealing and mobile-responsive signature. Aim for a clean layout that balances aesthetics and functionality while keeping your message clear and concise. Avoid clutter and excessive images that may detract from the main content of your email.</p><p>In summary, an impactful email signature is essential for modern communication. It enhances your professional image, provides vital information, and serves as a subtle marketing tool. Invest time in developing a signature that reflects your brand and leaves a positive impression with every email you send.</p>', '[\"email signatures,professionalism\"]', '2023-02-12 00:51:56', '2024-11-04 05:16:25', 'An effective email signature enhances your professionalism, provides essential contact details, and promotes your brand with every email you send.', 2, 'Interactive email signatures', 'An effective email signature enhances your professionalism, provides essential contact details, and promotes your brand with every email you send.', 'email signatures', 0),
(3, 0, 0, NULL, 4, 'it', 'Upgrade Your Online Presence with Virtual Backgrounds', 'upgrade-your-online-presence-with-virtual-backgrounds', 1, '1676184715-995ef8368efdfe1742bbfdb8f889c3da.jpeg', 1, '<p>In an increasingly virtual world, where video conferencing has become the norm, the significance of a professional virtual background cannot be overstated. Whether you’re participating in a business meeting, a virtual conference, or an online class, the right background can elevate your presence and convey professionalism.</p><p>Professional virtual backgrounds help minimize distractions and create a focused environment for your audience. They can range from subtle, blurred images of your office to visually appealing designs that reflect your brand identity. By choosing an appropriate background, you not only enhance your image but also demonstrate your commitment to maintaining a professional demeanor during online interactions.</p><p>Moreover, virtual backgrounds offer a solution for those who may not have a dedicated office space. They can mask cluttered environments or home settings that may not be suitable for professional appearances. This versatility allows you to maintain a consistent and polished image, regardless of your physical surroundings.</p><p>Creating or selecting the perfect virtual background is easier than ever. Many video conferencing platforms provide built-in options, or you can design custom backgrounds that resonate with your brand. Ensure that your background is not too busy, as it may distract from your presentation. Instead, opt for clean, professional designs that complement your attire and enhance your overall appearance.</p><p>In conclusion, investing in a professional virtual background is an essential step towards enhancing your online presence. It not only helps you appear more credible and engaged but also sets the tone for your virtual interactions. Embrace this tool to make a lasting impression in your online meetings and presentations, reflecting the professionalism you wish to convey.</p>', '[\"Online Presence,Professional Virtual Backgrounds\"]', '2023-02-12 00:51:56', '2024-11-04 05:21:23', 'Discover the power of professional virtual backgrounds to enhance your online meetings and presentations while maintaining a polished appearance.', 3, 'Professional virtual backgrounds', 'Discover the power of professional virtual backgrounds to enhance your online meetings and presentations while maintaining a polished appearance.', 'Online Presence', 0),
(4, 0, 0, NULL, 4, 'it', 'Professional vCard for Networking', 'professional-vcard-for-networking', 1, '1676184715-995ef8368efdfe1742bbfdb8f889c3da.jpeg', 1, '<p>In today’s fast-paced digital landscape, a professional vCard is a vital tool for networking and personal branding. Unlike traditional paper business cards, a digital vCard offers a convenient and eco-friendly way to share your contact information, social media profiles, and even portfolio links with just a tap or a click.</p><p>With a professional vCard, you can showcase your identity and expertise while making a memorable first impression. You have the flexibility to include essential details such as your name, job title, company, and phone number, as well as multimedia elements like images and logos that enhance your professional image. This dynamic format allows you to update your information in real time, ensuring that your contacts always have your latest details.</p><p>Creating a professional vCard is simple and customizable, allowing you to align it with your personal or company branding. Many platforms offer user-friendly tools to design a vCard that reflects your style and professionalism. By incorporating key elements of your brand identity, such as colors and fonts, you can create a cohesive look that reinforces your message.</p><p>In summary, a professional vCard is more than just a digital version of a business card; it’s a modern networking solution that allows you to present yourself in the best light. Embrace this innovative tool to enhance your networking efforts, foster meaningful connections, and make a lasting impression in both online and offline interactions.</p>', '[\"Professional,vCard,digital format\"]', '2023-02-12 00:51:56', '2024-11-04 05:23:33', 'A professional vCard is essential for modern networking, showcasing your contact details and brand effectively in a digital format.', 4, 'Professional vCard for Networking', 'A professional vCard is essential for modern networking, showcasing your contact details and brand effectively in a digital format.', 'Professional ,vCard', 0),
(5, 0, 0, NULL, 5, 'holly-pittman', 'Plans for companies of all sizes', 'plans-for-companies-of-all-sizes2', 1, '', 1, 'HiHello’s platform offers a consistent and compelling brand experience—complete with\r\n                            digital business cards, virtual backgrounds, and automated email signatures—that\r\n                            turns\r\n                            every customer touchpoint into a branded, interactive, and measurable opportunity.', '[\"Plans,perfect solution\"]', '2024-09-30 10:34:35', '2024-11-04 05:33:19', 'Discover flexible plans designed for businesses of all sizes, ensuring you find the perfect solution to meet your unique needs and goals.', 5, 'Plans for companies of all sizes', 'Discover flexible plans designed for businesses of all sizes, ensuring you find the perfect solution to meet your unique needs and goals.', 'flexible', 0),
(6, 0, 0, NULL, 5, 'holly-pittman', 'Plans for companies of all sizes', 'plans-for-companies-of-all-sizes', 1, '', 1, 'HiHello’s platform offers a consistent and compelling brand experience—complete with\r\n                            digital business cards, virtual backgrounds, and automated email signatures—that\r\n                            turns\r\n                            every customer touchpoint into a branded, interactive, and measurable opportunity.', '[\"Plans,perfect solution\"]', '2024-09-30 10:34:35', '2024-11-04 05:33:19', 'Discover flexible plans designed for businesses of all sizes, ensuring you find the perfect solution to meet your unique needs and goals.', 6, 'Plans for companies of all sizes', 'Discover flexible plans designed for businesses of all sizes, ensuring you find the perfect solution to meet your unique needs and goals.', 'flexible', 0),
(7, 0, 0, NULL, 6, 'unity-schultz', 'With Taponlink you', 'with-taponlink-you', 0, '', 1, 'With taponlink, you can manage business contacts with custom organization tools, seamless contact syncing, built-in notes, and more.', '[\"business contacts\"]', '2024-09-30 11:06:15', '2024-11-04 05:34:48', 'With Taponlink, you can manage business contacts with custom organization tools, seamless contact syncing, built-in notes, and more.', 7, 'With Taponlink you', 'With Taponlink, you can manage business contacts with custom organization tools, seamless contact syncing, built-in notes, and more.', 'business contacts', 0),
(10, 1, 0, NULL, 4, 'it', 'Email Signature', 'Email-Signature', 0, '', 1, 'Email Signature', NULL, '2024-10-27 14:35:41', '2024-10-27 14:35:41', 'Email Signature', 8, NULL, NULL, NULL, 1),
(11, 1, 0, NULL, 4, 'it', 'Virtual Backgrounds', 'Virtual-Backgrounds', 1, '', 1, 'Virtual Backgrounds', NULL, '2024-10-27 14:36:23', '2024-10-27 14:36:23', 'Virtual Backgrounds', 9, NULL, NULL, NULL, 1),
(12, 1, 0, NULL, 4, 'it', 'Sharing Your Card', 'Sharing-Your-Card', 1, '', 1, 'Sharing Your Card', NULL, '2024-10-27 14:36:59', '2024-10-27 14:36:59', 'Sharing Your Card', 10, NULL, NULL, NULL, 1),
(13, 1, 0, NULL, 4, 'it', 'Business Contact Manager', 'Business-Contact-Manager', 1, '', 1, 'Business Contact Manager', NULL, '2024-10-27 14:37:40', '2024-10-27 14:37:40', 'Business Contact Manager', 11, NULL, NULL, NULL, 1),
(15, 1, 0, NULL, 4, 'it', 'Business Card Scanner', 'Business-Contact-Scanner', 1, '', 0, 'Business Contact Scanner', NULL, '2024-10-27 14:39:32', '2024-10-27 14:39:32', 'Business Contact Scanner', 12, NULL, NULL, NULL, 1),
(16, 1, 0, NULL, 4, 'it', 'NFC Business Cards', 'nfc-business-cards', 1, 'uploads/blog/small-background-(2)-6720d404832f2.jpg', 1, 'NFC Business Cards', '[\"erew,uhkyhk\"]', '2024-10-27 14:40:15', '2024-10-29 06:24:36', 'NFC Business Cards', 13, 'NFC Business Cards', 'NFC Business Cards', 'NFC Business Cards', 1),
(17, 1, 0, NULL, 5, 'holly-pittman', 'Reprehenderit labore', 'reprehenderit-labore', 1, 'uploads/blog/1730201451-small-background.jpg', 1, 'Deserunt eum digniss. gtdgfhth', '[\"Pariatur Minus ut i,dfhdfh,xfdfdsh\"]', '2024-10-29 05:30:51', '2024-10-29 22:45:25', 'Ipsum consequuntur', 14, 'Ut et eos ut molest', 'Veniam rerum assume', 'Cupiditate,odit,aute', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 = inactive,\r\n1 = Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `order_number`, `status`, `created_at`, `updated_at`) VALUES
(4, 'IT', 'it', 2, 1, '2023-02-12 00:22:16', '2023-02-12 00:22:16'),
(5, 'Holly Pittman', 'holly-pittman', 3, 1, '2024-10-28 23:25:31', '2024-10-28 23:25:31'),
(6, 'Unity Schultz', 'unity-schultz', 4, 1, '2024-10-28 23:26:38', '2024-10-29 06:37:26');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(10) UNSIGNED NOT NULL,
  `region_id` int(10) UNSIGNED NOT NULL,
  `country_id` smallint(5) UNSIGNED NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `region_id`, `country_id`, `latitude`, `longitude`, `name`) VALUES
(1, 1, 1, '42.48333330', '1.46666670', 'Aixàs'),
(2, 1, 1, '42.46666670', '1.50000000', 'Aixirivali'),
(3, 1, 1, '42.46666670', '1.50000000', 'Aixirivall'),
(4, 1, 1, '42.46666670', '1.50000000', 'Aixirvall'),
(5, 1, 1, '42.46666670', '1.48333330', 'Aixovall'),
(6, 2, 1, '42.50000000', '1.51666670', 'Andorra'),
(7, 2, 1, '42.50000000', '1.51666670', 'Andorra la Vella'),
(8, 2, 1, '42.50000000', '1.51666670', 'Andorra-Vieille'),
(9, 2, 1, '42.50000000', '1.51666670', 'Andorre'),
(10, 2, 1, '42.50000000', '1.51666670', 'Andorre-la-Vieille'),
(11, 2, 1, '42.50000000', '1.51666670', 'Andorre-Vieille'),
(12, 3, 1, '42.56666670', '1.51666670', 'Ansalonga'),
(13, 4, 1, '42.53333330', '1.53333330', 'Anyós'),
(14, 3, 1, '42.58333330', '1.51666670', 'Arans'),
(15, 3, 1, '42.56666670', '1.48333330', 'Arinsal'),
(16, 1, 1, '42.45000000', '1.50000000', 'Aubinyà'),
(17, 1, 1, '42.45000000', '1.50000000', 'Auvinya'),
(18, 1, 1, '42.48333330', '1.46666670', 'Biçisarri'),
(19, 1, 1, '42.48333330', '1.46666670', 'Bixessarri'),
(20, 1, 1, '42.48333330', '1.46666670', 'Bixisarri'),
(21, 5, 1, '42.56666670', '1.60000000', 'Canillo'),
(22, 6, 1, '42.53333330', '1.56666670', 'Casas Vila'),
(23, 1, 1, '42.46666670', '1.50000000', 'Certers'),
(24, 1, 1, '42.46666670', '1.50000000', 'Certés'),
(25, 1, 1, '42.46666670', '1.50000000', 'Eixirivall'),
(26, 3, 1, '42.55000000', '1.51666670', 'El Pui'),
(27, 6, 1, '42.53333330', '1.58333330', 'Els Bons'),
(28, 3, 1, '42.61666670', '1.55000000', 'El Serrat'),
(29, 5, 1, '42.58333330', '1.63333330', 'Els Plans'),
(30, 5, 1, '42.58333330', '1.65000000', 'El Tarter'),
(31, 6, 1, '42.55000000', '1.58333330', 'El Tremat'),
(32, 5, 1, '42.56666670', '1.60000000', 'El Vilar'),
(33, 6, 1, '42.53333330', '1.58333330', 'Encamp'),
(34, 7, 1, '42.51666670', '1.55000000', 'Engordany'),
(35, 3, 1, '42.56666670', '1.50000000', 'Ercs'),
(36, 3, 1, '42.56666670', '1.50000000', 'Ercz'),
(37, 3, 1, '42.56666670', '1.50000000', 'Erez'),
(38, 3, 1, '42.56666670', '1.50000000', 'Erts'),
(39, 7, 1, '42.50000000', '1.53333330', 'Escaldas'),
(40, 7, 1, '42.50000000', '1.53333330', 'Escaldes'),
(41, 3, 1, '42.55000000', '1.51666670', 'Escàs'),
(42, 1, 1, '42.45000000', '1.46666670', 'Fontaneda'),
(43, 1, 1, '42.43333330', '1.50000000', 'Juberri'),
(44, 1, 1, '42.43333330', '1.50000000', 'Juverri'),
(45, 3, 1, '42.56666670', '1.51666670', 'La Cortinada'),
(46, 5, 1, '42.58333330', '1.63333330', 'La Costa'),
(47, 5, 1, '42.58333330', '1.63333330', 'L\'Aldosa'),
(48, 4, 1, '42.55000000', '1.53333330', 'L\'Aldosa'),
(49, 3, 1, '42.55000000', '1.51666670', 'La Maçana'),
(50, 3, 1, '42.55000000', '1.51666670', 'La Massana'),
(51, 7, 1, '42.50000000', '1.53333330', 'Las Escadas'),
(52, 2, 1, '42.50000000', '1.51666670', 'la Vieja'),
(53, 6, 1, '42.53333330', '1.58333330', 'Les Bons'),
(54, 7, 1, '42.50000000', '1.53333330', 'Les Escaldes'),
(55, 3, 1, '42.60000000', '1.53333330', 'Llors'),
(56, 3, 1, '42.60000000', '1.53333330', 'Llorta'),
(57, 3, 1, '42.60000000', '1.53333330', 'Llorts'),
(58, 1, 1, '42.46666670', '1.51666670', 'Llumeneres'),
(59, 3, 1, '42.60000000', '1.53333330', 'Lors'),
(60, 3, 1, '42.61666670', '1.55000000', 'Lo Serrat'),
(61, 1, 1, '42.43333330', '1.45000000', 'Mas d\'Alins'),
(62, 3, 1, '42.56666670', '1.48333330', 'Mas de Ribafeta'),
(63, 5, 1, '42.55000000', '1.60000000', 'Meritxell'),
(64, 6, 1, '42.55000000', '1.58333330', 'Molleres'),
(65, 6, 1, '42.55000000', '1.58333330', 'Mosquera'),
(66, 1, 1, '42.46666670', '1.50000000', 'Nagol'),
(67, 4, 1, '42.55000000', '1.53333330', 'Ordino'),
(68, 3, 1, '42.55000000', '1.48333330', 'Pal'),
(69, 5, 1, '42.55000000', '1.73333330', 'Pas de la Casa'),
(70, 5, 1, '42.56666670', '1.60000000', 'Prats'),
(71, 3, 1, '42.56666670', '1.50000000', 'Puiol del Piu'),
(72, 5, 1, '42.58333330', '1.63333330', 'Ransol'),
(73, 5, 1, '42.55000000', '1.60000000', 'Sanctuaire de Meritxeli'),
(74, 5, 1, '42.55000000', '1.60000000', 'Sanctuaire de Meritxell'),
(75, 5, 1, '42.56666670', '1.61666670', 'San Joan de Casettas'),
(76, 1, 1, '42.46666670', '1.50000000', 'San Juliá'),
(77, 2, 1, '42.50000000', '1.50000000', 'Santa Coloma'),
(78, 1, 1, '42.46666670', '1.50000000', 'Santa Juliá de Loria'),
(79, 5, 1, '42.56666670', '1.61666670', 'Sant Joan de Casellas'),
(80, 5, 1, '42.56666670', '1.61666670', 'Sant Joan de Caselles'),
(81, 1, 1, '42.46666670', '1.50000000', 'Sant Julià de Lòria'),
(82, 1, 1, '42.46666670', '1.50000000', 'Sant Juliá'),
(83, 5, 1, '42.58333330', '1.65000000', 'Sant Pere'),
(84, 5, 1, '42.55000000', '1.60000000', 'Santuari de Meritxell'),
(85, 4, 1, '42.55000000', '1.53333330', 'Segudet'),
(86, 1, 1, '42.46666670', '1.50000000', 'Sertes'),
(87, 3, 1, '42.53333330', '1.51666670', 'Sispony'),
(88, 5, 1, '42.58333330', '1.66666670', 'Soldeu'),
(89, 4, 1, '42.56666670', '1.53333330', 'Sornàs'),
(90, 6, 1, '42.53333330', '1.56666670', 'Vila'),
(91, 1, 1, '42.48333330', '1.46666670', 'Vixesarri'),
(92, 3, 1, '42.55000000', '1.48333330', 'Xixerella'),
(93, 8, 2, '25.43833330', '56.19138890', '`Abadilah'),
(94, 9, 2, '24.46666670', '54.36666670', 'Abu Dabi'),
(95, 9, 2, '24.46666670', '54.36666670', 'Abu Dhabi'),
(96, 10, 2, '25.27916670', '55.32222220', 'Abu Hail'),
(97, 10, 2, '25.27916670', '55.32222220', 'Abu Hayl'),
(98, 9, 2, '24.46666670', '54.36666670', 'Abu Zabi'),
(99, 9, 2, '24.46666670', '54.36666670', 'Abu Zaby'),
(100, 9, 2, '24.46666670', '54.36666670', 'Abu Zabye');

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

CREATE TABLE `config` (
  `id` int(10) UNSIGNED NOT NULL,
  `config_key` varchar(191) NOT NULL,
  `config_value` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `config`
--

INSERT INTO `config` (`id`, `config_key`, `config_value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Taponlink', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(2, 'currency', 'USD', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(3, 'timezone', 'America/New_York', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(4, 'paypal_mode', 'sandbox', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(5, 'paypal_client_id', 'Aa8_7OJaxmCZQpkx3hbzdySDz7haM0Wu6c6MmzX5JQsaywY1i8HMJo2ddnr9-pEEoRP3qvjflrxOVoXL', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(6, 'paypal_secret', 'ELMx8Z_ddA0Z597lD-dDPssM4VxBbnWvvoxb1mjuIiMCHLRSzbSN6owESivW4moqRPPYOTyl1J9QxSx0', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(7, 'razorpay_key', 'YOUR_RAZORPAY_KEY', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(8, 'razorpay_secret', 'YOUR_RAZORPAY_SECRET', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(9, 'term', 'monthly', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(10, 'stripe_publishable_key', 'pk_test_51M9pqYBIRmXVjgUGW3b1i91X0uTNeU6umRaoD9UprcFLotiHpfdBwgr4MnkbZoPuKKPFmdWJFVzWTwvUgxBrcl1d00OcqJU0Ta', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(11, 'stripe_secret', 'sk_test_51M9pqYBIRmXVjgUG4VjKaH21Jm0s6KvLTcIZ6fgTqpvfIbfuVocHbjn4vOeVHX6yrJekPPw4xfphkU4EN7ItAqr500Q3kUMHc8', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(12, 'app_theme', 'blue', '2022-03-12 14:54:38', '2022-03-12 14:54:38'),
(13, 'paypal_status', 'on', '2024-10-24 13:14:48', '2024-10-24 13:14:48'),
(14, 'stripe_status', 'on', '2024-10-24 13:14:48', '2024-10-24 13:14:48');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `reason` varchar(255) NOT NULL DEFAULT '0',
  `message` text NOT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `employee_number` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 = inactive, 1 = active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `country_name` varchar(255) DEFAULT NULL,
  `country_code` varchar(5) DEFAULT NULL,
  `jobtitle` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `reason`, `message`, `website_url`, `employee_number`, `status`, `created_at`, `updated_at`, `country_name`, `country_code`, `jobtitle`) VALUES
(2, 'test', 'test@gmail.com', '1798194412', '0', 'testttt', NULL, NULL, 0, '2023-02-13 05:22:39', '2023-02-13 05:22:39', NULL, NULL, NULL),
(3, 'yrty reytry', 'rtytry@g.m', '444', '0', '0', NULL, '5-100', 0, '2024-10-30 06:17:16', '2024-10-30 06:17:16', 'bd', '880', '555');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(10) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `code`, `updated_at`, `created_at`) VALUES
(1, 'Andorra', 'ad', NULL, NULL),
(2, 'United Arab Emirates', 'ae', NULL, NULL),
(3, 'Afghanistan', 'af', NULL, NULL),
(4, 'Antigua and Barbuda', 'ag', NULL, NULL),
(5, 'Anguilla', 'ai', NULL, NULL),
(6, 'Albania', 'al', NULL, NULL),
(7, 'Armenia', 'am', NULL, NULL),
(8, 'Netherlands Antilles', 'an', NULL, NULL),
(9, 'Angola', 'ao', NULL, NULL),
(10, 'Argentina', 'ar', NULL, NULL),
(11, 'Austria', 'at', NULL, NULL),
(12, 'Australia', 'au', NULL, NULL),
(13, 'Aruba', 'aw', NULL, NULL),
(14, 'Azerbaijan', 'az', NULL, NULL),
(15, 'Bosnia and Herzegovina', 'ba', NULL, NULL),
(16, 'Barbados', 'bb', NULL, NULL),
(17, 'Bangladesh', 'bd', NULL, NULL),
(18, 'Belgium', 'be', NULL, NULL),
(19, 'Burkina Faso', 'bf', NULL, NULL),
(20, 'Bulgaria', 'bg', NULL, NULL),
(21, 'Bahrain', 'bh', NULL, NULL),
(22, 'Burundi', 'bi', NULL, NULL),
(23, 'Benin', 'bj', NULL, NULL),
(24, 'Bermuda', 'bm', NULL, NULL),
(25, 'Brunei Darussalam', 'bn', NULL, NULL),
(26, 'Bolivia', 'bo', NULL, NULL),
(27, 'Brazil', 'br', NULL, NULL),
(28, 'Bahamas', 'bs', NULL, NULL),
(29, 'Bhutan', 'bt', NULL, NULL),
(30, 'Botswana', 'bw', NULL, NULL),
(31, 'Belarus', 'by', NULL, NULL),
(32, 'Belize', 'bz', NULL, NULL),
(33, 'Canada', 'ca', NULL, NULL),
(34, 'Cocos (Keeling) Islands', 'cc', NULL, NULL),
(35, 'Democratic Republic of the Congo', 'cd', NULL, NULL),
(36, 'Central African Republic', 'cf', NULL, NULL),
(37, 'Congo', 'cg', NULL, NULL),
(38, 'Switzerland', 'ch', NULL, NULL),
(39, 'Cote D\'Ivoire (Ivory Coast)', 'ci', NULL, NULL),
(40, 'Cook Islands', 'ck', NULL, NULL),
(41, 'Chile', 'cl', NULL, NULL),
(42, 'Cameroon', 'cm', NULL, NULL),
(43, 'China', 'cn', NULL, NULL),
(44, 'Colombia', 'co', NULL, NULL),
(45, 'Costa Rica', 'cr', NULL, NULL),
(46, 'Cuba', 'cu', NULL, NULL),
(47, 'Cape Verde', 'cv', NULL, NULL),
(48, 'Christmas Island', 'cx', NULL, NULL),
(49, 'Cyprus', 'cy', NULL, NULL),
(50, 'Czech Republic', 'cz', NULL, NULL),
(51, 'Germany', 'de', NULL, NULL),
(52, 'Djibouti', 'dj', NULL, NULL),
(53, 'Denmark', 'dk', NULL, NULL),
(54, 'Dominica', 'dm', NULL, NULL),
(55, 'Dominican Republic', 'do', NULL, NULL),
(56, 'Algeria', 'dz', NULL, NULL),
(57, 'Ecuador', 'ec', NULL, NULL),
(58, 'Estonia', 'ee', NULL, NULL),
(59, 'Egypt', 'eg', NULL, NULL),
(60, 'Western Sahara', 'eh', NULL, NULL),
(61, 'Eritrea', 'er', NULL, NULL),
(62, 'Spain', 'es', NULL, NULL),
(63, 'Ethiopia', 'et', NULL, NULL),
(64, 'Finland', 'fi', NULL, NULL),
(65, 'Fiji', 'fj', NULL, NULL),
(66, 'Falkland Islands (Malvinas)', 'fk', NULL, NULL),
(67, 'Federated States of Micronesia', 'fm', NULL, NULL),
(68, 'Faroe Islands', 'fo', NULL, NULL),
(69, 'France', 'fr', NULL, NULL),
(70, 'Gabon', 'ga', NULL, NULL),
(71, 'Great Britain (UK)', 'gb', NULL, NULL),
(72, 'Grenada', 'gd', NULL, NULL),
(73, 'Georgia', 'ge', NULL, NULL),
(74, 'French Guiana', 'gf', NULL, NULL),
(75, 'NULL', 'gg', NULL, NULL),
(76, 'Ghana', 'gh', NULL, NULL),
(77, 'Gibraltar', 'gi', NULL, NULL),
(78, 'Greenland', 'gl', NULL, NULL),
(79, 'Gambia', 'gm', NULL, NULL),
(80, 'Guinea', 'gn', NULL, NULL),
(81, 'Guadeloupe', 'gp', NULL, NULL),
(82, 'Equatorial Guinea', 'gq', NULL, NULL),
(83, 'Greece', 'gr', NULL, NULL),
(84, 'S. Georgia and S. Sandwich Islands', 'gs', NULL, NULL),
(85, 'Guatemala', 'gt', NULL, NULL),
(86, 'Guinea-Bissau', 'gw', NULL, NULL),
(87, 'Guyana', 'gy', NULL, NULL),
(88, 'Hong Kong', 'hk', NULL, NULL),
(89, 'Honduras', 'hn', NULL, NULL),
(90, 'Croatia (Hrvatska)', 'hr', NULL, NULL),
(91, 'Haiti', 'ht', NULL, NULL),
(92, 'Hungary', 'hu', NULL, NULL),
(93, 'Indonesia', 'id', NULL, NULL),
(94, 'Ireland', 'ie', NULL, NULL),
(95, 'Israel', 'il', NULL, NULL),
(96, 'India', 'in', NULL, NULL),
(97, 'Iraq', 'iq', NULL, NULL),
(98, 'Iran', 'ir', NULL, NULL),
(99, 'Iceland', 'is', NULL, NULL),
(100, 'Italy', 'it', NULL, NULL),
(101, 'Jamaica', 'jm', NULL, NULL),
(102, 'Jordan', 'jo', NULL, NULL),
(103, 'Japan', 'jp', NULL, NULL),
(104, 'Kenya', 'ke', NULL, NULL),
(105, 'Kyrgyzstan', 'kg', NULL, NULL),
(106, 'Cambodia', 'kh', NULL, NULL),
(107, 'Kiribati', 'ki', NULL, NULL),
(108, 'Comoros', 'km', NULL, NULL),
(109, 'Saint Kitts and Nevis', 'kn', NULL, NULL),
(110, 'Korea (North)', 'kp', NULL, NULL),
(111, 'Korea (South)', 'kr', NULL, NULL),
(112, 'Kuwait', 'kw', NULL, NULL),
(113, 'Cayman Islands', 'ky', NULL, NULL),
(114, 'Kazakhstan', 'kz', NULL, NULL),
(115, 'Laos', 'la', NULL, NULL),
(116, 'Lebanon', 'lb', NULL, NULL),
(117, 'Saint Lucia', 'lc', NULL, NULL),
(118, 'Liechtenstein', 'li', NULL, NULL),
(119, 'Sri Lanka', 'lk', NULL, NULL),
(120, 'Liberia', 'lr', NULL, NULL),
(121, 'Lesotho', 'ls', NULL, NULL),
(122, 'Lithuania', 'lt', NULL, NULL),
(123, 'Luxembourg', 'lu', NULL, NULL),
(124, 'Latvia', 'lv', NULL, NULL),
(125, 'Libya', 'ly', NULL, NULL),
(126, 'Morocco', 'ma', NULL, NULL),
(127, 'Monaco', 'mc', NULL, NULL),
(128, 'Moldova', 'md', NULL, NULL),
(129, 'Madagascar', 'mg', NULL, NULL),
(130, 'Marshall Islands', 'mh', NULL, NULL),
(131, 'Macedonia', 'mk', NULL, NULL),
(132, 'Mali', 'ml', NULL, NULL),
(133, 'Myanmar', 'mm', NULL, NULL),
(134, 'Mongolia', 'mn', NULL, NULL),
(135, 'Macao', 'mo', NULL, NULL),
(136, 'Northern Mariana Islands', 'mp', NULL, NULL),
(137, 'Martinique', 'mq', NULL, NULL),
(138, 'Mauritania', 'mr', NULL, NULL),
(139, 'Montserrat', 'ms', NULL, NULL),
(140, 'Malta', 'mt', NULL, NULL),
(141, 'Mauritius', 'mu', NULL, NULL),
(142, 'Maldives', 'mv', NULL, NULL),
(143, 'Malawi', 'mw', NULL, NULL),
(144, 'Mexico', 'mx', NULL, NULL),
(145, 'Malaysia', 'my', NULL, NULL),
(146, 'Mozambique', 'mz', NULL, NULL),
(147, 'Namibia', 'na', NULL, NULL),
(148, 'New Caledonia', 'nc', NULL, NULL),
(149, 'Niger', 'ne', NULL, NULL),
(150, 'Norfolk Island', 'nf', NULL, NULL),
(151, 'Nigeria', 'ng', NULL, NULL),
(152, 'Nicaragua', 'ni', NULL, NULL),
(153, 'Netherlands', 'nl', NULL, NULL),
(154, 'Norway', 'no', NULL, NULL),
(155, 'Nepal', 'np', NULL, NULL),
(156, 'Nauru', 'nr', NULL, NULL),
(157, 'Niue', 'nu', NULL, NULL),
(158, 'New Zealand (Aotearoa)', 'nz', NULL, NULL),
(159, 'Oman', 'om', NULL, NULL),
(160, 'Panama', 'pa', NULL, NULL),
(161, 'Peru', 'pe', NULL, NULL),
(162, 'French Polynesia', 'pf', NULL, NULL),
(163, 'Papua New Guinea', 'pg', NULL, NULL),
(164, 'Philippines', 'ph', NULL, NULL),
(165, 'Pakistan', 'pk', NULL, NULL),
(166, 'Poland', 'pl', NULL, NULL),
(167, 'Saint Pierre and Miquelon', 'pm', NULL, NULL),
(168, 'Pitcairn', 'pn', NULL, NULL),
(169, 'Palestinian Territory', 'ps', NULL, NULL),
(170, 'Portugal', 'pt', NULL, NULL),
(171, 'Palau', 'pw', NULL, NULL),
(172, 'Paraguay', 'py', NULL, NULL),
(173, 'Qatar', 'qa', NULL, NULL),
(174, 'Reunion', 're', NULL, NULL),
(175, 'Romania', 'ro', NULL, NULL),
(176, 'Russian Federation', 'ru', NULL, NULL),
(177, 'Rwanda', 'rw', NULL, NULL),
(178, 'Saudi Arabia', 'sa', NULL, NULL),
(179, 'Solomon Islands', 'sb', NULL, NULL),
(180, 'Seychelles', 'sc', NULL, NULL),
(181, 'Sudan', 'sd', NULL, NULL),
(182, 'Sweden', 'se', NULL, NULL),
(183, 'Singapore', 'sg', NULL, NULL),
(184, 'Saint Helena', 'sh', NULL, NULL),
(185, 'Slovenia', 'si', NULL, NULL),
(186, 'Svalbard and Jan Mayen', 'sj', NULL, NULL),
(187, 'Slovakia', 'sk', NULL, NULL),
(188, 'Sierra Leone', 'sl', NULL, NULL),
(189, 'San Marino', 'sm', NULL, NULL),
(190, 'Senegal', 'sn', NULL, NULL),
(191, 'Somalia', 'so', NULL, NULL),
(192, 'Suriname', 'sr', NULL, NULL),
(193, 'Sao Tome and Principe', 'st', NULL, NULL),
(194, 'El Salvador', 'sv', NULL, NULL),
(195, 'Syria', 'sy', NULL, NULL),
(196, 'Swaziland', 'sz', NULL, NULL),
(197, 'Turks and Caicos Islands', 'tc', NULL, NULL),
(198, 'Chad', 'td', NULL, NULL),
(199, 'French Southern Territories', 'tf', NULL, NULL),
(200, 'Togo', 'tg', NULL, NULL),
(201, 'Thailand', 'th', NULL, NULL),
(202, 'Tajikistan', 'tj', NULL, NULL),
(203, 'Tokelau', 'tk', NULL, NULL),
(204, 'Turkmenistan', 'tm', NULL, NULL),
(205, 'Tunisia', 'tn', NULL, NULL),
(206, 'Tonga', 'to', NULL, NULL),
(207, 'Turkey', 'tr', NULL, NULL),
(208, 'Trinidad and Tobago', 'tt', NULL, NULL),
(209, 'Tuvalu', 'tv', NULL, NULL),
(210, 'Taiwan', 'tw', NULL, NULL),
(211, 'Tanzania', 'tz', NULL, NULL),
(212, 'Ukraine', 'ua', NULL, NULL),
(213, 'Uganda', 'ug', NULL, NULL),
(214, 'Uruguay', 'uy', NULL, NULL),
(215, 'Uzbekistan', 'uz', NULL, NULL),
(216, 'Saint Vincent and the Grenadines', 'vc', NULL, NULL),
(217, 'Venezuela', 've', NULL, NULL),
(218, 'Virgin Islands (British)', 'vg', NULL, NULL),
(219, 'Virgin Islands (U.S.)', 'vi', NULL, NULL),
(220, 'Viet Nam', 'vn', NULL, NULL),
(221, 'Vanuatu', 'vu', NULL, NULL),
(222, 'Wallis and Futuna', 'wf', NULL, NULL),
(223, 'Samoa', 'ws', NULL, NULL),
(224, 'Yemen', 'ye', NULL, NULL),
(225, 'Mayotte', 'yt', NULL, NULL),
(226, 'South Africa', 'za', NULL, NULL),
(227, 'Zambia', 'zm', NULL, NULL),
(228, 'Zaire (former)', 'zr', NULL, NULL),
(229, 'Zimbabwe', 'zw', NULL, NULL),
(230, 'United States of America', 'us', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(10) UNSIGNED NOT NULL,
  `priority` int(11) NOT NULL,
  `iso_code` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `symbol` varchar(191) NOT NULL,
  `subunit` varchar(191) NOT NULL,
  `subunit_to_unit` int(11) NOT NULL,
  `symbol_first` varchar(191) NOT NULL,
  `html_entity` varchar(191) NOT NULL,
  `decimal_mark` varchar(191) NOT NULL,
  `thousands_separator` varchar(191) NOT NULL,
  `iso_numeric` int(11) NOT NULL,
  `is_default` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `priority`, `iso_code`, `name`, `symbol`, `subunit`, `subunit_to_unit`, `symbol_first`, `html_entity`, `decimal_mark`, `thousands_separator`, `iso_numeric`, `is_default`) VALUES
(1, 100, 'AED', 'United Arab Emirates Dirham', 'د.إ', 'Fils', 100, 'true', '', '.', ',', 784, 1),
(2, 100, 'AFN', 'Afghan Afghani', '؋', 'Pul', 100, 'false', '', '.', ',', 971, 0),
(3, 100, 'ALL', 'Albanian Lek', 'L', 'Qintar', 100, 'false', '', '.', ',', 8, 0),
(4, 100, 'AMD', 'Armenian Dram', 'դր.', 'Luma', 100, 'false', '', '.', ',', 51, 0),
(5, 100, 'ANG', 'Netherlands Antillean Gulden', 'ƒ', 'Cent', 100, 'true', '&#x0192;', ',', '.', 532, 0),
(6, 100, 'AOA', 'Angolan Kwanza', 'Kz', 'Cêntimo', 100, 'false', '', '.', ',', 973, 0),
(7, 100, 'ARS', 'Argentine Peso', '$', 'Centavo', 100, 'true', '&#x20B1;', ',', '.', 32, 0),
(8, 4, 'AUD', 'Australian Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 36, 0),
(9, 100, 'AWG', 'Aruban Florin', 'ƒ', 'Cent', 100, 'false', '&#x0192;', '.', ',', 533, 0),
(10, 100, 'AZN', 'Azerbaijani Manat', 'null', 'Qəpik', 100, 'true', '', '.', ',', 944, 0),
(11, 100, 'BAM', 'Bosnia and Herzegovina Convertible Mark', 'КМ', 'Fening', 100, 'true', '', '.', ',', 977, 0),
(12, 100, 'BBD', 'Barbadian Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 52, 0),
(13, 100, 'BDT', 'Bangladeshi Taka', '৳', 'Paisa', 100, 'true', '', '.', ',', 50, 0),
(14, 100, 'BGN', 'Bulgarian Lev', 'лв', 'Stotinka', 100, 'false', '', '.', ',', 975, 0),
(15, 100, 'BHD', 'Bahraini Dinar', 'ب.د', 'Fils', 1000, 'true', '', '.', ',', 48, 0),
(16, 100, 'BIF', 'Burundian Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 108, 0),
(17, 100, 'BMD', 'Bermudian Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 60, 0),
(18, 100, 'BND', 'Brunei Dollar', '$', 'Sen', 100, 'true', '$', '.', ',', 96, 0),
(19, 100, 'BOB', 'Bolivian Boliviano', 'Bs.', 'Centavo', 100, 'true', '', '.', ',', 68, 0),
(20, 100, 'BRL', 'Brazilian Real', 'R$', 'Centavo', 100, 'true', 'R$', ',', '.', 986, 0),
(21, 100, 'BSD', 'Bahamian Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 44, 0),
(22, 100, 'BTN', 'Bhutanese Ngultrum', 'Nu.', 'Chertrum', 100, 'false', '', '.', ',', 64, 0),
(23, 100, 'BWP', 'Botswana Pula', 'P', 'Thebe', 100, 'true', '', '.', ',', 72, 0),
(24, 100, 'BYR', 'Belarusian Ruble', 'Br', 'Kapyeyka', 100, 'false', '', '.', ',', 974, 0),
(25, 100, 'BZD', 'Belize Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 84, 0),
(26, 5, 'CAD', 'Canadian Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 124, 0),
(27, 100, 'CDF', 'Congolese Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 976, 0),
(28, 100, 'CHF', 'Swiss Franc', 'Fr', 'Rappen', 100, 'true', '', '.', ',', 756, 0),
(29, 100, 'CLF', 'Unidad de Fomento', 'UF', 'Peso', 1, 'true', '&#x20B1;', ',', '.', 990, 0),
(30, 100, 'CLP', 'Chilean Peso', '$', 'Peso', 1, 'true', '&#36;', ',', '.', 152, 0),
(31, 100, 'CNY', 'Chinese Renminbi Yuan', '¥', 'Fen', 100, 'true', '&#20803;', '.', ',', 156, 0),
(32, 100, 'COP', 'Colombian Peso', '$', 'Centavo', 100, 'true', '&#x20B1;', ',', '.', 170, 0),
(33, 100, 'CRC', 'Costa Rican Colón', '₡', 'Céntimo', 100, 'true', '&#x20A1;', ',', '.', 188, 0),
(34, 100, 'CUC', 'Cuban Convertible Peso', '$', 'Centavo', 100, 'false', '', '.', ',', 931, 0),
(35, 100, 'CUP', 'Cuban Peso', '$', 'Centavo', 100, 'true', '&#x20B1;', '.', ',', 192, 0),
(36, 100, 'CVE', 'Cape Verdean Escudo', '$', 'Centavo', 100, 'false', '', '.', ',', 132, 0),
(37, 100, 'CZK', 'Czech Koruna', 'Kč', 'Haléř', 100, 'true', '', ',', '.', 203, 0),
(38, 100, 'DJF', 'Djiboutian Franc', 'Fdj', 'Centime', 100, 'false', '', '.', ',', 262, 0),
(39, 100, 'DKK', 'Danish Krone', 'kr', 'Øre', 100, 'false', '', ',', '.', 208, 0),
(40, 100, 'DOP', 'Dominican Peso', '$', 'Centavo', 100, 'true', '&#x20B1;', '.', ',', 214, 0),
(41, 100, 'DZD', 'Algerian Dinar', 'د.ج', 'Centime', 100, 'false', '', '.', ',', 12, 0),
(42, 100, 'EGP', 'Egyptian Pound', 'ج.م', 'Piastre', 100, 'true', '&#x00A3;', '.', ',', 818, 0),
(43, 100, 'ERN', 'Eritrean Nakfa', 'Nfk', 'Cent', 100, 'false', '', '.', ',', 232, 0),
(44, 100, 'ETB', 'Ethiopian Birr', 'Br', 'Santim', 100, 'false', '', '.', ',', 230, 0),
(45, 2, 'EUR', 'Euro', '€', 'Cent', 100, 'true', '&#x20AC;', ',', '.', 978, 0),
(46, 100, 'FJD', 'Fijian Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 242, 0),
(47, 100, 'FKP', 'Falkland Pound', '£', 'Penny', 100, 'false', '&#x00A3;', '.', ',', 238, 0),
(48, 3, 'GBP', 'British Pound', '£', 'Penny', 100, 'true', '&#x00A3;', '.', ',', 826, 0),
(49, 100, 'GEL', 'Georgian Lari', 'ლ', 'Tetri', 100, 'false', '', '.', ',', 981, 0),
(50, 100, 'GHS', 'Ghanaian Cedi', '₵', 'Pesewa', 100, 'true', '&#x20B5;', '.', ',', 936, 0),
(51, 100, 'GIP', 'Gibraltar Pound', '£', 'Penny', 100, 'true', '&#x00A3;', '.', ',', 292, 0),
(52, 100, 'GMD', 'Gambian Dalasi', 'D', 'Butut', 100, 'false', '', '.', ',', 270, 0),
(53, 100, 'GNF', 'Guinean Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 324, 0),
(54, 100, 'GTQ', 'Guatemalan Quetzal', 'Q', 'Centavo', 100, 'true', '', '.', ',', 320, 0),
(55, 100, 'GYD', 'Guyanese Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 328, 0),
(56, 100, 'HKD', 'Hong Kong Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 344, 0),
(57, 100, 'HNL', 'Honduran Lempira', 'L', 'Centavo', 100, 'true', '', '.', ',', 340, 0),
(58, 100, 'HRK', 'Croatian Kuna', 'kn', 'Lipa', 100, 'true', '', ',', '.', 191, 0),
(59, 100, 'HTG', 'Haitian Gourde', 'G', 'Centime', 100, 'false', '', '.', ',', 332, 0),
(60, 100, 'HUF', 'Hungarian Forint', 'Ft', 'Fillér', 100, 'false', '', ',', '.', 348, 0),
(61, 100, 'IDR', 'Indonesian Rupiah', 'Rp', 'Sen', 100, 'true', '', ',', '.', 360, 0),
(62, 100, 'ILS', 'Israeli New Sheqel', '₪', 'Agora', 100, 'true', '&#x20AA;', '.', ',', 376, 0),
(63, 100, 'INR', 'Indian Rupee', '₹', 'Paisa', 100, 'true', '&#x20b9;', '.', ',', 356, 0),
(64, 100, 'IQD', 'Iraqi Dinar', 'ع.د', 'Fils', 1000, 'false', '', '.', ',', 368, 0),
(65, 100, 'IRR', 'Iranian Rial', '﷼', 'Dinar', 100, 'true', '&#xFDFC;', '.', ',', 364, 0),
(66, 100, 'ISK', 'Icelandic Króna', 'kr', 'Eyrir', 100, 'true', '', ',', '.', 352, 0),
(67, 100, 'JMD', 'Jamaican Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 388, 0),
(68, 100, 'JOD', 'Jordanian Dinar', 'د.ا', 'Piastre', 100, 'true', '', '.', ',', 400, 0),
(69, 6, 'JPY', 'Japanese Yen', '¥', 'null', 1, 'true', '&#x00A5;', '.', ',', 392, 0),
(70, 100, 'KES', 'Kenyan Shilling', 'KSh', 'Cent', 100, 'true', '', '.', ',', 404, 0),
(71, 100, 'KGS', 'Kyrgyzstani Som', 'som', 'Tyiyn', 100, 'false', '', '.', ',', 417, 0),
(72, 100, 'KHR', 'Cambodian Riel', '៛', 'Sen', 100, 'false', '&#x17DB;', '.', ',', 116, 0),
(73, 100, 'KMF', 'Comorian Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 174, 0),
(74, 100, 'KPW', 'North Korean Won', '₩', 'Chŏn', 100, 'false', '&#x20A9;', '.', ',', 408, 0),
(75, 100, 'KRW', 'South Korean Won', '₩', 'null', 1, 'true', '&#x20A9;', '.', ',', 410, 0),
(76, 100, 'KWD', 'Kuwaiti Dinar', 'د.ك', 'Fils', 1000, 'true', '', '.', ',', 414, 0),
(77, 100, 'KYD', 'Cayman Islands Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 136, 0),
(78, 100, 'KZT', 'Kazakhstani Tenge', '〒', 'Tiyn', 100, 'false', '', '.', ',', 398, 0),
(79, 100, 'LAK', 'Lao Kip', '₭', 'Att', 100, 'false', '&#x20AD;', '.', ',', 418, 0),
(80, 100, 'LBP', 'Lebanese Pound', 'ل.ل', 'Piastre', 100, 'true', '&#x00A3;', '.', ',', 422, 0),
(81, 100, 'LKR', 'Sri Lankan Rupee', '₨', 'Cent', 100, 'false', '&#x0BF9;', '.', ',', 144, 0),
(82, 100, 'LRD', 'Liberian Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 430, 0),
(83, 100, 'LSL', 'Lesotho Loti', 'L', 'Sente', 100, 'false', '', '.', ',', 426, 0),
(84, 100, 'LTL', 'Lithuanian Litas', 'Lt', 'Centas', 100, 'false', '', '.', ',', 440, 0),
(85, 100, 'LVL', 'Latvian Lats', 'Ls', 'Santīms', 100, 'true', '', '.', ',', 428, 0),
(86, 100, 'LYD', 'Libyan Dinar', 'ل.د', 'Dirham', 1000, 'false', '', '.', ',', 434, 0),
(87, 100, 'MAD', 'Moroccan Dirham', 'د.م.', 'Centime', 100, 'false', '', '.', ',', 504, 0),
(88, 100, 'MDL', 'Moldovan Leu', 'L', 'Ban', 100, 'false', '', '.', ',', 498, 0),
(89, 100, 'MGA', 'Malagasy Ariary', 'Ar', 'Iraimbilanja', 5, 'true', '', '.', ',', 969, 0),
(90, 100, 'MKD', 'Macedonian Denar', 'ден', 'Deni', 100, 'false', '', '.', ',', 807, 0),
(91, 100, 'MMK', 'Myanmar Kyat', 'K', 'Pya', 100, 'false', '', '.', ',', 104, 0),
(92, 100, 'MNT', 'Mongolian Tögrög', '₮', 'Möngö', 100, 'false', '&#x20AE;', '.', ',', 496, 0),
(93, 100, 'MOP', 'Macanese Pataca', 'P', 'Avo', 100, 'false', '', '.', ',', 446, 0),
(94, 100, 'MRO', 'Mauritanian Ouguiya', 'UM', 'Khoums', 5, 'false', '', '.', ',', 478, 0),
(95, 100, 'MUR', 'Mauritian Rupee', '₨', 'Cent', 100, 'true', '&#x20A8;', '.', ',', 480, 0),
(96, 100, 'MVR', 'Maldivian Rufiyaa', 'MVR', 'Laari', 100, 'false', '', '.', ',', 462, 0),
(97, 100, 'MWK', 'Malawian Kwacha', 'MK', 'Tambala', 100, 'false', '', '.', ',', 454, 0),
(98, 100, 'MXN', 'Mexican Peso', '$', 'Centavo', 100, 'true', '$', '.', ',', 484, 0),
(99, 100, 'MYR', 'Malaysian Ringgit', 'RM', 'Sen', 100, 'true', '', '.', ',', 458, 0),
(100, 100, 'MZN', 'Mozambican Metical', 'MTn', 'Centavo', 100, 'true', '', ',', '.', 943, 0),
(101, 100, 'NAD', 'Namibian Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 516, 0),
(102, 100, 'NGN', 'Nigerian Naira', '₦', 'Kobo', 100, 'false', '&#x20A6;', '.', ',', 566, 0),
(103, 100, 'NIO', 'Nicaraguan Córdoba', 'C$', 'Centavo', 100, 'false', '', '.', ',', 558, 0),
(104, 100, 'NOK', 'Norwegian Krone', 'kr', 'Øre', 100, 'true', 'kr', ',', '.', 578, 0),
(105, 100, 'NPR', 'Nepalese Rupee', '₨', 'Paisa', 100, 'true', '&#x20A8;', '.', ',', 524, 0),
(106, 100, 'NZD', 'New Zealand Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 554, 0),
(107, 100, 'OMR', 'Omani Rial', 'ر.ع.', 'Baisa', 1000, 'true', '&#xFDFC;', '.', ',', 512, 0),
(108, 100, 'PAB', 'Panamanian Balboa', 'B/.', 'Centésimo', 100, 'false', '', '.', ',', 590, 0),
(109, 100, 'PEN', 'Peruvian Nuevo Sol', 'S/.', 'Céntimo', 100, 'true', 'S/.', '.', ',', 604, 0),
(110, 100, 'PGK', 'Papua New Guinean Kina', 'K', 'Toea', 100, 'false', '', '.', ',', 598, 0),
(111, 100, 'PHP', 'Philippine Peso', '₱', 'Centavo', 100, 'true', '&#x20B1;', '.', ',', 608, 0),
(112, 100, 'PKR', 'Pakistani Rupee', '₨', 'Paisa', 100, 'true', '&#x20A8;', '.', ',', 586, 0),
(113, 100, 'PLN', 'Polish Złoty', 'zł', 'Grosz', 100, 'false', 'z&#322;', ',', '', 985, 0),
(114, 100, 'PYG', 'Paraguayan Guaraní', '₲', 'Céntimo', 100, 'true', '&#x20B2;', '.', ',', 600, 0),
(115, 100, 'QAR', 'Qatari Riyal', 'ر.ق', 'Dirham', 100, 'false', '&#xFDFC;', '.', ',', 634, 0),
(116, 100, 'RON', 'Romanian Leu', 'Lei', 'Bani', 100, 'true', '', ',', '.', 946, 0),
(117, 100, 'RSD', 'Serbian Dinar', 'РСД', 'Para', 100, 'true', '', '.', ',', 941, 0),
(118, 100, 'RUB', 'Russian Ruble', 'р.', 'Kopek', 100, 'false', '&#x0440;&#x0443;&#x0431;', ',', '.', 643, 0),
(119, 100, 'RWF', 'Rwandan Franc', 'FRw', 'Centime', 100, 'false', '', '.', ',', 646, 0),
(120, 100, 'SAR', 'Saudi Riyal', 'ر.س', 'Hallallah', 100, 'true', '&#xFDFC;', '.', ',', 682, 0),
(121, 100, 'SBD', 'Solomon Islands Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 90, 0),
(122, 100, 'SCR', 'Seychellois Rupee', '₨', 'Cent', 100, 'false', '&#x20A8;', '.', ',', 690, 0),
(123, 100, 'SDG', 'Sudanese Pound', '£', 'Piastre', 100, 'true', '', '.', ',', 938, 0),
(124, 100, 'SEK', 'Swedish Krona', 'kr', 'Öre', 100, 'false', '', ',', '', 752, 0),
(125, 100, 'SGD', 'Singapore Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 702, 0),
(126, 100, 'SHP', 'Saint Helenian Pound', '£', 'Penny', 100, 'false', '&#x00A3;', '.', ',', 654, 0),
(127, 100, 'SKK', 'Slovak Koruna', 'Sk', 'Halier', 100, 'true', '', '.', ',', 703, 0),
(128, 100, 'SLL', 'Sierra Leonean Leone', 'Le', 'Cent', 100, 'false', '', '.', ',', 694, 0),
(129, 100, 'SOS', 'Somali Shilling', 'Sh', 'Cent', 100, 'false', '', '.', ',', 706, 0),
(130, 100, 'SRD', 'Surinamese Dollar', '$', 'Cent', 100, 'false', '', '.', ',', 968, 0),
(131, 100, 'SSP', 'South Sudanese Pound', '£', 'piaster', 100, 'false', '&#x00A3;', '.', ',', 728, 0),
(132, 100, 'STD', 'São Tomé and Príncipe Dobra', 'Db', 'Cêntimo', 100, 'false', '', '.', ',', 678, 0),
(133, 100, 'SVC', 'Salvadoran Colón', '₡', 'Centavo', 100, 'true', '&#x20A1;', '.', ',', 222, 0),
(134, 100, 'SYP', 'Syrian Pound', '£S', 'Piastre', 100, 'false', '&#x00A3;', '.', ',', 760, 0),
(135, 100, 'SZL', 'Swazi Lilangeni', 'L', 'Cent', 100, 'true', '', '.', ',', 748, 0),
(136, 100, 'THB', 'Thai Baht', '฿', 'Satang', 100, 'true', '&#x0E3F;', '.', ',', 764, 0),
(137, 100, 'TJS', 'Tajikistani Somoni', 'ЅМ', 'Diram', 100, 'false', '', '.', ',', 972, 0),
(138, 100, 'TMT', 'Turkmenistani Manat', 'T', 'Tenge', 100, 'false', '', '.', ',', 934, 0),
(139, 100, 'TND', 'Tunisian Dinar', 'د.ت', 'Millime', 1000, 'false', '', '.', ',', 788, 0),
(140, 100, 'TOP', 'Tongan Paʻanga', 'T$', 'Seniti', 100, 'true', '', '.', ',', 776, 0),
(141, 100, 'TRY', 'Turkish Lira', 'TL', 'kuruş', 100, 'false', '', ',', '.', 949, 0),
(142, 100, 'TTD', 'Trinidad and Tobago Dollar', '$', 'Cent', 100, 'false', '$', '.', ',', 780, 0),
(143, 100, 'TWD', 'New Taiwan Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 901, 0),
(144, 100, 'TZS', 'Tanzanian Shilling', 'Sh', 'Cent', 100, 'true', '', '.', ',', 834, 0),
(145, 100, 'UAH', 'Ukrainian Hryvnia', '₴', 'Kopiyka', 100, 'false', '&#x20B4;', '.', ',', 980, 0),
(146, 100, 'UGX', 'Ugandan Shilling', 'USh', 'Cent', 100, 'false', '', '.', ',', 800, 0),
(147, 1, 'USD', 'United States Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 840, 0),
(148, 100, 'UYU', 'Uruguayan Peso', '$', 'Centésimo', 100, 'true', '&#x20B1;', ',', '.', 858, 0),
(149, 100, 'UZS', 'Uzbekistani Som', 'null', 'Tiyin', 100, 'false', '', '.', ',', 860, 0),
(150, 100, 'VEF', 'Venezuelan Bolívar', 'Bs F', 'Céntimo', 100, 'true', '', ',', '.', 937, 0),
(151, 100, 'VND', 'Vietnamese Đồng', '₫', 'Hào', 10, 'true', '&#x20AB;', ',', '.', 704, 0),
(152, 100, 'VUV', 'Vanuatu Vatu', 'Vt', 'null', 1, 'true', '', '.', ',', 548, 0),
(153, 100, 'WST', 'Samoan Tala', 'T', 'Sene', 100, 'false', '', '.', ',', 882, 0),
(154, 100, 'XAF', 'Central African Cfa Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 950, 0),
(155, 100, 'XAG', 'Silver (Troy Ounce)', 'oz t', 'oz', 1, 'false', '', '.', ',', 961, 0),
(156, 100, 'XAU', 'Gold (Troy Ounce)', 'oz t', 'oz', 1, 'false', '', '.', ',', 959, 0),
(157, 100, 'XCD', 'East Caribbean Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 951, 0),
(158, 100, 'XDR', 'Special Drawing Rights', 'SDR', '', 1, 'false', '$', '.', ',', 960, 0),
(159, 100, 'XOF', 'West African Cfa Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 952, 0),
(160, 100, 'XPF', 'Cfp Franc', 'Fr', 'Centime', 100, 'false', '', '.', ',', 953, 0),
(161, 100, 'YER', 'Yemeni Rial', '﷼', 'Fils', 100, 'false', '&#xFDFC;', '.', ',', 886, 0),
(162, 100, 'ZAR', 'South African Rand', 'R', 'Cent', 100, 'true', '&#x0052;', '.', ',', 710, 0),
(163, 100, 'ZMK', 'Zambian Kwacha', 'ZK', 'Ngwee', 100, 'false', '', '.', ',', 894, 0),
(164, 100, 'ZMW', 'Zambian Kwacha', 'ZK', 'Ngwee', 100, 'false', '', '.', ',', 967, 0),
(165, 1, 'USD', 'United States Dollar', '$', 'Cent', 100, 'true', '$', '.', ',', 840, 0);

-- --------------------------------------------------------

--
-- Table structure for table `custom_pages`
--

CREATE TABLE `custom_pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_title` varchar(512) DEFAULT NULL,
  `url_slug` varchar(512) DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order_id` int(11) NOT NULL DEFAULT 1,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `position` varchar(20) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `display_in` enum('col-1','col-2','col-3','col-4') DEFAULT NULL,
  `meta_image` varchar(1024) DEFAULT NULL,
  `description` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `custom_pages`
--

INSERT INTO `custom_pages` (`id`, `title`, `meta_title`, `url_slug`, `body`, `is_active`, `order_id`, `meta_keywords`, `meta_description`, `update_by`, `created_by`, `created_at`, `updated_at`, `position`, `updated_by`, `display_in`, `meta_image`, `description`) VALUES
(4, 'Privacy Policy', NULL, 'privacy-policy', 'dfdf', 1, 1, NULL, NULL, NULL, 1, '2022-11-26 10:03:52', '2024-05-29 11:52:01', NULL, 1, NULL, NULL, NULL),
(5, 'Terms and Conditions', NULL, 'terms-and-conditions', '<span style=\"font-weight: bolder; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify; margin: 0px; padding: 0px;\">Lorem Ipsum</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">&nbsp;</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span>', 1, 1, NULL, NULL, NULL, 1, '2022-11-26 10:17:15', '2024-05-29 09:13:40', NULL, 1, NULL, NULL, NULL),
(16, 'Home', 'The Best Digital Business Card App', 'home', 'dfdf', 1, 1, 'taponlink', 'HiHello’s Software Platform for Digital Brand and Identity enables individuals, small businesses, and enterprise companies to leverage digital business cards, email signatures, and virtual backgrounds to present their brand consistently and generate and c', NULL, 1, '2022-11-26 10:03:52', '2024-05-29 11:52:01', NULL, 1, NULL, NULL, 'HiHello’s Software Platform for Digital Brand and Identity enables individuals, small businesses, and enterprise companies to leverage digital business cards, email signatures, and virtual backgrounds to present their brand consistently and generate and capture leads to grow their business.'),
(17, 'Trust Report', NULL, 'trust-report', NULL, 1, 1, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'Privacy Policy', NULL, 'privacy-policy', NULL, 1, 2, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(19, 'Privacy Notice', NULL, 'privacy-notice', NULL, 1, 3, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Terms of Service', NULL, 'terms-of-service', NULL, 1, 4, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'Data Privacy Addendum', NULL, 'data-privacy-addendum', NULL, 1, 5, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'Refund Policy', NULL, 'refund-policy', NULL, 1, 6, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'Shipping Policy', NULL, 'shipping-policy', NULL, 1, 7, NULL, NULL, NULL, NULL, '2024-10-17 13:29:37', NULL, NULL, NULL, NULL, NULL, NULL),
(24, 'About us', 'about us', 'about-us', '<div class=\"\" bis_skin_checked=\"1\" style=\"padding-bottom: 80px; color: rgb(33, 37, 41); font-family: \" nunito=\"\" sans\",=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\"><div class=\"container\" bis_skin_checked=\"1\" style=\"--bs-gutter-x: 1.5rem; --bs-gutter-y: 0; width: 1320px; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5); max-width: 1320px;\"><div class=\"heading text-center\" bis_skin_checked=\"1\"><h3 class=\"fw-bold\" style=\"font-weight: 700 !important;\">The Story Behind Taponlink</h3></div><div class=\"row d-flex justify-content-center mt-3\" bis_skin_checked=\"1\" style=\"--bs-gutter-x: 1.5rem; --bs-gutter-y: 0; margin-right: calc(-.5 * var(--bs-gutter-x)); margin-left: calc(-.5 * var(--bs-gutter-x));\"><div class=\"col-xl-8 about-content\" bis_skin_checked=\"1\" style=\"flex-basis: auto; width: 880px; max-width: 100%; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5); margin-top: var(--bs-gutter-y); font-size: 17px;\"><p>Our Co-founder and CEO, Manu Kumar, has never been a fan of paper business cards. In 2009 Manu co-founded CardMunch, a service that converted paper business cards into digital contacts. After getting acquired by LinkedIn in 2011, CardMunch was quietly shut down.</p><p>Manu was still determined to create a product that solved the problem of contact exchange and management; he just needed someone to build it. In 2017 Manu was introduced to Hari Ravi—a recent graduate from Caltech’s Computer Science program—who wanted to start a company, but didn’t know where to begin. Manu and Hari teamed up, and officially launched HiHello in early 2018.</p><p>Today, HiHello helps people around the world connect and share information. HiHello gives people a platform where they can create and share their own digital business cards, scan paper cards (much like its predecessor, CardMunch), and manage their contacts.</p><p>While HiHello is headquartered in Palo Alto, California, most of the team works remotely. Our team is passionate about the impact we’re making in the networking space, and we’re hiring! Visit our careers page if you’d like to be part of our journey.</p></div></div></div></div><div class=\"pt-5 pb-8 mt-3\" bis_skin_checked=\"1\" style=\"padding-bottom: 80px; color: rgb(33, 37, 41); font-family: \" nunito=\"\" sans\",=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\"><div class=\"container\" bis_skin_checked=\"1\" style=\"--bs-gutter-x: 1.5rem; --bs-gutter-y: 0; width: 1320px; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5); max-width: 1320px;\"><div class=\"heading text-center\" bis_skin_checked=\"1\"><h3 class=\"fw-bold\" style=\"font-weight: 700 !important;\">Taponlink Co-founders</h3></div><div class=\"row d-flex justify-content-center mt-3\" bis_skin_checked=\"1\" style=\"--bs-gutter-x: 1.5rem; --bs-gutter-y: 0; margin-right: calc(-.5 * var(--bs-gutter-x)); margin-left: calc(-.5 * var(--bs-gutter-x));\"><div class=\"col-xl-8 about-content\" bis_skin_checked=\"1\" style=\"flex-basis: auto; width: 880px; max-width: 100%; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5); margin-top: var(--bs-gutter-y); font-size: 17px;\"><p>Dr. Manu Kumar is an entrepreneur with a proven track record for starting and building successful companies.</p><p>His passion for coding began at age 13, when he attended a summer camp. Four years later Manu moved from India to Pittsburgh, PA to attend Carnegie Mellon University, where he received his B.S. in Electrical and Computer Engineering and a M.S. in Software Engineering. While he was a student there he started his first company, SneakerLabs, Inc., which was acquired in a deal valued at over $100M in early 2000.</p><p>Later that year he became the CEO of iMeet, Inc., which later merged with Netspoke in 2002. Manu stayed on the Board of Directors, but decided to move to Palo Alto, California to pursue a M.S. and a PhD in Computer Science at Stanford University.</p><p>In 2005 Netspoke was sold to Premiere Conferencing. Shortly after Manu began helping the founder of Lytro (formerly known as Refocus Imaging) and became an accidental investor after writing his first check to encourage the founder to get the company going.</p><p>In 2005 Netspoke was sold to Premiere Conferencing. Shortly after Manu began helping the founder of Lytro (formerly known as Refocus Imaging) and became an accidental investor after writing his first check to encourage the founder to get the company going.</p></div></div></div></div>', 1, 1, 'about-us', 'about us', NULL, NULL, '2024-10-17 13:29:37', '2024-11-27 07:09:39', NULL, 2, NULL, 'uploads/admin/about-banner-6746c5b320c9c.jpg', NULL),
(25, 'help-center', 'help-center', 'help-center', '', 1, 1, 'help-center', 'help-center', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(26, 'The Digital Business Card', 'Connect with your customerS, anytime, anywhere', 'digital-business-cards', '', 1, 1, 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(27, 'The Digital Business Card', 'Connect with your customerS, anytime, anywhere', 'sharing-business-card', '', 1, 1, 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(28, 'The Digital Business Card', 'Connect with your customerS, anytime, anywhere', 'nfc-business-cards', '', 1, 1, 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', 'Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(29, 'Email Signature', 'MAKE AN IMPRESSION WITH EVERY EMAIL', 'email-signature', '', 1, 1, 'Transform each email into a polished, professional display of your contact information.', 'Transform each email into a polished, professional display of your contact information.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(30, 'NOT YOUR AVERAGE ADDRESS BOOK', 'Business Contact Manager', 'business-contact-manager', '', 1, 1, 'Transform each email into a polished, professional display of your contact information.', 'Treat your business contacts like business contacts with a contact manager made for professionals.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(31, 'NEVER MISS AN OPPORTUNITY', 'Business Card Scanner', 'business-card-scanner', '', 1, 1, 'Transform each email into a polished, professional display of your contact information.', 'Instantly transcribe and sync paper business cards to your CRM with an AI-powered business card scanner.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(32, 'NEVER MISS AN OPPORTUNITY', 'Business Card Scanner', 'press', '', 1, 1, 'Transform each email into a polished, professional display of your contact information.', 'Instantly transcribe and sync paper business cards to your CRM with an AI-powered business card scanner.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL),
(33, 'NEVER MISS AN OPPORTUNITY', 'Business Card Scanner', 'careers', '', 1, 1, 'Transform each email into a polished, professional display of your contact information.', 'Instantly transcribe and sync paper business cards to your CRM with an AI-powered business card scanner.', NULL, NULL, '2024-10-17 13:29:37', '2024-11-02 07:43:53', NULL, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `order_id` int(11) NOT NULL DEFAULT 1,
  `update_by` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `category_id`, `title`, `body`, `status`, `order_id`, `update_by`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
(3, 1, 'What if I need help or support?', 'Our customer support team is here to help! You can reach out to us via email or through our support chat for any questions or assistance you may need.', 1, 1, NULL, 1, '2023-01-14 11:24:58', '2024-11-04 12:11:04', 1),
(4, 1, 'How do I create my digital vCard on Taponlink?', 'Creating your digital vCard is easy! Simply sign up for an account, fill in your contact details, customize your design, and you’ll have your unique vCard ready to share in minutes.', 1, 2, NULL, 1, '2023-01-15 05:15:20', '2024-11-04 12:05:49', 1),
(5, 1, 'Can I update my vCard information anytime?', 'Yes! One of the key benefits of a digital vCard is that you can update your information anytime. Simply log into your TapOnLink account and make the necessary changes.', 1, 3, NULL, 1, '2023-01-16 10:36:48', '2024-11-04 12:06:23', 1),
(7, 1, 'How do I share my digital business card?', 'You can share your digital business card via a QR code, a direct link, or through various social media platforms. Just choose your preferred sharing method, and you’re good to go!', 1, 4, NULL, 73, '2023-01-27 06:14:35', '2024-11-04 12:07:34', 1),
(8, 1, 'Are digital business cards eco-friendly?', 'Absolutely! Digital business cards eliminate the need for paper, making them an environmentally friendly choice for networking.', 1, 5, NULL, 73, '2023-01-27 06:27:03', '2024-11-04 12:07:59', 1),
(16, 2, 'What is the best digital business card app?', 'Taponlink is the highest-rated digital business card app in the App Store and the Google Play Store. Whether you’re an individual or a large enterprise company, Taponlink’s digital business card platform is designed to fit your networking needs.', 1, 6, NULL, 1, '2024-10-31 09:48:49', '2024-10-31 09:48:49', NULL),
(17, 2, 'What features are included in my vCard?', 'Our vCard features include customizable contact details, links to social media profiles, the ability to add images and logos, analytics for tracking interactions, and much more.', 1, 7, NULL, 1, '2024-11-04 12:08:50', '2024-11-04 12:08:50', NULL),
(18, 2, 'Do I need an internet connection to access my vCard?', 'You can access your vCard offline if you have the QR code saved or the link saved on your device. However, you will need an internet connection to update or manage your account.', 1, 8, NULL, 1, '2024-11-04 12:09:20', '2024-11-04 12:09:20', NULL),
(19, 2, 'Can I use TapOnLink for personal and professional networking?', 'Yes! TapOnLink is designed for both personal and professional use. You can create separate vCards for different purposes, such as networking events, job hunting, or personal introductions.', 1, 9, NULL, 1, '2024-11-04 12:10:03', '2024-11-04 12:10:03', NULL),
(20, 2, 'Is my information safe with TapOnLink?', 'Yes, we take your privacy seriously. All your information is securely stored, and you have full control over what details you share and with whom.', 1, 10, NULL, 1, '2024-11-04 12:10:21', '2024-11-04 12:10:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `faq_categories`
--

CREATE TABLE `faq_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq_categories`
--

INSERT INTO `faq_categories` (`id`, `name`, `slug`, `order_number`, `status`, `created_at`, `updated_at`) VALUES
(1, 'General', 'general', 1, 1, '2024-10-31 02:58:50', '2024-10-31 02:58:50'),
(2, 'Normal', 'normal', 2, 1, '2024-10-31 03:06:33', '2024-10-31 03:06:33');

-- --------------------------------------------------------

--
-- Table structure for table `fields_inputs`
--

CREATE TABLE `fields_inputs` (
  `id` int(11) NOT NULL,
  `fields_section_id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` enum('link','username','email','number','date','note','address','pdf','phone') NOT NULL,
  `base_link` varchar(512) NOT NULL,
  `label_type` enum('text','dropdown') NOT NULL,
  `label_dropdown_options` varchar(1024) DEFAULT NULL COMMENT 'json data',
  `placeholder` varchar(512) DEFAULT NULL,
  `icon` varchar(512) NOT NULL COMMENT 'recommended fontwasome',
  `is_paid` int(11) NOT NULL DEFAULT 0 COMMENT '0=free,1=paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fields_inputs`
--

INSERT INTO `fields_inputs` (`id`, `fields_section_id`, `name`, `status`, `order_id`, `created_at`, `updated_at`, `type`, `base_link`, `label_type`, `label_dropdown_options`, `placeholder`, `icon`, `is_paid`) VALUES
(1, 1, 'website', 1, 1, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter your website URL', 'fas fa-globe', 0),
(2, 1, 'link', 1, 2, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter a link', 'fas fa-link', 0),
(3, 1, 'instagram', 1, 3, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://instagram.com', 'text', NULL, '@username', 'fab fa-instagram', 0),
(4, 1, 'email', 1, 4, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'email', '', 'dropdown', '[\"personal\",\"work\"]', 'Enter your email address', 'fas fa-envelope', 0),
(5, 1, 'linkedin', 1, 5, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://instagram.com', 'text', NULL, 'Enter your LinkedIn profile', 'fab fa-linkedin', 0),
(6, 1, 'facebook', 1, 6, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://facebook.com', 'text', NULL, 'Enter your Facebook URL', 'fab fa-facebook', 1),
(7, 2, 'x.com', 1, 7, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://x.com', 'text', NULL, '@username', 'fab fa-x', 0),
(8, 2, 'snapchat', 1, 8, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://snapchat.com', 'text', NULL, 'Enter your Snapchat username', 'fab fa-snapchat-ghost', 0),
(9, 2, 'pinterest', 1, 9, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://pinterest.com', 'text', NULL, 'Enter your Pinterest profile', 'fab fa-pinterest', 0),
(10, 2, 'tiktok', 1, 10, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://tiktok.com', 'text', NULL, 'Enter your TikTok URL', 'fab fa-tiktok', 1),
(11, 2, 'xing', 1, 11, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter your Xing profile', 'fab fa-xing', 0),
(12, 3, 'whatsapp', 1, 12, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'number', 'https://wa.me', 'text', NULL, 'Enter your WhatsApp phone number', 'fab fa-whatsapp', 0),
(13, 3, 'telegram', 1, 13, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://telegram.me', 'text', NULL, 'Enter your Telegram username', 'fab fa-telegram-plane', 0),
(14, 3, 'discord', 1, 14, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://discord.com', 'text', NULL, 'Enter your Discord username', 'fab fa-discord', 0),
(15, 3, 'wechat', 1, 15, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'number', 'https://wechat.com', '', NULL, 'Enter your WeChat ID', 'fab fa-weixin', 0),
(16, 3, 'line', 1, 16, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://line.me', 'text', NULL, 'Enter your Line ID', 'fab fa-line', 0),
(17, 3, 'signal', 1, 17, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'number', 'https://signal.org', 'text', NULL, 'Enter your Signal number', 'fa-brands fa-signal-messenger', 0),
(18, 3, 'phone', 1, 18, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'number', '', 'dropdown', '[\"home\",\"work\",\"mobile\",\"main\",\"fax\",\"direct\",\"office\"]', 'Enter your phone number', 'fas fa-phone', 0),
(19, 4, 'zoom', 1, 19, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://zoom.us', 'text', NULL, 'Enter your Zoom link', 'fa-solid fa-video', 0),
(20, 4, 'teams', 1, 20, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://teams.microsoft.com', 'text', NULL, 'Enter your Microsoft Teams link', 'fa-solid fa-people-group', 0),
(21, 4, 'meet', 1, 21, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://meet.google.com', 'text', NULL, 'Enter your Google Meet link', 'fa-regular fa-handshake', 0),
(22, 4, 'skype', 1, 22, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', '', 'text', NULL, 'Enter your Skype username', 'fab fa-skype', 0),
(23, 4, 'webex', 1, 23, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://webex.com', 'text', NULL, 'Enter your Webex link', 'fa-brands fa-skype', 0),
(24, 5, 'venmo', 1, 24, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://venmo.com', 'text', NULL, 'Enter your Venmo username', 'fa-brands fa-vimeo-v', 0),
(25, 5, 'paypal', 1, 25, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://paypal.com', 'text', NULL, 'Enter your PayPal email', 'fab fa-cc-paypal', 1),
(26, 5, 'cash_app', 1, 26, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://cash.app', 'text', NULL, 'Enter your Cash App ID', 'fab fa-cc-apple-pay', 0),
(27, 5, 'zelle', 1, 27, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://zellepay.com', 'text', NULL, 'Enter your Zelle ID', 'fa-solid fa-z', 0),
(28, 6, 'youtube', 1, 28, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter your YouTube channel URL', 'fab fa-youtube', 1),
(29, 6, 'vimeo', 1, 29, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://vimeo.com', 'text', NULL, 'Enter your Vimeo URL', 'fab fa-vimeo-v', 0),
(30, 6, 'twitch', 1, 30, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://twitch.tv', 'text', NULL, 'Enter your Twitch URL', 'fab fa-twitch', 0),
(31, 6, 'brightcove', 1, 31, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter your Brightcove URL', 'fa fa-video', 1),
(32, 7, 'spotify', 1, 32, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://spotify.com', 'text', NULL, 'Enter your Spotify profile', 'fab fa-spotify', 0),
(33, 7, 'apple_music', 1, 33, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://apple.com/music', 'text', NULL, 'Enter your Apple Music profile', 'fab fa-apple', 0),
(34, 7, 'soundcloud', 1, 34, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://soundcloud.com', 'text', NULL, 'Enter your SoundCloud URL', 'fab fa-soundcloud', 0),
(35, 8, 'behance', 1, 35, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://behance.net', 'text', NULL, 'Enter your Behance profile', 'fab fa-behance', 0),
(36, 8, 'dribbble', 1, 36, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://dribbble.com', 'text', NULL, 'Enter your Dribbble profile', 'fab fa-dribbble', 0),
(37, 9, 'psn', 1, 37, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://playstation.com', 'text', NULL, 'Enter your PSN ID', 'fab fa-playstation', 0),
(38, 9, 'xbox_live', 1, 38, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://xbox.com', 'text', NULL, 'Enter your Xbox Live ID', 'fab fa-xbox', 0),
(39, 9, 'nintendo', 1, 39, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://nintendo.com', 'text', NULL, 'Enter your Nintendo ID', 'fa-solid fa-gamepad', 0),
(40, 10, 'github', 1, 40, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://github.com', 'text', NULL, 'Enter your GitHub profile', 'fab fa-github', 0),
(41, 10, 'calendly', 1, 41, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://calendly.com', 'text', NULL, 'Enter your Calendly link', 'fas fa-calendar-alt', 0),
(42, 10, 'pdf', 1, 42, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'pdf', '', 'text', NULL, 'Enter the link to your PDF document', 'fas fa-file-pdf', 1),
(43, 10, 'patreon', 1, 43, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://patreon.com', 'text', NULL, 'Enter your Patreon URL', 'fab fa-patreon', 0),
(44, 10, 'bookings', 1, 44, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'link', '', 'text', NULL, 'Enter your Booking link', 'fas fa-calendar-check', 0),
(45, 10, 'note', 1, 45, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'note', '', 'text', NULL, 'Enter a note', 'fas fa-sticky-note', 0),
(46, 10, 'yelp', 1, 46, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'username', 'https://yelp.com', 'text', NULL, 'Enter your Yelp link', 'fab fa-yelp', 0),
(47, 10, 'address', 1, 47, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'address', '', 'dropdown', '[\"home\",\"work\",\"mailing\"]', 'Enter your address', 'fas fa-map-marker-alt', 0),
(48, 10, 'important date', 1, 48, '2024-11-06 12:29:56', '2024-11-06 12:29:56', 'date', '', 'dropdown', '[\"Birthday\",\"Anniversary\"]', 'Enter an important date', 'fas fa-calendar-day', 0);

-- --------------------------------------------------------

--
-- Table structure for table `fields_sections`
--

CREATE TABLE `fields_sections` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fields_sections`
--

INSERT INTO `fields_sections` (`id`, `name`, `status`, `order_id`, `created_at`, `updated_at`) VALUES
(1, 'Most Popular', 1, 1, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(2, 'Social', 1, 2, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(3, 'Communication', 1, 3, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(4, 'Conferencing', 1, 4, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(5, 'Payment', 1, 5, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(6, 'Video', 1, 6, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(7, 'Music', 1, 7, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(8, 'Design', 1, 8, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(9, 'Gaming', 1, 9, '2024-11-06 08:50:16', '2024-11-06 08:50:16'),
(10, 'Other', 1, 10, '2024-11-06 08:50:16', '2024-11-06 08:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `help_centers`
--

CREATE TABLE `help_centers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `short_description` varchar(512) DEFAULT NULL,
  `logo` varchar(1024) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `help_centers`
--

INSERT INTO `help_centers` (`id`, `title`, `short_description`, `logo`, `status`, `order_id`, `created_at`, `updated_at`) VALUES
(1, 'dfdf', NULL, NULL, 1, NULL, '2024-11-26 10:58:03', '2024-11-26 10:58:03'),
(2, 'sdsd', 'sdsd', 'uploads/help_center/1732687258-WhatsApp Image 2024-11-19 at 2.04.16 PM.jpeg', 1, 10, '2024-11-27 00:00:58', '2024-11-27 00:00:58');

-- --------------------------------------------------------

--
-- Table structure for table `home_page_contents`
--

CREATE TABLE `home_page_contents` (
  `id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `home_title` varchar(200) DEFAULT NULL,
  `home_description` varchar(1024) DEFAULT NULL,
  `home_video` varchar(1024) DEFAULT NULL,
  `intro_video_thumb` varchar(1024) DEFAULT NULL,
  `intro_video` varchar(1024) DEFAULT NULL,
  `home_btn1` varchar(100) DEFAULT NULL,
  `banner_btn1_link` varchar(1024) DEFAULT NULL,
  `home_btn2` varchar(100) DEFAULT NULL,
  `banner_btn2_link` varchar(512) DEFAULT NULL,
  `promotion_video_title` varchar(200) DEFAULT NULL,
  `promotion_video_thumb` varchar(1024) DEFAULT NULL,
  `promotion_video` varchar(1024) DEFAULT NULL,
  `cont1_title` varchar(200) DEFAULT NULL,
  `cont1_image1` varchar(1024) DEFAULT NULL,
  `cont1_image2` varchar(1024) DEFAULT NULL,
  `cont2_title` varchar(200) DEFAULT NULL,
  `cont2_image1` varchar(1024) DEFAULT NULL,
  `cont2_image2` varchar(1024) DEFAULT NULL,
  `customer_review_image` varchar(1024) DEFAULT NULL,
  `create_card_title` varchar(250) DEFAULT NULL,
  `create_card_subtitle` varchar(250) DEFAULT NULL,
  `create_card_link` varchar(1024) DEFAULT NULL,
  `create_card_image` varchar(1024) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_page_contents`
--

INSERT INTO `home_page_contents` (`id`, `created_at`, `updated_at`, `home_title`, `home_description`, `home_video`, `intro_video_thumb`, `intro_video`, `home_btn1`, `banner_btn1_link`, `home_btn2`, `banner_btn2_link`, `promotion_video_title`, `promotion_video_thumb`, `promotion_video`, `cont1_title`, `cont1_image1`, `cont1_image2`, `cont2_title`, `cont2_image1`, `cont2_image2`, `customer_review_image`, `create_card_title`, `create_card_subtitle`, `create_card_link`, `create_card_image`) VALUES
(1, '2024-06-04 10:27:06', '2024-11-04 05:48:35', 'Instantly Share Your Digital Business Card with Taponlink', 'TapOnLink offers a seamless way to connect and expand your network. Create a digital business card that goes beyond traditional paper—add links, social profiles, and contact info to share with a single tap. Perfect for professionals who want to leave a lasting impression in the digital age.', 'uploads/home_content/5e26302469ca1d0fbae4a601-669a8e18474a4bebd9999eb5-hihello-digital-business-card-hero-desktop-7-19-transcode-672330c7696a6.webm', 'uploads/home_content/poster-672337eea0fea.jpg', 'uploads/home_content/video-672337eea154d.mp4', 'Sign up for', 'http://127.0.0.1:8000/register', 'Contact Sales', 'http://127.0.0.1:8000/contact-sales', 'Share your brand across all channels', 'uploads/home_content/poster2-672337eea1842.jpg', 'uploads/home_content/video2-672337eea1b7c.mp4', 'Smarter contact management', 'uploads/home_content/address-book-672337eea1f6d.png', 'uploads/home_content/address-book2-672337eea259a.png', 'Track and nurture your professional relationships with a smart address book.', 'uploads/home_content/address-book3-672337eea286b.png', 'uploads/home_content/address-book4-672337eea2b2c.png', 'uploads/home_content/gril-with-phone-6723367441d05.webp', 'Create your digital business card today.', 'Get started for free with Taponlink and grow your network.', 'https://taponlink.com/', 'uploads/home_content/app-672337eea2dee.png');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `iso_code` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `direction` varchar(3) NOT NULL DEFAULT 'ltr',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_default` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `name`, `iso_code`, `icon`, `direction`, `created_at`, `updated_at`, `is_default`) VALUES
(1, 'English', 'en', 'uploads/languages/1729337862-001-united-states.png', 'ltr', '2022-08-19 23:31:12', '2024-10-19 05:37:42', 1),
(2, 'Chinese', 'zh', 'uploads/languages/1729321250-china.png', 'ltr', '2022-12-20 09:15:21', '2024-10-29 02:42:31', 1),
(3, 'French', 'fr', 'uploads/languages/1729337871-002-france.png', 'ltr', '2022-12-20 12:47:11', '2024-10-19 05:37:51', 1),
(8, 'Bangla', 'bn', 'uploads/languages/1729331598-bangladesh.png', 'ltr', '2024-10-19 03:53:18', '2024-10-19 03:53:18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 = inactive,\r\n1 = Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_01_18_050842_create_roles_table', 1),
(6, '2023_01_24_100950_create_posts_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\Admin', 1),
(1, 'App\\Models\\Admin', 2),
(1, 'App\\Models\\User', 7),
(2, 'App\\Models\\Admin', 4),
(2, 'App\\Models\\Admin', 5),
(2, 'App\\Models\\Admin', 6),
(2, 'App\\Models\\Admin', 7),
(2, 'App\\Models\\Admin', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `discount` float(14,2) DEFAULT 0.00,
  `coupon_discount` float(14,2) NOT NULL DEFAULT 0.00,
  `total_price` float(14,2) DEFAULT 0.00,
  `payment_fee` float(14,2) NOT NULL DEFAULT 0.00,
  `vat` float(14,2) DEFAULT 0.00,
  `grand_total` float DEFAULT 0,
  `discount_percentage` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 1 COMMENT '1=Shop,2=Vcard',
  `shipping_fname` varchar(512) DEFAULT NULL,
  `shipping_lname` varchar(512) DEFAULT NULL,
  `shipping_address` varchar(1024) DEFAULT NULL,
  `shipping_country` varchar(124) DEFAULT NULL,
  `shipping_city` varchar(124) DEFAULT NULL,
  `shipping_postcode` varchar(50) DEFAULT NULL,
  `shipping_phone` varchar(17) DEFAULT NULL,
  `status` int(2) NOT NULL DEFAULT 0 COMMENT '0=pending, 5=confirm, 10=shipped, 20=delivered, 30= completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_color_id` int(11) DEFAULT NULL,
  `product_color_name` varchar(512) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `line_price` float(13,2) DEFAULT 0.00,
  `total_price` float(14,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `logo` varchar(1024) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `comment` varchar(1024) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `title`, `logo`, `status`, `order_id`, `created_at`, `updated_at`, `comment`) VALUES
(2, 'Google', 'assets/front/images/brand/1.svg', 1, 1, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'HiHello may just be the best digital business card you have ever\n                            seen'),
(3, 'Google', 'assets/front/images/brand/2.svg', 1, 2, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'With a few taps, you can easily share any card with anyone, no matter\n                            whether they use HiHello.'),
(4, 'Google', 'assets/front/images/brand/3.svg', 1, 3, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections'),
(5, 'Google', 'assets/front/images/brand/4.webp', 1, 4, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'Your contacts list is your most important social networking.'),
(6, 'Google', 'assets/front/images/brand/5.svg', 1, 5, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'HiHello may just be the best digital business card you have ever seen'),
(7, 'Google', 'assets/front/images/brand/6.svg', 1, 6, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections'),
(8, 'Google', 'assets/front/images/brand/7.svg', 1, 7, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'HiHello may just be the best digital business card you have ever\n                            seen'),
(9, 'Google', 'assets/front/images/brand/8.svg', 1, 8, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections'),
(10, 'Google', 'assets/front/images/brand/9.svg', 1, 9, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections'),
(11, 'Google', 'assets/front/images/brand/10.svg', 1, 10, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'HiHello may just be the best digital business card you have ever\n                            seen'),
(12, 'Google', 'assets/front/images/brand/11.svg', 1, 11, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections'),
(13, 'Google', 'assets/front/images/brand/12.svg', 1, 12, '2024-09-29 09:51:41', '2024-09-29 09:51:41', 'A convenient option for new networking connections');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(124) NOT NULL,
  `group_name` varchar(124) DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `no_of_vcards` int(11) DEFAULT NULL,
  `price` double(8,2) DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `frequency` int(11) NOT NULL DEFAULT 1 COMMENT '1 = Month, 2 = Year',
  `day` int(11) NOT NULL DEFAULT 0,
  `is_default` int(11) NOT NULL DEFAULT 0,
  `digital_wallet` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = No , 1 = Yes',
  `order_number` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `self_branding` int(11) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes',
  `analytics` int(11) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `no_of_vcards`, `price`, `status`, `frequency`, `day`, `is_default`, `digital_wallet`, `order_number`, `created_at`, `updated_at`, `created_by`, `updated_by`, `self_branding`, `analytics`) VALUES
(1, 'Free', 1, 0.00, 1, 1, 30, 1, 0, 1, NULL, '2024-06-23 16:54:33', NULL, NULL, 0, 0),
(2, 'Gold', 50, 1.99, 1, 2, 30, 0, 0, 4, NULL, '2024-07-02 13:49:56', NULL, NULL, 1, 1),
(3, 'Enterprise', 1000, 5000.00, 0, 2, 365, 0, 1, 3, '2024-06-09 16:06:51', '2024-06-29 13:22:55', NULL, NULL, 1, 1),
(4, 'Paki Logan', 165, 0.01, 1, 1, 753, 0, 1, 660, '2024-06-09 16:47:19', '2024-07-02 13:50:13', NULL, NULL, 1, 1),
(5, 'Platinum', 2, 25.00, 1, 1, 30, 0, 0, 2, '2024-06-11 14:58:20', '2024-06-23 16:54:22', NULL, NULL, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `plan_features`
--

CREATE TABLE `plan_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `feature_name` varchar(500) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_features`
--

INSERT INTO `plan_features` (`id`, `plan_id`, `feature_name`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
(131, 3, 'Add Your Photo, Contact Details, Bio, Logo and Links', NULL, '2024-06-29 13:22:55', '2024-06-29 13:22:55', NULL),
(132, 3, 'Import contacts from or export vCards to other platforms and devices', NULL, '2024-06-29 13:22:55', '2024-06-29 13:22:55', NULL),
(133, 3, 'Easily share vCards with individuals or groups via email, messaging apps, or social media.', NULL, '2024-06-29 13:22:55', '2024-06-29 13:22:55', NULL),
(138, 2, 'Add Your Photo, Contact Details, Bio, Logo and Links', NULL, '2024-07-02 13:49:56', '2024-07-02 13:49:56', NULL),
(139, 2, 'Create Unique Digital Business Card', NULL, '2024-07-02 13:49:56', '2024-07-02 13:49:56', NULL),
(140, 2, 'Unlimited Card Sharing', NULL, '2024-07-02 13:49:56', '2024-07-02 13:49:56', NULL),
(141, 2, 'Contact Exchange', NULL, '2024-07-02 13:49:56', '2024-07-02 13:49:56', NULL),
(142, 4, 'Wanda Pratt', NULL, '2024-07-02 13:50:13', '2024-07-02 13:50:13', NULL),
(143, 4, 'Guinevere Blevins', NULL, '2024-07-02 13:50:13', '2024-07-02 13:50:13', NULL),
(144, 4, 'Len Henderson', NULL, '2024-07-02 13:50:13', '2024-07-02 13:50:13', NULL),
(145, 1, 'Add Your Photo, Contact Details, Bio, Logo and Links', NULL, '2024-11-26 06:39:07', '2024-11-26 06:39:07', NULL),
(146, 1, 'Create Unique Digital Business Card', NULL, '2024-11-26 06:39:07', '2024-11-26 06:39:07', NULL),
(147, 1, 'Unlimited Card Sharing', NULL, '2024-11-26 06:39:07', '2024-11-26 06:39:07', NULL),
(148, 1, 'Contact Exchange', NULL, '2024-11-26 06:39:07', '2024-11-26 06:39:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_cat_id` int(11) DEFAULT NULL,
  `product_cat_slug` varchar(512) NOT NULL,
  `code` int(11) DEFAULT NULL,
  `name` varchar(1024) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` float(13,2) DEFAULT 0.00,
  `description` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_cat_id`, `product_cat_slug`, `code`, `name`, `slug`, `status`, `order_id`, `created_at`, `updated_at`, `price`, `description`) VALUES
(1, 29, 'for-business', 1001, 'Product 1', 'product-1', 1, 1, '2024-11-26 06:04:53', '2024-12-04 03:28:01', 10.00, '<h2 style=\"margin-right: 0px; margin-bottom: 10px; margin-left: 0px; padding: 0px; font-family: DauphinPlain; font-size: 24px; line-height: 24px; color: rgb(0, 0, 0);\">What is Lorem Ipsum?</h2><p style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-align: justify; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px;\"><strong style=\"margin: 0px; padding: 0px;\">Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>'),
(4, 9, 'services', 1002, 'Product 2', 'product-2', 1, 2, '2024-11-28 00:19:38', '2024-12-02 02:04:36', 500.00, '<h2 style=\"margin-right: 0px; margin-bottom: 10px; margin-left: 0px; padding: 0px; font-family: DauphinPlain; font-size: 24px; line-height: 24px; color: rgb(0, 0, 0);\">What is Lorem Ipsum?</h2><p style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-align: justify; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px;\"><strong style=\"margin: 0px; padding: 0px;\">Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>'),
(5, 20, 'hobbies-sports-kids', 1003, 'Product 3', 'product-3', 1, 3, '2024-11-29 23:33:06', '2024-12-02 02:04:33', 500.00, '<h2 style=\"margin-right: 0px; margin-bottom: 10px; margin-left: 0px; padding: 0px; font-family: DauphinPlain; font-size: 24px; line-height: 24px; color: rgb(0, 0, 0);\">What is Lorem Ipsum?</h2><p style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-align: justify; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px;\"><strong style=\"margin: 0px; padding: 0px;\">Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>'),
(6, 7, 'health-beauty', 1004, 'Product 4', 'product-4', 1, 4, '2024-11-29 23:33:33', '2024-12-02 02:04:30', 625.00, '<h2 style=\"margin-right: 0px; margin-bottom: 10px; margin-left: 0px; padding: 0px; font-family: DauphinPlain; font-size: 24px; line-height: 24px; color: rgb(0, 0, 0);\">What is Lorem Ipsum?</h2><p style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-align: justify; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px;\"><strong style=\"margin: 0px; padding: 0px;\">Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>'),
(8, 30, 'business-two', 1006, 'Product 5', 'product-5', 1, 5, '2024-12-01 05:55:43', '2024-12-02 02:04:26', 666.00, '<h2 style=\"margin-right: 0px; margin-bottom: 10px; margin-left: 0px; padding: 0px; font-family: DauphinPlain; font-size: 24px; line-height: 24px; color: rgb(0, 0, 0);\">What is Lorem Ipsum?</h2><p style=\"margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; text-align: justify; font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px;\"><strong style=\"margin: 0px; padding: 0px;\">Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(55) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` longtext DEFAULT NULL,
  `order_number` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_show_brand` int(11) NOT NULL DEFAULT 1 COMMENT '1=yes 0=no',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `slug`, `image`, `icon`, `order_number`, `status`, `is_show_brand`, `created_at`, `updated_at`) VALUES
(1, 'Vehicles', 'vehicles', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-car', 4, 1, 0, '2022-10-24 22:25:27', '2022-12-13 09:08:39'),
(2, 'Property', 'property', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-landmark', 16, 1, 1, '2022-10-26 14:47:30', '2022-12-01 21:14:09'),
(3, 'Mobile phones & tablets', 'mobile-phones-tablets', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-mobile-alt', 9, 1, 1, '2022-10-26 14:48:43', '2022-12-01 21:15:37'),
(4, 'Electronics', 'electronics', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-battery-half', 5, 1, 1, '2022-10-26 14:49:26', '2022-12-01 21:16:48'),
(5, 'Fashion', 'fashion', 'uploads/product/category/2-674b1040be888.png', 'fas fa-ad', 27, 1, 1, '2022-10-26 14:50:05', '2024-11-30 07:16:48'),
(6, 'Home, Furniture and Appliances', 'home-furniture-and-appliances', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-home', 10, 1, 1, '2022-10-26 18:20:07', '2022-10-26 18:20:07'),
(7, 'Health & Beauty', 'health-beauty', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-beer', 11, 1, 1, '2022-10-26 18:20:57', '2022-12-01 21:34:49'),
(8, 'Sports, Arts and Outdoors', 'sports-arts-and-outdoors', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-passport', 17, 1, 1, '2022-10-26 18:21:35', '2022-10-26 18:21:35'),
(9, 'Services', 'services', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-server', 12, 1, 1, '2022-10-26 18:22:08', '2022-10-26 18:22:08'),
(10, 'Jobs', 'jobs', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fab fa-joomla', 18, 1, 1, '2022-10-26 18:22:43', '2022-10-26 18:22:43'),
(14, 'Repair and Construction', 'repair-and-construction', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fab fa-autoprefixer', 19, 1, 1, '2022-10-26 18:25:52', '2022-10-26 18:25:52'),
(15, 'Commercial equipment and tools', 'commercial-equipment-and-tools', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-comment-slash', 23, 1, 1, '2022-10-26 18:26:38', '2022-10-26 18:26:38'),
(16, 'Phone', 'phone', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-mobile-alt', 7, 1, 1, '2022-12-04 00:36:08', '2022-12-04 00:36:08'),
(17, 'Mobiles', 'mobiles', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-mobile-alt', 24, 1, 1, '2022-12-13 15:34:11', '2022-12-13 15:34:11'),
(18, 'Home & Living', 'home-living', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-home', 13, 1, 0, '2022-12-13 15:35:50', '2022-12-13 15:35:50'),
(20, 'Hobbies, Sports & Kids', 'hobbies-sports-kids', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-football-ball', 6, 1, 1, '2022-12-13 15:38:31', '2022-12-13 15:38:31'),
(21, 'Men\'s Fashion & Grooming', 'mens-fashion-grooming', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-tshirt', 20, 1, 1, '2022-12-13 15:39:28', '2022-12-13 15:39:28'),
(22, 'Women\'s Fashion & Beauty', 'womens-fashion-beauty', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-paint-brush', 25, 1, 1, '2022-12-13 15:41:48', '2022-12-13 15:41:48'),
(23, 'Business & Industry', 'business-industry', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-industry', 21, 1, 0, '2022-12-13 15:42:55', '2022-12-13 15:42:55'),
(24, 'Essentials', 'essentials', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-box', 26, 1, 0, '2022-12-13 15:43:46', '2022-12-13 15:43:46'),
(25, 'Education', 'education', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-school', 14, 1, 0, '2022-12-13 15:44:36', '2022-12-13 15:44:36'),
(26, 'Agriculture', 'agriculture', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fab fa-angrycreative', 22, 1, 0, '2022-12-13 15:48:58', '2022-12-13 15:48:58'),
(27, 'Overseas Jobs', 'overseas-jobs', 'uploads/category/Uan6uoBfcalh6K2PHgLlAEM0xnJcXlkbx9t4Gyft.png', 'fas fa-briefcase', 8, 1, 0, '2022-12-13 15:49:42', '2022-12-13 15:49:42'),
(28, 'Office Supplies', 'office-supplies', 'uploads/category/qWRtijZmPX2lrn8v9zswQmmynOi4bUscCpKUBU1r.jpg', 'fas fa-warehouse', 15, 1, 1, '2022-12-21 12:20:43', '2022-12-21 12:20:43'),
(29, 'For Business', 'for-business', NULL, 'fas fa-battery-full', 1, 0, 1, '2023-01-04 03:44:15', '2023-02-12 05:47:55'),
(30, 'Business Two', 'business-two', NULL, 'fas fa-ambulance', 3, 1, 1, '2023-01-04 03:57:50', '2023-02-12 05:48:27'),
(31, 'New Business One', 'new-business-one', NULL, 'fas fa-bed', 3, 1, 1, '2023-01-04 03:58:04', '2023-01-04 03:58:04'),
(32, 'test', 'test', NULL, NULL, 10, 0, 1, '2023-02-12 04:41:21', '2023-02-12 04:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(1024) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `extra_price` float(13,2) DEFAULT 0.00,
  `color_code` varchar(50) DEFAULT NULL,
  `image` varchar(1025) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 0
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

-- --------------------------------------------------------

--
-- Table structure for table `regions`
--

CREATE TABLE `regions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(10) NOT NULL,
  `country_id` smallint(5) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `regions`
--

INSERT INTO `regions` (`id`, `name`, `code`, `country_id`, `created_at`, `updated_at`) VALUES
(1, 'Sant Julia de Loria', '06', 1, NULL, NULL),
(2, 'Andorra la Vella', '07', 1, NULL, NULL),
(3, 'La Massana', '04', 1, NULL, NULL),
(4, 'Ordino', '05', 1, NULL, NULL),
(5, 'Canillo', '02', 1, NULL, NULL),
(6, 'Encamp', '03', 1, NULL, NULL),
(7, 'Escaldes-Engordany', '08', 1, NULL, NULL),
(8, 'Fujairah', '04', 2, NULL, NULL),
(9, 'Abu Dhabi', '01', 2, NULL, NULL),
(10, 'Dubai', '03', 2, NULL, NULL),
(11, 'Ras Al Khaimah', '05', 2, NULL, NULL),
(12, 'Umm Al Quwain', '07', 2, NULL, NULL),
(13, 'Sharjah', '06', 2, NULL, NULL),
(14, 'Ajman', '02', 2, NULL, NULL),
(15, 'Paktika', '29', 3, NULL, NULL),
(16, 'Farah', '06', 3, NULL, NULL),
(17, 'Helmand', '10', 3, NULL, NULL),
(18, 'Kondoz', '24', 3, NULL, NULL),
(19, 'Bamian', '05', 3, NULL, NULL),
(20, 'Ghowr', '09', 3, NULL, NULL),
(21, 'Laghman', '35', 3, NULL, NULL),
(23, 'Ghazni', '08', 3, NULL, NULL),
(24, 'Vardak', '27', 3, NULL, NULL),
(25, 'Oruzgan', '39', 3, NULL, NULL),
(26, 'Zabol', '28', 3, NULL, NULL),
(27, 'Badghis', '02', 3, NULL, NULL),
(28, 'Badakhshan', '01', 3, NULL, NULL),
(29, 'Faryab', '07', 3, NULL, NULL),
(30, 'Takhar', '26', 3, NULL, NULL),
(31, 'Lowgar', '17', 3, NULL, NULL),
(32, 'Herat', '11', 3, NULL, NULL),
(33, 'Daykondi', '41', 3, NULL, NULL),
(34, 'Sar-e Pol', '33', 3, NULL, NULL),
(35, 'Balkh', '30', 3, NULL, NULL),
(36, 'Kabol', '13', 3, NULL, NULL),
(37, 'Nimruz', '19', 3, NULL, NULL),
(38, 'Kandahar', '23', 3, NULL, NULL),
(39, 'Khowst', '37', 3, NULL, NULL),
(41, 'Kapisa', '14', 3, NULL, NULL),
(42, 'Nangarhar', '18', 3, NULL, NULL),
(43, 'Samangan', '32', 3, NULL, NULL),
(44, 'Paktia', '36', 3, NULL, NULL),
(45, 'Baghlan', '03', 3, NULL, NULL),
(46, 'Jowzjan', '31', 3, NULL, NULL),
(47, 'Konar', '34', 3, NULL, NULL),
(48, 'Nurestan', '38', 3, NULL, NULL),
(52, 'Panjshir', '42', 3, NULL, NULL),
(53, 'Saint John', '04', 4, NULL, NULL),
(54, 'Saint Paul', '06', 4, NULL, NULL),
(55, 'Saint George', '03', 4, NULL, NULL),
(56, 'Saint Peter', '07', 4, NULL, NULL),
(57, 'Saint Mary', '05', 4, NULL, NULL),
(58, 'Barbuda', '01', 4, NULL, NULL),
(59, 'Saint Philip', '08', 4, NULL, NULL),
(61, 'Vlore', '51', 6, NULL, NULL),
(62, 'Korce', '46', 6, NULL, NULL),
(63, 'Shkoder', '49', 6, NULL, NULL),
(64, 'Durres', '42', 6, NULL, NULL),
(65, 'Elbasan', '43', 6, NULL, NULL),
(66, 'Kukes', '47', 6, NULL, NULL),
(67, 'Fier', '44', 6, NULL, NULL),
(68, 'Berat', '40', 6, NULL, NULL),
(69, 'Gjirokaster', '45', 6, NULL, NULL),
(70, 'Tirane', '50', 6, NULL, NULL),
(71, 'Lezhe', '48', 6, NULL, NULL),
(72, 'Diber', '41', 6, NULL, NULL),
(73, 'Aragatsotn', '01', 7, NULL, NULL),
(74, 'Ararat', '02', 7, NULL, NULL),
(75, 'Kotayk\'', '05', 7, NULL, NULL),
(76, 'Tavush', '09', 7, NULL, NULL),
(77, 'Syunik\'', '08', 7, NULL, NULL),
(78, 'Geghark\'unik\'', '04', 7, NULL, NULL),
(79, 'Vayots\' Dzor', '10', 7, NULL, NULL),
(80, 'Lorri', '06', 7, NULL, NULL),
(81, 'Armavir', '03', 7, NULL, NULL),
(82, 'Yerevan', '11', 7, NULL, NULL),
(83, 'Shirak', '07', 7, NULL, NULL),
(85, 'Benguela', '01', 9, NULL, NULL),
(86, 'Uige', '15', 9, NULL, NULL),
(87, 'Bengo', '19', 9, NULL, NULL),
(88, 'Cuanza Norte', '05', 9, NULL, NULL),
(89, 'Malanje', '12', 9, NULL, NULL),
(90, 'Cuanza Sul', '06', 9, NULL, NULL),
(91, 'Huambo', '08', 9, NULL, NULL),
(92, 'Moxico', '14', 9, NULL, NULL),
(93, 'Cuando Cubango', '04', 9, NULL, NULL),
(94, 'Bie', '02', 9, NULL, NULL),
(95, 'Huila', '09', 9, NULL, NULL),
(96, 'Lunda Sul', '18', 9, NULL, NULL),
(98, 'Zaire', '16', 9, NULL, NULL),
(99, 'Cunene', '07', 9, NULL, NULL),
(100, 'Lunda Norte', '17', 9, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `body` varchar(255) DEFAULT NULL,
  `platform` varchar(150) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `body`, `platform`, `status`, `order_id`, `created_at`, `updated_at`) VALUES
(1, '\"Amazingly easy! An excellent and modern way to present and represent my company.\"', 'Google Play', 1, 1, '2024-09-30 11:41:11', '2024-09-30 11:41:11'),
(2, '\"Amazingly easy! An excellent and modern way to present and represent my company.\"', 'App Store', 1, 2, '2024-09-30 11:41:11', '2024-09-30 11:41:11'),
(3, '\"Amazingly easy! An excellent and modern way to present and represent my company.\"', 'Google Play', 1, 3, '2024-09-30 11:41:11', '2024-09-30 11:41:11'),
(4, '\"Amazingly easy! An excellent and modern way to present and represent my company.\"', 'App Store', 1, 4, '2024-09-30 11:41:11', '2024-09-30 11:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'admin', '2023-01-17 23:50:17', NULL),
(2, 'admin', 'admin', '2023-01-17 23:50:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 2),
(6, 1),
(7, 1),
(8, 1),
(8, 2),
(9, 1),
(10, 1),
(11, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(86, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(96, 1),
(97, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(102, 1),
(103, 1),
(104, 1),
(105, 1),
(106, 1),
(107, 1),
(108, 1),
(109, 1),
(110, 1),
(111, 1),
(112, 1),
(113, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `google_key` varchar(191) DEFAULT NULL,
  `google_analytics_id` varchar(191) DEFAULT NULL,
  `site_name` longtext DEFAULT NULL,
  `site_logo` varchar(191) DEFAULT NULL,
  `admin_logo` varchar(155) DEFAULT NULL,
  `favicon` varchar(191) DEFAULT NULL,
  `seo_meta_description` longtext DEFAULT NULL,
  `seo_keywords` longtext DEFAULT NULL,
  `seo_image` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `app_mode` enum('local','live') DEFAULT NULL,
  `login_with_facebook` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=off,1=on',
  `facebook_client_id` varchar(150) DEFAULT NULL,
  `facebook_client_secret` varchar(150) DEFAULT NULL,
  `facebook_callback_url` varchar(255) DEFAULT NULL,
  `login_with_google` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=off,1=on',
  `google_client_id` varchar(150) DEFAULT NULL,
  `google_client_secret` varchar(150) DEFAULT NULL,
  `google_callback_url` varchar(255) DEFAULT NULL,
  `copyright_text` varchar(124) DEFAULT NULL,
  `facebook_url` varchar(150) DEFAULT NULL,
  `youtube_url` varchar(150) DEFAULT NULL,
  `twitter_url` varchar(150) DEFAULT NULL,
  `linkedin_url` varchar(150) DEFAULT NULL,
  `telegram_url` varchar(150) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `map_link` text DEFAULT NULL,
  `ios_app_url` varchar(150) DEFAULT NULL,
  `android_app_url` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `whatsapp_number` varchar(150) DEFAULT NULL,
  `phone_no` varchar(150) DEFAULT NULL,
  `support_email` varchar(30) DEFAULT NULL,
  `google_recaptcha3` tinyint(1) DEFAULT 1 COMMENT '1=on,0=off',
  `recaptcha_site_key` varchar(255) DEFAULT NULL,
  `recaptcha_secret_key` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `help_center_image` varchar(1024) DEFAULT NULL,
  `default_shipping_cost` float(13,2) DEFAULT 0.00,
  `default_payment_fee` float(5,1) NOT NULL DEFAULT 0.0 COMMENT 'in percentage',
  `default_vat` float(5,1) NOT NULL DEFAULT 0.0 COMMENT 'in percentage',
  `invoice_footer_text` varchar(1024) DEFAULT NULL,
  `compatibility` longtext DEFAULT NULL,
  `shipping_and_return` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `google_key`, `google_analytics_id`, `site_name`, `site_logo`, `admin_logo`, `favicon`, `seo_meta_description`, `seo_keywords`, `seo_image`, `created_at`, `updated_at`, `app_mode`, `login_with_facebook`, `facebook_client_id`, `facebook_client_secret`, `facebook_callback_url`, `login_with_google`, `google_client_id`, `google_client_secret`, `google_callback_url`, `copyright_text`, `facebook_url`, `youtube_url`, `twitter_url`, `linkedin_url`, `telegram_url`, `instagram_url`, `map_link`, `ios_app_url`, `android_app_url`, `email`, `whatsapp_number`, `phone_no`, `support_email`, `google_recaptcha3`, `recaptcha_site_key`, `recaptcha_secret_key`, `address`, `help_center_image`, `default_shipping_cost`, `default_payment_fee`, `default_vat`, `invoice_footer_text`, `compatibility`, `shipping_and_return`) VALUES
(1, NULL, NULL, 'Taponlink', '/uploads/logo/logo_-copy-67206d8c54e19.png', '/uploads/logo/adminltelogo-671a1f24421b6.webp', '/uploads/icon/adminltelogo-671a268e85462.webp', 'taponlink', 'taponlink', '/uploads/logo/logo_-copy-67220bd836320.png', '2022-03-12 14:54:38', '2024-12-11 02:39:57', NULL, 0, NULL, NULL, 'https://letsconnectv2.webdevs4u.com/auth/facebook/callback', 1, '727841483774-kp9sslkp48klrcovq7a6cd9mhl43245r.apps.googleusercontent.com', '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', 'http://127.0.0.1:8000/auth/google/callback', 'Taponlink, Network Smarter, Live Contact, and Self-Healing Address Book are trademarks of Taponlink, Inc.', NULL, NULL, NULL, NULL, NULL, NULL, '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29209.042726855165!2d90.40074760000002!3d23.7783725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c70e90bb671d%3A0x7eab77d0896252c0!2z4Kas4Kao4Ka-4Kao4KeAIOCmuOCngeCmquCmvuCmsCDgpq7gpr7gprDgp43gppXgp4fgpp8!5e0!3m2!1sbn!2sbd!4v1730291012510!5m2!1sbn!2sbd\" width=\"800\" height=\"600\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', NULL, NULL, 'arobil@gmail.com', NULL, '+8801811111111', 'support@hihello.com', 0, '6LegOHMqAAAAAFxJg_x8uFzfSllOEpNExfZeM1pA', '6LegOHMqAAAAAN8E5F8cfCRtVVrJTkmdG2G01zKK', 'House:21, Road:17, Banani, Dhaka', NULL, 5.00, 10.0, 10.0, 'This is good news for all', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `video` varchar(1024) DEFAULT NULL,
  `thumbnail` varchar(1024) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `video`, `thumbnail`, `status`, `order_id`, `created_at`, `updated_at`) VALUES
(1, 'card 1', 'assets/front/images/card/1.mp4', 'assets/front/images/card/1.webp', 1, 1, '2024-09-29 11:06:37', '2024-09-29 11:06:37'),
(2, 'card 1', 'assets/front/images/card/2.mp4', 'assets/front/images/card/2.webp', 1, 1, '2024-09-29 11:06:37', '2024-09-29 11:06:37'),
(3, 'card 1', 'assets/front/images/card/3.mp4', 'assets/front/images/card/3.webp', 1, 2, '2024-09-29 11:06:37', '2024-09-29 11:06:37'),
(4, 'card 1', 'assets/front/images/card/4.mp4', 'assets/front/images/card/4.webp', 1, 3, '2024-09-29 11:06:37', '2024-09-29 11:06:37');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(55) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `category_id`, `name`, `slug`, `status`, `order_number`, `updated_at`, `created_at`) VALUES
(7, 1, 'Cars', 'cars', 1, 0, '2022-12-01 21:25:06', '2022-10-26 14:56:02'),
(12, 1, 'Buses & MicroBuses', 'buses-microbuses', 1, 0, '2022-12-01 21:26:44', '2022-10-26 14:56:56'),
(16, 1, 'Heavy Equipment', 'heavy-equipment', 1, 0, '2022-12-01 21:27:53', '2022-12-01 21:27:53'),
(17, 1, 'Motor Cycles', 'motor-cycles', 1, 0, '2022-12-01 21:28:31', '2022-12-01 21:28:31'),
(18, 1, 'Trucks & Trailers', 'trucks-trailers', 1, 0, '2022-12-01 21:28:54', '2022-12-01 21:28:54'),
(19, 1, 'Spares & Accessories', 'spares-accessories', 1, 0, '2022-12-01 21:29:22', '2022-12-01 21:29:22'),
(20, 7, 'Hair Beauty', 'hair-beauty', 1, 0, '2022-12-01 21:32:41', '2022-12-01 21:32:41'),
(21, 7, 'Skin Care', 'skin-care', 1, 0, '2022-12-01 21:33:12', '2022-12-01 21:33:12'),
(22, 7, 'Sexual Wellness', 'sexual-wellness', 1, 0, '2022-12-01 21:33:43', '2022-12-01 21:33:43'),
(23, 7, 'Make Up', 'make-up', 1, 0, '2022-12-01 21:34:19', '2022-12-01 21:34:19'),
(24, 4, 'Laptops', 'laptops', 1, 0, '2022-12-03 23:42:56', '2022-12-03 23:42:56'),
(25, 16, 'Smart Phone', 'smart-phone', 1, 0, '2022-12-04 00:36:43', '2022-12-04 00:36:43'),
(26, 17, 'Mobile Phones', 'mobile-phones', 1, 0, '2022-12-13 15:52:10', '2022-12-13 15:52:10'),
(27, 17, 'Mobile Phone Accessories', 'mobile-phone-accessories', 1, 0, '2022-12-13 15:52:39', '2022-12-13 15:52:39'),
(28, 17, 'Wearables', 'wearables', 1, 0, '2022-12-13 15:53:09', '2022-12-13 15:53:09'),
(29, 17, 'SIM Cards', 'sim-cards', 1, 0, '2022-12-13 15:53:39', '2022-12-13 15:53:39'),
(30, 17, 'Mobile Phone Services', 'mobile-phone-services', 1, 0, '2022-12-13 15:53:56', '2022-12-13 15:53:56'),
(31, 4, 'Desktop Computers', 'desktop-computers', 1, 0, '2022-12-13 15:55:59', '2022-12-13 15:55:59'),
(32, 4, 'Laptop & Computer Accessories', 'laptop-computer-accessories', 1, 0, '2022-12-13 15:56:19', '2022-12-13 15:56:19'),
(33, 4, 'TVs', 'tvs', 1, 0, '2022-12-13 15:56:43', '2022-12-13 15:56:43'),
(34, 4, 'Audio & Sound Systems', 'audio-sound-systems', 1, 0, '2022-12-13 15:57:02', '2022-12-13 15:57:02'),
(35, 4, 'Home Appliances', 'home-appliances', 1, 0, '2022-12-13 15:57:24', '2022-12-13 15:57:24'),
(36, 4, 'ACs & Home Electronics', 'acs-home-electronics', 1, 0, '2022-12-13 15:57:44', '2022-12-13 15:57:44'),
(37, 4, 'Cameras, Camcorders & Accessories', 'cameras-camcorders-accessories', 1, 0, '2022-12-13 15:58:01', '2022-12-13 15:58:01'),
(38, 4, 'TV & Video Accessories', 'tv-video-accessories', 1, 0, '2022-12-13 15:58:15', '2022-12-13 15:58:15'),
(39, 4, 'Tablets & Accessories', 'tablets-accessories', 1, 0, '2022-12-13 15:58:30', '2022-12-13 15:58:30'),
(40, 4, 'Other Electronics', 'other-electronics', 1, 0, '2022-12-13 16:00:13', '2022-12-13 16:00:13'),
(41, 4, 'Video Game Consoles & Accessories', 'video-game-consoles-accessories', 1, 0, '2022-12-13 16:00:28', '2022-12-13 16:00:28'),
(42, 4, 'Photocopiers', 'photocopiers', 1, 0, '2022-12-13 16:00:42', '2022-12-13 16:00:42'),
(44, 1, 'Bicycles', 'bicycles', 1, 0, '2022-12-13 16:01:44', '2022-12-13 16:01:44'),
(45, 1, 'Auto Parts & Accessories', 'auto-parts-accessories', 1, 0, '2022-12-13 16:01:59', '2022-12-13 16:01:59'),
(46, 1, 'Rentals', 'rentals', 1, 0, '2022-12-13 16:02:12', '2022-12-13 16:02:12'),
(47, 1, 'Trucks', 'trucks', 1, 0, '2022-12-13 16:02:26', '2022-12-13 16:02:26'),
(48, 1, 'Three Wheelers', 'three-wheelers', 1, 0, '2022-12-13 16:02:40', '2022-12-13 16:02:40'),
(49, 1, 'Vans', 'vans', 1, 0, '2022-12-13 16:02:58', '2022-12-13 16:02:58'),
(50, 1, 'Water Transport', 'water-transport', 1, 0, '2022-12-13 16:03:12', '2022-12-13 16:03:12'),
(51, 1, 'Heavy Duty', 'heavy-duty', 1, 0, '2022-12-13 16:03:27', '2022-12-13 16:03:27'),
(52, 1, 'Buses', 'buses', 1, 0, '2022-12-13 16:03:39', '2022-12-13 16:03:39'),
(53, 1, 'Auto Services', 'auto-services', 1, 0, '2022-12-13 16:03:52', '2022-12-13 16:03:52'),
(54, 2, 'Land For Sale', 'land-for-sale', 1, 0, '2022-12-13 16:05:41', '2022-12-13 16:05:41'),
(55, 2, 'Apartments For Sale', 'apartments-for-sale', 1, 0, '2022-12-13 16:05:54', '2022-12-13 16:05:54'),
(56, 2, 'Apartment Rentals', 'apartment-rentals', 1, 0, '2022-12-13 16:06:06', '2022-12-13 16:06:06'),
(57, 2, 'Commercial Property Rentals', 'commercial-property-rentals', 1, 0, '2022-12-13 16:06:19', '2022-12-13 16:06:19'),
(58, 2, 'Houses For Sale', 'houses-for-sale', 1, 0, '2022-12-13 16:06:33', '2022-12-13 16:06:33'),
(59, 2, 'Room Rentals', 'room-rentals', 1, 0, '2022-12-13 16:06:48', '2022-12-13 16:06:48'),
(60, 2, 'Commercial Properties For Sale', 'commercial-properties-for-sale', 1, 0, '2022-12-13 16:07:02', '2022-12-13 16:07:02'),
(61, 2, 'House Rentals', 'house-rentals', 1, 0, '2022-12-13 16:07:15', '2022-12-13 16:07:15'),
(62, 2, 'Land Rentals', 'land-rentals', 1, 0, '2022-12-13 16:07:27', '2022-12-13 16:07:27'),
(63, 2, 'New Projects', 'new-projects', 1, 0, '2022-12-13 16:07:40', '2022-12-13 16:07:40'),
(64, 18, 'Living Room Furniture', 'living-room-furniture', 1, 0, '2022-12-13 16:09:27', '2022-12-13 16:09:27'),
(65, 18, 'Bedroom Furniture', 'bedroom-furniture', 1, 0, '2022-12-13 16:09:48', '2022-12-13 16:09:48'),
(66, 18, 'Office & Shop Furniture', 'office-shop-furniture', 1, 0, '2022-12-13 16:10:05', '2022-12-13 16:10:05'),
(67, 18, 'Household Items', 'household-items', 1, 0, '2022-12-13 16:10:22', '2022-12-13 16:10:22'),
(68, 18, 'Kitchen & Dining Furniture', 'kitchen-dining-furniture', 1, 0, '2022-12-13 16:10:39', '2022-12-13 16:10:39'),
(69, 18, 'Home Textiles & Decoration', 'home-textiles-decoration', 1, 0, '2022-12-13 16:10:54', '2022-12-13 16:10:54'),
(70, 18, 'Bathroom Products', 'bathroom-products', 1, 0, '2022-12-13 16:11:10', '2022-12-13 16:11:10'),
(71, 18, 'Doors', 'doors', 1, 0, '2022-12-13 16:11:26', '2022-12-13 16:11:26'),
(72, 18, 'Children\'s Furniture', 'childrens-furniture', 1, 0, '2022-12-13 16:11:41', '2022-12-13 16:11:41'),
(73, 19, 'Pets', 'pets', 1, 0, '2022-12-13 16:13:12', '2022-12-13 16:13:12'),
(74, 19, 'Farm Animals', 'farm-animals', 1, 0, '2022-12-13 16:13:32', '2022-12-13 16:13:32'),
(75, 19, 'Pet & Animal Accessories', 'pet-animal-accessories', 1, 0, '2022-12-13 16:13:48', '2022-12-13 16:13:48'),
(76, 19, 'Pet & Animal food', 'pet-animal-food', 1, 0, '2022-12-13 16:14:03', '2022-12-13 16:14:03'),
(77, 20, 'Musical Instruments', 'musical-instruments', 1, 0, '2022-12-13 16:14:39', '2022-12-13 16:14:39'),
(78, 20, 'Sports', 'sports', 1, 0, '2022-12-13 16:14:55', '2022-12-13 16:14:55'),
(79, 20, 'Fitness & Gym', 'fitness-gym', 1, 0, '2022-12-13 16:15:09', '2022-12-13 16:15:09'),
(80, 20, 'Children\'s Items', 'childrens-items', 1, 0, '2022-12-13 16:15:22', '2022-12-13 16:15:22'),
(81, 20, 'Other Hobby, Sport & Kids items', 'other-hobby-sport-kids-items', 1, 0, '2022-12-13 16:15:41', '2022-12-13 16:15:41'),
(82, 20, 'Music, Books & Movies', 'music-books-movies', 1, 0, '2022-12-13 16:15:59', '2022-12-13 16:15:59'),
(83, 21, 'Watches', 'watches', 1, 0, '2022-12-13 16:18:16', '2022-12-13 16:18:16'),
(84, 21, 'Jacket & Coat', 'jacket-coat', 1, 0, '2022-12-13 16:18:33', '2022-12-13 16:18:33'),
(85, 21, 'Footwear', 'footwear', 1, 0, '2022-12-13 16:19:07', '2022-12-13 16:19:07'),
(86, 21, 'Shirts & T-Shirts', 'shirts-t-shirts', 1, 0, '2022-12-13 16:19:26', '2022-12-13 16:19:26'),
(87, 21, 'Bags & Accessories', 'bags-accessories', 1, 0, '2022-12-13 16:19:40', '2022-12-13 16:19:40'),
(88, 21, 'Grooming & Bodycare', 'grooming-bodycare', 1, 0, '2022-12-13 16:19:57', '2022-12-13 16:19:57'),
(89, 21, 'Traditional Clothing', 'traditional-clothing', 1, 0, '2022-12-13 16:20:12', '2022-12-13 16:20:12'),
(90, 21, 'Pants', 'pants', 1, 0, '2022-12-13 16:20:25', '2022-12-13 16:20:25'),
(91, 21, 'Optical & Sunglasses', 'optical-sunglasses', 1, 0, '2022-12-13 16:20:40', '2022-12-13 16:20:40'),
(92, 21, 'Wholesale - Bulk', 'wholesale-bulk', 1, 0, '2022-12-13 16:20:54', '2022-12-13 16:20:54'),
(93, 21, 'Baby Boy\'s Fashion', 'baby-boys-fashion', 1, 0, '2022-12-13 16:21:15', '2022-12-13 16:21:15'),
(94, 22, 'Traditional Wear', 'traditional-wear', 1, 0, '2022-12-13 16:23:13', '2022-12-13 16:23:13'),
(95, 22, 'Jewellery & Watches', 'jewellery-watches', 1, 0, '2022-12-13 16:23:27', '2022-12-13 16:23:27'),
(96, 22, 'Beauty & Personal Care', 'beauty-personal-care', 1, 0, '2022-12-13 16:23:40', '2022-12-13 16:23:40'),
(97, 22, 'Western Wear', 'western-wear', 1, 0, '2022-12-13 16:23:54', '2022-12-13 16:23:54'),
(98, 22, 'Winter Wear', 'winter-wear', 1, 0, '2022-12-13 16:24:09', '2022-12-13 16:24:09'),
(99, 22, 'Baby Girl\'s Fashion', 'baby-girls-fashion', 1, 0, '2022-12-13 16:24:49', '2022-12-13 16:24:49'),
(100, 22, 'Lingerie & Sleepwear', 'lingerie-sleepwear', 1, 0, '2022-12-13 16:25:18', '2022-12-13 16:25:18'),
(101, 23, 'Industry Machinery & Tools', 'industry-machinery-tools', 1, 0, '2022-12-13 16:26:12', '2022-12-13 16:26:12'),
(102, 23, 'Other Business & Industry Items', 'other-business-industry-items', 1, 0, '2022-12-13 16:26:28', '2022-12-13 16:26:28'),
(103, 23, 'Medical Equipment & Supplies', 'medical-equipment-supplies', 1, 0, '2022-12-13 16:26:44', '2022-12-13 16:26:44'),
(104, 23, 'Office Supplies & Stationary', 'office-supplies-stationary', 1, 0, '2022-12-13 16:26:58', '2022-12-13 16:26:58'),
(105, 23, 'Licences, Titles & Tenders', 'licences-titles-tenders', 1, 0, '2022-12-13 16:27:13', '2022-12-13 16:27:13'),
(106, 23, 'Raw Materials & Industrial Supplies', 'raw-materials-industrial-supplies', 1, 0, '2022-12-13 16:27:29', '2022-12-13 16:27:29'),
(107, 23, 'Safety & Security', 'safety-security', 1, 0, '2022-12-13 16:27:44', '2022-12-13 16:27:44'),
(108, 24, 'Grocery', 'grocery', 1, 0, '2022-12-13 16:28:15', '2022-12-13 16:28:15'),
(109, 24, 'Healthcare', 'healthcare', 1, 0, '2022-12-13 16:28:29', '2022-12-13 16:28:29'),
(110, 24, 'Household', 'household', 1, 0, '2022-12-13 16:28:42', '2022-12-13 16:28:42'),
(111, 24, 'Other Essentials', 'other-essentials', 1, 0, '2022-12-13 16:29:04', '2022-12-13 16:29:04'),
(112, 24, 'Fruits & Vegetables', 'fruits-vegetables', 1, 0, '2022-12-13 16:29:21', '2022-12-13 16:29:21'),
(113, 24, 'Baby Products', 'baby-products', 1, 0, '2022-12-13 16:29:35', '2022-12-13 16:29:35'),
(114, 24, 'Meat & Seafood', 'meat-seafood', 1, 0, '2022-12-13 16:29:47', '2022-12-13 16:29:47'),
(115, 25, 'Tuition', 'tuition', 1, 0, '2022-12-13 16:31:52', '2022-12-13 16:31:52'),
(116, 25, 'Textbooks', 'textbooks', 1, 0, '2022-12-13 16:32:07', '2022-12-13 16:32:07'),
(117, 25, 'Courses', 'courses', 1, 0, '2022-12-13 16:32:21', '2022-12-13 16:32:21'),
(118, 25, 'Study Abroad', 'study-abroad', 1, 0, '2022-12-13 16:32:36', '2022-12-13 16:32:36'),
(119, 25, 'Other Education', 'other-education', 1, 0, '2022-12-13 16:32:48', '2022-12-13 16:32:48'),
(120, 10, 'Government Jobs', 'government-jobs', 1, 0, '2022-12-13 16:34:57', '2022-12-13 16:34:57'),
(121, 10, 'Office Admin', 'office-admin', 1, 0, '2022-12-13 16:35:46', '2022-12-13 16:35:46'),
(122, 10, 'Maid', 'maid', 1, 0, '2022-12-13 16:36:01', '2022-12-13 16:36:01'),
(123, 10, 'Security Guard', 'security-guard', 1, 0, '2022-12-13 16:36:15', '2022-12-13 16:36:15'),
(124, 10, 'Driver', 'driver', 1, 0, '2022-12-13 16:36:26', '2022-12-13 16:36:26'),
(125, 10, 'Chef', 'chef', 1, 0, '2022-12-13 16:36:40', '2022-12-13 16:36:40'),
(126, 10, 'Counsellor', 'counsellor', 1, 0, '2022-12-13 16:36:54', '2022-12-13 16:36:54'),
(127, 10, 'Teacher', 'teacher', 1, 0, '2022-12-13 16:37:12', '2022-12-13 16:37:12'),
(128, 10, 'Software Engineer', 'software-engineer', 1, 0, '2022-12-13 16:37:27', '2022-12-13 16:37:27'),
(129, 10, 'Hospitality Executive', 'hospitality-executive', 1, 0, '2022-12-13 16:37:41', '2022-12-13 16:37:41'),
(130, 10, 'Customer Support Manager', 'customer-support-manager', 1, 0, '2022-12-13 16:37:54', '2022-12-13 16:37:54'),
(131, 10, 'Nurse', 'nurse', 1, 0, '2022-12-13 16:38:06', '2022-12-13 16:38:06'),
(132, 10, 'Other', 'other', 1, 0, '2022-12-13 16:38:17', '2022-12-13 16:38:17'),
(133, 10, 'Digital Marketing Manager', 'digital-marketing-manager', 1, 0, '2022-12-13 16:38:30', '2022-12-13 16:38:30'),
(134, 10, 'Collection & Recovery Agents', 'collection-recovery-agents', 1, 0, '2022-12-13 16:38:44', '2022-12-13 16:38:44'),
(135, 10, 'Quality Controller', 'quality-controller', 1, 0, '2022-12-13 16:38:57', '2022-12-13 16:38:57'),
(136, 10, 'Doctor', 'doctor', 1, 0, '2022-12-13 16:39:09', '2022-12-13 16:39:09'),
(137, 10, 'Management Trainee', 'management-trainee', 1, 0, '2022-12-13 16:39:20', '2022-12-13 16:39:20'),
(138, 10, 'HR Manager', 'hr-manager', 1, 0, '2022-12-13 16:39:33', '2022-12-13 16:39:33'),
(139, 10, 'Sales Executive', 'sales-executive', 1, 0, '2022-12-13 16:39:50', '2022-12-13 16:39:50'),
(140, 10, 'Operator', 'operator', 1, 0, '2022-12-13 16:40:03', '2022-12-13 16:40:03'),
(141, 10, 'Delivery Rider', 'delivery-rider', 1, 0, '2022-12-13 16:40:15', '2022-12-13 16:40:15'),
(142, 10, 'Supervisor', 'supervisor', 1, 0, '2022-12-13 16:40:25', '2022-12-13 16:40:25'),
(143, 10, 'Digital Marketing Executive', 'digital-marketing-executive', 1, 0, '2022-12-13 16:40:39', '2022-12-13 16:40:39'),
(144, 10, 'Social Media Presenter', 'social-media-presenter', 1, 0, '2022-12-13 16:40:50', '2022-12-13 16:40:50'),
(145, 10, 'Marketing Manager', 'marketing-manager', 1, 0, '2022-12-13 16:41:05', '2022-12-13 16:41:05'),
(147, 10, 'Quality Controller', 'quality-controller_63e8f20b42437', 1, 100, '2023-02-12 08:04:59', '2022-12-13 16:41:32'),
(148, 10, 'Beautician', 'beautician', 1, 0, '2022-12-13 16:41:43', '2022-12-13 16:41:43'),
(149, 10, 'Journalist', 'journalist', 1, 0, '2022-12-13 16:41:57', '2022-12-13 16:41:57'),
(150, 10, 'Pharmacist', 'pharmacist', 1, 0, '2022-12-13 16:42:09', '2022-12-13 16:42:09'),
(151, 10, 'Videographer', 'videographer', 1, 0, '2022-12-13 16:42:24', '2022-12-13 16:42:24'),
(152, 10, 'SEO specialist', 'seo-specialist', 1, 0, '2022-12-13 16:42:35', '2022-12-13 16:42:35'),
(153, 10, 'Gardener', 'gardener', 1, 0, '2022-12-13 16:42:48', '2022-12-13 16:42:48'),
(154, 10, 'Photographer', 'photographer', 1, 0, '2022-12-13 16:43:00', '2022-12-13 16:43:00'),
(155, 10, 'Event Planner', 'event-planner', 1, 0, '2022-12-13 16:43:12', '2022-12-13 16:43:12'),
(156, 10, 'Merchandiser', 'merchandiser', 1, 0, '2022-12-13 16:43:25', '2022-12-13 16:43:25'),
(157, 10, 'Interior Designer', 'interior-designer', 1, 0, '2022-12-13 16:43:49', '2022-12-13 16:43:49'),
(158, 10, 'Customer Service Executive', 'customer-service-executive', 1, 0, '2022-12-13 16:44:09', '2022-12-13 16:44:09'),
(159, 10, 'Marketing Executive', 'marketing-executive', 1, 0, '2022-12-13 16:44:31', '2022-12-13 16:44:31'),
(160, 10, 'House Keeper', 'house-keeper', 1, 0, '2022-12-13 16:44:43', '2022-12-13 16:44:43'),
(161, 10, 'Garments Worker', 'garments-worker', 1, 0, '2022-12-13 16:44:57', '2022-12-13 16:44:57'),
(162, 10, 'Accountant', 'accountant', 1, 0, '2022-12-13 16:45:12', '2022-12-13 16:45:12'),
(163, 10, 'Designer', 'designer', 1, 0, '2022-12-13 16:45:24', '2022-12-13 16:45:24'),
(164, 10, 'Mechanic', 'mechanic', 1, 0, '2022-12-13 16:45:36', '2022-12-13 16:45:36'),
(165, 10, 'Electrician', 'electrician', 1, 0, '2022-12-13 16:45:48', '2022-12-13 16:45:48'),
(166, 10, 'Sales Manager Field', 'sales-manager-field', 1, 0, '2022-12-13 16:45:59', '2022-12-13 16:45:59'),
(167, 10, 'Construction Worker', 'construction-worker', 1, 0, '2022-12-13 16:46:18', '2022-12-13 16:46:18'),
(168, 10, 'Content Writer', 'content-writer', 1, 0, '2022-12-13 16:46:41', '2022-12-13 16:46:41'),
(169, 10, 'HR Executive', 'hr-executive', 1, 0, '2022-12-13 16:46:52', '2022-12-13 16:46:52'),
(170, 10, 'Production Executive', 'production-executive', 1, 0, '2022-12-13 16:47:05', '2022-12-13 16:47:05'),
(171, 10, 'Business Analyst', 'business-analyst', 1, 0, '2022-12-13 16:47:16', '2022-12-13 16:47:16'),
(172, 10, 'Medical Representative', 'medical-representative', 1, 0, '2022-12-13 16:47:29', '2022-12-13 16:47:29'),
(173, 10, 'Public Relations Officer', 'public-relations-officer', 1, 0, '2022-12-13 16:47:40', '2022-12-13 16:47:40'),
(174, 10, 'Florist', 'florist', 1, 0, '2022-12-13 16:47:52', '2022-12-13 16:47:52'),
(175, 10, 'Flight Attendant', 'flight-attendant', 1, 0, '2022-12-13 16:48:04', '2022-12-13 16:48:04'),
(176, 9, 'Servicing & Repair', 'servicing-repair', 1, 0, '2022-12-13 16:49:04', '2022-12-13 16:49:04'),
(177, 9, 'IT Services', 'it-services', 1, 0, '2022-12-13 16:49:18', '2022-12-13 16:49:18'),
(178, 9, 'Tours & Travels', 'tours-travels', 1, 0, '2022-12-13 16:49:30', '2022-12-13 16:49:30'),
(179, 9, 'Media & Event Management Services', 'media-event-management-services', 1, 0, '2022-12-13 16:49:45', '2022-12-13 16:49:45'),
(180, 9, 'Professional Services', 'professional-services', 1, 0, '2022-12-13 16:49:57', '2022-12-13 16:49:57'),
(181, 9, 'Matrimonials', 'matrimonials', 1, 0, '2022-12-13 16:50:12', '2022-12-13 16:50:12'),
(182, 9, 'Fitness & Beauty Services', 'fitness-beauty-services', 1, 0, '2022-12-13 16:50:26', '2022-12-13 16:50:26'),
(183, 9, 'Building maintenance', 'building-maintenance', 1, 0, '2022-12-13 16:50:38', '2022-12-13 16:50:38'),
(184, 9, 'Domestic & Daycare Services', 'domestic-daycare-services', 1, 0, '2022-12-13 16:50:51', '2022-12-13 16:50:51'),
(185, 26, 'Crops, Seeds & Plants', 'crops-seeds-plants', 1, 0, '2022-12-13 16:53:42', '2022-12-13 16:53:42'),
(186, 26, 'Farming Tools & Machinery', 'farming-tools-machinery', 1, 0, '2022-12-13 16:53:56', '2022-12-13 16:53:56'),
(187, 26, 'Other Agriculture', 'other-agriculture', 1, 0, '2022-12-13 16:54:09', '2022-12-13 16:54:09'),
(188, 29, 'For sub business', 'for-sub-business', 1, 0, '2023-01-04 03:58:38', '2023-01-04 03:58:38'),
(189, 31, 'New sub business one', 'new-sub-business-one', 1, 0, '2023-01-04 03:59:04', '2023-01-04 03:59:04'),
(190, 31, 'sub new old business', 'sub-new-old-business', 1, 0, '2023-01-04 03:59:27', '2023-01-04 03:59:27'),
(191, 31, 'Mrt', 'mrt', 1, 0, '2023-01-04 04:02:13', '2023-01-04 04:02:13'),
(192, 31, 'TEST', 'test', 1, 11, '2023-02-12 07:37:44', '2023-02-12 07:37:44');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` int(10) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT 'pending=0,open=1,reject=2,close=3',
  `ticket_type` enum('General','Technical') DEFAULT NULL,
  `priority` enum('Low','High','Medium') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(10) DEFAULT NULL,
  `updated_by` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_details`
--

CREATE TABLE `support_ticket_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `admin_id` int(5) DEFAULT NULL,
  `user_id` int(5) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(10) DEFAULT NULL,
  `updated_by` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_files`
--

CREATE TABLE `support_ticket_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_detail_id` int(11) NOT NULL,
  `file_path` varchar(1024) DEFAULT NULL,
  `file_ext` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(10) DEFAULT NULL,
  `updated_by` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `transaction_number` varchar(50) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `amount` double NOT NULL,
  `pay_date` date NOT NULL,
  `payment_method` varchar(124) DEFAULT NULL,
  `currency` varchar(20) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `card_limit` int(5) NOT NULL DEFAULT 1,
  `digital_wallet` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes',
  `self_branding` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes',
  `analytics` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_id`, `transaction_number`, `user_id`, `plan_id`, `amount`, `pay_date`, `payment_method`, `currency`, `details`, `status`, `created_at`, `updated_at`, `card_limit`, `digital_wallet`, `self_branding`, `analytics`) VALUES
(1, 'cs_test_a1omggVEFk0DRaxOWviGl4nHjXkqs1P1afqOknJz7bIrjZ6ypmsuyrMyEB', '675ab14dcc286', 26, 2, 1.99, '2024-12-12', 'stripe', '$', '{\"session_id\":\"cs_test_a1omggVEFk0DRaxOWviGl4nHjXkqs1P1afqOknJz7bIrjZ6ypmsuyrMyEB\",\"amount_subtotal\":199,\"amount_total\":199,\"currency\":\"usd\",\"payment_status\":\"paid\",\"payment_intent\":\"pi_3QV8zuBIRmXVjgUG1hviPQiF\",\"cancel_url\":\"http:\\/\\/127.0.0.1:8000\\/user\\/payment-cancel\",\"success_url\":\"http:\\/\\/127.0.0.1:8000\\/user\\/payment-stripesuccess?session_id={CHECKOUT_SESSION_ID}\",\"created_at\":\"2024-12-12 09:47:27\",\"expires_at\":\"2024-12-13 09:47:27\",\"mode\":\"payment\",\"livemode\":false,\"metadata\":{\"plan_id\":\"2\",\"user_id\":\"26\"}}', 1, '2024-12-12 03:47:58', '2024-12-12 03:47:58', 50, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `dial_code` varchar(5) DEFAULT NULL,
  `country_code` varchar(20) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int(11) DEFAULT 1 COMMENT '1=published,0=Unpublish',
  `payment_status` int(11) NOT NULL DEFAULT 0 COMMENT '0=Unpaid,1=Paid',
  `verification_code` varchar(20) DEFAULT NULL,
  `user_code` int(11) DEFAULT NULL,
  `current_pan_id` int(11) DEFAULT NULL,
  `current_pan_name` varchar(1024) DEFAULT NULL,
  `current_pan_start_date` date DEFAULT NULL,
  `current_pan_valid_date` date DEFAULT NULL,
  `username` varchar(225) DEFAULT NULL,
  `card_limit` int(5) NOT NULL DEFAULT 1,
  `digital_wallet` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes',
  `self_branding` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes',
  `analytics` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=no,1=yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `email_verified_at`, `password`, `dial_code`, `country_code`, `phone`, `address`, `image`, `provider_id`, `provider`, `remember_token`, `created_at`, `updated_at`, `status`, `payment_status`, `verification_code`, `user_code`, `current_pan_id`, `current_pan_name`, `current_pan_start_date`, `current_pan_valid_date`, `username`, `card_limit`, `digital_wallet`, `self_branding`, `analytics`) VALUES
(11, 'Maidul', 'Islam', 'maidul@gmail.com', '2024-10-27 22:29:57', '$2y$10$EyxuZqhaaXCG3DFq9cKAaeVr.YTAxZBwd50Zi3FRVHMDEBFmQeQle', '880', 'bd', '+880', 'Banani, Dhaka', 'uploads/UserInfo/whatsapp-image-2024-11-19-at-2-675aa7d1cf57f.jpeg', NULL, NULL, 'KcSF61BFqzBfTbWzv6CE459zEiZROdgVpqoxocaF9Kr15m6yv2rfL5x7w6B8', '2024-10-27 22:29:22', '2024-12-12 03:07:29', 1, 0, '320135', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(12, 'sh', 'shuvo', 'shuvo.bg7@gmail.com', '2024-10-28 23:07:05', '$2y$10$rmHDx/xXppId5jYZSL64Qe9L55GC4dmMOCas/ZQLzXMzUkOXjbB.2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-28 23:07:05', '2024-10-28 23:07:05', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(13, 'Salvador', 'Mcdaniel', 'taxe@mailinator.com', '2024-10-30 00:03:07', '$2y$10$NyevU9EfD4M2COUBElX1eOtqHRbVHqBhkP85GntB2f2ZuuGZq9RAK', '880', 'bd', '19813657296', NULL, 'uploads/UserInfo/pexels-nappy-936043(1)-6720a79c4aa28.jpg', NULL, NULL, NULL, '2024-10-29 03:15:08', '2024-10-30 03:12:40', 1, 0, '229189', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(14, 'Preston', 'Carney', 'qujuw@mailinator.com', NULL, '$2y$10$lqD.xUf9jlk/UPyRrz9ToOB6s8A819O5/9Ranz9M11BkUBhbhjiqm', NULL, NULL, '19789894191', 'Sed ea et odio ratio', 'uploads/UserInfo/pexels-divinetechygirl-1181391-6720a84b694e5.jpg', NULL, NULL, NULL, '2024-10-29 03:18:03', '2024-10-29 03:18:03', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(15, 'Jane', 'Gonzalez', 'qojyt@mailinator.com', NULL, '$2y$10$eul0MAKGmcGkXTfB8uP4r.fxIyBAqop06q7sjyxTpL79XieENGXa2', '880', NULL, '13985544308', 'Accusantium temporib', 'uploads/UserInfo/pexels-andrea-piacquadio-3777946-6720a880659fe.jpg', NULL, NULL, NULL, '2024-10-29 03:18:56', '2024-10-29 03:18:56', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(16, 'Kaseem', 'Bonner', 'pagycip@mailinator.com', NULL, '$2y$10$hGsoFM53CZ/QtCumtVZC9e1wZMPxZSNEPU8bi/3/ooa7egRVb5x3G', '1', NULL, '12474189745', NULL, NULL, NULL, NULL, NULL, '2024-10-29 03:27:32', '2024-10-29 03:27:32', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(17, 'Brett', 'Marquez', 'qifuvuc@mailinator.com', '2024-10-29 23:20:11', '$2y$10$AD/Ef7i6tquXhuS.UnvnX.HZQ3BX2Koz/LidjW2L4fSxDqShCTmhO', '93', 'af', '1784-75577', 'ewtwret', NULL, NULL, NULL, '5H9u5gUWshX1Yv8ErxDNoiRmrVI0M4e5Nigq65k5P0jWOskP2uEX3jrATeGN', '2024-10-29 23:19:45', '2024-10-30 06:43:27', 1, 0, '615042', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(22, 'Octavius', 'Randall', 'fybuby@mailinator.com', '2024-11-02 04:46:26', '$2y$10$EsGgB8fGPOduW5oKdbMxE.38gFH2vJQ87GctSyWWwDxxYB6gfMHc6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2WZUNUS52yWgrmap1QhxvjLrHExvfDSFa9CJeUXyeR9p7HBO7CnY03IOFCwS', '2024-11-02 04:45:56', '2024-11-02 04:46:26', 1, 0, '667907', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(23, 'Inez', 'Langley', 'zyvyhuxecu@mailinator.com', '2024-11-03 23:18:00', '$2y$10$ed7c7JvxZ04UcTMYKUc9Y.iMbJ2q7d9pyy9r7Bsop.YkxitcKLQAi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 23:16:57', '2024-11-03 23:18:00', 1, 0, '932099', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(24, 'Katelyn', 'Bright', 'gokasag@mailinator.com', '2024-11-03 23:19:50', '$2y$10$ORDtETl2fZRq.YU6U6W4i.YPNFqMFptNOfcaz6.6tjri2n5/STMO6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-03 23:18:32', '2024-11-03 23:19:50', 1, 0, '455276', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0),
(25, 'jakir', '', 'jakr12@gmail.com', '2024-12-07 06:32:16', '$2y$10$lP47Y1GIRrv7nkldNdJR9O8xPcJ1pJUWAhvmp4ytCrh4e7SA5e7hO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-07 06:31:39', '2024-12-07 06:32:16', 1, 0, '203793', NULL, 1, 'Free', '2024-12-07', '2025-01-06', NULL, 1, 0, 0, 0),
(26, 'Sakila', 'Khan', 'sakila@gmail.com', '2024-12-12 03:26:36', '$2y$10$t2cIhlcM3MWYHNPxKyG6AO8XAiB8uL3cntDs/GEKFRKBi.UtqS.S2', '880', 'bd', '01681-944129', 'Banani, Dhaka', 'uploads/UserInfo/flutter-675aad96953b2.jpg', NULL, NULL, NULL, '2024-12-12 03:25:26', '2024-12-12 03:47:57', 1, 1, '970087', NULL, 2, 'Gold', '2024-12-12', '2025-01-11', NULL, 50, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_contacts`
--

CREATE TABLE `user_contacts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `dial_code` varchar(10) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_contacts`
--

INSERT INTO `user_contacts` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `country_code`, `dial_code`, `location`, `company`, `job_title`, `note`, `status`, `created_at`, `updated_at`) VALUES
(1, 17, 'MD', 'EEEE', NULL, NULL, 'us', '1', NULL, NULL, NULL, NULL, 1, '2024-10-29 23:21:22', '2024-10-29 23:21:22'),
(2, 17, 'ere', 'ere', NULL, NULL, 'us', '1', NULL, NULL, NULL, NULL, 1, '2024-10-29 23:21:57', '2024-10-29 23:21:57'),
(3, 11, 'Md Maidul', 'Islam', 'maidul@gmail.com', '1681-944126', 'bd', '880', 'Banani, Dhaka', 'Arobil', 'SEO Developer', 'this is my first card EmergencyContactController EmergencyContactController', 1, '2024-12-12 01:08:23', '2024-12-12 01:10:05'),
(4, 11, 'a F', 'et', 'engrmhumayun@gmail.com', '11430363', NULL, NULL, NULL, NULL, 'Al Hora Connultanoy', NULL, 1, '2024-12-12 01:12:41', '2024-12-12 01:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `vcards`
--

CREATE TABLE `vcards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `url_alias` varchar(191) NOT NULL COMMENT 'User Name',
  `default_language_code` varchar(10) DEFAULT NULL,
  `template_id` int(10) UNSIGNED DEFAULT NULL,
  `card_color` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `first_name` text DEFAULT NULL,
  `last_name` text DEFAULT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `suffix` varchar(255) DEFAULT NULL,
  `accreditations` varchar(255) DEFAULT NULL,
  `preferred_name` varchar(255) DEFAULT NULL,
  `maiden_name` varchar(255) DEFAULT NULL,
  `pronouns` varchar(255) DEFAULT NULL,
  `country_code` varchar(20) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `phone_2` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `font_size` int(11) DEFAULT 14,
  `meta_title` varchar(100) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `google_analytics` varchar(1000) DEFAULT NULL,
  `enable_enquiry_form` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cover_image` varchar(500) DEFAULT NULL,
  `profile_image` varchar(500) DEFAULT NULL,
  `total_view` int(11) NOT NULL DEFAULT 0,
  `total_contact_saved` int(11) NOT NULL DEFAULT 0,
  `paypal_account` varchar(512) DEFAULT NULL,
  `self_branding` varchar(128) DEFAULT NULL,
  `headline` varchar(255) DEFAULT NULL,
  `card_name` varchar(512) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vcards`
--

INSERT INTO `vcards` (`id`, `user_id`, `url_alias`, `default_language_code`, `template_id`, `card_color`, `status`, `first_name`, `last_name`, `prefix`, `middle_name`, `suffix`, `accreditations`, `preferred_name`, `maiden_name`, `pronouns`, `country_code`, `phone`, `phone_2`, `email`, `occupation`, `description`, `location`, `company`, `department`, `job_title`, `dob`, `font_size`, `meta_title`, `meta_keyword`, `meta_description`, `google_analytics`, `enable_enquiry_form`, `created_at`, `updated_at`, `cover_image`, `profile_image`, `total_view`, `total_contact_saved`, `paypal_account`, `self_branding`, `headline`, `card_name`) VALUES
(1, 11, '671f13c46d4f3', NULL, NULL, '#EA3A2E', 1, 'Maidul', 'Islam', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '1681944126', NULL, NULL, NULL, NULL, 'Banani', 'Arobil', NULL, 'Php Developer', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-27 22:32:04', '2024-12-01 00:26:43', NULL, 'uploads/cards/photos/111730089910.png', 0, 0, NULL, NULL, NULL, 'Maidul'),
(2, 12, '67206db5bdfd4', NULL, NULL, NULL, 1, 'sh', 'shuvo', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '291-117-1303', NULL, NULL, NULL, NULL, 'Culpa officia dignis', 'Larson and Mcneil Inc', NULL, 'Veniam veniam reru', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-28 23:08:05', '2024-10-28 23:08:05', NULL, 'uploads/cards/photos/121730178482.jpeg', 0, 0, NULL, NULL, NULL, NULL),
(3, 17, '6721c238d7602', NULL, NULL, NULL, 1, 'Brett', 'Marquez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '1454788547', NULL, NULL, NULL, NULL, 'Modi aut ea dolorem', 'Chandler and Shannon Co', NULL, 'Consequatur exercit', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-29 23:20:56', '2024-10-29 23:20:56', NULL, 'uploads/cards/photos/171730265653.jpeg', 0, 0, NULL, NULL, NULL, NULL),
(4, 18, '6721cc376bd29', NULL, NULL, NULL, 1, 'August', 'Roman', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '178475748747', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-30 00:03:35', '2024-10-30 00:03:35', NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(5, 19, '6721da51de670', NULL, NULL, NULL, 1, 'Miriam', 'Santos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '358', '543-534-545', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-30 01:03:45', '2024-10-30 01:03:45', NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(6, 21, '672218650de12', NULL, NULL, NULL, 1, 'Callum', 'Holland', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '43543544543', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-10-30 05:28:37', '2024-10-30 05:28:37', NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(7, 22, '6726032c6e2f1', NULL, NULL, NULL, 1, 'Octavius', 'Randall', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '+ 791-573-5811', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-11-02 04:47:08', '2024-11-02 04:47:08', NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(8, 25, '675441b1b8dca', NULL, 1, '#8f60DE', 1, 'jakir', 'Khan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '1681-944126', NULL, NULL, NULL, NULL, 'Banani', 'Arobil', NULL, 'CTO', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-12-07 06:38:09', '2024-12-07 06:38:09', NULL, 'uploads/cards/photos/251733575085.jpeg', 0, 0, NULL, NULL, NULL, 'Professional'),
(9, 11, '675aa46d40c00', NULL, 1, '#3A59AE', 1, 'Maidul', 'Islam', 'Md', 'Islam', '', '', 'Maidul', '', 'Maidul', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arobil', 'IT', 'Programmer', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-12-12 02:53:01', '2024-12-12 02:53:01', NULL, 'uploads/cards/photos/11_1733993496.png', 0, 0, NULL, NULL, 'TESY', 'New'),
(10, 26, '675aac8f04f06', NULL, 1, '#8f60DE', 1, 'Sakila', 'Khan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '880', '1681944129', NULL, NULL, NULL, NULL, 'Banani, Dhaka', 'Dhaka Softwares Ltd', NULL, 'Project Manager', NULL, 14, NULL, NULL, NULL, NULL, 1, '2024-12-12 03:27:43', '2024-12-12 03:27:43', NULL, 'uploads/cards/photos/261733995656.jpeg', 0, 0, NULL, NULL, NULL, 'Professional');

-- --------------------------------------------------------

--
-- Table structure for table `vcard_analytics`
--

CREATE TABLE `vcard_analytics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session` varchar(255) DEFAULT NULL,
  `vcard_id` int(10) UNSIGNED DEFAULT NULL,
  `uri` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `device` varchar(255) DEFAULT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `language` varchar(255) DEFAULT NULL,
  `meta` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vcard_enquiries`
--

CREATE TABLE `vcard_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vcard_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `message` text NOT NULL,
  `job_title` varchar(1024) DEFAULT NULL,
  `company_name` varchar(1024) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vcard_socials`
--

CREATE TABLE `vcard_socials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vcard_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `social_field_id` bigint(20) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `country_code` varchar(100) DEFAULT NULL,
  `display_text` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vcard_social_links`
--

CREATE TABLE `vcard_social_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vcard_id` int(10) UNSIGNED NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `threads` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `vimeo` varchar(255) DEFAULT NULL,
  `twitch` varchar(255) DEFAULT NULL,
  `xing` varchar(255) DEFAULT NULL,
  `flickr` varchar(255) DEFAULT NULL,
  `messenger` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `wechat` varchar(255) DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL,
  `reddit` varchar(255) DEFAULT NULL,
  `snapchat` varchar(255) DEFAULT NULL,
  `tumblr` varchar(255) DEFAULT NULL,
  `discord` varchar(255) DEFAULT NULL,
  `bereal` varchar(255) DEFAULT NULL,
  `spotify` varchar(255) DEFAULT NULL,
  `website_2` varchar(255) DEFAULT NULL,
  `calendly` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `background_categories`
--
ALTER TABLE `background_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `background_images`
--
ALTER TABLE `background_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `country_region_name` (`country_id`,`region_id`,`name`);

--
-- Indexes for table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_pages`
--
ALTER TABLE `custom_pages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `faq_categories`
--
ALTER TABLE `faq_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `fields_inputs`
--
ALTER TABLE `fields_inputs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fields_sections`
--
ALTER TABLE `fields_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `help_centers`
--
ALTER TABLE `help_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_page_contents`
--
ALTER TABLE `home_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `languages_name_unique` (`name`),
  ADD UNIQUE KEY `languages_code_unique` (`iso_code`),
  ADD UNIQUE KEY `languages_icon_unique` (`icon`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_features`
--
ALTER TABLE `plan_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plan_features_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uslug` (`slug`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_slug` (`slug`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regions`
--
ALTER TABLE `regions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `country_name` (`country_id`,`name`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_slug` (`slug`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_ticket_num` (`ticket_number`),
  ADD KEY `in_status` (`status`),
  ADD KEY `in_user_id` (`user_id`);

--
-- Indexes for table `support_ticket_details`
--
ALTER TABLE `support_ticket_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inu_ticket_id` (`ticket_id`);

--
-- Indexes for table `support_ticket_files`
--
ALTER TABLE `support_ticket_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inu_ticket_id` (`support_ticket_detail_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- Indexes for table `user_contacts`
--
ALTER TABLE `user_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vcards`
--
ALTER TABLE `vcards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vcards_url_alias_unique` (`url_alias`);

--
-- Indexes for table `vcard_analytics`
--
ALTER TABLE `vcard_analytics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `analytics_vcard_id_foreign` (`vcard_id`);

--
-- Indexes for table `vcard_enquiries`
--
ALTER TABLE `vcard_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enquiries_vcard_id_foreign` (`vcard_id`);

--
-- Indexes for table `vcard_socials`
--
ALTER TABLE `vcard_socials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vcard_id` (`vcard_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `vcard_social_links`
--
ALTER TABLE `vcard_social_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `social_links_vcard_id_foreign` (`vcard_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `background_categories`
--
ALTER TABLE `background_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `background_images`
--
ALTER TABLE `background_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2790952;

--
-- AUTO_INCREMENT for table `config`
--
ALTER TABLE `config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=232;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- AUTO_INCREMENT for table `custom_pages`
--
ALTER TABLE `custom_pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `faq_categories`
--
ALTER TABLE `faq_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fields_inputs`
--
ALTER TABLE `fields_inputs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `fields_sections`
--
ALTER TABLE `fields_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `help_centers`
--
ALTER TABLE `help_centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `home_page_contents`
--
ALTER TABLE `home_page_contents`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `plan_features`
--
ALTER TABLE `plan_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `regions`
--
ALTER TABLE `regions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3889;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_ticket_details`
--
ALTER TABLE `support_ticket_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_ticket_files`
--
ALTER TABLE `support_ticket_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user_contacts`
--
ALTER TABLE `user_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vcards`
--
ALTER TABLE `vcards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vcard_analytics`
--
ALTER TABLE `vcard_analytics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vcard_enquiries`
--
ALTER TABLE `vcard_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vcard_socials`
--
ALTER TABLE `vcard_socials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `vcard_social_links`
--
ALTER TABLE `vcard_social_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `vcard_socials`
--
ALTER TABLE `vcard_socials`
  ADD CONSTRAINT `vcard_socials_ibfk_1` FOREIGN KEY (`vcard_id`) REFERENCES `vcards` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vcard_socials_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
