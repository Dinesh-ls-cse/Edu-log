-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `edu_log`;
USE `edu_log`;

-- Create study_log table
CREATE TABLE IF NOT EXISTS `study_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject` varchar(100) NOT NULL,
  `topic` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `duration` decimal(5,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;