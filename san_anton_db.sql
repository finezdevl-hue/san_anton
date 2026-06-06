-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2026 at 11:39 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `san_anton_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_es` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `name_es`, `image`, `display_order`, `created_at`) VALUES
(1, 'Starters', NULL, NULL, 0, '2026-05-29 06:09:23'),
(2, 'Main Course', NULL, NULL, 0, '2026-05-29 06:09:23'),
(3, 'Desserts', NULL, NULL, 0, '2026-05-29 06:09:23'),
(4, 'Soft Drinks', 'Bebidas', NULL, 10, '2026-06-05 10:56:02'),
(5, 'Beers', 'Cervezas', NULL, 11, '2026-06-05 10:56:02'),
(6, 'Wines', 'Vinos', NULL, 12, '2026-06-05 10:56:02'),
(7, 'Spirits', 'Licores', NULL, 13, '2026-06-05 10:56:02'),
(8, 'Tandoori / Grilled', 'Tandoori / Parrilla', NULL, 15, '2026-06-05 10:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_es` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_es` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_special` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `name_es`, `description`, `description_es`, `price`, `image`, `is_special`, `is_active`, `created_at`) VALUES
(1, 4, 'Water', NULL, '', NULL, '1.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(2, 4, 'Sparkling Water', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(3, 4, 'Juice', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(4, 4, 'Coca Cola', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(5, 4, 'Fanta Orange/Lemon', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(6, 4, 'Aquarius', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(7, 4, 'Nestea (Ice Tea)', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(8, 4, 'Mango Lassi', NULL, '', NULL, '4.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(9, 5, 'Small Beer', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(10, 5, 'Large Beer', NULL, '', NULL, '3.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(11, 5, 'Cobra Beer', NULL, '', NULL, '3.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(12, 5, 'Corona', NULL, '', NULL, '2.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(13, 5, 'House Wine (Glass)', NULL, '', NULL, '3.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(14, 5, 'Amstel Tostada 0.0', NULL, '', NULL, '2.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(15, 6, 'Davalillo (Rioja) - White', NULL, 'White Wine', NULL, '12.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(16, 6, 'Viña del Sol (Catalunya)', NULL, 'White Wine', NULL, '15.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(17, 6, 'Marques de Caceres (Rioja)', NULL, 'White Wine', NULL, '15.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(18, 6, 'Valdecuevas Verdejo (Rueda)', NULL, 'White Wine', NULL, '19.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(19, 6, 'Davalillo (Rioja) - Rose', NULL, 'Rose Wine', NULL, '12.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(20, 6, 'Peñascal', NULL, 'Rose Wine', NULL, '15.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(21, 6, 'Mateus Original Rose', NULL, 'Rose Wine', NULL, '15.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(22, 6, 'Davalillo (Rioja) - Red', NULL, 'Red Wine', NULL, '12.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(23, 6, 'Canchales (Rioja)', NULL, 'Red Wine', NULL, '21.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(24, 6, 'Conde de Siruela (Ribera del Duero)', NULL, 'Red Wine', NULL, '24.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(25, 6, 'Cantovera (Ribera del Duero)', NULL, 'Red Wine', NULL, '29.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(26, 6, 'Marques de Riscal (Rioja)', NULL, 'Red Wine', NULL, '32.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(27, 7, 'Red Label', NULL, 'Whiskey', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(28, 7, 'J&B', NULL, 'Whiskey', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(29, 7, 'Ballantine\'s', NULL, 'Whiskey', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(30, 7, 'Smirnoff', NULL, 'Vodka', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(31, 7, 'Bacardi', NULL, 'Vodka', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(32, 7, 'Absolut', NULL, 'Vodka', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(33, 1, 'Onion Bhaji', NULL, 'Sliced onions coated with gram flour batter and deep fried.', NULL, '4.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(34, 1, 'Vegetable Samosa', NULL, 'Crispy Indian pastry stuffed with vegetables.', NULL, '5.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(35, 1, 'Meat Samosa', NULL, 'Crispy Indian pastry filled with seasoned meat.', NULL, '5.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(36, 1, 'Chicken Pakoda', NULL, 'Chicken pieces coated with chickpea flour and spices, then deep fried.', NULL, '4.60', NULL, 0, 1, '2026-06-05 10:56:02'),
(37, 1, 'Veg Pakoda', NULL, 'Mixed vegetables coated in batter and deep fried.', NULL, '4.40', NULL, 0, 1, '2026-06-05 10:56:02'),
(38, 1, 'Assorted Platter', NULL, 'Includes: Chicken Tikka, Meat Samosa, Veg Samosa, Onion Bhaji, Chicken Pakoda', NULL, '12.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(39, 1, 'Fried Prawns', NULL, 'Lightly seasoned battered prawns.', NULL, '7.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(40, 1, 'Chicken Roll', NULL, 'Chicken-filled wrap.', NULL, '4.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(41, 1, 'Tuna Roll', NULL, 'Tuna-filled wrap.', NULL, '4.40', NULL, 0, 1, '2026-06-05 10:56:02'),
(42, 1, 'Indian Dip (Cucumber Raita)', NULL, 'Traditional yogurt-based cucumber dip.', NULL, '3.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(43, 1, 'Puri de Gambas', NULL, 'Crispy puris served with spicy prawn curry.', NULL, '6.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(44, 1, 'Nuggets, Chicken Breast Strips & Chips', NULL, 'Chicken nuggets, chicken strips and fries.', NULL, '4.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(45, 8, 'Tandoori Chicken', NULL, 'Quarter chicken marinated in yogurt and aromatic spices, cooked in a traditional tandoor.', NULL, '8.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(46, 8, 'Chicken Tikka', NULL, 'Boneless chicken marinated in yogurt and Indian spices.', NULL, '7.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(47, 8, 'Tandoori Mixed Grill', NULL, 'Includes: Tandoori Chicken, Chicken Tikka, Seek Kebab, Malai Tikka', NULL, '18.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(48, 8, 'Chicken Shashlik', NULL, 'Tender chicken with capsicum and tomatoes grilled in a tandoor.', NULL, '10.90', NULL, 0, 1, '2026-06-05 10:56:02'),
(49, 8, 'Seek Kebab', NULL, 'Minced lamb mixed with Indian spices and cooked on skewers in a tandoor.', NULL, '7.50', NULL, 0, 1, '2026-06-05 10:56:02'),
(50, 8, 'Malai Tikka', NULL, 'Creamy marinated tandoori chicken cooked in a rich sauce.', NULL, '10.90', NULL, 0, 1, '2026-06-05 10:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `discount_type` enum('Percentage','Fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `valid_until` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `res_date` date NOT NULL,
  `res_time` time NOT NULL,
  `guests` int(11) NOT NULL,
  `special_request` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `name`, `mobile`, `email`, `res_date`, `res_time`, `guests`, `special_request`, `status`, `created_at`) VALUES
(1, 'Harikrishna Manoj', '8596978569', 'harikrishnamanoj79@gmail.com', '2026-05-30', '12:06:00', 4, 'ntg', 'Pending', '2026-05-29 06:34:09'),
(2, 'Harikrishna Manoj', '8596978569', 'harikrishnamanoj79@gmail.com', '2026-05-30', '12:06:00', 4, 'ntg', 'Pending', '2026-05-29 06:42:38'),
(3, 'Harikrishna Manoj', '623845669', 'harikrishnamanoj79@gmail.com', '2026-05-31', '12:15:00', 3, 'ergerg', 'Pending', '2026-05-29 06:42:59'),
(4, 'Harikrishna Manoj', '623845669', 'harikrishnamanoj79@gmail.com', '2026-05-31', '12:15:00', 3, 'ergerg', 'Pending', '2026-05-29 06:49:03'),
(5, 'Harikrishna Manoj', '7859684587', 'harikrishnamanoj79@gmail.com', '2026-05-30', '12:33:00', 3, 'hello', 'Pending', '2026-05-29 06:49:30'),
(6, 'Harikrishna Manoj', '8569745896', 'harikrishnamanoj79@gmail.com', '2026-06-23', '15:43:00', 4, 'nothrfh', 'Approved', '2026-06-01 10:12:01');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `restaurant_name` varchar(100) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `tripadvisor_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `restaurant_name`, `tagline`, `phone`, `email`, `address`, `facebook_url`, `instagram_url`, `tripadvisor_url`) VALUES
(1, 'San Ant¾n', 'Authentic Indian Flavours Crafted With Passion.', '+1 234 567 8900', 'info@sananton.com', '123 Luxury Avenue, Food District, City 10001', '#', '#', '#');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review_text` text NOT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$12$VcmsmoC/Di5Uii9M0GsUt.qOMo2iqyFoeV8ZYSxZUz/1Fa58KwrxC', 'admin@sananton.com', '2026-05-29 05:38:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
