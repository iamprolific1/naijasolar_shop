CREATE TABLE IF NOT EXISTS reviews (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 product_id VARCHAR(96) NULL,
 order_id BIGINT UNSIGNED NULL,
 customer_name VARCHAR(190) NOT NULL,
 customer_email VARCHAR(254) NULL,
 rating TINYINT UNSIGNED NOT NULL,
 title VARCHAR(160) NULL,
 comment TEXT NOT NULL,
 publication_status VARCHAR(16) NOT NULL DEFAULT 'pending',
 verification_status VARCHAR(16) NOT NULL DEFAULT 'unverified',
 verified_by_admin_id BIGINT UNSIGNED NULL,
 verified_at DATETIME NULL,
 verification_method VARCHAR(64) NULL,
 admin_notes TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_reviews_publication_created (publication_status, created_at),
 INDEX idx_reviews_verification (verification_status),
 INDEX idx_reviews_product (product_id),
 INDEX idx_reviews_order (order_id),
 CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE SET NULL,
 CONSTRAINT fk_reviews_order FOREIGN KEY (order_id) REFERENCES orders(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_reviews_verified_by FOREIGN KEY (verified_by_admin_id) REFERENCES admin_users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
 CONSTRAINT chk_reviews_publication CHECK (publication_status IN ('pending','approved','rejected')),
 CONSTRAINT chk_reviews_verification CHECK (verification_status IN ('unverified','verified')),
 CONSTRAINT chk_reviews_verified_metadata CHECK (
   (verification_status = 'unverified' AND verified_at IS NULL AND verification_method IS NULL)
   OR (verification_status = 'verified' AND verified_at IS NOT NULL AND verification_method IS NOT NULL)
 )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
