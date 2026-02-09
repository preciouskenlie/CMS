-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2026 at 03:11 PM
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
-- Database: `db_clinicmanagementsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appointments`
--

CREATE TABLE `tbl_appointments` (
  `appt_id` int(11) NOT NULL,
  `appt_user_id` int(11) NOT NULL,
  `appt_name` varchar(255) NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` time DEFAULT NULL,
  `appt_reason` text NOT NULL,
  `appt_remarks` text DEFAULT NULL,
  `appt_status` enum('pending','approved','rejected','recorded') DEFAULT 'pending',
  `appt_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_appointments`
--

INSERT INTO `tbl_appointments` (`appt_id`, `appt_user_id`, `appt_name`, `appt_date`, `appt_time`, `appt_reason`, `appt_remarks`, `appt_status`, `appt_created_at`) VALUES
(10, 1, 'Dental', '2026-01-29', '14:33:00', 'idk', 'idk', 'rejected', '2026-01-27 22:35:45'),
(11, 4, 'Dental Checkup', '2026-01-30', '08:40:00', 'toothace', 'See you!', 'recorded', '2026-01-30 07:41:03'),
(12, 4, 'Lagnat', '2026-01-30', '15:44:00', 'init', 'see u', 'recorded', '2026-01-30 07:44:18'),
(13, 4, 'Dental Checkup', '2026-02-02', '10:27:00', 'bulok', 'see u', 'recorded', '2026-02-01 14:27:22'),
(14, 1, 'sasas', '2026-02-09', '10:00:00', 'sasasa', 'see u', 'approved', '2026-02-08 07:53:42');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicalrecords`
--

CREATE TABLE `tbl_medicalrecords` (
  `medRec_id` int(11) NOT NULL,
  `medRec_appt_id` int(11) NOT NULL,
  `medRec_student_id` varchar(100) NOT NULL,
  `medRec_diagnosis` text NOT NULL,
  `medRec_treatment` text NOT NULL,
  `medRec_notes` text DEFAULT NULL,
  `medRec_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_medicalrecords`
--

INSERT INTO `tbl_medicalrecords` (`medRec_id`, `medRec_appt_id`, `medRec_student_id`, `medRec_diagnosis`, `medRec_treatment`, `medRec_notes`, `medRec_created_at`) VALUES
(8, 11, '2024-1030795', 'bulok na ngipin', 'close up', 'be careful', '2026-01-30 07:43:15'),
(9, 12, '2024-1030795', 'tutubong ngpin', 'pahinga', 'goodluck', '2026-01-30 07:44:56'),
(10, 13, '2024-1030795', 'Good', 'Close up', 'see u again', '2026-02-01 14:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notifications`
--

CREATE TABLE `tbl_notifications` (
  `notif_id` int(11) NOT NULL,
  `notif_user_id` int(11) NOT NULL,
  `notif_message` text NOT NULL,
  `notif_status` enum('unread','read') DEFAULT 'unread',
  `notif_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_notifications`
--

INSERT INTO `tbl_notifications` (`notif_id`, `notif_user_id`, `notif_message`, `notif_status`, `notif_created_at`) VALUES
(9, 1, 'Your appointment for \'Dental\' has been REJECTED.', 'read', '2026-01-27 22:36:54'),
(10, 4, 'Your appointment for \'Dental Checkup\' has been APPROVED.', 'read', '2026-01-30 07:41:26'),
(11, 4, 'A clinical record has been added for your visit (bulok na ngipin).', 'read', '2026-01-30 07:43:15'),
(12, 4, 'Your appointment for \'Lagnat\' has been APPROVED.', 'read', '2026-01-30 07:44:44'),
(13, 4, 'A clinical record has been added for your visit (tutubong ngpin).', 'read', '2026-01-30 07:44:56'),
(14, 4, 'Your appointment for \'Dental Checkup\' has been APPROVED.', 'read', '2026-02-01 14:29:09'),
(15, 4, 'A clinical record has been added for your visit (Good).', 'read', '2026-02-01 14:29:23'),
(16, 1, 'Your appointment for \'sasas\' has been APPROVED.', 'unread', '2026-02-08 07:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `user_student_id` varchar(20) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_fname` varchar(50) NOT NULL,
  `user_mname` varchar(50) DEFAULT NULL,
  `user_lname` varchar(50) NOT NULL,
  `user_role` enum('admin','student') DEFAULT 'student',
  `user_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `birthday` date DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default_avatar.png',
  `role` varchar(50) DEFAULT 'student',
  `is_first_login` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `user_student_id`, `user_password`, `user_fname`, `user_mname`, `user_lname`, `user_role`, `user_created_at`, `birthday`, `course`, `profile_pic`, `role`, `is_first_login`) VALUES
(1, '2024-1039272', '$2y$10$pfrMoygroHlxMeiFZcx5R.TeK050W9Sk1q/Pm3Xx.xNts4mS/SpnO', 'Ivan', 'Chua', 'Ordillano', 'student', '2026-01-27 06:41:30', '2006-09-22', 'BS Information Technology', 'default_avatar.png', 'student', 0),
(3, 'admin', '$2y$10$8u.3.J.yG6sYhE.UeG3Y.O7O.L8L8L8L8L8L8L8L8L8L8L8L8L8L8', 'System', 'Clinic', 'Admin', 'admin', '2026-01-27 06:59:15', NULL, NULL, 'default_avatar.png', 'student', 0),
(4, '2024-1030795', '$2y$10$Da/aY.xGiMnWy5OYHqP7m.dl3ieP23oHlrEfENWum1fqHvq0u6gIO', 'Precious Kenlie', 'Onod', 'Munoz', 'student', '2026-01-30 07:34:40', '2005-08-21', 'BSIT', 'user_4_1769956055.jpg', 'student', 0),
(5, '2024-123456', '$2y$10$T/viT5SnyU5yTeW3ZP97ce/.w3iU0Z8WUbq.b9tVpLHVzZgJbPjPS', 'LETICIA', 'FERNANDEZ', 'PO', 'student', '2026-02-01 14:29:52', NULL, NULL, 'default_avatar.png', 'student', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_appointments`
--
ALTER TABLE `tbl_appointments`
  ADD PRIMARY KEY (`appt_id`),
  ADD KEY `appt_user_id` (`appt_user_id`);

--
-- Indexes for table `tbl_medicalrecords`
--
ALTER TABLE `tbl_medicalrecords`
  ADD PRIMARY KEY (`medRec_id`);

--
-- Indexes for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  ADD PRIMARY KEY (`notif_id`),
  ADD KEY `notif_user_id` (`notif_user_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_student_id` (`user_student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_appointments`
--
ALTER TABLE `tbl_appointments`
  MODIFY `appt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_medicalrecords`
--
ALTER TABLE `tbl_medicalrecords`
  MODIFY `medRec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_appointments`
--
ALTER TABLE `tbl_appointments`
  ADD CONSTRAINT `tbl_appointments_ibfk_1` FOREIGN KEY (`appt_user_id`) REFERENCES `tbl_users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  ADD CONSTRAINT `tbl_notifications_ibfk_1` FOREIGN KEY (`notif_user_id`) REFERENCES `tbl_users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
