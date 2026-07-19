-- CosmeticShop: Delete existing categories and insert Shop-by-Category list
-- Run this in phpMyAdmin / cPanel. Products will have category_id set to NULL (FK: nullOnDelete).

-- 1) Remove all existing categories
-- If DELETE fails (foreign key), run this first then DELETE again:
--   UPDATE `products` SET `category_id` = NULL;
DELETE FROM `categories`;

-- 2) Insert the categories that appear in "SHOP BY CATEGORY" (home + nav)
INSERT INTO `categories` (`name`, `slug`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Men', 'men', 'fas fa-male', 1, 1, NOW(), NOW()),
('Women', 'women', 'fas fa-female', 2, 1, NOW(), NOW()),
('Fragrance', 'fragrance', 'fas fa-spray-can', 3, 1, NOW(), NOW()),
('Colour Cosmetic', 'colour-cosmetic', 'fas fa-palette', 4, 1, NOW(), NOW()),
('Sun Protection', 'sun-protection', 'fas fa-sun', 5, 1, NOW(), NOW()),
('Vitamin & Supplements', 'vitamin-supplements', 'fas fa-pills', 6, 1, NOW(), NOW()),
('Tools | Gadgets & Accessories', 'tools-gadgets-accessories', 'fas fa-tools', 7, 1, NOW(), NOW()),
('Mother & Baby Care', 'mother-baby-care', 'fas fa-baby-carriage', 8, 1, NOW(), NOW()),
('Fashion & Style', 'fashion-style', 'fas fa-tshirt', 9, 1, NOW(), NOW()),
('Home & Life Style', 'home-life-style', 'fas fa-home', 10, 1, NOW(), NOW()),
('Hair Care', 'hair-care', 'fas fa-cut', 11, 1, NOW(), NOW()),
('Face Care', 'face-care', 'fas fa-leaf', 12, 1, NOW(), NOW()),
('Body Care', 'body-care', 'fas fa-hand-sparkles', 13, 1, NOW(), NOW());
