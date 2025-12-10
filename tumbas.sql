-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Des 2024 pada 02.11
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tumbas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `id_product` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `carts`
--

INSERT INTO `carts` (`id`, `user`, `id_product`, `quantity`) VALUES
(6, 2, 4, 2),
(7, 3, 5, 1),
(10, 3, 10, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_message` text NOT NULL,
  `bot_response` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `item_id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` bigint(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `vendor` varchar(255) NOT NULL,
  `amount_available` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `discount`, `vendor`, `amount_available`) VALUES
(2, 'Gaming Keyboard', 'Mechanical keyboard with customizable RGB lighting.', 500000, 'images/gaming_keyboard.jpg', 10.00, 'Vendor B', 50),
(3, 'HD Monitor', '27-inch Full HD monitor with HDMI and DisplayPort.', 2000000, 'images/hd_monitor.jpg', 15.00, 'Vendor C', 30),
(4, 'Bluetooth Headphones', 'Noise-cancelling headphones with long battery life.', 120000, 'images/bluetooth_headphones.jpg', 20.00, 'Vendor D', 60),
(5, 'Laptop Stand', 'Adjustable laptop stand for ergonomic use.', 11111, 'uploads/laptop_stand.jpg', 0.00, 'Vendor E', 66),
(6, 'USB-C Hub', 'Multi-port USB-C hub for connecting multiple devices.', 75000, 'images/usb_c_hub.jpg', 0.00, 'Vendor C', 40),
(7, 'Portable Charger', 'High-capacity portable charger for smartphones.', 35000, 'images/portable_charger.jpg', 5.00, 'Vendor A', 90),
(8, 'Webcam', '1080p HD webcam for video calls and streaming.', 200000, 'images/webcam.jpg', 10.00, 'Vendor B', 25),
(9, 'Smartwatch', 'Fitness tracker and smartwatch with various features.', 450000, 'images/smartwatch.jpg', 15.00, 'Vendor E', 15),
(10, 'Laptop Backpack', 'Stylish and durable backpack for laptops.', 70000, 'images/laptop_backpack.jpg', 0.00, 'Vendor B', 45);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` enum('Pria','Wanita','Lainnya') NOT NULL,
  `birth_date` date DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `password`, `email`, `password_hash`, `store_name`, `phone`, `gender`, `birth_date`, `profile_picture`) VALUES
(3, 'aaa', 'Markus H.', '321', 'aaa@gmail.com', '$2y$10$J8oQ04D9LrM2mdPnGT7ZOuWfxprzPFVR5owsm/oLy3YwLVa.ApOve', 'Vendor A', '000', '', '2000-12-12', 'uploads/674ce02b83dd3-Nomor 1.png'),
(4, 'bbb', 'Jason', '321', 'bbb@gmail.com', '$2y$10$jJud4Dl4cMMuu.YrkjaCue27/w4FgYzDp6Bzuy/z1snRNVzS1pUxu', 'Vendor B', '001', '', '2005-10-11', NULL),
(5, 'ccc', 'Popo', 'ccc', 'ccc@gmail.com', '$2y$10$tpKlE5lfUP9u5nu1UCjNr.u0nI5wb1Wo8W9vjRqJBwstv0gsc0NXC', 'Vendor C', '002', 'Pria', '2004-05-25', NULL),
(6, 'Anjas', 'Ana', 'anjas', 'anjas@gmail.com', '$2y$10$7a5Uzr/feqywyUuybXNfRuceA6NRrpsRqTU7VjJTfr.VW244a7d02', 'Vendor D', '0001', '', '2222-01-22', NULL),
(7, 'Markus', 'Markus', 'markus', 'markusjamil@gmail.com', '$2y$10$vj6sQ0xlhsLy8.GAGpF.SejU6/i3DUZhIGZV4ddrHYkzjNiO/gDJK', 'Vendor E', '', 'Pria', NULL, NULL),
(8, '123123', '321321', '123123', '321321', '$2y$10$AK0JNetpj6aGnIjGUMZ70u7vHzMF1u8uC0/jQQPQlrdIvstxdCU1C', '', '', '', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_name` (`store_name`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
