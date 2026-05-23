-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 14, 2026 at 10:13 AM
-- Server version: 8.0.45-cll-lve
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `farnad_harajino`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_action_logs`
--

CREATE TABLE `admin_action_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_id` bigint UNSIGNED DEFAULT NULL,
  `context` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `admin_action_logs`
--

INSERT INTO `admin_action_logs` (`id`, `admin_id`, `listing_id`, `action`, `description`, `icon`, `target_type`, `target_id`, `context`, `reason`, `ip_address`, `created_at`, `updated_at`) VALUES
(83, 44, 87, 'create', 'حراجی توسط ادمین ایجاد شد', 'add_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 09:59:43', '2026-05-02 09:59:43'),
(84, 44, 87, 'activate', 'مزایده فعال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 10:05:18', '2026-05-02 10:05:18'),
(85, 44, 87, 'approve_changes', 'تغییرات pending تایید و اعمال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 10:49:55', '2026-05-02 10:49:55'),
(86, 44, 87, 'approve_changes', 'تغییرات pending تایید و اعمال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 11:51:06', '2026-05-02 11:51:06'),
(87, 44, 87, 'approve_changes', 'تغییرات pending تایید و اعمال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 12:33:37', '2026-05-02 12:33:37'),
(90, 44, 88, 'approve', 'آگهی تایید شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-02 17:20:25', '2026-05-02 17:20:25'),
(93, 44, 88, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-02 22:27:48', '2026-05-02 22:27:48'),
(94, 44, 92, 'activate', 'مزایده فعال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-03 10:00:33', '2026-05-03 10:00:33'),
(95, 44, 95, 'activate', 'مزایده فعال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-03 11:04:06', '2026-05-03 11:04:06'),
(96, 44, 96, 'approve', 'آگهی تایید شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-03 11:31:30', '2026-05-03 11:31:30'),
(97, 44, 96, 'activate', 'مزایده فعال شد', 'check_circle', NULL, NULL, NULL, NULL, NULL, '2026-05-03 11:31:37', '2026-05-03 11:31:37'),
(98, 44, 100, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 13:29:46', '2026-05-11 13:29:46'),
(99, 44, 97, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 13:30:35', '2026-05-11 13:30:35'),
(100, 44, 90, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 13:30:47', '2026-05-11 13:30:47'),
(101, 44, 92, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 13:31:04', '2026-05-11 13:31:04'),
(102, 44, 100, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 14:08:05', '2026-05-11 14:08:05'),
(103, 44, 100, 'update', 'جزئیات آگهی به‌روزرسانی شد', 'edit', NULL, NULL, NULL, NULL, NULL, '2026-05-11 14:09:03', '2026-05-11 14:09:03');

-- --------------------------------------------------------

--
-- Table structure for table `auction_participations`
--

CREATE TABLE `auction_participations` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `deposit_amount` decimal(15,2) NOT NULL,
  `deposit_status` enum('paid','frozen','released','forfeited','applied') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auction_participations`
--

