-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 04:11 PM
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
-- Database: `shoe_store_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `action`, `details`, `created_at`) VALUES
(9, 1, 'Head SuperAdmin', 'Restore Admin', 'Restored access for admin: Benedict Bautista', '2026-03-19 12:32:16'),
(10, 1, 'Head SuperAdmin', 'Reset Password', 'Reset password for admin: Pau Deleon', '2026-03-20 08:24:47'),
(11, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:38:41'),
(12, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:39:05'),
(13, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:39:19'),
(14, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:39:56'),
(15, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:40:12'),
(16, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 08:46:19'),
(17, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:02:19'),
(18, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:03:19'),
(19, 3, 'Pau Deleon', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:03:48'),
(20, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:04:19'),
(21, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:04:52'),
(22, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:10:00'),
(23, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:11:58'),
(24, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:13:17'),
(25, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:14:10'),
(26, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:25:42'),
(27, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:26:34'),
(28, 8, 'Marlouie Mendoza', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:28:16'),
(29, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:29:11'),
(30, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:44:27'),
(31, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:45:18'),
(32, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:56:57'),
(33, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 09:58:02'),
(34, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:02:05'),
(35, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:02:49'),
(36, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:06:51'),
(37, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:07:44'),
(38, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:29:49'),
(39, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:32:38'),
(40, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:40:33'),
(41, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:41:26'),
(42, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-20 10:43:06'),
(43, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 00:49:16'),
(44, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 00:52:52'),
(45, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:07:46'),
(46, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:09:26'),
(47, 1, 'Head SuperAdmin', 'Add Admin', 'Created new admin account: Mendoza nariza (Sallt@gmail.com)', '2026-03-21 01:10:22'),
(48, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:11:20'),
(49, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:13:26'),
(50, NULL, 'li fajardo', 'Restore User', 'Restored user: rosa ramos', '2026-03-21 01:26:09'),
(51, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:26:20'),
(52, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:27:26'),
(53, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:29:01'),
(54, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:29:37'),
(55, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:29:57'),
(56, 19, 'joy ramos', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:40:42'),
(57, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:42:03'),
(58, 1, 'Head SuperAdmin', 'Restore Admin', 'Restored access for admin: jhoven Concha', '2026-03-21 01:51:30'),
(59, 1, 'Head SuperAdmin', 'Archive Admin', 'Archived admin account: Pau Deleon', '2026-03-21 01:51:52'),
(60, 1, 'Head SuperAdmin', 'Archive Admin', 'Archived admin account: Mendoza nariza', '2026-03-21 01:51:57'),
(61, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-21 01:58:37'),
(62, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-23 08:36:41'),
(63, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-23 08:37:14'),
(64, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-23 08:38:07'),
(65, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:19:36'),
(66, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:23:12'),
(67, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:28:53'),
(68, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:29:44'),
(69, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:41:40'),
(70, 17, 'Unknown User', 'SUBMIT_REQUEST', 'Submitted a new product request: Tripe Black Nike (Price: ₱7,888.00)', '2026-03-24 03:47:34'),
(71, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:48:03'),
(72, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:48:46'),
(73, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:49:52'),
(74, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:50:21'),
(75, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:52:50'),
(76, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 03:53:53'),
(77, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:06:16'),
(78, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: TRIPLE WHITE NIKE | New Price: ₱2,333.00 | Stock: 1', '2026-03-24 04:19:30'),
(79, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:19:45'),
(80, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:21:18'),
(81, 7, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: Kyrie Low iii (Price: ₱2,900.00, Stock: 1)', '2026-03-24 04:26:25'),
(82, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:26:46'),
(83, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:27:11'),
(84, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 35...)', '2026-03-24 04:28:23'),
(85, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:28:45'),
(86, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:29:36'),
(87, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 35...)', '2026-03-24 04:32:43'),
(88, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:32:54'),
(89, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:33:33'),
(90, 7, 'Admin', 'QC_APPROVE', 'Admin approved gear: \'Tripe Black Nike\' (Product ID: 37)', '2026-03-24 04:40:13'),
(91, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:40:26'),
(92, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:40:59'),
(93, 7, 'Admin', 'RESTORE_GEAR', 'Admin restored gear from Vault: \'Nike cortez\' (UUID: 1c539437...)', '2026-03-24 04:48:59'),
(94, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:49:27'),
(95, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:50:01'),
(96, NULL, 'li fajardo', 'Add User', 'Added new user: juan Dela Cruz', '2026-03-24 04:50:58'),
(97, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 20', '2026-03-24 04:51:12'),
(98, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:56:42'),
(99, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 04:57:08'),
(100, NULL, 'li fajardo', 'Restore User', 'Restored user: nariza ramos', '2026-03-24 05:00:17'),
(101, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 05:00:29'),
(102, 1, 'Head SuperAdmin', 'Add Admin', 'Created new admin account: Recelyn Mabalay (celyn@gmail.com)', '2026-03-24 05:01:58'),
(103, 1, 'Head SuperAdmin', 'Archive Admin', 'Archived admin account: Benedict Bautista', '2026-03-24 05:02:17'),
(104, 1, 'Head SuperAdmin', 'Reset Password', 'Reset password for admin: Recelyn Mabalay', '2026-03-24 05:02:35'),
(105, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-24 10:42:35'),
(106, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-25 13:55:45'),
(107, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-03-29 06:51:39'),
(108, 1, 'Head SuperAdmin', 'Add Admin', 'Created new admin account: riza loraine (loraine@gmail.com)', '2026-03-29 06:52:21'),
(109, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-11 07:25:24'),
(110, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-11 07:26:03'),
(111, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-11 07:27:30'),
(112, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-11 07:28:26'),
(113, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-17 07:20:08'),
(114, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 07:05:22'),
(115, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 07:32:21'),
(116, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 07:40:40'),
(117, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 07:58:40'),
(118, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 08:02:13'),
(119, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 08:10:48'),
(120, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 08:16:21'),
(121, NULL, 'li fajardo', 'Add User', 'Added new user: journey yacat', '2026-04-26 08:22:40'),
(122, NULL, 'li fajardo', 'Archive User', 'Archived user: Marian Dela Cruz', '2026-04-26 08:22:56'),
(123, NULL, 'li fajardo', 'Archive User', 'Archived user: Alexander fajardo', '2026-04-26 08:23:05'),
(124, NULL, 'li fajardo', 'Restore User', 'Restored user: Marian Dela Cruz', '2026-04-26 08:29:56'),
(125, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 19', '2026-04-26 08:32:57'),
(126, NULL, 'li fajardo', 'Archive User', 'Archived user: Marlouie Mendoza', '2026-04-26 08:33:32'),
(127, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 12', '2026-04-26 08:34:05'),
(128, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: Kyrie Low iii | New Price: ₱2,900.00 | Stock: 2', '2026-04-26 08:34:27'),
(129, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: Kyrie Low iii | New Price: ₱2,900.00 | Stock: 3', '2026-04-26 08:38:40'),
(130, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 34...)', '2026-04-26 08:40:39'),
(131, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 34...)', '2026-04-26 08:40:56'),
(132, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 34...)', '2026-04-26 08:41:49'),
(133, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 34...)', '2026-04-26 08:43:21'),
(134, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 34...)', '2026-04-26 08:45:26'),
(135, 7, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: Nike combat (Price: ₱2,333.00, Stock: 1)', '2026-04-26 08:49:04'),
(136, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike combat (Hashed ID: 64b86963...)', '2026-04-26 08:49:15'),
(137, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: Nike combat | New Price: ₱2,333.00 | Stock: 1', '2026-04-26 08:49:50'),
(138, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 17', '2026-04-26 08:50:28'),
(139, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 08:50:42'),
(140, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 08:52:54'),
(141, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 09:31:27'),
(142, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 09:39:23'),
(143, 17, 'Unknown User', 'SUBMIT_REQUEST', 'Submitted a new product request: Nike Running Shoes (Price: ₱23,232.00)', '2026-04-26 09:40:04'),
(144, 17, 'Unknown User', 'SUBMIT_REQUEST', 'Submitted a new product request: Nike Running Shoes (Price: ₱23,232.00)', '2026-04-26 09:40:04'),
(145, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 09:40:18'),
(146, 7, 'Admin', 'QC_REJECT', 'Admin rejected gear submission: \'Nike Running Shoes\' (Product ID: 40)', '2026-04-26 09:40:40'),
(147, 7, 'Admin', 'QC_APPROVE', 'Admin approved gear: \'Nike Running Shoes\' (Product ID: 41)', '2026-04-26 09:40:43'),
(148, 17, 'Dirit fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 09:40:56'),
(149, 17, 'Unknown User', 'SUBMIT_REQUEST', 'Submitted a new product request: Nike Running Shoes (Price: ₱2,333.00)', '2026-04-26 09:41:39'),
(150, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-04-26 09:41:56'),
(151, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:28:48'),
(152, 1, 'Head SuperAdmin', 'Reset Password', 'Reset for: riza loraine', '2026-05-08 10:37:48'),
(153, 1, 'Head SuperAdmin', 'Archive Admin', 'Archived: riza loraine', '2026-05-08 10:37:56'),
(154, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:38:55'),
(155, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 14', '2026-05-08 10:39:23'),
(156, NULL, 'li fajardo', 'Archive User', 'Archived user: journey yacat', '2026-05-08 10:39:43'),
(157, NULL, 'li fajardo', 'Archive User', 'Archived user: juan Dela Cruz', '2026-05-08 10:39:49'),
(158, NULL, 'li fajardo', 'Reset Password', 'Reset password for user ID: 19', '2026-05-08 10:40:04'),
(159, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:40:40'),
(160, 19, 'joy ramos', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:41:21'),
(161, 19, 'Unknown User', 'SUBMIT_REQUEST', 'Submitted a new product request: nike vision (Price: ₱2,333.00)', '2026-05-08 10:42:11'),
(162, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:42:23'),
(163, 19, 'joy ramos', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:55:31'),
(164, 19, 'joy ramos', 'SUBMIT_REQUEST', 'Submitted a new product request: kobe 8 (Price: ₱2,333.00)', '2026-05-08 10:56:30'),
(165, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:56:40'),
(166, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 10:57:06'),
(167, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: Nike Running Shoes | New Price: ₱23,232.00 | Stock: 1', '2026-05-08 10:58:08'),
(168, 19, 'joy ramos', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:08:49'),
(169, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:10:09'),
(170, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:10:52'),
(171, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:20:14'),
(172, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:20:31'),
(173, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:21:02'),
(174, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:23:09'),
(175, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:30:15'),
(176, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:31:14'),
(177, 7, 'Admin', 'EDIT_GEAR', 'Admin modified gear: Nike Running Shoes | New Price: ₱23,232.00 | Stock: 2', '2026-05-08 11:32:43'),
(178, 7, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: Nike cortez (Price: ₱23,232.00, Stock: 1)', '2026-05-08 11:33:04'),
(179, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike cortez (Hashed ID: e22e114c...)', '2026-05-08 11:33:10'),
(180, 7, 'Admin', 'RESTORE_GEAR', 'Admin reactivated gear: Nike cortez (Hashed ID: e22e114c...)', '2026-05-08 11:33:19'),
(181, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: 41...)', '2026-05-08 11:36:46'),
(182, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike combat (Hashed ID: 64b86963...)', '2026-05-08 11:42:59'),
(183, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Unknown Item (Hashed ID: ...)', '2026-05-08 11:43:13'),
(184, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike cortez (Hashed ID: 1c539437...)', '2026-05-08 11:48:16'),
(185, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Kyrie Low iii (Hashed ID: 4ee35a98...)', '2026-05-08 11:53:31'),
(186, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike Running Shoes (Hashed ID: ce6e401c...)', '2026-05-08 11:53:40'),
(187, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: hghghghg (Hashed ID: 21f35c52...)', '2026-05-08 11:53:46'),
(188, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: Nike cortez (Hashed ID: e22e114c...)', '2026-05-08 11:53:56'),
(189, 7, 'Admin', 'ARCHIVE_GEAR', 'Admin archived/hidden gear: TRIPLE WHITE NIKE (Hashed ID: ed4ff098...)', '2026-05-08 11:54:04'),
(190, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:54:12'),
(191, 7, 'li fajardo', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:58:11'),
(192, 7, 'Admin', 'QC_REJECT', 'Admin rejected gear submission: \'Nike Running Shoes\' (Product ID: 42)', '2026-05-08 11:58:24'),
(193, 7, 'Admin', 'QC_REJECT', 'Admin rejected gear submission: \'nike vision\' (Product ID: 43)', '2026-05-08 11:58:26'),
(194, 7, 'Admin', 'QC_REJECT', 'Admin rejected gear submission: \'kobe 8\' (Product ID: 44)', '2026-05-08 11:58:27'),
(195, 19, 'joy ramos', 'LOGIN', 'User successfully signed into the system.', '2026-05-08 11:59:13'),
(196, 1, 'Head SuperAdmin', 'LOGIN', 'User successfully signed into the system.', '2026-05-13 13:36:43'),
(197, 1, 'Head SuperAdmin', 'Archive Admin', 'Archived: Pau Deleon', '2026-05-13 13:37:39'),
(198, 1, 'Head SuperAdmin', 'Restore Admin', 'Reactivated: Pau Deleon', '2026-05-13 13:49:54'),
(199, 1, 'Head SuperAdmin', 'Reset Password', 'Reset for: Recelyn Mabalay', '2026-05-13 13:50:16'),
(200, 1, 'Head SuperAdmin', 'Add Admin', 'Created: Bryan Pestano', '2026-05-13 13:56:10'),
(201, 1, 'Head SuperAdmin', 'Add Admin', 'Created: Nero Interrior', '2026-05-13 13:56:50'),
(202, 25, 'Nero Interrior', 'LOGIN', 'User successfully signed into the system.', '2026-05-13 13:57:12'),
(203, 25, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: Nike Airmax Dn8 (Price: ₱9,000.00, Stock: 1)', '2026-05-13 13:59:07'),
(204, 25, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: Nike total (Price: ₱2,222.00, Stock: 3)', '2026-05-13 14:00:05'),
(205, 25, 'Admin', 'ADD_NEW_GEAR', 'Admin released new gear: High Cut Jordan (Price: ₱2,999.00, Stock: 2)', '2026-05-13 14:00:37'),
(206, NULL, 'Nero Interrior', 'Add User', 'Added new user: Celso Ventura', '2026-05-13 14:01:22'),
(207, 24, 'Bryan Pestano', 'LOGIN', 'User successfully signed into the system.', '2026-05-13 14:01:49'),
(208, 26, 'Celso Ventura', 'LOGIN', 'User successfully signed into the system.', '2026-05-13 14:02:08'),
(209, 26, 'Celso Ventura', 'SUBMIT_REQUEST', 'Submitted a new product request: kobe 8 (Price: ₱2,333.00)', '2026-05-13 14:09:53'),
(210, 24, 'Bryan Pestano', 'LOGIN', 'User successfully signed into the system.', '2026-05-13 14:10:09');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `hashed_id` varchar(64) DEFAULT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` enum('Men','Women','Kids') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','archived') DEFAULT 'pending',
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `hashed_id`, `item_name`, `category`, `price`, `stock`, `photo`, `status`, `added_by`, `created_at`) VALUES
(31, 17, 'f382ea947dcf966cefe60d07ccf33292', 'Nike cortez', 'Men', 2121.00, 2, '1773999899_nike.jpg', 'approved', NULL, '2026-03-20 09:44:59'),
(32, 17, '14866113f9100c70bfb87635c47542f5', 'GUCIII', 'Women', 1212.00, 1, '1774000664_gucci.jpg', 'approved', NULL, '2026-03-20 09:57:44'),
(33, NULL, '1c539437dace65300912093f1b8e3b9b', 'Nike cortez', 'Kids', 21216.00, 6, 'shoe_69bd1a6ea40528.08884187.jpg', 'archived', 7, '2026-03-20 09:59:10'),
(34, 17, '21f35c52e83ce9ad031a420753ae2e51', 'hghghghg', 'Women', 5454.00, 1, '1774000952_8efd5f77-1a6a-4dca-a8c5-2bff02d8d6aa.jpg', 'archived', NULL, '2026-03-20 10:02:32'),
(35, 17, '76fd255baace50c677545cbf4a95c275', 'air max', 'Women', 2121.00, 2, '1774001244_kids.jpg', 'approved', NULL, '2026-03-20 10:07:24'),
(36, 17, 'ed4ff0986b8db02df644c99ce59d7d68', 'TRIPLE WHITE NIKE', 'Men', 2333.00, 1, '1774056530_nike.jpg', 'archived', NULL, '2026-03-21 01:28:50'),
(37, 17, '3eb1b84a470adada7c626dc11fe8d2b0', 'Tripe Black Nike', 'Men', 7888.00, 1, '1774324054_nike.jpg', 'approved', NULL, '2026-03-24 03:47:34'),
(38, NULL, '4ee35a98aec38ebf4fb797d2d8af51ef', 'Kyrie Low iii', 'Men', 2900.00, 3, 'shoe_69c21271c329a3.94960540.jpg', 'archived', 7, '2026-03-24 04:26:25'),
(39, NULL, '64b86963b576570a8b075e23d3f15194', 'Nike combat', 'Men', 2333.00, 1, 'shoe_1777193390.png', 'archived', 7, '2026-04-26 08:49:04'),
(40, 17, '7f4de43cf3734f861818f48e353e09b0', 'Nike Running Shoes', 'Women', 23232.00, 2, '1777196404_sidebarlogo.png', '', NULL, '2026-04-26 09:40:04'),
(41, 17, 'ce6e401cf427e77f481e302e690c4501', 'Nike Running Shoes', 'Women', 23232.00, 2, '1777196404_sidebarlogo.png', 'archived', NULL, '2026-04-26 09:40:04'),
(42, 17, '5b055d3b08174c552af14f077028fd5f', 'Nike Running Shoes', 'Kids', 2333.00, 1, '1777196499_662084803_1851400295534037_6648681874443136223_n.png', '', NULL, '2026-04-26 09:41:39'),
(43, 19, '688a042fe1760457fde555fb25b33ac7', 'nike vision', 'Men', 2333.00, 1, '1778236931_pic.png', '', NULL, '2026-05-08 10:42:11'),
(44, 19, 'e9429c6d3e8afddb3df041a33bae6472', 'kobe 8', 'Men', 2333.00, 1, '1778237790_d3086974-b144-4025-b373-62a5f395d1a5.jpg', '', NULL, '2026-05-08 10:56:30'),
(45, NULL, 'e22e114c43ffb27119a5c76b583af737', 'Nike cortez', 'Women', 23232.00, 1, 'shoe_69fdc9f00afa31.97509045.png', 'archived', 7, '2026-05-08 11:33:04'),
(46, NULL, 'bc582571565aa4099735a8cb2d1cae3f', 'Nike Airmax Dn8', 'Women', 9000.00, 1, 'shoe_6a0483abd19437.85891321.jpg', 'approved', 25, '2026-05-13 13:59:07'),
(47, NULL, 'dc0689ca85a1708075950818c13ab25b', 'Nike total', 'Men', 2222.00, 3, 'shoe_6a0483e50f5185.98349356.jpg', 'approved', 25, '2026-05-13 14:00:05'),
(48, NULL, '7a2dc89175c3771b28f0bc40848155b7', 'High Cut Jordan', 'Kids', 2999.00, 2, 'shoe_6a04840598a272.16298677.jpg', 'approved', 25, '2026-05-13 14:00:37'),
(49, 26, NULL, 'kobe 8', 'Women', 2333.00, 1, '1778681393_2492545d-4ea9-484e-95d3-368e3bc05406.jpg', 'pending', NULL, '2026-05-13 14:09:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','regular') NOT NULL,
  `is_archived` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remember_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `is_archived`, `created_at`, `archived_at`, `updated_at`, `remember_token`) VALUES
