CREATE TABLE IF NOT EXISTS products (
 id VARCHAR(96) PRIMARY KEY, slug VARCHAR(120) NOT NULL UNIQUE, name VARCHAR(190) NOT NULL,
 brand VARCHAR(40) NOT NULL, tier VARCHAR(24) NOT NULL, capacity_value DECIMAL(5,2) NOT NULL,
 capacity_unit VARCHAR(12) NOT NULL, summary VARCHAR(500) NOT NULL, description TEXT NOT NULL,
 inverter_model VARCHAR(255) NULL, specifications JSON NOT NULL, included JSON NOT NULL,
 powers JSON NOT NULL, requirements JSON NOT NULL, limitations JSON NOT NULL,
 monitoring TEXT NULL, generator_support TEXT NULL, parallel_expansion TEXT NULL,
 image_url VARCHAR(500) NOT NULL, price_ngn BIGINT UNSIGNED NULL,
 pricing_status VARCHAR(32) NOT NULL DEFAULT 'provided', pricing_sources JSON NOT NULL,
 pricing_researched_at DATE NULL, pricing_notes TEXT NULL,
 verification_status VARCHAR(32) NOT NULL DEFAULT 'provided', availability_status VARCHAR(32) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_products_brand (brand), INDEX idx_products_tier (tier), INDEX idx_products_capacity (capacity_value), INDEX idx_products_price (price_ngn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
