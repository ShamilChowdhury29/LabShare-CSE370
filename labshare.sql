-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 06:26 PM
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
-- Database: `labshare`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `quantity` int(11) NOT NULL,
  `purpose` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `decision_date` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL
) ;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `equipment_id`, `booking_date`, `start_time`, `end_time`, `quantity`, `purpose`, `status`, `approved_by`, `decision_date`, `rejection_reason`) VALUES
(1, 3, 1, '2026-12-11', '09:00:00', '11:00:00', 2, 'Programming laboratory practice', 'approved', 1, '2026-12-10 10:00:00', NULL),
(2, 4, 2, '2026-12-12', '10:00:00', '12:00:00', 1, 'Microbiology research', 'pending', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `equipment_id` int(11) NOT NULL,
  `equipment_name` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `lab_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `total_quantity` int(11) NOT NULL DEFAULT 0,
  `available_quantity` int(11) NOT NULL DEFAULT 0,
  `equipment_status` varchar(30) NOT NULL DEFAULT 'available'
) ;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`equipment_id`, `equipment_name`, `category_id`, `lab_id`, `description`, `total_quantity`, `available_quantity`, `equipment_status`) VALUES
(1, 'Desktop Computer', 1, 1, 'Dell desktop computer', 20, 20, 'available'),
(2, 'Microscope', 2, 2, 'Digital laboratory microscope', 10, 10, 'available'),
(3, 'Digital Multimeter', 3, 2, 'Digital measuring instrument', 15, 15, 'available'),
(4, 'Wireless Keyboard', 3, 1, 'Wireless keyboard for laboratory computers', 6, 6, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `equipment_category`
--

CREATE TABLE `equipment_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment_category`
--

INSERT INTO `equipment_category` (`category_id`, `category_name`, `description`) VALUES
(1, 'Computer Equipment', 'Computers and related devices'),
(2, 'Laboratory Instruments', 'Scientific laboratory instruments'),
(3, 'Electronics', 'Electronic devices and components');

-- --------------------------------------------------------

--
-- Table structure for table `issue_return`
--

CREATE TABLE `issue_return` (
  `issue_return_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `issued_by` int(11) NOT NULL,
  `collection_time` datetime DEFAULT NULL,
  `expected_return_time` datetime DEFAULT NULL,
  `actual_return_time` datetime DEFAULT NULL,
  `return_condition` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issue_return`
--

INSERT INTO `issue_return` (`issue_return_id`, `booking_id`, `issued_by`, `collection_time`, `expected_return_time`, `actual_return_time`, `return_condition`, `remarks`) VALUES
(1, 1, 2, '2026-12-11 09:00:00', '2026-12-11 11:00:00', '2026-12-11 10:50:00', 'Good', 'Equipment returned in good condition');

-- --------------------------------------------------------

--
-- Table structure for table `laboratory`
--

CREATE TABLE `laboratory` (
  `lab_id` int(11) NOT NULL,
  `lab_name` varchar(100) NOT NULL,
  `building` varchar(100) DEFAULT NULL,
  `room_number` varchar(30) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laboratory`
--

INSERT INTO `laboratory` (`lab_id`, `lab_name`, `building`, `room_number`, `description`) VALUES
(1, 'Computer Lab', 'Academic Building', '301', 'Computer and programming laboratory'),
(2, 'Microbiology Lab', 'Science Building', '205', 'Microbiology research laboratory');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_record`
--

CREATE TABLE `maintenance_record` (
  `maintenance_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `reported_by` int(11) NOT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `problem_description` text NOT NULL,
  `report_date` date NOT NULL,
  `maintenance_start_date` date DEFAULT NULL,
  `maintenance_end_date` date DEFAULT NULL,
  `maintenance_status` varchar(30) NOT NULL DEFAULT 'reported'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_record`
--

INSERT INTO `maintenance_record` (`maintenance_id`, `equipment_id`, `reported_by`, `assigned_to`, `problem_description`, `report_date`, `maintenance_start_date`, `maintenance_end_date`, `maintenance_status`) VALUES
(1, 3, 3, 2, 'Digital multimeter is not working properly', '2026-12-10', '2026-12-10', NULL, 'in_progress'),
(2, 4, 1, 2, 'Keyboard keys are not working properly. This is a test damage report.', '2026-12-24', '2026-12-24', '2026-12-24', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `role` varchar(30) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `account_status` varchar(20) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `full_name`, `email`, `password`, `department`, `role`, `phone`, `account_status`) VALUES
(1, 'Admin User', 'admin@labshare.com', '$2y$10$CQ/KAVbrBNkzJa1UzmKv2.n76hQO4eNkpP6ddoN1oNR9KgpOi6eHu', 'CSE', 'administrator', '01710000001', 'active'),
(2, 'Lab Staff', 'staff@labshare.com', '$2y$10$CQ/KAVbrBNkzJa1UzmKv2.n76hQO4eNkpP6ddoN1oNR9KgpOi6eHu', 'CSE', 'lab_staff', '01710000002', 'active'),
(3, 'Student User', 'student@labshare.com', '$2y$10$CQ/KAVbrBNkzJa1UzmKv2.n76hQO4eNkpP6ddoN1oNR9KgpOi6eHu', 'CSE', 'student', '01710000003', 'active'),
(4, 'Faculty User', 'faculty@labshare.com', '$2y$10$CQ/KAVbrBNkzJa1UzmKv2.n76hQO4eNkpP6ddoN1oNR9KgpOi6eHu', 'CSE', 'faculty', '01710000004', 'active'),
(5, 'Demo Student', 'demo.student@gmail.com', '$2y$10$MxI0P2Khc2fhVWV.WRhfeuYd3VukLzPaD34FpLBze6A/KHSTjNPB6', 'Computer Science', 'student', '01700000000', 'active');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_active_maintenance`
-- (See below for the actual view)
--
CREATE TABLE `v_active_maintenance` (
`maintenance_id` int(11)
,`equipment_name` varchar(150)
,`problem_description` text
,`maintenance_start_date` date
,`maintenance_end_date` date
,`maintenance_status` varchar(30)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_booking_details`
-- (See below for the actual view)
--
CREATE TABLE `v_booking_details` (
`booking_id` int(11)
,`requester_name` varchar(100)
,`equipment_name` varchar(150)
,`booking_date` date
,`start_time` time
,`end_time` time
,`quantity` int(11)
,`purpose` text
,`status` varchar(30)
,`approver_name` varchar(100)
,`decision_date` datetime
,`rejection_reason` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_equipment_inventory`
-- (See below for the actual view)
--
CREATE TABLE `v_equipment_inventory` (
`equipment_id` int(11)
,`equipment_name` varchar(150)
,`category_name` varchar(100)
,`lab_name` varchar(100)
,`building` varchar(100)
,`room_number` varchar(30)
,`description` text
,`total_quantity` int(11)
,`available_quantity` int(11)
,`equipment_status` varchar(30)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_equipment_usage`
-- (See below for the actual view)
--
CREATE TABLE `v_equipment_usage` (
`equipment_id` int(11)
,`equipment_name` varchar(150)
,`total_bookings` bigint(21)
,`total_quantity_requested` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_issue_return_details`
-- (See below for the actual view)
--
CREATE TABLE `v_issue_return_details` (
`issue_return_id` int(11)
,`booking_id` int(11)
,`requester_name` varchar(100)
,`equipment_name` varchar(150)
,`collection_time` datetime
,`expected_return_time` datetime
,`actual_return_time` datetime
,`return_condition` varchar(50)
,`remarks` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_maintenance_details`
-- (See below for the actual view)
--
CREATE TABLE `v_maintenance_details` (
`maintenance_id` int(11)
,`equipment_name` varchar(150)
,`reported_by_name` varchar(100)
,`assigned_to_name` varchar(100)
,`problem_description` text
,`report_date` date
,`maintenance_start_date` date
,`maintenance_end_date` date
,`maintenance_status` varchar(30)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_overdue_returns`
-- (See below for the actual view)
--
CREATE TABLE `v_overdue_returns` (
`issue_return_id` int(11)
,`booking_id` int(11)
,`requester_name` varchar(100)
,`equipment_name` varchar(150)
,`expected_return_time` datetime
,`collection_time` datetime
);

-- --------------------------------------------------------

--
-- Structure for view `v_active_maintenance`
--
DROP TABLE IF EXISTS `v_active_maintenance`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_active_maintenance`  AS SELECT `m`.`maintenance_id` AS `maintenance_id`, `e`.`equipment_name` AS `equipment_name`, `m`.`problem_description` AS `problem_description`, `m`.`maintenance_start_date` AS `maintenance_start_date`, `m`.`maintenance_end_date` AS `maintenance_end_date`, `m`.`maintenance_status` AS `maintenance_status` FROM (`maintenance_record` `m` join `equipment` `e` on(`m`.`equipment_id` = `e`.`equipment_id`)) WHERE lcase(`m`.`maintenance_status`) not in ('completed','cancelled') ;

-- --------------------------------------------------------

--
-- Structure for view `v_booking_details`
--
DROP TABLE IF EXISTS `v_booking_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_booking_details`  AS SELECT `b`.`booking_id` AS `booking_id`, `u`.`full_name` AS `requester_name`, `e`.`equipment_name` AS `equipment_name`, `b`.`booking_date` AS `booking_date`, `b`.`start_time` AS `start_time`, `b`.`end_time` AS `end_time`, `b`.`quantity` AS `quantity`, `b`.`purpose` AS `purpose`, `b`.`status` AS `status`, `a`.`full_name` AS `approver_name`, `b`.`decision_date` AS `decision_date`, `b`.`rejection_reason` AS `rejection_reason` FROM (((`booking` `b` join `user` `u` on(`b`.`user_id` = `u`.`user_id`)) join `equipment` `e` on(`b`.`equipment_id` = `e`.`equipment_id`)) left join `user` `a` on(`b`.`approved_by` = `a`.`user_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_equipment_inventory`
--
DROP TABLE IF EXISTS `v_equipment_inventory`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_equipment_inventory`  AS SELECT `e`.`equipment_id` AS `equipment_id`, `e`.`equipment_name` AS `equipment_name`, `ec`.`category_name` AS `category_name`, `l`.`lab_name` AS `lab_name`, `l`.`building` AS `building`, `l`.`room_number` AS `room_number`, `e`.`description` AS `description`, `e`.`total_quantity` AS `total_quantity`, `e`.`available_quantity` AS `available_quantity`, `e`.`equipment_status` AS `equipment_status` FROM ((`equipment` `e` join `equipment_category` `ec` on(`e`.`category_id` = `ec`.`category_id`)) join `laboratory` `l` on(`e`.`lab_id` = `l`.`lab_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_equipment_usage`
--
DROP TABLE IF EXISTS `v_equipment_usage`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_equipment_usage`  AS SELECT `e`.`equipment_id` AS `equipment_id`, `e`.`equipment_name` AS `equipment_name`, count(`b`.`booking_id`) AS `total_bookings`, coalesce(sum(`b`.`quantity`),0) AS `total_quantity_requested` FROM (`equipment` `e` left join `booking` `b` on(`e`.`equipment_id` = `b`.`equipment_id`)) GROUP BY `e`.`equipment_id`, `e`.`equipment_name` ;

-- --------------------------------------------------------

--
-- Structure for view `v_issue_return_details`
--
DROP TABLE IF EXISTS `v_issue_return_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_issue_return_details`  AS SELECT `ir`.`issue_return_id` AS `issue_return_id`, `ir`.`booking_id` AS `booking_id`, `u`.`full_name` AS `requester_name`, `e`.`equipment_name` AS `equipment_name`, `ir`.`collection_time` AS `collection_time`, `ir`.`expected_return_time` AS `expected_return_time`, `ir`.`actual_return_time` AS `actual_return_time`, `ir`.`return_condition` AS `return_condition`, `ir`.`remarks` AS `remarks` FROM (((`issue_return` `ir` join `booking` `b` on(`ir`.`booking_id` = `b`.`booking_id`)) join `user` `u` on(`b`.`user_id` = `u`.`user_id`)) join `equipment` `e` on(`b`.`equipment_id` = `e`.`equipment_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_maintenance_details`
--
DROP TABLE IF EXISTS `v_maintenance_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_maintenance_details`  AS SELECT `m`.`maintenance_id` AS `maintenance_id`, `e`.`equipment_name` AS `equipment_name`, `reporter`.`full_name` AS `reported_by_name`, `staff`.`full_name` AS `assigned_to_name`, `m`.`problem_description` AS `problem_description`, `m`.`report_date` AS `report_date`, `m`.`maintenance_start_date` AS `maintenance_start_date`, `m`.`maintenance_end_date` AS `maintenance_end_date`, `m`.`maintenance_status` AS `maintenance_status` FROM (((`maintenance_record` `m` join `equipment` `e` on(`m`.`equipment_id` = `e`.`equipment_id`)) join `user` `reporter` on(`m`.`reported_by` = `reporter`.`user_id`)) left join `user` `staff` on(`m`.`assigned_to` = `staff`.`user_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_overdue_returns`
--
DROP TABLE IF EXISTS `v_overdue_returns`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_overdue_returns`  AS SELECT `ir`.`issue_return_id` AS `issue_return_id`, `b`.`booking_id` AS `booking_id`, `u`.`full_name` AS `requester_name`, `e`.`equipment_name` AS `equipment_name`, `ir`.`expected_return_time` AS `expected_return_time`, `ir`.`collection_time` AS `collection_time` FROM (((`issue_return` `ir` join `booking` `b` on(`ir`.`booking_id` = `b`.`booking_id`)) join `user` `u` on(`b`.`user_id` = `u`.`user_id`)) join `equipment` `e` on(`b`.`equipment_id` = `e`.`equipment_id`)) WHERE `ir`.`actual_return_time` is null AND `ir`.`expected_return_time` < current_timestamp() ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `equipment_id` (`equipment_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`equipment_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `lab_id` (`lab_id`);

--
-- Indexes for table `equipment_category`
--
ALTER TABLE `equipment_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `issue_return`
--
ALTER TABLE `issue_return`
  ADD PRIMARY KEY (`issue_return_id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `issued_by` (`issued_by`);

--
-- Indexes for table `laboratory`
--
ALTER TABLE `laboratory`
  ADD PRIMARY KEY (`lab_id`);

--
-- Indexes for table `maintenance_record`
--
ALTER TABLE `maintenance_record`
  ADD PRIMARY KEY (`maintenance_id`),
  ADD KEY `equipment_id` (`equipment_id`),
  ADD KEY `reported_by` (`reported_by`),
  ADD KEY `assigned_to` (`assigned_to`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `equipment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `equipment_category`
--
ALTER TABLE `equipment_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `issue_return`
--
ALTER TABLE `issue_return`
  MODIFY `issue_return_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `laboratory`
--
ALTER TABLE `laboratory`
  MODIFY `lab_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `maintenance_record`
--
ALTER TABLE `maintenance_record`
  MODIFY `maintenance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`equipment_id`),
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `equipment`
--
ALTER TABLE `equipment`
  ADD CONSTRAINT `equipment_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `equipment_category` (`category_id`),
  ADD CONSTRAINT `equipment_ibfk_2` FOREIGN KEY (`lab_id`) REFERENCES `laboratory` (`lab_id`);

--
-- Constraints for table `issue_return`
--
ALTER TABLE `issue_return`
  ADD CONSTRAINT `issue_return_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`booking_id`),
  ADD CONSTRAINT `issue_return_ibfk_2` FOREIGN KEY (`issued_by`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `maintenance_record`
--
ALTER TABLE `maintenance_record`
  ADD CONSTRAINT `maintenance_record_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`equipment_id`),
  ADD CONSTRAINT `maintenance_record_ibfk_2` FOREIGN KEY (`reported_by`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `maintenance_record_ibfk_3` FOREIGN KEY (`assigned_to`) REFERENCES `user` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
