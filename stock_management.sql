-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2025 at 10:02 PM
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
-- Database: `stock_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'ช่วงล่าง'),
(2, 'เกียร์'),
(3, 'เครื่อง'),
(4, 'ระบบเเอร์');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `created_at` date DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `purchase_price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `brand`, `model`, `image_url`, `category_id`, `price`, `stock_quantity`, `created_at`, `updated_at`, `purchase_price`) VALUES
(19, 'ปีกนกล่าง', 'TOYOTA', 'ALTIS', '../uploads/Altis ปีกนกล่างTRW 6750.jpg', 1, 4800.00, 11, '2025-01-17', '2025-01-17 10:00:08', 4000.00),
(20, 'ลูกหมากเเร็ค', 'TOYOTA', 'ALTIS', '../uploads/Altisลูกหมากเเร็ค1090.jpg', 1, 1080.00, 9, '2025-01-17', '2025-01-17 10:07:52', 900.00),
(21, 'ลูกปืนล้อหลัง', 'TOYOTA', 'VIGO', '../uploads/ลูกปืนล้อหลัง toyota vigo 700.jpg', 1, 720.00, 10, '2025-01-17', '2025-01-17 09:35:04', 600.00),
(22, 'ลูกปืนล้อหน้า', 'TOYOTA', 'VIGO', '../uploads/ลูกปืืนล้อหน้า toyota vigo Champ 1000.jpg', 1, 1080.00, 5, '2025-01-17', '2025-01-17 09:35:41', 900.00),
(23, 'คอมเพรสเซอร์เเอร์', 'HONDA', 'CIVIC', '../uploads/คอมเพรสเซอร์เเอร์ 2,600.jpg', 4, 3000.00, 5, '2025-01-17', '2025-01-17 09:46:47', 2500.00),
(24, 'เครื่อง', 'NISSAN', 'NAVARA', '../uploads/เครื่อง 5,590.jpg', 3, 6000.00, 5, '2025-01-17', '2025-01-17 09:48:06', 5000.00),
(25, 'หัวเทียน', 'HONDA', 'CITY', '../uploads/หัวเทียน 220.jpg', 1, 240.00, 20, '2025-01-17', '2025-01-17 09:49:20', 200.00),
(26, 'เกียร์ธรรมดา', 'HONDA', 'CITY', '../uploads/เกียร์ธรรมดา 4,900.jpg', 2, 4800.00, 15, '2025-01-17', '2025-01-17 09:50:24', 4000.00),
(27, 'เกียร์ออโต้', 'HONDA', 'CIVIC', '../uploads/เกียร์ออโต้ 5,500.jpg', 2, 6000.00, 14, '2025-01-17', '2025-01-17 10:08:53', 5000.00),
(28, 'เกียร์ออโต้', 'NISSAN', 'NAVARA', '../uploads/เกียร์ออโต้ 5,500.jpg', 2, 6000.00, 1, '2025-01-17', '2025-01-17 09:52:22', 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `supplier_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price_per_unit` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `purchase_date` date DEFAULT current_timestamp(),
  `remark` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`purchase_id`, `product_id`, `supplier_name`, `quantity`, `price_per_unit`, `total_price`, `purchase_date`, `remark`) VALUES
(19, 15, NULL, 20, 2000.00, 40000.00, '2024-12-11', 'สั่งสินค้าใหม่'),
(20, 1, NULL, 20, 2000.00, 40000.00, '2024-12-12', 'สั่งสินค้าเพิ่ม'),
(23, 2, NULL, 90, 500.00, 45000.00, '2025-01-01', 'สั่งสินค้าเพิ่ม'),
(24, 3, NULL, 6, 900.00, 5400.00, '2024-12-18', 'สั่งสินค้าเพิ่ม'),
(28, 18, NULL, 12, 222.00, 2664.00, '2025-01-11', 'สั่งสินค้าใหม่'),
(29, 19, NULL, 10, 4000.00, 40000.00, '2025-01-05', 'สั่งสินค้าใหม่'),
(30, 20, NULL, 10, 900.00, 9000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(31, 21, NULL, 10, 600.00, 6000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(32, 22, NULL, 5, 900.00, 4500.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(33, 23, NULL, 5, 2500.00, 12500.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(34, 24, NULL, 5, 5000.00, 25000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(35, 25, NULL, 20, 200.00, 4000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(36, 26, NULL, 15, 4000.00, 60000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(37, 27, NULL, 15, 5000.00, 75000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(38, 28, NULL, 1, 5000.00, 5000.00, '2025-01-17', 'สั่งสินค้าใหม่'),
(39, 19, NULL, 4, 4000.00, 16000.00, '2025-01-18', 'สั่งสินค้าเพิ่ม');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `sell_price_per_unit` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `remark` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `product_id`, `customer_name`, `quantity`, `sell_price_per_unit`, `total_price`, `sale_date`, `remark`) VALUES
(9, 1, 'อบต.บ้านคำ', 2, 16800.00, 33600.00, '2025-01-09 00:00:00', ''),
(10, 4, 'อบต.บ้านคำ', 8, 9900.00, 79200.00, '2025-01-15 00:00:00', ''),
(11, 2, 'อูก้าๆ', 1, 600.00, 600.00, '2024-12-18 00:00:00', ''),
(12, 19, 'ฟารีด้า', 3, 4800.00, 14400.00, '2025-01-21 00:00:00', ''),
(13, 20, 'อามีน', 1, 1080.00, 1080.00, '2025-01-18 00:00:00', ''),
(14, 27, 'อามีน', 1, 6000.00, 6000.00, '2025-01-18 00:00:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `slip`
--

CREATE TABLE `slip` (
  `slip_id` int(11) NOT NULL,
  `customer_name_slip` varchar(255) NOT NULL,
  `slip_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slip`
--

INSERT INTO `slip` (`slip_id`, `customer_name_slip`, `slip_date`) VALUES
(59, 'อบต.บ้านคำ', '2025-01-16 22:52:35'),
(60, 'อบต.บ้านคำ', '2025-01-16 23:13:56'),
(61, 'อูก้าๆ', '2025-01-16 23:15:20'),
(62, 'ฟารีด้า', '2025-01-17 18:00:50'),
(63, 'ฟารีด้า', '2025-01-17 18:05:49'),
(64, 'อามีน', '2025-01-17 18:09:45'),
(65, 'ฟารีด้า', '2025-01-17 18:27:39'),
(66, 'ฟารีด้า', '2025-01-17 20:22:07'),
(67, 'ฟารีด้า', '2025-01-17 20:24:24'),
(68, 'ฟารีด้า', '2025-01-17 20:52:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `slip`
--
ALTER TABLE `slip`
  ADD PRIMARY KEY (`slip_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `slip`
--
ALTER TABLE `slip`
  MODIFY `slip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
