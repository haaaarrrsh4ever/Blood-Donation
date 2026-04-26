-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2023 at 09:17 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(0, 'admin', 'admin@gmail.com', '123'),
(1, 'admin2', 'admin2@gmail.com', '9898'),
(2, 'admin1', 'admin1@gmail.com', '321'),
(4, 'admin4', 'admin4@gmail.com', '8511'),
(5, 'admin5', 'admin5@gmail.com', '9898');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `blood_group` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Gender` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `firstname`, `blood_group`, `Email`, `Gender`, `password`) VALUES
(1, 'Roshan ', 'A+', 'roshan@gmail.com', 'male', '123'),
(2, 'Mehtab', 'B+', ' mehtab@gmail', 'male', 'mehtab'),
(3, 'Himanshu', 'A-', 'himanshu@gmail.com', 'male', 'babo'),
(4, 'trushil', 'A+', 'trushil@gmail.com', 'male', 'trushil'),
(5, 'Aditya', 'B-', 'adi@gmail.com', 'male', 'adi'),
(6, 'nusrat', 'B+', 'nusrat@gmail.com', 'female', '123'),
(7, 'daksh', 'A+', 'daksh@gmail.com', 'male', 'daksh'),
(8, 'prakash', 'AB+', 'prakash@gmail.com', 'male', 'prakash'),
(9, 'lavanya', 'B+', 'lava@gmail.com', 'female', 'lava'),
(10, 'Dhara', 'B-', 'dhara@gmail.com', 'female', 'dhara'),
(11, 'purvi', 'A+', 'purvi@gmail.com', 'female', 'purvi'),
(12, 'isha', 'A+', 'isha@gmail.com', 'female', 'isha'),
(13, 'parthi', 'A+', 'parthi@gmail.com', 'female', 'parthi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UC_register` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
