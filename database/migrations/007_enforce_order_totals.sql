ALTER TABLE orders
 DROP CHECK chk_orders_totals,
 ADD CONSTRAINT chk_orders_totals CHECK (
   total_ngn IS NULL
   OR (subtotal_ngn IS NOT NULL AND total_ngn = subtotal_ngn + COALESCE(delivery_fee_ngn, 0))
 );
