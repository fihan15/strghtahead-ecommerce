-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2026 at 07:17 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `strghtahead_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('strghtahead-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:2;', 1766753019),
('strghtahead-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1766753019;', 1766753019),
('strghtahead-cache-902ba3cda1883801594b6e1b452790cc53948fda', 'i:2;', 1766752911),
('strghtahead-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer', 'i:1766752911;', 1766752911);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `parent_id`, `created_at`, `updated_at`) VALUES
(3, 'Knit', 'knit', 'ai/knit.png', NULL, '2025-12-16 22:31:34', '2026-06-24 09:52:07'),
(4, 'Pants', 'pants', 'ai/pants.png', NULL, '2025-12-16 22:31:52', '2026-06-24 09:52:07'),
(5, 'Outer', 'outer', 'ai/outer.png', NULL, '2025-12-16 22:35:22', '2026-06-24 09:52:07'),
(6, 'T-Shirts', 't-shirts', 'ai/t-shirts.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(7, 'Hoodies', 'hoodies', 'ai/hoodies.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(8, 'Jackets', 'jackets', 'ai/jackets.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(9, 'Shorts', 'shorts', 'ai/shorts.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(10, 'Caps', 'caps', 'ai/caps.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(11, 'Bags', 'bags', 'ai/bags.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07'),
(12, 'Accessories', 'accessories', 'ai/accessories.png', NULL, '2026-06-24 08:36:43', '2026-06-24 09:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `comment`, `created_at`, `updated_at`) VALUES
(1, 'fihan', 'user@gmail.com', '123123123123', 'test', '2025-12-17 03:29:34', '2025-12-17 03:29:34');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('fixed','percent') NOT NULL,
  `value` decimal(8,2) NOT NULL,
  `cart_value` decimal(8,2) NOT NULL,
  `expiry_date` date NOT NULL DEFAULT cast(current_timestamp() as date),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `cart_value`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 'OFF10', 'fixed', 10000.00, 69000.00, '2026-01-01', '2025-10-08 10:43:56', '2025-10-19 08:12:48'),
(2, 'PER10', 'percent', 10.00, 69000.00, '2026-01-30', '2025-12-20 04:26:02', '2025-12-20 04:26:02');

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(6, '0001_01_01_000000_create_users_table', 1),
(7, '0001_01_01_000001_create_cache_table', 1),
(8, '0001_01_01_000002_create_jobs_table', 1),
(9, '2025_10_05_101527_create_categories_table', 1),
(10, '2025_10_06_071032_create_products_table', 1),
(11, '2025_10_08_171645_create_coupons_table', 2),
(16, '2025_10_19_091728_add_profile_fields_to_users_table', 3),
(17, '2025_10_19_141818_change_price_columns_to_integer_in_products_table', 4),
(18, '2025_12_15_123608_create_slides_table', 5),
(19, '2025_12_17_094854_create_contacts_table', 6),
(20, '2025_12_20_055618_create_transaction__details_table', 7),
(21, '2025_10_19_084115_create_transactions_table', 8),
(22, '2025_12_22_150802_create_shoppingcart_table', 9),
(23, '2026_06_27_000000_add_login_attempts_to_users_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('muhammadasfihan15@gmail.com', '$2y$12$3d3nFNfXIXrHkTwpt5.N..7XBh23ZovsFQ6XnSq88Af3QiSrHQXAG', '2025-12-26 04:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `regular_price` int(11) NOT NULL,
  `sale_price` int(11) DEFAULT NULL,
  `SKU` varchar(255) NOT NULL,
  `stock_status` enum('instock','outofstock') NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `image` varchar(255) DEFAULT NULL,
  `images` text DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `short_description`, `description`, `regular_price`, `sale_price`, `SKU`, `stock_status`, `featured`, `quantity`, `image`, `images`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Product One', 'product-one', 'Test Short Description Update', 'Test Description Update', 80000, NULL, 'SKT1001', 'instock', 1, 5, '1766486434.jpg', '1766486434.1.jpg', 3, '2025-10-06 02:30:49', '2025-12-23 03:40:34'),
(3, 'Product Two', 'product-two', 'Short Description', 'Description', 345000, 325000, 'SKT1002', 'instock', 0, 10, '1766486381.jpg', '1766486381.1.jpg', 7, '2025-10-06 05:47:08', '2026-06-24 10:09:21'),
(4, 'Product Three', 'product-three', 'Short Description', 'Description', 325000, 300000, 'SKT1003', 'instock', 0, 15, '1766486327.jpg', '1766486327.1.jpg,1766486327.2.jpg,1766486327.3.jpg', 5, '2025-10-06 05:57:17', '2025-12-23 03:39:53'),
(5, 'Product Four', 'product-four', 'Short Description', 'Description', 70000, NULL, 'SKT1004', 'instock', 1, 3, '1766486358.jpg', '1766486358.1.jpg', 6, '2025-10-06 06:09:36', '2026-06-24 10:10:03'),
(6, 'STRGHTAHEAD Essential Box Logo Tee', 'strghtahead-essential-box-logo-tee', 'Cotton jersey tee with clean STRGHTAHEAD box logo.', 'Daily cotton tee with a regular fit, ribbed neckline, and streetwear-ready graphic placement.', 189000, 159000, 'SA-TSH-001', 'instock', 1, 18, 'ai/strghtahead-essential-box-logo-tee.png', 'ai/strghtahead-essential-box-logo-tee.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:31'),
(7, 'STRGHTAHEAD Forward Motion Graphic Tee', 'strghtahead-forward-motion-graphic-tee', 'Graphic tee with bold forward motion artwork.', 'Midweight cotton tee designed for daily rotation with printed front and back artwork.', 229000, 199000, 'SA-TSH-002', 'instock', 1, 20, 'ai/strghtahead-forward-motion-graphic-tee.png', 'ai/strghtahead-forward-motion-graphic-tee.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:31'),
(8, 'STRGHTAHEAD Core Oversized Tee Black', 'strghtahead-core-oversized-tee-black', 'Oversized black tee with subtle chest mark.', 'Heavy cotton oversized tee with dropped shoulders and minimal STRGHTAHEAD identity.', 249000, NULL, 'SA-TSH-003', 'instock', 0, 22, 'ai/strghtahead-core-oversized-tee-black.png', 'ai/strghtahead-core-oversized-tee-black.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:31'),
(9, 'STRGHTAHEAD Core Oversized Tee White', 'strghtahead-core-oversized-tee-white', 'Oversized white tee for a clean layered outfit.', 'Heavy cotton oversized tee made for loose styling, layering, and everyday wear.', 249000, NULL, 'SA-TSH-004', 'instock', 0, 24, 'ai/strghtahead-core-oversized-tee-white.png', 'ai/strghtahead-core-oversized-tee-white.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:31'),
(10, 'STRGHTAHEAD After Hours Washed Tee', 'strghtahead-after-hours-washed-tee', 'Garment-washed tee with vintage finish.', 'Soft washed cotton tee with a faded tone, relaxed shape, and durable screen print.', 279000, 239000, 'SA-TSH-005', 'instock', 1, 26, 'ai/strghtahead-after-hours-washed-tee.png', 'ai/strghtahead-after-hours-washed-tee.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:32'),
(11, 'STRGHTAHEAD Straight Path Pocket Tee', 'strghtahead-straight-path-pocket-tee', 'Pocket tee with woven label detail.', 'Everyday pocket tee featuring a clean silhouette and small woven STRGHTAHEAD label.', 219000, NULL, 'SA-TSH-006', 'instock', 0, 28, 'ai/strghtahead-straight-path-pocket-tee.png', 'ai/strghtahead-straight-path-pocket-tee.png', 6, '2026-06-24 08:36:43', '2026-06-24 09:09:32'),
(12, 'STRGHTAHEAD Heavyweight Pullover Hoodie', 'strghtahead-heavyweight-pullover-hoodie', 'Fleece pullover hoodie with roomy front pocket.', 'Thick fleece hoodie with relaxed fit, rib cuffs, and tonal STRGHTAHEAD embroidery.', 499000, 429000, 'SA-HOO-001', 'instock', 1, 24, 'ai/strghtahead-heavyweight-pullover-hoodie.png', 'ai/strghtahead-heavyweight-pullover-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:32'),
(13, 'STRGHTAHEAD Zip Through Street Hoodie', 'strghtahead-zip-through-street-hoodie', 'Full-zip hoodie built for easy layering.', 'Soft fleece zip hoodie with metal zipper, kangaroo pockets, and everyday streetwear fit.', 529000, NULL, 'SA-HOO-002', 'instock', 0, 26, 'ai/strghtahead-zip-through-street-hoodie.png', 'ai/strghtahead-zip-through-street-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:32'),
(14, 'STRGHTAHEAD Washed Logo Hoodie', 'strghtahead-washed-logo-hoodie', 'Washed hoodie with lived-in color texture.', 'Premium fleece hoodie with garment wash, oversized hood, and printed logo artwork.', 559000, 489000, 'SA-HOO-003', 'instock', 1, 28, 'ai/strghtahead-washed-logo-hoodie.png', 'ai/strghtahead-washed-logo-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:32'),
(15, 'STRGHTAHEAD Minimal Script Hoodie', 'strghtahead-minimal-script-hoodie', 'Clean hoodie with small script embroidery.', 'A quiet staple hoodie for cooler days, built with brushed inner fleece and clean finishing.', 469000, NULL, 'SA-HOO-004', 'instock', 0, 30, 'ai/strghtahead-minimal-script-hoodie.png', 'ai/strghtahead-minimal-script-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(16, 'STRGHTAHEAD Night Run Reflective Hoodie', 'strghtahead-night-run-reflective-hoodie', 'Hoodie with reflective detail for low-light wear.', 'Comfort hoodie with reflective STRGHTAHEAD hit, drawcord hood, and relaxed street fit.', 599000, 529000, 'SA-HOO-005', 'instock', 1, 32, 'ai/strghtahead-night-run-reflective-hoodie.png', 'ai/strghtahead-night-run-reflective-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(17, 'STRGHTAHEAD Panel Fleece Hoodie', 'strghtahead-panel-fleece-hoodie', 'Paneled fleece hoodie with utility-inspired lines.', 'Structured hoodie with contrast paneling, ribbed hem, and a warm brushed interior.', 549000, NULL, 'SA-HOO-006', 'instock', 0, 34, 'ai/strghtahead-panel-fleece-hoodie.png', 'ai/strghtahead-panel-fleece-hoodie.png', 7, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(18, 'STRGHTAHEAD Coach Jacket Black', 'strghtahead-coach-jacket-black', 'Lightweight coach jacket with snap buttons.', 'Water-resistant coach jacket with clean branding, soft lining, and easy outerwear fit.', 649000, 579000, 'SA-JAC-001', 'instock', 1, 30, 'ai/strghtahead-coach-jacket-black.png', 'ai/strghtahead-coach-jacket-black.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(19, 'STRGHTAHEAD Nylon Track Jacket', 'strghtahead-nylon-track-jacket', 'Nylon jacket with sporty street silhouette.', 'Lightweight track jacket with stand collar, contrast piping, and secure side pockets.', 699000, NULL, 'SA-JAC-002', 'instock', 0, 32, 'ai/strghtahead-nylon-track-jacket.png', 'ai/strghtahead-nylon-track-jacket.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(20, 'STRGHTAHEAD Utility Field Jacket', 'strghtahead-utility-field-jacket', 'Field jacket with multi-pocket storage.', 'Durable cotton blend field jacket built with practical pockets and relaxed layering room.', 849000, 749000, 'SA-JAC-003', 'instock', 1, 34, 'ai/strghtahead-utility-field-jacket.png', 'ai/strghtahead-utility-field-jacket.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:33'),
(21, 'STRGHTAHEAD Denim Work Jacket', 'strghtahead-denim-work-jacket', 'Workwear-inspired denim jacket.', 'Medium-weight denim jacket with structured shape, metal buttons, and STRGHTAHEAD patch.', 799000, NULL, 'SA-JAC-004', 'instock', 0, 36, 'ai/strghtahead-denim-work-jacket.png', 'ai/strghtahead-denim-work-jacket.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:34'),
(22, 'STRGHTAHEAD Bomber Jacket Olive', 'strghtahead-bomber-jacket-olive', 'Olive bomber jacket with ribbed trims.', 'Street-ready bomber with padded lining, sleeve pocket, and clean logo embroidery.', 899000, 799000, 'SA-JAC-005', 'instock', 1, 38, 'ai/strghtahead-bomber-jacket-olive.png', 'ai/strghtahead-bomber-jacket-olive.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:34'),
(23, 'STRGHTAHEAD Rain Shell Jacket', 'strghtahead-rain-shell-jacket', 'Packable rain shell for unpredictable weather.', 'Light rain shell with adjustable hood, elastic cuffs, and breathable mesh lining.', 759000, NULL, 'SA-JAC-006', 'instock', 0, 40, 'ai/strghtahead-rain-shell-jacket.png', 'ai/strghtahead-rain-shell-jacket.png', 8, '2026-06-24 08:36:43', '2026-06-24 09:09:34'),
(24, 'STRGHTAHEAD Cargo Pants Black', 'strghtahead-cargo-pants-black', 'Relaxed cargo pants with utility pockets.', 'Cotton twill cargo pants with adjustable waist tabs, roomy pockets, and tapered leg.', 549000, 479000, 'SA-PAN-001', 'instock', 1, 36, 'ai/strghtahead-cargo-pants-black.png', 'ai/strghtahead-cargo-pants-black.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:34'),
(25, 'STRGHTAHEAD Cargo Pants Olive', 'strghtahead-cargo-pants-olive', 'Olive cargo pants with outdoor utility feel.', 'Durable cargo pants with relaxed thigh, tapered opening, and reinforced pocket details.', 549000, NULL, 'SA-PAN-002', 'instock', 0, 38, 'ai/strghtahead-cargo-pants-olive.png', 'ai/strghtahead-cargo-pants-olive.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:34'),
(26, 'STRGHTAHEAD Straight Denim Pants', 'strghtahead-straight-denim-pants', 'Straight fit denim for everyday wear.', 'Classic straight denim with medium wash, five-pocket layout, and durable stitching.', 599000, 529000, 'SA-PAN-003', 'instock', 1, 40, 'ai/strghtahead-straight-denim-pants.png', 'ai/strghtahead-straight-denim-pants.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(27, 'STRGHTAHEAD Nylon Parachute Pants', 'strghtahead-nylon-parachute-pants', 'Lightweight nylon pants with adjustable hem.', 'Roomy nylon pants with drawcord waist and hem, built for active street styling.', 579000, NULL, 'SA-PAN-004', 'instock', 0, 42, 'ai/strghtahead-nylon-parachute-pants.png', 'ai/strghtahead-nylon-parachute-pants.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(28, 'STRGHTAHEAD Relaxed Chino Pants', 'strghtahead-relaxed-chino-pants', 'Clean chino pants with relaxed fit.', 'Cotton chino pants made for polished casual outfits with a comfortable straight cut.', 499000, 449000, 'SA-PAN-005', 'instock', 0, 44, 'ai/strghtahead-relaxed-chino-pants.png', 'ai/strghtahead-relaxed-chino-pants.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(29, 'STRGHTAHEAD Tech Tapered Pants', 'strghtahead-tech-tapered-pants', 'Tapered tech pants with stretch comfort.', 'Technical fabric pants with zip pockets, articulated knee, and easy movement.', 629000, NULL, 'SA-PAN-006', 'instock', 1, 18, 'ai/strghtahead-tech-tapered-pants.png', 'ai/strghtahead-tech-tapered-pants.png', 4, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(30, 'STRGHTAHEAD Everyday Sweat Shorts', 'strghtahead-everyday-sweat-shorts', 'Fleece sweat shorts for relaxed daily wear.', 'Soft fleece shorts with elastic waist, drawcord, and small embroidered logo.', 299000, 249000, 'SA-SHO-001', 'instock', 1, 42, 'ai/strghtahead-everyday-sweat-shorts.png', 'ai/strghtahead-everyday-sweat-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(31, 'STRGHTAHEAD Nylon Trail Shorts', 'strghtahead-nylon-trail-shorts', 'Quick-dry nylon shorts with casual utility.', 'Lightweight nylon shorts with mesh lining, secure pocket, and easy summer fit.', 329000, NULL, 'SA-SHO-002', 'instock', 0, 44, 'ai/strghtahead-nylon-trail-shorts.png', 'ai/strghtahead-nylon-trail-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:35'),
(32, 'STRGHTAHEAD Cargo Utility Shorts', 'strghtahead-cargo-utility-shorts', 'Cargo shorts with practical side pockets.', 'Cotton twill shorts with utility pockets and a relaxed above-knee silhouette.', 379000, 329000, 'SA-SHO-003', 'instock', 1, 18, 'ai/strghtahead-cargo-utility-shorts.png', 'ai/strghtahead-cargo-utility-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:36'),
(33, 'STRGHTAHEAD Basketball Mesh Shorts', 'strghtahead-basketball-mesh-shorts', 'Breathable mesh shorts with sporty energy.', 'Double-layer mesh shorts with elastic waistband and bold STRGHTAHEAD side hit.', 349000, NULL, 'SA-SHO-004', 'instock', 0, 20, 'ai/strghtahead-basketball-mesh-shorts.png', 'ai/strghtahead-basketball-mesh-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:36'),
(34, 'STRGHTAHEAD Washed Denim Shorts', 'strghtahead-washed-denim-shorts', 'Denim shorts with washed finish.', 'Relaxed denim shorts with vintage wash, five-pocket build, and clean hem finish.', 399000, NULL, 'SA-SHO-005', 'instock', 0, 22, 'ai/strghtahead-washed-denim-shorts.png', 'ai/strghtahead-washed-denim-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:36'),
(35, 'STRGHTAHEAD Core Training Shorts', 'strghtahead-core-training-shorts', 'Stretch shorts for light training and travel.', 'Flexible shorts with simple branding, zip pocket, and breathable performance fabric.', 319000, 279000, 'SA-SHO-006', 'instock', 1, 24, 'ai/strghtahead-core-training-shorts.png', 'ai/strghtahead-core-training-shorts.png', 9, '2026-06-24 08:36:43', '2026-06-24 09:09:36'),
(36, 'STRGHTAHEAD Classic Logo Cap', 'strghtahead-classic-logo-cap', 'Six-panel cap with embroidered logo.', 'Adjustable cotton twill cap with curved brim and front STRGHTAHEAD embroidery.', 179000, 149000, 'SA-CAP-001', 'instock', 1, 20, 'ai/strghtahead-classic-logo-cap.png', 'ai/strghtahead-classic-logo-cap.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:36'),
(37, 'STRGHTAHEAD Washed Dad Cap', 'strghtahead-washed-dad-cap', 'Soft washed dad cap with vintage look.', 'Low-profile dad cap with faded finish, metal buckle, and tonal embroidery.', 189000, NULL, 'SA-CAP-002', 'instock', 0, 22, 'ai/strghtahead-washed-dad-cap.png', 'ai/strghtahead-washed-dad-cap.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(38, 'STRGHTAHEAD Nylon Camp Cap', 'strghtahead-nylon-camp-cap', 'Lightweight camp cap for daily movement.', 'Five-panel nylon cap with adjustable strap and small woven front label.', 219000, 189000, 'SA-CAP-003', 'instock', 1, 24, 'ai/strghtahead-nylon-camp-cap.png', 'ai/strghtahead-nylon-camp-cap.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(39, 'STRGHTAHEAD Corduroy Script Cap', 'strghtahead-corduroy-script-cap', 'Corduroy cap with script branding.', 'Textured corduroy cap with curved brim and embroidered STRGHTAHEAD script.', 229000, NULL, 'SA-CAP-004', 'instock', 0, 26, 'ai/strghtahead-corduroy-script-cap.png', 'ai/strghtahead-corduroy-script-cap.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(40, 'STRGHTAHEAD Trucker Cap Black', 'strghtahead-trucker-cap-black', 'Mesh-back trucker cap with bold patch.', 'Structured trucker cap with breathable mesh back and front logo patch.', 199000, NULL, 'SA-CAP-005', 'instock', 0, 28, 'ai/strghtahead-trucker-cap-black.png', 'ai/strghtahead-trucker-cap-black.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(41, 'STRGHTAHEAD Runner Panel Cap', 'strghtahead-runner-panel-cap', 'Panel cap with lightweight runner shape.', 'Breathable panel cap with quick-dry fabric, reflective tab, and secure fit.', 239000, 209000, 'SA-CAP-006', 'instock', 1, 30, 'ai/strghtahead-runner-panel-cap.png', 'ai/strghtahead-runner-panel-cap.png', 10, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(42, 'STRGHTAHEAD Utility Crossbody Bag', 'strghtahead-utility-crossbody-bag', 'Compact crossbody bag with organized pockets.', 'Daily crossbody with adjustable strap, zip compartments, and durable nylon shell.', 349000, 299000, 'SA-BAG-001', 'instock', 1, 26, 'ai/strghtahead-utility-crossbody-bag.png', 'ai/strghtahead-utility-crossbody-bag.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:37'),
(43, 'STRGHTAHEAD Everyday Tote Bag', 'strghtahead-everyday-tote-bag', 'Canvas tote with sturdy shoulder straps.', 'Heavy canvas tote bag with roomy interior and printed STRGHTAHEAD artwork.', 249000, NULL, 'SA-BAG-002', 'instock', 0, 28, 'ai/strghtahead-everyday-tote-bag.png', 'ai/strghtahead-everyday-tote-bag.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:38'),
(44, 'STRGHTAHEAD Mini Sling Bag', 'strghtahead-mini-sling-bag', 'Small sling bag for essentials.', 'Compact sling with front zip pocket, adjustable strap, and easy access compartments.', 279000, 239000, 'SA-BAG-003', 'instock', 1, 30, 'ai/strghtahead-mini-sling-bag.png', 'ai/strghtahead-mini-sling-bag.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:38'),
(45, 'STRGHTAHEAD Rolltop Backpack', 'strghtahead-rolltop-backpack', 'Rolltop backpack with weather-ready storage.', 'Structured backpack with laptop sleeve, rolltop closure, and side bottle pocket.', 599000, NULL, 'SA-BAG-004', 'instock', 0, 32, 'ai/strghtahead-rolltop-backpack.png', 'ai/strghtahead-rolltop-backpack.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:38'),
(46, 'STRGHTAHEAD Travel Duffle Bag', 'strghtahead-travel-duffle-bag', 'Duffle bag for weekend trips and gym days.', 'Roomy duffle with shoulder strap, shoe compartment, and reinforced handles.', 699000, 629000, 'SA-BAG-005', 'instock', 1, 34, 'ai/strghtahead-travel-duffle-bag.png', 'ai/strghtahead-travel-duffle-bag.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:38'),
(47, 'STRGHTAHEAD Packable Shopper Bag', 'strghtahead-packable-shopper-bag', 'Light shopper bag that folds small.', 'Reusable shopper with lightweight ripstop fabric and compact packable pouch.', 199000, NULL, 'SA-BAG-006', 'instock', 0, 36, 'ai/strghtahead-packable-shopper-bag.png', 'ai/strghtahead-packable-shopper-bag.png', 11, '2026-06-24 08:36:43', '2026-06-24 09:09:38'),
(48, 'STRGHTAHEAD Logo Socks 2 Pack', 'strghtahead-logo-socks-2-pack', 'Two-pack crew socks with logo jacquard.', 'Comfort crew socks with ribbed cuff, cushioned footbed, and woven logo detail.', 129000, 99000, 'SA-ACC-001', 'instock', 1, 32, 'ai/strghtahead-logo-socks-2-pack.png', 'ai/strghtahead-logo-socks-2-pack.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39'),
(49, 'STRGHTAHEAD Webbing Belt Black', 'strghtahead-webbing-belt-black', 'Adjustable webbing belt with metal buckle.', 'Durable belt with woven strap, metal buckle, and clean STRGHTAHEAD label.', 159000, NULL, 'SA-ACC-002', 'instock', 0, 34, 'ai/strghtahead-webbing-belt-black.png', 'ai/strghtahead-webbing-belt-black.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39'),
(50, 'STRGHTAHEAD Keychain Strap', 'strghtahead-keychain-strap', 'Short keychain strap with woven branding.', 'Easy everyday key strap with metal ring and durable woven logo construction.', 89000, NULL, 'SA-ACC-003', 'instock', 0, 36, 'ai/strghtahead-keychain-strap.png', 'ai/strghtahead-keychain-strap.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39'),
(51, 'STRGHTAHEAD Beanie Knit Hat', 'strghtahead-beanie-knit-hat', 'Warm knit beanie with folded cuff.', 'Soft rib knit beanie with woven front label and comfortable stretch fit.', 199000, 169000, 'SA-ACC-004', 'instock', 1, 38, 'ai/strghtahead-beanie-knit-hat.png', 'ai/strghtahead-beanie-knit-hat.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39'),
(52, 'STRGHTAHEAD Bandana Graphic Scarf', 'strghtahead-bandana-graphic-scarf', 'Graphic bandana scarf for styling accents.', 'Cotton bandana with printed artwork, clean edges, and multiple styling options.', 149000, NULL, 'SA-ACC-005', 'instock', 0, 40, 'ai/strghtahead-bandana-graphic-scarf.png', 'ai/strghtahead-bandana-graphic-scarf.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39'),
(53, 'STRGHTAHEAD Wallet Card Holder', 'strghtahead-wallet-card-holder', 'Slim card holder with compact storage.', 'Minimal card holder with several slots, durable finish, and debossed logo.', 219000, 189000, 'SA-ACC-006', 'instock', 1, 42, 'ai/strghtahead-wallet-card-holder.png', 'ai/strghtahead-wallet-card-holder.png', 12, '2026-06-24 08:36:43', '2026-06-24 09:09:39');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('nEZqW7gKA81tFTTkAhVqYXKIZs7bUUAPLgYaB69l', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVTljbk12alBPOFY0TG5xenpua2xCSjlWREpaRVJUNDRCcHdTNUVIcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782321048),
('Ywhw4pDyiL1R7ycgrCeIJSOWT2sDHZ10GrTVBGUZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHZLRjNMUkh2ejF0MzNpZnd2RE9yWng3bVdoVEpaNnhNSW05Z0RTMSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1782321364);

-- --------------------------------------------------------

--
-- Table structure for table `shoppingcart`
--

CREATE TABLE `shoppingcart` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `identifier` bigint(20) UNSIGNED NOT NULL,
  `instance` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shoppingcart`
