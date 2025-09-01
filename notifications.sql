-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2024 at 02:04 PM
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
  `notification_type` varchar(20) DEFAULT 'bid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `auctions_id`, `user_id`, `bid_amount`, `message`, `created_at`, `is_read`, `notification_type`) VALUES
(1, 5, 11, '1500.00', 'Mercy Flojemon placed a bid of ₱1,500.00 on again', '2024-11-17 15:21:25', 1, 'bid'),
(2, 4, 11, '1000.00', 'Mercy Flojemon placed a bid of ₱1,000.00 on Try', '2024-11-17 15:21:42', 1, 'bid'),
(3, 6, 11, '101.00', 'Mercy Flojemon placed a bid of ₱101.00 on today', '2024-11-18 04:29:26', 0, 'bid'),
(4, 6, 11, '102.00', 'Mercy Flojemon placed a bid of ₱102.00 on today', '2024-11-18 04:29:42', 0, 'bid'),
(5, 6, 11, '103.00', 'Mercy Flojemon placed a bid of ₱103.00 on today', '2024-11-18 04:30:32', 0, 'bid'),
(6, 7, 11, '1501.00', 'Mercy Flojemon placed a bid of ₱1,501.00 on sd', '2024-11-18 04:33:56', 0, 'bid'),
(7, 8, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00 on asd', '2024-11-18 04:35:50', 0, 'bid'),
(8, 9, 11, '111.00', 'Mercy Flojemon placed a bid of ₱111.00 on guppy', '2024-11-18 04:37:10', 0, 'bid'),
(9, 24, 11, '150.00', 'Mercy Flojemon placed a bid of ₱150.00 on ads', '2024-11-18 05:01:41', 1, 'bid'),
(10, 24, 11, '160.00', 'Mercy Flojemon placed a bid of ₱160.00 on ads', '2024-11-18 05:01:47', 0, 'bid'),
(11, 24, 11, NULL, 'Congratulations! You won the auction for ads. Please contact the admin for further instructions.', '2024-11-18 05:06:56', 0, 'bid'),
(12, 24, 11, NULL, 'Congratulations! You won the auction for ads. Please contact the admin for further instructions.', '2024-11-18 05:06:59', 0, 'bid'),
(13, 24, 11, '160.00', 'Congratulations! You won the auction for ads with a bid of ₱160.00', '2024-11-18 05:09:56', 0, 'bid'),
(15, 24, 11, '170.00', 'Mercy Flojemon placed a bid of ₱170.00 on ads', '2024-11-18 05:21:58', 0, 'bid'),
(16, 25, 11, '160.00', 'Mercy Flojemon placed a bid of ₱160.00 on ads', '2024-11-18 05:23:04', 0, 'bid'),
(17, 25, 11, '160.00', 'Congratulations! You won the auction for ads with a bid of ₱160.00', '2024-11-18 05:23:25', 0, 'bid'),
(18, 25, 11, '160.00', 'Congratulations! You won the auction for ads with a bid of ₱160.00', '2024-11-18 05:23:28', 0, 'bid'),
(19, 25, 11, '170.00', 'Mercy Flojemon placed a bid of ₱170.00 on ads', '2024-11-18 06:04:20', 0, 'bid'),
(20, 25, 11, '180.00', 'Mercy Flojemon placed a bid of ₱180.00 on ads', '2024-11-18 06:05:36', 0, 'bid'),
(21, 25, 11, '190.00', 'Mercy Flojemon placed a bid of ₱190.00 on ads', '2024-11-18 06:08:30', 0, 'user_bid'),
(22, 25, 11, '190.00', 'New bid: Mercy Flojemon placed a bid of ₱190.00 on ads', '2024-11-18 06:08:30', 1, 'admin_bid'),
(23, 24, 11, '189.00', 'Mercy Flojemon placed a bid of ₱189.00 on ads', '2024-11-18 06:10:04', 0, 'user_bid'),
(24, 24, 11, '189.00', 'New bid: Mercy Flojemon placed a bid of ₱189.00 on ads', '2024-11-18 06:10:04', 1, 'admin_bid'),
(25, 27, 11, '190.00', 'Mercy Flojemon placed a bid of ₱190.00 on ads', '2024-11-18 06:13:26', 0, 'user_bid'),
(26, 27, 11, '190.00', 'New bid: Mercy Flojemon placed a bid of ₱190.00 on ads', '2024-11-18 06:13:26', 1, 'admin_bid'),
(27, 27, 11, '190.00', 'Congratulations! You won the auction for ads with a bid of ₱190.00. Please proceed to payment.', '2024-11-18 06:19:39', 0, 'winner'),
(28, 28, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00 on hello', '2024-11-18 11:33:53', 0, 'user_bid'),
(29, 28, 11, '1001.00', 'New bid: Mercy Flojemon placed a bid of ₱1,001.00 on hello', '2024-11-18 11:33:53', 1, 'admin_bid'),
(30, 28, 13, '1200.00', 'Justine Gadiane placed a bid of ₱1,200.00 on hello', '2024-11-18 11:34:18', 0, 'user_bid'),
(31, 28, 13, '1200.00', 'New bid: Justine Gadiane placed a bid of ₱1,200.00 on hello', '2024-11-18 11:34:18', 1, 'admin_bid'),
(32, 28, 11, '1201.00', 'Mercy Flojemon placed a bid of ₱1,201.00 on hello', '2024-11-18 11:34:37', 0, 'user_bid'),
(33, 28, 11, '1201.00', 'New bid: Mercy Flojemon placed a bid of ₱1,201.00 on hello', '2024-11-18 11:34:37', 1, 'admin_bid'),
(34, 29, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00 on hello1', '2024-11-18 11:36:11', 0, 'user_bid'),
(35, 29, 11, '1001.00', 'New bid: Mercy Flojemon placed a bid of ₱1,001.00 on hello1', '2024-11-18 11:36:11', 0, 'admin_bid'),
(36, 29, 13, '1200.00', 'Justine Gadiane placed a bid of ₱1,200.00 on hello1', '2024-11-18 11:36:27', 0, 'user_bid'),
(37, 29, 13, '1200.00', 'New bid: Justine Gadiane placed a bid of ₱1,200.00 on hello1', '2024-11-18 11:36:27', 0, 'admin_bid'),
(38, 29, 11, '1201.00', 'Mercy Flojemon placed a bid of ₱1,201.00 on hello1', '2024-11-18 11:36:42', 0, 'user_bid'),
(39, 29, 11, '1201.00', 'New bid: Mercy Flojemon placed a bid of ₱1,201.00 on hello1', '2024-11-18 11:36:42', 0, 'admin_bid'),
(40, 31, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00 on guppy1', '2024-11-18 11:43:52', 0, 'user_bid'),
(41, 31, 11, '1001.00', 'New bid: Mercy Flojemon placed a bid of ₱1,001.00 on guppy1', '2024-11-18 11:43:52', 1, 'admin_bid'),
(42, 31, 11, '1004.00', 'Mercy Flojemon placed a bid of ₱1,004.00 on guppy1', '2024-11-18 11:44:11', 0, 'user_bid'),
(43, 31, 11, '1004.00', 'New bid: Mercy Flojemon placed a bid of ₱1,004.00 on guppy1', '2024-11-18 11:44:11', 1, 'admin_bid'),
(44, 32, 11, '1001.00', 'Mercy Flojemon placed a bid of ₱1,001.00 on guppy1', '2024-11-18 12:15:30', 0, 'user_bid'),
(45, 32, 11, '1001.00', 'New bid: Mercy Flojemon placed a bid of ₱1,001.00 on guppy1', '2024-11-18 12:15:30', 1, 'admin_bid'),
(46, 32, 13, '1200.00', 'Justine Gadiane placed a bid of ₱1,200.00 on guppy1', '2024-11-18 12:17:20', 0, 'user_bid'),
(47, 32, 13, '1200.00', 'New bid: Justine Gadiane placed a bid of ₱1,200.00 on guppy1', '2024-11-18 12:17:20', 1, 'admin_bid'),
(48, 32, 11, '1201.00', 'Mercy Flojemon placed a bid of ₱1,201.00 on guppy1', '2024-11-18 12:17:39', 0, 'user_bid'),
(49, 32, 11, '1201.00', 'New bid: Mercy Flojemon placed a bid of ₱1,201.00 on guppy1', '2024-11-18 12:17:39', 1, 'admin_bid'),
(50, 32, 11, '1201.00', 'Congratulations! You won the auction for guppy1 with a bid of ₱1,201.00. Please proceed to payment.', '2024-11-18 12:28:51', 0, 'winner'),
(51, 30, 11, '1200.00', 'Mercy Flojemon placed a bid of ₱1,200.00', '2024-11-18 12:56:08', 1, 'admin_bid'),
(52, 28, 11, '1203.00', 'Mercy Flojemon placed a bid of ₱1,203.00', '2024-11-18 12:57:23', 1, 'admin_bid');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `auctions_id` (`auctions_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`auctions_id`) REFERENCES `auctions` (`auctions_id`),
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
