# 🚀 WM Elevators - Deployment Guide for Hostinger

**Last Updated:** January 28, 2025  
**Laravel Version:** 11.45.1  
**PHP Version Required:** 8.2+

---

## 📋 **Pre-Deployment Checklist**

### ✅ Local Environment Status

-   ✅ All migrations tested and working
-   ✅ Database indexes optimized
-   ✅ Performance optimizations applied
-   ✅ CSS/JS minification and optimization
-   ✅ Image lazy loading configured
-   ✅ Cache system configured
-   ✅ Dark mode implemented
-   ✅ Internationalization (EN/AR) working
-   ✅ No linter errors
-   ✅ All features tested

---

## 🗄️ **Database Setup**

### Option 1: Using Laravel's Built-in Command

```bash
php artisan migrate --force
php artisan db:seed --class=MonthSeeder
```

### Option 2: Manual SQL (if needed)

```bash
# Connect to database via phpMyAdmin or MySQL client
# Import structure: Run all migrations in database/migrations/
# Import data: Import your existing data if available
```

### Important Migrations to Check:

1. ✅ `0001_01_01_000000_create_users_table` - User authentication
2. ✅ `2025_01_15_000001_add_performance_indexes` - **Performance critical**
3. ✅ `2025_06_19_173907_add_360_images_to_products_table` - 360 viewer feature
4. ✅ `2025_07_14_095903_modify_contracts_table_for_new_features` - Contracts
5. ✅ `2025_07_14_153707_create_reports_table` - Reports feature

**Note:** The migration `2025_10_31_194634_add_translatable_name_columns_to_tables.php` is NOT in this version. Do NOT try to run it.

---

## 🔐 **Environment Configuration**

### 1. Create `.env` File on Hostinger

```bash
# Copy .env.example to .env
cp .env.example .env

# Generate application key (IMPORTANT!)
php artisan key:generate

# Edit .env with your Hostinger settings
nano .env
```

### 2. Configure `.env` for Hostinger

```env
APP_NAME="WM Elevators"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# Cache Configuration (Use Redis if available)
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# Mail Configuration (Update with your SMTP settings)
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=your_email@your-domain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=your_email@your-domain.com
MAIL_FROM_NAME="${APP_NAME}"

# Storage Configuration
FILESYSTEM_DISK=public

# Additional Settings
LOG_CHANNEL=stack
LOG_LEVEL=error
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

**Critical:** Never deploy without a secure APP_KEY!

---

## 📁 **File Upload & Permissions**

### 1. Upload Project Files

Via FTP/SFTP or Git:

```bash
# Option A: Git Clone (Recommended)
git clone https://gitlab.com/omar_hamolaila-group/wmelevators.git

# Option B: Upload via FTP/SFTP
# Upload entire project folder to public_html/
```

### 2. Set Correct Permissions

```bash
# Set proper permissions
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/framework
chmod -R 775 storage/logs
chmod -R 775 public/uploads

# Set ownership (adjust user:group to match your hosting)
sudo chown -R your-user:your-group storage bootstrap/cache
```

### 3. Create Symbolic Link for Storage

```bash
php artisan storage:link
```

This creates: `public/storage` → `storage/app/public`

---

## 🔧 **Laravel Setup Commands**

### Run on Hostinger Server (via SSH or Hostinger Terminal):

```bash
# Navigate to project directory
cd /path/to/your/project

# Install dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed --class=MonthSeeder

# Clear and cache configuration
php artisan config:clear
php artisan config:cache

# Clear and cache routes
php artisan route:clear
php artisan route:cache

# Clear and cache views
php artisan view:clear
php artisan view:cache

# Clear application cache
php artisan cache:clear

# Optimize for production
php artisan optimize:clear
php artisan optimize

# Create storage link
php artisan storage:link
```

---

## 🎨 **Frontend Assets**

### Option 1: Use Pre-built Assets (Recommended)

The `public/build/` folder already contains optimized assets:

-   ✅ `app-BaVMVknW.css`
-   ✅ `app-BwNJRmJ1.js`
-   ✅ `manifest.json`

**No build step required!**

### Option 2: Rebuild Assets (if needed)

```bash
# Install Node dependencies
npm install

# Build for production
npm run build
```

---

## 🗂️ **Directory Structure on Hostinger**

```
public_html/
├── .env                          # Environment configuration (SECURE!)
├── app/                          # Application code
├── bootstrap/
│   └── cache/                    # Must be writable (775)
├── config/
├── database/
│   ├── migrations/               # Run: php artisan migrate
│   └── seeders/
├── public/                       # Web root
│   ├── assets/                   # Static assets
│   ├── build/                    # Vite build assets
│   ├── css/                      # Bootstrap, custom CSS
│   ├── js/                       # jQuery, Swiper, etc.
│   ├── uploads/                  # User uploads (775)
│   ├── storage -> ../storage/app/public  # Symlink
│   ├── .htaccess                 # Apache rewrite rules
│   └── index.php                 # Entry point
├── resources/
│   ├── views/                    # Blade templates
│   ├── lang/                     # Translations (EN/AR)
│   └── css/
├── routes/
├── storage/                      # Must be writable (775)
│   ├── app/
│   ├── framework/
│   ├── logs/
│   └── public/                   # User uploads storage
├── vendor/                       # Composer dependencies
├── artisan                       # Laravel CLI
├── composer.json
└── composer.lock
```

---

## 🌐 **Web Server Configuration**

### Apache (.htaccess in public/)

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Gzip Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>

# Browser Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType font/woff "access plus 1 year"
    ExpiresByType font/woff2 "access plus 1 year"
</IfModule>
```

### Nginx (if applicable)

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## ✅ **Post-Deployment Verification**

### 1. Check Core Functionality

