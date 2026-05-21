-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2026 at 07:37 PM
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
-- Database: `foodie_restaurant`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `food_name` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `food_name`, `price`, `quantity`, `total`, `order_date`) VALUES
(3, 3, 'Belgian Waffles', 250, 1, 250, '2026-05-12 04:47:54'),
(4, 3, 'Premium Cold Coffee', 180, 1, 180, '2026-05-12 04:47:54'),
(5, 3, 'Premium Cold Coffee', 180, 1, 180, '2026-05-12 04:47:54'),
(7, 4, 'Schezwan Fried Rice', 260, 1, 260, '2026-05-12 08:44:44'),
(8, 4, 'Paneer Tikka Roll', 240, 1, 240, '2026-05-12 08:44:44'),
(9, 4, 'Cheese Sandwich', 170, 1, 170, '2026-05-12 08:44:44'),
(10, 4, 'Premium Cold Coffee', 180, 1, 180, '2026-05-12 08:44:44'),
(11, 6, 'Premium Cold Coffee', 180, 1, 180, '2026-05-12 08:48:20'),
(12, 6, 'Pancake Delight', 220, 1, 220, '2026-05-12 08:49:39'),
(13, 6, 'Cheese Sandwich', 170, 1, 170, '2026-05-12 08:49:39'),
(15, 7, 'Pancake Delight', 220, 1, 220, '2026-05-12 16:48:21'),
(16, 7, 'Paneer Butter Masala', 350, 1, 350, '2026-05-12 16:48:21'),
(17, 7, 'Veg Biryani', 300, 1, 300, '2026-05-12 16:48:21'),
(18, 8, 'Hakka Noodles', 280, 1, 280, '2026-05-13 05:04:18'),
(19, 8, 'Premium Cold Coffee', 180, 1, 180, '2026-05-13 05:04:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `surname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `surname`, `email`, `phone`, `address`, `age`, `dob`, `password`) VALUES
(1, 'tanvi', 'wagh', 'tanvi@gmail.com', '922929', 'wakad', 21, '2004-03-23', '$2y$10$Jb0CMtze/IPeVknFCJdJluqd/XUm4l8H2WPaqeJ4Tm5v1xuDw.AnS'),
(2, 'ram', 'patil', 'ram@gamil.com', '922929', 'pune', 21, '2004-03-12', '$2y$10$qQUTObzlVSYUr1YEwfuE8e1EG/JugC9L4xOJfznsjvZMNBRyeAltK'),
(3, 'sanu', 'shinde', 'sanu23@gmail.com', '2345678', 'karvenagar', 23, '2002-02-12', '$2y$10$R/CNrd5G.C6fsk1/9sFqjOdy.7Ugd/KcAq9sDrYk/9GbPHm5Q/f1m'),
(4, 'sam', 'yadav', 'sam@gmail.com', '4567890', 'pune ', 21, '2005-05-01', '$2y$10$eyL3sLerIjICN3PoY1Pd.uMn.oY0ZqO2VCmrzEMSqgtBIuh2Dg872'),
(5, 'sham', 'patil', 'sham@123', '23456789', 'pune', 21, '2006-05-12', '$2y$10$OP5EPVivjTzyqJGpCBTY0e6qO9fxsREsB8x9jNlsURvSTvSNU5JBq'),
(6, 'shrushti', 'sathe', 'shrushti@gmail.com', '43217', 'pune', 21, '2026-05-07', '$2y$10$YueTWAYjERCFcMMTzNOFZeuZEuxF2113sYM0jEJ4VQABZdBnxBgWi'),
(7, 'Aditya', 'varma', 'varma@gmail.com', '922929', 'warje', 21, '2004-03-13', '$2y$10$BmphZr82daiFfTbr1Msk.ex/Afsc9LNqLk1iqFg6JLTBUGHIbziiW'),
(8, 'arohi', 'sharma', 'arohi@gmail.com', '123456789', 'pune', 20, '2026-04-27', '$2y$10$XXNUBecgOCPgztsUln2fn.rCAZV9WWgrXCHYqXL1uymtbkYQsSyg.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
