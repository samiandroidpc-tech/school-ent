# 🏗️ Platform ENT -- Core-Centric Enterprise Architecture (Final Agreed Version)

> هذا الملف هو **النسخة النهائية المتفق عليها**\
> Core-first Architecture بدون تحويل الـ Contexts إلى Modules\
> وأي تعديل عليه يُعد كسرًا معماريًا

هذه المشروع قام بتطويره مبرمج واحد محترف وبمساعدة ذكاء اصطناعي ثم تشعب ليشمل 23 مبرمج تم انضمامهم مؤخرا وكل منهم له مهام محدده
------------------------------------------------------------------------

## 🎯 الهدف الاستراتيجي

-   Blade + Livewire (Custom UI Layer)
-   Clean Architecture + DDD
-   Modular Monolith **داخل Core**
-   جاهزية Microservices
-   فصل صارم بين UI / Application / Domain / Infrastructure

------------------------------------------------------------------------

## 🧠 المبادئ المعمارية الأساسية

-   **Clean Architecture** (استقلال منطق العمل).
-   **Domain-Driven Design (DDD)** (تمثيل نطاق العمل في الكود).
-   **Pragmatic Implementation** (تقليل التعقيد عبر الحزم الجاهزة والـ Auto-discovery).
-   **Context Isolation** (عزل السياقات برمجياً).
-   **Custom UI Layer (Blade + Livewire)** (تحكم كامل في التصميم والتجربة).
-   **Lean Read Side** (المرونة في القراءة مباشرة من الـ Models للحالات البسيطة، مع استخدام **Data Objects** كـ View Models لمنع اعتماد الـ UI المباشر على Schema قاعدة البيانات).

------------------------------------------------------------------------

## 📦 حزم برمجية موصى بها (Enterprise-Grade)

### 🔹 طبقة الـ Infrastructure & Application
1.  **Data Integrity & Mapping:** `spatie/laravel-data` ⭐⭐⭐⭐⭐ (أهم حزمة في المشروع تقريبًا - تعمل كـ Data Object + Validation + Mapping. يتم الاعتماد عليها لتعويض طبقة الـ Mappers اليدوية، مما يقلل عدد الملفات بشكل كبير).
2.  **Access Control:** `spatie/laravel-permission` (تُستخدم فقط داخل Core/IAM/Infrastructure. ❌ لا Roles في Domain. ❌ لا Policies Laravel في UI مباشرة. ✔ IAM Context ممتاز كمكان له).
3.  **Audit Logs:** `spatie/laravel-activitylog` (المكان: Core/SystemEvents/Infrastructure. ✔ Audit Listener فقط. ❌ لا يستدعى من Use Case مباشرة. ✔ Event-driven → ممتاز مع DDD).
4.  **Media Handling:** `spatie/laravel-medialibrary` (المكان: Core/FileCenter/Infrastructure. ✔ تخزين فقط. ✔ Domain يتعامل مع FileId / Path. ✔ MediaLibrary = Adapter).
5.  **Search Engine:** `laravel/scout` (المكان: Infrastructure/Search. ✔ Query side فقط (CQRS Read). ❌ لا Business Logic. ❌ لا Filters ذكية داخل Scout).
6.  **API Docs:** `knuckleswtf/scribe` (المكان: Application / API Layer. ✔ يولد Docs من UseCases. ❌ لا يلمس Domain. ✔ ممتاز للـ Enterprise APIs).

### 🔹 طبقة الـ Domain (المنطق الداخلي)
7.  **Workflows/States:** `spatie/laravel-model-states` (إدارة الحالات المعقدة مثل Approved/Pending داخل الـ Domain).

### 🔹 الاختبار والمراقبة (Testing & Monitoring)
8.  **Arch Testing:** `pestphp/pest-plugin-arch` (للتأكد برمجياً من عدم اختراق حدود الطبقات).
9.  **Monitoring:** `laravel/horizon` (للـ Queues) و `laravel/pulse` (لأداء النظام).
10. **Error Tracking:** `sentry/sentry-laravel` (تتبع الأخطاء في بيئة الإنتاج).

------------------------------------------------------------------------

## 🚫 محظورات لا تفاوض فيها

-   ❌ منطق عمل داخل UI (Livewire Components)
-   ❌ استدعاء Eloquent من UI أو Application
-   ❌ Context يتواصل مباشرة مع Context آخر
-   ❌ Business Reporting داخل Core المشترك
-   ❌ Custom Fields عامة

