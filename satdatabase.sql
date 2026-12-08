-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 03:38 AM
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
-- Database: `satdatabase`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminusers`
--

CREATE TABLE `adminusers` (
  `userid` int(10) UNSIGNED NOT NULL,
  `adminlevel` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminusers`
--

INSERT INTO `adminusers` (`userid`, `adminlevel`) VALUES
(3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categoryid` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categoryid`, `name`) VALUES
(10, 'Audio'),
(7, 'Computer Accessories'),
(12, 'Fridge'),
(2, 'Gaming'),
(9, 'Headset'),
(11, 'Household Appliance'),
(6, 'Keyboard'),
(1, 'Laptop'),
(8, 'Mouse'),
(14, 'Oven'),
(3, 'Professional'),
(4, 'Smartphone'),
(5, 'Tablet'),
(13, 'Vacuum Cleaner');

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `orderid` int(10) UNSIGNED NOT NULL,
  `productid` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL CHECK (`quantity` > 0),
  `priceatpurchase` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`orderid`, `productid`, `quantity`, `priceatpurchase`) VALUES
(1, 4, 1, 2299.00),
(1, 25, 3, 1999.00),
(2, 20, 1, 189.00),
(3, 25, 1, 1999.00),
(4, 25, 1, 1559.22),
(5, 1, 1, 1999.00),
(5, 26, 1, 649.00),
(6, 12, 1, 1181.00),
(7, 25, 1, 1999.00),
(7, 26, 1, 649.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderid` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `orderdate` datetime NOT NULL DEFAULT current_timestamp(),
  `paiddate` datetime DEFAULT NULL,
  `dispatchdate` datetime DEFAULT NULL,
  `deliverydate` datetime DEFAULT NULL,
  `cancelleddate` datetime DEFAULT NULL,
  `delivered` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderid`, `userid`, `orderdate`, `paiddate`, `dispatchdate`, `deliverydate`, `cancelleddate`, `delivered`) VALUES
