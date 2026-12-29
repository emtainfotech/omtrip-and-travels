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
-- Generated: 2026-12-29 13:26:47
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
INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `updated_at`) VALUES (13, 'footer_about', 'OM Trip and Travels is an Indore-based fleet and group tour operator. We run Force Urbania vans, 14+1, 16+1, 25+1 and Maharaja Tempo Travellers, Innova Crysta and Toyota Fortuner for family yatras, weddings and outstation trips across MP and Rajasthan.', 'textarea', 'general', 'Footer About Text', '2026-11-05 10:26:10');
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
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (3, 3, 'Toyota Innova Crysta', 'innova-crysta', '7+1 Configuration* (7 Passengers + 1 Driver, variant confirmed on booking). Versatile premium MPV for 4-7 guests, airport pickups & family road trips.', '<p>The <strong>Toyota Innova Crysta</strong> is the most versatile MPV in our fleet, offering better passenger and luggage flexibility than a typical SUV while staying easy to manoeuvre in city and highway traffic.</p><ul><li><strong>Seating Note (*Variant Dependent):</strong> Configured up to <strong>7 Passengers + 1 Driver</strong> depending on captain or bench seat variant — exact layout is confirmed when you book.</li><li><strong>Luggage Guidance:</strong> Great for 4–6 passengers with family suitcases, or up to 7 passengers with small bags. If 7 guests are travelling with large suitcases, consider Force Urbania Maharaja for extra comfort.</li></ul>', 7, '4-6 Large Suitcases (Boot + Fold Option)', 1, '[\"7+1 Pax Config (Variant*)\",\"Dual-Zone AC\",\"Captain \\/ Bench Options\",\"Touchscreen Infotainment\",\"GPS Tracked\"]', '[\"4-7 Guests Family Travel\",\"Indore Airport Transfers\",\"Long-Distance Outstation\",\"Corporate Guests\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/innova-crysta.png', 1, 7, 1, 'Toyota Innova Crysta (7+1) on Rent in Indore | OM Trip and Travels', 'Book white Toyota Innova Crysta in Indore (up to 7 passengers + driver) for airport pickups, Ujjain darshan, corporate travel and family tours.', '/assets/images/vehicles/innova-crysta.png', '2026-11-05 10:26:10', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (4, 3, 'Toyota Fortuner', 'toyota-fortuner', 'Up to 6 Passengers + 1 Driver (6+1). Best for 1-4 guests (up to 6 pax) wanting flagship SUV comfort, VIP arrivals and executive travel.', '<p>The <strong>Toyota Fortuner</strong> is our flagship luxury SUV choice, ideal for <strong>1–4 passengers (up to 6+1 max)</strong> seeking premium comfort, executive presence and confident highway/ghat capability.</p><ul><li><strong>Choose Fortuner When:</strong> You have a small group with moderate luggage and prefer a commanding SUV for business trips, weddings or VIP transfers. (For 4–7 guests carrying heavy family luggage, Innova Crysta or Urbania gives more boot space.)</li></ul>', 6, '4-5 Medium Suitcases', 1, '[\"Up to 6+1 Pax Config\",\"Dual-Zone Climate Control\",\"Tan Leather Interior\",\"Flagship SUV Ride\",\"Premium Infotainment\"]', '[\"1-6 Guests VIP Travel\",\"Weddings & Executive\",\"Business & Long Drives\",\"Airport VIP Pickups\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/vehicles/fortuner.png', 1, 8, 1, 'Toyota Fortuner Luxury SUV Rental in Indore | OM Trip and Travels', 'Hire white Toyota Fortuner SUV in Indore (up to 6 passengers + driver) for weddings, VIP guests, corporate executives and outstation road trips.', '/assets/images/vehicles/fortuner.png', '2026-11-05 10:26:10', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (6, 2, '15 Seater Force Traveller', '14-seater-tempo-traveller', '14+1 Configuration (14 Passengers + 1 Driver). Practical group Traveller with quilted pushback seats, USB ports and carrier space for 10-14 guests.', '<p>The <strong>15 Seater Force Traveller (14+1 configuration — 14 Passengers + 1 Driver)</strong> is a practical choice when your group of 10–14 travellers is too large for an Innova Crysta but does not require a bigger coach.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 10–14 passengers with small to moderate bags.</li><li><strong>Luggage Note:</strong> Comfortable for 10 passengers with small bags; if carrying 10+ large suitcases, consider upgrading to the 17 Seater or Force Urbania Maharaja for extra room.</li><li><strong>Cabin Features:</strong> Quilted pushback seats, powerful dual AC with individual vents, USB charging and rooftop luggage carrier.</li></ul>', 14, '14-16 Bags + Rooftop Carrier', 1, '[\"14+1 Passenger Config\",\"Powerful Dual AC\",\"USB Charging Ports\",\"Individual AC Vents\",\"Music System\",\"Rooftop Luggage Carrier\"]', '[\"10-14 Guests Family Holidays\",\"Mahakaleshwar & Omkareshwar\",\"Khatu Shyam & Jaipur\",\"Airport Group Transfers\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', 1, 2, 1, '15 Seater Force Traveller (14+1) on Rent in Indore | OM Trip and Travels', 'Book 15 Seater Force Traveller (14 Passengers + 1 Driver) in Indore with pushback seats and AC for Ujjain, Omkareshwar, Khatu Shyam Ji and family tours.', '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', '2026-12-29 09:22:40', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (7, 2, '17 Seater Force Traveller', '16-seater-tempo-traveller', '16+1 Configuration (16 Passengers + 1 Driver). High-roof AC Traveller for weddings, pilgrimages and larger family groups of 14-16 guests.', '<p>The <strong>17 Seater Force Traveller (16+1 configuration — 16 Passengers + 1 Driver)</strong> offers extra seating and overhead storage for groups of 14–16 guests who need more space than a 15 Seater.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 14–16 passengers for family functions, weddings and religious yatras.</li><li><strong>Luggage &amp; Cabin:</strong> High-roof cabin with overhead luggage racks keeps the aisle clutter-free alongside rooftop carrier space.</li><li><strong>Outstation Ready:</strong> Reclining seats, individual AC louvers, music system and All-India tourist permit.</li></ul>', 16, '16-18 Suitcases + Overhead Racks & Carrier', 1, '[\"16+1 Passenger Config\",\"High-Roof Cabin\",\"Individual AC Vents\",\"Overhead Luggage Racks\",\"Premium Audio System\",\"GPS Tracked\"]', '[\"14-16 Guests Group Tours\",\"Weddings & Family Functions\",\"Pilgrimage Yatras\",\"Mathura & Agra Circuit\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', 1, 3, 1, '17 Seater Force Traveller (16+1) on Rent in Indore | OM Trip and Travels', 'Hire 17 Seater Force Traveller (16 Passengers + 1 Driver) in Indore for weddings, pilgrimages, college trips and outstation highway travel.', '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', '2026-12-29 09:22:40', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (8, 2, '26 Seater Force Traveller', '25-seater-tempo-traveller', '25+1 Configuration (25 Passengers + 1 Driver). Largest mini-bus style Traveller for 23-25 guests, wedding baraats, sangat and organised tours.', '<p>The <strong>26 Seater Force Traveller (25+1 configuration — 25 Passengers + 1 Driver)</strong> is our largest Traveller option, built for moving 23–25 guests together in one spacious AC coach.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 23–25 passengers on large family trips, wedding baraats, sangat journeys and organised outstation tours.</li><li><strong>Amenities:</strong> Pushback seats, wooden-finish flooring, overhead luggage bays, rear boot/rooftop carrier and mic &amp; audio system.</li></ul>', 25, '25+ Suitcases + Separate Luggage Boot', 1, '[\"25+1 Coach Config\",\"High-Capacity AC\",\"Overhead Luggage Racks\",\"Wooden Finish Flooring\",\"Music & Mic System\",\"Long-Route Suspension\"]', '[\"23-25 Guests Large Groups\",\"Large Wedding Baraat\",\"Sangat & Organised Yatras\",\"Corporate & College Tours\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', 1, 6, 1, '26 Seater Force Traveller (25+1) & Mini Bus on Rent in Indore | OM Trip and Travels', 'Book 26 Seater Force Traveller (25 Passengers + 1 Driver) AC coach in Indore for weddings, sangat tours, pilgrimages and large group travel.', '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', '2026-12-29 09:22:40', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (11, 1, 'Force Urbania Maharaja', 'force-urbania-maharaja', 'Premium luxury van with 1x1 reclining captain seats (7 to 16 pax config), quiet monocoque cabin, roof-mounted AC vents and USB ports.', '<p>The <strong>Force Urbania Maharaja</strong> is the step up from an SUV or MPV when your priority is space, quiet highway cruising, and group comfort. Built on Force Motors\' modern monocoque platform powered by the 2,596 cc FM2.6CR diesel engine (114 bhp, 350 Nm torque), it handles outstation routes and ghat climbs smoothly.</p><ul><li><strong>Best Suited For (7 to 16 Guests):</strong> Vehicle-specific 1x1 Maharaja pushback captain configurations ideal when you want everyone travelling together rather than using two cars.</li><li><strong>Safety &amp; Ride Quality:</strong> All-wheel disc brakes with ABS &amp; EBD, dual airbags, reverse parking assist and independent front suspension.</li><li><strong>Cabin Comfort &amp; Luggage:</strong> High-capacity roof-mounted AC with individual louvers per seat, USB charging ports, warm LED ambient ceiling lighting and spacious rear luggage storage.</li></ul><p>Recommended for family holidays, Ujjain &amp; Omkareshwar pilgrimages, Jaipur/Udaipur heritage tours, weddings and corporate executive movement.</p>', 12, '12-16 Suitcases + Wide Rear Boot', 1, '[\"1x1 Maharaja Captain Seats\",\"Roof AC + Individual Vents\",\"Monocoque Quiet Cabin\",\"ABS + EBD & 4-Wheel Disc\",\"USB Charging at Seats\",\"LED Ambient Cabin & TV\"]', '[\"Larger Family Groups (7-16)\",\"Pilgrimages (Ujjain \\/ Rajasthan)\",\"Weddings & VIP Guests\",\"Corporate Executive Tours\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg', 1, 1, 1, 'Force Urbania Maharaja Luxury Van on Rent in Indore | OM Trip and Travels', 'Hire Force Urbania Maharaja (7 to 16 pax 1x1 VIP cabin) in Indore with monocoque ride, individual AC vents and experienced driver for Ujjain, Rajasthan and wedding tours.', '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg', '2026-12-29 13:11:35', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (12, 2, '21 Seater Force Traveller', '21-seater-force-traveller', '20+1 Configuration (20 Passengers + 1 Driver). Designed for 17-20 guests travelling together on multi-day religious tours, weddings or corporate trips.', '<p>The <strong>21 Seater Force Traveller (20+1 configuration — 20 Passengers + 1 Driver)</strong> keeps larger families, corporate teams and yatra groups of 17–20 travellers in one vehicle instead of splitting across multiple cars.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 17–20 passengers with moderate luggage on multi-day highway trips.</li><li><strong>Comfort &amp; Storage:</strong> Pushback reclining seats, roof-mounted AC, overhead interior racks and rooftop luggage carrier. If carrying heavy luggage for 20 guests, talk to us for extra luggage planning or upgrading to the 23/26 Seater.</li></ul>', 20, '20 Suitcases + Overhead Racks & Carrier', 1, '[\"20+1 Passenger Config\",\"High-Roof Wide Body\",\"Roof-Mounted AC\",\"Pushback Seats\",\"Overhead Storage Racks\",\"All-India Tourist Permit\"]', '[\"17-20 Guests Large Families\",\"Corporate Group Tours\",\"Multi-Day Religious Tours\",\"Wedding Guest Movement\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', 1, 4, 1, '21 Seater Force Traveller (20+1) on Rent in Indore | OM Trip and Travels', 'Book 21 Seater Force Traveller (20 Passengers + 1 Driver) in Indore for large family holidays, corporate groups and religious tours.', '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '2026-12-29 13:26:43', '2026-12-29 13:26:43');
INSERT INTO `vehicles` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (13, 2, '23 Seater Force Traveller', '23-seater-force-traveller', '22+1 Configuration (22 Passengers + 1 Driver). Spacious group coach for 20-22 guests heading to weddings, sangat yatras and outstation tours.', '<p>The <strong>23 Seater Force Traveller (22+1 configuration — 22 Passengers + 1 Driver)</strong> gives families, wedding baraats and religious groups the convenience of staying together across long routes.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 20–22 passengers with comfortable legroom and luggage flexibility.</li><li><strong>Coach Features:</strong> High-capacity AC cooling, cushioned pushback seating, mic &amp; music system, wide centre aisle and carrier storage.</li></ul>', 22, '22 Suitcases + Overhead Bays & Carrier', 1, '[\"22+1 Passenger Config\",\"High-Capacity AC\",\"Pushback Reclining Seats\",\"Overhead Luggage Racks\",\"Music & Mic System\",\"Long-Route Suspension\"]', '[\"20-22 Guests Group Tours\",\"Weddings & Baraat Transfer\",\"Pilgrimage & Sangat Yatras\",\"Avoid Multiple Vehicles\"]', NULL, 'On Request — Best Price Guaranteed', '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', 1, 5, 1, '23 Seater Force Traveller (22+1) on Rent in Indore | OM Trip and Travels', 'Hire 23 Seater Force Traveller (22 Passengers + 1 Driver) in Indore for weddings, sangat tours, pilgrimages and large group road trips.', '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '2026-12-29 13:26:43', '2026-12-29 13:26:43');

-- Table: vehicle_images (55 rows)
TRUNCATE TABLE `vehicle_images`;
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (167, 11, '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg', 'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain', 1, 1, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (168, 11, '/assets/images/fleet/urbania-maharaja/jaipur-sunset-urbania-by-hawa-mahal.jpg', 'Force Urbania Maharaja at Hawa Mahal Jaipur', 2, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (169, 11, '/assets/images/fleet/urbania-maharaja/sunset-urbania-by-udaipur-lake.jpg', 'Force Urbania Maharaja by Udaipur Lake Pichola', 3, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (170, 11, '/assets/images/fleet/urbania-maharaja/omkareshwar-sunset-urbania-van.jpg', 'Force Urbania Maharaja at Omkareshwar Narmada Ghat', 4, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (171, 11, '/assets/images/fleet/urbania-maharaja/urbania-van-at-sanchi-stupa.jpg', 'Force Urbania Maharaja at Sanchi Stupa', 5, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (172, 11, '/assets/images/fleet/urbania-maharaja/luxury-urbania-maharaja-van-interior.jpg', 'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', 6, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (173, 11, '/assets/images/fleet/urbania-maharaja/luxury-minibus-interior-with-om-branding.jpg', 'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', 7, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (174, 11, '/assets/images/fleet/urbania-maharaja/luxury-van-interior-with-travel-signage.jpg', 'Force Urbania Maharaja Overhead Storage and Individual AC Vents', 8, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (175, 6, '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', '15 Seater Force Traveller (14+1) at Mahakaleshwar Temple Ujjain', 1, 1, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (176, 6, '/assets/images/fleet/14-seater/omkareshwar-sunset-traveller-advertisement.jpg', '15 Seater Force Traveller (14+1) Omkareshwar Sunset Tour', 2, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (177, 6, '/assets/images/fleet/14-seater/khatushyam-ji-temple-journey.jpg', '15 Seater Force Traveller (14+1) Khatu Shyam Ji Temple Journey', 3, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (178, 6, '/assets/images/fleet/14-seater/jaipur-traveller-at-amber-fort.jpg', '15 Seater Force Traveller (14+1) at Amber Fort Jaipur', 4, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (179, 6, '/assets/images/fleet/14-seater/maheshwar-sunset-journey-by-traveller.jpg', '15 Seater Force Traveller (14+1) Maheshwar Narmada Ghat', 5, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (180, 6, '/assets/images/fleet/14-seater/panchmarhi-getaway-with-om-traveller.jpg', '15 Seater Force Traveller (14+1) Pachmarhi Hills Getaway', 6, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (181, 6, '/assets/images/fleet/14-seater/ayodhya-temple-tour-traveller-van.jpg', '15 Seater Force Traveller (14+1) Ayodhya Temple Tour', 7, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (182, 6, '/assets/images/fleet/14-seater/premium-14-1-tempo-traveller-interior.jpg', '15 Seater Force Traveller (14+1) Quilted Cabin Interior', 8, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (183, 6, '/assets/images/fleet/14-seater/beige-luxury-minibus-interior.jpg', '15 Seater Force Traveller (14+1) Beige Reclining Cabin', 9, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (184, 6, '/assets/images/fleet/14-seater/luxury-minibus-cabin-interior.jpg', '15 Seater Force Traveller (14+1) AC & LED Lighting Interior', 10, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (185, 7, '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg', '17 Seater Force Traveller (16+1) at Buland Darwaza', 1, 1, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (186, 7, '/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg', '17 Seater Force Traveller (16+1) Dhuandhar Waterfall Tour', 2, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (187, 7, '/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg', '17 Seater Force Traveller (16+1) Mathura Vrindavan Yatra', 3, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (188, 7, '/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg', '17 Seater Force Traveller (16+1) Statue of Unity Tour', 4, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (189, 7, '/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg', '17 Seater Force Traveller (16+1) Luxury Cabin Interior', 5, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (190, 7, '/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg', '17 Seater Force Traveller (16+1) Spacious Aisle & Luggage Racks', 6, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (191, 12, '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '21 Seater Force Traveller (20+1) Mount Abu Lakeside Tour', 1, 1, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (192, 12, '/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg', '21 Seater Force Traveller (20+1) Outstation Highway Tour', 2, 0, '2026-12-29 13:26:44');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (193, 12, '/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg', '21 Seater Force Traveller (20+1) Hill Station Group Tour', 3, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (194, 12, '/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg', '21 Seater Force Traveller (20+1) Pushback Seating Cabin', 4, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (195, 12, '/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg', '21 Seater Force Traveller (20+1) OM Trip and Travels Interior', 5, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (196, 12, '/assets/images/vehicles/tempo-traveller.png', '21 Seater Force Traveller White Exterior Profile', 6, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (197, 13, '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '23 Seater Force Traveller (22+1) Pilgrimage Group Coach', 1, 1, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (198, 13, '/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg', '23 Seater Force Traveller (22+1) Outstation Family Tour', 2, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (199, 13, '/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg', '23 Seater Force Traveller (22+1) Heritage Excursion', 3, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (200, 13, '/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg', '23 Seater Force Traveller (22+1) Wide Aisle AC Cabin', 4, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (201, 13, '/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg', '23 Seater Force Traveller (22+1) Overhead Racks & Pushback Seats', 5, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (202, 13, '/assets/images/vehicles/tempo-traveller-interior.png', '23 Seater Force Traveller Passenger Cabin View', 6, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (203, 8, '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg', '26 Seater Force Traveller (25+1) Ladakh Highway Tour', 1, 1, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (204, 8, '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '26 Seater Force Traveller (25+1) Vaishno Devi Yatra', 2, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (205, 8, '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '26 Seater Force Traveller (25+1) Mount Abu Tour', 3, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (206, 8, '/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg', '26 Seater Force Traveller (25+1) Nainital Lake Tour', 4, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (207, 8, '/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg', '26 Seater Force Traveller (25+1) Kerala Tour', 5, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (208, 8, '/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg', '26 Seater Force Traveller (25+1) Luxury Coach Interior', 6, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (209, 8, '/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg', '26 Seater Force Traveller (25+1) Branded Pushback Seating', 7, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (210, 3, '/assets/images/vehicles/innova-crysta.png', 'Toyota Innova Crysta White Studio Exterior', 1, 1, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (211, 3, '/assets/images/fleet/innova/toyota-innova-by-the-red-fort.jpg', 'OM Trip and Travels Innova Crysta at Red Fort', 2, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (212, 3, '/assets/images/fleet/innova/white-innova-crysta-on-a-green-road.jpg', 'White Innova Crysta Outstation Highway Tour', 3, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (213, 3, '/assets/images/fleet/innova/white-toyota-innova-crysta-on-scenic-road.jpg', 'White Toyota Innova Crysta Scenic Valley Drive', 4, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (214, 3, '/assets/images/fleet/innova/spacious-toyota-innova-crysta-interior.jpg', 'Spacious Toyota Innova Crysta Beige Leather Interior', 5, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (215, 3, '/assets/images/fleet/innova/toyota-innova-crysta-cabin-view.jpg', 'Toyota Innova Crysta Dashboard & Steering Cabin', 6, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (216, 4, '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner White Exterior Profile', 1, 1, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (217, 4, '/assets/images/fleet/fortuner/white-fortuner-by-goa-coast.jpg', 'OM Trip and Travels White Fortuner Coastal Drive', 2, 0, '2026-12-29 13:26:45');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (218, 4, '/assets/images/fleet/fortuner/white-fortuner-by-kerala-backwaters.jpg', 'White Toyota Fortuner Luxury Backwaters Drive', 3, 0, '2026-12-29 13:26:46');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (219, 4, '/assets/images/fleet/fortuner/white-toyota-fortuner-by-goa-beach.jpg', 'White Toyota Fortuner VIP Beach Tour', 4, 0, '2026-12-29 13:26:46');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (220, 4, '/assets/images/fleet/fortuner/toyota-fortuner-tan-leather-cabin-by-kerala-backwaters.jpg', 'Toyota Fortuner Tan Leather Passenger Cabin', 5, 0, '2026-12-29 13:26:46');
INSERT INTO `vehicle_images` (`id`, `vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES (221, 4, '/assets/images/fleet/fortuner/toyota-fortuner-cabin-at-tropical-sunset.jpg', 'Toyota Fortuner Front Cockpit & Infotainment Dashboard', 6, 0, '2026-12-29 13:26:46');

-- Table: tour_packages (13 rows)
TRUNCATE TABLE `tour_packages`;
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (1, 'Indore to Ujjain Darshan', 'indore-to-ujjain', 'Same-day Indore to Ujjain cab or van for Mahakaleshwar Jyotirlinga, Mahakal Lok, Harsiddhi and Kal Bhairav darshan.', '<p>Experience the divine Mahakaleshwar Jyotirlinga in Ujjain, just 55 km from Indore.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Temple VIP Entry\nMeals', 1, 0, 'Indore → Ujjain → Indore', 'Indore', 'Ujjain', NULL, 'On Request', '/assets/images/packages/ujjain.jpg', 1, 1, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-12-29 09:47:23');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (2, 'Indore to Omkareshwar Darshan', 'indore-to-omkareshwar', 'Full-day Narmada pilgrimage from Indore covering Omkareshwar and Mamleshwar Jyotirlinga.', '<p>Peaceful spiritual pilgrimage to Omkareshwar and Mamleshwar Jyotirlinga temples.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Boat Rides\nFood & Puja', 1, 0, 'Indore → Omkareshwar → Indore', 'Indore', 'Omkareshwar', NULL, 'On Request', '/assets/images/packages/omkareshwar.jpg', 1, 2, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-12-29 09:47:23');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (3, 'Maheshwar & Mandu Heritage Tour', 'maheshwar-mandu-tour', 'Day tour from Indore to Ahilya Bai Fort & Narmada Ghats in Maheshwar, plus Jahaz Mahal in Mandu.', '<p>The ultimate heritage circuit of Central India.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nTolls and Parking', 'Monument Entry\nMeals', 1, 0, 'Indore → Maheshwar → Mandu → Indore', 'Indore', 'Maheshwar & Mandu', NULL, 'On Request', '/assets/images/packages/mandu.jpg', 1, 3, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-12-29 09:47:23');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (4, 'Indore to Pachmarhi Hill Tour', 'indore-to-pachmarhi', '3-day Satpura hill station road trip from Indore to Pachmarhi viewpoints, caves and waterfalls.', '<p>Scenic 3-day getaway to the only hill station in Madhya Pradesh.</p>', NULL, 'AC Vehicle with Driver\nFuel Charges\nDriver Allowance', 'Hotel Booking\nForest Permits', 3, 2, 'Indore → Pachmarhi → Indore', 'Indore', 'Pachmarhi', NULL, 'On Request', '/assets/images/packages/pachmarhi.jpg', 1, 4, 1, NULL, NULL, NULL, '2026-11-05 10:26:10', '2026-12-29 09:47:23');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (5, 'Indore to Shirdi Tour', 'indore-to-shirdi', 'Comfortable overnight road trip from Indore to Shirdi Sai Baba Temple with family or yatra groups.', '<p>Shirdi, the sacred abode of Sai Baba, is a revered pilgrimage destination approximately 500 km from Indore. Our comfortable Urbania and Tempo Travellers make overnight group travel easy, restful and safe.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Hotel accommodation\nTemple VIP Darshan Pass\nFood & Meals', 2, 1, 'Indore → Shirdi → Indore', 'Indore', 'Shirdi', NULL, 'On Request', '/assets/images/packages/shirdi.jpg', 1, 5, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (6, 'Indore to Khajuraho Tour', 'indore-to-khajuraho', '2-day heritage tour from Indore to the stone temples and forts of Khajuraho.', '<p>Khajuraho Group of Monuments is a UNESCO World Heritage Site famous for its stunning Nagara-style temples adorned with intricate carvings. Located 370 km from Indore.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Monument entry tickets\nGuide fees\nMeals & Hotel', 2, 1, 'Indore → Khajuraho → Indore', 'Indore', 'Khajuraho', NULL, 'On Request', '/assets/images/packages/khajuraho.jpg', 1, 6, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (7, 'Dwarka & Somnath Yatra', 'dwarka-somnath-yatra', '4-day family pilgrimage from Indore to Dwarkadhish Temple, Nageshwar Jyotirlinga and Somnath.', '<p>Embark on a divine journey to Dwarka (Lord Krishna\'s kingdom) and Somnath (the first Jyotirlinga). Both temples are located in Gujarat, approximately 700-750 km from Indore, making this a 3-4 night pilgrimage tour.</p>', NULL, 'AC Vehicle with driver\nFuel charges\nDriver allowance\nAll toll and parking', 'Hotel stays\nFood & Meals\nPersonal expenses', 4, 3, 'Indore → Dwarka → Somnath → Indore', 'Indore', 'Dwarka & Somnath', NULL, 'On Request', '/assets/images/packages/dwarka.jpg', 1, 7, 1, NULL, NULL, NULL, '2026-11-05 11:16:31', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (8, 'Indore to Khatu Shyam Ji & Salasar Balaji Darshan', 'indore-to-khatu-shyam-ji', '3-day Rajasthan darshan yatra from Indore covering Khatu Shyam Ji Temple (Sikar) and Salasar Balaji.', '<p>Embark on a deeply spiritual yatra from Indore to <strong>Shri Khatu Shyam Ji Mandir</strong> in Sikar, Rajasthan, along with darshan at <strong>Salasar Balaji Temple</strong> and optional sightseeing in Jaipur.</p><p>Located in the Shekhawati region of Rajasthan, Khatu Shyam Ji (Barbarik) attracts lakhs of devotees every month. Our experienced highway drivers and pushback-seat AC Force Urbania, Maharaja Tempo Traveller, and Innova Crysta ensure a peaceful and comfortable family or group journey.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Jaipur / Khatu Shyam Ji</strong><br><span class=\"text-muted\">Evening/Night or early morning departure from Indore via Kota–Jaipur highway. En-route rest stops at clean highway restaurants. Arrive near Khatu Shyam Ji / Ringas and check in.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Khatu Shyam Ji &amp; Salasar Balaji Darshan</strong><br><span class=\"text-muted\">Morning holy darshan at Shri Khatu Shyam Ji Temple &amp; Shyam Kund. Later proceed to Salasar Balaji Dham (approx. 105 km) for Hanuman ji darshan. Night stay or drive towards Jaipur.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Jaipur Sightseeing &amp; Return to Indore</strong><br><span class=\"text-muted\">Optional visit to Birla Mandir / Moti Dungri Ganesh Ji or Hawa Mahal in Jaipur before departing smoothly back to Indore.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nState Border Tax (MP & Rajasthan)\nDriver Allowance & Parking', 'Hotel Accommodation\nVIP Darshan Passes\nFood, Meals & Personal Expenses', 3, 2, 'Indore → Jaipur → Khatu Shyam Ji → Salasar Balaji → Indore', 'Indore', 'Khatu Shyam Ji, Rajasthan', NULL, 'On Request — Best Group Rates', '/assets/images/packages/khatu-shyam.jpg', 0, 8, 1, 'Indore to Khatu Shyam Ji & Salasar Balaji Tour Package | OM Trip and Travels', 'Book Tempo Traveller, Force Urbania, or Innova Crysta from Indore to Khatu Shyam Ji and Salasar Balaji Darshan in Rajasthan. Safe 24x7 group pilgrimage transport.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (9, 'Indore to Sanwaliya Seth Mandir & Chittorgarh Darshan', 'indore-to-sanwaliya-seth', 'Weekend trip from Indore via Neemuch to Shri Sanwaliya Seth Ji Mandir (Mandaphia) and Chittorgarh Fort.', '<p>Visit the famous <strong>Shri Sanwaliya Seth Mandir</strong> in Mandaphia (Chittorgarh district, Rajasthan) — revered across Malwa and Mewar by devotees and business families alike — combined with the majestic <strong>Chittorgarh Fort</strong>.</p><p>Just ~290 km from Indore via Ratlam and Neemuch, this route is ideal for a 1-day express darshan or a relaxed 2-day family pilgrimage trip.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Neemuch &rarr; Sanwaliya Seth Mandir</strong><br><span class=\"text-muted\">Early morning pickup from Indore (5:00 AM). Smooth highway drive via Ratlam, Mandsaur, and Neemuch. Reach Mandaphia for Shri Sanwaliya Seth Ji Darshan &amp; Aarti.</span></div>\n            <div class=\"mb-0\"><strong>Day 2: Chittorgarh Fort &amp; Return to Indore</strong><br><span class=\"text-muted\">Visit the UNESCO World Heritage Chittorgarh Fort (Vijay Stambh, Rana Kumbha Palace, Padmini Palace &amp; Meera Mandir) before returning comfortably to Indore by evening.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking', 'Hotel Stay & Meals\nFort Entry Tickets\nTemple Offerings', 2, 1, 'Indore → Neemuch → Sanwaliya Seth → Chittorgarh → Indore', 'Indore', 'Sanwaliya Seth & Chittorgarh', NULL, 'On Request — 1 & 2 Day Options', '/assets/images/packages/sanwaliya-seth.jpg', 0, 9, 1, 'Indore to Sanwaliya Seth Mandir & Chittorgarh Tour | OM Trip and Travels', 'Hire Urbania, Tempo Traveller or SUV from Indore to Sanwaliya Seth Mandir Mandaphia and Chittorgarh Fort. Affordable pilgrimage taxi packages.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (10, 'Chittorgarh Fort, Nathdwara & Udaipur Heritage Tour', 'indore-to-chittorgarh-udaipur', 'Heritage & darshan circuit from Indore covering Chittorgarh Fort, Lake City Udaipur and Shrinathji Nathdwara.', '<p>Experience the pride of Mewar with our <strong>Chittorgarh Fort &amp; Udaipur Royal Tour</strong> from Indore. Walk through India\'s largest hilltop fortress at Chittorgarh, seek blessings at Shrinathji Temple in Nathdwara, and enjoy sunset views over Lake Pichola in Udaipur.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Chittorgarh Fort &rarr; Udaipur</strong><br><span class=\"text-muted\">Morning departure from Indore. Explore Chittorgarh Fort including Vijay Stambh, Kirti Stambh, Gaumukh Reservoir, and Padmini Palace. Continue to Udaipur for overnight stay.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Udaipur City Palace &amp; Lakes Sightseeing</strong><br><span class=\"text-muted\">Visit City Palace, Jagdish Temple, Saheliyon Ki Bari, Fateh Sagar Lake, and enjoy evening boating at Lake Pichola.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Nathdwara (Shrinathji) &amp; Eklingji &rarr; Return to Indore</strong><br><span class=\"text-muted\">Morning darshan at Eklingji Temple &amp; Shrinathji Temple in Nathdwara (plus optional Sanwaliya Seth stop) before driving back to Indore.</span></div>\n        ', 'AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Border Tax\nDriver Allowance & Parking', 'Hotel Booking & Meals\nBoat Rides & Monument Tickets\nLocal Guide Fees', 3, 2, 'Indore → Chittorgarh Fort → Udaipur → Nathdwara → Indore', 'Indore', 'Chittorgarh & Udaipur', NULL, 'On Request — Group & Family Friendly', '/assets/images/packages/chittorgarh.jpg', 0, 10, 1, 'Indore to Chittorgarh Fort & Udaipur Tour Package | OM Trip and Travels', 'Book Indore to Chittorgarh Fort, Nathdwara Shrinathji & Udaipur Lake City tour in Tempo Traveller, Force Urbania, or Innova Crysta.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (11, 'Indore to Jaipur Pink City & Ajmer–Pushkar Tour', 'indore-to-jaipur', 'Jaipur Pink City tour from Indore covering Hawa Mahal, Amber Fort, City Palace, Ajmer Sharif and Pushkar.', '<p>Discover Rajasthan\'s vibrant capital on our <strong>Indore to Jaipur, Ajmer &amp; Pushkar Tour</strong>. Ideal for families, wedding guests, and corporate groups travelling in spacious AC Force Urbania, Maharaja Tempo Traveller, or Toyota Innova Crysta.</p><p>Cover iconic Jaipur landmarks — Amber Fort, Hawa Mahal, Jal Mahal, Jantar Mantar, City Palace, and Chokhi Dhani — along with sacred Pushkar Lake &amp; Ajmer.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Jaipur</strong><br><span class=\"text-muted\">Morning pickup from Indore and scenic drive via Kota–Bundi highway. Check in at Jaipur and visit Birla Mandir / Chokhi Dhani village dinner in the evening.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Jaipur Heritage Sightseeing</strong><br><span class=\"text-muted\">Full-day Jaipur tour: Amber Fort, Jal Mahal, Hawa Mahal, City Palace, Jantar Mantar, and colourful Johari &amp; Bapu Bazaar shopping.</span></div>\n            <div class=\"mb-3\"><strong>Day 3: Jaipur &rarr; Ajmer &amp; Pushkar</strong><br><span class=\"text-muted\">Drive to Ajmer Dargah Sharif and holy Pushkar Lake &amp; Lord Brahma Temple (only major Brahma temple in the world).</span></div>\n            <div class=\"mb-0\"><strong>Day 4: Pushkar / Ajmer &rarr; Return to Indore</strong><br><span class=\"text-muted\">Relaxed morning departure after breakfast, arriving back in Indore by evening/night.</span></div>\n        ', 'AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking', 'Hotel Accommodation\nMonument Entry Tickets & Elephant/Jeep Rides\nFood & Meals', 4, 3, 'Indore → Jaipur → Ajmer → Pushkar → Indore', 'Indore', 'Jaipur, Ajmer & Pushkar', NULL, 'On Request — Customized Itineraries', '/assets/images/packages/jaipur.jpg', 0, 11, 1, 'Indore to Jaipur, Ajmer & Pushkar Tour Package | OM Trip and Travels', 'Rent Force Urbania, Maharaja Tempo Traveller, or Innova Crysta from Indore for Jaipur Pink City, Amber Fort, Ajmer & Pushkar tours.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (12, 'Udaipur City of Lakes & Nathdwara Shrinathji Tour', 'indore-to-udaipur-nathdwara', '3-day Mewar trip from Indore to Sanwaliya Seth, Udaipur lakes and Shrinathji Temple at Nathdwara.', '<p>Experience the Venice of the East on a serene family trip from Indore to <strong>Udaipur &amp; Nathdwara</strong>. Enjoy royal palaces, boat rides on Lake Pichola, Monsoon Palace views, and peaceful darshan at Shrinathji Mandir in Nathdwara.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Sanwaliya Seth &rarr; Udaipur</strong><br><span class=\"text-muted\">Morning departure from Indore with optional darshan stop at Sanwaliya Seth Mandir. Reach Udaipur by afternoon, visit Fateh Sagar Lake &amp; Bagore Ki Haveli evening folk show.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Royal Udaipur Sightseeing</strong><br><span class=\"text-muted\">Explore City Palace Museum, Jagdish Temple, Pichola Lake boating, Karni Mata Ropeway, and Sajjangarh (Monsoon Palace) sunset.</span></div>\n            <div class=\"mb-0\"><strong>Day 3: Eklingji &amp; Nathdwara Shrinathji &rarr; Indore</strong><br><span class=\"text-muted\">Seek blessings at Eklingji Temple &amp; Shri Nathji Temple in Nathdwara before returning to Indore.</span></div>\n        ', 'AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Tax\nDriver Allowance & Parking', 'Hotel Stays & Meals\nBoat & Ropeway Tickets\nPalace Entry Fees', 3, 2, 'Indore → Sanwaliya Seth → Udaipur → Nathdwara → Indore', 'Indore', 'Udaipur & Nathdwara, Rajasthan', NULL, 'On Request — Best Rates', '/assets/images/packages/udaipur.jpg', 0, 12, 1, 'Indore to Udaipur & Nathdwara Shrinathji Tour Package | OM Trip and Travels', 'Book luxury Tempo Traveller, Urbania or SUV from Indore to Udaipur, Lake Pichola, Eklingji and Nathdwara Shrinathji Temple.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');
INSERT INTO `tour_packages` (`id`, `name`, `slug`, `short_description`, `description`, `itinerary`, `inclusions`, `exclusions`, `duration_days`, `duration_nights`, `route`, `origin`, `destination`, `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`, `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`) VALUES (13, 'Complete Rajasthan Royal Heritage Tour', 'indore-to-rajasthan-grand-tour', '7-day Rajasthan road trip from Indore covering Udaipur, Jodhpur, Jaisalmer Fort and Jaipur.', '<p>Experience the full majesty of Royal Rajasthan with our <strong>Complete Rajasthan Grand Tour</strong> departing from Indore. Travel together in luxury with 1x1 reclining Maharaja Tempo Travellers or Force Urbania 17-Seaters built for long, fatigue-free desert &amp; heritage circuits.</p><p>Covers the Pink City (<strong>Jaipur</strong>), Blue City (<strong>Jodhpur Mehrangarh Fort</strong>), Golden City &amp; Sam Sand Dunes (<strong>Jaisalmer</strong>), and City of Lakes (<strong>Udaipur</strong>) — with optional extensions to Khatu Shyam Ji, Pushkar, or Mount Abu.</p>', '\n            <div class=\"mb-3\"><strong>Day 1: Indore &rarr; Chittorgarh &rarr; Udaipur</strong><br><span class=\"text-muted\">Depart Indore early morning, visit Chittorgarh Fort en route, and arrive in Udaipur for evening lakeside leisure.</span></div>\n            <div class=\"mb-3\"><strong>Day 2: Udaipur Sightseeing &rarr; Jodhpur</strong><br><span class=\"text-muted\">Morning Udaipur City Palace tour, then drive via Ranakpur Jain Temple to Jodhpur (The Blue City).</span></div>\n            <div class=\"mb-3\"><strong>Day 3: Jodhpur Mehrangarh Fort &rarr; Jaisalmer</strong><br><span class=\"text-muted\">Visit majestic Mehrangarh Fort, Jaswant Thada &amp; Umaid Bhawan Palace, then head toward Jaisalmer.</span></div>\n            <div class=\"mb-3\"><strong>Day 4: Jaisalmer Golden Fort &amp; Sam Sand Dunes</strong><br><span class=\"text-muted\">Explore Sonar Quila (Jaisalmer Fort) &amp; Patwon Ki Haveli, followed by sunset camel safari and cultural night at Sam Sand Dunes.</span></div>\n            <div class=\"mb-3\"><strong>Day 5: Jaisalmer &rarr; Bikaner / Pushkar &rarr; Jaipur</strong><br><span class=\"text-muted\">Journey toward Jaipur with sightseeing stops along the way.</span></div>\n            <div class=\"mb-3\"><strong>Day 6: Jaipur Pink City &amp; Khatu Shyam Ji Option</strong><br><span class=\"text-muted\">Full-day Jaipur Amber Fort, Hawa Mahal, City Palace tour (or morning excursion to Khatu Shyam Ji).</span></div>\n            <div class=\"mb-0\"><strong>Day 7: Jaipur &rarr; Return to Indore</strong><br><span class=\"text-muted\">Drive back smoothly to Indore with unforgettable royal Rajasthan memories.</span></div>\n        ', 'Luxury AC Urbania / Tempo Traveller / SUV\nFuel, Driver Allowance & All Tolls\nRajasthan Inter-District & State Taxes\n24x7 Trip Support', 'Hotels & Desert Camp Stay\nMonument Tickets & Camel Safari\nMeals & Personal Expenses', 7, 6, 'Indore → Udaipur → Jodhpur → Jaisalmer → Jaipur → Indore', 'Indore', 'All Rajasthan (Udaipur, Jodhpur, Jaisalmer, Jaipur)', NULL, 'On Request — Fully Customizable', '/assets/images/packages/rajasthan.jpg', 0, 13, 1, 'Complete Rajasthan Tour Package from Indore (Jaipur, Udaipur, Jodhpur, Jaisalmer) | OM Trip and Travels', 'Book 7-day Complete Rajasthan Heritage Tour from Indore by Force Urbania or Maharaja Tempo Traveller covering Udaipur, Chittorgarh, Jodhpur, Jaisalmer & Jaipur.', NULL, '2026-12-03 06:52:05', '2026-12-29 09:47:24');

-- Table: package_vehicles (26 rows)
TRUNCATE TABLE `package_vehicles`;
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (1, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (2, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (3, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (4, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (5, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (6, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (7, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (8, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (9, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (10, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (11, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (12, 4);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 3);
INSERT INTO `package_vehicles` (`package_id`, `vehicle_id`) VALUES (13, 4);

-- Table: blog_posts (3 rows)
TRUNCATE TABLE `blog_posts`;
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (1, 2, NULL, 'Planning Mahakaleshwar Darshan from Indore: Timings, Route and Vehicle Tips', 'mahakaleshwar-darshan-guide-from-indore', 'Travelling from Indore to Ujjain for Mahakaleshwar darshan takes around 75 minutes by road. Here is what to know about temple entry, parking, Bhasma Aarti passes and choosing the right cab or van.', '<h2>Indore to Ujjain by Road</h2><p>The highway between Indore and Ujjain is roughly 55 km and usually takes 1 to 1.5 hours depending on traffic near Sanwer and Ujjain entry points. Most families leave Indore early morning or late evening so they have plenty of time around the Mahakal Lok corridor.</p><h2>Temple Darshan &amp; Bhasma Aarti Notes</h2><p>Regular darshan runs through the day, while Bhasma Aarti entry early in the morning requires advance online permission from the temple trust with original ID proof. If you are travelling with senior citizens or kids, afternoon slots after lunch are often calmer.</p><h2>Choosing Your Vehicle</h2><ul><li><strong>4 to 7 passengers:</strong> Toyota Innova Crysta or Fortuner handles the highway smoothly and fits easily in temple parking lots.</li><li><strong>10 to 17 passengers:</strong> A 14+1, 16+1 Tempo Traveller or Force Urbania keeps the whole family in one vehicle instead of splitting across three cars.</li><li><strong>Large groups (18 to 25 people):</strong> A 25+1 Seater Tempo Traveller Coach gives everyone pushback seats and space for prasad and bags.</li></ul><p>Most guests also cover Harsiddhi Mata, Kal Bhairav, and Mangalnath on the same day before returning to Indore for dinner.</p>', '/assets/images/packages/ujjain.jpg', NULL, 'published', '2026-01-15 09:00:00', 'Mahakaleshwar Darshan Guide from Indore | OM Trip and Travels Blog', 'Complete guide to Mahakaleshwar Jyotirlinga darshan from Indore. Temple timings, tips, best cab options. Book Urbania or Tempo Traveller for group travel.', 2, '2026-11-27 04:52:43', '2026-12-29 09:47:23');
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (2, 3, NULL, '7 Road Trips Near Indore You Can Cover in 1 or 2 Days', 'top-places-to-visit-near-indore', 'Indore sits right in the middle of Malwa, making it easy to reach Ujjain, Omkareshwar, Maheshwar, Mandu and nearby hill spots in a single weekend with family or friends.', '<h2>Easy Weekend Drives from Indore</h2><p>You do not need a week of leave for a good road trip out of Indore. Several popular temples, forts and monsoon waterfalls sit within 55 to 210 km on well-paved highways.</p><h2>1. Ujjain (55 km)</h2><p>Start with Mahakaleshwar Jyotirlinga and the Mahakal Lok walkway, then visit Harsiddhi Temple, Kal Bhairav and Ram Ghat by evening.</p><h2>2. Omkareshwar (80 km)</h2><p>A scenic ghat drive takes you to Omkareshwar and Mamleshwar Jyotirlinga on the Narmada river. Combining Omkareshwar with Maheshwar works well for a full-day family trip.</p><h2>3. Maheshwar &amp; Mandu (95 to 105 km)</h2><p>Walk along Ahilya Fort and the stone ghats at Maheshwar in the morning, then drive up to Mandu for Jahaz Mahal and Rani Roopmati Pavilion before sunset.</p><h2>4. Jam Gate &amp; Choral Dam (45 to 55 km)</h2><p>Popular with college groups and Sunday family outings, especially between July and February.</p><h2>5. Hanuwantiya &amp; Sailani Island (115 to 140 km)</h2><p>Great backwater views along Indira Sagar dam, easily covered in an Innova or 14+1 Tempo Traveller.</p><h2>6. Pachmarhi (340 km, Overnight)</h2><p>Madhya Pradesh\'s only hill station takes about 7 hours from Indore. A Force Urbania or 14+1 Tempo Traveller makes the Satpura ghats easy for 10 to 16 travelers.</p><h2>7. Sanwaliya Seth &amp; Chittorgarh (240 to 270 km)</h2><p>Leave Indore at 5 AM in an Innova Crysta or Tempo Traveller to reach Mandaphia for darshan and explore Chittorgarh Fort before heading back.</p>', '/assets/images/packages/mandu.jpg', NULL, 'published', '2026-01-20 10:00:00', 'Top 7 Places to Visit Near Indore Within 200 km | OM Trip and Travels', 'Discover the best weekend getaways near Indore within 200 km. Ujjain, Omkareshwar, Maheshwar, Pachmarhi & more. Book a cab or Tempo Traveller today.', 0, '2026-11-27 04:52:43', '2026-12-29 09:47:23');
INSERT INTO `blog_posts` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `og_image`, `status`, `published_at`, `meta_title`, `meta_description`, `views`, `created_at`, `updated_at`) VALUES (3, 1, NULL, 'Force Urbania vs Tempo Traveller: Which Van Fits Your Group Better?', 'why-force-urbania-luxury-van-group-travel', 'Both Force Urbania and 14+1 / 16+1 Tempo Travellers are popular in Indore for family and outstation trips. Here is a practical comparison to help you pick.', '<h2>Picking the Right Van for Your Trip</h2><p>When a family or office group of 10 to 20 people books a trip out of Indore, the most common question on our desk is whether to take a Force Urbania or a Tempo Traveller.</p><h2>When Force Urbania Makes Sense</h2><ul><li>Long highway trips to Jaipur, Udaipur, Khatu Shyam Ji, Shirdi or Dwarka where quiet cabin acoustics and individual AC vents make 8-hour drives much easier.</li><li>Corporate guests, wedding family VIPs, and elderly travelers who appreciate easy step-in height and wide recliner seats.</li></ul><h2>When 14+1, 16+1 or 25+1 Tempo Traveller Works Best</h2><ul><li>Budget-friendly group yatras, school picnics, and big wedding teams where luggage carrier space and high seating capacity matter most.</li><li>Tighter hilly parking or budget multi-day circuits across MP where 14+1 and 16+1 Travellers remain strong value.</li></ul><p>Still unsure? Call our Vijay Nagar desk at +91 99269 00522 with your headcount and route, and we will share real photos and exact rates for both options.</p>', '/assets/images/vehicles/urbania.png', NULL, 'published', '2026-02-01 11:00:00', 'Why Force Urbania is the Best Luxury Van for Group Travel | OM Trip and Travels', 'Discover why Force Urbania on rent in Indore is the premier luxury van for family yatra, weddings, and outstation tours. Book today at best rates.', 1, '2026-11-27 04:52:43', '2026-12-29 09:47:23');

-- Table: testimonials (3 rows)
TRUNCATE TABLE `testimonials`;
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'Rajesh Sharma', 'Business Owner', 'Indore', NULL, 5, 'Booked the 17-seater Force Urbania for 15 family members going from Vijay Nagar to Ujjain and Omkareshwar. Seats were super comfortable for our parents and the driver Ramesh ji knew all parking spots near the temple.', 'Force Urbania 17 Seater', 1, 1, 1, '2026-11-05 10:26:10');
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Priya Patel', 'Software Engineer', 'Vijay Nagar, Indore', NULL, 5, 'Took a white Innova Crysta for an early 5 AM Indore airport pickup followed by a 2-day Maheshwar trip. Car arrived 15 minutes early, AC cooling was great, and billing stayed exact to our WhatsApp quote.', 'Toyota Innova Crysta', 1, 2, 1, '2026-11-05 10:26:10');
INSERT INTO `testimonials` (`id`, `name`, `designation`, `location`, `photo`, `rating`, `review`, `vehicle_booked`, `is_featured`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Amitabh Verma', 'Tour Coordinator', 'Bhopal', NULL, 5, 'Hired two Tempo Travellers for our office team outing to Pachmarhi. Both vehicles climbed the ghats smoothly and had working music & charging points for everyone.', 'Tempo Traveller 17 Seater', 1, 3, 1, '2026-11-05 10:26:10');

-- Table: gallery_items (55 rows)
TRUNCATE TABLE `gallery_items`;
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Toyota Innova Crysta AC Premium', '/assets/images/vehicles/innova-crysta.png', 'Toyota Innova Crysta AC Premium', 'Fleet', 4, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (5, 'Toyota Fortuner Luxury 4x4 SUV', '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner Luxury 4x4 SUV', 'Fleet', 5, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (6, 'Mahakaleshwar Ujjain Evening Aarti', '/assets/images/packages/ujjain.jpg', 'Mahakaleshwar Ujjain Evening Aarti', 'Tours', 6, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (7, 'Omkareshwar Jyotirlinga on Narmada River', '/assets/images/packages/omkareshwar.jpg', 'Omkareshwar Jyotirlinga on Narmada River', 'Tours', 7, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (8, 'Maheshwar Ahilya Fort & Ghats', '/assets/images/packages/mandu.jpg', 'Maheshwar Ahilya Fort & Ghats', 'Tours', 8, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (9, 'Pachmarhi Hill Station & Satpura Valley', '/assets/images/packages/pachmarhi.jpg', 'Pachmarhi Hill Station & Satpura Valley', 'Tours', 9, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (10, 'Shirdi Sai Baba Samadhi Mandir Yatra', '/assets/images/packages/shirdi.jpg', 'Shirdi Sai Baba Samadhi Mandir Yatra', 'Tours', 10, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (11, 'Khajuraho UNESCO World Heritage Temples', '/assets/images/packages/khajuraho.jpg', 'Khajuraho UNESCO World Heritage Temples', 'Tours', 11, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (12, 'Indore to Bhopal Scenic Highway Tour', '/assets/images/banners/banner-bhopal.jpg', 'Indore to Bhopal Scenic Highway Tour', 'Tours', 12, 1, '2026-11-27 04:52:43');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (16, 'Toyota Innova Crysta Premium Captain Seats', '/assets/images/vehicles/innova-crysta.png', 'Innova Crysta Cabin Interior', 'Fleet Interior', 16, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (17, 'Toyota Fortuner Plush Leather Interior', '/assets/images/vehicles/fortuner.png', 'Toyota Fortuner Rear & Cabin Interior', 'Fleet Interior', 17, 1, '2026-12-26 11:20:40');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (20, 'Toyota Innova Crysta Premium Captain Seats', '/assets/images/vehicles/innova-crysta-interior.png', 'Innova Crysta Cabin Interior', 'Fleet Interior', 16, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (21, 'Toyota Fortuner Plush Leather Interior', '/assets/images/vehicles/fortuner-interior.png', 'Toyota Fortuner Rear & Cabin Interior', 'Fleet Interior', 17, 1, '2026-12-26 11:50:54');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (23, 'Maharaja Luxury AC Coach on Outstation Tour', '/assets/images/vehicles/maharaja-scenic.png', 'White Maharaja Tempo Traveller Scenic Tour', 'Our Fleet', 19, 1, '2026-12-26 11:50:54');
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
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (66, 'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain', '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg', 'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain', 'Urbania Maharaja', 5, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (67, 'Force Urbania Maharaja at Hawa Mahal Jaipur', '/assets/images/fleet/urbania-maharaja/jaipur-sunset-urbania-by-hawa-mahal.jpg', 'Force Urbania Maharaja at Hawa Mahal Jaipur', 'Urbania Maharaja', 6, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (68, 'Force Urbania Maharaja by Udaipur Lake Pichola', '/assets/images/fleet/urbania-maharaja/sunset-urbania-by-udaipur-lake.jpg', 'Force Urbania Maharaja by Udaipur Lake Pichola', 'Urbania Maharaja', 7, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (69, 'Force Urbania Maharaja at Omkareshwar Narmada Ghat', '/assets/images/fleet/urbania-maharaja/omkareshwar-sunset-urbania-van.jpg', 'Force Urbania Maharaja at Omkareshwar Narmada Ghat', 'Urbania Maharaja', 8, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (70, 'Force Urbania Maharaja at Sanchi Stupa', '/assets/images/fleet/urbania-maharaja/urbania-van-at-sanchi-stupa.jpg', 'Force Urbania Maharaja at Sanchi Stupa', 'Urbania Maharaja', 9, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (71, 'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', '/assets/images/fleet/urbania-maharaja/luxury-urbania-maharaja-van-interior.jpg', 'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', 'Urbania Maharaja', 10, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (72, 'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', '/assets/images/fleet/urbania-maharaja/luxury-minibus-interior-with-om-branding.jpg', 'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', 'Urbania Maharaja', 11, 1, '2026-12-29 13:26:46');
INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (73, 'Force Urbania Maharaja Overhead Storage and Individual AC Vents', '/assets/images/fleet/urbania-maharaja/luxury-van-interior-with-travel-signage.jpg', 'Force Urbania Maharaja Overhead Storage and Individual AC Vents', 'Urbania Maharaja', 12, 1, '2026-12-29 13:26:46');

-- Table: faqs (6 rows)
TRUNCATE TABLE `faqs`;
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (1, 'How do I confirm my vehicle booking with OM Trip and Travels?', 'Call +91 99269 00522 / +91 98262 58844 or message us on WhatsApp with your trip dates, route, passenger count and luggage details. No online card payment is needed to hold your booking.', 'Booking', 1, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (2, 'Are all vehicles air-conditioned?', 'Yes. Every Force Urbania Maharaja, Force Traveller (14+1, 16+1, 20+1, 22+1, 25+1), Toyota Innova Crysta and Toyota Fortuner in our fleet comes with working front and rear AC.', 'Fleet', 2, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (3, 'Do you provide pickup from Indore Airport or Railway Station?', 'Yes, we handle 24/7 pickups across Vijay Nagar, Palasia, Rau, Super Corridor, Indore Junction Railway Station and Devi Ahilyabai Holkar Airport (IDR).', 'Services', 3, 1, '2026-11-05 10:26:10');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (4, 'Can we rent Urbania or Tempo Traveller for outstation trips outside MP?', 'Yes. Our commercial fleet holds All-India tourist permits for trips from Indore to Rajasthan (Khatu Shyam Ji, Jaipur, Udaipur), Gujarat (Dwarka, Somnath, Statue of Unity), Shirdi, Mathura and beyond.', 'Booking', 4, 1, '2026-11-05 10:26:11');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (5, 'Why do 15, 17, 21, 23 and 26 Seater Force Travellers mention 14+1, 16+1, 20+1, 22+1 and 25+1?', 'Commercial Traveller names include the driver seat, while the passenger configuration shows actual guest seats + 1 driver: 15 Seater (14+1), 17 Seater (16+1), 21 Seater (20+1), 23 Seater (22+1) and 26 Seater (25+1). Innova Crysta offers up to 7+1 depending on variant, and Toyota Fortuner seats up to 6+1.', 'Fleet', 5, 1, '2026-12-29 13:26:46');
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`) VALUES (6, 'Should we choose a vehicle based only on passenger headcount?', 'No — always factor luggage alongside passengers. For example, 7 guests with small backpacks fit comfortably in a Toyota Innova Crysta, whereas 7 guests carrying large suitcases travel better in a Force Urbania Maharaja. Similarly, 10 guests with small bags fit a 15 Seater (14+1), while heavy suitcases suit a larger Traveller or Urbania.', 'Fleet', 6, 1, '2026-12-29 13:26:46');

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
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (1, 'home', 'OM Trip and Travels | Force Urbania, Tempo Traveller & Car Rental in Indore', 'Book Force Urbania 17-Seater, Maharaja 1x1, 14+1, 16+1 & 25+1 Tempo Travellers, Innova Crysta and Fortuner in Indore. Trips for Ujjain, Omkareshwar, Khatu Shyam Ji and Rajasthan. Call +91 99269 00522.', 'https://omtripandtravels.com/', 'OM Trip and Travels | Force Urbania & Tempo Traveller Rental in Indore', 'Clean AC vans, Tempo Travellers and SUVs from Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth and Rajasthan.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (2, 'fleet', 'Our Fleet | Force Urbania, 14+1, 16+1, 25+1 Tempo Traveller, Innova & Fortuner', 'Compare seating and book white Force Urbania, Maharaja 1x1, 14+1, 16+1 and 25+1 Tempo Travellers, Innova Crysta and Toyota Fortuner in Indore with verified drivers.', 'https://omtripandtravels.com/fleet', 'Our Vehicle Fleet in Indore | OM Trip and Travels', 'Hire Force Urbania, 14+1, 16+1, 25+1 Tempo Travellers, Innova Crysta and Fortuner in Indore.', 'https://omtripandtravels.com/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (3, 'packages', 'Tour Packages from Indore | Ujjain, Khatu Shyam Ji, Sanwaliya Seth & Rajasthan', 'Custom road trip and temple darshan packages from Indore to Ujjain Mahakaleshwar, Omkareshwar, Maheshwar, Mandu, Pachmarhi, Khatu Shyam Ji, Sanwaliya Seth and Jaipur.', 'https://omtripandtravels.com/packages', 'MP & Rajasthan Tour Packages from Indore | OM Trip and Travels', 'Family and group packages from Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh and Jaipur.', 'https://omtripandtravels.com/assets/images/packages/khatu-shyam.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (4, 'about', 'About Us | Force Urbania & Tempo Traveller Desk in Indore | OM Trip and Travels', 'Meet OM Trip and Travels in Vijay Nagar, Indore. We run Force Urbania, Maharaja, 14+1, 16+1 and 25+1 Tempo Travellers, Innova Crysta and Fortuner for group travel.', 'https://omtripandtravels.com/about', 'About OM Trip and Travels, Indore', 'Local Indore vehicle fleet serving families, weddings and pilgrimages across MP and Rajasthan.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (5, 'contact', 'Contact Us | Cab & Tempo Traveller Booking Indore (+91 99269 00522)', 'Call +91 99269 00522 or +91 98262 58844, or visit OM Trip and Travels at Scheme 54 Vijay Nagar, Indore for Force Urbania, Tempo Traveller and cab quotes.', 'https://omtripandtravels.com/contact', 'Contact OM Trip and Travels, Indore', 'Call or WhatsApp +91 99269 00522 for direct vehicle availability and quotes in Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (6, 'airport-transfers', 'Indore Airport Taxi & Group Transfers | Devi Ahilyabai Holkar Airport (IDR)', 'Book on-time pickup and drop cabs, Force Urbania vans and Tempo Travellers at Devi Ahilyabai Holkar Airport (IDR) for Indore city, Ujjain and outstation travel.', 'https://omtripandtravels.com/airport-transfers', '24x7 Indore Airport Cab & Urbania Transfers', 'Timely pickups at Devi Ahilyabai Holkar Airport (IDR) to Indore hotels, Ujjain and Omkareshwar.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:46');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (7, 'booking', 'Booking Request | Hire Urbania, Tempo Traveller & SUV in Indore', 'Send your dates, pickup point and group size for Force Urbania, Tempo Traveller, Innova Crysta or Fortuner quotes from Indore. Call +91 99269 00522.', 'https://omtripandtravels.com/booking', 'Quick Booking Request | OM Trip and Travels Indore', 'Share your travel dates and headcount for direct rates with no online payment needed.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (8, 'gallery', 'Fleet & Tour Photo Gallery | OM Trip and Travels Indore', 'View photos of our Force Urbania, Maharaja, 14+1, 16+1 and 25+1 Tempo Travellers, Innova Crysta, Fortuner, and MP & Rajasthan routes.', 'https://omtripandtravels.com/gallery', 'Photo Gallery | OM Trip and Travels Indore', 'Browse exterior and cabin photos of our Indore fleet and pilgrimage routes.', 'https://omtripandtravels.com/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (9, 'testimonials', 'Customer Reviews & Feedback | OM Trip and Travels Indore', 'Read real reviews from families, wedding planners and corporate teams who hired Force Urbania, Tempo Travellers and SUVs from OM Trip and Travels Indore.', 'https://omtripandtravels.com/testimonials', 'Customer Reviews | OM Trip and Travels Indore', 'Customer feedback from trips to Ujjain, Omkareshwar, Pachmarhi, Khatu Shyam Ji and Rajasthan.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (10, 'faq', 'Frequently Asked Questions | Booking & Fare Info | OM Trip and Travels Indore', 'Answers on Force Urbania & Tempo Traveller rates, driver bhatta, state border taxes, AC comfort and outstation booking from Indore.', 'https://omtripandtravels.com/faq', 'FAQs | OM Trip and Travels Indore', 'Helpful answers before booking your group van or SUV from Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (11, 'blog', 'Travel Guides & Road Trip Blog | Indore, MP & Rajasthan | OM Trip and Travels', 'Practical travel notes for Mahakaleshwar Ujjain darshan, Urbania vs Tempo Traveller selection and weekend road trips from Indore.', 'https://omtripandtravels.com/blog', 'Travel Blog & Road Trip Guides | OM Trip and Travels', 'Route notes and trip planning tips from Indore across MP and Rajasthan.', 'https://omtripandtravels.com/assets/images/packages/ujjain.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (12, 'privacy', 'Privacy Policy | OM Trip and Travels Indore', 'Privacy policy explaining how OM Trip and Travels handles and protects enquiry and booking contact details.', 'https://omtripandtravels.com/privacy', 'Privacy Policy | OM Trip and Travels', 'How OM Trip and Travels handles your enquiry contact details.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:47');
INSERT INTO `pages_seo` (`id`, `page_key`, `title`, `meta_description`, `canonical`, `og_title`, `og_description`, `og_image`, `schema_json`, `updated_at`) VALUES (13, 'terms', 'Terms and Conditions | OM Trip and Travels Indore', 'Standard rental terms, interstate permit rules, toll/parking notes and booking policy of OM Trip and Travels, Indore.', 'https://omtripandtravels.com/terms', 'Terms & Conditions | OM Trip and Travels', 'Vehicle rental terms and booking rules for OM Trip and Travels, Indore.', 'https://omtripandtravels.com/assets/images/og-default.jpg', NULL, '2026-12-29 13:26:47');

SET FOREIGN_KEY_CHECKS = 1;
