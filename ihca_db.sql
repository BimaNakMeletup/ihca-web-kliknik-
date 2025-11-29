-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2025 at 12:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ihca_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `schedule_id` int NOT NULL,
  `sub_service_id` int NOT NULL,
  `booking_date` date NOT NULL,
  `status` enum('requested','confirmed','rejected','completed','cancelled','failed','pending_payment','paid') NOT NULL DEFAULT 'requested',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `price_paid` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `schedule_id`, `sub_service_id`, `booking_date`, `status`, `created_at`, `updated_at`, `price_paid`) VALUES
(301, 6, 202, 1, '2025-12-04', 'confirmed', NULL, '2025-11-28 10:31:49', 65000.00),
(302, 7, 202, 2, '2025-11-28', 'requested', NULL, NULL, 165000.00),
(303, 2, 205, 8, '2025-11-29', 'completed', NULL, '2025-11-28 15:52:18', 100000.00),
(305, 2, 202, 1, '2025-11-28', 'requested', '2025-11-28 09:50:12', '2025-11-28 09:50:12', 65000.00),
(307, 2, 218, 1, '2025-12-02', 'paid', '2025-11-28 11:27:48', '2025-11-29 01:46:12', 65000.00),
(308, 2, 221, 4, '2025-11-30', 'pending_payment', '2025-11-28 17:37:42', '2025-11-28 17:37:42', 10000.00);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'admin'),
(2, 'user'),
(3, 'trainer');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int NOT NULL,
  `trainer_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `max_capacity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `trainer_id`, `date`, `start_time`, `end_time`, `max_capacity`, `created_at`, `updated_at`) VALUES
