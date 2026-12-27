# CAREGOFIRST WEBSITE + ERP INTEGRATION

This package combines the public CAREGOFIRST LIMITED website and its content-management backend from
`carewave-laravel` with the existing `caregofirstweb` Laravel ERP application.

## Single application and default landing page

This is one Laravel application with one `artisan` entry point, one `composer.json`, one `routes/web.php`, one `public/index.php`, and one shared application bootstrap. The `/` route is explicitly registered to `WebsiteController::home`, so opening the domain or running `php artisan serve` lands on the public CAREGOFIRST website. The ERP remains inside this same Laravel application behind its authenticated routes; it is not a second project or a separate website.

The public navigation includes a **Login** button linking to `/admin/login` for website administration. The ERP user login remains at `/login`.

## What was integrated

- Public corporate website: Home, About Us, Products catalogue, Brands & Partners, Industries,
  Procurement, News, Contact Us, quotation basket, quotation submission and quotation tracking.
- Website administration: dashboard, products, product categories, sliders, news, enquiries,
  quotations, About Us, Contact Us, site settings and administrator accounts.
- Public website navigation now includes a **Login** button linking to `/admin/login`.
- Existing ERP features and its Laravel authentication routes remain in place.
- ERP product and brand screens have been moved to `/inventory/products` and `/inventory/brands`
  so they do not conflict with the public website catalogue and brand pages.
- The ERP `products` table and its `category_id` relation remain untouched. Website catalogue items
  use a dedicated `website_products` table and website categories use `product_categories`.

## Installation / update

1. Back up the current database and application directory before deploying.
2. Copy the contents of this project over the existing `caregofirstweb` application.
3. Keep your existing `.env` file. Do not replace it with another environment file.
4. From the application root run:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize:clear
   ```

5. Build frontend assets only if your deployment uses Vite:

   ```bash
   npm install
   npm run build
   ```

6. Ensure `storage` and `bootstrap/cache` are writable by the web-server user.

## Create the first website administrator

The website CMS uses its own `admin_users` table and `/admin/login` session, separate from the
existing ERP users. After running migrations, create the first CMS administrator:

```bash
php artisan tinker
```

Then in Tinker:

```php
\App\Models\AdminUser::create([
    'name' => 'Website Administrator',
    'email' => 'admin@caregofirst.co.tz',
    'password' => 'CHANGE-THIS-TO-A-STRONG-PASSWORD',
    'role' => 'admin',
    'is_active' => true,
]);
```

Use the email and password you supplied at creation to sign in at `/admin/login`. Change the sample
password immediately; do not publish it or commit it to source control.

## Product catalogue note

The website CMS uses its own `website_products` table, separate from the ERP inventory `products`
  table. This keeps ERP stock, prices, brands, units, warehouses and category relationships unchanged.
  Use the CMS product editor to add products intended for public display.

## Important

- The package intentionally excludes `.env`, `vendor`, and `node_modules`. Retain your live `.env`
  and run Composer/NPM installation on the deployment environment as appropriate.
- Review database backups before migrations. The migrations add website tables and catalogue columns;
  they do not import records from a separate Carewave database.
- Uploaded website images are stored on Laravel's `public` disk. Ensure the public storage symlink
  exists and include the contents of `storage/app/public` when migrating existing uploads.


## ERP Website Management and shared product catalogue

After signing in through the ERP login (`/login`), open **Website Management** in the ERP sidebar. The section provides: Website Overview, About Us Content, Contact Details, Website Settings, Homepage Sliders, News & Updates, and Website Products (ERP).

The public catalogue now reads from the ERP `products` table. To publish a product, open **Website Products (ERP)**, edit or create the inventory item, complete its Website Catalogue Summary and Description, and tick **Show this product on public website**. Its ERP category and uploaded product image are used on the public website. Stock and selling price remain managed by ERP.

Run the new migrations on the existing database after taking a backup:

```bash
php artisan migrate
php artisan storage:link
php artisan optimize:clear
```

Existing quotation line descriptions are preserved during the product-source migration; old website-catalogue product IDs are cleared so future quote items reference ERP products.
