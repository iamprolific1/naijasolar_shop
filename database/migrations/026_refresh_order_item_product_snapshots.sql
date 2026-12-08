UPDATE order_items AS items
INNER JOIN products AS products ON products.id = items.product_id
SET items.product_name_snapshot = products.name,
    items.brand_snapshot = products.brand,
    items.capacity_value_snapshot = products.capacity_value,
    items.capacity_unit_snapshot = products.capacity_unit;
