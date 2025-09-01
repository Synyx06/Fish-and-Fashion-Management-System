-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2024 at 04:17 PM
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
(1, 'Fins', 'admin@gmail.com', '$2y$10$miXWYjDKArm0xZPvT.FMX.i8qkXRLfmzz3cSizgHL0uEjWPYbo.Hy', '2024-10-02 13:04:36', 'admin_profiles/66fd44e454adf_1727874276.png'),
(5, 'admin2', 'sanchai@gmail.com', '$2y$10$1l0UPMMjTNEVLiihd0nP9ezJ2WKOxwHPSav/R7ilK0fLwWdl2/CXC', '2024-08-29 04:59:17', 'admin_profiles/5.png');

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
(86, 'dfgdg', 'dfgdg', 130, '2024-12-07 14:01:03', '2024-12-07 14:01:03', '675454ddab6ef.png', '', 1, 'completed'),
(87, 'guppy', 'hjkfghf', 130, '2024-12-07 14:05:02', '2024-12-07 14:05:02', '675455fdda1eb.png', '', 1, 'completed'),
(88, 'gfghj', 'ghjhgjgh', 120, '2024-12-07 14:10:12', '2024-12-07 14:10:12', '67545708907a0.png', '', 1, 'completed'),
(89, 'hjkjk', 'jkljkl', 130, '2024-12-07 14:23:06', '2024-12-07 14:23:06', '67545a17c787d.png', '', 1, 'completed'),
(90, 'lulj', 'kljl', 120, '2024-12-07 14:50:44', '2024-12-07 14:50:44', '6754607f92afd.jpg', '', 1, 'completed');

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
(41, 90, 11, 121, '2024-12-07 14:49:41', '2024-12-07 14:49:41', '2024-12-07 14:49:41');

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
(1, 90, 11, '121.00', 'payment_1733583056_13.png', 'pickup', '', '2024-12-07 14:50:56', 'accepted', '0.00', NULL);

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
(1, 90, 11, 1, 'Mercy Flojemon has successfully submitted the payment of ₱121.00 for auction ID: 90.', '2024-12-07 22:50:56', 1, '121.00', 'payment_confirmation'),
(2, 90, 11, 1, 'Mercy Flojemon has successfully submitted the payment of ₱121.00 for auction ID: 90.', '2024-12-07 22:50:56', 1, '121.00', 'payment_confirmation');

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
(5, 13, 1, 10, 'Flourite Dark 5g', '1500.00', '1500.00'),
(9, 12, 1, 10, 'guppy tank', '400.00', '400.00'),
(10, 14, 1, 10, 'Moss', '1100.00', '1100.00'),
(32, 15, 1, 11, 'Small tanks', '550.00', '550.00');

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
(1, 1, '', 'Guppy', 1, 'S', '09205236422'),
(2, 2, '', 'Flowerhorn', 6, 'S', '09205236422'),
(3, 3, '', 'Flowerhorn', 8, 'M', '09205236422'),
(4, 4, '', 'Guppy', 12, 'S', '09205236422'),
(5, 5, '', 'Guppy', 4, 'L', '09205236422'),
(6, 6, '', 'Guppy', 5, 'L', '09205236422'),
(7, 7, '', 'Flowerhorn', 9, 'L', '09205236422'),
(8, 19, '', 'Guppy', 2, 'M', '09205236422');

-- --------------------------------------------------------

--
-- Table structure for table `categ`
--

CREATE TABLE `categ` (
  `id_categ` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `description`) VALUES
(1, 'fish', 'ok'),
(2, 'guppy', 'fishy fishy'),
(3, 'flowerhorn', 'flower and horn');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `tank` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`tank`)),
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `registration_id`, `category`, `name`, `tank`, `username`) VALUES
(1, 1, 'Guppy', 'Justine', '', ''),
(2, 2, 'Guppy', 'Mercy', '', ''),
(3, 1, 'Guppy', 'Justine', '', ''),
(4, 1, 'Guppy', 'Justine', '', ''),
(5, 1, 'Guppy', 'Justine', '', ''),
(6, 3, 'Guppy', 'sai sai', '', '');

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
-- Table structure for table `entry_awards`
--

CREATE TABLE `entry_awards` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) DEFAULT NULL,
  `award_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `event_winners`
--

CREATE TABLE `event_winners` (
  `evwinner_id` int(11) NOT NULL,
  `pdf_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `fish_inventory`
--

