<div>
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-info">
            <h2><i class="fas fa-cogs"></i> إعدادات النظام</h2>
            <p class="text-muted">إدارة الإعدادات العامة للنظام وتخصيص تجربة المستخدم</p>
        </div>
        <div class="page-header-actions">
            @can('settings.edit')
            <button type="submit" form="settings-form" class="btn btn-primary" wire:click="save">
                <span wire:loading.remove wire:target="save"><i class="fas fa-save"></i> حفظ التغييرات</span>
                <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
            </button>
            @endcan
        </div>
    </div>

    <!-- Settings Tabs -->
    <div class="settings-container">
        <div class="settings-sidebar">
            <div class="settings-nav">
                <button type="button" class="settings-nav-item {{ $activeTab === 'general' ? 'active' : '' }}" wire:click="setActiveTab('general')">
                    <i class="fas fa-building"></i>
                    <span>الإعدادات العامة</span>
                </button>
                <button type="button" class="settings-nav-item {{ $activeTab === 'appearance' ? 'active' : '' }}" wire:click="setActiveTab('appearance')">
                    <i class="fas fa-palette"></i>
                    <span>المظهر والتخصيص</span>
                </button>
                <button type="button" class="settings-nav-item {{ $activeTab === 'notifications' ? 'active' : '' }}" wire:click="setActiveTab('notifications')">
                    <i class="fas fa-bell"></i>
                    <span>التنبيهات</span>
                </button>
                <button type="button" class="settings-nav-item {{ $activeTab === 'system' ? 'active' : '' }}" wire:click="setActiveTab('system')">
                    <i class="fas fa-server"></i>
                    <span>النظام والصيانة</span>
                </button>
            </div>

            <!-- Quick Stats -->
            <div class="settings-stats">
                <h4><i class="fas fa-chart-pie"></i> معلومات النظام</h4>
                <div class="settings-stat-item">
                    <span class="stat-label">إصدار النظام</span>
                    <span class="stat-value">2.0.0</span>
                </div>
                <div class="settings-stat-item">
                    <span class="stat-label">آخر تحديث</span>
                    <span class="stat-value">2026-02-12</span>
                </div>
                <div class="settings-stat-item">
                    <span class="stat-label">حالة النظام</span>
                    <span class="stat-value status-active"><i class="fas fa-check-circle"></i> نشط</span>
                </div>
            </div>
        </div>

        <div class="settings-content">
            <form id="settings-form" wire:submit.prevent="save">
                <fieldset @cannot('settings.edit') disabled @endcannot style="border: none; padding: 0; margin: 0;">
                    
                    <!-- General Settings Tab -->
                    <div class="settings-tab-content {{ $activeTab === 'general' ? 'active' : '' }}" id="tab-general">
                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <h3>هوية المؤسسة</h3>
                                    <p>إعدادات الهوية الأساسية للمؤسسة التعليمية</p>
                                </div>
                            </div>
                            
                            <div class="settings-form-grid">
                                <div class="form-group">
                                    <label for="school-name">
                                        <i class="fas fa-school"></i> اسم المؤسسة التعليمية
                                    </label>
                                    <input type="text" id="school-name" wire:model="school_name" class="form-control" required>
                                    <span class="form-hint">سيظهر في الهيدر والتقارير والمراسلات الرسمية</span>
                                    @error('school_name') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="header-subtitle">
                                        <i class="fas fa-heading"></i> العنوان الفرعي للهيدر
                                    </label>
                                    <input type="text" id="header-subtitle" wire:model="header_subtitle" class="form-control" required>
                                    <span class="form-hint">يظهر أسفل اسم المؤسسة في الشريط العلوي</span>
                                    @error('header_subtitle') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="admin-email">
                                        <i class="fas fa-envelope"></i> البريد الإلكتروني للإدارة
                                    </label>
                                    <input type="email" id="admin-email" wire:model="admin_email" class="form-control" required>
                                    <span class="form-hint">للاستقبال التنبيهات والتواصل الرسمي</span>
                                    @error('admin_email') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div>
                                    <h3>الإعدادات الإقليمية</h3>
                                    <p>ضبط اللغة والتوقيت المحلي</p>
                                </div>
                            </div>
                            
                            <div class="settings-form-grid">
                                <div class="form-group">
                                    <label for="language">
                                        <i class="fas fa-language"></i> اللغة الافتراضية
                                    </label>
                                    <select id="language" wire:model="language" class="form-control">
                                        <option value="ar">العربية (RTL)</option>
                                        <option value="en">English (LTR)</option>
                                    </select>
                                    <span class="form-hint">يؤثر على اتجاه واجهة المستخدم</span>
                                </div>
                                
                                <div class="form-group">
                                    <label for="timezone">
                                        <i class="fas fa-clock"></i> التوقيت المحلي
                                    </label>
                                    <select id="timezone" wire:model="timezone" class="form-control">
                                        <option value="Africa/Cairo">توقيت القاهرة (GMT+2)</option>
                                        <option value="Asia/Riyadh">توقيت الرياض (GMT+3)</option>
                                        <option value="Asia/Dubai">توقيت دبي (GMT+4)</option>
                                    </select>
                                    <span class="form-hint">يؤثر على تسجيل المواعيد والأنشطة</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appearance Tab -->
                    <div class="settings-tab-content {{ $activeTab === 'appearance' ? 'active' : '' }}" id="tab-appearance">
                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-image"></i>
                                </div>
                                <div>
                                    <h3>صورة الشعار</h3>
                                    <p>رفع صورة الشعار الرسمي للمؤسسة</p>
                                </div>
                            </div>
                            
                            <div class="logo-upload-section">
                                @if($current_logo_image)
                                    <div class="current-logo-container">
                                        <div class="current-logo-preview">
                                            <img src="{{ asset('storage/' . $current_logo_image) }}" alt="Logo">
                                        </div>
                                        <div class="logo-actions">
                                            <span class="logo-status">
                                                <i class="fas fa-check-circle text-success"></i> صورة الشعار الحالية
                                            </span>
                                            <button type="button" class="btn btn-danger btn-sm" wire:click="removeLogoImage" title="إزالة الصورة">
                                                <i class="fas fa-trash-alt"></i> إزالة
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <div class="logo-upload-area">
                                        <input type="file" wire:model="logo_image" accept=".webp,image/webp" id="logo_image" style="display: none;">
                                        <label for="logo_image" class="upload-label">
                                            <div class="upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="upload-text">
                                                <span class="upload-title">اضغط لرفع صورة الشعار</span>
                                                <span class="upload-hint">صيغة WEBP فقط - حد أقصى 2MB</span>
                                            </div>
                                        </label>
                                    </div>
                                @endif

                                @if($logo_image)
                                    <div class="logo-preview-new">
                                        <div class="preview-header">
                                            <i class="fas fa-eye"></i> معاينة الصورة الجديدة
                                        </div>
                                        <div class="preview-content">
                                            <img src="{{ $logo_image->temporaryUrl() }}" alt="Preview">
                                            <div class="preview-info">
                                                <span class="file-name">{{ $logo_image->getClientOriginalName() }}</span>
                                                <span class="file-size">{{ round($logo_image->getSize() / 1024, 1) }} KB</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @error('logo_image') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-icons"></i>
                                </div>
                                <div>
                                    <h3>أيقونة الشعار الاحتياطية</h3>
                                    <p>تظهر في حال عدم رفع صورة شعار</p>
                                </div>
                            </div>
                            
                            <div class="icon-selector-section">
                                <div class="form-group">
                                    <label for="logo-icon">
                                        <i class="fas fa-code"></i> كود الأيقونة (Font Awesome)
                                    </label>
                                    <div class="input-with-preview">
                                        <div class="icon-preview-box">
                                            <i class="{{ $logo_icon }}"></i>
                                        </div>
                                        <input type="text" id="logo-icon" wire:model="logo_icon" class="form-control" placeholder="fas fa-graduation-cap">
                                    </div>
                                    <span class="form-hint">مثال: fas fa-graduation-cap, fas fa-school, fas fa-university</span>
                                    @error('logo_icon') <span class="form-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-adjust"></i>
                                </div>
                                <div>
                                    <h3>تفضيلات العرض</h3>
                                    <p>تخصيص مظهر واجهة المستخدم</p>
                                </div>
                            </div>
                            
                            <div class="settings-form-grid">
                                <div class="form-group">
                                    <label for="theme">
                                        <i class="fas fa-moon"></i> السمة اللونية
                                    </label>
                                    <select id="theme" wire:model="theme" class="form-control">
                                        <option value="light">الوضع الفاتح ☀️</option>
                                        <option value="dark">الوضع الداكن 🌙</option>
                                        <option value="system">حسب إعدادات الجهاز 💻</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="font-size">
                                        <i class="fas fa-text-height"></i> حجم الخط
                                    </label>
                                    <select id="font-size" wire:model="font_size" class="form-control">
                                        <option value="small">صغير</option>
                                        <option value="medium">متوسط</option>
                                        <option value="large">كبير</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications Tab -->
                    <div class="settings-tab-content {{ $activeTab === 'notifications' ? 'active' : '' }}" id="tab-notifications">
                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div>
                                    <h3>إعدادات التنبيهات</h3>
                                    <p>إدارة طريقة استلام الإشعارات والتنبيهات</p>
                                </div>
                            </div>
                            
                            <div class="notifications-options">
                                <div class="notification-option">
                                    <div class="option-icon">
                                        <i class="fas fa-envelope-open-text"></i>
                                    </div>
                                    <div class="option-content">
                                        <div class="option-header">
                                            <h4>تنبيهات البريد الإلكتروني</h4>
                                            <label class="toggle-switch">
                                                <input type="checkbox" wire:model="email_notifications" id="email_notifications">
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        <p>استلام تنبيهات عبر البريد الإلكتروني عند تقديم طلبات جديدة أو تحديثات هامة</p>
                                    </div>
                                </div>

                                <div class="notification-option">
                                    <div class="option-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div class="option-content">
                                        <div class="option-header">
                                            <h4>التنبيهات اللحظية (Push)</h4>
                                            <label class="toggle-switch">
                                                <input type="checkbox" wire:model="push_notifications" id="push_notifications">
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        <p>استلام إشعارات فورية على المتصفح عند حدوث أنشطة جديدة</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Tab -->
                    <div class="settings-tab-content {{ $activeTab === 'system' ? 'active' : '' }}" id="tab-system">
                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon security-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div>
                                    <h3>أمن النظام</h3>
                                    <p>معلومات وإعدادات الأمان</p>
                                </div>
                            </div>
                            
                            <div class="security-info">
                                <div class="security-item">
                                    <i class="fas fa-key"></i>
                                    <div>
                                        <h4>تشفير البيانات</h4>
                                        <p>يتم تشفير كافة البيانات الحساسة تلقائياً باستخدام AES-256</p>
                                    </div>
                                </div>
                                <div class="security-item">
                                    <i class="fas fa-history"></i>
                                    <div>
                                        <h4>سجل النشاطات</h4>
                                        <p>يتم تسجيل كافة العمليات في سجل النشاطات (Audit Log)</p>
                                    </div>
                                </div>
                                <div class="security-item">
                                    <i class="fas fa-user-lock"></i>
                                    <div>
                                        <h4>التحكم في الوصول</h4>
                                        <p>يمكن تقييد الدخول للنظام حسب عنوان IP من إعدادات الأمان المتقدمة</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="settings-section">
                            <div class="section-title">
                                <div class="section-icon warning-icon">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <div>
                                    <h3>أدوات الصيانة</h3>
                                    <p>أدوات لإصلاح مشاكل النظام الشائعة</p>
                                </div>
                            </div>
                            
                            <div class="maintenance-tools">
                                <div class="maintenance-card">
                                    <div class="maintenance-icon">
                                        <i class="fas fa-link"></i>
                                    </div>
                                    <div class="maintenance-content">
                                        <h4>إصلاح رابط التخزين</h4>
                                        <p class="text-muted">في حال عدم ظهور الصور أو الملفات المرفوعة، استخدم هذه الأداة لإعادة إنشاء الرابط الرمزي</p>
                                        <button class="btn btn-warning btn-sm" wire:click="fixStorageLink" wire:loading.attr="disabled">
                                            <i class="fas fa-sync-alt"></i>
                                            <span wire:loading.remove wire:target="fixStorageLink">إصلاح الرابط</span>
                                            <span wire:loading wire:target="fixStorageLink">جاري الإصلاح...</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="maintenance-card">
                                    <div class="maintenance-icon">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="maintenance-content">
                                        <h4>النسخ الاحتياطي</h4>
                                        <p class="text-muted">آخر نسخة احتياطية: <strong>2026-01-30 10:00 AM</strong></p>
                                        <button class="btn btn-secondary btn-sm" disabled title="قريباً">
                                            <i class="fas fa-download"></i> تحميل نسخة الآن
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </fieldset>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Settings Container Layout */
    .settings-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Settings Sidebar */
    .settings-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .settings-nav {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .settings-nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        width: 100%;
        border: none;
        background: transparent;
        text-align: right;
        cursor: pointer;
        transition: var(--transition-fast);
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 500;
        font-family: 'Cairo', sans-serif;
        border-right: 3px solid transparent;
    }

    .settings-nav-item:hover {
        background: var(--bg-main);
        color: var(--primary);
    }

    .settings-nav-item.active {
        background: linear-gradient(to left, rgba(9, 28, 42, 0.05), transparent);
        color: var(--primary);
        border-right-color: var(--primary);
        font-weight: 600;
    }

    .settings-nav-item i {
        width: 20px;
        font-size: 1rem;
    }

    /* Settings Stats */
    .settings-stats {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.25rem;
        box-shadow: var(--shadow);
    }

    .settings-stats h4 {
        font-size: 0.85rem;
        color: var(--primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    .settings-stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
    }

    .settings-stat-item .stat-label {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .settings-stat-item .stat-value {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .settings-stat-item .status-active {
        color: var(--success);
    }

    /* Settings Content */
    .settings-content {
        min-width: 0;
    }

    .settings-tab-content {
        display: none;
    }

    .settings-tab-content.active {
        display: block;
    }

    /* Settings Section */
    .settings-section {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
    }

    .section-title {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .section-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .section-icon.security-icon {
        background: linear-gradient(135deg, var(--success), #10b981);
    }

    .section-icon.warning-icon {
        background: linear-gradient(135deg, var(--warning), #f59e0b);
    }

    .section-title h3 {
        font-size: 1.05rem;
        color: var(--primary);
        margin: 0 0 0.25rem 0;
    }

    .section-title p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
    }

    /* Form Grid */
    .settings-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group label i {
        color: var(--primary);
        font-size: 0.85rem;
    }

    .form-hint {
        display: block;
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.35rem;
    }

    .form-error {
        display: block;
        font-size: 0.8rem;
        color: var(--danger);
        margin-top: 0.35rem;
    }

    /* Logo Upload Section */
    .logo-upload-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .current-logo-container {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 1.25rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
    }

    .current-logo-preview {
        width: 120px;
        height: 60px;
        background: #fff;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border-color);
        padding: 0.5rem;
    }

    .current-logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .logo-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .logo-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--success);
    }

    .logo-upload-area {
        border: 2px dashed var(--border-color);
        border-radius: var(--radius-lg);
        transition: var(--transition);
        background: var(--bg-main);
        overflow: hidden;
    }

    .logo-upload-area:hover {
        border-color: var(--primary);
        background: rgba(9, 28, 42, 0.02);
    }

    .upload-label {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 2rem;
        cursor: pointer;
    }

    .upload-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, rgba(9, 28, 42, 0.1), rgba(9, 28, 42, 0.05));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
        flex-shrink: 0;
    }

    .upload-text {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .upload-title {
        font-weight: 600;
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .upload-hint {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .logo-preview-new {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: var(--radius);
        overflow: hidden;
    }

    .preview-header {
        padding: 0.75rem 1rem;
        background: #dcfce7;
        font-size: 0.85rem;
        font-weight: 600;
        color: #166534;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .preview-content {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
    }

    .preview-content img {
        max-width: 100px;
        max-height: 50px;
        object-fit: contain;
        background: #fff;
        padding: 0.5rem;
        border-radius: var(--radius);
    }

    .preview-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .file-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .file-size {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Icon Selector */
    .icon-selector-section {
        max-width: 500px;
    }

    .input-with-preview {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .icon-preview-box {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    /* Notifications Options */
    .notifications-options {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .notification-option {
        display: flex;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        transition: var(--transition);
    }

    .notification-option:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow);
    }

    .option-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, rgba(9, 28, 42, 0.1), rgba(9, 28, 42, 0.05));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--primary);
        flex-shrink: 0;
    }

    .option-content {
        flex: 1;
    }

    .option-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .option-header h4 {
        font-size: 0.95rem;
        color: var(--primary);
        margin: 0;
    }

    .option-content p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    /* Toggle Switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 48px;
        height: 26px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: 0.3s;
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        right: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .toggle-switch input:checked + .toggle-slider {
        background-color: var(--success);
    }

    .toggle-switch input:checked + .toggle-slider:before {
        transform: translateX(-22px);
    }

    /* Security Info */
    .security-info {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .security-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border-right: 3px solid var(--success);
    }

    .security-item i {
        color: var(--success);
        font-size: 1.1rem;
        margin-top: 0.2rem;
    }

    .security-item h4 {
        font-size: 0.9rem;
        color: var(--primary);
        margin: 0 0 0.35rem 0;
    }

    .security-item p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    /* Maintenance Tools */
    .maintenance-tools {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .maintenance-card {
        display: flex;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
    }

    .maintenance-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, rgba(180, 83, 9, 0.15), rgba(180, 83, 9, 0.05));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: var(--warning);
        flex-shrink: 0;
    }

    .maintenance-content h4 {
        font-size: 0.9rem;
        color: var(--primary);
        margin: 0 0 0.5rem 0;
    }

    .maintenance-content p {
        font-size: 0.8rem;
        margin: 0 0 1rem 0;
        line-height: 1.5;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .settings-container {
            grid-template-columns: 1fr;
        }

        .settings-sidebar {
            order: -1;
        }

        .settings-nav {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .settings-nav-item {
            flex-shrink: 0;
            border-right: none;
            border-bottom: 3px solid transparent;
            padding: 0.75rem 1rem;
        }

        .settings-nav-item.active {
            border-bottom-color: var(--primary);
        }

        .settings-stats {
            display: none;
        }

        .maintenance-tools {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .settings-form-grid {
            grid-template-columns: 1fr;
        }

        .section-title {
            flex-direction: column;
            align-items: flex-start;
        }

        .current-logo-container {
            flex-direction: column;
            align-items: flex-start;
        }

        .upload-label {
            flex-direction: column;
            text-align: center;
            padding: 1.5rem;
        }

        .notification-option {
            flex-direction: column;
        }

        .option-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
    }
</style>
@endpush
