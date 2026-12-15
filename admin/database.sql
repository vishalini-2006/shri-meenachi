-- ============================================================
-- Shri Kamachi Catering & Call Taxi - Admin Panel
-- Database: shri_kamachi_admin
-- Import this file using phpMyAdmin or the MySQL CLI.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `shri_kamachi_admin`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `shri_kamachi_admin`;

-- ------------------------------------------------------------
-- Table: admins (login users)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `username`       VARCHAR(50)  NOT NULL UNIQUE,
  `password`       VARCHAR(255) NOT NULL,
  `name`           VARCHAR(100) NOT NULL,
  `email`          VARCHAR(100) NOT NULL,
  `phone`          VARCHAR(20)  DEFAULT NULL,
  `photo`          VARCHAR(255) DEFAULT NULL,
  `remember_token` VARCHAR(64)  DEFAULT NULL,
  `created_at`     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default login: admin / admin123
-- The login code auto-upgrades this hash to bcrypt on first successful login.
INSERT INTO `admins` (`username`, `password`, `name`, `email`, `phone`)
VALUES ('admin', '0192023a7bbd73250516f069df18b500', 'Admin', 'admin@shrikamachi.in', '9876543210');

-- ------------------------------------------------------------
-- Table: bookings
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name`  VARCHAR(100) NOT NULL,
  `phone`          VARCHAR(20)  NOT NULL,
  `email`          VARCHAR(100) DEFAULT NULL,
  `service`        ENUM('taxi','catering') NOT NULL DEFAULT 'taxi',
  `pickup_location` VARCHAR(255) DEFAULT NULL,
  `drop_location`  VARCHAR(255) DEFAULT NULL,
  `vehicle_type`   VARCHAR(50)  DEFAULT NULL,
  `event_type`     VARCHAR(100) DEFAULT NULL,
  `guests`         INT          DEFAULT NULL,
  `package`        VARCHAR(150) DEFAULT NULL,
  `bank_name`      VARCHAR(100) DEFAULT NULL,
  `account_number` VARCHAR(50)  DEFAULT NULL,
  `ifsc`           VARCHAR(20)  DEFAULT NULL,
  `upi`            VARCHAR(100) DEFAULT NULL,
  `amount`         DECIMAL(10,2) DEFAULT 0.00,
  `booking_date`   DATE         NOT NULL,
  `status`         ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes`          TEXT,
  `created_at`     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_service`  (`service`),
  KEY `idx_status`   (`status`),
  KEY `idx_date`     (`booking_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table: settings (company details etc.)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key`   VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('company_name',       'Shri Kamachi Catering & Call Taxi'),
('company_tagline',    'Event Catering & 24/7 Call Taxi Services'),
('phone_catering',     '+91 98765 43210'),
('phone_taxi',         '+91 98765 43211'),
('email',              'hello@shrikamachi.in'),
('address',            'No. 24, Big Bazaar Street, Madurai, Tamil Nadu - 625001'),
('bank_name',          'State Bank of India'),
('account_name',       'SHRI KAMACHI CATERING & TAXI SERVICES'),
('account_number',     ''),
('ifsc',               ''),
('upi',                '');

-- ------------------------------------------------------------
-- Sample booking data (for demo, optional)
-- ------------------------------------------------------------
INSERT INTO `bookings`
(`customer_name`, `phone`, `email`, `service`, `pickup_location`, `drop_location`,
 `vehicle_type`, `event_type`, `guests`, `package`, `bank_name`, `account_number`,
 `ifsc`, `upi`, `amount`, `booking_date`, `status`, `notes`)
VALUES
('Kumar Raja',    '9884512345', 'kumar@gmail.com',    'taxi',     'Madurai Junction',       'Airport',            'Sedan',        NULL, NULL, NULL,      'State Bank of India', '1234567890123', 'SBIN0001234', 'kumar@oksbi',    1800.00, CURDATE(),      'confirmed', 'Airport pickup'),
('Priya Selvam',  '9843012345', 'priya@gmail.com',    'catering', NULL, NULL,               NULL,                 'Wedding',     250,  'Deluxe Package',    'Canara Bank',        '9876543210987', 'CNRB0009876', 'priya@okhdfc',  45000.00, CURDATE(),      'pending',   'Need live counters'),
('Arun Prakash',  '9952012345', 'arun@gmail.com',     'taxi',     'Periyar Bus Stand',      'Theni',              'Innova',       NULL, NULL, NULL,      'Indian Bank',        '4567890123456', 'IDIB0004567', 'arun@okaxis',   2500.00, CURDATE(),      'pending',   'Outstation trip'),
('Divya Bharathi','9789012345', 'divya@gmail.com',    'catering', NULL, NULL,               NULL,                 'House Warming', 150,  'Standard Package',  'State Bank of India', '3216549870123', 'SBIN0003216', 'divya@oksbi',   22000.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'completed', ''),
('Suresh Kumar',  '9000012345', 'suresh@gmail.com',   'taxi',     'Madurai',                'Chennai',            'Sedan',        NULL, NULL, NULL,      NULL, NULL, NULL, 'suresh@okhdfc', 6000.00, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'completed', 'Round trip'),
('Lakshmi',       '9444012345', 'lakshmi@gmail.com',  'catering', NULL, NULL,               NULL,                 'Birthday',      80,  'Basic Package',     'Axis Bank',          '7890123456789', 'UTIB0007890', 'lakshmi@okaxis', 12000.00, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'cancelled', 'Client cancelled');
