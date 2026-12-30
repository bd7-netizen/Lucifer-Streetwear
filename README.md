# LUCIFER Streetwear

مشروع Laravel صغير لمتطلبات الواجب العملي الأول في مساق تصميم وتطوير مواقع الويب DWEB1337.

## فكرة المشروع

كتالوج متجر ستريت وير باسم **LUCIFER**. يعرض المشروع قطعًا تجريبية من مصفوفة داخل `ProductController` بدون استخدام قاعدة بيانات.

## التشغيل بعد تنزيل المشروع من GitHub

المتطلبات: PHP 8.2 أو أحدث، Composer، وامتداد SQLite أو أي اتصال قاعدة بيانات متاح.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

ثم افتح:

```text
http://127.0.0.1:8000
```

لا يوجد أي جدول أو بيانات مطلوبة لتشغيل صفحات المشروع؛ البيانات موجودة داخل المصفوفة الخاصة بـ `ProductController` كما طلب الواجب.

## الصفحات والروابط

| الصفحة | الرابط | الاسم |
|---|---|---|
| الرئيسية | `/` | `home` |
| من نحن | `/about` | `about` |
| تواصل معنا | `/contact` | `contact` |
| لوك بوك | `/lookbook` | `lookbook` |
| كل المنتجات | `/products` | `products.index` |
| تفاصيل منتج | `/products/{product}` | `products.show` |
| فلترة تصنيف | `/products/category/{category}` | `products.category` |

## مطابقة متطلبات الواجب

- `PageController` يحتوي صفحات الرئيسية، من نحن، وتواصل معنا، وجُمعت باستخدام `Route::controller`.
- صفحة `lookbook` الرابعة مضافة باستخدام `Route::view`.
- كل الروابط المسماة تستخدم `->name()`.
- `ProductController` مصمم كـ resource controller، والمسارات مقيدة بـ `only(['index', 'show'])`.
- مصفوفة المنتجات خاصة، وتحتوي 6 عناصر، ولكل عنصر أكثر من 4 حقول.
- صفحة القائمة تستخدم `@forelse`، و`$loop->iteration`، و`$loop->first`، و`$loop->last`.
- شارة «عرض خاص» تظهر عندما يكون السعر أقل من 50.
- صفحة التفاصيل تعرض كل حقول المنتج وتستخدم `abort(404)` للرقم غير الموجود.
- القالب الموحد يستخدم Bootstrap 5 RTL من CDN، و`@yield`، و`@extends`، و`@class` مع `request()->routeIs`، وتاريخ السنة الحالي.
- تمت إضافة فلترة حسب التصنيف باستخدام قيد `whereIn` كمتطلب اختياري إضافي.
- تمت إضافة `Route::fallback` بصفحة 404 مخصصة بنفس تصميم الموقع.

## الأمر المطلوب في التسليم

```bash
php artisan route:list --except-vendor
```

يوجد ملف `docs/route-list.txt` وصفحات معاينة داخل `preview/` لمساعدة الطالب في تجهيز صور التسليم بعد التشغيل المحلي.

## ملاحظات GitHub

لا ترفع ملف `.env`. ارفع `.env.example` فقط، ثم نفّذ أوامر التشغيل السابقة بعد تنزيل المستودع.