------------------------------------------------------------------------

------------------------------------------------------------------------

## 🏗️ ROOT STRUCTURE (Updated with Custom UI)

    app/
    ├── Core/              # Shared Kernel + Base Contexts
    ├── Modules/           # Business Specific Modules
    ├── Livewire/          # Custom UI Layer (Blade + Livewire)
    │   ├── Layouts/       # Admin Layouts
    │   ├── Components/    # Page Components
    │   └── Partials/      # Reusable UI Components
    ├── View/              # Blade Templates
    │   ├── Components/    # Blade Components
    │   └── Layouts/       # Blade Layouts
    ├── Providers/         # Global Providers
    └── Support/          # Helper Classes, Utils, and Global Traits

------------------------------------------------------------------------

# 🌟 CORE STRUCTURE (STANDARDIZED)

All Core Contexts follow **Auto-discovery pattern**. The `CoreServiceProvider` scans and registers all `ContextServiceProvider.php` files automatically.

> **Performance Note:** يتم استخدام **Discovery Caching** في بيئة الإنتاج (Production) لضمان عدم تأثر سرعة الإقلاع (Boot time). يتم توليد الكاش تلقائياً مع أمر `config:cache`.

    Core/
    ├── IAM/             # Identity & Access Management
    ├── Tenancy/         # Multi-tenancy logic
    ├── SystemControl/   # Configuration & Language (Reference Data)
    ├── SystemEvents/    # Audit & Notification (Side Effects)
    ├── Integration/     # Orchestration & External Events
    ├── FileCenter/      # Storage Service
    ├── SharedKernel/    # Common Tools & Base Classes
    └── CoreServiceProvider.php

------------------------------------------------------------------------

# 🧠 CONTEXT INTERNAL STRUCTURE (MANDATORY)

     Context/
     ├── Domain/
     ├── Application/
     │   ├── UseCases/       # Invokable Actions ONLY (__invoke)
     │   ├── Data/           # Spatie Laravel Data (Validation + Mapping)
     │   └── Queries/        # Read logic (Optional for simple CRUD)
     ├── Infrastructure/
     │   ├── Repositories/   # Eloquent Repositories
     │   ├── ReadModels/     # Optimized for complex views
     │   └── Listeners/      # Event handling
     ├── Tests/
     └── ContextServiceProvider.php

*Note: `Mappers` folder is removed. Mapping logic is handled inside `Data` objects using `spatie/laravel-data`.*

# ملاحظة: Integration Context المركزي
يحتوي على `IntegrationSubscriber` الذي يتعامل مع أحداث التكامل من Contexts الأخرى. يفضل استخدام **Laravel Job Batching** أو **Subscribers** مجمعة لتقليل تشتت الملفات.

## 📖 سيناريو كامل للتدفق: تعيين موظف جديد في شئون العاملين

### القصة:
موظف شئون العاملين قام بتعيين موظف جديد. النظام يجب أن يتعامل مع الحدث محليًا ويبلغ الإدارات المعنية.

### التدفق:
1. **إطلاق الحدث المحلي في HR Context:**
   - `Modules/HR/Application/UseCases/AssignEmployee.php` (__invoke) ينفذ التعيين.
   - يطلق `EmployeeAssigned.php` (Domain Event).
   - `Modules/HR/Infrastructure/Listeners/LocalEventListener.php` يستقبل ويسجل داخليًا (مثل تحديث قاعدة البيانات المحلية) دون تأخير.

2. **قرار التكامل:**
   - `Modules/HR/Infrastructure/Listeners/LocalEventListener.php` يتحقق: هل الحدث عام (يؤثر على Contexts أخرى)؟ نعم، تعيين موظف يحتاج ملابس، حساب بنكي، عهدة.
   - ينشر `EmployeeAssignedIntegrationEvent` عبر `Core/SharedKernel/Infrastructure/Services/CoreEventBus.php`.

3. **الاستقبال في Integration Context:**
   - `Core/Integration/Infrastructure/Listeners/IntegrationSubscriber.php` يستقبل الحدث.
   - ينسق العمليات المطلوبة في الـ Contexts الأخرى.

