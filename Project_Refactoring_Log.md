# سجل إعادة هيكلة وتنظيم المشروع

تم إجراء تحديثات شاملة على بنية المشروع لتحسين جودة الكود وسهولة التتبع، وتنقسم هذه التعديلات إلى قسمين رئيسيين:

## 1. تحسين جودة الكود (Clean Code & Refactoring)

تم العمل على إزالة التكرار وتوحيد المنطق البرمجي في الأماكن التالية:
- **نظام الفلترة الموحد**: إضافة `scopeFilter` في نماذج `Submission` و `School` و `Grade` لاستبدال تكرار منطق البحث في المكونات والخدمات.
- **إدارة بيانات العمر**: تم إنشاء `Accessor` (خاصية محسوبة) في نموذج `Submission` باسم `age_text` يعتمد على `NationalIDService` لحساب العمر تلقائياً، وتم حذف المنطق المتكرر من الـ Controllers والـ Views.
- **تسميات الحالة**: توحيد مسميات حالات الطلب (waiting, accepted, etc.) عبر نموذج `Submission` باستخدام `status_label` لضمان تناسق العرض في كافة صفحات الموقع والتقارير.
- **تنسيق الواجهات**: تحديث ملفات الـ Blade لاستخدام الـ Accessors الجديدة بدلاً من كتابة منطق برمجي داخل العرض.

## 2. تنظيم هيكل الملفات (Project Reorganization)

تم تقسيم المشروع إلى ثلاثة قطاعات رئيسية لتسهيل الإدارة:

### أ. شئون الطلاب (StudentAffairs)
- **المسار**: `app/Http/Controllers/StudentAffairs` و `app/Livewire/StudentAffairs`.
- **الطلبات والخدمات**: تم نقل الـ Requests إلى `app/Http/Requests/StudentAffairs` والخدمات إلى `app/Services/StudentAffairs`.
- **المحتوى**: إدارة طلبات الالتحاق (Admissions)، التقارير، وإحصائيات القبول.
- **العروض**: `resources/views/StudentAffairs`.

### ب. إدارة المدارس (SchoolManagement)
- **المسار**: `app/Http/Controllers/SchoolManagement` و `app/Livewire/SchoolManagement`.
- **الطلبات**: تم نقل الـ Requests إلى `app/Http/Requests/SchoolManagement`.
- **المحتوى**: إدارة الفروع (Schools)، المراحل الدراسية (Academic Levels)، والتعليمات.
- **العروض**: `resources/views/SchoolManagement`.

### ج. إدارة المستخدمين (UserManagement)
- **المسار**: `app/Http/Controllers/UserManagement`.
- **المحتوى**: إدارة المستخدمين، الأدوار، وإعدادات النظام.
- **العروض**: `resources/views/UserManagement`.

## التغييرات التقنية المرتبطة
- تحديث كافة الـ **Namespaces** لتطابق الهيكل الجديد.
- تحديث ملف المسارات `routes/web.php` لدعم المواقع الجديدة للـ Controllers.
- تحديث استدعاءات مكونات **Livewire** في ملفات Blade لتشير إلى المجلدات الفرعية.
- تحديث مسارات العروض (View Paths) في دالة `render()` و `view()`.

## 3. توسيع دورة حياة الطلبات (Workflow Expansion)

- **حالة "إعادة مقابلة"**: تم إضافة حالة جديدة لدورة حياة طلب الالتحاق لتسهيل التعامل مع الطلاب الذين يحتاجون لفرصة ثانية.
- **تحديث قاعدة البيانات**: تشغيل Migration لتعديل نوع الحقل `ENUM` في جدول `submissions`.
- **تحديث الإحصائيات**: ربط الحالة الجديدة بمحرك الإحصائيات والرسم البياني لضمان دقة البيانات.

---
*تم هذا التحديث لضمان بقاء الكود نظيفاً وقابلاً للتوسع المستقبلي.*
