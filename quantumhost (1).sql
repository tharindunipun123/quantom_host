-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 10:01 AM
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
-- Database: `quantumhost`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$sHncs7PutAcZ8bq4ov4lvO747.eBAErSYfbP8h32DLixT8ts8Lzsy');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `billing_cycle` enum('monthly','yearly') NOT NULL DEFAULT 'monthly',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `payment_link` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `amount`, `payment_status`, `payment_link`, `created_at`) VALUES
(1, 2, 4500.00, 'paid', 'http://localhost/webhost/payment.php?order=1&amount=4500&token=62fcde833d4eaa77637add882e26fe6d', '2025-11-08 20:04:23'),
(12, 3, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-001', '2024-09-10 08:55:00'),
(13, 3, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-002', '2024-09-15 06:15:00'),
(14, 3, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/REN-OCT-001', '2024-10-10 05:00:00'),
(15, 3, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/REN-OCT-002', '2024-10-15 08:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `billing_cycle` enum('monthly','yearly') NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `plan_id`, `billing_cycle`, `amount`) VALUES
(1, 1, 3, 'monthly', 4500.00),
(10, 12, 3, 'monthly', 35.00),
(11, 13, 3, 'monthly', 35.00);

-- --------------------------------------------------------

--
-- Table structure for table `payment_history`
--

CREATE TABLE `payment_history` (
  `payment_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED DEFAULT NULL,
  `renewal_id` int(10) UNSIGNED DEFAULT NULL,
  `service_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_type` enum('order','renewal') NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_history`
--

INSERT INTO `payment_history` (`payment_id`, `user_id`, `order_id`, `renewal_id`, `service_id`, `amount`, `payment_type`, `payment_method`, `transaction_id`, `status`, `payment_date`) VALUES
(1, 2, 1, NULL, 1, 4500.00, 'order', 'Credit Card', NULL, 'completed', '2025-11-08 20:04:23'),
(8, 3, 12, NULL, 10, 35.00, 'order', 'Credit Card', NULL, 'completed', '2024-09-10 08:55:00'),
(9, 3, 13, NULL, 11, 35.00, 'order', 'Credit Card', NULL, 'completed', '2024-09-15 06:15:00'),
(10, 3, 14, NULL, 10, 35.00, 'renewal', 'Credit Card', NULL, 'completed', '2024-10-10 05:00:00'),
(11, 3, 15, NULL, 11, 35.00, 'renewal', 'Credit Card', NULL, 'completed', '2024-10-15 08:50:00'),
(12, 3, NULL, 1, 10, 35.00, 'renewal', 'Credit Card', NULL, 'completed', '2025-11-09 07:30:21'),
(13, 3, NULL, 2, 11, 35.00, 'renewal', 'Credit Card', NULL, 'completed', '2025-11-09 07:31:16');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `payment_method_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `card_type` enum('visa','mastercard','amex','discover') NOT NULL,
  `card_holder_name` varchar(100) NOT NULL,
  `card_number_last4` varchar(4) NOT NULL,
  `card_number_encrypted` varchar(255) NOT NULL,
  `expiry_month` varchar(2) NOT NULL,
  `expiry_year` varchar(4) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`payment_method_id`, `user_id`, `card_type`, `card_holder_name`, `card_number_last4`, `card_number_encrypted`, `expiry_month`, `expiry_year`, `is_default`, `created_at`) VALUES
(1, 1, 'visa', 'John Doe', '4242', 'ENC_d798b28e9c4b3c7117eda81d52ad1d44', '12', '2026', 1, '2025-11-09 07:05:58'),
(4, 3, 'visa', 'Tharindu Nipun', '1750', 'ENC_45fa8f339179f1e242acf5129548ede9', '01', '2028', 1, '2025-11-09 07:32:09');

-- --------------------------------------------------------

--
-- Table structure for table `renewals`
--

CREATE TABLE `renewals` (
  `renewal_id` int(10) UNSIGNED NOT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `billing_cycle` enum('monthly','yearly') NOT NULL DEFAULT 'monthly',
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `payment_link` varchar(255) DEFAULT NULL,
  `payment_method_id` int(10) UNSIGNED DEFAULT NULL,
  `old_expiry_date` date DEFAULT NULL,
  `new_expiry_date` date DEFAULT NULL,
  `processed_by` int(10) UNSIGNED DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `renewals`
--

INSERT INTO `renewals` (`renewal_id`, `service_id`, `user_id`, `amount`, `billing_cycle`, `payment_status`, `payment_link`, `payment_method_id`, `old_expiry_date`, `new_expiry_date`, `processed_by`, `processed_at`, `created_at`) VALUES
(1, 10, 3, 35.00, 'monthly', 'paid', 'http://localhost/webhost/payment.php?order=1&amount=35.00&token=119e755e6fd606bf9dee43d0451922b8', NULL, '2024-11-10', '2024-12-10', 1, '2025-11-09 07:30:21', '2025-11-09 07:29:54'),
(2, 11, 3, 35.00, 'monthly', 'paid', 'http://localhost/webhost/payment.php?order=2&amount=35.00&token=c5a659d4aca37b73a6baee1eca21509e', NULL, '2024-11-15', '2024-12-15', 1, '2025-11-09 07:31:16', '2025-11-09 07:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','active','expired') NOT NULL DEFAULT 'pending',
  `server_username` varchar(100) DEFAULT NULL,
  `server_password` varchar(255) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `user_id`, `plan_id`, `order_id`, `status`, `server_username`, `server_password`, `region`, `expiry_date`, `created_at`) VALUES
(1, 2, 3, 1, 'active', 'root', 'novascript2025V#', 'Asia - Singapore', '2025-12-09', '2025-11-08 20:04:23'),
(10, 3, 3, 12, 'active', 'vps_anudh_001', 'Secure@Pass2024!', 'Asia - Singapore', '2024-12-10', '2024-09-10 09:30:00'),
(11, 3, 3, 13, 'active', 'vps_anudh_002', 'Secure@Pass2024#', 'Europe - London', '2024-12-15', '2024-09-15 07:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'John Doe', 'user@example.com', '$2y$10$Vq8750YAw1.TJXv7jtemdeOEcdPHsEfw7QEKSFgR3NAFCqft4ugv.', '2025-11-08 20:03:02'),
(2, 'Tharindu Nipun', 'nipuntharindu2005@gmail.com', '$2y$10$FvG2oDh88/20/WmsgS1kHuJ4gjOKAAqCE1x5hgaoo/nk51n97mYya', '2025-11-08 20:03:57'),
(3, 'Anudh', 'anudhmadawala@gmail.com', '$2y$10$JBeIwYNazDj.rdJY2K8egeR1nXOPDMtqcVe6h3WrLBkskjj19/cNS', '2025-11-09 06:42:02');

-- --------------------------------------------------------

--
-- Table structure for table `vps_plans`
--

CREATE TABLE `vps_plans` (
  `plan_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `cpu` varchar(50) NOT NULL,
  `ram` varchar(50) NOT NULL,
  `storage` varchar(50) NOT NULL,
  `bandwidth` varchar(50) NOT NULL,
  `price_monthly` decimal(10,2) NOT NULL,
  `price_yearly` decimal(10,2) NOT NULL,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vps_plans`
--

INSERT INTO `vps_plans` (`plan_id`, `title`, `cpu`, `ram`, `storage`, `bandwidth`, `price_monthly`, `price_yearly`, `active`) VALUES
(1, 'Starter VPS', '2 vCPU', '4GB RAM', '50GB NVMe', '1TB', 5.00, 50.00, 1),
(2, 'Professional VPS', '4 vCPU', '8GB RAM', '80GB NVMe', '2TB', 15.00, 150.00, 1),
(3, 'Business VPS', '6 vCPU', '16GB RAM', '100GB NVMe', '4TB', 35.00, 350.00, 1),
(4, 'Enterprise VPS', '8 vCPU', '32GB RAM', '500GB NVMe', 'Unlimited', 65.00, 650.00, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`plan_id`,`billing_cycle`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_payment_status` (`payment_status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `idx_order_id` (`order_id`);

--
-- Indexes for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `renewal_id` (`renewal_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_payment_date` (`payment_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`payment_method_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `renewals`
--
ALTER TABLE `renewals`
  ADD PRIMARY KEY (`renewal_id`),
  ADD KEY `payment_method_id` (`payment_method_id`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `idx_service_id` (`service_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_payment_status` (`payment_status`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_expiry_date` (`expiry_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `vps_plans`
--
ALTER TABLE `vps_plans`
  ADD PRIMARY KEY (`plan_id`),
  ADD KEY `idx_active` (`active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payment_history`
--
ALTER TABLE `payment_history`
  MODIFY `payment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `payment_method_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `renewals`
--
ALTER TABLE `renewals`
  MODIFY `renewal_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vps_plans`
--
ALTER TABLE `vps_plans`
  MODIFY `plan_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `vps_plans` (`plan_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `vps_plans` (`plan_id`);

--
-- Constraints for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD CONSTRAINT `payment_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_history_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_history_ibfk_3` FOREIGN KEY (`renewal_id`) REFERENCES `renewals` (`renewal_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_history_ibfk_4` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE SET NULL;

--
-- Constraints for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `renewals`
--
ALTER TABLE `renewals`
  ADD CONSTRAINT `renewals_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `renewals_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `renewals_ibfk_3` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`payment_method_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `renewals_ibfk_4` FOREIGN KEY (`processed_by`) REFERENCES `admin` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `services_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `vps_plans` (`plan_id`),
  ADD CONSTRAINT `services_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
