-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2025 at 07:34 AM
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
-- Database: `bepnhaong`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `price` double NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`user_id`, `product_id`, `price`, `quantity`) VALUES
(5, 13, 12000, 1),
(5, 14, 60000, 1),
(8, 28, 40000, 3),
(8, 29, 30000, 3);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Món chính', 1, NULL, '2024-12-24 01:06:50'),
(2, 'Thức uống', 1, NULL, '2024-12-24 01:14:12'),
(3, 'Trái cây', 1, NULL, '2024-12-24 01:14:48'),
(11, 'Món phụ', 1, '2024-12-24 01:28:43', '2024-12-24 20:14:41');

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
(5, '2024_11_10_183953_create_users_table', 1),
(7, '2024_11_17_175255_create_user_reset_tokens_table', 2),
(9, '2024_11_19_174344_create_categories_table', 4),
(10, '2024_11_19_174728_create_products_table', 5),
(11, '2024_11_19_180716_create_product_images_table', 6),
(13, '2024_11_23_160822_create_carts_table', 7),
(14, '2024_11_24_100437_create_orders_table', 8),
(15, '2024_11_24_102831_update_users_table', 8),
(16, '2024_11_24_111833_create_order_details_table', 9),
(17, '2024_12_08_005918_create_starters_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `token` varchar(50) DEFAULT NULL,
  `order_code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `email`, `phone`, `address`, `user_id`, `status`, `token`, `order_code`, `created_at`, `updated_at`) VALUES
(1, NULL, 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, '67r214lGBzrdhEFWTDD8ePeVcYuKFGbupCWn0hNL', '', '2024-11-24 09:10:12', '2024-11-24 09:10:12'),
(2, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, 'YsLBkUjVHWd0H9xwQW7NdCfBqRDcwfIYvJfpPwoy', '', '2024-11-24 09:13:22', '2024-11-25 03:02:32'),
(3, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-11-24 09:45:06', '2024-11-25 03:01:45'),
(4, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, 'Fct9md7R0XNQoIs5FQ9iKfpQ61AnnPv9sAdeK2yI', '', '2024-11-24 09:45:52', '2024-12-24 20:11:51'),
(5, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-11-24 17:21:49', '2024-11-24 17:22:06'),
(6, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, 'sBxK6FeO0fga2vFuVHaPGA3tV93FnTOYeMluu7pF', '', '2024-11-24 17:34:42', '2024-11-25 03:07:32'),
(7, 'minhtoan', 'toannm.23ai@vku.uvn.vn', '09612733', '123 ly tu trong', 3, 0, 'VYwd9JZxS0UR43lZNI62nOrGaistQ3eBSH1asndm', '', '2024-11-26 07:53:00', '2024-11-26 07:53:00'),
(8, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-11-26 07:54:25', '2024-11-26 07:55:23'),
(9, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, 'iiUeaL3z39RLIDN2cO9JfCCnN9cNtMvftIsLKStw', '', '2024-12-07 10:02:23', '2024-12-24 05:03:43'),
(10, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, NULL, '', '2024-12-07 10:33:30', '2024-12-24 05:03:36'),
(11, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, 'FyNgWBf7KV8SB5qEKQgyxhaRfXlROGKCT7zKbKcC', '', '2024-12-07 10:33:47', '2024-12-07 16:28:50'),
(12, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-12-07 10:39:05', '2024-12-23 10:20:11'),
(13, NULL, NULL, NULL, NULL, 8, 2, NULL, 'wV3vL95ONn', '2024-12-23 10:13:19', '2024-12-23 10:13:19'),
(14, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-12-23 10:20:35', '2024-12-23 10:21:22'),
(18, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'Ydb4u', '2024-12-23 12:51:35', '2024-12-23 12:52:09'),
(19, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, NULL, '0k893', '2024-12-23 12:53:05', '2024-12-24 05:03:19'),
(20, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'ARSQQ', '2024-12-23 12:54:45', '2024-12-23 12:55:24'),
(21, 'cheese', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'Y223z', '2024-12-23 13:06:00', '2024-12-23 13:06:23'),
(22, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-12-24 05:02:07', '2024-12-24 05:03:05'),
(23, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'A1fiB', '2024-12-24 05:03:53', '2024-12-24 05:04:07'),
(24, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, NULL, 'q4Wdj', '2024-12-24 05:05:41', '2024-12-24 05:06:58'),
(25, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, NULL, 'MKG70', '2024-12-24 05:08:12', '2024-12-24 06:26:09'),
(26, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'OPZaV', '2024-12-24 05:09:27', '2024-12-24 05:09:39'),
(27, 'thanhtri123', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-12-24 05:15:50', '2024-12-24 05:16:31'),
(28, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'OMaRo', '2024-12-24 06:19:41', '2024-12-24 06:20:06'),
(29, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 1, NULL, '', '2024-12-24 06:38:36', '2024-12-24 06:38:59'),
(30, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, '', '2024-12-24 20:15:41', '2024-12-24 20:16:22'),
(31, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 3, 'ajsjmWaU3BeHMQAXEjIWexvkFUvoRYRVkxEy9Mx5', '', '2024-12-24 20:16:44', '2024-12-25 06:25:15'),
(32, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 2, NULL, 'fL4wq', '2024-12-24 20:17:41', '2024-12-24 20:18:07'),
(33, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, NULL, '8JbHq', '2024-12-25 06:27:51', '2024-12-25 06:27:51'),
(34, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, NULL, 'TDnzV', '2024-12-25 06:35:11', '2024-12-25 06:35:11'),
(35, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, NULL, 'RDy93', '2024-12-25 07:55:53', '2024-12-25 07:55:53'),
(36, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', 8, 0, NULL, 'qWavd', '2024-12-30 02:09:38', '2024-12-30 02:09:38');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` tinyint(4) NOT NULL,
  `price` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 13, 1, 12000),
