-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2026 at 10:50 AM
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
-- Database: `petshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `accessories`
--

CREATE TABLE `accessories` (
  `id` int(11) NOT NULL,
  `accessory_name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accessories`
--

INSERT INTO `accessories` (`id`, `accessory_name`, `category`, `price`, `description`) VALUES
(1, 'Dog Food', 'Food', 500.00, 'Healthy food for dogs'),
(2, 'Cat Food', 'Food', 450.00, 'Healthy food for cats'),
(3, 'Pet Collar', 'Accessories', 250.00, 'Comfortable pet collar'),
(4, 'Pet Bowl', 'Accessories', 300.00, 'Food and water bowl'),
(5, 'Pet Toy', 'Toys', 200.00, 'Fun toy for pets'),
(6, 'Pet Leash', 'Accessories', 350.00, 'Strong and comfortable leash for pets'),
(7, 'Pet Shampoo', 'Grooming', 280.00, 'Mild shampoo for pets'),
(8, 'Pet Brush', 'Grooming', 220.00, 'Soft brush for pet grooming'),
(9, 'Dog Bed', 'Beds', 1200.00, 'Comfortable sleeping bed for dogs'),
(10, 'Cat Scratcher', 'Toys', 650.00, 'Fun scratching toy for cats');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `type` varchar(50) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_reply` text DEFAULT NULL,
  `reply_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `admin_reply`, `reply_date`) VALUES
(1, 'malar', 'malar@gmail.com', '89029009', 'pet is beautiful', '2026-09-26 05:03:12', 'thankyou', '2026-09-26 21:02:02'),
(2, 'pon', 'pon@gmail.com', '8976709797', 'pet is beautiful', '2026-09-26 15:57:48', 'thank you', '2026-09-26 21:28:09');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `Coco` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_id` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `payment` varchar(50) NOT NULL,
  `status` varchar(30) DEFAULT 'Placed',
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_id`, `customer_name`, `phone`, `address`, `total_amount`, `payment_method`, `order_date`, `payment`, `status`, `total`) VALUES
(1, 5, '', 'priya', '89029009', '1 street', 25000.00, 'Card', '2026-09-26 09:12:07', '', 'Completed', 0.00),
(13, 4, 'PET80357', 'pon', '89029009', 'Thirunelveli', 1200.00, 'Cash on Delivery', '2026-09-26 20:46:56', '', 'Cancelled', 0.00),
(14, 4, 'PET79147', 'pon', '89029009', 'chennai', 11000.00, 'UPI', '2026-09-26 21:21:29', '', 'Pending', 0.00),
(15, 5, 'PET59780', 'priya', '89029009', 'Tirunelveli main road\r\n', 11000.00, 'UPI', '2026-09-27 07:38:54', '', 'Pending', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_type` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_tracking`
--

CREATE TABLE `order_tracking` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `tracking_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(30) DEFAULT 'Pending',
  `payment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `pet_name` varchar(100) NOT NULL,
  `breed` varchar(100) NOT NULL,
  `age` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `pet_name`, `breed`, `age`, `price`, `description`, `image`) VALUES
(2, 'Bruno', 'Labrador', '2 Years', 15000.00, 'Friendly and playful Labrador.', 'bruno.jpg'),
(3, 'Milo', 'Golden Retriever', '1 Year', 18000.00, 'Active and friendly Golden Retriever.', 'milo.jpg'),
(4, 'Tommy', 'German Shepherd', '3 Years', 20000.00, 'Smart and loyal German Shepherd.', 'tommy.jpg'),
(5, 'Kitty', 'Persian Cat', '1 Year', 12000.00, 'Cute and friendly Persian cat.', 'kitty.jpg'),
(6, 'Leo', 'Beagle', '2 Years', 10000.00, 'Playful and energetic Beagle.', 'leo.jpg'),
(7, 'Coco', 'Poodle', '2 Years', 16000.00, 'Friendly and intelligent Poodle.', 'coco.jpg'),
(8, 'Rocky', 'Rottweiler', '3 Years', 22000.00, 'Strong and well-trained Rottweiler.', 'rocky.jpg'),
(9, 'Luna', 'Siamese Cat', '1 Year', 11000.00, 'Calm and lovely Siamese cat.', 'luna.jpg'),
(11, 'sai', 'golden retriver', '1year', 50000.00, 'pet is beautiful', 'sai.jpg'),
(12, 'nobita', 'german', '1 years', 25000.00, 'pet is beautiful', 'nobita.jpg'),
(13, 'Misty', 'Siamese', '2 years', 40000.00, 'Calm and playful cat, easy to care for.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `passwoord` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `Name`, `email`, `passwoord`, `password`) VALUES
(1, '', 'admin@gmail.com', '', '12345'),
(2, 'malar', 'malr@gmail.com', '', '$2y$10$lDmVffKomSdNTAlJuhjDYer9VfNnmLvWoMxjWqc5g44tPWaWPRPdO'),
(3, 'malar', 'malar@gmail.com', '', '$2y$10$eOL30WqtEw7jgEkn45eS3OVz0fETyCU1q.VAbZfiNeuIRNdcpODa.'),
(4, 'pon', 'pon@gmail.com', '', '$2y$10$LI2QqApsiLVJeZc1OAPKYuIF3oAVDtMhXmMIIt.J4RQwSgMge0cTK'),
(5, 'priya', 'priya@gmail.com', '', '$2y$10$2MHyDavcr1SqFsttYnjoVu/v0KScvCpN5CptNtzVN2Z.i29DuRxri'),
(6, 'kavi', 'kavi@gmail.com', '', '$2y$10$MTducZgck8M3mhMeNMAM4Omp9jPAe4EuCaHTjKEK7vjDtM1uYpobu'),
(7, 'selvi', 'selvi@gmail.com', '', '$2y$10$olcZC0gQ2VomSYSNKCuNwOWYoYS0mN2XDxjwSXd5wqgaIQHg2Cjgq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accessories`
--
ALTER TABLE `accessories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_tracking`
--
ALTER TABLE `order_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accessories`
--
ALTER TABLE `accessories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_tracking`
--
ALTER TABLE `order_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_tracking`
--
ALTER TABLE `order_tracking`
  ADD CONSTRAINT `order_tracking_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
