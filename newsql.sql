-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2025 at 05:24 AM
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
-- Database: `newsql`
--

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `student_id` int(20) NOT NULL,
  `age` varchar(11) DEFAULT NULL,
  `medical_history` varchar(255) DEFAULT NULL,
  `allergies` varchar(255) NOT NULL,
  `date_recorded` timestamp NOT NULL DEFAULT current_timestamp(),
  `sex` varchar(20) NOT NULL,
  `weight` int(11) NOT NULL,
  `height` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `student_id`, `age`, `medical_history`, `allergies`, `date_recorded`, `sex`, `weight`, `height`) VALUES
(7, 5, '21', 'None', 'None', '2025-11-19 21:58:14', 'Male', 75, 170),
(8, 6, '19', 'None', 'None', '2025-11-19 22:19:47', 'Female', 48, 155),
(9, 7, '20', 'None', 'None', '2025-11-19 23:11:29', 'Male', 45, 164),
(15, 5, '22', 'None', 'None', '2025-11-19 23:29:42', 'Male', 55, 166),
(16, 8, '21', 'None', 'None', '2025-11-21 03:09:22', 'Female', 55, 159),
(17, 5, '21', 'None', 'None', '2025-11-21 04:05:20', 'Male', 70, 170);

-- --------------------------------------------------------

--
-- Table structure for table `nurses`
--

CREATE TABLE `nurses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `license_no` varchar(100) DEFAULT NULL,
  `FirstName` varchar(20) DEFAULT NULL,
  `LastName` varchar(20) DEFAULT NULL,
  `MiddleName` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nurses`
--

INSERT INTO `nurses` (`id`, `user_id`, `license_no`, `FirstName`, `LastName`, `MiddleName`) VALUES
(1, 1, '1234567', 'Juan', 'Monteverde', 'Simon'),
(2, 2, '1234567', 'Juan', 'Monteverde', 'Simon');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_id` int(20) NOT NULL,
  `FirstName` varchar(30) NOT NULL,
  `LastName` varchar(30) NOT NULL,
  `MiddleName` varchar(30) NOT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `section` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_id`, `FirstName`, `LastName`, `MiddleName`, `grade`, `section`) VALUES
(5, 14, 2023, 'Jayson', 'santoalla', 'Catapang', '3', '1'),
(6, 15, 1984879, 'test', 'test', 'test', '6', 'Apollo'),
(7, 17, 12346498, 'Michael', 'Nadal', 'Leornas', '3', '1'),
(8, 19, 2024, 'Angeli', 'Gabuat', 'Brillion', '3', '1');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `teacher_id` int(50) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `section` varchar(20) NOT NULL,
  `FirstName` varchar(20) DEFAULT NULL,
  `LastName` varchar(20) DEFAULT NULL,
  `MiddleName` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `teacher_id`, `department`, `section`, `FirstName`, `LastName`, `MiddleName`) VALUES
(1, 7, 1234567, '6', 'Apollo', 'Juan', 'Monteverde', 'Simon'),
(2, 16, 164121, '3', '1', 'teacher', 'teacher', 'teacher');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('nurse','teacher','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `role`) VALUES
(1, 'Nurse@site.com', '$2y$10$mMQe3VSFB4PQ9BMkSgsmdefB1u352AeWs65QfpoS2TxKMvVf6Ztbe', 'nurse'),
(2, 'Nurse1@site.com', '$2y$10$A5w9K1js0Ye7YuUomry.meDCzy558i8UiXroT/xy4bH99XnZsUHPG', 'nurse'),
(7, 'Teacher@site.com', '$2y$10$Tp6o3AO0ejdx2Am7hxGXFu1WyUyQVUA3ibAVn8hGubloeVOxuNwyW', 'teacher'),
(14, 'jay@test.com', '$2y$10$kdiMkY1JF7ppNpMepZL2eOBPUAACF4nroDkuJKEruODP99L1c09Ki', 'user'),
(15, 'test@site.com', '$2y$10$I/1Jc0XHDbVAhFcPqcyJ3utnmlzAUCN/mqlYsQ2ZMbnshyBHlIG.q', 'user'),
(16, 'teacher2@site.com', '$2y$10$IPdukVEaSSG3ibLlpgGSxOM6pOd9V9WwPzv38OitXtSJHykKsi0Va', 'teacher'),
(17, 'michael@site.com', '$2y$10$y0w/qMOlw8va8FWMBpgvnOdJF6obbXS0YDgKATRffec9YUJli21.S', 'user'),
(19, 'gabuat@site.com', '$2y$10$tDPJ11N/eTKTOmUnPAxot.Gn2/5Zu1gOTiMN6WKWvMAqKNxeHZshe', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `nurses`
--
ALTER TABLE `nurses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `nurses`
--
ALTER TABLE `nurses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nurses`
--
ALTER TABLE `nurses`
  ADD CONSTRAINT `nurses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
