-- Clearly labelled sample reviews for the demo. Existing reviews are preserved.

START TRANSACTION;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'The early start was worth it for the mountain views at sunrise.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The early start was worth it for the mountain views at sunrise.' AND r.is_sample = 1
WHERE p.package_name = 'Poon Hill Sunrise Trek' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 4, 'The lake scenery made this a memorable walk, and the mountain trails were beautiful.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The lake scenery made this a memorable walk, and the mountain trails were beautiful.' AND r.is_sample = 1
WHERE p.package_name = 'Gosaikunda Lake Trek' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'I enjoyed taking time to explore the courtyards and the old streets.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'I enjoyed taking time to explore the courtyards and the old streets.' AND r.is_sample = 1
WHERE p.package_name = 'Bhaktapur Heritage Walk' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'The green tea gardens were a lovely change of pace from the city.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The green tea gardens were a lovely change of pace from the city.' AND r.is_sample = 1
WHERE p.package_name = 'Ilam Tea Gardens Escape' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 4, 'The temple architecture and local cultural sights were the highlights for me.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The temple architecture and local cultural sights were the highlights for me.' AND r.is_sample = 1
WHERE p.package_name = 'Janakpur Temple Visit' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'The evening atmosphere around the stupa was especially memorable.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The evening atmosphere around the stupa was especially memorable.' AND r.is_sample = 1
WHERE p.package_name = 'Boudhanath Evening Walk' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 4, 'The forest scenery and wildlife spotting made for an enjoyable outing.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The forest scenery and wildlife spotting made for an enjoyable outing.' AND r.is_sample = 1
WHERE p.package_name = 'Bardia National Park Safari' AND r.review_id IS NULL
LIMIT 1;

INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample)
SELECT p.package_id, NULL, 'Sample traveller', 5, 'The mountain viewpoints were a highlight of the trek.', 1
FROM travel_package p
LEFT JOIN traveller_review r ON r.review_text = 'The mountain viewpoints were a highlight of the trek.' AND r.is_sample = 1
WHERE p.package_name = 'Mardi Himal Trek' AND r.review_id IS NULL
LIMIT 1;

COMMIT;
