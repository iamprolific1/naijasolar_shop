ALTER TABLE products ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER availability_status, ADD INDEX idx_products_active (is_active);
