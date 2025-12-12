# 👤 إنشاء حساب Admin على Hostinger

## ✅ تم إضافة AdminSeeder تلقائياً

تم إنشاء `AdminSeeder` الذي سينشئ حساب admin تلقائياً عند تشغيل migrations!

---

## 🎯 الأوامر على Hostinger SSH:

```bash
cd ~/domains/wmelevators.com/public_html
git pull origin main
php artisan migrate:fresh --seed --force
php artisan optimize:clear
php artisan optimize
```

---

## 🔑 بيانات تسجيل الدخول:

**Email:** `admin@wmelevators.com`  
**Password:** `admin@123`

---

## 📝 إذا أردت تغيير كلمة المرور:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'admin@wmelevators.com')->first();
$user->password = Hash::make('your_new_password');
$user->save();
exit
```

---

**النسخة:** c2b71c8  
**✅ جاهز!**

