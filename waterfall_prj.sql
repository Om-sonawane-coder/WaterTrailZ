-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2023 at 11:58 AM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.2.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `waterfall_prj`
--

-- --------------------------------------------------------

--
-- Table structure for table `andaman_nicobar`
--

CREATE TABLE `andaman_nicobar` (
  `id` int(6) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `andaman_nicobar`
--

INSERT INTO `andaman_nicobar` (`id`, `value`) VALUES
(1, 'Jirkatang Waterfall, RMM3+WCF,'),
(2, 'White Surf Waterfall'),
(3, 'Wimberlygunj Waterfall'),
(4, 'Krishna Nallah Waterfall'),
(5, 'Saraj-Duo Falls'),
(6, 'Farm Tikery Water Falls'),
(7, 'Kalpong River Waterfall'),
(8, 'Mile Tilak Waterfalls');

-- --------------------------------------------------------

--
-- Table structure for table `dadra_and_nagar_haveli`
--

CREATE TABLE `dadra_and_nagar_haveli` (
  `id` int(6) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dadra_and_nagar_haveli`
--

INSERT INTO `dadra_and_nagar_haveli` (`id`, `value`) VALUES
(1, 'Small Waterfalls'),
(2, 'Karvir waterfall, Wasona,'),
(3, 'Umarkui Waterfalls'),
(4, 'Mahabavi Waterfalls'),
(5, 'Dapada Waterfalls');

-- --------------------------------------------------------

--
-- Table structure for table `tourbooked`
--

CREATE TABLE `tourbooked` (
  `id` int(11) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `aadhar` varchar(12) NOT NULL,
  `address` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `applied_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) NOT NULL,
  `entrytime` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `exittime` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `bookingtype` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tourbooked`
--

INSERT INTO `tourbooked` (`id`, `destination`, `name`, `surname`, `phone`, `aadhar`, `address`, `date_of_birth`, `applied_time`, `status`, `entrytime`, `exittime`, `bookingtype`) VALUES
(22, 'Jirkatang Waterfall, RMM3+WCF,', 'Prince ', 'Singh', '1234567890', '789456123568', 'hiotihietui', '2023-08-30', '2023-08-30 07:56:51', 'Applied', NULL, NULL, 'pre_booked'),
(23, 'Small Waterfalls', 'Om', 'Sonawane', '9714490412', '897678566789', 'Saidham complex', '2003-06-10', '2023-09-24 14:59:31', 'Applied', NULL, NULL, 'pre_booked');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `andaman_nicobar`
--
ALTER TABLE `andaman_nicobar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dadra_and_nagar_haveli`
--
ALTER TABLE `dadra_and_nagar_haveli`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tourbooked`
--
ALTER TABLE `tourbooked`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `andaman_nicobar`
--
ALTER TABLE `andaman_nicobar`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `dadra_and_nagar_haveli`
--
ALTER TABLE `dadra_and_nagar_haveli`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tourbooked`
--
ALTER TABLE `tourbooked`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
