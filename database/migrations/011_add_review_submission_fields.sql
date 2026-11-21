ALTER TABLE reviews
 ADD COLUMN order_reference_submitted VARCHAR(40) NULL AFTER order_id,
 ADD COLUMN publication_consent_at DATETIME NULL AFTER admin_notes,
 ADD INDEX idx_reviews_submitted_order_reference (order_reference_submitted);
