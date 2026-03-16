-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 25, 2026 at 06:57 PM
-- Server version: 8.4.3
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gbc_reporting`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `crew` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `crew`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ryan', 1, 'ryanpdw10@gmail.com', '$2y$10$tPs7GLhuFxNpehHdFIGiaOFg5p3bQ4SjwIdUsFOxv1bjBiRWa5uBG', NULL, '2025-11-23 04:26:39', '2025-12-15 16:39:49');

-- --------------------------------------------------------

--
-- Table structure for table `daily_manpower`
--

CREATE TABLE `daily_manpower` (
  `id` int NOT NULL,
  `date` date NOT NULL,
  `datetime` datetime NOT NULL,
  `id_employee` int NOT NULL,
  `status` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `daily_manpower`
--

INSERT INTO `daily_manpower` (`id`, `date`, `datetime`, `id_employee`, `status`) VALUES
(1, '2026-02-25', '2026-02-26 02:48:55', 122, 1),
(2, '2026-02-25', '2026-02-26 02:48:55', 113, 1),
(3, '2026-02-25', '2026-02-26 02:48:55', 112, 1),
(4, '2026-02-25', '2026-02-26 02:48:55', 109, 1),
(5, '2026-02-25', '2026-02-26 02:48:55', 123, 7),
(6, '2026-02-25', '2026-02-26 02:48:55', 114, 8),
(7, '2026-02-25', '2026-02-26 02:48:55', 119, 9),
(8, '2026-02-25', '2026-02-26 02:48:55', 125, 1),
(9, '2026-02-25', '2026-02-26 02:48:55', 104, 1),
(10, '2026-02-25', '2026-02-26 02:48:55', 108, 1),
(11, '2026-02-25', '2026-02-26 02:48:55', 117, 15),
(12, '2026-02-25', '2026-02-26 02:48:55', 105, 15),
(13, '2026-02-25', '2026-02-26 02:48:55', 127, 15),
(14, '2026-02-25', '2026-02-26 02:48:55', 107, 15),
(15, '2026-02-25', '2026-02-26 02:48:55', 116, 15),
(16, '2026-02-25', '2026-02-26 02:48:55', 126, 20),
(17, '2026-02-25', '2026-02-26 02:48:55', 103, 15),
(18, '2026-02-25', '2026-02-26 02:48:55', 111, 15),
(19, '2026-02-25', '2026-02-26 02:48:55', 124, 15),
(20, '2026-02-25', '2026-02-26 02:48:55', 115, 20),
(21, '2026-02-25', '2026-02-26 02:48:55', 121, 15),
(22, '2026-02-25', '2026-02-26 02:48:55', 120, 1),
(23, '2026-02-25', '2026-02-26 02:48:55', 106, 21),
(24, '2026-02-25', '2026-02-26 02:48:55', 102, 6),
(25, '2026-02-25', '2026-02-26 02:48:55', 110, 11),
(26, '2026-02-25', '2026-02-26 02:48:55', 118, 15);

-- --------------------------------------------------------

--
-- Table structure for table `daily_report_offboard`
--

CREATE TABLE `daily_report_offboard` (
  `id` int NOT NULL,
  `date` date NOT NULL,
  `job_description` text NOT NULL,
  `id_location` int NOT NULL,
  `job_status` tinyint NOT NULL,
  `start` datetime NOT NULL,
  `finish` datetime NOT NULL,
  `duration` int GENERATED ALWAYS AS (timestampdiff(SECOND,`start`,`finish`)) STORED,
  `crew` varchar(25) NOT NULL,
  `technician1` int DEFAULT '0',
  `technician2` int DEFAULT '0',
  `technician3` int DEFAULT '0',
  `technician4` int DEFAULT '0',
  `technician5` int DEFAULT '0',
  `technician6` int DEFAULT '0',
  `technician7` int DEFAULT '0',
  `id_created` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_up` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_report_onboard`
--

CREATE TABLE `daily_report_onboard` (
  `id` int NOT NULL,
  `date` date NOT NULL,
  `id_machine` int NOT NULL,
  `smu` varchar(10) NOT NULL,
  `job_description` text NOT NULL,
  `id_location` int NOT NULL,
  `job_status` tinyint NOT NULL,
  `start` datetime NOT NULL,
  `finish` datetime NOT NULL,
  `duration` int GENERATED ALWAYS AS (timestampdiff(SECOND,`start`,`finish`)) STORED,
  `crew` varchar(25) NOT NULL,
  `technician1` int DEFAULT '0',
  `technician2` int DEFAULT '0',
  `technician3` int DEFAULT '0',
  `technician4` int DEFAULT '0',
  `technician5` int DEFAULT '0',
  `technician6` int DEFAULT '0',
  `technician7` int DEFAULT '0',
  `id_created` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_up` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Trakindo Technology', 'Technology', '2025-11-23 04:23:43', '2025-11-24 01:47:30'),
