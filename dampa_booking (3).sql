-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 08:33 AM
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
-- Database: `dampa_booking`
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
(0, 'ADMIN', 1, 'LOGOUT', 'Admin Emmaruth Paris logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-22 07:19:52');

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
(16, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:06:33', 'Pending', '2025-11-22 07:06:52', '2025-11-22 07:06:52', 'Paid'),
(17, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:10:14', 'Pending', '2025-11-22 07:10:24', '2025-11-22 07:10:24', 'Paid'),
(18, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:10:53', 'Pending', '2025-11-22 07:10:56', '2025-11-22 07:10:56', 'Paid'),
(19, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:11:13', 'Confirmed', '2025-11-22 07:11:15', '2025-11-22 07:11:18', 'Paid'),
(20, 6, 'Erich Blancada Castillo', '2025-11-22 15:07:00', '2025-11-23 15:09:00', 10, '[{\"name\":\"Small Room\",\"price\":7000,\"qty\":1,\"amount\":7000}]', 7000.00, '2025-11-22 07:12:27', 'Confirmed', '2025-11-22 07:12:30', '2025-11-22 07:12:37', 'Paid');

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
(6, 'Erich', 'Blancada', 'Castillo', 'Male', '09556781232', 'ErichCast@gmail.com', '$2y$10$lFL.FTgSrBBj98CGFZ7o6.TKCw8Ur/Y17n8bISjAdcEM3vsKN7Ese', 'profile_691d5822728c1.jpg'),
(7, 'Rheyven', 'Fronda', 'Bausas', 'Male', '09386752667', 'venbausas@gmail.com', 'rheyven', NULL),
(8, 'archer', 'silo', 'javier', 'Male', '09124567896', 'archerSilo@gmail.com', '$2y$10$Km68EO3sHwV2aur7XHpZ8.SxZwqXEvNzuhi0d8F1cagFmV/9W8Dxu', 'profile_691fa5acd0829.jpg');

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
(2, 20, 6, 1000.00, 'GCash', '', NULL, '2025-11-22 07:12:37', NULL);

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
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `checkin_datetime` datetime DEFAULT NULL,
  `checkout_datetime` datetime DEFAULT NULL,
  `pax` int(11) DEFAULT NULL,
  `room_name` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `name`, `age`, `phone`, `checkin_datetime`, `checkout_datetime`, `pax`, `room_name`, `total_amount`) VALUES
(1, 'Kimberly Urge', 21, '09765124578', '2025-10-06 07:00:00', '2025-10-07 07:00:00', 10, 'Room 1', 7000.00),
(2, 'Kimberly Urge', 21, '09765124578', '2025-10-12 09:00:00', '2025-10-13 09:00:00', 10, 'Room 1', 7000.00);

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
(5, 'Big Room', 20, 7000.00, '[\"Spacious\", \"CR\", \"Wall Fans\", \"Multiple Beds\"]', 'Available', 'big_room.jpg', '2025-11-20 17:54:46');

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
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
