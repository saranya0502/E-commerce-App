-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 07:14 AM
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
-- Database: `adminpanel`
--

-- --------------------------------------------------------

--
-- Table structure for table `address_books`
--

CREATE TABLE `address_books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `customer_type` tinyint(1) NOT NULL DEFAULT 1,
  `title` varchar(50) DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `country` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `address_books`
--

INSERT INTO `address_books` (`id`, `customer_id`, `customer_type`, `title`, `phone`, `email`, `address`, `landmark`, `city`, `state`, `pincode`, `country`, `latitude`, `longitude`, `is_default`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'office', '8907654321', 'saranyaanath2005@gmail.com', 'Ttuicorin', NULL, 'tcr', 'Tamil Nadu', '602022', 'India', NULL, NULL, 0, 1, '2025-11-26 19:16:51', '2025-11-26 19:16:51'),
(2, 12, 1, 'Home', '8907654321', NULL, 'degfthyjnuk', NULL, 'Tuticorin', 'tamil nadu', '567890', 'India', NULL, NULL, 0, 1, '2025-11-26 20:17:24', '2025-11-26 20:17:24'),
(3, 1, 1, 'Home', '9876543210', NULL, '123 Main St', NULL, 'Chennai', 'Tamil Nadu', '600001', 'India', NULL, NULL, 0, 1, '2025-11-27 15:57:21', '2025-11-27 16:24:36'),
(5, 23, 1, NULL, '8907654321', NULL, 'erdtfghjn', NULL, 'tcr', 'Tamil Nadu', '628202', 'India', NULL, NULL, 0, 1, '2025-11-27 16:54:30', '2025-11-27 16:54:30'),
(6, 1, 1, 'Home', '8907654321', NULL, 'tfghyujk', NULL, 'tcr', 'Tamil Nadu', '890765', 'India', 38.8951000, 77.0436000, 0, 1, '2025-11-27 16:57:21', '2025-11-27 16:57:21'),
(7, 1, 1, NULL, '8907654321', NULL, 'gfhjmn,', NULL, 'tcr', 'Tamil Nadu', '602022', 'India', 88.9908000, 80.0087000, 0, 1, '2025-11-27 17:14:01', '2025-11-27 17:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_type` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = guest, 1 = registered',
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price_at_add_time` decimal(10,2) NOT NULL,
  `taxable` tinyint(1) NOT NULL DEFAULT 0,
  `tax_rate` decimal(5,2) DEFAULT NULL,
  `tax_amount` decimal(10,2) DEFAULT NULL,
  `row_total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `customer_id`, `user_type`, `product_id`, `quantity`, `price_at_add_time`, `taxable`, `tax_rate`, `tax_amount`, `row_total`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 1, 1, 5, 10.00, 1, 0.20, 0.10, 50.10, '2025-11-22 15:12:40', '2025-11-22 16:20:45', 1),
