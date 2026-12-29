-- OM Trip and Travels Database Schema
-- Charset: utf8mb4_unicode_ci
-- Engine: InnoDB

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- For local CLI creation (leave commented for Hostinger phpMyAdmin where database is already selected):
-- CREATE DATABASE IF NOT EXISTS `omtrip_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `omtrip_db`;

-- admins table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin','staff') NOT NULL DEFAULT 'staff',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME NULL,
  `remember_token` VARCHAR(100) NULL,
  `password_reset_token` VARCHAR(100) NULL,
  `password_reset_expires` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- settings table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(100) UNIQUE NOT NULL,
  `value` TEXT NULL,
  `type` ENUM('text','textarea','image','boolean','json') NOT NULL DEFAULT 'text',
  `group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `label` VARCHAR(150) NOT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- vehicle_categories table
CREATE TABLE IF NOT EXISTS `vehicle_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) UNIQUE NOT NULL,
  `description` TEXT NULL,
  `icon` VARCHAR(100) NULL,
  `image` VARCHAR(255) NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- vehicles table
CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) UNIQUE NOT NULL,
  `short_description` VARCHAR(500) NULL,
  `description` LONGTEXT NULL,
  `seats` TINYINT UNSIGNED NOT NULL DEFAULT 4,
  `luggage_capacity` VARCHAR(50) NULL,
  `has_ac` TINYINT(1) NOT NULL DEFAULT 1,
  `features` JSON NULL COMMENT 'Array of feature strings',
  `ideal_for` JSON NULL COMMENT 'Array of use-case strings',
  `starting_price` DECIMAL(10,2) NULL COMMENT 'NULL means On Request',
  `price_note` VARCHAR(255) NULL,
  `primary_image` VARCHAR(255) NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `og_image` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_vehicles_category` FOREIGN KEY (`category_id`) REFERENCES `vehicle_categories`(`id`) ON DELETE RESTRICT,
  INDEX `idx_vehicles_category` (`category_id`),
  INDEX `idx_vehicles_featured` (`is_featured`),
  INDEX `idx_vehicles_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- vehicle_images table
CREATE TABLE IF NOT EXISTS `vehicle_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `vehicle_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_vehicle_images_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
  INDEX `idx_vehicle_images_vehicle` (`vehicle_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- tour_packages table
CREATE TABLE IF NOT EXISTS `tour_packages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) UNIQUE NOT NULL,
  `short_description` VARCHAR(500) NULL,
  `description` LONGTEXT NULL,
  `itinerary` LONGTEXT NULL,
  `inclusions` TEXT NULL,
  `exclusions` TEXT NULL,
  `duration_days` TINYINT UNSIGNED NULL,
  `duration_nights` TINYINT UNSIGNED NULL,
  `route` VARCHAR(500) NULL,
  `origin` VARCHAR(100) NULL DEFAULT 'Indore',
  `destination` VARCHAR(100) NULL,
  `starting_price` DECIMAL(10,2) NULL,
  `price_note` VARCHAR(255) NULL,
  `primary_image` VARCHAR(255) NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `og_image` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_packages_featured` (`is_featured`),
  INDEX `idx_packages_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- package_vehicles pivot table
CREATE TABLE IF NOT EXISTS `package_vehicles` (
  `package_id` INT UNSIGNED NOT NULL,
  `vehicle_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`package_id`, `vehicle_id`),
  CONSTRAINT `fk_pv_package` FOREIGN KEY (`package_id`) REFERENCES `tour_packages`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pv_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- blog_categories table
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) UNIQUE NOT NULL,
  `description` VARCHAR(500) NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- blog_posts table
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NULL,
  `author_id` INT UNSIGNED NULL,
  `title` VARCHAR(300) NOT NULL,
  `slug` VARCHAR(320) UNIQUE NOT NULL,
  `excerpt` VARCHAR(500) NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(255) NULL,
  `og_image` VARCHAR(255) NULL,
  `status` ENUM('draft','scheduled','published') NOT NULL DEFAULT 'draft',
  `published_at` DATETIME NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_posts_category` FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_posts_author` FOREIGN KEY (`author_id`) REFERENCES `admins`(`id`) ON DELETE SET NULL,
  INDEX `idx_posts_status` (`status`),
  INDEX `idx_posts_published` (`published_at`),
  INDEX `idx_posts_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- blog_tags table
CREATE TABLE IF NOT EXISTS `blog_tags` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(100) UNIQUE NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- blog_post_tags pivot
CREATE TABLE IF NOT EXISTS `blog_post_tags` (
  `post_id` INT UNSIGNED NOT NULL,
  `tag_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`post_id`, `tag_id`),
  CONSTRAINT `fk_pt_post` FOREIGN KEY (`post_id`) REFERENCES `blog_posts`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pt_tag` FOREIGN KEY (`tag_id`) REFERENCES `blog_tags`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- testimonials table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `designation` VARCHAR(150) NULL,
  `location` VARCHAR(100) NULL,
  `photo` VARCHAR(255) NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `review` TEXT NOT NULL,
  `vehicle_booked` VARCHAR(150) NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- gallery_items table
CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) NULL,
  `category` VARCHAR(80) NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- faqs table
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `category` VARCHAR(80) NULL DEFAULT 'General',
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- banners table
CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NULL,
  `subtitle` VARCHAR(500) NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `mobile_image_path` VARCHAR(255) NULL,
  `cta_text` VARCHAR(80) NULL,
  `cta_url` VARCHAR(500) NULL,
  `cta_type` ENUM('call','whatsapp','link','none') NOT NULL DEFAULT 'link',
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- enquiries table
CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `type` ENUM('contact','booking') NOT NULL DEFAULT 'contact',
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) NULL,
  `pickup_location` VARCHAR(300) NULL,
  `drop_location` VARCHAR(300) NULL,
  `travel_date` DATE NULL,
  `return_date` DATE NULL,
  `passengers` TINYINT UNSIGNED NULL,
  `vehicle_id` INT UNSIGNED NULL,
  `package_id` INT UNSIGNED NULL,
  `message` TEXT NULL,
  `status` ENUM('new','contacted','followup','confirmed','closed','spam') NOT NULL DEFAULT 'new',
  `source_page` VARCHAR(500) NULL,
  `ip` VARCHAR(45) NULL,
  `user_agent` VARCHAR(500) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_enquiries_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_enquiries_package` FOREIGN KEY (`package_id`) REFERENCES `tour_packages`(`id`) ON DELETE SET NULL,
  INDEX `idx_enquiries_status` (`status`),
  INDEX `idx_enquiries_type` (`type`),
  INDEX `idx_enquiries_created` (`created_at`),
  INDEX `idx_enquiries_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- enquiry_notes table
CREATE TABLE IF NOT EXISTS `enquiry_notes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `enquiry_id` INT UNSIGNED NOT NULL,
  `admin_id` INT UNSIGNED NOT NULL,
  `note` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notes_enquiry` FOREIGN KEY (`enquiry_id`) REFERENCES `enquiries`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notes_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE CASCADE,
  INDEX `idx_notes_enquiry` (`enquiry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- click_logs table
CREATE TABLE IF NOT EXISTS `click_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `type` ENUM('call','whatsapp') NOT NULL,
  `vehicle_id` INT UNSIGNED NULL,
  `package_id` INT UNSIGNED NULL,
  `page` VARCHAR(500) NULL,
  `ip` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_clicks_type` (`type`),
  INDEX `idx_clicks_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- activity_logs table
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `admin_id` INT UNSIGNED NULL,
  `action` VARCHAR(200) NOT NULL,
  `entity_type` VARCHAR(80) NULL,
  `entity_id` INT UNSIGNED NULL,
  `description` TEXT NULL,
  `ip` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_activity_admin` (`admin_id`),
  INDEX `idx_activity_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- login_attempts table
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `ip` VARCHAR(45) NOT NULL,
  `email` VARCHAR(150) NULL,
  `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `locked_until` DATETIME NULL,
  `last_attempt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_login_ip` (`ip`),
  INDEX `idx_login_locked` (`locked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- pages_seo table
CREATE TABLE IF NOT EXISTS `pages_seo` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `page_key` VARCHAR(100) UNIQUE NOT NULL,
  `title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `canonical` VARCHAR(500) NULL,
  `og_title` VARCHAR(255) NULL,
  `og_description` VARCHAR(500) NULL,
  `og_image` VARCHAR(255) NULL,
  `schema_json` LONGTEXT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- package_images table
CREATE TABLE IF NOT EXISTS `package_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `package_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) NULL,
  `sort_order` SMALLINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_pkg_images_package` FOREIGN KEY (`package_id`) REFERENCES `tour_packages`(`id`) ON DELETE CASCADE,
  INDEX `idx_pkg_images_package` (`package_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================================
-- OM Trip and Travels — MySQL Seed Data (synced from live SQLite DB)
-- Generated: 2026-12-29 09:40:19
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Table: admins (1 rows)
TRUNCATE TABLE `admins`;
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `is_active`, `last_login`, `remember_token`, `password_reset_token`, `password_reset_expires`, `created_at`, `updated_at`) VALUES (1, 'Super Admin', 'admin@omtripandtravels.com', '$2y$12$BSXWpKNJ0zYys74uNbVFpOmaZN/MruVQ//im7elYD3HYVj7GJifDu', 'super_admin', 1, '2026-11-24 15:21:01', NULL, NULL, NULL, '2026-11-05 10:26:09', '2026-11-05 10:26:09');

