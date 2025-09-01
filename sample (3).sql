-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2025 at 05:37 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sample`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profile_picture` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `username`, `password`, `registration_date`, `profile_picture`) VALUES
(1, 'Fins', 'admin@gmail.com', '$2y$10$miXWYjDKArm0xZPvT.FMX.i8qkXRLfmzz3cSizgHL0uEjWPYbo.Hy', '2024-12-18 13:56:35', 'admin_profiles/6762d4932aae4_1734530195.png'),
(5, 'admin2', 'sanchai@gmail.com', '$2y$10$1l0UPMMjTNEVLiihd0nP9ezJ2WKOxwHPSav/R7ilK0fLwWdl2/CXC', '2024-08-29 04:59:17', 'admin_profiles/5.png'),
(6, 'SYNYX', 'delapazsai06@gmail.com', '$2y$10$RvMME2osyRqeZBuJN99hYONWCeuyZ9kv6Xmtuym4clfd2xdwCbr76', '2025-01-09 14:24:39', '');

-- --------------------------------------------------------

--
-- Table structure for table `archived_products`
--

CREATE TABLE `archived_products` (
  `archive_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `deleted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `auctions`
--

CREATE TABLE `auctions` (
  `auctions_id` int(11) NOT NULL,
  `fish_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `starting_price` int(100) NOT NULL,
  `start_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `end_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `picture` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `winner_notified` tinyint(1) DEFAULT 0,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auctions`
--

INSERT INTO `auctions` (`auctions_id`, `fish_name`, `description`, `starting_price`, `start_date`, `end_date`, `picture`, `username`, `winner_notified`, `status`) VALUES
(92, 'guppy', 'sdad', 1500, '2025-01-14 15:41:15', '2025-01-14 15:41:15', '6784cf9537dab.jpg', '', 0, 'ended'),
(93, 'ewrwedwed', 'sdfsd', 150, '2025-01-13 08:34:12', '2025-01-13 08:34:12', '6784cfed15b75.jpg', '', 1, 'completed'),
(94, 'sdf', 'sdf', 150, '2025-01-13 13:08:08', '2025-01-13 13:08:08', '67851010d8530.png', '', 1, 'completed'),
(95, 'asd', 'd', 140, '2025-01-13 13:10:08', '2025-01-13 13:10:08', '678510a14c876.jpg', '', 1, 'completed'),
(96, 'guppy', 'sada', 150, '2025-01-13 18:38:04', '2025-01-13 18:38:04', '67855d6b9b542.jpg', '', 1, 'completed'),
(99, 'jsdasa', 'sdad', 1500, '2025-01-14 06:26:00', '2025-01-21 06:26:00', '6786038e706dd.jpg', '', 0, 'active'),
(100, 'sdfsd', 'sdfsdf', 1500, '2025-01-14 13:48:43', '2025-01-14 13:48:43', '678603ea73382.jpg', '', 0, 'ended'),
(101, 'afsdfsd', 'fsdf', 1500, '2025-01-14 06:29:06', '2025-01-14 06:29:06', '67860409d8ee5.png', '', 1, 'completed'),
(102, 'hjghj', 'ghjg', 150, '2025-01-14 16:15:00', '2025-01-21 16:15:00', '67868db062cb0.png', '', 0, 'active'),
(103, 'ads', 'dfhdsf', 150, '2025-01-15 00:42:52', '2025-01-15 00:42:52', '6787043acf1d7.jpg', '', 1, 'completed'),
(104, 'saa', 'saas', 150, '2025-01-15 00:50:32', '2025-01-15 00:50:32', '6787060fcb41b.jpg', '', 1, 'completed'),
(105, 'mdc', 'sm', 150, '2025-01-15 00:55:05', '2025-01-15 00:55:05', '678707351be46.png', '', 1, 'completed'),
(106, 'mm', 'mm', 140, '2025-01-15 01:05:02', '2025-01-15 01:05:02', '678709a568848.jpg', '', 1, 'completed'),
(107, 'cc', 'cc', 150, '2025-01-15 01:14:05', '2025-01-15 01:14:05', '67870bb429a30.png', '', 1, 'completed'),
(108, 'guppys', 'dd', 150, '2025-01-15 01:20:14', '2025-01-15 01:20:14', '67870d1d7ceb8.png', '', 1, 'completed'),
(109, 'ggg', 'gg', 150, '2025-01-15 01:29:50', '2025-01-15 01:29:50', '67870ec56c448.jpg', '', 1, 'completed'),
(110, 'mmf', 'mils', 150, '2025-01-15 01:33:09', '2025-01-15 01:33:09', '67871013718be.png', '', 1, 'completed'),
(111, 'flower', 'sdfsd', 1500, '2025-01-15 01:48:00', '2025-01-22 01:48:00', '6787140b560c9.png', '', 0, 'active'),
(112, 'fdsfdfg', 'sdfds', 150, '2025-01-15 01:51:06', '2025-01-15 01:51:06', '6787144f5cbb5.png', '', 1, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE `awards` (
  `award_id` int(11) NOT NULL,
  `showcase_id` int(11) NOT NULL,
  `tank_id` int(11) NOT NULL,
  `award_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `bid_id` int(11) NOT NULL,
  `auctions_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amount` int(11) NOT NULL,
  `bid_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `end_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `bid_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`bid_id`, `auctions_id`, `user_id`, `bid_amount`, `bid_date`, `end_time`, `bid_time`) VALUES
(1, 57, 11, 135, '2024-12-05 14:07:09', '2024-12-05 14:07:09', '2024-12-05 14:07:09'),
(2, 57, 11, 180, '2024-12-05 14:07:21', '2024-12-05 14:07:21', '2024-12-05 14:07:21'),
(3, 58, 11, 231, '2024-12-05 14:47:03', '2024-12-05 14:47:03', '2024-12-05 14:47:03'),
(4, 59, 11, 1001, '2024-12-05 14:59:02', '2024-12-05 14:59:02', '2024-12-05 14:59:02'),
(5, 60, 11, 1501, '2024-12-05 15:04:15', '2024-12-05 15:04:15', '2024-12-05 15:04:15'),
(6, 61, 11, 101, '2024-12-05 15:14:47', '2024-12-05 15:14:47', '2024-12-05 15:14:47'),
(7, 61, 11, 110, '2024-12-05 15:14:55', '2024-12-05 15:14:55', '2024-12-05 15:14:55'),
(8, 63, 11, 141, '2024-12-06 11:48:44', '2024-12-06 11:48:44', '2024-12-06 11:48:44'),
(9, 64, 11, 141, '2024-12-06 11:51:08', '2024-12-06 11:51:08', '2024-12-06 11:51:08'),
(10, 64, 11, 149, '2024-12-06 11:51:13', '2024-12-06 11:51:13', '2024-12-06 11:51:13'),
(11, 65, 11, 121, '2024-12-06 12:06:10', '2024-12-06 12:06:10', '2024-12-06 12:06:10'),
(12, 66, 11, 151, '2024-12-06 12:16:18', '2024-12-06 12:16:18', '2024-12-06 12:16:18'),
(13, 67, 11, 131, '2024-12-06 12:19:32', '2024-12-06 12:19:32', '2024-12-06 12:19:32'),
(14, 68, 11, 131, '2024-12-06 12:23:54', '2024-12-06 12:23:54', '2024-12-06 12:23:54'),
(15, 68, 11, 132, '2024-12-06 12:28:20', '2024-12-06 12:28:20', '2024-12-06 12:28:20'),
(16, 68, 11, 134, '2024-12-06 12:29:26', '2024-12-06 12:29:26', '2024-12-06 12:29:26'),
(17, 70, 11, 131, '2024-12-06 12:30:10', '2024-12-06 12:30:10', '2024-12-06 12:30:10'),
(18, 70, 11, 139, '2024-12-06 12:30:14', '2024-12-06 12:30:14', '2024-12-06 12:30:14'),
(19, 71, 11, 141, '2024-12-06 13:00:21', '2024-12-06 13:00:21', '2024-12-06 13:00:21'),
(20, 72, 11, 131, '2024-12-06 14:35:01', '2024-12-06 14:35:01', '2024-12-06 14:35:01'),
(21, 72, 11, 135, '2024-12-06 14:35:06', '2024-12-06 14:35:06', '2024-12-06 14:35:06'),
(22, 73, 11, 121, '2024-12-06 14:50:19', '2024-12-06 14:50:19', '2024-12-06 14:50:19'),
(23, 74, 11, 141, '2024-12-07 03:21:48', '2024-12-07 03:21:48', '2024-12-07 03:21:48'),
(24, 75, 11, 121, '2024-12-07 03:51:32', '2024-12-07 03:51:32', '2024-12-07 03:51:32'),
(25, 75, 11, 125, '2024-12-07 03:51:36', '2024-12-07 03:51:36', '2024-12-07 03:51:36'),
(26, 76, 11, 121, '2024-12-07 04:11:10', '2024-12-07 04:11:10', '2024-12-07 04:11:10'),
(27, 76, 11, 126, '2024-12-07 04:11:16', '2024-12-07 04:11:16', '2024-12-07 04:11:16'),
(28, 77, 11, 131, '2024-12-07 04:25:03', '2024-12-07 04:25:03', '2024-12-07 04:25:03'),
(29, 78, 11, 131, '2024-12-07 04:26:47', '2024-12-07 04:26:47', '2024-12-07 04:26:47'),
(30, 79, 11, 141, '2024-12-07 07:47:48', '2024-12-07 07:47:48', '2024-12-07 07:47:48'),
(31, 80, 11, 121, '2024-12-07 07:57:38', '2024-12-07 07:57:38', '2024-12-07 07:57:38'),
(32, 81, 11, 131, '2024-12-07 08:01:31', '2024-12-07 08:01:31', '2024-12-07 08:01:31'),
(33, 82, 11, 131, '2024-12-07 08:09:30', '2024-12-07 08:09:30', '2024-12-07 08:09:30'),
(34, 83, 11, 131, '2024-12-07 13:45:32', '2024-12-07 13:45:32', '2024-12-07 13:45:32'),
(35, 84, 11, 131, '2024-12-07 13:46:36', '2024-12-07 13:46:36', '2024-12-07 13:46:36'),
(36, 85, 11, 131, '2024-12-07 13:52:38', '2024-12-07 13:52:38', '2024-12-07 13:52:38'),
(37, 86, 11, 131, '2024-12-07 14:00:06', '2024-12-07 14:00:06', '2024-12-07 14:00:06'),
(38, 87, 11, 131, '2024-12-07 14:04:50', '2024-12-07 14:04:50', '2024-12-07 14:04:50'),
(39, 88, 11, 121, '2024-12-07 14:09:21', '2024-12-07 14:09:21', '2024-12-07 14:09:21'),
(40, 89, 11, 131, '2024-12-07 14:22:29', '2024-12-07 14:22:29', '2024-12-07 14:22:29'),
(41, 90, 11, 121, '2024-12-07 14:49:41', '2024-12-07 14:49:41', '2024-12-07 14:49:41'),
(42, 91, 11, 151, '2025-01-06 14:26:48', '2025-01-06 14:26:48', '2025-01-06 14:26:48'),
(43, 92, 11, 1501, '2025-01-13 08:32:46', '2025-01-13 08:32:46', '2025-01-13 08:32:46'),
(44, 93, 11, 151, '2025-01-13 08:33:56', '2025-01-13 08:33:56', '2025-01-13 08:33:56'),
(45, 94, 11, 151, '2025-01-13 13:07:38', '2025-01-13 13:07:38', '2025-01-13 13:07:38'),
(46, 95, 11, 141, '2025-01-13 13:09:59', '2025-01-13 13:09:59', '2025-01-13 13:09:59'),
(47, 92, 11, 1502, '2025-01-13 14:52:28', '2025-01-13 14:52:28', '2025-01-13 14:52:28'),
(48, 96, 11, 151, '2025-01-13 18:37:41', '2025-01-13 18:37:41', '2025-01-13 18:37:41'),
(49, 99, 11, 1530, '2025-01-14 06:26:52', '2025-01-14 06:26:52', '2025-01-14 06:26:52'),
(50, 101, 11, 1590, '2025-01-14 06:28:34', '2025-01-14 06:28:34', '2025-01-14 06:28:34'),
(51, 99, 11, 1531, '2025-01-14 09:54:13', '2025-01-14 09:54:13', '2025-01-14 09:54:13'),
(52, 102, 11, 160, '2025-01-14 16:16:11', '2025-01-14 16:16:11', '2025-01-14 16:16:11'),
(53, 103, 11, 151, '2025-01-15 00:41:40', '2025-01-15 00:41:40', '2025-01-15 00:41:40'),
(54, 104, 11, 151, '2025-01-15 00:49:28', '2025-01-15 00:49:28', '2025-01-15 00:49:28'),
(55, 105, 11, 151, '2025-01-15 00:54:24', '2025-01-15 00:54:24', '2025-01-15 00:54:24'),
(56, 106, 11, 141, '2025-01-15 01:04:44', '2025-01-15 01:04:44', '2025-01-15 01:04:44'),
(57, 107, 11, 151, '2025-01-15 01:13:34', '2025-01-15 01:13:34', '2025-01-15 01:13:34'),
(58, 108, 11, 151, '2025-01-15 01:19:36', '2025-01-15 01:19:36', '2025-01-15 01:19:36'),
(59, 109, 11, 151, '2025-01-15 01:26:37', '2025-01-15 01:26:37', '2025-01-15 01:26:37'),
(60, 110, 13, 151, '2025-01-15 01:32:23', '2025-01-15 01:32:23', '2025-01-15 01:32:23'),
(61, 111, 13, 1600, '2025-01-15 01:49:29', '2025-01-15 01:49:29', '2025-01-15 01:49:29'),
(62, 112, 13, 151, '2025-01-15 01:50:16', '2025-01-15 01:50:16', '2025-01-15 01:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `bid_payment`
--

CREATE TABLE `bid_payment` (
  `payment_id` int(11) NOT NULL,
  `auctions_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amount` decimal(10,2) NOT NULL,
  `proof_of_payment` varchar(255) NOT NULL,
  `delivery_method` enum('pickup','delivery') NOT NULL,
  `delivery_address` text DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','accepted','denied') NOT NULL DEFAULT 'pending',
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `estimated_delivery_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bid_payment`
--

INSERT INTO `bid_payment` (`payment_id`, `auctions_id`, `user_id`, `bid_amount`, `proof_of_payment`, `delivery_method`, `delivery_address`, `payment_date`, `status`, `delivery_fee`, `estimated_delivery_date`) VALUES
(3, 93, 11, '151.00', 'payment_1736757275_15.png', 'delivery', 'heaven', '2025-01-13 08:34:35', 'accepted', '200.00', '2025-01-20'),
(4, 94, 11, '151.00', 'payment_1736773727_16.png', 'pickup', '', '2025-01-13 13:08:47', 'accepted', '0.00', NULL),
(5, 95, 11, '141.00', 'payment_1736773833_17.png', 'delivery', 'heaven', '2025-01-13 13:10:33', 'accepted', '200.00', '2025-01-20'),
(6, 96, 11, '151.00', 'payment_1736793498_18.png', 'delivery', 'heaven', '2025-01-13 18:38:18', 'accepted', '200.00', '2025-01-20'),
(7, 101, 11, '1590.00', 'payment_1736836170_19.png', 'delivery', 'heaven', '2025-01-14 06:29:30', 'accepted', '200.00', '2025-01-21'),
(8, 103, 11, '151.00', 'payment_1736901805_20.jpg', 'delivery', 'heaven', '2025-01-15 00:43:25', '', '200.00', '2025-01-22'),
(9, 104, 11, '151.00', 'payment_1736902246_21.png', 'pickup', '', '2025-01-15 00:50:46', '', '0.00', NULL),
(10, 105, 11, '151.00', 'payment_1736902523_22.png', 'pickup', '', '2025-01-15 00:55:23', '', '0.00', NULL),
(11, 106, 11, '141.00', 'payment_1736903113_23.png', 'pickup', '', '2025-01-15 01:05:13', '', '0.00', NULL),
(12, 107, 11, '151.00', 'payment_1736903659_24.png', 'pickup', '', '2025-01-15 01:14:19', '', '0.00', NULL),
(13, 108, 11, '151.00', 'payment_1736904025_25.png', 'pickup', '', '2025-01-15 01:20:25', '', '0.00', NULL),
(14, 112, 13, '151.00', 'payment_1736905900_31.jpg', 'delivery', 'heaven', '2025-01-15 01:51:40', 'accepted', '200.00', '2025-01-22');

-- --------------------------------------------------------

--
-- Table structure for table `bid_payment_notifications`
--

CREATE TABLE `bid_payment_notifications` (
  `bid_notif_id` int(11) NOT NULL,
  `auctions_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `bid_amount` decimal(10,2) NOT NULL,
  `notification_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bid_payment_notifications`
--

INSERT INTO `bid_payment_notifications` (`bid_notif_id`, `auctions_id`, `user_id`, `payment_id`, `message`, `created_at`, `is_read`, `bid_amount`, `notification_type`) VALUES
(5, 93, 11, 3, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 93.', '2025-01-13 16:34:35', 1, '151.00', 'payment_confirmation'),
(6, 93, 11, 3, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 93.', '2025-01-13 16:34:35', 1, '151.00', 'payment_confirmation'),
(7, 94, 11, 4, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 94.', '2025-01-13 21:08:47', 1, '151.00', 'payment_confirmation'),
(8, 94, 11, 4, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 94.', '2025-01-13 21:08:47', 1, '151.00', 'payment_confirmation'),
(9, 95, 11, 5, 'Mercy Flojemon has successfully submitted the payment of ₱141.00 for auction ID: 95.', '2025-01-13 21:10:33', 1, '141.00', 'payment_confirmation'),
(10, 95, 11, 5, 'Mercy Flojemon has successfully submitted the payment of ₱141.00 for auction ID: 95.', '2025-01-13 21:10:33', 1, '141.00', 'payment_confirmation'),
(11, 96, 11, 6, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 96.', '2025-01-14 02:38:18', 1, '151.00', 'payment_confirmation'),
(12, 96, 11, 6, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 96.', '2025-01-14 02:38:18', 1, '151.00', 'payment_confirmation'),
(13, 101, 11, 7, 'Mercy Flojemon has successfully submitted the payment of ₱1,590.00 for auction ID: 101.', '2025-01-14 14:29:30', 1, '1590.00', 'payment_confirmation'),
(14, 101, 11, 7, 'Mercy Flojemon has successfully submitted the payment of ₱1,590.00 for auction ID: 101.', '2025-01-14 14:29:30', 1, '1590.00', 'payment_confirmation'),
(15, 103, 11, 8, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 103.', '2025-01-15 08:43:25', 1, '151.00', 'payment_confirmation'),
(16, 103, 11, 8, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 103.', '2025-01-15 08:43:25', 1, '151.00', 'payment_confirmation'),
(17, 104, 11, 9, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 104.', '2025-01-15 08:50:46', 1, '151.00', 'payment_confirmation'),
(18, 104, 11, 9, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 104.', '2025-01-15 08:50:46', 1, '151.00', 'payment_confirmation'),
(19, 105, 11, 10, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 105.', '2025-01-15 08:55:23', 1, '151.00', 'payment_confirmation'),
(20, 105, 11, 10, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 105.', '2025-01-15 08:55:23', 1, '151.00', 'payment_confirmation'),
(21, 106, 11, 11, 'Mercy Flojemon has successfully submitted the payment of ₱141.00 for auction ID: 106.', '2025-01-15 09:05:13', 1, '141.00', 'payment_confirmation'),
(22, 106, 11, 11, 'Mercy Flojemon has successfully submitted the payment of ₱141.00 for auction ID: 106.', '2025-01-15 09:05:13', 1, '141.00', 'payment_confirmation'),
(23, 107, 11, 12, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 107.', '2025-01-15 09:14:19', 1, '151.00', 'payment_confirmation'),
(24, 107, 11, 12, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 107.', '2025-01-15 09:14:19', 1, '151.00', 'payment_confirmation'),
(25, 108, 11, 13, 'Mercy Flojemon has successfully submitted the payment of ₱151.00 for auction ID: 108.', '2025-01-15 09:20:25', 1, '151.00', 'payment_confirmation'),
(26, 112, 13, 14, 'Justine Gadiane has successfully submitted the payment of ₱151.00 for auction ID: 112.', '2025-01-15 09:51:40', 1, '151.00', 'payment_confirmation');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `product_id`, `quantity`, `user_id`, `product_name`, `price`, `total_price`) VALUES
(118, 1, 1, 14, 'Small Guppy Tank', '500.00', '500.00'),
(120, 1, 1, 14, 'Small Guppy Tank', '500.00', '500.00');

-- --------------------------------------------------------

--
-- Table structure for table `cat`
--

CREATE TABLE `cat` (
  `id_cat` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `tank_category` varchar(255) NOT NULL,
  `tank_id` int(11) NOT NULL,
  `tank_size` varchar(100) NOT NULL,
  `phone_number` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cat`
--

INSERT INTO `cat` (`id_cat`, `registration_id`, `name`, `tank_category`, `tank_id`, `tank_size`, `phone_number`) VALUES
(1, 2, 'sai sai1', 'Guppy', 1, 'S', '09205236422'),
(2, 3, 'sai sai12', 'Guppy', 2, 'M', '09205236422'),
(4, 4, 'Justine', 'Flowerhorn', 6, 'S', '09197639801'),
(5, 19, 'try', 'Guppy', 3, 'M', '09205236422'),
(6, 20, 'sanchai', 'Guppy', 11, 'S', '09205236422'),
(7, 23, 'Mercy Flojemon', 'Flowerhorn', 7, 'S', '09205236422'),
(8, 24, 'Mercy Flojemon', 'Flowerhorn', 8, 'M', '09205236422'),
(9, 25, 'Justine Gadiane', 'Flowerhorn', 9, 'L', '09197639801');

-- --------------------------------------------------------

--
-- Table structure for table `category_awards`
--

CREATE TABLE `category_awards` (
  `award_id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `award_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category_awards`
--

INSERT INTO `category_awards` (`award_id`, `category`, `award_name`) VALUES
(1, 'Guppy', 'Champion'),
(2, 'Guppy', '1st Place'),
(3, 'Guppy', '2nd Place'),
(4, 'Guppy', '3rd Place'),
(5, 'Guppy', 'Longest Fins'),
(6, 'Guppy', 'Best in tail'),
(7, 'Guppy', 'Best in show'),
(8, 'Guppy', 'Best Guppy Fish'),
(9, 'Guppy', 'Most Unique Color'),
(10, 'Flowerhorn', '1st Place'),
(11, 'Flowerhorn', '2nd Place'),
(12, 'Flowerhorn', '3rd Place'),
(13, 'Flowerhorn', 'Best in Show'),
(14, 'Flowerhorn', 'Best in Kok'),
(15, 'Flowerhorn', 'Best Flowerhorn'),
(16, 'Flowerhorn', 'Most Unique Color');

-- --------------------------------------------------------

--
-- Table structure for table `flowerhorn_tanks`
--

CREATE TABLE `flowerhorn_tanks` (
  `flowerhorn_id` int(11) NOT NULL,
  `tank_size` varchar(20) NOT NULL,
  `tank_category` varchar(100) NOT NULL,
  `tank_number` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `flowerhorn_tanks`
--

INSERT INTO `flowerhorn_tanks` (`flowerhorn_id`, `tank_size`, `tank_category`, `tank_number`, `quantity`, `registration_id`) VALUES
(1, 'S', 'Flowerhorn', 1, 5, 0),
(2, 'S', 'Flowerhorn', 1, 5, 0),
(3, 'M', 'Flowerhorn', 2, 5, 0),
(4, 'M', 'Flowerhorn', 2, 5, 0),
(5, 'L', 'Flowerhorn', 5, 5, 0),
(6, 'L', 'Flowerhorn', 5, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `guppy_tanks`
--

CREATE TABLE `guppy_tanks` (
  `guppy_id` int(11) NOT NULL,
  `tank_size` varchar(100) NOT NULL,
  `tank_category` varchar(100) NOT NULL,
  `tank_number` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `guppy_tanks`
--

INSERT INTO `guppy_tanks` (`guppy_id`, `tank_size`, `tank_category`, `tank_number`, `quantity`, `registration_id`) VALUES
(1, 'S', 'Guppy', 1, 5, 0),
(2, 'S', 'Guppy', 2, 5, 0),
(3, 'M', 'Guppy', 3, 5, 0),
(4, 'M', 'Guppy', 3, 5, 0),
(5, 'L', 'Guppy', 4, 5, 0),
(6, 'L', 'Guppy', 4, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `login_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_time` datetime NOT NULL,
  `duration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`login_id`, `user_id`, `login_time`, `duration`) VALUES
(1, 11, '2024-11-18 20:38:47', 0),
(2, 11, '2024-11-18 20:38:52', 0),
(3, 11, '2024-11-18 20:38:53', 0),
(4, 11, '2024-11-18 20:38:54', 0),
(5, 11, '2024-11-18 20:41:58', 0),
(6, 11, '2024-11-18 20:42:04', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `auctions_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bid_amount` decimal(10,2) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` varchar(20) DEFAULT 'bid',
  `showcase_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `auctions_id`, `user_id`, `bid_amount`, `message`, `created_at`, `is_read`, `notification_type`, `showcase_id`) VALUES
(158, 91, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-06 14:26:48', 1, 'admin_bid', NULL),
(159, 92, 11, '1501.00', 'Mercy Flojemon placed a bid of ₱1,501.00', '2025-01-13 08:32:46', 1, 'admin_bid', NULL),
(160, 93, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-13 08:33:56', 1, 'admin_bid', NULL),
(161, 94, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-13 13:07:38', 1, 'admin_bid', NULL),
(162, 95, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2025-01-13 13:09:59', 1, 'admin_bid', NULL),
(163, 92, 11, '1502.00', 'Mercy Flojemon placed a bid of ₱1,502.00', '2025-01-13 14:52:28', 1, 'admin_bid', NULL),
(164, 96, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-13 18:37:41', 1, 'admin_bid', NULL),
(165, 99, 11, '1530.00', 'Mercy Flojemon placed a bid of ₱1,530.00', '2025-01-14 06:26:52', 1, 'admin_bid', NULL),
(166, 101, 11, '1590.00', 'Mercy Flojemon placed a bid of ₱1,590.00', '2025-01-14 06:28:34', 1, 'admin_bid', NULL),
(167, 99, 11, '1531.00', 'Mercy Flojemon placed a bid of ₱1,531.00', '2025-01-14 09:54:13', 1, 'admin_bid', NULL),
(168, 102, 11, '160.00', 'Mercy Flojemon placed a bid of ₱160.00', '2025-01-14 16:16:11', 1, 'admin_bid', NULL),
(169, 103, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 00:41:40', 1, 'admin_bid', NULL),
(170, 104, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 00:49:28', 1, 'admin_bid', NULL),
(171, 105, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 00:54:24', 1, 'admin_bid', NULL),
(172, 106, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2025-01-15 01:04:44', 1, 'admin_bid', NULL),
(173, 107, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 01:13:34', 1, 'admin_bid', NULL),
(174, 108, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 01:19:36', 1, 'admin_bid', NULL),
(175, 109, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2025-01-15 01:26:37', 1, 'admin_bid', NULL),
(176, 110, 13, '151.00', 'Justine Gadiane placed a bid of ₱151.00', '2025-01-15 01:32:23', 1, 'admin_bid', NULL),
(177, 111, 13, '1600.00', 'Justine Gadiane placed a bid of ₱1,600.00', '2025-01-15 01:49:29', 1, 'admin_bid', NULL),
(178, 112, 13, '151.00', 'Justine Gadiane placed a bid of ₱151.00', '2025-01-15 01:50:16', 1, 'admin_bid', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` date NOT NULL DEFAULT current_timestamp(),
  `delivery_address` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'Pending',
  `username` varchar(100) NOT NULL,
  `proof_of_delivery` varchar(100) NOT NULL,
  `order_received` tinyint(1) DEFAULT 0,
  `payment_method` varchar(100) NOT NULL,
  `processed` tinyint(1) DEFAULT 0,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `product_name`, `quantity`, `price`, `total_price`, `order_date`, `delivery_address`, `status`, `username`, `proof_of_delivery`, `order_received`, `payment_method`, `processed`, `image`) VALUES
(1, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2024-12-14', 'east homes 6 1', 'Received', '', 'proof_of_delivery/ng.jpg', 0, 'COD', 0, ''),
(2, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2024-12-14', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/anime-eyes-vision-fire-pop-culture-logo-design-vector.jpg', 1, 'COD', 0, ''),
(3, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2024-12-14', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(4, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2024-12-14', 'east homes 6 1', 'Received', '', 'proof_of_delivery/Code.png', 0, 'COD', 0, ''),
(5, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2024-12-14', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(6, 14, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-02', '', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(7, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(8, 11, 5, 'Moss tree', 1, '1120.00', '1120.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(9, 11, 3, 'Flourite Dark 5g', 1, '1600.00', '1600.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/converse.png', 1, 'COD', 0, ''),
(10, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-03', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(11, 11, 0, '', 0, '0.00', '0.00', '2025-01-03', 'east homes 6 1', 'Pending', '', '', 0, 'COD', 0, ''),
(12, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-03', 'east homes 6 1', 'Received', '', 'proof_of_delivery/eyess.png', 0, 'COD', 0, ''),
(13, 11, 5, 'Moss tree', 1, '1120.00', '1120.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/adidas.png', 0, 'COD', 0, ''),
(14, 11, 3, 'Flourite Dark 5g', 1, '1600.00', '1600.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/Dropset_3_Shoes_Blue_IH8362_HM1.png', 0, 'COD', 0, ''),
(15, 11, 5, 'Moss tree', 1, '1120.00', '1120.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/2nd.png', 1, 'COD', 0, ''),
(16, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-03', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/Aquatic.jpg', 0, 'COD', 0, ''),
(17, 14, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-04', '', 'Delivered', '', 'proof_of_delivery/dfd (w reminders).png', 0, 'COD', 0, ''),
(18, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-05', '', 'Delivered', '', 'proof_of_delivery/1st.png', 1, '', 0, ''),
(19, 11, 1, 'Small Guppy Tank', 2, '500.00', '1000.00', '2025-01-05', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/avatar-04.jpg', 0, 'COD', 0, ''),
(20, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/5th.png', 0, 'COD', 0, ''),
(21, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/att.gKol9S__IKvOFvAH29NEXeb1l0ida2cFzJLuM35rJf4.jpg', 1, 'COD', 0, ''),
(22, 11, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/66c5fce32b3c0_1724251363.png', 1, 'COD', 0, ''),
(23, 11, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/subs.jpg', 1, 'COD', 0, ''),
(24, 11, 5, 'Moss tree', 1, '1120.00', '1120.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', '', 0, 'COD', 0, ''),
(25, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/gcashr.png', 0, 'COD', 0, ''),
(26, 11, 3, 'Flourite Dark 5g', 1, '1600.00', '1600.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', '', 0, 'COD', 0, ''),
(27, 11, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-06', 'east homes 6 1', 'Delivered', '', '', 1, 'COD', 0, ''),
(28, 11, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-07', 'east homes 6 1', 'Delivered', '', '', 1, 'COD', 0, ''),
(29, 11, 3, 'Flourite Dark 5g', 1, '1600.00', '1600.00', '2025-01-13', 'east homes 6 1', 'Delivered', '', '', 1, 'COD', 0, ''),
(30, 11, 5, 'Moss tree', 1, '1120.00', '1120.00', '2025-01-13', 'east homes 6 1', 'Delivered', '', 'proof_of_delivery/logo1.png', 1, 'COD', 0, ''),
(31, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-13', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(32, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(33, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(34, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(35, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(36, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(37, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(38, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(39, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(40, 13, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'heaven', 'Pending', '', '', 0, 'COD', 0, ''),
(41, 11, 1, 'Small Guppy Tank', 1, '500.00', '500.00', '2025-01-14', 'east homes 6 1', 'Pending', '', '', 0, 'COD', 0, ''),
(42, 11, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-14', 'east homes 6 1', 'Pending', '', '', 0, 'COD', 0, ''),
(43, 11, 1, 'Small Guppy Tank', 1, '550.00', '550.00', '2025-01-14', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(44, 11, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2025-01-15', 'east homes 6 1', 'Cancelled', '', '', 0, 'COD', 0, ''),
(45, 13, 2, 'Guppy Tank Big', 1, '950.00', '950.00', '2025-01-15', 'heaven', 'Cancelled', '', '', 0, 'COD', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_notif`
--

CREATE TABLE `order_status_notif` (
  `notif_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `notification` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` varchar(50) NOT NULL DEFAULT 'order_status'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_status_notif`
--

INSERT INTO `order_status_notif` (`notif_id`, `user_id`, `order_id`, `notification`, `created_at`, `is_read`, `notification_type`) VALUES
(8, 11, 23, 'Your order ID 23 has been marked as Delivered.', '2025-01-06 12:47:45', 1, 'order_status'),
(9, 11, 24, 'Your order ID 24 has been marked as Delivered.', '2025-01-06 14:25:34', 1, 'order_status'),
(10, 11, 25, 'Your order ID 25 has been marked as Delivered.', '2025-01-06 14:56:39', 1, 'order_status'),
(11, 11, 26, 'Your order ID 26 has been marked as Delivered.', '2025-01-06 15:17:31', 1, 'order_status'),
(12, 11, 27, 'Your order ID 27 has been marked as Delivered.', '2025-01-06 15:29:55', 1, 'order_status'),
(13, 11, 29, 'Your order ID 29 has been marked as Delivered.', '2025-01-13 02:48:54', 1, 'order_status'),
(14, 11, 30, 'Your order ID 30 has been marked as Delivered.', '2025-01-13 08:30:49', 1, 'order_status'),
(15, 11, 31, 'Your order ID 31 has been marked as Delivered.', '2025-01-13 13:21:55', 1, 'order_status'),
(16, 11, 31, 'Your order ID 31 has been marked as Delivered.', '2025-01-13 13:24:23', 1, 'order_status'),
(17, 11, 31, 'Your order ID 31 has been marked as Cancelled.', '2025-01-13 13:30:17', 1, 'order_status'),
(18, 11, 31, 'Your order ID 31 has been marked as Accepted.', '2025-01-13 13:30:38', 1, 'order_status'),
(19, 11, 31, 'Your order ID 31 has been marked as Cancelled.', '2025-01-13 13:31:30', 1, 'order_status'),
(20, 11, 28, 'Your order ID 28 has been marked as Accepted.', '2025-01-13 13:31:39', 1, 'order_status'),
(21, 11, 28, 'Your order ID 28 has been marked as Cancelled.', '2025-01-13 16:03:53', 1, 'order_status'),
(22, 11, 28, 'Your order ID 28 has been marked as Accepted.', '2025-01-13 16:04:05', 1, 'order_status'),
(23, 11, 28, 'Your order ID 28 has been marked as Cancelled.', '2025-01-13 16:04:17', 1, 'order_status'),
(24, 11, 28, 'Your order ID 28 has been marked as Accepted.', '2025-01-13 16:14:22', 1, 'order_status'),
(25, 11, 28, 'Your order ID 28 has been marked as Delivered.', '2025-01-13 16:15:49', 1, 'order_status'),
(26, 11, 33, 'Your order ID 33 has been marked as Cancelled.', '2025-01-13 16:23:21', 1, 'order_status'),
(27, 11, 34, 'Your order ID 34 has been marked as Cancelled.', '2025-01-13 16:27:54', 1, 'order_status'),
(28, 11, 39, 'Your order ID 39 has been marked as Cancelled.', '2025-01-13 17:08:58', 1, 'order_status'),
(29, 11, 44, 'Your order ID 44 has been marked as Accepted.', '2025-01-14 16:13:41', 1, 'order_status');

-- --------------------------------------------------------

--
-- Table structure for table `payment_notifications`
--

CREATE TABLE `payment_notifications` (
  `payment_notif_id` int(11) NOT NULL,
  `auctions_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bid_amount` decimal(10,2) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` varchar(50) DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment_notifications`
--

INSERT INTO `payment_notifications` (`payment_notif_id`, `auctions_id`, `user_id`, `bid_amount`, `message`, `created_at`, `is_read`, `notification_type`, `payment_id`) VALUES
(1, 73, 11, '121.00', 'Your payment of ₱121.00 for dsf has been accepted.', '2024-12-07 12:07:07', 0, 'payment_status', 32),
(2, 76, 11, '126.00', 'Your payment of ₱126.00 for tyyu has been accepted.', '2024-12-07 12:15:33', 1, 'payment_status', 34),
(3, 74, 11, '141.00', 'Your payment of ₱141.00 for bay has been denied.', '2024-12-07 12:18:40', 1, 'payment_status', 33),
(4, 78, 11, '131.00', 'Your payment of ₱131.00 for gfhhfjh has been accepted.', '2024-12-07 12:27:46', 1, 'payment_status', 35),
(5, 74, 11, '141.00', 'Your payment of ₱141.00 for bay has been accepted.', '2024-12-07 15:31:25', 1, 'payment_status', 33),
(6, 76, 11, '126.00', 'Your payment of ₱126.00 for tyyu has been denied.', '2024-12-07 15:35:43', 1, 'payment_status', 34),
(7, 76, 11, '126.00', 'Your payment of ₱126.00 for tyyu has been accepted.', '2024-12-07 15:41:06', 1, 'payment_status', 34),
(8, 76, 11, '126.00', 'Your payment of ₱126.00 for tyyu has been denied.', '2024-12-07 15:44:11', 1, 'payment_status', 34),
(9, 76, 11, '126.00', 'Your payment of ₱126.00 for tyyu has been accepted.', '2024-12-07 15:47:03', 1, 'payment_status', 34),
(10, 79, 11, '141.00', 'Your payment of ₱141.00 for gfhfgh has been accepted.', '2024-12-07 15:49:11', 1, 'payment_status', 36),
(11, 90, 11, '121.00', 'Your payment of ₱121.00 for lulj has been accepted.', '2024-12-07 22:51:35', 1, 'payment_status', 1),
(12, 90, 11, '121.00', 'Your payment of ₱121.00 for lulj has been denied.', '2024-12-10 21:23:16', 1, 'payment_status', 1),
(13, 90, 11, '121.00', 'Your payment of ₱121.00 for lulj has been accepted.', '2024-12-10 21:25:42', 1, 'payment_status', 1),
(14, 91, 11, '151.00', 'Your payment of ₱151.00 for dsf has been accepted.', '2025-01-06 22:29:57', 1, 'payment_status', 2),
(15, 93, 11, '151.00', 'Your payment of ₱151.00 for ewrwedwed has been accepted.', '2025-01-13 16:34:53', 1, 'payment_status', 3),
(16, 94, 11, '151.00', 'Your payment of ₱151.00 for sdf has been accepted.', '2025-01-13 21:09:09', 1, 'payment_status', 4),
(17, 95, 11, '141.00', 'Your payment of ₱141.00 for asd has been accepted.', '2025-01-13 21:10:42', 1, 'payment_status', 5),
(18, 96, 11, '151.00', 'Your payment of ₱151.00 for guppy has been accepted.', '2025-01-14 02:39:35', 1, 'payment_status', 6),
(19, 101, 11, '1590.00', 'Your payment of ₱1,590.00 for afsdfsd has been accepted.', '2025-01-14 14:29:48', 1, 'payment_status', 7),
(20, 112, 13, '151.00', 'Your payment of ₱151.00 for fdsfdfg has been accepted.', '2025-01-15 09:51:55', 1, 'payment_status', 14);

-- --------------------------------------------------------

--
-- Table structure for table `place_order_notif`
--

CREATE TABLE `place_order_notif` (
  `placeorder_notif_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notification_message` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `order_date` date NOT NULL DEFAULT current_timestamp(),
  `notification_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `place_order_notif`
--

INSERT INTO `place_order_notif` (`placeorder_notif_id`, `user_id`, `order_id`, `is_read`, `created_at`, `notification_message`, `product_name`, `quantity`, `total_price`, `payment_method`, `order_date`, `notification_type`) VALUES
(7, 11, 28, 2, '2024-12-12 07:25:54', '', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-12', ''),
(8, 11, 29, 2, '2024-12-12 07:32:47', 'User added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2024-12-12', ''),
(9, 11, 30, 2, '2024-12-13 15:39:03', ' added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2024-12-13', ''),
(10, 11, 31, 2, '2024-12-13 15:41:36', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2024-12-13', ''),
(11, 11, 32, 2, '2024-12-13 15:50:32', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2024-12-13', ''),
(12, 11, 33, 2, '2024-12-13 15:53:40', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-13', ''),
(13, 11, 34, 2, '2024-12-13 16:03:16', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', ''),
(14, 11, 35, 2, '2024-12-13 16:05:19', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', ''),
(15, 11, 37, 1, '2024-12-13 16:17:23', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(16, 11, 38, 1, '2024-12-13 16:25:06', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2024-12-14', 'order_notification'),
(17, 11, 39, 1, '2024-12-13 16:26:03', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(18, 11, 40, 1, '2024-12-13 16:27:11', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2024-12-14', 'order_notification'),
(19, 11, 41, 1, '2024-12-13 16:29:59', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2024-12-14', 'order_notification'),
(20, 11, 42, 1, '2024-12-13 16:31:35', 'Mercy Flojemon added an order for Tweeky Wood with quantity 2 via COD payment method', 'Tweeky Wood', 0, '2100.00', 'COD', '2024-12-14', 'order_notification'),
(21, 11, 1, 1, '2024-12-13 16:51:16', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(22, 11, 2, 1, '2024-12-13 17:05:36', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2024-12-14', 'order_notification'),
(23, 11, 3, 1, '2024-12-13 17:08:53', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(24, 11, 4, 1, '2024-12-13 17:10:45', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(25, 11, 5, 1, '2024-12-13 17:15:51', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(26, 11, 6, 1, '2024-12-13 17:18:55', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(27, 11, 7, 1, '2024-12-13 17:22:09', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(28, 11, 1, 1, '2024-12-13 17:27:26', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(29, 11, 2, 1, '2024-12-13 17:31:27', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(30, 11, 3, 1, '2024-12-13 17:39:24', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(31, 11, 4, 1, '2024-12-13 17:41:51', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(32, 11, 5, 1, '2024-12-13 17:48:42', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(33, 11, 6, 1, '2024-12-13 17:52:06', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(34, 11, 7, 1, '2024-12-13 17:55:49', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(35, 11, 1, 1, '2024-12-13 18:04:03', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(36, 11, 2, 1, '2024-12-13 18:04:09', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(37, 11, 3, 1, '2024-12-13 18:06:52', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(38, 11, 4, 1, '2024-12-13 18:11:59', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(39, 11, 5, 1, '2024-12-13 18:12:57', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(40, 11, 6, 1, '2024-12-13 18:19:56', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(41, 11, 7, 1, '2024-12-13 18:20:37', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(42, 11, 8, 1, '2024-12-13 18:28:31', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(43, 11, 9, 1, '2024-12-13 18:57:44', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(44, 11, 10, 1, '2024-12-13 18:59:08', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 2 via COD payment method', 'Guppy Tank Big', 0, '1900.00', 'COD', '2024-12-14', 'order_notification'),
(46, 11, 12, 1, '2024-12-13 19:07:37', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(47, 11, 13, 1, '2024-12-13 19:09:51', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2024-12-14', 'order_notification'),
(48, 11, 14, 1, '2024-12-13 19:10:31', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 2 via COD payment method', 'Guppy Tank Big', 0, '1900.00', 'COD', '2024-12-14', 'order_notification'),
(49, 11, 15, 1, '2024-12-14 08:03:21', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2024-12-14', 'order_notification'),
(50, 11, 16, 1, '2024-12-14 08:05:29', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 2 via COD payment method', 'Guppy Tank Big', 0, '1900.00', 'COD', '2024-12-14', 'order_notification'),
(51, 11, 17, 1, '2024-12-14 08:07:06', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(52, 11, 18, 1, '2024-12-14 08:10:19', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(53, 11, 19, 1, '2024-12-14 08:11:43', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(54, 11, 20, 1, '2024-12-14 08:13:19', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(55, 11, 21, 1, '2024-12-14 08:15:31', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(56, 11, 22, 1, '2024-12-14 08:18:16', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(57, 11, 23, 1, '2024-12-14 13:46:40', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(58, 11, 24, 1, '2024-12-14 13:48:04', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(59, 11, 25, 1, '2024-12-14 13:50:46', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(60, 11, 26, 1, '2024-12-14 13:52:26', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(61, 11, 27, 1, '2024-12-14 13:54:52', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(62, 11, 28, 1, '2024-12-14 13:59:31', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(63, 11, 29, 1, '2024-12-14 14:02:32', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(64, 11, 30, 1, '2024-12-14 14:04:05', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(65, 11, 31, 1, '2024-12-14 14:07:25', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(66, 11, 32, 1, '2024-12-14 14:08:48', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(67, 11, 1, 1, '2024-12-14 14:11:07', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(68, 11, 2, 1, '2024-12-14 14:12:56', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(69, 11, 3, 1, '2024-12-14 14:14:21', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(70, 11, 4, 1, '2024-12-14 14:16:25', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(71, 11, 5, 1, '2024-12-14 14:18:36', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2024-12-14', 'order_notification'),
(72, 14, 6, 1, '2025-01-02 12:17:46', 'sanch added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-02', 'order_notification'),
(73, 11, 7, 1, '2025-01-03 02:53:12', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-03', 'order_notification'),
(74, 11, 8, 1, '2025-01-03 02:53:12', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2025-01-03', 'order_notification'),
(75, 11, 9, 1, '2025-01-03 12:46:19', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2025-01-03', 'order_notification'),
(76, 11, 10, 1, '2025-01-03 12:46:19', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-03', 'order_notification'),
(77, 11, 12, 1, '2025-01-03 12:55:00', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-03', 'order_notification'),
(78, 11, 13, 1, '2025-01-03 12:55:00', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2025-01-03', 'order_notification'),
(79, 11, 14, 1, '2025-01-03 12:56:30', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2025-01-03', 'order_notification'),
(80, 11, 15, 1, '2025-01-03 12:56:30', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2025-01-03', 'order_notification'),
(81, 11, 16, 1, '2025-01-03 13:14:03', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-03', 'order_notification'),
(82, 14, 17, 1, '2025-01-04 13:44:23', 'sanch added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-04', 'order_notification'),
(83, 11, 19, 1, '2025-01-05 07:13:13', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 2 via COD payment method', 'Small Guppy Tank', 0, '1000.00', 'COD', '2025-01-05', 'order_notification'),
(84, 11, 20, 1, '2025-01-06 05:32:36', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-06', 'order_notification'),
(85, 11, 21, 1, '2025-01-06 12:29:27', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-06', 'order_notification'),
(86, 11, 22, 1, '2025-01-06 12:33:49', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-06', 'order_notification'),
(87, 11, 23, 1, '2025-01-06 12:34:19', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-06', 'order_notification'),
(88, 11, 24, 1, '2025-01-06 14:25:12', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2025-01-06', 'order_notification'),
(89, 11, 25, 1, '2025-01-06 14:56:31', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-06', 'order_notification'),
(90, 11, 26, 1, '2025-01-06 15:17:23', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2025-01-06', 'order_notification'),
(91, 11, 27, 1, '2025-01-06 15:29:45', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-06', 'order_notification'),
(92, 11, 28, 1, '2025-01-06 17:00:40', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-07', 'order_notification'),
(93, 11, 29, 1, '2025-01-13 02:48:17', 'Mercy Flojemon added an order for Flourite Dark 5g with quantity 1 via COD payment method', 'Flourite Dark 5g', 0, '1600.00', 'COD', '2025-01-13', 'order_notification'),
(94, 11, 30, 1, '2025-01-13 08:30:12', 'Mercy Flojemon added an order for Moss tree with quantity 1 via COD payment method', 'Moss tree', 0, '1120.00', 'COD', '2025-01-13', 'order_notification'),
(95, 11, 31, 1, '2025-01-13 13:18:44', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-13', 'order_notification'),
(96, 11, 32, 1, '2025-01-13 16:16:18', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(97, 11, 33, 1, '2025-01-13 16:23:12', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(98, 11, 34, 1, '2025-01-13 16:25:17', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(99, 11, 35, 1, '2025-01-13 16:31:22', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(100, 11, 36, 1, '2025-01-13 16:39:14', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(101, 11, 36, 1, '2025-01-13 16:39:34', 'Your order ID 36 has been cancelled due to: 2.', '', 0, '0.00', '', '2025-01-14', 'order_cancelled'),
(102, 11, 37, 1, '2025-01-13 16:42:11', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(103, 11, 37, 1, '2025-01-13 16:42:31', 'Order ID 37 has been cancelled due to: 3.', '', 0, '0.00', '', '2025-01-14', 'order_cancelled'),
(104, 11, 38, 1, '2025-01-13 16:43:18', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(105, 11, 38, 1, '2025-01-13 16:43:37', 'Order ID 38 has been cancelled due to: Change of mind.', '', 0, '0.00', '', '2025-01-14', 'order_cancelled'),
(106, 11, 39, 1, '2025-01-13 17:08:41', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(107, 13, 40, 1, '2025-01-13 17:09:15', 'Justine Gadiane added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(108, 11, 41, 1, '2025-01-13 17:09:36', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '500.00', 'COD', '2025-01-14', 'order_notification'),
(109, 11, 42, 1, '2025-01-13 17:21:33', 'Mercy Flojemon added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-14', 'order_notification'),
(110, 11, 43, 1, '2025-01-14 06:21:58', 'Mercy Flojemon added an order for Small Guppy Tank with quantity 1 via COD payment method', 'Small Guppy Tank', 0, '550.00', 'COD', '2025-01-14', 'order_notification'),
(111, 11, 43, 1, '2025-01-14 06:23:24', 'Order ID 43 has been cancelled due to: Change of mind.', '', 0, '0.00', '', '2025-01-14', 'order_cancelled'),
(112, 11, 44, 1, '2025-01-14 16:13:25', 'Mercy Flojemon added an order for Tweeky Wood with quantity 1 via COD payment method', 'Tweeky Wood', 0, '1050.00', 'COD', '2025-01-15', 'order_notification'),
(113, 11, 44, 1, '2025-01-14 16:14:00', 'Order ID 44 has been cancelled due to: Change of mind.', '', 0, '0.00', '', '2025-01-15', 'order_cancelled'),
(114, 13, 45, 1, '2025-01-15 01:47:08', 'Justine Gadiane added an order for Guppy Tank Big with quantity 1 via COD payment method', 'Guppy Tank Big', 0, '950.00', 'COD', '2025-01-15', 'order_notification'),
(115, 13, 45, 1, '2025-01-15 01:47:30', 'Order ID 45 has been cancelled due to: Change of mind.', '', 0, '0.00', '', '2025-01-15', 'order_cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchased_price` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `last_updated` datetime NOT NULL DEFAULT current_timestamp(),
  `category` varchar(100) NOT NULL,
  `quantity_added` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `quantity`, `purchased_price`, `price`, `image`, `last_updated`, `category`, `quantity_added`, `username`, `description`) VALUES
(1, 'Small Guppy Tank', 17, '450.00', '450.00', 'ff.jpg', '2025-01-15 02:46:05', 'tank', 0, '', '\"A small guppy tank is a compact, vibrant aquatic environment, perfect for these colorful, lively fish. Its space-saving design makes it an ideal choice for beginners, offering a serene and easy-to-maintain setup that showcases the guppies\' beauty and act'),
(2, 'Guppy Tank Big', 12, '900.00', '950.00', 'guppy tank.jpg', '2025-01-14 15:16:56', 'tank', 0, '', '\"A large guppy tank provides ample space for these energetic fish to swim freely, creating a dynamic, eye-catching display. With more room for plants and decorations, it offers a thriving, colorful habitat, perfect for showcasing guppies\' vibrant colors and playful nature.\"'),
(3, 'Flourite Dark 5g', 50, '1500.00', '1600.00', 'subs.jpg', '2024-10-02 14:26:21', 'substrate', 0, '', '\"Flourite Dark 5g is a nutrient-rich, dark gravel that enhances plant growth while adding a sleek, natural look to your aquarium. Its porous texture helps anchor roots and maintain a healthy substrate, making it perfect for planted tanks.\"'),
(4, 'Tweeky Wood', 45, '950.00', '1050.00', 'tweeky.jpg', '2025-01-14 07:20:31', 'ornaments', 0, '', '\"Tweeky Wood adds a unique, natural touch to your aquarium with its intricate twists and texture. Perfect for creating stunning aquascapes, it offers hiding spots for fish and enhances the aesthetic of any tank.\"'),
(5, 'Moss tree', 50, '1020.00', '1120.00', 'mossss.jpg', '2024-10-02 15:05:00', 'ornaments', 0, '', '\"The Moss Tree brings a lush, vibrant touch to your aquarium. Its delicate branches covered in soft moss provide natural hiding spaces for fish while adding an enchanting, forest-like ambiance to your tank.\"');

-- --------------------------------------------------------

--
-- Table structure for table `product_logs`
--

CREATE TABLE `product_logs` (
  `log_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `purchased_price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_logs`
--

INSERT INTO `product_logs` (`log_id`, `product_id`, `action`, `quantity`, `timestamp`, `product_name`, `price`, `purchased_price`, `description`) VALUES
(1, 2, 'restock', 1, '2025-01-14 22:16:56', NULL, NULL, NULL, NULL),
(2, 2, 'updated', 0, '2025-01-14 22:24:49', NULL, NULL, NULL, NULL),
(3, 2, 'updated', 0, '2025-01-14 22:27:21', NULL, NULL, NULL, NULL),
(4, 2, 'updated', 0, '2025-01-14 22:31:26', NULL, NULL, NULL, NULL),
(5, 1, 'restock', 2, '2025-01-15 00:12:46', NULL, NULL, NULL, NULL),
(6, 1, 'restock', 2, '2025-01-15 09:46:05', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `registration_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `showcase_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `tanks` int(20) NOT NULL,
  `pictures` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL,
  `payment` varchar(100) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `phone_number` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`registration_id`, `user_id`, `showcase_id`, `name`, `tanks`, `pictures`, `status`, `payment`, `category`, `phone_number`) VALUES
(1, 11, 2, 'sai sai1', 1, '[\"66c5fd118a8f8_1724251409.png\"]', '', 'gcashr.png', 'Guppy', '09205236422'),
(2, 11, 1, 'sai sai1', 1, '[\"66c5fd118a8f8_1724251409.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09205236422'),
(3, 11, 1, 'sai sai12', 1, '[\"66c5fd118a8f8_1724251409.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09205236422'),
(4, 13, 1, 'Justine', 1, '[\"13_profile.png\"]', 'Accepted', 'gcashr.png', 'Flowerhorn', '09197639801'),
(5, 13, 1, 'Justine1', 1, '[\"13_profile.png\"]', 'Accepted', 'gcashr.png', 'Flowerhorn', '09197639801'),
(6, 13, 1, 'jus1', 1, '[\"13_profile.png\"]', 'Accepted', 'gcashr.png', 'Flowerhorn', '09197639801'),
(7, 13, 1, 'jus2', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(8, 13, 1, 'jus3', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(9, 13, 1, 'jus4', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(10, 13, 1, 'jus5', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(11, 13, 1, 'jus6', 1, '[\"66c5fce32b3c0_1724251363.png\"]', '', 'gcashr.png', 'Guppy', '09197639801'),
(12, 13, 1, 'jus7', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(13, 13, 1, 'jus8', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(14, 13, 1, 'jus9', 1, '[\"66c5fce32b3c0_1724251363.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639801'),
(15, 13, 1, 'jus10', 1, '[\"66c5fce32b3c0_1724251363.png\"]', '', 'gcashr.png', 'Guppy', '09197639801'),
(16, 13, 1, 'jus11', 1, '[\"4th.png\"]', '', '2nd.png', 'Flowerhorn', '09197639801'),
(17, 14, 1, 'sai sai', 1, '[\"2nd.png\"]', '', 'gcashr.png', 'Guppy', '09197639803'),
(18, 14, 1, 'sai sai1', 1, '[\"2nd.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09197639803'),
(19, 11, 2, 'try', 1, '[\"2nd.png\"]', 'Accepted', 'ANIME CREATIONS.png', 'Guppy', '09205236422'),
(20, 11, 3, 'sanchai', 1, '[\"2nd.png\"]', 'Accepted', 'converse.png', 'Guppy', '09205236422'),
(21, 11, 4, 'Mercy Flojemon', 2, '[\"2nd.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Guppy', '09205236422'),
(22, 11, 4, '', 0, '[\"flwrhrn.jpg\"]', 'Accepted', 'converse.png', 'Flowerhorn', '09205236422'),
(23, 11, 4, 'Mercy Flojemon', 0, '[\"flwrhrn.jpg\"]', 'Accepted', 'converse.png', 'Flowerhorn', '09205236422'),
(24, 11, 5, 'Mercy Flojemon', 0, '[\"flwrhrn.jpg\"]', 'Accepted', 'gcashr2.png', 'Flowerhorn', '09205236422'),
(25, 13, 6, 'Justine Gadiane', 0, '[\"flwrhrn.jpg\"]', 'Accepted', '67870bb429a30.png', 'Flowerhorn', '09197639801');

-- --------------------------------------------------------

--
-- Table structure for table `registration_notifications`
--

CREATE TABLE `registration_notifications` (
  `registration_notif_id` int(11) NOT NULL,
  `registration_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `showcase_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` varchar(50) DEFAULT 'admin_registration'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `registration_notifications`
--

INSERT INTO `registration_notifications` (`registration_notif_id`, `registration_id`, `user_id`, `showcase_id`, `message`, `created_at`, `is_read`, `notification_type`) VALUES
(1, 2, 11, 1, 'Mercy Flojemon has registered for the event: tikalhorns', '2024-12-14 15:17:03', 1, 'admin_registration'),
(2, 3, 11, 1, 'Mercy Flojemon has registered for the event: tikalhorns', '2024-12-14 15:19:08', 1, 'admin_registration'),
(3, 4, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-14 15:21:00', 1, 'admin_registration'),
(4, 5, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-14 15:23:19', 1, 'admin_registration'),
(5, 6, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 10:05:43', 1, 'admin_registration'),
(6, 7, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:47:30', 1, 'admin_registration'),
(7, 8, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:49:47', 1, 'admin_registration'),
(8, 9, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:51:57', 1, 'admin_registration'),
(9, 10, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:55:20', 1, 'admin_registration'),
(10, 11, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:57:57', 1, 'admin_registration'),
(11, 12, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 11:58:24', 1, 'admin_registration'),
(12, 13, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 12:04:40', 1, 'admin_registration'),
(13, 14, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 12:05:07', 1, 'admin_registration'),
(14, 15, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 12:05:40', 1, 'admin_registration'),
(15, 16, 13, 1, 'Justine Gadiane has registered for the event: tikalhorns', '2024-12-15 12:45:03', 1, 'admin_registration'),
(16, 17, 14, 1, 'sanch has registered for the event: tikalhorns', '2024-12-17 10:46:50', 1, 'admin_registration'),
(17, 18, 14, 1, 'sanch has registered for the event: tikalhorns', '2024-12-17 10:47:24', 1, 'admin_registration'),
(20, 21, 11, 4, 'Mercy Flojemon has registered for the event: uu', '2025-01-14 15:26:54', 1, 'admin_registration'),
(21, 22, 11, 4, 'Mercy Flojemon has registered for the event: uu', '2025-01-14 15:32:57', 1, 'admin_registration'),
(22, 23, 11, 4, 'Mercy Flojemon has registered for the event: uu', '2025-01-14 15:34:16', 1, 'admin_registration'),
(24, 25, 13, 6, 'Justine Gadiane has registered for the event: create', '2025-01-15 01:43:04', 1, 'admin_registration');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `time` time NOT NULL,
  `message` text NOT NULL,
  `completed` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reminders`
--

INSERT INTO `reminders` (`id`, `category`, `time`, `message`, `completed`, `created_at`) VALUES
(1, 'guppy', '06:00:00', 'Time to feed the guppies!', 1, '2024-10-28 15:13:50'),
(2, 'flowerhorn', '06:00:00', 'Time to feed the flowerhorns!', 1, '2024-10-28 15:13:50'),
(5, 'Guppy and Folwerhorn', '12:30:00', 'Time to feed the fishes', 0, '2024-10-28 15:13:50'),
(6, 'Guppy and Folwerhorn', '12:30:00', 'Time to feed the fishes!', 0, '2024-10-28 15:13:50'),
(7, 'Guppy', '10:30:00', 'time to clean their tanks!', 1, '2024-10-28 15:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `restock_history`
--

CREATE TABLE `restock_history` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity_added` int(11) DEFAULT NULL,
  `last_updated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `restock_history`
--

INSERT INTO `restock_history` (`id`, `product_id`, `quantity_added`, `last_updated`) VALUES
(1, 1, 2, '2024-09-24'),
(2, 1, 2, '2024-09-24'),
(3, 2, 12, '2024-09-24'),
(4, 2, 8, '2024-09-24'),
(5, 1, 3, '2024-10-02'),
(6, 4, 5, '2024-10-02'),
(7, 3, 4, '2024-10-02'),
(8, 5, 3, '2024-10-02'),
(9, 1, 3, '2024-10-08'),
(10, 1, 10, '2024-12-13'),
(11, 2, 30, '2024-12-13'),
(12, 2, 30, '2024-12-14'),
(13, 2, 30, '2024-12-14'),
(14, 1, 10, '2024-12-14'),
(15, 1, 2, '2025-01-04'),
(16, 1, 1, '2025-01-04'),
(17, 2, 3, '2025-01-04'),
(18, 1, 10, '2025-01-13'),
(19, 1, 2, '2025-01-13'),
(20, 1, 2, '2025-01-13'),
(21, 4, 1, '2025-01-14'),
(22, 2, 1, '2025-01-14'),
(23, 2, 1, '2025-01-14'),
(24, 1, 2, '2025-01-14'),
(25, 1, 2, '2025-01-15');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(100) NOT NULL,
  `order_date` date NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `total_quantity` int(11) NOT NULL,
  `purchased_price` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `profit` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `order_id`, `product_id`, `order_date`, `customer_name`, `product_name`, `total_quantity`, `purchased_price`, `selling_price`, `total_price`, `profit`) VALUES
(1, 1, 0, '2024-05-26', 'Justine Gadiane', '0', 3, '1020.00', '1120.00', '3360.00', '300.00'),
(2, 2, 0, '2024-05-26', 'Justine Gadiane', '0', 2, '450.00', '500.00', '1000.00', '100.00'),
(3, 3, 0, '2024-05-27', 'Justine Gadiane', '0', 2, '950.00', '1050.00', '2100.00', '200.00'),
(4, 4, 0, '2024-09-24', 'Justine Gadiane', '0', 2, '450.00', '500.00', '1000.00', '100.00'),
(5, 5, 0, '2024-12-02', 'Justine Gadiane', '0', 2, '900.00', '950.00', '1900.00', '100.00'),
(6, 6, 0, '2024-12-02', 'Justine Gadiane', '0', 1, '950.00', '1050.00', '1050.00', '100.00'),
(7, 7, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '900.00', '950.00', '950.00', '50.00'),
(8, 8, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '1020.00', '1120.00', '1120.00', '100.00'),
(9, 9, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '1500.00', '1600.00', '1600.00', '100.00'),
(10, 13, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '1020.00', '1120.00', '1120.00', '100.00'),
(11, 14, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '1500.00', '1600.00', '1600.00', '100.00'),
(12, 15, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '1020.00', '1120.00', '1120.00', '100.00'),
(13, 17, 0, '2025-01-04', 'sanch', '0', 1, '950.00', '1050.00', '1050.00', '100.00'),
(14, 16, 0, '2025-01-03', 'Mercy Flojemon', '0', 1, '450.00', '500.00', '500.00', '50.00'),
(15, 18, 0, '2025-01-05', 'Mercy Flojemon', '0', 1, '450.00', '500.00', '500.00', '50.00'),
(16, 19, 0, '2025-01-05', 'Mercy Flojemon', '0', 2, '450.00', '500.00', '1000.00', '100.00'),
(17, 20, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '450.00', '500.00', '500.00', '50.00'),
(18, 21, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '900.00', '950.00', '950.00', '50.00'),
(19, 22, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '950.00', '1050.00', '1050.00', '100.00'),
(20, 23, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '950.00', '1050.00', '1050.00', '100.00'),
(21, 24, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '1020.00', '1120.00', '1120.00', '100.00'),
(22, 25, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '900.00', '950.00', '950.00', '50.00'),
(23, 26, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '1500.00', '1600.00', '1600.00', '100.00'),
(24, 27, 0, '2025-01-06', 'Mercy Flojemon', '0', 1, '950.00', '1050.00', '1050.00', '100.00'),
(25, 29, 0, '2025-01-13', 'Mercy Flojemon', '0', 1, '1500.00', '1600.00', '1600.00', '100.00'),
(26, 30, 0, '2025-01-13', 'Mercy Flojemon', '0', 1, '1020.00', '1120.00', '1120.00', '100.00'),
(27, 28, 0, '2025-01-07', 'Mercy Flojemon', '0', 1, '950.00', '1050.00', '1050.00', '100.00');

-- --------------------------------------------------------

--
-- Table structure for table `showcase`
--

CREATE TABLE `showcase` (
  `showcase_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `entry_fee` int(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` varchar(500) NOT NULL,
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `showcase`
--

INSERT INTO `showcase` (`showcase_id`, `event_id`, `registration_id`, `title`, `date`, `address`, `entry_fee`, `category`, `image`, `description`, `username`) VALUES
(1, 0, 0, 'tikalhorns', '2024-12-31', 'Heaven', 150, 'Guppy and Flowerhorn', 'uploads/Aquatic.jpg', 'okay', ''),
(4, 0, 0, 'uu', '2025-01-15', 'Alijis', 150, 'Guppy', 'uploads/tikalhorns.jpg', 'sdf', ''),
(6, 0, 0, 'create', '2025-01-24', 'Alijis', 150, 'Guppy', 'uploads/Aquatic.jpg', 'czxc', '');

-- --------------------------------------------------------

--
-- Table structure for table `tanks`
--

CREATE TABLE `tanks` (
  `tank_id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `tank_size` enum('S','M','L') NOT NULL,
  `registration_id` int(11) DEFAULT NULL,
  `tank_number` varchar(11) NOT NULL,
  `tank_category` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `current_capacity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tanks`
--

INSERT INTO `tanks` (`tank_id`, `category`, `tank_size`, `registration_id`, `tank_number`, `tank_category`, `capacity`, `current_capacity`) VALUES
(1, '', 'S', NULL, '01 S', 'Guppy', 10, 5),
(2, '', 'M', NULL, '02 M', 'Guppy', 10, 3),
(3, '', 'M', NULL, '03 M', 'Guppy', 20, 15),
(4, '', 'L', NULL, '04 L', 'Guppy', 20, 10),
(5, '', 'L', NULL, '05 L', 'Guppy', 10, 0),
(6, '', 'S', NULL, '06 S', 'Flowerhorn', 20, 18),
(7, '', 'S', NULL, '07 S', 'Flowerhorn', 10, 6),
(8, '', 'M', NULL, '08 M', 'Flowerhorn', 20, 20),
(9, '', 'L', NULL, '09 L', 'Flowerhorn', 10, 8),
(10, '', 'L', NULL, '10 L', 'Flowerhorn', 20, 5),
(11, '', 'S', NULL, '11 S', 'Guppy', 0, 0),
(12, '', 'S', NULL, '12 S', 'Guppy', 0, 0),
(13, '', 'M', NULL, '13 M', 'Flowerhorn', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `tank_id` int(11) DEFAULT NULL,
  `task_name` varchar(255) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_by` enum('system','admin') DEFAULT 'system',
  `completed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`task_id`, `tank_id`, `task_name`, `due_date`, `created_by`, `completed`) VALUES
(1, 1, 'Tank Cleaning', '2024-12-23', 'system', 1),
(2, 1, 'Feed Fish', '2024-12-17', 'system', 1),
(3, 2, 'Tank Cleaning', '2024-12-25', 'system', 1),
(4, 2, 'Feed Fish', '2024-12-19', 'system', 1),
(5, 6, 'Water Change', '2025-01-20', 'system', 0),
(6, 6, 'Feed Fish', '2025-01-07', 'system', 1),
(7, 3, 'Tank Cleaning', '2025-01-20', 'system', 0),
(8, 3, 'Feed Fish', '2025-01-14', 'system', 0),
(9, 11, 'Tank Cleaning', '2025-01-21', 'system', 1),
(10, 11, 'Feed Fish', '2025-01-15', 'system', 1),
(11, 7, 'Water Change', '2025-01-28', 'system', 0),
(12, 7, 'Feed Fish', '2025-01-15', 'system', 0),
(13, 8, 'Water Change', '2025-01-28', 'system', 0),
(14, 8, 'Feed Fish', '2025-01-15', 'system', 0),
(15, 9, 'Water Change', '2025-01-29', 'system', 0),
(16, 9, 'Feed Fish', '2025-01-16', 'system', 0);

-- --------------------------------------------------------

--
-- Table structure for table `task_templates`
--

CREATE TABLE `task_templates` (
  `template_id` int(11) NOT NULL,
  `task_name` varchar(255) DEFAULT NULL,
  `interval_days` int(11) DEFAULT NULL,
  `tank_category` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `task_templates`
--

INSERT INTO `task_templates` (`template_id`, `task_name`, `interval_days`, `tank_category`) VALUES
(1, 'Tank Cleaning', 7, 'Guppy'),
(2, 'Water Change', 14, 'Flowerhorn'),
(3, 'Feed Fish', 1, 'Guppy'),
(4, 'Feed Fish', 1, 'Flowerhorn');

-- --------------------------------------------------------

--
-- Table structure for table `timeline_events`
--

CREATE TABLE `timeline_events` (
  `timeline_id` int(11) NOT NULL,
  `phase` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `details` varchar(1500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stage_number` int(12) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `timeline_events`
--

INSERT INTO `timeline_events` (`timeline_id`, `phase`, `image_path`, `details`, `created_at`, `stage_number`, `user_id`) VALUES
(1, 'Select the fish you want to breed.', 'uploads/1st.png', 'When breeding guppies, it’s important to consider the number of fish, their color patterns, and tail shapes. Ideally, select one male and two or three females to reduce stress during the breeding process. A 1:1 male-to-female ratio can lead to aggression, with the male constantly chasing the female, while a 1:3 ratio divides the male’s attention, creating a more balanced environment. Color patterns and tail shapes are key factors since offspring inherit these traits. Common color patterns include Wild (grey or olive), Albino (light or white with red eyes), Blonde (light with black pigment), and Blue (shimmering blue). Tail shapes, which also pass to the fry, vary widely but often include the Delta (a large triangular shape), the Fantail (fan-shaped), and the Round tail (small and round). Careful selection ensures that the fry will have desirable traits in both color and fin shape.', '2024-12-04 13:35:19', 1, 0),
(2, 'Select the breeding tank. ', 'uploads/2nd.png', 'Select the breeding tank. You should select a 10 to 20 gallon tank with a heater and a gentle filter. You want the filter to be gentle because otherwise the baby guppies (which are called fry) could be sucked up the filter and killed. If you think your filter is too strong, cover the opening of the filter with sheer tights. The tights will allow the water to be filtered, but will also protect the fry.', '2024-12-04 13:35:53', 2, 0),
(3, 'Set up the tank. ', 'uploads/3rds.png', 'Set up the tank. Sadly, guppy parents can turn rather cannibalistic so you will need to provide the fry with hiding places for after they are born. Guppy fry tend to sink, so use low-floating plants for their cover. Some high cover is also required as healthy fry will swim upwards. Do not use any substrate. Substrates are the rocks/imitation rocks used to cover the bottoms of fish tanks. A bare bottom tank is good for fry as it cleans easily and you can record how many fry are alive or how much they eat.  Java moss or spawning moss provides a nice hiding spot for guppy fry.', '2024-12-04 13:36:31', 3, 0),
(4, 'Adjust the tank for your fish’s needs.', 'uploads/4th.png', 'Adjust the tank for your fish’s needs. Set the temperature to around 77-80ºF (25 to 27C) while the females and male are in the tank together. Before you place the guppies in the breeding tank, purchase food with a higher nutritional value in order to promote healthy breeding.', '2024-12-04 13:37:08', 4, 0),
(5, 'Place the guppies in the breeding tank.', 'uploads/5th.png', 'Place the guppies in the breeding tank. At this point, all you can do is wait for your fish to breed. Place the male back in the regular tank when you notice that your female(s) are pregnant. You can tell whether a female fish is pregnant or not by looking to see if there is a dark mark on her abdomen. This mark is called a gravid spot. All female fish will develop this when pregnant, but it becomes noticeably darker when the eggs have been fertilized.', '2024-12-04 13:37:39', 5, 0),
(6, 'Know when your fish is about to give birth.', 'uploads/6th.png', 'To know when your guppy is about to give birth, monitor her closely during the 26- to 31-day gestation period. As the time approaches, her stomach will become very large, with a squared-off shape resembling a box, and her gravid spot will darken to black or maroon (for albino or blonde guppies). Guppies give birth to live babies, so it’s essential to be present during labor to remove the female immediately after delivery to prevent her from eating the fry. Signs of impending labor include the fish becoming very still, secluding herself, shivering (indicating contractions), staying near the heater, or showing changes in appetite, such as refusing food or spitting it out.', '2024-12-04 13:38:17', 6, 0);

-- --------------------------------------------------------

--
-- Table structure for table `timeline_events_v2`
--

CREATE TABLE `timeline_events_v2` (
  `timeline2_id` int(11) NOT NULL,
  `stage_number` int(11) NOT NULL,
  `phase` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `details` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `timeline_events_v2`
--

INSERT INTO `timeline_events_v2` (`timeline2_id`, `stage_number`, `phase`, `image_path`, `details`) VALUES
(1, 1, 'Choosing Parent Flowerhorns', 'uploads/flowerhorn/1st.png', 'When breeding Flowerhorn fish, consider the age, size, and health of the parents. Female Flowerhorns mature at around 5-6 months, while males take about 8 months to reach adulthood, which is essential for successful egg fertilization. The size of the male should be approximately 40% larger than the female to reduce aggression during breeding and minimize damage to their, fins, and body. Additionally, breeding dewormed Flowerhorns improves fertility and enhances fry survival rates, ensuring better breeding outcomes.'),
(2, 2, 'Setting Up the Breeding Environment', 'uploads/flowerhorn/2nd.png', 'Introducing the Parent Flowerhorns Add the parent Flowerhorns to the same aquarium tank, using a transparent glass or mesh divider in between. This allows both parents to see each other. During this time, it’s okay to provide some food for the Flowerhorns, but be careful not to overfeed. Offering live food like bloodworms is a good option. Follow this procedure for a few days until the female Flowerhorn displays the anal tube (egg tube) drop.'),
(3, 3, 'The Breeding Day', 'uploads/flowerhorn/3rd.png', 'When breeding Flowerhorn fish, closely monitor the process once the female drops her egg tube. At this point, remove the divider and place a clay plate in the aquarium for egg-laying. Expect some aggression from the parent fish during this stage, so it’s essential to observe their behavior and intervene if necessary. Maintain a quiet, undisturbed environment to minimize stress. After the aggression phase subsides, the fish will become more receptive to mating. Signs include the female cleaning the plate to remove germs and a significant reduction in aggression, typically by 95%. Once the plate is clean, the female lays eggs, and the male fertilizes them, completing the breeding process for the day.'),
(4, 4, 'From Eggs to Hatching Day', 'uploads/flowerhorn/4th.png', 'After the process of laying eggs and fertilization is complete, many breeders choose to move the flowerhorns to a separate tank with the same water conditions. This is because there’s a possibility that the fish might damage or occasionally consume the eggs. So, it’s safer to relocate the parent fish. Once they’ve been moved, the plate with the eggs should be positioned vertically against the aquarium wall, and an air pump should be placed nearby. This ensures adequate oxygen supply to the eggs and helps prevent sudden attacks by fungi and bacteria. Some breeders also opt to add a small amount of methylene blue to the water to ward off fungal attacks on the eggs. The hatching process can take anywhere from a few days to several weeks, depending on factors like water conditions, genetics, and the specific breed.'),
(5, 5, 'Fry Care', 'uploads/flowerhorn/5th.png', 'After the  Flowerhorn eggs hatch, the fry will disperse throughout the aquarium tank. The water might become cloudy after a long period. It’s important to adjust the strength of the filtration system to prevent the tiny fry from being sucked into it. Once the Flowerhorn fry starts to swim freely, it’s time to start feeding them. Since these fry are very small, it can be quite challenging to find food that fits their tiny mouths. The best way to ensure their survival is by providing live food. Breeding feeds like brine shrimp, vinegar eels, and Moina is commonly used as the initial food for Flowerhorn fry. These have shown excellent results across various types of Flowerhorn breeds.'),
(6, 6, 'Problems while flowerhorn breeding', 'uploads/flowerhorn/6th.png', 'Some of the common problems associated with flowerhorn breeding are addressed here.Fish Aggression: Aggressive behavior in Flowerhorns is a common issue during breeding. These fishes have teeth and muscle power. Males can sometimes harm females severely, initiating a stop in the breeding process to treat the injured female or vice versa. This could be avoided by adding some hiding spaces');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `delivery_address` varchar(100) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `profile_picture` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `block_and_lot` varchar(100) NOT NULL,
  `zip_code` int(20) NOT NULL,
  `subdivision` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `username`, `password`, `registration_date`, `delivery_address`, `phone_number`, `profile_picture`, `barangay`, `block_and_lot`, `zip_code`, `subdivision`) VALUES
(9, 'Sanchai', 'sanchaidelapaz06@gmail.com', '$2y$10$/9xQLiav/qCxWKe6F.c9HOJjuBiqMkZMRiiNIWfWzucSD7iiDq5kG', '2024-05-17 15:32:54', 'mansi3', '0', '', '', '', 0, ''),
(10, 'Sanchai', 'sai@gmail.com', '$2y$10$.foQzlO5xFYAQoe4LTLwcuJzz0rTyQxSS/y8883ZVs6jDzTcHV9M.', '2024-05-21 10:11:02', 'mansi', '0', '', '', '', 0, ''),
(11, 'Mercy Flojemon', 'mercy@gmail.com', '$2y$10$qc7MzZrN7aL0nqi8K/Omq.PStTb6FMzh.zHHFoCLWVwzTeQ1adS4W', '2025-01-03 12:47:48', 'east homes 6 1', '09205236422', 'profiles/66fd3e8e13c46_1727872654.png', 'Pulupandan', 'b19, Lot20', 6100, 'Green Beach'),
(13, 'Justine Gadiane', 'justine@gmail.com', '$2y$10$xtad7FQZjqZijlvIauBvIu1iYNOIXsR7zRCSHpmJcifnklLHNuibW', '2024-10-02 12:35:03', 'heaven', '09197639801', 'profiles/66fd3df7e22ad_1727872503.png', '', '', 0, ''),
(14, 'sanch', 'sanch@gmail.com', '$2y$10$VcJy1Za33BmE8lgLszUzxOcfRjRNitF6R8sYjrVrVx3YyoLR9yv0O', '2024-12-17 15:24:48', '', '09197639803', 'profiles/67619300d484c_1734447872.png', 'Mansilingan', 'b19, Lot21', 6100, 'Easthomes 6 Phase 2');

-- --------------------------------------------------------

--
-- Table structure for table `winners`
--

CREATE TABLE `winners` (
  `winners_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `award_id` int(11) NOT NULL,
  `showcase_id` int(11) NOT NULL,
  `winner_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `winners`
--

INSERT INTO `winners` (`winners_id`, `registration_id`, `award_id`, `showcase_id`, `winner_name`, `category`) VALUES
(8, 4, 1, 7, 'merc3', 'Guppy'),
(10, 6, 6, 7, 'rowel', 'Guppy'),
(11, 5, 8, 7, 'joe', 'Guppy'),
(12, 7, 10, 7, 'rowelw', 'Flowerhorn'),
(13, 7, 16, 7, 'rowelw', 'Flowerhorn'),
(14, 1, 4, 7, 'merc1', 'Guppy'),
(15, 20, 10, 1, 'Mercy', 'Flowerhorn'),
(16, 10, 5, 1, 'jus5', 'Guppy');

-- --------------------------------------------------------

--
-- Table structure for table `winners_notification`
--

CREATE TABLE `winners_notification` (
  `winners_notif_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amount` decimal(10,2) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `payment_status` enum('pending','paid') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `winners_notification`
--

INSERT INTO `winners_notification` (`winners_notif_id`, `auction_id`, `user_id`, `bid_amount`, `message`, `created_at`, `is_read`, `payment_status`) VALUES
(1, 76, 11, '126.00', 'Congratulations! You won the auction for tyyu with a bid of ₱126.00. Please proceed to payment.', '2024-12-07 12:12:08', 0, ''),
(2, 78, 11, '131.00', 'Congratulations! You won the auction for gfhhfjh with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 12:27:02', 1, ''),
(3, 79, 11, '141.00', 'Congratulations! You won the auction for gfhfgh with a bid of ₱141.00. Please proceed to payment.', '2024-12-07 15:48:11', 1, ''),
(4, 80, 11, '121.00', 'Congratulations! You won the auction for hjkjhk with a bid of ₱121.00. Please proceed to payment.', '2024-12-07 15:58:06', 1, ''),
(5, 81, 11, '131.00', 'Congratulations! You won the auction for j,k with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 16:03:07', 1, ''),
(6, 82, 11, '131.00', 'Congratulations! You won the auction for sdf with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 16:10:18', 1, ''),
(7, 84, 11, '131.00', 'Congratulations! You won the auction for sfds with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 21:47:02', 1, ''),
(8, 85, 11, '131.00', 'Congratulations! You won the auction for sfdsas with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 21:53:04', 1, ''),
(9, 86, 11, '131.00', 'Congratulations! You won the auction for dfgdg with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 22:01:03', 1, ''),
(10, 87, 11, '131.00', 'Congratulations! You won the auction for guppy with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 22:05:02', 1, ''),
(11, 88, 11, '121.00', 'Congratulations! You won the auction for gfghj with a bid of ₱121.00. Please proceed to payment.', '2024-12-07 22:10:12', 1, ''),
(12, 89, 11, '131.00', 'Congratulations! You won the auction for hjkjk with a bid of ₱131.00. Please proceed to payment.', '2024-12-07 22:23:06', 1, ''),
(13, 90, 11, '121.00', 'Congratulations! You won the auction for lulj with a bid of ₱121.00. Please proceed to payment.', '2024-12-07 22:50:44', 1, ''),
(14, 91, 11, '151.00', 'Congratulations! You won the auction for dsf with a bid of ₱151.00. Please proceed to payment.', '2025-01-06 22:27:04', 1, ''),
(15, 93, 11, '151.00', 'Congratulations! You won the auction for ewrwedwed with a bid of ₱151.00. Please proceed to payment.', '2025-01-13 16:34:12', 0, ''),
(16, 94, 11, '151.00', 'Congratulations! You won the auction for sdf with a bid of ₱151.00. Please proceed to payment.', '2025-01-13 21:08:08', 0, ''),
(17, 95, 11, '141.00', 'Congratulations! You won the auction for asd with a bid of ₱141.00. Please proceed to payment.', '2025-01-13 21:10:08', 0, ''),
(18, 96, 11, '151.00', 'Congratulations! You won the auction for guppy with a bid of ₱151.00. Please proceed to payment.', '2025-01-14 02:38:04', 1, ''),
(19, 101, 11, '1590.00', 'Congratulations! You won the auction for afsdfsd with a bid of ₱1,590.00. Please proceed to payment.', '2025-01-14 14:29:06', 1, ''),
(20, 103, 11, '151.00', 'Congratulations! You won the auction for ads with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 08:42:52', 1, ''),
(21, 104, 11, '151.00', 'Congratulations! You won the auction for saa with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 08:50:32', 1, ''),
(22, 105, 11, '151.00', 'Congratulations! You won the auction for mdc with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 08:55:05', 1, ''),
(23, 106, 11, '141.00', 'Congratulations! You won the auction for mm with a bid of ₱141.00. Please proceed to payment.', '2025-01-15 09:05:02', 1, ''),
(24, 107, 11, '151.00', 'Congratulations! You won the auction for cc with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:14:05', 1, ''),
(25, 108, 11, '151.00', 'Congratulations! You won the auction for guppys with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:20:14', 1, ''),
(26, 109, 11, '151.00', 'Congratulations! You won the auction for ggg with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:29:50', 1, 'pending'),
(27, 109, 11, '151.00', 'Congratulations! You won the auction for ggg with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:30:10', 1, 'pending'),
(28, 109, 11, '151.00', 'Congratulations! You won the auction for ggg with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:31:16', 1, 'pending'),
(29, 109, 11, '151.00', 'Congratulations! You won the auction for ggg with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:31:38', 1, 'pending'),
(30, 110, 13, '151.00', 'Congratulations! You won the auction for mmf with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:33:09', 1, 'pending'),
(31, 112, 13, '151.00', 'Congratulations! You won the auction for fdsfdfg with a bid of ₱151.00. Please proceed to payment.', '2025-01-15 09:51:06', 1, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `archived_products`
--
ALTER TABLE `archived_products`
  ADD PRIMARY KEY (`archive_id`),
  ADD KEY `deleted_products_ibfk_1` (`product_id`);

--
-- Indexes for table `auctions`
--
ALTER TABLE `auctions`
  ADD PRIMARY KEY (`auctions_id`) USING BTREE;

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`award_id`),
  ADD UNIQUE KEY `unique_tank_showcase` (`tank_id`,`showcase_id`),
  ADD KEY `registration_id` (`registration_id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`bid_id`);

--
-- Indexes for table `bid_payment`
--
ALTER TABLE `bid_payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bid_payment_ibfk_1` (`auctions_id`);

--
-- Indexes for table `bid_payment_notifications`
--
ALTER TABLE `bid_payment_notifications`
  ADD PRIMARY KEY (`bid_notif_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bid_payment_notifications_ibfk_3` (`payment_id`),
  ADD KEY `bid_payment_notifications_ibfk_1` (`auctions_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cat`
--
ALTER TABLE `cat`
  ADD PRIMARY KEY (`id_cat`),
  ADD KEY `registration_id` (`registration_id`);

--
-- Indexes for table `category_awards`
--
ALTER TABLE `category_awards`
  ADD PRIMARY KEY (`award_id`);

--
-- Indexes for table `flowerhorn_tanks`
--
ALTER TABLE `flowerhorn_tanks`
  ADD PRIMARY KEY (`flowerhorn_id`);

--
-- Indexes for table `guppy_tanks`
--
ALTER TABLE `guppy_tanks`
  ADD PRIMARY KEY (`guppy_id`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `notifications_ibfk_2` (`user_id`),
  ADD KEY `notifications_ibfk_3` (`showcase_id`),
  ADD KEY `notifications_ibfk_1` (`auctions_id`) USING BTREE;

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `orders_ibfk_2` (`product_id`);

--
-- Indexes for table `order_status_notif`
--
ALTER TABLE `order_status_notif`
  ADD PRIMARY KEY (`notif_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  ADD PRIMARY KEY (`payment_notif_id`),
  ADD KEY `auctions_id` (`auctions_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `payment_notifications_ibfk_2` (`user_id`);

--
-- Indexes for table `place_order_notif`
--
ALTER TABLE `place_order_notif`
  ADD PRIMARY KEY (`placeorder_notif_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `place_order_notif_ibfk_2` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_logs`
--
ALTER TABLE `product_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`registration_id`);

--
-- Indexes for table `registration_notifications`
--
ALTER TABLE `registration_notifications`
  ADD PRIMARY KEY (`registration_notif_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `registration_notifications_ibfk_3` (`showcase_id`),
  ADD KEY `registration_notifications_ibfk_1` (`registration_id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restock_history`
--
ALTER TABLE `restock_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`);

--
-- Indexes for table `showcase`
--
ALTER TABLE `showcase`
  ADD PRIMARY KEY (`showcase_id`);

--
-- Indexes for table `tanks`
--
ALTER TABLE `tanks`
  ADD PRIMARY KEY (`tank_id`),
  ADD KEY `registration_id` (`registration_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `task_templates`
--
ALTER TABLE `task_templates`
  ADD PRIMARY KEY (`template_id`);

--
-- Indexes for table `timeline_events`
--
ALTER TABLE `timeline_events`
  ADD PRIMARY KEY (`timeline_id`);

--
-- Indexes for table `timeline_events_v2`
--
ALTER TABLE `timeline_events_v2`
  ADD PRIMARY KEY (`timeline2_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `winners`
--
ALTER TABLE `winners`
  ADD PRIMARY KEY (`winners_id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `award_id` (`award_id`),
  ADD KEY `showcase_id` (`showcase_id`);

--
-- Indexes for table `winners_notification`
--
ALTER TABLE `winners_notification`
  ADD PRIMARY KEY (`winners_notif_id`),
  ADD KEY `auction_id` (`auction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `archived_products`
--
ALTER TABLE `archived_products`
  MODIFY `archive_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `auctions_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `bid_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `bid_payment`
--
ALTER TABLE `bid_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `bid_payment_notifications`
--
ALTER TABLE `bid_payment_notifications`
  MODIFY `bid_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `cat`
--
ALTER TABLE `cat`
  MODIFY `id_cat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `category_awards`
--
ALTER TABLE `category_awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `flowerhorn_tanks`
--
ALTER TABLE `flowerhorn_tanks`
  MODIFY `flowerhorn_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `guppy_tanks`
--
ALTER TABLE `guppy_tanks`
  MODIFY `guppy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `order_status_notif`
--
ALTER TABLE `order_status_notif`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  MODIFY `payment_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `place_order_notif`
--
ALTER TABLE `place_order_notif`
  MODIFY `placeorder_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product_logs`
--
ALTER TABLE `product_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `registration_notifications`
--
ALTER TABLE `registration_notifications`
  MODIFY `registration_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `restock_history`
--
ALTER TABLE `restock_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `showcase`
--
ALTER TABLE `showcase`
  MODIFY `showcase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tanks`
--
ALTER TABLE `tanks`
  MODIFY `tank_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `task_templates`
--
ALTER TABLE `task_templates`
  MODIFY `template_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `timeline_events`
--
ALTER TABLE `timeline_events`
  MODIFY `timeline_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `timeline_events_v2`
--
ALTER TABLE `timeline_events_v2`
  MODIFY `timeline2_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `winners`
--
ALTER TABLE `winners`
  MODIFY `winners_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `winners_notification`
--
ALTER TABLE `winners_notification`
  MODIFY `winners_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archived_products`
--
ALTER TABLE `archived_products`
  ADD CONSTRAINT `archived_products_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `awards_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`);

--
-- Constraints for table `bid_payment`
--
ALTER TABLE `bid_payment`
  ADD CONSTRAINT `bid_payment_ibfk_1` FOREIGN KEY (`auctions_id`) REFERENCES `auctions` (`auctions_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bid_payment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bid_payment_notifications`
--
ALTER TABLE `bid_payment_notifications`
  ADD CONSTRAINT `bid_payment_notifications_ibfk_1` FOREIGN KEY (`auctions_id`) REFERENCES `auctions` (`auctions_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bid_payment_notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bid_payment_notifications_ibfk_3` FOREIGN KEY (`payment_id`) REFERENCES `bid_payment` (`payment_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cat`
--
ALTER TABLE `cat`
  ADD CONSTRAINT `cat_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`showcase_id`) REFERENCES `showcase` (`showcase_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_status_notif`
--
ALTER TABLE `order_status_notif`
  ADD CONSTRAINT `order_status_notif_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `order_status_notif_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  ADD CONSTRAINT `payment_notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `place_order_notif`
--
ALTER TABLE `place_order_notif`
  ADD CONSTRAINT `place_order_notif_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `place_order_notif_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_logs`
--
ALTER TABLE `product_logs`
  ADD CONSTRAINT `product_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `registration_notifications`
--
ALTER TABLE `registration_notifications`
  ADD CONSTRAINT `registration_notifications_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `registration_notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `registration_notifications_ibfk_3` FOREIGN KEY (`showcase_id`) REFERENCES `showcase` (`showcase_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restock_history`
--
ALTER TABLE `restock_history`
  ADD CONSTRAINT `restock_history_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `tanks`
--
ALTER TABLE `tanks`
  ADD CONSTRAINT `tanks_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`) ON DELETE CASCADE;

--
-- Constraints for table `winners`
--
ALTER TABLE `winners`
  ADD CONSTRAINT `winners_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`),
  ADD CONSTRAINT `winners_ibfk_2` FOREIGN KEY (`award_id`) REFERENCES `category_awards` (`award_id`),
  ADD CONSTRAINT `winners_ibfk_3` FOREIGN KEY (`showcase_id`) REFERENCES `showcase` (`showcase_id`);

--
-- Constraints for table `winners_notification`
--
ALTER TABLE `winners_notification`
  ADD CONSTRAINT `winners_notification_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
