-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 01:45 PM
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
-- Database: `vawc_form`
--

-- --------------------------------------------------------

--
-- Table structure for table `accused`
--

CREATE TABLE `accused` (
  `id` int(11) NOT NULL,
  `complain_no` int(11) DEFAULT NULL,
  `accused_name` varchar(100) DEFAULT NULL,
  `accused_cnic` varchar(20) DEFAULT NULL,
  `accused_address` varchar(255) DEFAULT NULL,
  `accused_relation` varchar(100) DEFAULT NULL,
  `accused_identified` varchar(10) DEFAULT NULL,
  `not_identified_details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accused`
--

INSERT INTO `accused` (`id`, `complain_no`, `accused_name`, `accused_cnic`, `accused_address`, `accused_relation`, `accused_identified`, `not_identified_details`) VALUES
(3, 1, 'bukhtiar', '32102', 'block 49', 'no relation', 'yes', NULL),
(4, 2, 'rayan', '32102', 'block e', 'no realtion', 'no ', 'case in processing'),
(5, 3, 'Ahmad', '32102', 'block y', 'brother', 'Yes', NULL),
(6, 4, 'veer', '32102', 'new colony', 'nothing', 'Yes', NULL),
(7, 5, 'farhad', '32102', 'block h', 'nothing', 'Yes', NULL),
(8, 6, 'farhan', '32102', 'block 40', 'cousin', 'Yes', NULL),
(9, 7, 'imran khan', '32102', 'block f', 'husband', 'Yes', NULL),
(10, 8, 'ali nisar', '32102', 'basti ahamdani', 'husband', 'Yes', NULL),
(11, 9, 'ali nisar', '32102', 'basti ahamdani', 'husband', 'Yes', NULL),
(12, 10, 'ali nisar', '32102', 'basti ahamdani', 'husband', 'Yes', NULL),
(13, 11, 'naveed', '32102', 'ghazi chowk', 'neighbors', 'Yes', NULL),
(14, 12, 'tariq mehmood', '32102', 'dera adda', 'wife', 'Yes', NULL),
(15, 13, 'arsalan javed', '32102', 'railway colony', 'wife', 'Yes', NULL),
(16, 14, 'unknown male', '', '', 'stranger', 'no', NULL),
(17, 15, 'munir ahmed', '32102', '', 'wife', 'Yes', NULL),
(25, 23, 'stranger', '', '', '', 'No', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `brought_by`
--

CREATE TABLE `brought_by` (
  `id` int(11) NOT NULL,
  `complain_no` int(11) DEFAULT NULL,
  `brought_by_name` varchar(100) DEFAULT NULL,
  `brought_by_cnic` varchar(20) DEFAULT NULL,
  `brought_by_relation` varchar(100) DEFAULT NULL,
  `brought_by_contact` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brought_by`
--

INSERT INTO `brought_by` (`id`, `complain_no`, `brought_by_name`, `brought_by_cnic`, `brought_by_relation`, `brought_by_contact`) VALUES
(3, 1, 'rashid', '32102', 'brother', '033324789'),
(4, 2, 'awase', '32102', 'brother', '0324567890'),
(5, 3, 'ghazi', '32102', 'husband', '0324567890'),
(6, 4, 'haider', '32102', 'father', '0345268100'),
(7, 5, 'faisal', '32102', 'cousin', '0321674321'),
(8, 6, 'faisal ', '32102', 'uncle', '03331986349'),
(9, 7, 'fatima khan', '32102', 'sister', '0324567890'),
(10, 8, 'iqra parveen', '32102', 'cousin', '03457808877'),
(11, 9, 'ali', '32102', 'brother', '03457808877'),
(12, 10, 'iqra parveen', '32102', 'cousin', '03457808877'),
(13, 11, 'rida iqbal', '32102', 'cousin', '0324567890'),
(14, 12, 'razia sultana', '32102', 'sister', '0321674321'),
(15, 13, 'maria iqbal', '32102', 'friend', '0324567890'),
(16, 14, 'areeba', '32102', 'friend', '0345268100'),
(17, 15, 'ayesha', '32102', 'sister', '0345268154'),
(25, 23, 'noor ', '32102', 'friend', '03331986349');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `complain_no` int(11) NOT NULL,
  `complain_received_by` varchar(200) NOT NULL,
  `complain_type` varchar(200) NOT NULL,
  `complain_date` date NOT NULL,
  `complain_time` time(6) NOT NULL,
  `complain_location` varchar(200) NOT NULL,
  `complain_status` varchar(50) DEFAULT 'In-Process'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`complain_no`, `complain_received_by`, `complain_type`, `complain_date`, `complain_time`, `complain_location`, `complain_status`) VALUES
(1, 'rashid', 'harastment', '2025-04-06', '12:45:00.000000', 'dera ghazi khan', 'In Process'),
(2, 'awase', 'street crime', '2025-03-03', '10:45:00.000000', 'dera ghazi kan', 'In-Process'),
(3, 'muzamil', 'property dispute', '2025-04-27', '05:33:00.000000', 'd g khan', 'Disposed Off'),
(4, 'rashid', 'kidnapping', '2025-04-29', '06:06:00.000000', 'd g khan', 'In Process'),
(5, 'muzamil', 'domestic violence', '2025-03-21', '06:20:00.000000', 'd g khan', 'In-Process'),
(6, 'muzamil', 'harastment', '2025-05-10', '14:43:00.000000', 'd g khan', 'Disposed Off'),
(7, 'rashid', 'domestic violence', '2025-12-04', '06:00:00.120000', '', 'In-Process'),
(8, 'awais', 'verbal abuse', '2025-11-06', '20:49:00.000000', 'basti ahamdani', 'In-Process'),
(9, 'awais', 'cyber harastment', '2025-11-06', '20:49:00.000000', 'samina sadat', 'In-Process'),
(10, 'awais', 'verbal abuse', '2025-11-06', '20:49:00.000000', 'basti ahamdani', 'In-Process'),
(11, 'muzamil', 'harastment', '2025-12-01', '00:04:00.000000', 'dera bus stand', 'In-Process'),
(12, 'rashid', 'physical assault', '2026-02-03', '07:30:00.000000', 'chowk qureshi', 'In-Process'),
(13, 'rashid', 'financial abuse', '2026-02-03', '07:30:00.000000', 'railway colony', 'In-Process'),
(14, 'awais', 'stalking', '2026-02-03', '07:30:00.000000', 'dera ghazi khan', 'In-Process'),
(15, 'muzamil', 'domestic violence', '2026-02-03', '07:30:00.000000', 'ALI  PUR', 'In-Process'),
(23, 'muzamil', 'harastment through phone', '2026-02-11', '02:05:00.000000', 'university road ', 'In-Process');

-- --------------------------------------------------------

--
-- Table structure for table `referral`
--

CREATE TABLE `referral` (
  `id` int(11) NOT NULL,
  `complain_no` int(11) DEFAULT NULL,
  `referred_medical` tinyint(1) DEFAULT NULL,
  `referred_police` tinyint(1) DEFAULT NULL,
  `referred_prosecutor` tinyint(1) DEFAULT NULL,
  `referred_mediation` tinyint(1) DEFAULT NULL,
  `immediate_solution` tinyint(1) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `victim_feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referral`
--

INSERT INTO `referral` (`id`, `complain_no`, `referred_medical`, `referred_police`, `referred_prosecutor`, `referred_mediation`, `immediate_solution`, `remarks`, `victim_feedback`) VALUES
(3, 1, 1, 1, 1, 0, NULL, '', 'there is no feedback'),
(4, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 3, 1, 1, 1, 1, 0, '', 'case solved successfully'),
(6, 4, 1, 1, 0, 1, 0, '', ''),
(7, 5, 1, 0, 1, 0, 0, NULL, ''),
(8, 6, 1, 0, 1, 1, 0, '', 'i am satisfied from there services'),
(9, 7, 1, 0, 1, 1, NULL, '', NULL),
(10, 8, 0, 0, 0, 1, NULL, 'need mediation and conselling', ''),
(11, 9, 0, 1, 1, 0, NULL, 'need investigation ', NULL),
(12, 23, 0, 0, 0, 0, NULL, 'need immediate investigation', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `referral_history`
--

CREATE TABLE `referral_history` (
  `id` int(11) NOT NULL,
  `complain_no` varchar(50) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `action_taken` text DEFAULT NULL,
  `referred_to` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` enum('admin','frontdesk','police','medical','prosecutor','mediation') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'awase', 'frontdesk@vawc.pk', '12345', 'frontdesk', '2025-10-24 09:41:04'),
(2, 'Police Officer', 'police@vawc.pk', '12345', 'police', '2025-10-24 09:41:04'),
(3, 'Medical Officer', 'medical@vawc.pk', '123med', 'medical', '2025-10-24 09:41:04'),
(4, 'it_admin', 'admin1@vawc.pk', '786saad', 'admin', '2025-11-20 13:58:43'),
(5, 'Ali', 'prosecutor@vawc.pk', '786ali', 'prosecutor', '2025-11-20 14:11:59'),
(6, 'noor', 'mediation@vawc.pk', 'noor123', 'mediation', '2025-11-20 14:13:42'),
(7, 'muzamil', 'frontdesk2@vawc.pk', '$2y$10$WYU9pUDR3cRiXVQpj3qybuYNkM6/rWP12uYDHKXNhlfedpSYd/fSO', 'frontdesk', '2026-02-14 21:16:39');

-- --------------------------------------------------------

--
-- Table structure for table `victim`
--

CREATE TABLE `victim` (
  `id` int(11) NOT NULL,
  `complain_no` int(11) DEFAULT NULL,
  `victim_name` varchar(100) DEFAULT NULL,
  `victim_age` int(11) DEFAULT NULL,
  `victim_cnic` varchar(20) DEFAULT NULL,
  `victim_contact` varchar(20) DEFAULT NULL,
  `victim_address` varchar(255) DEFAULT NULL,
  `victim_relation` varchar(100) DEFAULT NULL,
  `family_caste` varchar(100) DEFAULT NULL,
  `marital_status` varchar(50) DEFAULT NULL,
  `husband_name` varchar(100) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `material_provided` varchar(10) DEFAULT NULL,
  `source_of_income` varchar(20) DEFAULT NULL,
  `pregnant` varchar(10) DEFAULT NULL,
  `life_threat` varchar(10) DEFAULT NULL,
  `victim_signature` varchar(100) DEFAULT NULL,
  `thumb_impression` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victim`
--

INSERT INTO `victim` (`id`, `complain_no`, `victim_name`, `victim_age`, `victim_cnic`, `victim_contact`, `victim_address`, `victim_relation`, `family_caste`, `marital_status`, `husband_name`, `phone_no`, `qualification`, `material_provided`, `source_of_income`, `pregnant`, `life_threat`, `victim_signature`, `thumb_impression`) VALUES
(3, 1, 'abera', 23, '32102', '0333456789', 'block 15', 'no relation', 'ghouri', 'unmarried', 'unmarried', 'blank', 'intermediate', 'yes', 'dependent', 'no', 'yes', NULL, NULL),
(4, 2, 'nayab', 20, '32102', '0333456789', 'block x', 'no relation', 'buzdar', 'married', 'raees', '90059486', 'graduate', 'no', 'dependent', 'Yes', 'no', NULL, NULL),
(5, 3, 'yasmeen', 28, '32102', '6889898', 'block y', 'sister', 'kasrani', 'married', 'ghazi', '03333564578', 'matric', 'No', 'Dependent', 'No', 'No', '', ''),
(6, 4, 'hani khan', 18, '32102', '6889898', 'block g', 'nothing', 'kasrani', 'married', 'majid', '03333564578', 'matric', 'Yes', 'Dependent', 'No', 'Yes', '', ''),
(7, 5, 'munnaza', 30, '32102', '6889898', 'block n', 'nothing', 'ghori', 'married', 'nawaz', '03333564578', 'master', 'No', 'Independent', 'Yes', 'Yes', '', ''),
(8, 6, 'fouzia khan', 23, '32102', '03336754321', 'block 48', 'cousin', 'baloch', 'unmarried', 'unmarried', '........', 'graduate', 'Yes', 'Independent', 'No', 'No', '', ''),
(9, 7, 'ayesha khan', 28, '32102', '6889898', 'block n dera ghazi khan', 'wife', 'baloch', 'married', 'imran khan', '90059486', 'matric', 'yes', 'dependent', 'no', 'yes', 'ayesha', 'right thumb'),
(10, 8, 'shumaila nisar', 30, '32102', '0367656323', 'basti ahamdani', 'wife', 'nisar', 'married', 'ali nisar', '0321896432', 'matric', 'No', 'Dependent', 'Yes', 'Yes', '', ''),
(11, 9, 'fouzia', 23, '32102', '0367656323', 'samina', 'nothing', 'nisar', 'unmarried', 'unmarried', '0321896432', 'matric', 'No', 'Dependent', 'no', 'Yes', '', ''),
(12, 10, 'shumaila nisar', 30, '32102', '0367656323', 'basti ahamdani', 'wife', 'nisar', 'married', 'ali nisar', '0321896432', 'matric', 'No', 'Dependent', 'Yes', 'Yes', '', ''),
(13, 11, 'sania riaz', 19, '32102', '0367656323', 'ghazi chowk', 'neighbor', 'riaz', 'unmarried', '', '', 'intermediate', 'Yes', 'Dependent', 'no', 'no', '', ''),
(14, 12, 'rabia faroq', 32, '32102', '0333456789', 'block h', 'husband', 'farooq', 'married', 'tariq mehmood', '90059486', 'middle', 'Yes', 'Dependent', 'Yes', 'Yes', '', ''),
(15, 13, 'zainab javed', 29, '32102', ' 0336889898', 'railway line', 'husband', 'ghori', 'married', 'arsalan javed', '03190059486', 'BA', 'no', 'Dependent', 'no', 'no', '', ''),
(16, 14, 'laiba shahid', 29, '32102', ' 0336889321', 'pull dat', 'stranger', 'arain', 'unmarried', '', '', 'intermediate', 'no', 'independent', 'no', 'Yes', '', ''),
(17, 15, 'saira munir', 25, '32102', '0333411789', 'block z', 'husband', 'baloch', 'married', 'munir ahmad', '0321896432', 'matric', 'Yes', 'Dependent', 'no', 'Yes', '', ''),
(25, 23, 'nargis', 26, '32102', '033367543689', 'block n', 'stranger', 'kasrani', 'unmarried', '', '', 'graduate', 'Yes', 'Dependent', 'No', 'No', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accused`
--
ALTER TABLE `accused`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complain_no` (`complain_no`);

--
-- Indexes for table `brought_by`
--
ALTER TABLE `brought_by`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complain_no` (`complain_no`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`complain_no`);

--
-- Indexes for table `referral`
--
ALTER TABLE `referral`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complain_no` (`complain_no`);

--
-- Indexes for table `referral_history`
--
ALTER TABLE `referral_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `victim`
--
ALTER TABLE `victim`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complain_no` (`complain_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accused`
--
ALTER TABLE `accused`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `brought_by`
--
ALTER TABLE `brought_by`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `complain_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `referral`
--
ALTER TABLE `referral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `referral_history`
--
ALTER TABLE `referral_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `victim`
--
ALTER TABLE `victim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accused`
--
ALTER TABLE `accused`
  ADD CONSTRAINT `accused_ibfk_1` FOREIGN KEY (`complain_no`) REFERENCES `complaint` (`complain_no`) ON DELETE CASCADE;

--
-- Constraints for table `brought_by`
--
ALTER TABLE `brought_by`
  ADD CONSTRAINT `brought_by_ibfk_1` FOREIGN KEY (`complain_no`) REFERENCES `complaint` (`complain_no`) ON DELETE CASCADE;

--
-- Constraints for table `referral`
--
ALTER TABLE `referral`
  ADD CONSTRAINT `referral_ibfk_1` FOREIGN KEY (`complain_no`) REFERENCES `complaint` (`complain_no`) ON DELETE CASCADE;

--
-- Constraints for table `victim`
--
ALTER TABLE `victim`
  ADD CONSTRAINT `victim_ibfk_1` FOREIGN KEY (`complain_no`) REFERENCES `complaint` (`complain_no`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
