-- Run once on an existing TPBMS database after taking a backup.
ALTER TABLE travel_package ADD COLUMN image_filename VARCHAR(100) NULL DEFAULT NULL;