--

INSERT INTO `shoppingcart` (`id`, `identifier`, `instance`, `content`, `created_at`, `updated_at`) VALUES
(55, 2, 'wishlist', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:2:{s:32:\"468399581342505c47f4615b81bedaa9\";O:35:\"Surfsidemedia\\Shoppingcart\\CartItem\":9:{s:5:\"rowId\";s:32:\"468399581342505c47f4615b81bedaa9\";s:2:\"id\";s:1:\"5\";s:3:\"qty\";s:1:\"1\";s:4:\"name\";s:12:\"Product Four\";s:5:\"price\";d:70000;s:7:\"options\";O:42:\"Surfsidemedia\\Shoppingcart\\CartItemOptions\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:52:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0associatedModel\";s:18:\"App\\Models\\Product\";s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0taxRate\";i:0;s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0isSaved\";b:0;}s:32:\"efb26e2c6ab6bd4d1323288923522d4e\";O:35:\"Surfsidemedia\\Shoppingcart\\CartItem\":9:{s:5:\"rowId\";s:32:\"efb26e2c6ab6bd4d1323288923522d4e\";s:2:\"id\";s:1:\"4\";s:3:\"qty\";s:1:\"1\";s:4:\"name\";s:13:\"Product Three\";s:5:\"price\";d:300000;s:7:\"options\";O:42:\"Surfsidemedia\\Shoppingcart\\CartItemOptions\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:52:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0associatedModel\";s:18:\"App\\Models\\Product\";s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0taxRate\";i:0;s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0isSaved\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2025-12-22 23:27:02', NULL),
(56, 1, 'cart', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2025-12-23 03:52:55', NULL),
(60, 2, 'cart', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2025-12-26 00:42:06', NULL),
(61, 3, 'wishlist', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:1:{s:32:\"468399581342505c47f4615b81bedaa9\";O:35:\"Surfsidemedia\\Shoppingcart\\CartItem\":9:{s:5:\"rowId\";s:32:\"468399581342505c47f4615b81bedaa9\";s:2:\"id\";s:1:\"5\";s:3:\"qty\";s:1:\"1\";s:4:\"name\";s:12:\"Product Four\";s:5:\"price\";d:70000;s:7:\"options\";O:42:\"Surfsidemedia\\Shoppingcart\\CartItemOptions\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:52:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0associatedModel\";s:18:\"App\\Models\\Product\";s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0taxRate\";i:0;s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0isSaved\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2025-12-26 05:43:00', NULL),
(62, 3, 'cart', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:1:{s:32:\"efb26e2c6ab6bd4d1323288923522d4e\";O:35:\"Surfsidemedia\\Shoppingcart\\CartItem\":9:{s:5:\"rowId\";s:32:\"efb26e2c6ab6bd4d1323288923522d4e\";s:2:\"id\";s:1:\"4\";s:3:\"qty\";s:1:\"1\";s:4:\"name\";s:13:\"Product Three\";s:5:\"price\";d:300000;s:7:\"options\";O:42:\"Surfsidemedia\\Shoppingcart\\CartItemOptions\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:52:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0associatedModel\";s:18:\"App\\Models\\Product\";s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0taxRate\";i:0;s:44:\"\0Surfsidemedia\\Shoppingcart\\CartItem\0isSaved\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2025-12-26 05:43:11', NULL),
(66, 1, 'wishlist', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', '2026-01-28 02:13:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `slides`
--

CREATE TABLE `slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slides`
--

INSERT INTO `slides` (`id`, `tagline`, `title`, `subtitle`, `link`, `image`, `status`, `created_at`, `updated_at`) VALUES
(2, 'N e w', 'Spring Collection', 'Casual', 'http://localhost:8000/shop', '1765948103.png', 1, '2025-12-16 22:08:23', '2025-12-16 22:23:10'),
(3, 'Neiw', 'Winter Collection', 'Casual', 'http://localhost:8000/shop', '1765948789.png', 1, '2025-12-16 22:19:49', '2025-12-16 22:24:24');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id_transaction` int(10) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(50) NOT NULL,
  `id_member_beli` bigint(20) UNSIGNED NOT NULL,
  `id_member_jual` bigint(20) UNSIGNED NOT NULL,
  `tanggal_transaksi` datetime NOT NULL DEFAULT current_timestamp(),
  `belanja_transaksi` int(11) NOT NULL,
  `ongkir_transaksi` int(11) NOT NULL,
  `total_transaksi` int(11) NOT NULL,
  `bayar_transaksi` int(11) NOT NULL,
  `status_transaksi` enum('Menunggu Pembayaran','Dikemas','Dikirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `distrik_pengirim` varchar(255) NOT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `wa_pengirim` varchar(50) NOT NULL,
  `alamat_pengirim` text NOT NULL,
  `distrik_penerima` varchar(255) NOT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `wa_penerima` varchar(50) NOT NULL,
  `alamat_penerima` text NOT NULL,
  `nama_ekspedisi` varchar(100) NOT NULL,
  `layanan_ekspedisi` varchar(100) NOT NULL,
  `estimasi_ekspedisi` varchar(50) NOT NULL,
  `berat_ekspedisi` varchar(50) NOT NULL,
  `resi_ekspedisi` varchar(50) DEFAULT NULL,
  `kode_kupon` varchar(50) DEFAULT NULL,
  `diskon_persen` int(11) NOT NULL,
  `diskon_kupon` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_channel` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id_transaction`, `kode_transaksi`, `id_member_beli`, `id_member_jual`, `tanggal_transaksi`, `belanja_transaksi`, `ongkir_transaksi`, `total_transaksi`, `bayar_transaksi`, `status_transaksi`, `distrik_pengirim`, `nama_pengirim`, `wa_pengirim`, `alamat_pengirim`, `distrik_penerima`, `nama_penerima`, `wa_penerima`, `alamat_penerima`, `nama_ekspedisi`, `layanan_ekspedisi`, `estimasi_ekspedisi`, `berat_ekspedisi`, `resi_ekspedisi`, `kode_kupon`, `diskon_persen`, `diskon_kupon`, `created_at`, `updated_at`, `snap_token`, `payment_method`, `payment_channel`) VALUES
(7, 'TRX-ZH5XKRIXD2', 2, 1, '2025-12-20 10:46:47', 70000, 7000, 67000, 67000, 'Selesai', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', 'TJE1552766682', 'OFF10', 0, 10000, NULL, NULL, '15d3d5d3-3cb3-432f-a6b0-7ba3085714ba', NULL, NULL),
(8, 'TRX-SO1KRDRJHU', 2, 1, '2025-12-20 11:36:59', 600000, 7000, 547000, 547000, 'Selesai', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', 'TJT1552682341', 'PER10', 10, 60000, NULL, NULL, 'e7131a23-3598-4ef9-916c-50af64188e3f', 'bank_transfer', 'bca'),
(9, 'TRX-0JRVTPKMJA', 3, 1, '2025-12-22 15:28:24', 70000, 10000, 80000, 80000, 'Dikemas', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31560', 'Fihan', '08112323232323', 'Maguwoharjo No 12345', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', NULL, NULL, 0, 0, NULL, NULL, 'abd84e77-77bc-4cc1-bb83-c20d14bfb2b4', 'bank_transfer', 'bca'),
(10, 'TRX-GW8HUJTITB', 3, 1, '2025-12-22 15:30:57', 70000, 10000, 80000, 80000, 'Dikemas', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31560', 'Fihan', '08112323232323', 'Maguwoharjo No 12345', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', NULL, NULL, 0, 0, NULL, NULL, '590ff4be-6034-4bcc-876f-e53b661ac4a3', 'bank_transfer', 'bca'),
(11, 'TRX-PC4D9EFJFS', 2, 1, '2025-12-22 17:18:53', 370000, 7000, 377000, 377000, 'Selesai', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', NULL, NULL, 0, 0, NULL, NULL, '7e97d0aa-c734-4411-a9e8-717d19063e41', 'bank_transfer', 'bca'),
(12, 'TRX-EBXSGM0YMY', 2, 1, '2025-12-22 17:38:47', 405000, 11000, 375500, 375500, 'Selesai', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTCYES', '1 day', '200', 'TJT1552682341', 'PER10', 10, 40500, NULL, NULL, '8a2cdfb1-6493-490e-ac43-3c9aabc6ac77', 'qris', NULL),
(13, 'TRX-TOLN0KIZFW', 2, 1, '2025-12-22 17:46:50', 70000, 7000, 77000, 77000, 'Dikemas', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', NULL, NULL, 0, 0, NULL, NULL, 'c9eab04e-de56-4e3d-83e1-422bc6bd3a79', 'qris', NULL),
(14, 'TRX-6D6N7I3QWA', 2, 1, '2025-12-22 18:00:46', 70000, 7000, 77000, 77000, 'Dikemas', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '31422', 'User', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'CTC', '1 day', '200', NULL, NULL, 0, 0, NULL, NULL, 'a909d9d8-bcd6-425d-8884-1551e6b8279e', 'echannel', '532811739065'),
(15, 'TRX-SQAZPBGAZ2', 2, 1, '2025-12-26 07:42:06', 300000, 15000, 315000, 315000, 'Selesai', '31576', 'STRGHTAHEAD.CO', '08123456789', 'Klangkapan II', '62507', 'Muhammad Asfihan', '08813754655', 'Suryowijayan MJ1/399', 'Jalur Nugraha Ekakurir (JNE)', 'REG', '2 day', '200', 'CM99294787322', NULL, 0, 0, NULL, NULL, '32e7111f-e662-4c13-b930-e30e907de749', 'qris', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction__details`
--

CREATE TABLE `transaction__details` (
  `id_transaction_detail` int(10) UNSIGNED NOT NULL,
  `id_transaction` int(10) UNSIGNED NOT NULL,
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `nama_beli` varchar(255) NOT NULL,
  `harga_beli` int(11) NOT NULL,
  `jumlah_beli` int(11) NOT NULL,
  `jumlah_rating` int(11) DEFAULT NULL,
  `ulasan_rating` text DEFAULT NULL,
  `waktu_rating` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction__details`
--

INSERT INTO `transaction__details` (`id_transaction_detail`, `id_transaction`, `id_produk`, `nama_beli`, `harga_beli`, `jumlah_beli`, `jumlah_rating`, `ulasan_rating`, `waktu_rating`, `created_at`, `updated_at`) VALUES
(7, 7, 5, 'Product Four', 70000, 1, 4, 'Test', '2025-12-23 08:28:51', NULL, NULL),
(8, 8, 4, 'Product Three', 300000, 2, NULL, NULL, NULL, NULL, NULL),
(9, 9, 5, 'Product Four', 70000, 1, NULL, NULL, NULL, NULL, NULL),
(10, 10, 5, 'Product Four', 70000, 1, NULL, NULL, NULL, NULL, NULL),
(11, 11, 4, 'Product Three', 300000, 1, 4, 'Mantap', '2025-12-23 08:35:05', NULL, NULL),
(12, 11, 5, 'Product Four', 70000, 1, 5, 'TOPPPPPP', '2025-12-23 08:35:18', NULL, NULL),
(13, 12, 3, 'Product Two', 325000, 1, 3, 'OK', '2025-12-23 09:07:08', NULL, NULL),
(14, 12, 1, 'Product One', 80000, 1, 3, 'OK', '2025-12-23 09:07:08', NULL, NULL),
(15, 13, 5, 'Product Four', 70000, 1, NULL, NULL, NULL, NULL, NULL),
(16, 14, 5, 'Product Four', 70000, 1, NULL, NULL, NULL, NULL, NULL),
(17, 15, 4, 'Product Three', 300000, 1, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `login_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `utype` varchar(255) NOT NULL DEFAULT 'USR' COMMENT 'ADM for Admin and USR for User or Customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kode_distrik` varchar(255) DEFAULT NULL,
  `nama_distrik` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `email_verified_at`, `password`, `login_attempts`, `locked_until`, `utype`, `remember_token`, `created_at`, `updated_at`, `alamat`, `kode_distrik`, `nama_distrik`) VALUES
(1, 'STRGHTAHEAD.CO', 'admin@gmail.com', '08123456789', '2025-12-26 11:23:25', '$2y$12$70NAFKwnZXOmex7U8EwYIuCQiWbkrLqnxc3VZYp7CeThCZKFrIA0O', 0, NULL, 'ADM', NULL, '2025-10-19 03:51:19', '2025-12-17 01:44:54', 'Klangkapan II', '31576', 'MARGOLUWIH, SEYEGAN, SLEMAN, DI YOGYAKARTA, 55561'),
(2, 'Muhammad Asfihan', 'user@gmail.com', '08813754655', '2025-12-26 11:23:28', '$2y$12$lMYirsSiGLKsMUO7Eb/0H.8e0IgOZDIT9bE9xQXVyF2tCUk/B..om', 0, NULL, 'USR', NULL, '2025-10-19 03:52:32', '2025-12-26 00:09:51', 'Suryowijayan MJ1/399', '62507', 'KLATEN, KLATEN TENGAH, KLATEN, JAWA TENGAH, 57411'),
(3, 'Fihan', 'muhammadasfihan15@gmail.com', '08112323232323', '2025-12-26 05:43:31', '$2y$12$NQQ41I1D.Zx7XMXTKifLRurHJLsP8r0fJtrD/QFHDw.z.eqmz872u', 0, NULL, 'USR', 'xxGNXH6oeiygmUIxbHJaovCOxGO18OyVmI0Z9xbvlrZYVT42JjHYRFtw59qF', '2025-12-22 07:25:55', '2025-12-26 05:43:31', 'Maguwoharjo No 12345', '31560', 'WEDOMARTANI, NGEMPLAK, SLEMAN, DI YOGYAKARTA, 55584'),
(7, 'Hans', 'fihan.hanol15@gmail.com', '12342414112', '2025-12-26 05:40:51', '$2y$12$FrhvyByIRiZw3QX02eSafe6tvkTGDF.RPowizsUQeyS3YmaVXFxPi', 0, NULL, 'USR', NULL, '2025-12-26 04:59:21', '2025-12-26 05:40:51', 'Jalan sugeng jeroni no 19', '31415', 'PRAWIRODIRJAN, GONDOMANAN, YOGYAKARTA, DI YOGYAKARTA, 55121');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_shoppingcart_user` (`identifier`);

--
-- Indexes for table `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id_transaction`),
  ADD KEY `fk_member_beli` (`id_member_beli`),
  ADD KEY `fk_member_jual` (`id_member_jual`);

--
-- Indexes for table `transaction__details`
--
ALTER TABLE `transaction__details`
  ADD PRIMARY KEY (`id_transaction_detail`),
  ADD KEY `fk_transaction_details_transaction` (`id_transaction`),
  ADD KEY `fk_transaction_details_products` (`id_produk`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_mobile_unique` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `slides`
--
ALTER TABLE `slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id_transaction` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transaction__details`
--
ALTER TABLE `transaction__details`
  MODIFY `id_transaction_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD CONSTRAINT `fk_shoppingcart_user` FOREIGN KEY (`identifier`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_member_beli` FOREIGN KEY (`id_member_beli`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_member_jual` FOREIGN KEY (`id_member_jual`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `transaction__details`
--
ALTER TABLE `transaction__details`
  ADD CONSTRAINT `fk_transaction_details_products` FOREIGN KEY (`id_produk`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaction_details_transaction` FOREIGN KEY (`id_transaction`) REFERENCES `transactions` (`id_transaction`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
