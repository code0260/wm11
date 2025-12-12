# 🚀 أوامر ضبط المشروع على Hostinger

## 📋 قائمة الأوامر الكاملة للتنفيذ على Hostinger

---

## ⚡ **الأوامر بالترتيب** (انسخ والصق مباشرة)

### 1️⃣ **نسخ احتياطي (إن وجدت بيانات موجودة)**

```bash
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql
```

**ملاحظة:** بدّل `username` و `database_name` بقيمك الفعلية من `.env`

---

### 2️⃣ **الذهاب لمجلد المشروع**

```bash
cd ~/domains/yourdomain.com/public_html
# أو
cd /home/username/public_html
```

---

### 3️⃣ **Pull أحدث التغييرات من GitLab**

```bash
git pull origin main
```

**إذا كان المشروع ليس على Git:**

```bash
git clone https://gitlab.com/omar_hamolaila-group/wmelevators.git .
```

---

### 4️⃣ **تثبيت المكتبات**

```bash
composer install --optimize-autoloader --no-dev
```

---

### 5️⃣ **إعداد ملف .env**

```bash
# إذا كان ملف .env موجود، احذفه وأنشئ واحد جديد
rm .env
cp .env.example .env
```

**ثم عدّل `.env` بالبيانات الصحيحة:**

```env
APP_NAME="WM Elevators"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# باقي الإعدادات حسب الحاجة
```

---

### 6️⃣ **توليد مفتاح التطبيق**

```bash
php artisan key:generate
```

⚠️ **مهم جداً:** لا تتخطى هذه الخطوة!

---

### 7️⃣ **إعداد الصلاحيات**

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/framework
chmod -R 775 storage/logs
chmod -R 775 public/uploads
```

---

### 8️⃣ **تشغيل Migrations**

```bash
php artisan migrate --force
```

**سيتم تشغيل هذه الـ Migrations بالترتيب:**

-   ✅ إضافة أعمدة `name_en` و `name_ar` للترجمة
-   ✅ إصلاح جدول `contracts`
-   ✅ إضافة indexes للأداء
-   ✅ باقي الـ migrations الموجودة مسبقاً

---

### 9️⃣ **تسطيح البيانات (اختياري)**

```bash
php artisan db:seed --class=MonthSeeder
```

---

### 🔟 **مسح الـ Cache**

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

---

### 1️⃣1️⃣ **تهيئة الـ Cache للإنتاج**

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

### 1️⃣2️⃣ **إنشاء رابط التخزين**

```bash
php artisan storage:link
```

---

## ✅ **التحقق من النجاح**

### تحقق من أن الموقع يعمل:

```bash
# افتح المتصفح واذهب إلى
https://your-domain.com
```

### تحقق من الأخطاء:

```bash
tail -f storage/logs/laravel.log
```

### إذا رأيت أخطاء، شغّل:

```bash
php artisan cache:clear
php artisan config:clear
```

---

## 🚨 **حل المشاكل الشائعة**

### مشكلة: خطأ 500

```bash
php artisan cache:clear
chmod -R 775 storage bootstrap/cache
php artisan config:cache
```

### مشكلة: قاعدة البيانات غير موجودة

اذهب لـ **phpMyAdmin** من **cPanel** وأنشئ قاعدة بيانات جديدة

### مشكلة: الصور لا تظهر

```bash
php artisan storage:link
chmod -R 775 public/uploads
```

---

## 📝 **ملخص الأوامر السريع**

للمحترفين - نسخ كل شيء دفعة واحدة:

```bash
# 1. Git pull
git pull origin main

# 2. Composer
composer install --optimize-autoloader --no-dev

# 3. .env Setup
cp .env.example .env
php artisan key:generate

# 4. Permissions
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/framework storage/logs public/uploads

# 5. Migrations
php artisan migrate --force

# 6. Cache
php artisan optimize:clear
php artisan optimize

# 7. Storage link
php artisan storage:link

# ✅ Done!
```

---

## 📊 **بعد النشر - المراقبة**

### راقب الأخطاء:

```bash
tail -f storage/logs/laravel.log
```

### راقب الأداء:

اذهب لـ **cPanel → Metrics → Resource Usage**

---

## 🔄 **التحديثات المستقبلية**

عندما تريد تحديث الموقع:

```bash
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## 📞 **دعم إضافي**

إذا واجهت مشاكل:

1. راجع `storage/logs/laravel.log`
2. راجع ملف `DEPLOYMENT_GUIDE.md` (بالإنجليزية)
3. راجع ملف `تعليمات_النشر.md` (بالعربية)

---

**✅ الكود جاهز - فقط نفّذ الأوامر أعلاه!**

**النسخة:** 8e77cbd  
**التاريخ:** 28 يناير 2025
