-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 12:59 PM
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
-- Table structure for table `whatsapp_chat`
--

CREATE TABLE `whatsapp_chat` (
  `chat_sl` int(11) NOT NULL,
  `contact_number` varchar(10) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `incoming_message` text NOT NULL,
  `outgoing_message` text NOT NULL,
  `incoming_message_date_time` datetime NOT NULL,
  `outgoing_message_date_time` datetime NOT NULL,
  `read_unread` enum('0','1') NOT NULL DEFAULT '1',
  `sent_message_status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=sent 2=delivered 3=seen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `whatsapp_chat`
--

INSERT INTO `whatsapp_chat` (`chat_sl`, `contact_number`, `contact_name`, `incoming_message`, `outgoing_message`, `incoming_message_date_time`, `outgoing_message_date_time`, `read_unread`, `sent_message_status`) VALUES
(1, '9733935161', 'Suman', '', 'Hi, myself kundan from SAHA Enterprise.\nplease tell me how I can help you?', '2026-12-04 12:05:19', '0000-00-00 00:00:00', '1', 1),
(2, '9733935161', 'suman', 'do you have Biriyani maker?', '', '2026-12-04 07:35:44', '2026-12-04 07:35:44', '1', 1),
(3, '9733935161', 'Suman', '', 'yes, we have specila biriyani maker.', '2026-12-04 12:06:54', '0000-00-00 00:00:00', '1', 1),
(4, '9733935161', 'suman', 'what is the special?', '', '2026-12-04 07:37:10', '2026-12-04 07:37:10', '1', 1),
(5, '9733935161', 'Suman', '', 'we have special Hyadrabadi Biriyani', '2026-12-04 12:07:45', '0000-00-00 00:00:00', '1', 1),
(6, '9733935161', 'Suman', '', 'Hi, myself kundan from SAHA Enterprise.\nplease tell me how I can help you?', '2026-12-04 12:11:09', '0000-00-00 00:00:00', '1', 1),
(7, '8100085814', 'Raja.chowdhary', '', 'Hello Raja, please tell me how can I help you?', '2026-12-04 12:12:05', '0000-00-00 00:00:00', '1', 1),
(8, '8100085814', 'Raja.chowdhary', 'Please come in my home this Sunday evening', '', '2026-12-04 07:42:24', '2026-12-04 07:42:24', '1', 1),
(9, '8100085814', 'Raja.chowdhary', '', 'thank you for your invitation', '2026-12-04 12:13:31', '0000-00-00 00:00:00', '1', 1),
(10, '8100085814', 'Raja.chowdhary', '', 'please tell me your convenient time?', '2026-12-04 12:13:42', '0000-00-00 00:00:00', '1', 1),
(11, '8100085814', 'Raja.chowdhary', 'Yep, please come eary 6 PM', '', '2026-12-04 07:43:57', '2026-12-04 07:43:57', '1', 1),
(12, '8100085814', 'Raja.chowdhary', '', 'yes, please', '2026-12-04 12:19:50', '0000-00-00 00:00:00', '1', 1),
(13, '8100085814', 'Raja.chowdhary', 'Okay, I will call you Sunday 5 pm', '', '2026-12-04 08:00:17', '2026-12-04 08:00:17', '1', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `whatsapp_chat`
--
ALTER TABLE `whatsapp_chat`
  ADD PRIMARY KEY (`chat_sl`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `whatsapp_chat`
--
ALTER TABLE `whatsapp_chat`
  MODIFY `chat_sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
