# Setup & Deployment Guide

## Prerequisites

Ensure you have the following installed:

-   PHP 8.2 or later
-   Composer
-   Node.js & npm
-   MySQL
-   Nginx or Apache (for production)

## Local Setup

**1. Clone the Repository**

```sh
git clone <repository-url>
cd <project-folder>
```

**2. Install PHP Dependencies**

```sh
composer install
```

**3. Copy & Configure Environment**

```sh
cp .env.example .env
```

Update .env with database and other necessary configurations.

**4. Generate Application Key**

```sh
php artisan key:generate
```

**5. Run Migrations**

```sh
php artisan migrate
```

**6. Install Frontend Dependencies**

```sh
npm install
```

**7. Run Vite for Development**

```sh
npm run dev
```

**8. Start Local Server**

```sh
php artisan serve
```

## Deployment Steps (VPS with Nginx)

**1. Server Setup**

-   Ubuntu server (recommended)
-   PHP 8.2+
-   MySQL
-   Nginx or Apache
-   Certbot (if using Let's Encrypt for SSL)

**2. Clone Repository & Set Up Environment**

```sh
cd /var/www/
git clone <repository-url> project-name
cd project-name
cp .env.example .env
```
Update .env with production configurations.

__3. Install Dependencies__
```sh
composer install --no-dev --optimize-autoloader
npm install
npm run build
```
__4. Set Up Database__
```sh
php artisan migrate --force
```
__5. Set Proper Permissions__

```sh
chown -R www-data:www-data /var/www/project-name
chmod -R 775 storage bootstrap/cache
```

__6. Configure Nginx__
Create a new Nginx configuration file:

```sh
sudo nano /etc/nginx/sites-available/project-name
```
Add the following:

```conf
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/project-name/public;

    index index.php index.html;
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```
Enable and reload Nginx:

```sh
sudo ln -s /etc/nginx/sites-available/project-name /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

__7. Optimize and Restart Services__

```sh
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

__8. Set Up SSL (Optional)__

```sh
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```
