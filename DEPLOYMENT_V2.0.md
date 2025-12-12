# 🚀 تعليمات النشر - النسخة 2.0

## White Meteors Elevators - Deployment Guide

---

## 📌 معلومات النسخة

**اسم النسخة:** `v2.0.0 - Stability & Performance`  
**Tag:** `v2.0.0`  
**التاريخ:** 2025-01-16  
**الحالة:** ✅ جاهزة للنشر

---

## 🔄 خطوات النشر على Hostinger

### 1. الاتصال بالخادم (SSH)

```bash
ssh username@your-server-ip
# أو
ssh username@your-domain.com
```

### 2. الانتقال إلى مجلد المشروع

```bash
cd /home/username/public_html
# أو
cd /home/username/domains/yourdomain.com/public_html
```

### 3. سحب التغييرات من GitLab

```bash
# التأكد من أنك على الفرع الصحيح
git checkout main

# سحب آخر التغييرات
git pull origin main

# أو إذا كنت تريد النسخة المحددة (v2.0.0)
git fetch origin
git checkout v2.0.0
```

### 4. تثبيت/تحديث Dependencies (إذا لزم الأمر)

```bash
composer install --no-dev --optimize-autoloader
```

### 5. تشغيل Migrations (إذا كانت هناك migrations جديدة)

```bash
php artisan migrate --force
```

### 6. تنظيف Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 7. تحسين الأداء

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 8. التحقق من الأذونات

```bash
# التأكد من أن مجلدات التخزين قابلة للكتابة
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ✅ التحقق بعد النشر

### 1. التحقق من Security Headers

افتح Developer Tools > Network > اختر أي request > Headers:

-   يجب أن ترى: `X-Content-Type-Options: nosniff`
-   يجب أن ترى: `X-Frame-Options: SAMEORIGIN`
-   يجب أن ترى: `X-XSS-Protection: 1; mode=block`

### 2. التحقق من Structured Data

افتح: https://search.google.com/test/rich-results
أدخل URL الصفحة الرئيسية وتحقق من Structured Data

### 3. التحقق من Open Graph

افتح: https://developers.facebook.com/tools/debug/
أدخل URL الصفحة وتحقق من Open Graph tags

### 4. التحقق من الأداء

افتح: https://pagespeed.web.dev/
اختبر الصفحة الرئيسية وتحقق من النتائج

---

## 🔄 Rollback (التراجع) إذا لزم الأمر

إذا حدثت مشاكل، يمكنك الرجوع للنسخة السابقة:

```bash
# الرجوع للـ commit السابق
git log --oneline -5  # لرؤية آخر 5 commits
git checkout <commit-hash>  # استبدل <commit-hash> بـ hash الـ commit السابق

# أو الرجوع لـ tag معين
git checkout <previous-tag>
```

---

## 📝 ملاحظات مهمة

1. **النسخ الاحتياطي:** تأكد من عمل نسخة احتياطية قبل النشر
2. **الاختبار:** اختبر على بيئة التطوير أولاً إذا أمكن
3. **المراقبة:** راقب الأخطاء بعد النشر باستخدام Laravel Logs
4. **الأمان:** تأكد من أن `.env` محمي ولا يتم رفعه على Git

---

## 🆘 الدعم

إذا واجهت أي مشاكل:

1. تحقق من Laravel Logs: `storage/logs/laravel.log`
2. تحقق من Server Logs
3. تحقق من PHP Errors
4. راجع ملف `V2.0_CHANGELOG.md` للتغييرات

---

**تاريخ الإنشاء:** 2025-01-16  
**آخر تحديث:** 2025-01-16
