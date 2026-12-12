-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 05:06 PM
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
-- Database: `climbinglogger`
--

-- --------------------------------------------------------

--
-- Table structure for table `ascents`
--

CREATE TABLE `ascents` (
  `ascentId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `routeId` int(11) NOT NULL,
  `dateClimbed` date NOT NULL,
  `attempts` int(11) NOT NULL,
  `result` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ascents`
--

INSERT INTO `ascents` (`ascentId`, `userId`, `routeId`, `dateClimbed`, `attempts`, `result`) VALUES
(2, 1, 4, '2026-12-12', 1, 'Flash'),
(3, 1, 5, '2026-12-10', 3, 'Sent'),
(4, 2, 4, '2026-12-12', 5, 'Project'),
(5, 9, 7, '2026-12-01', 1, 'Flash'),
(6, 4, 9, '2026-12-12', 2, 'Sent'),
(7, 5, 6, '2026-12-12', 1, 'Flash'),
(8, 10, 10, '2026-12-12', 1, 'Flash'),
(9, 7, 8, '2026-11-29', 2, 'Sent'),
(10, 10, 6, '2026-11-25', 6, 'Sent'),
(11, 8, 8, '2026-10-14', 2, 'Sent');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `routeId` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `grade` varchar(20) NOT NULL,
  `gradeOrder` int(10) NOT NULL,
  `color` varchar(20) NOT NULL,
  `requiredCert` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`routeId`, `name`, `type`, `grade`, `gradeOrder`, `color`, `requiredCert`) VALUES
(3, '1000 Grips', 'Lead', '5.10', 6, 'Purple', 'Lead'),
(4, 'The Widowmaker', 'Lead', '5.12+', 9, 'Black', 'Lead'),
(5, 'Whipper Snapper', 'Top Rope', '5.11', 7, 'Red', 'Belay'),
(6, 'Leap of Faith', 'Top Rope', '5.10', 6, 'Purple', 'Belay'),
(7, 'Overhang Over', 'Boulder', 'V0', 1, 'Yellow', 'None'),
(8, 'Slab Happy', 'Boulder', 'V0', 1, 'Yellow', 'None'),
(9, 'Gravity\'s Revenge', 'Top Rope', '5.9', 5, 'White', 'Belay'),
(10, 'Roof Raiser', 'Top Rope', '5.9', 5, 'White', 'Belay'),
(11, 'Hold Your Horses', 'Top Rope', '5.6', 2, 'Green', 'None'),
(12, 'Thin Air', 'Top Rope', '5.12', 8, 'Pink', 'Belay');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `belayCertified` tinyint(1) NOT NULL,
  `leadCertified` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `name`, `email`, `belayCertified`, `leadCertified`) VALUES
(1, 'David Hunter', 'dave@climbing.com', 1, 1),
(2, 'Howie Howard', 'howie@climbing.com', 1, 1),
(3, 'Dirty Dave', 'dirtydave@climbing.com', 1, 0),
(4, 'Emily Lund', 'emily@climbing.com', 1, 1),
(5, 'Dustin Friend', 'dustin@climbing.com', 1, 0),
(6, 'Rebecca Friend', 'becky@climbing.com', 0, 0),
(7, 'Paul Friend', 'paul@climbing.com', 0, 0),
(8, 'Jimmy Bruner', 'jim@climbing.com', 0, 0),
(9, 'James Bruner', 'james@climbing.com', 1, 0),
(10, 'Gene Hook', 'gene@climbing.com', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ascents`
--
ALTER TABLE `ascents`
  ADD PRIMARY KEY (`ascentId`),
  ADD KEY `fk_ascents_user` (`userId`),
  ADD KEY `fk_ascents_route` (`routeId`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`routeId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ascents`
--
ALTER TABLE `ascents`
  MODIFY `ascentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `routeId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ascents`
--
ALTER TABLE `ascents`
  ADD CONSTRAINT `fk_ascents_route` FOREIGN KEY (`routeId`) REFERENCES `routes` (`routeId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ascents_user` FOREIGN KEY (`userId`) REFERENCES `users` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
