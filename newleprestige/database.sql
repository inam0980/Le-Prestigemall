-- Le Prestige Mall - Complete Database Schema
-- Updated: 2025-10-25
-- Fixes all slug issues and ensures compatibility

-- Create database (adjust name for your environment)
CREATE DATABASE IF NOT EXISTS `leprestige_mall` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `leprestige_mall`;

SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables if they exist (safe import)
DROP TABLE IF EXISTS `admin_messages`;
DROP TABLE IF EXISTS `offers`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `admin_users`;
DROP TABLE IF EXISTS `admin_users`;
DROP TABLE IF EXISTS `admin_messages`;

SET FOREIGN_KEY_CHECKS = 1;

-- Enhanced Admin users table (for multiple admin management)
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) UNIQUE DEFAULT NULL,
  `full_name` VARCHAR(100) DEFAULT NULL,
  `role` ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
  `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
  `last_login` DATETIME DEFAULT NULL,
  `login_attempts` INT DEFAULT 0,
  `created_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert default admin users
INSERT INTO `admin_users` (`username`, `password`, `email`, `full_name`, `role`, `status`) VALUES
('admin', '$2y$10$3yZgKMQuijixEKCWQQBGgOk1lVPTkGOQvHuhM6jn8TdBiAOpMBFYS', 'admin@leprestigemall.com', 'Super Administrator', 'super_admin', 'active'),
('manager', '$2y$10$3yZgKMQuijixEKCWQQBGgOk1lVPTkGOQvHuhM6jn8TdBiAOpMBFYS', 'manager@leprestigemall.com', 'Mall Manager', 'admin', 'active');

-- Admin messages table (for contact form)
CREATE TABLE IF NOT EXISTS `admin_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(255) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Database: leprestige_mall
-- Users table (from config.php)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `email_verified` TINYINT(1) DEFAULT 0,
  `status` ENUM('active','inactive','suspended') DEFAULT 'active',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Stores table (used by admin/stores.php, dashboard.php, categories queries)
CREATE TABLE IF NOT EXISTS `stores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `category` VARCHAR(100) DEFAULT NULL,
  `floor` VARCHAR(50) DEFAULT NULL,
  `unit_number` VARCHAR(50) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `slug` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Add unique constraint for slug (allows NULL values)
ALTER TABLE `stores` ADD UNIQUE KEY `unique_slug` (`slug`);

-- Categories table (admin/categories.php)
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `icon` VARCHAR(100) DEFAULT NULL,
  `store_count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Events table (admin/events.php, events.php)
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `event_date` DATE NOT NULL,
  `start_time` TIME DEFAULT NULL,
  `end_time` TIME DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `category` ENUM('sale','promotion','entertainment','seasonal','special','workshop') DEFAULT 'promotion',
  `status` ENUM('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `max_participants` INT DEFAULT NULL,
  `registration_required` TINYINT(1) DEFAULT 0,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Offers table (admin/offers.php)
CREATE TABLE IF NOT EXISTS `offers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `discount_percentage` INT DEFAULT NULL,
  `valid_from` DATE DEFAULT NULL,
  `valid_until` DATE DEFAULT NULL,
  -- Some code uses store_name (varchar) and other parts reference store_id via dashboard.php
  -- We'll include both to cover usage and add a FK to stores(id) when store_id is present
  `store_name` VARCHAR(255) DEFAULT NULL,
  `store_id` INT DEFAULT NULL,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (`store_id`),
  CONSTRAINT `offers_store_fk` FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Gallery table (admin/gallery.php)
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `image_url` VARCHAR(500) NOT NULL,
  `category` VARCHAR(100) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



-- Optional: add a basic index for lookups used in code
CREATE INDEX IF NOT EXISTS `idx_stores_category` ON `stores` (`category`(50));
CREATE INDEX IF NOT EXISTS `idx_events_date` ON `events` (`event_date`);
CREATE INDEX IF NOT EXISTS `idx_offers_valid_until` ON `offers` (`valid_until`);

-- Sample seed data used by PHP code (admin scripts insert sample data when empty)
-- Insert categories (from categories.php sample list)
INSERT INTO `categories` (`name`, `description`, `icon`)
VALUES
  ('Fashion', 'Clothing, shoes, and accessories', 'fas fa-tshirt'),
  ('Electronics', 'Technology and gadgets', 'fas fa-mobile-alt'),
  ('Food & Dining', 'Restaurants and cafes', 'fas fa-utensils'),
  ('Beauty & Health', 'Cosmetics and wellness', 'fas fa-heart'),
  ('Home & Living', 'Furniture and decoration', 'fas fa-home'),
  ('Sports & Recreation', 'Sports equipment and activities', 'fas fa-dumbbell');

-- Insert sample stores (from admin/stores.php sample list)
INSERT INTO `stores` (`name`, `description`, `category`, `floor`, `phone`, `website`, `image`, `slug`, `status`)
VALUES
  ('Zara', 'International fashion retailer offering trendy clothing for men, women and children', 'Fashion & Clothing', 'Ground Floor', '+966 2 606 7733', 'https://zara.com', 'stores/zara_logo.svg', 'zara', 'active'),
  ('H&M', 'Fashion and quality at the best price', 'Fashion & Clothing', 'Ground Floor', '+966 2 606 7822', 'https://hm.com', 'stores/hm_logo.svg', 'h-m', 'active'),
  ('Starbucks', 'Premium coffee and light refreshments', 'Cafés & Beverages', 'Second Floor', '+966 2 606 7800', 'https://starbucks.com', 'stores/starbucks_logo.svg', 'starbucks', 'active'),
  ('Carrefour', 'Hypermarket with groceries and household items', 'Retail & Groceries', 'Ground Floor', '+966 2 606 7855', 'https://carrefour.com', 'stores/carrefour_logo.svg', 'carrefour', 'active');

-- Insert sample events (from admin/events.php)
INSERT INTO `events` (`title`, `description`, `event_date`, `start_time`, `end_time`, `location`, `category`, `status`)
VALUES
  ('Fashion Week Sale', 'Exclusive discounts on all fashion brands throughout the mall', '2025-11-15', '10:00:00', '22:00:00', 'All Fashion Stores', 'sale', 'upcoming'),
  ('Kids Play Zone Opening', 'Grand opening of our new interactive kids play zone with special activities', '2025-11-20', '14:00:00', '18:00:00', 'Level 2, Kids Zone', 'special', 'upcoming'),
  ('Holiday Light Festival', 'Spectacular light display and festive decorations throughout the mall', '2025-12-01', '18:00:00', '22:00:00', 'Main Atrium', 'seasonal', 'upcoming');

-- Insert sample offers (from admin/offers.php sample_offers)
INSERT INTO `offers` (`title`, `description`, `discount_percentage`, `valid_from`, `valid_until`, `store_name`, `image_url`, `status`)
VALUES
  ('Summer Sale Extravaganza', 'Massive discounts on summer collection! Limited time offer.', 50, '2025-10-01', '2025-10-31', 'Luxury Fashion Boutique', '', 'active'),
  ('Tech Week Special', 'Latest gadgets at unbeatable prices during our tech week.', 30, '2025-10-15', '2025-10-30', 'Apple Premium Store', '', 'active');

-- Insert sample gallery entries
INSERT INTO `gallery` (`title`, `description`, `image_url`, `category`)
VALUES
  ('Mall Entrance', 'Main entrance with signature arch', 'gallery/entrance.jpg', 'Facilities'),
  ('Holiday Decorations', 'Festive lights and decorations', 'gallery/holiday.jpg', 'Events');

-- Done
