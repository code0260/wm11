# دليل إصلاح مشكلة Migration والكود

## المشكلة

بعد تحديث الكود لاستخدام الحقول القابلة للترجمة (`name_en`, `name_ar`)، ظهر خطأ SQL على السيرفر:

```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'name_en' in 'ORDER BY'
```

### السبب

الكود كان يحاول استخدام أعمدة `name_en` و `name_ar` في الاستعلامات (ORDER BY) بينما هذه الأعمدة غير موجودة في قاعدة البيانات على السيرفر بعد.

## الحل

تم تعديل الكود في جميع الـ Controllers التالية لاستخدام طريقة آمنة:

1. **HomeController** - تم إضافة `getTranslatableColumn()` method
2. **ShopController** - تم إضافة `getTranslatableColumn()` method
3. **AdminController** - تم إضافة `getTranslatableColumn()` method
4. **ContractController** - تم إضافة `getTranslatableColumn()` method

### كيف يعمل الحل؟

الكود الآن يتحقق من وجود العمود قبل استخدامه:

-   إذا كان `name_en` أو `name_ar` موجود → يستخدمه
-   إذا لم يكن موجود → يستخدم `name` كبديل
-   إذا لم يكن `name` موجود → يستخدم `id` كبديل نهائي

هذا يعني أن الموقع سيعمل حتى قبل تشغيل الـ Migration.

## خطوات التشغيل على السيرفر

### الطريقة الأولى: عبر SSH/Terminal

1. اتصّل بالسيرفر عبر SSH
2. انتقل لمجلد المشروع:
    ```bash
    cd /path/to/your/project
    ```
3. شغّل الـ Migration:
    ```bash
    php artisan migrate
    ```

### الطريقة الثانية: عبر phpMyAdmin أو Database Tool

إذا لم يكن لديك وصول SSH، يمكنك تشغيل الـ Migration يدوياً:

1. افتح phpMyAdmin أو أي أداة قاعدة بيانات
2. اختر قاعدة البيانات
3. شغّل هذا SQL (لكل جدول: brands, categories, products):

```sql
-- للجدول brands
ALTER TABLE brands ADD COLUMN name_en VARCHAR(255) NULL AFTER name;
ALTER TABLE brands ADD COLUMN name_ar VARCHAR(255) NULL AFTER name_en;
UPDATE brands SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL;
UPDATE brands SET name_en = '', name_ar = '' WHERE name IS NULL;
ALTER TABLE brands MODIFY name_en VARCHAR(255) NOT NULL;
ALTER TABLE brands MODIFY name_ar VARCHAR(255) NOT NULL;

-- للجدول categories
ALTER TABLE categories ADD COLUMN name_en VARCHAR(255) NULL AFTER name;
ALTER TABLE categories ADD COLUMN name_ar VARCHAR(255) NULL AFTER name_en;
UPDATE categories SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL;
UPDATE categories SET name_en = '', name_ar = '' WHERE name IS NULL;
ALTER TABLE categories MODIFY name_en VARCHAR(255) NOT NULL;
ALTER TABLE categories MODIFY name_ar VARCHAR(255) NOT NULL;

-- للجدول products
ALTER TABLE products ADD COLUMN name_en VARCHAR(255) NULL AFTER name;
ALTER TABLE products ADD COLUMN name_ar VARCHAR(255) NULL AFTER name_en;
UPDATE products SET name_en = COALESCE(name, ''), name_ar = COALESCE(name, '') WHERE name IS NOT NULL;
UPDATE products SET name_en = '', name_ar = '' WHERE name IS NULL;
ALTER TABLE products MODIFY name_en VARCHAR(255) NOT NULL;
ALTER TABLE products MODIFY name_ar VARCHAR(255) NOT NULL;
```

## ملاحظات مهمة

1. **النسخ الاحتياطي**: قبل تشغيل أي Migration، احفظ نسخة احتياطية من قاعدة البيانات
2. **الاختبار**: بعد تشغيل الـ Migration، اختبر الموقع للتأكد من أن كل شيء يعمل
3. **الكود الآن آمن**: حتى لو لم تشغّل الـ Migration، الموقع سيعمل (لكن سيستخدم `name` بدلاً من `name_en`/`name_ar`)

## الملفات المعدّلة

-   `app/Http/Controllers/HomeController.php`
-   `app/Http/Controllers/ShopController.php`
-   `app/Http/Controllers/AdminController.php`
-   `app/Http/Controllers/Admin/ContractController.php`

جميع هذه الملفات الآن تستخدم `getTranslatableColumn()` method للحصول على اسم العمود بشكل آمن.
