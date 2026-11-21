ALTER TABLE order_items
 DROP CHECK chk_order_items_line_total,
 ADD CONSTRAINT chk_order_items_line_total CHECK (
   (unit_price_ngn_snapshot IS NULL AND line_total_ngn_snapshot IS NULL)
   OR (
     unit_price_ngn_snapshot IS NOT NULL
     AND line_total_ngn_snapshot IS NOT NULL
     AND line_total_ngn_snapshot = unit_price_ngn_snapshot * quantity
   )
 );
