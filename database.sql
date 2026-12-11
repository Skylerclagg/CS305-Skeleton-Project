-- database.sql
-- Creates the user_auth database, the users table, and one test user.
-- Import this in phpMyAdmin (Import tab) or paste it into the SQL tab.
--
-- Test login:  username = student   password = CS305pass!
-- The password is stored ONLY as a bcrypt hash made with PHP's password_hash().

CREATE DATABASE IF NOT EXISTS `user_auth`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `user_auth`;

CREATE TABLE IF NOT EXISTS `users` (
  `id`            INT          NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`, `password_hash`) VALUES
('student', '$2y$10$8WNuGHm84aWe9ZSEqN3BsOxpRUikxF6uBFpco6wOJCbo/MdeT/TFm');
