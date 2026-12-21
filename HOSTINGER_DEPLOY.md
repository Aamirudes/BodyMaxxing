# Hosting GymBuds (Laravel + PHP) on Hostinger Premium

This folder (`gymbuds_laravel/`) is a **complete rebuild** of GymBuds in **Laravel 13 + PHP 8.3 + MySQL**, with:
- **Full Web UI** (Admin Portal, Gym Owner Portal, Member Arena) — dark-mode electric-lime theme, zero Node/npm build step needed!
- **Full REST API** (`/api/...`) — 100% compatible with the original `gymbuds_app/` Flutter app.
- **Local image uploads** (`public/uploads/...`) — no Cloudinary needed!
- **Editable Admin UPI ID, Payee Name, QR Code, Monthly Fee, and `.env`-based Admin Login**.
- **Gmail or Hostinger Business Email SMTP** for Forgot-Password OTP emails.

---

## 1. Run Locally on Your PC (Windows PowerShell)

```powershell
cd C:\Users\HASHIR\Downloads\gymbuds-main\gymbuds_laravel

# Add your admin login credentials to .env (at the bottom):
# ADMIN_NAME="GymBuds Admin"
# ADMIN_MOBILE="admin"
# ADMIN_EMAIL="your-email@gmail.com"
# ADMIN_PASSWORD="your-strong-password"
# DEFAULT_ADMIN_UPI_ID="yourname@okaxis"
# DEFAULT_MONTHLY_FEE=499

php artisan migrate --seed
php artisan serve
```

Open **http://localhost:8000** in your browser:
- **Admin Portal:** http://localhost:8000/admin/login
- **Owner Login:** http://localhost:8000/login
- **Register Gym:** http://localhost:8000/register
- **Member Arena:** http://localhost:8000/member/login

---

## 2. Deploy Live on Hostinger Premium Shared Hosting

### Step A — Select PHP 8.3 in Hostinger hPanel
1. Log in to **hPanel** → **Websites** → **Manage** your domain.
2. Go to **Advanced → PHP Configuration** and select **PHP 8.3**.
3. Make sure extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd`, `zip` are enabled (they usually are by default).

### Step B — Create a MySQL Database
1. Go to **Databases → Management**.
2. Create a new database, username, and strong password.
3. Note down:
   - `DB_DATABASE` (e.g., `u123456789_gymbuds`)
   - `DB_USERNAME` (e.g., `u123456789_gymuser`)
   - `DB_PASSWORD`

### Step C — Upload the Laravel Project
> **Best Practice:** Keep Laravel core files *outside* `public_html` so your `.env` is never publicly accessible!

1. Zip everything inside `gymbuds_laravel/` (including `vendor/` so you don't even need Composer on the server, excluding `.env`).
2. In Hostinger **File Manager**, create a folder named `gymbuds_app` **next to** `public_html` (in `/home/u123456789/`).
3. Upload & extract the zip into `/home/u123456789/gymbuds_app/`.
4. Copy everything inside `gymbuds_app/public/` into `public_html/` (including `.htaccess` and `index.php`).
5. Edit `public_html/index.php` so the paths point to `../gymbuds_app/`:
   - `require __DIR__.'/../gymbuds_app/vendor/autoload.php';`
   - `$app = require_once __DIR__.'/../gymbuds_app/bootstrap/app.php';`
   - Also keep `gymbuds_app/public/uploads` mapped or make `public_html/uploads` writable (`chmod 755`) and if using `public_html` as web root, add `$app->usePublicPath(__DIR__);` right after `bootstrap/app.php`!

*(Easier alternative if your Hostinger plan allows custom Document Root: point your subdomain/domain Document Root directly to `/home/u123456789/gymbuds_app/public` — zero `index.php` edits needed!)*

### Step D — Create `.env` on Hostinger
Copy `.env.example` to `.env` inside `gymbuds_app/.env` and fill in your credentials:

```env
APP_NAME=GymBuds
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY   # copy from local .env or run `php artisan key:generate`
APP_DEBUG=false
APP_URL=https://bodymax.deepakclothings.in

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456789_gymbuds
DB_USERNAME=u123456789_gymuser
DB_PASSWORD=your_mysql_password

# Option 1: Gmail App Password (enable 2-Step Verification -> App Passwords)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your_16_char_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="GymBuds"

# Option 2: Hostinger Business Email (uncomment instead of Gmail)
# MAIL_HOST=smtp.hostinger.com
# MAIL_PORT=465
# MAIL_USERNAME=noreply@yourdomain.com
# MAIL_PASSWORD=your_email_password
# MAIL_ENCRYPTION=ssl
# MAIL_FROM_ADDRESS="noreply@yourdomain.com"

JWT_SECRET=a_very_long_random_secret_string
CRON_SECRET=another_long_random_secret_string

ADMIN_NAME="GymBuds Admin"
ADMIN_MOBILE="admin"
ADMIN_EMAIL="your-admin-email@gmail.com"
ADMIN_PASSWORD="your_strong_admin_password"

DEFAULT_ADMIN_UPI_ID="yourname@okaxis"
DEFAULT_ADMIN_UPI_NAME="GymBuds"
DEFAULT_MONTHLY_FEE=499
```

### Step E — Run Migrations & Seed (via Hostinger SSH)
Go to **hPanel → Advanced → SSH Access**, connect, and run:

```bash
cd ~/gymbuds_app
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step F — Auto-Lock Expired Gyms (Cron Job)
In **hPanel → Advanced → Cron Jobs**, add a **daily** cron job:

```bash
php /home/u123456789/gymbuds_app/artisan gymbuds:lock-expired-owners
```

*(Alternatively, ping `https://bodymax.deepakclothings.in/api/cron/lock-owners` with header `Authorization: Bearer YOUR_CRON_SECRET`.)*

### Step G — Upload Your UPI QR Code
1. Open `https://bodymax.deepakclothings.in/admin/login` and sign in using your `ADMIN_MOBILE` / `ADMIN_EMAIL` and `ADMIN_PASSWORD`.
2. Go to **UPI & Settings**.
3. Enter your **Admin UPI ID**, **Payee Name**, **Monthly Fee (₹)**, and upload your **UPI QR Code image**.
4. Save! Every new gym registration and renewal will immediately show **your** UPI ID, click-to-pay UPI link, and QR code.

---

## 3. (Optional) Connect the Existing Flutter App
To point `gymbuds_app/` at your new Hostinger Laravel server:
1. Open `gymbuds_app/lib/core/constants/api_constants.dart`.
2. Change `baseUrl` to `https://bodymax.deepakclothings.in/api`.
3. Rebuild your APK / Web build! All `/api/...` routes match the original backend.
