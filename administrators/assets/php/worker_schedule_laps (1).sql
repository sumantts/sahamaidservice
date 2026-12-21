-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 01:02 PM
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
-- Database: `sahaserv_sahamaidservice`
--

-- --------------------------------------------------------

--
-- Table structure for table `worker_schedule_laps`
--

CREATE TABLE `worker_schedule_laps` (
  `wsl_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'PK of user_details',
  `qs_id` int(11) NOT NULL COMMENT 'PK of quick_services',
  `sa_id` int(11) NOT NULL COMMENT 'PK of service_area',
  `sa_id_child` int(11) NOT NULL COMMENT 'PK of service_area',
  `day_name` varchar(12) NOT NULL,
  `day_name_status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=true 0=false',
  `from_time` time NOT NULL,
  `to_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `worker_schedule_laps`
--

INSERT INTO `worker_schedule_laps` (`wsl_id`, `user_id`, `qs_id`, `sa_id`, `sa_id_child`, `day_name`, `day_name_status`, `from_time`, `to_time`) VALUES
(1, 334, 9, 34, 46, 'monday', 1, '04:00:00', '05:00:00'),
(2, 334, 9, 34, 35, 'monday', 1, '04:00:00', '05:00:00'),
(3, 334, 9, 34, 46, 'monday', 1, '06:00:00', '07:00:00'),
(4, 334, 9, 34, 35, 'monday', 1, '06:00:00', '07:00:00'),
(5, 334, 9, 34, 46, 'tuesday', 1, '08:00:00', '09:00:00'),
(6, 334, 9, 34, 35, 'tuesday', 1, '08:00:00', '09:00:00'),
(7, 334, 9, 34, 46, 'tuesday', 1, '09:00:00', '10:00:00'),
(8, 334, 9, 34, 35, 'tuesday', 1, '09:00:00', '10:00:00'),
(9, 334, 9, 34, 46, 'wednesday', 1, '11:00:00', '12:00:00'),
(10, 334, 9, 34, 35, 'wednesday', 1, '11:00:00', '12:00:00'),
(11, 334, 9, 34, 46, 'thursday', 1, '13:00:00', '14:00:00'),
(12, 334, 9, 34, 35, 'thursday', 1, '13:00:00', '14:00:00'),
(13, 334, 9, 34, 46, 'thursday', 1, '15:00:00', '16:59:00'),
(14, 334, 9, 34, 35, 'thursday', 1, '15:00:00', '16:59:00'),
(15, 334, 9, 34, 46, 'friday', 1, '17:00:00', '18:00:00'),
(16, 334, 9, 34, 35, 'friday', 1, '17:00:00', '18:00:00'),
(17, 334, 9, 34, 46, 'friday', 1, '19:00:00', '20:00:00'),
(18, 334, 9, 34, 35, 'friday', 1, '19:00:00', '20:00:00'),
(19, 334, 9, 34, 46, 'saturday', 1, '00:00:00', '23:59:00'),
(20, 334, 9, 34, 35, 'saturday', 1, '00:00:00', '23:59:00'),
(21, 334, 9, 34, 46, 'sunday', 1, '00:00:00', '23:59:00'),
(22, 334, 9, 34, 35, 'sunday', 1, '00:00:00', '23:59:00'),
(23, 334, 9, 34, 46, 'monday', 1, '19:00:00', '20:00:00'),
(24, 334, 9, 34, 35, 'monday', 1, '19:00:00', '20:00:00'),
(26, 334, 9, 34, 35, 'monday', 1, '19:15:00', '20:15:00'),
(27, 334, 25, 34, 46, 'monday', 1, '00:00:00', '23:59:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `worker_schedule_laps`
--
ALTER TABLE `worker_schedule_laps`
  ADD PRIMARY KEY (`wsl_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `worker_schedule_laps`
--
ALTER TABLE `worker_schedule_laps`
  MODIFY `wsl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
