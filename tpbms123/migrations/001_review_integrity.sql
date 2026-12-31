-- Run on the selected TPBMS database after taking a backup.
-- Inspect these results first. Resolve invalid rows using verified records.
-- NULL user_id is permitted for sample reviews.
SELECT r.review_id, r.package_id
FROM traveller_review r LEFT JOIN travel_package p ON p.package_id = r.package_id
WHERE p.package_id IS NULL;

SELECT r.review_id, r.user_id
FROM traveller_review r LEFT JOIN users u ON u.user_id = r.user_id
WHERE r.user_id IS NOT NULL AND u.user_id IS NULL;

SELECT review_id, rating
FROM traveller_review WHERE rating NOT BETWEEN 1 AND 5;

-- A single ALTER validates existing rows and fails if any violate the constraints.
-- DDL commits implicitly. Run once, with foreign_key_checks enabled.
ALTER TABLE traveller_review
  ADD CONSTRAINT fk_review_package FOREIGN KEY (package_id) REFERENCES travel_package (package_id),
  ADD CONSTRAINT fk_review_user FOREIGN KEY (user_id) REFERENCES users (user_id),
  ADD CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5);
