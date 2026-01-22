# E-Commerce Cart System

A professional e-commerce cart system built with Laravel and React (Inertia.js), featuring user authentication, product management, shopping cart functionality, and automated email notifications.

## About This Project

This project was developed with the assistance of AI (specifically Cursor AI) to learn and implement modern web development practices. I am committed to continuous learning and improvement, and I'm open to opportunities that allow me to grow my skills, even if it means starting with a lower salary. I believe in the value of hands-on experience and the opportunity to contribute to real-world projects while expanding my knowledge base.

## Project Overview

This e-commerce application demonstrates a full-stack implementation with:
- **Backend:** Laravel 11+ (PHP 8.4+)
- **Frontend:** React 18 with Inertia.js
- **Authentication:** Laravel session-based authentication (not localStorage)
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Styling:** Tailwind CSS
- **Queue System:** Database Queue for background jobs

## Features

- ✅ Product listing and details
- ✅ Add products to cart
- ✅ Update product quantities in cart
- ✅ Remove products from cart
- ✅ Checkout process
- ✅ Automatic low stock email notifications
- ✅ Daily sales report (cron job)
- ✅ User authentication (Laravel Breeze)
- ✅ Cart tied to authenticated user (User model)
- ✅ All text and comments in English
- ✅ Currency: USD ($)

## Development Journey & Solutions

### Initial Setup Challenges

**Problem:** Starting the Laravel development server was problematic due to port conflicts and connection issues.

**Solution:** 
- Switched to using XAMPP's Apache server for better reliability
- Configured Apache virtual hosts for easier access (`ecommerce.local` and `localhost`)
- Created batch files (`POKRENI-LAKO.bat`) for simplified startup
- Updated Windows hosts file to resolve custom domains

**Files Modified:**
- `c:\xampp\apache\conf\extra\httpd-vhosts.conf` - Added virtual host configuration
- `C:\Windows\System32\drivers\etc\hosts` - Added domain mapping
- Created `POKRENI-LAKO.bat` for easy startup

### PHP Version Compatibility Issue

**Problem:** `Fatal error: Composer detected issues in your platform: Your Composer dependencies require a PHP version ">= 8.4.0". You are running 8.0.30.`

**Solution:**
- Identified that XAMPP's Apache was using PHP 8.0.30 while the project required PHP 8.4.0+
- Configured Apache to use PHP 8.4.16 from Laravel Herd via FastCGI
- Modified `httpd-xampp.conf` to disable XAMPP's default PHP module and enable FastCGI

**Files Modified:**
- `c:\xampp\apache\conf\extra\httpd-xampp.conf` - Switched to PHP 8.4 via FastCGI

### Authentication & CSRF Token Issues

**Problem:** 
- `CSRF token not found` errors
- `401 Unauthorized` errors for API calls
- Cart operations failing due to authentication issues

**Solution:**
1. Added CSRF token meta tag to the main Blade template
2. Changed API route middleware from `auth:sanctum` to `['web', 'auth']` for session-based authentication
3. Added `axios.defaults.withCredentials = true` to ensure cookies are sent with requests
4. Added web middleware (including CSRF validation) to API routes in `bootstrap/app.php`
5. Implemented CSRF token refresh interceptor in `bootstrap.js` to prevent token mismatch

**Files Modified:**
- `resources/views/app.blade.php` - Added CSRF token meta tag
- `routes/api.php` - Changed middleware to `['web', 'auth']`
- `resources/js/bootstrap.js` - Added credentials and CSRF token handling
- `bootstrap/app.php` - Added web middleware to API routes including `ValidateCsrfToken`

### Laravel 11+ Compatibility

**Problem:** `Call to undefined method App\Http\Controllers\Api\CartController::middleware()`

**Solution:**
- Removed middleware definition from controller constructor (Laravel 11+ handles middleware in routes)
- All middleware is now defined in `routes/api.php`

**Files Modified:**
- `app/Http/Controllers/Api/CartController.php` - Removed constructor middleware

### Translation & Localization

**Problem:** Application had Serbian text in comments, UI, and API messages.

**Solution:**
- Systematically translated all user-facing text to English
- Translated all code comments to English
- Changed currency from RSD to USD
- Translated email templates
- Translated console command descriptions

