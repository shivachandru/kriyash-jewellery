Kriyash Jewels — dynamic PHP + MySQL site

Requirements
- PHP 8.1 or newer with PDO_MYSQL, Fileinfo, and sessions enabled.
- MySQL or MariaDB database.
- Apache hosting with PHP enabled (the included .htaccess handles routes and
  basic file protections). Shared PHP hosting is suitable; no VPS is required.

One-time installation
1. Purchase a domain and PHP/MySQL hosting. Create a MySQL database and user
   in the hosting control panel.
2. Upload the complete project folder to the hosting website's document root,
   keeping its subfolders and assets folder intact.
3. Visit https://your-domain/setup.php and enter the database credentials and
   the first admin username/password (use a unique password of 12+ characters).
   Setup creates the tables, imports the current 17 products, and writes config.php.
4. Sign in at https://your-domain/admin/login.php. Remove or rename setup.php
   after installation as an additional precaution.
5. In the admin dashboard, update the admin password, contact/social links,
   WhatsApp number, background color, About/Our Story content, and images.

Admin features
- Create, edit, hide, feature, and delete products. Product categories are
  editable; new categories appear automatically in the site's filters.
- Change the admin username/password, contact details, WhatsApp visibility and
  number, social links, background color, About/Story text and images.
- Review enquiries and mark them new, contacted, or closed. Form submissions
  are stored in MySQL and then open a prefilled Gmail compose window for the
  customer to review and send.

Important files
- index.php, products.php, product.php: live, database-driven pages.
- admin/: login and management panel.
- setup.php: one-time database and first-admin installer.
- database/schema.sql: database tables.
- includes/bootstrap.php: PDO connection and shared helpers.
- uploads/: created automatically when an admin uploads images.
- index.html, products.html, product.html: original static copies; Apache
  redirects those addresses to the dynamic PHP pages.

The site is a product catalogue and enquiry site; it does not include online
checkout or payment processing. Back up the database and uploads folder
regularly. Keep config.php private and do not share the admin password.
