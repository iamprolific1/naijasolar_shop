CREATE TABLE IF NOT EXISTS review_moderation_events (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 review_id BIGINT UNSIGNED NOT NULL,
 admin_user_id BIGINT UNSIGNED NOT NULL,
 action VARCHAR(24) NOT NULL,
 previous_publication_status VARCHAR(16) NOT NULL,
 new_publication_status VARCHAR(16) NOT NULL,
 previous_verification_status VARCHAR(16) NOT NULL,
 new_verification_status VARCHAR(16) NOT NULL,
 verification_method VARCHAR(64) NULL,
 note TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_review_moderation_review_created (review_id, created_at),
 CONSTRAINT fk_review_moderation_review FOREIGN KEY (review_id) REFERENCES reviews(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_review_moderation_admin FOREIGN KEY (admin_user_id) REFERENCES admin_users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT chk_review_moderation_action CHECK (action IN ('verify','approve','reject','unverify','reopen'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
