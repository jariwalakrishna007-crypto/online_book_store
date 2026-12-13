# Online Book Store (PHP + MySQL)

A PHP & MySQL online bookstore storefront and admin dashboard.

> **Note on Vercel:** This app uses server-side PHP, `mysqli`, PHP sessions, and local file uploads (`uploads/books/`), so it requires a **PHP + MySQL** host rather than Vercel.

## Database Setup

The full database schema and sample data are exported in `database/online_book_store.sql`.

## Deploying (Option 1: PHP + MySQL Hosting)

### Option A: Railway (Recommended for GitHub auto-deploy)
1. Create a new project on [Railway](https://railway.app/) and deploy from this GitHub repository (`Dockerfile` is included).
2. Add a **MySQL** database service to the same Railway project.
3. Import `database/online_book_store.sql` into the Railway MySQL database (via Railway Query/Data tab or a MySQL client using the public connection details).
4. In your PHP web service **Variables**, reference or set:
   - `DB_HOST` (or `MYSQLHOST`)
   - `DB_USER` (or `MYSQLUSER`)
   - `DB_PASS` (or `MYSQLPASSWORD`)
   - `DB_NAME` (or `MYSQLDATABASE`)
   - `DB_PORT` (or `MYSQLPORT`)
   *(Alternatively, set `MYSQL_URL` or `DATABASE_URL`.)*
5. Generate a public domain in Railway's **Settings -> Networking**.

### Option B: Shared PHP Hosting (InfinityFree / cPanel)
1. Upload all project files to `htdocs` / `public_html`.
2. Create a MySQL database in your hosting panel and import `database/online_book_store.sql` via **phpMyAdmin**.
3. Update the fallback credentials in `includes/config.php` (or set environment variables if supported) to match your hosting database host, username, password, and database name.

### Local Development (XAMPP)
`includes/config.php` still defaults to `localhost`, `root`, empty password, and database `online_book_store`, so local XAMPP continues to work with no changes.
