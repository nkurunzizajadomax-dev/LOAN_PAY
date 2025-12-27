-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2025 at 10:53 AM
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
-- Database: `loan_applications`
--

-- --------------------------------------------------------

--
-- Table structure for table `predictions`
--

CREATE TABLE `predictions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `annual_income` float DEFAULT NULL,
  `debt_to_income_ratio` float DEFAULT NULL,
  `credit_score` int(11) DEFAULT NULL,
  `loan_amount` float DEFAULT NULL,
  `interest_rate` float DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT NULL,
  `loan_purpose` varchar(50) DEFAULT NULL,
  `grade_subgrade` varchar(10) DEFAULT NULL,
  `prediction` varchar(20) DEFAULT NULL,
  `approval_probability` float DEFAULT NULL,
  `rejection_probability` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `predictions`
--

INSERT INTO `predictions` (`id`, `name`, `annual_income`, `debt_to_income_ratio`, `credit_score`, `loan_amount`, `interest_rate`, `gender`, `marital_status`, `education_level`, `employment_status`, `loan_purpose`, `grade_subgrade`, `prediction`, `approval_probability`, `rejection_probability`, `created_at`) VALUES
(77, 'Jado', 85000, 0.25, 750, 15000, 8.5, 'Female', 'Single', 'Bachelor\'s', 'Employed', 'Home', 'A1', '1', 76.69, 23.31, '2025-12-26 07:51:55'),
(78, 'Alice', 65000, 0.3, 700, 10000, 7.5, 'Male', 'Married', 'Master\'s', 'Employed', 'Personal', 'B2', '1', 61.79, 38.21, '2025-12-26 07:51:59'),
(79, 'Bob', 40000, 0.2, 680, 8000, 6.5, 'Male', 'Single', 'High School', 'Employed', 'Auto', 'C1', '1', 89.75, 10.25, '2025-12-26 07:52:03'),
(80, 'Cathy', 95000, 0.35, 720, 20000, 9, 'Female', 'Married', 'Master\'s', 'Employed', 'Home', 'A2', '1', 50.67, 49.33, '2025-12-26 07:52:07'),
(81, 'David', 50000, 0.4, 690, 12000, 7, 'Male', 'Single', 'Bachelor\'s', 'Self-employed', 'Education', 'B1', '0', 49.36, 50.64, '2025-12-26 07:52:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `predictions`
--
ALTER TABLE `predictions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `predictions`
--
ALTER TABLE `predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
