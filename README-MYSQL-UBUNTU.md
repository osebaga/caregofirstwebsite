# CAREGOFIRST LIMITED Laravel 12 CMS — MySQL on Ubuntu

## Included CMS modules
- Dashboard overview and unread contact enquiry count
- Products: create, edit, delete, image upload and active/inactive state
- Product categories: CRUD and category assignment to products
- News & articles: CRUD, featured image, publish/draft and publication date
- Homepage sliders: CRUD, image upload, ordering and active/inactive state
- Contact messages: inbox, read/unread state, message detail, email reply link and delete
- Website settings: company name, tagline, email, phone, WhatsApp, address, social links, footer text and logo upload
- Admin users: create/edit/deactivate/delete, admin/editor role; editor cannot manage admin accounts
- Public website reads published products/news, active sliders and saved company settings

## Requirements
- Ubuntu 22.04/24.04 (or compatible)
- PHP 8.2+ and PHP extensions: cli, fpm, mysql, mbstring, xml, curl, zip, bcmath, ctype, fileinfo, tokenizer, openssl, pdo
- Composer 2
- MySQL 8.0+
- Nginx or Apache

## 1. Install system packages
```bash
sudo apt update
sudo apt install -y software-properties-common nginx mysql-server unzip git curl
# Ubuntu 22.04 may need the PHP PPA; Ubuntu 24.04 normally provides PHP 8.3.
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml \
  php8.3-curl php8.3-zip php8.3-bcmath php8.3-gd
```
Install Composer from the official Composer installation instructions if it is not already installed.

## 2. Create MySQL database and user
```bash
sudo mysql
```
Run these SQL statements (choose a strong password):
```sql
CREATE DATABASE caregofirst_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'caregofirst_user'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_LONG_RANDOM_PASSWORD';
GRANT ALL PRIVILEGES ON caregofirst_db.* TO 'caregofirst_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 3. Deploy application
Example deployment path `/var/www/caregofirst`:
```bash
sudo mkdir -p /var/www/caregofirst
sudo unzip caregofirst-laravel-cms-mysql-ubuntu.zip -d /var/www/caregofirst
cd /var/www/caregofirst/caregofirst-laravel
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```
Edit `.env` and set:
```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=caregofirst_db
DB_USERNAME=caregofirst_user
DB_PASSWORD=YOUR_DATABASE_PASSWORD
FILESYSTEM_DISK=public
SESSION_DRIVER=file
CACHE_STORE=file
```

## 4. Run database and storage setup
```bash
php artisan migrate --seed
php artisan storage:link
php artisan optimize
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache
```

## 5. Nginx virtual host
Create `/etc/nginx/sites-available/caregofirst`:
```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/caregofirst/caregofirst-laravel/public;
    index index.php;
    charset utf-8;
    client_max_body_size 12M;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```
Enable and reload:
```bash
sudo ln -s /etc/nginx/sites-available/caregofirst /etc/nginx/sites-enabled/caregofirst
sudo nginx -t && sudo systemctl reload nginx
```
Configure DNS A records to point your domain to the VPS, then install TLS with Certbot (`python3-certbot-nginx`) and run `sudo certbot --nginx -d your-domain.com -d www.your-domain.com`.

## 6. First login
- URL: `https://your-domain.com/admin/login`
- Email: `admin@caregofirst.com`
- Initial password: `ChangeMe123!`

Immediately sign in and create a new strong admin account, then change the initial account password or deactivate it. Do not leave the default password active on a public server.

## Operational notes
- Set correct `MAIL_*` values in `.env` if you want outbound mail. The contact inbox stores submissions in the database; the Reply button opens the configured mail client via `mailto:`.
- Admin uploads are stored on Laravel's public disk under `storage/app/public` and served through `public/storage`.
- After editing production `.env`, run `php artisan config:clear && php artisan config:cache`.
- Back up the MySQL database and `storage/app/public` directory regularly.
- The example Nginx PHP-FPM socket version must match the PHP-FPM version installed on your server.
