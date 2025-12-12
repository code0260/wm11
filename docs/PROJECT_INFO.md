# 🏢 معلومات المشروع - White Meteors

## 📋 معلومات الشركة

**اسم الشركة:** White Meteors  
**نوع العمل:** شركة مصاعد (Elevator Company)  
**نوع النظام:** نظام إدارة شركة المصاعد (Elevator Management System)

---

## ⚠️ ملاحظة مهمة جداً

**هذا المشروع هو نظام إدارة شركة مصاعد وليس متجر إلكتروني!**

### المصطلحات في المشروع:

| المصطلح التقني | المعنى في سياق شركة المصاعد |
|---------------|---------------------------|
| **Products** | أنواع/نماذج المصاعد (Elevator Types/Models) |
| **Shop/Solutions** | صفحة عرض أنواع المصاعد المتاحة للعملاء |
| **Orders** | طلبات/عقود المصاعد |
| **Contracts** | عقود الصيانة والضمان |
| **Maintenance Appointments** | مواعيد الصيانة |
| **Reports** | تقارير الصيانة |
| **Customers** | العملاء الذين لديهم عقود مصاعد |

---

## 🎯 الغرض من النظام

هذا النظام مصمم لإدارة:

1. **أنواع المصاعد (Products)**
   - عرض أنواع المصاعد المختلفة (مصعد ركاب، مصعد بضائع، سلم متحرك)
   - مواصفات كل نوع (Capacity, Speed, Motor Type)
   - صور 360 درجة
   - مستندات PDF

2. **العقود (Contracts)**
   - عقود الضمان (Warranty)
   - عقود الصيانة (Maintenance)
   - جدولة الصيانة الدورية

3. **مواعيد الصيانة (Maintenance Appointments)**
   - طلب صيانة من العميل
   - جدولة المواعيد
   - تتبع حالة الصيانة

4. **التقارير (Reports)**
   - تقارير الصيانة
   - تحميل التقارير للعملاء

5. **إدارة العملاء (Customers)**
   - حسابات العملاء
   - تتبع عقودهم
   - تاريخ الصيانة

---

## 📊 البنية التقنية

### Database Tables

- `products` → أنواع المصاعد (Elevator Types)
- `contracts` → عقود الصيانة والضمان
- `maintenance_appointments` → مواعيد الصيانة
- `reports` → تقارير الصيانة
- `users` → العملاء والموظفين
- `categories` → أنواع المصاعد (مصاعد، سلالم متحركة، إلخ)
- `brands` → ماركات المصاعد

---

## 🔍 للمهندسين الجدد

### نصائح مهمة:

1. **لا تخلط بين المصطلحات:**
   - "Products" هنا = أنواع المصاعد وليس منتجات متجر
   - "Shop" هنا = عرض أنواع المصاعد وليس متجر إلكتروني

2. **البنية:**
   - Service Layer موجودة لفصل Business Logic
   - Form Requests للـ Validation
   - Constants للأرقام والقيم
   - Traits للـ Code Reusability

3. **Security:**
   - Authentication & Authorization موجودة
   - Admin Middleware للتحكم بالوصول
   - File Upload Validation

4. **Performance:**
   - Cache System مستخدم
   - Database Indexing
   - Eager Loading

---

## 📝 ملاحظات التطوير

- ✅ الكود منظم ويتبع Clean Code Principles
- ✅ Services Layer موجودة
- ✅ Database structure جيد
- ✅ Security محسّن
- ✅ Performance محسّن

---

## 🚀 للبدء

راجع [README.md](README.md) للتعليمات الكاملة.

---

**White Meteors - Elevator Management System**

