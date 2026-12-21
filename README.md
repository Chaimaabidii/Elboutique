# El Boutique

> Full-stack fashion e-commerce application built with Laravel. It combines a customer storefront, order lifecycle, loyalty features, and a role-protected back-office for catalogue and sales management.

<p align="center">
  <img src="docs/1.png" alt="El Boutique storefront" width="82%">
</p>

<p align="center">
  <img src="docs/Capture%20d%27%C3%A9cran%202026-12-20%20234914.png" alt="El Boutique product catalogue" width="82%">
</p>

## Overview

El Boutique is a portfolio project that demonstrates the end-to-end concerns of a transactional web application: catalogue discovery, product variants, authenticated checkout, order administration, reporting, and role-based access control.

It supports two main user journeys:

- **Customers** discover products, manage a cart and wishlist, complete checkout, and follow their orders.
- **Administrators** maintain the catalogue, fulfil orders, manage merchandising content and promotions, and consult sales indicators.

## Highlights

| Customer experience | Administration |
| --- | --- |
| Catalogue search and filtering by category, brand, colour, size, and price | CRUD management for products, categories, brands, slides, and coupons |
| Product variants with multi-select colours and sizes | Order status management and PDF order export |
| Cart, wishlist, coupons, loyalty points, and cash-on-delivery checkout | Dashboard metrics, product-sales analytics, and PDF sales report |
| Account profile, saved delivery address, and order history | Protected admin routes enforced by authentication and role middleware |

## Technology

| Layer | Stack |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM |
| Frontend | Blade templates, Tailwind CSS, Bootstrap, Alpine.js |
| Build tooling | Vite and npm |
| Data | MySQL or MariaDB |
| Cart | surfsidemedia/shoppingcart |
| Media | intervention/image-laravel |
| Documents | barryvdh/laravel-dompdf |
| Testing | PHPUnit and Laravel feature tests |

## Architecture

~~~text
app/
├── Http/
│   ├── Controllers/      Storefront, cart, account, and back-office workflows
│   └── Middleware/       Access control, including administrator protection
├── Models/               Eloquent domain models
└── Notifications/        Application notifications
database/
├── migrations/           Relational schema evolution
├── seeders/              Demo catalogue and reporting data
└── factories/            Test and development factories
resources/
├── views/                Blade storefront and admin interfaces
├── css/                  Frontend styles
└── js/                   Frontend entry points
routes/
├── web.php               Application routes
└── auth.php              Authentication routes
tests/                    Feature and unit tests
~~~

## Local setup

### Prerequisites

- PHP 8.2 or later
- Composer 2
- Node.js 20 or later with npm
- MySQL 8+ or MariaDB

> The reporting queries use MySQL-compatible SQL. MySQL or MariaDB is recommended for the complete application workflow.

### 1. Clone and install

~~~bash
git clone <repository-url>
cd Smart_Ecommerce
composer install
npm install
~~~

### 2. Configure the environment

Create the local environment file:

~~~bash
# macOS / Linux
cp .env.example .env
~~~

~~~powershell
# Windows PowerShell
Copy-Item .env.example .env
~~~

Generate the application key:

~~~bash
php artisan key:generate
~~~

Create an empty database, then configure these values in .env:

~~~dotenv
APP_NAME="El Boutique"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=el_boutique
DB_USERNAME=root
DB_PASSWORD=
~~~

### 3. Create the schema and demo catalogue

~~~bash
php artisan migrate --seed
npm run build
~~~

The included seeders populate a demonstration catalogue, brands, categories, slides, and month data. Product images are already available under public/uploads.

### 4. Run the application

In one terminal:

~~~bash
php artisan serve
~~~

For asset hot reload, run this in a second terminal:

~~~bash
npm run dev
~~~

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Windows / XAMPP

If PHP is not in your PATH, call the XAMPP executable explicitly:

~~~powershell
& "C:\xampp\php\php.exe" artisan migrate --seed
& "C:\xampp\php\php.exe" artisan serve
~~~

## Product variants

From **Admin → Products → Add Product**, select one or more colours and sizes. The selected values are stored with the product, exposed as storefront filters, and attached to cart and order items when a customer chooses a variant.

## Quality checks

~~~bash
# Run the automated test suite
php artisan test

# Apply Laravel's code style checks/fixes
./vendor/bin/pint

# Build production frontend assets
npm run build

# Clear Laravel caches after configuration or view changes
php artisan optimize:clear
~~~

Current automated tests focus mainly on Laravel Breeze authentication and profile workflows. The next high-value additions are feature tests for cart totals, checkout, coupon rules, stock updates, and admin authorization.

## Security and production notes

- Do not commit .env files, credentials, or provider keys.
- Use a unique APP_KEY and set APP_DEBUG=false in production.
- Configure database, mail, cache, queue, and file storage through production environment variables.
- Ensure storage/ and bootstrap/cache/ are writable by the web process.
- Admin routes require an authenticated account with utype=ADMIN.

## Current scope and roadmap

The project currently supports cash-on-delivery checkout and local product uploads. The sales estimate is intentionally a simple 10% uplift over recorded product sales; it is a reporting heuristic, not a predictive ML model.

Potential next steps:

- Integrate an online payment provider.
- Add automated test coverage for commerce workflows.
- Add inventory reservations and transactional stock handling.
- Move media storage to an object-storage provider.
- Add CI checks for tests, code style, and frontend builds.

## License

This repository does not currently declare a license. Add one before distributing or reusing the code outside the project team.