(1, 14, 7, 88888900),
(2, 13, 1, 12000),
(2, 14, 7, 88888900),
(3, 13, 4, 12000),
(3, 14, 2, 88888900),
(4, 13, 4, 12000),
(4, 14, 2, 88888900),
(5, 13, 4, 12000),
(5, 14, 5, 88888900),
(6, 13, 4, 12000),
(7, 13, 4, 12000),
(7, 14, 3, 60000),
(8, 13, 2, 12000),
(8, 14, 2, 60000),
(9, 13, 4, 12000),
(9, 14, 2, 60000),
(10, 17, 7, 919),
(10, 18, 10, 6000),
(11, 17, 7, 919),
(11, 18, 10, 6000),
(12, 17, 7, 919),
(12, 18, 10, 6000),
(14, 18, 10, 6000),
(18, 17, 1, 919),
(18, 18, 3, 6000),
(19, 17, 1, 919),
(19, 18, 3, 6000),
(20, 17, 3, 919),
(20, 18, 3, 6000),
(21, 17, 5, 919),
(21, 18, 3, 6000),
(22, 9, 1, 150000),
(22, 12, 1, 70000),
(22, 14, 1, 60000),
(22, 16, 1, 10000),
(22, 17, 5, 919),
(22, 18, 5, 6000),
(22, 25, 1, 111111),
(23, 9, 1, 150000),
(23, 12, 1, 70000),
(23, 14, 1, 60000),
(23, 16, 1, 10000),
(23, 17, 5, 919),
(23, 18, 5, 6000),
(23, 25, 1, 111111),
(24, 14, 1, 60000),
(25, 16, 1, 10000),
(26, 16, 1, 10000),
(26, 17, 5, 919),
(26, 18, 5, 6000),
(26, 25, 1, 111111),
(27, 16, 1, 10000),
(27, 17, 5, 919),
(27, 18, 5, 6000),
(27, 25, 1, 111111),
(27, 28, 1, 40000),
(28, 16, 1, 10000),
(28, 17, 5, 919),
(28, 18, 5, 6000),
(28, 25, 1, 111111),
(28, 28, 1, 40000),
(29, 16, 1, 10000),
(29, 17, 5, 919),
(29, 18, 5, 6000),
(29, 25, 1, 111111),
(29, 28, 1, 40000),
(29, 29, 2, 30000),
(30, 16, 1, 10000),
(30, 18, 5, 6000),
(30, 28, 1, 40000),
(30, 29, 1, 30000),
(31, 18, 5, 6000),
(31, 28, 1, 40000),
(31, 29, 1, 30000),
(32, 18, 7, 6000),
(32, 28, 3, 40000),
(32, 29, 1, 30000),
(33, 18, 7, 6000),
(33, 28, 3, 40000),
(33, 29, 1, 30000),
(35, 28, 3, 40000),
(35, 29, 3, 30000);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` double NOT NULL,
  `sale_price` double DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `price`, `sale_price`, `category_id`, `description`, `quantity`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Bánh ướt', 'gkD5EpzSz4QnGzSvzh3FZ5veP9ypEdMVIomVEM3G.jpg', 20000, 15000, 11, 'hihihihi', 8, 1, '2024-11-20 07:30:40', '2024-12-24 05:02:07'),
(11, 'Bánh mì thịt xíu', '0PGEPP0w46eaQXhtrm1Um7adUezVm3axmLrmUSJD.png', 70000, 49000, 1, '1dfwger4u56', 0, 1, '2024-11-20 09:15:01', '2024-12-24 01:26:34'),
(12, 'Gỏi cuốn', 'QEwa5EfKxTtEKsCU5BdAnObkokynfIpKYC8ifThh.jpg', 90000, 70000, 11, '1234567asdfghjkl', 9, 0, '2024-11-20 09:15:43', '2024-12-24 05:02:07'),
(13, 'Phở', 'yvsnzLZII7GLc8oL0KTHTcawcNzQQp7ycD7mdgwo.jpg', 390000, 200000, 1, '9876543zxcvbnm', 23, 1, '2024-11-20 09:16:46', '2024-12-25 06:41:44'),
(14, 'Bún đậu', 'rWFcTBZjMasDjBwSKtkKSSG3bq8Mp2KjIQHAYlk7.jpg', 70000, 60000, 1, NULL, 8, 1, '2024-11-22 03:35:40', '2024-12-24 05:02:07'),
(15, 'Pepsi', 'eMgj7nUXr1xVxVPhBJMjID4gyyxrrArTDc8YkyYi.jpg', 12000, 10000, 2, '<p>none</p>', 100, 0, '2024-12-07 07:48:20', '2024-12-07 07:48:20'),
(16, 'Cocacola', '77BLAyIkcthZCLO6rOF1K5XyHPMEH376yyMppK2m.jpg', 12000, 10000, 2, '<p>none</p>', -4, 0, '2024-12-07 07:54:42', '2024-12-24 20:15:41'),
(17, '7up', '1XWyTRCUBYGYDPKzt0nAO8vqsoVAvS4BZHGj9tMV.jpg', 10000, 7000, 2, '<p><br></p>', -3, 0, '2024-12-07 08:07:15', '2024-12-24 06:38:36'),
(18, 'Nước lọc', 'JWBpvHoD480ye3GRcI6uXjvKSiRIpj93inoSoFvw.jpg', 8000, 6000, 2, '<p><br></p>', 445, 0, '2024-12-07 08:11:46', '2024-12-24 20:16:44'),
(19, 'Bún bò Huế', '4ZVkgyvHG3e3fKB31K0ycBYm1lP04bMIhXJ0NEHN.jpg', 30000, NULL, 1, '<p>hihihi</p>', 15, 0, '2024-12-24 01:41:49', '2024-12-24 01:57:27'),
(22, 'Cơm tấm', '3ajObGl2opxjT2HNx3LQZeSX5UkO1M0OOZnECJpQ.jpg', 25000, NULL, 1, NULL, 10, 0, '2024-12-24 02:40:46', '2024-12-24 02:40:46'),
(23, 'Xôi', 'BAo5MvMNRhgeWZkNl9m6kBdl0ePjtVQ5MM9XmE4q.jpg', 15000, NULL, 1, NULL, 40, 0, '2024-12-24 02:47:33', '2024-12-24 02:47:33'),
(24, 'Mì xào bò', 'TpVJjKprUfH833LyZbdus7gg5oFWSGZ8TRQ8iHsk.jpg', 30000, NULL, 1, NULL, 100, 0, '2024-12-24 02:52:21', '2024-12-24 02:52:21'),
(25, 'Bún riêu cua', 'oIfF3K7LgYtyhGZEIddM4HM7MXbXXlJzxiSjMP2c.jpg', 111111, NULL, 1, NULL, 8, 0, '2024-12-24 02:57:22', '2024-12-24 06:38:36'),
(26, 'Hủ tiếu Nam Vang', '2YOPO7UkC8IeV2JZdyu0NKa14XIKtOyuOKZT5rvb.jpg', 22222, NULL, 1, NULL, 222, 0, '2024-12-24 02:59:13', '2024-12-24 02:59:13'),
(27, 'Lẩu thập cẩm', 'Qrw8KR8mZIwcpOMsF3l9op3oKzZhhAxQt4o8i4t5.jpg', 3333, NULL, 1, NULL, 33, 0, '2024-12-24 03:07:10', '2024-12-24 03:07:10'),
(28, 'Đậu phụ sốt cà chua', 'Ea41lUSnwrUcerg7TML0DvJb48v7tXlgrQM67g2o.jpg', 40000, NULL, 11, NULL, 6, 0, '2024-12-24 03:31:05', '2024-12-24 20:16:44'),
(29, 'Thịt rang cháy cạnh 123', 'mNafwPmwi9NCfn2Sw5VGytHquz1JahrdDYQNKTa7.jpg', 30000, NULL, 11, '<p>món ăn thượng hạng</p>', 6, 0, '2024-12-24 03:33:11', '2024-12-24 20:20:45');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `image`, `product_id`, `status`, `created_at`, `updated_at`) VALUES
(46, '0QxWZEh9npD9tESpIDloiu9jvCawrzWqEgk7pdDy.jpg', 19, 0, '2024-12-24 01:57:08', '2024-12-24 01:57:08'),
(47, 'dGwI02OMAk6UAlfdyPUI4NNeDBz1t3qT4yB4LeFP.jpg', 19, 0, '2024-12-24 01:57:08', '2024-12-24 01:57:08'),
(48, 'Cf6VemdTzJUK95rPut1a3E48aectLKNFgIn3gmX2.jpg', 14, 0, '2024-12-24 02:31:07', '2024-12-24 02:31:07'),
(49, 'nJmFveI4M8z3ggK3dT5wMcNYDtVP6VMMMvzaj0Wj.jpg', 14, 0, '2024-12-24 02:31:07', '2024-12-24 02:31:07'),
(52, 'Lymk5O3XVDuVhKO689sjPgauP85vGdWUgsEkoioD.jpg', 12, 0, '2024-12-24 02:38:47', '2024-12-24 02:38:47'),
(53, 'SyCTLDK2Vj4xQmCtdIFskKwp981UlrD8NGnqTtXV.jpg', 22, 0, '2024-12-24 02:40:46', '2024-12-24 02:40:46'),
(54, 'kmogL4rhp5k2Dv0PIqIuqG0qBHDuqlJL5PnUeeIM.jpg', 23, 0, '2024-12-24 02:47:33', '2024-12-24 02:47:33'),
(55, 's32a31xeeJ8bBoKtnVMR7vsVDIcyWZn6ukimZHiL.jpg', 24, 0, '2024-12-24 02:52:21', '2024-12-24 02:52:21'),
(56, 'JKyNcTJSzUyW636W5LEVYcpKfJ7u0Gxt7KqcuP0d.jpg', 25, 0, '2024-12-24 02:57:22', '2024-12-24 02:57:22'),
(57, 'btF95CR1tZLUD6h6jURtOTeAUz8gqDQmVLoJ8YtV.jpg', 26, 0, '2024-12-24 02:59:13', '2024-12-24 02:59:13'),
(58, '68hS5RHS31LvzWlOTTngC8f9kNnxPxhrXGsGQDU0.jpg', 9, 0, '2024-12-24 03:02:26', '2024-12-24 03:02:26'),
(59, 'VhCCOYy4US3K4f4rETuwq6DTtUGYI1unn7YUmkzB.jpg', 27, 0, '2024-12-24 03:07:10', '2024-12-24 03:07:10'),
(60, 'B8SG8cPZ7ZVyzJJp5Q78JH1ypWlfOGVJaa2B9uqU.jpg', 28, 0, '2024-12-24 03:31:05', '2024-12-24 03:31:05'),
(66, 'GWLfmhpw2c05V2Ie5gOhxRJAuSpvnclNU8ZUAegb.jpg', 29, 0, '2024-12-24 05:20:46', '2024-12-24 05:20:46'),
(69, 'iPb87tcYpyvN5IZsJdwk4LC9ubKmbt7WEn3JFqkd.jpg', 13, 0, '2024-12-25 06:41:44', '2024-12-25 06:41:44'),
(70, 'hCYb1GJ0GdaJDiyHph6nPYXmmBJBRA6gjp2DkO2c.jpg', 13, 0, '2024-12-25 06:41:44', '2024-12-25 06:41:44');

-- --------------------------------------------------------

--
-- Table structure for table `starters`
--

CREATE TABLE `starters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `starter_title` varchar(255) NOT NULL,
  `starter_description` varchar(255) NOT NULL,
  `starter_img` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `starters`
