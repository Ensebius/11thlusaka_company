-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 10, 2026 at 06:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `11thlusaka`
--

-- --------------------------------------------------------

--
-- Table structure for table `boys`
--

CREATE TABLE `boys` (
  `boy_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `date_of_birth` date NOT NULL,
  `section` enum('Anchor','Junior','Company','Senior') NOT NULL,
  `date_joined` date NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `address` varchar(255) DEFAULT NULL,
  `parent_guardian` varchar(100) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrolments`
--

CREATE TABLE `enrolments` (
  `enrolments_id` int(11) NOT NULL,
  `officer_id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `enroment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `event_type` enum('Meeting','Camp','Competition','Service','Parade','Training','Social','Other') NOT NULL,
  `section` enum('All','Anchor','Junior','Company','Senior','Officers') NOT NULL DEFAULT 'All',
  `organizer` varchar(100) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `registration_required` tinyint(1) NOT NULL DEFAULT 0,
  `registration_deadline` date DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `payment_details` text DEFAULT NULL,
  `items_to_bring` text DEFAULT NULL,
  `status` enum('Upcoming','Ongoing','Completed','Cancelled','Postponed') NOT NULL DEFAULT 'Upcoming',
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `location`, `event_type`, `section`, `organizer`, `contact_person`, `contact_phone`, `contact_email`, `max_participants`, `registration_required`, `registration_deadline`, `cost`, `payment_details`, `items_to_bring`, `status`, `featured`, `image`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Annual Camp 2025', 'Join us for our annual camping trip with activities including hiking, team building, and outdoor skills training.', '2025-07-09', '08:00:00', '17:00:00', 'Lusaka National Park', 'Camp', 'All', 'Camp Committee', 'Captain James Mwanza', '+260 97 1234567', 'james.mwanza@11thlbb.org.zm', 100, 1, '2025-04-09', 150.00, 'Payment can be made to the treasurer or via mobile money to +260 97 1234567', 'Sleeping bag, water bottle, hat, sunscreen, Bible, notebook, pen, personal toiletries', 'Upcoming', 1, NULL, NULL, '2025-06-12 06:24:02', '2025-06-12 06:37:29'),
(2, 'football', 'football with 54th Lusaka', '2025-08-24', '10:00:00', '17:01:00', 'chimutanga', 'Social', 'All', 'enu', 'rrrrr', '+260977990375', 'enockschanda@gmail.com', 41, 0, '2025-06-19', 0.21, 'dddddd', 'dddddd', 'Upcoming', 0, NULL, 48, '2025-06-12 06:53:39', '2025-06-12 06:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `officer_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `rank` enum('Lt','WO','PO') NOT NULL,
  `date_of_joining` datetime NOT NULL,
  `address` varchar(100) NOT NULL,
  `section` enum('company','junior','anchor') NOT NULL,
  `enrolled` enum('YES','NO') NOT NULL,
  `year_enrolled` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`officer_id`, `first_name`, `last_name`, `rank`, `date_of_joining`, `address`, `section`, `enrolled`, `year_enrolled`, `created_at`) VALUES
(1, 'Enock', 'Chanda', 'Lt', '1990-02-12 00:00:00', 'SOS', 'company', 'NO', '2025-02-16 00:00:00', '2025-02-13 13:16:12'),
(11, 'Reuben', 'Banda', 'Lt', '2025-02-13 00:00:00', 'George', 'company', 'YES', '0000-00-00 00:00:00', '2025-02-28 00:08:16'),
(12, 'Reuben', 'Banda1', 'Lt', '2025-02-13 00:00:00', 'George', 'company', 'YES', '0000-00-00 00:00:00', '2025-02-28 00:22:22'),
(13, 'Reuben', 'Banda3', 'Lt', '2025-02-22 00:00:00', 'George', 'company', 'YES', '0000-00-00 00:00:00', '2025-02-28 00:28:01'),
(14, 'Reuben', 'Banda3', 'Lt', '2025-03-12 00:00:00', 'George', 'company', 'YES', '2025-03-15 00:00:00', '2025-03-05 07:02:10'),
(15, 'Lyton', 'Kabwe', 'Lt', '2025-03-09 00:00:00', 'George', 'company', 'YES', '2025-03-06 00:00:00', '2025-03-05 07:19:33');

-- --------------------------------------------------------

--
-- Table structure for table `officer_courses`
--

CREATE TABLE `officer_courses` (
  `id` int(11) NOT NULL,
  `officer_id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `date_enrolled` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `officer_courses`
--

INSERT INTO `officer_courses` (`id`, `officer_id`, `course_name`, `date_enrolled`) VALUES
(1, 1, 'Basic I', '2009-01-01'),
(2, 1, 'Basic II', '2010-01-01'),
(4, 11, 'leadership Course', '2025-02-28'),
(5, 12, 'Basic I', '2025-02-28'),
(6, 13, 'Basic I', '2025-02-12'),
(7, 13, 'Basic II Company section', '2025-02-19'),
(8, 13, 'Basic II junior section', '2025-02-26'),
(9, 14, 'Basic I', '2025-03-05'),
(10, 15, 'Leadership Course', '2025-03-18');

-- --------------------------------------------------------

--
-- Table structure for table `officer_pictures`
--

CREATE TABLE `officer_pictures` (
  `id` int(11) NOT NULL,
  `officer_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `officer_pictures`
--

INSERT INTO `officer_pictures` (`id`, `officer_id`, `image`) VALUES
(0, 1, 'uploads/enock.jpg'),
(3, 11, 'uploads/reuben_banda.jpg'),
(4, 12, 'uploads/67c1723e31dfe.jpg'),
(5, 13, 'uploads/67c1739119fc6.jpg'),
(6, 14, 'uploads/67c867725eb6f.png'),
(7, 15, 'uploads/67c86b85747a0.png');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `token_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patrons`
--

CREATE TABLE `patrons` (
  `patrons_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `date_of_joining` datetime NOT NULL,
  `address` varchar(100) NOT NULL,
  `section` enum('company','junior','anchor') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `potential_officers`
--

CREATE TABLE `potential_officers` (
  `po_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `date_of_joining` datetime NOT NULL,
  `address` varchar(100) NOT NULL,
  `section` enum('company','junior','anchor') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) NOT NULL,
  `svc_no` varchar(11) NOT NULL,
  `rank` varchar(20) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `unit` varchar(30) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(40) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `svc_no`, `rank`, `first_name`, `last_name`, `unit`, `contact`, `email`, `username`, `password`, `user_type`) VALUES
(45, '1', 'Lt', 'Enock', 'Chanda', 'mt Eugenia', '2147483647', 'enockschanda@gmail.com', 'admin2', '$2y$10$1FCCvYPAGuPRLBGuD4H6qO06lsnDg32Qk.qqAM1UxmJeLhlxSESAq', 'admin'),
(47, '936764', 'Sgt', 'luseuuu', 'Nauluta', 'ZAF Lusaka', '98779', 'enockschand@gmail.com', 'luse', '$2y$10$9wveI4NCCz4P3cuKBUVlH.4Vkwjos.rk27x96KokNk4wX7RCeKok2', 'standard'),
(48, '935768', 'Copral', 'Enock', 'Chanda', 'ZAF Lusaka', '977990375', 'enockscda@gmail.com', 'Ensebius', '$2y$10$0FHmmdQpeiA0EPHdC.kiie.qtzIkJ79ButvKSxqjRqVwWBaXXlDX.', 'admin'),
(49, '9112656', 'Major', 'onokkkkk', 'Sota', 'ZAF Lusaka', '9877', 'naulutal92@gmail.com', 'lulu', '$2y$10$.weGGaFbTv7/vGjuzOGqdeSCsMa5G6uP9DuH7NqppSlB8NEN6t3m6', 'standard');

-- --------------------------------------------------------

--
-- Table structure for table `warrant_officers`
--

CREATE TABLE `warrant_officers` (
  `wo_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `date_of_joining` datetime NOT NULL,
  `address` varchar(100) NOT NULL,
  `section` enum('company','junior','anchor') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boys`
--
ALTER TABLE `boys`
  ADD PRIMARY KEY (`boy_id`);

--
-- Indexes for table `enrolments`
--
ALTER TABLE `enrolments`
  ADD PRIMARY KEY (`enrolments_id`),
  ADD KEY `enrolments_ibfk_1` (`officer_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`officer_id`);

--
-- Indexes for table `officer_courses`
--
ALTER TABLE `officer_courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `officer_id` (`officer_id`);

--
-- Indexes for table `officer_pictures`
--
ALTER TABLE `officer_pictures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `officer_id` (`officer_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patrons`
--
ALTER TABLE `patrons`
  ADD PRIMARY KEY (`patrons_id`);

--
-- Indexes for table `potential_officers`
--
ALTER TABLE `potential_officers`
  ADD PRIMARY KEY (`po_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `svc_no` (`svc_no`);

--
-- Indexes for table `warrant_officers`
--
ALTER TABLE `warrant_officers`
  ADD PRIMARY KEY (`wo_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enrolments`
--
ALTER TABLE `enrolments`
  MODIFY `enrolments_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `officer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `officer_courses`
--
ALTER TABLE `officer_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `officer_pictures`
--
ALTER TABLE `officer_pictures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `token_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrolments`
--
ALTER TABLE `enrolments`
  ADD CONSTRAINT `enrolments_ibfk_1` FOREIGN KEY (`officer_id`) REFERENCES `officers` (`officer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `password_reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
