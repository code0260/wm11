# ⚡ البدء السريع - رفع المشروع على Hostinger

## 🎯 نسخ ولصق - جاهز!

### 📝 على Hostinger SSH Terminal:

```bash
# 1. اذهب للمجلد الرئيسي
cd ~/domains/yourdomain.com/public_html

# 2. Pull من GitLab
git pull origin main

# 3. تثبيت المكتبات
composer install --optimize-autoloader --no-dev

# 4. إعداد .env
cp .env.example .env
php artisan key:generate

# عدّل .env بالبيانات الصحيحة:
# - DB_DATABASE
# - DB_USERNAME  
# - DB_PASSWORD
# - APP_URL

# 5. صلاحيات الملفات
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/framework storage/logs public/uploads

# 6. تشغيل Migrations
php artisan migrate --force

# 7. Cache
php artisan optimize:clear
php artisan optimize

# 8. رابط الصور
php artisan storage:link

# ✅ انتهى! افتح الموقع
```

---

## ✅ التحقق

```bash
# راقب الأخطاء
tail -f storage/logs/laravel.log
```

---

## 🚨 حل سريع للمشاكل

```bash
# إذا ظهر خطأ 500
php artisan cache:clear
chmod -R 775 storage bootstrap/cache
php artisan config:cache
```

---

**هذا كل شيء! 🎉**