(2, 'PTFI', 'PTFI', '2025-11-23 04:23:43', '2025-11-23 04:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int NOT NULL,
  `department_id` int NOT NULL,
  `id_ptfi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `crew` tinyint NOT NULL,
  `position` tinyint NOT NULL,
  `name` varchar(255) NOT NULL,
  `site` tinyint(1) NOT NULL DEFAULT '2',
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `address` text,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `department_id`, `id_ptfi`, `crew`, `position`, `name`, `site`, `email`, `phone`, `password`, `photo`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(101, 1, '912515', 4, 5, 'Anton Wijaya', 2, '31340', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(102, 1, '887984', 1, 3, 'Syamsir Alam ', 2, '14584', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(103, 1, '898779', 1, 2, 'Muh. Nur Wahid', 2, '24764', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(104, 1, '80007976', 1, 2, 'Fariz Firmansyah', 2, '39806', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(105, 1, '80008042', 1, 1, 'Jaka Aditia Wiguna', 2, '40026', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(106, 1, '80007970', 1, 1, 'Rizal Fadilah WK', 2, '39795', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(107, 1, '80014431', 1, 1, 'Marlon Richard Hetharia', 2, '40268', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(108, 1, '901058', 1, 2, 'Firman Hendi', 2, '19050', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(109, 1, '80031610', 1, 1, 'Aris Nofrialdi ', 2, '10001265', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(110, 1, '80031877', 1, 1, 'Timarjan Ali', 2, '10001507', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(111, 1, '80031906', 1, 1, 'Muhammad Ibrahim Raevan Sailendra', 2, '10001730', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(112, 1, '80031716', 1, 1, 'Aris Ardianto ', 2, '10001732', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(113, 1, '80041365', 1, 1, 'Arif Landy Pratama', 2, '80041365', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(114, 1, '80017553', 1, 1, 'Dadan Permana', 2, '45516', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(115, 1, '80017544', 1, 1, 'Naufal Rakin', 2, '45517', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(116, 1, '80024784', 1, 1, 'Maskurniawan', 2, '10000045', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(117, 1, '80025548', 1, 1, 'Gridius Kenny Rogers Mambyeuw', 2, '10000221', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(118, 1, '80025549', 1, 1, 'Yoppy Salikin', 2, '10000225', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(119, 1, '80025763', 1, 1, 'Derry Ferdian', 2, '10000059', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(120, 1, '80017542', 1, 1, 'Rezki Pohan', 2, '45642', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(121, 1, '80028910', 1, 1, 'Rahman La Mai', 2, '10000747', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(122, 1, '80031574', 1, 1, 'Aldi Saputra', 2, '10001715', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(123, 1, '80031570', 1, 1, 'Bimafentura Sandy Tambotto', 2, '10001716', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(124, 1, '80031504', 1, 1, 'Muhammad Idris', 2, '10001740', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(125, 1, '61042822', 1, 1, 'EDI SURYADI', 2, '61042822', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(126, 1, '61042785', 1, 1, 'MEI KEVIN EKSANDYO', 2, '61042785', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(127, 1, '80012587', 1, 1, 'Mario Daud Lewerissa', 2, '10000745', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(128, 1, '80005576', 2, 2, 'Rochani', 2, '21903', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(129, 1, '80008128', 2, 1, 'Jon Natail', 2, '39803', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(130, 1, '900431', 2, 1, 'Repi Mujaini', 2, '18597', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(131, 1, '911383', 2, 2, 'Fransisco Redy', 2, '27799', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(132, 1, '80024987', 2, 1, 'Fatur Rahman', 2, '46241', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(133, 1, '909890', 2, 1, 'Moch. Rizky Galih Candra', 2, '21901', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(134, 1, '80031576', 2, 1, 'Aulia Subhan Al Arief', 2, '10001266', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(135, 1, '80031435', 2, 1, 'Febry Adrian ', 2, '10001505', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(136, 1, '80037467', 2, 1, 'Dedy Zufar Efendi', 2, '10003551', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(137, 1, '80037863', 2, 1, 'Rahmad Raharjo', 2, '10003555', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(138, 1, '881181', 2, 3, 'Ishak Matulessy', 2, '9067', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(139, 1, '80017551', 2, 1, 'Mohammad Ilham', 2, '45514', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(140, 1, '80024785', 2, 1, 'Wenny Setyono ', 2, '10000037', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(141, 1, '80025758', 2, 1, 'Muh. Rachmad', 2, '10000190', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(142, 1, '80025849', 2, 1, 'Muchammad Rizal', 2, '10000238', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(143, 1, '80024627', 2, 1, 'Magil Thomas Seranik ', 2, '10000041', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(144, 1, '80031946', 2, 1, 'Dwi Nur Prastiyo', 2, '10001714', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(145, 1, '80031568', 2, 1, 'Aditya Tri Nugroho', 2, '10001758', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(146, 1, '80031905', 2, 1, 'Asep Arifudin', 2, '10001772', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(147, 1, '61042949', 2, 1, 'MIFTAKHUL ADKHA', 2, '61042949', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(148, 1, '61042862', 2, 1, 'AHMAD RISKI MUZAKA', 2, '61042862', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(149, 1, '61042863', 2, 1, 'HANIF NUR LAILI', 2, '61042863', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(150, 1, '61042782', 3, 1, 'RISKI APRIANTO', 2, '61042782', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(151, 1, '900549', 3, 4, 'Pendi Pradana', 2, '16774', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(152, 1, '910296', 3, 3, 'Anan Ahmad Khoiri', 2, '21888', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(153, 1, '80014378', 3, 1, 'Yesaya Evan Yakobus', 2, '40037', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(154, 1, '909531', 3, 1, 'Endik Suliswanto', 2, '21701', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(155, 1, '898976', 3, 1, 'Ahmad Yusuf', 2, '25270', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(156, 1, '890907', 3, 1, 'Supardi bin Thamrin', 2, '19672', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(157, 1, '80024974', 3, 1, 'Janualri Pasolang', 2, '46788', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(158, 1, '80005457', 3, 1, 'Rudi Kurniawan', 2, '12066', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(159, 1, '895025', 3, 1, 'Aan Junanto', 2, '20805', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(160, 1, '80008132', 3, 1, 'Nurdin Solin', 2, '39804', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(161, 1, '80031430', 3, 1, 'Jefi Meisya Putra', 2, '10001267', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(162, 1, '80031907', 3, 1, 'Rohmad Fitriyanto', 2, '10001711', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(163, 1, '80031723', 3, 1, 'Baso Eko Pratama', 2, '10001748', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(164, 1, '80017545', 3, 1, 'Budi Arlan', 2, '45519', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(165, 1, '80025038', 3, 1, 'Trastha Agassi', 2, '45963', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(166, 1, '80025547', 3, 1, 'Marsel Eduard Burame', 2, '10000214', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(167, 1, '80025557', 3, 1, 'Rechard Angel Rumaseb', 2, '10000227', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(168, 1, '80026206', 3, 1, 'Steven R Sikora', 2, '10000188', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(169, 1, '80031307', 3, 1, 'Aidil Sam', 2, '10001581', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(170, 1, '80031878', 3, 1, 'Muhammad Yusril Zaenal', 2, '10001717', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(171, 1, '80032892', 3, 1, 'Kemal Pahlevi Putrasidi', 2, '10002218', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(172, 1, '80043026', 3, 1, 'Nanang Dwi Kurniawan', 2, '80043026', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(173, 1, '61042783', 3, 1, 'ANDRIS EFOD ADOLOF KBAREK', 2, '61042783', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(174, 1, '61042780', 3, 1, 'JUMARDIANSYAH', 2, '61042780', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(175, 1, '61042824', 3, 1, 'MUHAMMAD RIZQI MUHAIMIN', 2, '61042824', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(176, 1, '80007606', 3, 1, 'Isra Ir', 2, '80007606', '', '$2y$10$IsBn5yxCVsWlWIsv5dS3iOMyoU530dUDl9rbAqNGpLTfIp9n0g1RK', '', '', '', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(177, 1, '80032532', 3, 1, 'Ahmad Salzali', 2, '80032532', '', '$2y$10$MWNqIv0UG36aNyaqdBPgyOEInAfrIhShJtW3dqNUVHab6xsyGLno.', NULL, '', NULL, '2026-02-25 12:54:34', '2026-02-25 12:54:34');

-- --------------------------------------------------------

--
-- Table structure for table `equipment_status`
--

CREATE TABLE `equipment_status` (
  `id` int NOT NULL,
  `date` date NOT NULL,
  `equipment_no` varchar(64) NOT NULL,
  `hmu` varchar(20) NOT NULL,
  `condition` varchar(125) NOT NULL,
  `location` varchar(125) NOT NULL,
  `shift` varchar(125) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `equipment_status`
--

INSERT INTO `equipment_status` (`id`, `date`, `equipment_no`, `hmu`, `condition`, `location`, `shift`, `created_at`, `updated_at`) VALUES
(1, '2026-02-26', 'Minecat 730-471', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 16:53:51', '2026-02-25 16:57:44'),
(2, '2026-02-25', 'Minecat 730-470', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 16:57:24', '2026-02-25 16:57:24'),
(3, '2026-02-25', 'Minecat 730-533', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 16:57:24', '2026-02-25 16:57:37'),
(4, '2026-02-25', 'Riller 730-606', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 16:58:51', '2026-02-25 16:58:51'),
(5, '2026-02-25', 'Riller 730-557', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 16:59:29', '2026-02-25 16:59:29'),
(6, '2026-02-25', 'TL 730-559', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 17:00:32', '2026-02-25 17:00:32'),
(7, '2026-02-25', 'TL 730-583', '0', 'Good', 'RTA GBC', 'N/S Crew 1', '2026-02-25 17:00:43', '2026-02-25 17:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `handover`
--

CREATE TABLE `handover` (
  `id` int NOT NULL,
  `type` tinyint(1) NOT NULL,
  `no_panel` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `task_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `schedule_plan` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `location` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `urgently` tinyint(1) NOT NULL,
  `id_created` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `handover`
--

INSERT INTO `handover` (`id`, `type`, `no_panel`, `task_description`, `schedule_plan`, `location`, `urgently`, `id_created`, `created_at`, `updated_at`) VALUES
(3, 1, '730148', 'Install Mobile Node at Unit Getman and Deploy (Part at Cubical)', 'Plan', 'GBC', 1, 103, '2026-02-25 18:36:08', '2026-02-25 18:36:08'),
(4, 1, '942', 'Create general sertificate', 'Plan', 'GBC', 1, 103, '2026-02-25 18:36:39', '2026-02-25 18:36:39'),
(5, 1, '730645 &amp; 730647', 'Install Mobile Node at unit Getman and Deploy (Part at Cubical)', 'Plan', 'GBC', 1, 103, '2026-02-25 18:37:25', '2026-02-25 18:37:25'),
(6, 1, '886', 'Port 1 ORU Malfunction (Used for Fleet)', 'Plan', 'GBC', 1, 103, '2026-02-25 18:37:57', '2026-02-25 18:37:57'),
(7, 1, 'All LHD', 'Onboard radios Upgrade 4.32.1.1 see email from Fuad', 'Plan', 'GBC', 1, 103, '2026-02-25 18:38:37', '2026-02-25 18:38:37'),
(8, 1, '897', '- Commissioning Command\r\n- Config ADAM Switch\r\n- Reboring bracket box ADAM at Cabin', 'Plan', 'GBC', 1, 103, '2026-02-25 18:39:25', '2026-02-25 18:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int NOT NULL,
  `location` varchar(25) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `location`, `created_at`, `updated_at`) VALUES
(202, 'GBC P#10 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(203, 'GBC P#10 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(204, 'GBC P#10 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(205, 'GBC P#11 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(206, 'GBC P#11 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(207, 'GBC P#12 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(208, 'GBC P#12 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(209, 'GBC P#12 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(210, 'GBC P#13 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(211, 'GBC P#13 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(212, 'GBC P#14 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(213, 'GBC P#14 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(214, 'GBC P#15 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(215, 'GBC P#15 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(216, 'GBC P#16 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(217, 'GBC P#16 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(218, 'GBC P#17 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(219, 'GBC P#17 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(220, 'GBC P#17 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(221, 'GBC P#18 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(222, 'GBC P#18 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(223, 'GBC P#18 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(224, 'GBC P#19 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(225, 'GBC P#19 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(226, 'GBC P#2 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(227, 'GBC P#2 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(228, 'GBC P#20 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(229, 'GBC P#20 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(230, 'GBC P#21 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(231, 'GBC P#21 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(232, 'GBC P#22 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(233, 'GBC P#22 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(234, 'GBC P#23 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(235, 'GBC P#23 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(236, 'GBC P#24 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(237, 'GBC P#24 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(238, 'GBC P#25 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(239, 'GBC P#25 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(240, 'GBC P#26 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(241, 'GBC P#26 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(242, 'GBC P#27 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(243, 'GBC P#27 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(244, 'GBC P#28 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(245, 'GBC P#28 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(246, 'GBC P#29 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(247, 'GBC P#29 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(248, 'GBC P#3 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(249, 'GBC P#30 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(250, 'GBC P#30 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(251, 'GBC P#31 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(252, 'GBC P#31 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(253, 'GBC P#32 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(254, 'GBC P#32 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(255, 'GBC P#33 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(256, 'GBC P#33 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(257, 'GBC P#34 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(258, 'GBC P#34 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(259, 'GBC P#35 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(260, 'GBC P#36 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(261, 'GBC P#37 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(262, 'GBC P#4 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(263, 'GBC P#4 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(264, 'GBC P#4 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(265, 'GBC P#5 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(266, 'GBC P#5 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(267, 'GBC P#6 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(268, 'GBC P#6 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(269, 'GBC P#7 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(270, 'GBC P#7 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(271, 'GBC P#8 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(272, 'GBC P#9 EAST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(273, 'GBC P#9 WEST', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(274, 'KUCING LIAR ', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(275, 'GBC RTA 1', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(276, 'GBC RTA 2', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(277, 'GBC RTA 3', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(278, 'ANDALIMAN SHOP', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(279, 'GBC SERVICE LEVEL', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(280, 'CBS', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(281, 'ALS BAY 1', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(282, 'ALS BAY 2', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(283, 'ALS BAY 3', '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(284, 'TERA SHOP', '2026-02-26 12:00:00', '2026-02-26 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `machines`
--

CREATE TABLE `machines` (
  `id` int NOT NULL,
  `type` tinyint(1) NOT NULL,
  `sn` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `model` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `site` tinyint(1) DEFAULT '2',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `machines`
--

INSERT INTO `machines` (`id`, `type`, `sn`, `model`, `number`, `site`, `created_at`, `updated_at`) VALUES
(201, 0, '', 'WATER CANON', '538', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(202, 0, '', 'WATER CANON', '597', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(203, 0, 'AUTOMINE', 'SANDVIK', '710690', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(204, 0, '9SD00025-MXZ02026', 'R1600H', '710625', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(205, 0, '9EW77008 - MXZ002031', 'R1600H', '710629', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(206, 0, '9PP77002 - MXZ00205', 'R1600H', '710633', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(207, 0, '9YZ77002 - MINEGEM', 'R1600H', '710635', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(208, 0, 'COMMAND - MXZ002024', 'R1600H', '710637', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(209, 0, '9SD77006 - MXZ002023', 'R1600H', '710637', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(210, 0, '9YZ77006 - MXZ002025', 'R1600H', '710638', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(211, 0, '9SD01027 - MINEGEM', 'R1600H', '710647', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(212, 0, '9SD77012 - MINEGEM', 'R1600H', '710648', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(213, 0, '9YZ00821 - MXY00199', 'R1600G', '710645', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(214, 0, '9SD00275 - MXZ00204', 'R1600H', '710652', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(215, 0, '9SD00279 - MXZ00209', 'R1600H', '710653', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(216, 0, '9SD77005 - MXZ02027', 'R1600H', '710654', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(217, 0, '9SD77004-MINEGEM', 'R1600H', '710655', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(218, 0, '9SD00435 - MXZ002015', 'R1600H', '710656', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(219, 0, '9SD00436 - MXY00193', 'R1600H', '710657', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(220, 0, '9SD00439 - MXZ00315', 'R1600H', '710658', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(221, 0, '9SD00440 - MXY00195', 'R1600H', '710659', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(222, 0, '9SD00447 - MXZ00206', 'R1600H', '710660', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(223, 0, '9SD77007-MXZ002037', 'R1600H', '710662', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(224, 0, '9SD77006 - MXZ002022', 'R1600H', '710661', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(225, 0, '9SD00033 - MINEGEM', 'R1600H', '710663', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(226, 0, '9SD00528 - MXZ002039', 'R1600H', '710665', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(227, 0, '9SD00527 - MINEGEM', 'R1600H', '710666', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(229, 0, '9SD77017 - MINEGEM', 'R1600H', '710668', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(230, 0, '9SD00555 - MINEGEM', 'R1600H', '710667', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(231, 0, '9SD00576 - MINEGEM', 'R1600H', '710676', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(232, 0, '9SD00560-MXZ02034', 'R1600H', '710671', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(233, 0, '9SD00582 - MINEGEM', 'R1600H', '710681', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(234, 0, '9SD00807 - MXZ002013', 'R1600H', '710691', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(235, 0, '9SD00808 - MINEGEM', 'R1600H', '710692', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(236, 0, '9SD00797 - MXZ00358', 'R1600H', '710693', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(237, 0, '9SD00802 - MXZ00342', 'R1600H', '710694', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(238, 0, '9SD00855 - MXZ00378', 'R1600H', '7106102', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(239, 0, '9SD00796 - MXZ00356', 'R1600H', '710695', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(240, 0, '9SD00817 - MXZ00343', 'R1600H', '710696', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(241, 0, '9SD00842 - MXZ00345', 'R1600H', '710697', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(242, 0, '9SD00853 - MINEGEM', 'R1600H', '710699', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(243, 0, '9SD00843 - MXZ00361', 'R1600H', '710698', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(245, 0, 'SBR00000 - MINEGEM', 'R1700G', '710867', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(246, 0, '9SD00854-MXZ00379', 'R1600H', '7106100', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(247, 0, '9SD00852-MXZ00377', 'R1600H', '7106101', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(249, 0, '9SD00857-MXZ00357', 'R1600H', '7106103', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(250, 0, '9SD00862 - MXZ00362', 'R1600H', '7106104', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(251, 0, '9SD00861 - MXZ00344', 'R1600H', '7106105', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(252, 0, '9SD00864 - MINEGEM', 'R1600H', '7106106', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(253, 0, '9SD00863 - MINEGEM', 'R1600H', '7106107', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(254, 0, '9SD00869 - MINEGEM', 'R1600H', '7106108', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(255, 0, '9SD00865 - MINEGEM', 'R1600H', '7106109', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(256, 0, '9SD00868 - MINEGEM', 'R1600H', '7106110', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(257, 0, 'SBR77035 - MINETEC MRB', 'R1600H', '710882', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(258, 0, 'SBR77034 - MINETEC MRB', 'R1700G', '710883', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(259, 0, 'KT400173 - MINETEC', 'R1700K', '710885', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(260, 0, 'KT400176 - MINEGEM', 'R1700K', '710886', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(261, 0, 'KT400185 - MINETEC', 'R1700K', '710887', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(262, 0, 'KT400186 - MINETEC', 'R1700K', '710888', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(263, 0, 'KT400187 - MINETEC', 'R1700K', '710889', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(264, 0, 'KT400188 - MINETEC', 'R1700K', '710890', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(265, 0, 'KT400190 - MINEGEM', 'R1700K', '710891', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(266, 0, 'KT400212 - MINEGEM', 'R1700K', '710892', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(267, 0, 'KT400218 - MINEGEM', 'R1700K', '710893', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(268, 0, 'KT400216 - MINEGEM', 'R1700K', '710894', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(269, 0, 'KT400215 - MINEGEM', 'R1700K', '710895', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(270, 0, 'KT400220 - MINETEC', 'R1700K', '710896', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(271, 0, 'KT400217 - MINETEC', 'R1700K', '710897', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(272, 0, 'KT400222 - MINEGEM', 'R1700K', '710898', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(273, 0, 'KT400221 - MINEGEM', 'R1700K', '710899', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(274, 0, 'KT400219 - MINETEC', 'R1700K', '7108100', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(275, 0, 'KT400225 - MINETEC', 'R1700K', '7108101', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(276, 0, 'KT400226 - MINEGEM', 'R1700K', '7108102', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(277, 0, 'KT400224 - MINEGEM', 'R1700K', '7108103', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(278, 0, 'KT400223 - MINETEC', 'R1700K', '7108104', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(279, 0, 'KT400275 - MINETEC', 'R1700K', '7108105', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(280, 0, 'KT400277 - MINEGEM', 'R1700K', '7108106', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(281, 0, 'KT400280 - MINEGEM', 'R1700K', '7108107', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(282, 0, 'KT400284 - MINEGEM', 'R1700K', '7108108', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(283, 0, 'KT400285 - MINEGEM', 'R1700K', '7108109', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(284, 0, 'KT400287 - MINEGEM', 'R1700K', '7108110', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(285, 0, 'KT400289 - MINEGEM', 'R1700K', '7108111', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(286, 0, 'KT400293 - MXZ00268', 'R1700K', '7108112', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(287, 0, 'KT400294 - MINETEC', 'R1700K', '7108113', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(288, 0, 'KT400298 - MINEGEM', 'R1700K', '7108114', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(289, 0, 'KT400296 - MINEGEM', 'R1700K', '7108115', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(290, 0, 'KT400303 - MINEGEM ', 'R1700K', '7108116', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(291, 0, 'KT400298 - MINEGEM', 'R1700K', '7108117', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(292, 0, 'KT400305 - COMMAND', 'R1700K', '7108118', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(293, 0, ' KT400312 - MINETEC', 'R1700K', '7108119', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(294, 0, 'KT400313 - MINETEC', 'R1700K', '7108120', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(296, 0, 'KT400316 - MINEGEM', 'R1700K', '7108122', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(297, 0, 'KT400325 - MINEGEM', 'R1700K', '7108123', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(298, 0, 'KT400326 - MINEGEM', 'R1700K', '7108124', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(299, 0, 'KT400327 - MINEGEM', 'R1700K', '7108125', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(300, 0, 'KT400328 - MINETEC', 'R1700K', '7108126', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(301, 0, 'KT400409 - MINETEC', 'R1700K', '7108130', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(302, 0, 'KT400410 - MINETEC', 'R1700K', '7108131', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(303, 0, 'KT400414 - MINETEC', 'R1700K', '7108133', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(304, 0, 'KT400416 - MINETEC', 'R1700K', '7108135', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(305, 0, 'KT400422 - MINEGEM', 'R1700K', '7108138', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(306, 0, 'MINEGEM', 'R2900XE', '710932', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(307, 0, 'KT400423 - MINETEC', 'R1700K', '7108139', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(308, 0, 'MINEGEM', 'R2900XE', '710939', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(309, 0, 'MXZ00394', 'R2900XE', '710941', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(310, 0, 'MINEGEM', 'R2900XE', '710942', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(311, 0, 'MINEGEM', 'R2900XE', '710944', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(312, 0, 'MINEGEM', 'R2900XE', '710945', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(313, 0, 'KT400424 - MINETEC', 'R1700K', '7108140', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(314, 0, 'MINEGEM', 'R2900XE', '710939', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(315, 0, 'MINEGEM', 'R2900XE', '710938', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(316, 0, 'KT400169 - MINEGEM', 'R1700K', '9001', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(317, 0, 'KT400000 - MINETEC', 'R1700K', '7108142', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(318, 0, 'KT400000 - MINETEC', 'R1700K', '7108145', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(319, 0, 'MC730470', 'MINECAT', '730470', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(320, 0, '	MR730606', 'CABLE REELER', '730557', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(321, 0, 'MC730606', 'MINECAT', '730606', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(322, 0, 'MC730606', 'MINECAT', '730606', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(323, 0, 'MC730660', 'MINECAT', '730660', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(324, 0, 'MINETEC', 'R2900', '710928', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(325, 0, 'ZLK00000', 'R2900G', '710937', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(326, 0, 'Kucing Liar', 'R1700K', '7109001', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00'),
(327, 0, '', 'R1700G', '710825', 2, '2026-02-26 12:00:00', '2026-02-26 12:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `daily_manpower`
--
ALTER TABLE `daily_manpower`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_daily` (`id_employee`),
  ADD KEY `id_employee` (`id_employee`),
  ADD KEY `date` (`date`);

--
-- Indexes for table `daily_report_offboard`
--
ALTER TABLE `daily_report_offboard`
  ADD PRIMARY KEY (`id`),
  ADD KEY `technician1` (`technician1`,`technician2`,`technician3`,`technician4`,`technician5`,`technician6`,`technician7`),
  ADD KEY `id_location` (`id_location`),
  ADD KEY `id_created` (`id_created`),
  ADD KEY `technician2` (`technician2`);

--
-- Indexes for table `daily_report_onboard`
--
ALTER TABLE `daily_report_onboard`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_machine` (`id_machine`),
  ADD KEY `technician1` (`technician1`,`technician2`,`technician3`,`technician4`,`technician5`,`technician6`,`technician7`),
  ADD KEY `id_location` (`id_location`),
  ADD KEY `id_created` (`id_created`),
  ADD KEY `technician2` (`technician2`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `equipment_status`
--
ALTER TABLE `equipment_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `handover`
--
ALTER TABLE `handover`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `machines`
--
ALTER TABLE `machines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `daily_manpower`
--
ALTER TABLE `daily_manpower`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `daily_report_offboard`
--
ALTER TABLE `daily_report_offboard`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `daily_report_onboard`
--
ALTER TABLE `daily_report_onboard`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT for table `equipment_status`
--
ALTER TABLE `equipment_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `handover`
--
ALTER TABLE `handover`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=285;

--
-- AUTO_INCREMENT for table `machines`
--
ALTER TABLE `machines`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=329;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_report_onboard`
--
ALTER TABLE `daily_report_onboard`
  ADD CONSTRAINT `daily_report_onboard_ibfk_1` FOREIGN KEY (`id_location`) REFERENCES `locations` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `daily_report_onboard_ibfk_2` FOREIGN KEY (`id_created`) REFERENCES `employees` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `daily_report_onboard_ibfk_3` FOREIGN KEY (`id_machine`) REFERENCES `machines` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `daily_report_onboard_ibfk_4` FOREIGN KEY (`technician1`) REFERENCES `employees` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