CREATE TABLE `fish_inventory` (
  `id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `category` varchar(20) NOT NULL,
  `size` enum('Small','Medium','Large') NOT NULL,
  `quantity` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `fish_inventory`
--

INSERT INTO `fish_inventory` (`id`, `registration_id`, `category`, `size`, `quantity`, `name`) VALUES
(1, 0, 'Guppy', 'Small', 2, ''),
(2, 0, 'Guppy', 'Small', 1, ''),
(3, 0, 'Guppy', 'Small', 1, '');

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
(52, 28, 11, '1203.00', 'Mercy Flojemon placed a bid of ₱1,203.00', '2024-11-18 12:57:23', 1, 'admin_bid', NULL),
(53, 31, 11, '1004.00', 'Congratulations! You won the auction for guppy1 with a bid of ₱1,004.00. Please proceed to payment.', '2024-11-18 13:23:16', 1, 'winner', NULL),
(54, 30, 11, '1202.00', 'Mercy Flojemon placed a bid of ₱1,202.00', '2024-11-19 01:03:27', 1, 'admin_bid', NULL),
(55, 30, 11, '1203.00', 'Mercy Flojemon placed a bid of ₱1,203.00', '2024-11-19 01:16:08', 1, 'admin_bid', NULL),
(56, 34, 11, '101.00', 'Mercy Flojemon placed a bid of ₱101.00', '2024-11-19 01:20:41', 1, 'admin_bid', NULL),
(57, 34, 11, '101.00', 'Congratulations! You won the auction for rytry with a bid of ₱101.00. Please proceed to payment.', '2024-11-19 01:24:25', 0, 'winner', NULL),
(58, 34, 11, '101.00', 'Congratulations! You won the auction for rytry with a bid of ₱101.00. Please proceed to payment.', '2024-11-19 01:24:28', 0, 'winner', NULL),
(59, 35, 11, '120.00', 'Mercy Flojemon placed a bid of ₱120.00', '2024-11-19 01:27:10', 1, 'admin_bid', NULL),
(60, 30, 11, '1205.00', 'Mercy Flojemon placed a bid of ₱1,205.00', '2024-11-19 01:27:24', 1, 'admin_bid', NULL),
(61, 35, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-11-19 01:27:30', 1, 'admin_bid', NULL),
(62, 35, 11, '121.00', 'Congratulations! You won the auction for rytry with a bid of ₱121.00. Please proceed to payment.', '2024-11-19 01:28:08', 0, 'winner', NULL),
(63, 30, 11, '1206.00', 'Mercy Flojemon placed a bid of ₱1,206.00', '2024-11-19 01:33:05', 1, 'admin_bid', NULL),
(64, 36, 13, '1000.00', 'Justine Gadiane placed a bid of ₱1,000.00', '2024-11-19 01:50:46', 1, 'admin_bid', NULL),
(65, 37, 13, '120.00', 'Justine Gadiane placed a bid of ₱120.00', '2024-11-19 21:44:52', 1, 'admin_bid', NULL),
(66, 38, 13, '103.00', 'Justine Gadiane placed a bid of ₱103.00', '2024-11-20 02:17:07', 1, 'admin_bid', NULL),
(67, 38, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-20 02:17:20', 1, 'admin_bid', NULL),
(68, 39, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-20 02:19:54', 1, 'admin_bid', NULL),
(69, 39, 13, '160.00', 'Justine Gadiane placed a bid of ₱160.00', '2024-11-20 02:20:03', 1, 'admin_bid', NULL),
(70, 40, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-20 03:09:40', 1, 'admin_bid', NULL),
(71, 40, 13, '156.00', 'Justine Gadiane placed a bid of ₱156.00', '2024-11-20 03:09:52', 1, 'admin_bid', NULL),
(72, 41, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-20 03:11:07', 1, 'admin_bid', NULL),
(73, 41, 13, '156.00', 'Justine Gadiane placed a bid of ₱156.00', '2024-11-20 03:11:14', 1, 'admin_bid', NULL),
(74, 41, 13, '157.00', 'Justine Gadiane placed a bid of ₱157.00', '2024-11-20 03:11:48', 1, 'admin_bid', NULL),
(75, 40, 13, '157.00', 'Justine Gadiane placed a bid of ₱157.00', '2024-11-20 04:36:40', 1, 'admin_bid', NULL),
(76, 40, 13, '158.00', 'Justine Gadiane placed a bid of ₱158.00', '2024-11-20 04:38:41', 1, 'admin_bid', NULL),
(77, 40, 11, '159.00', 'Mercy Flojemon placed a bid of ₱159.00', '2024-11-20 04:39:36', 1, 'admin_bid', NULL),
(78, 40, 13, '160.00', 'Justine Gadiane placed a bid of ₱160.00', '2024-11-20 04:43:15', 1, 'admin_bid', NULL),
(79, 40, 13, '161.00', 'Justine Gadiane placed a bid of ₱161.00', '2024-11-20 04:45:16', 1, 'admin_bid', NULL),
(80, 40, 13, '162.00', 'Justine Gadiane placed a bid of ₱162.00', '2024-11-20 04:45:30', 1, 'admin_bid', NULL),
(81, 40, 13, '163.00', 'Justine Gadiane placed a bid of ₱163.00', '2024-11-20 04:45:35', 1, 'admin_bid', NULL),
(82, 40, 11, '164.00', 'Mercy Flojemon placed a bid of ₱164.00', '2024-11-20 04:53:19', 1, 'admin_bid', NULL),
(83, 40, 13, '165.00', 'Justine Gadiane placed a bid of ₱165.00', '2024-11-20 04:53:28', 1, 'admin_bid', NULL),
(84, 40, 13, '166.00', 'Justine Gadiane placed a bid of ₱166.00', '2024-11-20 05:45:58', 1, 'admin_bid', NULL),
(85, 42, 13, '160.00', 'Justine Gadiane placed a bid of ₱160.00', '2024-11-20 05:51:41', 1, 'admin_bid', NULL),
(86, 42, 11, '190.00', 'Mercy Flojemon placed a bid of ₱190.00', '2024-11-20 05:51:47', 1, 'admin_bid', NULL),
(87, 42, 13, '200.00', 'Justine Gadiane placed a bid of ₱200.00', '2024-11-20 05:51:53', 1, 'admin_bid', NULL),
(88, 41, 13, '157.00', 'Your payment of ₱157.00 for sdfhyukiu has been accepted. Your item will be delivered within 7 days.', '2024-11-20 05:58:41', 0, 'payment_status', NULL),
(89, 35, 11, '121.00', 'Your payment of ₱121.00 for rytry has been accepted. Your item will be delivered within 7 days.', '2024-11-20 11:50:39', 0, 'payment_status', NULL),
(90, 43, 13, '120.00', 'Justine Gadiane placed a bid of ₱120.00', '2024-11-20 12:43:17', 1, 'admin_bid', NULL),
(91, 43, 11, '145.00', 'Mercy Flojemon placed a bid of ₱145.00', '2024-11-20 12:43:39', 1, 'admin_bid', NULL),
(92, 43, 11, '145.00', 'Your payment of ₱145.00 for guppy has been accepted. Your item will be delivered within 7 days.', '2024-11-20 12:49:04', 0, 'payment_status', NULL),
(93, 43, 11, '145.00', 'Your payment of ₱145.00 for guppy has been denied. Please contact admin for more information.', '2024-11-20 12:53:30', 0, 'payment_status', NULL),
(94, 43, 11, '145.00', 'Your payment of ₱145.00 for guppy has been accepted. Your item will be delivered within 7 days.', '2024-11-20 12:55:24', 0, 'payment_status', NULL),
(95, 44, 11, '150.00', 'Mercy Flojemon placed a bid of ₱150.00', '2024-11-20 13:00:21', 1, 'admin_bid', NULL),
(96, 43, 11, '145.00', 'Your payment of ₱145.00 for guppy has been denied. Please contact admin for more information.', '2024-11-20 13:07:04', 0, 'payment_status', NULL),
(97, 43, 11, '145.00', 'Your payment of ₱145.00 for guppy has been accepted. Your item will be delivered within 7 days.', '2024-11-20 13:12:31', 0, 'payment_status', NULL),
(98, 45, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-21 01:00:44', 1, 'admin_bid', NULL),
(99, NULL, 13, NULL, 'Justine Gadiane has registered for the event: win streak', '2024-11-21 05:48:23', 0, 'admin_registration', 7),
(100, NULL, 13, NULL, 'Justine Gadiane has registered for the event: win streak', '2024-11-21 05:48:42', 0, 'admin_registration', 7),
(101, 46, 13, '150.00', 'Justine Gadiane placed a bid of ₱150.00', '2024-11-21 05:57:24', 1, 'admin_bid', NULL),
(102, 47, 13, '101.00', 'Justine Gadiane placed a bid of ₱101.00', '2024-12-05 03:13:24', 1, 'admin_bid', NULL),
(103, 48, 13, '134.00', 'Justine Gadiane placed a bid of ₱134.00', '2024-12-05 03:23:04', 1, 'admin_bid', NULL),
(104, 49, 13, '134.00', 'Justine Gadiane placed a bid of ₱134.00', '2024-12-05 03:30:16', 1, 'admin_bid', NULL),
(105, 49, 11, '140.00', 'Mercy Flojemon placed a bid of ₱140.00', '2024-12-05 03:30:36', 1, 'admin_bid', NULL),
(106, 50, 11, '145.00', 'Mercy Flojemon placed a bid of ₱145.00', '2024-12-05 03:34:39', 1, 'admin_bid', NULL),
(107, 50, 11, '146.00', 'Mercy Flojemon placed a bid of ₱146.00', '2024-12-05 03:35:15', 1, 'admin_bid', NULL),
(108, 52, 11, '190.00', 'Mercy Flojemon placed a bid of ₱190.00', '2024-12-05 03:43:34', 1, 'admin_bid', NULL),
(109, 53, 11, '145.00', 'Mercy Flojemon placed a bid of ₱145.00', '2024-12-05 03:47:21', 1, 'admin_bid', NULL),
(110, 53, 11, '147.00', 'Mercy Flojemon placed a bid of ₱147.00', '2024-12-05 03:48:52', 1, 'admin_bid', NULL),
(111, 54, 11, '145.00', 'Mercy Flojemon placed a bid of ₱145.00', '2024-12-05 03:51:19', 1, 'admin_bid', NULL),
(112, 54, 11, '150.00', 'Mercy Flojemon placed a bid of ₱150.00', '2024-12-05 03:51:30', 1, 'admin_bid', NULL),
(113, 54, 11, '159.00', 'Mercy Flojemon placed a bid of ₱159.00', '2024-12-05 03:51:38', 1, 'admin_bid', NULL),
(114, 55, 11, '146.00', 'Mercy Flojemon placed a bid of ₱146.00', '2024-12-05 04:03:49', 1, 'admin_bid', NULL),
(115, 56, 11, '157.00', 'Mercy Flojemon placed a bid of ₱157.00', '2024-12-05 04:08:36', 1, 'admin_bid', NULL),
(116, 56, 11, '190.00', 'Mercy Flojemon placed a bid of ₱190.00', '2024-12-05 04:08:43', 1, 'admin_bid', NULL),
(117, 57, 11, '135.00', 'Mercy Flojemon placed a bid of ₱135.00', '2024-12-05 14:07:09', 1, 'admin_bid', NULL),
(118, 57, 11, '180.00', 'Mercy Flojemon placed a bid of ₱180.00', '2024-12-05 14:07:21', 1, 'admin_bid', NULL),
(119, 58, 11, '231.00', 'Mercy Flojemon placed a bid of ₱231.00', '2024-12-05 14:47:03', 1, 'admin_bid', NULL),
(120, 59, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00', '2024-12-05 14:59:02', 1, 'admin_bid', NULL),
(121, 60, 11, '1501.00', 'Mercy Flojemon placed a bid of ₱1,501.00', '2024-12-05 15:04:15', 1, 'admin_bid', NULL),
(122, 61, 11, '101.00', 'Mercy Flojemon placed a bid of ₱101.00', '2024-12-05 15:14:47', 1, 'admin_bid', NULL),
(123, 61, 11, '110.00', 'Mercy Flojemon placed a bid of ₱110.00', '2024-12-05 15:14:55', 1, 'admin_bid', NULL),
(124, 63, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2024-12-06 11:48:44', 1, 'admin_bid', NULL),
(125, 64, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2024-12-06 11:51:08', 1, 'admin_bid', NULL),
(126, 64, 11, '149.00', 'Mercy Flojemon placed a bid of ₱149.00', '2024-12-06 11:51:13', 1, 'admin_bid', NULL),
(127, 65, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-06 12:06:10', 1, 'admin_bid', NULL),
(128, 66, 11, '151.00', 'Mercy Flojemon placed a bid of ₱151.00', '2024-12-06 12:16:18', 1, 'admin_bid', NULL),
(129, 67, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-06 12:19:32', 1, 'admin_bid', NULL),
(130, 68, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-06 12:23:54', 1, 'admin_bid', NULL),
(131, 68, 11, '132.00', 'Mercy Flojemon placed a bid of ₱132.00', '2024-12-06 12:28:20', 1, 'admin_bid', NULL),
(132, 68, 11, '134.00', 'Mercy Flojemon placed a bid of ₱134.00', '2024-12-06 12:29:26', 1, 'admin_bid', NULL),
(133, 70, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-06 12:30:10', 1, 'admin_bid', NULL),
(134, 70, 11, '139.00', 'Mercy Flojemon placed a bid of ₱139.00', '2024-12-06 12:30:14', 1, 'admin_bid', NULL),
(135, 71, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2024-12-06 13:00:21', 1, 'admin_bid', NULL),
(136, 72, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-06 14:35:01', 1, 'admin_bid', NULL),
(137, 72, 11, '135.00', 'Mercy Flojemon placed a bid of ₱135.00', '2024-12-06 14:35:06', 1, 'admin_bid', NULL),
(138, 73, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-06 14:50:19', 1, 'admin_bid', NULL),
(139, 74, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2024-12-07 03:21:48', 1, 'admin_bid', NULL),
(140, 75, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-07 03:51:32', 1, 'admin_bid', NULL),
(141, 75, 11, '125.00', 'Mercy Flojemon placed a bid of ₱125.00', '2024-12-07 03:51:36', 1, 'admin_bid', NULL),
(142, 76, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-07 04:11:10', 1, 'admin_bid', NULL),
(143, 76, 11, '126.00', 'Mercy Flojemon placed a bid of ₱126.00', '2024-12-07 04:11:16', 1, 'admin_bid', NULL),
(144, 77, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 04:25:03', 1, 'admin_bid', NULL),
(145, 78, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 04:26:47', 1, 'admin_bid', NULL),
(146, 79, 11, '141.00', 'Mercy Flojemon placed a bid of ₱141.00', '2024-12-07 07:47:48', 1, 'admin_bid', NULL),
(147, 80, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-07 07:57:38', 1, 'admin_bid', NULL),
(148, 81, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 08:01:31', 1, 'admin_bid', NULL),
(149, 82, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 08:09:30', 1, 'admin_bid', NULL),
(150, 83, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 13:45:32', 1, 'admin_bid', NULL),
(151, 84, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 13:46:36', 1, 'admin_bid', NULL),
(152, 85, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 13:52:38', 1, 'admin_bid', NULL),
(153, 86, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 14:00:06', 1, 'admin_bid', NULL),
(154, 87, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 14:04:50', 1, 'admin_bid', NULL),
(155, 88, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-07 14:09:21', 1, 'admin_bid', NULL),
(156, 89, 11, '131.00', 'Mercy Flojemon placed a bid of ₱131.00', '2024-12-07 14:22:29', 1, 'admin_bid', NULL),
(157, 90, 11, '121.00', 'Mercy Flojemon placed a bid of ₱121.00', '2024-12-07 14:49:41', 1, 'admin_bid', NULL);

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
  `payment_method` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `product_name`, `quantity`, `price`, `total_price`, `order_date`, `delivery_address`, `status`, `username`, `proof_of_delivery`, `order_received`, `payment_method`) VALUES
(1, 13, 5, 'Moss tree', 3, '1120.00', '3360.00', '2024-05-26', 'east homes 6', 'Delivered', '', 'proof_of_delivery/delivr.jpg', 1, 'COD'),
(2, 13, 1, 'Small Guppy Tank', 2, '500.00', '1000.00', '2024-05-26', 'east homes 6', 'Delivered', '', 'proof_of_delivery/delivr.jpg', 1, 'COD'),
(3, 13, 4, 'Tweeky Wood', 2, '1050.00', '2100.00', '2024-05-27', 'heaven', 'Delivered', '', 'proof_of_delivery/delivr.jpg', 1, 'COD'),
(4, 13, 1, 'Small Guppy Tank', 2, '500.00', '1000.00', '2024-09-24', 'heaven', 'Delivered', '', 'proof_of_delivery/vidu--4-2024-11-30T10_56_54Z.mp4', 0, 'COD'),
(5, 13, 2, 'Guppy Tank Big', 2, '950.00', '1900.00', '2024-12-02', 'heaven', 'Delivered', '', 'proof_of_delivery/att.o-XIssPzipGBOe2jWlLya_MDG8WKVmHvxdNttBb0pgY.png', 1, 'COD'),
(6, 13, 4, 'Tweeky Wood', 1, '1050.00', '1050.00', '2024-12-02', 'heaven', 'Delivered', '', 'proof_of_delivery/att.NsDIfKLoxGJul1IZI-x6kCLXAQXGF8n7Lu8TrJmH6PU.png', 1, 'COD');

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
(11, 90, 11, '121.00', 'Your payment of ₱121.00 for lulj has been accepted.', '2024-12-07 22:51:35', 1, 'payment_status', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pdf_files`
--

CREATE TABLE `pdf_files` (
  `file_id` int(11) NOT NULL,
  `file_name` varchar(100) NOT NULL,
  `file_data` longblob NOT NULL,
  `showcase_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pdf_files`
--

INSERT INTO `pdf_files` (`file_id`, `file_name`, `file_data`, `showcase_id`, `title`, `date`) VALUES
(1, 'event winners.pdf', 0x255044462d312e350a25e2e3cfd30a372030206f626a0a3c3c0a2f54797065202f466f6e7444657363726970746f720a2f466f6e744e616d65202f54696d65732332304e6577233230526f6d616e2c426f6c640a2f466c6167732033320a2f4974616c6963416e676c6520300a2f417363656e74203839310a2f44657363656e74202d3231360a2f436170486569676874203637370a2f4176675769647468203432370a2f4d6178576964746820323535380a2f466f6e74576569676874203730300a2f58486569676874203235300a2f4c656164696e672034320a2f5374656d562034320a2f466f6e7442426f78205b2d353538202d3231362032303030203637375d0a3e3e0a656e646f626a0a382030206f626a0a5b3235302030203020302030203020302030203020302030203020302030203020302030203020302030203020302030203020302030203020302030203020302030203020302030203020302036363720302030203020302030203020302030203020302030203020302030203636372030203020302030203020302030203020302030203020302035303020302030203020343434203020302035353620323738203020353536203237382030203535362035303020302030203434342033383920333333203020353030203732325d0a656e646f626a0a362030206f626a0a3c3c0a2f54797065202f466f6e740a2f53756274797065202f54727565547970650a2f4e616d65202f46310a2f42617365466f6e74202f54696d65732332304e6577233230526f6d616e2c426f6c640a2f456e636f64696e67202f57696e416e7369456e636f64696e670a2f466f6e7444657363726970746f722037203020520a2f4669727374436861722033320a2f4c61737443686172203131390a2f5769647468732038203020520a3e3e0a656e646f626a0a31302030206f626a0a3c3c0a2f54797065202f466f6e7444657363726970746f720a2f466f6e744e616d65202f54696d65732332304e6577233230526f6d616e0a2f466c6167732033320a2f4974616c6963416e676c6520300a2f417363656e74203839310a2f44657363656e74202d3231360a2f436170486569676874203639330a2f4176675769647468203430310a2f4d6178576964746820323631340a2f466f6e74576569676874203430300a2f58486569676874203235300a2f4c656164696e672034320a2f5374656d562034300a2f466f6e7442426f78205b2d353638202d3231362032303436203639335d0a3e3e0a656e646f626a0a31312030206f626a0a5b3235302030203020302030203020302030203333332033333320302030203020333333203235302030203530302035303020353030203530302035303020353030203530302035303020353030203530302030203020302030203020302030203732322036363720363637203732322036313120353536203732322030203020302037323220363131203838392037323220373232203535362030203020353536203631312037323220302030203020302030203020302030203020302030203434342035303020343434203530302034343420333333203530302035303020323738203020302032373820373738203530302035303020353030203530302033333320333839203237382035303020353030203732322030203530305d0a656e646f626a0a392030206f626a0a3c3c0a2f54797065202f466f6e740a2f53756274797065202f54727565547970650a2f4e616d65202f46320a2f42617365466f6e74202f54696d65732332304e6577233230526f6d616e0a2f456e636f64696e67202f57696e416e7369456e636f64696e670a2f466f6e7444657363726970746f72203130203020520a2f4669727374436861722033320a2f4c61737443686172203132310a2f576964746873203131203020520a3e3e0a656e646f626a0a31332030206f626a0a3c3c0a2f54797065202f466f6e7444657363726970746f720a2f466f6e744e616d65202f417269616c0a2f466c6167732033320a2f4974616c6963416e676c6520300a2f417363656e74203930350a2f44657363656e74202d3231300a2f436170486569676874203732380a2f4176675769647468203434310a2f4d6178576964746820323636350a2f466f6e74576569676874203430300a2f58486569676874203235300a2f4c656164696e672033330a2f5374656d562034340a2f466f6e7442426f78205b2d363635202d3231302032303030203732385d0a3e3e0a656e646f626a0a31342030206f626a0a5b3237385d0a656e646f626a0a31322030206f626a0a3c3c0a2f54797065202f466f6e740a2f53756274797065202f54727565547970650a2f4e616d65202f46330a2f42617365466f6e74202f417269616c0a2f456e636f64696e67202f57696e416e7369456e636f64696e670a2f466f6e7444657363726970746f72203133203020520a2f4669727374436861722033320a2f4c617374436861722033320a2f576964746873203134203020520a3e3e0a656e646f626a0a31352030206f626a0a3c3c0a2f54797065202f4578744753746174650a2f424d202f4e6f726d616c0a2f636120310a3e3e0a656e646f626a0a31362030206f626a0a3c3c0a2f54797065202f4578744753746174650a2f424d202f4e6f726d616c0a2f434120310a3e3e0a656e646f626a0a31372030206f626a0a3c3c0a2f46696c746572202f466c6174654465636f64650a2f4c656e67746820313332330a3e3e0a73747265616d0a789cc59adb6edb461086ef05e81df6922ca035f7c03d004180fad883ddbab08a5e34bd606dda322a538e2527e8db7766a9c8b6c80d2a7b96c945008a94ff9fc3d94f33c3657be7ecddbbbdb3831f0f59b1775a35372cab9bc9f90ff9fbf76cfff0807d1c8f0a5ee03fe78c67052b7dc925735a702fd9433d1efdf11d6bc6a3fde978b4772c9894bc706c7a3d1e09b8b86082090b5fb0cc6acf4b36bd83cb4e2e2cbb59c21f6637e1c8ad8f4ec6a33fb369aeb3db7ca2b37faaf96c918b227b6896ece8539d0b91352b96fbec733e29db6b9a26173aab1ff289cc96f95f6cfad37874044e7e1b8fde6e5c0bcfbd7a663cf85ddb642fd5d8d1d90163cf82295e153fd963c3c3f7a566566a6eddce3e24b50fe33d5762671f8adc87d55c747d08fe9634507df95b186e444c8fbd45aeeff684105c47e57ec9cbac5e34b80aa6f9c465f50a3e80f4575945ee440ac3ad8f399990cb4985093e549ca5843c8ea9ed0384ea258675859861c89e1638ec62b6f89c9bf6a30f195e2296f034daebcee7159cbbac73977dc8a91d6b5dd22762df5ad5e46b553b6eeccecc28c97d408ae92ecb653266f4eb256346bfdcc56d85c979970bbb4eea9a1d876cbec1249ead2065dbe40ec7706e8947b367291ed603a226a47905b90dbfc0e4b7a15c1108d07f1be4c051ce721b4d0afabbf38a4b13933b5b2ce131ac69f3da954c9649a5775c764d1e401a2ce6e871f190dbec1a53e3718e34ec9230172a0b97569740c39a1e87d295319f842c34d40c2aade46ef7fac992fbd09697dd7a52a56261442f150b237227c0b03683afae218303f696337a135e73a96226e84ba74270e1070bb184276aa3213ead423b167e4b9ed750c748844dc0fdcbe2c9b4b5139cbc84e304b4d0a2e422fa440881e1c8172a9c117a6760786a1fda1beebb3e742a6044f452012322f73d00a3ad8bea39163de137afcd6248547a72c84271a7626ee8c9210aecf1868a35b6942a1a6bac8120b02d2e8ee608821bf8af6a56a1dc7c0248b3ec00a4edbea0d2807203e853e3797a8858f395874308115190af5e2bb0d8dd798c453ec7d2da70d92570990c23fd7ac930d22f7798af2796cbcb5034235096f41e203f7d19f3400e0fe114f70346d879ae554c6e7b64d31f71604609c858e55bb8a067c5badda30d4eef12251ff16a29c2995d59413ee355f03dd3859649c58a885e2a5644e4b04779bcbfff370c63122122229d0a118305b6454444ee457d415edae8023b8b88f4ef5846061c7dc4c7fa58b3f3ea4bdd82dd0fd62b618cffcd4a1b577c257294b8229f2e2b0bd6e5eeb8221f2f2badb9ef72d326c355bf5e325cf5cbfd8cc5f962f386845ebd843f50c6d4e989555a5ea8e1626b242fa37777b279bbd75cb1835975970b97dd87382f1a36f40445e1eb70dac0f42e4cf299ab12fe35efce05f9d0557a8d4f7bdb884b4588885e2a4244e47e852c6eab701c0d267871248c43dd883c3d226cc9cb0183eb04122922b7296a9e00102ac7eb4dd713c6dd080b1b3a9fc9fae5f58b3734c9ea0a859370491cabdec54a3e7895c6ff8f17ed5d23e49357a94311bd6dc427a346bf5e326af4cb9d2de6d0a5cf37099da0152ab0158ac827a086459dc1820b9d1714f411b9ed69c9e9ed27ac1afec69d2b2da4371dc917720cd88bc0472a6a9d9019927ccc2a85e37af79d2e927ccc2a70fcd405ae28e8a1212c37654c903eafa5c176202277817bb316216faff027b1ba85da639ea6e187fb96366624c1f6388df3c4a1c28cdbe3a0648ec86de3236c0cb98378874d468feda463f584eecd96a2ce60e3dbef75c1e2b1e8de62da664a18c3958f69bf1171ff0176c3c26c0a656e6473747265616d0a656e646f626a0a352030206f626a0a3c3c0a2f54797065202f506167650a2f4d65646961426f78205b302030203539352e32203834312e39325d0a2f5265736f7572636573203c3c0a2f466f6e74203c3c0a2f46312036203020520a2f46322039203020520a2f4633203132203020520a3e3e0a2f457874475374617465203c3c0a2f475337203135203020520a2f475338203136203020520a3e3e0a2f50726f63536574205b2f504446202f54657874202f496d61676542202f496d61676543202f496d616765495d0a3e3e0a2f436f6e74656e7473203137203020520a2f47726f7570203c3c0a2f54797065202f47726f75700a2f53202f5472616e73706172656e63790a2f4353202f4465766963655247420a3e3e0a2f54616273202f530a2f537472756374506172656e747320300a2f506172656e742032203020520a3e3e0a656e646f626a0a31382030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b305d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a32302030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b315d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a32312030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b325d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a32322030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b335d0a2f50203233203020520a2f50672035203020520a3e3e0a656e646f626a0a32332030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3232203020525d0a2f50203234203020520a3e3e0a656e646f626a0a32342030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3233203020525d0a2f50203139203020520a3e3e0a656e646f626a0a32352030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b345d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a32362030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b355d0a2f50203237203020520a2f50672035203020520a3e3e0a656e646f626a0a32372030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3236203020525d0a2f50203238203020520a3e3e0a656e646f626a0a32382030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3237203020525d0a2f50203139203020520a3e3e0a656e646f626a0a32392030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b365d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a33302030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b375d0a2f50203331203020520a2f50672035203020520a3e3e0a656e646f626a0a33312030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3330203020525d0a2f50203332203020520a3e3e0a656e646f626a0a33322030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3331203020525d0a2f50203139203020520a3e3e0a656e646f626a0a33332030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b385d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a33342030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b395d0a2f50203335203020520a2f50672035203020520a3e3e0a656e646f626a0a33352030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3334203020525d0a2f50203336203020520a3e3e0a656e646f626a0a33362030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3335203020525d0a2f50203139203020520a3e3e0a656e646f626a0a33372030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b31305d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a33382030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b31315d0a2f50203339203020520a2f50672035203020520a3e3e0a656e646f626a0a33392030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3338203020525d0a2f50203430203020520a3e3e0a656e646f626a0a34302030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3339203020525d0a2f50203139203020520a3e3e0a656e646f626a0a34312030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b31325d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a34322030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b31335d0a2f50203433203020520a2f50672035203020520a3e3e0a656e646f626a0a34332030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3432203020525d0a2f50203434203020520a3e3e0a656e646f626a0a34342030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3433203020525d0a2f50203139203020520a3e3e0a656e646f626a0a34352030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b31345d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a34362030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b31355d0a2f50203437203020520a2f50672035203020520a3e3e0a656e646f626a0a34372030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3436203020525d0a2f50203438203020520a3e3e0a656e646f626a0a34382030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3437203020525d0a2f50203139203020520a3e3e0a656e646f626a0a34392030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b31365d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a35302030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b31375d0a2f50203531203020520a2f50672035203020520a3e3e0a656e646f626a0a35312030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3530203020525d0a2f50203532203020520a3e3e0a656e646f626a0a35322030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3531203020525d0a2f50203139203020520a3e3e0a656e646f626a0a35332030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b31385d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a35342030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b31395d0a2f50203535203020520a2f50672035203020520a3e3e0a656e646f626a0a35352030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3534203020525d0a2f50203536203020520a3e3e0a656e646f626a0a35362030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3535203020525d0a2f50203139203020520a3e3e0a656e646f626a0a35372030206f626a0a3c3c0a2f53202f500a2f54797065202f537472756374456c656d0a2f4b205b32305d0a2f50203139203020520a2f50672035203020520a3e3e0a656e646f626a0a35382030206f626a0a3c3c0a2f53202f4c426f64790a2f54797065202f537472756374456c656d0a2f4b205b32315d0a2f50203539203020520a2f50672035203020520a3e3e0a656e646f626a0a35392030206f626a0a3c3c0a2f53202f4c490a2f54797065202f537472756374456c656d0a2f4b205b3538203020525d0a2f50203630203020520a3e3e0a656e646f626a0a36302030206f626a0a3c3c0a2f53202f4c0a2f54797065202f537472756374456c656d0a2f4b205b3539203020525d0a2f50203139203020520a3e3e0a656e646f626a0a31392030206f626a0a3c3c0a2f53202f506172740a2f54797065202f537472756374456c656d0a2f4b205b3138203020522032302030205220323120302052203234203020522032352030205220323820302052203239203020522033322030205220333320302052203336203020522033372030205220343020302052203431203020522034342030205220343520302052203438203020522034392030205220353220302052203533203020522035362030205220353720302052203630203020525d0a2f502033203020520a3e3e0a656e646f626a0a36312030206f626a0a3c3c0a2f4e756d73205b30205b3138203020522032302030205220323120302052203232203020522032352030205220323620302052203239203020522033302030205220333320302052203334203020522033372030205220333820302052203431203020522034322030205220343520302052203436203020522034392030205220353020302052203533203020522035342030205220353720302052203538203020525d5d0a3e3e0a656e646f626a0a342030206f626a0a3c3c0a2f466f6f746e6f7465202f4e6f74650a2f456e646e6f7465202f4e6f74650a2f54657874626f78202f536563740a2f486561646572202f536563740a2f466f6f746572202f536563740a2f496e6c696e655368617065202f536563740a2f416e6e6f746174696f6e202f536563740a2f4172746966616374202f536563740a2f576f726b626f6f6b202f446f63756d656e740a2f576f726b7368656574202f506172740a2f4d6163726f7368656574202f506172740a2f43686172747368656574202f506172740a2f4469616c6f677368656574202f506172740a2f536c696465202f506172740a2f4368617274202f536563740a2f4469616772616d202f4669677572650a3e3e0a656e646f626a0a332030206f626a0a3c3c0a2f54797065202f53747275637454726565526f6f740a2f526f6c654d61702034203020520a2f4b205b3139203020525d0a2f506172656e7454726565203631203020520a2f506172656e74547265654e6578744b657920310a3e3e0a656e646f626a0a322030206f626a0a3c3c0a2f54797065202f50616765730a2f4b696473205b35203020525d0a2f436f756e7420310a3e3e0a656e646f626a0a312030206f626a0a3c3c0a2f54797065202f436174616c6f670a2f50616765732032203020520a2f4c616e672028656e2d5553290a2f53747275637454726565526f6f742033203020520a2f4d61726b496e666f203c3c0a2f4d61726b656420747275650a3e3e0a3e3e0a656e646f626a0a36322030206f626a0a3c3c0a2f417574686f72202853616e63686169204465206c612070617a290a2f43726561746f72203c4645464630303444303036393030363330303732303036463030373330303646303036363030373430304145303032303030353730303646303037323030363430303230303033323030333030303331303033363e0a2f4372656174696f6e446174652028443a32303234303532363136313735382b303027303027290a2f50726f647563657220287777772e696c6f76657064662e636f6d290a2f4d6f64446174652028443a32303234303532363136313735395a290a3e3e0a656e646f626a0a787265660a302036330a3030303030303030303020363535333520660d0a30303030303037353737203030303030206e0d0a30303030303037353230203030303030206e0d0a30303030303037343130203030303030206e0d0a30303030303037313237203030303030206e0d0a30303030303033333730203030303030206e0d0a30303030303030343936203030303030206e0d0a30303030303030303135203030303030206e0d0a30303030303030323731203030303030206e0d0a30303030303031323431203030303030206e0d0a30303030303030363835203030303030206e0d0a30303030303030393337203030303030206e0d0a30303030303031363837203030303030206e0d0a30303030303031343237203030303030206e0d0a30303030303031363635203030303030206e0d0a30303030303031383539203030303030206e0d0a30303030303031393136203030303030206e0d0a30303030303031393733203030303030206e0d0a30303030303033363934203030303030206e0d0a30303030303036373232203030303030206e0d0a30303030303033373637203030303030206e0d0a30303030303033383430203030303030206e0d0a30303030303033393133203030303030206e0d0a30303030303033393930203030303030206e0d0a30303030303034303539203030303030206e0d0a30303030303034313237203030303030206e0d0a30303030303034323030203030303030206e0d0a30303030303034323737203030303030206e0d0a30303030303034333436203030303030206e0d0a30303030303034343134203030303030206e0d0a30303030303034343837203030303030206e0d0a30303030303034353634203030303030206e0d0a30303030303034363333203030303030206e0d0a30303030303034373031203030303030206e0d0a30303030303034373734203030303030206e0d0a30303030303034383531203030303030206e0d0a30303030303034393230203030303030206e0d0a30303030303034393838203030303030206e0d0a30303030303035303632203030303030206e0d0a30303030303035313430203030303030206e0d0a30303030303035323039203030303030206e0d0a30303030303035323737203030303030206e0d0a30303030303035333531203030303030206e0d0a30303030303035343239203030303030206e0d0a30303030303035343938203030303030206e0d0a30303030303035353636203030303030206e0d0a30303030303035363430203030303030206e0d0a30303030303035373138203030303030206e0d0a30303030303035373837203030303030206e0d0a30303030303035383535203030303030206e0d0a30303030303035393239203030303030206e0d0a30303030303036303037203030303030206e0d0a30303030303036303736203030303030206e0d0a30303030303036313434203030303030206e0d0a30303030303036323138203030303030206e0d0a30303030303036323936203030303030206e0d0a30303030303036333635203030303030206e0d0a30303030303036343333203030303030206e0d0a30303030303036353037203030303030206e0d0a30303030303036353835203030303030206e0d0a30303030303036363534203030303030206e0d0a30303030303036393339203030303030206e0d0a30303030303037363931203030303030206e0d0a747261696c65720a3c3c0a2f53697a652036330a2f526f6f742031203020520a2f496e666f203632203020520a2f4944205b3c35313546384432323937344241453442373731464446313638443442343034333e203c41353237454433314531354531323545303635323830353633453439454634433e5d0a3e3e0a7374617274787265660a373933350a2525454f460a, 5, 'Loss streak', '2024-11-15');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) UNSIGNED DEFAULT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `is_featured` int(1) NOT NULL,
  `name` varchar(100) NOT NULL,
  `confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `title`, `body`, `thumbnail`, `date_time`, `category_id`, `user_id`, `is_featured`, `name`, `confirmed`, `admin_id`) VALUES
(12, 'A step by step guide to Guppy breeding', 'Step 1: Select the fish you want to breed. Keep in mind the number of fish you want to breed, each fish’s coloring, and the shape of their tails. If you choose two fish to breed who have the same color patterns, the fry will also have that color pattern. The same principle applies for fin shape. Number of fish: Generally, you will want to select one male and two or three female guppies for breeding. When there is a ratio of one to one, the male often becomes aggressive, chasing the female around the tank. With a one to three ratio, the male’s attention is split between three females, making breeding a less stressful process for the females.[1] Color pattern: There are several basic guppy patterns. These include Wild (grey or olive coloring), Albino (light colors or white with red eyes,) Blonde (light colors with black pigment,) and Blue (shimmering blue color.) Tail shape: The shape of guppy tails can range from a rounded back fin to a sword-like shape. There are many different shapes and sizes that guppy tails come in, but the most common are the Delta (which is a large triangular shape,) the Fantail (which is shaped like a fan,) and the Round tail (which is a small, round shape.) Step 2: Select the breeding tank. You should select a 10 to 20 gallon tank with a heater and a gentle filter. You want the filter to be gentle because otherwise the baby guppies (which are called fry) could be sucked up the filter and killed. If you think your filter is too strong, cover the opening of the filter with sheer tights. The tights will allow the water to be filtered, but will also protect the fry. Step 3: Set up the tank. Sadly, guppy parents can turn rather cannibalistic so you will need to provide the fry with hiding places for after they are born. Guppy fry tend to sink, so use low-floating plants for their cover. Some high cover is also required as healthy fry will swim upwards.[2] Do not use any substrate. Substrates are the rocks/imitation rocks used to cover the bottoms of fish tanks. A bare bottom tank is good for fry as it cleans easily and you can record how many fry are alive or how much they eat. Java moss or spawning moss provides a nice hiding spot for guppy fry. Step 4: Adjust the tank for your fish’s needs. Set the temperature to around 77-80 degrees Fahrenheit (25 to 26.66 C) while the females and male are in the tank together. Before you place the guppies in the breeding tank, purchase food with a higher nutritional value in order to promote healthy breeding. Step 5: Place the guppies in the breeding tank. At this point, all you can do is wait for your fish to breed. Place the male back in the regular tank when you notice that your female(s) are pregnant. You can tell whether a female fish is pregnant or not by looking to see if there is a dark mark on her abdomen. This mark is called a gravid spot. All female fish will develop this when pregnant, but it becomes noticeably darker when the eggs have been fertilized.[3] Step 6: Know when your fish is about to give birth. Generally, the gestation period will take 26 to 31 days. When your female guppy is ready to give birth, her stomach will be very large and her gravid spot will be a deep black (or dark maroon if you are breeding albino or blond guppies.) Her stomach will also square off like a cardboard box rather than growing rounder. Be prepared for the fact that guppies give birth to live babies and not eggs. You will have to monitor your pregnant female closely so that you are there when she gives birth so that you can remove her from the tank immediately after (she may eat her babies otherwise.) Some signs of a fish going into labor are: being very still and secluding herself, shivering (contractions), hanging out near the heater, or a change in appetite (including refusing to eat, or spitting her food out.)[4]', 'image/g1.jpg', '2024-05-26 14:58:30', 2, 0, 1, 'Mercy Flojemon', 1, 0),
(13, 'Taking Care of the Fry', 'Step 1: \r\n      Remove your female fish from the breeding tank once the fry have been born. While this may seem like a cruel practice, guppy fry are actually born fully prepared to survive on their own. Also, as stated about, mother guppies can occasionally become cannibalistic and will eat their babies.[5]\r\nIf you are not able to be there when your female gives birth, make sure to provide the fry lots of aquarium plants to hide in.\r\n\r\nStep 2:\r\n    \r\nKeep the tank clean and at a healthy temperature. Fry need to live in a tank that is around 78 degrees F (25.5 degrees C.) Keep your tank at this temperature until the fry are fully grown. The tank will also need to be cleaned often. Siphon the tank carefully every time it gets too dirty and do 40% water changes every few days to keep the water clean.\r\n\r\nStep 3:\r\n    Feed the fry the right food. Guppy fry eat brine shrimp, micro-worms or powdered flakes. They should be fed twice a day. Guppies enjoy both meat and vegetables. You should feed your guppies vegetable flakes, as well as standard flakes. Remember that fry are tiny and if you place too much food in the tank, the excess food that goes bad while sitting in the water could make your fry sick, or even kill them.[6]\r\nNewborn fry should be fed recently hatched brine shrimp so that the guppies reach their greatest growth potential. If you want to give your guppies a treat, place a small amount of boiled spinach in their tank.\r\n\r\nStep 4:\r\n   Take steps to ensure that your fry are healthy. This means removing any fry that have died. Dead fry will float to the top of the tank, making it easy to scoop them up. Keep track of how many fry die. If you notice that there is a high amount of fry death, you will want to figure out what is killing them. Change the water and switch to a different type of food. Any accumulated waste is bad for guppy health.\r\n\r\nStep 5:\r\n   \r\nMove the fry to the normal tank when they get big enough. When the fry are a good size, or about a month and a half to two months old, they will be ready to fend for themselves outside of the breeding tank. You can put them into your normal tank with non-aggressive fish, sell them to your local pet store, or give them to friends as gifts.\r\n', 'image/fry.jpg', '2024-05-26 15:02:28', 2, 0, 0, 'Fins', 1, 0),
(14, '5 steps to master Flowerhorn Breeding', 'To achieve successful Flowerhorn fish breeding, it’s essential to follow specific steps that ensure a smooth process. And when I say smooth, I mean it. Flowerhorns are known for their aggressiveness, so any missteps in the breeding process can lead to significant consequences. That’s why the following five-step guide serves as a complete guide for achieving successful Flowerhorn breeding.\r\n\r\n1. Choosing Parent Flowerhorns:\r\nChoosing the parent female and parent male Flowerhorn fish is the most important step in creating Flowerhorn fries. If you pick the wrong parent fish, the whole flowerhorn breeding plan might not work, and the fries might not turn out the way you hoped. This could waste your time, food, and hope. Let’s start learning how to pick the perfect parent fish for Flowerhorn breeding.\r\n\r\nWhether you want to mix different types of Flowerhorns or keep them the same, there are a few important things to think about: You should identify male and female flowerhorn.\r\nAge of Flowerhorn: Female Flowerhorns grow up in about 5 to 6 months, while the male ones take about 8 months to become adults. This is the important step to get fertilization of eggs.\r\nSize of the parent: When Flowerhorns make babies, they can sometimes get a bit aggressive and damage their kok, fin, and body organs. To avoid problems, it’s better if the male Flowerhorn is a little bit bigger than the female. Here’s an idea of how much bigger he should be:\r\nDewormed Parent: Breeding the dewormed flowerhorn parent has shown good results in terms of fertility as well as fry-to-sized ratios\r\nThe male Fish: About 40% bigger than the female.\r\n\r\n2. Setting Up the Breeding Environment:\r\nThe next important step is to set up the aquarium tank for Flowerhorn breeding. The tank should be spacious enough to accommodate two large Flowerhorns. Ensure that both parents are in good health, and they should be fed before starting the breeding process. Check and maintain good water conditions. Install the filtration system, heater, and air pump. Once these initial setups are complete, proceed with the following steps. Introducing the Parent Flowerhorns Add the parent Flowerhorns to the same aquarium tank, using a transparent glass or mesh divider in between. This allows both parents to see each other. During this time, it’s okay to provide some food for the Flowerhorns, but be careful not to overfeed. Offering live food like bloodworms is a good option. Follow this procedure for a few days until the female Flowerhorn displays the anal tube (egg tube) drop.\r\n\r\n3. The Breeding Day:\r\nOnce the female drops her egg tube, you can remove the divider and place a plain plate inside the aquarium. Typically, breeders use a clay plate for Flowerhorn breeding. Expect the parent fish to show some aggression during this time. It’s crucial for breeders to closely monitor their behavior. If any issues arise, be prepared to intervene and provide appropriate care. This step takes a bit of time, and it’s important not to disturb the fish. Creating a quiet and well-silent environment is recommended.\r\n\r\nFollowing the Aggression Phase Once the initial aggressiveness reduces, the parent fish may become more receptive to mating. You can identify this by noticing the following behaviors:\r\n\r\nThe female starts to clean the plate, ensuring it’s free from germs.\r\nThe aggression levels drop significantly, usually around 95%.\r\nAfter the cleaning process, the female will proceed to lay eggs on the plate, while the male fertilizes them. This marks the completion of the breeding day.\r\n\r\n4. From Eggs to Hatching Day:\r\nAfter the process of laying eggs and fertilization is complete, many breeders choose to move the flowerhorns to a separate tank with the same water conditions. This is because there’s a possibility that the fish might damage or occasionally consume the eggs. So, it’s safer to relocate the parent fish. Once they’ve been moved, the plate with the eggs should be positioned vertically against the aquarium wall, and an air pump should be placed nearby. This ensures adequate oxygen supply to the eggs and helps prevent sudden attacks by fungi and bacteria. Some breeders also opt to add a small amount of methylene blue to the water to ward off fungal attacks on the eggs. The hatching process can take anywhere from a few days to several weeks, depending on factors like water conditions, genetics, and the specific breed. Once hatching occurs, the real challenge begins. Typically, a female flowerhorn lays between 500 to 3000 eggs in one batch. However, only a small percentage, usually around 5 to 10%, will successfully hatch.\r\n\r\n5. Fry Care:\r\nAfter the Flowerhorn eggs hatch, the fry will disperse throughout the aquarium tank. The water might become cloudy after a long period. It’s important to adjust the strength of the filtration system to prevent the tiny fry from being sucked into it. Once the Flowerhorn fry starts to swim freely, it’s time to start feeding them. Since these fry are very small, it can be quite challenging to find food that fits their tiny mouths. The best way to ensure their survival is by providing live food. Breeding feeds like brine shrimp, vinegar eels, and Moina is commonly used as the initial food for Flowerhorn fry. These have shown excellent results across various types of Flowerhorn breeds', 'image/flwrhrn.jpg', '2024-05-26 15:06:48', 3, 0, 0, 'Justine Gadiane', 1, 0),
(15, 'Flowerhorn breeding', 'This is the breeding of flowerhorn', 'image/flwrhrn.jpg', '2024-06-04 00:03:47', 3, 0, 0, 'Justine Gadiane', 0, 0);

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
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `quantity`, `purchased_price`, `price`, `image`, `last_updated`, `category`, `quantity_added`, `username`) VALUES
(1, 'Small Guppy Tank', 86, '450.00', '500.00', 'ff.jpg', '2024-10-08 06:53:56', 'tank', 0, ''),
(2, 'Guppy Tank Big', 70, '900.00', '950.00', 'guppy tank.jpg', '2024-09-24 17:05:03', 'tank', 0, ''),
(3, 'Flourite Dark 5g', 55, '1500.00', '1600.00', 'subs.jpg', '2024-10-02 14:26:21', 'substrate', 0, ''),
(4, 'Tweeky Wood', 50, '950.00', '1050.00', 'tweeky.jpg', '2024-10-02 09:42:26', 'ornaments', 0, ''),
(5, 'Moss tree', 55, '1020.00', '1120.00', 'mossss.jpg', '2024-10-02 15:05:00', 'ornaments', 0, '');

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
(1, 11, 7, 'merc1', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Guppy', '09205236422'),
(2, 11, 7, 'merc2', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Flowerhorn', '09205236422'),
(3, 11, 7, 'merc3', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Flowerhorn', '09205236422'),
(4, 11, 7, 'merc3', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Guppy', '09205236422'),
(5, 11, 7, 'joe', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Guppy', '09205236422'),
(6, 11, 7, 'rowel', 1, '[\"apps.65321.14343301090572358.200.png\"]', '', 'apps.65321.14343301090572358.200.png', 'Guppy', '09205236422'),
(7, 11, 7, 'rowelw', 1, '[\"logo1.png\"]', '', 'AnimeVerseCreations1.png', 'Flowerhorn', '09205236422'),
(8, 11, 7, 'sai sai', 1, '[\"ANIME CREATIONS1.png\"]', '', 'AnimeVerseCreations1.png', 'Guppy', '09205236422'),
(9, 13, 7, 'sai sai', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS1.png', 'Guppy', '09197639801'),
(10, 13, 7, 'di mo na alam', 1, '[\"Picture1.png\"]', '', 'gcashr2.png', 'Flowerhorn', '09197639801'),
(11, 13, 7, 'lower', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(12, 13, 7, 'lower1', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(13, 13, 7, 'lower2', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(14, 13, 7, 'lower2', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(15, 13, 7, 'lower2', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(16, 13, 7, 'lower2', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(17, 13, 7, 'lower3', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(18, 13, 7, 'lower4', 1, '[\"eyess.png\"]', '', 'ANIME CREATIONS.png', 'Guppy', '09197639801'),
(19, 11, 8, 'merc', 1, '[\"1st.png\"]', 'Accepted', 'gcashr.png', 'Guppy', '09205236422'),
(20, 11, 1, 'Mercy', 1, '[\"3rd.png\"]', '', 'gcashr.png', 'Flowerhorn', '09205236422'),
(21, 11, 1, 'Mercy1', 1, '[\"3rd.png\"]', '', 'gcashr.png', 'Guppy', '09205236422'),
(22, 11, 1, 'sai sai', 1, '[\"66c5fd118a8f8_1724251409.png\"]', '', 'gcashr.png', 'Guppy', '09205236422'),
(23, 11, 1, 'sai sai1', 1, '[\"66c5fd118a8f8_1724251409.png\"]', '', 'gcashr.png', 'Guppy', '09205236422');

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
(1, 18, 13, 7, 'Justine Gadiane has registered for the event: win streak', '2024-11-21 05:51:32', 1, 'admin_registration'),
(3, 20, 11, 1, 'Mercy Flojemon has registered for the event: Tikalhorns', '2024-12-05 14:59:56', 1, 'admin_registration'),
(4, 21, 11, 1, 'Mercy Flojemon has registered for the event: Tikalhorns', '2024-12-06 11:48:27', 1, 'admin_registration'),
(5, 22, 11, 1, 'Mercy Flojemon has registered for the event: Tikalhorns', '2024-12-06 12:03:40', 1, 'admin_registration'),
(6, 23, 11, 1, 'Mercy Flojemon has registered for the event: Tikalhorns', '2024-12-06 12:08:21', 1, 'admin_registration');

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
(9, 1, 3, '2024-10-08');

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
(6, 6, 0, '2024-12-02', 'Justine Gadiane', '0', 1, '950.00', '1050.00', '1050.00', '100.00');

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
(1, 0, 0, 'Tikalhorns', '2024-12-07', 'San Enrique, Municipal Hall', 250, 'Guppy and Flowerhorn', 'uploads/Aquatic.jpg', 'Open for Fish keepers around Bacolod City', '');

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
(12, '', 'S', NULL, '12 S', 'Guppy', 0, 0);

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
(1, 1, 'Tank Cleaning', '2024-11-20', 'system', 0),
(6, 1, 'Feed Fish', '2024-11-14', 'system', 1),
(7, 6, 'Water Change', '2024-11-27', 'system', 0),
(8, 6, 'Feed Fish', '2024-11-14', 'system', 1),
(9, 8, 'Water Change', '2024-11-27', 'system', 0),
(10, 8, 'Feed Fish', '2024-11-14', 'system', 1),
(11, 12, 'Tank Cleaning', '2024-11-20', 'system', 1),
(12, 12, 'Feed Fish', '2024-11-14', 'system', 1),
(13, 4, 'Tank Cleaning', '2024-11-20', 'system', 0),
(14, 4, 'Feed Fish', '2024-11-14', 'system', 0),
(15, 5, 'Tank Cleaning', '2024-11-20', 'system', 0),
(16, 5, 'Feed Fish', '2024-11-14', 'system', 0),
(17, 9, 'Water Change', '2024-11-27', 'system', 0),
(18, 9, 'Feed Fish', '2024-11-14', 'system', 1),
(19, 2, 'Tank Cleaning', '2024-12-12', 'system', 0),
(20, 2, 'Feed Fish', '2024-12-06', 'system', 0);

-- --------------------------------------------------------

--
-- Table structure for table `task_reminders`
--

CREATE TABLE `task_reminders` (
  `reminder_id` int(11) NOT NULL,
  `task_id` int(11) DEFAULT NULL,
  `reminder_sent` tinyint(1) DEFAULT 0,
  `reminder_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  `stage_number` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `timeline_events`
--

INSERT INTO `timeline_events` (`timeline_id`, `phase`, `image_path`, `details`, `created_at`, `stage_number`) VALUES
(1, 'Select the fish you want to breed.', 'uploads/1st.png', 'When breeding guppies, it’s important to consider the number of fish, their color patterns, and tail shapes. Ideally, select one male and two or three females to reduce stress during the breeding process. A 1:1 male-to-female ratio can lead to aggression, with the male constantly chasing the female, while a 1:3 ratio divides the male’s attention, creating a more balanced environment. Color patterns and tail shapes are key factors since offspring inherit these traits. Common color patterns include Wild (grey or olive), Albino (light or white with red eyes), Blonde (light with black pigment), and Blue (shimmering blue). Tail shapes, which also pass to the fry, vary widely but often include the Delta (a large triangular shape), the Fantail (fan-shaped), and the Round tail (small and round). Careful selection ensures that the fry will have desirable traits in both color and fin shape.', '2024-12-04 13:35:19', 1),
(2, 'Select the breeding tank. ', 'uploads/2nd.png', 'Select the breeding tank. You should select a 10 to 20 gallon tank with a heater and a gentle filter. You want the filter to be gentle because otherwise the baby guppies (which are called fry) could be sucked up the filter and killed. If you think your filter is too strong, cover the opening of the filter with sheer tights. The tights will allow the water to be filtered, but will also protect the fry.', '2024-12-04 13:35:53', 2),
(3, 'Set up the tank. ', 'uploads/3rd.png', 'Set up the tank. Sadly, guppy parents can turn rather cannibalistic so you will need to provide the fry with hiding places for after they are born. Guppy fry tend to sink, so use low-floating plants for their cover. Some high cover is also required as healthy fry will swim upwards. Do not use any substrate. Substrates are the rocks/imitation rocks used to cover the bottoms of fish tanks. A bare bottom tank is good for fry as it cleans easily and you can record how many fry are alive or how much they eat.  Java moss or spawning moss provides a nice hiding spot for guppy fry.', '2024-12-04 13:36:31', 3),
(4, 'Adjust the tank for your fish’s needs.', 'uploads/4th.png', 'Adjust the tank for your fish’s needs. Set the temperature to around 77-80ºF (25 to 27C) while the females and male are in the tank together. Before you place the guppies in the breeding tank, purchase food with a higher nutritional value in order to promote healthy breeding.', '2024-12-04 13:37:08', 4),
(5, 'Place the guppies in the breeding tank.', 'uploads/5th.png', 'Place the guppies in the breeding tank. At this point, all you can do is wait for your fish to breed. Place the male back in the regular tank when you notice that your female(s) are pregnant. You can tell whether a female fish is pregnant or not by looking to see if there is a dark mark on her abdomen. This mark is called a gravid spot. All female fish will develop this when pregnant, but it becomes noticeably darker when the eggs have been fertilized.', '2024-12-04 13:37:39', 5),
(6, 'Know when your fish is about to give birth.', 'uploads/6th.png', 'To know when your guppy is about to give birth, monitor her closely during the 26- to 31-day gestation period. As the time approaches, her stomach will become very large, with a squared-off shape resembling a box, and her gravid spot will darken to black or maroon (for albino or blonde guppies). Guppies give birth to live babies, so it’s essential to be present during labor to remove the female immediately after delivery to prevent her from eating the fry. Signs of impending labor include the fish becoming very still, secluding herself, shivering (indicating contractions), staying near the heater, or showing changes in appetite, such as refusing food or spitting it out.', '2024-12-04 13:38:17', 6);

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
  `profile_picture` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `username`, `password`, `registration_date`, `delivery_address`, `phone_number`, `profile_picture`) VALUES
