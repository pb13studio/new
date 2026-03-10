# Coupon CMS (Hostinger Shared Hosting Friendly)

A lightweight PHP + MySQL coupon CMS with:
- Secure admin login (session-based)
- Role-based access control
- Coupon / Store / Category management
- Scheduled & archived deal support via cron
- Public coupon page with auto-refresh from API

## Folder Structure
- `public/index.php` - single entry + routing
- `src/Controllers` - request handlers
- `src/Models` - database logic
- `src/Core` - env, DB, auth, csrf, view helpers
- `src/Views` - admin/public/auth UI templates
- `database/schema.sql` - MySQL schema + seed user
- `cron_archive_coupons.php` - cron task

## How to upload to Hostinger (step-by-step)

### 1) Prepare files locally
1. Download this project as a ZIP (or clone it).
2. On your computer, create a `.env` file from `.env.example` and fill your DB credentials.

Example `.env`:
```env
APP_NAME="Coupon CMS"
APP_URL="https://yourdomain.com"
APP_ENV="production"
SESSION_NAME="couponcms_session"

DB_HOST="localhost"
DB_PORT="3306"
DB_DATABASE="u123456789_couponcms"
DB_USERNAME="u123456789_couponuser"
DB_PASSWORD="your_db_password"
```

### 2) Create database in Hostinger hPanel
1. Open **hPanel → Databases → MySQL Databases**.
2. Create:
   - Database name
   - Database user
   - Database password
3. Save these values for `.env`.

### 3) Import SQL schema
1. Open **hPanel → Databases → phpMyAdmin**.
2. Select the database you just created.
3. Go to **Import**.
4. Upload `database/schema.sql` and run import.

### 4) Upload project files
You can upload using either File Manager or FTP.

#### Option A: File Manager (easy)
1. Open **hPanel → Files → File Manager**.
2. Go to your domain folder, usually `public_html`.
3. Upload project files.

Recommended structure on Hostinger:
- `public_html/` should contain files from this project's `public/` folder
- Keep `src/`, `database/`, `.env`, and `cron_archive_coupons.php` **one level above** `public_html` if possible for better security

If you cannot use parent folder, you can keep everything in `public_html`, but do not expose sensitive files publicly.

#### Option B: FTP
1. Create FTP account in hPanel.
2. Connect with FileZilla.
3. Upload files to `public_html` (same structure note above).

### 5) Point domain to `public` app entry
Because shared hosting usually serves `public_html`, do this mapping:
- Copy `public/index.php` and `public/.htaccess` into `public_html`
- Update the `require` path in `index.php` if folder levels changed

Example (if `src` is sibling of `public_html`):
```php
require __DIR__ . '/../src/bootstrap.php';
```

### 6) Verify permissions
- Directories: `755`
- Files: `644`
- `.env` should not be publicly readable through the browser.

### 7) First login
- URL: `https://yourdomain.com/login`
- Email: `admin@example.com`
- Password: `Admin@123`
- **Change password immediately** in DB.

### 8) Configure cron for auto-archive
1. Open **hPanel → Advanced → Cron Jobs**.
2. Add a job every 5 minutes:
```bash
/usr/bin/php /home/USERNAME/cron_archive_coupons.php
```
> Replace `USERNAME` with your real Hostinger account username/path.

### 9) Quick troubleshooting
- **500 error**: check `index.php` require path and PHP version (8.1+ recommended).
- **DB connection failed**: verify `.env` credentials and DB host.
- **Login not working**: make sure `schema.sql` imported and `users` seed exists.
- **Pretty URLs not working**: ensure `.htaccess` is uploaded and Apache rewrite is enabled (Hostinger supports this).

## Setup on Hostinger (short version)
1. Create MySQL database in hPanel.
2. Import `database/schema.sql`.
3. Copy `.env.example` to `.env` and set DB credentials.
4. Upload files and ensure web root uses `public/index.php`.
5. Login via `/login` and change default admin password.
6. Add cron in hPanel:
   - `php /home/username/public_html/cron_archive_coupons.php`


## One-click ZIP package (all files in one)

To create a single downloadable ZIP file of the full project:

```bash
./scripts/build_release_zip.sh
```

Output file:
- `dist/coupon-cms-hostinger.zip`

If you use GitHub, you can upload `dist/coupon-cms-hostinger.zip` to a Release and share that URL as your direct download link.

## Security Notes
- Uses `password_hash` / `password_verify`
- CSRF token on all forms
- HttpOnly session cookies
- Parameterized PDO queries
- Role checks for privileged actions

## API
- `GET /api/coupons` returns active coupons for dynamic frontend refresh.
