-- ============================================================
-- Shri Kamachi Catering & Call Taxi — Admin Panel
-- MIGRATION for your LIVE database (shrikamachi_db)
--
-- Import this into shrikamachi_db in phpMyAdmin.
-- It does NOT touch your bookings table or its data.
-- It only:
--   1. adds the columns the admin LOGIN/PROFILE needs to admins
--   2. creates the `settings` table (company details)
--   3. creates the default admin login
-- ============================================================

-- ------------------------------------------------------------
-- 1. Extend admins (keep existing id/username/password/created_at)
-- ------------------------------------------------------------
ALTER TABLE `admins`
  ADD COLUMN `name`           VARCHAR(100) NOT NULL DEFAULT '' AFTER `password`,
  ADD COLUMN `email`          VARCHAR(100) NOT NULL DEFAULT '' AFTER `name`,
  ADD COLUMN `phone`          VARCHAR(20)  DEFAULT NULL AFTER `email`,
  ADD COLUMN `photo`          VARCHAR(255) DEFAULT NULL AFTER `phone`,
  ADD COLUMN `remember_token` VARCHAR(64)  DEFAULT NULL AFTER `photo`;

-- Backfill display name / email for any existing rows
UPDATE `admins`
   SET `name`  = IF(`name` = '', `username`, `name`),
       `email` = IF(`email` = '', CONCAT(`username`, '@shrikamachi.in'), `email`)
 WHERE 1;

-- ------------------------------------------------------------
-- 2. Default admin login (admin / admin123)
--    (auto-upgraded to bcrypt on first login)
-- ------------------------------------------------------------
INSERT IGNORE INTO `admins` (`username`, `password`, `name`, `email`)
VALUES ('admin', '0192023a7bbd73250516f069df18b500', 'Admin', 'admin@shrikamachi.in');

-- ------------------------------------------------------------
-- 3. settings table (company / bank / UPI details for the panel)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key`   VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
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
