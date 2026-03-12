-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2024 at 01:48 PM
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
-- Database: `aa_bb`
--

-- --------------------------------------------------------

--
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `assessmentID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `assessmentName` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessments`
--

INSERT INTO `assessments` (`assessmentID`, `courseID`, `assessmentName`, `created_at`) VALUES
(12, 18, 'Assessment for fundamentals of c++', '2024-11-05 00:19:08'),
(13, 20, 'Assessment for vasd1221', '2024-11-06 23:19:00'),
(16, 23, 'Assessment for sample course 1', '2024-11-10 12:01:03'),
(17, 22, 'Assessment for The Exodus', '2024-11-14 06:19:26'),
(26, 26, 'Assessment for test', '2024-12-11 11:46:23');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_scores`
--

CREATE TABLE `assessment_scores` (
  `scoreID` int(11) NOT NULL,
  `personID` int(11) NOT NULL,
  `assessmentID` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `totalQuestions` int(11) NOT NULL,
  `scoreDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment_scores`
--

INSERT INTO `assessment_scores` (`scoreID`, `personID`, `assessmentID`, `score`, `totalQuestions`, `scoreDate`) VALUES
(1, 17, 12, 0, 2, '2024-11-06 02:54:33'),
(2, 17, 14, 0, 5, '2024-11-10 10:44:29'),
(3, 17, 15, 5, 5, '2024-11-11 05:03:33'),
(4, 27, 16, 2, 5, '2024-11-10 12:07:28'),
(5, 28, 16, 3, 5, '2024-11-10 12:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `certificateID` int(11) NOT NULL,
  `personID` int(11) DEFAULT NULL,
  `courseID` int(11) DEFAULT NULL,
  `filePath` varchar(255) DEFAULT NULL,
  `issueDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`certificateID`, `personID`, `courseID`, `filePath`, `issueDate`) VALUES
(30, 17, 23, 'certificates/certificate_17_23.html', '2024-11-14 03:13:17'),
(31, 29, 22, 'certificates/certificate_29_22.html', '2024-11-14 06:21:04'),
(32, 30, 22, 'certificates/certificate_30_22.html', '2024-11-14 07:01:05'),
(33, 17, 26, 'certificates/certificate_17_26.html', '2024-12-11 12:09:49');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `courseID` int(11) NOT NULL,
  `courseName` varchar(255) NOT NULL,
  `personID` int(11) NOT NULL,
  `course_detail` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`courseID`, `courseName`, `personID`, `course_detail`) VALUES
(22, 'The Exodus', 15, 'When God tasked Moses to free his people from Egypt, he told him to seek him in the top of Mt. Sinai'),
(24, 'The New Testament', 15, 'asdasdwasd'),
(26, 'test', 15, 'test');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `enrollmentID` int(4) NOT NULL,
  `personID` int(25) NOT NULL,
  `courseID` int(4) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`enrollmentID`, `personID`, `courseID`, `status`) VALUES
(15, 17, 18, 0),
(16, 17, 20, 0),
(17, 21, 18, 0),
(18, 17, 21, 0),
(19, 17, 22, 0),
(20, 27, 23, 0),
(21, 28, 23, 0),
(22, 17, 23, 0),
(23, 29, 22, 0),
(24, 30, 22, 0),
(25, 17, 26, 0);

-- --------------------------------------------------------

--
-- Table structure for table `lesson`
--

