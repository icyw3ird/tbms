-- Nepal collection expansion. Run after the original TPBMS schema and categories.
-- Existing packages are preserved. Prices and sample reviews are illustrative demo content.
CREATE TABLE IF NOT EXISTS traveller_review (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    user_id INT NULL,
    display_name VARCHAR(80) NOT NULL,
    rating TINYINT NOT NULL,
    review_text VARCHAR(600) NOT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_review_package (package_id),
    INDEX idx_review_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Kathmandu Heritage Walk', 'Explore the courtyards, temples and traditional lanes of Kathmandu with a guided heritage walk.', 9000, 2, 'Kathmandu', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Kathmandu Heritage Walk'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Kathmandu Valley Culture Circuit', 'Discover historic squares, artisan neighbourhoods and valley viewpoints on a relaxed family journey.', 19000, 4, 'Kathmandu', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Kathmandu Valley Culture Circuit'
WHERE c.category_name = 'Family' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Langtang Valley Trek', 'Follow forest trails into the Langtang Valley, with mountain views and nights in local teahouses.', 48000, 8, 'Langtang', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Langtang Valley Trek'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Langtang Village Escape', 'A shorter mountain escape through traditional villages and rhododendron forests in Langtang National Park.', 32000, 5, 'Langtang', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Langtang Village Escape'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Rara Lake Discovery', 'Travel into western Nepal to explore the shores and forest trails of the beautiful Rara Lake region.', 74000, 9, 'Rara Lake', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Rara Lake Discovery'
WHERE c.category_name = 'Adventure' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Rara Lakeside Getaway', 'Enjoy a peaceful lakeside escape with scenic walks and time to unwind in remote western Nepal.', 52000, 6, 'Rara Lake', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Rara Lakeside Getaway'
WHERE c.category_name = 'Honeymoon' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Lumbini Sacred Gardens', 'Visit the Maya Devi Temple and explore the peaceful monasteries and gardens of the Buddha’s birthplace.', 16000, 3, 'Lumbini', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Lumbini Sacred Gardens'
WHERE c.category_name = 'Pilgrimage' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
SELECT 'Lumbini Culture and Peace Tour', 'Discover Buddhist heritage, sacred gardens and cultural landmarks on a thoughtful pilgrimage through Lumbini.', 24000, 4, 'Lumbini', c.category_id
FROM category c
LEFT JOIN travel_package existing ON existing.package_name = 'Lumbini Culture and Peace Tour'
WHERE c.category_name = 'Pilgrimage' AND existing.package_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'The mountain views and the teahouse stops made the journey feel memorable from start to finish.', 1
FROM travel_package p
LEFT JOIN traveller_review existing ON existing.review_text = 'The mountain views and the teahouse stops made the journey feel memorable from start to finish.' AND existing.is_sample = 1
WHERE p.package_name = 'Annapurna Base Camp Trek' AND existing.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'A relaxed introduction to the park, with plenty of time to enjoy the wildlife together.', 1
FROM travel_package p
LEFT JOIN traveller_review existing ON existing.review_text = 'A relaxed introduction to the park, with plenty of time to enjoy the wildlife together.' AND existing.is_sample = 1
WHERE p.package_name = 'Chitwan Family Safari' AND existing.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 4, 'The lakeside setting made for a peaceful few days away.', 1
FROM travel_package p
LEFT JOIN traveller_review existing ON existing.review_text = 'The lakeside setting made for a peaceful few days away.' AND existing.is_sample = 1
WHERE p.package_name = 'Pokhara Honeymoon Special' AND existing.review_id IS NULL
LIMIT 1;
