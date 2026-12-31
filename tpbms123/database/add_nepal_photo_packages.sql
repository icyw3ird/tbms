-- Suggested Nepal packages. Price 0 means unconfirmed and is displayed as such.

START TRANSACTION;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Poon Hill Sunrise Trek', 'A suggested short trek to Poon Hill for sunrise views of the Annapurna and Dhaulagiri ranges.', 0, 5, 'Poon Hill', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Poon Hill Sunrise Trek'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Gosaikunda Lake Trek', 'A suggested mountain trek to the sacred alpine lake of Gosaikunda, with time to explore the surrounding landscape.', 0, 6, 'Gosaikunda', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Gosaikunda Lake Trek'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Bhaktapur Heritage Walk', 'Explore the historic squares, temples and traditional lanes of Bhaktapur on a suggested heritage walk.', 0, 1, 'Bhaktapur', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Bhaktapur Heritage Walk'
WHERE c.category_name = 'Family' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Ilam Tea Gardens Escape', 'A suggested peaceful escape through the tea gardens and green hills of Ilam in eastern Nepal.', 0, 4, 'Ilam', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Ilam Tea Gardens Escape'
WHERE c.category_name = 'Honeymoon' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Janakpur Temple Visit', 'Visit Janaki Mandir and explore the cultural and pilgrimage traditions of Janakpur on this suggested journey.', 0, 3, 'Janakpur', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Janakpur Temple Visit'
WHERE c.category_name = 'Pilgrimage' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Boudhanath Evening Walk', 'A suggested evening visit around Boudhanath Stupa to experience the surrounding streets and Buddhist heritage.', 0, 1, 'Boudhanath', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Boudhanath Evening Walk'
WHERE c.category_name = 'Pilgrimage' AND existing.package_id IS NULL
LIMIT 1;

COMMIT;
