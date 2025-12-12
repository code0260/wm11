# دليل استخدام سيدر الكتالوج (Catalog Seeder Guide)

## نظرة عامة

سيدر الكتالوج (`CatalogSeeder`) هو أداة لاستيراد بيانات الكتالوج الكاملة من ملف JSON إلى قاعدة البيانات. يدعم استيراد الفئات (Categories)، العلامات التجارية (Brands)، والمنتجات (Products) مع جميع تفاصيلها بما في ذلك المواصفات التقنية والمستندات والصور.

## المتطلبات

1. ملف JSON يحتوي على بيانات الكتالوج في `database/seeders/data/catalog.json`
2. الصور منظمة في مجلدات داخل `public/uploads/products/`
3. قاعدة بيانات جاهزة مع جميع الجداول المطلوبة

## هيكل ملف JSON

يجب أن يحتوي ملف `catalog.json` على المفاتيح التالية:

```json
{
  "categories": [...],
  "brands": [...],
  "products": [...]
}
```

### الفئات (Categories)

```json
{
    "name_en": "Passenger Elevators",
    "name_ar": "مصاعد الركاب",
    "slug": "passenger-elevators",
    "description_en": "Description in English",
    "description_ar": "الوصف بالعربية",
    "image": "category-image.jpg"
}
```

**الحقول المطلوبة:**

-   `name_en`: اسم الفئة بالإنجليزية
-   `name_ar`: اسم الفئة بالعربية
-   `slug`: معرف فريد للفئة (سيتم إنشاؤه تلقائياً من `name_en` إذا لم يتم توفيره)

**الحقول الاختيارية:**

-   `description_en`: وصف بالإنجليزية
-   `description_ar`: وصف بالعربية
-   `image`: اسم ملف الصورة

### العلامات التجارية (Brands)

```json
{
    "name_en": "Otis",
    "name_ar": "أوتيس",
    "slug": "otis",
    "image": "brand-logo.png"
}
```

**الحقول المطلوبة:**

-   `name_en`: اسم العلامة التجارية بالإنجليزية
-   `name_ar`: اسم العلامة التجارية بالعربية
-   `slug`: معرف فريد (سيتم إنشاؤه تلقائياً من `name_en` إذا لم يتم توفيره)

**الحقول الاختيارية:**

-   `image`: اسم ملف الشعار

### المنتجات (Products)

```json
{
  "name_en": "Gen2 Elevator",
  "name_ar": "مصعد Gen2",
  "slug": "gen2-elevator",
  "tagline_en": "Modern and efficient",
  "tagline_ar": "حديث وفعال",
  "overview_en": "Full description in English...",
  "overview_ar": "وصف كامل بالعربية...",
  "key_benefits": ["Benefit 1", "Benefit 2"],
  "category_slug": "passenger-elevators",
  "brand_slug": "otis",
  "is_featured": true,
  "status": "published",
  "images_folder": "gen2-elevator",
  "specifications": { ... },
  "documents": [ ... ]
}
```

**الحقول المطلوبة:**

-   `name_en`: اسم المنتج بالإنجليزية
-   `name_ar`: اسم المنتج بالعربية
-   `slug`: معرف فريد (سيتم إنشاؤه تلقائياً من `name_en` إذا لم يتم توفيره)

**الحقول الاختيارية:**

-   `tagline_en`: شعار بالإنجليزية
-   `tagline_ar`: شعار بالعربية
-   `overview_en`: وصف كامل بالإنجليزية
-   `overview_ar`: وصف كامل بالعربية
-   `key_benefits`: مصفوفة من الفوائد الرئيسية
-   `category_slug`: معرف الفئة (يجب أن يكون موجوداً في `categories`)
-   `brand_slug`: معرف العلامة التجارية (يجب أن يكون موجوداً في `brands`)
-   `is_featured`: `true` أو `false` (افتراضي: `false`)
-   `status`: `"published"` أو `"draft"` (افتراضي: `"published"`)
-   `images_folder`: اسم المجلد الذي يحتوي على صور المنتج
-   `specifications`: كائن المواصفات التقنية
-   `documents`: مصفوفة المستندات

### المواصفات التقنية (Specifications)

```json
{
    "product_type": "Passenger",
    "capacity_kg": 1000,
    "num_people": 13,
    "max_speed_mps": 1.75,
    "max_travel_m": 50,
    "motor_type": "Gearless",
    "pit_depth_mm": 1500,
    "headroom_mm": 4200,
    "room_size": "2000x2000",
    "notes": {
        "capacity_kg": "Standard capacity, can be customized",
        "max_speed_mps": "Speed can be adjusted"
    }
}
```

جميع الحقول اختيارية.

### المستندات (Documents)

```json
[
    {
        "title": "Technical Brochure",
        "file_path": "brochure.pdf",
        "file_type": "pdf",
        "file_size": 2048000
    }
]
```

**الحقول المطلوبة:**

-   `title`: عنوان المستند

**الحقول الاختيارية:**