-- Table: settings (17 rows)
TRUNCATE TABLE `settings`;
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (1, 'business_name', 'OM Trip and Travels', 'text', 'general', 'Business Name', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (2, 'tagline', 'Tempo Traveller • Urbania • SUV • Car Rental for Group Travel', 'text', 'general', 'Tagline', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (3, 'phone', '+91 99269 00522', 'text', 'general', 'Primary Phone Number', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (4, 'whatsapp_number', '919926900522', 'text', 'general', 'WhatsApp Number', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (5, 'email', 'info@omtripandtravels.com', 'text', 'general', 'Email Address', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (6, 'address', '123, Scheme 54, Vijay Nagar, Indore, Madhya Pradesh - 452010', 'textarea', 'general', 'Full Address', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (7, 'city', 'Indore', 'text', 'general', 'City', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (8, 'state', 'Madhya Pradesh', 'text', 'general', 'State', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (9, 'pincode', '452010', 'text', 'general', 'Pincode', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (10, 'working_hours', 'Mon – Sun, 6:00 AM – 10:00 PM', 'text', 'general', 'Working Hours', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (11, 'logo', '/assets/images/logo.png', 'image', 'general', 'Logo', '2026-11-05 10:26:09');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (12, 'favicon', '/assets/images/favicon.png', 'image', 'general', 'Favicon', '2026-11-05 10:26:10');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (13, 'footer_about', 'OM Trip and Travels is Indore\'s leading group travel specialist. Providing Force Urbania, Luxury Tempo Travellers, Innova Crysta & Fortuner for pilgrimages, weddings, and corporate tours.', 'textarea', 'general', 'Footer About Text', '2026-11-05 10:26:10');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (14, 'wa_message_vehicle', 'Hello OM Trip and Travels, I am interested in booking {vehicle_name}. Page: {page_url}', 'textarea', 'whatsapp', 'WhatsApp Message - Vehicle', '2026-11-05 10:26:10');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (15, 'wa_message_package', 'Hello OM Trip and Travels, I want to enquire about the {package_name} package. Page: {page_url}', 'textarea', 'whatsapp', 'WhatsApp Message - Package', '2026-11-05 10:26:10');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (16, 'wa_message_general', 'Hello OM Trip and Travels, I would like to enquire about your vehicles in Indore. Page: {page_url}', 'textarea', 'whatsapp', 'WhatsApp Message - General', '2026-11-05 10:26:10');
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (17, 'phone_secondary', '+91 98262 58844', 'text', 'general', 'Secondary Phone Number', '2026-12-29 09:40:18');

-- Table: vehicle_categories (5 rows)
TRUNCATE TABLE `vehicle_categories`;
INSERT INTO `vehicle_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'Urbania', 'urbania', 'Force Urbania luxury vans with executive captain seats.', 'bi-minecart-loaded', NULL, 1, 1, '2026-11-05 10:26:10');
INSERT INTO `vehicle_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Tempo Traveller', 'tempo-traveller', '12, 14, and 17 seater luxury tempo travellers.', 'bi-truck-front', NULL, 2, 1, '2026-11-05 10:26:10');
INSERT INTO `vehicle_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'SUV', 'suv', 'Toyota Fortuner, Innova Crysta, and Innova Hycross.', 'bi-car-front-fill', NULL, 3, 1, '2026-11-05 10:26:10');
INSERT INTO `vehicle_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Sedan', 'sedan', 'Comfortable AC sedans for airport & city transfers.', 'bi-car-front', NULL, 4, 1, '2026-11-05 10:26:10');
INSERT INTO `vehicle_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `sort_order`, `is_active`, `created_at`) VALUES (5, 'Others', 'others', 'Buses and coaches for large wedding delegations.', 'bi-bus-front', NULL, 5, 1, '2026-11-05 10:26:10');

-- Table: vehicles (8 rows)
TRUNCATE TABLE `vehicles`;
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (1, 1, 'Force Urbania', 'force-urbania', 'Next-gen 17-seater Force Urbania with individual AC vents, USB charging sockets, and silent European-style cabin.', '<p>The Force Urbania is Indore\'s most demanded luxury group transport van. Designed with world-class safety, individual AC vents, USB charging sockets at each seat, and silent cabin acoustics for long outstation journeys.</p>', 17, '15-18 Suitcases + Boot Space', 1, '[\"17 Reclining Seats\",\"Individual AC Vents\",\"Spacious Legroom\",\"USB Charging\",\"Music System\",\"LED Ambient Lighting\"]', '[\"Family Trips\",\"Corporate Tours\",\"Weddings\",\"Pilgrimage\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/urbania.png', 1, 1, 1, 'Force Urbania 17 Seater on Rent in Indore | OM Trip and Travels', 'Book luxury 17-seater white Force Urbania on rent in Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Rajasthan & corporate tours.', '/assets/images/vehicles/urbania.png', '2026-11-05 10:26:10', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (2, 2, 'Tempo Traveller (12 / 17 Seater)', 'tempo-traveller', 'Classic 12 to 17 seater AC Force Traveller N with pushback seating and high-roof cabin for MP & Rajasthan tours.', '<p>Our Force Tempo Travellers are meticulously maintained and sanitized. Featuring pushback executive seats, separate luggage compartment, charging points, and entertainment screen.</p>', 17, '12-16 Bags + Carrier', 1, '[\"12 \\/ 17 Seats\",\"Dual AC\",\"Pushback Seats\",\"Luggage Space\",\"Music System\"]', '[\"Group Tours\",\"School\\/College Trips\",\"Religious Yatra\",\"Family Outstation\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/tempo-traveller.png', 1, 8, 1, '12 & 17 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels', 'Reliable 12 and 17 seater AC Tempo Traveller rental in Indore for Ujjain, Omkareshwar, Mandu, Pachmarhi & Rajasthan tours.', '/assets/images/vehicles/tempo-traveller.png', '2026-11-05 10:26:10', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (3, 3, 'Innova Crysta', 'innova-crysta', 'Toyota Innova Crysta 7/8 seater — the gold standard for executive and family road trips from Indore.', '<p>Experience effortless long journeys to Ujjain, Omkareshwar, Bhopal, or Pachmarhi in our super-white Toyota Innova Crysta with plush beige leather captain seats, touchscreen infotainment, and dual-zone automatic climate control.</p>', 7, '5-6 Large Bags', 1, '[\"7 \\/ 8 Seats\",\"Dual-Zone AC\",\"Captain Seats\",\"Touchscreen Infotainment\",\"GPS Tracked\"]', '[\"Family Travel\",\"Outstation Trips\",\"Business Travel\",\"Airport Taxi\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/innova-crysta.png', 1, 6, 1, 'Toyota Innova Crysta on Rent in Indore | OM Trip and Travels', 'Book white Toyota Innova Crysta with captain seats in Indore for airport pickups, Ujjain darshan, corporate travel & family trips.', '/assets/images/vehicles/innova-crysta.png', '2026-11-05 10:26:10', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (4, 3, 'Toyota Fortuner', 'toyota-fortuner', 'Dominant luxury SUV Toyota Fortuner 4x4 for VIP arrivals, executive travel, and royal wedding processions.', '<p>Premium Toyota Fortuner in pristine super white, featuring chamois/tan leather upholstery, ventilated front seats, automatic climate control, and commanding road presence for VIPs and weddings.</p>', 7, '5 Suitcases', 1, '[\"7 Seats\",\"Dual-Zone Climate Control\",\"Tan Leather Interior\",\"4WD Capability\",\"Premium Infotainment\"]', '[\"VIP Travel\",\"Weddings\",\"Corporate & Long Tours\",\"Airport VIP\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/fortuner.png', 1, 7, 1, 'Toyota Fortuner Luxury SUV Rental in Indore | OM Trip and Travels', 'Hire white Toyota Fortuner SUV in Indore for weddings, VIP guests, corporate executives, and outstation luxury road trips.', '/assets/images/vehicles/fortuner.png', '2026-11-05 10:26:10', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (5, 2, 'Maharaja Tempo Traveller', 'maharaja-tempo-traveller', 'Ultra-luxury 1x1 VIP seating Maharaja Tempo Traveller with plush captain recliners and ambient LED ceiling.', '<p>Experience first-class road travel in our 12-Seater 1x1 VIP Maharaja Tempo Traveller. Equipped with wide leather recliner captain seats, mood LED ceiling, dual-zone chilling AC, curtains, and ample luggage capacity.</p>', 12, '12-15 Medium Bags / Rooftop Carrier', 1, '[\"1x1 VIP Seats\",\"AC + LED Roof\",\"Executive Recliners\",\"USB Charging\",\"Music System\",\"Wi-Fi & TV\"]', '[\"VIP Movement\",\"Royal Weddings\",\"Luxury Pilgrimages\",\"Corporate Delegates\"]', NULL, 'On Request — Call for Best Price', '/assets/images/vehicles/maharaja-tempo-traveller.png', 1, 2, 1, '12 Seater Maharaja Tempo Traveller Hire in Indore | OM Trip and Travels', 'Hire 1x1 luxury Maharaja Tempo Traveller 12-seater in Indore with pushback captain seats and chilling AC.', '/assets/images/vehicles/maharaja-tempo-traveller.png', '2026-11-24 10:43:35', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (6, 2, '14+1 Seater Tempo Traveller', '14-seater-tempo-traveller', 'Comfortable 14+1 Seater Force Tempo Traveller featuring quilted beige pushback seats, chilling AC, USB charging, and music system.', '<p>Our 14+1 Seater Tempo Traveller is ideal for family pilgrimages and outstation group tours across Ujjain Mahakaleshwar, Omkareshwar, Maheshwar, Pachmarhi, Khatu Shyam Ji, Jaipur, and Ayodhya. Designed with diamond-stitched luxury pushback seating, individual AC louvers, curtains, and spacious aisle walk-through.</p>', 14, '14-16 Bags + Rooftop Carrier', 1, '[\"14+1 Pushback Seats\",\"Powerful Dual AC\",\"USB Charging Ports\",\"Individual AC Vents\",\"Music System\",\"Ample Luggage Space\"]', '[\"Mahakaleshwar & Omkareshwar\",\"Khatu Shyam & Jaipur\",\"Family Tours\",\"Pachmarhi Getaways\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', 1, 3, 1, '14+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels', 'Book OM Trip and Travels 14+1 Seater AC Tempo Traveller in Indore with luxury pushback seats for Ujjain, Omkareshwar, Khatu Shyam Ji & Jaipur tours.', '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', '2026-12-29 09:22:40', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (7, 2, '16+1 Seater Tempo Traveller', '16-seater-tempo-traveller', 'Spacious 16+1 Seater Force Tempo Traveller with high-roof cabin, overhead storage racks, individual AC vents, and cushioned headrests.', '<p>Travel together effortlessly in our 16+1 Seater AC Tempo Traveller. Crafted for mid-sized families, friends, and spiritual groups touring Statue of Unity, Mathura-Vrindavan, Agra, Bhedaghat, and Rajasthan circuits with overhead cabin racks, panoramic curtains, and comfortable reclining seats.</p>', 16, '16-18 Suitcases + Carrier', 1, '[\"16+1 Reclining Seats\",\"High-Roof Cabin\",\"Individual AC Vents\",\"Overhead Storage\",\"Premium Audio System\",\"GPS Tracked\"]', '[\"Group Tours\",\"Mathura & Agra Circuit\",\"Wedding Guest Transfers\",\"Corporate Offsites\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', 1, 4, 1, '16+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels', 'Hire 16+1 Seater luxury AC Tempo Traveller in Indore for group tours, college trips, weddings, and all-India highway travel.', '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', '2026-12-29 09:22:40', '2026-12-29 09:22:40');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (8, 2, '25+1 Seater Tempo Traveller', '25-seater-tempo-traveller', 'Heavy-duty 25+1 Seater AC Coach Traveller for large wedding parties, corporate teams, school trips, and pan-India yatras.', '<p>Our 25+1 Seater Tempo Traveller Coach delivers unmatched space and comfort for large groups up to 25 passengers. Built for long highway and hill journeys including Ladakh, Vaishno Devi, Mount Abu, Nainital, and Kerala, featuring wooden-finish flooring, branded ergonomic seats, overhead luggage bays, and high-capacity roof AC.</p>', 25, '25+ Suitcases + Separate Luggage Boot', 1, '[\"25+1 Coach Seating\",\"High-Capacity AC\",\"Overhead Luggage Racks\",\"Wooden Finish Flooring\",\"Public Address & Music\",\"Long-Route Suspension\"]', '[\"Large Wedding Baraat\",\"Corporate Group Tours\",\"College Excursions\",\"Long All-India Yatras\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', 1, 5, 1, '25+1 Seater Tempo Traveller & Mini Bus on Rent in Indore | OM Trip and Travels', 'Book 25+1 Seater AC Tempo Traveller coach in Indore for weddings, corporate outings, pilgrimages, and long-distance group travel.', '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', '2026-12-29 09:22:40', '2026-12-29 09:22:40');

-- Table: vehicle_images (49 rows)
TRUNCATE TABLE `vehicle_images`;
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (38, 1, '/assets/images/vehicles/urbania.png', 'Force Urbania White Exterior Studio View', 1, 1, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (39, 1, '/assets/images/vehicles/urbania-scenic.png', 'Force Urbania White Luxury Coach Exterior', 2, 0, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (40, 1, '/assets/images/vehicles/urbania-interior.png', 'Force Urbania Luxury Passenger Cabin Interior', 3, 0, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (41, 1, '/assets/images/vehicles/urbania-seats.png', 'Force Urbania Individual Reclining Seats', 4, 0, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (42, 1, '/assets/images/vehicles/urbania-dashboard.png', 'Force Urbania Cockpit & Dashboard', 5, 0, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (43, 5, '/assets/images/vehicles/maharaja-tempo-traveller.png', 'Maharaja Tempo Traveller White Exterior', 1, 1, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (44, 5, '/assets/images/vehicles/maharaja-scenic.png', 'Maharaja Tempo Traveller Luxury Coach Scenic View', 2, 0, '2026-12-29 09:22:40');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (45, 5, '/assets/images/vehicles/maharaja-tempo-traveller-interior.png', 'Maharaja 1x1 VIP Captain Seats & LED Cabin Interior', 3, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (46, 5, '/assets/images/vehicles/maharaja-tempo-traveller-interior-2.png', 'Maharaja Tempo Traveller Pushback Seats View', 4, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (47, 5, '/assets/images/vehicles/tempo-traveller-dashboard.png', 'Maharaja Tempo Traveller Driver Cockpit', 5, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (48, 6, '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', 'OM Traveller 14+1 Seater at Mahakaleshwar Temple Ujjain', 1, 1, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (49, 6, '/assets/images/fleet/14-seater/omkareshwar-sunset-traveller-advertisement.jpg', '14+1 Tempo Traveller Omkareshwar Sunset Tour', 2, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (50, 6, '/assets/images/fleet/14-seater/khatushyam-ji-temple-journey.jpg', '14+1 Tempo Traveller Khatu Shyam Ji Temple Journey', 3, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (51, 6, '/assets/images/fleet/14-seater/jaipur-traveller-at-amber-fort.jpg', '14+1 Tempo Traveller at Amber Fort Jaipur', 4, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (52, 6, '/assets/images/fleet/14-seater/maheshwar-sunset-journey-by-traveller.jpg', '14+1 Tempo Traveller Maheshwar Narmada Ghat', 5, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (53, 6, '/assets/images/fleet/14-seater/panchmarhi-getaway-with-om-traveller.jpg', '14+1 Tempo Traveller Pachmarhi Hills Getaway', 6, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (54, 6, '/assets/images/fleet/14-seater/ayodhya-temple-tour-traveller-van.jpg', '14+1 Tempo Traveller Ayodhya Temple Tour', 7, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (55, 6, '/assets/images/fleet/14-seater/premium-14-1-tempo-traveller-interior.jpg', 'Premium 14+1 Tempo Traveller Diamond Quilted Cabin Interior', 8, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (56, 6, '/assets/images/fleet/14-seater/beige-luxury-minibus-interior.jpg', '14+1 Seater Beige Luxury Reclining Cabin Interior', 9, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (57, 6, '/assets/images/fleet/14-seater/luxury-minibus-cabin-interior.jpg', '14+1 Seater Luxury AC & LED Lighting Interior', 10, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (58, 7, '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', '16+1 Seater Tempo Traveller at Buland Darwaza', 1, 1, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (59, 7, '/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg', '16+1 Seater Tempo Traveller Dhuandhar Waterfall Tour', 2, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (60, 7, '/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg', '16+1 Seater Tempo Traveller Mathura Vrindavan Yatra', 3, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (61, 7, '/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg', '16+1 Seater Tempo Traveller Statue of Unity Tour', 4, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (62, 7, '/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg', 'OM Trip and Travels 16+1 Branded Luxury Cabin Interior', 5, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (63, 7, '/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg', '16+1 Seater Spacious Aisle & Luggage Racks Interior', 6, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (64, 8, '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', '25+1 Seater OM Tempo Traveller Ladakh Highway Tour', 1, 1, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (65, 8, '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '25+1 Seater OM Tempo Traveller Vaishno Devi Yatra', 2, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (66, 8, '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '25+1 Seater OM Tempo Traveller Mount Abu Tour', 3, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (67, 8, '/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg', '25+1 Seater OM Tempo Traveller Nainital Lake Tour', 4, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (68, 8, '/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg', '25+1 Seater OM Tempo Traveller Kerala Tour', 5, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (69, 8, '/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg', '25+1 Seater OM Trip and Travels Luxury Coach Interior', 6, 0, '2026-12-29 09:22:41');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (70, 8, '/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg', '25+1 Seater Branded Pushback Seating Interior', 7, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (71, 3, '/assets/images/vehicles/innova-crysta.png', 'Toyota Innova Crysta White Studio Exterior', 1, 1, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (72, 3, '/assets/images/fleet/innova/toyota-innova-by-the-red-fort.jpg', 'OM Trip and Travels Innova Crysta at Red Fort', 2, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (73, 3, '/assets/images/fleet/innova/white-innova-crysta-on-a-green-road.jpg', 'White Innova Crysta Outstation Highway Tour', 3, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (74, 3, '/assets/images/fleet/innova/white-toyota-innova-crysta-on-scenic-road.jpg', 'White Toyota Innova Crysta Scenic Valley Drive', 4, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (75, 3, '/assets/images/fleet/innova/spacious-toyota-innova-crysta-interior.jpg', 'Spacious Toyota Innova Crysta Beige Leather Interior', 5, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (76, 3, '/assets/images/fleet/innova/toyota-innova-crysta-cabin-view.jpg', 'Toyota Innova Crysta Dashboard & Steering Cabin', 6, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (77, 4, '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner White Exterior Profile', 1, 1, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (78, 4, '/assets/images/fleet/fortuner/white-fortuner-by-goa-coast.jpg', 'OM Trip and Travels White Fortuner Coastal Drive', 2, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (79, 4, '/assets/images/fleet/fortuner/white-fortuner-by-kerala-backwaters.jpg', 'White Toyota Fortuner Luxury Backwaters Drive', 3, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (80, 4, '/assets/images/fleet/fortuner/white-toyota-fortuner-by-goa-beach.jpg', 'White Toyota Fortuner VIP Beach Tour', 4, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (81, 4, '/assets/images/fleet/fortuner/toyota-fortuner-tan-leather-cabin-by-kerala-backwaters.jpg', 'Toyota Fortuner Tan Leather Passenger Cabin', 5, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (82, 4, '/assets/images/fleet/fortuner/toyota-fortuner-cabin-at-tropical-sunset.jpg', 'Toyota Fortuner Front Cockpit & Infotainment Dashboard', 6, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (83, 2, '/assets/images/vehicles/tempo-traveller.png', 'Force Tempo Traveller N White Exterior', 1, 1, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (84, 2, '/assets/images/vehicles/tempo-scenic.png', 'Force Tempo Traveller N Highway Tour View', 2, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (85, 2, '/assets/images/vehicles/tempo-traveller-interior.png', 'Tempo Traveller Pushback Passenger Seats Interior', 3, 0, '2026-12-29 09:22:42');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (86, 2, '/assets/images/vehicles/tempo-traveller-dashboard.png', 'Tempo Traveller Front Cockpit & AC Dashboard', 4, 0, '2026-12-29 09:22:42');

-- Table: tour_packages (13 rows)
TRUNCATE TABLE `tour_packages`;
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (1, 'Indore to Ujjain Darshan', 'indore-to-ujjain', 'One-day Mahakaleshwar Jyotirlinga darshan with Harsiddhi & Kal Bhairav temples.', '<p>Experience the divine Mahakaleshwar Jyotirlinga in Ujjain, just 55 km from Indore.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Temple VIP Entry\nMeals', 1, 0, 'Indore → Ujjain → Indore', 'Indore', 'Ujjain', NULL, 'On Request', '/assets/images/packages/ujjain.jpg', 1, 1, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-11-05 10:26:10');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (2, 'Indore to Omkareshwar Darshan', 'indore-to-omkareshwar', 'Sacred Jyotirlinga on the island of Mandhata on Narmada river.', '<p>Peaceful spiritual pilgrimage to Omkareshwar and Mamleshwar Jyotirlinga temples.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Boat Rides\nFood & Puja', 1, 0, 'Indore → Omkareshwar → Indore', 'Indore', 'Omkareshwar', NULL, 'On Request', '/assets/images/packages/omkareshwar.jpg', 1, 2, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-11-05 10:26:10');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (3, 'Maheshwar & Mandu Heritage Tour', 'maheshwar-mandu-tour', 'Ahilya Bai Holkar Fort, Narmada Ghats, Jahaz Mahal and Rani Roopmati Pavilion.', '<p>The ultimate heritage circuit of Central India.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Monument Entry\nMeals', 1, 0, 'Indore → Maheshwar → Mandu → Indore', 'Indore', 'Maheshwar & Mandu', NULL, 'On Request', '/assets/images/packages/mandu.jpg', 1, 3, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-11-05 10:26:10');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (4, 'Indore to Pachmarhi Hill Tour', 'indore-to-pachmarhi', 'Queen of Satpura — waterfalls, viewpoints, and pine forests in MP.', '<p>Scenic 3-day getaway to the only hill station in Madhya Pradesh.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nDriver Allowance', 'Hotel Booking\nForest Permits', 3, 2, 'Indore → Pachmarhi → Indore', 'Indore', 'Pachmarhi', NULL, 'On Request', '/assets/images/packages/pachmarhi.jpg', 1, 4, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-11-05 10:26:10');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (5, 'Indore to Shirdi Tour', 'indore-to-shirdi', 'Sai Baba darshan at Shirdi — popular overnight pilgrimage tour from Indore.', '<p>Shirdi, the sacred abode of Sai Baba, is a revered pilgrimage destination approximately 500 km from Indore. Our comfortable Urbania and Tempo Travellers make overnight group travel easy, restful and safe.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Hotel accommodation\nTemple VIP Darshan Pass\nFood & Meals', 2, 1, 'Indore → Shirdi → Indore', 'Indore', 'Shirdi', NULL, 'On Request', '/assets/images/packages/shirdi.jpg', 1, 5, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-11-05 11:16:31');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (6, 'Indore to Khajuraho Tour', 'indore-to-khajuraho', 'Explore the UNESCO World Heritage Khajuraho temples on a 2-day tour from Indore.', '<p>Khajuraho Group of Monuments is a UNESCO World Heritage Site famous for its stunning Nagara-style temples adorned with intricate carvings. Located 370 km from Indore.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Monument entry tickets\nGuide fees\nMeals & Hotel', 2, 1, 'Indore → Khajuraho → Indore', 'Indore', 'Khajuraho', NULL, 'On Request', '/assets/images/packages/khajuraho.jpg', 1, 6, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-11-05 11:16:31');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (7, 'Dwarka & Somnath Yatra', 'dwarka-somnath-yatra', 'Sacred Dwarka and Somnath pilgrimage from Indore — visit two of India\'s most revered temples.', '<p>Embark on a divine journey to Dwarka (Lord Krishna\'s kingdom) and Somnath (the first Jyotirlinga). Both temples are located in Gujarat, approximately 700-750 km from Indore, making this a 3-4 night pilgrimage tour.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Hotel stays\nFood & Meals\nPersonal expenses', 4, 3, 'Indore → Dwarka → Somnath → Indore', 'Indore', 'Dwarka & Somnath', NULL, 'On Request', '/assets/images/packages/dwarka.jpg', 1, 7, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-11-05 11:16:31');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (8, 'Indore to Khatu Shyam Ji & Salasar Balaji Darshan', 'indore-to-khatu-shyam-ji', 'Divine pilgrimage from Indore to Khatu Shyam Ji Temple (Sikar) & Salasar Balaji Dham in Rajasthan with luxury AC Force Urbania & Tempo Traveller.', '<p>Embark on a deeply spiritual yatra from Indore to <strong>Shri Khatu Shyam Ji Mandir</strong> in Sikar, Rajasthan, along with darshan at <strong>Salasar Balaji Temple</strong> and optional sightseeing in Jaipur.</p><p>Located in the Shekhawati region of Rajasthan, Khatu Shyam Ji (Barbarik) attracts lakhs of devotees every month. Our experienced highway drivers and pushback-seat AC Force Urbania, Maharaja Tempo Traveller, and Innova Crysta ensure a peaceful and comfortable family or group journey.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Jaipur / Khatu Shyam Ji</strong><br><span class=\"text-muted\">Evening/Night or early morning departure from Indore via Kota–Jaipur highway. En-route rest stops at clean highway restaurants. Arrive near Khatu Shyam Ji / Ringas and check in.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Khatu Shyam Ji &amp; Salasar Balaji Darshan</strong><br><span class=\"text-muted\">Morning holy darshan at Shri Khatu Shyam Ji Temple &amp; Shyam Kund. Later proceed to Salasar Balaji Dham (approx. 105 km) for Hanuman ji darshan. Night stay or drive towards Jaipur.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Jaipur Sightseeing &amp; Return to Indore</strong><br><span class=\"text-muted\">Optional visit to Birla Mandir / Moti Dungri Ganesh Ji or Hawa Mahal in Jaipur before departing smoothly back to Indore.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nState Border Tax (MP & Rajasthan)\nDriver Allowance & Parking', 'Hotel Accommodation\nVIP Darshan Passes\nFood, Meals & Personal Expenses', 3, 2, 'Indore → Jaipur → Khatu Shyam Ji → Salasar Balaji → Indore', 'Indore', 'Khatu Shyam Ji, Rajasthan', NULL, 'On Request — Best Group Rates', '/assets/images/packages/khatu-shyam.jpg', 0, 8, 1, 'Indore to Khatu Shyam Ji & Salasar Balaji Tour Package | OM Trip and Travels', 'Book Tempo Traveller, Force Urbania, or Innova Crysta from Indore to Khatu Shyam Ji and Salasar Balaji Darshan in Rajasthan. Safe 24x7 group pilgrimage transport.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (9, 'Indore to Sanwaliya Seth Mandir & Chittorgarh Darshan', 'indore-to-sanwaliya-seth', 'Popular weekend darshan trip from Indore to Shri Sanwaliya Seth Ji Temple (Mandaphia) & historic Chittorgarh Fort in Rajasthan.', '<p>Visit the famous <strong>Shri Sanwaliya Seth Mandir</strong> in Mandaphia (Chittorgarh district, Rajasthan) — revered across Malwa and Mewar by devotees and business families alike — combined with the majestic <strong>Chittorgarh Fort</strong>.</p><p>Just ~290 km from Indore via Ratlam and Neemuch, this route is ideal for a 1-day express darshan or a relaxed 2-day family pilgrimage trip.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Neemuch &rarr; Sanwaliya Seth Mandir</strong><br><span class=\"text-muted\">Early morning pickup from Indore (5:00 AM). Smooth highway drive via Ratlam, Mandsaur, and Neemuch. Reach Mandaphia for Shri Sanwaliya Seth Ji Darshan &amp; Aarti.</span></div>\n            <div class=\"mb-0\"><strong>Day 2: Chittorgarh Fort &amp; Return to Indore</strong><br><span class=\"text-muted\">Visit the UNESCO World Heritage Chittorgarh Fort (Vijay Stambh, Rana Kumbha Palace, Padmini Palace &amp; Meera Mandir) before returning comfortably to Indore by evening.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking', 'Hotel Stay & Meals\nFort Entry Tickets\nTemple Offerings', 2, 1, 'Indore → Neemuch → Sanwaliya Seth → Chittorgarh → Indore', 'Indore', 'Sanwaliya Seth & Chittorgarh', NULL, 'On Request — 1 & 2 Day Options', '/assets/images/packages/sanwaliya-seth.jpg', 0, 9, 1, 'Indore to Sanwaliya Seth Mandir & Chittorgarh Tour | OM Trip and Travels', 'Hire Urbania, Tempo Traveller or SUV from Indore to Sanwaliya Seth Mandir Mandaphia and Chittorgarh Fort. Affordable pilgrimage taxi packages.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (10, 'Chittorgarh Fort, Nathdwara & Udaipur Heritage Tour', 'indore-to-chittorgarh-udaipur', 'Explore the grand UNESCO Chittorgarh Fort, Shrinathji Temple Nathdwara, and romantic Lake City Udaipur from Indore.', '<p>Experience the pride of Mewar with our <strong>Chittorgarh Fort &amp; Udaipur Royal Tour</strong> from Indore. Walk through India\'s largest hilltop fortress at Chittorgarh, seek blessings at Shrinathji Temple in Nathdwara, and enjoy sunset views over Lake Pichola in Udaipur.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Chittorgarh Fort &rarr; Udaipur</strong><br><span class=\"text-muted\">Morning departure from Indore. Explore Chittorgarh Fort including Vijay Stambh, Kirti Stambh, Gaumukh Reservoir, and Padmini Palace. Continue to Udaipur for overnight stay.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Udaipur City Palace &amp; Lakes Sightseeing</strong><br><span class=\"text-muted\">Visit City Palace, Jagdish Temple, Saheliyon Ki Bari, Fateh Sagar Lake, and enjoy evening boating at Lake Pichola.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Nathdwara (Shrinathji) &amp; Eklingji &rarr; Return to Indore</strong><br><span class=\"text-muted\">Morning darshan at Eklingji Temple &amp; Shrinathji Temple in Nathdwara (plus optional Sanwaliya Seth stop) before driving back to Indore.</span></div>\n        ', 'AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Border Tax\nDriver Allowance & Parking', 'Hotel Booking & Meals\nBoat Rides & Monument Tickets\nLocal Guide Fees', 3, 2, 'Indore → Chittorgarh Fort → Udaipur → Nathdwara → Indore', 'Indore', 'Chittorgarh & Udaipur', NULL, 'On Request — Group & Family Friendly', '/assets/images/packages/chittorgarh.jpg', 0, 10, 1, 'Indore to Chittorgarh Fort & Udaipur Tour Package | OM Trip and Travels', 'Book Indore to Chittorgarh Fort, Nathdwara Shrinathji & Udaipur Lake City tour in Tempo Traveller, Force Urbania, or Innova Crysta.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (11, 'Indore to Jaipur Pink City & Ajmer–Pushkar Tour', 'indore-to-jaipur', 'Royal Pink City tour covering Hawa Mahal, Amber Fort, City Palace Jaipur along with Ajmer Sharif Dargah & Brahma Temple Pushkar.', '<p>Discover Rajasthan\'s vibrant capital on our <strong>Indore to Jaipur, Ajmer &amp; Pushkar Tour</strong>. Ideal for families, wedding guests, and corporate groups travelling in spacious AC Force Urbania, Maharaja Tempo Traveller, or Toyota Innova Crysta.</p><p>Cover iconic Jaipur landmarks — Amber Fort, Hawa Mahal, Jal Mahal, Jantar Mantar, City Palace, and Chokhi Dhani — along with sacred Pushkar Lake &amp; Ajmer.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Jaipur</strong><br><span class=\"text-muted\">Morning pickup from Indore and scenic drive via Kota–Bundi highway. Check in at Jaipur and visit Birla Mandir / Chokhi Dhani village dinner in the evening.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Jaipur Heritage Sightseeing</strong><br><span class=\"text-muted\">Full-day Jaipur tour: Amber Fort, Jal Mahal, Hawa Mahal, City Palace, Jantar Mantar, and colourful Johari &amp; Bapu Bazaar shopping.</span></div>\n            <div class=\"mb-3\"><strong>Day 3: Jaipur &rarr; Ajmer &amp; Pushkar</strong><br><span class=\"text-muted\">Drive to Ajmer Dargah Sharif and holy Pushkar Lake &amp; Lord Brahma Temple (only major Brahma temple in the world).</span></div>\n            <div class=\"mb-0\"><strong>Day 4: Pushkar / Ajmer &rarr; Return to Indore</strong><br><span class=\"text-muted\">Relaxed morning departure after breakfast, arriving back in Indore by evening/night.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking', 'Hotel Accommodation\nMonument Entry Tickets & Elephant/Jeep Rides\nFood & Meals', 4, 3, 'Indore → Jaipur → Ajmer → Pushkar → Indore', 'Indore', 'Jaipur, Ajmer & Pushkar', NULL, 'On Request — Customized Itineraries', '/assets/images/packages/jaipur.jpg', 0, 11, 1, 'Indore to Jaipur, Ajmer & Pushkar Tour Package | OM Trip and Travels', 'Rent Force Urbania, Maharaja Tempo Traveller, or Innova Crysta from Indore for Jaipur Pink City, Amber Fort, Ajmer & Pushkar tours.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (12, 'Udaipur City of Lakes & Nathdwara Shrinathji Tour', 'indore-to-udaipur-nathdwara', 'Scenic Mewar tour to Lake Pichola, City Palace Udaipur, Eklingji, Haldighati & Shrinathji Temple Nathdwara.', '<p>Experience the Venice of the East on a serene family trip from Indore to <strong>Udaipur &amp; Nathdwara</strong>. Enjoy royal palaces, boat rides on Lake Pichola, Monsoon Palace views, and peaceful darshan at Shrinathji Mandir in Nathdwara.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Sanwaliya Seth &rarr; Udaipur</strong><br><span class=\"text-muted\">Morning departure from Indore with optional darshan stop at Sanwaliya Seth Mandir. Reach Udaipur by afternoon, visit Fateh Sagar Lake &amp; Bagore Ki Haveli evening folk show.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Royal Udaipur Sightseeing</strong><br><span class=\"text-muted\">Explore City Palace Museum, Jagdish Temple, Pichola Lake boating, Karni Mata Ropeway, and Sajjangarh (Monsoon Palace) sunset.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Eklingji &amp; Nathdwara Shrinathji &rarr; Indore</strong><br><span class=\"text-muted\">Seek blessings at Eklingji Temple &amp; Shri Nathji Temple in Nathdwara before returning to Indore.</span></div>\n        ', 'AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Tax\nDriver Allowance & Parking', 'Hotel Stays & Meals\nBoat & Ropeway Tickets\nPalace Entry Fees', 3, 2, 'Indore → Sanwaliya Seth → Udaipur → Nathdwara → Indore', 'Indore', 'Udaipur & Nathdwara, Rajasthan', NULL, 'On Request — Best Rates', '/assets/images/packages/udaipur.jpg', 0, 12, 1, 'Indore to Udaipur & Nathdwara Shrinathji Tour Package | OM Trip and Travels', 'Book luxury Tempo Traveller, Urbania or SUV from Indore to Udaipur, Lake Pichola, Eklingji and Nathdwara Shrinathji Temple.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (13, 'Complete Rajasthan Royal Heritage Tour', 'indore-to-rajasthan-grand-tour', 'Grand 7-day Rajasthan road trip from Indore covering Udaipur, Jodhpur, Jaisalmer Desert & Fort, Bikaner, and Jaipur.', '<p>Experience the full majesty of Royal Rajasthan with our <strong>Complete Rajasthan Grand Tour</strong> departing from Indore. Travel together in luxury with 1x1 reclining Maharaja Tempo Travellers or Force Urbania 17-Seaters built for long, fatigue-free desert &amp; heritage circuits.</p><p>Covers the Pink City (<strong>Jaipur</strong>), Blue City (<strong>Jodhpur Mehrangarh Fort</strong>), Golden City &amp; Sam Sand Dunes (<strong>Jaisalmer</strong>), and City of Lakes (<strong>Udaipur</strong>) — with optional extensions to Khatu Shyam Ji, Pushkar, or Mount Abu.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Chittorgarh &rarr; Udaipur</strong><br><span class=\"text-muted\">Depart Indore early morning, visit Chittorgarh Fort en route, and arrive in Udaipur for evening lakeside leisure.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Udaipur Sightseeing &rarr; Jodhpur</strong><br><span class=\"text-muted\">Morning Udaipur City Palace tour, then drive via Ranakpur Jain Temple to Jodhpur (The Blue City).</span></div>\n            <div class=\"mb-3\"><strong>Day 3: Jodhpur Mehrangarh Fort &rarr; Jaisalmer</strong><br><span class=\"text-muted\">Visit majestic Mehrangarh Fort, Jaswant Thada &amp; Umaid Bhawan Palace, then head toward Jaisalmer.</span></div>\n            <div class=\"mb-3\"><strong>Day 4: Jaisalmer Golden Fort &amp; Sam Sand Dunes</strong><br><span class=\"text-muted\">Explore Sonar Quila (Jaisalmer Fort) &amp; Patwon Ki Haveli, followed by sunset camel safari and cultural night at Sam Sand Dunes.</span></div>\n            <div class=\"mb-3\"><strong>Day 5: Jaisalmer &rarr; Bikaner / Pushkar &rarr; Jaipur</strong><br><span class=\"text-muted\">Journey toward Jaipur with sightseeing stops along the way.</span></div>\n            <div class=\"mb-3\"><strong>Day 6: Jaipur Pink City &amp; Khatu Shyam Ji Option</strong><br><span class=\"text-muted\">Full-day Jaipur Amber Fort, Hawa Mahal, City Palace tour (or morning excursion to Khatu Shyam Ji).</span></div>\n            <div class=\"mb-0\"><strong>Day 7: Jaipur &rarr; Return to Indore</strong><br><span class=\"text-muted\">Drive back smoothly to Indore with unforgettable royal Rajasthan memories.</span></div>\n        ', 'Luxury AC Urbania / Tempo Traveller / SUV\nFuel, Driver Allowance & All Tolls\nRajasthan Inter-District & State Taxes\n24x7 Trip Support', 'Hotels & Desert Camp Stay\nMonument Tickets & Camel Safari\nMeals & Personal Expenses', 7, 6, 'Indore → Udaipur → Jodhpur → Jaisalmer → Jaipur → Indore', 'Indore', 'All Rajasthan (Udaipur, Jodhpur, Jaisalmer, Jaipur)', NULL, 'On Request — Fully Customizable', '/assets/images/packages/rajasthan.jpg', 0, 13, 1, 'Complete Rajasthan Tour Package from Indore (Jaipur, Udaipur, Jodhpur, Jaisalmer) | OM Trip and Travels', 'Book 7-day Complete Rajasthan Heritage Tour from Indore by Force Urbania or Maharaja Tempo Traveller covering Udaipur, Chittorgarh, Jodhpur, Jaisalmer & Jaipur.', NULL, '2026-12-03 06:52:05', '2026-12-03 06:52:05');

-- Table: package_vehicles (65 rows)
TRUNCATE TABLE `package_vehicles`;
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 1);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 2);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 5);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 4);

-- Table: blog_posts (3 rows)
TRUNCATE TABLE `blog_posts`;
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (1, 2, NULL, 'Complete Guide to Mahakaleshwar Darshan from Indore', 'mahakaleshwar-darshan-guide-from-indore', 'Planning your Mahakaleshwar Jyotirlinga darshan from Indore? This complete guide covers everything — temple timings, puja booking, best vehicles, and tips for a smooth pilgrimage.', '<h2>Introduction</h2><p>Ujjain\'s Mahakaleshwar temple is one of the 12 sacred Jyotirlingas of Lord Shiva and the most visited pilgrimage site from Indore. Located just 55 km away, it is the perfect one-day spiritual getaway from the commercial capital of Madhya Pradesh.</p><h2>Temple Timings</h2><p>The Mahakaleshwar temple is open from 4:00 AM to 11:00 PM daily. The famous Bhasmarti (ash ritual) aarti takes place at 4:00 AM and is a unique, once-in-a-lifetime experience.</p><h2>Best Time to Visit</h2><p>Avoid Mondays and festival days if you want shorter queues. Weekday early morning visits (before 8 AM) are most peaceful.</p><h2>How to Reach from Indore</h2><p>Book an AC Tempo Traveller or Urbania from OM Trip and Travels for a comfortable group trip. The 55 km journey takes approximately 1–1.5 hours.</p><h2>Tips for a Smooth Darshan</h2><ul><li>Book VIP darshan tickets online in advance</li><li>Carry a small bag — large bags are not allowed inside</li><li>Wear comfortable footwear — you will walk a lot</li><li>Arrive before 7 AM for a crowd-free experience</li></ul>', '/assets/images/packages/ujjain.jpg', NULL, 'published', '2026-01-15 09:00:00', 'Mahakaleshwar Darshan Guide from Indore | OM Trip and Travels Blog', 'Complete guide to Mahakaleshwar Jyotirlinga darshan from Indore. Temple timings, tips, best cab options. Book Urbania or Tempo Traveller for group travel.', 1, '2026-11-27 04:52:43', '2026-11-27 04:52:43');
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (2, 3, NULL, 'Top 7 Places to Visit Near Indore Within 200 km', 'top-places-to-visit-near-indore', 'Indore is perfectly located for weekend getaways. Here are the top 7 must-visit destinations within 200 km that you can easily explore with a rented Innova, Urbania, or Tempo Traveller.', '<h2>Introduction</h2><p>Indore, Madhya Pradesh\'s largest city, is a perfect base for weekend getaways. Within 200 km, you have an incredible mix of pilgrimage sites, historical monuments, hill stations, and natural beauty.</p><h2>1. Ujjain (55 km)</h2><p>Ancient city with the Mahakaleshwar Jyotirlinga, Ram Ghat, Kal Bhairav, and the grand Kumbh Mela every 12 years.</p><h2>2. Omkareshwar (80 km)</h2><p>Sacred island temple shaped like the Om symbol on the Narmada river. A must-visit Jyotirlinga.</p><h2>3. Maheshwar (90 km)</h2><p>The capital of queen Ahilya Bai Holkar, with beautiful Narmada ghats, fort, and the famous Maheshwari handloom sarees.</p><h2>4. Mandu (100 km)</h2><p>A ruined medieval city with stunning Mughal and Afghan architecture — Jahaz Mahal, Hindola Mahal, and Roopmati Pavilion.</p><h2>5. Pachmarhi (220 km)</h2><p>The only hill station in MP with waterfalls, forests, and adventure activities.</p><h2>6. Bhimbetka (150 km)</h2><p>UNESCO World Heritage Site with 30,000-year-old rock paintings.</p><h2>7. Orchha (340 km)</h2><p>A riverside town with stunning Bundela era temples and palaces.</p><p>Book any of these trips with OM Trip and Travels for the best group travel experience from Indore!</p>', '/assets/images/packages/mandu.jpg', NULL, 'published', '2026-01-20 10:00:00', 'Top 7 Places to Visit Near Indore Within 200 km | OM Trip and Travels', 'Discover the best weekend getaways near Indore within 200 km. Ujjain, Omkareshwar, Maheshwar, Pachmarhi & more. Book a cab or Tempo Traveller today.', 0, '2026-11-27 04:52:43', '2026-11-27 04:52:43');
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (3, 1, NULL, 'Why Force Urbania is the Ultimate Luxury Van for Group Travel in MP', 'why-force-urbania-luxury-van-group-travel', 'Looking for comfortable group travel in Madhya Pradesh? Here is why the Force Urbania 17 seater has become the #1 choice for families, corporate teams, and weddings.', '<h2>The New Standard in Group Mobility</h2><p>When traveling in a group of 10 to 17 people, standard SUVs are too small, while conventional buses can feel bumpy and commercial. The Force Urbania bridges this gap perfectly, offering world-class comfort with monocoque chassis safety and individual aircraft-style AC vents.</p><h2>Key Highlights</h2><ul><li>Reclining bucket seats with armrests and ample legroom</li><li>Sealed panoramic windows for breathtaking views of MP highways</li><li>Air suspension feel with low NVH (noise, vibration, harshness) levels</li><li>Massive boot space for all passenger luggage and temple prasad</li></ul><p>Contact OM Trip and Travels today to book your Force Urbania in Indore!</p>', '/assets/images/vehicles/urbania.png', NULL, 'published', '2026-02-01 11:00:00', 'Why Force Urbania is the Best Luxury Van for Group Travel | OM Trip and Travels', 'Discover why Force Urbania on rent in Indore is the premier luxury van for family yatra, weddings, and outstation tours. Book today at best rates.', 1, '2026-11-27 04:52:43', '2026-11-27 04:52:43');

-- Table: testimonials (3 rows)
TRUNCATE TABLE `testimonials`;
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'Rajesh Sharma', 'Business Owner', 'Indore', NULL, 5, 'We booked Force Urbania 17 seater for our family Mahakaleshwar and Omkareshwar darshan. The van was spotlessly clean, very comfortable, and driver was polite and punctual. Highly recommended in Indore!', 'Force Urbania 17 Seater', 1, 1, 1, '2026-11-05 10:26:10');
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Priya Patel', 'Software Engineer', 'Vijay Nagar, Indore', NULL, 5, 'Hired Innova Crysta for an airport drop and outstation trip. Driver reached 15 minutes before time. Completely stress-free travel.', 'Toyota Innova Crysta', 1, 2, 1, '2026-11-05 10:26:10');
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Amitabh Verma', 'Tour Coordinator', 'Bhopal', NULL, 5, 'Arranged two Tempo Travellers for a 3-day corporate trip to Pachmarhi. Both vehicles performed smoothly on ghat roads. Great service from OM Trip and Travels!', 'Tempo Traveller 17 Seater', 1, 3, 1, '2026-11-05 10:26:10');

-- Table: gallery_items (57 rows)
TRUNCATE TABLE `gallery_items`;
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'Force Urbania 17 Seater Luxury Van', '/assets/images/vehicles/urbania.png', 'Force Urbania 17 Seater Luxury Van', 'Fleet', 1, 1, '2026-11-27 04:52:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Maharaja Tempo Traveller 1x1 VIP', '/assets/images/vehicles/maharaja-tempo-traveller.png', 'Maharaja Tempo Traveller 1x1 VIP', 'Fleet', 2, 1, '2026-11-27 04:52:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Force Tempo Traveller 12 & 17 Seater', '/assets/images/vehicles/tempo-traveller.png', 'Force Tempo Traveller 12 & 17 Seater', 'Fleet', 3, 1, '2026-11-27 04:52:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Toyota Innova Crysta AC Premium', '/assets/images/vehicles/innova-crysta.png', 'Toyota Innova Crysta AC Premium', 'Fleet', 4, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (5, 'Toyota Fortuner Luxury 4x4 SUV', '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner Luxury 4x4 SUV', 'Fleet', 5, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (6, 'Mahakaleshwar Ujjain Evening Aarti', '/assets/images/packages/ujjain.jpg', 'Mahakaleshwar Ujjain Evening Aarti', 'Tours', 6, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (7, 'Omkareshwar Jyotirlinga on Narmada River', '/assets/images/packages/omkareshwar.jpg', 'Omkareshwar Jyotirlinga on Narmada River', 'Tours', 7, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (8, 'Maheshwar Ahilya Fort & Ghats', '/assets/images/packages/mandu.jpg', 'Maheshwar Ahilya Fort & Ghats', 'Tours', 8, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (9, 'Pachmarhi Hill Station & Satpura Valley', '/assets/images/packages/pachmarhi.jpg', 'Pachmarhi Hill Station & Satpura Valley', 'Tours', 9, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (10, 'Shirdi Sai Baba Samadhi Mandir Yatra', '/assets/images/packages/shirdi.jpg', 'Shirdi Sai Baba Samadhi Mandir Yatra', 'Tours', 10, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (11, 'Khajuraho UNESCO World Heritage Temples', '/assets/images/packages/khajuraho.jpg', 'Khajuraho UNESCO World Heritage Temples', 'Tours', 11, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (12, 'Indore to Bhopal Scenic Highway Tour', '/assets/images/banners/banner-bhopal.jpg', 'Indore to Bhopal Scenic Highway Tour', 'Tours', 12, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (13, 'Force Urbania 17-Seater Luxury Cabin Interior', '/assets/images/vehicles/urbania.png', 'Force Urbania Luxury Interior', 'Fleet Interior', 13, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (14, 'Maharaja 1x1 VIP Recliner & Ambient Roof Cabin', '/assets/images/vehicles/maharaja-tempo-traveller.png', 'Maharaja Tempo Traveller 1x1 Interior', 'Fleet Interior', 14, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (15, 'Tempo Traveller Comfortable Pushback Seating', '/assets/images/vehicles/tempo-traveller-interior.png', 'Tempo Traveller Passenger Cabin Interior', 'Fleet Interior', 15, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (16, 'Toyota Innova Crysta Premium Captain Seats', '/assets/images/vehicles/innova-crysta.png', 'Innova Crysta Cabin Interior', 'Fleet Interior', 16, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (17, 'Toyota Fortuner Plush Leather Interior', '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner Rear & Cabin Interior', 'Fleet Interior', 17, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (18, 'Force Urbania 17-Seater Luxury Cabin Interior', '/assets/images/vehicles/urbania-interior.png', 'Force Urbania Luxury Interior', 'Fleet Interior', 13, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (19, 'Maharaja 1x1 VIP Recliner & Ambient Roof Cabin', '/assets/images/vehicles/maharaja-tempo-traveller-interior.png', 'Maharaja Tempo Traveller 1x1 Interior', 'Fleet Interior', 14, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (20, 'Toyota Innova Crysta Premium Captain Seats', '/assets/images/vehicles/innova-crysta-interior.png', 'Innova Crysta Cabin Interior', 'Fleet Interior', 16, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (21, 'Toyota Fortuner Plush Leather Interior', '/assets/images/vehicles/fortuner-interior.png', 'Toyota Fortuner Rear & Cabin Interior', 'Fleet Interior', 17, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (22, 'Force Urbania Modified Luxury Executive Exterior', '/assets/images/vehicles/urbania-scenic.png', 'White Force Urbania Luxury Exterior', 'Our Fleet', 18, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (23, 'Maharaja Luxury AC Coach on Outstation Tour', '/assets/images/vehicles/maharaja-scenic.png', 'White Maharaja Tempo Traveller Scenic Tour', 'Our Fleet', 19, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (24, 'Force Tempo Traveller N Highway Tour', '/assets/images/vehicles/tempo-scenic.png', 'White Force Tempo Traveller Riverfront Highway', 'Our Fleet', 20, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (25, 'OM Traveller 14+1 Seater at Mahakaleshwar Temple Ujjain', '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', 'OM Traveller 14+1 Seater at Mahakaleshwar Temple Ujjain', '14+1 Seater', 30, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (26, '14+1 Tempo Traveller Omkareshwar Sunset Tour', '/assets/images/fleet/14-seater/omkareshwar-sunset-traveller-advertisement.jpg', '14+1 Tempo Traveller Omkareshwar Sunset Tour', '14+1 Seater', 31, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (27, '14+1 Tempo Traveller Khatu Shyam Ji Temple Journey', '/assets/images/fleet/14-seater/khatushyam-ji-temple-journey.jpg', '14+1 Tempo Traveller Khatu Shyam Ji Temple Journey', '14+1 Seater', 32, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (28, '14+1 Tempo Traveller at Amber Fort Jaipur', '/assets/images/fleet/14-seater/jaipur-traveller-at-amber-fort.jpg', '14+1 Tempo Traveller at Amber Fort Jaipur', '14+1 Seater', 33, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (29, '14+1 Tempo Traveller Maheshwar Narmada Ghat', '/assets/images/fleet/14-seater/maheshwar-sunset-journey-by-traveller.jpg', '14+1 Tempo Traveller Maheshwar Narmada Ghat', '14+1 Seater', 34, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (30, '14+1 Tempo Traveller Pachmarhi Hills Getaway', '/assets/images/fleet/14-seater/panchmarhi-getaway-with-om-traveller.jpg', '14+1 Tempo Traveller Pachmarhi Hills Getaway', '14+1 Seater', 35, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (31, '14+1 Tempo Traveller Ayodhya Temple Tour', '/assets/images/fleet/14-seater/ayodhya-temple-tour-traveller-van.jpg', '14+1 Tempo Traveller Ayodhya Temple Tour', '14+1 Seater', 36, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (32, 'Premium 14+1 Tempo Traveller Diamond Quilted Cabin Interior', '/assets/images/fleet/14-seater/premium-14-1-tempo-traveller-interior.jpg', 'Premium 14+1 Tempo Traveller Diamond Quilted Cabin Interior', '14+1 Seater', 37, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (33, '14+1 Seater Beige Luxury Reclining Cabin Interior', '/assets/images/fleet/14-seater/beige-luxury-minibus-interior.jpg', '14+1 Seater Beige Luxury Reclining Cabin Interior', '14+1 Seater', 38, 1, '2026-12-29 09:22:42');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (34, '14+1 Seater Luxury AC & LED Lighting Interior', '/assets/images/fleet/14-seater/luxury-minibus-cabin-interior.jpg', '14+1 Seater Luxury AC & LED Lighting Interior', '14+1 Seater', 39, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (35, '16+1 Seater Tempo Traveller at Buland Darwaza', '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', '16+1 Seater Tempo Traveller at Buland Darwaza', '16+1 Seater', 40, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (36, '16+1 Seater Tempo Traveller Dhuandhar Waterfall Tour', '/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg', '16+1 Seater Tempo Traveller Dhuandhar Waterfall Tour', '16+1 Seater', 41, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (37, '16+1 Seater Tempo Traveller Mathura Vrindavan Yatra', '/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg', '16+1 Seater Tempo Traveller Mathura Vrindavan Yatra', '16+1 Seater', 42, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (38, '16+1 Seater Tempo Traveller Statue of Unity Tour', '/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg', '16+1 Seater Tempo Traveller Statue of Unity Tour', '16+1 Seater', 43, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (39, 'OM Trip and Travels 16+1 Branded Luxury Cabin Interior', '/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg', 'OM Trip and Travels 16+1 Branded Luxury Cabin Interior', '16+1 Seater', 44, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (40, '16+1 Seater Spacious Aisle & Luggage Racks Interior', '/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg', '16+1 Seater Spacious Aisle & Luggage Racks Interior', '16+1 Seater', 45, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (41, '25+1 Seater OM Tempo Traveller Ladakh Highway Tour', '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', '25+1 Seater OM Tempo Traveller Ladakh Highway Tour', '25+1 Seater', 46, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (42, '25+1 Seater OM Tempo Traveller Vaishno Devi Yatra', '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '25+1 Seater OM Tempo Traveller Vaishno Devi Yatra', '25+1 Seater', 47, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (43, '25+1 Seater OM Tempo Traveller Mount Abu Tour', '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '25+1 Seater OM Tempo Traveller Mount Abu Tour', '25+1 Seater', 48, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (44, '25+1 Seater OM Tempo Traveller Nainital Lake Tour', '/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg', '25+1 Seater OM Tempo Traveller Nainital Lake Tour', '25+1 Seater', 49, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (45, '25+1 Seater OM Tempo Traveller Kerala Tour', '/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg', '25+1 Seater OM Tempo Traveller Kerala Tour', '25+1 Seater', 50, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (46, '25+1 Seater OM Trip and Travels Luxury Coach Interior', '/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg', '25+1 Seater OM Trip and Travels Luxury Coach Interior', '25+1 Seater', 51, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (47, '25+1 Seater Branded Pushback Seating Interior', '/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg', '25+1 Seater Branded Pushback Seating Interior', '25+1 Seater', 52, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (48, 'OM Trip and Travels Innova Crysta at Red Fort', '/assets/images/fleet/innova/toyota-innova-by-the-red-fort.jpg', 'OM Trip and Travels Innova Crysta at Red Fort', 'Innova Crysta', 53, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (49, 'White Innova Crysta Outstation Highway Tour', '/assets/images/fleet/innova/white-innova-crysta-on-a-green-road.jpg', 'White Innova Crysta Outstation Highway Tour', 'Innova Crysta', 54, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (50, 'White Toyota Innova Crysta Scenic Valley Drive', '/assets/images/fleet/innova/white-toyota-innova-crysta-on-scenic-road.jpg', 'White Toyota Innova Crysta Scenic Valley Drive', 'Innova Crysta', 55, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (51, 'Spacious Toyota Innova Crysta Beige Leather Interior', '/assets/images/fleet/innova/spacious-toyota-innova-crysta-interior.jpg', 'Spacious Toyota Innova Crysta Beige Leather Interior', 'Innova Crysta', 56, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (52, 'Toyota Innova Crysta Dashboard & Steering Cabin', '/assets/images/fleet/innova/toyota-innova-crysta-cabin-view.jpg', 'Toyota Innova Crysta Dashboard & Steering Cabin', 'Innova Crysta', 57, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (53, 'OM Trip and Travels White Fortuner Coastal Drive', '/assets/images/fleet/fortuner/white-fortuner-by-goa-coast.jpg', 'OM Trip and Travels White Fortuner Coastal Drive', 'Toyota Fortuner', 58, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (54, 'White Toyota Fortuner Luxury Backwaters Drive', '/assets/images/fleet/fortuner/white-fortuner-by-kerala-backwaters.jpg', 'White Toyota Fortuner Luxury Backwaters Drive', 'Toyota Fortuner', 59, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (55, 'White Toyota Fortuner VIP Beach Tour', '/assets/images/fleet/fortuner/white-toyota-fortuner-by-goa-beach.jpg', 'White Toyota Fortuner VIP Beach Tour', 'Toyota Fortuner', 60, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (56, 'Toyota Fortuner Tan Leather Passenger Cabin', '/assets/images/fleet/fortuner/toyota-fortuner-tan-leather-cabin-by-kerala-backwaters.jpg', 'Toyota Fortuner Tan Leather Passenger Cabin', 'Toyota Fortuner', 61, 1, '2026-12-29 09:22:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (57, 'Toyota Fortuner Front Cockpit & Infotainment Dashboard', '/assets/images/fleet/fortuner/toyota-fortuner-cabin-at-tropical-sunset.jpg', 'Toyota Fortuner Front Cockpit & Infotainment Dashboard', 'Toyota Fortuner', 62, 1, '2026-12-29 09:22:43');

-- Table: faqs (4 rows)
TRUNCATE TABLE `faqs`;
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'How do I confirm my vehicle booking with OM Trip and Travels?', 'Simply call us at +91 99269 00522 (or alternate +91 98262 58844) or send a WhatsApp message with your travel dates and passenger count. No online advance payment or card details are required.', 'Booking', 1, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Are all vehicles air-conditioned?', 'Yes, 100% of our fleet including Force Urbania, Tempo Travellers, and SUVs have powerful front and rear air-conditioning systems.', 'Fleet', 2, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Do you provide pickup from Indore Airport or Railway Station?', 'Yes, we provide 24/7 doorstep pickup anywhere in Indore, including Devi Ahilyabai Holkar Airport, Indore Junction, and all major residential areas.', 'Services', 3, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Can we rent Urbania or Tempo Traveller for outstation trips outside MP?', 'Yes, all our commercial vehicles have All-India tourist permits. We frequently operate trips to Shirdi, Dwarka, Somnath, Rajasthan, and across India.', 'Booking', 4, 1, '2026-11-05 10:26:11');

-- Table: banners (8 rows)
TRUNCATE TABLE `banners`;
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'Indore to Ujjain Mahakal Darshan', 'Experience Divine Bhasma Aarti at Shri Mahakaleshwar Jyotirlinga & Holy Ram Ghat on Kshipra River. 24x7 Guaranteed Pickups.', '/assets/images/banners/banner-ujjain.jpg', NULL, 'Book Ujjain Darshan', '/packages/indore-to-ujjain-mahakal-darshan', 'link', 1, 1, '2026-11-24 10:44:49');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Ujjain & Omkareshwar Jyotirlinga Yatra', 'Holy Narmada River Ghats & Sacred Twin Jyotirlinga Darshan. Clean & Sanitized AC Vehicles for Family Groups.', '/assets/images/banners/banner-omkareshwar.jpg', NULL, 'View Omkareshwar Tour', '/packages/indore-to-omkareshwar-jyotirlinga', 'link', 2, 1, '2026-11-24 10:44:49');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Indore to Bhopal & Sanchi Stupa Tour', 'Historic UNESCO World Heritage Sanchi Stupa & Scenic Bhojtal Upper Lake. Smooth & Comfortable Highway Travel.', '/assets/images/banners/banner-bhopal.jpg', NULL, 'Explore Bhopal & Sanchi', '/packages', 'link', 3, 1, '2026-11-24 10:44:49');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Maheshwar Fort & Mandu Heritage Tour', 'Grand Queen Ahilya Fort on the Sacred Narmada River & Historic Palaces of Central India. Luxury Group Travel.', '/assets/images/banners/banner-maharaja-fleet.jpg', NULL, 'Explore Heritage Tour', '/packages/maheshwar-mandu-heritage', 'link', 4, 1, '2026-11-24 10:44:49');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (5, 'Indore to Khatu Shyam Ji & Salasar Balaji Yatra', 'Divine Darshan in Sikar, Rajasthan with Luxury AC Force Urbania, Maharaja Tempo Traveller & Innova Crysta from Indore.', '/assets/images/banners/banner-khatu-shyam.jpg', NULL, 'Book Khatu Shyam Tour', '/packages/indore-to-khatu-shyam-ji', 'link', 5, 1, '2026-12-03 06:55:01');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (6, 'Sanwaliya Seth Mandir & Chittorgarh Fort Darshan', 'Weekend Pilgrimage & Royal Mewar Heritage Trip from Indore via Neemuch in Spacious AC Group Vehicles.', '/assets/images/banners/banner-chittorgarh.jpg', NULL, 'View Sanwaliya Seth Tour', '/packages/indore-to-sanwaliya-seth', 'link', 6, 1, '2026-12-03 06:55:04');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (7, 'Indore to Jaipur Pink City, Ajmer & Pushkar Tour', 'Majestic Amber Fort, Hawa Mahal & Sacred Pushkar Lake. Safe Highway Travel for Families & Wedding Groups.', '/assets/images/banners/banner-jaipur.jpg', NULL, 'Explore Jaipur Tour', '/packages/indore-to-jaipur', 'link', 7, 1, '2026-12-03 06:55:10');
INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `mobile_image_path`, `cta_text`, `cta_url`, `cta_type`, `sort_order`, `is_active`, `created_at`) VALUES (8, 'Udaipur City of Lakes, Nathdwara & Rajasthan Grand Tour', 'Romantic Lake Pichola, Shrinathji Darshan & Complete Rajasthan Heritage Circuits with 24x7 Travel Support.', '/assets/images/banners/banner-udaipur.jpg', NULL, 'Explore Rajasthan Tours', '/packages/indore-to-udaipur-nathdwara', 'link', 8, 1, '2026-12-03 06:55:37');

-- Table: pages_seo (13 rows)
TRUNCATE TABLE `pages_seo`;
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (1, 'home', 'OM Trip and Travels | Force Urbania, Maharaja Tempo Traveller & Cab Rental in Indore', 'Book Force Urbania 17-Seater, Maharaja Tempo Traveller, Innova Crysta & Toyota Fortuner on rent in Indore. Tour packages for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur & Rajasthan. Call +91 99269 00522.', 'https://omtripandtravels.com/', 'OM Trip and Travels — Luxury Urbania & Tempo Traveller Rental in Indore', 'Indore\'s trusted group travel partner for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Jaipur, Udaipur & MP/Rajasthan tours.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (2, 'fleet', 'Our Fleet — Force Urbania, Maharaja Tempo Traveller, Innova Crysta & Fortuner | OM Trip and Travels', 'Compare and book clean AC white Force Urbania, 1x1 Maharaja Tempo Traveller, 12/17-Seater Tempo Traveller, Innova Crysta & Fortuner in Indore with verified drivers.', 'https://omtripandtravels.com/fleet', 'Our Vehicle Fleet in Indore | OM Trip and Travels', 'Explore 17-Seater Force Urbania, Maharaja Tempo Traveller, Innova Crysta & Fortuner available for rent in Indore.', 'https://omtripandtravels.com/assets/images/vehicles/urbania.png', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (3, 'packages', 'Tour Packages from Indore | Ujjain, Khatu Shyam Ji, Sanwaliya Seth, Jaipur & Rajasthan', 'Explore curated group tour packages from Indore: Ujjain Mahakaleshwar, Omkareshwar, Maheshwar-Mandu, Pachmarhi, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur & Udaipur.', 'https://omtripandtravels.com/packages', 'MP & Rajasthan Tour Packages from Indore | OM Trip and Travels', 'Customizable group travel packages for Mahakaleshwar Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh & Rajasthan.', 'https://omtripandtravels.com/assets/images/packages/khatu-shyam.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (4, 'about', 'About Us | Urbania & Tempo Traveller Specialists | OM Trip and Travels Indore', 'Learn about OM Trip and Travels, Indore\'s premier car rental and group tour specialist providing safe, sanitized AC Force Urbania, Tempo Traveller & SUVs.', 'https://omtripandtravels.com/about', 'About OM Trip and Travels — Indore', 'Trusted by 5,000+ families and corporate groups for pilgrimages, weddings, and outstation tours across MP & Rajasthan.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (5, 'contact', 'Contact Us | Cab & Tempo Traveller Booking Indore (+91 99269 00522)', 'Contact OM Trip and Travels at Scheme 54 Vijay Nagar, Indore for instant quotes on Force Urbania, Tempo Traveller, Innova Crysta, and tour packages.', 'https://omtripandtravels.com/contact', 'Contact OM Trip and Travels Indore', 'Call or WhatsApp +91 99269 00522 for instant vehicle quotes in Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (6, 'airport-transfers', 'Indore Airport Taxi & Group Transfers | Devi Ahilyabai Holkar Airport (IDR)', 'Book punctual 24/7 Indore Airport pickup & drop taxis, Force Urbania, Innova Crysta, and Tempo Travellers from Devi Ahilyabai Holkar Airport to Ujjain, Indore & outstation.', 'https://omtripandtravels.com/airport-transfers', '24x7 Indore Airport Cab & Urbania Transfers', 'On-time airport transfers at Devi Ahilyabai Holkar Airport (IDR) to Indore hotels, Ujjain & Omkareshwar.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (7, 'booking', 'Booking Request | Hire Urbania, Tempo Traveller & SUV in Indore', 'Request a quick callback and quotation for Force Urbania, Maharaja Tempo Traveller, Innova Crysta, or tour packages from Indore. Call +91 99269 00522.', 'https://omtripandtravels.com/booking', 'Quick Booking Enquiry | OM Trip and Travels Indore', 'Submit your trip dates and group size for instant transparent pricing with zero hidden charges.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (8, 'gallery', 'Fleet & Tour Photo Gallery | OM Trip and Travels Indore', 'View real photos of our white Force Urbania, Maharaja Tempo Traveller, Innova Crysta, Fortuner, and MP & Rajasthan pilgrimage destinations.', 'https://omtripandtravels.com/gallery', 'Photo Gallery | OM Trip and Travels Indore', 'Browse our modern fleet and spiritual & heritage destination photos.', 'https://omtripandtravels.com/assets/images/vehicles/urbania.png', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (9, 'testimonials', 'Customer Reviews & Testimonials | OM Trip and Travels Indore', 'Read genuine 5-star reviews from families, pilgrims, wedding planners, and corporate teams who travelled with OM Trip and Travels Indore.', 'https://omtripandtravels.com/testimonials', 'Customer Reviews | OM Trip and Travels Indore', 'Verified feedback from our happy travellers across Ujjain, Omkareshwar, Khatu Shyam Ji & Rajasthan.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (10, 'faq', 'Frequently Asked Questions (FAQ) | OM Trip and Travels Indore', 'Answers on Force Urbania & Tempo Traveller per-km rates, driver allowance, state border taxes, AC comfort, and booking policies in Indore.', 'https://omtripandtravels.com/faq', 'FAQs | OM Trip and Travels Indore', 'Everything you need to know before booking your group vehicle or pilgrimage tour from Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (11, 'blog', 'Travel Guides & Tips Blog | Indore, MP & Rajasthan Tours | OM Trip and Travels', 'Helpful road trip guides for Mahakaleshwar Ujjain darshan, Force Urbania vs Tempo Traveller comparisons, and top getaways near Indore.', 'https://omtripandtravels.com/blog', 'Travel Blog & Road Trip Guides | OM Trip and Travels', 'Expert guides for planning spiritual and family trips from Indore across MP and Rajasthan.', 'https://omtripandtravels.com/assets/images/packages/ujjain.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (12, 'privacy', 'Privacy Policy | OM Trip and Travels Indore', 'Privacy policy detailing how OM Trip and Travels handles and protects customer booking enquiries and contact information.', 'https://omtripandtravels.com/privacy', 'Privacy Policy | OM Trip and Travels', 'Learn how OM Trip and Travels protects your personal enquiry data.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (13, 'terms', 'Terms and Conditions | OM Trip and Travels Indore', 'Vehicle rental terms, interstate permit rules, toll/parking guidelines, and booking policies of OM Trip and Travels, Indore.', 'https://omtripandtravels.com/terms', 'Terms & Conditions | OM Trip and Travels', 'Rental policies and booking guidelines for OM Trip and Travels, Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 09:40:19');

SET FOREIGN_KEY_CHECKS = 1;
