UPDATE products
SET image_url = CONCAT('https://placehold.co/600x450?text=', REPLACE(name, ' ', '%20'))
WHERE image_url LIKE '%placehold.co%';
