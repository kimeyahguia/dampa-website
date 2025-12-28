-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 02, 2025 at 04:25 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u441738194_tadpte`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `age` int(3) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `dob` date NOT NULL,
  `contact_number` varchar(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `first_name`, `middle_name`, `last_name`, `age`, `gender`, `dob`, `contact_number`, `email`, `password`, `profile_photo_path`) VALUES
(1, 'Emmaruth', 'Castillo', 'Paris', 45, 'Female', '1980-06-16', '9556781230', 'EmmaruthParis@gmail.com', '$2y$10$OceH99fxqMHAOem0N9vZJeOUnnhYriCPpgONU1gSAlp1pR1xh6.uy', 'uploads/admins/admin_69147f6d114d9.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_type` enum('ADMIN','CUSTOMER') NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_type`, `user_id`, `action_type`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 20:27:57'),
(2, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 20:59:27'),
(3, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 20:59:32'),
(4, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 20:59:45'),
(5, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2025-11-19 20:59:57'),
(6, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 21:00:27'),
(7, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 21:01:03'),
(8, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 21:01:45'),
(9, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 21:05:08'),
(10, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 23:24:24'),
(11, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-19 23:51:28'),
(12, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:26:54'),
(13, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:26:59'),
(14, '', 0, 'LOGIN_FAILED', 'Login attempt for non-existent user: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:27:06'),
(15, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:27:12'),
(16, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:28:10'),
(17, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:28:35'),
(18, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:28:37'),
(19, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:29:42'),
(20, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:29:48'),
(21, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:31:12'),
(22, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:31:13'),
(23, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:31:54'),
(24, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:43:32'),
(25, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #15 status from \'Checked-in\' to \'Completed\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:43:36'),
(26, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:43:36'),
(27, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:43:59'),
(28, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:44:51'),
(29, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:47:37'),
(30, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:47:53'),
(31, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 4 payments totaling ₱4,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:37'),
(32, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page with filters: status: Pending. Viewed 0 payments totaling ₱0.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:40'),
(33, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:48'),
(34, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:50'),
(35, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #7 (Big Room) status from \'Available\' to \'Not Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:51'),
(36, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:51'),
(37, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #6 (Couple Room) status from \'Available\' to \'Not Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:52'),
(38, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:52'),
(39, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #5 (Room 1) status from \'Available\' to \'Not Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:53'),
(40, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:54'),
(41, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #7 (Big Room) status from \'Not Available\' to \'Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:54'),
(42, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:54'),
(43, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #6 (Couple Room) status from \'Not Available\' to \'Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:55'),
(44, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:55'),
(45, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #5 (Room 1) status from \'Not Available\' to \'Available\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:56'),
(46, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:50:56'),
(47, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 7 customers (4 male, 3 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:54:25'),
(48, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 7 customers (4 male, 3 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:54:26'),
(49, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 7 customers (4 male, 3 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:54:27'),
(50, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 7 customers (4 male, 3 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 01:54:28'),
(51, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:02'),
(52, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:02'),
(53, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 4 payments totaling ₱4,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:03'),
(54, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 7 customers (4 male, 3 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:04'),
(55, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:09'),
(56, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-20 02:00:34'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:25:30'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:27:45'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:28:00'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:28:11'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:44:33'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 07:46:29'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:25:17'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:25:34'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:25:42'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:26:17'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:30:01'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:30:05'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:30:17'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:31:53'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:32:50'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 0 payments totaling ₱0.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:32:52'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:33:29'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:34:00'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-21 23:52:00'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 00:46:35'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:35'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:42'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:47'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 0 payments totaling ₱0.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:49'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 8 customers (6 male, 2 female)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:51'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:05:58'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:06:20'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:12:59'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:18:54'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:19:27'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:19:52'),
(0, 'CUSTOMER', 9, 'LOGIN_SUCCESS', 'Customer R1CZ Austria logged in successfully', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 08:17:34'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:53:41'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:54:14'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:54:44'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #16 status from \'Pending\' to \'Cancelled\'', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:04'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:04'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #20 status from \'Confirmed\' to \'Cancelled\'', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:24'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:24'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:39'),
(0, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #5 (Big Room) status from \'Available\' to \'Not Available\'', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:45'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:45'),
(0, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #5 (Big Room) status from \'Not Available\' to \'Available\'', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 3 payments totaling ₱3,000.00', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:55:51'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 9 customers (7 male, 2 female)', '110.54.189.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 11:56:04'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '175.176.63.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 01:04:12'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '175.176.63.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 01:09:06'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '175.176.63.0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 04:11:50'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:27:24'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:00'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:03'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 3 payments totaling ₱3,000.00', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:11'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 3 payments totaling ₱3,000.00', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:12'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 9 customers (7 male, 2 female)', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:19'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:23'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:27'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #21 status from \'Confirmed\' to \'Checked-in\'', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:32'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:33:32'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 05:34:06'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:10:01'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:11:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:11:49'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 9 customers (7 male, 2 female)', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:03'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 9 customers (7 male, 2 female)', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:06'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 3 payments totaling ₱3,000.00', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:14'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 9 customers (7 male, 2 female)', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:15'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 3 payments totaling ₱3,000.00', '175.176.63.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:22:25'),
(0, '', 0, 'LOGIN_FAILED', 'Login attempt for non-existent user: tariaobernadette@gmail.com', '110.54.141.161', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 07:38:26'),
(0, 'CUSTOMER', 10, 'LOGIN_SUCCESS', 'Customer Bernadette Tariao logged in successfully', '110.54.141.161', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 07:39:40'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '110.54.141.161', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 07:47:51'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.141.161', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 07:48:10'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '110.54.141.161', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 07:49:01'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:56:40'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:57:04'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:57:15'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 4 payments totaling ₱4,000.00', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:57:24'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 10 customers (8 male, 2 female)', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:57:30'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:58:10'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '136.239.183.173', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 08:42:18'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '136.239.183.173', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 08:42:28'),
(0, 'CUSTOMER', 11, 'LOGIN_SUCCESS', 'Customer Karl Mulingbayan logged in successfully', '136.239.183.173', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 08:44:18'),
(0, 'CUSTOMER', 11, 'LOGIN_SUCCESS', 'Customer Karl Mulingbayan logged in successfully', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:16:53'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:24:15'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:34:59'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:08'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #23 status from \'Confirmed\' to \'Cancelled\'', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:17'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:17'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #17 status from \'Pending\' to \'Cancelled\'', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:36'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:36'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:35:47'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:20'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:34'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:38'),
(0, 'ADMIN', 1, 'ROOM_UPDATED', 'Admin Emmaruth Paris updated room #5 (Big Room). No changes detected', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:37:49'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 5 payments totaling ₱5,000.00', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:38:10'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 11 customers (9 male, 2 female)', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 10:38:38'),
(0, 'CUSTOMER', 12, 'LOGIN_SUCCESS', 'Customer kyla sanchez logged in successfully', '180.195.200.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-27 12:12:34'),
(0, 'CUSTOMER', 0, 'LOGIN_FAILED', 'Failed login attempt for customer with email/contact: 09079253890', '110.54.208.66', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Mobile Safari/537.36', '2025-11-27 12:16:30'),
(0, 'CUSTOMER', 13, 'LOGIN_SUCCESS', 'Customer John Geoffrey Fang logged in successfully', '110.54.208.66', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Mobile Safari/537.36', '2025-11-27 12:16:37'),
(0, '', 0, 'LOGIN_FAILED', 'Login attempt for non-existent user: Emmaruth@gmail.com', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:23:26'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:23:35'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:24:01'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:24:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 5 payments totaling ₱5,000.00', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:24:06'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.112.37', 'Mozilla/5.0 (iPad; CPU OS 26_1_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/396.0.833910942 Mobile/15E148 Safari/604.1', '2025-11-27 13:24:07'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 13:42:04'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 13:42:16'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 13:42:24'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.112.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-27 15:05:14'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.112.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-27 15:05:20'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '152.32.112.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-27 15:05:22'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 15:28:23'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '49.144.32.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 15:35:19'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:01:32'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:01:34'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:01:53'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:01:56'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:05'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 6 payments totaling ₱6,000.00', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:07'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 13 customers (11 male, 2 female)', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:13'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 6 payments totaling ₱6,000.00', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:15'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 13 customers (11 male, 2 female)', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:21'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:02:55'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.112.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 17:23:24'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-27 22:02:05'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '175.176.63.13', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 23:12:32'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:55:04'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:55:29'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 13 customers (11 male, 2 female)', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:55:50'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page with filters: gender: Male. Viewed 11 customers (11 male, 0 female)', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:16'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page with filters: gender: Female. Viewed 2 customers (0 male, 2 female)', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:21'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:41'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 6 payments totaling ₱6,000.00', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:56'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:58'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 13 customers (11 male, 2 female)', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:56:59'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:57:56');
INSERT INTO `audit_logs` (`log_id`, `user_type`, `user_id`, `action_type`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(0, 'CUSTOMER', 11, 'LOGIN_SUCCESS', 'Customer Karl Mulingbayan logged in successfully', '180.195.196.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 00:58:19'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 01:04:00'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 01:04:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 01:05:15'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 01:06:09'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 01:06:17'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.112.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-28 01:36:01'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.112.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-28 01:36:01'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:03:17'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:03:59'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:04:39'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 6 payments totaling ₱6,000.00', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:04:44'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 13 customers (11 male, 2 female)', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:04:46'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:04:53'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '152.32.107.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 02:05:10'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '136.239.220.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 03:13:06'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '136.239.220.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 04:28:46'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '136.239.220.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 05:42:28'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '136.239.220.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 05:45:33'),
(0, 'CUSTOMER', 17, 'LOGIN_SUCCESS', 'Customer Kelly Gurg logged in successfully', '2405:8d40:4087:1bd4:187c:191f:5804:1d4e', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-28 06:56:26'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-28 07:29:14'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-28 07:30:06'),
(0, 'CUSTOMER', 6, 'LOGIN_SUCCESS', 'Customer Erich Castillo logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:34:20'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:40:20'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:40:26'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:40:40'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:40:53'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:12'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 7 payments totaling ₱7,000.00', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:28'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 17 customers (15 male, 2 female)', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:34'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 7 payments totaling ₱7,000.00', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:49'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 17 customers (15 male, 2 female)', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:51'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 7 payments totaling ₱7,000.00', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:54'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:57'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:41:58'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:42:01'),
(0, '', 0, 'LOGIN_FAILED', 'Login attempt for non-existent user: 22-0352@g.batstate-u.edu.ph', '122.52.137.15', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.1 Mobile/15E148 Safari/604.1', '2025-11-28 08:21:52'),
(0, 'CUSTOMER', 18, 'LOGIN_SUCCESS', 'Customer Paul Paul logged in successfully', '122.52.137.15', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.1 Mobile/15E148 Safari/604.1', '2025-11-28 08:22:06'),
(0, 'CUSTOMER', 6, 'PASSWORD_RESET', 'Customer Erich Castillo reset password via Forgot Password.', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:33:58'),
(0, 'CUSTOMER', 6, 'PASSWORD_RESET', 'Customer Erich Castillo reset password via Forgot Password.', '110.54.143.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:34:27'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '2001:fd8:1920:a507:45d9:34af:5ec4:61dc', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-28 08:58:34'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 7 payments totaling ₱7,000.00', '2001:fd8:1920:a507:45d9:34af:5ec4:61dc', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) GSA/318.0.636615128 Mobile/15E148 Safari/604.1', '2025-11-28 08:58:43'),
(0, 'CUSTOMER', 19, 'LOGIN_SUCCESS', 'Customer Jason Magsino logged in successfully', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 09:49:58'),
(0, 'ADMIN', 1, 'LOGIN_SUCCESS', 'Admin Emmaruth Paris logged in successfully', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 09:59:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:00:12'),
(0, 'ADMIN', 1, 'BOOKING_STATUS_UPDATE', 'Admin Emmaruth Paris updated booking #28 status from \'Confirmed\' to \'Cancelled\'', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:00:51'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Booking Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:00:52'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:00:58'),
(0, 'ADMIN', 1, 'ROOM_STATUS_CHANGE', 'Admin Emmaruth Paris changed room #5 (Big Room) status from \'Available\' to \'Not Available\'', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:02'),
(0, 'ADMIN', 1, 'ROOM_UPDATED', 'Admin Emmaruth Paris updated room #5 (Big Roomsss). Changes: name: \'Big Room\' → \'Big Roomsss\'', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:16'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:16'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:17'),
(0, 'ADMIN', 1, 'ROOM_UPDATED', 'Admin Emmaruth Paris updated room #5 (Big Roomsss). Changes: amenities updated', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:41'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:41'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Room Management page', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:42'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 8 payments totaling ₱8,000.00', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:01:47'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Payment Records page without filters. Viewed 8 payments totaling ₱8,000.00', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:02:15'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 19 customers (17 male, 2 female)', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:03:02'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page with filters: gender: Female. Viewed 2 customers (0 male, 2 female)', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:03:48'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page without filters. Viewed 19 customers (17 male, 2 female)', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:03:57'),
(0, 'ADMIN', 1, 'PAGE_ACCESS', 'Admin Emmaruth Paris accessed Customer Management page with filters: search: \'mica\'. Viewed 1 customers (0 male, 1 female)', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:04:15'),
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '122.52.137.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:04:26'),
(0, 'CUSTOMER', 11, 'LOGIN_SUCCESS', 'Customer Karl Mulingbayan logged in successfully', '136.239.183.129', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36', '2025-11-29 09:14:26'),
(0, 'CUSTOMER', 20, 'LOGIN_SUCCESS', 'Customer Nhel Hernandez logged in successfully', '152.32.112.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-29 15:50:56');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `guest_name` varchar(150) NOT NULL,
  `check_in` datetime NOT NULL,
  `check_out` datetime NOT NULL,
  `pax` int(11) NOT NULL DEFAULT 1,
  `rooms` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `booking_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Confirmed','Cancelled','Completed','Checked-in') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_status` enum('Paid','Pending','Failed') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `customer_id`, `guest_name`, `check_in`, `check_out`, `pax`, `rooms`, `total_amount`, `booking_date`, `status`, `created_at`, `updated_at`, `payment_status`) VALUES
