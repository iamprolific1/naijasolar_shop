UPDATE product_inquiries AS inquiries
INNER JOIN products AS products ON products.id = inquiries.product_id
SET inquiries.product_name_snapshot = products.name,
    inquiries.product_brand_snapshot = products.brand,
    inquiries.product_capacity_value_snapshot = products.capacity_value,
    inquiries.product_capacity_unit_snapshot = products.capacity_unit;
