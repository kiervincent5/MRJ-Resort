-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2024 at 09:24 AM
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
-- Database: `mrj_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `payment_form`
--

CREATE TABLE `payment_form` (
  `id` int(11) NOT NULL,
  `reserve_id` int(50) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('Pending','Paid','Failed') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_form`
--

INSERT INTO `payment_form` (`id`, `reserve_id`, `payment_method`, `status`, `amount`, `transaction_id`, `created_at`, `updated_at`) VALUES
(1, 1, '', 'Paid', 0.00, '', '2024-12-25 05:57:29', '2024-12-25 05:57:29'),
(2, 0, '', 'Paid', 0.00, '', '2024-12-25 06:13:08', '2024-12-25 06:13:08');

-- --------------------------------------------------------

--
-- Table structure for table `rooms_form`
--

CREATE TABLE `rooms_form` (
  `id` int(100) NOT NULL,
  `room_type` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `description` text NOT NULL,
  `stars` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms_form`
--

INSERT INTO `rooms_form` (`id`, `room_type`, `price`, `description`, `stars`, `image`) VALUES
(0, 'Standard', 599, 'Perfect for couples or solo travelers, our Standard Room                             offers a welcoming and affordable option to experience all that MRJ Beach Resort has to offer.', 5, 'MRJ-676bbb95d470e1.17529972.jpg'),
(0, 'barkada', 1599, 'Make your trip even more special with our Barkada Room, designed to let you and your friends enjoy every moment together in paradise. BOOK NOW!!', 5, 'MRJ-676bbc675f70f8.86025466.webp'),
(0, 'Premium', 1899, 'Whether you’re looking to relax in style or celebrate a special occasion, the Premium Room at MRJ Beach Resort offers the luxury and elegance you deserve.', 5, 'MRJ-676bbc7aa839c9.62568243.webp');

-- --------------------------------------------------------

--
-- Table structure for table `rooms_reservation`
--

CREATE TABLE `rooms_reservation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `message` text NOT NULL,
  `status` text NOT NULL,
  `paid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `user_type`) VALUES
(1, 'vince', 'vince@gmail.com', 'vince123', 'user'),
(2, 'admin', 'admin@gmail.com', 'admin123', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `payment_form`
--
ALTER TABLE `payment_form`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `payment_form`
--
ALTER TABLE `payment_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
