-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 12:18 PM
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
-- Database: `student_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `grade` varchar(10) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `grade`, `subject`, `created_at`, `updated_at`) VALUES
(1, 'karl', 'martinez', 'A+', 'Computer Science', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(2, 'kerby', 'bawaan', 'A', 'Mathematics', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(3, 'ken', 'bigyan', 'B+', 'Physics', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(4, 'kim', 'cabrera', 'A+', 'Computer Science', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(6, 'Lisa', 'Anderson', 'A-', 'Biology', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(7, 'James', 'Taylor', 'B+', 'Chemistry', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(8, 'Jennifer', 'Thomas', 'A', 'Mathematics', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(9, 'Robert', 'Jackson', 'A-', 'Computer Science', '2025-10-22 08:21:10', '2025-10-22 08:21:10'),
(10, 'Amanda', 'White', 'B', 'Psychology', '2025-10-22 08:21:10', '2025-10-22 08:21:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