**Files Modified:**
- All PHP controllers, models, and jobs
- All React/JSX components
- Email templates
- Database seeders and migrations
- Console commands

### Cart Authentication Implementation

**Requirement:** Cart must be tied to authenticated user (User model), not localStorage or sessionStorage.

**Implementation:**
- CartItem model has `user_id` foreign key to User model
- All cart operations use `Auth::id()` to get current user
- Routes protected with `auth` middleware
- Uses Laravel session-based authentication (cookies)
- No browser storage (localStorage/sessionStorage) used
- All cart data stored in database

**Files Involved:**
- `app/Models/CartItem.php` - Has `user_id` relationship
- `app/Http/Controllers/Api/CartController.php` - All methods use `Auth::id()`
- `routes/api.php` - Routes protected with `auth` middleware
- `database/migrations/2026_01_19_131355_create_cart_items_table.php` - Foreign key constraint

## Installation

### Prerequisites

- PHP 8.4.0 or higher
- Composer
- Node.js and npm
- XAMPP (or similar) with Apache and MySQL
- Laravel Herd (optional, for PHP 8.4)

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd ecommerce-cart
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node.js Dependencies

```bash
npm install
```

### Step 4: Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

### Step 5: Configure Database

In `.env` file, set database configuration:

```env
DB_CONNECTION=sqlite
# or
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_cart
DB_USERNAME=root
DB_PASSWORD=
```

If using SQLite, create the file:

```bash
touch database/database.sqlite
```

### Step 6: Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

This will create:
- Admin user: `admin@example.com` / `password`
- Test user: `test@example.com` / `password`
- 10 sample products

### Step 7: Start Services

#### Option 1: Using XAMPP (Recommended for Windows)

1. Start XAMPP Control Panel
2. Start Apache
3. Run Queue Worker:
   ```bash
   php artisan queue:work
   ```
4. Run Vite Dev Server:
   ```bash
   npm run dev
   ```
5. Access application at: `http://localhost`

#### Option 2: Using Laravel Built-in Server

1. Start Laravel server:
   ```bash
   php artisan serve
   ```
2. Start Queue Worker (in separate terminal):
   ```bash
   php artisan queue:work
   ```
3. Start Vite Dev Server (in separate terminal):
   ```bash
   npm run dev
   ```
4. Access application at: `http://localhost:8000`

### Step 8: Configure Email (Optional)

For email notifications, configure in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