4. **التنفيذ في الإدارات المعنية:**
   - يتم استدعاء Use Cases في Contexts أخرى عبر أحداث فرعية أو استدعاءات مباشرة.
   - **IAM Context:** تقييم الوصول ومنح الصلاحيات.
   - **Tenancy Context:** إنشاء حساب تنظيمي.
   - **FileCenter Context:** تخصيص مساحة تخزين أو عهدة ملفات.

5. **التسجيل والإشعارات (SystemEvents):**
   - `Core/SystemEvents/Infrastructure/Listeners/AuditLogger.php` يسجل الحدث.
   - `Core/SystemEvents/Infrastructure/Listeners/SendWelcomeListener.php` يرسل إشعار ترحيبي.

### إذا كان الحدث محلي فقط (مثل تحديث بيانات داخل HR):
- `LocalEventListener` ينفذ فقط.
- `IntegrationSubscriber` يتجاهل (لا ينشر).

### 📌 دور LocalEventListener (حارس البوابة للـ Context):
يعرف سكته تمامًا:
🟢 لو الحدث محلي → سجّل، عدّل، وانسَ
🔴 لو الحدث عالمي → اصرُخ، نادي CoreEventBus، وانسحب
ولا أكثر من كده.

### 🏗️ الترجمة المعمارية لشبيه «استلم الجثة»:
1️⃣ **CoreEventBus.php**: «أنا استلمت حدث عالمي… مين مسؤوليته؟» باص أعمى: يوزّع وخلاص. دوره انتهى هنا.

2️⃣ **IntegrationSubscriber.php**: «تمام… الأحداث دي بقى في رقبتي». Orchestrator يرى الصورة كاملة، يعرف Contexts والأولويات. يقلل من تشتت الملفات عبر تجميع منطق التكامل المرتبط ببعضه.

3️⃣ **التفاعل مع LocalEventListener**: Integration لا ينادي Local مباشرة، بل ينشر Sub-Events أو ينادي Use Cases، وContexts تتصرف محليًا حسب أولوياتها.

### الملفات المتعاملة:
- `Modules/HR/Domain/Events/EmployeeAssigned.php`
- `Modules/HR/Infrastructure/Listeners/LocalEventListener.php`
- `Core/SharedKernel/Infrastructure/Services/CoreEventBus.php`
- `Core/Integration/Infrastructure/Listeners/IntegrationSubscriber.php`
- `Core/IAM/Application/UseCases/EvaluateAccess.php`
- `Core/Tenancy/Application/UseCases/CreateAccount.php`
- `Core/FileCenter/Application/UseCases/AssignAsset.php`
- `Core/SystemEvents/Infrastructure/Listeners/AuditLogger.php`

# 📋 ملاحظة هامة: تسجيل الأحداث
SystemEvents Context مسؤول عن تسجيل جميع الأحداث في قاعدة البيانات. في Use Case، قبل إطلاق الحدث، استدعِ SystemEvents Use Case للتسجيل لضمان الفصل.

------------------------------------------------------------------------

# 🧠 DOMAIN LAYER

    Domain/
    ├── Entities/
    ├── ValueObjects/
    ├── Events/
    ├── Contracts/
    └── Services/ (Optional)

### Rules

-   Entities can act as Aggregates
-   Domain Services replace old "Rules"
-   No Framework code
-   No Policies here (moved to Application)

------------------------------------------------------------------------

# ⚙️ APPLICATION LAYER

    Application/
    ├── UseCases/       # Standardized as Invokable Actions
    ├── Data/           # Handled by laravel-data
    ├── Queries/        # Optional for simple reads
    └── Policies/

### Rules

-   UseCases contain all write operations (One class per action)
-   Queries are read-only
-   Data objects use `spatie/laravel-data` for validation & mapping
-   Policies handle authorization logic

------------------------------------------------------------------------

# 🏗 INFRASTRUCTURE LAYER

    Infrastructure/
    ├── Repositories/
    ├── ReadModels/
    ├── Adapters/
    └── Listeners/

### Rules

-   Repositories = Eloquent implementations
-   ReadModels = optimized read projections
-   Adapters = external integrations (Mail, SMS, Storage, APIs)
-   No business logic allowed
-   No manual Mappers needed (use Data objects)

------------------------------------------------------------------------

# 🧪 TEST STRUCTURE (STANDARDIZED)

    Tests/
    ├── Unit/
    ├── Integration/
    ├── Feature/
    └── Architecture/

------------------------------------------------------------------------