INSERT INTO `auction_participations` (`id`, `listing_id`, `user_id`, `deposit_amount`, `deposit_status`, `created_at`, `updated_at`) VALUES
(106, 87, 49, 80000.00, 'paid', '2026-05-02 12:42:28', '2026-05-02 12:42:28'),
(107, 87, 50, 80000.00, 'paid', '2026-05-02 13:08:18', '2026-05-02 13:08:18'),
(108, 92, 49, 220000.00, 'paid', '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
(109, 92, 50, 220000.00, 'paid', '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
(110, 91, 50, 460000.00, 'released', '2026-05-03 12:15:38', '2026-05-04 10:08:47'),
(111, 95, 50, 700000.00, 'released', '2026-05-03 12:18:24', '2026-05-03 12:19:05'),
(112, 95, 49, 700000.00, 'released', '2026-05-03 12:18:52', '2026-05-03 12:19:05'),
(113, 91, 49, 460000.00, 'applied', '2026-05-04 10:07:46', '2026-05-04 10:15:38');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`id`, `listing_id`, `user_id`, `amount`, `created_at`, `updated_at`) VALUES
(164, 87, 49, 400000.00, '2026-05-02 12:42:28', '2026-05-02 12:42:28'),
(165, 87, 50, 410000.00, '2026-05-02 13:08:18', '2026-05-02 13:08:18'),
(166, 92, 49, 1150000.00, '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
(167, 92, 50, 1160000.00, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
(168, 92, 49, 1170000.00, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
(169, 91, 50, 2300000.00, '2026-05-03 12:15:38', '2026-05-03 12:15:38'),
(170, 95, 50, 3500000.00, '2026-05-03 12:18:24', '2026-05-03 12:18:24'),
(171, 95, 49, 3510000.00, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
(172, 91, 49, 2310000.00, '2026-05-04 10:07:46', '2026-05-04 10:07:46');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `session_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price_snapshot` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Category image path',
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `parent_id`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(65, 'کالای دیجیتال', 'digital', NULL, 'devices', 'categories/1XtCHPVkir5QRdvTEaWdQ6oSddBY26hjl1xDBYeg.jpg', NULL, 1, 1, '2026-04-26 20:28:44', '2026-05-11 13:24:53'),
(66, 'موبایل', 'mobayl', NULL, 'devices', NULL, 65, 1, 1, '2026-04-26 20:29:37', '2026-05-02 08:44:47'),
(79, 'برند اپل', 'apple', 'تمام حراجی های دسته بندی اپل', 'devices', NULL, 66, 0, 1, '2026-04-28 03:33:06', '2026-04-30 23:12:47'),
(82, 'مد و پوشاک', 'poshak', NULL, 'checkroom', 'categories/nz7l3LyjqnLFlfDWdwQMSXg2DbqmmKoMAAHcQN23.jpg', NULL, 4, 1, '2026-04-28 08:59:30', '2026-05-11 13:26:34'),
(180, 'برند سامسونگ', 'brnd-samsong', NULL, 'devices', NULL, 66, 0, 1, '2026-04-30 23:13:51', '2026-04-30 23:13:51'),
(181, 'برند شیائومی', 'brnd-shyayomy', NULL, 'devices', NULL, 66, 0, 1, '2026-04-30 23:14:37', '2026-04-30 23:14:37'),
(182, 'برند نوکیا', 'brnd-nokya', NULL, 'devices', NULL, 66, 0, 1, '2026-04-30 23:15:21', '2026-04-30 23:15:21'),
(183, 'برند HTC', 'brnd-htc', NULL, 'devices', NULL, 66, 0, 1, '2026-04-30 23:15:43', '2026-04-30 23:15:43'),
(184, 'لپ تاپ', 'lp-tap', NULL, 'devices', NULL, 65, 2, 1, '2026-04-30 23:16:43', '2026-05-02 08:44:47'),
(185, 'برند اپل', 'brnd-apl', NULL, 'devices', NULL, 184, 0, 1, '2026-04-30 23:17:15', '2026-04-30 23:17:15'),
(186, 'برند ایسوس', 'brnd-aysos', NULL, 'devices', NULL, 66, 0, 1, '2026-04-30 23:17:29', '2026-04-30 23:17:29'),
(187, 'برند لنوو', 'brnd-lnoo', NULL, 'devices', NULL, 184, 0, 1, '2026-04-30 23:18:07', '2026-04-30 23:18:07'),
(188, 'برند اچ پی', 'brnd-ach-py', NULL, 'devices', NULL, 184, 0, 1, '2026-04-30 23:18:30', '2026-04-30 23:18:30'),
(189, 'برند دل', 'brnd-dl', NULL, 'devices', NULL, 184, 0, 1, '2026-04-30 23:18:55', '2026-04-30 23:18:55'),
(190, 'برند ماکروسافت', 'brnd-makrosaft', NULL, 'devices', NULL, 184, 0, 1, '2026-04-30 23:19:12', '2026-04-30 23:19:12'),
(191, 'لوازم جانبی موبایل', 'loazm-ganby-mobayl', NULL, 'devices', NULL, 65, 8, 1, '2026-04-30 23:20:15', '2026-05-02 08:44:47'),
(192, 'لوازم جانبی لپ تاپ', 'loazm-ganby-lp-tap', NULL, 'devices', NULL, 65, 7, 1, '2026-04-30 23:21:29', '2026-05-02 08:44:47'),
(193, 'پرینتر', 'pryntr', NULL, 'devices', NULL, 65, 6, 1, '2026-04-30 23:21:46', '2026-05-02 08:44:47'),
(194, 'لوازم شبکه', 'loazm-shbkh', NULL, 'devices', NULL, 65, 5, 1, '2026-04-30 23:22:38', '2026-05-02 08:44:47'),
(195, 'ساعت هوشمند', 'saaat-hoshmnd', NULL, 'devices', NULL, 65, 4, 1, '2026-04-30 23:23:02', '2026-05-02 08:44:47'),
(196, 'خانه و آشپزخانه', 'khanh-o-ashpzkhanh', NULL, 'kitchen', 'categories/HaNFftPKpL0n9KD7ksBk7adCf2W1fxs1ayMweIBz.jpg', NULL, 2, 1, '2026-04-30 23:31:26', '2026-05-11 13:25:46'),
(197, 'لوازم برقی', 'loazm-brky', NULL, 'kitchen', NULL, 196, 0, 1, '2026-04-30 23:32:36', '2026-04-30 23:32:36'),
(198, 'لوازم چوبی', 'loazm-choby', NULL, 'kitchen', NULL, 196, 0, 1, '2026-04-30 23:33:07', '2026-04-30 23:33:07'),
(199, 'لوازم آشپزخانه', 'loazm-ashpzkhanh', NULL, 'kitchen', NULL, 196, 0, 1, '2026-04-30 23:33:41', '2026-04-30 23:33:41'),
(200, 'لوازم فلزی', 'loazm-flzy', NULL, 'kitchen', NULL, 196, 0, 1, '2026-04-30 23:34:04', '2026-04-30 23:34:04'),
(201, 'کنسول بازی', 'knsol-bazy', NULL, 'devices', NULL, 65, 3, 1, '2026-04-30 23:37:51', '2026-05-02 08:44:47'),
(202, 'آرایشی و بهداشتی', 'arayshy-o-bhdashty', NULL, 'spa', 'categories/x7DXNp1B4LK9oEWag2NzMNQFIo7WmD5eOYjqhPbo.jpg', NULL, 3, 1, '2026-04-30 23:39:54', '2026-05-11 13:26:07'),
(203, 'مراقبت پوست', 'mrakbt-post', NULL, 'spa', NULL, 202, 0, 1, '2026-04-30 23:40:55', '2026-04-30 23:40:55'),
(204, 'مراقبت و زیبایی مو', 'mrakbt-o-zybayy-mo', NULL, 'spa', NULL, 202, 0, 1, '2026-04-30 23:41:36', '2026-04-30 23:41:36'),
(205, 'لوازم بهداشتی', 'loazm-bhdashty', NULL, 'spa', NULL, 202, 0, 1, '2026-04-30 23:41:58', '2026-04-30 23:41:58'),
(206, 'عطر و ادکلن', 'aatr-o-adkln', NULL, 'spa', NULL, 202, 0, 1, '2026-04-30 23:42:30', '2026-04-30 23:42:30'),
(207, 'لوازم آرایشی', 'loazm-arayshy', NULL, 'spa', NULL, 202, 0, 1, '2026-04-30 23:43:53', '2026-04-30 23:43:53'),
(208, 'پوشاک بانوان', 'poshak-banoan', NULL, 'checkroom', NULL, 82, 0, 1, '2026-04-30 23:45:42', '2026-04-30 23:45:42'),
(209, 'پوشاک آقایان', 'poshak-akayan', NULL, 'checkroom', NULL, 82, 0, 1, '2026-04-30 23:46:07', '2026-04-30 23:46:07'),
(210, 'پوشاک بچگانه', 'poshak-bchganh', NULL, 'checkroom', NULL, 82, 0, 1, '2026-04-30 23:46:31', '2026-04-30 23:46:31'),
(211, 'عتیقه جات', 'aatykh-gat', NULL, 'biotech', 'categories/ZpbM2dQCqyxtlRmEd8UlZIzTEywlx60rvTZkxsUH.jpg', NULL, 6, 1, '2026-04-30 23:48:47', '2026-05-11 13:27:23'),
(212, 'سکه و پول', 'skh-o-pol', NULL, 'biotech', NULL, 211, 0, 1, '2026-04-30 23:49:11', '2026-04-30 23:49:11'),
(213, 'لوازم خانگی', 'loazm-khangy', NULL, 'biotech', NULL, 211, 0, 1, '2026-04-30 23:49:31', '2026-04-30 23:49:31'),
(214, 'شماره تلفن', 'shmarh-tlfn', NULL, 'phone_android', 'categories/JmE8CC3fS3Gs6SsLmEUyFCY6eD1z40upBXbm8wSX.jpg', NULL, 7, 1, '2026-04-30 23:51:16', '2026-05-11 13:27:45'),
(215, 'شماره ایرانسل', 'shmarh-ayransl', NULL, 'phone_android', NULL, 214, 0, 1, '2026-04-30 23:51:38', '2026-04-30 23:51:38'),
(216, 'شماره همراه اول', 'shmarh-hmrah-aol', NULL, 'phone_android', NULL, 214, 0, 1, '2026-04-30 23:52:04', '2026-04-30 23:52:04'),
(217, 'شماره رایتل', 'shmarh-raytl', NULL, 'phone_android', NULL, 214, 0, 1, '2026-04-30 23:52:22', '2026-04-30 23:52:31'),
(218, 'ابزارآلات', 'abzaralat', NULL, 'construction', 'categories/Y6EeuX4Mq6P1UOLut1CaB2iZ2dduptq70QZmyApN.jpg', NULL, 8, 1, '2026-04-30 23:54:37', '2026-05-11 13:28:04'),
(219, 'صنعتی', 'snaaty', NULL, 'construction', NULL, 218, 0, 1, '2026-04-30 23:55:08', '2026-04-30 23:55:08'),
(220, 'وسایل حفاری', 'osayl-hfary', NULL, 'construction', NULL, 218, 0, 1, '2026-04-30 23:55:37', '2026-04-30 23:55:37'),
(221, 'لوازم مکانیکی', 'loazm-mkanyky', NULL, 'construction', NULL, 218, 0, 1, '2026-04-30 23:56:05', '2026-04-30 23:56:05'),
(222, 'لوازم نجاری', 'loazm-ngary', NULL, 'construction', NULL, 218, 0, 1, '2026-04-30 23:56:35', '2026-04-30 23:56:35'),
(224, 'هنر و صنایع دستی', 'hnr-o-snayaa-dsty', NULL, 'palette', 'categories/Lj4JR2FtjCIqhsUbLpS0pXpY4TSnc93RlncIi6oI.jpg', NULL, 9, 1, '2026-05-02 13:31:56', '2026-05-11 13:28:48'),
(225, 'تابلو و نقاشی', 'tablo-o-nkashy', NULL, 'brush', NULL, 224, 0, 1, '2026-05-02 13:32:21', '2026-05-02 13:32:21'),
(226, 'صنایع دستی', 'snayaa-dsty', NULL, 'construction', NULL, 224, 0, 1, '2026-05-02 13:32:48', '2026-05-02 13:32:54'),
(227, 'کودک و نوزاد', 'kodk-o-nozad', NULL, 'child_care', 'categories/bOpabS9Z6JZ5G0QtTK38WB7JP7XcIDtzdKA5XTho.jpg', NULL, 10, 1, '2026-05-02 13:34:05', '2026-05-11 13:29:02'),
(228, 'لوازم نوزاد', 'loazm-nozad', NULL, 'child_care', NULL, 227, 0, 1, '2026-05-02 13:34:39', '2026-05-02 13:34:39'),
(229, 'اسباب بازی', 'asbab-bazy', NULL, 'child_care', NULL, 227, 0, 1, '2026-05-02 13:34:56', '2026-05-02 13:34:56'),
(230, 'ساعت و اکسسوری', 'saaat-o-akssory', NULL, 'checkroom', NULL, 82, 0, 1, '2026-05-02 17:51:52', '2026-05-02 17:51:52'),
(231, 'طلا و جواهرات', 'tla-o-goahrat', NULL, 'diamond', 'categories/8lG5cEsNKUDea3khyu1L7bewQxBkoUql0BTor7ie.jpg', NULL, 5, 1, '2026-05-03 12:54:27', '2026-05-11 13:26:53'),
(232, 'طلا', 'tla', NULL, 'diamond', NULL, 231, 0, 1, '2026-05-03 12:55:24', '2026-05-03 12:55:24'),
(233, 'نقره', 'nkrh', NULL, 'diamond', NULL, 231, 0, 1, '2026-05-03 12:55:36', '2026-05-03 12:55:36'),
(234, 'جواهرات', 'goahrat', NULL, 'diamond', NULL, 231, 0, 1, '2026-05-03 12:55:49', '2026-05-03 12:55:49');

-- --------------------------------------------------------

--
-- Table structure for table `category_attributes`
--

CREATE TABLE `category_attributes` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'select',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `is_required` tinyint(1) NOT NULL DEFAULT '0',
  `is_filterable` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `category_attributes`
--

INSERT INTO `category_attributes` (`id`, `category_id`, `name`, `type`, `options`, `is_required`, `is_filterable`, `order`, `created_at`, `updated_at`) VALUES
(2, 66, 'رم', 'select', '[\"4G\",\"8G\"]', 0, 1, 1, '2026-04-28 14:37:03', '2026-05-02 13:58:12'),
(3, 66, 'رنگ', 'text', NULL, 1, 1, 0, '2026-05-02 13:58:04', '2026-05-02 13:58:04'),
(4, 66, 'حافظه', 'number', NULL, 0, 1, 3, '2026-05-02 17:37:02', '2026-05-02 17:37:02'),
(5, 212, 'جنس', 'select', '[\"\\u06a9\\u0627\\u063a\\u0630\\u06cc\",\"\\u0637\\u0644\\u0627\",\"\\u0646\\u0642\\u0631\\u0647\",\"\\u0645\\u0633\",\"\\u0622\\u0647\\u0646\",\"\\u0622\\u0644\\u0645\\u06cc\\u0646\\u06cc\\u0648\\u0645\",\"\\u0631\\u0648\\u06cc\",\"\\u067e\\u0644\\u0627\\u062a\\u06cc\\u0646\\u06cc\\u0648\\u0645\"]', 1, 1, 0, '2026-05-03 12:49:01', '2026-05-03 12:49:01'),
(6, 232, 'عیار', 'select', '[\"24 \\u0639\\u06cc\\u0627\\u0631\",\"18\\u0639\\u06cc\\u0627\\u0631\"]', 1, 1, 0, '2026-05-03 12:57:04', '2026-05-03 12:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `category_commissions`
--

CREATE TABLE `category_commissions` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `type` enum('fixed','percentage') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `fixed_amount` decimal(15,2) DEFAULT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_commissions`
--

INSERT INTO `category_commissions` (`id`, `category_id`, `type`, `fixed_amount`, `percentage`, `created_at`, `updated_at`) VALUES
(3, 66, 'percentage', NULL, 5.00, '2026-05-02 22:32:55', '2026-05-02 22:32:55'),
(4, 182, 'percentage', NULL, 5.00, '2026-05-06 11:20:39', '2026-05-06 11:20:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homepage_settings`
--

CREATE TABLE `homepage_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepage_settings`
--

INSERT INTO `homepage_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(30, 'blocks', '[{\"id\":\"block_Q46ojwGi\",\"type\":\"hero\",\"enabled\":true,\"config\":{\"image_slider\":{\"interval_ms\":\"5000\",\"transition_ms\":\"650\",\"height_mobile\":\"320\",\"height_desktop\":\"480\",\"autoplay\":true,\"pause_on_hover\":true,\"show_arrows\":true,\"show_dots\":true},\"image_banners\":[{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=tla-o-goahrat\",\"bg_color\":\"#1e40af\",\"text_position\":\"right\",\"text_color\":\"#ffffff\",\"btn_bg\":\"#3b82f6\",\"btn_text_color\":\"#ffffff\",\"custom_image\":\"homepage\\/3HTEbtfEe8Y95HfYb5tzyfOmqsvH0Z7QkOWQ2lZN.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=khanh-o-ashpzkhanh\",\"bg_color\":\"#1e40af\",\"text_position\":\"right\",\"text_color\":\"#ffffff\",\"btn_bg\":\"#3b82f6\",\"btn_text_color\":\"#ffffff\",\"custom_image\":\"homepage\\/H47xJh8R02XV4d8CwK1xwhvzXUVkoGpugeGKhUKj.webp\"}],\"listings_title\":\"محصولات ویژه\",\"listings_filter\":\"ending_soon\",\"listings_count\":\"6\",\"listings_text_pos\":\"right\",\"listings_bg\":\"#1e40af\",\"side_banner1_tag\":\"محصولات دیجیتال\",\"side_banner1_title\":\"گوشی و تبلت\",\"side_banner1_desc\":\"جدیدترین محصولات در مزایده\",\"side_banner1_url\":null,\"side_banner1_bg\":\"#e0e7ff\",\"side_banner1_color\":\"#3b82f6\",\"side_banner2_tag\":\"ساعت و جواهرات\",\"side_banner2_title\":\"ساعت‌های کلاسیک\",\"side_banner2_desc\":\"مزایده برندهای معتبر\",\"side_banner2_url\":null,\"side_banner2_bg\":\"#fff7ed\",\"side_banner2_color\":\"#f97316\",\"mode\":\"image\",\"show_side_banners\":false,\"visible_mobile\":true,\"visible_tablet\":true,\"visible_desktop\":true,\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_2\",\"type\":\"categories\",\"enabled\":true,\"config\":{\"title\":\"دسته‌بندی‌های محبوب\",\"count\":\"8\",\"style\":\"image\",\"view_more_color\":\"#eb2424\",\"visible_mobile\":true,\"visible_tablet\":true,\"visible_desktop\":true,\"category_ids\":[],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_yy8rXT1O\",\"type\":\"auction_list\",\"enabled\":true,\"config\":{\"title\":\"جدیدترین حراجی‌ها 😎\",\"subtitle\":\"هزاران کالای منحصربه‌فرد در انتظار شماست\",\"filter\":\"newest\",\"count\":\"6\",\"columns\":\"3\",\"bg_color\":\"#ffffff\",\"text_color\":\"dark\",\"view_more_color\":\"#eb2424\",\"category_ids\":[],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_4\",\"type\":\"trust_badges\",\"enabled\":true,\"config\":{\"badges\":[{\"icon\":\"verified_user\",\"title\":\"ضمانت اصالت کالا\",\"desc\":\"تایید کارشناسی تمامی کالاها قبل از مزایده\"},{\"icon\":\"tv\",\"title\":\"ارسال سریع و بیمه شده\",\"desc\":\"ارسال به سراسر کشور با بسته بندی ایمن\"},{\"icon\":\"account_circle\",\"title\":\"پشتیبانی ۲۴ ساعته\",\"desc\":\"پاسخگویی به سوالات شما در تمام مراحل\"}],\"custom_image\":null}},{\"id\":\"block_XggERWkv\",\"type\":\"auction_list\",\"enabled\":true,\"config\":{\"title\":\"موبایل های تو حراجی 📳\",\"subtitle\":null,\"filter\":\"ending_soon\",\"count\":\"9\",\"columns\":\"3\",\"scroll_visible\":\"3\",\"scroll_interval\":\"5\",\"bg_color\":\"#230d73\",\"text_color\":\"white\",\"view_more_color\":\"#ffffff\",\"scroll_mode\":true,\"visible_mobile\":true,\"visible_tablet\":true,\"visible_desktop\":true,\"category_ids\":[\"66\"],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_smz0tUhV\",\"type\":\"divider\",\"enabled\":true,\"config\":{\"style\":\"line\",\"color\":\"#e5e7eb\"}},{\"id\":\"block_lG0fZ3Hl\",\"type\":\"banner\",\"enabled\":true,\"config\":{\"banners\":[{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/NB3GjReWEJgcNG4LGuo2gaP8nHJu39YU94CferBX.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/K52pLOBG5mniM5K6jCVS0bl1gRg12aNsKdTzsqZP.webp\"}],\"visible_mobile\":true,\"visible_tablet\":false,\"visible_desktop\":false,\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_scKuDVuF\",\"type\":\"hero\",\"enabled\":true,\"config\":{\"title\":\"بهترین مزایده‌های آنلاین\",\"subtitle\":\"هزاران کالای منحصربه‌فرد در انتظار شماست\",\"button_text\":\"مشاهده مزایده‌ها\",\"button_url\":\"http:\\/\\/localhost\\/haraj\\/public\\/listings\\/goshy-samsong-glksy-s23-ultra\",\"bg_color\":\"#1e40af\",\"text_color\":\"#000000\",\"btn_bg\":\"#022f79\",\"btn_text_color\":\"#ff0000\",\"text_position\":\"right\",\"listings_title\":\"حراجی های لحظه آخری\",\"listings_filter\":\"most_bids\",\"listings_count\":\"6\",\"listings_text_pos\":\"right\",\"listings_bg\":\"#ae1e1e\",\"side_banner1_tag\":\"محصولات دیجیتال\",\"side_banner1_title\":\"گوشی و تبلت\",\"side_banner1_desc\":\"جدیدترین حراجی های گوشی و تبلت\",\"side_banner1_url\":\"http:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=mobayl\",\"side_banner1_bg\":\"#e0e7ff\",\"side_banner1_color\":\"#3b82f6\",\"side_banner2_tag\":\"آرایشی و بهداشتی\",\"side_banner2_title\":\"عطر و ادکلن\",\"side_banner2_desc\":\"جدیدترین حراجی های عطر و ادکلن\",\"side_banner2_url\":\"http:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=aatr-o-adkln\",\"side_banner2_bg\":\"#fff7ed\",\"side_banner2_color\":\"#f97316\",\"mode\":\"listings\",\"remove_image\":false,\"show_side_banners\":true,\"custom_image\":\"homepage\\/Noptrf1HYMmq2nmop4vVb9MItXdVEeR6drhOS3Vv.png\",\"side_banner1_image\":\"homepage\\/6lTOYWoAY7f1C0vvgzdTUvR0lTXR0vahgToYVEEZ.png\",\"side_banner2_image\":\"homepage\\/Tw56asnRi7eN4rmFYVajESWl3MuyFo4mY5kzzudG.png\"}},{\"id\":\"block_6fXEhY00\",\"type\":\"banner\",\"enabled\":true,\"config\":{\"banners\":[{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=skh-o-pol\",\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/IsMLkae9aHX9H3JQMSrBdS0JsAA4S1g6gmXvnYAO.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=aatr-o-adkln\",\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/qA6P3tI5ZmAr6QxPivGa41FtS8cDY6P9QTSFKpmg.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/gZs4qgwgZBROIhW8TVG5rLKQYKQDZqkQa8A7k9pU.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/j4ueOAwb5qaFbbGCazizzrlAbysYt5JEiR6y8LyC.webp\"}],\"custom_image\":\"homepage\\/l7VKtjA3w2Cmm4V9rtM1UGEMpnItK38YFhyQ1Yi8.png\",\"side_banner1_image\":null,\"side_banner2_image\":null,\"visible_mobile\":false,\"visible_tablet\":true,\"visible_desktop\":true}},{\"id\":\"block_8Mu7ror7\",\"type\":\"banner\",\"enabled\":true,\"config\":{\"banners\":[{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/KarQO33tMQJqP5QXiU8p0rPFPvkH6FL81kwzzv86.webp\"},{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":null,\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/9jk61CcvMRnS5s2c2WPy4u07ycWh1tZ1xpv2xfsz.webp\"}],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_jRuBZmPE\",\"type\":\"divider\",\"enabled\":true,\"config\":{\"style\":\"line\",\"color\":\"#e5e7eb\"}},{\"id\":\"block_xwXUZJH5\",\"type\":\"stats\",\"enabled\":true,\"config\":{\"items\":[{\"icon\":\"gavel\",\"value\":\"۲۰۰۰+\",\"label\":\"مزایده موفق\"},{\"icon\":\"people\",\"value\":\"۵۰۰۰+\",\"label\":\"کاربر فعال\"},{\"icon\":\"wallet\",\"value\":\"۵+\",\"label\":\"همت تراکنش ماهانه\"}],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_vtPNuw4m\",\"type\":\"auction_list\",\"enabled\":true,\"config\":{\"title\":\"حراجی های لحظه آخری⌛\",\"subtitle\":null,\"filter\":\"ending_soon\",\"count\":\"12\",\"columns\":\"2\",\"scroll_visible\":\"3\",\"scroll_interval\":\"5\",\"bg_color\":\"#ffffff\",\"text_color\":\"dark\",\"view_more_color\":\"#eb2424\",\"scroll_mode\":true,\"visible_mobile\":true,\"visible_tablet\":true,\"visible_desktop\":true,\"category_ids\":[],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null,\"card_style\":\"modern\"}},{\"id\":\"block_cacq0MFW\",\"type\":\"banner\",\"enabled\":true,\"config\":{\"banners\":[{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/listings?category=skh-o-pol\",\"bg_color\":\"#f59e0b\",\"custom_image\":\"homepage\\/a1HeZNSTGz8IpWvV46l1Ay6vfEIkvLpQXM5eY6UB.gif\"}],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_clMRJCBy\",\"type\":\"auction_list\",\"enabled\":true,\"config\":{\"title\":\"حراجی های داغ🔥\",\"subtitle\":null,\"filter\":\"most_bids\",\"count\":\"6\",\"columns\":\"3\",\"bg_color\":\"#ffffff\",\"text_color\":\"dark\",\"category_ids\":[],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null,\"view_more_color\":\"#eb2424\"}},{\"id\":\"block_wDhj9I6r\",\"type\":\"hero\",\"enabled\":true,\"config\":{\"title\":null,\"subtitle\":null,\"button_text\":null,\"button_url\":\"http:\\/\\/localhost\\/haraj\\/public\\/listings\\/goshy-samsong-glksy-s23-ultra\",\"bg_color\":\"#1e40af\",\"text_color\":\"#ffffff\",\"btn_bg\":\"#3b82f6\",\"btn_text_color\":\"#ffffff\",\"text_position\":\"right\",\"listings_title\":\"محصولات ویژه\",\"listings_filter\":\"ending_soon\",\"listings_count\":\"6\",\"listings_text_pos\":\"right\",\"listings_bg\":\"#1e40af\",\"side_banner1_tag\":\"محصولات دیجیتال\",\"side_banner1_title\":\"گوشی و تبلت\",\"side_banner1_desc\":\"جدیدترین محصولات در مزایده\",\"side_banner1_url\":null,\"side_banner1_bg\":\"#e0e7ff\",\"side_banner1_color\":\"#3b82f6\",\"side_banner2_tag\":\"ساعت و جواهرات\",\"side_banner2_title\":\"ساعت‌های کلاسیک\",\"side_banner2_desc\":\"مزایده برندهای معتبر\",\"side_banner2_url\":null,\"side_banner2_bg\":\"#fff7ed\",\"side_banner2_color\":\"#f97316\",\"mode\":\"image\",\"remove_image\":false,\"show_side_banners\":false,\"custom_image\":\"homepage\\/WdIgcesN9HZp2WAoACYv8AfHHJABQSiUkEvXSw9Z.gif\",\"side_banner1_image\":null,\"side_banner2_image\":null}},{\"id\":\"block_sdZI76vj\",\"type\":\"auction_list\",\"enabled\":true,\"config\":{\"title\":\"گرون ترین حراجی ها💸\",\"subtitle\":null,\"filter\":\"highest_price\",\"count\":\"11\",\"columns\":\"3\",\"scroll_visible\":\"3\",\"scroll_interval\":\"5\",\"bg_color\":\"#ae1e1e\",\"text_color\":\"white\",\"view_more_color\":\"#ffffff\",\"scroll_mode\":true,\"visible_mobile\":true,\"visible_tablet\":true,\"visible_desktop\":true,\"category_ids\":[],\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null,\"card_style\":\"horizontal\"}},{\"id\":\"block_bVcziA3H\",\"type\":\"newsletter\",\"enabled\":true,\"config\":{\"title\":\"عضویت در خبرنامه\",\"subtitle\":\"از جدیدترین مزایده‌ها باخبر شوید\",\"bg_color\":\"#ae1e1e\",\"custom_image\":null}},{\"id\":\"block_zWzbBj7L\",\"type\":\"text_block\",\"enabled\":false,\"config\":{\"content\":\"حراجینو بروز ترین اسکریپت ایجاد سایت های حراجی است که به صورت <b> 100%<\\/b> بومی و ساخت ایران می باشد.<br> <b>در این سکشن می تونید کد های HTML خود را وارد کنید<\\/b>\",\"align\":\"center\",\"custom_image\":null,\"side_banner1_image\":null,\"side_banner2_image\":null}}]', '2026-04-26 13:18:39', '2026-05-11 14:45:44'),
(31, 'card_style', 'classic', '2026-04-26 13:18:39', '2026-04-28 23:41:47');

-- --------------------------------------------------------

--
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` bigint UNSIGNED NOT NULL,
  `seller_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `condition` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `starting_price` decimal(15,2) DEFAULT NULL,
  `reserve_price` decimal(15,2) DEFAULT NULL COMMENT '┘é█î┘à╪¬ ╪▒╪▓╪▒┘ê - ╪¡╪»╪º┘é┘ä ┘é█î┘à╪¬█î ┌⌐┘ç ┘ü╪▒┘ê╪┤┘å╪»┘ç ╪¡╪º╪╢╪▒ ╪¿┘ç ┘ü╪▒┘ê╪┤ ╪º╪│╪¬',
  `bid_increment` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT '┌»╪º┘à ╪º┘ü╪▓╪º█î╪┤ ┘╛█î╪┤┘å┘ç╪º╪» - ╪¡╪»╪º┘é┘ä ┘à╪¿┘ä╪║ ╪º┘ü╪▓╪º█î╪┤ ╪»╪▒ ┘ç╪▒ ┘╛█î╪┤┘å┘ç╪º╪»',
  `required_deposit` decimal(15,2) DEFAULT NULL,
  `current_highest_bid` decimal(15,0) DEFAULT NULL,
  `deposit_amount` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT '┘à╪¿┘ä╪║ ╪│┘╛╪▒╪»┘ç ╪¿╪▒╪º█î ╪┤╪▒┌⌐╪¬ ╪»╪▒ ╪¡╪▒╪º╪¼',
  `current_price` decimal(15,2) DEFAULT NULL,
  `buy_now_price` decimal(15,2) DEFAULT NULL COMMENT '┘é█î┘à╪¬ ╪«╪▒█î╪» ┘ü┘ê╪▒█î - ╪º┌»╪▒ ╪«╪▒█î╪»╪º╪▒ ╪º█î┘å ┘à╪¿┘ä╪║ ╪▒╪º ╪¿┘╛╪▒╪»╪º╪▓╪»╪î ╪¿┘ä╪º┘ü╪º╪╡┘ä┘ç ╪¿╪▒┘å╪»┘ç ┘à█îΓÇî╪┤┘ê╪»',
  `highest_bidder_id` bigint UNSIGNED DEFAULT NULL,
  `current_winner_id` bigint UNSIGNED DEFAULT NULL,
  `buy_now_buyer_id` bigint UNSIGNED DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `auto_extend` tinyint(1) NOT NULL DEFAULT '1',
  `show_before_start` tinyint(1) NOT NULL DEFAULT '1' COMMENT '╪ó█î╪º ╪¡╪▒╪º╪¼█î ┘é╪¿┘ä ╪º╪▓ ╪┤╪▒┘ê╪╣ ╪»╪▒ ┘ä█î╪│╪¬ΓÇî┘ç╪º ┘å┘à╪º█î╪┤ ╪»╪º╪»┘ç ╪┤┘ê╪»╪ƒ',
  `views` int NOT NULL DEFAULT '0',
  `favorites` int NOT NULL DEFAULT '0',
  `shares` int NOT NULL DEFAULT '0',
  `finalization_deadline` timestamp NULL DEFAULT NULL,
  `status` enum('pending','active','ended','completed','failed','out_of_stock','rejected','suspended','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `suspension_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `listings`
--

INSERT INTO `listings` (`id`, `seller_id`, `title`, `slug`, `description`, `category`, `category_id`, `condition`, `tags`, `starting_price`, `reserve_price`, `bid_increment`, `required_deposit`, `current_highest_bid`, `deposit_amount`, `current_price`, `buy_now_price`, `highest_bidder_id`, `current_winner_id`, `buy_now_buyer_id`, `starts_at`, `ends_at`, `auto_extend`, `show_before_start`, `views`, `favorites`, `shares`, `finalization_deadline`, `status`, `approved_at`, `approved_by`, `rejection_reason`, `suspension_reason`, `suspended_at`, `created_at`, `updated_at`) VALUES
(87, 48, 'موس گیمینگ', 'mos-gymyng-69f599d6f395f', 'موس بسیار عالی و تمیزی هست\r\nدر حد نو\r\nبسیار شکیل و زیبا', NULL, 192, 'like_new', '[\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\"]', 400000.00, NULL, 10000.00, NULL, NULL, 50000.00, 410000.00, 1000000.00, NULL, 50, NULL, '2026-05-02 00:30:00', '2026-05-21 00:30:00', 1, 1, 57, 0, 0, NULL, 'active', '2026-05-02 09:59:42', 44, NULL, NULL, NULL, '2026-05-02 09:59:42', '2026-05-12 10:16:17'),
(88, 48, 'آیفون iPhone 13 Pro Max ZAA', 'ayfon-13', 'گوشی بسیار سالم و تمیز هست\r\nکلا دو ماه استفاده کردم\r\nسلامت باتری 98 هست به همراه کارتن خدمتتون داده میشود', NULL, 79, 'used', '[\"\\u0627\\u06cc\\u0641\\u0648\\u0646\",\"\\u062d\\u0631\\u0627\\u062c\\u06cc \\u0627\\u0631\\u0632\\u0648\\u0646\"]', 10000000.00, NULL, 10000.00, NULL, NULL, 0.00, 10000000.00, 50000000.00, NULL, NULL, NULL, '2026-05-02 17:33:00', '2026-05-21 17:33:00', 0, 1, 23, 0, 0, NULL, 'active', '2026-05-02 17:20:25', 44, NULL, NULL, NULL, '2026-05-02 17:19:55', '2026-05-03 10:11:23'),
(89, 48, 'مجموعه 39 عددی ابزار دستی رونیکس مدل X0004', 'mgmoaah-39-aaddy-abzar-dsty-ronyks-mdl-x0004', 'مجموعه ابزار 39 عددی رونیکس مدل X0004 ساخته شده از مواد با کیفیت بالا، سخت کاری شده در دمای بالا، مستحکم و دارای مقاومت در برابر خوردگی هستند که دارای کیف ضد ضربه BMC به منظور حمل و نگهداری آسان می باشد. این ست ابزار قابل استفاده در موارد خانگی و صنعتی و برای اکثر پروژها قابل استفاده می باشد. با داشتن این مجموعه ابزار مجموعه کاملی از ابزارهای دستی پرکاربرد در دل یک کیف BMC مقاوم را خواهید داشت که همه نیازهای شما را در کارهای فنی و تعمیرات چه در خانه و چه کارگاه برطرف می کند. لیست ابزار موجود در جعبه شامل 8 عدد آچار آلن، آچار فرانسه، اره افقی‌بر، انبر دم باریک، انبر سیم‌چین، انبر قفلی، انبردست، پیچ گوشتی 2سو، پیچ گوشتی 4سو، تیغ کاتر، چراغ قوه، چسب، دسته مغناتیسی، چکش، 3 پیچ مختلف و رولپلاک، 10 عدد سری پیچ‌گوشتی، فازمتر، کاتر، کیف ابزار، متر می باشد.', NULL, 221, 'new', NULL, 5000000.00, NULL, 10000.00, NULL, NULL, 0.00, 5000000.00, NULL, NULL, NULL, NULL, '2026-05-02 22:47:00', '2026-06-01 22:47:00', 1, 1, 1, 0, 0, NULL, 'active', '2026-05-02 22:46:19', NULL, NULL, NULL, NULL, '2026-05-02 22:46:19', '2026-05-02 22:47:41'),
(90, 48, 'لپ تاپ 15.6 اینچی اچ‌ پی مدل fa2082wm', 'lp-tap-156-aynchy-ach-py-mdl-victus-15-gaming-fa2082wm', 'این لپ تاپ از نظر سخت افزاری عملکرد بسیار خوبی دارد و برای فعالیت‌های گرافیکی و بازی‌های متوسط مناسب است. کاربران از طراحی شیک و کیفیت صفحه نمایش راضی هستند و قابلیت ارتقا و استفاده بلندمدت را ارائه می‌دهد. همچنین، نصب ویندوز اورجینال و بسته‌بندی مناسب از دیگر نکات مثبت آن است.\r\nاما برخی مشکلات مربوط به کیفیت ساخت بدنه مانند خش و اثر انگشت وجود دارد و فن آن در حین استفاده صدا می‌دهد. همچنین، داغ کردن در طول بازی‌های طولانی و مشکلات درایورها از دیگر معایب این محصول است. سرعت شارژ و عمر باتری نیز در سطح متوسط قرار دارد و نیازمند بهبود است.\r\nدر کل، این لپ تاپ گزینه‌ای اقتصادی و کارآمد برای استفاده‌های روزمره، گیمینگ در رزولوشن فول اچ دی و کارهای نیمه‌سنگین است و با توجه به قیمت، ارزش خرید بالایی دارد.', NULL, 188, 'like_new', '[\"\\u0644\\u067e \\u062a\\u0627\\u0628 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\"]', 140000000.00, NULL, 10000.00, NULL, NULL, 0.00, 140000000.00, 170000000.00, NULL, NULL, NULL, '2026-05-02 22:58:00', '2026-06-01 22:58:00', 0, 1, 21, 0, 0, NULL, 'active', '2026-05-02 22:56:01', NULL, NULL, NULL, NULL, '2026-05-02 22:56:01', '2026-05-12 10:06:45'),
(91, 48, 'سکه 0.1 گرمی طلا 18 عیار پارسیان', 'skh-01-grmy-tla-18-aayar-parsyan', 'سکه گرمی طلا پارسیان تهران انتخابی ارزشمند برای کسانی است که به دنبال هدیه ای لوکس، سرمایه گذاری مطمئن و کالایی با اصالت هستند. این سکه ها از طلای خالص 18عیار تولید شده و با دقت بالا و ظرافت مثال زدنی توسط برند معتبر پارسیان تهران ضرب می شوند. هرسکه دارای وزن مشخص و استاندارد گرمی بوده و در بسته بندی اختصاصی با هولوگرام و کارت اصالت برند پارسیان تهران ارائه می شود تا خریدار از اصالت و کیفیت کالا اطمینال کامل داشته باشد.', NULL, 212, 'new', NULL, 2300000.00, NULL, 10000.00, NULL, NULL, 0.00, 2310000.00, NULL, NULL, 49, NULL, '2026-05-02 23:08:00', '2026-06-01 23:08:00', 0, 1, 15, 0, 0, '2026-05-04 12:08:47', 'completed', '2026-05-02 23:06:39', NULL, NULL, NULL, NULL, '2026-05-02 23:06:39', '2026-05-04 10:15:38'),
(92, 48, 'ادکلن مردانه نیفتی مدل ساواج دیور 100 میلی‌لیتر', 'adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 'ادو پرفیوم مردانه نیفتی مدل ساواج دیور با حجم 100 میلی لیتر، عطری با بوی تند و خنک است که ترکیبی از فلفل سیچوان، نارنج و کهربا را ارائه میدهد. این عطر، که از مواد اولیه گیاهی، حیوانی و شیمیایی تهیه شده، برای استفاده روزانه و هدیه دادن مناسب است. نت‌های آغازین آن شامل نارنج و مرکبات، با نت‌های میانی اسطوخودوس، جوز هندی، گل شمعدانی و پاتچولی، و نتهای پایانی عنبر و وانیل است. این عطر برای تمام فصول مناسب است و نسبت به نسخه 60 میلی لیتری آن مقرون به صرفه‌تر است. ادو پرفیوم مردانه نیفتی مدل ساواج دیور با حجم 100 میلی لیتر، با رایحه‌ای اغوا کننده، انتخابی ایده‌آل برای افرادی است که به دنبال عطری خاص و منحصر به فرد هستند.', NULL, 206, 'new', '[]', 1100000.00, NULL, 10000.00, NULL, NULL, 0.00, 1170000.00, 1300000.00, NULL, 49, NULL, '2026-05-03 10:00:33', '2026-06-20 12:00:00', 0, 1, 17, 0, 0, NULL, 'active', '2026-05-02 23:20:03', NULL, NULL, NULL, NULL, '2026-05-02 23:20:03', '2026-05-12 10:07:30'),
(93, 48, 'گوشی موبایل شیائومی مدل Redmi Note 15 4G', 'goshy-mobayl-shyayomy-mdl-redmi-note-15-4g', 'گوشی Redmi Note 15 4G ادامه سری پرطرفدار نوت شیائومی است و پیش‌بینی می‌شود به یکی از پرفروش‌ترین‌ میان‌رده‌های سال 2026 تبدیل شود. این گوشی با تمرکز بر نمایشگر باکیفیت، باتری بسیار پرظرفیت و طراحی باریک وارد بازار شده است. با بدنه‌ای به ضخامت ۷.۹ میلی‌متر و وزن حدود ۱۸۴ گرم یک گوشی خوش‌دست است و در کنار گواهی IP64 در برابر گردوغبار و پاشش آب مقاوم است و ترکیبی از ظرافت و دوام را ارائه می‌دهد. نمایشگر ۶.۷۷ اینچی AMOLED با نرخ نوسازی ۱۲۰ هرتز، روشنایی فوق‌العاده ۳۲۰۰ نیت و فناوری PWM با فرکانس بالا، یک تجربه لذت بخش در هنگام تماشای تصاویر هدیه می‌دهد. در بخش سخت‌افزار، تراشه جدید Helio G100 Ultra عملکردی مناسب برای استفاده روزمره و مالتی تسکینگ ارائه می‌دهد و امکان افزایش حافظه از طریق کارت microSD هم فراهم است. دوربین اصلی ۱۰۸ مگاپیکسلی با دیافراگم باز f/1.7 برای ثبت تصاویر پرجزئیات طراحی شده و در کنار آن یک لنز کمکی قرار دارد که امکان عکاسی ندارد. دوربین سلفی ۲۰ مگاپیکسلی هم کیفیت خوبی دارد و نیاز کاربران شبکه‌های اجتماعی را برآورده می‌کند. بلندگوهای استریو با پشتیبانی از Dolby Atmos، حسگر اثرانگشت زیر نمایشگر، باتری حجیم ۶۰۰۰ میلی‌آمپرساعتی با شارژ ۳۳ واتی و قابلیت شارژ معکوس از دیگر ویژگی‌های مهم این مدل محسوب می‌شوند که آن را به گزینه‌ای جذاب در میان گوشی‌های میان‌رده تبدیل می‌کند.', NULL, 181, 'used', '\"[\\\"\\u0634\\u06cc\\u0627\\u0626\\u0648\\u0645\\u06cc\\\"]\"', 35000000.00, NULL, 10000.00, NULL, NULL, 0.00, 35000000.00, 44000000.00, NULL, NULL, NULL, '2026-05-03 10:19:00', '2026-06-02 10:19:00', 0, 1, 14, 0, 0, NULL, 'active', '2026-05-03 10:18:12', NULL, NULL, NULL, NULL, '2026-05-03 10:18:12', '2026-05-04 10:08:59'),
(94, 48, 'گوشی موبایل سامسونگ مدل Galaxy A16 4G', 'goshy-mobayl-samsong-mdl-galaxy-a16-4g', 'A16 4G یک گوشی میان‌رده-اقتصادی جذاب از سامسونگ است که با طراحی مدرن، نمایشگر باکیفیت و نرم‌افزار به‌روز عرضه شده است. این گوشی با وزن 200 گرم، ظاهر شیکی دارد و گواهی IP54 آن را در برابر گرد و غبار و پاشش آب مقاوم کرده است. حسگر اثر انگشت روی لبه گوشی هم امنیت گوشی را افزایش داده است. نمایشگر 6.7 اینچی Super AMOLED با نرخ نوسازی 90 هرتز، تصاویر را با وضوح و رنگ‌های زنده نمایش می‌دهد. پردازنده هشت هسته‌ای عملکرد مناسبی برای کارهای روزمره و بازی‌های سبک فراهم می‌کند. همچنین در این گوشی امکان ارتقاء حافظه با کارت حافظه جانبی microSD وجود دارد. دوربین سه‌گانه شامل دوربین اصلی 50مگاپیکسلی، دوربین فوق عریض 5 مگاپیکسلی و دوربین ماکرو 2 مگاپیکسلی است. این دوربین‌ها عکس‌های نسبتا خوبی در شرایط نوری مناسب ثبت می‌کنند. دوربین سلفی13 مگاپیکسلی هم برای ثبت عکس‌های روزمره و تماس‌های ویدئویی مناسب است. این گوشی با سیستم‌عامل Android 14 و رابط کاربری One UI 6.1 عرضه شده و سامسونگ قول پشتیبانی نرم‌افزاری 6 ساله را داده است. باتری 5000 میلی‌آمپرساعتی و شارژ سریع 25 واتی نیز یک روز کامل استفاده را تضمین می‌کند. به طور کلی A16 4G با ویژگی‌های مدرن و قیمت مناسب، یک انتخاب قدرتمند در میان گوشی‌های اقتصادی-میان‌رده سامسونگ است.', NULL, 180, 'like_new', NULL, 25000000.00, NULL, 10000.00, NULL, NULL, 0.00, 25000000.00, 30000000.00, NULL, NULL, NULL, '2026-05-03 11:10:00', '2026-06-02 11:10:00', 0, 1, 2, 0, 0, NULL, 'active', '2026-05-03 10:58:49', NULL, NULL, NULL, NULL, '2026-05-03 10:58:49', '2026-05-03 12:31:07'),
(95, 48, 'خردکن 3 لیتری گوسونیک مدل GSC-503', 'khrdkn-3-lytry-gosonyk-mdl-gsc-503', 'مشتریانی که از این خردکن رضایت دارند، از قدرت بالا، تیغه برنده، سرعت مناسب و صدای کم آن ذکر کرده‌اند. طراحی کاسه شیشه‌ای، کارایی آسان و نظافت سریع از دیگر مزایای مورد اشاره است. عملکرد سریع و توانایی خرد کردن مواد مختلف باعث شده است این محصول محبوب باشد.\r\nبا وجود مزایای قابل توجه، چند نقص نیز گزارش شده است، از جمله لاستیک زیر کاسه که نچسبیده و ممکن است نیاز به تعویض داشته باشد. برخی کاربران از حجم کاسه که کوچک‌تر از انتظار است و نیاز به احتیاط بیشتر هنگام کار با مواد غلیظ دارند، ناراضی هستند. همچنین، نبود گارانتی معتبر و درخواست برای تضمین کیفیت از نکات منفی است.\r\nدر مجموع، این خردکن گزینه‌ای مناسب برای استفاده روزمره است که قدرت و کارایی خوبی دارد، اما بهتر است هنگام خرید به مشکلات احتمالی مانند لاستیک زیر کاسه و نبود گارانتی توجه شود و انتظار حجم مناسب را داشت.', NULL, 197, 'like_new', NULL, 3500000.00, NULL, 10000.00, NULL, NULL, 0.00, 3510000.00, 4000000.00, NULL, 49, NULL, '2026-05-03 11:04:06', '2026-06-02 11:15:00', 0, 1, 6, 0, 0, NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2026-05-03 11:03:49', '2026-05-03 12:19:05'),
(96, 48, 'شماره 09352000000', 'shmarh-09352000000', 'شماره فوق العاده رند هست چند ماه بیشتر کار نکرده', NULL, 215, 'like_new', '\"[\\\"\\u0633\\u06cc\\u0645 \\u06a9\\u0627\\u0631\\u062a \\u0627\\u06cc\\u0631\\u0627\\u0646\\u0633\\u0644 \\u0631\\u0646\\u062f\\\"]\"', 3000000000.00, NULL, 10000.00, NULL, NULL, 0.00, 3000000000.00, NULL, NULL, NULL, NULL, '2026-05-03 11:31:37', '2026-06-02 11:38:00', 0, 1, 5, 0, 0, NULL, 'active', '2026-05-03 11:31:30', 44, NULL, NULL, NULL, '2026-05-03 11:31:12', '2026-05-03 16:57:35'),
(97, 48, 'گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای', 'grdnbnd-tla-18-aayar-znanh-ba-zngyr-hlkhay-flamyngo-maya-mahk-mdl-mm1105', 'این گردنبند طلای ۱۸ عیار ظریف و شیک است که طراحی آن تمیز و جذاب است، و مناسب برای کسانی است که علاقه‌مند به جواهرات نازک و با ظرافت هستند. بسیاری از کاربران از کیفیت ساخت و ظاهر آن رضایت کامل دارند و آن را برای استفاده روزمره یا هدیه مناسب می‌دانند. علاوه بر این، زنجیر نازک و مقاوم است و توانایی نگهداری پلاک قلب را دارد.\r\nاز سوی دیگر، مشکلاتی مانند نازک بودن زنجیر و گره خوردن آن در جعبه، کاربران را ناراحت کرده است، و برخی گفتند که طول زنجیر کوتاه است و فاکتور دریافت نکرده‌اند. کیفیت پایین برخی زنجیرها و تفاوت در تراکم و ضخامت نسبت به تصاویری که در سایت نشان داده شده، از نقاط ضعف محسوب می‌شود.\r\nدر کل، این محصول ظریف و زیبا است و برای افراد علاقمند به طلا و جواهرات نازک توصیه می‌شود، هرچند نیازمند مراقبت و دقت در استفاده است و ممکن است طول عمر زنجیر کوتاه باشد.', NULL, 232, 'new', '[]', 26000000.00, NULL, 10000.00, NULL, NULL, 0.00, 26000000.00, NULL, NULL, NULL, NULL, '2026-05-03 13:05:00', '2026-06-02 13:05:00', 1, 1, 4, 0, 0, NULL, 'active', '2026-05-03 12:59:41', NULL, NULL, NULL, NULL, '2026-05-03 12:59:41', '2026-05-11 13:30:35'),
(98, 48, 'گوشی موبایل شیائومی مدل Redmi Note 14 4G', 'goshy-mobayl-shyayomy-mdl-redmi-note-14-4g', 'شیائومی Redmi Note 14 4G یکی از جدیدترین گوشی‌های سری نوت شیائومی است که همواره از پرفروش‌ترین سری‌های شیائومی بوده‌اند. این موبایل که در ژانویه 2025 معرفی شد، با ابعاد 163.3x76.6x8.2 میلی‌متر و وزن 196.5 گرم طراحی‌ای زیبا و ارگونومیکی دارد. از طرفی با مقاومت در برابر پاشش آب و گرد و غبار و داشتن استاندارد IP54 در شرایط مختلف دوام و پایداری بیشتری ارائه می‌دهد. صفحه ‌نمایش 6.67 اینچی AMOLED با نرخ بروزرسانی 120 هرتز و روشنایی 1800 نیت، نمایش تصاویری زنده و شفاف را تضمین می‌کند. فناوری Always-on Display تجربه‌ای منحصربه‌فرد در مشاهده محتوا فراهم می‌کند. محافظ Corning Gorilla Glass 5 نیز صفحه نمایش را در برابر خط و خش محافظت می‌کند. پردازنده بهینه Mediatek Helio G99 Ultra با معماری 6 نانومتری، در کنار پردازنده گرافیکی Mali-G57 MC2، عملکردی روان و بی‌نقص در اجرای اپلیکیشن‌ها و بازی‌های نیمه سنگین ارائه می‌دهد. باتری 5500 میلی‌آمپرساعتی با قابلیت شارژ سریع 33 وات نیز استفاده طولانی ‌مدت و شارژ سریع را تضمین می‌کند. دوربین اصلی 108 مگاپیکسلی با لنز عریض و فناوری فوکوس PDAF، تصاویری شفاف و حرفه‌ای ثبت می‌کند. دوربین ماکرو 2 مگاپیکسلی تجربه‌ای جذاب برای عکاسی از جزئیات فراهم می‌کند. دوربین سلفی 20 مگاپیکسلی برای عکس‌های شخصی و تماس‌های تصویری بسیار مناسب است. در پایان، ردمی نوت 14 4G با سیستم‌عامل Android 14، بلوتوث 5.3، و حسگر اثرانگشت زیر صفحه نمایش، Redmi Note 14 4G مجموعه‌ای از طراحی زیبا، عملکرد قدرتمند و امکانات متنوع را ارائه می‌دهد که نیازهای کاربران را به‌خوبی برآورده خواهد کرد.', NULL, 181, 'new', '\"[\\\"\\u06af\\u0648\\u0634\\u06cc \\u0627\\u0631\\u0632\\u0648\\u0646\\\"]\"', 38000000.00, NULL, 10000.00, NULL, NULL, 0.00, 38000000.00, 42000000.00, NULL, NULL, NULL, '2026-05-03 13:10:00', '2026-06-02 13:10:00', 1, 1, 3, 0, 0, NULL, 'active', '2026-05-03 13:08:55', NULL, NULL, NULL, NULL, '2026-05-03 13:08:55', '2026-05-10 10:31:14'),
(99, 48, 'دریل چکشی رونیکس مدل RH-2214K', 'dryl-chkshy-ronyks-mdl-rh-2214k', 'دریل چکشی برقی، ابزاری کاربردی و حرفه‌ای برای کاربری‌های خانگی و صنعتی است. این دستگاه با قابلیت سوراخ‌کاری در چوب، فلز و بتن، انتخابی مناسب برای کاربران حرفه‌ای و افراد علاقمند به کارهای فنی به شمار می‌رود. این دریل مجهز به موتور قدرتمند ۷۵۰ وات با سرعت گردش متغیر تا ۳۰۰۰ دور در دقیقه است. قابلیت چکشی آن امکان سوراخ‌کاری در بتن را به سادگی فراهم می‌آورد. همچنین، سه‌نظام فلزی ۱۳ میلی‌متری با قفل سریع، تعویض مته‌ها را بسیار آسان می‌کند. طراحی ارگونومیک با دسته نرم و ضدلغزش، استفاده طولانی‌مدت را بدون خستگی فراهم می‌سازد. وزن مناسب و وجود کابل ۲ متری، حرکتی آزاد در محیط کار را امکان‌پذیر می‌کند. این دریل همچنین دارای قفل سوئیچ برای کار مداوم و سیستم ضد لرزش است که موجب افزایش دقت و کنترل در حین عملیات می‌شود. کیف حمل مقاومی که همراه این محصول ارائه می‌شود، آسایش را در جابجایی تضمین می‌کند. با این دریل چکشی برقی، شما به ابزاری مطمئن برای سوراخ‌کاری دقیق و مؤثر با عملکرد قدرتمند در محیط‌های گوناگون دست خواهید یافت.\r\nبستن', NULL, 221, 'like_new', '\"[\\\"\\u062f\\u0631\\u06cc\\u0644\\\"]\"', 4000000.00, NULL, 10000.00, NULL, NULL, 0.00, 4000000.00, 4600000.00, NULL, NULL, NULL, '2026-05-03 13:15:00', '2026-06-02 13:15:00', 0, 1, 4, 0, 0, NULL, 'active', '2026-05-03 13:12:46', NULL, NULL, NULL, NULL, '2026-05-03 13:12:46', '2026-05-10 10:30:18'),
(100, 48, 'کنسول بازی سونی مدل PlayStation 5 Slim ظرفیت یک ترابایت', 'knsol-bazy-sony-mdl-playstation-5-pro-thrfyt-2-trabayt-rygn-aropa', 'پلی‌استیشن 5 پرو (PlayStation 5 Pro) نسخه‌ای قدرتمندتر از کنسول نسل نهمی سونی است که برای گیمرهای حرفه‌ای و علاقه‌مندان به بالاترین سطح کیفیت گرافیکی طراحی شده است. این مدل با ارتقاء سخت‌افزاری قابل توجه، تجربه‌ای پیشرفته‌تر از نسخه استاندارد ارائه می‌دهد. پردازنده گرافیکی قوی‌تر با معماری RDNA 3 و توان پردازشی بالاتر، امکان اجرای بازی‌ها با وضوح 4K پایدارتر، فریم‌ریت بالاتر و حتی پشتیبانی از خروجی 8K را فراهم می‌کند. PS5 Pro همچنین از فناوری پیشرفته رندرینگ مانند Ray Tracing بهره می‌برد که موجب نورپردازی و بازتاب‌های واقع‌گرایانه‌تر در بازی‌ها می‌شود. حافظه داخلی 2 ترابایتی SSD با سرعت بالا، زمان بارگذاری را به حداقل می‌رساند و فضای کافی برای نصب بازی‌های حجیم فراهم می‌آورد. طراحی این مدل کمی بزرگ‌تر و خشن‌تر از نسخه اسلیم است و با تهویه بهبود یافته، سیستم خنک‌کننده قدرتمندتری دارد. پلی‌استیشن 5 پرو گزینه‌ای ایده‌آل برای کاربرانی است که به گرافیک بالا، روانی بازی و آماده‌بودن برای آینده بازی‌ها اهمیت می‌دهند. این کنسول نمایانگر اوج تکنولوژی بازی در نسل نهم است.', NULL, 201, 'used', '[]', 150000000.00, NULL, 10000.00, NULL, NULL, 0.00, 150000000.00, NULL, NULL, NULL, NULL, '2026-05-03 13:20:00', '2026-06-02 13:20:00', 1, 1, 11, 0, 0, NULL, 'active', '2026-05-03 13:16:09', NULL, NULL, NULL, NULL, '2026-05-03 13:16:09', '2026-05-11 14:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `listing_attribute_values`
--

CREATE TABLE `listing_attribute_values` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `category_attribute_id` bigint UNSIGNED NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listing_attribute_values`
--

INSERT INTO `listing_attribute_values` (`id`, `listing_id`, `category_attribute_id`, `value`, `created_at`, `updated_at`) VALUES
(53, 88, 3, 'مشکی', '2026-05-02 23:11:17', '2026-05-02 23:11:17'),
(54, 88, 2, '8G', '2026-05-02 23:11:17', '2026-05-02 23:11:17'),
(55, 88, 4, '55', '2026-05-02 23:11:17', '2026-05-02 23:11:17'),
(56, 93, 3, 'نقره ای', '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
(57, 93, 2, '8G', '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
(58, 93, 4, '256', '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
(59, 94, 3, 'سفید', '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
(60, 94, 2, '4G', '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
(61, 94, 4, '128', '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
(62, 97, 6, '18عیار', '2026-05-03 12:59:41', '2026-05-03 12:59:41'),
(63, 98, 3, 'سبز', '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
(64, 98, 2, '8G', '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
(65, 98, 4, '256', '2026-05-03 13:08:55', '2026-05-03 13:08:55');

-- --------------------------------------------------------

--
-- Table structure for table `listing_comments`
--

CREATE TABLE `listing_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('comment','question') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'comment',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listing_comments`
--

INSERT INTO `listing_comments` (`id`, `listing_id`, `user_id`, `parent_id`, `type`, `content`, `rating`, `status`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(52, 93, 49, NULL, 'question', 'سلام گوشی خوردگی که نداره؟؟', NULL, 'approved', '2026-05-03 12:29:38', 44, '2026-05-03 12:29:21', '2026-05-03 12:29:38'),
(53, 93, 48, 52, 'question', 'نه کاملا سالم هست خیالتون راحت', NULL, 'approved', '2026-05-03 12:31:37', NULL, '2026-05-03 12:31:37', '2026-05-03 12:31:37'),
(54, 87, 50, NULL, 'question', 'سلام لگ که نمیزنه تو بازی؟', NULL, 'pending', NULL, NULL, '2026-05-04 11:08:31', '2026-05-04 11:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `listing_images`
--

CREATE TABLE `listing_images` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `file_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listing_images`
--

INSERT INTO `listing_images` (`id`, `listing_id`, `file_path`, `file_name`, `display_order`, `created_at`) VALUES
(63, 87, 'listings/vPdLJYDyj82B6CkRaMhY7CFPt7WKLpMOXRTtS2pO.jpg', '6ab96db2ff4b33a5e8a875dbf71de1aec9111d35_1689767979.jpg', 1, '2026-05-02 09:59:43'),
(64, 87, 'listings/kF69gLB7eXq2MoCuXMPEB9uKsR5Y42bLelPdn5zx.webp', '36be8d919935429c63a968088906754632a304e6_1754203253.webp', 0, '2026-05-02 09:59:53'),
(65, 87, 'listings/1XI8gv92yBrIv7rXWrD6L5retSeYgh6EQnRdTs29.webp', '6f7de76fbe44e86f159890bd631387f2dc8e38fd_1754248141.webp', 1, '2026-05-02 09:59:58'),
(69, 89, 'listings/89/69f64d835909e_1777749379.jpg', '69f64d835909e_1777749379.jpg', 0, '2026-05-02 22:46:19'),
(70, 89, 'listings/89/69f64d835c9f0_1777749379.jpg', '69f64d835c9f0_1777749379.jpg', 1, '2026-05-02 22:46:19'),
(71, 90, 'listings/90/69f64fc963aff_1777749961.jpg', '69f64fc963aff_1777749961.jpg', 0, '2026-05-02 22:56:01'),
(72, 90, 'listings/90/69f64fc967e79_1777749961.jpg', '69f64fc967e79_1777749961.jpg', 1, '2026-05-02 22:56:01'),
(73, 91, 'listings/91/69f6524767f7a_1777750599.jpg', '69f6524767f7a_1777750599.jpg', 0, '2026-05-02 23:06:39'),
(74, 88, 'listings/88/69f6530e31ffd_1777750798.jpg', '69f6530e31ffd_1777750798.jpg', 1, '2026-05-02 23:09:58'),
(75, 88, 'listings/88/69f6531a46dd8_1777750810.jpg', '69f6531a46dd8_1777750810.jpg', 0, '2026-05-02 23:10:10'),
(76, 92, 'listings/92/69f6556b7d7cb_1777751403.jpg', '69f6556b7d7cb_1777751403.jpg', 0, '2026-05-02 23:20:03'),
(77, 93, 'listings/93/69f6efac0967d_1777790892.jpg', '69f6efac0967d_1777790892.jpg', 0, '2026-05-03 10:18:12'),
(78, 93, 'listings/93/69f6efac0e99b_1777790892.jpg', '69f6efac0e99b_1777790892.jpg', 1, '2026-05-03 10:18:12'),
(79, 94, 'listings/94/69f6f9316a2b1_1777793329.jpg', '69f6f9316a2b1_1777793329.jpg', 0, '2026-05-03 10:58:49'),
(80, 94, 'listings/94/69f6f9316faa5_1777793329.jpg', '69f6f9316faa5_1777793329.jpg', 1, '2026-05-03 10:58:49'),
(81, 94, 'listings/94/69f6f9317008f_1777793329.jpg', '69f6f9317008f_1777793329.jpg', 2, '2026-05-03 10:58:49'),
(82, 95, 'listings/95/69f6fa5d6c5ec_1777793629.jpg', '69f6fa5d6c5ec_1777793629.jpg', 0, '2026-05-03 11:03:49'),
(83, 95, 'listings/95/69f6fa5d6fd04_1777793629.jpg', '69f6fa5d6fd04_1777793629.jpg', 1, '2026-05-03 11:03:49'),
(84, 95, 'listings/95/69f6fa5d70393_1777793629.jpg', '69f6fa5d70393_1777793629.jpg', 2, '2026-05-03 11:03:49'),
(85, 96, 'listings/96/69f700c8b98bc_1777795272.png', '69f700c8b98bc_1777795272.png', 0, '2026-05-03 11:31:12'),
(86, 97, 'listings/97/69f7158575d39_1777800581.jpeg', '69f7158575d39_1777800581.jpeg', 0, '2026-05-03 12:59:41'),
(87, 97, 'listings/97/69f715857955e_1777800581.jpg', '69f715857955e_1777800581.jpg', 1, '2026-05-03 12:59:41'),
(88, 98, 'listings/98/69f717af8955a_1777801135.jpg', '69f717af8955a_1777801135.jpg', 0, '2026-05-03 13:08:55'),
(89, 98, 'listings/98/69f717af8e5d9_1777801135.jpg', '69f717af8e5d9_1777801135.jpg', 1, '2026-05-03 13:08:55'),
(90, 99, 'listings/99/69f718960debc_1777801366.jpg', '69f718960debc_1777801366.jpg', 0, '2026-05-03 13:12:46'),
(91, 100, 'listings/100/69f7196178317_1777801569.jpg', '69f7196178317_1777801569.jpg', 0, '2026-05-03 13:16:09'),
(92, 100, 'listings/100/69f719617c8cc_1777801569.jpg', '69f719617c8cc_1777801569.jpg', 1, '2026-05-03 13:16:09');

-- --------------------------------------------------------

--
-- Table structure for table `listing_pending_changes`
--

CREATE TABLE `listing_pending_changes` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT '╪¬╪║█î█î╪▒╪º╪¬ ┘╛█î╪┤┘å┘ç╪º╪»█î ╪¿┘ç ╪╡┘ê╪▒╪¬ JSON',
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `listing_pending_changes`
--

INSERT INTO `listing_pending_changes` (`id`, `listing_id`, `changes`, `status`, `rejection_reason`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(10, 87, '{\"title\":\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\",\"description\":\"\\u0645\\u0648\\u0633 \\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0639\\u0627\\u0644\\u06cc \\u0648 \\u062a\\u0645\\u06cc\\u0632\\u06cc \\u0647\\u0633\\u062a\\r\\n\\u062f\\u0631 \\u062d\\u062f \\u0646\\u0648\\r\\n\\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0634\\u06a9\\u06cc\\u0644 \\u0648 \\u0632\\u06cc\\u0628\\u0627\",\"category_id\":\"192\",\"condition\":\"like_new\",\"starting_price\":\"300000\",\"buy_now_price\":\"1000000\",\"starts_at\":\"2026-05-02T07:30:00.000000Z\",\"ends_at\":\"2026-05-03T07:30:00.000000Z\",\"auto_extend\":true,\"deleted_images\":null,\"main_image_id\":\"63\",\"tags\":[\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\"],\"shipping_methods\":[\"8\"],\"shipping_costs\":{\"8\":\"0.00\"}}', 'approved', NULL, '2026-05-02 10:49:55', 44, '2026-05-02 10:49:24', '2026-05-02 10:49:55'),
(11, 87, '{\"title\":\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\",\"description\":\"\\u0645\\u0648\\u0633 \\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0639\\u0627\\u0644\\u06cc \\u0648 \\u062a\\u0645\\u06cc\\u0632\\u06cc \\u0647\\u0633\\u062a\\r\\n\\u062f\\u0631 \\u062d\\u062f \\u0646\\u0648\\r\\n\\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0634\\u06a9\\u06cc\\u0644 \\u0648 \\u0632\\u06cc\\u0628\\u0627\",\"category_id\":\"192\",\"condition\":\"like_new\",\"starting_price\":\"400000\",\"buy_now_price\":\"1000000\",\"starts_at\":\"2026-05-02T04:00:00.000000Z\",\"ends_at\":\"2026-05-21T04:00:00.000000Z\",\"auto_extend\":true,\"deleted_images\":null,\"main_image_id\":\"63\",\"tags\":[\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\"],\"shipping_methods\":[\"8\"],\"shipping_costs\":{\"8\":\"0.00\"}}', 'approved', NULL, '2026-05-02 11:51:06', 44, '2026-05-02 11:50:48', '2026-05-02 11:51:06'),
(12, 87, '{\"title\":\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\",\"description\":\"\\u0645\\u0648\\u0633 \\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0639\\u0627\\u0644\\u06cc \\u0648 \\u062a\\u0645\\u06cc\\u0632\\u06cc \\u0647\\u0633\\u062a\\r\\n\\u062f\\u0631 \\u062d\\u062f \\u0646\\u0648\\r\\n\\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0634\\u06a9\\u06cc\\u0644 \\u0648 \\u0632\\u06cc\\u0628\\u0627\",\"category_id\":\"192\",\"condition\":\"like_new\",\"starting_price\":\"400000\",\"buy_now_price\":\"1000000\",\"starts_at\":\"2026-05-02T00:30:00.000000Z\",\"ends_at\":\"2026-05-21T00:30:00.000000Z\",\"auto_extend\":true,\"deleted_images\":null,\"main_image_id\":\"64\",\"tags\":[\"\\u0645\\u0648\\u0633 \\u06af\\u06cc\\u0645\\u06cc\\u0646\\u06af\"],\"shipping_methods\":[\"8\"],\"shipping_costs\":{\"8\":\"0.00\"}}', 'approved', NULL, '2026-05-02 12:33:37', 44, '2026-05-02 12:33:14', '2026-05-02 12:33:37');

-- --------------------------------------------------------

--
-- Table structure for table `listing_shipping`
--

CREATE TABLE `listing_shipping` (
  `id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `shipping_method_id` bigint UNSIGNED NOT NULL,
  `custom_cost_adjustment` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listing_shipping`
--

INSERT INTO `listing_shipping` (`id`, `listing_id`, `shipping_method_id`, `custom_cost_adjustment`, `created_at`, `updated_at`) VALUES
(205, 87, 8, 0.00, '2026-05-02 09:59:43', '2026-05-02 09:59:43'),
(214, 89, 8, 50000.00, '2026-05-02 22:46:19', '2026-05-02 22:46:19'),
(215, 89, 9, 40000.00, '2026-05-02 22:46:19', '2026-05-02 22:46:19'),
(219, 90, 9, 40000.00, '2026-05-02 22:59:40', '2026-05-11 13:30:47'),
(220, 91, 8, 50000.00, '2026-05-02 23:06:39', '2026-05-02 23:06:39'),
(223, 88, 8, 0.00, '2026-05-02 23:11:17', '2026-05-02 23:11:17'),
(224, 92, 8, 50000.00, '2026-05-02 23:20:03', '2026-05-11 13:31:04'),
(225, 93, 8, 50000.00, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
(226, 93, 9, 40000.00, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
(227, 94, 8, 50000.00, '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
(228, 95, 9, 40000.00, '2026-05-03 11:03:49', '2026-05-03 11:03:49'),
(229, 96, 6, 0.00, '2026-05-03 11:31:12', '2026-05-03 11:31:12'),
(230, 97, 8, 50000.00, '2026-05-03 12:59:41', '2026-05-11 13:30:35'),
(231, 98, 7, 50000.00, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
(232, 98, 8, 50000.00, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
(233, 99, 7, 50000.00, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
(234, 99, 9, 40000.00, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
(235, 100, 7, 50000.00, '2026-05-03 13:16:09', '2026-05-11 14:09:03');

-- --------------------------------------------------------

--
-- Table structure for table `melipayamak_settings`
--

CREATE TABLE `melipayamak_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `api_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `melipayamak_settings`
--

INSERT INTO `melipayamak_settings` (`id`, `username`, `password`, `api_key`, `from_number`, `body_id`, `is_active`, `created_at`, `updated_at`) VALUES
(2, '09356963201', '', 'c97c616c-c227-4e3e-86a6-b7ea6268c0ca', '', '387751', 1, '2026-04-27 09:07:07', '2026-04-27 09:07:07'),
(3, '09356963201', '', 'c97c616c-c227-4e3e-86a6-b7ea6268c0ca', '', '387751', 1, '2026-04-27 09:07:32', '2026-04-27 09:07:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(77, '2014_10_12_000000_create_users_table', 1),
(78, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(79, '2019_08_19_000000_create_failed_jobs_table', 1),
(80, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(81, '2024_01_15_000001_create_wallets_table', 1),
(82, '2024_01_15_000002_create_stores_table', 1),
(83, '2024_01_15_000003_create_listings_table', 1),
(84, '2024_01_15_000004_create_auction_participations_table', 1),
(85, '2024_01_15_000005_create_bids_table', 1),
(86, '2024_01_15_000006_create_wallet_transactions_table', 1),
(87, '2024_01_15_000007_create_listing_images_table', 1),
(88, '2024_01_15_000008_create_shipping_methods_table', 1),
(89, '2024_01_15_000009_create_listing_shipping_table', 1),
(90, '2024_01_15_000010_create_carts_table', 1),
(91, '2024_01_15_000011_create_cart_items_table', 1),
(92, '2024_01_15_000012_create_orders_table', 1),
(93, '2024_01_15_000013_create_order_items_table', 1),
(94, '2024_01_15_000014_create_notifications_table', 1),
(95, '2026_02_18_134400_create_admin_action_logs_table', 1),
(96, '2026_02_19_100000_add_listing_fields_to_admin_action_logs_table', 1),
(97, '2026_02_19_110000_add_management_fields_to_listings_table', 1),
(98, '2026_02_19_115155_add_suspended_cancelled_to_listings_status', 1),
(99, '2026_02_19_120341_add_auction_settings_to_listings', 1),
(100, '2026_02_20_000001_create_site_settings_table', 1),
(101, '2026_02_20_000002_create_categories_table', 1),
(102, '2026_02_20_000003_add_category_id_to_listings', 1),
(103, '2026_02_20_100000_create_category_attributes_table', 1),
(104, '2026_02_20_170000_create_listing_comments_table', 1),
(105, '2026_02_20_223458_add_rating_to_listing_comments_table', 1),
(106, '2026_02_20_230241_create_seller_reviews_table', 1),
(107, '2026_02_21_100000_add_seller_fields_to_users_table', 1),
(108, '2026_02_21_110000_update_existing_sellers', 1),
(109, '2026_02_21_120000_add_slug_to_listings_table', 1),
(110, '2026_02_22_100000_create_category_commissions_table', 1),
(111, '2026_02_22_120000_add_rejection_reason_to_listings', 1),
(112, '2026_02_22_130000_add_visibility_to_listings', 1),
(113, '2026_02_23_000000_add_phone_to_users_table', 1),
(114, '2026_02_23_000000_fix_notifications_table_for_custom_usage', 1),
(115, '2026_02_23_200000_add_store_name_approval_fields', 1),
(116, '2026_02_24_000000_create_payment_gateways_table', 1),
(117, '2026_02_24_000001_add_payment_fields_to_wallet_transactions', 1),
(118, '2026_02_24_100000_add_sandbox_to_payment_gateways', 1),
(119, '2026_02_24_100000_fix_wallet_transactions_table', 1),
(120, '2026_02_24_120000_ensure_current_highest_bid_column', 1),
(121, '2026_02_25_000000_add_auction_payment_type', 1),
(122, '2026_02_25_000001_make_orders_fields_nullable', 1),
(123, '2026_02_25_000002_add_payment_released_at_to_orders', 1),
(124, '2026_02_26_080319_add_cancellation_penalty_to_orders', 1),
(125, '2026_02_26_082133_add_tracking_number_to_orders', 1),
(126, '2026_02_26_100000_add_contact_fields_to_stores_table', 1),
(127, '2026_02_26_114054_add_approved_at_to_listings_table', 1),
(128, '2026_02_26_120000_add_rejected_suspended_to_listings_status', 1),
(129, '2026_02_26_130000_create_listing_pending_changes_table', 1),
(130, '2026_02_27_000000_add_order_cancellation_types', 1),
(131, '2026_02_28_000000_add_detailed_shipping_fields_to_orders', 1),
(132, '2026_04_19_000000_add_rating_to_listing_comments', 1),
(133, '2026_04_20_000001_create_sms_gateways_table', 1),
(134, '2026_04_20_000002_add_api_key_to_melipayamak_settings', 1),
(135, '2026_04_21_000001_create_tickets_table', 1),
(136, '2026_04_21_000002_add_admin_types_to_tickets', 1),
(137, '2026_04_21_000003_add_verification_fields', 1),
(138, '2026_04_21_100000_create_homepage_settings_table', 1),
(139, '2026_04_21_200000_update_homepage_blocks_structure', 1),
(140, '2026_04_22_000001_create_newsletter_subscribers_table', 1),
(141, '2026_04_23_000001_create_pages_table', 1),
(142, '2026_04_23_100000_add_avatar_bio_to_users', 1),
(143, '2026_04_23_200000_create_notification_settings_table', 1),
(144, '2026_04_25_000001_add_email_fields_to_notification_settings', 1),
(145, '2026_04_25_100000_create_withdrawal_requests_table', 1),
(146, '2026_04_26_000001_add_is_demo_to_users_table', 1),
(147, '2026_04_26_000002_seed_payment_gateways', 1),
(148, '2026_04_26_000003_remove_listings_grid_from_homepage', 2),
(149, '2026_04_27_100000_add_indexes_to_wallet_transactions', 3),
(150, '2026_04_28_100000_add_withdrawal_requested_admin_notification', 4),
(151, '2026_04_28_000001_make_listing_id_nullable_in_tickets', 5),
(152, '2026_04_28_000001_add_is_site_account_to_users_and_ensure_wallets', 13),
(153, '2026_04_29_000001_seed_admin_notification_events', 10),
(154, '2026_04_29_000002_add_seller_request_admin_notification', 11),
(155, '2026_04_29_111758_create_notification_queue_table', 12),
(156, '2026_04_29_200000_add_estimated_days_to_shipping_methods', 14),
(157, '2026_04_29_200000_seed_deposit_forfeited_notification_settings', 15),
(158, '2026_04_29_210000_add_buy_now_buyer_id_to_listings', 16),
(159, '2026_04_30_000001_add_suspended_at_to_listings', 17),
(160, '2026_02_18_150000_add_performance_indexes', 18),
(161, '2026_02_19_000000_convert_to_auction_only_with_buy_now', 18),
(162, '2026_02_21_000000_add_third_level_categories', 18),
(163, '2026_02_22_000000_add_user_id_to_notifications_table', 18),
(164, '2026_05_01_104756_create_sms_providers_table', 18),
(165, '2026_05_07_000001_fix_site_account_flag', 19),
(166, '2026_05_11_000001_add_image_to_categories_table', 20);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `unsubscribe_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `name`, `is_active`, `unsubscribe_token`, `subscribed_at`, `created_at`, `updated_at`) VALUES
(2, 'farnad25@gmail.com', NULL, 1, 'Im8I4iGdPIjmxFFD8q29paqEORWs0pFE', '2026-05-03 06:29:21', '2026-05-03 09:59:21', '2026-05-04 11:09:11');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blue',
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `icon`, `color`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
('033ad401-9a13-486e-9f3a-1d830a7e48a9', 44, 'listing', 'آگهی جدید', 'آگهی \"گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای (فلامینگو) مایا ماهک مدل MM1105\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/grdnbnd-tla-18-aayar-znanh-ba-zngyr-hlkhay-flamyngo-maya-mahk-mdl-mm1105/manage', 0, '2026-05-03 12:59:41', '2026-05-03 12:59:41'),
('07387752-f566-4f23-8abd-5903eede7974', 45, 'listing', 'آگهی جدید', 'آگهی \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-02 23:06:39', '2026-05-02 23:06:39'),
('087c88a1-4c9e-4718-83be-1c30b145e3bc', 49, 'order_placed', 'خرید فوری موفق', 'خرید فوری \"خردکن 3 لیتری گوسونیک مدل GSC-503\" با موفقیت انجام شد. لطفاً آدرس ارسال را وارد کنید.', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:19:05', '2026-05-03 12:19:05'),
('0ac00250-4ecb-4147-bc9f-9fa33d6c26aa', 51, 'seller', 'فروشنده رد شد', 'درخواست فروشندگی کاربر \"خریدار تست\" رد شد. دلیل: کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.', 'cancel', 'red', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:51:34', '2026-05-03 13:51:34'),
('0ad5b3dc-9a39-4ed9-9ddb-f935f5fe2b6b', 45, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست دوم درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/50', 0, '2026-05-04 10:57:27', '2026-05-04 10:57:27'),
('0c531ff9-8a13-4659-a304-0d992b839bc1', 49, 'auction_won', 'برنده مزایده شدید! 🎉', 'تبریک! شما برنده مزایده \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" با مبلغ 2,310,000 تومان شدید. برای تکمیل خرید و پرداخت مبلغ باقیمانده، به صفحه مزایده مراجعه کنید.', 'celebration', 'green', 'https://harajino.farnadtech.com/public/listings/skh-01-grmy-tla-18-aayar-parsyan', 0, '2026-05-04 10:08:47', '2026-05-04 10:08:47'),
('0cc34193-e2bd-4e37-80f8-86ac2318c2c7', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,170,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
('12c65a6c-8498-4fb4-b9f5-12e694d5a3c5', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,310,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-04 10:07:46', '2026-05-04 10:07:46'),
('132e054d-d792-4944-831a-8c4e9e515332', 45, 'listing', 'آگهی جدید', 'آگهی \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/lp-tap-156-aynchy-ach-py-mdl-victus-15-gaming-fa2082wm/manage', 0, '2026-05-02 22:56:01', '2026-05-02 22:56:01'),
('1332be09-161a-47db-a8dc-d8c3c5d71f70', 45, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 14 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-14-4g/manage', 0, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
('15bee9d2-45a7-4045-8105-63b235455c4c', 44, 'listing', 'آگهی جدید', 'آگهی \"دریل چکشی رونیکس مدل RH-2214K\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/dryl-chkshy-ronyks-mdl-rh-2214k/manage', 0, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
('1789e1d1-3afc-48a0-9665-497e077c7f17', 49, 'withdrawal_rejected', 'درخواست برداشت رد شد', 'درخواست برداشت 5,000,000 تومان شما رد شد. دلیل: کدملی کاربر با اطلاعات کارت وارد شده مطابقت ندارد.', 'cancel', 'red', 'https://harajino.farnadtech.com/public/wallet', 0, '2026-05-03 12:04:29', '2026-05-03 12:04:29'),
('17e4ccf2-d6c0-4089-aabc-a491e803cc91', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست دوم پیشنهاد 3,500,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503', 0, '2026-05-03 12:18:24', '2026-05-03 12:18:24'),
('18a00ead-7fbe-4703-b82c-b8cb10883fbd', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,300,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-03 12:15:38', '2026-05-03 12:15:38'),
('19a5436f-c8f6-4097-8bc9-745221642282', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/goshy-mobayl-samsong-mdl-galaxy-a16-4g', 0, '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
('1a277661-859c-4708-a849-0a7ad18a1167', 45, 'listing', 'آگهی جدید', 'آگهی \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/mgmoaah-39-aaddy-abzar-dsty-ronyks-mdl-x0004/manage', 0, '2026-05-02 22:46:19', '2026-05-02 22:46:19'),
('1b78ec80-8623-4ab2-b550-570fa43c8155', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست پیشنهاد 1,170,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
('1dbba641-19b5-4324-82ab-3595f10ba29b', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست پیشنهاد 3,510,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503', 0, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
('1ec7deca-4372-497f-ad95-070e9391f33d', 49, 'seller_rejected', 'درخواست فروشندگی رد شد', 'درخواست فروشندگی شما رد شد. دلیل: کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.', 'cancel', 'red', 'https://harajino.farnadtech.com/public/seller-request', 0, '2026-05-03 13:51:34', '2026-05-03 13:51:34'),
('218af07f-59e3-4a20-934d-5f294bb7f3b7', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,500,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:24', '2026-05-03 12:18:24'),
('25d68da3-d948-4c12-ae06-29230e42ffa0', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست دوم پیشنهاد 2,300,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/skh-01-grmy-tla-18-aayar-parsyan', 0, '2026-05-03 12:15:38', '2026-05-03 12:15:38'),
('26136a66-e8ae-4da7-a4bd-c3dcbd4b5a4d', 51, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 10,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:02:45', '2026-05-03 12:02:45'),
('270b252f-9597-45f4-83b8-ac930db65479', 51, 'listing', 'آگهی جدید', 'آگهی \"کنسول بازی سونی مدل PlayStation 5 Pro ظرفیت 2 ترابایت ریجن اروپا\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/knsol-bazy-sony-mdl-playstation-5-pro-thrfyt-2-trabayt-rygn-aropa/manage', 0, '2026-05-03 13:16:09', '2026-05-03 13:16:09'),
('2b2d9b73-4f42-4948-a59b-d57fc696684c', 44, 'listing', 'آگهی جدید', 'آگهی \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-02 23:06:39', '2026-05-02 23:06:39'),
('2de735f6-0e88-4f5d-ad62-52582610824c', 51, 'order', 'ارسال سفارش', 'سفارش #ORD-20260504-RA7I4R ارسال شد. کد رهگیری: 555555', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:27:14', '2026-05-04 10:27:14'),
('3278fa1f-bd45-4842-9cf2-8a95ad871993', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست دوم پیشنهاد 1,160,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
('36307ea1-c522-47af-99bf-885111727ab4', 51, 'listing', 'آگهی جدید', 'آگهی \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/lp-tap-156-aynchy-ach-py-mdl-victus-15-gaming-fa2082wm/manage', 0, '2026-05-02 22:56:01', '2026-05-02 22:56:01'),
('388bb74c-b263-4ac0-bf4d-9d2c32a6881b', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,150,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
('3b864614-c4fa-414b-9b73-388ceca79f08', 49, 'outbid', 'پیشنهاد بالاتری ثبت شد', 'پیشنهاد 1,160,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد. پیشنهاد شما دیگر بالاترین پیشنهاد نیست', 'trending_up', 'orange', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
('3ea2ff43-8f45-414b-95b3-b4615cd68a1e', 45, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 10,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:02:45', '2026-05-03 12:02:45'),
('3ef52e65-6136-4ca1-9a55-331d06252e90', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,510,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
('4664fe9f-42dd-4551-bb8f-68f2d9a12d12', 44, 'seller', 'فروشنده رد شد', 'درخواست فروشندگی کاربر \"خریدار تست\" رد شد. دلیل: کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.', 'cancel', 'red', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:51:34', '2026-05-03 13:51:34'),
('496c819a-15da-4840-b1a9-d43685abeec0', 50, 'outbid', 'پیشنهاد بالاتری ثبت شد', 'پیشنهاد 1,170,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد. پیشنهاد شما دیگر بالاترین پیشنهاد نیست', 'trending_up', 'orange', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
('4b5b214d-4786-4ce9-8317-66c8fb5619bf', 45, 'listing', 'آگهی جدید', 'آگهی \"خردکن 3 لیتری گوسونیک مدل GSC-503\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 11:03:49', '2026-05-03 11:03:49'),
('4dd32fc7-fbaa-410f-a187-42706c98023c', 44, 'order', 'ارسال سفارش', 'سفارش #ORD-20260504-RA7I4R ارسال شد. کد رهگیری: 555555', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:27:14', '2026-05-04 10:27:14'),
('5164bcc4-74a4-467c-914d-6724874106f3', 49, 'withdrawal_approved', 'درخواست برداشت تایید شد', 'درخواست برداشت 10,000,000 تومان شما تایید شد و مبلغ از کیف پول کسر گردید.', 'check_circle', 'green', 'https://harajino.farnadtech.com/public/wallet', 0, '2026-05-03 12:03:13', '2026-05-03 12:03:13'),
('520d5b35-1622-4557-bd52-d909f131b1b3', 45, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-15-4g/manage', 0, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
('52ce433b-e0ef-4fea-b042-1156bcd3fc87', 51, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:49:59', '2026-05-03 13:49:59'),
('53a980f3-fbee-4f5d-9b80-6ffc9276302a', 44, 'order', 'سفارش جدید', 'سفارش #63 به مبلغ 0 تومان ثبت شد', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:15:39', '2026-05-04 10:15:39'),
('54d0436b-87b8-4077-b43c-390fbd5da86a', 51, 'order', 'ارسال سفارش', 'سفارش #ORD-69F70C01DAFDC ارسال شد. کد رهگیری: 123456789', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/62', 0, '2026-05-03 12:21:17', '2026-05-03 12:21:17'),
('55fd34b6-d1da-4dfa-a63c-26386563de93', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,300,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-03 12:15:38', '2026-05-03 12:15:38'),
('594f12ce-9cae-4706-93cd-c430ce2fb189', 51, 'listing', 'آگهی جدید', 'آگهی \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/mgmoaah-39-aaddy-abzar-dsty-ronyks-mdl-x0004/manage', 0, '2026-05-02 22:46:19', '2026-05-02 22:46:19'),
('5c1f249c-2384-4527-b964-246a9f35fceb', 44, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-samsong-mdl-galaxy-a16-4g/manage', 0, '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
('5d926cfd-05bf-4598-be69-f6ab2f22b214', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"کنسول بازی سونی مدل PlayStation 5 Pro ظرفیت 2 ترابایت ریجن اروپا\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/knsol-bazy-sony-mdl-playstation-5-pro-thrfyt-2-trabayt-rygn-aropa', 0, '2026-05-03 13:16:09', '2026-05-03 13:16:09'),
('5dc0a04e-b906-4bd4-ab19-a5196426b748', 44, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 14 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-14-4g/manage', 0, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
('5e8e790d-016f-498c-b489-77bc81921dc6', 44, 'listing', 'آگهی جدید', 'آگهی \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/mgmoaah-39-aaddy-abzar-dsty-ronyks-mdl-x0004/manage', 1, '2026-05-02 22:46:19', '2026-05-02 22:46:53'),
('63fbbc1d-70c4-479f-bd8b-36293d0aaf42', 44, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست دوم درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/50', 0, '2026-05-04 10:57:27', '2026-05-04 10:57:27'),
('667adbd8-901a-412d-9c99-baf07b34b9bc', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,170,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
('67d99f92-10c8-406b-8243-8882559b1601', 45, 'order', 'سفارش جدید', 'سفارش #63 به مبلغ 0 تومان ثبت شد', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:15:39', '2026-05-04 10:15:39'),
('6ac0e3ba-ae8c-470b-94a6-e42292ca448f', 44, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 10,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:02:45', '2026-05-03 12:02:45'),
('6eb43588-ca0c-4468-9655-b0700447cfd4', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"شماره 09352000000\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/shmarh-09352000000', 0, '2026-05-03 11:31:12', '2026-05-03 11:31:12'),
('6fcdf56f-0965-4fc7-b024-077ec352bca1', 44, 'listing', 'آگهی جدید', 'آگهی \"خردکن 3 لیتری گوسونیک مدل GSC-503\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 11:03:49', '2026-05-03 11:03:49'),
('7276415a-ef52-4c5c-8151-8d58a3898478', 44, 'listing', 'آگهی جدید', 'آگهی \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/lp-tap-156-aynchy-ach-py-mdl-victus-15-gaming-fa2082wm/manage', 0, '2026-05-02 22:56:01', '2026-05-02 22:56:01'),
('72e5e97d-f61c-4a51-ba1a-af1860b5a86f', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-02 23:20:03', '2026-05-02 23:20:03'),
('7323fd36-dfc3-4e3c-913c-fa489ab850ef', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,160,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
('747e0a55-8dc9-4d82-8c94-1e4ad4f2312c', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,300,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-03 12:15:38', '2026-05-03 12:15:38'),
('75d43bfa-be21-4858-ac60-38b5435da25b', 50, 'outbid', 'پیشنهاد بالاتری ثبت شد', 'پیشنهاد 2,310,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد. پیشنهاد شما دیگر بالاترین پیشنهاد نیست', 'trending_up', 'orange', 'https://harajino.farnadtech.com/public/listings/skh-01-grmy-tla-18-aayar-parsyan', 0, '2026-05-04 10:07:46', '2026-05-04 10:07:46'),
('78518000-c4d2-4911-9776-dfdb07dacb62', 49, 'order_status', 'تغییر وضعیت سفارش', 'وضعیت سفارش #62 از \"ارسال شده\" به \"تحویل داده شده\" تغییر کرد', 'update', 'blue', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:24:44', '2026-05-03 12:24:44'),
('7c1183be-a6da-4711-9b05-e3cbfccaad98', 45, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-samsong-mdl-galaxy-a16-4g/manage', 0, '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
('7c4b7718-5874-4b8e-b154-aa69037bd420', 45, 'listing', 'آگهی جدید', 'آگهی \"کنسول بازی سونی مدل PlayStation 5 Pro ظرفیت 2 ترابایت ریجن اروپا\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/knsol-bazy-sony-mdl-playstation-5-pro-thrfyt-2-trabayt-rygn-aropa/manage', 0, '2026-05-03 13:16:09', '2026-05-03 13:16:09'),
('7c83ed53-5cdb-48a8-a4f1-e1253c408e28', 45, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:49:59', '2026-05-03 13:49:59'),
('7cead903-0649-4465-88a3-c1bd5ef623ea', 45, 'order', 'ارسال سفارش', 'سفارش #ORD-20260504-RA7I4R ارسال شد. کد رهگیری: 555555', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:27:14', '2026-05-04 10:27:14'),
('7cf6f36b-f063-413a-9309-ae819d20ca8d', 44, 'listing', 'آگهی جدید', 'آگهی \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 1, '2026-05-02 23:20:03', '2026-05-03 10:00:02'),
('7fa8deb0-bca7-431e-b6a3-3815bb2395b8', 45, 'seller', 'فروشنده رد شد', 'درخواست فروشندگی کاربر \"خریدار تست\" رد شد. دلیل: کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.', 'cancel', 'red', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:51:34', '2026-05-03 13:51:34'),
('80269604-84ce-49bd-95a1-3a8a8c3c0689', 51, 'listing', 'آگهی جدید', 'آگهی \"خردکن 3 لیتری گوسونیک مدل GSC-503\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 11:03:49', '2026-05-03 11:03:49'),
('8131d693-461b-4004-8bc1-ff83c7a0e944', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای (فلامینگو) مایا ماهک مدل MM1105\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/grdnbnd-tla-18-aayar-znanh-ba-zngyr-hlkhay-flamyngo-maya-mahk-mdl-mm1105', 0, '2026-05-03 12:59:41', '2026-05-03 12:59:41'),
('83550872-9d61-47f5-889a-224d7e1ad322', 48, 'order_status', 'تغییر وضعیت سفارش', 'وضعیت سفارش #62 از \"ارسال شده\" به \"تحویل داده شده\" تغییر کرد', 'update', 'blue', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:24:44', '2026-05-03 12:24:44'),
('84ebb15e-1962-4d47-9905-ce3bdbbec529', 51, 'listing', 'آگهی جدید', 'آگهی \"شماره 09352000000\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/shmarh-09352000000/manage', 0, '2026-05-03 11:31:12', '2026-05-03 11:31:12'),
('87b347f5-8bf8-4811-ba25-b7032ca8696d', 44, 'listing', 'آگهی جدید', 'آگهی \"کنسول بازی سونی مدل PlayStation 5 Pro ظرفیت 2 ترابایت ریجن اروپا\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/knsol-bazy-sony-mdl-playstation-5-pro-thrfyt-2-trabayt-rygn-aropa/manage', 0, '2026-05-03 13:16:09', '2026-05-03 13:16:09'),
('8c49ad1d-dd4c-4594-8fb5-503df5fc4a8d', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/goshy-mobayl-shyayomy-mdl-redmi-note-15-4g', 0, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
('8caab74a-74b3-49c7-a696-f63ce4bad6d4', 45, 'listing', 'آگهی جدید', 'آگهی \"شماره 09352000000\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/shmarh-09352000000/manage', 0, '2026-05-03 11:31:12', '2026-05-03 11:31:12'),
('8d1c85ce-b769-4fe3-842a-fcfa200e2aa3', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 14 4G\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/goshy-mobayl-shyayomy-mdl-redmi-note-14-4g', 0, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
('8f84340e-3fa5-46d9-94c5-fa5145268ad1', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست پیشنهاد 2,310,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/skh-01-grmy-tla-18-aayar-parsyan', 0, '2026-05-04 10:07:46', '2026-05-04 10:07:46'),
('8f9ca32d-3310-4885-b100-73e2ff6fca49', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,310,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-04 10:07:46', '2026-05-04 10:07:46'),
('917e1986-8f7c-4523-a9ce-fb0cfe4cb7be', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,170,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:12:37', '2026-05-03 12:12:37'),
('97b639d3-3552-4a0e-8398-dc8b0131bdd8', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,150,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
('98a9d302-aada-457b-a751-8e3dfea73a29', 51, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست دوم درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/50', 0, '2026-05-04 10:57:27', '2026-05-04 10:57:27'),
('99a7724a-9f68-49b4-9c7a-128cd52166e9', 49, 'order', 'سفارش ارسال شد', 'سفارش #ORD-69F70C01DAFDC ارسال شد. کد رهگیری: 123456789 - از الان تا 2 روز وقت دارید کالا را دریافت و تست کنید.', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:21:17', '2026-05-03 12:21:17'),
('9a77c4b6-7b09-4ede-8975-9afa117d9896', 51, 'listing', 'آگهی جدید', 'آگهی \"گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای (فلامینگو) مایا ماهک مدل MM1105\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/grdnbnd-tla-18-aayar-znanh-ba-zngyr-hlkhay-flamyngo-maya-mahk-mdl-mm1105/manage', 0, '2026-05-03 12:59:41', '2026-05-03 12:59:41'),
('9be84505-0f07-4efa-be3a-aa6500d257c3', 48, 'buy_now_completed', 'خرید فوری انجام شد', 'حراجی \"خردکن 3 لیتری گوسونیک مدل GSC-503\" با خرید فوری به پایان رسید. خریدار در حال وارد کردن آدرس ارسال است.', 'local_offer', 'orange', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:19:05', '2026-05-03 12:19:05'),
('9eeeb77b-97ab-4a68-b902-4b80451fd3be', 51, 'listing', 'آگهی جدید', 'آگهی \"دریل چکشی رونیکس مدل RH-2214K\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/dryl-chkshy-ronyks-mdl-rh-2214k/manage', 0, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
('a12cdd2a-9057-487e-8689-c8427cfa2150', 44, 'seller_request', 'درخواست فروشندگی جدید', 'کاربر خریدار تست درخواست فروشندگی ثبت کرد', 'storefront', 'blue', 'https://harajino.farnadtech.com/public/admin/sellers/49', 0, '2026-05-03 13:49:59', '2026-05-03 13:49:59'),
('a87350b1-704c-41ba-bf82-ddd96d3b3c26', 44, 'order', 'ارسال سفارش', 'سفارش #ORD-69F70C01DAFDC ارسال شد. کد رهگیری: 123456789', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/62', 0, '2026-05-03 12:21:17', '2026-05-03 12:21:17'),
('aa9e3618-3664-4e06-9b9f-299027e1de73', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,510,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
('acb5e21a-5d58-4a58-bc7a-9dfea60e6535', 48, 'order_status', 'تغییر وضعیت سفارش', 'وضعیت سفارش #63 از \"ارسال شده\" به \"تحویل داده شده\" تغییر کرد', 'update', 'blue', 'https://harajino.farnadtech.com/public/orders/63', 0, '2026-05-04 10:28:40', '2026-05-04 10:28:40'),
('ae729de0-0ffd-43f8-84fa-58f62aa46c12', 49, 'order', 'سفارش شما ثبت شد', 'سفارش #ORD-20260504-RA7I4R به مبلغ 2,360,000 تومان با موفقیت ثبت شد', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/orders/63', 0, '2026-05-04 10:15:39', '2026-05-04 10:15:39'),
('b1f4874f-24a8-480d-ab52-2951a37ba0ec', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,500,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:24', '2026-05-03 12:18:24'),
('b33e782d-97f6-492b-a9ac-9fef132085b3', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"خردکن 3 لیتری گوسونیک مدل GSC-503\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503', 0, '2026-05-03 11:03:49', '2026-05-03 11:03:49'),
('b5de435f-9053-43dd-9a80-7fc4780bd130', 45, 'listing', 'آگهی جدید', 'آگهی \"گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای (فلامینگو) مایا ماهک مدل MM1105\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/grdnbnd-tla-18-aayar-znanh-ba-zngyr-hlkhay-flamyngo-maya-mahk-mdl-mm1105/manage', 0, '2026-05-03 12:59:41', '2026-05-03 12:59:41'),
('b60bd7ea-f7d7-471c-8227-fd714a34ec34', 45, 'order', 'ارسال سفارش', 'سفارش #ORD-69F70C01DAFDC ارسال شد. کد رهگیری: 123456789', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/admin/orders/62', 0, '2026-05-03 12:21:17', '2026-05-03 12:21:17'),
('b79a298e-066b-404a-a30c-a2bc0c340eb2', 44, 'listing', 'آگهی جدید', 'آگهی \"شماره 09352000000\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/shmarh-09352000000/manage', 1, '2026-05-03 11:31:12', '2026-05-03 11:31:22'),
('b83a04e3-4c6e-43d2-9582-6e2c86d59593', 51, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 5,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:03:48', '2026-05-03 12:03:48'),
('b88231cd-173a-4a87-b708-e7339f4aed0f', 45, 'listing', 'آگهی جدید', 'آگهی \"دریل چکشی رونیکس مدل RH-2214K\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/dryl-chkshy-ronyks-mdl-rh-2214k/manage', 0, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
('bcf238fd-9129-4e09-b85c-2e51cd5b0472', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,510,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
('bed1677a-3432-427f-8ca1-acd5cba5acd9', 51, 'withdrawal', 'درخواست برداشت جدید', 'کاربر فرناد باباپور درخواست برداشت 1,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-04 11:07:02', '2026-05-04 11:07:02'),
('c0977164-5679-4548-a107-c2477b8f5948', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,150,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
('c0ee1013-1c95-4583-824d-acebd19a8af3', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/mgmoaah-39-aaddy-abzar-dsty-ronyks-mdl-x0004', 0, '2026-05-02 22:46:19', '2026-05-02 22:46:19'),
('c282f043-48fe-4b45-ac67-74cd851e2e35', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 2,310,000 تومان برای \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-04 10:07:46', '2026-05-04 10:07:46'),
('c4496e30-7aa8-4bdc-b8e4-b319b25bc871', 45, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 5,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:03:48', '2026-05-03 12:03:48'),
('c45c41c4-4ff8-4021-872c-39da7b9b44ef', 51, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-samsong-mdl-galaxy-a16-4g/manage', 0, '2026-05-03 10:58:49', '2026-05-03 10:58:49'),
('c55110cf-ef57-4be8-9b02-28c1b7358867', 48, 'order', 'سفارش جدید', 'سفارش #ORD-20260504-RA7I4R به مبلغ 2,360,000 تومان ثبت شد', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/orders/63', 0, '2026-05-04 10:15:38', '2026-05-04 10:15:38'),
('c7abc36f-ab0d-46f4-8541-ffb066bad431', 45, 'listing', 'آگهی جدید', 'آگهی \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-02 23:20:03', '2026-05-02 23:20:03'),
('cb45631e-c7d3-4f81-a446-0b5ce3109da6', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/skh-01-grmy-tla-18-aayar-parsyan', 0, '2026-05-02 23:06:39', '2026-05-02 23:06:39'),
('cbbcc233-cdf0-4cf5-b389-4838a87f4bab', 48, 'listing_approved', 'آگهی شما تایید شد', 'آگهی \"شماره 09352000000\" توسط مدیریت تایید و منتشر شد.', 'check_circle', 'green', 'https://harajino.farnadtech.com/public/listings/shmarh-09352000000', 0, '2026-05-03 11:31:30', '2026-05-03 11:31:30'),
('ccdb4e5f-77af-4170-9600-aeb7368b454e', 45, 'bid', 'پیشنهاد جدید', 'پیشنهاد 3,500,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503/manage', 0, '2026-05-03 12:18:24', '2026-05-03 12:18:24'),
('ce23c06f-b5fc-4ddd-8892-dc762882f4d0', 51, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,160,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
('ce6a61cb-54e8-4329-8822-af3206dd7181', 44, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-15-4g/manage', 0, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
('d015d2ab-7345-45d3-8959-f71ba5182c2c', 51, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-15-4g/manage', 0, '2026-05-03 10:18:12', '2026-05-03 10:18:12'),
('d54ad4c2-c09b-4d2d-ba19-8584196fe0ef', 51, 'listing', 'آگهی جدید', 'آگهی \"سکه 0.1 گرمی طلا 18 عیار پارسیان\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/skh-01-grmy-tla-18-aayar-parsyan/manage', 0, '2026-05-02 23:06:39', '2026-05-02 23:06:39'),
('d7eeab15-ddea-48ab-a30a-30fef4c4c7d1', 49, 'order_status', 'تغییر وضعیت سفارش', 'وضعیت سفارش #63 از \"ارسال شده\" به \"تحویل داده شده\" تغییر کرد', 'update', 'blue', 'https://harajino.farnadtech.com/public/orders/63', 0, '2026-05-04 10:28:40', '2026-05-04 10:28:40'),
('dab66e15-dd87-470b-a51f-024f2a79e700', 51, 'order', 'سفارش جدید', 'سفارش #63 به مبلغ 0 تومان ثبت شد', 'shopping_bag', 'green', 'https://harajino.farnadtech.com/public/admin/orders/63', 0, '2026-05-04 10:15:39', '2026-05-04 10:15:39'),
('dae240b8-9b39-45a4-8d7e-36779aafe43a', 45, 'withdrawal', 'درخواست برداشت جدید', 'کاربر فرناد باباپور درخواست برداشت 1,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-04 11:07:02', '2026-05-04 11:07:02'),
('df3092d6-b424-409c-9275-1ff85b67fefc', 48, 'order', 'سفارش آماده پردازش', 'خریدار آدرس ارسال سفارش #ORD-69F70C01DAFDC را وارد کرد. سفارش آماده پردازش و ارسال است.', 'local_shipping', 'green', 'https://harajino.farnadtech.com/public/orders/62', 0, '2026-05-03 12:19:42', '2026-05-03 12:19:42'),
('df6b528e-d880-4584-aabf-995d6f67dc7c', 48, 'bid', 'پیشنهاد جدید در مزایده', 'کاربر خریدار تست پیشنهاد 1,150,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت کرد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr', 0, '2026-05-03 12:07:35', '2026-05-03 12:07:35'),
('e02501eb-d9b8-405e-bd7e-0127a50f1e39', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"دریل چکشی رونیکس مدل RH-2214K\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/dryl-chkshy-ronyks-mdl-rh-2214k', 0, '2026-05-03 13:12:46', '2026-05-03 13:12:46'),
('e62216c4-ffb2-4a95-8dcd-5144eabdb7ca', 48, 'listing', 'آگهی جدید ایجاد شد', 'آگهی \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\" با موفقیت ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/listings/lp-tap-156-aynchy-ach-py-mdl-victus-15-gaming-fa2082wm', 0, '2026-05-02 22:56:01', '2026-05-02 22:56:01'),
('e644d7e1-abbc-490b-8904-56e4c26ec0fd', 44, 'withdrawal', 'درخواست برداشت جدید', 'کاربر خریدار تست درخواست برداشت 5,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-03 12:03:48', '2026-05-03 12:03:48'),
('e9798d30-4125-4eb8-897e-0af0fe36fc0d', 51, 'listing', 'آگهی جدید', 'آگهی \"گوشی موبایل شیائومی مدل Redmi Note 14 4G\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/goshy-mobayl-shyayomy-mdl-redmi-note-14-4g/manage', 0, '2026-05-03 13:08:55', '2026-05-03 13:08:55'),
('ed646a7f-b97c-4e13-bd87-2d3779e8f7d5', 44, 'bid', 'پیشنهاد جدید', 'پیشنهاد 1,160,000 تومان برای \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" ثبت شد', 'gavel', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-03 12:10:21', '2026-05-03 12:10:21'),
('f007eb77-64f1-4646-bc7a-5287db0677ac', 49, 'order', 'سفارش ارسال شد', 'سفارش #ORD-20260504-RA7I4R ارسال شد. کد رهگیری: 555555 - از الان تا 2 روز وقت دارید کالا را دریافت و تست کنید.', 'local_shipping', 'blue', 'https://harajino.farnadtech.com/public/orders/63', 0, '2026-05-04 10:27:14', '2026-05-04 10:27:14'),
('fba92e9e-ac1a-4204-9a17-89d0fde7ff32', 51, 'listing', 'آگهی جدید', 'آگهی \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\" توسط \"فرناد باباپور\" ایجاد شد', 'add', 'blue', 'https://harajino.farnadtech.com/public/admin/listings/adkln-mrdanh-nyfty-mdl-saoag-dyor-ba-rayhh-khnk-hgm-100-mylylytr/manage', 0, '2026-05-02 23:20:03', '2026-05-02 23:20:03'),
('fcf44aed-a063-4823-b438-92b5db3727f4', 50, 'outbid', 'پیشنهاد بالاتری ثبت شد', 'پیشنهاد 3,510,000 تومان برای \"خردکن 3 لیتری گوسونیک مدل GSC-503\" ثبت شد. پیشنهاد شما دیگر بالاترین پیشنهاد نیست', 'trending_up', 'orange', 'https://harajino.farnadtech.com/public/listings/khrdkn-3-lytry-gosonyk-mdl-gsc-503', 0, '2026-05-03 12:18:52', '2026-05-03 12:18:52'),
('ff9e48e3-84ff-4ca4-a482-3ea85e31c3c3', 44, 'withdrawal', 'درخواست برداشت جدید', 'کاربر فرناد باباپور درخواست برداشت 1,000,000 تومان ثبت کرد', 'account_balance', 'orange', 'https://harajino.farnadtech.com/public/admin/withdrawals', 0, '2026-05-04 11:07:02', '2026-05-04 11:07:02');

-- --------------------------------------------------------

--
-- Table structure for table `notification_queue`
--

CREATE TABLE `notification_queue` (
  `id` bigint UNSIGNED NOT NULL,
  `event_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('sms','email') COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json NOT NULL,
  `status` enum('pending','sent','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `attempts` int NOT NULL DEFAULT '0',
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_queue`
--

INSERT INTO `notification_queue` (`id`, `event_key`, `user_id`, `phone`, `email`, `type`, `data`, `status`, `error_message`, `attempts`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 'withdrawal_rejected', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"50,000\", \"reject_reason\": \"222\"}', 'sent', NULL, 0, '2026-04-29 11:45:06', '2026-04-29 11:27:43', '2026-04-29 11:45:06'),
(2, 'withdrawal_rejected', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"50,000\", \"reject_reason\": \"222\"}', 'sent', NULL, 0, '2026-04-29 11:46:21', '2026-04-29 11:27:43', '2026-04-29 11:46:21'),
(3, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"50,000\", \"user_name\": \"فرناد باباپور\"}', 'sent', NULL, 0, '2026-04-29 11:46:23', '2026-04-29 11:29:08', '2026-04-29 11:46:23'),
(4, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"50,000\", \"user_name\": \"فرناد باباپور\"}', 'sent', NULL, 0, '2026-04-29 11:46:32', '2026-04-29 11:29:08', '2026-04-29 11:46:32'),
(5, 'withdrawal_rejected', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"50,000\", \"reject_reason\": \"54646\"}', 'sent', NULL, 0, '2026-04-29 11:46:33', '2026-04-29 11:45:59', '2026-04-29 11:46:33'),
(6, 'withdrawal_rejected', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"50,000\", \"reject_reason\": \"54646\"}', 'sent', NULL, 0, '2026-04-29 11:46:42', '2026-04-29 11:45:59', '2026-04-29 11:46:42'),
(7, 'seller_request_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"user_name\": \"زینب کاظمی\"}', 'sent', NULL, 0, '2026-04-29 11:49:03', '2026-04-29 11:48:58', '2026-04-29 11:49:03'),
(8, 'seller_request_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"user_name\": \"زینب کاظمی\"}', 'sent', NULL, 0, '2026-04-29 11:49:12', '2026-04-29 11:48:58', '2026-04-29 11:49:12'),
(9, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"50,000\", \"user_name\": \"فرناد باباپور\"}', 'sent', NULL, 0, '2026-04-29 11:58:03', '2026-04-29 11:57:12', '2026-04-29 11:58:03'),
(10, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"50,000\", \"user_name\": \"فرناد باباپور\"}', 'sent', NULL, 0, '2026-04-29 11:58:56', '2026-04-29 11:57:12', '2026-04-29 11:58:56'),
(11, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:03', '2026-04-29 11:59:50', '2026-04-29 12:00:03'),
(12, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:21', '2026-04-29 11:59:50', '2026-04-29 12:00:21'),
(13, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:22', '2026-04-29 11:59:50', '2026-04-29 12:00:22'),
(14, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:31', '2026-04-29 11:59:50', '2026-04-29 12:00:31'),
(15, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'sms', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:32', '2026-04-29 11:59:50', '2026-04-29 12:00:32'),
(16, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:00:41', '2026-04-29 11:59:50', '2026-04-29 12:00:41'),
(17, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'sms', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:01:05', '2026-04-29 12:00:02', '2026-04-29 12:01:05'),
(18, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"22,000\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:01:26', '2026-04-29 12:00:02', '2026-04-29 12:01:26'),
(19, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"32,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-VCKOKM\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:10:02', '2026-04-29 12:09:11', '2026-04-29 12:10:02'),
(20, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"32,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-VCKOKM\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:10:36', '2026-04-29 12:09:11', '2026-04-29 12:10:36'),
(21, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'sms', '{\"amount\": \"32,000\", \"order_number\": \"ORD-20260429-VCKOKM\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:12:02', '2026-04-29 12:09:11', '2026-04-29 12:12:02'),
(22, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"32,000\", \"order_number\": \"ORD-20260429-VCKOKM\", \"listing_title\": \"افق\"}', 'sent', NULL, 0, '2026-04-29 12:12:22', '2026-04-29 12:09:11', '2026-04-29 12:12:22'),
(23, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"32,000\", \"order_number\": \"ORD-20260429-VCKOKM\"}', 'sent', NULL, 0, '2026-04-29 12:14:03', '2026-04-29 12:09:11', '2026-04-29 12:14:03'),
(24, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"32,000\", \"order_number\": \"ORD-20260429-VCKOKM\"}', 'sent', NULL, 0, '2026-04-29 12:14:12', '2026-04-29 12:09:11', '2026-04-29 12:14:12'),
(25, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-VCKOKM\", \"tracking_number\": \"55555\"}', 'sent', NULL, 0, '2026-04-29 12:16:01', '2026-04-29 12:12:24', '2026-04-29 12:16:01'),
(26, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-VCKOKM\", \"tracking_number\": \"55555\"}', 'sent', NULL, 0, '2026-04-29 12:16:35', '2026-04-29 12:12:24', '2026-04-29 12:16:35'),
(27, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"order_number\": \"ORD-20260429-VCKOKM\", \"tracking_number\": \"55555\"}', 'sent', NULL, 0, '2026-04-29 12:16:38', '2026-04-29 12:12:24', '2026-04-29 12:16:38'),
(28, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260429-VCKOKM\", \"tracking_number\": \"55555\"}', 'sent', NULL, 0, '2026-04-29 12:16:47', '2026-04-29 12:12:24', '2026-04-29 12:16:47'),
(29, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"25,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-OEJQDH\", \"listing_title\": \"gre\"}', 'sent', NULL, 0, '2026-04-29 12:30:05', '2026-04-29 12:29:45', '2026-04-29 12:30:05'),
(30, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"25,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-OEJQDH\", \"listing_title\": \"gre\"}', 'sent', NULL, 0, '2026-04-29 12:31:01', '2026-04-29 12:29:45', '2026-04-29 12:31:01'),
(31, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'sms', '{\"amount\": \"25,000\", \"order_number\": \"ORD-20260429-OEJQDH\", \"listing_title\": \"gre\"}', 'sent', NULL, 0, '2026-04-29 12:31:01', '2026-04-29 12:29:45', '2026-04-29 12:31:01'),
(32, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"25,000\", \"order_number\": \"ORD-20260429-OEJQDH\", \"listing_title\": \"gre\"}', 'sent', NULL, 0, '2026-04-29 12:31:15', '2026-04-29 12:29:45', '2026-04-29 12:31:15'),
(33, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"25,000\", \"order_number\": \"ORD-20260429-OEJQDH\"}', 'sent', NULL, 0, '2026-04-29 12:31:19', '2026-04-29 12:29:45', '2026-04-29 12:31:19'),
(34, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"25,000\", \"order_number\": \"ORD-20260429-OEJQDH\"}', 'sent', NULL, 0, '2026-04-29 12:31:31', '2026-04-29 12:29:45', '2026-04-29 12:31:31'),
(35, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"2,500\", \"order_number\": \"ORD-20260429-OEJQDH\"}', 'sent', NULL, 0, '2026-04-29 12:31:32', '2026-04-29 12:30:03', '2026-04-29 12:31:32'),
(36, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,500\", \"order_number\": \"ORD-20260429-OEJQDH\"}', 'sent', NULL, 0, '2026-04-29 12:31:43', '2026-04-29 12:30:03', '2026-04-29 12:31:43'),
(37, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:32:02', '2026-04-29 12:31:19', '2026-04-29 12:32:02'),
(38, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:32:12', '2026-04-29 12:31:19', '2026-04-29 12:32:12'),
(39, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:33:11', '2026-04-29 12:32:43', '2026-04-29 12:33:11'),
(40, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:33:26', '2026-04-29 12:32:43', '2026-04-29 12:33:26'),
(41, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:34:22', '2026-04-29 12:33:51', '2026-04-29 12:34:22'),
(42, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:35:32', '2026-04-29 12:34:44', '2026-04-29 12:35:32'),
(43, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:35:41', '2026-04-29 12:34:44', '2026-04-29 12:35:41'),
(44, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:37:47', '2026-04-29 12:36:02', '2026-04-29 12:37:47'),
(45, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:37:59', '2026-04-29 12:36:58', '2026-04-29 12:37:59'),
(46, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:38:13', '2026-04-29 12:36:58', '2026-04-29 12:38:13'),
(47, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:38:22', '2026-04-29 12:36:58', '2026-04-29 12:38:22'),
(48, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:39:12', '2026-04-29 12:38:09', '2026-04-29 12:39:12'),
(49, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:39:21', '2026-04-29 12:38:09', '2026-04-29 12:39:21'),
(50, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:39:30', '2026-04-29 12:38:09', '2026-04-29 12:39:30'),
(51, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:40:19', '2026-04-29 12:39:15', '2026-04-29 12:40:19'),
(52, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:42:28', '2026-04-29 12:41:18', '2026-04-29 12:42:28'),
(53, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:42:37', '2026-04-29 12:41:18', '2026-04-29 12:42:37'),
(54, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:43:18', '2026-04-29 12:42:04', '2026-04-29 12:43:18'),
(55, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:43:27', '2026-04-29 12:42:04', '2026-04-29 12:43:27'),
(56, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید فوری\"}', 'sent', NULL, 0, '2026-04-29 12:43:36', '2026-04-29 12:42:04', '2026-04-29 12:43:36'),
(57, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-29 12:46:32', '2026-04-29 12:45:02', '2026-04-29 12:46:32'),
(58, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"5,000\", \"order_number\": \"ORD-69F1CC08C38F0\"}', 'sent', NULL, 0, '2026-04-29 12:49:20', '2026-04-29 12:48:02', '2026-04-29 12:49:20'),
(59, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-KEKVHI\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:52:19', '2026-04-29 12:51:03', '2026-04-29 12:52:19'),
(60, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-KEKVHI\", \"listing_title\": \"egre\"}', 'sent', NULL, 0, '2026-04-29 12:52:32', '2026-04-29 12:51:03', '2026-04-29 12:52:32'),
(61, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-KEKVHI\"}', 'sent', NULL, 0, '2026-04-29 12:52:45', '2026-04-29 12:51:03', '2026-04-29 12:52:45'),
(62, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,000\", \"order_number\": \"ORD-20260429-KEKVHI\"}', 'sent', NULL, 0, '2026-04-29 12:52:54', '2026-04-29 12:51:17', '2026-04-29 12:52:54'),
(63, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:53:11', '2026-04-29 12:52:17', '2026-04-29 12:53:11'),
(64, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"1,000\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:55:13', '2026-04-29 12:54:03', '2026-04-29 12:55:13'),
(65, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"1,000\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:55:22', '2026-04-29 12:54:03', '2026-04-29 12:55:22'),
(66, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"11,000\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:55:33', '2026-04-29 12:54:34', '2026-04-29 12:55:33'),
(67, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"11,000\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:55:45', '2026-04-29 12:54:34', '2026-04-29 12:55:45'),
(68, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"11,000\", \"listing_title\": \"یببذبی\"}', 'sent', NULL, 0, '2026-04-29 12:55:54', '2026-04-29 12:54:34', '2026-04-29 12:55:54'),
(69, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"4,000\", \"order_number\": \"ORD-69F1CE73F2003\"}', 'sent', NULL, 0, '2026-04-29 12:56:18', '2026-04-29 12:55:57', '2026-04-29 12:56:18'),
(70, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:28:06', '2026-04-29 13:25:44', '2026-04-29 13:28:06'),
(71, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:29:07', '2026-04-29 13:26:55', '2026-04-29 13:29:07'),
(72, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:29:45', '2026-04-29 13:27:34', '2026-04-29 13:29:45'),
(73, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:29:58', '2026-04-29 13:28:36', '2026-04-29 13:29:58'),
(74, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:30:07', '2026-04-29 13:28:36', '2026-04-29 13:30:07'),
(75, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:30:07', '2026-04-29 13:28:39', '2026-04-29 13:30:07'),
(76, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:30:40', '2026-04-29 13:28:39', '2026-04-29 13:30:40'),
(77, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:31:05', '2026-04-29 13:28:42', '2026-04-29 13:31:05'),
(78, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:31:20', '2026-04-29 13:28:42', '2026-04-29 13:31:20'),
(79, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:31:31', '2026-04-29 13:29:54', '2026-04-29 13:31:31'),
(80, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:31:42', '2026-04-29 13:29:54', '2026-04-29 13:31:42'),
(81, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:31:52', '2026-04-29 13:29:54', '2026-04-29 13:31:52'),
(82, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:31:49', '2026-04-29 13:30:05', '2026-04-29 13:31:49'),
(83, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:31:58', '2026-04-29 13:30:05', '2026-04-29 13:31:58'),
(84, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:32:12', '2026-04-29 13:30:05', '2026-04-29 13:32:12'),
(85, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:32:22', '2026-04-29 13:30:31', '2026-04-29 13:32:22'),
(86, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:32:31', '2026-04-29 13:30:31', '2026-04-29 13:32:31'),
(87, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"حراجی 3\"}', 'sent', NULL, 0, '2026-04-29 13:32:41', '2026-04-29 13:30:31', '2026-04-29 13:32:41'),
(88, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"5,000\", \"order_number\": \"ORD-69F1D6F907782\"}', 'sent', NULL, 0, '2026-04-29 13:34:58', '2026-04-29 13:33:10', '2026-04-29 13:34:58'),
(89, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 13:36:43', '2026-04-29 13:35:02', '2026-04-29 13:36:43'),
(90, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:38:45', '2026-04-29 13:37:15', '2026-04-29 13:38:45'),
(91, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-3KQ4MD\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:38:45', '2026-04-29 13:37:54', '2026-04-29 13:38:45'),
(92, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-3KQ4MD\", \"listing_title\": \"مزایده 1\"}', 'sent', NULL, 0, '2026-04-29 13:38:46', '2026-04-29 13:37:54', '2026-04-29 13:38:46'),
(93, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-3KQ4MD\"}', 'sent', NULL, 0, '2026-04-29 13:38:46', '2026-04-29 13:37:54', '2026-04-29 13:38:46'),
(94, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,000\", \"order_number\": \"ORD-20260429-3KQ4MD\"}', 'sent', NULL, 0, '2026-04-29 13:39:46', '2026-04-29 13:38:40', '2026-04-29 13:39:46'),
(95, 'new_user_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"user_name\": \"زینب کاظمی\"}', 'sent', NULL, 0, '2026-04-29 14:01:44', '2026-04-29 14:00:35', '2026-04-29 14:01:44'),
(96, 'seller_rejected', 49, '09155060867', 'zb@gmail.com', 'email', '{\"reason\": \"23\"}', 'sent', NULL, 0, '2026-04-29 14:01:44', '2026-04-29 14:00:35', '2026-04-29 14:01:44'),
(97, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"40,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-LCC6LI\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 14:03:42', '2026-04-29 14:02:43', '2026-04-29 14:03:42'),
(98, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"40,000\", \"order_number\": \"ORD-20260429-LCC6LI\", \"listing_title\": \"مزایده 2\"}', 'sent', NULL, 0, '2026-04-29 14:03:42', '2026-04-29 14:02:43', '2026-04-29 14:03:42'),
(99, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"40,000\", \"order_number\": \"ORD-20260429-LCC6LI\"}', 'sent', NULL, 0, '2026-04-29 14:03:42', '2026-04-29 14:02:43', '2026-04-29 14:03:42'),
(100, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"4,000\", \"order_number\": \"ORD-20260429-LCC6LI\"}', 'sent', NULL, 0, '2026-04-29 14:03:42', '2026-04-29 14:02:50', '2026-04-29 14:03:42'),
(101, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:13:53', '2026-04-29 14:12:24', '2026-04-29 14:13:53'),
(102, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:14:36', '2026-04-29 14:13:17', '2026-04-29 14:14:36'),
(103, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:14:36', '2026-04-29 14:13:45', '2026-04-29 14:14:36'),
(104, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:11', '2026-04-29 14:15:16'),
(105, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:11', '2026-04-29 14:15:16'),
(106, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:50', '2026-04-29 14:15:16'),
(107, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:50', '2026-04-29 14:15:16'),
(108, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:52', '2026-04-29 14:15:16'),
(109, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:15:16', '2026-04-29 14:14:52', '2026-04-29 14:15:16'),
(110, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:16:13', '2026-04-29 14:15:47', '2026-04-29 14:16:13'),
(111, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:16:13', '2026-04-29 14:15:47', '2026-04-29 14:16:13'),
(112, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:16:13', '2026-04-29 14:15:47', '2026-04-29 14:16:13'),
(113, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:17:43', '2026-04-29 14:16:31', '2026-04-29 14:17:43'),
(114, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:17:43', '2026-04-29 14:16:49', '2026-04-29 14:17:43'),
(115, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:17:43', '2026-04-29 14:16:49', '2026-04-29 14:17:43'),
(116, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"2\"}', 'sent', NULL, 0, '2026-04-29 14:17:43', '2026-04-29 14:16:49', '2026-04-29 14:17:43'),
(117, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:19:38', '2026-04-29 14:18:06', '2026-04-29 14:19:38'),
(118, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:19:38', '2026-04-29 14:18:06', '2026-04-29 14:19:38'),
(119, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:19:38', '2026-04-29 14:18:06', '2026-04-29 14:19:38'),
(120, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"1\"}', 'sent', NULL, 0, '2026-04-29 14:19:38', '2026-04-29 14:18:23', '2026-04-29 14:19:38'),
(121, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"4,000\", \"order_number\": \"ORD-69F1E1BB0F181\"}', 'sent', NULL, 0, '2026-04-29 14:20:42', '2026-04-29 14:19:06', '2026-04-29 14:20:42'),
(122, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-KQLJWJ\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:20:42', '2026-04-29 14:20:01', '2026-04-29 14:20:42'),
(123, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-KQLJWJ\", \"listing_title\": \"3\"}', 'sent', NULL, 0, '2026-04-29 14:20:42', '2026-04-29 14:20:01', '2026-04-29 14:20:42'),
(124, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"order_number\": \"ORD-20260429-KQLJWJ\"}', 'sent', NULL, 0, '2026-04-29 14:20:42', '2026-04-29 14:20:01', '2026-04-29 14:20:42'),
(125, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,000\", \"order_number\": \"ORD-20260429-KQLJWJ\"}', 'sent', NULL, 0, '2026-04-29 14:21:45', '2026-04-29 14:20:37', '2026-04-29 14:21:45'),
(126, 'withdrawal_approved', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"50,000\"}', 'sent', NULL, 0, '2026-04-29 14:25:44', '2026-04-29 14:24:16', '2026-04-29 14:25:44'),
(127, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-KQLJWJ\", \"tracking_number\": \"2222\"}', 'sent', NULL, 0, '2026-04-29 18:07:31', '2026-04-29 18:06:14', '2026-04-29 18:07:31'),
(128, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260429-KQLJWJ\", \"tracking_number\": \"2222\"}', 'sent', NULL, 0, '2026-04-29 18:08:34', '2026-04-29 18:06:14', '2026-04-29 18:08:34'),
(129, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:19:37', '2026-04-29 18:21:24'),
(130, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:20:21', '2026-04-29 18:21:24'),
(131, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:20:21', '2026-04-29 18:21:24'),
(132, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:20:55', '2026-04-29 18:21:24'),
(133, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:20:55', '2026-04-29 18:21:24'),
(134, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"30,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:21:24', '2026-04-29 18:20:55', '2026-04-29 18:21:24'),
(135, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"40,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:22:22', '2026-04-29 18:21:49', '2026-04-29 18:22:22'),
(136, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"40,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:22:22', '2026-04-29 18:21:49', '2026-04-29 18:22:22'),
(137, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"40,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:22:22', '2026-04-29 18:21:49', '2026-04-29 18:22:22'),
(138, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"40,000\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:23:15', '2026-04-29 18:22:15', '2026-04-29 18:23:15'),
(139, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"50,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-D8H6HA\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:24:22', '2026-04-29 18:23:39', '2026-04-29 18:24:22'),
(140, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"50,000\", \"order_number\": \"ORD-20260429-D8H6HA\", \"listing_title\": \"با پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:24:22', '2026-04-29 18:23:39', '2026-04-29 18:24:22'),
(141, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"50,000\", \"order_number\": \"ORD-20260429-D8H6HA\"}', 'sent', NULL, 0, '2026-04-29 18:24:22', '2026-04-29 18:23:39', '2026-04-29 18:24:22'),
(142, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-D8H6HA\", \"tracking_number\": \"2222\"}', 'sent', NULL, 0, '2026-04-29 18:25:34', '2026-04-29 18:24:03', '2026-04-29 18:25:34'),
(143, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260429-D8H6HA\", \"tracking_number\": \"2222\"}', 'sent', NULL, 0, '2026-04-29 18:25:34', '2026-04-29 18:24:03', '2026-04-29 18:25:34'),
(144, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:54:42', '2026-04-29 18:53:11', '2026-04-29 18:54:42'),
(145, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:54:42', '2026-04-29 18:53:11', '2026-04-29 18:54:42'),
(146, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"فوری\"}', 'sent', NULL, 0, '2026-04-29 18:54:42', '2026-04-29 18:53:15', '2026-04-29 18:54:42'),
(147, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"فوری\"}', 'sent', NULL, 0, '2026-04-29 18:54:42', '2026-04-29 18:53:15', '2026-04-29 18:54:42'),
(148, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000\", \"listing_title\": \"پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:55:37', '2026-04-29 18:54:07', '2026-04-29 18:55:37'),
(149, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"10,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-HKFOSY\", \"listing_title\": \"پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:55:37', '2026-04-29 18:54:38', '2026-04-29 18:55:37'),
(150, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000\", \"order_number\": \"ORD-20260429-HKFOSY\", \"listing_title\": \"پیشنهاد\"}', 'sent', NULL, 0, '2026-04-29 18:55:37', '2026-04-29 18:54:38', '2026-04-29 18:55:37'),
(151, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000\", \"order_number\": \"ORD-20260429-HKFOSY\"}', 'sent', NULL, 0, '2026-04-29 18:55:37', '2026-04-29 18:54:38', '2026-04-29 18:55:37'),
(152, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-HKFOSY\", \"tracking_number\": \"525225\"}', 'sent', NULL, 0, '2026-04-29 18:56:12', '2026-04-29 18:55:15', '2026-04-29 18:56:12'),
(153, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260429-HKFOSY\", \"tracking_number\": \"525225\"}', 'sent', NULL, 0, '2026-04-29 18:56:12', '2026-04-29 18:55:15', '2026-04-29 18:56:12'),
(154, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:17:32', '2026-04-29 21:16:17', '2026-04-29 21:17:32'),
(155, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:18:37', '2026-04-29 21:17:47', '2026-04-29 21:18:37'),
(156, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:18:37', '2026-04-29 21:17:47', '2026-04-29 21:18:37'),
(157, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:16', '2026-04-29 21:19:23'),
(158, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"30,000\", \"buyer_name\": \"زینب کاظمی\", \"order_number\": \"ORD-20260429-SQEME2\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:41', '2026-04-29 21:19:23'),
(159, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"30,000\", \"order_number\": \"ORD-20260429-SQEME2\", \"listing_title\": \"خرید با پیشنهادددد\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:41', '2026-04-29 21:19:23'),
(160, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"30,000\", \"order_number\": \"ORD-20260429-SQEME2\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:41', '2026-04-29 21:19:23'),
(161, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260429-SQEME2\", \"tracking_number\": \"2222222222\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:51', '2026-04-29 21:19:23'),
(162, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260429-SQEME2\", \"tracking_number\": \"2222222222\"}', 'sent', NULL, 0, '2026-04-29 21:19:23', '2026-04-29 21:18:51', '2026-04-29 21:19:23'),
(163, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"5252\"}', 'sent', NULL, 0, '2026-04-30 08:37:39', '2026-04-30 08:36:44', '2026-04-30 08:37:39'),
(164, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"5252\"}', 'sent', NULL, 0, '2026-04-30 08:38:17', '2026-04-30 08:37:51', '2026-04-30 08:38:17'),
(165, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"20,000\", \"listing_title\": \"5252\"}', 'sent', NULL, 0, '2026-04-30 08:38:27', '2026-04-30 08:37:51', '2026-04-30 08:38:27'),
(166, 'auction_deposit_forfeited_buyer', 49, '09155060867', 'zb@gmail.com', 'sms', '{\"amount\": \"2,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-30 12:47:04', '2026-04-30 12:46:02', '2026-04-30 12:47:04'),
(167, 'auction_deposit_forfeited_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"2,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-30 12:47:40', '2026-04-30 12:46:02', '2026-04-30 12:47:40'),
(168, 'auction_deposit_forfeited_seller', 48, '09356963201', 'farnad25@gmail.com', 'sms', '{\"amount\": \"2,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-30 12:47:49', '2026-04-30 12:46:02', '2026-04-30 12:47:49'),
(169, 'auction_deposit_forfeited_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"2,000\", \"listing_title\": \"haraj1\"}', 'sent', NULL, 0, '2026-04-30 12:47:58', '2026-04-30 12:46:02', '2026-04-30 12:47:58'),
(170, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"4,000\", \"order_number\": \"ORD-69F2226ED38F7\"}', 'sent', NULL, 0, '2026-04-30 12:54:36', '2026-04-30 12:53:49', '2026-04-30 12:54:36'),
(171, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"400,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 12:43:43', '2026-05-02 12:42:28', '2026-05-02 12:43:43'),
(172, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"400,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 12:43:43', '2026-05-02 12:42:28', '2026-05-02 12:43:43'),
(173, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"400,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 12:44:37', '2026-05-02 12:42:28', '2026-05-02 12:44:37'),
(174, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"410,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 13:09:37', '2026-05-02 13:08:18', '2026-05-02 13:09:37'),
(175, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"410,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 13:09:39', '2026-05-02 13:08:18', '2026-05-02 13:09:39'),
(176, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"410,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 13:10:25', '2026-05-02 13:08:18', '2026-05-02 13:10:25'),
(177, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"410,000\", \"listing_title\": \"موس گیمینگ\"}', 'sent', NULL, 0, '2026-05-02 13:10:37', '2026-05-02 13:08:18', '2026-05-02 13:10:37'),
(178, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"آیفون 13\"}', 'sent', NULL, 0, '2026-05-02 17:20:04', '2026-05-02 17:19:55', '2026-05-02 17:20:04'),
(179, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"آیفون 13\"}', 'sent', NULL, 0, '2026-05-02 17:20:36', '2026-05-02 17:19:55', '2026-05-02 17:20:36'),
(180, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\"}', 'sent', NULL, 0, '2026-05-02 22:47:02', '2026-05-02 22:46:19', '2026-05-02 22:47:02'),
(181, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"مجموعه 39 عددی ابزار دستی رونیکس مدل X0004\"}', 'sent', NULL, 0, '2026-05-02 22:48:42', '2026-05-02 22:46:19', '2026-05-02 22:48:42'),
(182, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\"}', 'sent', NULL, 0, '2026-05-02 22:56:12', '2026-05-02 22:56:01', '2026-05-02 22:56:12'),
(183, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"لپ تاپ 15.6 اینچی اچ‌ پی مدل Victus 15 Gaming fa2082wm\"}', 'sent', NULL, 0, '2026-05-02 22:57:43', '2026-05-02 22:56:01', '2026-05-02 22:57:43'),
(184, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-02 23:07:03', '2026-05-02 23:06:39', '2026-05-02 23:07:03'),
(185, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-02 23:07:58', '2026-05-02 23:06:39', '2026-05-02 23:07:58'),
(186, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-02 23:21:03', '2026-05-02 23:20:03', '2026-05-02 23:21:03'),
(187, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-02 23:21:46', '2026-05-02 23:20:03', '2026-05-02 23:21:46'),
(188, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\"}', 'sent', NULL, 0, '2026-05-03 10:19:03', '2026-05-03 10:18:12', '2026-05-03 10:19:03'),
(189, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گوشی موبایل شیائومی مدل Redmi Note 15 4G\"}', 'sent', NULL, 0, '2026-05-03 10:19:58', '2026-05-03 10:18:12', '2026-05-03 10:19:58'),
(190, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\"}', 'sent', NULL, 0, '2026-05-03 10:59:05', '2026-05-03 10:58:49', '2026-05-03 10:59:05'),
(191, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گوشی موبایل سامسونگ مدل Galaxy A16 4G\"}', 'sent', NULL, 0, '2026-05-03 10:59:21', '2026-05-03 10:58:49', '2026-05-03 10:59:21'),
(192, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 11:04:03', '2026-05-03 11:03:49', '2026-05-03 11:04:03'),
(193, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 11:04:36', '2026-05-03 11:03:49', '2026-05-03 11:04:36'),
(194, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"شماره 09352000000\"}', 'sent', NULL, 0, '2026-05-03 11:32:03', '2026-05-03 11:31:12', '2026-05-03 11:32:03'),
(195, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"شماره 09352000000\"}', 'sent', NULL, 0, '2026-05-03 11:32:53', '2026-05-03 11:31:12', '2026-05-03 11:32:53'),
(196, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"10,000,000\", \"user_name\": \"خریدار تست\"}', 'sent', NULL, 0, '2026-05-03 12:03:52', '2026-05-03 12:02:45', '2026-05-03 12:03:52'),
(197, 'withdrawal_approved', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"10,000,000\"}', 'sent', NULL, 0, '2026-05-03 12:04:16', '2026-05-03 12:03:13', '2026-05-03 12:04:16'),
(198, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"5,000,000\", \"user_name\": \"خریدار تست\"}', 'sent', NULL, 0, '2026-05-03 12:04:46', '2026-05-03 12:03:48', '2026-05-03 12:04:46'),
(199, 'withdrawal_rejected', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"5,000,000\", \"reject_reason\": \"کدملی کاربر با اطلاعات کارت وارد شده مطابقت ندارد.\"}', 'sent', NULL, 0, '2026-05-03 12:05:35', '2026-05-03 12:04:29', '2026-05-03 12:05:35'),
(200, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"1,150,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:08:23', '2026-05-03 12:07:35', '2026-05-03 12:08:23'),
(201, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'sms', '{\"amount\": \"1,150,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:08:26', '2026-05-03 12:07:35', '2026-05-03 12:08:26'),
(202, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"1,150,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:08:56', '2026-05-03 12:07:35', '2026-05-03 12:08:56'),
(203, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"1,160,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:11:25', '2026-05-03 12:10:21', '2026-05-03 12:11:25'),
(204, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"1,160,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:11:56', '2026-05-03 12:10:21', '2026-05-03 12:11:56'),
(205, 'outbid_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"1,160,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:12:43', '2026-05-03 12:10:21', '2026-05-03 12:12:43'),
(206, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"1,170,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:13:13', '2026-05-03 12:12:37', '2026-05-03 12:13:13'),
(207, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"1,170,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:13:13', '2026-05-03 12:12:37', '2026-05-03 12:13:13'),
(208, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"1,170,000\", \"listing_title\": \"ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر\"}', 'sent', NULL, 0, '2026-05-03 12:13:15', '2026-05-03 12:12:37', '2026-05-03 12:13:15'),
(209, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"2,300,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-03 12:16:06', '2026-05-03 12:15:38', '2026-05-03 12:16:06'),
(210, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,300,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-03 12:16:26', '2026-05-03 12:15:38', '2026-05-03 12:16:26'),
(211, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"3,500,000\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 12:19:43', '2026-05-03 12:18:24', '2026-05-03 12:19:43');
INSERT INTO `notification_queue` (`id`, `event_key`, `user_id`, `phone`, `email`, `type`, `data`, `status`, `error_message`, `attempts`, `sent_at`, `created_at`, `updated_at`) VALUES
(212, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"3,500,000\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 12:20:04', '2026-05-03 12:18:24', '2026-05-03 12:20:04'),
(213, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"3,510,000\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 12:20:04', '2026-05-03 12:18:52', '2026-05-03 12:20:04'),
(214, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"3,510,000\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 12:20:04', '2026-05-03 12:18:52', '2026-05-03 12:20:04'),
(215, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"3,510,000\", \"listing_title\": \"خردکن 3 لیتری گوسونیک مدل GSC-503\"}', 'sent', NULL, 0, '2026-05-03 12:20:04', '2026-05-03 12:18:52', '2026-05-03 12:20:04'),
(216, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-69F70C01DAFDC\", \"tracking_number\": \"123456789\"}', 'sent', NULL, 0, '2026-05-03 12:22:50', '2026-05-03 12:21:17', '2026-05-03 12:22:50'),
(217, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-69F70C01DAFDC\", \"tracking_number\": \"123456789\"}', 'sent', NULL, 0, '2026-05-03 12:23:43', '2026-05-03 12:21:17', '2026-05-03 12:23:43'),
(218, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گردنبند طلا 18 عیار زنانه با زنجیر حلقه‌ای (فلامینگو) مایا ماهک مدل MM1105\"}', 'sent', NULL, 0, '2026-05-03 13:00:53', '2026-05-03 12:59:41', '2026-05-03 13:00:53'),
(219, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"گوشی موبایل شیائومی مدل Redmi Note 14 4G\"}', 'sent', NULL, 0, '2026-05-03 13:09:54', '2026-05-03 13:08:55', '2026-05-03 13:09:54'),
(220, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"دریل چکشی رونیکس مدل RH-2214K\"}', 'sent', NULL, 0, '2026-05-03 13:13:42', '2026-05-03 13:12:46', '2026-05-03 13:13:42'),
(221, 'new_listing_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"seller_name\": \"فرناد باباپور\", \"listing_title\": \"کنسول بازی سونی مدل PlayStation 5 Pro ظرفیت 2 ترابایت ریجن اروپا\"}', 'sent', NULL, 0, '2026-05-03 13:17:34', '2026-05-03 13:16:09', '2026-05-03 13:17:34'),
(222, 'seller_request_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"user_name\": \"خریدار تست\"}', 'sent', NULL, 0, '2026-05-03 13:50:54', '2026-05-03 13:49:59', '2026-05-03 13:50:54'),
(223, 'new_user_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"user_name\": \"خریدار تست\"}', 'sent', NULL, 0, '2026-05-03 13:52:36', '2026-05-03 13:51:34', '2026-05-03 13:52:36'),
(224, 'seller_rejected', 49, '09155060867', 'zb@gmail.com', 'email', '{\"reason\": \"کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.\"}', 'sent', NULL, 0, '2026-05-03 13:52:48', '2026-05-03 13:51:34', '2026-05-03 13:52:48'),
(225, 'new_bid_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"2,310,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:08:32', '2026-05-04 10:07:46', '2026-05-04 10:08:32'),
(226, 'new_bid_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,310,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:09:23', '2026-05-04 10:07:46', '2026-05-04 10:09:23'),
(227, 'outbid_buyer', 50, '09151565600', 'moka1001@gmail.com', 'email', '{\"amount\": \"2,310,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:09:40', '2026-05-04 10:07:46', '2026-05-04 10:09:40'),
(228, 'auction_won_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"2,310,000\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:09:38', '2026-05-04 10:08:47', '2026-05-04 10:09:38'),
(229, 'order_placed_seller', 48, '09356963201', 'farnad25@gmail.com', 'email', '{\"amount\": \"2,360,000\", \"buyer_name\": \"خریدار تست\", \"order_number\": \"ORD-20260504-RA7I4R\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:16:03', '2026-05-04 10:15:39', '2026-05-04 10:16:03'),
(230, 'order_placed_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"amount\": \"2,360,000\", \"order_number\": \"ORD-20260504-RA7I4R\", \"listing_title\": \"سکه 0.1 گرمی طلا 18 عیار پارسیان\"}', 'sent', NULL, 0, '2026-05-04 10:16:15', '2026-05-04 10:15:39', '2026-05-04 10:16:15'),
(231, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"2,360,000\", \"order_number\": \"ORD-20260504-RA7I4R\"}', 'sent', NULL, 0, '2026-05-04 10:16:16', '2026-05-04 10:15:39', '2026-05-04 10:16:16'),
(232, 'order_shipped_buyer', 49, '09155060867', 'zb@gmail.com', 'email', '{\"seller_name\": \"فرناد باباپور\", \"order_number\": \"ORD-20260504-RA7I4R\", \"tracking_number\": \"555555\"}', 'sent', NULL, 0, '2026-05-04 10:28:22', '2026-05-04 10:27:14', '2026-05-04 10:28:22'),
(233, 'new_order_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"order_number\": \"ORD-20260504-RA7I4R\", \"tracking_number\": \"555555\"}', 'sent', NULL, 0, '2026-05-04 10:28:23', '2026-05-04 10:27:14', '2026-05-04 10:28:23'),
(234, 'seller_request_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"user_name\": \"خریدار تست دوم\"}', 'sent', NULL, 0, '2026-05-04 10:58:59', '2026-05-04 10:57:27', '2026-05-04 10:58:59'),
(235, 'withdrawal_requested_admin', 44, '09356963201', 'farnad24@vatanmail.ir', 'email', '{\"amount\": \"1,000,000\", \"user_name\": \"فرناد باباپور\"}', 'sent', NULL, 0, '2026-05-04 11:07:37', '2026-05-04 11:07:02', '2026-05-04 11:07:37');

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `event_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `via_database` tinyint(1) NOT NULL DEFAULT '1',
  `via_sms` tinyint(1) NOT NULL DEFAULT '0',
  `via_email` tinyint(1) NOT NULL DEFAULT '0',
  `sms_pattern_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_template` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email_subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_settings`
--

INSERT INTO `notification_settings` (`id`, `event_key`, `event_label`, `recipient`, `via_database`, `via_sms`, `via_email`, `sms_pattern_id`, `sms_template`, `email_subject`, `email_body`, `created_at`, `updated_at`) VALUES
(19, 'order_placed_buyer', 'ثبت سفارش (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(20, 'order_placed_seller', 'سفارش جدید (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:32:05'),
(21, 'order_ready_processing', 'سفارش آماده پردازش (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:32:05'),
(22, 'order_shipped_buyer', 'ارسال سفارش (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(23, 'order_delivered_buyer', 'تحویل سفارش (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(24, 'order_cancelled_buyer', 'لغو سفارش (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:59'),
(25, 'order_cancelled_seller', 'لغو سفارش (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:32:06'),
(26, 'new_bid_seller', 'پیشنهاد جدید (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:59'),
(27, 'outbid_buyer', 'پیشنهاد بالاتر (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(28, 'auction_won_buyer', 'برنده مزایده (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(29, 'auction_ended_seller', 'پایان مزایده (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:59'),
(30, 'listing_approved_seller', 'تایید آگهی (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:32:02'),
(31, 'listing_rejected_seller', 'رد آگهی (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:32:02'),
(32, 'withdrawal_approved', 'تایید درخواست برداشت (کاربر)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(33, 'withdrawal_rejected', 'رد درخواست برداشت (کاربر)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(34, 'seller_approved', 'تایید درخواست فروشندگی (کاربر)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:55'),
(35, 'seller_rejected', 'رد درخواست فروشندگی (کاربر)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-26 19:12:32', '2026-04-29 12:31:59'),
(36, 'withdrawal_requested_admin', 'درخواست برداشت جدید (ادمین)', 'admin', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-28 02:18:41', '2026-04-29 12:31:55'),
(37, 'new_order_admin', 'سفارش جدید (ادمین)', 'admin', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 09:41:01', '2026-04-29 12:31:55'),
(38, 'new_bid_admin', 'پیشنهاد جدید (ادمین)', 'admin', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 09:41:01', '2026-05-03 12:08:55'),
(39, 'new_listing_admin', 'آگهی جدید (ادمین)', 'admin', 1, 0, 1, '234112', NULL, NULL, NULL, '2026-04-29 09:41:01', '2026-05-03 12:08:55'),
(40, 'new_user_admin', 'کاربر جدید (ادمین)', 'admin', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 09:41:01', '2026-04-29 12:31:55'),
(41, 'seller_request_admin', 'درخواست فروشندگی جدید (ادمین)', 'admin', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 10:34:45', '2026-04-29 12:31:55'),
(42, 'auction_deposit_forfeited_buyer', 'ضبط سپرده حراجی (خریدار)', 'buyer', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 17:42:43', '2026-05-03 12:09:00'),
(43, 'auction_deposit_forfeited_seller', 'ضبط سپرده حراجی (فروشنده)', 'seller', 1, 0, 1, '387751', NULL, NULL, NULL, '2026-04-29 17:42:43', '2026-05-03 12:09:03');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_id` bigint UNSIGNED NOT NULL,
  `seller_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cancelled_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancellation_penalty` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cancellation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(15,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `shipping_method_id` bigint UNSIGNED DEFAULT NULL,
  `shipping_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `shipping_city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_state` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_postal_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `payment_released_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `buyer_id`, `seller_id`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_penalty`, `cancellation_reason`, `subtotal`, `shipping_cost`, `total`, `shipping_method_id`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_postal_code`, `shipping_phone`, `tracking_number`, `shipped_at`, `payment_released_at`, `created_at`, `updated_at`) VALUES
(62, 'ORD-69F70C01DAFDC', 49, 48, 'delivered', NULL, NULL, 0.00, NULL, 4000000.00, 80000.00, 4080000.00, 9, 'مشهد حرعاملی 68', 'مشهد', 'خراسان رضوی', '1234567891', '09155060868', '123456789', '2026-05-03 12:21:17', '2026-05-03 12:24:44', '2026-05-03 12:19:05', '2026-05-03 12:24:44'),
(63, 'ORD-20260504-RA7I4R', 49, 48, 'delivered', NULL, NULL, 0.00, NULL, 2310000.00, 50000.00, 2360000.00, 8, 'مشهد', 'مشهد', NULL, '9197985868', '09155060867', '555555', '2026-05-04 10:27:14', '2026-05-04 10:28:40', '2026-05-04 10:15:38', '2026-05-04 10:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `listing_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `price_snapshot` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `listing_id`, `quantity`, `price_snapshot`, `subtotal`, `created_at`) VALUES
(60, 62, 95, 1, 4000000.00, 4000000.00, '2026-05-03 12:19:05'),
(61, 63, 91, 1, 2310000.00, 2310000.00, '2026-05-04 10:15:38');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'login',
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `used` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `phone`, `email`, `code`, `purpose`, `expires_at`, `used`, `created_at`, `updated_at`) VALUES
(57, '09356963201', NULL, '256192', 'register', '2026-04-27 06:39:46', 1, '2026-04-27 10:09:34', '2026-04-27 10:09:46'),
(58, '09155060867', NULL, '542312', 'register', '2026-04-27 13:46:22', 1, '2026-04-27 17:16:05', '2026-04-27 17:16:22'),
(59, '09155060867', NULL, '448842', 'login', '2026-04-28 08:23:35', 1, '2026-04-28 11:53:22', '2026-04-28 11:53:35'),
(60, '09151565600', NULL, '876497', 'phone_verify', '2026-04-28 09:16:15', 1, '2026-04-28 12:45:57', '2026-04-28 12:46:15'),
(61, '09155060867', NULL, '226406', 'login', '2026-04-29 12:58:53', 1, '2026-04-29 16:28:40', '2026-04-29 16:28:53'),
(62, '09356963201', NULL, '170292', 'login', '2026-05-02 13:46:21', 1, '2026-05-02 10:00:25', '2026-05-02 17:16:21'),
(63, '09356963201', NULL, '370135', 'login', '2026-05-02 13:46:35', 1, '2026-05-02 17:16:21', '2026-05-02 17:16:35'),
(64, '09356963201', NULL, '923639', 'login', '2026-05-03 09:57:21', 1, '2026-05-03 13:26:47', '2026-05-03 13:27:21'),
(65, '09356963201', NULL, '387309', 'login', '2026-05-03 10:18:47', 1, '2026-05-03 13:31:50', '2026-05-03 13:48:47'),
(66, '09356963201', NULL, '596610', 'login', '2026-05-03 10:19:06', 1, '2026-05-03 13:48:47', '2026-05-03 13:49:06'),
(67, '09155060867', NULL, '135709', 'login', '2026-05-03 10:19:42', 1, '2026-05-03 13:49:17', '2026-05-03 13:49:42'),
(68, '09155060867', NULL, '590430', 'login', '2026-05-04 05:20:52', 1, '2026-05-04 08:50:37', '2026-05-04 08:50:52'),
(69, '09356963201', NULL, '223254', 'login', '2026-05-06 12:26:49', 1, '2026-05-06 15:56:37', '2026-05-06 15:56:49'),
(70, '09356963201', NULL, '438162', 'login', '2026-05-07 08:59:57', 1, '2026-05-07 12:29:42', '2026-05-07 12:29:57'),
(71, '09356963201', NULL, '702753', 'login', '2026-05-07 09:01:57', 1, '2026-05-07 12:31:00', '2026-05-07 12:31:57'),
(72, '09356963201', NULL, '996029', 'login', '2026-05-09 15:29:35', 1, '2026-05-07 12:31:57', '2026-05-09 18:59:35'),
(73, '09356963201', NULL, '773801', 'login', '2026-05-09 15:29:53', 1, '2026-05-09 18:59:35', '2026-05-09 18:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('published','draft') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(4, 'قوانین و مقررات', 'terms', '<h2>قوانین و مقررات حراجینو</h2>\r\n<p>لطفاً قبل از استفاده از خدمات حراجینو، این قوانین را به دقت مطالعه فرمایید.</p>\r\n<h3>۱. شرایط عضویت</h3>\r\n<p>کاربران باید حداقل ۱۸ سال سن داشته باشند. اطلاعات ثبت‌نام باید صحیح و کامل باشد.</p>\r\n<h3>۲. قوانین مزایده</h3>\r\n<p>هر پیشنهاد قیمت پس از ثبت غیرقابل لغو است. برنده مزایده موظف است ظرف ۲۴ ساعت نسبت به پرداخت اقدام نماید.</p>\r\n<h3>۳. سپرده شرکت در مزایده</h3>\r\n<p>برای شرکت در مزایده، پرداخت سپرده الزامی است. سپرده بازندگان پس از پایان مزایده آزاد می‌شود.</p>\r\n<h3>۴. مسئولیت‌ها</h3>\r\n<p>حراجینو صرفاً بستر برگزاری مزایده را فراهم می‌کند و مسئولیت کیفیت کالا بر عهده فروشنده است.</p>\r\n<h3>۵. تغییر قوانین</h3>\r\n<p>حراجینو حق تغییر این قوانین را در هر زمان برای خود محفوظ می‌دارد.</p>', NULL, NULL, 'published', '2026-04-26 09:56:19', '2026-04-26 09:56:19'),
(6, 'درباره ما', 'page-1778753449', '<p>در این صفحه محتوای درباره ما قرار می گیرد</p>', NULL, NULL, 'published', '2026-05-14 13:40:49', '2026-05-14 13:40:49'),
(7, 'تماس با ما', 'page-1778753491', '<p>در این صفحه محتوای تماس با ما و فرم تماس به صورت HTML در صورت نیاز میتونید قرار بدید</p>', NULL, NULL, 'published', '2026-05-14 13:41:31', '2026-05-14 13:41:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `sandbox_mode` tinyint(1) NOT NULL DEFAULT '0',
  `credentials` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `payment_gateways`
--

INSERT INTO `payment_gateways` (`id`, `name`, `display_name`, `is_active`, `sandbox_mode`, `credentials`, `sort_order`, `created_at`, `updated_at`) VALUES
(12, 'zarinpal', 'زرین‌پال', 1, 0, '{\"merchant_id\":null}', 1, '2026-04-26 13:18:39', '2026-05-14 13:42:00'),
(13, 'zibal', 'زیبال', 1, 0, '{\"merchant_id\":\"zibal\"}', 2, '2026-04-26 13:18:39', '2026-04-27 13:20:49'),
(14, 'vandar', 'وندار', 1, 0, '{\"api_key\":\"\"}', 3, '2026-04-26 13:18:39', '2026-05-14 13:42:15'),
(15, 'payping', 'پی‌پینگ', 1, 0, '{\"api_key\":\"244242-1\"}', 4, '2026-04-26 13:18:39', '2026-05-14 13:41:49');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seller_reviews`
--

CREATE TABLE `seller_reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `seller_id` bigint UNSIGNED NOT NULL,
  `buyer_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint NOT NULL COMMENT '1-5 stars',
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_reviews`
--

INSERT INTO `seller_reviews` (`id`, `seller_id`, `buyer_id`, `order_id`, `rating`, `comment`, `status`, `approved_at`, `approved_by`, `created_at`, `updated_at`) VALUES
(12, 48, 49, 62, 4, 'خرید عالی بود', 'approved', '2026-05-03 12:26:44', 44, '2026-05-03 12:24:56', '2026-05-03 12:26:44'),
(13, 48, 49, 63, 5, 'خرید عالی بود', 'pending', NULL, NULL, '2026-05-04 10:28:56', '2026-05-04 10:28:56');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_methods`
--

CREATE TABLE `shipping_methods` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `base_cost` decimal(10,2) NOT NULL,
  `estimated_days` tinyint UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_methods`
--

INSERT INTO `shipping_methods` (`id`, `name`, `description`, `base_cost`, `estimated_days`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(6, 'بدون نیاز به ارسال', NULL, 0.00, 1, 1, 44, '2026-04-27 11:15:29', '2026-05-03 12:28:34'),
(7, 'ارسال با پیک', NULL, 50000.00, 1, 1, 44, '2026-04-29 14:41:13', '2026-05-03 12:28:23'),
(8, 'ارسال با پست', NULL, 50000.00, 6, 1, 44, '2026-04-29 14:49:42', '2026-05-02 17:22:52'),
(9, 'ارسال با تیپاکس', NULL, 40000.00, 8, 1, 44, '2026-04-29 14:55:50', '2026-05-02 17:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `type`, `description`, `created_at`, `updated_at`) VALUES
(88, 'require_seller_approval', '1', 'boolean', NULL, NULL, NULL),
(89, 'require_listing_approval', '0', 'boolean', NULL, NULL, '2026-05-03 11:32:40'),
(90, 'deposit_type', 'percentage', 'string', NULL, NULL, NULL),
(91, 'deposit_percentage', '20', 'decimal', NULL, NULL, '2026-04-26 20:17:41'),
(92, 'deposit_fixed_amount', '100000', 'integer', NULL, NULL, NULL),
(93, 'commission_type', 'category', 'string', NULL, NULL, '2026-04-26 20:19:36'),
(94, 'commission_percentage', '10', 'decimal', NULL, NULL, '2026-04-28 21:01:43'),
(95, 'commission_fixed_amount', '0', 'integer', NULL, NULL, NULL),
(96, 'commission_payer', 'seller', 'string', NULL, NULL, '2026-04-29 12:46:35'),
(97, 'commission_split_percentage', '50', 'decimal', NULL, NULL, NULL),
(98, 'wallet_min_deposit', '10000', 'integer', NULL, NULL, '2026-04-28 12:47:21'),
(99, 'wallet_max_deposit', '100000000', 'integer', NULL, NULL, NULL),
(100, 'wallet_min_withdraw', '50000', 'integer', NULL, NULL, NULL),
(101, 'wallet_charge_tax', '10', 'decimal', NULL, NULL, '2026-04-29 14:38:13'),
(102, 'auction_finalize_deadline_hours', '2', 'string', NULL, NULL, '2026-04-29 13:59:09'),
(103, 'default_bid_increment', '10000', 'integer', NULL, NULL, NULL),
(104, 'otp_enabled', '1', 'boolean', NULL, NULL, '2026-04-28 12:43:01'),
(105, 'require_user_verification', '1', 'boolean', NULL, NULL, NULL),
(106, 'loser_fee_enabled', '1', 'boolean', NULL, NULL, '2026-04-29 12:46:52'),
(107, 'loser_fee_percentage', '50', 'decimal', NULL, NULL, '2026-04-29 12:46:52'),
(108, 'forfeit_to_site_percentage', '50', 'decimal', NULL, NULL, '2026-04-29 14:20:24'),
(109, 'order_cancellation_penalty_type', 'percentage', 'string', NULL, NULL, NULL),
(110, 'order_cancellation_penalty_value', '10', 'decimal', NULL, NULL, NULL),
(111, 'order_test_period_days', '2', 'integer', NULL, NULL, '2026-04-30 08:39:34'),
(112, 'site_name', 'حراجیو', 'string', NULL, NULL, '2026-05-14 13:25:10'),
(113, 'site_tagline', 'پلتفرم مزایده آنلاین', 'string', NULL, NULL, NULL),
(114, 'site_description', 'اولین پلتفرم برگزاری مزایدات آنلاین در ایران', 'string', NULL, NULL, NULL),
(115, 'site_icon', 'gavel', 'string', NULL, NULL, NULL),
(116, 'color_primary', '#c92626', 'string', NULL, NULL, '2026-05-02 23:31:55'),
(117, 'color_primary_hover', '#181616', 'string', NULL, NULL, '2026-05-03 10:49:51'),
(118, 'color_secondary', '#003385', 'string', NULL, NULL, '2026-05-03 10:51:09'),
(119, 'color_bg', '#fafafa', 'string', NULL, NULL, '2026-05-02 23:25:25'),
(120, 'color_text', '#0d121b', 'string', NULL, NULL, NULL),
(121, 'theme_dashboard_logo_text', 'حراجیو', 'string', NULL, NULL, '2026-05-14 13:25:54'),
(122, 'theme_dashboard_logo_icon', 'gavel', 'string', NULL, NULL, NULL),
(123, 'theme_header_logo_text', 'حراجیو', 'string', NULL, NULL, '2026-05-14 13:25:27'),
(124, 'theme_header_logo_icon', 'chevron_left', 'string', NULL, NULL, '2026-04-29 22:48:19'),
(125, 'theme_footer_logo_text', 'حراجیو', 'string', NULL, NULL, '2026-05-14 13:25:47'),
(126, 'theme_footer_logo_icon', 'gavel', 'string', NULL, NULL, NULL),
(127, 'theme_footer_description', 'اسکریپت حراجیو تنها یک قالب ظاهری نیست؛ بلکه یک “موتور تجارت الکترونیک” آماده است. اگر قصد دارید پلتفرمی مشابه eBay، ایسام یا بازارهای تخصصی مزایده خودرو، طلا، عتیقه‌جات و کالاهای دیجیتال راه‌اندازی کنید، حراجینو با ترکیب منطق “فروشگاه + کیف پول + مزایده”، مسیر توسعه کسب‌وکار شما را هموار می کند.', 'string', NULL, NULL, '2026-05-14 13:25:47'),
(136, 'theme_footer_bottom_links', '[{\"label\":\"حریم خصوصی\",\"url\":\"#\"},{\"label\":\"شرایط استفاده\",\"url\":\"#\"}]', 'json', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(137, 'theme_footer_columns', '[{\"title\":\"دسترسی سریع\",\"links\":[{\"label\":\"خانه\",\"url\":\"\\/\"},{\"label\":\"داشبورد\",\"url\":null},{\"label\":\"حراجی ها\",\"url\":null}]},{\"title\":\"راهنمای مشتریان\",\"links\":[{\"label\":\"قوانین\",\"url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/page\\/terms\"},{\"label\":\"پرسش‌های متداول\",\"url\":null},{\"label\":\"پشتیبانی\",\"url\":null}]}]', 'json', NULL, '2026-04-26 09:58:34', '2026-04-29 22:51:54'),
(138, 'theme_header_logo_size', '45', 'string', NULL, '2026-04-26 09:58:34', '2026-04-29 22:38:50'),
(139, 'theme_header_bg', '#ffffff', 'string', NULL, '2026-04-26 09:58:34', '2026-04-29 22:41:25'),
(140, 'theme_header_text_color', '#1c1c1c', 'string', NULL, '2026-04-26 09:58:34', '2026-04-30 09:00:14'),
(141, 'theme_header_height', '80', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(142, 'theme_header_sticky', '1', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(143, 'theme_header_show_search', '1', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(144, 'theme_header_show_cats', '1', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(145, 'theme_header_show_discount', '1', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(146, 'theme_header_discount_text', 'حراجی های داغ!', 'string', NULL, '2026-04-26 09:58:34', '2026-04-29 22:41:25'),
(147, 'theme_header_discount_url', '', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(148, 'theme_footer_logo_size', '32', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(149, 'theme_footer_copyright', 'تمامی حقوق این وبسایت محفوظ است © ۱۴۰۴', 'string', NULL, '2026-04-26 09:58:34', '2026-04-29 22:49:57'),
(150, 'theme_footer_show', '1', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(151, 'theme_footer_bg', '#ffffff', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(152, 'theme_footer_text_color', '#6b7280', 'string', NULL, '2026-04-26 09:58:34', '2026-04-29 22:51:54'),
(153, 'theme_footer_trust_html', '', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(154, 'theme_dashboard_sidebar_bg', '#ffffff', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(155, 'theme_dashboard_primary', '#3b82f6', 'string', NULL, '2026-04-26 09:58:34', '2026-04-26 09:58:34'),
(156, 'site_logo', 'site/aH00EsVDZJbxohhfUGZI84g0jDXlC1VYiyeYbxYr.png', 'string', NULL, '2026-04-26 10:04:12', '2026-04-29 22:45:08'),
(157, 'site_favicon', 'site/vW2PJLYUv5apIZrXfYFwfx2jUbv2sZonzXpz0T6H.png', 'string', NULL, '2026-04-26 20:16:55', '2026-04-30 12:27:36'),
(158, 'site_email', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(159, 'site_phone', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(160, 'site_address', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(161, 'footer_text', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(162, 'social_instagram', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(163, 'social_telegram', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(164, 'social_whatsapp', '', 'string', NULL, '2026-04-26 20:17:01', '2026-04-26 20:17:01'),
(165, 'force_auction_duration', '1', 'boolean', NULL, '2026-04-26 20:17:59', '2026-05-02 22:31:54'),
(166, 'auction_duration_days', '30', 'integer', NULL, '2026-04-26 20:17:59', '2026-05-02 22:31:54'),
(167, 'default_show_before_start', '1', 'boolean', NULL, '2026-04-26 22:11:10', '2026-05-03 11:32:40'),
(168, 'cancellation_penalty_site_percentage', '100', 'decimal', NULL, NULL, '2026-04-30 08:39:23'),
(169, 'admin_test_phone', '09350000201', 'string', 'شماره موبایل ادمین برای دریافت پیامک تست', '2026-04-29 08:44:54', '2026-05-04 11:19:01'),
(170, 'admin_test_email', 'farnad24@vatanmail.ir', 'string', 'ایمیل ادمین برای دریافت ایمیل تست', '2026-04-29 08:44:54', '2026-04-29 11:03:36'),
(171, 'theme_header_logo', 'theme/CZK5bHJZEYXUgwCWYGpiLIIIZbhm9wu6qCyWJ5Q1.png', 'string', NULL, '2026-04-29 22:35:59', '2026-04-29 22:43:52'),
(172, 'theme_header_nav_links', '[{\"label\":\"قوانین حراجی\",\"url\":\"https:\\/\\/harajino.farnadtech.com\\/public\\/page\\/terms\",\"icon\":\"chevron_left\",\"children\":[{\"label\":\"قوانین خریدار\",\"url\":\"#\",\"icon\":\"chevron_left\",\"children\":[{\"label\":\"قوانین شرکت در مزایده\",\"url\":\"#\",\"icon\":\"chevron_left\"},{\"label\":\"قوانین پرداخت\",\"url\":\"#\",\"icon\":\"chevron_left\"}]}]},{\"label\":\"درباره ما\",\"url\":\"#\",\"icon\":\"chevron_left\",\"children\":[]},{\"label\":\"تماس با ما\",\"url\":\"#\",\"icon\":\"chevron_left\",\"children\":[]}]', 'json', NULL, '2026-04-29 22:48:19', '2026-05-02 09:35:43'),
(173, 'theme_footer_logo', 'theme/gxm8U6o508nxchkC8fx3rlgqcD1cOfvWWBWJF900.png', 'string', NULL, '2026-04-29 22:49:57', '2026-04-29 22:49:57'),
(174, 'theme_footer_social', '[{\"image\":\"theme\\/social\\/GdKhR6gpG53sWUmfFIv1wF2JoOfhuZPjZllGqpM1.jpg\",\"label\":\"تلگرام\",\"url\":\"#\"},{\"image\":\"theme\\/social\\/CoYs0i9caia3rrHT48dgLsVSpv8MI1y39p9IQW67.png\",\"label\":\"اینستاگرام\",\"url\":\"#\"}]', 'json', NULL, '2026-04-29 22:51:54', '2026-05-03 17:17:18'),
(175, 'theme_footer_trust_image', 'theme/SCHneeNKe0sNKoB0OCKLChdHAO2ExV1zScAL8Uf0.png', 'string', NULL, '2026-04-29 22:52:17', '2026-04-29 23:02:07'),
(176, 'theme_dashboard_logo', 'theme/kHE4JucN3swfqn5EtsNVkVGJfqvgHRq988xjZQ0H.png', 'string', NULL, '2026-04-29 23:05:16', '2026-04-29 23:05:16'),
(177, 'suspension_grace_hours', '1', 'string', NULL, '2026-04-30 09:47:37', '2026-04-30 09:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `sms_providers`
--

CREATE TABLE `sms_providers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `config` json NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sms_providers`
--

INSERT INTO `sms_providers` (`id`, `name`, `display_name`, `config`, `is_active`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 'melipayamak', 'ملی پیامک', '{\"api_key\": \"000000\", \"body_id\": \"387751\", \"password\": null, \"username\": \"00000\", \"from_number\": null}', 0, 0, '2026-05-02 08:45:30', '2026-05-14 13:42:36'),
(2, 'smsir', 'SMS.ir', '{\"api_key\": \"00000\", \"line_number\": null, \"template_id\": \"713137\", \"otp_param_name\": \"OTP\"}', 1, 1, '2026-05-02 08:45:44', '2026-05-14 13:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `store_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Display name of the store',
  `pending_store_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_name_change_requested_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Unique URL-friendly identifier for storefront',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Store description (max 1000 characters)',
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path to banner image (1920x400px recommended)',
  `logo_image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path to logo image (300x300px recommended)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Whether the store is active and visible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `user_id`, `store_name`, `pending_store_name`, `store_name_change_requested_at`, `slug`, `description`, `address`, `phone`, `email`, `banner_image`, `logo_image`, `is_active`, `created_at`, `updated_at`) VALUES
(10, 46, 'فروشگاه نمایشی', NULL, NULL, 'demo-store', 'این یک فروشگاه نمایشی است.', NULL, NULL, NULL, NULL, NULL, 1, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(11, 48, 'حراج کده', NULL, NULL, 'hrag-kdh', 'فروشگاه حراج کده مرجع بهترین حراج های ناب و بی نظیر', NULL, NULL, NULL, 'stores/banners/dXJf2SoRy4AUbgetCHjpNkK7oDUCbie6BmKCgly0.webp', 'stores/logos/yCyu0lBCMPIKdZQjBncnW6bNIjGvoGaboNOTU5PV.png', 1, '2026-04-27 10:24:13', '2026-05-06 11:08:28');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` bigint UNSIGNED NOT NULL,
  `recipient_id` bigint UNSIGNED DEFAULT NULL,
  `listing_id` bigint UNSIGNED DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('buyer_to_seller','buyer_to_admin','seller_to_buyer','seller_to_admin','admin_to_buyer','admin_to_seller') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('open','answered','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `priority` enum('low','normal','high') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `last_reply_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `creator_id`, `recipient_id`, `listing_id`, `subject`, `type`, `status`, `priority`, `last_reply_at`, `created_at`, `updated_at`) VALUES
(4, 'TKT-C0B128DF', 48, NULL, NULL, 'قلثقثل', 'seller_to_admin', 'answered', 'high', '2026-04-28 10:35:01', '2026-04-28 10:34:43', '2026-04-28 10:35:01'),
(5, 'TKT-DF697F7E', 49, 48, 95, 'نبودن راهنما', 'buyer_to_seller', 'answered', 'high', '2026-05-04 08:57:39', '2026-05-04 08:56:14', '2026-05-04 08:57:39'),
(6, 'TKT-E189B3F5', 49, NULL, NULL, 'شارژ نشدن حساب', 'buyer_to_admin', 'open', 'normal', '2026-05-04 08:56:48', '2026-05-04 08:56:48', '2026-05-04 08:56:48');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_messages`
--

CREATE TABLE `ticket_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_messages`
--

INSERT INTO `ticket_messages` (`id`, `ticket_id`, `user_id`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(6, 4, 48, 'لقثلقثل', 1, '2026-04-28 10:34:43', '2026-04-28 10:34:59'),
(7, 4, 44, 'قلقثلق', 1, '2026-04-28 10:35:01', '2026-04-28 10:35:01'),
(8, 5, 49, 'سلام وقت بخیر جسارتا همراه اغلام ارسالی دفترچه راهنما رو چرا ارسال نکردید؟', 1, '2026-05-04 08:56:14', '2026-05-04 08:57:16'),
(9, 6, 49, 'سلام وقت بخیر چرا حساب من شارژ نشده؟', 1, '2026-05-04 08:56:48', '2026-05-06 11:12:01'),
(10, 5, 48, 'سلام از اول در محصول موجود نبوده متاسفانه', 1, '2026-05-04 08:57:39', '2026-05-04 08:57:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Unique username for storefront URL',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('buyer','seller','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buyer',
  `is_site_account` tinyint(1) NOT NULL DEFAULT '0',
  `is_demo` tinyint(1) NOT NULL DEFAULT '0',
  `seller_status` enum('none','pending','active','suspended','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `seller_requested_at` timestamp NULL DEFAULT NULL,
  `seller_approved_at` timestamp NULL DEFAULT NULL,
  `seller_rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seller_request_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `seller_rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `seller_rating_count` int UNSIGNED NOT NULL DEFAULT '0',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `avatar`, `bio`, `username`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `role`, `is_site_account`, `is_demo`, `seller_status`, `seller_requested_at`, `seller_approved_at`, `seller_rejection_reason`, `seller_request_data`, `seller_rating`, `seller_rating_count`, `remember_token`, `created_at`, `updated_at`) VALUES
(44, 'ادمین فرناد', NULL, NULL, NULL, 'farnad24@gmail.com', NULL, '2026-04-26 09:56:19', NULL, '$2y$10$tfpP4/JvIxjRKHcdPrF9FeCQd2Ckx.Sqmf2pUCBgGjz1Yitbuym/W', 'admin', 0, 0, 'none', NULL, NULL, NULL, NULL, 0.00, 0, NULL, '2026-04-26 09:56:19', '2026-04-26 09:56:19'),
(45, 'ادمین نمایشی', NULL, NULL, 'admin_demo', 'admin@demo.com', NULL, '2026-04-26 13:18:39', NULL, '$2y$10$YtFs39Morkgp86G1PRVFAuaeZy13blowP1Vo8r3xi6eTzepKxAkmW', 'admin', 0, 1, 'none', NULL, NULL, NULL, NULL, 0.00, 0, NULL, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(46, 'فروشنده نمایشی', NULL, NULL, 'seller_demo', 'seller@demo.com', NULL, '2026-04-26 13:18:39', NULL, '$2y$10$KnfLgtaO5MEP0MDJZMfUYuIwqm0pD5hTazverS.czj77UlQgzZLCK', 'seller', 0, 1, 'active', NULL, NULL, NULL, NULL, 0.00, 0, NULL, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(47, 'خریدار نمایشی', NULL, NULL, 'buyer_demo', 'buyer@demo.com', NULL, '2026-04-26 13:18:39', NULL, '$2y$10$0M3z/JKYhIBokAcO5ByN.OHPrByBSh3eZT2goNNyzEmi2nQVHzbr2', 'buyer', 0, 1, 'none', NULL, NULL, NULL, NULL, 0.00, 0, NULL, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(48, 'فرناد باباپور', 'avatars/69f604a857944.jpg', NULL, NULL, 'farnad25@gmail.com', '09356963201', '2026-04-30 12:28:50', '2026-04-27 10:09:46', '$2y$10$q89c8ujtKdVfKsYHnZdiGOi5/MAjfom0335cc0YniXgAuPP5L89QC', 'seller', 0, 1, 'active', '2026-04-27 10:18:01', '2026-04-27 10:24:13', NULL, '{\"store_name\":\"\\u062d\\u0631\\u0627\\u062c \\u06a9\\u062f\\u0647\",\"store_description\":\"\\u0641\\u0631\\u0648\\u0634\\u06af\\u0627\\u0647 \\u062d\\u0631\\u0627\\u062c \\u06a9\\u062f\\u0647 \\u0645\\u0631\\u062c\\u0639 \\u0628\\u0647\\u062a\\u0631\\u06cc\\u0646 \\u062d\\u0631\\u0627\\u062c \\u0647\\u0627\\u06cc \\u0646\\u0627\\u0628 \\u0648 \\u0628\\u06cc \\u0646\\u0638\\u06cc\\u0631\",\"phone\":\"09356963201\",\"address\":null,\"national_id\":\"0925331139\",\"bank_account\":\"123456789\",\"bank_name\":\"\\u0645\\u0644\\u06cc\"}', 4.00, 1, '1AtyJJw3ysk67pemyD6sB2fp0MsZuCAbF4CRsCQPp4hFSJy9kkG2N17WzQ21', '2026-04-27 10:09:46', '2026-05-07 09:27:18'),
(49, 'خریدار تست', 'avatars/69f707c19adca.jpg', NULL, NULL, 'zb@gmail.com', '09155060867', '2026-04-29 18:03:27', '2026-04-27 17:16:22', '$2y$10$zDROGdEml2xBz6q2mx6yWeZpEqSnUVOo.HPYV7Wg3Zmbw/xEHKGPW', 'buyer', 0, 1, 'rejected', '2026-05-03 13:49:59', NULL, 'کاربر گرامی درخواست فروشندگی شما به دلیل وارد نکردن اطلاعات صحیح رد شد.', '{\"store_name\":\"\\u062a\\u0633\\u062a\",\"store_description\":\"\\u062a\\u0633\\u062a \\u0641\\u0631\\u0648\\u0634\\u06af\\u0627\\u0647\",\"phone\":\"09105009522\",\"address\":\"\\u06cc\\u0631\\u0633\\u0631\\u06cc\\u0633\\u0631\\u0633\",\"national_id\":\"0925331138\",\"bank_account\":\"\\u06cc\\u0631\\u0633\\u0631\\u06cc\\u0633\\u0631\\u0631\\u06cc\\u0633\\u0631\\u06cc\\u0633\",\"bank_name\":\"\\u0633\\u06cc\\u0631\\u0631\\u06cc\\u0633\"}', 0.00, 0, 'pZciSFrJuJOEAm46O0EbIjuUHMwkavBehRQXgvAlE3KvjURsxpXRmhe7SwPn', '2026-04-27 17:16:22', '2026-05-03 13:51:34'),
(50, 'خریدار تست دوم', NULL, NULL, NULL, 'moka1001@gmail.com', '09151565600', '2026-04-30 12:28:51', '2026-04-28 12:46:15', '$2y$10$JJWKYeZz1tWCY.XlWM4b5uQjce7Onvin/KUPM712GQHvn5hGANjTK', 'buyer', 0, 0, 'pending', '2026-05-04 10:57:27', NULL, NULL, '{\"store_name\":\"\\u062d\\u0631\\u0627\\u062c\\u06cc \\u0645\\u062d\\u0645\\u062f\",\"store_description\":\"\\u0628\\u0647\\u062a\\u0631\\u06cc\\u0646 \\u062d\\u0631\\u0627\\u062c\\u06cc \\u0647\\u0627 \\u0627\\u06cc\\u0646\\u062c\\u0627\\u0633\\u062a\",\"phone\":\"09356963201\",\"address\":\"\\u0645\\u0634\\u0647\\u062f\",\"national_id\":\"0925332256\",\"bank_account\":\"IR46646\",\"bank_name\":\"\\u0645\\u0644\\u06cc\"}', 0.00, 0, NULL, '2026-04-28 12:42:47', '2026-05-04 10:57:27'),
(51, 'سایت', NULL, NULL, NULL, 'site@system.local', NULL, '2026-04-28 13:59:39', NULL, '$2y$10$X40UdVMX8/PgtEYoUWe0DeLOVMdmVM7S8xzU7rcd.zhBpBwvxXzPK', 'admin', 1, 0, 'none', NULL, NULL, NULL, NULL, 0.00, 0, NULL, '2026-04-28 13:59:39', '2026-04-28 13:59:39');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Available balance',
  `frozen` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Frozen balance for auction deposits',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `frozen`, `created_at`, `updated_at`) VALUES
(32, 46, 5000000.00, 0.00, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(33, 47, 10000000.00, 0.00, '2026-04-26 13:18:39', '2026-04-26 13:18:39'),
(34, 44, 0.00, 0.00, '2026-04-26 23:36:40', '2026-04-28 14:55:57'),
(35, 48, 6204240.00, 0.00, '2026-04-27 10:09:46', '2026-05-04 10:28:40'),
(36, 49, 84269500.00, 300000.00, '2026-04-27 17:16:22', '2026-05-04 10:28:40'),
(37, 50, 1252901.00, 300000.00, '2026-04-28 12:42:47', '2026-05-04 10:08:47'),
(38, 51, 978560.00, 0.00, '2026-04-28 13:59:39', '2026-05-04 10:28:40'),
(39, 45, 0.00, 0.00, '2026-04-28 14:07:59', '2026-04-28 14:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `wallet_id` bigint UNSIGNED NOT NULL,
  `type` enum('deposit','withdrawal','freeze_deposit','release_deposit','deduct_frozen','transfer_in','transfer_out','forfeit','purchase','refund','auction_payment','order_cancellation_penalty','order_cancellation_penalty_revenue','unfreeze_refund') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `tax_amount` decimal(15,0) NOT NULL DEFAULT '0',
  `final_amount` decimal(15,0) NOT NULL,
  `gateway` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `balance_before` decimal(15,2) NOT NULL,
  `balance_after` decimal(15,2) NOT NULL,
  `frozen_before` decimal(15,2) NOT NULL,
  `frozen_after` decimal(15,2) NOT NULL,
  `reference_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `user_id`, `wallet_id`, `type`, `amount`, `tax_amount`, `final_amount`, `gateway`, `transaction_id`, `balance_before`, `balance_after`, `frozen_before`, `frozen_after`, `reference_type`, `reference_id`, `status`, `description`, `created_at`) VALUES
(407, 48, 35, 'deposit', 100000.00, 9000, 109000, 'zibal', NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-27 09:51:40'),
(408, 48, 35, 'deposit', 10000.00, 900, 10900, 'zarinpal', 'S000000000000000000000000000000ne8er', 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-04-27 09:51:52'),
(409, 48, 35, 'deposit', 10000.00, 900, 10900, 'zibal', NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-27 09:53:35'),
(410, 48, 35, 'deposit', 10000.00, 900, 10900, 'zibal', NULL, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-27 10:34:53'),
(411, 48, 35, 'deposit', 10000.00, 900, 10900, 'zibal', '4557838789', 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-27 10:44:27'),
(412, 48, 35, 'deposit', 100000.00, 9000, 109000, 'zibal', '4557841093', 0.00, 100000.00, 0.00, 0.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-27 10:45:56'),
(413, 48, 35, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 100000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-27 11:12:27'),
(414, 49, 36, 'deposit', 500000.00, 45000, 545000, 'zarinpal', 'S000000000000000000000000000000wlnzx', 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-04-27 13:54:15'),
(415, 49, 36, 'deposit', 50000.00, 4500, 54500, 'zarinpal', 'S000000000000000000000000000000zrlz7', 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-04-27 13:54:37'),
(416, 49, 36, 'deposit', 50000.00, 4500, 54500, 'zarinpal', 'S0000000000000000000000000000001l78l', 0.00, 50000.00, 0.00, 0.00, NULL, 7753901, 'completed', 'شارژ کیف پول', '2026-04-27 13:54:51'),
(417, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 54, 'completed', 'بلاک سپرده حراجی: حراجی تست', '2026-04-27 13:56:56'),
(418, 48, 35, 'deposit', 10000.00, 900, 10900, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:07:27'),
(419, 48, 35, 'deposit', 10000.00, 900, 10900, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:14:24'),
(420, 48, 35, 'deposit', 10000.00, 900, 10900, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:26:06'),
(421, 48, 35, 'deposit', 10000.00, 900, 10900, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:32:17'),
(422, 48, 35, 'deposit', 1000.00, 90, 1090, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:35:25'),
(423, 48, 35, 'deposit', 1000.00, 90, 1090, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:36:00'),
(424, 48, 35, 'deposit', 1000.00, 90, 1090, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:45:46'),
(425, 48, 35, 'deposit', 1000.00, 90, 1090, 'payping', NULL, 50000.00, 50000.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 06:46:48'),
(426, 50, 37, 'deposit', 10000.00, 900, 10900, 'zibal', '4559235456', 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-04-28 09:17:53'),
(427, 50, 37, 'deposit', 200000.00, 18000, 218000, 'zibal', '4559236101', 0.00, 200000.00, 0.00, 0.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-28 09:18:07'),
(428, 50, 37, 'freeze_deposit', 1000.00, 0, 1000, NULL, NULL, 200000.00, 199000.00, 0.00, 1000.00, 'App\\Models\\Listing', 55, 'completed', 'بلاک سپرده حراجی: یرسیرس', '2026-04-28 09:32:40'),
(429, 49, 36, 'freeze_deposit', 1000.00, 0, 1000, NULL, NULL, 46000.00, 45000.00, 4000.00, 5000.00, 'App\\Models\\Listing', 55, 'completed', 'بلاک سپرده حراجی: یرسیرس', '2026-04-28 09:33:08'),
(430, 50, 37, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 199000.00, 200000.00, 1000.00, 0.00, 'App\\Models\\Listing', 55, 'completed', 'آزادسازی سپرده برای خرید فوری: یرسیرس', '2026-04-28 09:34:19'),
(431, 50, 37, 'freeze_deposit', 120000.00, 0, 120000, NULL, NULL, 200000.00, 80000.00, 0.00, 120000.00, 'App\\Models\\Listing', 55, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: یرسیرس', '2026-04-28 09:34:19'),
(432, 50, 37, 'withdrawal', 120000.00, 0, 120000, NULL, NULL, 80000.00, 80000.00, 120000.00, 0.00, 'App\\Models\\Order', 34, 'completed', 'پرداخت سفارش #ORD-69F07F1B5DD2C', '2026-04-28 09:37:48'),
(433, 48, 35, 'deposit', 114000.00, 0, 114000, NULL, NULL, 50000.00, 164000.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F07F1B5DD2C', '2026-04-28 09:37:48'),
(434, 51, 38, 'deposit', 6000.00, 0, 6000, NULL, NULL, 0.00, 6000.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F07F1B5DD2C (اصلاح دستی)', '2026-04-28 10:48:13'),
(435, 49, 36, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 45000.00, 46000.00, 5000.00, 4000.00, 'App\\Models\\Listing', 55, 'completed', 'آزادسازی سپرده مزایده: یرسیرس', '2026-04-28 10:58:57'),
(436, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 80000.00, 76000.00, 0.00, 4000.00, 'App\\Models\\Listing', 56, 'completed', 'بلاک سپرده حراجی: تست 25', '2026-04-28 11:11:32'),
(437, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 76000.00, 80000.00, 4000.00, 0.00, 'App\\Models\\Listing', 56, 'completed', 'آزادسازی سپرده برای خرید فوری: تست 25', '2026-04-28 11:12:46'),
(438, 50, 37, 'freeze_deposit', 70000.00, 0, 70000, NULL, NULL, 80000.00, 10000.00, 0.00, 70000.00, 'App\\Models\\Listing', 56, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: تست 25', '2026-04-28 11:12:46'),
(439, 50, 37, 'order_cancellation_penalty', -7000.00, 0, -7000, NULL, NULL, 10000.00, 3000.00, 70000.00, 70000.00, 'App\\Models\\Order', 35, 'completed', 'جریمه لغو سفارش #ORD-69F0962E37879', '2026-04-28 11:14:46'),
(440, 51, 38, 'order_cancellation_penalty_revenue', 7000.00, 0, 7000, NULL, NULL, 0.00, 7000.00, 0.00, 0.00, 'App\\Models\\Order', 35, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F0962E37879', '2026-04-28 11:14:46'),
(441, 50, 37, 'unfreeze_refund', 70000.00, 0, 70000, NULL, NULL, 3000.00, 73000.00, 70000.00, 0.00, 'App\\Models\\Order', 35, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F0962E37879', '2026-04-28 11:14:46'),
(442, 48, 35, 'deposit', 1400.00, 0, 1400, NULL, NULL, 164000.00, 165400.00, 0.00, 0.00, 'App\\Models\\Order', 35, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F0962E37879 (اصلاح دستی)', '2026-04-28 11:38:33'),
(443, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 42000.00, 4000.00, 8000.00, 'App\\Models\\Listing', 57, 'completed', 'بلاک سپرده حراجی: 33', '2026-04-28 17:40:49'),
(444, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 73000.00, 69000.00, 0.00, 4000.00, 'App\\Models\\Listing', 57, 'completed', 'بلاک سپرده حراجی: 33', '2026-04-28 17:42:52'),
(445, 50, 37, 'deposit', 100000.00, 9000, 109000, 'zibal', '4559978063', 69000.00, 169000.00, 4000.00, 4000.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-28 17:44:53'),
(446, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 169000.00, 173000.00, 4000.00, 0.00, 'App\\Models\\Listing', 57, 'completed', 'آزادسازی سپرده برای خرید فوری: 33', '2026-04-28 17:45:28'),
(447, 50, 37, 'freeze_deposit', 80000.00, 0, 80000, NULL, NULL, 173000.00, 93000.00, 0.00, 80000.00, 'App\\Models\\Listing', 57, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 33', '2026-04-28 17:45:28'),
(448, 50, 37, 'order_cancellation_penalty', -8000.00, 0, -8000, NULL, NULL, 93000.00, 85000.00, 80000.00, 80000.00, 'App\\Models\\Order', 36, 'completed', 'جریمه لغو سفارش #ORD-69F0F2385E5A9', '2026-04-28 17:48:13'),
(449, 51, 38, 'order_cancellation_penalty_revenue', 8000.00, 0, 8000, NULL, NULL, 11600.00, 19600.00, 0.00, 0.00, 'App\\Models\\Order', 36, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F0F2385E5A9', '2026-04-28 17:48:13'),
(450, 50, 37, 'unfreeze_refund', 80000.00, 0, 80000, NULL, NULL, 85000.00, 165000.00, 80000.00, 0.00, 'App\\Models\\Order', 36, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F0F2385E5A9', '2026-04-28 17:48:13'),
(451, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 42000.00, 46000.00, 8000.00, 4000.00, 'App\\Models\\Listing', 57, 'completed', 'آزادسازی سپرده مزایده: 33', '2026-04-28 18:00:26'),
(452, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 165000.00, 161000.00, 0.00, 4000.00, 'App\\Models\\Listing', 58, 'completed', 'بلاک سپرده حراجی: 44', '2026-04-28 18:03:33'),
(453, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 42000.00, 4000.00, 8000.00, 'App\\Models\\Listing', 58, 'completed', 'بلاک سپرده حراجی: 44', '2026-04-28 18:04:02'),
(454, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 161000.00, 165000.00, 4000.00, 0.00, 'App\\Models\\Listing', 58, 'completed', 'آزادسازی سپرده برای خرید فوری: 44', '2026-04-28 18:05:18'),
(455, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 165000.00, 105000.00, 0.00, 60000.00, 'App\\Models\\Listing', 58, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 44', '2026-04-28 18:05:18'),
(456, 50, 37, 'order_cancellation_penalty', -6000.00, 0, -6000, NULL, NULL, 105000.00, 99000.00, 60000.00, 60000.00, 'App\\Models\\Order', 37, 'completed', 'جریمه لغو سفارش #ORD-69F0F6DE1B6E8', '2026-04-28 18:06:48'),
(457, 51, 38, 'order_cancellation_penalty_revenue', 3600.00, 0, 3600, NULL, NULL, 19600.00, 23200.00, 0.00, 0.00, 'App\\Models\\Order', 37, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F0F6DE1B6E8', '2026-04-28 18:06:48'),
(458, 48, 35, 'deposit', 2400.00, 0, 2400, NULL, NULL, 165400.00, 167800.00, 0.00, 0.00, 'App\\Models\\Order', 37, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F0F6DE1B6E8', '2026-04-28 18:06:48'),
(459, 50, 37, 'unfreeze_refund', 60000.00, 0, 60000, NULL, NULL, 99000.00, 159000.00, 60000.00, 0.00, 'App\\Models\\Order', 37, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F0F6DE1B6E8', '2026-04-28 18:06:48'),
(460, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 42000.00, 46000.00, 8000.00, 4000.00, 'App\\Models\\Listing', 58, 'completed', 'آزادسازی سپرده مزایده: 44', '2026-04-28 18:19:18'),
(461, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 42000.00, 4000.00, 8000.00, 'App\\Models\\Listing', 59, 'completed', 'بلاک سپرده حراجی: 221', '2026-04-28 18:22:47'),
(462, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 159000.00, 155000.00, 0.00, 4000.00, 'App\\Models\\Listing', 59, 'completed', 'بلاک سپرده حراجی: 221', '2026-04-28 18:23:15'),
(463, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 155000.00, 159000.00, 4000.00, 0.00, 'App\\Models\\Listing', 59, 'completed', 'آزادسازی سپرده برای خرید فوری: 221', '2026-04-28 18:23:27'),
(464, 50, 37, 'freeze_deposit', 52000.00, 0, 52000, NULL, NULL, 159000.00, 107000.00, 0.00, 52000.00, 'App\\Models\\Listing', 59, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 221', '2026-04-28 18:23:27'),
(465, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 42000.00, 46000.00, 8000.00, 4000.00, 'App\\Models\\Listing', 59, 'completed', 'آزادسازی سپرده مزایده: 221', '2026-04-28 18:35:51'),
(466, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 107000.00, 111000.00, 52000.00, 48000.00, 'App\\Models\\Listing', 59, 'completed', 'آزادسازی سپرده مزایده: 221', '2026-04-28 18:35:51'),
(467, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 42000.00, 4000.00, 8000.00, 'App\\Models\\Listing', 60, 'completed', 'بلاک سپرده حراجی: 655665', '2026-04-28 18:38:22'),
(468, 50, 37, 'withdrawal', 52000.00, 0, 52000, NULL, NULL, 111000.00, 111000.00, 52000.00, 0.00, 'App\\Models\\Order', 38, 'completed', 'پرداخت سفارش #ORD-69F0FB1FA90DA', '2026-04-28 18:40:49'),
(469, 51, 38, 'deposit', 5200.00, 0, 5200, NULL, NULL, 23200.00, 28400.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F0FB1FA90DA', '2026-04-28 18:40:49'),
(470, 48, 35, 'deposit', 46800.00, 0, 46800, NULL, NULL, 167800.00, 214600.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F0FB1FA90DA', '2026-04-28 18:40:49'),
(471, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 111000.00, 107000.00, 0.00, 4000.00, 'App\\Models\\Listing', 60, 'completed', 'بلاک سپرده حراجی: 655665', '2026-04-28 18:41:11'),
(472, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 107000.00, 111000.00, 4000.00, 0.00, 'App\\Models\\Listing', 60, 'completed', 'آزادسازی سپرده برای خرید فوری: 655665', '2026-04-28 18:41:20'),
(473, 50, 37, 'freeze_deposit', 51000.00, 0, 51000, NULL, NULL, 111000.00, 60000.00, 0.00, 51000.00, 'App\\Models\\Listing', 60, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 655665', '2026-04-28 18:41:20'),
(474, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 42000.00, 46000.00, 8000.00, 4000.00, 'App\\Models\\Listing', 54, 'completed', 'آزادسازی سپرده مزایده: حراجی تست', '2026-04-28 18:46:11'),
(475, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 60000.00, 64000.00, 51000.00, 47000.00, 'App\\Models\\Listing', 56, 'completed', 'آزادسازی سپرده مزایده: تست 25', '2026-04-28 18:46:11'),
(476, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 60, 'completed', 'آزادسازی سپرده مزایده: 655665', '2026-04-28 18:46:11'),
(477, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 64000.00, 68000.00, 47000.00, 43000.00, 'App\\Models\\Listing', 60, 'completed', 'آزادسازی سپرده مزایده: 655665', '2026-04-28 18:46:11'),
(478, 49, 36, 'auction_payment', 4000.00, 0, 4000, NULL, NULL, 50000.00, 50000.00, 0.00, 0.00, 'App\\Models\\Listing', 54, 'completed', 'تبدیل سپرده به پرداخت: حراجی تست', '2026-04-28 18:47:50'),
(479, 49, 36, 'freeze_deposit', 26000.00, 0, 26000, NULL, NULL, 50000.00, 24000.00, 0.00, 26000.00, 'App\\Models\\Listing', 54, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: حراجی تست', '2026-04-28 18:47:50'),
(480, 48, 35, 'order_cancellation_penalty', -3000.00, 0, -3000, NULL, NULL, 214600.00, 211600.00, 0.00, 0.00, 'App\\Models\\Order', 40, 'completed', 'جریمه لغو سفارش #ORD-20260428-NPH5A2', '2026-04-28 18:48:12'),
(481, 51, 38, 'order_cancellation_penalty_revenue', 1800.00, 0, 1800, NULL, NULL, 28400.00, 30200.00, 0.00, 0.00, 'App\\Models\\Order', 40, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260428-NPH5A2', '2026-04-28 18:48:12'),
(482, 48, 35, 'deposit', 1200.00, 0, 1200, NULL, NULL, 211600.00, 212800.00, 0.00, 0.00, 'App\\Models\\Order', 40, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260428-NPH5A2', '2026-04-28 18:48:12'),
(483, 49, 36, 'unfreeze_refund', 30000.00, 0, 30000, NULL, NULL, 20000.00, 50000.00, 30000.00, 0.00, 'App\\Models\\Order', 40, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260428-NPH5A2', '2026-04-28 18:48:12'),
(484, 50, 37, 'order_cancellation_penalty', -5100.00, 0, -5100, NULL, NULL, 68000.00, 62900.00, 43000.00, 43000.00, 'App\\Models\\Order', 39, 'completed', 'جریمه لغو سفارش #ORD-69F0FF50A3F1C', '2026-04-28 18:52:38'),
(485, 51, 38, 'order_cancellation_penalty_revenue', 3060.00, 0, 3060, NULL, NULL, 30200.00, 33260.00, 0.00, 0.00, 'App\\Models\\Order', 39, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F0FF50A3F1C', '2026-04-28 18:52:38'),
(486, 48, 35, 'deposit', 2040.00, 0, 2040, NULL, NULL, 212800.00, 214840.00, 0.00, 0.00, 'App\\Models\\Order', 39, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F0FF50A3F1C', '2026-04-28 18:52:38'),
(487, 50, 37, 'unfreeze_refund', 51000.00, 0, 51000, NULL, NULL, 54900.00, 105900.00, 51000.00, 0.00, 'App\\Models\\Order', 39, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F0FF50A3F1C', '2026-04-28 18:52:38'),
(488, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 61, 'completed', 'بلاک سپرده حراجی: 446', '2026-04-28 19:01:10'),
(489, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 105900.00, 101900.00, 0.00, 4000.00, 'App\\Models\\Listing', 61, 'completed', 'بلاک سپرده حراجی: 446', '2026-04-28 19:01:40'),
(490, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 101900.00, 105900.00, 4000.00, 0.00, 'App\\Models\\Listing', 61, 'completed', 'آزادسازی سپرده برای خرید فوری: 446', '2026-04-28 19:01:47'),
(491, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 105900.00, 45900.00, 0.00, 60000.00, 'App\\Models\\Listing', 61, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 446', '2026-04-28 19:01:47'),
(492, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 61, 'completed', 'آزادسازی سپرده مزایده: 446', '2026-04-28 19:02:02'),
(493, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 45900.00, 49900.00, 60000.00, 56000.00, 'App\\Models\\Listing', 61, 'completed', 'آزادسازی سپرده مزایده: 446', '2026-04-28 19:02:02'),
(494, 50, 37, 'order_cancellation_penalty', -6000.00, 0, -6000, NULL, NULL, 49900.00, 43900.00, 56000.00, 56000.00, 'App\\Models\\Order', 41, 'completed', 'جریمه لغو سفارش #ORD-69F1041B7EFE3', '2026-04-28 19:07:58'),
(495, 51, 38, 'order_cancellation_penalty_revenue', 3600.00, 0, 3600, NULL, NULL, 33260.00, 36860.00, 0.00, 0.00, 'App\\Models\\Order', 41, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1041B7EFE3', '2026-04-28 19:07:58'),
(496, 48, 35, 'deposit', 2400.00, 0, 2400, NULL, NULL, 214840.00, 217240.00, 0.00, 0.00, 'App\\Models\\Order', 41, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F1041B7EFE3', '2026-04-28 19:07:58'),
(497, 50, 37, 'unfreeze_refund', 60000.00, 0, 60000, NULL, NULL, 39900.00, 99900.00, 60000.00, 0.00, 'App\\Models\\Order', 41, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1041B7EFE3', '2026-04-28 19:07:58'),
(498, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 62, 'completed', 'بلاک سپرده حراجی: قثقلثل', '2026-04-28 19:35:40'),
(499, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 99900.00, 95900.00, 0.00, 4000.00, 'App\\Models\\Listing', 62, 'completed', 'بلاک سپرده حراجی: قثقلثل', '2026-04-28 19:38:16'),
(500, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 95900.00, 99900.00, 4000.00, 0.00, 'App\\Models\\Listing', 62, 'completed', 'آزادسازی سپرده برای خرید فوری: قثقلثل', '2026-04-28 19:38:34'),
(501, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 99900.00, 39900.00, 0.00, 60000.00, 'App\\Models\\Listing', 62, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: قثقلثل', '2026-04-28 19:38:34'),
(502, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 62, 'completed', 'آزادسازی سپرده مزایده: قثقلثل', '2026-04-28 19:39:02'),
(503, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 39900.00, 43900.00, 60000.00, 56000.00, 'App\\Models\\Listing', 62, 'completed', 'آزادسازی سپرده مزایده: قثقلثل', '2026-04-28 19:39:02'),
(504, 50, 37, 'order_cancellation_penalty', -6000.00, 0, -6000, NULL, NULL, 43900.00, 37900.00, 56000.00, 56000.00, 'App\\Models\\Order', 42, 'completed', 'جریمه لغو سفارش #ORD-69F10CBA2C459', '2026-04-28 21:02:06'),
(505, 51, 38, 'order_cancellation_penalty_revenue', 3600.00, 0, 3600, NULL, NULL, 36860.00, 40460.00, 0.00, 0.00, 'App\\Models\\Order', 42, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F10CBA2C459', '2026-04-28 21:02:06'),
(506, 48, 35, 'deposit', 2400.00, 0, 2400, NULL, NULL, 217240.00, 219640.00, 0.00, 0.00, 'App\\Models\\Order', 42, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F10CBA2C459', '2026-04-28 21:02:06'),
(507, 50, 37, 'unfreeze_refund', 60000.00, 0, 60000, NULL, NULL, 33900.00, 93900.00, 60000.00, 0.00, 'App\\Models\\Order', 42, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F10CBA2C459', '2026-04-28 21:02:06'),
(508, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 93900.00, 89900.00, 0.00, 4000.00, 'App\\Models\\Listing', 63, 'completed', 'بلاک سپرده حراجی: سیرسیر', '2026-04-28 21:05:57'),
(509, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 63, 'completed', 'بلاک سپرده حراجی: سیرسیر', '2026-04-28 21:06:34'),
(510, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 89900.00, 93900.00, 4000.00, 0.00, 'App\\Models\\Listing', 63, 'completed', 'آزادسازی سپرده برای خرید فوری: سیرسیر', '2026-04-28 21:06:48'),
(511, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 93900.00, 33900.00, 0.00, 60000.00, 'App\\Models\\Listing', 63, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: سیرسیر', '2026-04-28 21:06:48'),
(512, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 33900.00, 37900.00, 60000.00, 56000.00, 'App\\Models\\Listing', 63, 'completed', 'آزادسازی سپرده مزایده: سیرسیر', '2026-04-28 21:07:02'),
(513, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 63, 'completed', 'آزادسازی سپرده مزایده: سیرسیر', '2026-04-28 21:07:02'),
(514, 50, 37, 'withdrawal', 60000.00, 0, 60000, NULL, NULL, 37900.00, 37900.00, 60000.00, 0.00, 'App\\Models\\Order', 43, 'completed', 'پرداخت سفارش #ORD-69F1216860E88', '2026-04-28 21:10:56'),
(515, 51, 38, 'deposit', 6000.00, 0, 6000, NULL, NULL, 40460.00, 46460.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F1216860E88', '2026-04-28 21:10:56'),
(516, 48, 35, 'deposit', 54000.00, 0, 54000, NULL, NULL, 219640.00, 273640.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F1216860E88', '2026-04-28 21:10:56'),
(517, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 64, 'completed', 'بلاک سپرده حراجی: 222', '2026-04-28 21:29:59'),
(518, 50, 37, 'deposit', 100000.00, 9000, 109000, 'zibal', '4560318964', 37900.00, 137900.00, 0.00, 0.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-28 21:30:34'),
(519, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 137900.00, 133900.00, 0.00, 4000.00, 'App\\Models\\Listing', 64, 'completed', 'بلاک سپرده حراجی: 222', '2026-04-28 21:33:31'),
(520, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 133900.00, 137900.00, 4000.00, 0.00, 'App\\Models\\Listing', 64, 'completed', 'آزادسازی سپرده برای خرید فوری: 222', '2026-04-28 21:33:45'),
(521, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 137900.00, 77900.00, 0.00, 60000.00, 'App\\Models\\Listing', 64, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 222', '2026-04-28 21:33:45'),
(522, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 64, 'completed', 'آزادسازی سپرده مزایده: 222', '2026-04-28 21:34:02'),
(523, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 77900.00, 81900.00, 60000.00, 56000.00, 'App\\Models\\Listing', 64, 'completed', 'آزادسازی سپرده مزایده: 222', '2026-04-28 21:34:02'),
(524, 50, 37, 'withdrawal', 60000.00, 0, 60000, NULL, NULL, 81900.00, 81900.00, 60000.00, 0.00, 'App\\Models\\Order', 44, 'completed', 'پرداخت سفارش #ORD-69F127B99B57E', '2026-04-28 21:40:27'),
(525, 51, 38, 'deposit', 6000.00, 0, 6000, NULL, NULL, 46460.00, 52460.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F127B99B57E', '2026-04-28 21:40:27'),
(526, 48, 35, 'deposit', 54000.00, 0, 54000, NULL, NULL, 273640.00, 327640.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F127B99B57E', '2026-04-28 21:40:27'),
(527, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 65, 'completed', 'بلاک سپرده حراجی: 55', '2026-04-28 21:51:30'),
(528, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 81900.00, 77900.00, 0.00, 4000.00, 'App\\Models\\Listing', 65, 'completed', 'بلاک سپرده حراجی: 55', '2026-04-28 21:53:34'),
(529, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 77900.00, 81900.00, 4000.00, 0.00, 'App\\Models\\Listing', 65, 'completed', 'آزادسازی سپرده برای خرید فوری: 55', '2026-04-28 21:53:59'),
(530, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 81900.00, 21900.00, 0.00, 60000.00, 'App\\Models\\Listing', 65, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 55', '2026-04-28 21:53:59'),
(531, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 65, 'completed', 'آزادسازی سپرده مزایده: 55', '2026-04-28 21:54:02'),
(532, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 21900.00, 25900.00, 60000.00, 56000.00, 'App\\Models\\Listing', 65, 'completed', 'آزادسازی سپرده مزایده: 55', '2026-04-28 21:54:02'),
(533, 50, 37, 'withdrawal', 60000.00, 0, 60000, NULL, NULL, 25900.00, 25900.00, 60000.00, 0.00, 'App\\Models\\Order', 45, 'completed', 'پرداخت سفارش #ORD-69F12C77B5AAE', '2026-04-28 22:00:06'),
(534, 50, 37, 'withdrawal', 3000.00, 0, 3000, NULL, NULL, 25900.00, 22900.00, 0.00, 0.00, 'App\\Models\\Listing', 65, 'completed', 'کمیسیون سایت (سهم خریدار) - سفارش #ORD-69F12C77B5AAE', '2026-04-28 22:00:06'),
(535, 51, 38, 'deposit', 6000.00, 0, 6000, NULL, NULL, 52460.00, 58460.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F12C77B5AAE', '2026-04-28 22:00:06'),
(536, 48, 35, 'deposit', 57000.00, 0, 57000, NULL, NULL, 327640.00, 384640.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F12C77B5AAE', '2026-04-28 22:00:06'),
(537, 50, 37, 'deposit', 1000001.00, 90000, 1090001, 'zibal', '4560367658', 22900.00, 1022901.00, 0.00, 0.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-28 22:18:44'),
(538, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 1022901.00, 1018901.00, 0.00, 4000.00, 'App\\Models\\Listing', 66, 'completed', 'بلاک سپرده حراجی: ل', '2026-04-28 22:20:04'),
(539, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 66, 'completed', 'بلاک سپرده حراجی: ل', '2026-04-28 22:20:20'),
(540, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 1018901.00, 1022901.00, 4000.00, 0.00, 'App\\Models\\Listing', 66, 'completed', 'آزادسازی سپرده برای خرید فوری: ل', '2026-04-28 22:20:36'),
(541, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 1022901.00, 962901.00, 0.00, 60000.00, 'App\\Models\\Listing', 66, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: ل', '2026-04-28 22:20:36'),
(542, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'AppModelsListing', 66, 'completed', 'آزادسازی سپرده مزایده: ل', '2026-04-28 23:32:56'),
(543, 50, 37, 'withdrawal', 60000.00, 0, 60000, NULL, NULL, 962901.00, 962901.00, 60000.00, 0.00, 'App\\Models\\Order', 46, 'completed', 'پرداخت سفارش #ORD-69F132B42B610', '2026-04-28 23:34:50'),
(544, 50, 37, 'withdrawal', 6000.00, 0, 6000, NULL, NULL, 962901.00, 962901.00, 0.00, 0.00, 'App\\Models\\Listing', 66, 'completed', 'کمیسیون سایت (سهم خریدار) - سفارش #ORD-69F132B42B610', '2026-04-28 23:34:50'),
(545, 51, 38, 'deposit', 6000.00, 0, 6000, NULL, NULL, 58460.00, 64460.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F132B42B610', '2026-04-28 23:34:50'),
(546, 48, 35, 'deposit', 60000.00, 0, 60000, NULL, NULL, 384640.00, 444640.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F132B42B610', '2026-04-28 23:34:50'),
(547, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 50000.00, 46000.00, 0.00, 4000.00, 'App\\Models\\Listing', 67, 'completed', 'بلاک سپرده حراجی: 55', '2026-04-28 23:39:32'),
(548, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 962901.00, 958901.00, 0.00, 4000.00, 'App\\Models\\Listing', 67, 'completed', 'بلاک سپرده حراجی: 55', '2026-04-28 23:40:08'),
(549, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 46000.00, 50000.00, 4000.00, 0.00, 'App\\Models\\Listing', 67, 'completed', 'آزادسازی سپرده مزایده: 55', '2026-04-28 23:40:29'),
(550, 50, 37, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 958901.00, 962901.00, 4000.00, 0.00, 'App\\Models\\Listing', 67, 'completed', 'آزادسازی سپرده برای خرید فوری: 55', '2026-04-28 23:40:29'),
(551, 50, 37, 'freeze_deposit', 60000.00, 0, 60000, NULL, NULL, 962901.00, 902901.00, 0.00, 60000.00, 'App\\Models\\Listing', 67, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 55', '2026-04-28 23:40:29'),
(552, 50, 37, 'order_cancellation_penalty', -6000.00, 0, -6000, NULL, NULL, 902901.00, 896901.00, 60000.00, 60000.00, 'App\\Models\\Order', 47, 'completed', 'جریمه لغو سفارش #ORD-69F1456D06CA7', '2026-04-28 23:42:09'),
(553, 51, 38, 'order_cancellation_penalty_revenue', 3600.00, 0, 3600, NULL, NULL, 64460.00, 68060.00, 0.00, 0.00, 'App\\Models\\Order', 47, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1456D06CA7', '2026-04-28 23:42:09'),
(554, 48, 35, 'deposit', 2400.00, 0, 2400, NULL, NULL, 444640.00, 447040.00, 0.00, 0.00, 'App\\Models\\Order', 47, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F1456D06CA7', '2026-04-28 23:42:09'),
(555, 50, 37, 'unfreeze_refund', 60000.00, 0, 60000, NULL, NULL, 896901.00, 956901.00, 60000.00, 0.00, 'App\\Models\\Order', 47, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1456D06CA7', '2026-04-28 23:42:09'),
(556, 50, 37, 'freeze_deposit', 1000.00, 0, 1000, NULL, NULL, 956901.00, 955901.00, 0.00, 1000.00, 'App\\Models\\Listing', 68, 'completed', 'بلاک سپرده حراجی: gre', '2026-04-28 23:53:33'),
(557, 49, 36, 'freeze_deposit', 1000.00, 0, 1000, NULL, NULL, 50000.00, 49000.00, 0.00, 1000.00, 'App\\Models\\Listing', 68, 'completed', 'بلاک سپرده حراجی: gre', '2026-04-28 23:54:11'),
(558, 50, 37, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 955901.00, 956901.00, 1000.00, 0.00, 'App\\Models\\Listing', 68, 'completed', 'آزادسازی سپرده مزایده: gre', '2026-04-29 00:10:02'),
(559, 48, 35, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 447040.00, 397040.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-29 06:03:46'),
(560, 48, 35, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 397040.00, 347040.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-29 06:27:08'),
(561, 49, 36, 'freeze_deposit', 400.00, 0, 400, NULL, NULL, 49000.00, 48600.00, 1000.00, 1400.00, 'App\\Models\\Listing', 71, 'completed', 'بلاک سپرده حراجی: افق', '2026-04-29 06:54:51'),
(562, 48, 35, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 347040.00, 297040.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-29 07:07:51'),
(563, 50, 37, 'withdrawal', 200000.00, 0, 200000, NULL, NULL, 956901.00, 756901.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-29 07:37:23'),
(564, 50, 37, 'freeze_deposit', 400.00, 0, 400, NULL, NULL, 756901.00, 756501.00, 0.00, 400.00, 'App\\Models\\Listing', 71, 'completed', 'بلاک سپرده حراجی: افق', '2026-04-29 07:40:43'),
(565, 50, 37, 'release_deposit', 400.00, 0, 400, NULL, NULL, 756501.00, 756901.00, 400.00, 0.00, 'App\\Models\\Listing', 71, 'completed', 'آزادسازی سپرده مزایده: افق', '2026-04-29 08:30:02'),
(566, 49, 36, 'auction_payment', 400.00, 0, 400, NULL, NULL, 48600.00, 48600.00, 1400.00, 1400.00, 'App\\Models\\Listing', 71, 'completed', 'تبدیل سپرده به پرداخت: افق', '2026-04-29 08:39:11'),
(567, 49, 36, 'freeze_deposit', 31600.00, 0, 31600, NULL, NULL, 48600.00, 17000.00, 1400.00, 33000.00, 'App\\Models\\Listing', 71, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: افق', '2026-04-29 08:39:11'),
(568, 49, 36, 'release_deposit', 400.00, 0, 400, NULL, NULL, 17000.00, 17400.00, 33000.00, 32600.00, 'App\\Models\\Listing', 71, 'completed', 'آزادسازی سپرده مزایده: افق', '2026-04-29 08:40:01'),
(569, 49, 36, 'withdrawal', 32000.00, 0, 32000, NULL, NULL, 17400.00, 17400.00, 32600.00, 600.00, 'App\\Models\\Order', 48, 'completed', 'پرداخت سفارش #ORD-20260429-VCKOKM', '2026-04-29 08:42:42'),
(570, 49, 36, 'withdrawal', 3200.00, 0, 3200, NULL, NULL, 17400.00, 17400.00, 600.00, 600.00, 'App\\Models\\Listing', 71, 'completed', 'کمیسیون سایت (سهم خریدار) - سفارش #ORD-20260429-VCKOKM', '2026-04-29 08:42:42'),
(571, 51, 38, 'deposit', 3200.00, 0, 3200, NULL, NULL, 68060.00, 71260.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260429-VCKOKM', '2026-04-29 08:42:42'),
(572, 48, 35, 'deposit', 32000.00, 0, 32000, NULL, NULL, 297040.00, 329040.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260429-VCKOKM', '2026-04-29 08:42:42'),
(574, 49, 36, 'deposit', 100000.00, 9000, 109000, 'zibal', '4560800537', 17400.00, 117400.00, 600.00, 600.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-29 08:59:21'),
(575, 49, 36, 'auction_payment', 1000.00, 0, 1000, NULL, NULL, 117400.00, 117400.00, 600.00, 600.00, 'App\\Models\\Listing', 68, 'completed', 'تبدیل سپرده به پرداخت: gre', '2026-04-29 08:59:45'),
(576, 49, 36, 'freeze_deposit', 24000.00, 0, 24000, NULL, NULL, 117400.00, 93400.00, 600.00, 24600.00, 'App\\Models\\Listing', 68, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: gre', '2026-04-29 08:59:45'),
(577, 49, 36, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 93400.00, 94400.00, 24600.00, 23600.00, 'App\\Models\\Listing', 68, 'completed', 'آزادسازی سپرده مزایده: gre', '2026-04-29 09:00:02'),
(578, 49, 36, 'order_cancellation_penalty', -2500.00, 0, -2500, NULL, NULL, 94400.00, 91900.00, 23600.00, 23600.00, 'App\\Models\\Order', 49, 'completed', 'جریمه لغو سفارش #ORD-20260429-OEJQDH', '2026-04-29 09:00:03'),
(579, 51, 38, 'order_cancellation_penalty_revenue', 1500.00, 0, 1500, NULL, NULL, 71260.00, 72760.00, 0.00, 0.00, 'App\\Models\\Order', 49, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260429-OEJQDH', '2026-04-29 09:00:03'),
(580, 48, 35, 'deposit', 1000.00, 0, 1000, NULL, NULL, 329040.00, 330040.00, 0.00, 0.00, 'App\\Models\\Order', 49, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260429-OEJQDH', '2026-04-29 09:00:03'),
(581, 49, 36, 'unfreeze_refund', 25000.00, 0, 25000, NULL, NULL, 90500.00, 115500.00, 25000.00, 0.00, 'App\\Models\\Order', 49, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260429-OEJQDH', '2026-04-29 09:00:03'),
(582, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 115500.00, 113500.00, 0.00, 2000.00, 'App\\Models\\Listing', 72, 'completed', 'بلاک سپرده حراجی: haraj1', '2026-04-29 09:02:43'),
(583, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 113500.00, 111500.00, 2000.00, 4000.00, 'App\\Models\\Listing', 73, 'completed', 'بلاک سپرده حراجی: egre', '2026-04-29 09:04:44'),
(584, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 756901.00, 754901.00, 0.00, 2000.00, 'App\\Models\\Listing', 72, 'completed', 'بلاک سپرده حراجی: haraj1', '2026-04-29 09:06:58'),
(585, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 111500.00, 109500.00, 4000.00, 6000.00, 'App\\Models\\Listing', 74, 'completed', 'بلاک سپرده حراجی: خرید فوری', '2026-04-29 09:11:18'),
(586, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 754901.00, 752901.00, 2000.00, 4000.00, 'App\\Models\\Listing', 74, 'completed', 'بلاک سپرده حراجی: خرید فوری', '2026-04-29 09:12:04'),
(587, 50, 37, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 752901.00, 754901.00, 4000.00, 2000.00, 'App\\Models\\Listing', 74, 'completed', 'آزادسازی سپرده مزایده: خرید فوری', '2026-04-29 09:14:48'),
(588, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 109500.00, 111500.00, 6000.00, 4000.00, 'App\\Models\\Listing', 74, 'completed', 'آزادسازی سپرده برای خرید فوری: خرید فوری', '2026-04-29 09:14:48'),
(589, 49, 36, 'freeze_deposit', 50000.00, 0, 50000, NULL, NULL, 111500.00, 61500.00, 4000.00, 54000.00, 'App\\Models\\Listing', 74, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: خرید فوری', '2026-04-29 09:14:48'),
(590, 50, 37, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 754901.00, 756901.00, 2000.00, 0.00, 'App\\Models\\Listing', 72, 'completed', 'آزادسازی سپرده مزایده: haraj1', '2026-04-29 09:15:02'),
(591, 49, 36, 'order_cancellation_penalty', -5000.00, 0, -5000, NULL, NULL, 61500.00, 56500.00, 54000.00, 54000.00, 'App\\Models\\Order', 50, 'completed', 'جریمه لغو سفارش #ORD-69F1CC08C38F0', '2026-04-29 09:18:02'),
(592, 51, 38, 'order_cancellation_penalty_revenue', 3000.00, 0, 3000, NULL, NULL, 72760.00, 75760.00, 0.00, 0.00, 'App\\Models\\Order', 50, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1CC08C38F0', '2026-04-29 09:18:02'),
(593, 48, 35, 'deposit', 2000.00, 0, 2000, NULL, NULL, 330040.00, 332040.00, 0.00, 0.00, 'App\\Models\\Order', 50, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F1CC08C38F0', '2026-04-29 09:18:02'),
(594, 49, 36, 'unfreeze_refund', 50000.00, 0, 50000, NULL, NULL, 56500.00, 106500.00, 54000.00, 4000.00, 'App\\Models\\Order', 50, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1CC08C38F0', '2026-04-29 09:18:02'),
(595, 49, 36, 'auction_payment', 2000.00, 0, 2000, NULL, NULL, 106500.00, 106500.00, 4000.00, 4000.00, 'App\\Models\\Listing', 73, 'completed', 'تبدیل سپرده به پرداخت: egre', '2026-04-29 09:21:03'),
(596, 49, 36, 'freeze_deposit', 18000.00, 0, 18000, NULL, NULL, 106500.00, 88500.00, 4000.00, 22000.00, 'App\\Models\\Listing', 73, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: egre', '2026-04-29 09:21:03'),
(597, 49, 36, 'order_cancellation_penalty', -2000.00, 0, -2000, NULL, NULL, 88500.00, 86500.00, 22000.00, 22000.00, 'App\\Models\\Order', 51, 'completed', 'جریمه لغو سفارش #ORD-20260429-KEKVHI', '2026-04-29 09:21:17'),
(598, 51, 38, 'order_cancellation_penalty_revenue', 1200.00, 0, 1200, NULL, NULL, 75760.00, 76960.00, 0.00, 0.00, 'App\\Models\\Order', 51, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260429-KEKVHI', '2026-04-29 09:21:17'),
(599, 48, 35, 'deposit', 800.00, 0, 800, NULL, NULL, 332040.00, 332840.00, 0.00, 0.00, 'App\\Models\\Order', 51, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260429-KEKVHI', '2026-04-29 09:21:17'),
(600, 49, 36, 'unfreeze_refund', 20000.00, 0, 20000, NULL, NULL, 86500.00, 106500.00, 22000.00, 2000.00, 'App\\Models\\Order', 51, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260429-KEKVHI', '2026-04-29 09:21:17'),
(601, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 106500.00, 108500.00, 2000.00, 0.00, 'App\\Models\\Listing', 73, 'completed', 'آزادسازی سپرده مزایده: egre', '2026-04-29 09:22:01'),
(602, 49, 36, 'freeze_deposit', 200.00, 0, 200, NULL, NULL, 108500.00, 108300.00, 0.00, 200.00, 'App\\Models\\Listing', 75, 'completed', 'بلاک سپرده حراجی: یببذبی', '2026-04-29 09:24:03'),
(603, 50, 37, 'freeze_deposit', 200.00, 0, 200, NULL, NULL, 756901.00, 756701.00, 0.00, 200.00, 'App\\Models\\Listing', 75, 'completed', 'بلاک سپرده حراجی: یببذبی', '2026-04-29 09:24:34'),
(604, 50, 37, 'release_deposit', 200.00, 0, 200, NULL, NULL, 756701.00, 756901.00, 200.00, 0.00, 'App\\Models\\Listing', 75, 'completed', 'آزادسازی سپرده مزایده: یببذبی', '2026-04-29 09:25:07'),
(605, 49, 36, 'release_deposit', 200.00, 0, 200, NULL, NULL, 108300.00, 108500.00, 200.00, 0.00, 'App\\Models\\Listing', 75, 'completed', 'آزادسازی سپرده برای خرید فوری: یببذبی', '2026-04-29 09:25:07'),
(606, 49, 36, 'freeze_deposit', 40000.00, 0, 40000, NULL, NULL, 108500.00, 68500.00, 0.00, 40000.00, 'App\\Models\\Listing', 75, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: یببذبی', '2026-04-29 09:25:07'),
(607, 49, 36, 'order_cancellation_penalty', -4000.00, 0, -4000, NULL, NULL, 68500.00, 64500.00, 40000.00, 40000.00, 'App\\Models\\Order', 52, 'completed', 'جریمه لغو سفارش #ORD-69F1CE73F2003', '2026-04-29 09:25:57'),
(608, 51, 38, 'order_cancellation_penalty_revenue', 2400.00, 0, 2400, NULL, NULL, 76960.00, 79360.00, 0.00, 0.00, 'App\\Models\\Order', 52, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1CE73F2003', '2026-04-29 09:25:57'),
(609, 48, 35, 'deposit', 1600.00, 0, 1600, NULL, NULL, 332840.00, 334440.00, 0.00, 0.00, 'App\\Models\\Order', 52, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F1CE73F2003', '2026-04-29 09:25:57'),
(610, 49, 36, 'unfreeze_refund', 40000.00, 0, 40000, NULL, NULL, 64500.00, 104500.00, 40000.00, 0.00, 'App\\Models\\Order', 52, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1CE73F2003', '2026-04-29 09:25:57'),
(611, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 104500.00, 102500.00, 0.00, 2000.00, 'App\\Models\\Listing', 77, 'completed', 'بلاک سپرده حراجی: مزایده 2', '2026-04-29 09:58:36'),
(612, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 102500.00, 100500.00, 2000.00, 4000.00, 'App\\Models\\Listing', 76, 'completed', 'بلاک سپرده حراجی: مزایده 1', '2026-04-29 09:58:39'),
(613, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 100500.00, 98500.00, 4000.00, 6000.00, 'App\\Models\\Listing', 78, 'completed', 'بلاک سپرده حراجی: حراجی 3', '2026-04-29 09:58:42'),
(614, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 756901.00, 754901.00, 0.00, 2000.00, 'App\\Models\\Listing', 77, 'completed', 'بلاک سپرده حراجی: مزایده 2', '2026-04-29 09:59:54'),
(615, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 754901.00, 752901.00, 2000.00, 4000.00, 'App\\Models\\Listing', 78, 'completed', 'بلاک سپرده حراجی: حراجی 3', '2026-04-29 10:00:31'),
(616, 50, 37, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 752901.00, 754901.00, 4000.00, 2000.00, 'App\\Models\\Listing', 78, 'completed', 'آزادسازی سپرده مزایده: حراجی 3', '2026-04-29 10:01:29'),
(617, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 98500.00, 100500.00, 6000.00, 4000.00, 'App\\Models\\Listing', 78, 'completed', 'آزادسازی سپرده برای خرید فوری: حراجی 3', '2026-04-29 10:01:29'),
(618, 49, 36, 'freeze_deposit', 50000.00, 0, 50000, NULL, NULL, 100500.00, 50500.00, 4000.00, 54000.00, 'App\\Models\\Listing', 78, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: حراجی 3', '2026-04-29 10:01:29'),
(619, 49, 36, 'order_cancellation_penalty', -5000.00, 0, -5000, NULL, NULL, 50500.00, 45500.00, 54000.00, 54000.00, 'App\\Models\\Order', 53, 'completed', 'جریمه لغو سفارش #ORD-69F1D6F907782', '2026-04-29 10:03:10'),
(620, 51, 38, 'order_cancellation_penalty_revenue', 3000.00, 0, 3000, NULL, NULL, 79360.00, 82360.00, 0.00, 0.00, 'App\\Models\\Order', 53, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1D6F907782', '2026-04-29 10:03:10'),
(621, 48, 35, 'deposit', 2000.00, 0, 2000, NULL, NULL, 334440.00, 336440.00, 0.00, 0.00, 'App\\Models\\Order', 53, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F1D6F907782', '2026-04-29 10:03:10'),
(622, 49, 36, 'unfreeze_refund', 50000.00, 0, 50000, NULL, NULL, 45500.00, 95500.00, 54000.00, 4000.00, 'App\\Models\\Order', 53, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1D6F907782', '2026-04-29 10:03:10'),
(623, 50, 37, 'deduct_frozen', 1000.00, 0, 1000, NULL, NULL, 754901.00, 755901.00, 2000.00, 0.00, 'App\\Models\\Listing', 77, 'completed', 'کارمزد بازنده حراجی: مزایده 2', '2026-04-29 10:05:02'),
(624, 51, 38, 'deposit', 1000.00, 0, 1000, NULL, NULL, 82360.00, 83360.00, 0.00, 0.00, NULL, NULL, 'completed', 'کارمزد بازنده مزایده: مزایده 2', '2026-04-29 10:05:02'),
(625, 50, 37, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 754901.00, 755901.00, 2000.00, 0.00, 'App\\Models\\Listing', 77, 'completed', 'بازگشت سپرده (پس از کسر کارمزد): مزایده 2', '2026-04-29 10:05:02'),
(626, 49, 36, 'auction_payment', 2000.00, 0, 2000, NULL, NULL, 95500.00, 95500.00, 4000.00, 4000.00, 'App\\Models\\Listing', 76, 'completed', 'تبدیل سپرده به پرداخت: مزایده 1', '2026-04-29 10:07:54'),
(627, 49, 36, 'freeze_deposit', 18000.00, 0, 18000, NULL, NULL, 95500.00, 77500.00, 4000.00, 22000.00, 'App\\Models\\Listing', 76, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: مزایده 1', '2026-04-29 10:07:54'),
(628, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 77500.00, 79500.00, 22000.00, 20000.00, 'App\\Models\\Listing', 76, 'completed', 'آزادسازی سپرده مزایده: مزایده 1', '2026-04-29 10:08:02'),
(629, 49, 36, 'order_cancellation_penalty', -2000.00, 0, -2000, NULL, NULL, 79500.00, 77500.00, 20000.00, 20000.00, 'App\\Models\\Order', 54, 'completed', 'جریمه لغو سفارش #ORD-20260429-3KQ4MD', '2026-04-29 10:08:40'),
(630, 51, 38, 'order_cancellation_penalty_revenue', 1200.00, 0, 1200, NULL, NULL, 83360.00, 84560.00, 0.00, 0.00, 'App\\Models\\Order', 54, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260429-3KQ4MD', '2026-04-29 10:08:40'),
(631, 48, 35, 'deposit', 800.00, 0, 800, NULL, NULL, 336440.00, 337240.00, 0.00, 0.00, 'App\\Models\\Order', 54, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260429-3KQ4MD', '2026-04-29 10:08:40'),
(632, 49, 36, 'unfreeze_refund', 20000.00, 0, 20000, NULL, NULL, 77500.00, 97500.00, 20000.00, 0.00, 'App\\Models\\Order', 54, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260429-3KQ4MD', '2026-04-29 10:08:40'),
(633, 49, 36, 'deposit', 1000000.00, 90000, 1090000, 'zibal', '4560944828', 97500.00, 1097500.00, 0.00, 0.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-29 10:31:18'),
(634, 49, 36, 'auction_payment', 2000.00, 0, 2000, NULL, NULL, 1097500.00, 1097500.00, 0.00, 0.00, 'App\\Models\\Listing', 77, 'completed', 'تبدیل سپرده به پرداخت: مزایده 2', '2026-04-29 10:32:43'),
(635, 49, 36, 'freeze_deposit', 38000.00, 0, 38000, NULL, NULL, 1097500.00, 1059500.00, 0.00, 38000.00, 'App\\Models\\Listing', 77, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: مزایده 2', '2026-04-29 10:32:43'),
(636, 49, 36, 'order_cancellation_penalty', -4000.00, 0, -4000, NULL, NULL, 1059500.00, 1055500.00, 38000.00, 38000.00, 'App\\Models\\Order', 55, 'completed', 'جریمه لغو سفارش #ORD-20260429-LCC6LI', '2026-04-29 10:32:50'),
(637, 51, 38, 'order_cancellation_penalty_revenue', 2000.00, 0, 2000, NULL, NULL, 84560.00, 86560.00, 0.00, 0.00, 'App\\Models\\Order', 55, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260429-LCC6LI', '2026-04-29 10:32:50'),
(638, 48, 35, 'deposit', 2000.00, 0, 2000, NULL, NULL, 337240.00, 339240.00, 0.00, 0.00, 'App\\Models\\Order', 55, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260429-LCC6LI', '2026-04-29 10:32:50'),
(639, 49, 36, 'unfreeze_refund', 40000.00, 0, 40000, NULL, NULL, 1055500.00, 1093500.00, 38000.00, 0.00, 'App\\Models\\Order', 55, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260429-LCC6LI', '2026-04-29 10:32:50'),
(640, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 1093500.00, 1091500.00, 0.00, 2000.00, 'App\\Models\\Listing', 79, 'completed', 'بلاک سپرده حراجی: 1', '2026-04-29 10:44:11'),
(641, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 1091500.00, 1089500.00, 2000.00, 4000.00, 'App\\Models\\Listing', 80, 'completed', 'بلاک سپرده حراجی: 2', '2026-04-29 10:44:50'),
(642, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 1089500.00, 1087500.00, 4000.00, 6000.00, 'App\\Models\\Listing', 81, 'completed', 'بلاک سپرده حراجی: 3', '2026-04-29 10:44:52'),
(643, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 755901.00, 753901.00, 0.00, 2000.00, 'App\\Models\\Listing', 79, 'completed', 'بلاک سپرده حراجی: 1', '2026-04-29 10:45:47'),
(644, 50, 37, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 753901.00, 751901.00, 2000.00, 4000.00, 'App\\Models\\Listing', 80, 'completed', 'بلاک سپرده حراجی: 2', '2026-04-29 10:46:49'),
(645, 50, 37, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 751901.00, 753901.00, 4000.00, 2000.00, 'App\\Models\\Listing', 80, 'completed', 'آزادسازی سپرده مزایده: 2', '2026-04-29 10:47:23'),
(646, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 1087500.00, 1089500.00, 6000.00, 4000.00, 'App\\Models\\Listing', 80, 'completed', 'آزادسازی سپرده برای خرید فوری: 2', '2026-04-29 10:47:23'),
(647, 49, 36, 'freeze_deposit', 40000.00, 0, 40000, NULL, NULL, 1089500.00, 1049500.00, 4000.00, 44000.00, 'App\\Models\\Listing', 80, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: 2', '2026-04-29 10:47:23'),
(648, 50, 37, 'deduct_frozen', 1000.00, 0, 1000, NULL, NULL, 753901.00, 754901.00, 2000.00, 0.00, 'App\\Models\\Listing', 79, 'completed', 'کارمزد بازنده حراجی: 1', '2026-04-29 10:48:23'),
(649, 51, 38, 'deposit', 1000.00, 0, 1000, NULL, NULL, 86560.00, 87560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کارمزد بازنده مزایده: 1', '2026-04-29 10:48:23'),
(650, 50, 37, 'release_deposit', 1000.00, 0, 1000, NULL, NULL, 753901.00, 754901.00, 2000.00, 0.00, 'App\\Models\\Listing', 79, 'completed', 'بازگشت سپرده (پس از کسر کارمزد): 1', '2026-04-29 10:48:23'),
(651, 49, 36, 'order_cancellation_penalty', -4000.00, 0, -4000, NULL, NULL, 1049500.00, 1045500.00, 44000.00, 44000.00, 'App\\Models\\Order', 56, 'completed', 'جریمه لغو سفارش #ORD-69F1E1BB0F181', '2026-04-29 10:49:06'),
(652, 51, 38, 'order_cancellation_penalty_revenue', 4000.00, 0, 4000, NULL, NULL, 87560.00, 91560.00, 0.00, 0.00, 'App\\Models\\Order', 56, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F1E1BB0F181', '2026-04-29 10:49:06'),
(653, 49, 36, 'unfreeze_refund', 40000.00, 0, 40000, NULL, NULL, 1045500.00, 1085500.00, 44000.00, 4000.00, 'App\\Models\\Order', 56, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F1E1BB0F181', '2026-04-29 10:49:06'),
(654, 49, 36, 'auction_payment', 2000.00, 0, 2000, NULL, NULL, 1085500.00, 1085500.00, 4000.00, 4000.00, 'App\\Models\\Listing', 81, 'completed', 'تبدیل سپرده به پرداخت: 3', '2026-04-29 10:50:01'),
(655, 49, 36, 'freeze_deposit', 18000.00, 0, 18000, NULL, NULL, 1085500.00, 1067500.00, 4000.00, 22000.00, 'App\\Models\\Listing', 81, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: 3', '2026-04-29 10:50:01'),
(656, 49, 36, 'order_cancellation_penalty', -2000.00, 0, -2000, NULL, NULL, 1067500.00, 1065500.00, 22000.00, 22000.00, 'App\\Models\\Order', 57, 'completed', 'جریمه لغو سفارش #ORD-20260429-KQLJWJ', '2026-04-29 10:50:37'),
(657, 51, 38, 'order_cancellation_penalty_revenue', 1000.00, 0, 1000, NULL, NULL, 91560.00, 92560.00, 0.00, 0.00, 'App\\Models\\Order', 57, 'completed', 'درآمد جریمه لغو سفارش #ORD-20260429-KQLJWJ', '2026-04-29 10:50:37'),
(658, 48, 35, 'deposit', 1000.00, 0, 1000, NULL, NULL, 339240.00, 340240.00, 0.00, 0.00, 'App\\Models\\Order', 57, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-20260429-KQLJWJ', '2026-04-29 10:50:37'),
(659, 49, 36, 'unfreeze_refund', 20000.00, 0, 20000, NULL, NULL, 1065500.00, 1085500.00, 22000.00, 2000.00, 'App\\Models\\Order', 57, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-20260429-KQLJWJ', '2026-04-29 10:50:37'),
(660, 48, 35, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 340240.00, 290240.00, 0.00, 0.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-04-29 10:54:16');
INSERT INTO `wallet_transactions` (`id`, `user_id`, `wallet_id`, `type`, `amount`, `tax_amount`, `final_amount`, `gateway`, `transaction_id`, `balance_before`, `balance_after`, `frozen_before`, `frozen_after`, `reference_type`, `reference_id`, `status`, `description`, `created_at`) VALUES
(661, 49, 36, 'deposit', 10000.00, 900, 10900, 'zarinpal', 'S00000000000000000000000000000051le2', 1085500.00, 1095500.00, 2000.00, 2000.00, NULL, 8126701, 'completed', 'شارژ کیف پول', '2026-04-29 10:55:33'),
(662, 49, 36, 'deposit', 10000.00, 900, 10900, 'zarinpal', 'S0000000000000000000000000000007ldo3', 1095500.00, 1105500.00, 2000.00, 2000.00, NULL, 8128101, 'completed', 'شارژ کیف پول', '2026-04-29 11:03:37'),
(663, 49, 36, 'deposit', 10000.00, 2000, 12000, 'zibal', '4561002213', 1105500.00, 1115500.00, 2000.00, 2000.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-04-29 11:07:36'),
(664, 48, 35, 'deposit', 10000.00, 1000, 11000, 'zarinpal', 'S0000000000000000000000000000003mddl', 290240.00, 300240.00, 0.00, 0.00, NULL, 8129201, 'completed', 'شارژ کیف پول', '2026-04-29 11:08:29'),
(665, 49, 36, 'deduct_frozen', 2000.00, 0, 2000, NULL, NULL, 1115500.00, 1115500.00, 2000.00, 0.00, 'App\\Models\\Listing', 79, 'completed', 'ضبط سپرده به دلیل عدم پرداخت: 1', '2026-04-29 13:30:02'),
(666, 51, 38, 'deposit', 1000.00, 0, 1000, NULL, NULL, 92560.00, 93560.00, 0.00, 0.00, NULL, NULL, 'completed', 'سهم سایت از سپرده ضبط شده: 1', '2026-04-29 13:30:02'),
(667, 48, 35, 'deposit', 1000.00, 0, 1000, NULL, NULL, 300240.00, 301240.00, 0.00, 0.00, NULL, NULL, 'completed', 'سهم فروشنده از سپرده ضبط شده: 1', '2026-04-29 13:30:02'),
(668, 49, 36, 'withdrawal', 10000.00, 0, 10000, NULL, NULL, 1115500.00, 1105500.00, 0.00, 0.00, NULL, NULL, 'completed', 'به دلیل دلخواه ادمین', '2026-04-29 14:34:02'),
(669, 49, 36, 'withdrawal', 20000.00, 0, 20000, NULL, NULL, 1105500.00, 1105500.00, 0.00, 0.00, 'App\\Models\\Order', 57, 'completed', 'پرداخت سفارش #ORD-20260429-KQLJWJ', '2026-04-29 14:37:01'),
(670, 51, 38, 'deposit', 2000.00, 0, 2000, NULL, NULL, 93560.00, 95560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260429-KQLJWJ', '2026-04-29 14:37:02'),
(671, 48, 35, 'deposit', 18000.00, 0, 18000, NULL, NULL, 301240.00, 319240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260429-KQLJWJ', '2026-04-29 14:37:02'),
(672, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 1105500.00, 1101500.00, 0.00, 4000.00, 'App\\Models\\Listing', 82, 'completed', 'بلاک سپرده حراجی: با پیشنهاد', '2026-04-29 14:50:21'),
(673, 50, 37, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 754901.00, 750901.00, 0.00, 4000.00, 'App\\Models\\Listing', 82, 'completed', 'بلاک سپرده حراجی: با پیشنهاد', '2026-04-29 14:50:55'),
(674, 50, 37, 'deduct_frozen', 2000.00, 0, 2000, NULL, NULL, 750901.00, 752901.00, 4000.00, 0.00, 'App\\Models\\Listing', 82, 'completed', 'کارمزد بازنده حراجی: با پیشنهاد', '2026-04-29 14:52:15'),
(675, 51, 38, 'deposit', 2000.00, 0, 2000, NULL, NULL, 95560.00, 97560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کارمزد بازنده مزایده: با پیشنهاد', '2026-04-29 14:52:15'),
(676, 50, 37, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 750901.00, 752901.00, 4000.00, 0.00, 'App\\Models\\Listing', 82, 'completed', 'بازگشت سپرده (پس از کسر کارمزد): با پیشنهاد', '2026-04-29 14:52:15'),
(677, 49, 36, 'auction_payment', 4000.00, 0, 4000, NULL, NULL, 1101500.00, 1101500.00, 4000.00, 4000.00, 'App\\Models\\Listing', 82, 'completed', 'تبدیل سپرده به پرداخت: با پیشنهاد', '2026-04-29 14:53:39'),
(678, 49, 36, 'freeze_deposit', 46000.00, 0, 46000, NULL, NULL, 1101500.00, 1055500.00, 4000.00, 50000.00, 'App\\Models\\Listing', 82, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: با پیشنهاد', '2026-04-29 14:53:39'),
(679, 49, 36, 'withdrawal', 50000.00, 0, 50000, NULL, NULL, 1055500.00, 1055500.00, 50000.00, 0.00, 'App\\Models\\Order', 58, 'completed', 'پرداخت سفارش #ORD-20260429-D8H6HA', '2026-04-29 14:54:37'),
(680, 51, 38, 'deposit', 5000.00, 0, 5000, NULL, NULL, 97560.00, 102560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260429-D8H6HA', '2026-04-29 14:54:37'),
(681, 48, 35, 'deposit', 45000.00, 0, 45000, NULL, NULL, 319240.00, 364240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260429-D8H6HA', '2026-04-29 14:54:37'),
(682, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 1055500.00, 1053500.00, 0.00, 2000.00, 'App\\Models\\Listing', 84, 'completed', 'بلاک سپرده حراجی: پیشنهاد', '2026-04-29 15:23:11'),
(683, 49, 36, 'freeze_deposit', 2000.00, 0, 2000, NULL, NULL, 1053500.00, 1051500.00, 2000.00, 4000.00, 'App\\Models\\Listing', 83, 'completed', 'بلاک سپرده حراجی: فوری', '2026-04-29 15:23:15'),
(684, 49, 36, 'release_deposit', 2000.00, 0, 2000, NULL, NULL, 1051500.00, 1053500.00, 4000.00, 2000.00, 'App\\Models\\Listing', 83, 'completed', 'آزادسازی سپرده برای خرید فوری: فوری', '2026-04-29 15:23:26'),
(685, 49, 36, 'freeze_deposit', 40000.00, 0, 40000, NULL, NULL, 1053500.00, 1013500.00, 2000.00, 42000.00, 'App\\Models\\Listing', 83, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: فوری', '2026-04-29 15:23:26'),
(686, 49, 36, 'auction_payment', 2000.00, 0, 2000, NULL, NULL, 1013500.00, 1013500.00, 42000.00, 42000.00, 'App\\Models\\Listing', 84, 'completed', 'تبدیل سپرده به پرداخت: پیشنهاد', '2026-04-29 15:24:38'),
(687, 49, 36, 'freeze_deposit', 8000.00, 0, 8000, NULL, NULL, 1013500.00, 1005500.00, 42000.00, 50000.00, 'App\\Models\\Listing', 84, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: پیشنهاد', '2026-04-29 15:24:38'),
(688, 49, 36, 'withdrawal', 10000.00, 0, 10000, NULL, NULL, 1005500.00, 1005500.00, 50000.00, 40000.00, 'App\\Models\\Order', 60, 'completed', 'پرداخت سفارش #ORD-20260429-HKFOSY', '2026-04-29 15:25:26'),
(689, 51, 38, 'deposit', 1000.00, 0, 1000, NULL, NULL, 102560.00, 103560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260429-HKFOSY', '2026-04-29 15:25:26'),
(690, 48, 35, 'deposit', 9000.00, 0, 9000, NULL, NULL, 364240.00, 373240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260429-HKFOSY', '2026-04-29 15:25:26'),
(691, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 1005500.00, 1001500.00, 40000.00, 44000.00, 'App\\Models\\Listing', 85, 'completed', 'بلاک سپرده حراجی: خرید با پیشنهادددد', '2026-04-29 17:47:47'),
(692, 49, 36, 'auction_payment', 4000.00, 0, 4000, NULL, NULL, 1001500.00, 1001500.00, 44000.00, 44000.00, 'App\\Models\\Listing', 85, 'completed', 'تبدیل سپرده به پرداخت: خرید با پیشنهادددد', '2026-04-29 17:48:41'),
(693, 49, 36, 'freeze_deposit', 26000.00, 0, 26000, NULL, NULL, 1001500.00, 975500.00, 44000.00, 70000.00, 'App\\Models\\Listing', 85, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: خرید با پیشنهادددد', '2026-04-29 17:48:41'),
(694, 49, 36, 'withdrawal', 30000.00, 0, 30000, NULL, NULL, 975500.00, 975500.00, 70000.00, 40000.00, 'App\\Models\\Order', 61, 'completed', 'پرداخت سفارش #ORD-20260429-SQEME2', '2026-04-29 17:48:56'),
(695, 51, 38, 'deposit', 3000.00, 0, 3000, NULL, NULL, 103560.00, 106560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260429-SQEME2', '2026-04-29 17:48:56'),
(696, 48, 35, 'deposit', 27000.00, 0, 27000, NULL, NULL, 373240.00, 400240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260429-SQEME2', '2026-04-29 17:48:56'),
(697, 49, 36, 'freeze_deposit', 4000.00, 0, 4000, NULL, NULL, 975500.00, 971500.00, 40000.00, 44000.00, 'App\\Models\\Listing', 86, 'completed', 'بلاک سپرده حراجی: 5252', '2026-04-30 05:07:51'),
(698, 49, 36, 'release_deposit', 4000.00, 0, 4000, NULL, NULL, 971500.00, 975500.00, 44000.00, 40000.00, 'App\\Models\\Listing', 86, 'completed', 'آزادسازی سپرده مزایده: 5252', '2026-04-30 07:45:02'),
(699, 49, 36, 'deduct_frozen', 2000.00, 0, 2000, NULL, NULL, 975500.00, 975500.00, 40000.00, 38000.00, 'App\\Models\\Listing', 72, 'completed', 'ضبط سپرده به دلیل عدم پرداخت: haraj1', '2026-04-30 09:16:02'),
(700, 51, 38, 'deposit', 1000.00, 0, 1000, NULL, NULL, 106560.00, 107560.00, 0.00, 0.00, NULL, NULL, 'completed', 'سهم سایت از سپرده ضبط شده: haraj1', '2026-04-30 09:16:02'),
(701, 48, 35, 'deposit', 1000.00, 0, 1000, NULL, NULL, 400240.00, 401240.00, 0.00, 0.00, NULL, NULL, 'completed', 'سهم فروشنده از سپرده ضبط شده: haraj1', '2026-04-30 09:16:02'),
(702, 49, 36, 'order_cancellation_penalty', -4000.00, 0, -4000, NULL, NULL, 975500.00, 971500.00, 38000.00, 38000.00, 'App\\Models\\Order', 59, 'completed', 'جریمه لغو سفارش #ORD-69F2226ED38F7', '2026-04-30 09:23:49'),
(703, 51, 38, 'order_cancellation_penalty_revenue', 2000.00, 0, 2000, NULL, NULL, 107560.00, 109560.00, 0.00, 0.00, 'App\\Models\\Order', 59, 'completed', 'درآمد جریمه لغو سفارش #ORD-69F2226ED38F7', '2026-04-30 09:23:49'),
(704, 48, 35, 'deposit', 2000.00, 0, 2000, NULL, NULL, 401240.00, 403240.00, 0.00, 0.00, 'App\\Models\\Order', 59, 'completed', 'سهم فروشنده از جریمه لغو سفارش #ORD-69F2226ED38F7', '2026-04-30 09:23:49'),
(705, 49, 36, 'unfreeze_refund', 40000.00, 0, 40000, NULL, NULL, 971500.00, 1009500.00, 38000.00, 0.00, 'App\\Models\\Order', 59, 'completed', 'بازگشت وجه سفارش لغو شده #ORD-69F2226ED38F7', '2026-04-30 09:23:49'),
(706, 49, 36, 'freeze_deposit', 80000.00, 0, 80000, NULL, NULL, 1009500.00, 929500.00, 0.00, 80000.00, 'App\\Models\\Listing', 87, 'completed', 'بلاک سپرده حراجی: موس گیمینگ', '2026-05-02 09:12:28'),
(707, 50, 37, 'freeze_deposit', 80000.00, 0, 80000, NULL, NULL, 752901.00, 672901.00, 0.00, 80000.00, 'App\\Models\\Listing', 87, 'completed', 'بلاک سپرده حراجی: موس گیمینگ', '2026-05-02 09:38:18'),
(708, 49, 36, 'deposit', 100000000.00, 10000000, 110000000, 'zibal', '4566874235', 929500.00, 100929500.00, 80000.00, 80000.00, NULL, NULL, 'completed', 'شارژ کیف پول', '2026-05-03 08:31:53'),
(709, 49, 36, 'withdrawal', 10000000.00, 0, 10000000, NULL, NULL, 100929500.00, 90929500.00, 80000.00, 80000.00, NULL, NULL, 'completed', 'برداشت از حساب - تایید شده توسط ادمین', '2026-05-03 08:33:13'),
(710, 49, 36, 'freeze_deposit', 220000.00, 0, 220000, NULL, NULL, 90929500.00, 90709500.00, 80000.00, 300000.00, 'App\\Models\\Listing', 92, 'completed', 'بلاک سپرده حراجی: ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر', '2026-05-03 08:37:35'),
(711, 50, 37, 'freeze_deposit', 220000.00, 0, 220000, NULL, NULL, 672901.00, 452901.00, 80000.00, 300000.00, 'App\\Models\\Listing', 92, 'completed', 'بلاک سپرده حراجی: ادکلن مردانه نیفتی مدل ساواج دیور با رایحه خنک حجم 100 میلی‌لیتر', '2026-05-03 08:40:21'),
(712, 50, 37, 'deposit', 500000.00, 50000, 550000, 'zarinpal', NULL, 452901.00, 452901.00, 300000.00, 300000.00, NULL, NULL, 'failed', 'شارژ کیف پول', '2026-05-03 08:43:53'),
(713, 50, 37, 'deposit', 10000.00, 1000, 11000, 'zarinpal', 'S000000000000000000000000000000nv582', 452901.00, 452901.00, 300000.00, 300000.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-05-03 08:44:19'),
(714, 50, 37, 'deposit', 30000.00, 3000, 33000, 'zarinpal', 'S0000000000000000000000000000006zpoo', 452901.00, 482901.00, 300000.00, 300000.00, NULL, 9750401, 'completed', 'شارژ کیف پول', '2026-05-03 08:45:21'),
(715, 50, 37, 'freeze_deposit', 460000.00, 0, 460000, NULL, NULL, 482901.00, 22901.00, 300000.00, 760000.00, 'App\\Models\\Listing', 91, 'completed', 'بلاک سپرده حراجی: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-03 08:45:38'),
(716, 50, 37, 'deposit', 1000000.00, 100000, 1100000, 'zibal', '4566896701', 22901.00, 22901.00, 760000.00, 760000.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-05-03 08:46:42'),
(717, 50, 37, 'deposit', 1000000.00, 100000, 1100000, 'zarinpal', 'S000000000000000000000000000000jgpgp', 22901.00, 22901.00, 760000.00, 760000.00, NULL, NULL, 'pending', 'شارژ کیف پول', '2026-05-03 08:48:04'),
(718, 50, 37, 'deposit', 1000000.00, 100000, 1100000, 'zarinpal', 'S00000000000000000000000000000052g2p', 22901.00, 1022901.00, 760000.00, 760000.00, NULL, 9752101, 'completed', 'شارژ کیف پول', '2026-05-03 08:48:11'),
(719, 50, 37, 'freeze_deposit', 700000.00, 0, 700000, NULL, NULL, 1022901.00, 322901.00, 760000.00, 1460000.00, 'App\\Models\\Listing', 95, 'completed', 'بلاک سپرده حراجی: خردکن 3 لیتری گوسونیک مدل GSC-503', '2026-05-03 08:48:24'),
(720, 49, 36, 'freeze_deposit', 700000.00, 0, 700000, NULL, NULL, 90709500.00, 90009500.00, 300000.00, 1000000.00, 'App\\Models\\Listing', 95, 'completed', 'بلاک سپرده حراجی: خردکن 3 لیتری گوسونیک مدل GSC-503', '2026-05-03 08:48:52'),
(721, 50, 37, 'release_deposit', 700000.00, 0, 700000, NULL, NULL, 322901.00, 1022901.00, 1460000.00, 760000.00, 'App\\Models\\Listing', 95, 'completed', 'آزادسازی سپرده مزایده: خردکن 3 لیتری گوسونیک مدل GSC-503', '2026-05-03 08:49:05'),
(722, 49, 36, 'release_deposit', 700000.00, 0, 700000, NULL, NULL, 90009500.00, 90709500.00, 1000000.00, 300000.00, 'App\\Models\\Listing', 95, 'completed', 'آزادسازی سپرده برای خرید فوری: خردکن 3 لیتری گوسونیک مدل GSC-503', '2026-05-03 08:49:05'),
(723, 49, 36, 'freeze_deposit', 4080000.00, 0, 4080000, NULL, NULL, 90709500.00, 86629500.00, 300000.00, 4380000.00, 'App\\Models\\Listing', 95, 'completed', 'بلاک مبلغ خرید فوری + هزینه ارسال: خردکن 3 لیتری گوسونیک مدل GSC-503', '2026-05-03 08:49:05'),
(724, 49, 36, 'withdrawal', 4080000.00, 0, 4080000, NULL, NULL, 86629500.00, 86629500.00, 4380000.00, 300000.00, 'App\\Models\\Order', 62, 'completed', 'پرداخت سفارش #ORD-69F70C01DAFDC', '2026-05-03 08:54:44'),
(725, 51, 38, 'deposit', 408000.00, 0, 408000, NULL, NULL, 109560.00, 517560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-69F70C01DAFDC', '2026-05-03 08:54:44'),
(726, 48, 35, 'deposit', 3672000.00, 0, 3672000, NULL, NULL, 403240.00, 4075240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-69F70C01DAFDC', '2026-05-03 08:54:44'),
(727, 49, 36, 'freeze_deposit', 460000.00, 0, 460000, NULL, NULL, 86629500.00, 86169500.00, 300000.00, 760000.00, 'App\\Models\\Listing', 91, 'completed', 'بلاک سپرده حراجی: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:37:46'),
(728, 50, 37, 'deduct_frozen', 230000.00, 0, 230000, NULL, NULL, 1022901.00, 1252901.00, 760000.00, 300000.00, 'App\\Models\\Listing', 91, 'completed', 'کارمزد بازنده حراجی: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:38:47'),
(729, 51, 38, 'deposit', 230000.00, 0, 230000, NULL, NULL, 517560.00, 747560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کارمزد بازنده مزایده: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:38:47'),
(730, 50, 37, 'release_deposit', 230000.00, 0, 230000, NULL, NULL, 1022901.00, 1252901.00, 760000.00, 300000.00, 'App\\Models\\Listing', 91, 'completed', 'بازگشت سپرده (پس از کسر کارمزد): سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:38:47'),
(731, 49, 36, 'auction_payment', 460000.00, 0, 460000, NULL, NULL, 86169500.00, 86169500.00, 760000.00, 760000.00, 'App\\Models\\Listing', 91, 'completed', 'تبدیل سپرده به پرداخت: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:45:38'),
(732, 49, 36, 'freeze_deposit', 1900000.00, 0, 1900000, NULL, NULL, 86169500.00, 84269500.00, 760000.00, 2660000.00, 'App\\Models\\Listing', 91, 'completed', 'بلاک مبلغ باقیمانده + هزینه ارسال: سکه 0.1 گرمی طلا 18 عیار پارسیان', '2026-05-04 06:45:38'),
(733, 49, 36, 'withdrawal', 2360000.00, 0, 2360000, NULL, NULL, 84269500.00, 84269500.00, 2660000.00, 300000.00, 'App\\Models\\Order', 63, 'completed', 'پرداخت سفارش #ORD-20260504-RA7I4R', '2026-05-04 06:58:40'),
(734, 51, 38, 'deposit', 231000.00, 0, 231000, NULL, NULL, 747560.00, 978560.00, 0.00, 0.00, NULL, NULL, 'completed', 'کمیسیون سفارش #ORD-20260504-RA7I4R', '2026-05-04 06:58:40'),
(735, 48, 35, 'deposit', 2129000.00, 0, 2129000, NULL, NULL, 4075240.00, 6204240.00, 0.00, 0.00, NULL, NULL, 'completed', 'فروش محصول - سفارش #ORD-20260504-RA7I4R', '2026-05-04 06:58:40');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal_requests`
--

CREATE TABLE `withdrawal_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `amount` bigint UNSIGNED NOT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `card_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sheba_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `national_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reject_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdrawal_requests`
--

INSERT INTO `withdrawal_requests` (`id`, `user_id`, `amount`, `full_name`, `bank_name`, `card_number`, `sheba_number`, `national_id`, `status`, `reject_reason`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(5, 48, 50000, 'فرناد باباپور', 'ملی', '1234567891234567', 'Ir1234567891234567890123', '0925331139', 'approved', NULL, 44, '2026-04-27 14:42:27', '2026-04-27 14:28:42', '2026-04-27 14:42:27'),
(6, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', 'للبذلبذ', 44, '2026-04-29 09:10:40', '2026-04-29 08:47:19', '2026-04-29 09:10:40'),
(7, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', '22', 44, '2026-04-29 09:22:49', '2026-04-29 09:11:07', '2026-04-29 09:22:49'),
(8, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', '66', 44, '2026-04-29 09:31:23', '2026-04-29 09:24:02', '2026-04-29 09:31:23'),
(9, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'approved', NULL, 44, '2026-04-29 09:33:46', '2026-04-29 09:32:11', '2026-04-29 09:33:46'),
(10, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', 'ببی', 44, '2026-04-29 09:42:16', '2026-04-29 09:34:32', '2026-04-29 09:42:16'),
(11, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', 'فاقفافق', 44, '2026-04-29 09:55:20', '2026-04-29 09:42:55', '2026-04-29 09:55:20'),
(12, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'approved', NULL, 44, '2026-04-29 09:57:08', '2026-04-29 09:56:16', '2026-04-29 09:57:08'),
(13, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', 'دذد', 44, '2026-04-29 10:15:30', '2026-04-29 09:57:41', '2026-04-29 10:15:30'),
(14, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', '222', 44, '2026-04-29 10:35:33', '2026-04-29 10:16:17', '2026-04-29 10:35:33'),
(15, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'approved', NULL, 44, '2026-04-29 10:37:51', '2026-04-29 10:36:24', '2026-04-29 10:37:51'),
(16, 50, 200000, 'فرناد باباپور', 'ukyuk', '1234567891234567', 'ir1111111111111111111111', '0925331139', 'approved', NULL, 44, '2026-04-29 11:07:23', '2026-04-29 10:59:46', '2026-04-29 11:07:23'),
(17, 48, 50000, 'sdvss', 'سیرریس', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', '222', 44, '2026-04-29 11:27:43', '2026-04-29 11:25:21', '2026-04-29 11:27:43'),
(18, 48, 50000, 'sdvss', 'ewfewf', '1231231231231231', 'ir1111111111111111111111', '0925331139', 'rejected', '54646', 44, '2026-04-29 11:45:59', '2026-04-29 11:29:08', '2026-04-29 11:45:59'),
(19, 48, 50000, 'sdvss', 'سیرریس', '1231231231231231', 'ir1111111111111111111111', '0925331138', 'approved', NULL, 44, '2026-04-29 14:24:16', '2026-04-29 11:57:12', '2026-04-29 14:24:16'),
(20, 49, 10000000, 'تست', 'ملی', '1231231231231231', 'ir1111111111111111111111', '0925332256', 'approved', NULL, 44, '2026-05-03 12:03:13', '2026-05-03 12:02:45', '2026-05-03 12:03:13'),
(21, 49, 5000000, 'تست', 'ملی', '1231231231231231', 'ir1111111111111111111111', '0925332256', 'rejected', 'کدملی کاربر با اطلاعات کارت وارد شده مطابقت ندارد.', 44, '2026-05-03 12:04:29', '2026-05-03 12:03:48', '2026-05-03 12:04:29'),
(22, 48, 1000000, 'فرناد باباپور', 'ملی', '1234567891234567', 'IR1234567891234567891234', '0925331145', 'pending', NULL, NULL, NULL, '2026-05-04 11:07:02', '2026-05-04 11:07:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_action_logs`
--
ALTER TABLE `admin_action_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_action_logs_admin_id_index` (`admin_id`),
  ADD KEY `admin_action_logs_target_type_target_id_index` (`target_type`,`target_id`),
  ADD KEY `admin_action_logs_created_at_index` (`created_at`),
  ADD KEY `admin_action_logs_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `auction_participations`
--
ALTER TABLE `auction_participations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participation` (`listing_id`,`user_id`),
  ADD KEY `auction_participations_user_id_foreign` (`user_id`),
  ADD KEY `idx_listing_user` (`listing_id`,`user_id`),
  ADD KEY `idx_deposit_status` (`deposit_status`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_amount` (`amount`),
  ADD KEY `idx_listing_amount` (`listing_id`,`amount`),
  ADD KEY `idx_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_user_id_unique` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_listing_id_foreign` (`listing_id`),
  ADD KEY `idx_cart_listing` (`cart_id`,`listing_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_is_active_index` (`parent_id`,`is_active`),
  ADD KEY `categories_slug_index` (`slug`);

--
-- Indexes for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_attributes_category_id_foreign` (`category_id`);

--
-- Indexes for table `category_commissions`
--
ALTER TABLE `category_commissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_commissions_category_id_unique` (`category_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `homepage_settings`
--
ALTER TABLE `homepage_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `homepage_settings_key_unique` (`key`);

--
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `listings_slug_unique` (`slug`),
  ADD KEY `listings_highest_bidder_id_foreign` (`highest_bidder_id`),
  ADD KEY `listings_current_winner_id_foreign` (`current_winner_id`),
  ADD KEY `listings_start_time_index` (`starts_at`),
  ADD KEY `listings_end_time_index` (`ends_at`),
  ADD KEY `listings_finalization_deadline_index` (`finalization_deadline`),
  ADD KEY `listings_status_index` (`status`),
  ADD KEY `idx_status_type` (`status`),
  ADD KEY `idx_seller_status` (`seller_id`,`status`),
  ADD KEY `idx_status_end_time` (`status`,`ends_at`),
  ADD KEY `listings_category_id_index` (`category_id`);

--
-- Indexes for table `listing_attribute_values`
--
ALTER TABLE `listing_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `listing_attribute_values_listing_id_category_attribute_id_unique` (`listing_id`,`category_attribute_id`),
  ADD KEY `listing_attribute_values_category_attribute_id_foreign` (`category_attribute_id`);

--
-- Indexes for table `listing_comments`
--
ALTER TABLE `listing_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `listing_comments_approved_by_foreign` (`approved_by`),
  ADD KEY `listing_comments_listing_id_status_index` (`listing_id`,`status`),
  ADD KEY `listing_comments_user_id_type_index` (`user_id`,`type`),
  ADD KEY `listing_comments_parent_id_index` (`parent_id`),
  ADD KEY `listing_comments_listing_id_rating_index` (`listing_id`);

--
-- Indexes for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_display_order` (`listing_id`,`display_order`);

--
-- Indexes for table `listing_pending_changes`
--
ALTER TABLE `listing_pending_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `listing_pending_changes_approved_by_foreign` (`approved_by`),
  ADD KEY `listing_pending_changes_listing_id_status_index` (`listing_id`,`status`);

--
-- Indexes for table `listing_shipping`
--
ALTER TABLE `listing_shipping`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_listing_shipping` (`listing_id`,`shipping_method_id`),
  ADD KEY `listing_shipping_shipping_method_id_foreign` (`shipping_method_id`);

--
-- Indexes for table `melipayamak_settings`
--
ALTER TABLE `melipayamak_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`),
  ADD UNIQUE KEY `newsletter_subscribers_unsubscribe_token_unique` (`unsubscribe_token`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_type_index` (`type`),
  ADD KEY `notifications_is_read_index` (`is_read`);

--
-- Indexes for table `notification_queue`
--
ALTER TABLE `notification_queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_queue_status_created_at_index` (`status`,`created_at`),
  ADD KEY `notification_queue_event_key_index` (`event_key`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notification_settings_event_key_unique` (`event_key`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_shipping_method_id_foreign` (`shipping_method_id`),
  ADD KEY `idx_order_number` (`order_number`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_buyer_status_orders` (`buyer_id`,`status`),
  ADD KEY `idx_seller_status_orders` (`seller_id`,`status`),
  ADD KEY `idx_orders_created_at` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_listing_id_foreign` (`listing_id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otp_codes_phone_purpose_index` (`phone`,`purpose`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `seller_reviews`
--
ALTER TABLE `seller_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_reviews_buyer_id_order_id_unique` (`buyer_id`,`order_id`),
  ADD KEY `seller_reviews_order_id_foreign` (`order_id`),
  ADD KEY `seller_reviews_approved_by_foreign` (`approved_by`),
  ADD KEY `seller_reviews_seller_id_status_index` (`seller_id`,`status`),
  ADD KEY `seller_reviews_buyer_id_order_id_index` (`buyer_id`,`order_id`);

--
-- Indexes for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipping_methods_created_by_foreign` (`created_by`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `sms_providers`
--
ALTER TABLE `sms_providers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stores_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `stores_slug_unique` (`slug`),
  ADD KEY `stores_slug_index` (`slug`),
  ADD KEY `stores_is_active_index` (`is_active`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_ticket_number_unique` (`ticket_number`),
  ADD KEY `tickets_creator_id_status_index` (`creator_id`,`status`),
  ADD KEY `tickets_recipient_id_status_index` (`recipient_id`,`status`),
  ADD KEY `tickets_listing_id_index` (`listing_id`);

--
-- Indexes for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_messages_user_id_foreign` (`user_id`),
  ADD KEY `ticket_messages_ticket_id_created_at_index` (`ticket_id`,`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_email_index` (`email`),
  ADD KEY `users_username_index` (`username`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_seller_rating_index` (`seller_rating`),
  ADD KEY `users_phone_index` (`phone`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallets_user_id_unique` (`user_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_reference` (`reference_type`,`reference_id`),
  ADD KEY `idx_wallet_type_date` (`wallet_id`,`type`,`created_at`),
  ADD KEY `idx_type_status_created` (`type`,`status`,`created_at`),
  ADD KEY `idx_gateway_status` (`gateway`,`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `withdrawal_requests_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `withdrawal_requests_user_id_status_index` (`user_id`,`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_action_logs`
--
ALTER TABLE `admin_action_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auction_participations`
--
ALTER TABLE `auction_participations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=235;

--
-- AUTO_INCREMENT for table `category_attributes`
--
ALTER TABLE `category_attributes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category_commissions`
--
ALTER TABLE `category_commissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homepage_settings`
--
ALTER TABLE `homepage_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listing_attribute_values`
--
ALTER TABLE `listing_attribute_values`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `listing_comments`
--
ALTER TABLE `listing_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `listing_images`
--
ALTER TABLE `listing_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `listing_pending_changes`
--
ALTER TABLE `listing_pending_changes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listing_shipping`
--
ALTER TABLE `listing_shipping`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=236;

--
-- AUTO_INCREMENT for table `melipayamak_settings`
--
ALTER TABLE `melipayamak_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notification_queue`
--
ALTER TABLE `notification_queue`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=236;

--
-- AUTO_INCREMENT for table `notification_settings`
--
ALTER TABLE `notification_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seller_reviews`
--
ALTER TABLE `seller_reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT for table `sms_providers`
--
ALTER TABLE `sms_providers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=736;

--
-- AUTO_INCREMENT for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_action_logs`
--
ALTER TABLE `admin_action_logs`
  ADD CONSTRAINT `admin_action_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admin_action_logs_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auction_participations`
--
ALTER TABLE `auction_participations`
  ADD CONSTRAINT `auction_participations_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auction_participations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `bids_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bids_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD CONSTRAINT `category_attributes_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_commissions`
--
ALTER TABLE `category_commissions`
  ADD CONSTRAINT `category_commissions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listings`
--
ALTER TABLE `listings`
  ADD CONSTRAINT `listings_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listings_current_winner_id_foreign` FOREIGN KEY (`current_winner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listings_highest_bidder_id_foreign` FOREIGN KEY (`highest_bidder_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listings_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_attribute_values`
--
ALTER TABLE `listing_attribute_values`
  ADD CONSTRAINT `listing_attribute_values_category_attribute_id_foreign` FOREIGN KEY (`category_attribute_id`) REFERENCES `category_attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listing_attribute_values_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_comments`
--
ALTER TABLE `listing_comments`
  ADD CONSTRAINT `listing_comments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listing_comments_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listing_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `listing_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listing_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD CONSTRAINT `listing_images_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_pending_changes`
--
ALTER TABLE `listing_pending_changes`
  ADD CONSTRAINT `listing_pending_changes_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listing_pending_changes_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_shipping`
--
ALTER TABLE `listing_shipping`
  ADD CONSTRAINT `listing_shipping_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listing_shipping_shipping_method_id_foreign` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_shipping_method_id_foreign` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seller_reviews`
--
ALTER TABLE `seller_reviews`
  ADD CONSTRAINT `seller_reviews_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `seller_reviews_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seller_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seller_reviews_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  ADD CONSTRAINT `shipping_methods_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stores`
--
ALTER TABLE `stores`
  ADD CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD CONSTRAINT `ticket_messages_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD CONSTRAINT `withdrawal_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `withdrawal_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
