# 🔧 تعليمات إصلاح الـ Migration على Hostinger

## 🚨 المشكلة

فشل الـ migration بسبب تعارض مع SQLite في `2025_06_18_120519_add_fields_to_maintenance_appointments_table`.

## ✅ الحل

تم إصلاح الـ migrations على GitLab. اتبع هذه الخطوات:

---

## 📋 الخطوات على Hostinger

### 1️⃣ Pull التحديثات الجديدة

```bash
cd ~/domains/wmelevators.com/public_html
git pull origin main
```

### 2️⃣ أعد تشغيل Migrations

```bash
php artisan migrate:fresh --force
```

⚠️ **تحذير:** `migrate:fresh` سيحذف جميع البيانات الموجودة!

### 3️⃣ إذا كنت تريد الاحتفاظ بالبيانات

```bash
# أحذف جدول migrations فقط
php artisan tinker
```

```php
DB::statement('DROP TABLE IF EXISTS migrations');
exit
```

```bash
# أعد تشغيل migrations
php artisan migrate --force
```

### 4️⃣ مسح Cache

```bash
php artisan optimize:clear
php artisan optimize
```

---

## 🎯 بديل آمن (بدون حذف البيانات)

إذا كنت تريد الاحتفاظ بجميع البيانات:

```bash
# 1. Back up database first!
mysqldump -u username -p database_name > backup_before_fix.sql

# 2. Pull updates
git pull origin main

# 3. Mark the failed migration as completed manually
php artisan migrate --pretend

# 4. If everything looks ok, force run
php artisan migrate --force
```

---

## 📞 إذا استمرت المشاكل

اتصل بالدعم أو راجع `storage/logs/laravel.log`:

```bash
tail -f storage/logs/laravel.log
```

---

**التحديث الأخير:** e3c5592  
**التاريخ:** 28 يناير 2025

