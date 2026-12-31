# Fresh TPBMS demo database

These files recreate the current catalogue and database structure in an empty database. They do not copy personal accounts, bookings, payments, or callback requests.

## Setup

1. Create a new empty database in phpMyAdmin, such as `tpbms_preview`.
2. Select the new database before importing any files.
3. For MySQL 8, import `001_schema.sql`. For MariaDB, use `mariadb/001_schema.sql` instead. Run only one schema file.
4. Import `002_demo_data.sql` into the same database.
5. Configure the local copy of `includes/db_connect.php` to use the new database and your local MySQL settings.
6. Open the website through your local PHP server.

The MySQL 8 schema preserves the source collations. The MariaDB alternative uses `utf8mb4_unicode_ci` in place of MySQL's `utf8mb4_0900_ai_ci`. Text sorting can differ between these collations.

## Important

Use this setup only for a new empty database. Do not import it over an existing database. The SQL does not create or select a database for you.

The SQL files in the parent `database` folder record earlier demo changes. They are historical and should not be run after this setup. The root `database.sql` is also an older partial schema.

Future changes to an existing database should use new, reviewed migrations. Keep existing users and bookings when applying those changes.

Fresh schemas include review foreign keys and the rating check. Do not run `migrations/001_review_integrity.sql` on a database created with these schemas. For an older database without these constraints, back up and inspect the migration before running it. MySQL 8.0.16+ or a MariaDB version with enforced CHECK constraints is required.

Fresh schemas include the optional package image filename. For an existing database, back up first and run `migrations/002_package_images.sql` once. Uploaded images are stored in `assets/images/packages/`, which the PHP process must be able to write to. PHP GD with JPEG support is required. PHP upload limits may also restrict file size.
