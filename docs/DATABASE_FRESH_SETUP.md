# دليل إعادة إنشاء قاعدة البيانات من الصفر

## ⚠️ تحذير مهم

قبل البدء، **احفظ نسخة احتياطية كاملة** من قاعدة البيانات الحالية!

---

## الطريقة الأولى: باستخدام Laravel Migrations (الموصى بها)

### على السيرفر المحلي (Development)

```bash
# 1. احذف قاعدة البيانات الحالية
php artisan db:wipe

# أو إذا أردت حذف قاعدة بيانات محددة:
mysql -u root -p
DROP DATABASE your_database_name;
CREATE DATABASE your_database_name;
exit;

# 2. شغّل جميع الـ migrations من الصفر
php artisan migrate

# 3. (اختياري) شغّل الـ Seeders إذا كانت موجودة
php artisan db:seed

# 4. امسح الـ cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### على السيرفر الإنتاجي (Production)

⚠️ **تحذير:** هذه العملية ستحذف جميع البيانات!

```bash
# 1. احفظ نسخة احتياطية أولاً!
php artisan backup:run  # إذا كان لديك backup package
# أو
mysqldump -u username -p database_name > backup.sql

# 2. احذف جميع الـ tables
php artisan db:wipe

# 3. شغّل الـ migrations
php artisan migrate --force

# 4. امسح الـ cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## الطريقة الثانية: باستخدام SQL مباشرة (للطوارئ)

### 1. احفظ النسخة الاحتياطية

```bash
mysqldump -u username -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql
```

### 2. احذف قاعدة البيانات

```sql
DROP DATABASE IF EXISTS your_database_name;
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE your_database_name;
```

### 3. شغّل الـ migrations عبر Artisan

```bash
php artisan migrate --force
```

---

## الطريقة الثالثة: إنشاء قاعدة بيانات جديدة تماماً

### الخطوات:

1. **أنشئ قاعدة بيانات جديدة**

    ```sql
    CREATE DATABASE wmelevators_new CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    ```

2. **غيّر إعدادات `.env`**

    ```env
    DB_DATABASE=wmelevators_new
    ```

3. **شغّل الـ migrations**

    ```bash
    php artisan migrate
    ```

4. **استورد البيانات من النسخة الاحتياطية** (إذا أردت)
    ```bash
    mysql -u username -p wmelevators_new < backup.sql
    ```

---

## إعادة إنشاء مع Seeders (للبيانات الأولية)

### إذا كان لديك Seeders:

```bash
# 1. احذف و أعد إنشاء قاعدة البيانات
php artisan db:wipe

# 2. شغّل الـ migrations
php artisan migrate

# 3. شغّل جميع الـ Seeders
php artisan db:seed

# أو شغل seeder محدد
php artisan db:seed --class=MonthSeeder
```

---

## التحقق من نجاح العملية

### 1. تحقق من الـ Migrations

```bash
php artisan migrate:status
```

يجب أن تظهر جميع الـ migrations مع status "Ran"

### 2. تحقق من الجداول

```sql
SHOW TABLES;
```

يجب أن ترى جميع الجداول:

-   users
-   categories
-   brands
-   products
-   contracts
-   maintenance_appointments
-   product_specifications
-   product_documents
-   reports
-   website_visits
-   slides
-   contacts
-   month_names

### 3. تحقق من العلاقات (Foreign Keys)

```sql
SELECT
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'your_database_name'
    AND REFERENCED_TABLE_NAME IS NOT NULL;
```

### 4. تحقق من Indexes

```sql
SHOW INDEXES FROM products;
SHOW INDEXES FROM contracts;
SHOW INDEXES FROM maintenance_appointments;
```

---

## في حالة وجود أخطاء

### خطأ: "Column already exists"

```bash
# امسح الـ migrations table وأعد المحاولة
php artisan migrate:fresh
```

### خطأ: "Foreign key constraint fails"

```bash
# تحقق من ترتيب الـ migrations
# تأكد من أن الجداول الأساسية تم إنشاؤها أولاً
php artisan migrate:status
```

### خطأ: "Migration table not found"

```bash
# أنشئ جدول الـ migrations
php artisan migrate:install
php artisan migrate
```

---

## استعادة من النسخة الاحتياطية

### إذا أردت استعادة البيانات:

```bash
# 1. احذف قاعدة البيانات الحالية
php artisan db:wipe

# 2. شغّل الـ migrations
php artisan migrate

# 3. استورد النسخة الاحتياطية
mysql -u username -p database_name < backup.sql
```

---

## تنظيف وإعادة بناء كامل (Fresh Start)

```bash
# احذف كل شيء وأعد بناءه
php artisan migrate:fresh

# مع Seeders
php artisan migrate:fresh --seed

# امسح جميع أنواع الـ cache
php artisan optimize:clear
```

---

## نصائح للصيانة المنتظمة

### 1. احفظ نسخ احتياطية دورية

```bash
# إنشاء script للنسخ الاحتياطي
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u username -p database_name > backup_$DATE.sql
```

### 2. تحقق من حالة الـ Migrations بانتظام

```bash
php artisan migrate:status
```

### 3. افحص الـ Logs

```bash
tail -f storage/logs/laravel.log
```

---

## السكربت الكامل لإعادة الإنشاء

```bash
#!/bin/bash

# ألوان للـ output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}⚠️  تحذير: هذه العملية ستحذف جميع البيانات!${NC}"
read -p "هل أنت متأكد؟ (yes/no): " confirm

if [ "$confirm" != "yes" ]; then
    echo -e "${RED}تم الإلغاء${NC}"
    exit 1
fi

echo -e "${GREEN}بدء عملية إعادة إنشاء قاعدة البيانات...${NC}"

# 1. نسخ احتياطي
echo -e "${YELLOW}إنشاء نسخة احتياطية...${NC}"
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p database_name > "backup_${DATE}.sql"
echo -e "${GREEN}✓ تم حفظ النسخة الاحتياطية: backup_${DATE}.sql${NC}"

# 2. حذف وإعادة بناء
echo -e "${YELLOW}حذف قاعدة البيانات وإعادة بنائها...${NC}"
php artisan migrate:fresh --force

# 3. Seeders
echo -e "${YELLOW}تشغيل Seeders...${NC}"
php artisan db:seed --force

# 4. تنظيف الـ cache
echo -e "${YELLOW}تنظيف الـ cache...${NC}"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo -e "${GREEN}✓ تم الانتهاء بنجاح!${NC}"
```

---

## ملاحظات نهائية

-   ✅ دائماً احفظ نسخة احتياطية قبل أي عملية
-   ✅ اختبر على بيئة development أولاً
-   ✅ تحقق من نجاح العملية بعد الانتهاء
-   ✅ راجع الـ logs للتأكد من عدم وجود أخطاء
