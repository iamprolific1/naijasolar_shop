CREATE TABLE IF NOT EXISTS order_items (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL,
 product_id VARCHAR(96) NULL,
 product_name_snapshot VARCHAR(190) NOT NULL,
 brand_snapshot VARCHAR(40) NOT NULL,
 capacity_value_snapshot DECIMAL(8,2) NULL,
 capacity_unit_snapshot VARCHAR(12) NULL,
 product_verification_status_snapshot VARCHAR(32) NULL,
 quantity SMALLINT UNSIGNED NOT NULL,
 unit_price_ngn_snapshot BIGINT UNSIGNED NULL,
 line_total_ngn_snapshot BIGINT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_order_items_order (order_id),
 INDEX idx_order_items_product (product_id),
 CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE SET NULL,
 CONSTRAINT chk_order_items_quantity CHECK (quantity BETWEEN 1 AND 99),
 CONSTRAINT chk_order_items_line_total CHECK (
   (unit_price_ngn_snapshot IS NULL AND line_total_ngn_snapshot IS NULL)
   OR (unit_price_ngn_snapshot IS NOT NULL AND line_total_ngn_snapshot = unit_price_ngn_snapshot * quantity)
 )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
