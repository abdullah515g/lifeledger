-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 08:45 PM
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
-- Database: `lifeledger`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `account_name` varchar(80) NOT NULL,
  `account_type` enum('Cash','Bank','Wallet') NOT NULL,
  `initial_balance` decimal(12,3) NOT NULL DEFAULT 0.000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`account_id`, `user_id`, `account_name`, `account_type`, `initial_balance`) VALUES
(2, 1, 'Daily Cash', 'Cash', 100.000),
(3, 1, 'Salary Account', 'Bank', 500.000),
(7, 6, 'my real world wallet', 'Cash', 15.000),
(8, 6, 'arab bank', 'Bank', 100.000),
(9, 6, 'Orange wallet', 'Wallet', 1000.000),
(10, 7, 'my wallet', 'Cash', 0.000),
(11, 7, 'bank', 'Bank', 100.000),
(12, 7, 'reflect', 'Wallet', 50.000),
(13, 5, 'account', 'Bank', 123.000),
(14, 8, 'arab bank', 'Bank', 100.000),
(15, 8, 'Paypal', 'Wallet', 200.000),
(16, 8, 'my real world wallet', 'Cash', 15.000);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(60) NOT NULL,
  `category_type` enum('Income','Expense') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_type`) VALUES
(1, 'Salary', 'Income'),
(2, 'Food', 'Expense'),
(3, 'Freelance', 'Income'),
(4, 'Online Sales', 'Income'),
(5, 'Transport', 'Expense'),
(6, 'Utilities', 'Expense'),
(7, 'Education', 'Expense'),
(8, 'Health', 'Expense'),
(9, 'Shopping', 'Expense'),
(10, 'Other', 'Expense');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `tag_id` int(10) UNSIGNED NOT NULL,
  `tag_name` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`tag_id`, `tag_name`) VALUES
(1, 'Essential'),
(2, 'Monthly');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `account_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(12,3) NOT NULL,
  `transaction_date` date NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `account_id`, `category_id`, `amount`, `transaction_date`, `description`) VALUES
(1, 3, 1, 800.000, '2026-11-01', 'November salary'),
(2, 2, 2, 15.000, '2026-11-02', 'Groceries'),
(3, 2, 2, 5.000, '2026-11-03', 'Lunch'),
(4, 8, 2, 10.000, '2026-12-25', 'popeyes'),
(5, 8, 2, 100.000, '2026-12-25', '3laj'),
(6, 7, 4, 14.000, '2026-12-25', 'g2g'),
(7, 10, 2, 5.000, '2026-12-25', 'popeyes'),
(8, 11, 4, 10.000, '2026-12-25', 'gems'),
(13, 14, 1, 1.000, '2026-12-26', '1'),
(14, 14, 1, 1.000, '2026-12-26', '1'),
(15, 14, 1, 1.000, '2026-12-26', '1'),
(16, 14, 1, 1.000, '2026-12-26', '1'),
(17, 14, 1, 1.000, '2026-12-26', '1'),
(18, 14, 1, 1.000, '2026-12-26', '1'),
(19, 14, 1, 2.000, '2026-12-26', '2'),
(20, 14, 1, 2.000, '2026-12-26', '2'),
(21, 14, 1, 2.000, '2026-12-26', '2'),
(22, 14, 1, 2.000, '2026-12-27', ''),
(23, 14, 8, 14.000, '2026-12-26', 'wadas'),
(24, 14, 1, 50.000, '2026-12-28', ''),
(25, 14, 1, 65.000, '2026-12-26', 'asd');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_tags`
--

CREATE TABLE `transaction_tags` (
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `tag_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_tags`
--

INSERT INTO `transaction_tags` (`transaction_id`, `tag_id`) VALUES
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(5, 1),
(8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`) VALUES
(1, 'Omar Saleh', 'omar@example.com', '$2a$10$P5ehD9JNdXq.Q7hZ5tQL..yhTvQWpOt/ziFk0qeBDBnuhsaVT0.Em'),
(2, 'Abdallah', 'abdullah515.w@gmail.com', 'dasistdochdie'),
(3, 'khaled', 'khaled515.w@gmail.com', 'dasdasdasd'),
(4, 'dasdasd', 'asdasd@fadfda.com', 'dasdasd'),
(5, 'underbrightlights', 'ubl@ubl.com', 'ubl'),
(6, 'abdallah@abdallah.com', 'abdallah@abdallah.com', 'abdallah@abdallah.com'),
(7, 'hamza', 'hamza@hamza.com', 'hamza@hamza.com'),
(8, 'Abdallah', '1@1.1', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`tag_id`),
  ADD UNIQUE KEY `tag_name` (`tag_name`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `account_id` (`account_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `transaction_tags`
--
ALTER TABLE `transaction_tags`
  ADD PRIMARY KEY (`transaction_id`,`tag_id`),
  ADD KEY `fk_tt_tag` (`tag_id`);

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
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `tag_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `fk_accounts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_account` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`),
  ADD CONSTRAINT `fk_transactions_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `transaction_tags`
--
ALTER TABLE `transaction_tags`
  ADD CONSTRAINT `fk_tt_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`),
  ADD CONSTRAINT `fk_tt_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
