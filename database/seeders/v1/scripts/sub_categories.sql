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
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `ulid`, `name`, `display_name`, `description`, `slug`, `icon`, `status`, `is_active`, `is_default`, `sort_order`, `category_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'SEDAN', 'Sedan', 'Sedan', 'Sedan', 'sedan', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(2, 'HATCHBACK', 'HatchBack', 'HatchBack', 'HatchBack', 'hatchback', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(3, 'SUV', 'SUV', 'SUV', 'SUV', 'suv', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(4, 'COUPE', 'Coupe', 'Coupe', 'Coupe', 'coupe', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(5, 'MINI_VAN', 'Mini Van', 'Mini Van', 'Mini Van', 'mini-van', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(6, 'CROSSOVER', 'Crossover', 'Crossover', 'Crossover', 'crossover', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(7, 'STATION_WAGON', 'Station wagon', 'Station wagon', 'Station wagon', 'station-wagon', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(8, 'DOUBLE_CABIN', 'Double Cabin', 'Double Cabin', 'Double Cabin', 'double-cabin', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(9, 'MPV', 'MPV', 'MPV', 'MPV', 'mpv', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(10, 'PICKUP_TRUCK', 'Pickup truck', 'Pickup truck', 'Pickup truck', 'pickup-truck', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(11, 'MICRO_VAN', 'MIcro van', 'MIcro van', 'MIcro van', 'micro-van', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(12, 'MINI_SUV', 'Mini-SUV', 'Mini-SUV', 'Mini-SUV', 'mini-suv', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(13, 'VAN', 'Van', 'Van', 'Van', 'van', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(14, 'COMMERICAL', 'Commerical', 'Commerical', 'Commerical', 'commerical', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL),
(15, 'WAGON', 'Wagon', 'Wagon', 'Wagon', 'wagon', NULL, 'active', 1, 0, 0, 1, NULL, NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
