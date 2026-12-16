# CAREGOFIRST LIMITED public-page redesign

This update refreshes the About Us, Products and Contact pages to match the official CAREGOFIRST LIMITED visual identity:

- Primary corporate colour: navy blue `#102B46`
- Secondary corporate colour: teal green `#18A99B`
- White and light-grey backgrounds
- Manrope headings and DM Sans body typography
- Professional medical imaging hero imagery
- Official slogan: **Care Comes First.**

## Page changes

- About Us: redesigned company introduction, commitments, values and brand-promise sections.
- Products: redesigned catalogue header, product cards, category selection, keyword search, result count, empty state and enquiry CTA.
- Contact Us: redesigned contact information panel and enquiry form while retaining the existing POST route, field names and validation flow.
- Products filtering: category slug and keyword filtering are handled by `WebsiteController`; pagination preserves query parameters.

## Deploy to the existing Ubuntu server

Back up the application and database, upload the updated project files, then from the Laravel project directory run:

```bash
php artisan view:clear
php artisan cache:clear
php artisan config:cache
php artisan view:cache
```

No database migration is required for this page redesign. Existing product, category, contact-message and site-settings tables are used.
