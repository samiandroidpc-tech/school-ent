# دليل إضافة قسم جديد للنظام (المنهجية الموديلية المنظمة - Modular Architecture)

لإضافة قسم جديد (مثل **شئون العاملين - StaffManagement**) مع الحفاظ على التنظيم العالي وسهولة الوصول للملفات، يجب اتباع الهيكل الموديلي الموحد للنظام:

## 1. قاعدة البيانات (Database Layer)
- **Migrations**: إنشاء ملف التهجير لتعريف الجدول.
- **Models**: إنشاء الموديل في مجلد `app/Models`.

## 2. هيكلة المجلدات والـ Namespaces (Backend)
يجب وضع كافة الملفات البرمجية داخل مجلد يحمل اسم القسم لضمان العزل والتنظيم:

- **Controllers**: (إذا لزم الأمر للعمليات التقليدية أو التصدير)
  - المسار: `app/Http/Controllers/StaffManagement/`
  - الـ Namespace: `App\Http\Controllers\StaffManagement`
- **Livewire Components**:
  - المسار: `app/Livewire/StaffManagement/`
  - الـ Namespace: `App\Livewire\StaffManagement`
- **Form Requests**:
  - المسار: `app/Http/Requests/StaffManagement/`
  - الـ Namespace: `App\Http\Requests\StaffManagement`
- **Services**:
  - المسار: `app/Services/StaffManagement/`
  - الـ Namespace: `App\Services\StaffManagement`

## 3. الواجهة والـ Views (Frontend)
يتم تنظيم ملفات العرض لتطابق هيكل الـ Backend:

- **Livewire Views**:
  - المسار: `resources/views/livewire/StaffManagement/`
- **Blade Views**:
  - المسار: `resources/views/StaffManagement/` (للصفحات التقليدية مثل تقارير PDF أو الطباعة).

## 4. مثال عملي لإضافة مكون Livewire جديد
عند إنشاء مكون جديد عبر Artisan، قم بنقله للمجلد المناسب وتحديث الـ Namespace:
1. `php artisan make:livewire StaffManagement/StaffIndex`
2. تأكد أن الكلاس يبدأ بـ: `namespace App\Livewire\StaffManagement;`
3. تأكد أن دالة `render` تشير للمسار الصحيح: `view('livewire.StaffManagement.staff-index')`

## 5. المسارات (Routing)
يتم الربط في ملف `routes/web.php` مع مراعاة الاستدعاء الصحيح:
```php
use App\Livewire\StaffManagement\StaffIndex;

Route::get('/staff', StaffIndex::class);
```

---

### ملخص الهيكل التنظيمي الموحد:
| الطبقة | المجلد الفرعي الجديد | القاعدة المتبعة |
| :--- | :--- | :--- |
| **المتحكمات** | `app/Http/Controllers/[SectionName]` | عزل منطق التوجيه |
| **الطلبات** | `app/Http/Requests/[SectionName]` | عزل قواعد التحقق |
| **الخدمات** | `app/Services/[SectionName]` | عزل منطق العمل (Logic) |
| **المكونات** | `app/Livewire/[SectionName]` | عزل التفاعلية (Livewire) |
| **الواجهات** | `resources/views/livewire/[SectionName]` | عزل كود الـ HTML |

### لماذا نتبع هذا التنظيم؟
1. **سهولة البحث**: كافة ملفات "الطلاب" في مكان واحد، وكافة ملفات "المدرسين" في مكان آخر.
2. **تجنب تضارب الأسماء**: يمكنك امتلاك `StoreRequest` في قسمين مختلفين دون تداخل.
3. **نظافة الكود**: الـ `AppServiceProvider` والمجلدات الرئيسية تظل نظيفة من تراكم الملفات.
