-- CosmeticShop: Add products to database (run in phpMyAdmin / cPanel)
-- Categories මුලින් run කරන්න: reset_and_insert_categories.sql
-- category_id categories table එකෙන් slug අනුව හොයාගන්නවා නිසා ID අංක මත රඳා නැහැ

INSERT INTO `products` (`name`, `slug`, `description`, `price`, `image`, `category`, `category_id`, `is_active`, `stock`, `sku`, `free_shipping`, `follow_shipping_rules`, `created_at`, `updated_at`)
SELECT 'Sample Fragrance Spray', 'sample-fragrance-spray', 'Premium fragrance spray for daily use.', 2499.00, 'images/product/sample-fragrance.jpg', 'Fragrance', c.id, 1, 10, 'FRG-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'fragrance' LIMIT 1
UNION ALL SELECT 'Face Moisturizer', 'face-moisturizer', 'Hydrating face moisturizer for all skin types.', 1899.00, 'images/product/face-moisturizer.jpg', 'Face Care', c.id, 1, 15, 'FACE-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'face-care' LIMIT 1
UNION ALL SELECT 'Body Lotion', 'body-lotion', 'Nourishing body lotion with natural ingredients.', 1299.00, 'images/product/body-lotion.jpg', 'Body Care', c.id, 1, 20, 'BODY-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'body-care' LIMIT 1
UNION ALL SELECT 'Hair Care Shampoo', 'hair-care-shampoo', 'Gentle shampoo for healthy hair.', 899.00, 'images/product/hair-shampoo.jpg', 'Hair Care', c.id, 1, 25, 'HAIR-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'hair-care' LIMIT 1
UNION ALL SELECT 'Colour Lipstick', 'colour-lipstick', 'Long-lasting colour lipstick.', 1499.00, 'images/product/lipstick.jpg', 'Colour Cosmetic', c.id, 1, 30, 'LIP-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'colour-cosmetic' LIMIT 1
UNION ALL SELECT 'Sun Screen SPF 50', 'sun-screen-spf-50', 'Broad spectrum sun protection SPF 50.', 2199.00, 'images/product/sunscreen.jpg', 'Sun Protection', c.id, 1, 12, 'SUN-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'sun-protection' LIMIT 1
UNION ALL SELECT 'Vitamin C Serum', 'vitamin-c-serum', 'Vitamin C serum for brighter skin.', 3299.00, 'images/product/vitamin-c.jpg', 'Vitamin & Supplements', c.id, 1, 8, 'VIT-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'vitamin-supplements' LIMIT 1
UNION ALL SELECT 'Makeup Brush Set', 'makeup-brush-set', 'Professional makeup brush set.', 1999.00, 'images/product/brush-set.jpg', 'Tools | Gadgets & Accessories', c.id, 1, 15, 'TOOL-001', 0, 1, NOW(), NOW() FROM categories c WHERE c.slug = 'tools-gadgets-accessories' LIMIT 1;

-- තව products: ඉහත වගේ UNION ALL SELECT ... FROM categories c WHERE c.slug = 'slug' LIMIT 1 line එක copy කරලා name, slug, description, price, image, category, sku වෙනස් කරන්න.
-- category slugs: men, women, fragrance, face-care, body-care, hair-care, colour-cosmetic, sun-protection, vitamin-supplements, tools-gadgets-accessories, mother-baby-care, fashion-style, home-life-style
