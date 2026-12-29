# Open Frame — Photography Competition

A small PHP/MySQL registration app for the General Purpose Photography Competition. It includes a Bootstrap form, jQuery validation and photo preview, server-side validation, file uploads, database insert/fetch operations, a private confirmation view for the submitter, and a public photo wall that omits contact details and USNs.

## Run locally with XAMPP

1. Copy this folder to `C:\xampp\htdocs\photography-competition`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`, choose **Import**, and import `database.sql`.
4. If your local MySQL credentials differ from XAMPP defaults, update `config.php` or set the `PHOTO_DB_*` environment variables.
5. Make sure `uploads/` is writable by Apache.
6. Open `http://localhost/photography-competition/`.

The first run needs Bootstrap's CDN and jQuery's CDN to be reachable. The PHP pages require PHP 8+, PDO MySQL, Fileinfo, and the MySQL extension.

## Pages

- `index.php` — registration form and photo upload.
- `success.php` — shows the just-submitted entry to that same session.
- `gallery.php` — fetches and displays the latest entries without email, phone, USN, branch, or semester.
- `database.sql` — database and table setup.

## Before public hosting

Set strong database credentials in the host environment and update `config.php` to use them. Make sure the web host supports PHP, MySQL, PDO MySQL, Fileinfo, HTTPS, and writable uploads. GitHub Pages cannot run PHP or connect to MySQL, so it can host the static resume only; use a PHP-capable host for this app.
