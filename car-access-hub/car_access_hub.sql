-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 24, 2025 at 10:47 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_access_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_details`
--

DROP TABLE IF EXISTS `admin_details`;
CREATE TABLE IF NOT EXISTS `admin_details` (
  `AdminID` int NOT NULL AUTO_INCREMENT,
  `AUser` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `APwd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `AName` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`AdminID`),
  UNIQUE KEY `AUser` (`AUser`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_details`
--

INSERT INTO `admin_details` (`AdminID`, `AUser`, `APwd`, `AName`, `CreatedAt`) VALUES
(2, 'admin01', '$2y$10$tLkbBQSKdzLCyZGnMxotYeftCsK57HAyegcfJRbtcAnGswQpmDHmq', 'Super Admin', '2025-09-22 12:00:39'),
(3, 'Super Admin', 'admin123', 'Super Admin', '2025-09-22 12:00:39');

-- --------------------------------------------------------

--
-- Table structure for table `booking_details`
--

DROP TABLE IF EXISTS `booking_details`;
CREATE TABLE IF NOT EXISTS `booking_details` (
  `BID` int NOT NULL AUTO_INCREMENT,
  `CID` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Cname` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CAID` int DEFAULT NULL,
  `RegNo` varchar(13) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `BType` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Piclocation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Droplocation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `RSDate` date DEFAULT NULL,
  `REDate` date DEFAULT NULL,
  `BDate` datetime DEFAULT CURRENT_TIMESTAMP,
  `BStatus` enum('Pending','Confirmed','Cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  PRIMARY KEY (`BID`),
  KEY `CID` (`CID`),
  KEY `CAID` (`CAID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_details`
--

INSERT INTO `booking_details` (`BID`, `CID`, `Cname`, `CAID`, `RegNo`, `BType`, `Piclocation`, `Droplocation`, `RSDate`, `REDate`, `BDate`, `BStatus`) VALUES
(1, 'C01', 'Manish', 1, '0', 'One Way', 'Erode', 'Hosur', '2025-09-25', '2025-09-25', '2025-09-24 00:00:00', 'Confirmed'),
(2, 'C01', 'Manish', 2, '0', 'Two Way', 'salem', 'hosur', '2025-09-27', '2025-09-30', '2025-09-24 00:00:00', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `carowner_details`
--

DROP TABLE IF EXISTS `carowner_details`;
CREATE TABLE IF NOT EXISTS `carowner_details` (
  `OID` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `OPwd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Oname` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Mno` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `OEmail` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Addr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `RDate` date DEFAULT NULL,
  `Status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  PRIMARY KEY (`OID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carowner_details`
--

INSERT INTO `carowner_details` (`OID`, `OPwd`, `Oname`, `Mno`, `OEmail`, `Addr`, `RDate`, `Status`) VALUES
('CO01', '$2y$10$ae5ZZqpZoscJdDPyGkabge.HOoUtoQcQkFA2.s1A7PU6wK/JnMfga', 'Pradeep', '9597631314', 'pradeep@g.com', 'Erode', '2025-09-23', 'Approved'),
('CO02', '$2y$10$.mzc5XprBYKmCMb6BhPo1OGasVg9KNjMl.Qc8lMt7eZILOCfyA9Kq', 'ArunKumar', '7412589630', 'arun@gmail.com', 'Madurai', '2025-09-23', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `car_details`
--

DROP TABLE IF EXISTS `car_details`;
CREATE TABLE IF NOT EXISTS `car_details` (
  `CAID` int NOT NULL AUTO_INCREMENT,
  `OID` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `RegNo` varchar(13) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Alocation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CACategory` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Brand` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Model` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `YOM` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Colour` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SCapacity` int DEFAULT NULL,
  `RCStatus` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `InsStatus` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ABag` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `FType` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CarImage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `MCharge` decimal(10,2) DEFAULT NULL,
  `Charges` decimal(10,2) DEFAULT NULL,
  `RDate` date DEFAULT NULL,
  `Status` enum('Pending','Active','Inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  PRIMARY KEY (`CAID`),
  KEY `OID` (`OID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_details`
--

INSERT INTO `car_details` (`CAID`, `OID`, `RegNo`, `Alocation`, `CACategory`, `Brand`, `Model`, `YOM`, `Colour`, `SCapacity`, `RCStatus`, `InsStatus`, `ABag`, `FType`, `CarImage`, `MCharge`, `Charges`, `RDate`, `Status`) VALUES
(1, 'CO01', 'TN01AB1234', 'Coimbatore', 'Sedan', 'Toyota', 'Corella', '2022', 'White', 5, 'valid', 'Active', 'yes', 'Petrol', '1758618113_corolla', 500.00, 15.00, '0000-00-00', 'Active'),
(2, 'CO01', 'TN33PR2025', 'ERODE', 'SUV', 'Hyundai', 'creta', '2021', 'Black', 7, 'valid', 'Active', 'yes', 'Petrol', '1758618286_creta.png', 700.00, 20.00, '0000-00-00', 'Active'),
(3, 'CO02', 'TN08PT5432', 'MADURAI', 'Hatchback', 'Maruti', 'swift', '2022', 'Red', 5, 'valid', 'Active', 'yes', 'Petrol', '1758620176_swift', 400.00, 12.00, '0000-00-00', 'Active'),
(4, 'CO02', 'TN23TD9034', 'NEYVELI', 'LUXURY', 'BMW', 'SERIES 5', '2024', 'BLUE', 5, 'valid', 'Active', 'yes', 'Petrol', '1758620387_BMW', 2000.00, 40.00, '0000-00-00', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `customer_details`
--

DROP TABLE IF EXISTS `customer_details`;
CREATE TABLE IF NOT EXISTS `customer_details` (
  `CID` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CPwd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Cname` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Mno` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CEmail` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Addr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `RDate` date DEFAULT NULL,
  `Status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  PRIMARY KEY (`CID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_details`
--

INSERT INTO `customer_details` (`CID`, `CPwd`, `Cname`, `Mno`, `CEmail`, `Addr`, `RDate`, `Status`) VALUES
('C01', '$2y$10$xcZlUIG9NzOClVX7J31I1.TkyCKFr7WXzIemDeWugQpuEbppqU9gq', 'Manish', '9345504199', 'manish@g.com', '35th block,Nehru Street,Tiruppur', '2025-09-23', 'Approved'),
('C02', '$2y$10$ymkk1gt26BfTbP/cXwW1y.kpqL/catDtL9qGnvUT/A5bDB5GAfyp6', 'Pavithra', '01475689230', 'pavi@g.com', 'Namakkal', '2025-09-23', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `farecalculation_details`
--

DROP TABLE IF EXISTS `farecalculation_details`;
CREATE TABLE IF NOT EXISTS `farecalculation_details` (
  `FCID` int NOT NULL AUTO_INCREMENT,
  `BID` int DEFAULT NULL,
  `Cname` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CAID` int DEFAULT NULL,
  `RegNo` varchar(13) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `MCharge` decimal(10,2) DEFAULT NULL,
  `Charges` decimal(10,2) DEFAULT NULL,
  `TKilometers` decimal(10,2) DEFAULT NULL,
  `TCharges` decimal(10,2) DEFAULT NULL,
  `WCharges` decimal(10,2) DEFAULT NULL,
  `OCharges` decimal(10,2) DEFAULT NULL,
  `GTotal` decimal(10,2) DEFAULT NULL,
  `CreatedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`FCID`),
  KEY `BID` (`BID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farecalculation_details`
--

INSERT INTO `farecalculation_details` (`FCID`, `BID`, `Cname`, `CAID`, `RegNo`, `MCharge`, `Charges`, `TKilometers`, `TCharges`, `WCharges`, `OCharges`, `GTotal`, `CreatedAt`) VALUES
(1, 1, '0', 1, '0', 500.00, 15.00, 120.00, 1800.00, 500.00, 0.00, 2300.00, '2025-09-24 06:27:23'),
(2, 2, '0', 2, '0', 700.00, 20.00, 250.00, 5000.00, 1000.00, 200.00, 6200.00, '2025-09-24 09:25:48');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_details`
--

DROP TABLE IF EXISTS `feedback_details`;
CREATE TABLE IF NOT EXISTS `feedback_details` (
  `FID` int NOT NULL AUTO_INCREMENT,
  `BID` int DEFAULT NULL,
  `CID` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Rating` int DEFAULT NULL,
  `Feedback` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`FID`),
  KEY `BID` (`BID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback_details`
--

INSERT INTO `feedback_details` (`FID`, `BID`, `CID`, `Rating`, `Feedback`, `CreatedAt`) VALUES
(2, 1, '0', 5, 'Its an wonderful journey', '2025-09-24 09:56:38'),
(3, 2, '0', 5, 'Best Service', '2025-09-24 10:20:46'),
(4, 2, '0', 5, 'Best Service', '2025-09-24 10:20:53'),
(5, 2, '0', 5, 'Best Service', '2025-09-24 10:22:15');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD CONSTRAINT `booking_details_ibfk_1` FOREIGN KEY (`CID`) REFERENCES `customer_details` (`CID`) ON DELETE SET NULL,
  ADD CONSTRAINT `booking_details_ibfk_2` FOREIGN KEY (`CAID`) REFERENCES `car_details` (`CAID`) ON DELETE SET NULL;

--
-- Constraints for table `car_details`
--
ALTER TABLE `car_details`
  ADD CONSTRAINT `car_details_ibfk_1` FOREIGN KEY (`OID`) REFERENCES `carowner_details` (`OID`) ON DELETE CASCADE;

--
-- Constraints for table `farecalculation_details`
--
ALTER TABLE `farecalculation_details`
  ADD CONSTRAINT `farecalculation_details_ibfk_1` FOREIGN KEY (`BID`) REFERENCES `booking_details` (`BID`) ON DELETE CASCADE;

--
-- Constraints for table `feedback_details`
--
ALTER TABLE `feedback_details`
  ADD CONSTRAINT `feedback_details_ibfk_1` FOREIGN KEY (`BID`) REFERENCES `booking_details` (`BID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
