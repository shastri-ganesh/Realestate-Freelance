# RR Acres Real Estate Website

The project is live and active at [rracres.in](https://rracres.in).

This PHP project is ready to upload directly to `public_html` on Hostinger.

## What is included
- `index.php`: Front controller and router
- `config.php`: Application configuration
- `src/`: MVC controllers, models, and views
- `database/realestate.sqlite`: SQLite database file with seeded demo data
- `css/`, `js/`, `images/`, `documents/`: Public assets
- `.htaccess`: URL rewrite rules and protection for sensitive folders

## Deployment steps
1. Upload all files and folders from this repository root into your Hostinger `public_html` folder.
2. Make sure the `database/` folder and `database/realestate.sqlite` file are writable by the web server (usually `0755` or `0775`).
3. If you place the site in a subdirectory, update `URL_ROOT` in `config.php` or set the environment variable `URL_ROOT`, and update `RewriteBase` in `.htaccess` to the same subdirectory path.

## Database options
### SQLite (default)
- The site is configured to use SQLite by default with `DB_TYPE = 'sqlite'`.
- The database file is already included as `database/realestate.sqlite`.

### MySQL (optional)
- If Hostinger does not support SQLite or you prefer MySQL, update `config.php`:
  - `DB_TYPE` to `mysql`
  - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
- Make sure the MySQL database exists, then run the `setup_db.php` script once to create the schema and seed the database.

## File upload limit
- The admin file uploader is now configured to allow files up to 20MB.
- If you still see upload errors, check that `.user.ini` is present in the site root and that your Hostinger PHP settings allow `upload_max_filesize` and `post_max_size` to be increased.

## Environment Configuration
The project supports dynamic configuration using a `.env` file. Copy the provided `.env.example` file to `.env` and edit it to set your database details, site URLs, public contact info, and admin credentials:
```bash
cp .env.example .env
```

## Admin login
- Default Email: `admin@example.com` (configurable via `ADMIN_EMAIL` in `.env`)
- Default Password: `admin123` (configurable via `ADMIN_PASS` in `.env`)
- Admin panel: `https://yourdomain.com/admin`

## Security notes
- `.htaccess` denies direct web access to the `src/` and `database/` folders, as well as to `config.php` and `setup_db.php`.

## Troubleshooting
- If pages return 404, confirm that `.htaccess` is enabled and `mod_rewrite` is available.
- If database errors appear, confirm the `database/` folder is writable and the correct DB settings are configured.
