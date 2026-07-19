-- CosmeticShop: Add brands (run in phpMyAdmin / cPanel before adding products with brand_id)
-- Table: brands (id, name, slug, logo, sort_order, is_active, created_at, updated_at)

INSERT INTO `brands` (`name`, `slug`, `logo`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
('CeraVe', 'cerave', NULL, 1, 1, NOW(), NOW()),
('The Ordinary', 'the-ordinary', NULL, 2, 1, NOW(), NOW()),
('Cosrx', 'cosrx', NULL, 3, 1, NOW(), NOW()),
('Medicube', 'medicube', NULL, 4, 1, NOW(), NOW()),
('Centella', 'centella', NULL, 5, 1, NOW(), NOW()),
('Anua', 'anua', NULL, 6, 1, NOW(), NOW()),
('St Ives', 'st-ives', NULL, 7, 1, NOW(), NOW()),
('Vaseline', 'vaseline', NULL, 8, 1, NOW(), NOW()),
('Garnier', 'garnier', NULL, 9, 1, NOW(), NOW()),
('La Roche-Posay', 'la-roche-posay', NULL, 10, 1, NOW(), NOW()),
('Neutrogena', 'neutrogena', NULL, 11, 1, NOW(), NOW());

-- තව brands: ඉහත වගේ line එක copy කරලා name, slug වෙනස් කරන්න. slug unique විය යුතුයි.