# 🧱 Business Contexts inside Core

## 1️⃣ IAM Context (Identity & Access Management)

Core/IAM/
├── Domain/
│   ├── Entities/
│   │   ├── User.php
│   │   ├── Role.php
│   │   └── Permission.php
│   │
│   ├── ValueObjects/
│   │   ├── UserId.php
│   │   ├── EmailAddress.php
│   │   └── ActorId.php
│   │
│   ├── Events/
│   │   ├── UserRegistered.php
│   │   └── AccessGranted.php
│   │
│   ├── Contracts/
│   │   ├── UserRepository.php
│   │   └── AccessEvaluator.php
│   │
│   └── Services/
│       ├── UserRegistrationService.php
│       └── AccessDecisionService.php
│
├── Application/
│   ├── UseCases/
│   │   ├── RegisterUser.php
│   │   ├── AssignRoleToUser.php
│   │   └── EvaluateAccess.php
│   │
│   ├── Data/
│   │   ├── UserData.php
│   │   └── EvaluateAccessData.php
│   │
│   └── Policies/
│       └── IAMPolicy.php
│
├── Infrastructure/
│   ├── Repositories/
│   │   └── EloquentUserRepository.php
│   │
│   ├── Adapters/
│   │   └── LaravelGateAccessService.php
│   │
│   └── Listeners/
│       └── LocalEventListener.php
│
└── IAMServiceProvider.php

## 2️⃣ Tenancy Context

Core/Tenancy/
├── Domain/
│   ├── Entities/
│   │   ├── Tenant.php
│   │   ├── Organization.php
│   │   └── Membership.php
│   │
│   ├── ValueObjects/
│   │   └── TenantId.php
│   │
│   ├── Events/
│   │   └── TenantCreated.php
│   │
│   ├── Contracts/
│   │   └── TenantRepository.php
│   │
│   └── Services/
│       ├── TenantResolver.php
│       └── MembershipService.php
│
├── Application/
│   ├── UseCases/
│   │   ├── CreateTenant.php
│   │   └── AssignUserToTenant.php
│   │
│   ├── Data/
│   │   └── CreateTenantData.php
│   │
│   ├── Queries/
│   │   ├── GetCurrentTenant.php
│   │   └── GetUserTenants.php
│   │
│   └── Policies/
│       └── TenantPolicy.php
│
├── Infrastructure/
│   ├── Repositories/
│   │   └── EloquentTenantRepository.php
│   │
│   ├── ReadModels/
│   │   ├── TenantReadModel.php
│   │   └── UserTenantsReadModel.php
│   │
│   ├── Adapters/
│   │   ├── HttpTenantResolver.php
│   │   └── TenantContextMiddleware.php
│   │
│   └── Listeners/
│       └── LocalEventListener.php
│
└── TenancyServiceProvider.php

## 3️⃣ SystemControl Context (Config & Language)

Core/SystemControl/
├── Domain/
│   ├── Entities/
│   │   ├── Setting.php
│   │   └── FeatureFlag.php
│   │
│   ├── ValueObjects/
│   │   ├── SettingKey.php
│   │   ├── LanguageCode.php
│   │   └── TranslationKey.php
│   │
│   ├── Events/
│   │   ├── ConfigurationChanged.php
│   │   └── TranslationUpdated.php
│   │
│   ├── Contracts/
│   │   ├── ConfigurationRepository.php
│   │   └── TranslationSource.php
│   │
│   └── Services/
│       └── TranslationResolver.php
│
├── Application/
│   ├── UseCases/
│   │   ├── UpdateConfiguration.php
│   │   ├── TranslateLabel.php
│   │   └── UpdateTranslation.php
│   │
│   ├── Data/
│   │   ├── UpdateConfigurationData.php
│   │   └── TranslationData.php
│   │
│   └── Policies/
│       └── SystemControlPolicy.php
│
├── Infrastructure/
│   ├── Repositories/
│   │   └── DatabaseConfigurationRepository.php
│   │
│   ├── Adapters/
│   │   ├── CachedConfigurationService.php
│   │   └── DatabaseTranslationService.php
│   │
│   └── Listeners/
│       └── LocalEventListener.php
│
└── SystemControlServiceProvider.php

## 4️⃣ SystemEvents Context (Audit & Notification)

