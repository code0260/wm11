# 👨‍💻 دليل المطورين - White Meteors
## Elevator Management System - Developer Guide

---

## 🏢 معلومات المشروع

**اسم الشركة:** White Meteors  
**نوع المشروع:** نظام إدارة شركة مصاعد (Elevator Management System)  
**Framework:** Laravel 11.x  
**PHP Version:** ^8.2

---

## ⚠️ **ملاحظة مهمة جداً - اقرأها أولاً!**

### هذا المشروع هو نظام إدارة شركة مصاعد وليس متجر إلكتروني!

**لا تخلط بين المصطلحات!** في هذا المشروع:

| المصطلح التقني | المعنى الحقيقي في المشروع |
|---------------|-------------------------|
| **Products** | أنواع/نماذج المصاعد (Elevator Types/Models) |
| **Shop/Solutions** | صفحة عرض أنواع المصاعد للعملاء |
| **Orders** | طلبات/عقود المصاعد |
| **Contracts** | عقود الصيانة والضمان |
| **Maintenance Appointments** | مواعيد الصيانة |
| **Reports** | تقارير الصيانة |
| **Customers** | العملاء الذين لديهم عقود مصاعد |

---

## 📁 البنية العامة

```
wmelevators/
├── app/
│   ├── Constants/          # Constants (ProductStatus, CacheKeys, Config)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # Admin Controllers
│   │   │   └── ...         # Public Controllers
│   │   ├── Middleware/     # Custom Middleware
│   │   └── Requests/       # Form Validation Requests
│   ├── Models/             # Eloquent Models
│   ├── Services/           # Business Logic Layer
│   ├── Traits/             # Reusable Traits
│   └── Notifications/      # Notifications
├── database/
│   ├── migrations/         # Database Migrations
│   └── seeders/            # Database Seeders
├── routes/
│   └── web.php             # Web Routes
└── resources/
    └── views/              # Blade Templates
```

---

## 🎯 فهم الكيانات الرئيسية

### 1. Products (أنواع المصاعد)

**ما هي:** أنواع/نماذج المصاعد المختلفة

**مثال:**
- مصعد ركاب (Passenger Elevator)
- مصعد بضائع (Freight Elevator)
- سلم متحرك (Escalator)
- مصعد منزلي (Home Elevator)

**الجدول:** `products`

**العلاقات:**
- `belongsTo(Category)` - نوع المصعد
- `belongsTo(Brand)` - ماركة المصعد
- `hasOne(ProductSpecification)` - مواصفات المصعد
- `hasMany(ProductDocument)` - مستندات المصعد

---

### 2. Contracts (العقود)

**ما هي:** عقود الصيانة والضمان للعملاء

**الأنواع:**
- Warranty Contract (عقد ضمان)
- Maintenance Contract (عقد صيانة)

**الجدول:** `contracts`

**العلاقات:**
- `belongsTo(User)` - العميل
- `belongsTo(Product)` - نوع المصعد (nullable)
- `hasMany(MaintenanceAppointment)` - مواعيد الصيانة
- `hasMany(Report)` - تقارير الصيانة

---

### 3. Maintenance Appointments (مواعيد الصيانة)

**ما هي:** مواعيد الصيانة المجدولة

**الحالات:**
- `Pending Admin Review` - في انتظار مراجعة المدير
- `Confirmed by Customer` - مؤكد من العميل
- `Completed` - مكتمل

**الجدول:** `maintenance_appointments`

---

### 4. Reports (التقارير)

**ما هي:** تقارير الصيانة

**الجدول:** `reports`

**العلاقات:**
- `belongsTo(Contract)` - العقد
- `belongsTo(User)` - العميل

---

## 🔧 البنية التقنية

### Controllers Structure

```
app/Http/Controllers/
├── Admin/
│   ├── BrandController.php       # إدارة الماركات
│   ├── CategoryController.php    # إدارة الأنواع
│   ├── SlideController.php       # إدارة السلايدر
│   ├── ContactController.php     # إدارة الاستفسارات
│   ├── ContractController.php    # إدارة العقود
│   ├── MaintenanceAppointmentController.php  # إدارة مواعيد الصيانة
│   ├── ReportController.php      # إدارة التقارير
│   ├── SettingsController.php    # الإعدادات
│   └── UserController.php        # إدارة المستخدمين
├── AdminController.php            # Dashboard, Products, Orders, Coupons
├── HomeController.php             # الصفحة الرئيسية
├── ShopController.php             # عرض أنواع المصاعد (Solutions)
├── UserController.php             # لوحة العميل
└── MaintenanceRequestController.php  # طلب صيانة من العميل
```

---

### Services Layer

```
app/Services/
├── ImageService.php       # معالجة الصور
├── BrandService.php       # Business Logic للـ Brands
├── CategoryService.php    # Business Logic للـ Categories
├── SlideService.php       # Business Logic للـ Slides
└── ContactService.php     # Business Logic للـ Contacts
```

