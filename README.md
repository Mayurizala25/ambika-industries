# Ambika Industries

PHP website with a MySQL-backed admin panel for products, categories, blogs, gallery photos, and customer enquiries.

## Requirements

- PHP 8.1 or newer with PDO MySQL, Fileinfo, and sessions enabled
- MySQL 8.0 or MariaDB 10.5 or newer
- Apache with PHP enabled (or another PHP web server)

## Local setup with XAMPP

1. Put this project in `C:\xampp\htdocs\ambika-industries` and start Apache and MySQL.
2. Copy `.env.example` to `.env` for reference, then set the database and admin values in the environment used by PHP. The app reads `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` directly from the process environment; it does not load `.env` itself.
3. Create the database using `database.sql` in phpMyAdmin or the MySQL client.
4. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` (at least 12 characters), then run the one-time setup script from the project directory: `php database/setup.php`.
5. Open `http://localhost/ambika-industries/` and sign in at `http://localhost/ambika-industries/admin/login.php`.

The setup script creates and seeds the tables and administrator. For a hosted setup, run it from the command line after configuring environment variables, then remove or block public access to `database/setup.php`.

## Hosting

Use PHP/MySQL hosting with persistent disk storage for `assets/uploads` and normal PHP sessions. Create a database and database user in the hosting panel, copy `config/deployment.example.php` to the ignored `config/deployment.local.php`, and enter the host-provided credentials there. Keep this local config file out of Git. Run `database/setup.php` once with its setup token, then clear the setup values from the local config. Vercel's container runtime can execute PHP, but its containers do not provide durable shared uploads or sessions by default; this application needs shared object storage and session storage integrations before the admin panel is suitable for Vercel production.

The Vercel container configuration in this repository serves the public PHP pages only. It blocks `/admin` and `/database` because no production database or durable upload/session services are configured there. Quote submissions therefore require PHP/MySQL hosting to be stored, and the admin panel is unavailable on the Vercel deployment.

## Main routes

- Public pages: `index.php`, `about.php`, `products.php`, `gallery.php`, `blog.php`, `contact.php`, and `quote.php`
- Admin sign-in: `admin/login.php`
- One-time schema and administrator setup: `database/setup.php`