Core/SystemEvents/
├── Domain/
│   ├── Entities/
│   │   ├── AuditLog.php
│   │   └── NotificationTemplate.php
│   │
│   ├── ValueObjects/
│   │   ├── Action.php
│   │   ├── Subject.php
│   │   └── ChannelType.php
│   │
│   ├── Events/
│   │   ├── AuditLogCreated.php
│   │   └── NotificationSent.php
│   │
│   ├── Contracts/
│   │   ├── AuditRepository.php
│   │   └── NotificationChannel.php
│   │
│   └── Services/
│       └── NotificationComposer.php
│
├── Application/
│   ├── UseCases/
│   │   ├── LogActivity.php
│   │   ├── SendNotification.php
│   │   └── QueueNotification.php
│   │
│   ├── Data/
│   │   ├── LogActivityData.php
│   │   └── NotificationData.php
│   │
│   └── Policies/
│       └── SystemEventsPolicy.php
│
├── Infrastructure/
│   ├── Repositories/
│   │   └── EloquentAuditRepository.php
│   │
│   ├── Adapters/
│   │   ├── EmailNotificationService.php
│   │   └── SmsNotificationService.php
│   │
│   └── Listeners/
│       ├── AuditLogger.php
│       └── LocalEventListener.php
│
└── SystemEventsServiceProvider.php

## 5️⃣ Integration Context

Core/Integration/
├── Domain/
│   ├── Entities/ ExternalSystem.php
│   ├── ValueObjects/
│   │   ├── IntegrationId.php
│   │   └── ExternalReference.php
│   ├── Events/
│   │   ├── IntegrationSucceeded.php
│   │   └── IntegrationFailed.php
│   ├── Contracts/ ExternalSystemGateway.php
│   └── Services/
│       ├── IntegrationOrchestrator.php
│       └── RetryPolicy.php
│
├── Application/
│   ├── UseCases/
│   │   ├── SendIntegrationMessage.php  # Invokable
│   │   └── SyncExternalEntity.php      # Invokable
│   ├── Data/ IntegrationPayload.php
│   └── Policies/ IntegrationPolicy.php
│
├── Infrastructure/
│   ├── Adapters/
│   │   ├── ErpApiService.php
│   │   ├── CrmApiService.php
│   │   └── MessageBusService.php
│   ├── Repositories/ IntegrationLogRepository.php
│   ├── ReadModels/ IntegrationStatusReadModel.php
│   └── Listeners/
│       └── IntegrationSubscriber.php  # المركز الرئيسي للتنسيق
│
├── Tests/
│   └── IntegrationServiceProvider.php

## 6️⃣ File Center Context

Core/FileCenter/
├── Domain/
│   ├── Entities/StoredFile.php
│   ├── ValueObjects/FileId.php
│   ├── Events/FileStored.php
│   ├── Contracts/FileStorage.php
│   └── Services/FilePathGenerator.php
│
├── Application/
│   ├── UseCases/StoreFile.php  # Invokable
│   ├── Data/StoreFileData.php
│   ├── Queries/GetFileInfo.php
│   └── Policies/FileAccessPolicy.php
│
├── Infrastructure/
│   ├── Repositories/EloquentStoredFileRepository.php
│   ├── ReadModels/StoredFileReadModel.php
│   ├── Adapters/S3StorageService.php
│   └── Listeners/FileStoredListener.php
│
├── Tests/
│   └── FileCenterServiceProvider.php

------------------------------------------------------------------------

# 🧠 Shared Kernel

Core/SharedKernel/
├── Domain/
│   ├── ValueObjects/
│   │   ├── Uuid.php
│   │   ├── Money.php
│   │   ├── DateRange.php
│   │   ├── TenantId.php
│   │   └── LanguageCode.php
│   ├── Events/
│   │   ├── DomainEvent.php
│   │   └── IntegrationEvent.php
│   ├── Enums/
│   │   ├── ChannelType.php
│   │   └── Status.php
│   ├── Contracts/
│   │   ├── Clock.php
│   │   └── EventBus.php
│   └── Traits/
│       └── RecordsEvents.php
│
├── Application/ (Empty)
│
├── Infrastructure/
│   └── Adapters/
│       ├── SystemClock.php
│       └── CoreEventBus.php
│
├── Tests/
│   └── SharedKernelServiceProvider.php

------------------------------------------------------------------------

# 🧩 MODULE STRUCTURE

