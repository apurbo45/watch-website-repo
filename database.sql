-- Database Schema for Premium Watch E-Commerce Website

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--
-- Password is 'password123' hashed with BCRYPT
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('admin', 'admin@example.com', '$2y$10$rDXC8MQyHwsR5A3T7N963eZEBwP2WnDxySv6PbcBz.S9G5U9O9kdm', 'admin'),
('John Doe', 'john@example.com', '$2y$10$rDXC8MQyHwsR5A3T7N963eZEBwP2WnDxySv6PbcBz.S9G5U9O9kdm', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text,
  `category` enum('best_selling','best_series','trending') DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`name`, `brand`, `price`, `image`, `description`) VALUES
('Royal Oak Offshore', 'Audemars Piguet', 45000.00, 'assets/images/products/watch1.jpg', 'Selfwinding chronograph with date display and small seconds at 12 o\'clock.'),
('Speedmaster Moonwatch', 'Omega', 7500.00, 'assets/images/products/watch2.jpg', 'The Moonwatch is one of the most iconic timepieces in the world.'),
('Submariner Date', 'Rolex', 14000.00, 'assets/images/products/watch3.jpg', 'The reference among divers\' watches.'),
('Nautilus', 'Patek Philippe', 120000.00, 'assets/images/products/watch4.jpg', 'Epitomizing the elegant sports watch since 1976.'),
('Navitimer B01', 'Breitling', 9200.00, 'assets/images/products/watch5.jpg', 'The legendary pilot\'s watch.'),
('Carrera Heuer 02', 'TAG Heuer', 5800.00, 'assets/images/products/watch6.jpg', 'A classic racing chronograph.');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','shipped','delivered','cancelled') DEFAULT 'pending',
  `order_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
