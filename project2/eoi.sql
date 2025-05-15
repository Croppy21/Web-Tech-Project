-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2025 at 04:42 AM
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
-- Database: `cmaa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL,
  `job_ref` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `street_address` varchar(100) NOT NULL,
  `suburb_town` varchar(50) NOT NULL,
  `state` varchar(3) NOT NULL,
  `postcode` varchar(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `skill1` varchar(50) DEFAULT NULL,
  `skill2` varchar(50) DEFAULT NULL,
  `skill3` varchar(50) DEFAULT NULL,
  `skill4` varchar(50) DEFAULT NULL,
  `skill5` varchar(50) DEFAULT NULL,
  `skill6` varchar(50) DEFAULT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `job_ref`, `first_name`, `last_name`, `dob`, `gender`, `street_address`, `suburb_town`, `state`, `postcode`, `email`, `phone`, `skill1`, `skill2`, `skill3`, `skill4`, `skill5`, `skill6`, `other_skills`, `status`, `created_at`) VALUES
(1, 'ATCM1', 'mack', 'cropman', '2007-12-27', 'Male', '12 noel Street', 'Brighton East', 'VIC', '3187', 'cropmanmack@gmail.com', '0423290996', 'Excellent problem-solving skills', 'Work proficientlly in a team envirnoment', 'Other', '', '', '', 'This is a test.', 'New', '2025-05-14 05:20:01'),
(2, 'ATCM1', 'Jane', 'Smith', '2007-12-27', 'Female', 'Unit 1, 2 oak street', 'Brighton East', 'VIC', '3187', 'JSMith@gmail.com', '0412345678', 'Attention to detail', 'Professional organisational skills', 'Other', '', '', '', 'This is a test.', 'New', '2025-05-14 05:20:42'),
(3, 'ATCM2', 'Charles', 'Croissant', '2003-12-03', 'Other', 'Flat 4, Palm Road', 'Brighton East', 'VIC', '3187', 'CCroissant@gmail.com', '0498749668', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simul', 'Strong communication skills, including verbal and ', 'Work proficientlly in a team envirnoment', 'Attention to detail', 'Professional organisational skills', 'ANother test', 'New', '2025-05-14 05:21:14'),
(4, 'ATCM2', 'Jess', 'Blackman', '2005-08-11', 'Female', '31 Sooner Street', 'Brighton East', 'VIC', '3187', 'JBlackMan@gmail.com', '0464830995', 'Strong communication skills, including verbal and ', 'Attention to detail', 'Professional organisational skills', 'Other', '', '', 'cheese.', 'New', '2025-05-15 01:56:23'),
(5, 'ATCM2', 'Walter', 'Whte', '1996-06-14', 'Male', '248 Old Prospect Rd', 'Brighton East', 'NSW', '2145', 'TheDanger@gmail.com', '0296310688', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simul', 'Attention to detail', 'Professional organisational skills', 'Other', '', 'Excellent chemist.', 'New', '2025-05-15 02:09:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
