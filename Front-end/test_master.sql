-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 17, 2021 at 03:17 AM
-- Server version: 5.7.33
-- PHP Version: 7.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mhcexam_exam_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `test_master`
--

CREATE TABLE `test_master` (
  `SLN` int(11) NOT NULL,
  `Test_Name` varchar(20) NOT NULL,
  `Teacher` tinyint(4) NOT NULL,
  `Active` char(3) NOT NULL,
  `Test_Date` date NOT NULL,
  `Start_Time` time NOT NULL,
  `Duration` int(11) NOT NULL,
  `Marks_per_Question` int(11) NOT NULL,
  `Close` tinyint(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `test_master`
--

INSERT INTO `test_master` (`SLN`, `Test_Name`, `Teacher`, `Active`, `Test_Date`, `Start_Time`, `Duration`, `Marks_per_Question`, `Close`) VALUES
(1, 'Mock Test 2', 0, '1', '2020-10-12', '18:00:00', 200, 1, 0),
(2, 'Mock Test 2', 0, '1', '2020-10-13', '15:00:00', 11, 1, 0),
(3, 'Mock Test 1', 0, '1', '2020-10-14', '11:00:00', 720, 10, 0),
(4, 'Mock Test 1', 0, '1', '2020-10-15', '11:30:00', 720, 10, 0),
(5, 'Mock Test 3', 0, '1', '2020-10-16', '15:00:00', 11, 1, 0),
(6, 'Mock Test 3', 0, '1', '2020-10-17', '14:00:00', 600, 10, 0),
(7, 'Mock Test 4', 0, '0', '2020-10-18', '15:00:00', 11, 1, 0),
(8, 'Mock Test 4', 0, '1', '2020-10-18', '15:00:00', 11, 1, 0),
(9, 'Mock Test 1', 0, '0', '2020-10-18', '04:00:00', 360, 1, 1),
(10, 'Final Test', 0, '1', '2020-11-21', '14:00:00', 70, 1, 1),
(11, 'Mock Test 1', 0, '1', '2020-10-29', '18:00:00', 2, 1, 0),
(12, 'Mock Test 1', 0, '0', '2020-10-29', '06:00:00', 2, 10, 0),
(13, 'Mock Test 1', 0, '1', '2020-11-05', '10:20:00', 20, 1, 0),
(14, 'Mock Test 2', 0, '1', '2020-11-08', '14:00:00', 20, 1, 0),
(15, 'Final Test', 0, '1', '2020-11-12', '13:00:00', 70, 1, 0),
(16, 'Mock Test 1', 0, '1', '2020-11-11', '20:15:00', 20, 1, 0),
(17, 'Mock Test 4', 0, '1', '2020-11-13', '14:00:00', 20, 1, 0),
(18, 'Mock Test 4', 0, '1', '2020-11-14', '14:50:00', 20, 1, 0),
(19, 'Mock Test 4', 0, '1', '2020-11-15', '14:00:00', 20, 1, 0),
(20, 'Mock Test 4', 0, '1', '2020-11-18', '14:00:00', 20, 1, 1),
(21, 'Final Test', 0, '1', '2020-11-19', '14:00:00', 70, 1, 1),
(22, 'Mock Test 3', 0, '1', '2020-11-20', '14:00:00', 20, 1, 0),
(23, 'Mock Test 4', 0, '1', '2020-11-23', '14:00:00', 20, 1, 0),
(24, 'Final Test', 0, '1', '2020-11-24', '14:00:00', 70, 1, 0),
(25, 'Final Test', 0, '1', '2020-11-25', '14:00:00', 70, 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `test_master`
--
ALTER TABLE `test_master`
  ADD PRIMARY KEY (`SLN`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `test_master`
--
ALTER TABLE `test_master`
  MODIFY `SLN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