-   `file_path`: مسار الملف
-   `file_type`: نوع الملف (افتراضي: `"pdf"`)
-   `file_size`: حجم الملف بالبايت

## هيكل مجلدات الصور

يجب تنظيم الصور في المجلدات التالية:

```
public/uploads/products/
├── {images_folder}/
│   ├── main.jpg (أو main.png, main.webp)
│   ├── gallery/
│   │   ├── image-1.jpg
│   │   ├── image-2.jpg
│   │   └── ...
│   └── 360/
│       ├── 360-1.jpg
│       ├── 360-2.jpg
│       └── ...
```

**ملاحظات:**

-   `{images_folder}` يجب أن يطابق قيمة `images_folder` في بيانات المنتج
-   الصورة الرئيسية يمكن أن تكون: `main.jpg`, `main.png`, `main.webp`, `main_image.jpg`, أو `main_image.png`
-   صور المعرض يجب أن تكون في مجلد `gallery/`
-   صور 360 درجة يجب أن تكون في مجلد `360/`
-   الصور المدعومة: `.jpg`, `.jpeg`, `.png`, `.webp`

## طريقة الاستخدام

### 1. إعداد البيانات

1. أنشئ ملف `database/seeders/data/catalog.json`
2. املأ البيانات حسب الهيكل المذكور أعلاه
3. رفع الصور إلى المجلدات المناسبة في `public/uploads/products/`

### 2. تشغيل السيدر

#### الاستيراد العادي

```bash
php artisan db:seed --class=CatalogSeeder
```

#### تحديث البيانات الموجودة

```bash
php artisan db:seed --class=CatalogSeeder --update
```

#### فرض استبدال الصور

```bash
php artisan db:seed --class=CatalogSeeder --force
```

#### الجمع بين الخيارات

```bash
php artisan db:seed --class=CatalogSeeder --update --force
```

### 3. تشغيل جميع السيدرات (بما في ذلك CatalogSeeder)

```bash
php artisan db:seed
```

## الخيارات المتاحة

-   `--update`: تحديث البيانات الموجودة بدلاً من تخطيها
-   `--force`: فرض استبدال الصور الموجودة

## تقرير الاستيراد

بعد اكتمال الاستيراد، سيتم عرض تقرير يتضمن:

-   عدد الفئات المضافة/المحدثة
-   عدد العلامات التجارية المضافة/المحدثة
-   عدد المنتجات المضافة/المحدثة
-   عدد المنتجات التي فشل استيرادها
-   قائمة بالأخطاء (إن وجدت)

## معالجة الأخطاء

### أخطاء شائعة وحلولها

1. **"Catalog file not found"**

    - تأكد من وجود الملف في `database/seeders/data/catalog.json`

2. **"Invalid JSON file"**

    - تحقق من صحة صيغة JSON باستخدام محرر JSON أو أداة التحقق

3. **"Category 'xxx' not found"**

    - تأكد من أن `category_slug` في المنتج يطابق `slug` في الفئات

4. **"Brand 'xxx' not found"**

    - تأكد من أن `brand_slug` في المنتج يطابق `slug` في العلامات التجارية

5. **"Images folder not found"**

    - تأكد من وجود المجلد في `public/uploads/products/{images_folder}/`

6. **"Product already exists"**
    - استخدم `--update` لتحديث المنتج الموجود

## أمثلة

### مثال 1: استيراد كتالوج جديد

```bash
# 1. أضف البيانات إلى catalog.json
# 2. رفع الصور
# 3. تشغيل السيدر
php artisan db:seed --class=CatalogSeeder
```

### مثال 2: تحديث منتج موجود

```bash
# 1. عدّل البيانات في catalog.json
# 2. تشغيل السيدر مع --update
php artisan db:seed --class=CatalogSeeder --update
```

### مثال 3: استبدال الصور

```bash
# 1. رفع صور جديدة
# 2. تشغيل السيدر مع --force
php artisan db:seed --class=CatalogSeeder --force
```

## ملاحظات مهمة

1. **الترتيب**: يمكن أن تكون الفئات والعلامات في أي ترتيب في ملف JSON (دعم البنية المختلطة)

2. **الـ Slugs**: إذا لم يتم توفير `slug`، سيتم إنشاؤه تلقائياً من `name_en` باستخدام `Str::slug()`

3. **الصور**: السيدر يبحث عن الصور في المجلد المحدد بـ `images_folder` وينسخها إلى مجلد المنتج

4. **التحديث**: بدون `--update`، سيتم تخطي العناصر الموجودة. مع `--update`، سيتم تحديثها

5. **الاستبدال**: بدون `--force`، لن يتم استبدال الصور الموجودة. مع `--force`، سيتم استبدالها

6. **التحقق**: السيدر يتحقق من وجود الفئات والعلامات قبل إنشاء المنتجات

## الدعم

إذا واجهت مشاكل، تحقق من:

1. ملف `storage/logs/laravel.log` للأخطاء المفصلة
2. تقرير الاستيراد المعروض في نهاية العملية
3. صحة هيكل JSON
4. وجود جميع الملفات والمجلدات المطلوبة
