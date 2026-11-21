CREATE TABLE IF NOT EXISTS orders (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 order_reference VARCHAR(40) NOT NULL UNIQUE,
 customer_name VARCHAR(190) NOT NULL,
 customer_phone VARCHAR(32) NOT NULL,
 customer_email VARCHAR(254) NULL,
 delivery_address TEXT NOT NULL,
 delivery_city VARCHAR(120) NOT NULL,
 delivery_state VARCHAR(120) NOT NULL,
 delivery_instructions TEXT NULL,
 subtotal_ngn BIGINT UNSIGNED NULL,
 delivery_fee_ngn BIGINT UNSIGNED NULL,
 total_ngn BIGINT UNSIGNED NULL,
 currency CHAR(3) NOT NULL DEFAULT 'NGN',
 order_status VARCHAR(40) NOT NULL DEFAULT 'pending_whatsapp_confirmation',
 whatsapp_handoff_status VARCHAR(24) NOT NULL DEFAULT 'pending',
 whatsapp_destination_snapshot VARCHAR(24) NULL,
 customer_idempotency_key CHAR(64) NULL UNIQUE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_orders_status_created (order_status, created_at),
 INDEX idx_orders_customer_phone (customer_phone),
 CONSTRAINT chk_orders_status CHECK (order_status IN ('pending_whatsapp_confirmation','confirmed','processing','ready_for_delivery','completed','cancelled')),
 CONSTRAINT chk_orders_whatsapp_status CHECK (whatsapp_handoff_status IN ('pending','initiated','failed')),
 CONSTRAINT chk_orders_totals CHECK (
   (subtotal_ngn IS NULL OR total_ngn IS NULL OR total_ngn >= subtotal_ngn)
 )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