Modules now follow the SAME structure as Core contexts.
Modules/
└── HR/
    ├── Domain/
    │   ├── Entities/
    │   │   ├── Employee.php
    │   │   └── Department.php
    │   ├── ValueObjects/
    │   │   ├── EmployeeId.php
    │   │   └── EmploymentStatus.php
    │   ├── Events/
    │   │   └── EmployeeHired.php
    │   ├── Contracts/
    │   │   └── EmployeeRepository.php
    │   └── Services/
    │       └── EmploymentWorkflow.php
    │
    ├── Application/
    │   ├── UseCases/
    │   │   ├── HireEmployee.php      # Invokable
    │   │   ├── PromoteEmployee.php   # Invokable
    │   │   ├── TransferEmployee.php  # Invokable
    │   │   └── TerminateEmployee.php # Invokable
    │   ├── Data/
    │   │   ├── HireEmployeeData.php
    │   │   ├── PromoteEmployeeData.php
    │   │   └── TransferEmployeeData.php
    │   ├── Queries/ (Optional)
    │   └── Policies/
    │
    ├── Infrastructure/
    │   ├── Repositories/
    │   │   ├── EloquentEmployeeRepository.php
    │   │   └── EloquentDepartmentRepository.php
    │   ├── ReadModels/ (Optional)
    │   └── Listeners/
    │       ├── LocalEventListener.php
    │       └── IntegrationSubscriber.php
    │
    ├── Tests/
    └── HRServiceProvider.php

------------------------------------------------------------------------

## 🔗 Custom UI Integration Rule (Blade + Livewire)

### ✅ الكتابة (Write Operations)
تتم حصرياً عبر الـ Use Case لضمان تطبيق قواعد العمل.
```php
Livewire Component → Data (UserData) → Use Case (__invoke) → Domain → Repository
```

### ✅ القراءة (Read Operations)
يُسمح للـ Livewire Components و Blade Views باستدعاء **Eloquent Models** أو **Repositories** مباشرة للحالات البسيطة. في حالة التقارير المعقدة، يتم استخدام **Read Models**.
```php
Livewire Component → Model / Read Model → Blade View → UI
```

------------------------------------------------------------------------

## 🧪 مثال ربط سريع (Livewire → Use Case)
```php
use App\Core\IAM\Application\Data\UserData;
use App\Core\IAM\Application\UseCases\RegisterUser;

class CreateUser extends Component
{
    public $name, $email, $password;

    protected function save()
    {
        // UserData تقوم بالـ Validation والـ Mapping تلقائياً
        $data = UserData::from([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);
        
        // استدعاء Use Case كـ Invokable Action
        app(RegisterUser::class)($data);
        
        $this->dispatch('user-created');
    }
}
```

---

## 📊 CQRS & Performance Strategy
### ✅ القراءة (Read)
- **البسيطة**: استدعاء Eloquent مباشرة من Livewire Components (مع تمريرها عبر Data Object كـ View Model عند الحاجة لفصل الـ Schema).
- **المعقدة**: استخدام Read Models أو Database Views.

### ❌ الكتابة (Write)
- أي عملية تعديل **يجب** أن تمر عبر **UseCase**.
- لا Side Effects داخل الـ Livewire Components.

------------------------------------------------------------------------

## ⚡ Event-Driven Rules
- **Domain Events:** للنشر الداخلي داخل الـ Context (مثل `EmployeeHired`).
- **Integration Events:** للتواصل بين الـ Contexts عبر `IntegrationSubscriber`.
- **Event Bus Guard:** يعمل `CoreEventBus` كحارس بوابة (Guard) لمنع الـ Violations وتتبع مسار الأحداث.
- **Auto-Registration:** يتم تسجيل الـ Listeners تلقائياً عبر الـ Context Service Provider.

### 🛡️ حماية المسار ومنع الحلقات المفرغة (Infinite Loops)
لضمان عدم دخول النظام في دائرة استدعاءات لا نهائية، تُطبق القواعد الجذرية التالية:

