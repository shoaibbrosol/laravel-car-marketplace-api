-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 10, 2025 at 10:51 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wisewheels-db`
--

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`id`, `country_id`, `name`, `slug`, `is_active`, `is_default`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Islamabad', 'slamabad', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(2, 1, 'Sindh', 'indh', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(3, 1, 'Punjab', 'unjab', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(4, 1, 'Khyber Pakhtunkhwa', 'hyber-akhtunkhwa', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(5, 1, 'Gilgit-Baltistan', 'ilgit-altistan', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(6, 1, 'Balochistan', 'alochistan', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18'),
(7, 1, 'Azad Kashmir', 'zad-ashmir', 1, 0, 0, '2025-11-10 10:51:18', '2025-11-10 10:51:18');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
