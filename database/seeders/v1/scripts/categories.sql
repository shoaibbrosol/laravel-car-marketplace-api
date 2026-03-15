-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 07, 2025 at 11:43 AM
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
-- Database: `ww-api`
--

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `ulid`, `name`, `display_name`, `description`, `slug`, `icon`, `status`, `is_active`, `is_default`, `sort_order`, `department_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '01K6YSRS8GSMQT7BXDHNW1WBP5', 'Cars', NULL, NULL, 'dolor-01K6YSRS8GSMQT7BXDHNW1WBP4', NULL, 'active', 1, 0, 0, 1, NULL, '2025-10-07 02:39:27', '2025-10-07 02:39:27');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
