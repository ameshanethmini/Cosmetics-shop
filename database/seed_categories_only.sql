-- ============================================================
-- seed_categories_only.sql
-- ============================================================
-- USE your_database_name;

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
