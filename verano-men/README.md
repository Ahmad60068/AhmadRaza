# VÉRANO MEN

Foundation for a PHP 8 + MySQL men's fashion e-commerce store.

## XAMPP / Apache setup

1. Copy `verano-men/` into the XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open [http://localhost/verano-men/](http://localhost/verano-men/).
4. Import `database/database.sql` from phpMyAdmin, or run `mysql -u root -p < database/database.sql`.
5. Make sure PHP has `pdo_mysql`, `mbstring`, `gd`, and `fileinfo` enabled.

For local development without Apache, run:

```bash
php -S 127.0.0.1:8080 -t verano-men
```

## Database configuration

`config/database.php` defaults to XAMPP-friendly values:

```text
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=verano_men
DB_USER=root
DB_PASS=
```

Override these with environment variables when using a separate local MariaDB user:

```bash
DB_USER=verano DB_PASS=verano php -S 127.0.0.1:8080 -t verano-men
```

The included development database uses the `verano` / `verano` credentials. Never commit production credentials or secrets.

## Demo credentials

- Customer: `customer@example.com` / `Customer@123`
- Admin: username `admin` (or `admin@veranomen.com`) / `Admin@123`

Passwords are stored as PHP `password_hash()` values and are checked with `password_verify()`.

## Foundation conventions

- All database access uses PDO prepared statements with emulated prepares disabled.
- All state-changing POST requests require the session CSRF token.
- Product, category, cart, wishlist, order, and account data is designed to come from MySQL.
- Product placeholders are local generated JPGs in `assets/images/products/`; future uploads belong under `uploads/products/`.
- `uploads/.htaccess` prevents PHP execution in upload directories.
- `BASE_URL` detects `/verano-men` under Apache and an empty path for the PHP built-in server. Set `BASE_URL` explicitly if your deployment uses another subdirectory.
