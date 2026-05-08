CREATE DATABASE IF NOT EXISTS web_ruou CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_ruou;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT 0,
  `is_promo` tinyint(1) DEFAULT 0,
  `is_recommended` tinyint(1) DEFAULT 0,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
);

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('mới','đang giao','đã giao','đã hủy') DEFAULT 'mới',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
);

CREATE TABLE `slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('chưa liên hệ','đã liên hệ') DEFAULT 'chưa liên hệ',
  PRIMARY KEY (`id`)
);

-- Dữ liệu mẫu
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin', 'admin@gmail.com', '123456', 'admin'),
('Khach', 'khach@gmail.com', '123456', 'customer');

INSERT INTO `categories` (`name`) VALUES ('Vang Đỏ'), ('Vang Trắng'), ('Champagne');

INSERT INTO `products` (`category_id`, `name`, `price`, `sale_price`, `image`, `is_new`, `is_promo`, `is_recommended`) VALUES
(1, 'Rượu Vang Đỏ Pháp', 1500000, 1200000, 'https://images.unsplash.com/photo-1584916201218-f4242ceb4809?w=500', 1, 1, 1),
(2, 'Rượu Vang Trắng Ý', 800000, NULL, 'https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?w=500', 0, 0, 1),
(3, 'Champagne Cao Cấp', 2500000, 2000000, 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?w=500', 1, 1, 0);
