-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 03 يونيو 2026 الساعة 21:07
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `donation_system`
--

-- --------------------------------------------------------

--
-- بنية الجدول `donations`
--

CREATE TABLE `donations` (
  `donation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `donation_type` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `donation_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `donations`
--

INSERT INTO `donations` (`donation_id`, `user_id`, `donation_type`, `amount`, `donation_date`) VALUES
(1, 1, 'مال', 222.00, '2026-06-01'),
(2, 6, 'مال', 888.00, '2026-06-01'),
(3, 6, 'مال', 200.00, '2026-06-01'),
(4, 8, 'مال', 700.00, '2026-06-01'),
(5, 8, 'مال', 700.00, '2026-06-01'),
(6, 8, 'مال', 44.00, '2026-06-01'),
(7, 8, 'مال', 333.00, '2026-06-01'),
(8, 8, 'مال', 333.00, '2026-06-01'),
(9, 8, 'مال', 99.00, '2026-06-01'),
(10, 8, 'مال', 99.00, '2026-06-01'),
(11, 8, 'مال', 999.00, '2026-06-01'),
(12, 8, 'مال', 999.00, '2026-06-01'),
(13, 6, 'مال', 888.00, '2026-06-02'),
(14, 6, 'عذائيات', 9999.00, '2026-06-02'),
(15, 6, 'مال', 11111.00, '2026-06-02');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`) VALUES
(1, 'fahdah', 'fahdahshamma@gmail.com', '$2y$10$jyM72hXPQGgr9OmwQEaIg.QmDTGluxqcBigU1cDUyBQcFfOG/HtUm'),
(6, 'fahdah', 'fahdahsh8@gmail.com', '$2y$10$iSExvzKEeYqJifrSsAevOOGpq6A.B64ww/zThQlEiELiUm1Io3xwm'),
(8, 'fahood', 'fahdahsh@gmail.com', '$2y$10$hXXjGq2nXZW7/FG0Xzjoneiiazz1qpYMShdnBHvb1pJpgLPyxlAgy'),
(10, 'bb', 'fff@gmail.com', '$2y$10$15omMePSg4XmVm/NQz4WEety/gpXhXSuADZCa7cjq/.FyEXjeOhVi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`donation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
