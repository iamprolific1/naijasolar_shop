UPDATE products
SET name = CONCAT(
    tier,
    ' ',
    TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM CAST(capacity_value AS CHAR))),
    'k Solar System'
)
WHERE tier IN ('Elite', 'Prime', 'Core');