(202, 3, '2025-12-04', '13:00:00', '14:30:00', 5, NULL, '2025-11-28 10:31:49'),
(205, 3, '2025-11-29', '13:00:00', '14:30:00', 4, '2025-11-28 10:12:35', '2025-11-28 10:12:35'),
(218, 4, '2025-12-02', '16:00:00', '17:30:00', 4, '2025-11-28 11:27:48', '2025-11-28 11:27:48'),
(219, 3, '2025-12-04', '09:00:00', '10:30:00', 4, '2025-11-28 17:21:30', '2025-11-28 17:21:30'),
(220, 3, '2025-12-04', '16:00:00', '17:30:00', 4, '2025-11-28 17:21:30', '2025-11-28 17:21:30'),
(221, 3, '2025-11-30', '09:00:00', '10:30:00', 4, '2025-11-28 17:37:38', '2025-11-28 17:37:38'),
(222, 3, '2025-11-30', '13:00:00', '14:30:00', 4, '2025-11-28 17:37:38', '2025-11-28 17:37:38'),
(223, 3, '2025-11-30', '16:00:00', '17:30:00', 4, '2025-11-28 17:37:38', '2025-11-28 17:37:38'),
(224, 4, '2025-12-02', '09:00:00', '10:30:00', 4, '2025-11-29 01:46:12', '2025-11-29 01:46:12'),
(225, 4, '2025-12-02', '13:00:00', '14:30:00', 4, '2025-11-29 01:46:12', '2025-11-29 01:46:12');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`) VALUES
(1, 'Treatment Baby'),
(2, 'Kids Treatment'),
(3, 'Mom Treatment'),
(4, 'Treatment Package (Mom)'),
(5, 'Newborn Package');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('gmOHsdvraZJtcsPiZw9UJlSefUZjOQIeiY4LVvwS', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZmU4TTBpRFZYR3BJUVFDQWM1MUhqRHZkb0hwMWl0a2xhM04xUTdYWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1764377561),
('vKG42C5mbCZIfDgdM19EDTUedV4tjcyEgbWLO4Cp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1V1alZkTmRrbldVcXNLOFNpbGdWdWRMS0xQYVk1bllVRTdRVGJEOCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764418088),
('xEoMyx3X5dm2fkiCkKaLqylMaG7WQwcYzjF7uH1L', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNU14MUVmbWo5NEtTUERxUktNbmt1NGQ3bVpNbkVEM0NEeTE2N05wdSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vYm9va2luZ3MiO3M6NToicm91dGUiO3M6MjA6ImFkbWluLmJvb2tpbmdzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1764405973);

-- --------------------------------------------------------

--
-- Table structure for table `sub_services`
--

CREATE TABLE `sub_services` (
  `id` int NOT NULL,
  `service_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `age_range` varchar(100) DEFAULT NULL,
  `package_duration` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_services`
--

INSERT INTO `sub_services` (`id`, `service_id`, `name`, `price`, `age_range`, `package_duration`) VALUES
(1, 1, 'Baby Massage', 65000.00, '0–12 bulan', NULL),
(2, 1, 'Baby Spa 2', 165000.00, NULL, NULL),
(3, 1, 'Paket Bapil Lengkap', 150000.00, NULL, NULL),
(4, 1, 'Gunting Kuku', 10000.00, NULL, NULL),
(5, 2, 'Kids Massage', 80000.00, '2–3 tahun', NULL),
(6, 2, 'Kids Spa', 135000.00, NULL, NULL),
(7, 2, 'Paket Bapil Hemat', 130000.00, NULL, NULL),
(8, 3, 'Pijat Laktasi', 100000.00, NULL, NULL),
(9, 3, 'Pregnancy Massage', 175000.00, NULL, NULL),
(10, 4, 'Paket Hemat', 920000.00, NULL, '7 Hari'),
(11, 5, 'Paket Lengkap', 860000.00, NULL, '14 Hari');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `role_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(1000) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin1', 'bima@gmail.com', '$2y$12$UfQ.gyVe3G3Hbp0MrmdKFe7qe1V/N.JLPSSE8edjIyOpOq3/Su7BS', '085878011316', '2025-11-27 06:36:53', '2025-11-27 06:36:53'),
(2, 2, 'user.bima', 'user@gmail.com', '$2y$12$8eSFKPfawVi3TEoyOgOFPeHk93SfEQNDgROa/2yiQTlGU7evvXD3W', '085878011316', '2025-11-27 06:38:53', '2025-11-27 10:07:18'),
(3, 3, 'rina', 'trainer1@gmail.com', '$2y$12$ub3jcOI1VKZIfgWIwF4OQuAKwoJOeTSIee7Dv4OPpbvAKVEZSNSxu', '12345678', '2025-11-27 09:39:38', '2025-11-27 17:58:59'),
(4, 3, 'ana', 'trainer2@gmail.com', '$2y$12$/wj4RTZHC3kCKL5nUvwRWOPSopw3.pcN7szK55hSezEfkFznDE0OO', '12345678', '2025-11-28 07:52:27', '2025-11-28 14:53:39'),
(5, 3, 'lani', 'trainer3@gmail.com', '$2y$12$ESN0f9r/NCOFAmzVTcr2.u1HHZVm.Tru/5Pt2XWONiVZ9/pVYqTZ6', '12345678', '2025-11-28 07:53:17', '2025-11-28 07:53:17'),
(6, 2, 'user.adnan', 'user2@gmail.com', '$2y$12$uc6vbk3JC0jUluJZRcgsf.Na59l4Q2cqO3qhHLqzoKVk/AsikIZYC', '12345678', '2025-11-28 08:40:16', '2025-11-28 08:40:16'),
(7, 2, 'user.adhi', 'user3@gmail.com', '$2y$12$GxFwrj.hWhVxJHaAxhts8.JYrw24msqTFZf/WnJX44Xg4mOpDdLy2', '12345678', '2025-11-28 08:40:45', '2025-11-28 08:40:45'),
(8, 2, 'nughraha', 'user4@gmail.com', '$2y$12$Y6GGveiRzcr2NYLOEryIBe9LB8baj6ZtF7t9j8mC0vQJBPG0fs7QO', '12345678', '2025-11-28 15:12:28', '2025-11-28 15:12:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bookings_user` (`user_id`),
  ADD KEY `fk_bookings_schedule` (`schedule_id`),
  ADD KEY `fk_bookings_subservice` (`sub_service_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_schedules_trainer` (`trainer_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_subservices_service` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=309;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sub_services`
--
ALTER TABLE `sub_services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bookings_subservice` FOREIGN KEY (`sub_service_id`) REFERENCES `sub_services` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `fk_schedules_trainer` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `sub_services`
--
ALTER TABLE `sub_services`
  ADD CONSTRAINT `fk_subservices_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
