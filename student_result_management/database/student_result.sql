-- phpMyAdmin SQL Dump
-- version 5.2.x
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: 2026-07-09 00:00:00
-- Server version: 8.0.35
-- PHP Version: 8.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `student_result_db`;
USE `student_result_db`;

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `matric_number` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `department` varchar(100) NOT NULL,
  `level` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matric_number` (`matric_number`),
  KEY `idx_department` (`department`),
  KEY `idx_level` (`level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `courses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `course_title` varchar(150) NOT NULL,
  `credit_unit` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_code` (`course_code`),
  KEY `idx_course_code` (`course_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `course_id` int NOT NULL,
  `score` int NOT NULL,
  `grade` varchar(2) NOT NULL,
  `grade_point` int NOT NULL,
  `quality_point` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_course` (`course_id`),
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`username`, `password_hash`) VALUES ('admin', '$2y$10$G7IiSNMQ5JG4aj0ATYLOMeAyDU5VrPo9zspl.3VG1t.lqb8J9xKnS');

INSERT INTO `students` (`matric_number`, `first_name`, `last_name`, `gender`, `department`, `level`, `date_of_birth`, `phone_number`, `email`) VALUES
('2024001', 'Amina', 'Ali', 'Female', 'Computer Science', '400', '2002-04-10', '08012345678', 'amina@example.com'),
('2024002', 'Blessing', 'Okafor', 'Female', 'Computer Science', '400', '2002-03-15', '08012345679', 'blessing@example.com'),
('2024003', 'Chinedu', 'Adebayo', 'Male', 'Computer Science', '400', '2001-06-21', '08012345680', 'chinedu@example.com'),
('2024004', 'Dami', 'Ife', 'Female', 'Information Technology', '300', '2003-01-12', '08012345681', 'dami@example.com'),
('2024005', 'Emeka', 'Nwosu', 'Male', 'Information Technology', '300', '2002-09-03', '08012345682', 'emeka@example.com'),
('2024006', 'Faith', 'Bello', 'Female', 'Software Engineering', '400', '2002-11-27', '08012345683', 'faith@example.com'),
('2024007', 'George', 'Musa', 'Male', 'Software Engineering', '400', '2001-08-16', '08012345684', 'george@example.com'),
('2024008', 'Hannah', 'Sule', 'Female', 'Cyber Security', '300', '2003-02-05', '08012345685', 'hannah@example.com'),
('2024009', 'Ibrahim', 'Yusuf', 'Male', 'Cyber Security', '300', '2002-05-20', '08012345686', 'ibrahim@example.com'),
('2024010', 'Joy', 'Okoli', 'Female', 'Computer Science', '200', '2004-07-18', '08012345687', 'joy@example.com'),
('2024011', 'Kelechi', 'Eze', 'Male', 'Computer Science', '200', '2004-10-02', '08012345688', 'kelechi@example.com'),
('2024012', 'Linda', 'Bassey', 'Female', 'Information Technology', '200', '2004-01-09', '08012345689', 'linda@example.com'),
('2024013', 'Musa', 'Garba', 'Male', 'Software Engineering', '300', '2003-04-14', '08012345690', 'musa@example.com'),
('2024014', 'Nneka', 'Oke', 'Female', 'Software Engineering', '300', '2002-12-28', '08012345691', 'nneka@example.com'),
('2024015', 'Olu', 'Akin', 'Male', 'Cyber Security', '400', '2001-11-11', '08012345692', 'olu@example.com'),
('2024016', 'Precious', 'Udo', 'Female', 'Computer Science', '100', '2005-03-19', '08012345693', 'precious@example.com'),
('2024017', 'Quincy', 'Akan', 'Male', 'Information Technology', '100', '2005-06-25', '08012345694', 'quincy@example.com'),
('2024018', 'Ruth', 'Fashola', 'Female', 'Software Engineering', '100', '2005-08-30', '08012345695', 'ruth@example.com'),
('2024019', 'Samuel', 'Tayo', 'Male', 'Cyber Security', '100', '2005-02-17', '08012345696', 'samuel@example.com'),
('2024020', 'Tina', 'Edo', 'Female', 'Computer Science', '200', '2004-09-24', '08012345697', 'tina@example.com');

INSERT INTO `courses` (`course_code`, `course_title`, `credit_unit`) VALUES
('CSC101', 'Introduction to Computing', 3),
('CSC102', 'Programming Fundamentals', 3),
('CSC201', 'Data Structures', 3),
('CSC202', 'Database Systems', 3),
('CSC301', 'Operating Systems', 3),
('CSC302', 'Software Engineering', 3),
('CSC401', 'Computer Networks', 3),
('CSC402', 'Artificial Intelligence', 3),
('MAT201', 'Discrete Mathematics', 2),
('STA301', 'Statistics for Computing', 2);

INSERT INTO `results` (`student_id`, `course_id`, `score`, `grade`, `grade_point`, `quality_point`) VALUES
(1, 1, 82, 'A', 5, 15),
(1, 2, 70, 'A', 5, 15),
(1, 3, 61, 'B', 4, 12),
(2, 1, 74, 'A', 5, 15),
(2, 4, 65, 'B', 4, 12),
(2, 5, 56, 'C', 3, 9),
(3, 2, 72, 'A', 5, 15),
(3, 6, 68, 'B', 4, 12),
(3, 7, 59, 'C', 3, 9),
(4, 3, 77, 'A', 5, 15),
(4, 4, 64, 'B', 4, 12),
(4, 8, 51, 'C', 3, 9),
(5, 5, 80, 'A', 5, 15),
(5, 9, 58, 'C', 3, 6),
(5, 10, 62, 'B', 4, 8),
(6, 1, 69, 'B', 4, 12),
(6, 2, 73, 'A', 5, 15),
(6, 3, 55, 'C', 3, 9),
(7, 4, 66, 'B', 4, 12),
(7, 5, 71, 'A', 5, 15),
(8, 6, 52, 'C', 3, 9),
(8, 7, 59, 'C', 3, 9),
(8, 8, 63, 'B', 4, 12),
(9, 9, 49, 'D', 2, 4),
(9, 10, 60, 'B', 4, 8),
(10, 1, 75, 'A', 5, 15),
(10, 2, 67, 'B', 4, 12),
(10, 3, 54, 'C', 3, 9);

COMMIT;
