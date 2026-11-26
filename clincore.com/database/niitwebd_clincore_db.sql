-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 12:11 PM
-- Server version: 11.4.12-MariaDB-cll-lve
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `niitwebd_clincore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assign_doctor_tab`
--

CREATE TABLE `assign_doctor_tab` (
  `sn` int(11) NOT NULL,
  `patient_id` varchar(255) NOT NULL,
  `doctor_id` varchar(255) NOT NULL,
  `diagnosis_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_appointment_tab`
--

CREATE TABLE `booking_appointment_tab` (
  `sn` int(11) NOT NULL,
  `booking_id` varchar(100) NOT NULL,
  `patient_id` varchar(255) NOT NULL,
  `diagnosis_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department_tab`
--

CREATE TABLE `department_tab` (
  `sn` int(11) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `describtion` varchar(255) NOT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `status_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_tab`
--

INSERT INTO `department_tab` (`sn`, `department_id`, `department_name`, `describtion`, `picture`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'DEPARTMENT20260923025713', 'General Medicine', 'Healthcare Services', NULL, 'Active', '2026-09-23 05:57:13', '2026-09-23 12:57:13'),
(2, 'DEPARTMENT20260923025853', 'Cardiology', 'Specializes in the diagnosis and treatment of heart-related conditions', NULL, 'Active', '2026-09-23 05:58:53', '2026-09-23 12:58:53'),
(3, 'DEPARTMENT20260923030014', 'Pediatrics', 'Dedicated to the health and well-being of children', NULL, 'Active', '2026-09-23 06:00:14', '2026-09-23 13:00:14'),
(4, 'DEPARTMENT20260923030206', 'Dermatology', 'Focuses on the treatment of skin conditions', NULL, 'Active', '2026-09-23 06:02:06', '2026-09-23 13:02:06'),
(5, 'DEPARTMENT20260924021406', 'Internal Medicine', 'Provides primary care for adults, focusing on the prevention, diagnosis, and', NULL, 'ACTIVE', '2026-09-24 05:14:06', '2026-09-24 12:14:06'),
(6, 'DEPARTMENT20260924021504', 'Orthopedics', 'Specializes in the treatment of musculoskeletal system disorders,', NULL, 'ACTIVE', '2026-09-24 05:15:04', '2026-09-24 12:15:04'),
(7, 'DEPARTMENT20260924021608', 'Neurology', 'Deals with disorders of the nervous system, offering expert care for conditions affectin', NULL, 'ACTIVE', '2026-09-24 05:16:08', '2026-09-24 12:16:08'),
(8, 'DEPARTMENT20260924021723', 'Oncology', 'Focuses on the diagnosis and treatment of cancer, providing comprehensive cancer', NULL, 'ACTIVE', '2026-09-24 05:17:23', '2026-09-24 12:17:23'),
(9, 'DEPARTMENT20260924022026', 'Obstetrics and Gynecology', 'Provides care for women health, including pregnancy, childbirth, and reproductive', NULL, 'ACTIVE', '2026-09-24 05:20:26', '2026-09-24 12:20:26'),
(10, 'DEPARTMENT20261111041231', 'sultan', 'oke', 'Array', 'A', '2026-11-11 16:12:31', '2026-11-11 14:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis_tab`
--

CREATE TABLE `diagnosis_tab` (
  `sn` int(11) NOT NULL,
  `diagnosis_id` varchar(255) NOT NULL,
  `diagnosis_name` varchar(255) NOT NULL,
  `status_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnosis_tab`
--

INSERT INTO `diagnosis_tab` (`sn`, `diagnosis_id`, `diagnosis_name`, `status_id`, `created_at`, `updated_at`) VALUES
(2, 'DIAGNOSIS20261111050215', 'malaria', 'A', '2026-11-11 17:02:15', '2026-11-11 15:02:15');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_tab`
--

CREATE TABLE `doctor_tab` (
  `sn` int(11) NOT NULL,
  `doctor_id` varchar(100) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `specialist_id` varchar(255) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `status_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_tab`
--

INSERT INTO `doctor_tab` (`sn`, `doctor_id`, `doctor_name`, `email_address`, `password`, `phone`, `specialist_id`, `department_id`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'DOCTOR20260928041143', 'Dr. Olivia Martinez', 'olivia@gmail.com', '47bc17dc1a2f164967f55325d866c75c', '090222222223', 'Heart Specialist', 'DEPARTMENT20260923025853', 'A', '2026-09-28 07:11:43', '2026-09-28 14:11:43'),
(6, 'DOCTOR20261026114900', 'adamu', 'adamu@gmail.com', NULL, '1234567890', 'heart specialist', 'DEPARTMENT202609', 'A', '2026-10-26 23:49:00', '2026-10-26 21:49:00'),
(7, 'DOCTOR20261027020015', 'Sultoon Abdulraheem', 'sultoonabdulraheem168@gmail.com', NULL, '1234567890', 'heart specialist', 'DEPARTMENT202609', 'A', '2026-10-27 02:00:15', '2026-10-27 00:00:15'),
(8, 'DOCTOR20261029035441', 'Sultoon Abdulraheem', 'sultoonabddulraheem168@gmail.com', NULL, '1234567890', 'heart specialist', 'DEPARTMENT202609', 'A', '2026-10-29 15:54:41', '2026-10-29 13:54:41'),
(9, 'DOCTOR20261105032423', 'Dr. Sula Akande', 'sula@gmail.com', NULL, '07079018360', 'Heart Specialist', 'DEPARTMENT202609', 'A', '2026-11-05 15:24:23', '2026-11-05 13:24:23');

-- --------------------------------------------------------

--
-- Table structure for table `patient_tab`
--

CREATE TABLE `patient_tab` (
  `sn` int(11) NOT NULL,
  `patient_id` varchar(100) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `home_address` varchar(255) NOT NULL,
  `treatment` varchar(255) NOT NULL,
  `password_otp` varchar(255) DEFAULT NULL,
  `doctor_id` varchar(255) NOT NULL,
  `room_id` varchar(255) NOT NULL,
  `status_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_tab`
--

INSERT INTO `patient_tab` (`sn`, `patient_id`, `patient_name`, `email_address`, `password`, `phone`, `home_address`, `treatment`, `password_otp`, `doctor_id`, `room_id`, `status_id`, `created_at`, `updated_at`) VALUES
(5, 'PATIENT20261111025331', 'Eleanor Fitz', '1433@gmail.com', NULL, '07079018360', 'Obada', 'Cardiology Consult', NULL, 'DOCTOR20261026114900', 'ROOM20260928034918', 'A', '2026-11-11 14:53:31', '2026-11-11 12:53:31'),
(6, 'PATIENT20261111031607', 'Caren G. Simpson', '445rdaa@gmail.com', NULL, '07079018360', 'building 10 providence event center', 'Routine Check-Up', NULL, 'DOCTOR20261027020015', 'ROOM20260924023153', 'A', '2026-11-11 15:16:07', '2026-11-11 13:16:07'),
(7, 'PATIENT20261118034733', 'whahab muiz', 'sultoonabdulraheem1@gmail.com', NULL, '07079018360', 'Obada', 'Cardiology Consult', NULL, 'DOCTOR20261105032423', 'ROOM20260928034717', 'A', '2026-11-18 15:47:33', '2026-11-18 13:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `role_tab`
--

CREATE TABLE `role_tab` (
  `sn` int(11) NOT NULL,
  `role_id` varchar(100) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_tab`
--

INSERT INTO `role_tab` (`sn`, `role_id`, `role_name`, `created_at`, `updated_at`) VALUES
(1, '1', 'Doctor', '2026-09-24 05:52:04', '2026-09-24 12:52:04'),
(2, '2', 'Nurse', '2026-09-24 05:52:04', '2026-09-24 12:52:04'),
(3, '3', 'Cleaner', '2026-09-24 05:52:04', '2026-09-24 12:52:04'),
(4, '4', 'Security', '2026-09-24 05:52:04', '2026-09-24 12:52:04');

-- --------------------------------------------------------

--
-- Table structure for table `room_tab`
--

CREATE TABLE `room_tab` (
  `sn` int(11) NOT NULL,
  `room_id` varchar(100) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `capacity` varchar(255) DEFAULT NULL,
  `status_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_tab`
--

INSERT INTO `room_tab` (`sn`, `room_id`, `room_name`, `capacity`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'ROOM20260924023153', 'Block A', '15', 'ACTIVE', '2026-09-24 05:31:53', '2026-09-24 12:31:53'),
(2, 'ROOM20260924023312', 'Block B', '20', 'ACTIVE', '2026-09-24 05:33:12', '2026-09-24 12:33:12'),
(3, 'ROOM20260924023524', 'Block C', '30', 'ACTIVE', '2026-09-24 05:35:24', '2026-09-24 12:35:24'),
(4, 'ROOM20260924023624', 'Block D', '50', 'ACTIVE', '2026-09-24 05:36:24', '2026-09-24 12:36:24'),
(5, 'ROOM20260928034717', 'Block E', '80', 'ACTIVE', '2026-09-28 06:47:17', '2026-09-28 13:47:17'),
(6, 'ROOM20260928034918', 'Block F', '80', 'A', '2026-09-28 06:49:18', '2026-09-28 13:49:18'),
(7, 'ROOM20261105034213', '101', '4', 'a', '2026-11-05 15:42:13', '2026-11-05 13:42:13'),
(8, 'ROOM20261108122457', 'Cardiology ICU Room 1 (RM-102)', '6', 'A', '2026-11-08 00:24:57', '2026-11-07 22:24:57');

-- --------------------------------------------------------

--
-- Table structure for table `specialist_tab`
--

CREATE TABLE `specialist_tab` (
  `sn` int(11) NOT NULL,
  `specialist_id` varchar(100) NOT NULL,
  `specialist_name` varchar(255) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specialist_tab`
--

INSERT INTO `specialist_tab` (`sn`, `specialist_id`, `specialist_name`, `department_id`, `created_at`, `updated_at`) VALUES
(1, 'SPECIALIST20261111044407', 'agba kunle', 'DEPARTMENT20261111041231', '2026-11-11 16:44:07', '2026-11-11 14:44:07'),
(2, 'SPECIALIST20261111044459', 'agba kunle', 'DEPARTMENT20261111041231', '2026-11-11 16:44:59', '2026-11-11 14:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `staff_tab`
--

CREATE TABLE `staff_tab` (
  `sn` int(11) NOT NULL,
  `staff_id` varchar(100) NOT NULL,
  `staff_name` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `status_id` varchar(255) NOT NULL,
  `role_id` varchar(255) NOT NULL,
  `reset_otp` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_tab`
--

INSERT INTO `staff_tab` (`sn`, `staff_id`, `staff_name`, `email_address`, `password`, `phone`, `status_id`, `role_id`, `reset_otp`, `created_at`, `updated_at`) VALUES
(1, 'STAFF20261008042812', 'Akinpelu Akinjide', 'akinpeluakinjide74@gmail.com', '25d55ad283aa400af464c76d713c07ad', '08144901780', 'A', '4', 0, '2026-10-08 07:28:12', '2026-10-14 13:07:37'),
(4, 'STAFF20261026043138', 'Sultan', 'sultan@gmail.com', '9996535e07258a7bbfd8b132435c5962', '09130235181', 'A', '2', 0, '2026-10-26 16:31:38', '2026-11-18 13:56:41'),
(5, 'STAFF20261029125602', 'bola', 'bola@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '1234567890', 'A', '2', 0, '2026-10-29 00:56:02', '2026-10-28 22:56:02'),
(6, 'STAFF20261029034912', 'bola', 'bola1@gmail.co', '81dc9bdb52d04dc20036dbd8313ed055', '1234567890', 'I', '2', 0, '2026-10-29 15:49:12', '2026-10-29 13:49:12');

-- --------------------------------------------------------

--
-- Table structure for table `status_tab`
--

CREATE TABLE `status_tab` (
  `sn` int(11) NOT NULL,
  `status_id` varchar(100) NOT NULL,
  `status_name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status_tab`
--

INSERT INTO `status_tab` (`sn`, `status_id`, `status_name`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Active', '2026-09-21 06:23:33', '2026-09-21 13:23:33'),
(2, 'I', 'Inactive', '2026-09-21 06:23:33', '2026-09-21 13:23:33'),
(3, 'AV', 'Available', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(4, 'UNA', 'Unavailable', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(5, 'OCC', 'Occupied', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(6, 'PEN', 'Pending', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(7, 'CON', 'Confirmed', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(8, 'CAN', 'Cancelled', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(9, 'RES', 'Reschedule', '2026-11-05 16:42:08', '2026-11-05 14:42:08'),
(10, 'PA', 'Paid', '2026-11-05 16:42:08', '2026-11-05 14:42:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assign_doctor_tab`
--
ALTER TABLE `assign_doctor_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `booking_appointment_tab`
--
ALTER TABLE `booking_appointment_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `department_tab`
--
ALTER TABLE `department_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `diagnosis_tab`
--
ALTER TABLE `diagnosis_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `doctor_tab`
--
ALTER TABLE `doctor_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `patient_tab`
--
ALTER TABLE `patient_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `role_tab`
--
ALTER TABLE `role_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `room_tab`
--
ALTER TABLE `room_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `specialist_tab`
--
ALTER TABLE `specialist_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `staff_tab`
--
ALTER TABLE `staff_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `status_tab`
--
ALTER TABLE `status_tab`
  ADD PRIMARY KEY (`sn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assign_doctor_tab`
--
ALTER TABLE `assign_doctor_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_appointment_tab`
--
ALTER TABLE `booking_appointment_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department_tab`
--
ALTER TABLE `department_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `diagnosis_tab`
--
ALTER TABLE `diagnosis_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctor_tab`
--
ALTER TABLE `doctor_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `patient_tab`
--
ALTER TABLE `patient_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `role_tab`
--
ALTER TABLE `role_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `room_tab`
--
ALTER TABLE `room_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `specialist_tab`
--
ALTER TABLE `specialist_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `staff_tab`
--
ALTER TABLE `staff_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `status_tab`
--
ALTER TABLE `status_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
