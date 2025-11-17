# Blog API – Laravel Project
هذا المشروع عبارة عن واجهة برمجية (REST API)
لبناء مدوّنة بسيطة باستخدام Laravel 12. 
المشروع يحتوي على نظام مستخدمين، مقالات، تصنيفات، وتعليقات
بالإضافة إلى نظام صلاحيات بسيط باستخدام Laravel Sanctum.

##  التقنيات المستخدمة
- Laravel 12
- MySQL
- Laravel Sanctum (للمصادقة باستخدام الـ Token)
- Observers (لمراقبة تحديثات المقال)
- Jobs & Queue Workers (لتنفيذ مهام في الخلفية)
- Form Requests (للتحقق من البيانات)
- Services Layer (لفصل منطق العمل عن الكونترولر)

##  المزايا الأساسية

###  1. إدارة المستخدمين (Authentication):

- إنشاء حساب جديد (Register)
- تسجيل الدخول (Login) والحصول على Token
- تسجيل الخروج (Logout)
- يتم تأمين كل الطلبات باستخدام Bearer Token


###  2. إدارة المقالات (Posts)
المستخدم (الكاتب) قادر على:
- إضافة مقال جديد
- رفع صورة اختيارية مع المقال
- تعديل مقال خاص به
- حذف مقال خاص به
- استعراض مقالاته فقط

ويتم أيضًا:
- تخزين تاريخ النشر تلقائيًا عند تغيير الحالة إلى "published"
- تشغيل Job لإرسال إشعار (Log) عند نشر المقال



###  3. إدارة التصنيفات (Categories)

- إضافة تصنيف
- تعديل تصنيف
- حذف تصنيف
- عرض جميع التصنيفات

---

### 💬 4. إدارة التعليقات (Comments)
- المستخدم المسجّل يمكنه إضافة تعليق على أي مقال
- يمكن حذف تعليق خاص به
- الأدمن قادر على:
  - جلب جميع التعليقات
  - الموافقة على التعليق (تغيير status)
  - حذف أي تعليق



### 🔍 5. الـ Observers
تم استخدام Observer خاص بالمقالات:
- عند إنشاء Post جديد وحالته `published`
- أو عند تعديل status من draft إلى published  
↳ يتم تسجيل `published_at` تلقائيًا  
↳ وتشغيل Job إرسال إشعار

---

###  6. الـ Jobs & Queues
تم إنشاء Job:
- `SendPostPublishedEmail`
يقوم بمحاكاة إرسال بريد للمستخدم عند نشر المقال  
ويتم تشغيله بواسطة:php artisan queue:work

## نظام التوثيق (Authentication)
يتم استخدام:Authorization: Bearer {token}.
ولا يمكن تنفيذ أي عملية محمية بدون التوكن.

##  طريقة التشغيل
1. تنزيل المشروع  
2. إعداد قاعدة البيانات  
انشئ قاعدة بيانتات باسم blog
3. تشغيل الأوامر التالية:
composer install
php artisan migrate
php artisan install:api
php artisan serve


##  كيفية التجربة باستخدام Postman
اولا نقوم  بانشاء حساب registerومن ثم تسجيل دخول login والحصول على token لكي نستطيع القيام بجميع الاعمال المحمية 
 1-اضافة category 
 URL:POST /api/admin/categories

 HEADER:
 Accept: application/json

Authorization: Bearer {token}

Body (JSON):

{
  "name": "comedy",
  "description": " posts"
}


2_إضافة مقال جديد (Post)
URL:POST /api/admin/posts

 HEADER:
 Accept: application/json

Authorization: Bearer {token}

Body (JSON):

{
    "title": "33 post",
    "category_id": 4,
    "status": "published",
    "content": "Post Content Here"
}

