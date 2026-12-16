# CAREGOFIRST LIMITED — Stage 2: Quotation Workflow

This stage adds a working product quotation request workflow to the existing Laravel 12 application.

## Customer workflow
1. Open Products and view a product.
2. Enter a quantity and choose **Add to quotation list**.
3. Add more products as needed.
4. Open **Request a Quote**, adjust quantities, and continue to the enquiry form.
5. Enter customer/company details, location, contact details, product specifications and an optional message.
6. Submit the request and receive a unique reference such as `CGF-YYMMDD-XXXXXX`.
7. Use **Track a quotation** with the reference and email address to see the request status.

No online payment is collected. Product prices are not assumed or displayed.

## Administrator workflow
- Sign in at `/admin/login`.
- Open **Quotations** in the admin sidebar.
- Search by reference, customer, company or email; filter by status.
- Open a request to review customer details, products, quantities and specifications.
- Update status: Pending, Reviewing, Quoted, Approved, Rejected or Closed.
- Optionally save the quoted amount and currency (TZS, USD or EUR), plus internal notes.
- The dashboard shows total and pending quotation counts and recent requests.

Internal notes are not exposed on the public tracking page. The public tracking lookup requires both the reference and the submitter's email address.

## New database tables
- `quote_requests`
- `quote_request_items`

## Deployment to an existing production database
Back up both the project and database before deploying. Do not run `migrate:fresh` on production. Do not run `db:seed` against an established production database unless you intentionally want the starter seed data.

```bash
# From the Laravel project directory
php artisan down

# Back up database (replace DB name/user with values from .env)
mysqldump -u DB_USER -p DB_NAME > storage/backup-before-quote-stage.sql

# After uploading/extracting the updated source files:
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

If `storage:link` already exists, Laravel may report that it exists; that is not a reason to delete uploaded media. Keep the existing `.env`, uploaded files in `storage/app/public`, and production database.

## Important deployment checks
- Confirm `APP_URL=https://www.caregofirst.co.tz` (or the actual canonical production URL).
- Confirm `SESSION_DRIVER` is configured for persistent sessions; the quotation cart uses the session.
- Confirm the web server can write to `storage` and `bootstrap/cache`.
- Confirm the new migration ran with `php artisan migrate:status`.
- Test the workflow using a real product and a test email address before announcing it to customers.

## Stage 2 limitations
This stage includes request capture, reference generation, admin processing, quotation amount/status storage and customer status lookup. It does **not** yet generate a branded quotation PDF, automatically email a confirmation, send WhatsApp notifications, or provide customer login/history. Those require a separate next implementation stage and production mail/WhatsApp configuration.
