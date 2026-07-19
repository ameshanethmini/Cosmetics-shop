-- CosmeticShop: Insert categories manually (run in phpMyAdmin / cPanel)
-- Table: categories (id, name, slug, icon, sort_order, is_active, created_at, updated_at)

INSERT INTO `categories` (`name`, `slug`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('Fragrance', 'fragrance', 'fas fa-spray-can', 1, 1, NOW(), NOW()),
('Face Care', 'face-care', 'fas fa-smile', 2, 1, NOW(), NOW()),
('Body Care', 'body-care', 'fas fa-hand-sparkles', 3, 1, NOW(), NOW()),
('Hair Care', 'hair-care', 'fas fa-pump-soap', 4, 1, NOW(), NOW()),
('Colour Cosmetics', 'colour-cosmetics', 'fas fa-palette', 5, 1, NOW(), NOW()),
('Sun Protection', 'sun-protection', 'fas fa-sun', 6, 1, NOW(), NOW()),
('Skincare', 'skincare', 'fas fa-spa', 7, 1, NOW(), NOW()),
('Makeup', 'makeup', 'fas fa-magic', 8, 1, NOW(), NOW());

-- If you get "Duplicate entry" for slug, the category already exists. Remove that line or use different slugs.
-- To add more later, copy one line and change name, slug, icon, sort_order.
