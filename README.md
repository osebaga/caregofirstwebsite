# CAREGOFIRST LIMITED — Laravel 12 Website

This is the rebranded Laravel project prepared for CAREGOFIRST LIMITED. It retains the existing application structure and CMS while applying the company identity: navy blue, teal green, white/light-grey surfaces and the slogan **Care Comes First.**

## Included
- Responsive corporate homepage, About Us, Products, Product details, News and Contact Us pages.
- Product categories and product catalogue managed from the admin area.
- Database-driven About Us and Contact Us content.
- Contact enquiry form and admin message inbox.
- Admin management for products, categories, news, homepage sliders, company profile, contact details, site settings and administrator accounts.
- CAREGOFIRST product categories: medical equipment, laboratory products, diagnostic reagents, dialysis products, pharmaceuticals and veterinary healthcare.

## Requirements
- PHP 8.2 or later
- Composer 2
- MySQL 8+ (or SQLite for local development)
- PHP extensions required by Laravel 12

## Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure DB_* and APP_URL in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Production URL: `https://www.caregofirst.co.tz`

## Admin
Open `/admin/login`. On a new database, the seeder creates `admin@caregofirst.co.tz` with the temporary password `ChangeMe123!`. Change this password immediately after the first login. If the database already contains an administrator account, retain its existing credentials.

## Before publishing
1. Upload the official CAREGOFIRST logo through Website Settings.
2. Set the verified company email, phone number, WhatsApp number and Google Maps link in Website Settings / Contact Us. No phone number or email has been fabricated in this package.
3. Replace sample product entries and images with the actual catalogue and approved product information.
4. Review the About Us text and confirm all company statements before publication.
5. Configure production mail settings in `.env` if email notifications are required.

## Existing database upgrade
Back up the database and project files, deploy the updated files, then run:
```bash
php artisan migrate --force
php artisan storage:link
php artisan view:clear
php artisan cache:clear
php artisan config:cache
php artisan view:cache
```

The rebranding migration updates only starter content and leaves verified contact details intact.
