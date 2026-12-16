# CAREGOFIRST LIMITED About Us and Contact Us database CMS

## Included
- `about_us` table and AboutUs model for company profile, mission, vision, core values, image, slogan and publication status.
- `contact_us` table and ContactUs model for contact page introduction, email, phone, WhatsApp, address, Google Maps URL and publication status.
- Admin pages at `/admin/about-us` and `/admin/contact-us`.
- Public About Us and Contact Us pages query active records from MySQL.
- Existing `contact_messages` inbox and public contact form submission are retained.

## Deploy
Back up your database and files, upload the project, then run:
```bash
php artisan migrate --force
php artisan storage:link
php artisan view:clear
php artisan cache:clear
php artisan config:cache
```
Log into `/admin`, then use About Us and Contact Details in the sidebar. Update contact numbers, email and map link with verified company details before publishing.
