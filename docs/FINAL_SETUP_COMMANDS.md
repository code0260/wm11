# 🎯 الأوامر النهائية الكاملة لنشر المشروع على Hostinger

## 📋 نسخ هذا الكود كاملاً والصقه في SSH Terminal:

```bash
# اذهب لمجلد المشروع
cd ~/domains/wmelevators.com/public_html

# Pull آخر التحديثات من GitLab
git pull origin main

# تثبيت المكتبات
composer install --optimize-autoloader --no-dev

# تشغيل جميع الـ Migrations وإنشاء حساب Admin
php artisan migrate:fresh --seed --force

# مسح الكاش
php artisan optimize:clear

# تحسين الأداء
php artisan optimize

# إنشاء رابط التخزين للصور
php artisan storage:link

# ضبط الصلاحيات
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/framework storage/logs public/uploads

echo "✅ تم إعداد المشروع بنجاح!"
echo ""
echo "🔑 بيانات تسجيل الدخول:"
echo "Email: admin@wmelevators.com"
echo "Password: admin@123"
echo ""
echo "🌐 افتح الموقع: https://wmelevators.com"
```

---

## 🚨 إذا ظهر خطأ 500:

```bash
# امسح الكاش
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# أعد تحسين
php artisan optimize

# تأكد من الصلاحيات
chmod -R 775 storage bootstrap/cache
```

---

## 📊 التحقق من النجاح:

```bash
# راقب الأخطاء
tail -f storage/logs/laravel.log
```

---

**✅ هذا كل شيء! المشروع جاهز 100%!** 🎉

**النسخة:** c8b23ab

