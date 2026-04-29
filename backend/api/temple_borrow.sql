-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 04:04 PM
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
-- Database: `temple_borrow`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrows`
--

CREATE TABLE `borrows` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `borrower_name` varchar(150) NOT NULL,
  `borrower_phone` varchar(20) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') DEFAULT 'borrowed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrows`
--

INSERT INTO `borrows` (`id`, `item_id`, `borrower_name`, `borrower_phone`, `quantity`, `borrow_date`, `due_date`, `return_date`, `purpose`, `status`, `created_at`) VALUES
(1, 2, 'มิ้น', '0921245687', 4, '2026-04-27', '2026-05-01', '2026-04-28', '-', 'returned', '2026-04-27 19:51:06'),
(2, 1, 'mmm', '0258746215', 5, '2026-04-28', '2026-04-29', '2026-04-28', '-', 'returned', '2026-04-28 15:34:02'),
(3, 5, 'nn', '0368751254', 3, '2026-04-28', '2026-04-30', '2026-04-28', '-', 'returned', '2026-04-28 15:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `total_quantity` int(11) DEFAULT 1,
  `available_quantity` int(11) DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `category`, `total_quantity`, `available_quantity`, `description`, `created_at`) VALUES
(1, 'เชิงเทียนทองเหลือง', 'เครื่องพิธี', 5, 5, NULL, '2026-04-27 19:34:35'),
(2, 'พานพุ่มดอกไม้', 'เครื่องพิธี', 10, 10, NULL, '2026-04-27 19:34:35'),
(3, 'ธงพระธรรม', 'ตกแต่ง', 20, 20, NULL, '2026-04-27 19:34:35'),
(4, 'โคมไฟกระดาษ', 'ตกแต่ง', 8, 8, NULL, '2026-04-27 19:34:35'),
(5, 'กระถางธูปใหญ่', 'เครื่องพิธี', 6, 6, NULL, '2026-04-27 19:34:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `borrows_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