✅ Home page loads correctly  
✅ Products display in shop  
✅ Product details page works  
✅ 360 viewer loads images  
✅ User authentication works  
✅ Admin dashboard accessible  
✅ Dark mode toggles correctly  
✅ Language switcher (EN/AR) works  
✅ Images lazy load properly

### 2. Test Performance

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run optimization
php artisan optimize

# Check database indexes
php artisan db:show
```

### 3. Monitor Logs

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check web server error logs
tail -f /var/log/apache2/error.log
# or
tail -f /var/log/nginx/error.log
```

---

## 🔒 **Security Checklist**

✅ `.env` file is NOT publicly accessible  
✅ `APP_DEBUG=false` in production  
✅ `APP_KEY` is set and secure  
✅ Database credentials are correct  
✅ Storage directories have correct permissions (775)  
✅ CSRF protection enabled  
✅ SQL injection prevention (Eloquent ORM)  
✅ XSS protection (Blade escaping)  
✅ HTTPS enabled (SSL certificate)  
✅ File upload validation working  
✅ Authentication middleware active

---

## 🚨 **Troubleshooting**

### Issue: 500 Internal Server Error

**Solutions:**

1. Check `storage/logs/laravel.log` for errors
2. Verify file permissions: `chmod -R 775 storage bootstrap/cache`
3. Run: `php artisan cache:clear`
4. Check `.env` file configuration
5. Verify APP_KEY is set: `php artisan key:generate`

### Issue: Database Connection Error

**Solutions:**

1. Verify database credentials in `.env`
2. Check database exists in phpMyAdmin
3. Ensure database user has proper permissions
4. Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

### Issue: Images Not Loading

**Solutions:**

1. Create storage symlink: `php artisan storage:link`
2. Check `public/uploads/` directory exists and has 775 permissions
3. Verify file upload size limits in `php.ini`
4. Check `.htaccess` allows image file types

### Issue: CSS/JS Not Loading

**Solutions:**

1. Clear browser cache and hard reload (Ctrl+F5)
2. Run: `php artisan view:clear`
3. Check `public/build/` directory exists
4. Verify CDN links are accessible
5. Check browser console for 404 errors

### Issue: 360 Viewer Not Working

**Solutions:**

1. Verify images in `public/uploads/products/360/`
2. Check image format is correct (2:1 aspect ratio)
3. Verify Pannellum library loaded: check browser console
4. Check CORS settings if loading from different domain
5. Verify large images have proper timeout (we set 300 seconds)

---

## 📊 **Performance Optimization**

### Already Implemented ✅

1. ✅ **Database Indexing** - Composite indexes on frequently queried columns
2. ✅ **Query Caching** - `Cache::remember()` for homepage and products
3. ✅ **Eager Loading** - Prevents N+1 query problems
4. ✅ **Lazy Loading** - Images load on demand
5. ✅ **Deferred Scripts** - Non-critical JS loads after page render
6. ✅ **CSS Optimization** - Non-critical CSS loaded via preload
7. ✅ **Font Optimization** - Google Fonts loaded with print media swap
8. ✅ **Resource Hints** - DNS prefetch and preconnect for CDNs
9. ✅ **Minification** - CSS/JS already optimized in build folder

### Additional Optimizations (Optional)

```bash
# Enable OPcache (recommended for production)
# Edit php.ini:
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2

# Enable Redis for caching (if available)
# In .env:
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Install Redis:
composer require predis/predis
```

---

## 🔄 **Maintenance & Updates**

### Regular Maintenance Commands

```bash
# Clear caches daily (set up cron job)
php artisan cache:clear

# Optimize application weekly
php artisan optimize

# Check for errors
tail -f storage/logs/laravel.log
```

### Update Process

```bash
# Pull latest code from GitLab
git pull origin main

# Install new dependencies (if any)
composer install --optimize-autoloader --no-dev

# Run new migrations (if any)
php artisan migrate --force

# Clear and re-cache everything
php artisan optimize:clear
php artisan optimize

# Rebuild frontend assets (if needed)
npm run build
```

---

## 📝 **Backup Strategy**

### Database Backup

```bash
# Create backup via mysqldump
mysqldump -u your_user -p your_database > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u your_user -p your_database < backup_20250128.sql
```

### Files Backup

```bash
# Backup uploads directory
tar -czf uploads_backup_$(date +%Y%m%d).tar.gz public/uploads

# Backup entire storage
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage
```

**Recommendation:** Set up automatic daily backups via cPanel or cron job.

---

## 🎯 **Final Checklist**

Before going live, verify:

✅ All migrations run successfully  
✅ Database seeded with initial data  
✅ `.env` configured correctly  
✅ `APP_KEY` generated  
✅ Storage symlink created  
✅ File permissions set (775 for storage)  
✅ Web server rewrite rules working  
✅ HTTPS/SSL enabled  
✅ All features tested  
✅ Performance optimizations active  
✅ Backups configured  
✅ Error logging set up  
✅ Admin account created  
✅ Content uploaded

---

## 📞 **Support**

If you encounter issues:

1. Check `storage/logs/laravel.log` for detailed errors
2. Review this deployment guide
3. Check Laravel documentation
4. Contact Hostinger support if server-related

---

## 🎉 **Success Indicators**

You'll know deployment succeeded when:

✅ Website loads without errors  
✅ All pages display correctly  
✅ Dark mode works  
✅ Language switching works  
✅ Images load properly  
✅ Admin can log in  
✅ Products display in shop  
✅ 360 viewer works  
✅ No console errors in browser  
✅ Pages load fast (< 3 seconds)  
✅ Mobile responsive

---

**Deployment Status:** Ready ✅  
**Last Verified:** January 28, 2025  
**Version:** 20a1a9e (Add comprehensive improvements summary documentation)