(1, 1, 'Joahnna Atienza Rosete', '2025-11-07 09:00:00', '2025-11-08 09:00:00', 15, '[{\"name\":\"Room 3\",\"price\":7000,\"qty\":1,\"amount\":7000},{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 14000.00, '2025-11-06 01:36:50', 'Completed', '2025-11-06 01:37:55', '2025-11-06 16:18:07', ''),
(2, 1, 'Test Conflict User', '2025-11-07 10:00:00', '2025-11-08 08:00:00', 10, '[{\"name\":\"Room 3\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-06 14:53:56', 'Cancelled', '2025-11-06 14:53:56', '2025-11-06 16:18:01', ''),
(3, 2, 'Miko Basit Buen', '2025-11-10 12:00:00', '2025-11-11 12:00:00', 20, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000},{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 14000.00, '2025-11-09 03:16:14', 'Pending', '2025-11-09 03:16:43', '2025-11-09 03:16:43', ''),
(4, 3, 'Erich Blancada Castillo', '2025-11-11 13:00:00', '2025-11-12 13:00:00', 6, '[{\"name\":\"Room 3\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-09 05:26:07', 'Completed', '2025-11-09 05:26:30', '2025-11-09 05:28:44', ''),
(5, 4, 'Jessa Bausas Bautista', '2025-11-13 14:00:00', '2025-11-14 14:00:00', 5, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-09 06:14:08', 'Confirmed', '2025-11-09 06:14:31', '2025-11-09 06:15:57', ''),
(6, 4, 'Jessa Bausas Bautista', '2025-11-15 15:00:00', '2025-11-16 15:00:00', 6, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 8000.00, '2025-11-09 06:41:21', 'Cancelled', '2025-11-09 06:41:48', '2025-11-09 07:10:51', ''),
(7, 4, 'Jessa Bausas Bautista', '2025-11-15 15:00:00', '2025-11-16 15:00:00', 6, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 8000.00, '2025-11-09 06:42:38', 'Cancelled', '2025-11-09 06:42:39', '2025-11-09 07:10:49', ''),
(8, 4, 'Jessa Bausas Bautista', '2025-11-15 14:00:00', '2025-11-16 14:00:00', 6, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 8000.00, '2025-11-09 06:47:40', 'Cancelled', '2025-11-09 06:48:14', '2025-11-09 07:10:47', ''),
(9, 4, 'Jessa Bausas Bautista', '2025-11-15 14:00:00', '2025-11-16 14:00:00', 6, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-09 06:49:26', 'Cancelled', '2025-11-09 06:50:00', '2025-11-09 07:10:46', ''),
(10, 6, 'Erich Blancada Castillo', '2025-11-19 09:00:00', '2025-11-20 09:00:00', 10, '[{\"name\":\"Big Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-12 12:56:27', 'Cancelled', '2025-11-12 12:57:50', '2025-11-12 13:05:17', ''),
(11, 6, 'Erich Blancada Castillo', '2025-11-19 08:00:00', '2025-11-20 08:00:00', 10, '[{\"name\":\"Big Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-12 12:59:16', 'Completed', '2025-11-12 12:59:49', '2025-11-12 13:06:25', ''),
(12, 6, 'Erich Blancada Castillo', '2025-11-27 12:00:00', '2025-11-28 12:00:00', 6, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-13 04:42:10', 'Completed', '2025-11-13 04:42:42', '2025-11-13 04:53:28', ''),
(13, 8, 'archer silo javier', '2025-11-22 10:10:00', '2025-11-23 08:09:00', 10, '[{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-21 00:03:35', 'Confirmed', '2025-11-21 00:09:32', '2025-11-21 03:19:16', 'Paid'),
(14, 6, 'Erich Blancada Castillo', '2025-11-23 20:47:00', '2025-11-24 21:47:00', 10, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 00:47:02', 'Pending', '2025-11-22 00:47:25', '2025-11-22 00:47:25', 'Paid'),
(15, 6, 'Erich Blancada Castillo', '2025-11-23 20:47:00', '2025-11-24 21:47:00', 10, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:03:17', 'Pending', '2025-11-22 07:03:21', '2025-11-22 07:03:21', 'Paid'),
(16, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:06:33', 'Cancelled', '2025-11-22 07:06:52', '2025-11-26 11:55:04', 'Paid'),
(17, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:10:14', 'Cancelled', '2025-11-22 07:10:24', '2025-11-27 10:35:36', 'Paid'),
(18, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:10:53', 'Pending', '2025-11-22 07:10:56', '2025-11-22 07:10:56', 'Paid'),
(19, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:11:13', 'Confirmed', '2025-11-22 07:11:15', '2025-11-22 07:11:18', 'Paid'),
(20, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:12:27', 'Cancelled', '2025-11-22 07:12:30', '2025-11-26 11:55:24', 'Paid'),
(21, 9, 'R1CZ V. Austria', '2025-11-26 16:18:00', '2025-11-27 16:19:00', 10, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-26 08:18:14', 'Checked-in', '2025-11-26 08:18:47', '2025-11-27 05:33:32', 'Paid'),
(22, 10, 'Bernadette Bayaborda Tariao', '2025-12-01 12:00:00', '2025-12-03 12:00:00', 2, '[{\"name\":\"Couple Room\",\"price\":2500,\"qty\":1,\"amount\":2500}]', 2500.00, '2025-11-27 07:41:38', 'Confirmed', '2025-11-27 07:42:18', '2025-11-27 07:42:31', 'Paid'),
(23, 11, 'Karl Lopez Mulingbayan', '2025-11-30 06:00:00', '2025-12-01 16:45:00', 1, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-27 08:44:47', 'Cancelled', '2025-11-27 08:45:17', '2025-11-27 10:35:17', 'Paid'),
(24, 6, 'Erich Castillo', '2025-11-28 23:35:00', '2025-11-29 23:35:00', 5, '[{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-27 15:35:35', 'Confirmed', '2025-11-27 15:36:02', '2025-11-27 15:36:24', 'Paid'),
(25, 6, 'Erich Castillo', '2025-11-17 15:45:00', '2025-11-30 15:48:00', 1, '[{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-28 07:41:46', 'Pending', '2025-11-28 07:35:25', '2025-11-28 07:35:25', 'Paid'),
(26, 6, 'Erich Castillo', '2025-11-17 15:45:00', '2025-11-30 15:48:00', 1, '[{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-28 07:44:00', 'Pending', '2025-11-28 07:38:47', '2025-11-28 07:38:47', 'Paid'),
(27, 6, 'Erich Castillo', '2025-11-17 15:45:00', '2025-11-30 15:48:00', 1, '[{\"name\":\"Room 2\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-28 07:46:44', 'Confirmed', '2025-11-28 07:39:41', '2025-11-28 07:39:44', 'Paid'),
(28, 19, 'Jason Magsino', '2025-01-01 17:54:00', '2025-12-31 17:56:00', -1, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-28 09:53:54', 'Cancelled', '2025-11-28 09:54:50', '2025-11-28 10:00:51', 'Paid'),
(29, 20, 'Nhel Hernandez', '2025-11-30 08:00:00', '2025-12-02 08:00:00', 4, '[{\"name\":\"Room 1\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-29 15:52:53', 'Confirmed', '2025-11-29 15:53:37', '2025-11-29 15:53:53', 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `contact_number` varchar(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `first_name`, `middle_name`, `last_name`, `gender`, `contact_number`, `email`, `password`, `profile_pic`) VALUES
(1, 'Joahnna', 'Atienza', 'Rosetes', 'Female', '09651789432', 'micadanah21@gmail.com', '$2y$10$G4nvKaOIHySNBIL1.oP3z.wotHv.STmu9CCo6drJalpeZDi6hk95S', NULL),
(2, 'Miko', 'Basit', 'Buen', 'Male', '09551665289', 'MikoBuen@gmail.com', 'miko21', NULL),
(3, 'Erich', 'Blancada', 'Castillo', 'Female', '09654321789', 'ErichCastillo@gmail.com', '$2y$10$tku.obbQ3U6H1mvCUabih.j5EBV8n/iCmJe/xyLFD3hrkJZ6LRH5W', 'profile_6910232246a15.jpg'),
(4, 'Jessa', 'Bausas', 'Bautista', 'Male', '09665431289', 'JessaB@gmail.com', '$2y$10$izQkCgeuFUwjry9XDeffOuHrq7vZc6cVYMoH6HFZF51ZeneVAfCkW', NULL),
(5, 'Miko', 'Basit', 'Buen', 'Male', '09667891235', 'MikoBasit@gmail.com', 'miko21', NULL),
(6, 'Erich', 'Blancada', 'Castillo', 'Male', '09556781232', 'ErichCast@gmail.com', '$2y$10$XnyQzbmB/S37B9JD5V2yUuv0abJZISbN.gR1PPL29YJ22KPgVAWiq', 'profile_691d5822728c1.jpg'),
(7, 'Rheyven', 'Fronda', 'Bausas', 'Male', '09386752667', 'venbausas@gmail.com', 'rheyven', NULL),
(8, 'archer', 'silo', 'javier', 'Male', '09124567896', 'archerSilo@gmail.com', '$2y$10$Km68EO3sHwV2aur7XHpZ8.SxZwqXEvNzuhi0d8F1cagFmV/9W8Dxu', 'profile_691fa5acd0829.jpg'),
(9, 'R1CZ', 'V.', 'Austria', 'Male', '09153131170', 'verroyaricaleen9@gmail.com', '$2y$10$9JDzzYf2w7hdqcNHixniCewHpc7RcnP8SOAI9.gE.RgGu/2GF0vle', NULL),
(10, 'Bernadette', 'Bayaborda', 'Tariao', 'Male', '09275552679', 'tariaobernadette@gmail.com', '$2y$10$TVe5U3hW2aqiRDu2nO1ugO3z145/F4zl2Jyl.bRGbJ3RJvb1VA.1i', NULL),
(11, 'Karl', 'Lopez', 'Mulingbayan', 'Male', '09922281939', 'karlaxel@gmail.com', '$2y$10$80Mz4zJIAocOb7w2qiZP3uD.S6nkbRiz.vh1GNQXX8ImDgmUOZw7W', 'profile_69280fd792d71.png'),
(12, 'kyla', 'ems', 'sanchez', 'Male', '09786545678', '23-79406@g.batstate-u.edu.ph', '$2y$10$o/mEyhoKW5oz101UlOF6UeeE6yLiuiuzbR6VgS.l66/Oz.FUfhGeS', NULL),
(13, 'John Geoffrey', 'Alejos', 'Fang', 'Male', '09079253890', 'johngeoffreyfang71@gmail.com', '$2y$10$yPult4KnOir5HS03VI/BReERfIRvpU2dqKIedu15eNecqW0uwZqiC', NULL),
(14, 'Denesse', 'Villanueva', 'Banaag', 'Male', '09123547896', 'denbanaag@gmail.com', '$2y$10$Yj1L/fDxD4tRYCwr3MIZneuI6F7omHNui5hWxptDzYtYg2DK/UvvS', NULL),
(15, 'Joahna', '', 'Rosete', 'Male', '09288342938', 'joahna@gmail.com', '$2y$10$YF6TERc8Q17TOeDqkRZltev8jQ2fJEHQL/jdW68z9GAs9m67oC53G', NULL),
(16, 'Jade', '', 'Codizal', 'Male', '09358968415', 'delafuenteazieljade@gmail.com', '$2y$10$1BjIUbeoYV0Rw5ymgM2wn.0LoQZDZuLeWA0JtB/bQMZalIZBJZ8wK', NULL),
(17, 'Kelly', 'Jonson', 'Gurg', 'Male', '09665238745', 'kelly@gmail.com', '$2y$10$Wu1znqu2mT1xt9nNkLlvWu2REjP0N5QVqOo7laysDkEE/lDQ7g2hK', NULL),
(18, 'Paul', 'Paul', 'Paul', 'Male', '09357543603', '22-03592@g.batstate-u.edu.ph', '$2y$10$Ifo2v03eAECxnj2b8bc.n.I3soyAsAloJAsGXE.56O7worGf.aF1O', NULL),
(19, 'Jason', 'Cabalag', 'Magsino', 'Male', '09556781234', 'jasonmagsino@gmail.com', '$2y$10$xhR.8oKfITHNhRyJC8kac.CCmMqAxDcGRD.5YpkJRUsueeh7A/VXi', 'profile_692971bcd2277.png'),
(20, 'Nhel', 'Andrei', 'Hernandez', 'Male', '09655013783', 'nhelhernandez679@gmail.com', '$2y$10$uxp8Np1gfK58j36p1boAM.ZZUaDREb5KLU6rECzEFYRRALEy3tyrO', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `customer_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 1, 'Special Promo Alert!', '🎉 Get 20% OFF on weekend bookings this December! Use code: BEACH20 at checkout.', 'info', 0, '2025-11-18 09:29:26'),
(2, 1, 'Review Request', 'How was your stay at Room number 3? We would love to hear your feedback!', 'info', 1, '2025-11-13 21:29:26'),
(3, 1, 'Early Check-in Approved', 'Good news! Your early check-in request for 10:00 AM has been approved for booking #BK2025001.', 'success', 1, '2025-11-14 21:29:26'),
(4, 1, 'Booking Cancelled', 'Your booking #BK2025005 for January 2026 has been cancelled as per your request. Full refund processed.', 'warning', 1, '2025-11-11 21:29:26'),
(5, 1, 'Room Upgrade Available', 'We can upgrade your Room number 1 to a Deluxe Suite for only ₱1,500 extra. Interested?', 'info', 0, '2025-11-18 13:29:26'),
(6, 1, 'Welcome to Dampa Resort!', 'Thank you for registering. Start exploring our beautiful beachside rooms and make your first booking today!', 'info', 0, '2025-11-18 21:29:38'),
(7, 1, 'New Rooms Available', 'We have added 5 new beachfront rooms with stunning ocean views. Check them out now!', 'info', 0, '2025-11-18 19:29:38'),
(8, 3, 'Booking Confirmed! 🎉', 'Your booking for Couple Room (Check-in: Dec 21, 2025) has been confirmed!', 'success', 0, '2025-11-20 17:36:11'),
(9, 3, 'Payment Received ✅', 'Payment of ₱21,000 for Small Room has been successfully processed. Transaction ID: GCASH-20241113-004', 'success', 0, '2025-11-17 17:36:11'),
(10, 3, 'Upcoming Stay Reminder 📅', 'Your stay at Small Room is coming up in 14 days! We\'re excited to welcome you!', 'info', 0, '2025-11-20 16:36:11'),
(11, 3, 'Pending Payment ⏳', 'Your booking for Room 2 + Couple Room is awaiting payment. Total: ₱28,500', 'warning', 1, '2025-11-19 17:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('Pending','Success','Failed','Refunded') DEFAULT 'Pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `customer_id`, `amount`, `payment_method`, `payment_status`, `transaction_id`, `payment_date`, `notes`) VALUES
(1, 19, 6, 1000.00, 'GCash', '', NULL, '2025-11-22 07:11:18', NULL),
(2, 20, 6, 1000.00, 'GCash', '', NULL, '2025-11-22 07:12:37', NULL),
(3, 21, 9, 1000.00, 'GCash', '', NULL, '2025-11-26 08:18:52', NULL),
(4, 22, 10, 1000.00, 'GCash', '', NULL, '2025-11-27 07:42:31', NULL),
(5, 23, 11, 1000.00, 'GCash', '', NULL, '2025-11-27 08:45:22', NULL),
(6, 24, 6, 1000.00, 'GCash', '', NULL, '2025-11-27 15:36:24', NULL),
(7, 27, 6, 1000.00, 'GCash', '', NULL, '2025-11-28 07:39:44', NULL),
(8, 28, 19, 1000.00, 'GCash', '', NULL, '2025-11-28 09:55:27', NULL),
(9, 29, 20, 1000.00, 'GCash', '', NULL, '2025-11-29 15:53:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review_text` text DEFAULT NULL,
  `review_date` timestamp NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `booking_id`, `customer_id`, `rating`, `review_text`, `review_date`, `created_at`, `updated_at`) VALUES
(1, 12, 6, 5, 'very nice room', '2025-11-13 05:06:16', '2025-11-13 05:06:16', '2025-11-13 05:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `capacity` int(11) NOT NULL,
  `rate` decimal(10,2) NOT NULL,
  `amenities` text DEFAULT NULL,
  `status` enum('Available','Not Available') DEFAULT 'Available',
  `room_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_name`, `capacity`, `rate`, `amenities`, `status`, `room_image`, `created_at`) VALUES
(1, 'Room 1', 15, 7000.00, '[\"Attached Cottage\", \"Long Table & Chairs\", \"CR\", \"Sink\", \"2 Wall Fans\", \"Gas Stove\", \"Stainless Grill\"]', 'Available', 'room1.jpg', '2025-11-20 17:54:46'),
(2, 'Room 2', 15, 7000.00, '[\"CR\", \"Wall Fans\", \"Spacious\"]', 'Available', 'room2.jpg', '2025-11-20 17:54:46'),
(3, 'Small Room', 15, 7000.00, '[\"Air Conditioning\", \"Seaside View\", \"CR\"]', 'Available', 'small_room.jpg', '2025-11-20 17:54:46'),
(4, 'Couple Room', 7, 2500.00, '[\"Cozy Setup\", \"CR\", \"Wall Fan\"]', 'Available', 'couple_room.jpg', '2025-11-20 17:54:46'),
(5, 'Big Roomsss', 20, 7000.00, '[\"Spacious\", \"CR\", \"Wall Fans\", \"Multiple Beds\", hello]', 'Not Available', 'big_room.jpg', '2025-11-20 17:54:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `contact_number` (`contact_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_bookings_customer` (`customer_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `contact_number` (`contact_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_customer` (`customer_id`),
  ADD KEY `idx_transaction` (`transaction_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD UNIQUE KEY `unique_booking_rating` (`booking_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
