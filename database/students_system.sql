-- Laravel Student Management System Database Dump
-- MySQL Compatible
-- Target Database: students_system

SET FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------------------------
-- Table structure for table `users` (Authentication Users)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Table structure for table `students`
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date NOT NULL,
  `course` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_student_id_unique` (`student_id`),
  UNIQUE KEY `students_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Dumping data for table `students` (Seed Data)
-- -------------------------------------------------------------
LOCK TABLES `students` WRITE;
INSERT INTO `students` (`id`, `student_id`, `name`, `email`, `phone`, `gender`, `dob`, `course`, `address`, `photo`, `created_at`, `updated_at`) VALUES
(1, 'STU-1001', 'Alice Johnson', 'alice.j@example.com', '9876543210', 'Female', '2004-05-12', 'B.Sc. Computer Science', '123 Pine Street, New York, NY', NULL, '2026-06-18 13:00:00', '2026-06-18 13:00:00'),
(2, 'STU-1002', 'Bob Smith', 'bob.s@example.com', '8765432109', 'Male', '2003-08-22', 'B.Tech Information Technology', '456 Oak Avenue, Boston, MA', NULL, '2026-06-20 13:00:00', '2026-06-20 13:00:00'),
(3, 'STU-1003', 'Charlie Brown', 'charlie.b@example.com', '7654321098', 'Male', '2004-11-03', 'B.Sc. Computer Science', '789 Maple Drive, Chicago, IL', NULL, '2026-06-22 13:00:00', '2026-06-22 13:00:00'),
(4, 'STU-1004', 'Diana Prince', 'diana.p@example.com', '6543210987', 'Female', '2003-04-15', 'B.BA Business Analytics', '101 Wonder Way, Los Angeles, CA', NULL, '2026-06-24 13:00:00', '2026-06-24 13:00:00'),
(5, 'STU-1005', 'Ethan Hunt', 'ethan.h@example.com', '5432109876', 'Male', '2002-09-09', 'B.Tech Information Technology', '222 Mission Lane, San Francisco, CA', NULL, '2026-06-25 13:00:00', '2026-06-25 13:00:00'),
(6, 'STU-1006', 'Fiona Gallagher', 'fiona.g@example.com', '4321098765', 'Female', '2003-12-25', 'B.BA Business Analytics', '333 South Side St, Chicago, IL', NULL, '2026-06-26 13:00:00', '2026-06-26 13:00:00'),
(7, 'STU-1007', 'George Clark', 'george.c@example.com', '3210987654', 'Male', '2004-02-18', 'B.Sc. Data Science', '444 Kings Road, Seattle, WA', NULL, '2026-06-27 13:00:00', '2026-06-27 13:00:00'),
(8, 'STU-1008', 'Hannah Baker', 'hannah.b@example.com', '2109876543', 'Female', '2005-01-30', 'B.Sc. Data Science', '555 Liberty Blvd, Crestmont, CA', NULL, '2026-06-28 13:00:00', '2026-06-28 13:00:00'),
(9, 'STU-1009', 'Ian Malcolm', 'ian.m@example.com', '1098765432', 'Male', '2001-07-11', 'B.Sc. Mathematics', '666 Chaos Theory Ave, Austin, TX', NULL, '2026-06-29 13:00:00', '2026-06-29 13:00:00'),
(10, 'STU-1010', 'Julia Roberts', 'julia.r@example.com', '9988776655', 'Female', '2003-10-28', 'B.A. English Literature', '777 Hollywood Blvd, Los Angeles, CA', NULL, '2026-06-30 08:00:00', '2026-06-30 08:00:00'),
(11, 'STU-1011', 'Kevin Hart', 'kevin.h@example.com', '8877665544', 'Male', '2004-07-06', 'B.A. English Literature', '888 Comedy Club Way, Philadelphia, PA', NULL, '2026-06-30 08:05:00', '2026-06-30 08:05:00'),
(12, 'STU-1012', 'Laura Croft', 'laura.c@example.com', '7766554433', 'Female', '2002-02-14', 'B.Sc. Archaeology', '999 Croft Manor, Surrey, UK', NULL, '2026-06-30 08:10:00', '2026-06-30 08:10:00');
UNLOCK TABLES;

-- -------------------------------------------------------------
-- Cache, Session, and Queue Jobs Tables (Reference Structure)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;