(1, 1, '2026-11-01 00:41:35', '2026-11-01 00:41:35', '2026-11-01 01:19:44', '2026-11-01 01:19:49', NULL, 1),
(2, 1, '2026-11-01 00:51:49', '2026-11-01 00:51:49', '2026-11-01 22:01:11', NULL, NULL, 0),
(3, 3, '2026-11-01 02:05:57', '2026-11-01 02:05:57', NULL, NULL, NULL, 0),
(4, 3, '2026-11-01 02:07:47', '2026-11-01 02:07:47', NULL, NULL, NULL, 0),
(5, 5, '2026-11-01 23:29:34', '2026-11-01 23:29:34', '2026-11-01 23:31:31', '2026-11-01 23:31:40', NULL, 1),
(6, 1, '2026-11-02 09:37:58', '2026-11-02 09:37:58', '2026-11-02 09:47:17', NULL, NULL, 0),
(7, 7, '2026-11-02 09:51:13', '2026-11-02 09:51:13', '2026-11-02 09:51:43', '2026-11-02 09:51:47', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `productcategory`
--

CREATE TABLE `productcategory` (
  `productid` int(10) UNSIGNED NOT NULL,
  `categoryid` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productcategory`
--

INSERT INTO `productcategory` (`productid`, `categoryid`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 3),
(4, 1),
(4, 2),
(5, 1),
(5, 3),
(6, 1),
(6, 3),
(7, 1),
(7, 3),
(8, 4),
(9, 4),
(10, 4),
(10, 5),
(11, 5),
(12, 4),
(13, 4),
(14, 4),
(14, 5),
(15, 5),
(16, 5),
(17, 6),
(17, 7),
(18, 6),
(18, 7),
(19, 2),
(19, 7),
(19, 8),
(20, 2),
(20, 7),
(20, 8),
(21, 2),
(21, 7),
(21, 9),
(21, 10),
(22, 2),
(22, 7),
(22, 9),
(22, 10),
(23, 3),
(23, 7),
(23, 8),
(24, 11),
(24, 12),
(25, 11),
(25, 12),
(26, 11),
(26, 13),
(27, 11),
(27, 14);

-- --------------------------------------------------------

--
-- Table structure for table `productdetails`
--

CREATE TABLE `productdetails` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `msrp` decimal(10,2) NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `addeddate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productdetails`
--

INSERT INTO `productdetails` (`id`, `name`, `brand`, `msrp`, `description`, `addeddate`) VALUES
(1, 'Nitro V16', 'Acer', 1999.00, '16-inch gaming laptop with a high refresh rate display, dedicated graphics and a backlit keyboard for smooth gameplay.', '2026-01-10'),
(2, 'Predator Helios', 'Acer', 2599.00, 'High-performance gaming laptop with advanced cooling, powerful GPU and a fast display built for competitive play.', '2026-01-10'),
(3, 'Aspire 7', 'Acer', 1799.00, 'Versatile 15.6-inch laptop with a fast processor and long battery life, suited for office work and study.', '2026-01-12'),
(4, 'Legion 5', 'Lenovo', 2299.00, 'Gaming laptop with a 165Hz display, strong cooling and a full-size RGB keyboard.', '2026-01-15'),
(5, 'LOQ', 'Lenovo', 1699.00, 'Entry-level performance laptop that balances everyday productivity with light creative and gaming workloads.', '2026-01-15'),
(6, 'Macbook Pro', 'Apple', 3499.00, 'Pro-grade laptop with a Liquid Retina XDR display, powerful chip and all-day battery for demanding workflows.', '2026-02-01'),
(7, 'Macbook Air', 'Apple', 2199.00, 'Thin and light laptop with a silent fanless design and excellent battery life for everyday professional use.', '2026-02-01'),
(8, 'Iphone 18 Pro', 'Apple', 1899.00, 'Flagship smartphone with a pro camera system, ProMotion display and the latest Apple chip.', '2026-02-20'),
(9, 'Iphone 18 Pro Max', 'Apple', 2099.00, 'Largest iPhone with the longest battery life, a big ProMotion display and a pro-level triple camera.', '2026-02-20'),
(10, 'Iphone Duo', 'Apple', 2998.00, 'Foldable device that works as a smartphone and expands into a tablet-sized display for multitasking.', '2026-02-20'),
(11, 'Ipad Mini', 'Apple', 448.00, 'Compact 8.3-inch tablet that is easy to carry, ideal for reading, note-taking and media.', '2026-03-05'),
(12, 'Galaxy S26', 'Samsung', 1181.00, 'Android smartphone with a bright AMOLED display, versatile triple camera and fast charging.', '2026-03-10'),
(13, 'Galaxy S26 Ultra', 'Samsung', 1950.00, 'Top-tier Samsung smartphone with a built-in S Pen, 200MP camera and large AMOLED display.', '2026-03-10'),
(14, 'Galaxy Z Fold7', 'Samsung', 2010.00, 'Foldable smartphone that opens into a tablet-sized screen, with a slim body and multitasking support.', '2026-03-10'),
(15, 'Galaxy Tab S12', 'Samsung', 1228.00, '11-inch AMOLED tablet with S Pen support, suitable for drawing, streaming and light productivity.', '2026-03-15'),
(16, 'Galaxy Tab S12 Ultra', 'Samsung', 1898.00, '14.6-inch AMOLED tablet with a laptop-like experience, S Pen included and a powerful processor.', '2026-03-15'),
(17, 'Q1', 'Keychron', 120.00, 'Compact 75% mechanical keyboard with a full aluminium body, hot-swappable switches and wireless connectivity.', '2026-04-01'),
(18, 'K1', 'Keychron', 100.00, 'Slim low-profile wireless mechanical keyboard with RGB backlight and Bluetooth multi-device support.', '2026-04-01'),
(19, 'Viper V4 Pro', 'Razer', 180.00, 'Ultra-lightweight wireless esports mouse with a high-precision optical sensor and fast response time.', '2026-04-10'),
(20, 'G Pro X2 Superstrike', 'Logitech', 189.00, 'Wireless gaming mouse with haptic-feedback switches and a lightweight design for competitive gaming.', '2026-04-10'),
(21, 'Kraken', 'Razer', 150.00, 'Wired gaming headset with 7.1 surround sound, cooling ear cushions and a retractable noise-cancelling microphone.', '2026-04-15'),
(22, 'Cloud III S', 'Steelseries', 120.00, 'Lightweight wireless gaming headset with a comfortable memory-foam fit and a clear detachable microphone.', '2026-04-15'),
(23, 'MX Master 4', 'Logitech', 140.00, 'Ergonomic wireless mouse with a precision scroll wheel, customizable buttons and multi-device pairing for productivity.', '2026-04-20'),
(24, 'Multi Door Fridge', 'Samsung', 3099.00, 'Large multi-door refrigerator with a flexible compartment, digital inverter compressor and twin cooling.', '2026-05-01'),
(25, '2 Door Fridge', 'Samsung', 1999.00, 'Energy-efficient top-freezer refrigerator with no-frost technology and adjustable shelves.', '2026-05-01'),
(26, 'V12 Origin', 'Dyson', 649.00, 'Lightweight cordless vacuum cleaner with strong suction, a HEPA filtration system and up to 60 minutes of runtime.', '2026-05-10'),
(27, 'Built-in Oven', 'Bosch', 5199.00, 'Stainless steel built-in oven with multiple cooking modes, a self-cleaning function and a touch control display.', '2026-05-10');

-- --------------------------------------------------------

--
-- Table structure for table `saleprices`
--

CREATE TABLE `saleprices` (
  `productid` int(10) UNSIGNED NOT NULL,
  `discountpercentage` decimal(5,2) DEFAULT NULL,
  `salestartdate` date NOT NULL,
  `saleenddate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saleprices`
--

INSERT INTO `saleprices` (`productid`, `discountpercentage`, `salestartdate`, `saleenddate`) VALUES
(3, 10.00, '2026-11-02', '2026-11-03'),
(10, 15.00, '2026-11-01', '2026-11-01'),
(10, 20.00, '2026-11-02', '2026-11-03');

-- --------------------------------------------------------

--
-- Table structure for table `shoppingcart`
--

CREATE TABLE `shoppingcart` (
  `userid` int(10) UNSIGNED NOT NULL,
  `productid` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL CHECK (`quantity` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shoppingcart`
--

INSERT INTO `shoppingcart` (`userid`, `productid`, `quantity`) VALUES
(2, 25, 1),
(3, 3, 1),
(3, 25, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userid` int(10) UNSIGNED NOT NULL,
  `useremail` varchar(255) NOT NULL,
  `userpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `useremail`, `userpassword`) VALUES
(1, 'hello@gmail.com', '$2y$10$PtF7tcf.7zHEymEGvd.o6eaO8jqhhl3w2tlHGIQ7w4pxoY2IsW52q'),
(2, 'something@email.com', '$2y$10$A5nPrQ8RycEP00hY0PjuPORzpTgWkn1Y6KN.VJKpI7GJpAoVD4R1m'),
(3, 'admin@sats.com', '$2y$10$7QR0bkFLoQtIC4RBDS8WnukrE/82fyfxe60wXfleB2PzcmbxRE5sG'),
(4, 'newuser@email.com', '$2y$10$wgTu3/PsSdy7AIYG19YPwOUk8X6u6YdAO4UhTd82Ob2WBrOAa6WuS'),
(5, 'newuser@gmail.com', '$2y$10$dJOSiRrwnihqNZqZ7OfH3OVSfziytpwSpaA9BMkuxKCRtCsrXq.Wm'),
(6, 'user@gmail', '$2y$10$8WrHjKVG39EVcN.HhWdcO.OiaUhmaAfJIP0u5sgzPYxqIlCkKrjMa'),
(7, 'a@bmmmm', '$2y$10$S9eNTAfGRtPcebYc3iJHZOQxedRuXrUvi5Ghc3NV8AXvAjwrTKT7K'),
(8, 'popo@email.com', '$2y$10$.2L/ABy9JIYVvCy8bsZ31epiVp6boMVG3f3CJvAypzo4V9zEVfItq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminusers`
--
ALTER TABLE `adminusers`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categoryid`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`orderid`,`productid`),
  ADD KEY `productid` (`productid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `productcategory`
--
ALTER TABLE `productcategory`
  ADD PRIMARY KEY (`productid`,`categoryid`),
  ADD KEY `categoryid` (`categoryid`);

--
-- Indexes for table `productdetails`
--
ALTER TABLE `productdetails`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `saleprices`
--
ALTER TABLE `saleprices`
  ADD PRIMARY KEY (`productid`,`salestartdate`);

--
-- Indexes for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD PRIMARY KEY (`userid`,`productid`),
  ADD KEY `productid` (`productid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `useremail` (`useremail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categoryid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `productdetails`
--
ALTER TABLE `productdetails`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adminusers`
--
ALTER TABLE `adminusers`
  ADD CONSTRAINT `adminusers_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`) ON DELETE CASCADE;

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`orderid`) REFERENCES `orders` (`orderid`),
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`productid`) REFERENCES `productdetails` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`);

--
-- Constraints for table `productcategory`
--
ALTER TABLE `productcategory`
  ADD CONSTRAINT `productcategory_ibfk_1` FOREIGN KEY (`productid`) REFERENCES `productdetails` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `productcategory_ibfk_2` FOREIGN KEY (`categoryid`) REFERENCES `categories` (`categoryid`) ON DELETE CASCADE;

--
-- Constraints for table `saleprices`
--
ALTER TABLE `saleprices`
  ADD CONSTRAINT `saleprices_ibfk_1` FOREIGN KEY (`productid`) REFERENCES `productdetails` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shoppingcart`
--
ALTER TABLE `shoppingcart`
  ADD CONSTRAINT `shoppingcart_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`) ON DELETE CASCADE,
  ADD CONSTRAINT `shoppingcart_ibfk_2` FOREIGN KEY (`productid`) REFERENCES `productdetails` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
