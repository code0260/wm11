# 🏗️ البنية المعمارية - White Meteors

## Elevator Management System Architecture

---

## 📋 نظرة عامة

هذا المشروع هو **نظام إدارة شركة مصاعد** وليس متجر إلكتروني.

**الشركة:** White Meteors  
**نوع النظام:** Elevator Management System

---

## 🎯 Domain Model

### الكيانات الرئيسية (Core Entities)

#### 1. Products (أنواع المصاعد)

-   **الوصف:** أنواع/نماذج المصاعد المختلفة
-   **مثال:** مصعد ركاب، مصعد بضائع، سلم متحرك
-   **العلاقات:**
    -   Belongs To: Category, Brand
    -   Has One: ProductSpecification
    -   Has Many: ProductDocument

#### 2. Contracts (العقود)

-   **الوصف:** عقود الصيانة والضمان
-   **الأنواع:**
    -   Warranty Contracts (عقود الضمان)
    -   Maintenance Contracts (عقود الصيانة)
-   **العلاقات:**
    -   Belongs To: User, Product
    -   Has Many: MaintenanceAppointment, Report

#### 3. Maintenance Appointments (مواعيد الصيانة)

-   **الوصف:** مواعيد الصيانة المجدولة
-   **الحالات:**
    -   Pending Admin Review
    -   Confirmed by Customer
    -   Completed
-   **العلاقات:**
    -   Belongs To: Contract

#### 4. Reports (التقارير)

-   **الوصف:** تقارير الصيانة
-   **العلاقات:**
    -   Belongs To: Contract, User

---

## 🏛️ Architecture Layers

### 1. Presentation Layer (Controllers)

```
app/Http/Controllers/
├── Admin/
│   ├── BrandController.php
│   ├── CategoryController.php
│   ├── SlideController.php
│   ├── ContactController.php
│   ├── ContractController.php
│   ├── MaintenanceAppointmentController.php
│   ├── ReportController.php
│   ├── SettingsController.php
│   └── UserController.php
├── AdminController.php (Dashboard, Products, Orders, Coupons)
├── HomeController.php
├── ShopController.php (عرض أنواع المصاعد)
├── UserController.php
└── MaintenanceRequestController.php
```

**المسؤوليات:**

-   استقبال HTTP Requests
-   استدعاء Services
-   إرجاع Responses

---

### 2. Business Logic Layer (Services)

```
app/Services/
├── ImageService.php
├── BrandService.php
├── CategoryService.php
├── SlideService.php
└── ContactService.php
```

**المسؤوليات:**

-   Business Logic
-   Data Processing
-   Rules & Validation Logic

---

### 3. Data Access Layer (Models)

```
app/Models/
├── Brand.php
├── Category.php
├── Contact.php
├── Contract.php
├── MaintenanceAppointment.php
├── Product.php (أنواع المصاعد)
├── ProductDocument.php
├── ProductSpecification.php
├── Report.php
├── Slide.php
└── User.php
```

**المسؤوليات:**

-   Database Access
-   Relationships
-   Data Validation

---

### 4. Validation Layer (Form Requests)

```
app/Http/Requests/
├── StoreBrandRequest.php
├── UpdateBrandRequest.php
├── StoreCategoryRequest.php
├── UpdateCategoryRequest.php
├── StoreSlideRequest.php
└── UpdateSlideRequest.php
```

**المسؤوليات:**

-   Input Validation
-   Authorization Checks

---

## 🔄 Data Flow

```
Request → Controller → Service → Model → Database
         ↓
      Form Request (Validation)
         ↓
      Response ← Controller ← Service ← Model
```

---

## 📊 Database Schema

### Core Tables

#### products (أنواع المصاعد)

-   `id`
-   `name_en`, `name_ar`
-   `slug`
-   `category_id` → categories
-   `brand_id` → brands
-   `main_image`
-   `gallery_images` (JSON)
-   `images_360` (JSON)
-   `status` (published/draft)

#### contracts (العقود)

-   `id`
-   `user_id` → users
-   `product_id` → products (nullable - يمكن أن يكون مصعد خارجي)
-   `contract_type` (warranty/maintenance)
-   `contract_number`
-   `warranty_start_date`, `warranty_end_date`
-   `maintenance_frequency_value`, `maintenance_frequency_unit`

#### maintenance_appointments (مواعيد الصيانة)

-   `id`
-   `contract_id` → contracts
-   `appointment_date`
-   `status`
-   `problem_description`

#### reports (التقارير)

-   `id`
-   `contract_id` → contracts
-   `user_id` → users
-   `title`
-   `file_path`
-   `report_date`

---

## 🔐 Security Architecture

### Authentication

-   Laravel Authentication System
-   Middleware: `auth`

### Authorization

-   Middleware: `auth.admin` (للمديرين)
-   Middleware: `check.status` (فحص حالة المستخدم)
-   Role-based: `utype` field (ADM/USR)

### Validation

-   Form Requests
-   Server-side Validation
-   CSRF Protection

### File Upload Security

-   File Type Validation
-   File Size Limits
-   Secure Storage

---

## ⚡ Performance Optimizations

### Caching

-   Cache Keys organized in `CacheKeys` class
-   Cache for: Products, Categories, Brands, Slides
-   TTL: Short (1h), Medium (2h), Long (24h)

### Database

-   Indexes on foreign keys
-   Indexes on frequently queried columns
-   Eager Loading (with())

### Code

-   Constants for magic numbers
-   Service Layer for reusability
-   Traits for common functionality

---

## 📝 Code Organization Principles

### 1. Single Responsibility Principle

-   كل Controller مسؤول عن جزء محدد
-   Services منفصلة حسب الوظيفة

### 2. DRY (Don't Repeat Yourself)

-   Traits للمنطق المشترك
-   Services لإعادة الاستخدام

### 3. Separation of Concerns

-   Controllers: HTTP Layer
-   Services: Business Logic
-   Models: Data Access

### 4. Dependency Injection

-   Constructor Injection في Services
-   Laravel Service Container

---

## 🎨 Naming Conventions

### Controllers

-   `BrandController`, `CategoryController`
-   Methods: `index`, `create`, `store`, `edit`, `update`, `destroy`

### Services

-   `BrandService`, `CategoryService`
-   Methods: `create`, `update`, `delete`, `findById`

### Models

-   Singular: `Product`, `Contract`
-   Relationships: `belongsTo`, `hasMany`, `hasOne`

---

## 📚 Documentation

-   **README.md** - نظرة عامة وتعليمات
-   **PROJECT_INFO.md** - معلومات المشروع
-   **ARCHITECTURE.md** - هذا الملف
-   **FINAL_CODE_ANALYSIS_REPORT.md** - تحليل الكود
-   **IMPROVEMENTS_SUMMARY.md** - ملخص التحسينات

---

## ⚠️ ملاحظات مهمة

### للمهندسين الجدد:

1. **"Products" = أنواع المصاعد** وليس منتجات متجر
2. **"Shop" = عرض أنواع المصاعد** وليس متجر إلكتروني
3. **"Contracts" = عقود الصيانة والضمان**
4. **"Maintenance Appointments" = مواعيد الصيانة**

---

**White Meteors - Elevator Management System**
