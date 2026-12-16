# CAREGOFIRST LIMITED Homepage Branding Update

This update applies the official CAREGOFIRST LIMITED corporate identity to the public homepage:

- Official slogan: **Care Comes First.**
- Primary colour: navy blue (`#102B46`).
- Secondary colour: teal green (`#18A99B`).
- Supporting surfaces: white and light grey.
- Modern Manrope and DM Sans typography.
- Replaced the old hero image (which contained a cookie popup baked into the image) with a clean professional medical imaging suite image.
- Updated homepage copy, product highlights, trust points, company promise and contact CTA.
- Updated header and footer slogan presentation.
- Added a migration to update the existing MySQL `tagline` setting.

## Apply to an existing Ubuntu installation

Back up the project and database, upload/replace the updated project files, then run:

```bash
php artisan migrate --force
php artisan view:clear
php artisan cache:clear
php artisan config:cache
php artisan view:cache
```

The hero image is stored at `public/images/medical-hero.webp`.