1. **Request-Scoped Event Registry:** يقوم الـ `CoreEventBus` بتسجيل كل `(EventName + RootEntityId)` تمت معالجته خلال نفس الـ Request. إذا حاول نفس الحدث التكرار لنفس الكيان، يتم إيقافه فوراً.
2. **Fact vs Command Principle:** الموديولات تطلق "حقائق" عما حدث (`EmployeeHired`). الـ `IntegrationSubscriber` هو الوحيد المخول بتحويل "الحقيقة" إلى "أمر" (`GrantAccess`) لموديول آخر. لا يُسمح لموديول بالرد على "أمر" بـ "أمر" آخر مباشرة.
3. **Idempotent Use Cases:** يجب أن تكون جميع الـ Use Cases "مقاومة للتكرار". قبل التنفيذ، يتم التحقق: "هل هذه العملية تمت بالفعل لهذا المرجع؟". إذا نعم، ينتهي التنفيذ بصمت دون إطلاق أحداث جديدة.
4. **Context Trace Header:** تحمل الأحداث العالمية "بصمة" السياقات التي مرت بها. يرفض الـ Bus معالجة حدث إذا كان السياق الحالي موجوداً بالفعل في تاريخ تحركات الحدث.

------------------------------------------------------------------------

## 🚀 جاهزية Microservices
- كل Context مستقل ببياناته ومنطق عمله.
- التواصل عبر الأحداث (Event-Driven) يسهل فصل أي Context كخدمة مستقلة مستقبلاً دون التأثير على الواجهة.

------------------------------------------------------------------------

## 🏁 الخلاصة المعمارية المطورة
✔ **أقل تعقيداً:** حذف طبقة الـ Mappers اليدوية وتوحيد الـ Use Cases كـ Invokable Actions.
✔ **أسرع إنتاجاً:** استخدام Auto-discovery للـ Providers و Lean Read Side.
✔ **أكثر مرونة:** Custom UI (Blade + Livewire) يتعامل مع الـ Models مباشرة للقراءة لتقليل عدد الملفات.
✔ **نفس القوة:** الحفاظ على مبادئ Clean Architecture و DDD كاملة مع جاهزية Microservices.

------------------------------------------------------------------------

# 🚀 AI-Human Implementation Plan (Reference for Zencoder)

هذه الخطة هي المرجع التقني لـ Zencoder لضمان تنفيذ النظام دون تشتت أو خروج عن المسار المعماري.

### 1️⃣ المرحلة الأولى: التأسيس (Foundations)
- **SharedKernel:** بناء الـ Base Classes (BaseDTO, BaseEntity, DomainEvent).
- **Auto-Discovery:** إعداد `CoreServiceProvider` لمسح وتسجيل الـ Contexts تلقائياً.
- **Arch Testing:** إعداد `Pest Arch` لمنع استدعاء Eloquent خارج الـ Infrastructure أو الـ UI (Read-side).

### 2️⃣ المرحلة الثانية: المولدات الذكية (Scaffolding Strategy)
لتجنب "ضريبة الملفات الكثيرة"، سأقوم (Zencoder) بتوليد الهياكل التالية عند الطلب:
- **Context Generator:** إنشاء مجلدات (Domain, Application, Infrastructure) مع ملف الـ ServiceProvider الخاص بها.
- **UseCase Generator:** إنشاء ملف الـ UseCase + Data + Test المرتبط به بضغطة زر.

### 3️⃣ المرحلة الثالثة: التنفيذ الرأسي (Vertical Slicing)
بدلاً من بناء كل شيء أفقياً، سنبني "سياقات كاملة" (Full Features):
1. **IAM:** (إدارة الهوية والوصول).
2. **SystemControl & SystemEvents:** (إدارة النظام، الإعدادات، اللغات، والأحداث).
3. **FileCenter:** (إدارة الملفات كـ Core Service).
4. **Business Modules:** (البدء بـ HR أو حسب الأولوية).

### 4️⃣ ميثاق العمل (The Pact)
- **Zencoder Responsibility:** كتابة الكود الروتيني، توليد الملفات، التأكد من مطابقة المعمارية، وكتابة الاختبارات الآلية.
- **Expert Human Responsibility:** مراجعة الـ Domain logic، اتخاذ القرارات الاستراتيجية في الربط بين الموديولات، وتصميم واجهات Custom UI (Blade + Livewire).

### 5️⃣ مراقبة الجودة (Zero-Spaghetti Policy)
- كل `UseCase` يجب أن يكون له `Unit Test` مستقل.
- لا يُسمح بوجود `Logic` داخل الـ `ServiceProvider`.
- الـ `Data Objects` هي بوابة المرور الوحيدة للبيانات القادمة من الخارج.