CREATE TABLE `lesson` (
  `lessonID` int(11) NOT NULL,
  `lessonName` varchar(25) NOT NULL,
  `courseID` int(11) NOT NULL,
  `lessonVideo` varchar(255) DEFAULT NULL,
  `lessonScript` varchar(255) DEFAULT NULL,
  `lessonOrder` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lesson`
--

INSERT INTO `lesson` (`lessonID`, `lessonName`, `courseID`, `lessonVideo`, `lessonScript`, `lessonOrder`) VALUES
(28, 'The Commandments', 22, '../uploads/405cfcb3.mp4', '../uploads/265cee9e.pdf', 1),
(29, 'Tour of the Commandments', 22, '../uploads/5cf35a0d.mp4', '../uploads/edbeb157.pdf', 2),
(30, 'The Birth of Jesus', 24, '../uploads/fbf9f343.mp4', NULL, 1),
(32, 'onetwothree', 26, '../uploads/test_kqtv.mp4', '../uploads/test_vBgj.txt', 1);

-- --------------------------------------------------------

--
-- Table structure for table `person`
--

CREATE TABLE `person` (
  `personID` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `birthdate` date NOT NULL,
  `mailing_address` text NOT NULL,
  `parish` varchar(100) NOT NULL,
  `IsUser` tinyint(1) NOT NULL DEFAULT 1,
  `IsLecturer` tinyint(1) NOT NULL DEFAULT 0,
  `IsManager` tinyint(1) NOT NULL DEFAULT 0,
  `IsAdmin` tinyint(1) NOT NULL DEFAULT 0,
  `registered` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `person`
--

INSERT INTO `person` (`personID`, `email`, `password_hash`, `firstname`, `lastname`, `middlename`, `gender`, `birthdate`, `mailing_address`, `parish`, `IsUser`, `IsLecturer`, `IsManager`, `IsAdmin`, `registered`) VALUES
(14, 'lecturer@gmail.com', '$2y$10$IAh8ENTkckxO6g8y/AjXXO214ImuObjILm0hHETLM76NhFbNvb9Vu', 'lourdes', 'reyes', 'isabel', 'Female', '1999-07-31', 'garner', 'g', 0, 1, 0, 0, 1),
(15, 'admin@gmail.com', '$2y$10$nwn1m9mvZaTWPRmticqlRuPIlcKJ6dCx33YyWHnbtiQIU7usCdl5m', 'viloria', 'garner', 'divina', 'Male', '1999-07-31', 'admin', 'admin', 0, 0, 0, 1, 1),
(16, 'manager@gmail.com', '$2y$10$8Hv1GI4QTaopWAPWrIzq9OwuYsfz.yx7B9/ifrelmW3ahgkYD9lb6', 'jeny', 'quindica', 'ann', 'Female', '2000-03-12', 'Matingkis Muñoz Nueva Ecija', 'manager', 0, 0, 1, 0, 1),
(17, 'user@gmail.com', '$2y$10$5wdJlWhzfDAuSDbibY5YKuF3Ip55i1BBu2pRGjWovDMAWlzHjf79q', 'rose', 'dela cruz', 'ann', 'Female', '2000-03-12', 'user', 'user', 1, 0, 0, 0, 1),
(18, 'garner@gmail.com', '$2y$10$/dnBiEXSsx8mvPLvARVngO5f9Wxr1lshIK0bdhaOSolSUkwSPIqJa', 'a', 'a', 'a', 'Male', '2000-03-12', 'asd', 'asd', 1, 0, 0, 0, 0),
(20, 'a2@gmail.com', '$2y$10$I5m80/B2rCg4Bd0UuVZxE.9rrC5CgocsyA6Ci0x2FosTirGz8gLTm', 'Linus', 'Tungala', 'Santos', 'Male', '2024-07-31', 'ss', 'cbntn', 1, 0, 0, 0, 0),
(21, 'aaa@gmail.com', '$2y$10$ZDQiiJXJ/fro2VNBt6Qm0.L3P9tNopL24qNYVQG7fQOjifTHCTmlq', 'aaa', 'aaa', 'aaa', 'Male', '1986-09-12', '', '', 1, 0, 0, 0, 0),
(27, 'garnersteve@gmail.com', '$2y$10$i6zgUaZQX8T6our6UqSfoeAMwGfnvD90lSvox69d1IKHukhq4X5ra', 'garner', 'viloria', 'divina', 'Male', '1999-12-31', '', 'St. Vincent Ferrer(Mayapyap)', 1, 0, 0, 0, 1),
(28, 'viloriagarner@gmail.com', '$2y$10$V92UDqwXhuo8QVQEjg0oQOfnnyK9G5./XPy/Xm1xQWyyNebfa/fw6', 'garner', 'viloria', 'divina', 'Male', '1999-04-01', '', 'St. Vincent Ferrer(Mayapyap)', 1, 0, 0, 0, 1),
(29, 'vsa@gmail.com', '$2y$10$hUfF62YmzI.a2M8vIrIWEeB5bybfhCYtMONaQwM0KV6AutseaKZri', 'Mihaly Dumitru', 'Shilage', 'Anton', 'Male', '2001-07-05', '', 'Our Mother of Perpetual Help Parish(Mabini Homesite)', 1, 0, 0, 0, 1),
(30, 'linustungala@yahoo.com.ph', '$2y$10$y/8x2aD6.z0JzFkCNniRmuT2J9mNj564gyQpmmhOA4Q38vPOaG/8e', 'Linus', 'Tungala', 'Santos', 'Male', '2003-05-01', '', 'St. Vincent Ferrer(Mayapyap)', 1, 0, 0, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `progressID` int(11) NOT NULL,
  `personID` int(11) NOT NULL,
  `lessonID` int(11) NOT NULL,
  `completionStatus` tinyint(1) DEFAULT 0,
  `completionDate` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`progressID`, `personID`, `lessonID`, `completionStatus`, `completionDate`) VALUES
(1, 17, 14, 1, '2024-11-05 00:23:05'),
(2, 17, 19, 1, '2024-11-05 00:23:30'),
(3, 21, 14, 1, '2024-11-08 03:05:33'),
(4, 21, 19, 1, '2024-11-08 03:05:42'),
(5, 17, 23, 1, '2024-11-10 02:54:10'),
(6, 27, 24, 1, '2024-11-10 12:06:33'),
(7, 27, 25, 1, '2024-11-10 12:06:54'),
(8, 28, 26, 1, '2024-11-10 12:22:10'),
(9, 28, 27, 1, '2024-11-10 12:22:28'),
(10, 17, 20, 1, '2024-11-14 02:28:38'),
(11, 17, 21, 1, '2024-11-14 02:28:42'),
(12, 17, 26, 1, '2024-11-14 02:29:00'),
(13, 17, 27, 1, '2024-11-14 02:29:03'),
(14, 29, 28, 1, '2024-11-14 06:20:07'),
(15, 29, 29, 1, '2024-11-14 06:20:16'),
(16, 30, 28, 1, '2024-11-14 06:59:32'),
(17, 30, 29, 1, '2024-11-14 07:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `questionID` int(11) NOT NULL,
  `assessmentID` int(11) DEFAULT NULL,
  `questionText` text NOT NULL,
  `answerText` text NOT NULL,
  `optionA` varchar(25) NOT NULL,
  `optionB` varchar(25) NOT NULL,
  `optionC` varchar(25) NOT NULL,
  `optionD` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`questionID`, `assessmentID`, `questionText`, `answerText`, `optionA`, `optionB`, `optionC`, `optionD`) VALUES
(20, 12, '1f13e', 'asd21er3e', '', '', '', ''),
(21, 12, '1', 'w2d1e', '', '', '', ''),
(22, 13, '12er1f3', 'ef13', '', '', '', ''),
(23, 13, 'e13f', '3e', '', '', '', ''),
(24, 13, '654', '34rgby', '', '', '', ''),
(25, 13, 'rd345v', 'v3r345', '', '', '', ''),
(36, 16, '1', 'what', '', '', '', ''),
(37, 16, '2', '2', '', '', '', ''),
(38, 16, '3', '3', '', '', '', ''),
(39, 16, '4', '4', '', '', '', ''),
(40, 16, '5', '5', '', '', '', ''),
(41, 17, 'Who recieved the commandments?', 'Moses', '', '', '', ''),
(42, 17, 'In what are the commandments carved in?', 'Stone tablets', '', '', '', ''),
(43, 17, 'What is the 5th commandment?', 'Honor thy Mother and Father', '', '', '', ''),
(44, 17, 'What is the name of the mountain that the commandments were recieved from?', 'Mt. Sinai', '', '', '', ''),
(45, 17, 'What is the 8th Commandment?', 'Thou shalt not steal', '', '', '', ''),
(68, 26, '1', '1', '1', '2', '3', '4'),
(69, 26, '2', '2', '1', '2', '3', '4'),
(70, 26, '3', '3', '1', '2', '3', '4'),
(71, 26, '4', '4', '1', '2', '3', '4'),
(72, 26, '5', '1', '1', '2', '3', '4');

-- --------------------------------------------------------

--
-- Table structure for table `tracking`
--

CREATE TABLE `tracking` (
  `personID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `lastCompletedLessonID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tracking`
--

INSERT INTO `tracking` (`personID`, `courseID`, `lastCompletedLessonID`) VALUES
(17, 18, 23),
(17, 20, 21),
(17, 23, 27),
(21, 18, 19),
(27, 23, 25),
(28, 23, 27),
(29, 22, 29),
(30, 22, 29);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`assessmentID`);

--
-- Indexes for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  ADD PRIMARY KEY (`scoreID`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`certificateID`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`courseID`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`enrollmentID`);

--
-- Indexes for table `lesson`
--
ALTER TABLE `lesson`
  ADD PRIMARY KEY (`lessonID`),
  ADD KEY `lesson_ibfk_1` (`courseID`);

--
-- Indexes for table `person`
--
ALTER TABLE `person`
  ADD PRIMARY KEY (`personID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`progressID`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`questionID`);

--
-- Indexes for table `tracking`
--
ALTER TABLE `tracking`
  ADD PRIMARY KEY (`personID`,`courseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `assessmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  MODIFY `scoreID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `certificateID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `enrollmentID` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `lesson`
--
ALTER TABLE `lesson`
  MODIFY `lessonID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `person`
--
ALTER TABLE `person`
  MODIFY `personID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `progressID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `questionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lesson`
--
ALTER TABLE `lesson`
  ADD CONSTRAINT `lesson_ibfk_1` FOREIGN KEY (`courseID`) REFERENCES `courses` (`courseID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