For local development, use [Mailtrap](https://mailtrap.io/).

## API Endpoints

### Products (Public)

- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get product details

### Cart (Requires Authentication)

- `GET /api/cart` - Get user's cart
- `POST /api/cart` - Add product to cart
  ```json
  {
    "product_id": 1,
    "quantity": 2
  }
  ```
- `GET /api/cart/{id}` - Get specific cart item
- `PUT /api/cart/{id}` - Update product quantity
  ```json
  {
    "quantity": 3
  }
  ```
- `DELETE /api/cart/{id}` - Remove product from cart
- `POST /api/cart/checkout` - Complete purchase

## Automated Features

### Low Stock Notifications

When a product's stock quantity drops to ≤ 5, an automatic email notification is sent to the admin user.

**Trigger:** Automatically dispatched when stock is updated during checkout:
```php
\App\Jobs\SendLowStockNotification::dispatch($product);
```

### Daily Sales Report

A daily sales report is sent every evening at 23:00 (configured in `routes/console.php`).

**Manual execution:**
```bash
php artisan sales:send-daily-report
# or with specific date
php artisan sales:send-daily-report --date=2024-01-15
```

**Scheduler setup:**
Add to crontab (production):
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Or for local development:
```bash
php artisan schedule:work
```

## Project Structure

```
ecommerce-cart/
├── app/
│   ├── Console/Commands/          # Console commands
│   │   └── SendDailySalesReportCommand.php
│   ├── Http/Controllers/
│   │   ├── Api/                   # API controllers
│   │   │   ├── CartController.php
│   │   │   └── ProductController.php
│   │   └── Auth/                  # Authentication controllers
│   ├── Jobs/                      # Queue jobs
│   │   ├── SendLowStockNotification.php
│   │   └── SendDailySalesReport.php
│   ├── Mail/                      # Mail classes
│   │   ├── LowStockNotification.php
│   │   └── DailySalesReport.php
│   └── Models/                    # Eloquent models
│       ├── CartItem.php
│       ├── Product.php
│       ├── Sale.php
│       └── User.php
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
│       ├── AdminUserSeeder.php
│       ├── DatabaseSeeder.php
│       └── ProductSeeder.php
├── resources/
│   ├── js/
│   │   ├── Pages/                 # React components
│   │   │   ├── Products/Index.jsx
│   │   │   └── Cart/Index.jsx
│   │   ├── Layouts/
│   │   │   └── AuthenticatedLayout.jsx
│   │   ├── app.jsx
│   │   └── bootstrap.js           # Axios & CSRF setup
│   └── views/
│       ├── app.blade.php          # Main layout
│       └── emails/                # Email templates
│           ├── daily-sales-report.blade.php
│           └── low-stock-notification.blade.php
├── routes/
│   ├── api.php                    # API routes
│   ├── web.php                    # Web routes
│   └── console.php                # Scheduler routes
└── bootstrap/
    └── app.php                    # Application bootstrap
```

## Key Technical Decisions

### 1. Session-Based Authentication for SPA

Instead of using Laravel Sanctum tokens, we implemented session-based authentication because:
- Better security for same-origin requests
- Automatic CSRF protection
- Simpler implementation for SPA
- No need to manage token expiration

### 2. Database-Backed Cart (Not localStorage)

Cart is stored in the database, not browser storage, because:
- Persists across devices and browsers
- Can be accessed server-side for reporting
- Better for multi-device user experience
- Allows admin to view user carts (if needed)

### 3. Queue System for Emails

Emails are sent via queue jobs because:
- Non-blocking user experience
- Retry mechanism for failed emails
- Better performance
- Scalability

## Testing

Run tests:

```bash
php artisan test
```

## Production Deployment

### Build Assets

```bash
npm run build
```

### Optimize Application

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Queue Worker (Production)

Use supervisor or systemd to run queue worker:

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path-to-project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path-to-project/storage/logs/worker.log
stopwaitsecs=3600
```

## Troubleshooting

### CSRF Token Mismatch

If you encounter CSRF token mismatch errors:

1. Clear browser cache and cookies
2. Ensure `resources/views/app.blade.php` has the CSRF token meta tag
3. Check that `bootstrap.js` is loading and setting the token
4. Verify that `bootstrap/app.php` includes `ValidateCsrfToken` middleware
5. Make sure `withCredentials: true` is set in axios configuration

### Authentication Issues

If API calls return 401 Unauthorized:

1. Ensure you're logged in
2. Check that routes are protected with `auth` middleware
3. Verify that `withCredentials: true` is set in axios
4. Check browser console for cookie/session issues

### Queue Not Processing

If emails are not being sent:

1. Ensure queue worker is running: `php artisan queue:work`
2. Check queue connection in `.env`: `QUEUE_CONNECTION=database`
3. Check `failed_jobs` table for failed jobs
4. Review logs: `storage/logs/laravel.log`

## Learning & Development Notes

This project was an excellent learning opportunity for:

- **Laravel 11+** features and architecture
- **React with Inertia.js** for seamless SPA experience
- **Session-based authentication** in SPA context
- **Queue system** for background jobs
- **Email notifications** with Laravel Mail
- **Database relationships** and migrations
- **API design** and RESTful principles
- **CSRF protection** in modern web applications
- **Problem-solving** with AI assistance

## About the Developer

I am passionate about web development and continuously learning new technologies. I used AI assistance (Cursor AI) to help build this project, which allowed me to:

- Learn best practices faster
- Understand complex concepts through AI explanations
- Debug issues more efficiently
- Write cleaner, more maintainable code

I'm open to opportunities where I can:
- Continue learning and growing
- Contribute to real-world projects
- Work with experienced developers
- Start with a lower salary if it means gaining valuable experience

I believe in the value of hands-on experience and am committed to continuous improvement in my development skills.

## License

This project is created for educational and demonstration purposes.

## Acknowledgments

- Built with [Laravel](https://laravel.com)
- Frontend powered by [React](https://react.dev) and [Inertia.js](https://inertiajs.com)
- Styled with [Tailwind CSS](https://tailwindcss.com)
- Developed with assistance from [Cursor AI](https://cursor.sh)

---

**Note:** This project demonstrates modern web development practices and serves as a portfolio piece showcasing full-stack development skills.
