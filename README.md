# STRGHTAHEAD Ecommerce

A full-featured ecommerce web application built with Laravel 12, featuring product management, shopping cart, Midtrans payment gateway integration, RajaOngkir shipping calculation, and a secure admin dashboard.

---

## Features

### Storefront
- Product catalog with category filtering, price filtering, and sorting
- Product detail pages with image gallery and customer reviews
- Full-text product search
- Product recommendation engine (scored by category, keywords, price similarity, and SKU family)
- Homepage hero slider (admin-managed)

### Shopping
- Persistent shopping cart (database-backed, survives logout)
- Wishlist with move-to-cart support
- Coupon/discount code support (fixed amount and percentage)
- Real-time shipping cost calculation via RajaOngkir (JNE)
- Midtrans Snap payment gateway integration

### User Account
- Email/password registration with email verification
- Profile management (name, email, phone, address, district)
- Order history with pagination and status tracking
- Shipment tracking number (resi) display
- Product review and rating submission
- Delivery confirmation

### Security
- Account lockout after 5 consecutive failed login attempts (15-minute lock)
- IP + email rate limiting via Laravel's built-in throttle
- Atomic login attempt counter (race-condition safe)
- User enumeration protection (uniform error messages)
- CSRF protection on all forms
- Email verification required before checkout

### Admin Dashboard
- Revenue analytics (current month vs previous month)
- Monthly revenue and order volume graphs
- Order management with shipping receipt updates
- Full CRUD: Products, Categories, Coupons, Slides
- User management
- Contact form submission inbox
- Site settings

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Bootstrap 5.2, Tailwind CSS 4, Axios, Vite |
| Database | MySQL / MariaDB |
| Payment | Midtrans PHP SDK 2.6 |
| Shipping | RajaOngkir Komerce API |
| Cart | surfsidemedia/shoppingcart 2.0 |
| Image Processing | Intervention Image |
| Auth | Laravel UI, Laravel built-in Auth |

---

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18 & npm
- MySQL or MariaDB
- A [Midtrans](https://midtrans.com) account (Sandbox for development)
- A [RajaOngkir Komerce](https://rajaongkir.komerce.id) API key

---

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd strghtahead-ecommerce
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Copy and configure environment file

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your settings (see [Configuration](#configuration) below).

### 5. Create the database

Create a MySQL database named `strghtahead_db` (or any name you prefer), then update `DB_DATABASE` in `.env`.

### 6. Run migrations

```bash
php artisan migrate
```

Alternatively, import the provided SQL dump to restore the full schema and seed data:

```bash
mysql -u root -p strghtahead_db < strghtahead_db.sql
```

### 7. Create storage symlink

```bash
php artisan storage:link
```

### 8. Build frontend assets

```bash
# Development (with hot reload)
npm run dev

# Production build
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

---

## Configuration

All settings are managed via the `.env` file.

### Application

```env
APP_NAME="STRGHTAHEAD"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=en
```

### Database

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=strghtahead_db
DB_USERNAME=root
DB_PASSWORD=
```

### Session & Cache

```env
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Email (required for email verification)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="noreply@strghtahead.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Midtrans Payment Gateway

```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

Set `MIDTRANS_IS_PRODUCTION=true` when deploying to production. Sandbox and production use separate API keys.

### RajaOngkir Shipping

The API key is configured inside `app/Services/OngkirService.php`. Replace the value of the `api_key` header with your RajaOngkir Komerce API key.

---

## User Roles

The application has two user types, controlled by the `utype` column on the `users` table.

| Role | Value | Access |
|---|---|---|
| Customer | `USR` (default) | Storefront, cart, checkout, account dashboard |
| Admin | `ADM` | Everything above + `/admin` dashboard |

To grant admin access to a user, update their `utype` in the database:

```sql
UPDATE users SET utype = 'ADM' WHERE email = 'admin@example.com';
```

---

## Database Schema

| Table | Purpose |
|---|---|
| `users` | Accounts with login attempt tracking and lockout |
| `categories` | Product categories (supports parent/child hierarchy) |
| `products` | Products with pricing, stock status, images, and SKU |
| `coupons` | Discount codes (fixed or percentage, with expiry) |
| `transactions` | Orders including shipping and payment details |
| `transaction__details` | Order line items with customer ratings |
| `slides` | Homepage hero banner slides |
| `contacts` | Contact form submissions |
| `shoppingcart` | Persistent cart and wishlist sessions |
| `sessions` | Database-backed user sessions |
| `cache` | Application cache storage |

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/          # Login, Register, Password Reset, Email Verification
│   │   ├── AdminController.php
│   │   ├── CartController.php
│   │   ├── HomeController.php
│   │   ├── MidtransController.php
│   │   ├── RajaOngkirController.php
│   │   ├── ShopController.php
│   │   ├── UserController.php
│   │   └── WishlistController.php
│   └── Middleware/
│       ├── AuthAdmin.php       # Admin role guard
│       └── RestoreCart.php     # Restore cart/wishlist on login
├── Models/                     # Eloquent models
├── Services/
│   ├── OngkirService.php       # RajaOngkir shipping API wrapper
│   └── ProductRecommendationService.php
config/
├── midtrans.php                # Midtrans payment config
├── cart.php                    # Shopping cart config
database/
├── migrations/                 # All database migrations
└── strghtahead_db.sql          # Full database dump
resources/views/
├── auth/                       # Login, register, password reset views
├── layouts/                    # Master layout templates
├── admin/                      # Admin dashboard views
└── ...                         # Storefront views
routes/
└── web.php                     # All application routes
```

---

## Login Security

Login attempts are tracked per account in the database.

- After **5 consecutive failed attempts**, the account is locked for **15 minutes**
- A second layer of IP+email rate limiting is applied by Laravel's built-in throttle
- The lockout is enforced atomically to prevent race-condition bypasses
- Error messages are uniform regardless of whether the email exists, preventing account enumeration
- Successful login resets the attempt counter

---

## Payment Flow

1. Customer fills in checkout form (address, district, shipping method)
2. App calls RajaOngkir to calculate shipping cost
3. Order is saved in `transactions` with status `Menunggu Pembayaran` (Awaiting Payment)
4. App generates a Midtrans Snap token and opens the payment popup
5. On successful payment, Midtrans sends a webhook to `POST /payment/success`
6. Transaction status updates to `Dikemas` (Being Packed)
7. Admin updates shipping receipt (resi) via admin panel
8. Customer confirms delivery via account dashboard

---

## Running Tests

```bash
php artisan test
```

Tests are located in `tests/Feature/` and `tests/Unit/`.

---

## License

This project is developed for academic purposes (Semester 6).
