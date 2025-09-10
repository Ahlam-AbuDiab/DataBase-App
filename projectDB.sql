-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 10, 2025 at 11:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projectDB`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(3) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` enum('manager','teacher') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `type`) VALUES
(24, 'ahlam', 'ahlam@gmail.com', '$2y$10$kYmurCdqUaYaB0yYo1Q5GuS1JezVIY42ay3ChLqqPNXgWT564Q1ai', 'manager'),
(25, 'adam', 'adam@gmail.com', '$2y$10$ArmX2vs.eRlxu1zX1dvovum/wqejqXrDD3cCPP.ufcDZQMgzGCcMO', 'teacher'),
(26, 'ali', 'ali@gmail.com', '$2y$10$zCIdmPYKc/vMh/.5tX/XuevGskQwgr3neDXuyEEa7kzWRjsc41QtW', 'teacher'),
(27, 'yara', 'yara@gmail.com', '$2y$10$9phq4yJUTYP6wm7xA7M2TepR7/9CMIqUi3MX3UjyKnq0mMjvA/IqG', 'manager'),
(28, 'Sali', 'sali@gmail.com', '$2y$10$K436Jl7/vyC718kwiLQ.NuCwyOW8eBjdSjW38PTVNMKpNnMGIHZAC', 'manager'),
(29, 'ahmed', 'ahmed@gmail.com', '$2y$10$eJmgDcDxxeNzBGBqZBYPeOwDyK8z2AzRaRT67GR5AIM1YqLckb5dq', 'teacher');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(3) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gpa` float NOT NULL,
  `email` varchar(255) NOT NULL,
  `PASSWORD` varchar(120) NOT NULL,
  `admin_id` int(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `gpa`, `email`, `PASSWORD`, `admin_id`) VALUES
(4, 'sami', 96, 'sami@gmail.com', '119sami246', 25),
(5, 'Ayat ', 87, 'ayat@gmail.com', '189Aya215', 25),
(7, 'Areej', 94, 'areej@gmail.com', '114Areej220', 24);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
