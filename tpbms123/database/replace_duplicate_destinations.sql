-- Run after confirming the three removed packages have no bookings or reviews.

START TRANSACTION;

DELETE FROM travel_package
WHERE package_name IN ('Lumbini Sacred Gardens','Rara Lake Discovery','Kathmandu Heritage Walk')
AND NOT EXISTS (SELECT 1 FROM booking WHERE booking.package_id = travel_package.package_id)
AND NOT EXISTS (SELECT 1 FROM traveller_review WHERE traveller_review.package_id = travel_package.package_id);

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Bardia National Park Safari', 'Explore the forest and wildlife of Bardia National Park on a suggested safari.', 18000, 2, 'Bardia National Park', c.category_id
FROM category c LEFT JOIN travel_package existing ON existing.package_name = 'Bardia National Park Safari'
WHERE c.category_name = 'Family' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Phoksundo Lake Trek', 'A suggested trek to the turquoise waters of Phoksundo Lake in the Dolpo region.', 74000, 9, 'Phoksundo Lake', c.category_id
FROM category c LEFT JOIN travel_package existing ON existing.package_name = 'Phoksundo Lake Trek'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Mardi Himal Trek', 'A suggested trek through forest trails towards the Mardi Himal viewpoints and mountain scenery.', 36000, 6, 'Mardi Himal', c.category_id
FROM category c LEFT JOIN travel_package existing ON existing.package_name = 'Mardi Himal Trek'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

COMMIT;
