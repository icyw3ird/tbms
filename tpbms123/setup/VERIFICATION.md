# Verification

A fresh MySQL test database was created from `001_schema.sql` followed by `002_demo_data.sql`.

The effective table definitions matched the source after ignoring auto-increment counters and equivalent charset formatting. All category rows, package rows and labelled sample review rows matched exactly, including prices.

The test contains 4 categories, 19 packages and 11 sample reviews. Accounts, bookings, payments and callback requests were intentionally left empty.

A separate local copy of the site loaded the homepage, About, Reviews, package listing, package details, destination, login, registration and callback pages with HTTP 200 and no PHP errors. Form submissions were not tested.