--

INSERT INTO `starters` (`id`, `starter_title`, `starter_description`, `starter_img`, `status`) VALUES
(1, 'Tươi ngọn thượng hạng', 'Món ăn ngon miệng', 'fyfSFcnvwoOusgE7ojsdDdl9q669ASotOHHfU39l.jpg', 0),
(2, 'Tinh hoa ẩm thực - con người Việt Nam', 'Ẩm thực Việt Nam là tấm gương phản chiếu tâm hồn dân tộc, hòa quyện tinh tế giữa hương vị và triết lý sống. Mỗi món ăn như phở, bún bò Huế hay bánh mì không chỉ ngon miệng mà còn chứa đựng câu chuyện văn hóa, sự sáng tạo và tấm lòng trân quý thiên nhiên. ', 'fZtmxiPQq3Pgv8Xh1MtsIAtybsZvvvgrTo1nnQfb.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `gender` tinyint(4) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `role` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phone`, `address`, `password`, `gender`, `birthday`, `role`, `status`, `created_at`, `updated_at`) VALUES
(3, 'minhtoanngu', 'toannm.23ai@vku.udn.vn', '097619204', '123 ly tu trong', '$2y$12$WtyGOqKQRsXGrhQ3YkAiA.PDAedHRm1IB.SwHFM2cy6JiRCnbLozq', 0, '2007-10-05', 0, 0, '2024-11-11 23:37:02', '2024-11-29 14:30:02'),
(4, 'thanhtri', 'duongthanhtri024@gmail.com', '', '', '$2y$12$kyRlW3MtF5Sg98CckzQMCudq6qrCjELKipsUVf.phyTWWuCVFzqaG', 0, NULL, 1, 0, '2024-11-11 23:42:47', '2024-11-29 14:30:02'),
(5, 'minhkhang', 'khangnm.23ai@vku.udn.vn', '', '', '$2y$12$jrsDGpGZpsIYkJeAwMl.dOinp2frrTSASs49h20nhrO5ShZpKPsB.', NULL, NULL, 0, 0, '2024-11-17 07:58:43', '2024-11-29 14:30:01'),
(7, 'minhnhat', 'nhatnm.23ai@vku.udn.vn', '', '', '$2y$12$IXMy8yrgt.UF9s94N5Cvwuu/FFS0sIZoISPu/z.Qc7pgetA.6DWt.', NULL, NULL, 1, 0, '2024-11-19 00:08:57', '2024-11-29 14:30:00'),
(8, 'thanhtriduong', 'tridt.23ai@vku.udn.vn', '0828240405', '12 Le Duan', '$2y$12$718pb9xYXtLY66p38gB6NOUg3nVL3AnAOvrgM2snBSX2/sWpiCdoy', 1, '2024-11-07', 0, 0, '2024-11-24 07:56:09', '2024-12-24 20:21:20'),
(9, 'nguoidung1', 'nguoidung1@gmail.com', '0123456789', NULL, '$2y$12$neYDGrjpxsnlbERRf8a5aelMsGX1I6/inTq/kl5fy0YKUxg30E5C2', NULL, NULL, 0, 0, '2024-11-25 15:11:19', '2024-11-29 14:29:57'),
(23, 'nguoidung2', 'nguoidung2@gmail.com', '097621', NULL, '$2y$12$RSxhJwA/CDhvSmrJPHSAROI7hO7NdmVseoeEUQLPQK49YY0gXvajm', NULL, NULL, 0, 0, '2024-11-25 16:33:49', '2024-11-29 14:29:54'),
(25, 'yeukqoudq', 'dev@xn--d-tfa', '1234', NULL, '$2y$12$69Z3cGE5i1RPTFikZpAHl.tBVfJuO3JC2zme/jsTXpwNZt2DQc8UO', NULL, NULL, 0, 0, '2024-11-25 16:39:15', '2024-11-29 14:29:53'),
(27, 'taducviet', 'taducviet@gmail.com', '012345634', NULL, '$2y$12$cFrh7Ytxw6ZDAswLB2vG0OhF1RdMKu5WDwqj5Z/pDrFAw7swttZVS', NULL, NULL, 0, 0, '2024-11-25 16:40:05', '2024-11-29 14:52:35'),
(31, 'toibingu', 'hello@gmail.com', '0912131', NULL, '$2y$12$AhBuFPukQazWOlBZt.eP5eK5PkFqRnjEzgRVNLtw5A3J84yFTmY3u', NULL, NULL, 0, 0, '2024-11-30 03:35:01', '2024-12-19 19:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `user_reset_tokens`
--

CREATE TABLE `user_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_reset_tokens`
--

INSERT INTO `user_reset_tokens` (`email`, `token`, `created_at`, `updated_at`) VALUES
('duongthanhtri024@gmail.com', '1erKvzUw1Qu5i4H8aVa6VVU3vKdVQ1OgrUUgx5LA', '2024-11-17 11:32:32', '2024-11-17 11:32:32'),
('duongthanhtri024@gmail.com', '2ehnUzA7PwXISo3cLG5OO4PlCup5GevqhbKSck0Q', '2024-11-17 11:28:57', '2024-11-17 11:28:57'),
('khangnm.23ai@vku.udn.vn', 'aXq3IgTSPdlW5mKPkJCyq32MXAxXUPA33jb5O5mY', '2024-11-17 18:04:47', '2024-11-17 18:04:47'),
('duongthanhtri024@gmail.com', 'bcXTPqxNglQ1DilKmVYsi8tunGX0gMwimRDp7IiI', '2024-11-17 11:31:48', '2024-11-17 11:31:48'),
('duongthanhtri024@gmail.com', 'f4QuK9CbAlJvDk6P93LuYw4dhMFTB2bBE7flTUqE', '2024-11-17 12:03:39', '2024-11-17 12:03:39'),
('tridt.23ai@vku.udn.vn', 'MU1qmTt11FwGXvz1O1GIzgszYhEzRNl8NsmpYG6x', '2024-11-30 07:55:16', '2024-11-30 07:55:16'),
('duongthanhtri024@gmail.com', 'NkDif9jJ3J84F61sl4WtB55OOzsblCg5zNaYg89d', '2024-11-17 11:30:35', '2024-11-17 11:30:35'),
('duongthanhtri024@gmail.com', 'qVMDhHuKOqlYVTZEZowSnMlioaP7Scn17jxVpnhT', '2024-11-19 01:01:58', '2024-11-19 01:01:58'),
('duongthanhtri024@gmail.com', 'TVhb9KLk4RK4pBh28dFKZnCGx0GutYbkioNBSKxe', '2024-11-17 11:47:30', '2024-11-17 11:47:30'),
('duongthanhtri024@gmail.com', 'V1Yq0zHECUTHzJ2Ky323ZKIgxwcbp6SX30HnZZza', '2024-11-17 11:30:45', '2024-11-17 11:30:45'),
('duongthanhtri024@gmail.com', 'yZSx8QB95Mfi6s4JL8Hs5EBNpwt3iFkzloqqlTPx', '2024-11-17 18:05:13', '2024-11-17 18:05:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`,`product_id`),
  ADD KEY `order_details_product_id_foreign` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_name_unique` (`name`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `starters`
--
ALTER TABLE `starters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_reset_tokens`
--
ALTER TABLE `user_reset_tokens`
  ADD UNIQUE KEY `user_reset_tokens_token_unique` (`token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `starters`
--
ALTER TABLE `starters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
