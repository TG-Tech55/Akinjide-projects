-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2026 at 01:14 PM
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
-- Database: `clincore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `department_tab`
--

CREATE TABLE `department_tab` (
  `sn` int(11) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `describtion` varchar(255) NOT NULL,
  `status_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_tab`
--

INSERT INTO `department_tab` (`sn`, `department_id`, `department_name`, `describtion`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'DEPARTMENT20260923025713', 'General Medicine', 'Healthcare Services', 'Active', '2026-09-23 05:57:13', '2026-09-23 12:57:13'),
(2, 'DEPARTMENT20260923025853', 'Cardiology', 'Specializes in the diagnosis and treatment of heart-related conditions', 'Active', '2026-09-23 05:58:53', '2026-09-23 12:58:53'),
(3, 'DEPARTMENT20260923030014', 'Pediatrics', 'Dedicated to the health and well-being of children', 'Active', '2026-09-23 06:00:14', '2026-09-23 13:00:14'),
(4, 'DEPARTMENT20260923030206', 'Dermatology', 'Focuses on the treatment of skin conditions', 'Active', '2026-09-23 06:02:06', '2026-09-23 13:02:06'),
(5, 'DEPARTMENT20260924021406', 'Internal Medicine', 'Provides primary care for adults, focusing on the prevention, diagnosis, and', 'ACTIVE', '2026-09-24 05:14:06', '2026-09-24 12:14:06'),
(6, 'DEPARTMENT20260924021504', 'Orthopedics', 'Specializes in the treatment of musculoskeletal system disorders,', 'ACTIVE', '2026-09-24 05:15:04', '2026-09-24 12:15:04'),
(7, 'DEPARTMENT20260924021608', 'Neurology', 'Deals with disorders of the nervous system, offering expert care for conditions affectin', 'ACTIVE', '2026-09-24 05:16:08', '2026-09-24 12:16:08'),
(8, 'DEPARTMENT20260924021723', 'Oncology', 'Focuses on the diagnosis and treatment of cancer, providing comprehensive cancer', 'ACTIVE', '2026-09-24 05:17:23', '2026-09-24 12:17:23'),
(9, 'DEPARTMENT20260924022026', 'Obstetrics and Gynecology', 'Provides care for women health, including pregnancy, childbirth, and reproductive', 'ACTIVE', '2026-09-24 05:20:26', '2026-09-24 12:20:26');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_tab`
--

CREATE TABLE `doctor_tab` (
  `sn` int(11) NOT NULL,
  `doctor_id` varchar(100) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `specialist` varchar(255) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `status_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_tab`
--

INSERT INTO `doctor_tab` (`sn`, `doctor_id`, `doctor_name`, `email_address`, `password`, `phone`, `specialist`, `department_id`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'DOCTOR20260928041143', 'Dr. Olivia Martinez', 'olivia@gmail.com', '47bc17dc1a2f164967f55325d866c75c', '090222222223', 'Heart Specialist', 'DEPARTMENT20260923025853', 'A', '2026-09-28 07:11:43', '2026-09-28 14:11:43'),
(2, 'DOCTOR20260928041445', 'Dr. Petra Winsburry', 'petra@gmail.com', '6ad61cf51456e20a2b6d8db294314de8', '07044444444', 'Routine Check-Ups', 'DEPARTMENT20260923025713', 'A', '2026-09-28 07:14:45', '2026-09-28 14:14:45');

-- --------------------------------------------------------

--
-- Table structure for table `patient_tab`
--

CREATE TABLE `patient_tab` (
  `sn` int(11) NOT NULL,
  `patient_id` varchar(100) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `treatment` varchar(255) NOT NULL,
  `password_otp` varchar(255) NOT NULL,
  `doctor_id` varchar(255) NOT NULL,
  `room_id` varchar(255) NOT NULL,
  `status_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_tab`
--

INSERT INTO `patient_tab` (`sn`, `patient_id`, `patient_name`, `email_address`, `password`, `phone`, `address`, `treatment`, `password_otp`, `doctor_id`, `room_id`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 'PATIENT20260928042232', 'Caren G. Simpson', 'caren@gmail.com', 'ccd03f5dd29e86e7099d624d7f8a3e46', '08013131313', 'abeokuta', 'Routine Check-Up', '', 'DOCTOR20260928041445', 'ROOM20260924023153', 'A', '2026-09-28 07:22:32', '2026-09-28 14:22:32');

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
(6, 'ROOM20260928034918', 'Block F', '80', 'A', '2026-09-28 06:49:18', '2026-09-28 13:49:18');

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
(2, 'I', 'Inactive', '2026-09-21 06:23:33', '2026-09-21 13:23:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `department_tab`
--
ALTER TABLE `department_tab`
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
-- Indexes for table `status_tab`
--
ALTER TABLE `status_tab`
  ADD PRIMARY KEY (`sn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `department_tab`
--
ALTER TABLE `department_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `doctor_tab`
--
ALTER TABLE `doctor_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patient_tab`
--
ALTER TABLE `patient_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `role_tab`
--
ALTER TABLE `role_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `room_tab`
--
ALTER TABLE `room_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `status_tab`
--
ALTER TABLE `status_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
