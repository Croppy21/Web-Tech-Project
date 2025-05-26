-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 02:58 PM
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
CREATE DATABASE IF NOT EXISTS `cmaa_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cmaa_db`;

-- --------------------------------------------------------

--
-- Table structure for table `enhancements`
--

CREATE TABLE `enhancements` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enhancements`
--

INSERT INTO `enhancements` (`id`, `title`, `description`) VALUES
(1, 'Sorting EOIs by any category', 'In the EOI management page the user has the option to sort EOIs by any field they wish. The user does this by clicking on the column title in the table, which sends a new query to the database.'),
(2, 'Management Login', 'To access the EOI management page the user must login using their management account, which are stored in the database. Management accounts have a unique email and a password, and a boolean that represents admin rights.'),
(3, 'Admin manager', 'Only managers with admin rights can register new managers. This prevents unverified users from creating accounts in order to access the EOI management page.'),
(4, 'Register and edit managers', 'The admin manage page allows admin managers to register new accounts or delete existing ones. The page displays all accounts and can be sorted by any category like the EOIs. '),
(6, 'Login temporarily disabled after 5 failed attempts', 'After 5 failed attempts the login page is disabled 5 minutes. The user is sent to the \"booted\" page, which refreshes itself  to periodically check how much time has passed, then restores the ability to login.'),
(7, 'Enhancements are read dynamically from database ', 'The enhancement documentation is stored in the database and displayed dynamically, much like the jobs page. This makes it easier to update as enhancements are made');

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
  `skill1` varchar(256) DEFAULT NULL,
  `skill2` varchar(256) DEFAULT NULL,
  `skill3` varchar(256) DEFAULT NULL,
  `skill4` varchar(256) DEFAULT NULL,
  `skill5` varchar(256) DEFAULT NULL,
  `skill6` varchar(256) DEFAULT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `job_ref`, `first_name`, `last_name`, `dob`, `gender`, `street_address`, `suburb_town`, `state`, `postcode`, `email`, `phone`, `skill1`, `skill2`, `skill3`, `skill4`, `skill5`, `skill6`, `other_skills`, `status`, `created_at`) VALUES
(3, 'ATCM2', 'Charles', 'Croissant', '2003-12-03', 'Other', 'Flat 4, Palm Road', 'Brighton East', 'VIC', '3187', 'CCroissant@gmail.com', '0498749668', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simul', 'Strong communication skills, including verbal and ', 'Work proficiently in a team environment', 'Attention to detail', 'Professional organisational skills', 'ANother test', 'Final', '2025-05-14 05:21:14'),
(4, 'ATCM2', 'Jess', 'Blackman', '2005-08-11', 'Female', '31 Sooner Street', 'Brighton East', 'VIC', '3187', 'JBlackMan@gmail.com', '0464830995', 'Strong communication skills, including verbal and ', 'Attention to detail', 'Professional organisational skills', 'Other', '', '', 'cheese.', 'Current', '2025-05-15 01:56:23'),
(5, 'ATCM2', 'Walter', 'White', '1996-06-14', 'Male', '248 Old Prospect Rd', 'Brighton East', 'NSW', '2145', 'TheDanger@gmail.com', '0296310688', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simul', 'Attention to detail', 'Professional organisational skills', 'Other', '', 'Excellent chemist.', 'Final', '2025-05-15 02:09:16'),
(10, 'ATCM2', 'bob', 'daBuilder', '2025-05-01', 'Male', 'Flat 5, 456 Elm Rd', 'St\' cheese', 'SA', '5111', 'bob@gmail.com', '0464 770 226', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simultaneously', 'Strong communication skills, including verbal and written', 'Professional organisational skills', '', '', '', 'New', '2025-05-21 04:19:13'),
(31, 'ATCM2', 'Emily', 'Wong', '1988-09-30', 'Female', '45 George St', 'Parramatta', 'NSW', '2150', 'emily.wong@example.com', '0423456789', 'Ability to manage various projects and tasks simultaneously', 'Attention to detail', NULL, NULL, NULL, NULL, 'Experienced with data entry', 'Current', '2025-05-25 14:00:00'),
(33, 'ATCM2', 'Sophie', 'Nguyen', '1992-07-22', 'Female', '10 Victoria Rd', 'Chatswood', 'NSW', '2067', 'sophie.nguyen@example.com', '0445678901', 'Attention to detail', 'Professional organisational skills', NULL, NULL, NULL, NULL, 'Fluent in Vietnamese', 'New', '2025-05-25 14:00:00'),
(35, 'ATCM2', 'Olivia', 'Brown', '1985-10-05', 'Female', '120 Stirling Hwy', 'Nedlands', 'WA', '6009', 'olivia.brown@example.com', '0467890123', 'Work proficiently in a team environment', NULL, NULL, NULL, NULL, NULL, 'MS Office proficient', 'Final', '2025-05-25 14:00:00'),
(37, 'ATCM2', 'Isla', 'Murphy', '1993-01-17', 'Female', '88 Franklin St', 'Melbourne', 'VIC', '3000', 'isla.murphy@example.com', '0489012345', 'Strong communication skills, including verbal and written', NULL, NULL, NULL, NULL, NULL, 'Customer service background', 'Current', '2025-05-25 14:00:00'),
(39, 'ATCM2', 'Grace', 'Kumar', '1994-11-23', 'Other', '15 Hay St', 'Subiaco', 'WA', '6008', 'grace.kumar@example.com', '0401234567', 'Excellent problem-solving skills', 'Strong communication skills, including verbal and written', 'Attention to detail', 'Professional organisational skills', 'Ability to manage various projects and tasks simultaneously', 'Work proficiently in a team environment', 'Fluent in Hindi', 'New', '2025-05-25 14:00:00'),
(40, 'ATCM1', 'James', 'Anderson', '1990-04-15', 'Male', '12 Smith St', 'Brunswick', 'VIC', '3056', 'james.anderson@example.com', '0412345678', 'Excellent problem-solving skills', 'Strong communication skills, including verbal and written', 'Work proficiently in a team environment', NULL, NULL, NULL, 'N/A', 'New', '2025-05-25 14:00:00'),
(41, 'ATCM2', 'Emily', 'Wong', '1988-09-30', 'Female', '45 George St', 'Parramatta', 'NSW', '2150', 'emily.wong@example.com', '0423456789', 'Ability to manage various projects and tasks simultaneously', 'Attention to detail', NULL, NULL, NULL, NULL, 'Experienced with data entry', 'Current', '2025-05-25 14:00:00'),
(42, 'ATCM1', 'Daniel', 'Taylor', '1995-12-11', 'Male', '78 Queen St', 'Adelaide', 'SA', '5000', 'daniel.taylor@example.com', '0434567890', 'Professional organisational skills', 'Work proficiently in a team environment', 'Strong communication skills, including verbal and written', 'Excellent problem-solving skills', NULL, NULL, 'N/A', 'Final', '2025-05-25 14:00:00'),
(43, 'ATCM2', 'Sophie', 'Nguyen', '1992-07-22', 'Female', '10 Victoria Rd', 'Chatswood', 'NSW', '2067', 'sophie.nguyen@example.com', '0445678901', 'Attention to detail', 'Professional organisational skills', NULL, NULL, NULL, NULL, 'Fluent in Vietnamese', 'New', '2025-05-25 14:00:00'),
(44, 'ATCM1', 'Liam', 'Patel', '1998-03-19', 'Male', '33 Grey St', 'South Brisbane', 'QLD', '4101', 'liam.patel@example.com', '0456789012', 'Strong communication skills, including verbal and written', 'Excellent problem-solving skills', 'Ability to manage various projects and tasks simultaneously', 'Work proficiently in a team environment', 'Attention to detail', 'Professional organisational skills', 'N/A', 'Current', '2025-05-25 14:00:00'),
(45, 'ATCM2', 'Olivia', 'Brown', '1985-10-05', 'Female', '120 Stirling Hwy', 'Nedlands', 'WA', '6009', 'olivia.brown@example.com', '0467890123', 'Work proficiently in a team environment', NULL, NULL, NULL, NULL, NULL, 'MS Office proficient', 'Final', '2025-05-25 14:00:00'),
(46, 'ATCM1', 'Lucas', 'Thompson', '1991-06-02', 'Male', '200 Northbourne Ave', 'Braddon', 'ACT', '2612', 'lucas.thompson@example.com', '0478901234', 'Excellent problem-solving skills', 'Professional organisational skills', 'Attention to detail', NULL, NULL, NULL, 'Data analysis experience', 'New', '2025-05-25 14:00:00'),
(47, 'ATCM2', 'Isla', 'Murphy', '1993-01-17', 'Female', '88 Franklin St', 'Melbourne', 'VIC', '3000', 'isla.murphy@example.com', '0489012345', 'Strong communication skills, including verbal and written', NULL, NULL, NULL, NULL, NULL, 'Customer service background', 'Current', '2025-05-25 14:00:00'),
(48, 'ATCM1', 'Ethan', 'Lee', '1996-08-09', 'Male', '55 Anzac Hwy', 'Glenelg', 'SA', '5045', 'ethan.lee@example.com', '0490123456', 'Ability to manage various projects and tasks simultaneously', 'Attention to detail', 'Professional organisational skills', 'Work proficiently in a team environment', NULL, NULL, 'N/A', 'Final', '2025-05-25 14:00:00'),
(49, 'ATCM2', 'Grace', 'Kumar', '1994-11-23', 'Other', '15 Hay St', 'Subiaco', 'WA', '6008', 'grace.kumar@example.com', '0401234567', 'Excellent problem-solving skills', 'Strong communication skills, including verbal and written', 'Attention to detail', 'Professional organisational skills', 'Ability to manage various projects and tasks simultaneously', 'Work proficiently in a team environment', 'Fluent in Hindi', 'New', '2025-05-25 14:00:00'),
(50, 'ATCM1', 'James', 'Matthews', '1989-02-14', 'Male', '21 Bridge Rd', 'Richmond', 'VIC', '3121', 'james.matthews@example.com', '0411222333', 'Strong communication skills, including verbal and written', 'Attention to detail', 'Professional organisational skills', NULL, NULL, NULL, 'Basic knowledge of HTML', 'New', '2025-05-25 14:00:00'),
(51, 'ATCM1', 'James', 'O’Connor', '1993-05-27', 'Other', '66 York St', 'Launceston', 'TAS', '7250', 'james.oconnor@example.com', '0422333444', 'Work proficiently in a team environment', 'Excellent problem-solving skills', NULL, NULL, NULL, NULL, NULL, 'New', '2025-05-25 14:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `title` tinytext NOT NULL,
  `job_ref_no` tinyint(4) NOT NULL,
  `company` tinytext NOT NULL,
  `location` tinytext NOT NULL,
  `salary` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `responsibilities` text NOT NULL,
  `qualifications` text NOT NULL,
  `skills` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`title`, `job_ref_no`, `company`, `location`, `salary`, `description`, `responsibilities`, `qualifications`, `skills`) VALUES
('Network Administrator', 1, 'AusTech Computing and Manufacturing', 'On Site', '90k-100k yearly est.', 'A Network Administator positon involves the configuration and handling of operational systems with various network infrastructure. This role is responsible for managing on-premise tasks and contributing to a secure online enviroment. The Network Adminsitrator will also be in commuincation with various other positions or teams and lead collaboration in various technolgoical infrastcture projects. You will report to the IT Operations Manager.', 'Network Management; Security Responsibilites; Maintaing Cloud infrastcture; Documentation; Troubleshooting', '5+ Years of experience in system adminsitrations fields with expertise in network infrastutrue and cloud services; Proficient in Windows Sever enviroments; Strong knowledge of virtualization technologies (Hyper-V); Experience with cloud platforms (AWS); Networking knowledge (TCP/IP, DNS, DHCP, VPN, VLANs, firewalls); Experience in scripting languages (e.g., PowerShell, Bash); Knowledge of IT security standards and best practices (e.g., firewalls, intrusion detection encryption)', 'Excellent problem-solving skills; Ability to manage various projects and tasks simultaneously; Strong communication skills, including verbal and written; Work proficiently in a team environment; Attention to detail; Professional organisational skills'),
('Senior Full-Stack Software Developer\r\n', 2, 'AusTech Computing and Manufacturing', 'On Site or Remote', '80k-100k yearly', 'As a Software Developer, you will manage the frontend and backend DANA framework which is our enviroment for our AusTech platform. In your role you will work closely with our Project Manager and a myriad of other development teams to create intuitive and engaing UI, as well as developing high-performance backend solutions. You will report to the Technical Lead on your project progress.', 'Design and implement user-friendly web interfaces;Ensure the technical feasibility of UI designs, optimizing the user experience across different devices and browsers;Work with databases (MySQL) to design efficient and scalable data models;Work with the development team and product manager on a daily basis to develop first-class product solutions;Communicate effectively with the product manager and other stakeholders to understand business requirements and translate them into technical solutions (and vice versa);Participate in code reviews, pair programming, and team meetings to share knowledge and best practices;Think critically to address complex problems, proposing innovative and practical solutions;Contribute to brainstorming sessions and provide technical insights into design discussions;Write clean, well-documented, and maintainable code with a focus on security, scalability, and performance', '5+ years of experience as a full stack developer;Strong experience managing Linux servers;Strong knowledge of frontend technologies (e.g., Angular);Proficiency in back-end frameworks (e.g., Node);Proficiency using database technologies (e.g., MySQL);Solid understanding of version control (Git);Experience with data security and privacy safeguards', 'Excellent problem-solving and communication skills, with an ability to articulate complex technical concepts to non-technical stakeholders;Experience with data security and privacy safeguards;Experience with containerization (e.g., Docker);Experience implementing DevOps practices;Experience with automated testing frameworks;Experience with CI/CD pipelines;Experience developing within the Angular and Node frameworks');

-- --------------------------------------------------------

--
-- Table structure for table `managers`
--

CREATE TABLE `managers` (
  `manager_id` int(11) NOT NULL,
  `email` varchar(60) NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `managers`
--

INSERT INTO `managers` (`manager_id`, `email`, `admin`, `password`) VALUES
(86, 'admin@atcm.com', 1, '$2y$10$rLyx552jC32caEiGeiURk.mLqM8NMaHAH2SvusY8WM8v8nGfPEv1q'),
(87, 'campbell.l@atcm.com', 0, '$2y$10$OGGwTjQsWsxjoQ5NTwUxher6Rm9JPx.3E.fiil0Wk.ZNh53a2ZdiC'),
(88, 'aaron.d@atcm.com', 0, '$2y$10$j3NgWKtno6xDPmbUFjqQhuc9VEhK0IIB8NhlPC2OKCEBOjsi723Cq'),
(89, 'asha.b@atcm.com', 0, '$2y$10$.QlP0pCaF6M2qM5mP9EyfurOaktTl6to3uHzBf49QdRFcmNs5ECP6'),
(90, 'mack.c@atcm.com', 0, '$2y$10$oROvgaIVMvBhNIrmsr1WAe0DCXhewJbsFrO0MnCPg.dJPB17NYHJ6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enhancements`
--
ALTER TABLE `enhancements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref_no`);

--
-- Indexes for table `managers`
--
ALTER TABLE `managers`
  ADD PRIMARY KEY (`manager_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enhancements`
--
ALTER TABLE `enhancements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_ref_no` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `managers`
--
ALTER TABLE `managers`
  MODIFY `manager_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
