-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2026 at 01:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_delivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', ''),
(3, 'juvels', 'juvels123');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_available` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `restaurant_id`, `name`, `price`, `description`, `image`, `is_available`, `created_at`) VALUES
(1, 1, 'Chicken Fried Rice', 120.00, '', 'https://th.bing.com/th/id/OIP.MfRzYZAMltY5TPyj0iBskQHaHa?w=208&h=208&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 1, '2026-05-20 18:05:29'),
(2, 1, 'Special Combo Meal', 299.00, 'Momo+Chow+Bokchoy', 'https://images.unsplash.com/photo-1746183055178-e4d5889140f0?q=80&w=737&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:07:06'),
(3, 1, 'Chicken Momo', 100.00, '', 'https://plus.unsplash.com/premium_photo-1661600135596-dcb910b05340?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:09:08'),
(4, 1, 'Spicy Garlic Noodles', 99.00, 'Special Spicy Garlic Noodles', 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:11:51'),
(5, 2, 'Pork Momo Steamed', 60.00, '', 'https://plus.unsplash.com/premium_photo-1673769108033-b2aa5b7b1a8c?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:16:08'),
(6, 3, 'Strawberry Cupcakes (4pc)', 99.00, '', 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:26:23'),
(7, 3, 'Chocolate cake', 400.00, '', 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?q=80&w=803&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:27:07'),
(8, 3, 'RedVelvet cupcake (6pc)', 299.00, '', 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:28:02'),
(9, 4, 'Chicken Kebab', 299.00, 'Smoky BBQ chicken kebab. 3 sticks', 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:30:06'),
(10, 4, 'Thai Chilli Chicken Wings', 299.00, '', 'https://images.unsplash.com/photo-1567620832903-9fc6debc209f?q=80&w=780&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1, '2026-05-20 19:31:13');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `user_phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `live_location` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `user_phone`, `address`, `total_price`, `status`, `created_at`, `user_id`, `payment_method`, `live_location`) VALUES
(5, 'Kuve', '8131933562', 'Lat: 25.788521, Long: 93.773935', 662.90, 'pending', '2026-05-20 19:38:09', 2, 'UPI', 'https://maps.google.com/?q=25.788521,93.773935'),
(6, 'Kuve', '8131933562', 'Lat: 25.788509, Long: 93.773929', 648.00, 'pending', '2026-05-20 19:55:42', 2, 'UPI', 'https://maps.google.com/?q=25.788509,93.773929'),
(7, 'Kuve', '8131933562', 'Lat: 25.788509, Long: 93.773929', 648.00, 'pending', '2026-05-20 19:58:41', 2, 'UPI', 'https://maps.google.com/?q=25.788509,93.773929'),
(8, 'Kuve', '8131933562', 'home', 149.00, 'pending', '2026-05-20 19:59:02', 2, 'UPI', ''),
(9, 'Kuve', '8131933562', 'home d', 1545.00, 'pending', '2026-05-20 19:59:51', 2, 'UPI', ''),
(10, 'Kuve', '8131933562', 'its', 1545.00, 'pending', '2026-05-20 20:00:44', 2, 'UPI', ''),
(11, 'Kuve', '6009465155', 'Lat: 25.788175989520003, Long: 93.77407320193602', 289.00, 'pending', '2026-05-21 08:28:47', 1, 'UPI', 'https://maps.google.com/?q=25.788175989520003,93.77407320193602'),
(12, 'Kuve', '6009465155', 'Lat: 25.788193933720255, Long: 93.77400966039852', 349.00, 'pending', '2026-05-21 08:30:07', 1, 'Card', 'https://maps.google.com/?q=25.788193933720255,93.77400966039852');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price`) VALUES
(2, 8, 6, 1, 99.00),
(3, 11, 5, 1, 60.00),
(4, 12, 9, 1, 299.00);

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `rating` varchar(10) DEFAULT NULL,
  `delivery_time` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `location`, `image`, `created_at`, `description`, `rating`, `delivery_time`) VALUES
(1, 'Zone Cafe', 'Seiuruzha Colony', 'https://www.architectandinteriorsindia.com/cloud/2021/11/15/Story-3-1.gif', '2026-05-20 17:42:27', 'Famous for fried rice', '4.2', '5-10mins'),
(2, 'Fat Belly', '7th Mile, Chumukedima', 'https://www.fermag.com/wp-content/uploads/2021/08/Brooklyn-Dumpling-Shop-1200x800-1-1024x683.png', '2026-05-20 19:15:01', 'Get delicious dumplings here', '4.4', '30-40mins'),
(3, 'Dough Re Mi Bakes', '6th Mile, Cchumukedima', 'https://i.pinimg.com/originals/aa/68/64/aa6864a9e91687cc29326f67447611d3.jpg', '2026-05-20 19:18:22', 'Enjoy freshly baked goods. ', '3.9', '40-50 mins'),
(4, 'Spicy Corner', '2nd Gate', 'https://i.pinimg.com/564x/49/fb/79/49fb793eaa5bca8058179dffb95055cd.jpg', '2026-05-20 19:19:49', 'Family Restaurant', '4.0', '30-35 mins');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Pongching', 'pong@gmail.com', '6009465155', 'apple', '2026-05-20 16:43:55'),
(2, 'Kuve', 'kk@mail.com', '8131933562', 'kuve', '2026-05-20 19:31:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
