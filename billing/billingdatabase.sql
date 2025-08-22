-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2024 at 08:14 AM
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
-- Database: `billingdatabase`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `totalAmount` (IN `billno` INT(9) UNSIGNED)   SELECT SUM(amount) FROM cart WHERE bill_no = billno$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `zipcode` int(6) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`zipcode`, `address`) VALUES
(1, 'lalitpur'),
(78, 'lalitpur'),
(122, 'boudha'),
(12345, 'ktm'),
(45612, 'lalitpur'),
(78945, 'lalitpur');

-- --------------------------------------------------------

--
-- Table structure for table `billing_counter`
--

CREATE TABLE `billing_counter` (
  `bill_no` int(9) NOT NULL,
  `customer_id` int(4) NOT NULL,
  `bdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing_counter`
--

INSERT INTO `billing_counter` (`bill_no`, `customer_id`, `bdate`) VALUES
(142, 2234, '2024-05-21 11:02:02'),
(143, 2237, '2024-05-21 11:03:56'),
(144, 2234, '2024-05-21 11:06:19'),
(145, 2239, '2024-05-21 11:07:14'),
(146, 2238, '2024-05-21 11:08:38');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(4) NOT NULL,
  `model_id` int(5) NOT NULL,
  `quantity` int(3) NOT NULL,
  `amount` int(8) NOT NULL,
  `bill_no` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `model_id`, `quantity`, `amount`, `bill_no`) VALUES
(145, 12131, 2, 1800000, 142),
(146, 12132, 1, 50, 142),
(147, 12132, 2, 100, 145),
(148, 12133, 2, 100, 145),
(149, 12134, 5, 100, 145),
(150, 12133, 10, 500, 146);

--
-- Triggers `cart`
--
DELIMITER $$
CREATE TRIGGER `amounts` BEFORE INSERT ON `cart` FOR EACH ROW BEGIN
UPDATE p_name,product
SET p_name.quantity=p_name.quantity-NEW.QUANTITY
WHERE NEW.MODEL_ID=product.model_id AND
product.name_id=p_name.name_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(4) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_no` bigint(10) NOT NULL,
  `zipcode` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `name`, `email`, `phone_no`, `zipcode`) VALUES
(2234, 'pema lama', 'pema@gmail.com', 9875462310, 12345),
(2237, 'renuka syangtan', 'syangtanrenuka45@gmail.com', 9765549229, 1),
(2238, 'mini', 'minini@gmail.com', 9875566552, 78),
(2239, 'sonu', 'sonu@gmail.com', 9875566552, 78);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(8) NOT NULL,
  `customer_id` int(4) NOT NULL,
  `pdate` datetime NOT NULL DEFAULT current_timestamp(),
  `amount` int(8) NOT NULL,
  `mode` varchar(255) NOT NULL,
  `bill_no` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `customer_id`, `pdate`, `amount`, `mode`, `bill_no`) VALUES
(39, 2237, '2024-05-21 11:04:54', 522, 'cash', 143),
(40, 2234, '2024-05-21 11:06:42', 1800050, 'cash', 142),
(41, 2239, '2024-05-21 11:07:52', 300, 'cash', 145),
(42, 2238, '2024-05-21 11:09:02', 500, 'online', 146);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `model_id` int(5) NOT NULL,
  `type` varchar(255) NOT NULL,
  `name_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`model_id`, `type`, `name_id`) VALUES
(12131, 'Laptop', 21),
(12132, 'Noddle', 22),
(12133, 'Noddle', 23),
(12134, 'Toothpaste', 24);

-- --------------------------------------------------------

--
-- Table structure for table `product_shelves`
--

CREATE TABLE `product_shelves` (
  `shelf_id` int(2) NOT NULL,
  `type` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_shelves`
--

INSERT INTO `product_shelves` (`shelf_id`, `type`, `category`) VALUES
(25, 'ladies', 'jeans'),
(26, 'red', 'korean'),
(29, 'jeans', 'girl'),
(31, 'Laptop', 'Electronics'),
(32, 'Noddle', 'Daily needs'),
(33, 'Toothpaste', 'Daily needs');

-- --------------------------------------------------------

--
-- Table structure for table `p_name`
--

CREATE TABLE `p_name` (
  `name_id` int(5) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(8) NOT NULL,
  `quantity` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `p_name`
--

INSERT INTO `p_name` (`name_id`, `name`, `price`, `quantity`) VALUES
(19, 'shirt', 1000, 6),
(20, 'Collgete', 50, 100),
(21, 'Dell', 900000, 18),
(22, 'Current', 50, 497),
(23, '2pm', 50, 688),
(24, 'collgate', 20, 95);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `name`) VALUES
(2, 'admin', 'admin', 'admin'),
(3, 'user', 'user', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`zipcode`),
  ADD UNIQUE KEY `zipcode` (`zipcode`);

--
-- Indexes for table `billing_counter`
--
ALTER TABLE `billing_counter`
  ADD PRIMARY KEY (`bill_no`),
  ADD UNIQUE KEY `bill_no` (`bill_no`),
  ADD KEY `fk_bcid` (`customer_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `fk_cbno` (`bill_no`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `fk_zipcode` (`zipcode`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_pbno` (`bill_no`),
  ADD KEY `fk_pcid` (`customer_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`model_id`),
  ADD KEY `fk_pnid` (`name_id`),
  ADD KEY `fk_ptype` (`type`);

--
-- Indexes for table `product_shelves`
--
ALTER TABLE `product_shelves`
  ADD PRIMARY KEY (`shelf_id`,`type`),
  ADD UNIQUE KEY `type` (`type`);

--
-- Indexes for table `p_name`
--
ALTER TABLE `p_name`
  ADD PRIMARY KEY (`name_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `billing_counter`
--
ALTER TABLE `billing_counter`
  MODIFY `bill_no` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2240;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `model_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12135;

--
-- AUTO_INCREMENT for table `product_shelves`
--
ALTER TABLE `product_shelves`
  MODIFY `shelf_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `p_name`
--
ALTER TABLE `p_name`
  MODIFY `name_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `billing_counter`
--
ALTER TABLE `billing_counter`
  ADD CONSTRAINT `fk_bcid` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cbno` FOREIGN KEY (`bill_no`) REFERENCES `billing_counter` (`bill_no`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `fk_zipcode` FOREIGN KEY (`zipcode`) REFERENCES `address` (`zipcode`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_pbno` FOREIGN KEY (`bill_no`) REFERENCES `billing_counter` (`bill_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pcid` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_pnid` FOREIGN KEY (`name_id`) REFERENCES `p_name` (`name_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ptype` FOREIGN KEY (`type`) REFERENCES `product_shelves` (`type`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
