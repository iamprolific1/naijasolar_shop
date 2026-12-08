UPDATE products
SET manufacturer_brand = brand,
    brand = CASE manufacturer_brand
        WHEN 'Deye' THEN 'ElitePower'
        WHEN 'Growatt' THEN 'PrimePower'
        WHEN 'Felicity' THEN 'CorePower'
        ELSE brand
    END,
    tier = CASE manufacturer_brand
        WHEN 'Deye' THEN 'ElitePower'
        WHEN 'Growatt' THEN 'PrimePower'
        WHEN 'Felicity' THEN 'CorePower'
        ELSE tier
    END,
    name = CONCAT(
        CASE manufacturer_brand WHEN 'Deye' THEN 'ElitePower' WHEN 'Growatt' THEN 'PrimePower' WHEN 'Felicity' THEN 'CorePower' ELSE brand END,
        ' ',
        TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM CAST(CAST(capacity_value AS DECIMAL(5,2)) AS CHAR))),
        'k Solar System'
    ),
    summary = CONCAT(
        CASE manufacturer_brand WHEN 'Deye' THEN 'ElitePower' WHEN 'Growatt' THEN 'PrimePower' WHEN 'Felicity' THEN 'CorePower' ELSE brand END,
        ' ',
        TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM CAST(CAST(capacity_value AS DECIMAL(5,2)) AS CHAR))),
        ' kVA solar system.'
    ),
    description = CASE manufacturer_brand
        WHEN 'Deye' THEN REPLACE(description, 'Deye', 'ElitePower')
        WHEN 'Growatt' THEN REPLACE(description, 'Growatt', 'PrimePower')
        WHEN 'Felicity' THEN REPLACE(description, 'Felicity', 'CorePower')
        ELSE description
    END
WHERE brand IN ('Deye', 'Growatt', 'Felicity');
