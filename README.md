# 🏢 White Meteors - نظام إدارة شركة المصاعد
## Elevator Management System

<p align="center">
  <strong>نظام شامل لإدارة شركة المصاعد</strong><br>
  <em>A comprehensive management system for elevator company</em>
</p>

---

## 📋 معلومات المشروع

**اسم الشركة:** White Meteors  
**نوع المشروع:** نظام إدارة شركة مصاعد (Elevator Management System)  
**الوصف:** نظام شامل لإدارة شركة المصاعد يتضمن:
- عرض أنواع المصاعد (Elevator Types/Models) للعملاء
- إدارة العقود (Contracts) - عقود الصيانة والضمان
- إدارة مواعيد الصيانة (Maintenance Appointments)
- إدارة التقارير (Reports)
- إدارة العملاء (Customers)
- نظام إشعارات (Notifications)

**Framework:** Laravel 11.x  
**PHP Version:** ^8.2

---

## ⚠️ ملاحظة مهمة

**هذا المشروع هو نظام إدارة شركة مصاعد وليس متجر إلكتروني!**

في هذا المشروع:
- **"Products"** = أنواع/نماذج المصاعد (Elevator Types/Models)
  - مثل: مصعد ركاب، مصعد بضائع، سلم متحرك، إلخ
- **"Shop/Solutions"** = صفحة عرض أنواع المصاعد المتاحة للعملاء
- **"Orders"** = طلبات/عقود المصاعد
- **"Contracts"** = عقود الصيانة والضمان
- **"Maintenance Appointments"** = مواعيد الصيانة

---

## 🚀 الميزات الرئيسية

### 1. إدارة أنواع المصاعد (Products Management)
- عرض أنواع المصاعد المختلفة
- إدارة مواصفات المصاعد (Capacity, Speed, Motor Type, إلخ)
- صور 360 درجة للمصاعد
- مستندات وPDFs للمصاعد

### 2. إدارة العقود (Contracts Management)
- عقود الضمان (Warranty Contracts)
- عقود الصيانة (Maintenance Contracts)
- جدولة الصيانة الدورية
- تتبع تاريخ الصيانة

### 3. إدارة مواعيد الصيانة (Maintenance Appointments)
- طلب صيانة من العميل
- جدولة مواعيد الصيانة
- تتبع حالة الصيانة
- إشعارات للمواعيد القادمة

### 4. إدارة التقارير (Reports Management)
- إنشاء تقارير الصيانة
- تحميل التقارير للعملاء
- تتبع التقارير

### 5. إدارة العملاء (Customers Management)
- إدارة حسابات العملاء
- تتبع عقود العملاء
- تاريخ الصيانة

### 6. لوحة التحكم (Admin Dashboard)
- إحصائيات شاملة
- إشعارات للمواعيد القادمة
- تتبع العقود والضمانات

---

## 📁 البنية

```
app/
├── Constants/          # Constants (ProductStatus, CacheKeys, Config)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/      # Admin Controllers (منظمة)
│   │   └── ...         # Public Controllers
│   └── Requests/       # Form Validation Requests
├── Models/             # Eloquent Models
├── Services/           # Business Logic Layer
└── Traits/             # Reusable Traits

database/
└── migrations/         # Database Migrations
```

---

## 🛠️ التثبيت

### المتطلبات
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

### خطوات التثبيت

```bash
# 1. Clone المشروع
git clone [repository-url]

# 2. تثبيت Dependencies
composer install
npm install

# 3. إعداد Environment
cp .env.example .env
php artisan key:generate

# 4. إعداد Database
# عدّل .env وأضف معلومات Database

# 5. تشغيل Migrations
php artisan migrate

# 6. تشغيل Seeders (اختياري)
php artisan db:seed

# 7. إنشاء Admin User
php artisan tinker
# ثم: User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make('password'), 'utype' => 'ADM']);

# 8. بناء Assets
npm run build
# أو للتطوير: npm run dev

# 9. تشغيل الخادم
php artisan serve
```

---

## 📚 البنية التقنية

### Clean Code Architecture
- ✅ **Service Layer** - Business Logic منفصل
- ✅ **Form Requests** - Validation منفصل
- ✅ **Constants** - No Magic Numbers
- ✅ **Traits** - Code Reusability
- ✅ **Controllers** - منظمة ومنفصلة

### Security
- ✅ Authentication & Authorization
- ✅ CSRF Protection
- ✅ File Upload Validation
- ✅ SQL Injection Protection (Eloquent ORM)
- ✅ XSS Protection

### Performance
- ✅ Cache System (Redis/File)
- ✅ Database Indexing
- ✅ Eager Loading
- ✅ Pagination

---

## 🔐 الأدوار (User Roles)

- **ADM** (Admin) - إدارة كاملة للنظام
- **USR** (User/Customer) - العملاء الذين لديهم عقود

---

## 📝 المصطلحات المستخدمة

| المصطلح | المعنى في المشروع |
|---------|------------------|
| Products | أنواع/نماذج المصاعد (Elevator Types) |
| Shop/Solutions | صفحة عرض أنواع المصاعد |
| Contracts | عقود الصيانة والضمان |
| Maintenance Appointments | مواعيد الصيانة |
| Reports | تقارير الصيانة |
| Customers | العملاء |

---

## 🧪 الاختبار

```bash
php artisan test
```

---

## 📖 Documentation

- [تحليل الكود الكامل](FINAL_CODE_ANALYSIS_REPORT.md)
- [ملخص التحسينات](IMPROVEMENTS_SUMMARY.md)
- [تحليل وتوصيات](CODE_ANALYSIS_AND_IMPROVEMENTS.md)

---

## 👥 المساهمون

**White Meteors** - Elevator Management System

---

## 📄 الرخصة

MIT License

---

## 📞 الدعم

للأسئلة والدعم، يرجى التواصل مع فريق التطوير.

---

## ⚠️ تذكير مهم

**هذا المشروع هو نظام إدارة شركة مصاعد وليس متجر إلكتروني!**

جميع المصطلحات المستخدمة (Products, Shop, إلخ) تعني في سياق شركة المصاعد:
- عرض أنواع المصاعد
- إدارة العقود والضمان
- إدارة الصيانة

---

<p align="center">
  <strong>White Meteors - Elevator Management System</strong><br>
  Made with ❤️ using Laravel
</p>