**لماذا Services؟**
- فصل Business Logic من Controllers
- إعادة الاستخدام
- سهولة الاختبار

---

### Models

```
app/Models/
├── Brand.php
├── Category.php
├── Contact.php
├── Contract.php
├── MaintenanceAppointment.php
├── Product.php              # أنواع المصاعد
├── ProductDocument.php
├── ProductSpecification.php
├── Report.php
├── Slide.php
└── User.php
```

---

## 🔐 Security

### Authentication
- Laravel Authentication System
- Middleware: `auth`

### Authorization
- **Admin:** Middleware `auth.admin` (utype = 'ADM')
- **User:** Middleware `auth` (utype = 'USR')
- **Status Check:** Middleware `check.status` (فحص حالة المستخدم)

### Validation
- Form Requests في `app/Http/Requests/`
- Server-side Validation
- CSRF Protection

---

## ⚡ Performance

### Caching
- Cache للـ Products, Categories, Brands, Slides
- Cache Keys في `app/Constants/CacheKeys.php`
- TTL: Short (1h), Medium (2h), Long (24h)

### Database
- Indexes على Foreign Keys
- Indexes على الأعمدة المستخدمة بكثرة
- Eager Loading باستخدام `with()`

---

## 📝 Code Standards

### Naming Conventions
- **Controllers:** `BrandController`, `CategoryController`
- **Services:** `BrandService`, `CategoryService`
- **Models:** `Product`, `Contract` (Singular)
- **Methods:** `index`, `create`, `store`, `edit`, `update`, `destroy`

### Code Organization
- ✅ Single Responsibility Principle
- ✅ DRY (Don't Repeat Yourself)
- ✅ Separation of Concerns
- ✅ Dependency Injection

---

## 🚀 البدء السريع

### 1. Setup
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

### 2. إنشاء Admin User
```bash
php artisan tinker
```
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'utype' => 'ADM',
    'status' => 'active'
]);
```

### 3. تشغيل الخادم
```bash
php artisan serve
npm run dev
```

---

## 📚 Documentation Files

- **README.md** - نظرة عامة
- **PROJECT_INFO.md** - معلومات المشروع
- **ARCHITECTURE.md** - البنية المعمارية
- **FINAL_CODE_ANALYSIS_REPORT.md** - تحليل الكود الشامل
- **IMPROVEMENTS_SUMMARY.md** - ملخص التحسينات
- **FOR_DEVELOPERS.md** - هذا الملف

---

## 🎓 نصائح للمطورين الجدد

### 1. فهم المصطلحات
- **Products = أنواع المصاعد** (ليس منتجات متجر)
- **Shop = عرض أنواع المصاعد** (ليس متجر إلكتروني)
- **Contracts = عقود الصيانة** (ليس أوامر شراء)

### 2. فهم البنية
- Controllers تستدعي Services
- Services تستدعي Models
- Models تصل للـ Database

### 3. عند إضافة ميزة جديدة
1. إنشاء Migration
2. إنشاء/تحديث Model
3. إنشاء Service (إذا لزم الأمر)
4. إنشاء Controller
5. إضافة Routes
6. إنشاء Views

---

## ⚠️ تحذيرات مهمة

1. **لا تحذف أي Migration** - قد تؤثر على البيانات
2. **لا تعدل AdminController مباشرة** - استخدم Services
3. **تأكد من استخدام Constants** - لا تستخدم Magic Numbers
4. **استخدم Form Requests** - لا تضع Validation في Controller
5. **استخدم Cache** - للبيانات التي لا تتغير كثيراً

---

## 🔍 أماكن مهمة في الكود

### Routes
- `routes/web.php` - جميع Routes

### Middleware
- `app/Http/Middleware/AuthAdmin.php` - فحص Admin
- `app/Http/Middleware/CheckUserStatus.php` - فحص حالة المستخدم

### Constants
- `app/Constants/ProductStatus.php` - حالات المنتجات
- `app/Constants/CacheKeys.php` - مفاتيح Cache
- `app/Constants/Config.php` - جميع الأرقام والقيم

### Traits
- `app/Traits/HasTranslatableColumns.php` - للترجمة

---

## 📞 الدعم

إذا واجهت أي مشكلة:
1. راجع Documentation
2. راجع `FINAL_CODE_ANALYSIS_REPORT.md`
3. راجع `ARCHITECTURE.md`

---

## ✅ Checklist للكود الجديد

- [ ] استخدم Services للـ Business Logic
- [ ] استخدم Form Requests للـ Validation
- [ ] استخدم Constants للأرقام
- [ ] أضف PHPDoc comments
- [ ] استخدم Eager Loading
- [ ] استخدم Cache إذا لزم الأمر
- [ ] اختبر الكود

---

**White Meteors - Elevator Management System**

**تذكير:** هذا نظام إدارة شركة مصاعد وليس متجر إلكتروني! 🏢