(3, 25, 1, 3, 1, 10.00, 1, 0.10, 0.01, 10.01, '2025-11-22 16:54:04', '2025-11-22 16:54:04', 1),
(4, 1, 1, 4, 1, 60.00, 1, 2.00, 1.20, 61.20, '2025-11-22 17:30:15', '2025-11-22 17:30:15', 1),
(5, 6, 1, 2, 2, 50.00, 1, 3.00, 3.00, 103.00, '2025-11-22 19:00:47', '2025-11-22 19:00:47', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cart_totals`
--

CREATE TABLE `cart_totals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon_code` varchar(255) DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `items_count` int(11) NOT NULL DEFAULT 0,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_totals`
--

INSERT INTO `cart_totals` (`id`, `customer_id`, `subtotal`, `tax`, `shipping`, `discount`, `total`, `coupon_code`, `coupon_id`, `items_count`, `currency`, `created_at`, `updated_at`) VALUES
(1, 1, 110.00, 1.30, 50.00, 0.00, 161.30, NULL, NULL, 6, 'INR', '2025-11-22 15:12:40', '2025-11-22 17:30:15'),
(2, 6, 100.00, 3.00, 50.00, 0.00, 153.00, NULL, NULL, 2, 'INR', '2025-11-22 16:41:58', '2025-11-22 20:21:48'),
(3, 25, 10.00, 0.01, 50.00, 0.00, 60.01, NULL, NULL, 1, 'INR', '2025-11-22 16:54:04', '2025-11-22 16:54:04');

-- --------------------------------------------------------

--
-- Table structure for table `child_categories`
--

CREATE TABLE `child_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sub_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `childimage` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `child_categories`
--

INSERT INTO `child_categories` (`id`, `sub_category_id`, `name`, `childimage`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'Classic Lollipop', 'uploads/childcategory/1764097179_download (1).jpg', 'classic-lollipop', 'active', '2025-11-26 02:59:39', '2025-11-26 02:59:39'),
(2, 2, 'Color jelly', 'uploads/childcategory/1764099092_Knox Blox_ Quick, Easy Finger Jello (Just 3 Ingredients!).jpg', 'color-jelly', 'active', '2025-11-26 03:31:32', '2025-11-26 03:31:32'),
(3, 4, 'Inippu mittai', 'uploads/childcategory/1764099500_Ever since i tried varutha kari at karaikudi chain….jpg', 'inippu-mittai', 'active', '2025-11-26 03:38:20', '2025-11-26 03:38:20');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('percentage','fixed') NOT NULL,
  `value` decimal(8,2) NOT NULL,
  `min_amount` decimal(10,2) DEFAULT NULL,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `per_user_limit` int(11) DEFAULT NULL,
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `description`, `type`, `value`, `min_amount`, `max_discount`, `usage_limit`, `used_count`, `per_user_limit`, `start_date`, `end_date`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(3, '13', 'ddddddddddddd', 'percentage', 0.03, 0.02, 0.02, 2, 0, 2, '2025-11-01 08:00:00', '2025-11-10 09:00:00', 1, 2, '2025-11-20 19:09:32', '2025-11-20 19:49:46'),
(4, '10', 'ddddddddddddd', 'fixed', 2.00, 1.00, 1.00, 2, 0, 3, '2025-11-13 09:00:00', '2025-11-26 09:00:00', 1, 2, '2025-11-21 13:49:49', '2025-11-21 13:56:46'),
(7, 'SAVE10', '10% discount on all products', 'percentage', 10.00, 500.00, 1000.00, 100, 0, 5, '2025-11-21 16:32:08', '2025-12-21 16:32:08', 0, 2, '2025-11-21 16:32:08', '2025-11-22 15:59:13'),
(8, 'FLAT100', '₹100 flat discount', 'fixed', 100.00, 1000.00, NULL, 50, 0, 1, '2025-11-21 09:00:00', '2026-01-20 09:00:00', 1, 2, '2025-11-21 16:32:08', '2025-11-21 17:54:57'),
(9, 'WELCOME20', '20% discount for new users', 'percentage', 20.00, 0.00, 500.00, 200, 0, 1, '2025-11-21 16:32:08', '2026-02-19 16:32:08', 1, 2, '2025-11-21 16:32:08', '2025-11-21 16:32:08');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobilenumber` varchar(10) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pin` varchar(6) NOT NULL,
  `gender` enum('male','female','others') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `agree` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `username`, `email`, `password`, `mobilenumber`, `address`, `pin`, `gender`, `dob`, `profile_image`, `city`, `state`, `country`, `agree`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Saranya', 'saran@gmail.com', '$2y$10$cA0Kc5oykmwe0rvsL1YByOwwBSxk70jbQmP5NWwj6ZnkbJs96x7Me', '9087654332', 'fgfygjhub', '453216', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2025-11-13 14:47:46', '2025-11-29 22:51:34'),
(6, 'SaranyaAnanth', 'saranyaanath@gmail.com', '$2y$10$SK24AxAz1SC2H0Xb/vmqre9FF/Gb0vXpLzkpFieB7G4qCNmHbD.96', '7080906000', 'hgbjnkm', '908070', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2025-11-13 16:56:03', '2025-11-28 20:09:45'),
(11, 'Mathan', 'mathan@gmail.com', '$2y$10$y3CZ7vDaDjFtHCy8625RfeGZ9Dx/T7p0iTlCrcWsbNgdIoKJrWB12', '9487270587', 'tcr', '602802', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-11-15 00:13:31', '2025-11-15 00:13:31'),
(12, 'swetha mary', 'saranyaanath2005@gmail.com', '$2y$10$9AxS4XwGo3I2aFAKOaaWZ.e5G2sa6nJWjx77CERqPhAfyOA/IyYlW', '8925715384', 'Arumuganeri', '602802', 'female', '2025-11-08', '1763201397.jpg', 'tcr', 'Tamil Nadu', 'India', 1, 1, '2025-11-15 17:02:22', '2025-11-19 18:25:46'),
(17, 'saran', 'saran2@example.com', '$2y$10$TKivwVKaqZeD/Erl6rNdJO0oUeAGT0.7DI4oodkm0wEzGr/Nn6HFe', '8765430921', 'Chennai', '600001', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-18 16:01:35', '2025-11-18 16:01:35'),
(19, 'User1', 'user@gmail.com', '$2y$10$C/KfSOnDuUW3.ML0e9Y9u.RPL2cmGGR593yQ.2LjUitvrtavoFTuO', '6543217890', 'tuticorin', '897545', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-18 18:58:35', '2025-11-18 18:58:35'),
(23, 'User2', 'user2@gmail.com', '$2y$10$wsXjKa8lMR.mENWVOMyMIeSvyGfjwLtAvbJvC8b2J0Mcamh.I3lZW', '4455667788', 'tuticorin', '678908', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-18 19:32:13', '2025-11-18 19:32:13'),
(24, 'Save', 'save@gmail.com', '$2y$10$gVIzoZwuLhoILxc7cPqLeuEH4dU3r8ASjkNsu5rIC.nJtyVuXwqge', '2233445511', 'tuticorin', '543216', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-18 19:35:59', '2025-11-18 19:35:59'),
(25, 'UserName', 'username@gmail.com', '$2y$10$TrkXw3nuljYo6MPuqly1GOtC26QmnHtHaEqfUmKkyxpb0iLbHU26e', '7654890321', 'tuticorin', '456789', 'female', '2025-11-27', '1763544519.jpg', 'Tuticorin', 'Tamil Nadu', 'India', 0, 1, '2025-11-18 20:59:15', '2025-11-19 18:28:39'),
(26, 'testuser', 'test@example.com', '$2y$10$psYtRXo.z3qSxk32dEeHTO4DmTWOPgkmWx1D2APXu7ejygPKOBuZO', '9876543210', '123 Main St', '600001', 'female', '1999-05-10', '1763533391.png', 'Chennai', 'tamilnadu', 'India', 0, 0, '2025-11-19 14:48:11', '2025-11-28 20:09:55'),
(29, 'newuser456', 'newuser456@example.com', '$2y$10$yBoS4MTRtBnoyXNRvN1pRe7wq9v1dhqUJrBy.g4BpfSZtFZN8og0q', '9123450009', '123 Main Street', '600002', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-19 15:06:01', '2025-11-19 15:06:01'),
(30, 'shalini', 'shalini@gmail.com', '$2y$10$7ej0A2F5CDHSeSnUcx2K8uecvPM8PJlnX6TLr3QRIEIMvWekeRZLa', '7890654321', 'dsfvgbn', '456789', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-11-28 18:39:33', '2025-11-28 18:39:33');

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
-- Table structure for table `gsts`
--

CREATE TABLE `gsts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `default_tax_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `enable_auto_gst` tinyint(1) NOT NULL DEFAULT 1,
  `gst_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gst_rules`)),
  `rounding_method` enum('none','nearest','up','down') NOT NULL DEFAULT 'nearest',
  `last_updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gsts`
--

INSERT INTO `gsts` (`id`, `default_tax_rate`, `enable_auto_gst`, `gst_rules`, `rounding_method`, `last_updated_by`, `notes`, `created_at`, `updated_at`) VALUES
(2, 0.03, 1, '[]', 'nearest', 2, NULL, '2025-11-25 19:08:54', '2025-11-25 19:08:54'),
(3, 0.02, 1, '[]', 'nearest', 2, NULL, '2025-11-26 02:08:22', '2025-11-26 02:08:22'),
(5, 0.11, 1, '[]', 'nearest', 2, NULL, '2025-11-26 02:17:53', '2025-11-26 02:17:53');

-- --------------------------------------------------------

--
-- Table structure for table `hsn_codes`
--

CREATE TABLE `hsn_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(10) NOT NULL,
  `description` text DEFAULT NULL,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `cgst_rate` decimal(5,2) DEFAULT NULL,
  `sgst_rate` decimal(5,2) DEFAULT NULL,
  `igst_rate` decimal(5,2) DEFAULT NULL,
  `effective_from` date DEFAULT NULL,
  `effective_to` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `category` varchar(255) DEFAULT NULL,
  `last_updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hsn_codes`
--

INSERT INTO `hsn_codes` (`id`, `code`, `description`, `gst_rate`, `cgst_rate`, `sgst_rate`, `igst_rate`, `effective_from`, `effective_to`, `status`, `category`, `last_updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ab1', 'advsfrdthfyju', 0.09, NULL, NULL, NULL, NULL, NULL, 1, NULL, 2, '2025-11-25 20:45:23', '2025-11-25 21:11:36'),
(8, 'code2', NULL, 0.01, 0.01, 0.01, 0.01, '2025-11-22', '2025-11-27', 1, NULL, 2, '2025-11-26 01:52:52', '2025-11-26 01:52:52'),
(9, 'code3', NULL, 0.01, 0.01, 0.01, 0.01, '2025-11-22', '2025-11-27', 1, NULL, 2, '2025-11-26 01:53:48', '2025-11-26 01:53:48'),
(10, 'code5', NULL, 0.03, 0.03, 0.03, 0.06, '2025-12-05', '2025-12-29', 1, NULL, 2, '2025-11-26 02:07:53', '2025-11-26 02:07:53');

-- --------------------------------------------------------

--
-- Table structure for table `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `warehouse_location` varchar(255) DEFAULT NULL,
  `stock_level` int(11) NOT NULL DEFAULT 0,
  `reserved` int(11) NOT NULL DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 0,
  `last_stock_in` datetime DEFAULT NULL,
  `last_stock_out` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventories`
--

INSERT INTO `inventories` (`id`, `product_id`, `sku`, `warehouse_location`, `stock_level`, `reserved`, `reorder_level`, `last_stock_in`, `last_stock_out`, `created_at`, `updated_at`) VALUES
(1, 1, '2023', 'Chennai', 1000, 200, 300, '2025-11-12 00:00:00', '2025-11-24 00:00:00', '2025-11-26 03:03:25', '2025-11-26 03:03:25'),
(3, 2, '3330', 'Tirchy', 100, 20, 25, '2025-11-19 00:00:00', '2025-11-25 00:00:00', '2025-11-26 03:35:53', '2025-11-26 03:35:53'),
(4, 3, '2345', 'Tuty', 100, 20, 20, '2025-11-18 00:00:00', '2025-11-25 00:00:00', '2025-11-26 04:42:22', '2025-11-26 04:42:22'),
(5, 1, '1022', 'Tuty', 100, 10, 20, '2025-11-19 00:00:00', '2025-11-26 00:00:00', '2025-11-27 05:28:06', '2025-11-27 05:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `main_categories`
--

CREATE TABLE `main_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `main_categories`
--

INSERT INTO `main_categories` (`id`, `name`, `image`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Chocolate Candies', 'uploads/maincategory/1764096045_PRICES MAY VARY_ 8lb Chocolate Mix_ Indulge in an….jpg', 'chocolate-candies', 'active', '2025-11-26 02:40:45', '2025-11-26 02:40:45'),
(2, 'Jelly and gummy', 'uploads/maincategory/1764096276_download (2).jpg', 'jelly-and-gummy', 'active', '2025-11-26 02:41:26', '2025-11-26 02:44:36'),
(3, 'Lollipop and pops', 'uploads/maincategory/1764096295_download.jpg', 'lollipop-and-pops', 'active', '2025-11-26 02:43:28', '2025-11-26 02:44:55'),
(4, 'mittai', 'uploads/maincategory/1764099397_pop rice _ Taiwanese snack.jpg', 'mittai', 'active', '2025-11-26 03:36:37', '2025-11-26 03:36:37');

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
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2025_11_20_045712_create_coupons_table', 2),
(3, '2025_11_22_045437_create_carts_table', 3),
(4, '2025_11_22_051736_create_cart_totals_table', 4),
(5, '2025_11_24_094615_create_gsts_table', 5),
(6, '2025_11_24_095541_create_hsn_codes_table', 6),
(12, '2014_10_12_100000_create_password_resets_table', 1),
(13, '2019_08_19_000000_create_failed_jobs_table', 1),
(14, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(15, '2025_11_11_204724_create_users_table', 1),
(16, '2025_11_12_234536_create_main_categories_table', 1),
(17, '2025_11_12_234735_create_sub_categories_table', 1),
(18, '2025_11_12_234751_create_child_categories_table', 1),
(22, '2025_11_14_225559_create_products_table', 2),
(23, '2025_11_18_203946_create_inventories_table', 2),
(24, '2025_11_24_202710_create_notifications_table', 2),
(25, '2025_11_26_093023_create_address_books_table', 7),
(26, '2025_11_27_101051_create_offers_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('normal','high','admin') NOT NULL DEFAULT 'normal',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `from_id` bigint(20) UNSIGNED DEFAULT NULL,
  `from_role` enum('admin','customer') DEFAULT NULL,
  `ref_id` varchar(255) DEFAULT NULL,
  `extra_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `title`, `message`, `from_id`, `from_role`, `ref_id`, `extra_data`, `created_at`, `updated_at`) VALUES
(1, 'normal', 'New Main Category Added', 'A new main category \"Chocolate Candies\" has been added.', NULL, 'admin', NULL, NULL, '2025-11-26 02:40:45', '2025-11-26 02:40:45'),
(2, 'normal', 'New Main Category Added', 'A new main category \"Chocolate Candies 90s\" has been added.', NULL, 'admin', NULL, NULL, '2025-11-26 02:41:26', '2025-11-26 02:41:26'),
(3, 'normal', 'New Sub Category Added', 'A new sub category \"Milk Chocolate Bites\" has been added.', NULL, 'admin', NULL, NULL, '2025-11-26 02:46:56', '2025-11-26 02:46:56'),
(4, 'normal', 'New Product Added', 'A new product \"Chuppa chups\" has been added to the system.', NULL, 'admin', NULL, NULL, '2025-11-26 03:01:40', '2025-11-26 03:01:40'),
(5, 'normal', 'New Inventory Added', 'A new inventory entry with SKU \"2023\" has been added to the system.', NULL, 'admin', NULL, NULL, '2025-11-26 03:03:25', '2025-11-26 03:03:25'),
(6, 'admin', 'System Update', 'System Updation  Finish', 1, 'admin', NULL, NULL, '2025-11-26 03:15:19', '2025-11-26 03:15:19'),
(7, 'normal', 'New Inventory Added', 'A new inventory entry with SKU \"3330\" has been added to the system.', NULL, 'admin', NULL, NULL, '2025-11-26 03:35:53', '2025-11-26 03:35:53'),
(8, 'normal', 'New Main Category Added', 'A new main category \"mittai\" has been added.', NULL, 'admin', NULL, NULL, '2025-11-26 03:36:37', '2025-11-26 03:36:37'),
(9, 'high', 'New Sub Category Added', 'A new sub category \"Then mittai\" has been added.', NULL, 'admin', NULL, NULL, '2025-11-26 03:37:49', '2025-11-26 04:43:59'),
(10, 'admin', 'Sw', 'sssssssssssssss', 1, 'admin', NULL, NULL, '2025-11-26 03:41:10', '2025-11-26 03:41:10'),
(13, 'high', 'New Inventory Added', 'A new inventory entry with SKU \"2345\" has been added to the system.', NULL, 'admin', NULL, NULL, '2025-11-26 04:42:22', '2025-11-26 04:42:22'),
(14, 'normal', 'Test Notification', 'This is a test', NULL, 'admin', NULL, NULL, '2025-11-26 06:28:57', '2025-11-26 06:28:57'),
(15, 'normal', 'Test Notification', 'This is a test', NULL, 'admin', NULL, NULL, '2025-11-26 06:29:29', '2025-11-26 06:29:29'),
(16, 'normal', 'Test Notification', 'This is a test', NULL, 'admin', NULL, NULL, '2025-11-26 06:33:04', '2025-11-26 06:33:04'),
(17, 'normal', 'Personal Message', 'Hello User!', NULL, 'admin', NULL, NULL, '2025-11-26 06:36:36', '2025-11-26 06:36:36'),
(18, 'normal', 'Order shipped', 'Order has been shipped', NULL, 'admin', NULL, NULL, '2025-11-26 06:42:16', '2025-11-26 06:42:16'),
(19, 'normal', 'Personal message', 'Hello User', NULL, 'admin', NULL, NULL, '2025-11-26 06:51:00', '2025-11-26 06:51:00'),
(20, 'high', 'New Inventory Added', 'A new inventory entry with SKU \"1022\" has been added to the system.', NULL, 'admin', NULL, NULL, '2025-11-27 05:28:06', '2025-11-27 05:28:06'),
(21, 'normal', 'ss', 'sss', 1, 'admin', NULL, NULL, '2025-11-27 07:21:08', '2025-11-27 07:21:08'),
(22, 'normal', 'saa', 'sa', 1, 'admin', NULL, NULL, '2025-11-27 07:42:37', '2025-11-27 07:42:37'),
(23, 'admin', 'oo', 'oo', 1, 'admin', NULL, NULL, '2025-11-27 08:01:44', '2025-11-27 13:49:17'),
(24, 'normal', 's', 'ss', 1, 'admin', NULL, NULL, '2025-11-27 08:10:04', '2025-11-27 08:10:04');

-- --------------------------------------------------------

--
-- Table structure for table `notification_users`
--

CREATE TABLE `notification_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notification_id` bigint(20) UNSIGNED NOT NULL,
  `users` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`users`)),
  `role` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_users`
--

INSERT INTO `notification_users` (`id`, `notification_id`, `users`, `role`, `status`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(5, 6, '[{\"id\":1,\"name\":\"Swetha\",\"email\":\"swethamary22022005@gmail.com\",\"status\":\"read\",\"read_at\":\"2025-11-25 22:53:37\"},{\"id\":2,\"name\":\"Santhiya\",\"email\":\"santhiya@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":3,\"name\":\"Santhiyaaa\",\"email\":\"santhiya12@gmail.com\",\"status\":\"read\",\"read_at\":\"2025-11-27 05:19:23\"}]', 'customer', 'unread', 0, NULL, '2025-11-25 07:49:00', '2025-11-27 13:19:23'),
(6, 3, '\"[{\\\"id\\\":1,\\\"name\\\":\\\"Swetha\\\",\\\"email\\\":\\\"swethamary22022005@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":2,\\\"name\\\":\\\"Santhiya\\\",\\\"email\\\":\\\"santhiya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":3,\\\"name\\\":\\\"Santhiyaaa\\\",\\\"email\\\":\\\"santhiya12@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null}]\"', 'customer', 'unread', 0, NULL, '2025-11-25 08:00:44', '2025-11-26 07:22:07'),
(7, 7, '\"[{\\\"id\\\":1,\\\"name\\\":\\\"Swetha\\\",\\\"email\\\":\\\"swethamary22022005@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":2,\\\"name\\\":\\\"Santhiya\\\",\\\"email\\\":\\\"santhiya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":3,\\\"name\\\":\\\"Santhiyaaa\\\",\\\"email\\\":\\\"santhiya12@gmail.com\\\",\\\"status\\\":\\\"read\\\",\\\"read_at\\\":\\\"2025-11-25 00:14:22\\\"}]\"', 'customer', 'unread', 0, NULL, '2025-11-25 08:14:04', '2025-11-26 07:22:07'),
(8, 8, '\"[{\\\"id\\\":1,\\\"name\\\":\\\"Swetha\\\",\\\"email\\\":\\\"swethamary22022005@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":2,\\\"name\\\":\\\"Santhiya\\\",\\\"email\\\":\\\"santhiya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":3,\\\"name\\\":\\\"Santhiyaaa\\\",\\\"email\\\":\\\"santhiya12@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null}]\"', 'customer', 'unread', 0, NULL, '2025-11-25 08:23:37', '2025-11-26 07:22:07'),
(31, 5, NULL, 'admin', 'unread', 0, NULL, '2025-11-26 03:13:38', '2025-11-26 03:13:38'),
(39, 13, NULL, 'all', 'unread', 0, NULL, '2025-11-26 04:42:22', '2025-11-26 04:42:22'),
(40, 9, NULL, 'customer', 'unread', 0, NULL, '2025-11-26 04:43:59', '2025-11-26 04:43:59'),
(41, 16, '\"[{\\\"id\\\":3,\\\"status\\\":\\\"unread\\\"},{\\\"id\\\":2,\\\"status\\\":\\\"unread\\\"},{\\\"id\\\":1,\\\"status\\\":\\\"unread\\\"}]\"', 'customer', 'unread', 0, NULL, '2025-11-26 06:33:04', '2025-11-26 07:22:07'),
(43, 19, '[{\"id\":\"3\",\"status\":\"unread\"}]', 'customer', 'unread', 1, NULL, '2025-11-26 06:51:00', '2025-11-27 04:09:19'),
(44, 18, '\"[{\\\"id\\\":1,\\\"name\\\":\\\"swetha\\\",\\\"email\\\":\\\"swethamary22022005@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":2,\\\"name\\\":\\\"Saranya\\\",\\\"email\\\":\\\"saranya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":3,\\\"name\\\":\\\"Santhiya\\\",\\\"email\\\":\\\"santhiya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null}]\"', 'customer', 'unread', 0, NULL, '2025-11-26 06:52:38', '2025-11-26 07:22:07'),
(45, 17, '\"[{\\\"id\\\":1,\\\"name\\\":\\\"swetha\\\",\\\"email\\\":\\\"swethamary22022005@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":2,\\\"name\\\":\\\"Saranya\\\",\\\"email\\\":\\\"saranya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null},{\\\"id\\\":3,\\\"name\\\":\\\"Santhiya\\\",\\\"email\\\":\\\"santhiya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null}]\"', 'customer', 'unread', 0, NULL, '2025-11-26 06:52:51', '2025-11-26 07:22:07'),
(46, 15, '[{\"id\":3,\"name\":\"Santhiya\",\"email\":\"santhiya@gmail.com\",\"status\":\"unread\",\"read_at\":null}]', 'customer', 'unread', 0, NULL, '2025-11-26 06:53:02', '2025-11-26 06:53:02'),
(47, 14, '\"[{\\\"id\\\":2,\\\"name\\\":\\\"Saranya\\\",\\\"email\\\":\\\"saranya@gmail.com\\\",\\\"status\\\":\\\"unread\\\",\\\"read_at\\\":null}]\"', 'customer', 'unread', 0, NULL, '2025-11-26 06:53:17', '2025-11-26 07:22:07'),
(48, 10, '[{\"id\":1,\"name\":\"swetha\",\"email\":\"swethamary22022005@gmail.com\",\"status\":\"read\",\"read_at\":\"2025-11-25 22:53:59\"}]', 'customer', 'unread', 0, NULL, '2025-11-26 06:53:53', '2025-11-27 14:26:24'),
(49, 20, '[{\"id\":1,\"name\":\"swetha\",\"email\":\"swethamary22022005@gmail.com\"},{\"id\":2,\"name\":\"Saranya\",\"email\":\"saranya@gmail.com\"},{\"id\":3,\"name\":\"Santhiya\",\"email\":\"santhiya@gmail.com\"}]', 'all', 'unread', 0, NULL, '2025-11-27 05:28:06', '2025-11-27 05:28:06'),
(50, 21, '[{\"id\":1,\"name\":\"Saranya\",\"email\":\"saran@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":6,\"name\":\"SaranyaAnanth\",\"email\":\"saranyaanath@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":11,\"name\":\"Mathan\",\"email\":\"mathan@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":12,\"name\":\"swetha mary\",\"email\":\"saranyaanath2005@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":17,\"name\":\"saran\",\"email\":\"saran2@example.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":19,\"name\":\"User1\",\"email\":\"user@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":23,\"name\":\"User2\",\"email\":\"user2@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":24,\"name\":\"Save\",\"email\":\"save@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":25,\"name\":\"UserName\",\"email\":\"username@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":26,\"name\":\"testuser\",\"email\":\"test@example.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":29,\"name\":\"newuser456\",\"email\":\"newuser456@example.com\",\"status\":\"unread\",\"read_at\":null}]', 'customer', 'unread', 0, NULL, '2025-11-27 07:21:08', '2025-11-27 07:21:08'),
(51, 22, '[{\"id\":1,\"name\":\"Saranya\",\"email\":\"saran@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":6,\"name\":\"SaranyaAnanth\",\"email\":\"saranyaanath@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":11,\"name\":\"Mathan\",\"email\":\"mathan@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":12,\"name\":\"swetha mary\",\"email\":\"saranyaanath2005@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":17,\"name\":\"saran\",\"email\":\"saran2@example.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":19,\"name\":\"User1\",\"email\":\"user@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":23,\"name\":\"User2\",\"email\":\"user2@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":24,\"name\":\"Save\",\"email\":\"save@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":25,\"name\":\"UserName\",\"email\":\"username@gmail.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":26,\"name\":\"testuser\",\"email\":\"test@example.com\",\"status\":\"unread\",\"read_at\":null},{\"id\":29,\"name\":\"newuser456\",\"email\":\"newuser456@example.com\",\"status\":\"unread\",\"read_at\":null}]', 'customer', 'unread', 0, NULL, '2025-11-27 07:42:37', '2025-11-27 07:42:37'),
(53, 24, '[{\"id\":1,\"name\":\"Saranya\",\"email\":\"saran@gmail.com\",\"status\":\"unread\",\"read_at\":null}]', 'customer', 'unread', 0, NULL, '2025-11-27 08:10:04', '2025-11-27 08:10:04'),
(54, 23, '[{\"id\":1,\"name\":\"swetha\",\"email\":\"swethamary22022005@gmail.com\",\"status\":\"unread\",\"read_at\":null}]', 'customer', 'unread', 0, NULL, '2025-11-27 13:49:17', '2025-11-27 13:49:17');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `product_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`product_ids`)),
  `category_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`category_ids`)),
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `banner_image`, `product_ids`, `category_ids`, `discount_type`, `discount_value`, `start_date`, `end_date`, `priority`, `status`, `created_at`, `updated_at`) VALUES
(1, 'New year offer', 'fvhbvvvvvvvvgnj', NULL, NULL, NULL, 'percentage', 0.04, '2025-11-01', '2025-12-01', 2, 1, '2025-11-27 21:13:50', '2025-11-27 21:13:50'),
(4, 'New year offer', 'fvhbvvvvvvvvgnj', NULL, '[]', '[]', 'percentage', 0.04, '2025-11-01', '2025-12-01', 2, 1, '2025-11-27 21:23:28', '2025-11-27 21:23:28'),
(5, 'Diwali offer', 'zesxdcfgv', '1764312646_3d473f0ae5ffa3daadf5625f575a957d.jpg', '[\"5\"]', '[]', 'percentage', 0.02, '2025-11-01', '2025-11-28', 3, 1, '2025-11-28 15:50:46', '2025-11-28 15:50:46'),
(6, 'tfhgjb', NULL, '1764322146_fc704ca87e72e20441c9d22493eddc1f.jpg', '[]', '[]', 'percentage', 0.01, '2025-12-03', '2025-12-07', 1, 1, '2025-11-28 18:22:19', '2025-11-28 18:29:06'),
(7, 'rtfghb', NULL, NULL, '[]', '[]', 'percentage', 0.02, '2025-10-31', '2025-12-05', -2, 1, '2025-11-28 18:22:51', '2025-11-28 18:22:51'),
(9, 'dsfg', NULL, NULL, '[]', '[]', 'percentage', 0.01, '2025-11-06', '2025-11-20', 1, 1, '2025-11-28 18:28:49', '2025-11-28 18:28:49');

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
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Customer', 25, 'authToken', 'c2773bc26e1300a02bc47494b2f9f61c530db6de3f205cdec81a38fb62468b72', '[\"*\"]', NULL, NULL, '2025-11-18 21:27:43', '2025-11-18 21:27:43'),
(4, 'App\\Models\\Customer', 25, 'authToken', 'b270c8731be53a61e5004b4820ee6747468a7a6327cf9e01446d019167657b6e', '[\"*\"]', '2025-11-27 17:59:23', NULL, '2025-11-21 15:13:16', '2025-11-27 17:59:23'),
(5, 'App\\Models\\Customer', 25, 'authToken', 'd1fcc38c8200a8b93d787fb8cc27e3533d77a582b8a567759168f481e10456d8', '[\"*\"]', '2025-11-27 18:13:27', NULL, '2025-11-27 18:04:09', '2025-11-27 18:13:27'),
(6, 'App\\Models\\Customer', 12, 'authToken', '8e8df57af5421cffb922d8a3fedf08e419f9af87f9fb25185e1bf05788372d78', '[\"*\"]', '2025-11-28 17:01:11', NULL, '2025-11-27 18:16:59', '2025-11-28 17:01:11');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `childcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `productname` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `taxable` tinyint(1) NOT NULL DEFAULT 1,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dimensions` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `stock_status` varchar(255) NOT NULL DEFAULT 'in_stock',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `productimage` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `admin_id`, `category_id`, `subcategory_id`, `childcategory_id`, `productname`, `slug`, `sku`, `short_description`, `description`, `price`, `discount_price`, `taxable`, `tax_rate`, `weight`, `dimensions`, `stock`, `stock_status`, `status`, `featured`, `productimage`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 4, NULL, 'Redcolor jam', 'redcolor-jam', '1020', 'frfffffffffffffffffffffff', 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq', 10.00, 0.20, 1, 0.20, 100.00, '10*2*2', 100, 'in_stock', 1, 0, '1763508323.jpg', '2025-11-19 07:25:23', '2025-11-19 07:25:23'),
(2, 2, 3, 5, 8, 'Appalam', 'appalam', '1021', 'dxxxxxxxxxxxxxxxxxxxxx', 'wwwwwwwwwwwwwwwwwwwwww', 50.00, 3.00, 1, 3.00, 100.00, '10*2*3', 1000, 'in_stock', 1, 1, '1763508431.jpg', '2025-11-19 07:27:11', '2025-11-19 07:27:11'),
(3, 2, 5, 7, NULL, 'candy', 'candy', '1022', 'dddddddddddddddddddddddddddddd', 'wwwwwwwwwwwwwwwwwwwww', 10.00, 0.10, 1, 0.10, 200.00, '10*4*3', 20, 'in_stock', 1, 1, '1763508516.jpg', '2025-11-19 07:28:36', '2025-11-19 07:28:36'),
(4, 2, 8, NULL, NULL, 'Inippu pori', 'inippu-pori', '1023', 'wwwwwwwwwwwwwwwwwwwwwwwww', 'dddddddddddddddddddddddddddddddddddd', 60.00, 2.00, 1, 2.00, 50.00, '10*2*3', 25, 'in_stock', 1, 1, '1763508600.jpg', '2025-11-19 07:30:00', '2025-11-19 07:30:00'),
(5, 2, 3, 3, 6, 'color appalam', 'color-appalam', '1024', 'f5yhhhhhhhhhhhhhhhhhhhhhh', 'ccccccccccccccccccccccccccccccccccccccccc', 25.00, 0.20, 1, 10.00, 100.00, '10*4*3', 28, 'in_stock', 1, 1, '1763508684.jpg', '2025-11-19 07:31:24', '2025-11-19 07:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subimage` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `main_category_id`, `name`, `slug`, `subimage`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Milk Chocolate Bites', 'milk-chocolate-bites', 'uploads/subcategory/1764096416_Noshu-MilkChocolateMaltCrunch-Hero-1080px.png', 'active', '2025-11-26 02:46:56', '2025-11-26 02:46:56'),
(2, 2, 'Mixed Fruit Jelly', 'mixed-fruit-jelly', 'uploads/subcategory/1764096495_download (2).jpg', 'active', '2025-11-26 02:48:15', '2025-11-26 02:48:15'),
(3, 3, 'Round Lollipop', 'round-lollipop', 'uploads/subcategory/1764096597_download.jpg', 'active', '2025-11-26 02:49:57', '2025-11-26 02:49:57'),
(4, 4, 'Then mittai', 'then-mittai', 'uploads/subcategory/1764099469_Ever since i tried varutha kari at karaikudi chain….jpg', 'active', '2025-11-26 03:37:49', '2025-11-26 03:37:49');

-- --------------------------------------------------------

--
-- Table structure for table `tax_calculations`
--

CREATE TABLE `tax_calculations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cart_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hsn_code` varchar(10) DEFAULT NULL,
  `taxable_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `cgst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sgst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `igst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_type` enum('cgst_sgst','igst') DEFAULT NULL,
  `calculation_source` enum('cart','order') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','manager','staff') NOT NULL DEFAULT 'staff',
  `profile_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `password`, `role`, `profile_image`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Santhiya', 'santhu', 'santhiya@gmail.com', '9976616897', '$2y$10$JR8cLVjIkb9/X6w3NQ2OFusDlTfpcQty7KNTa4lyWiz09ZxO4.85K', 'staff', 'uploads/profile/1762896790.png', 1, '2025-11-12 05:33:11', '2025-11-12 05:33:11'),
(3, 'Alice', 'alice', 'alice@gmail.com', '987543210', '$2y$10$vqzEGiv2t4y6yTvjIhUhpOdflMHvdzTfmMO0sUYVNnitq223TkDf.', 'staff', 'uploads/profile/1762900713.png', 1, '2025-11-12 06:38:33', '2025-11-12 06:38:33'),
(4, 'Swetha', 'swe', 'swethamary22022005@gmail.com', '9898755431', '$2y$10$AWL9u0UOaKe1T1gmMCJLu.LGc/btG9c6OyRF22N7jE//MtappB1Sa', 'staff', 'uploads/profile/1762901430.png', 1, '2025-11-12 06:50:30', '2025-11-12 06:50:30'),
(5, 'Fatiga', 'fatiga', 'fatiga@gmail.com', '8870987654', '$2y$10$qQ3G9qPjkV1DDWL/eTRyZuy7isfSJXQJdpAfF.Q2V.AfozG0u9Pju', 'staff', 'uploads/profile/1762901600.png', 1, '2025-11-12 06:53:20', '2025-11-12 06:53:20'),
(6, 'sanju', 'sanju', 'sanju@gmail.com', '7654321890', '$2y$10$PUNdCG1pMzZ6VIW2rhxTIuLf15uXLX.z4unvXd66HDkMOl3c5uLpi', 'staff', 'uploads/profile/1762901822.png', 1, '2025-11-12 06:57:02', '2025-11-12 06:57:02'),
(7, 'Charlie', 'charlie', 'charlie@gmail.com', '8248679847', '$2y$10$vA5o1rfB5f1yQOivsIY.PeFlQYO5giR9lHvLhFVBd7l6b4p4gJzSi', 'superadmin', 'uploads/profile/1762924519.png', 1, '2025-11-12 13:15:19', '2025-11-12 13:15:19'),
(8, 'Aadhi', 'aadhi', 'aadhi@gmail.com', '0987654567', '$2y$10$CVwgN04IsxEayz7JBCnHseG/U6v8yLNzK7hn1YSPauuIjyS7UqdOS', 'manager', 'uploads/profile/1762925301.png', 1, '2025-11-12 13:28:21', '2025-11-12 13:28:21'),
(9, 'Aadhi', 'aadhira', 'aadhira@gmail.com', '09876545431', '$2y$10$z2e1P9zncsQlAmW9dNfkmuwM63PG3mjvNPGoILQ4WahZT9jDAm0Ma', 'manager', 'uploads/profile/1762925381.png', 1, '2025-11-12 13:29:42', '2025-11-12 13:29:42'),
(10, 'Admin', 'admin', 'admin@gmail.com', '8907654321', '$2y$10$/9sAl2c464K/Uh0xFtWlyeod/0v.nGKENBSAQYtRPnLnMUKxTVM.K', 'superadmin', NULL, 1, '2025-11-18 19:45:05', '2025-11-18 19:45:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address_books`
--
ALTER TABLE `address_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `address_books_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_customer_id_foreign` (`customer_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `cart_totals`
--
ALTER TABLE `cart_totals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_totals_customer_id_foreign` (`customer_id`),
  ADD KEY `cart_totals_coupon_id_foreign` (`coupon_id`);

--
-- Indexes for table `child_categories`
--
ALTER TABLE `child_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `child_categories_slug_unique` (`slug`),
  ADD KEY `child_categories_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`),
  ADD KEY `coupons_created_by_foreign` (`created_by`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_username_unique` (`username`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD UNIQUE KEY `customers_mobilenumber_unique` (`mobilenumber`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gsts`
--
ALTER TABLE `gsts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hsn_codes`
--
ALTER TABLE `hsn_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hsn_codes_code_unique` (`code`);

--
-- Indexes for table `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_product` (`product_id`);

--
-- Indexes for table `main_categories`
--
ALTER TABLE `main_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `main_categories_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_users`
--
ALTER TABLE `notification_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_admin_id_foreign` (`admin_id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_subcategory_id_foreign` (`subcategory_id`),
  ADD KEY `products_childcategory_id_foreign` (`childcategory_id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  ADD KEY `sub_categories_main_category_id_foreign` (`main_category_id`);

--
-- Indexes for table `tax_calculations`
--
ALTER TABLE `tax_calculations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tax_calculations_cart_id_foreign` (`cart_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address_books`
--
ALTER TABLE `address_books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart_totals`
--
ALTER TABLE `cart_totals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `child_categories`
--
ALTER TABLE `child_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gsts`
--
ALTER TABLE `gsts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hsn_codes`
--
ALTER TABLE `hsn_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `main_categories`
--
ALTER TABLE `main_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `notification_users`
--
ALTER TABLE `notification_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tax_calculations`
--
ALTER TABLE `tax_calculations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address_books`
--
ALTER TABLE `address_books`
  ADD CONSTRAINT `address_books_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_totals`
--
ALTER TABLE `cart_totals`
  ADD CONSTRAINT `cart_totals_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cart_totals_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `child_categories`
--
ALTER TABLE `child_categories`
  ADD CONSTRAINT `child_categories_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupons`
--
ALTER TABLE `coupons`
  ADD CONSTRAINT `coupons_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventories`
--
ALTER TABLE `inventories`
  ADD CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_main_category_id_foreign` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tax_calculations`
--
ALTER TABLE `tax_calculations`
  ADD CONSTRAINT `tax_calculations_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
