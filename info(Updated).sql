-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2024 at 11:55 PM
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
-- Database: `info`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `pass` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `pass`) VALUES
(1, 'Track-IT@gmail.com', 'Admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `leaveform`
--

CREATE TABLE `leaveform` (
  `id` int(11) NOT NULL,
  `emp_id` int(11) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `sdate` date NOT NULL,
  `edate` date NOT NULL,
  `ltype` varchar(200) NOT NULL,
  `reason` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leaveform`
--

INSERT INTO `leaveform` (`id`, `emp_id`, `fname`, `sdate`, `edate`, `ltype`, `reason`, `status`) VALUES
(1, 86962, 'Shan Pabustan', '2024-01-17', '2024-01-18', 'vacation', 'la lang', 'Approved'),
(2, 82453, 'Ezequel Fritz Villapando', '2024-01-20', '2024-01-27', 'personal', 'boss may samba ka? wala baka sunday pa ', ''),
(3, 56242, 'John Louie Uri', '2024-01-19', '2024-01-20', 'vacation', 'secret', 'Approved'),
(4, 56242, 'John Louie Uri', '2024-01-26', '2024-01-19', 'personal', 'secretttt', 'Approved'),
(5, 86962, 'Shan Pabustan', '2024-01-20', '2024-01-22', 'personal', 'Ayoko na magcoding', 'Approved'),
(6, 46575, 'Dhensel Formales', '2024-01-27', '2024-02-10', 'personal', 'Bakasyooon to the max', 'Declined'),
(7, 59958, 'Jude Ibaretta', '2024-01-19', '2024-01-22', 'sick', 'May sakit', 'Declined');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) DEFAULT NULL,
  `lname` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `pass` varchar(50) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `employee_number` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `fname`, `lname`, `email`, `pass`, `gender`, `employee_number`) VALUES
(1, 'Testing', 'Waters', 'test12@gmail.com', '12123', 'male', 0),
(2, 'Aaron Vincent', 'Escondo', 'aaronvincent62@gmail.com', 'Qwerty1!', 'male', 0),
(3, 'Shan Michael', 'Pabustan', 'shanpabustan66@gmail.com', '1234', 'male', 86962),
(4, 'Dhensel', 'Formales', 'dhensy@gmail.com', '1234', 'male', 46575),
(5, 'Jude', 'Ibarreta', 'jude@gmail.com', '1234', 'male', 59958),
(6, 'Rick Kevin', 'Belda', 'rickyyy@gmail.com', '1234', 'female', 53439),
(7, 'Ezequel', 'Villapando', 'pepets@gmail.com', '1234', 'male', 82453),
(8, 'John Louie', 'Uri', 'uriboi@gmail.com', '1234', 'male', 56242),
(9, 'Uriel', 'Castro', 'pogi@gmail.com', '1234', 'male', 89342);

-- --------------------------------------------------------

--
-- Table structure for table `timein`
--

CREATE TABLE `timein` (
  `id` int(11) NOT NULL,
  `emp_id` int(11) DEFAULT NULL,
  `fname` varchar(200) DEFAULT NULL,
  `date_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timein`
--

INSERT INTO `timein` (`id`, `emp_id`, `fname`, `date_time`) VALUES
(1, 86962, 'Shan Pabustan', '2024-01-17 17:21:44'),
(2, 82453, '1234', '2024-01-17 17:22:30');

-- --------------------------------------------------------

--
-- Table structure for table `timeout`
--

CREATE TABLE `timeout` (
  `id` int(11) NOT NULL,
  `emp_id` int(11) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `date_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timeout`
--

INSERT INTO `timeout` (`id`, `emp_id`, `fname`, `date_time`) VALUES
(1, 86962, 'Shan Pabustan', '2024-01-17 17:21:47'),
(2, 82453, '1234', '2024-01-17 17:22:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaveform`
--
ALTER TABLE `leaveform`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `timein`
--
ALTER TABLE `timein`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timeout`
--
ALTER TABLE `timeout`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leaveform`
--
ALTER TABLE `leaveform`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `timein`
--
ALTER TABLE `timein`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `timeout`
--
ALTER TABLE `timeout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
