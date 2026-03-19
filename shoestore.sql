-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3307
-- Thời gian đã tạo: Th1 07, 2026 lúc 08:58 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shoestore`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Uncategorized', 'uncategorized', '2026-01-07 20:24:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','shipping','done','cancel') NOT NULL DEFAULT 'pending',
  `payment_method` enum('bank_transfer') NOT NULL DEFAULT 'bank_transfer',
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `payment_note` varchar(255) DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` varchar(10) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `line_total` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_tracking`
--

CREATE TABLE `order_tracking` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `price`, `description`, `is_active`, `created_at`) VALUES
(1, 1, 'A\'One \'Birthday Cake\' EP', 'a-one-birthday-cake-ep', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(2, 1, 'LeBron TR 1', 'lebron-tr-1', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(3, 1, 'Nike Air Max 1 \'86 OG G', 'nike-air-max-1-86-og-g', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(4, 1, 'Nike Air Max 90', 'nike-air-max-90', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(5, 1, 'Nike Air Max Alpha Trainer 6', 'nike-air-max-alpha-trainer-6', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(6, 1, 'Nike Air Max Dn Roam', 'nike-air-max-dn-roam', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(7, 1, 'Nike Air Max Isla', 'nike-air-max-isla', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(8, 1, 'Nike Ava Rover', 'nike-ava-rover', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(9, 1, 'Nike Calm RealTree', 'nike-calm-realtree', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(10, 1, 'Nike Dunk Low', 'nike-dunk-low', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(11, 1, 'Nike Free Metcon 6', 'nike-free-metcon-6', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(12, 1, 'Nike G.T. Cut Academy EP', 'nike-g-t-cut-academy-ep', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(13, 1, 'Nike G.T. Future EP', 'nike-g-t-future-ep', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(14, 1, 'Nike Gato LV8', 'nike-gato-lv8', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(15, 1, 'Nike Go FlyEase', 'nike-go-flyease', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(16, 1, 'Nike In-Season TR 14', 'nike-in-season-tr-14', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(17, 1, 'Nike MC Trainer 3', 'nike-mc-trainer-3', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(18, 1, 'Nike Maxfly 2', 'nike-maxfly-2', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(19, 1, 'Nike Mercurial Vapor 16 Pro', 'nike-mercurial-vapor-16-pro', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(20, 1, 'Nike Metcon 10', 'nike-metcon-10', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(21, 1, 'Nike Pacific', 'nike-pacific', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(22, 1, 'Nike Phantom 6 High Elite EA SPORTS FC', 'nike-phantom-6-high-elite-ea-sports-fc', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(23, 1, 'Nike SB Force 58', 'nike-sb-force-58', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(24, 1, 'Nike Terra Manta', 'nike-terra-manta', 0.00, NULL, 1, '2026-01-07 20:24:39'),
(25, 1, 'Nike United Mercurial Vapor 16 Academy', 'nike-united-mercurial-vapor-16-academy', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(26, 1, 'Nike Vapor Pro 3', 'nike-vapor-pro-3', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(27, 1, 'Nike Vaporfly 4 \'Eliud Kipchoge\'', 'nike-vaporfly-4-eliud-kipchoge', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(28, 1, 'Nike Vomero Plus', 'nike-vomero-plus', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(29, 1, 'Nike Vomero Premium', 'nike-vomero-premium', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(30, 1, 'Nike Zoom Fly 6', 'nike-zoom-fly-6', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(31, 1, 'Nike Zoom GP Challenge 1.5 PRM', 'nike-zoom-gp-challenge-1-5-prm', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(32, 1, 'Nike Zoom Rival Fly 4', 'nike-zoom-rival-fly-4', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(33, 1, 'NikeCourt Lite 4', 'nikecourt-lite-4', 0.00, NULL, 1, '2026-01-07 20:24:40'),
(34, 1, 'Sabrina 3 EP', 'sabrina-3-ep', 0.00, NULL, 1, '2026-01-07 20:24:41'),
(35, 1, 'Speedcat-OG-Unisex', 'speedcat-og-unisex', 0.00, NULL, 1, '2026-01-07 20:24:41');


-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `image_type` enum('side','on','overview','under') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `image_type`, `created_at`) VALUES
(1, 1, '/images/AOne_Birthday_Cake_EP_On.avif', 'on', '2026-01-07 20:24:39'),
(2, 1, '/images/AOne_Birthday_Cake_EP_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(3, 1, '/images/AOne_Birthday_Cake_EP_Side.avif', 'side', '2026-01-07 20:24:39'),
(4, 1, '/images/AOne_Birthday_Cake_EP_Under.avif', 'under', '2026-01-07 20:24:39'),
(5, 2, '/images/LeBron_TR_1_On.avif', 'on', '2026-01-07 20:24:39'),
(6, 2, '/images/LeBron_TR_1_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(7, 2, '/images/LeBron_TR_1_Side.avif', 'side', '2026-01-07 20:24:39'),
(8, 2, '/images/LeBron_TR_1_Under.avif', 'under', '2026-01-07 20:24:39'),
(9, 3, '/images/Nike_Air_Max_1_86_OG_G_On.avif', 'on', '2026-01-07 20:24:39'),
(10, 3, '/images/Nike_Air_Max_1_86_OG_G_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(11, 3, '/images/Nike_Air_Max_1_86_OG_G_Side.avif', 'side', '2026-01-07 20:24:39'),
(12, 3, '/images/Nike_Air_Max_1_86_OG_G_Under.avif', 'under', '2026-01-07 20:24:39'),
(13, 4, '/images/Nike_Air_Max_90_On.avif', 'on', '2026-01-07 20:24:39'),
(14, 4, '/images/Nike_Air_Max_90_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(15, 4, '/images/Nike_Air_Max_90_Side.avif', 'side', '2026-01-07 20:24:39'),
(16, 4, '/images/Nike_Air_Max_90_Under.avif', 'under', '2026-01-07 20:24:39'),
(17, 5, '/images/Nike_Air_Max_Alpha_Trainer_6_On.avif', 'on', '2026-01-07 20:24:39'),
(18, 5, '/images/Nike_Air_Max_Alpha_Trainer_6_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(19, 5, '/images/Nike_Air_Max_Alpha_Trainer_6_Side.avif', 'side', '2026-01-07 20:24:39'),
(20, 5, '/images/Nike_Air_Max_Alpha_Trainer_6_Under.avif', 'under', '2026-01-07 20:24:39'),
(21, 6, '/images/Nike_Air_Max_Dn_Roam_On.avif', 'on', '2026-01-07 20:24:39'),
(22, 6, '/images/Nike_Air_Max_Dn_Roam_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(23, 6, '/images/Nike_Air_Max_Dn_Roam_Side.avif', 'side', '2026-01-07 20:24:39'),
(24, 6, '/images/Nike_Air_Max_Dn_Roam_Under.avif', 'under', '2026-01-07 20:24:39'),
(25, 7, '/images/Nike_Air_Max_Isla_On.avif', 'on', '2026-01-07 20:24:39'),
(26, 7, '/images/Nike_Air_Max_Isla_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(27, 7, '/images/Nike_Air_Max_Isla_Side.avif', 'side', '2026-01-07 20:24:39'),
(28, 7, '/images/Nike_Air_Max_Isla_Under.avif', 'under', '2026-01-07 20:24:39'),
(29, 8, '/images/Nike_Ava_Rover_On.avif', 'on', '2026-01-07 20:24:39'),
(30, 8, '/images/Nike_Ava_Rover_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(31, 8, '/images/Nike_Ava_Rover_Side.avif', 'side', '2026-01-07 20:24:39'),
(32, 8, '/images/Nike_Ava_Rover_Under.avif', 'under', '2026-01-07 20:24:39'),
(33, 9, '/images/Nike_Calm_RealTree_On.avif', 'on', '2026-01-07 20:24:39'),
(34, 9, '/images/Nike_Calm_RealTree_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(35, 9, '/images/Nike_Calm_RealTree_Side.avif', 'side', '2026-01-07 20:24:39'),
(36, 9, '/images/Nike_Calm_RealTree_Under.avif', 'under', '2026-01-07 20:24:39'),
(37, 10, '/images/Nike_Dunk_Low_On.avif', 'on', '2026-01-07 20:24:39'),
(38, 10, '/images/Nike_Dunk_Low_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(39, 10, '/images/Nike_Dunk_Low_Side.avif', 'side', '2026-01-07 20:24:39'),
(40, 10, '/images/Nike_Dunk_Low_Under.avif', 'under', '2026-01-07 20:24:39'),
(41, 11, '/images/Nike_Free_Metcon_6_On.avif', 'on', '2026-01-07 20:24:39'),
(42, 11, '/images/Nike_Free_Metcon_6_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(43, 11, '/images/Nike_Free_Metcon_6_Side.avif', 'side', '2026-01-07 20:24:39'),
(44, 11, '/images/Nike_Free_Metcon_6_Under.avif', 'under', '2026-01-07 20:24:39'),
(45, 12, '/images/Nike_G.T._Cut_Academy_EP_On.avif', 'on', '2026-01-07 20:24:39'),
(46, 12, '/images/Nike_G.T._Cut_Academy_EP_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(47, 12, '/images/Nike_G.T._Cut_Academy_EP_Side.avif', 'side', '2026-01-07 20:24:39'),
(48, 12, '/images/Nike_G.T._Cut_Academy_EP_Under.avif', 'under', '2026-01-07 20:24:39'),
(49, 13, '/images/Nike_G.T._Future_EP_On.avif', 'on', '2026-01-07 20:24:39'),
(50, 13, '/images/Nike_G.T._Future_EP_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(51, 13, '/images/Nike_G.T._Future_EP_Side.avif', 'side', '2026-01-07 20:24:39'),
(52, 13, '/images/Nike_G.T._Future_EP_Under.avif', 'under', '2026-01-07 20:24:39'),
(53, 14, '/images/Nike_Gato_LV8_On.avif', 'on', '2026-01-07 20:24:39'),
(54, 14, '/images/Nike_Gato_LV8_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(55, 14, '/images/Nike_Gato_LV8_Side.avif', 'side', '2026-01-07 20:24:39'),
(56, 14, '/images/Nike_Gato_LV8_Under.avif', 'under', '2026-01-07 20:24:39'),
(57, 15, '/images/Nike_Go_FlyEase_On.avif', 'on', '2026-01-07 20:24:39'),
(58, 15, '/images/Nike_Go_FlyEase_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(59, 15, '/images/Nike_Go_FlyEase_Side.avif', 'side', '2026-01-07 20:24:39'),
(60, 15, '/images/Nike_Go_FlyEase_Under.avif', 'under', '2026-01-07 20:24:39'),
(61, 16, '/images/Nike_In-Season_TR_14_On.avif', 'on', '2026-01-07 20:24:39'),
(62, 16, '/images/Nike_In-Season_TR_14_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(63, 16, '/images/Nike_In-Season_TR_14_Side.avif', 'side', '2026-01-07 20:24:39'),
(64, 16, '/images/Nike_In-Season_TR_14_Under.avif', 'under', '2026-01-07 20:24:39'),
(65, 17, '/images/Nike_MC_Trainer_3_On.avif', 'on', '2026-01-07 20:24:39'),
(66, 17, '/images/Nike_MC_Trainer_3_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(67, 17, '/images/Nike_MC_Trainer_3_Side.avif', 'side', '2026-01-07 20:24:39'),
(68, 17, '/images/Nike_MC_Trainer_3_Under.avif', 'under', '2026-01-07 20:24:39'),
(69, 18, '/images/Nike_Maxfly_2_On.avif', 'on', '2026-01-07 20:24:39'),
(70, 18, '/images/Nike_Maxfly_2_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(71, 18, '/images/Nike_Maxfly_2_Side.avif', 'side', '2026-01-07 20:24:39'),
(72, 18, '/images/Nike_Maxfly_2_Under.avif', 'under', '2026-01-07 20:24:39'),
(73, 19, '/images/Nike_Mercurial_Vapor_16_Pro_On.avif', 'on', '2026-01-07 20:24:39'),
(74, 19, '/images/Nike_Mercurial_Vapor_16_Pro_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(75, 19, '/images/Nike_Mercurial_Vapor_16_Pro_Side.avif', 'side', '2026-01-07 20:24:39'),
(76, 19, '/images/Nike_Mercurial_Vapor_16_Pro_Under.avif', 'under', '2026-01-07 20:24:39'),
(77, 20, '/images/Nike_Metcon_10_On.avif', 'on', '2026-01-07 20:24:39'),
(78, 20, '/images/Nike_Metcon_10_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(79, 20, '/images/Nike_Metcon_10_Side.avif', 'side', '2026-01-07 20:24:39'),
(80, 20, '/images/Nike_Metcon_10_Under.avif', 'under', '2026-01-07 20:24:39'),
(81, 21, '/images/Nike_Pacific_On.avif', 'on', '2026-01-07 20:24:39'),
(82, 21, '/images/Nike_Pacific_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(83, 21, '/images/Nike_Pacific_Side.avif', 'side', '2026-01-07 20:24:39'),
(84, 21, '/images/Nike_Pacific_Under.avif', 'under', '2026-01-07 20:24:39'),
(85, 22, '/images/Nike_Phantom_6_High_Elite_EA_SPORTS_FC_On.avif', 'on', '2026-01-07 20:24:39'),
(86, 22, '/images/Nike_Phantom_6_High_Elite_EA_SPORTS_FC_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(87, 22, '/images/Nike_Phantom_6_High_Elite_EA_SPORTS_FC_Side.avif', 'side', '2026-01-07 20:24:39'),
(88, 22, '/images/Nike_Phantom_6_High_Elite_EA_SPORTS_FC_Under.avif', 'under', '2026-01-07 20:24:39'),
(89, 23, '/images/Nike_SB_Force_58_On.avif', 'on', '2026-01-07 20:24:39'),
(90, 23, '/images/Nike_SB_Force_58_Over_View.avif', 'overview', '2026-01-07 20:24:39'),
(91, 23, '/images/Nike_SB_Force_58_Side.avif', 'side', '2026-01-07 20:24:39'),
(92, 23, '/images/Nike_SB_Force_58_Under.avif', 'under', '2026-01-07 20:24:39'),
(93, 24, '/images/Nike_Terra_Manta_On.avif', 'on', '2026-01-07 20:24:39'),
(94, 24, '/images/Nike_Terra_Manta_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(95, 24, '/images/Nike_Terra_Manta_Side.avif', 'side', '2026-01-07 20:24:40'),
(96, 24, '/images/Nike_Terra_Manta_Under.avif', 'under', '2026-01-07 20:24:40'),
(97, 25, '/images/Nike_United_Mercurial_Vapor_16_Academy_On.avif', 'on', '2026-01-07 20:24:40'),
(98, 25, '/images/Nike_United_Mercurial_Vapor_16_Academy_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(99, 25, '/images/Nike_United_Mercurial_Vapor_16_Academy_Side.avif', 'side', '2026-01-07 20:24:40'),
(100, 25, '/images/Nike_United_Mercurial_Vapor_16_Academy_Under.avif', 'under', '2026-01-07 20:24:40'),
(101, 26, '/images/Nike_Vapor_Pro_3_On.avif', 'on', '2026-01-07 20:24:40'),
(102, 26, '/images/Nike_Vapor_Pro_3_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(103, 26, '/images/Nike_Vapor_Pro_3_Side.avif', 'side', '2026-01-07 20:24:40'),
(104, 26, '/images/Nike_Vapor_Pro_3_Under.avif', 'under', '2026-01-07 20:24:40'),
(105, 27, '/images/Nike_Vaporfly_4_Eliud_Kipchoge_On.avif', 'on', '2026-01-07 20:24:40'),
(106, 27, '/images/Nike_Vaporfly_4_Eliud_Kipchoge_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(107, 27, '/images/Nike_Vaporfly_4_Eliud_Kipchoge_Side.avif', 'side', '2026-01-07 20:24:40'),
(108, 27, '/images/Nike_Vaporfly_4_Eliud_Kipchoge_Under.avif', 'under', '2026-01-07 20:24:40'),
(109, 28, '/images/Nike_Vomero_Plus_On.avif', 'on', '2026-01-07 20:24:40'),
(110, 28, '/images/Nike_Vomero_Plus_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(111, 28, '/images/Nike_Vomero_Plus_Side.avif', 'side', '2026-01-07 20:24:40'),
(112, 28, '/images/Nike_Vomero_Plus_Under.avif', 'under', '2026-01-07 20:24:40'),
(113, 29, '/images/Nike_Vomero_Premium_On.avif', 'on', '2026-01-07 20:24:40'),
(114, 29, '/images/Nike_Vomero_Premium_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(115, 29, '/images/Nike_Vomero_Premium_Side.avif', 'side', '2026-01-07 20:24:40'),
(116, 29, '/images/Nike_Vomero_Premium_Under.avif', 'under', '2026-01-07 20:24:40'),
(117, 30, '/images/Nike_Zoom_Fly_6_On.avif', 'on', '2026-01-07 20:24:40'),
(118, 30, '/images/Nike_Zoom_Fly_6_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(119, 30, '/images/Nike_Zoom_Fly_6_Side.avif', 'side', '2026-01-07 20:24:40'),
(120, 30, '/images/Nike_Zoom_Fly_6_Under.avif', 'under', '2026-01-07 20:24:40'),
(121, 31, '/images/Nike_Zoom_GP_Challenge_1.5_PRM_On.avif', 'on', '2026-01-07 20:24:40'),
(122, 31, '/images/Nike_Zoom_GP_Challenge_1.5_PRM_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(123, 31, '/images/Nike_Zoom_GP_Challenge_1.5_PRM_Side.avif', 'side', '2026-01-07 20:24:40'),
(124, 31, '/images/Nike_Zoom_GP_Challenge_1.5_PRM_Under.avif', 'under', '2026-01-07 20:24:40'),
(125, 32, '/images/Nike_Zoom_Rival_Fly_4_On.avif', 'on', '2026-01-07 20:24:40'),
(126, 32, '/images/Nike_Zoom_Rival_Fly_4_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(127, 32, '/images/Nike_Zoom_Rival_Fly_4_Side.avif', 'side', '2026-01-07 20:24:40'),
(128, 32, '/images/Nike_Zoom_Rival_Fly_4_Under.avif', 'under', '2026-01-07 20:24:40'),
(129, 33, '/images/NikeCourt_Lite_4_On.avif', 'on', '2026-01-07 20:24:40'),
(130, 33, '/images/NikeCourt_Lite_4_Over_View.avif', 'overview', '2026-01-07 20:24:40'),
(131, 33, '/images/NikeCourt_Lite_4_Side.avif', 'side', '2026-01-07 20:24:40'),
(132, 33, '/images/NikeCourt_Lite_4_Under.avif', 'under', '2026-01-07 20:24:41'),
(133, 34, '/images/Sabrina_3_EP_On.avif', 'on', '2026-01-07 20:24:41'),
(134, 34, '/images/Sabrina_3_EP_Over_View.avif', 'overview', '2026-01-07 20:24:41'),
(135, 34, '/images/Sabrina_3_EP_Side.avif', 'side', '2026-01-07 20:24:41'),
(136, 34, '/images/Sabrina_3_EP_Under.avif', 'under', '2026-01-07 20:24:41'),
(137, 35, '/images/Speedcat-OG-Unisex_On.avif', 'on', '2026-01-07 20:24:41'),
(138, 35, '/images/Speedcat-OG-Unisex_Over_View.avif', 'overview', '2026-01-07 20:24:41'),
(139, 35, '/images/Speedcat-OG-Unisex_Side.avif', 'side', '2026-01-07 20:24:42'),
(140, 35, '/images/Speedcat-OG-Unisex_Under.avif', 'under', '2026-01-07 20:24:42');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` varchar(10) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `schema_migrations`
--

