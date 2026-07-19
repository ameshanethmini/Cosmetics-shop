-- ============================================================
-- CosmeticShop: Manual MySQL – Migrations + Seeders
-- Run this in your MySQL client (phpMyAdmin, MySQL Workbench, etc.)
--
-- 1. Select your database: USE your_database_name;
-- 2. Fresh DB: run full file (migrations + seeders).
-- 3. Already have tables: run only the SEEDERS section at the bottom.
-- 4. If you get "Duplicate column name": that column exists – skip that ALTER or run only seeders.
-- 5. Admin login: email = admin@cosmeticsshop.lk, password = admin123
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- MIGRATIONS (Laravel migration order)
-- ------------------------------------------------------------

-- 1. users, password_reset_tokens, sessions
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. is_admin on users (skip if column already exists)
ALTER TABLE `users` ADD COLUMN `is_admin` tinyint(1) NOT NULL DEFAULT 0 AFTER `password`;

-- 3. cache, cache_locks
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. jobs, job_batches, failed_jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(12,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `stock` int NOT NULL DEFAULT 0,
  `sku` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. shipping_zones
CREATE TABLE IF NOT EXISTS `shipping_zones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `regions` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. shipping_rates
CREATE TABLE IF NOT EXISTS `shipping_rates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipping_zone_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_order_amount` decimal(12,2) DEFAULT NULL,
  `estimated_days` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_rates_shipping_zone_id_foreign` (`shipping_zone_id`),
  CONSTRAINT `shipping_rates_shipping_zone_id_foreign` FOREIGN KEY (`shipping_zone_id`) REFERENCES `shipping_zones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `notes` text,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_slug` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. products: category_id
ALTER TABLE `products` ADD COLUMN `category_id` bigint unsigned DEFAULT NULL AFTER `image`;
ALTER TABLE `products` ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

-- 12. payment_methods
CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `label` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` tinyint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_methods_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. payment_settings
CREATE TABLE IF NOT EXISTS `payment_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. orders: deposit_slip columns
ALTER TABLE `orders` ADD COLUMN `deposit_slip_path` varchar(255) DEFAULT NULL AFTER `payment_status`;
ALTER TABLE `orders` ADD COLUMN `deposit_slip_approved_at` timestamp NULL DEFAULT NULL AFTER `deposit_slip_path`;
ALTER TABLE `orders` ADD COLUMN `deposit_slip_approved_by` bigint unsigned DEFAULT NULL AFTER `deposit_slip_approved_at`;
ALTER TABLE `orders` ADD CONSTRAINT `orders_deposit_slip_approved_by_foreign` FOREIGN KEY (`deposit_slip_approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- 15. shipping_districts
CREATE TABLE IF NOT EXISTS `shipping_districts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sort_order` tinyint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipping_districts_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. orders: district
ALTER TABLE `orders` ADD COLUMN `district` varchar(100) DEFAULT NULL AFTER `city`;

-- 17. products: free_shipping, follow_shipping_rules
ALTER TABLE `products` ADD COLUMN `free_shipping` tinyint(1) NOT NULL DEFAULT 0 AFTER `stock`;
ALTER TABLE `products` ADD COLUMN `follow_shipping_rules` tinyint(1) NOT NULL DEFAULT 1 AFTER `free_shipping`;

-- 18. brands
CREATE TABLE IF NOT EXISTS `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `sort_order` tinyint unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. products: brand_id
ALTER TABLE `products` ADD COLUMN `brand_id` bigint unsigned DEFAULT NULL AFTER `category_id`;
ALTER TABLE `products` ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

-- 20. products: barcode
ALTER TABLE `products` ADD COLUMN `barcode` varchar(64) DEFAULT NULL AFTER `sku`;

-- 21. products: product_type
ALTER TABLE `products` ADD COLUMN `product_type` varchar(20) NOT NULL DEFAULT 'single' AFTER `slug`;

-- 22. product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. attributes
CREATE TABLE IF NOT EXISTS `attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attributes_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 24. attribute_terms
CREATE TABLE IF NOT EXISTS `attribute_terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attribute_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attribute_terms_attribute_id_slug_unique` (`attribute_id`,`slug`),
  KEY `attribute_terms_attribute_id_foreign` (`attribute_id`),
  CONSTRAINT `attribute_terms_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 25. product_variations, product_variation_attribute
CREATE TABLE IF NOT EXISTS `product_variations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT 0,
  `barcode` varchar(64) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variations_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_variation_attribute` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_variation_id` bigint unsigned NOT NULL,
  `attribute_term_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variation_attribute_pv_at_unique` (`product_variation_id`,`attribute_term_id`),
  KEY `pva_product_variation_id_foreign` (`product_variation_id`),
  KEY `pva_attribute_term_id_foreign` (`attribute_term_id`),
  CONSTRAINT `pva_attribute_term_id_foreign` FOREIGN KEY (`attribute_term_id`) REFERENCES `attribute_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pva_product_variation_id_foreign` FOREIGN KEY (`product_variation_id`) REFERENCES `product_variations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 26. product_attribute_term
CREATE TABLE IF NOT EXISTS `product_attribute_term` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `attribute_term_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_attribute_term_product_id_attribute_term_id_unique` (`product_id`,`attribute_term_id`),
  KEY `product_attribute_term_product_id_foreign` (`product_id`),
  KEY `product_attribute_term_attribute_term_id_foreign` (`attribute_term_id`),
  CONSTRAINT `product_attribute_term_attribute_term_id_foreign` FOREIGN KEY (`attribute_term_id`) REFERENCES `attribute_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_attribute_term_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 27. products: is_deal_of_the_day
ALTER TABLE `products` ADD COLUMN `is_deal_of_the_day` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_active`;

-- 28. products: sort_order (display order on shop page; lower number = show first)
ALTER TABLE `products` ADD COLUMN `sort_order` int unsigned NOT NULL DEFAULT 0 AFTER `is_active`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- SEEDERS (AdminUser, PaymentMethod, PaymentSettings, Categories, ShippingDistrict, Brands)
-- ------------------------------------------------------------

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `is_admin`, `created_at`, `updated_at`) VALUES
('Admin', 'admin@cosmeticsshop.lk', '$2y$10$pUyl4aTrW.226UPgYDkwqOn0UimX6mo7hlEiO2765WFSCeOmrdbIa', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `password` = VALUES(`password`), `is_admin` = VALUES(`is_admin`), `updated_at` = NOW();

-- Payment methods
INSERT INTO `payment_methods` (`code`, `label`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
('cod', 'Cash on Delivery', 1, 1, NOW(), NOW()),
('card', 'Card (PayHere)', 1, 2, NOW(), NOW()),
('bank', 'Bank Transfer', 1, 3, NOW(), NOW())
ON DUPLICATE KEY UPDATE `label` = VALUES(`label`), `is_active` = VALUES(`is_active`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

-- Payment settings
INSERT INTO `payment_settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('bank_instructions_en', 'Transfer the total amount to the account above. After payment, upload your deposit slip from My Account → Orders → this order. We will confirm your payment after verification.', NOW(), NOW()),
('bank_instructions_si', 'ඉහත ගිණුමට මුළු මුදල බාර්ගන්න. ගෙවීමෙන් පසු මගේ ගිණුම → ඇණවුම් → මෙම ඇණවුමෙන් ඔබේ තැන්පතු ස්ලිප් එක උඩුගත කරන්න. සත්‍යාපනයෙන් පසු අපි ඔබේ ගෙවීම තහවුරු කරන්නෙමු.', NOW(), NOW()),
('bank_instructions_ta', 'மேலுள்ள கணக்கிற்கு மொத்த தொகையை பணம் மாற்றுங்கள். பணம் செலுத்திய பிறகு, எனது கணக்கு → ஆர்டர்கள் → இந்த ஆர்டரில் உங்கள் டெபாசிட் சீட்டை பதிவேற்றவும். சரிபார்ப்பிற்குப் பிறகு உங்கள் பணத்தை நாங்கள் உறுதிப்படுத்துவோம்.', NOW(), NOW())
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `updated_at` = NOW();

-- Categories
INSERT INTO `categories` (`name`, `slug`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Men', 'men', 'fa-male', 1, 1, NOW(), NOW()),
('Women', 'women', 'fa-female', 2, 1, NOW(), NOW()),
('Fragrance', 'fragrance', 'fa-spray-can', 3, 1, NOW(), NOW()),
('Colour Cosmetic', 'colour-cosmetic', 'fa-palette', 4, 1, NOW(), NOW()),
('Sun Protection', 'sun-protection', 'fa-sun', 5, 1, NOW(), NOW()),
('Vitamin & Supplements', 'vitamin-supplements', 'fa-pills', 6, 1, NOW(), NOW()),
('Tools | Gadgets & Accessories', 'tools-gadgets-accessories', 'fa-tools', 7, 1, NOW(), NOW()),
('Mother & Baby Care', 'mother-baby-care', 'fa-baby', 8, 1, NOW(), NOW()),
('Fashion & Style', 'fashion-style', 'fa-tshirt', 9, 1, NOW(), NOW()),
('Home & Life Style', 'home-life-style', 'fa-home', 10, 1, NOW(), NOW()),
('Hair Care', 'hair-care', 'fa-cut', 11, 1, NOW(), NOW()),
('Face Care', 'face-care', 'fa-spa', 12, 1, NOW(), NOW()),
('Body Care', 'body-care', 'fa-hand-sparkles', 13, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `icon` = VALUES(`icon`), `sort_order` = VALUES(`sort_order`), `is_active` = VALUES(`is_active`), `updated_at` = NOW();

-- Shipping districts (25 districts, LKR 350)
INSERT INTO `shipping_districts` (`name`, `price`, `sort_order`, `created_at`, `updated_at`) VALUES
('Ampara', 350.00, 1, NOW(), NOW()),
('Anuradhapura', 350.00, 2, NOW(), NOW()),
('Badulla', 350.00, 3, NOW(), NOW()),
('Batticaloa', 350.00, 4, NOW(), NOW()),
('Colombo', 350.00, 5, NOW(), NOW()),
('Galle', 350.00, 6, NOW(), NOW()),
('Gampaha', 350.00, 7, NOW(), NOW()),
('Hambantota', 350.00, 8, NOW(), NOW()),
('Jaffna', 350.00, 9, NOW(), NOW()),
('Kalutara', 350.00, 10, NOW(), NOW()),
('Kandy', 350.00, 11, NOW(), NOW()),
('Kegalle', 350.00, 12, NOW(), NOW()),
('Kilinochchi', 350.00, 13, NOW(), NOW()),
('Kurunegala', 350.00, 14, NOW(), NOW()),
('Mannar', 350.00, 15, NOW(), NOW()),
('Matale', 350.00, 16, NOW(), NOW()),
('Matara', 350.00, 17, NOW(), NOW()),
('Monaragala', 350.00, 18, NOW(), NOW()),
('Mullaitivu', 350.00, 19, NOW(), NOW()),
('Nuwara Eliya', 350.00, 20, NOW(), NOW()),
('Polonnaruwa', 350.00, 21, NOW(), NOW()),
('Puttalam', 350.00, 22, NOW(), NOW()),
('Ratnapura', 350.00, 23, NOW(), NOW()),
('Trincomalee', 350.00, 24, NOW(), NOW()),
('Vavuniya', 350.00, 25, NOW(), NOW())
ON DUPLICATE KEY UPDATE `price` = VALUES(`price`), `sort_order` = VALUES(`sort_order`), `updated_at` = NOW();

-- Brands
INSERT INTO `brands` (`name`, `slug`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('CeraVe', 'cerave', 1, 1, NOW(), NOW()),
('The Ordinary', 'the-ordinary', 2, 1, NOW(), NOW()),
('Cosrx', 'cosrx', 3, 1, NOW(), NOW()),
('Medicube', 'medicube', 4, 1, NOW(), NOW()),
('Centella', 'centella', 5, 1, NOW(), NOW()),
('Anua', 'anua', 6, 1, NOW(), NOW()),
('St Ives', 'st-ives', 7, 1, NOW(), NOW()),
('Vaseline', 'vaseline', 8, 1, NOW(), NOW()),
('Garnier', 'garnier', 9, 1, NOW(), NOW()),
('La Roche-Posay', 'la-roche-posay', 10, 1, NOW(), NOW()),
('Neutrogena', 'neutrogena', 11, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `sort_order` = VALUES(`sort_order`), `is_active` = VALUES(`is_active`), `updated_at` = NOW();

-- ============================================================
-- End of manual_migrations_and_seeds.sql
-- ============================================================