(1, 'Head', 'SuperAdmin', 'superadmin@shoestore.com', '$2y$12$adNI.AkvgisJh1slMODbt.IKBusuElbtGc5sGbUk4vBa5MkwoPHIS', 'super_admin', 0, '2026-03-04 11:42:09', NULL, '2026-03-17 11:06:50', NULL),
(3, 'Pau', 'Deleon', 'pau@gmail.com', '$2y$10$S5/fIQTmfLgBaNaGMfm6d.aXWKmsRSa8GVX24HmkFt4oDuMMtaEEC', 'admin', 0, '2026-03-04 11:55:35', NULL, '2026-05-13 13:49:54', NULL),
(4, 'Marian', 'Dela Cruz', 'mariandelacruz95@gmail.com', '$2y$10$UODRzwpypOJNvxE/gqYKee1.eyV6P1dSz1Dd/XRyTup.jcLZdScJy', 'regular', 0, '2026-03-04 12:07:16', NULL, '2026-04-26 08:29:56', NULL),
(5, 'Benedict', 'Bautista', 'benedicto@gmail.com', '$2y$10$jlTMKqp/V5p3Fmi/RBRdt.rSPdzOYEIfB.1AsZ4TqQnE/AUwbuQkS', 'admin', 1, '2026-03-04 12:14:02', NULL, '2026-03-24 05:02:17', NULL),
(6, 'Alexander', 'fajardo', 'sander@gmail.com', '$2y$10$ZngJwWKUhQo85S0PFMnYNOUFZmFDGfCVWJ8tY5k86mio7.s0PJuO.', 'regular', 1, '2026-03-04 12:46:04', '2026-04-26 16:23:04', '2026-04-26 08:23:04', NULL),
(7, 'li', 'fajardo', 'li@gmail.com', '$2y$10$ugik5..Nx/YcpxFbdpCX1.xI9jAz6ut8aTs4bP6PaN/o3eDXgTsfa', 'admin', 0, '2026-03-04 13:42:14', NULL, '2026-03-19 10:18:34', NULL),
(8, 'Marlouie', 'Mendoza', 'marlouie@gmail.com', '$2y$10$UgUt/AqmcjyRieRa8qqKc.pFX57s5waF31VXRXV.oLoI6XDgtFUG.', 'regular', 1, '2026-03-17 02:22:06', '2026-04-26 16:33:32', '2026-04-26 08:33:32', NULL),
(10, 'Marlouie', 'Mendoza', 'louie@gmail.com', '$2y$10$f5cOD1nnMR36pM7oE8ab0eogrtQdT6An2YkYibyrtoZh9/flESshu', 'regular', 1, '2026-03-17 02:23:53', '2026-03-17 18:36:46', '2026-03-17 11:06:50', NULL),
(12, 'nariza', 'ramos', 'nariza@gmail.com', '$2y$10$WYIo9L3IeK.hfmVXfJUDA.p/3sNCbqxmFjs6c7eQu6O1bf5CogBbe', 'regular', 0, '2026-03-17 09:40:05', NULL, '2026-04-26 08:34:05', NULL),
(13, 'rosa', 'ramos', 'rosa@gmail.com', '$2y$10$kjrVJKnqxSpw5SMBG25OEOm1xhBscuWfp/6IarqLhMTBXe/be2uze', 'regular', 0, '2026-03-17 09:42:43', NULL, '2026-03-21 01:26:09', NULL),
(14, 'mars', 'Dela Cruz', 'mars@gmail.com', '$2y$10$e1NwqrUfjyD7SI51cjF1OuS.evvEcHTw7XVWTxlEpETpt8LvrrxOy', 'regular', 0, '2026-03-17 09:43:38', NULL, '2026-05-08 10:39:23', NULL),
(15, 'jhoven', 'Concha', 'jaconcha@gmail.com', '$2y$10$Dy7/xfvQrdpgAfsxdOg0A.rh8Qn8fce9p3GR4U2Omph8D5XH2K2py', 'admin', 0, '2026-03-19 10:19:14', NULL, '2026-03-21 01:51:30', NULL),
(16, 'Jerome', 'Tamayo', 'jerome@gmail.com', '$2y$10$G4hgBfu.vM8FEzQqoLjpgOaVmhEn79/4HOTt8NQ1ySVhr2VomzzjW', 'regular', 0, '2026-03-19 12:01:48', NULL, '2026-03-19 12:01:48', NULL),
(17, 'Dirit', 'fajardo', 'dirit@gmail.com', '$2y$10$81IEF0Be23AKN1y1TQywz.wbMYk9OkLqznLst/nnnrZSwzEWOyr4K', 'regular', 0, '2026-03-19 12:21:16', NULL, '2026-04-26 08:50:28', NULL),
(18, 'Mendoza', 'nariza', 'Sallt@gmail.com', '$2y$10$1VK27EU2i4Kkefxx6qtASuDIjITIXy8YtLRRlOqfoTlemnDsqGKVO', 'admin', 0, '2026-03-21 01:10:22', NULL, '2026-05-13 13:38:37', NULL),
(19, 'joy', 'ramos', 'joy@gmail.com', '$2y$10$TKGbqTQdnUd.ZcZFjORmueX5WcW2wSgqhesFeexFeR4YV8272HyKW', 'regular', 0, '2026-03-21 01:40:25', NULL, '2026-05-08 11:09:35', NULL),
(20, 'juan', 'Dela Cruz', 'juan@gmail.com', '$2y$10$3sNy/3bzPDWI/MsF8oDCXuamRkkpvU1vIaIyHEz27fuzxDqbl8pdm', 'regular', 1, '2026-03-24 04:50:58', '2026-05-08 18:39:49', '2026-05-08 10:39:49', NULL),
(21, 'Recelyn', 'Mabalay', 'celyn@gmail.com', '$2y$10$9RermrJ.GFAEiCz0nFj6auRsAKpsTivuuTY8YXzmizelSbiMXyKD6', 'admin', 0, '2026-03-24 05:01:58', NULL, '2026-05-13 13:50:16', NULL),
(22, 'riza', 'loraine', 'loraine@gmail.com', '$2y$10$54ydeG4WUHExScxYVwKJf./kWWbSa84LUrZUN9BLXzP4qcpQdoh2O', 'admin', 1, '2026-03-29 06:52:21', NULL, '2026-05-08 10:37:56', NULL),
(23, 'journey', 'yacat', 'yacat@gmail.com', '$2y$10$locXzinb0XFsN1BVdg0P.OAcoH8UxQSWN4SCVAOO/Q43YCZ0Lcfwe', 'regular', 1, '2026-04-26 08:22:40', '2026-05-08 18:39:43', '2026-05-08 10:39:43', NULL),
(24, 'Bryan', 'Pestano', 'bry@gmail.com', '$2y$10$VhOQROK7ktK8cyB0yEpQsOE7YsdBn1m45rjQbE9nlbH56li2qokCu', 'admin', 0, '2026-05-13 13:56:10', NULL, '2026-05-13 13:56:10', NULL),
(25, 'Nero', 'Interrior', 'nero@gmail.com', '$2y$10$mGQaSekoSy9/4RwtoIVqHeq87wWapY9d7oecBu8NZeEoiy47IP1SG', 'admin', 0, '2026-05-13 13:56:50', NULL, '2026-05-13 13:56:50', NULL),
(26, 'Celso', 'Ventura', 'ventura@gmail.com', '$2y$10$U0H9hWukd08LZV5OhDZg3.MIOT4rNZ5AkKtg61S2.tSciYGc6l1AG', 'regular', 0, '2026-05-13 14:01:22', NULL, '2026-05-13 14:01:22', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hashed_id` (`hashed_id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
