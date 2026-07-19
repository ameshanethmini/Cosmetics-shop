-- add_sort_order_to_products_table (manual SQL)
-- Run after selecting your database: USE your_database_name;

ALTER TABLE `products` ADD COLUMN `sort_order` int unsigned NOT NULL DEFAULT 0 AFTER `is_active`;