(9, 'Sanchai', 'sanchaidelapaz06@gmail.com', '$2y$10$/9xQLiav/qCxWKe6F.c9HOJjuBiqMkZMRiiNIWfWzucSD7iiDq5kG', '2024-05-17 15:32:54', 'mansi3', '0', ''),
(10, 'Sanchai', 'sai@gmail.com', '$2y$10$.foQzlO5xFYAQoe4LTLwcuJzz0rTyQxSS/y8883ZVs6jDzTcHV9M.', '2024-05-21 10:11:02', 'mansi', '0', ''),
(11, 'Mercy Flojemon', 'mercy@gmail.com', '$2y$10$qc7MzZrN7aL0nqi8K/Omq.PStTb6FMzh.zHHFoCLWVwzTeQ1adS4W', '2024-10-02 12:37:34', 'east homes 6 1', '09205236422', 'profiles/66fd3e8e13c46_1727872654.png'),
(13, 'Justine Gadiane', 'justine@gmail.com', '$2y$10$xtad7FQZjqZijlvIauBvIu1iYNOIXsR7zRCSHpmJcifnklLHNuibW', '2024-10-02 12:35:03', 'heaven', '09197639801', 'profiles/66fd3df7e22ad_1727872503.png');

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
(14, 1, 4, 7, 'merc1', 'Guppy');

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
(13, 90, 11, '121.00', 'Congratulations! You won the auction for lulj with a bid of ₱121.00. Please proceed to payment.', '2024-12-07 22:50:44', 1, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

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
-- Indexes for table `categ`
--
ALTER TABLE `categ`
  ADD PRIMARY KEY (`id_categ`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`);

--
-- Indexes for table `category_awards`
--
ALTER TABLE `category_awards`
  ADD PRIMARY KEY (`award_id`);

--
-- Indexes for table `entry_awards`
--
ALTER TABLE `entry_awards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `award_id` (`award_id`);

--
-- Indexes for table `event_winners`
--
ALTER TABLE `event_winners`
  ADD PRIMARY KEY (`evwinner_id`);

--
-- Indexes for table `fish_inventory`
--
ALTER TABLE `fish_inventory`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  ADD PRIMARY KEY (`payment_notif_id`),
  ADD KEY `auctions_id` (`auctions_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `payment_notifications_ibfk_2` (`user_id`);

--
-- Indexes for table `pdf_files`
--
ALTER TABLE `pdf_files`
  ADD PRIMARY KEY (`file_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_fishfin_db_category` (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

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
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `registration_notifications_ibfk_3` (`showcase_id`);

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
-- Indexes for table `task_reminders`
--
ALTER TABLE `task_reminders`
  ADD PRIMARY KEY (`reminder_id`);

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
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `auctions_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `bid_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `bid_payment`
--
ALTER TABLE `bid_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bid_payment_notifications`
--
ALTER TABLE `bid_payment_notifications`
  MODIFY `bid_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `cat`
--
ALTER TABLE `cat`
  MODIFY `id_cat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category_awards`
--
ALTER TABLE `category_awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `entry_awards`
--
ALTER TABLE `entry_awards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_winners`
--
ALTER TABLE `event_winners`
  MODIFY `evwinner_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fish_inventory`
--
ALTER TABLE `fish_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  MODIFY `payment_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pdf_files`
--
ALTER TABLE `pdf_files`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `registration_notifications`
--
ALTER TABLE `registration_notifications`
  MODIFY `registration_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `restock_history`
--
ALTER TABLE `restock_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `showcase`
--
ALTER TABLE `showcase`
  MODIFY `showcase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tanks`
--
ALTER TABLE `tanks`
  MODIFY `tank_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `task_reminders`
--
ALTER TABLE `task_reminders`
  MODIFY `reminder_id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `winners`
--
ALTER TABLE `winners`
  MODIFY `winners_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `winners_notification`
--
ALTER TABLE `winners_notification`
  MODIFY `winners_notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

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
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cat`
--
ALTER TABLE `cat`
  ADD CONSTRAINT `cat_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`);

--
-- Constraints for table `category`
--
ALTER TABLE `category`
  ADD CONSTRAINT `category_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`);

--
-- Constraints for table `entry_awards`
--
ALTER TABLE `entry_awards`
  ADD CONSTRAINT `entry_awards_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`),
  ADD CONSTRAINT `entry_awards_ibfk_2` FOREIGN KEY (`award_id`) REFERENCES `category_awards` (`award_id`);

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
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `payment_notifications`
--
ALTER TABLE `payment_notifications`
  ADD CONSTRAINT `payment_notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `registration_notifications`
--
ALTER TABLE `registration_notifications`
  ADD CONSTRAINT `registration_notifications_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`),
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