CREATE TABLE `schema_migrations` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `schema_migrations`
--

INSERT INTO `schema_migrations` (`id`, `filename`, `applied_at`) VALUES
(1, '001_create_tables.sql', '2026-01-07 16:42:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `google_id` varchar(50) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `google_id`, `role`, `status`, `created_at`) VALUES
(1, 'Đào Duy Khánh', 'duykhanh@gmail.com', '$2y$12$CCoj8m07Auf5MwfM/T9oHeNfYI8sB3exbAaSp8jeThsXwdoRAeNFq', NULL, 'user', 1, '2026-01-08 01:18:50');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_slug` (`slug`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user_id` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_created_at` (`created_at`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order_id` (`order_id`),
  ADD KEY `idx_order_items_product_id` (`product_id`);

--
-- Chỉ mục cho bảng `order_tracking`
--
ALTER TABLE `order_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_tracking_order_id` (`order_id`),
  ADD KEY `idx_order_tracking_created_at` (`created_at`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_products_slug` (`slug`),
  ADD KEY `idx_products_category_id` (`category_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_images_product_id` (`product_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_product_variants_product_size` (`product_id`,`size`);

--
-- Chỉ mục cho bảng `schema_migrations`
--
ALTER TABLE `schema_migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD UNIQUE KEY `uq_users_google_id` (`google_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_tracking`
--
ALTER TABLE `order_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `schema_migrations`
--
ALTER TABLE `schema_migrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_tracking`
--
ALTER TABLE `order_tracking`
  ADD CONSTRAINT `fk_order_tracking_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
