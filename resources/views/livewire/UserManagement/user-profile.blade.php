<div>
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-info">
            <h2><i class="fas fa-user-circle"></i> الملف الشخصي</h2>
            <p class="text-muted">إدارة معلوماتك الشخصية وإعدادات الأمان</p>
        </div>
        <div class="page-header-actions">
            <button type="submit" form="profile-form" class="btn btn-primary" wire:click="saveProfile">
                <span wire:loading.remove wire:target="saveProfile"><i class="fas fa-save"></i> حفظ التغييرات</span>
                <span wire:loading wire:target="saveProfile"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
            </button>
        </div>
    </div>

    <!-- Profile Container -->
    <div class="profile-container">
        <!-- Profile Sidebar -->
        <div class="profile-sidebar">
            <!-- Avatar Card -->
            <div class="profile-avatar-card">
                <div class="avatar-wrapper">
                    @if($newAvatar)
                        <img src="{{ $newAvatar->temporaryUrl() }}" alt="{{ $user->name }}" class="profile-avatar-img">
                    @elseif($user->avatar)
                        @if(Storage::disk('public')->exists('avatars/' . $user->avatar))
                            <img src="{{ asset('storage/avatars/' . $user->avatar) }}?v={{ $avatarVersion }}" alt="{{ $user->name }}" class="profile-avatar-img">
                        @else
                            <div class="profile-avatar-placeholder">
                                <span>{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            </div>
                        @endif
                    @else
                        <div class="profile-avatar-placeholder">
                            <span>{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                        </div>
                    @endif
                    <label for="avatar-upload" class="avatar-edit-btn">
                        <i class="fas fa-camera"></i>
                        <input type="file" id="avatar-upload" wire:model="newAvatar" accept=".webp,.svg,image/webp,image/svg+xml" hidden>
                    </label>
                </div>

                <h3 class="profile-name">{{ $user->name }}</h3>
                <p class="profile-email">{{ $user->email }}</p>

                <div class="profile-roles">
                    @foreach($user->roles as $role)
                        <span class="role-badge">
                            <i class="fas fa-shield-alt"></i> {{ $role->name }}
                        </span>
                    @endforeach
                </div>

                <div class="profile-status">
                    <div class="status-item">
                        <span class="status-label">حالة الحساب</span>
                        <span class="status-badge {{ $user->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                            <i class="fas fa-circle"></i> {{ $user->status === 'Active' ? 'نشط' : 'غير نشط' }}
                        </span>
                    </div>
                    <div class="status-item">
                        <span class="status-label">تاريخ التسجيل</span>
                        <span class="status-value">{{ $user->created_at->format('Y-m-d') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="profile-stats-card">
                <h4><i class="fas fa-chart-bar"></i> إحصائيات سريعة</h4>
                <div class="profile-stat-item">
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">الصلاحيات</span>
                        <span class="stat-value">{{ $permissions->count() }}</span>
                    </div>
                </div>
                <div class="profile-stat-item">
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">الأدوار</span>
                        <span class="stat-value">{{ $user->roles->count() }}</span>
                    </div>
                </div>
                @if($user->email_verified_at)
                <div class="profile-stat-item">
                    <div class="stat-icon stat-icon-info">
                        <i class="fas fa-envelope-check"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">البريد مؤكد</span>
                        <span class="stat-value text-success">نعم</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Profile Content -->
        <div class="profile-content">
            <!-- Tabs Navigation -->
            <div class="profile-tabs-nav">
                <button type="button" class="profile-tab-btn {{ $activeTab === 'profile' ? 'active' : '' }}" wire:click="setActiveTab('profile')">
                    <i class="fas fa-user"></i>
                    <span>المعلومات الشخصية</span>
                </button>
                <button type="button" class="profile-tab-btn {{ $activeTab === 'security' ? 'active' : '' }}" wire:click="setActiveTab('security')">
                    <i class="fas fa-lock"></i>
                    <span>الأمان والخصوصية</span>
                </button>
                <button type="button" class="profile-tab-btn {{ $activeTab === 'activity' ? 'active' : '' }}" wire:click="setActiveTab('activity')">
                    <i class="fas fa-history"></i>
                    <span>سجل النشاطات</span>
                </button>
            </div>

            <!-- Profile Tab Content -->
            <div class="profile-tab-content {{ $activeTab === 'profile' ? 'active' : '' }}">
                <form id="profile-form" wire:submit.prevent="saveProfile">
                    @csrf
                    
                    <div class="profile-section">
                        <div class="section-title">
                            <div class="section-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div>
                                <h3>المعلومات الأساسية</h3>
                                <p>بياناتك الشخصية الأساسية</p>
                            </div>
                        </div>

                        <div class="profile-form-grid">
                            <div class="form-group">
                                <label for="name">
                                    <i class="fas fa-user"></i> اسم المستخدم الكامل
                                </label>
                                <input type="text" id="name" wire:model="name" class="form-control" required>
                                @error('name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="username">
                                    <i class="fas fa-at"></i> اسم الدخول
                                </label>
                                <input type="text" id="username" wire:model="username" class="form-control" required>
                                @error('username') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i> البريد الإلكتروني
                                </label>
                                <input type="email" id="email" wire:model="email" class="form-control" required>
                                @error('email') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">
                                    <i class="fas fa-phone"></i> رقم الهاتف
                                </label>
                                <input type="tel" id="phone" wire:model="phone" class="form-control" placeholder="+966xxxxxxxxx">
                                @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group form-group-full">
                                <label for="bio">
                                    <i class="fas fa-quote-right"></i> النبذة الشخصية
                                </label>
                                <textarea id="bio" wire:model="bio" class="form-control" rows="3" placeholder="اكتب نبذة عن نفسك..."></textarea>
                                <span class="form-hint">يمكنك كتابة نبذة مختصرة عن نفسك (حد أقصى 1000 حرف)</span>
                                @error('bio') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if($newAvatar)
                        <div class="avatar-preview-notice">
                            <div class="notice-icon">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="notice-content">
                                <h4>صورة شخصية جديدة</h4>
                                <p>{{ $newAvatar->getClientOriginalName() }} ({{ round($newAvatar->getSize() / 1024, 1) }} KB)</p>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" wire:click="$set('newAvatar', null)">
                                <i class="fas fa-times"></i> إلغاء
                            </button>
                        </div>
                        @endif
                    </div>

                    <div class="profile-section-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ التغييرات
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="loadUser">
                            <i class="fas fa-undo"></i> إعادة تعيين
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Tab Content -->
            <div class="profile-tab-content {{ $activeTab === 'security' ? 'active' : '' }}" x-data="{ showPassword: false }">
                <div class="profile-section">
                    <div class="section-title">
                        <div class="section-icon security-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <div>
                            <h3>تغيير كلمة المرور</h3>
                            <p>تحديث كلمة المرور الخاصة بك</p>
                        </div>
                    </div>

                    <form wire:submit.prevent="changePassword">
                        @csrf
                        <div class="profile-form-grid">
                            <div class="form-group form-group-full">
                                <label for="currentPassword">
                                    <i class="fas fa-lock"></i> كلمة المرور الحالية
                                </label>
                                <div class="password-input-wrapper">
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           id="currentPassword" 
                                           wire:model="currentPassword" 
                                           class="form-control" 
                                           required 
                                           placeholder="أدخل كلمة المرور الحالية">
                                    <button type="button" @click="showPassword = !showPassword" class="password-toggle-btn">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>
                                @error('currentPassword') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="newPassword">
                                    <i class="fas fa-lock-open"></i> كلمة المرور الجديدة
                                </label>
                                <div class="password-input-wrapper">
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           id="newPassword" 
                                           wire:model="newPassword" 
                                           class="form-control" 
                                           required 
                                           placeholder="8 أحرف على الأقل">
                                    <button type="button" @click="showPassword = !showPassword" class="password-toggle-btn">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>
                                @error('newPassword') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="newPasswordConfirmation">
                                    <i class="fas fa-check-circle"></i> تأكيد كلمة المرور
                                </label>
                                <div class="password-input-wrapper">
                                    <input :type="showPassword ? 'text' : 'password'" 
                                           id="newPasswordConfirmation" 
                                           wire:model="newPasswordConfirmation" 
                                           class="form-control" 
                                           required 
                                           placeholder="أعد إدخال كلمة المرور">
                                    <button type="button" @click="showPassword = !showPassword" class="password-toggle-btn">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>
                                @error('newPasswordConfirmation') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="password-tips">
                            <h5><i class="fas fa-lightbulb"></i> نصائح لكلمة مرور قوية:</h5>
                            <ul>
                                <li><i class="fas fa-check"></i> استخدم 8 أحرف أو أكثر</li>
                                <li><i class="fas fa-check"></i> ضمّن أحرفاً كبيرة وصغيرة</li>
                                <li><i class="fas fa-check"></i> ضمّن أرقاماً ورموزاً خاصة</li>
                                <li><i class="fas fa-check"></i> تجنب استخدام معلومات شخصية</li>
                            </ul>
                        </div>

                        <div class="profile-section-actions">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key"></i> تغيير كلمة المرور
                            </button>
                        </div>
                    </form>
                </div>

                <div class="profile-section">
                    <div class="section-title">
                        <div class="section-icon info-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h3>المصادقة الثنائية</h3>
                            <p>أضف طبقة حماية إضافية لحسابك</p>
                        </div>
                    </div>

                    <div class="two-factor-option">
                        <div class="option-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="option-content">
                            <h4>المصادقة الثنائية (2FA)</h4>
                            <p>قم بتفعيل المصادقة الثنائية لحماية حسابك من الاختراق. سيُطلب منك إدخال رمز تحقق عند كل تسجيل دخول.</p>
                        </div>
                        <button class="btn btn-secondary" disabled title="قريباً">
                            <i class="fas fa-cog"></i> إعداد الآن
                        </button>
                    </div>
                </div>
            </div>

            <!-- Activity Tab Content -->
            <div class="profile-tab-content {{ $activeTab === 'activity' ? 'active' : '' }}">
                <div class="profile-section">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <h3>معلومات الحساب</h3>
                            <p>تفاصيل حول حسابك في النظام</p>
                        </div>
                    </div>

                    <div class="account-info-grid">
                        <div class="account-info-item">
                            <div class="info-icon">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">تاريخ التسجيل</span>
                                <span class="info-value">{{ $user->created_at->format('Y-m-d') }}</span>
                            </div>
                        </div>

                        <div class="account-info-item">
                            <div class="info-icon success-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">آخر تحديث</span>
                                <span class="info-value">{{ $user->updated_at->format('Y-m-d') }}</span>
                            </div>
                        </div>

                        <div class="account-info-item">
                            <div class="info-icon {{ $user->email_verified_at ? 'success-icon' : 'warning-icon' }}">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">حالة البريد</span>
                                @if($user->email_verified_at)
                                    <span class="info-value verified">
                                        <i class="fas fa-check-circle"></i> مؤكد
                                    </span>
                                @else
                                    <span class="info-value not-verified">
                                        <i class="fas fa-exclamation-circle"></i> غير مؤكد
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($user->school)
                        <div class="account-info-item">
                            <div class="info-icon primary-icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">المدرسة</span>
                                <span class="info-value">{{ $user->school->name }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="profile-section">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h3>الصلاحيات والأدوار</h3>
                            <p>الأدوار والصلاحيات الممنوحة لك</p>
                        </div>
                    </div>

                    <div class="permissions-section">
                        <div class="permissions-group">
                            <h4><i class="fas fa-user-tag"></i> الأدوار الممنوحة</h4>
                            <div class="permissions-list">
                                @forelse($user->roles as $role)
                                    <span class="permission-badge role-badge-large">
                                        <i class="fas fa-check-circle"></i> {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="no-permissions">لا توجد أدوار محددة</span>
                                @endforelse
                            </div>
                        </div>

                        <div class="permissions-group">
                            <h4><i class="fas fa-key"></i> الصلاحيات</h4>
                            <div class="permissions-list">
                                @forelse($permissions->take(10) as $permission)
                                    <span class="permission-badge">
                                        {{ $permission }}
                                    </span>
                                @empty
                                    <span class="no-permissions">لا توجد صلاحيات محددة</span>
                                @endforelse
                                @if($permissions->count() > 10)
                                    <span class="permission-badge more-badge">
                                        +{{ $permissions->count() - 10 }} أخرى
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Profile Container Layout */
    .profile-container {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Profile Sidebar */
    .profile-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Avatar Card */
    .profile-avatar-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        text-align: center;
        box-shadow: var(--shadow);
    }

    .avatar-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1.25rem;
    }

    .profile-avatar-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--primary);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid var(--primary);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profile-avatar-placeholder span {
        font-size: 2.5rem;
        font-weight: 700;
        color: #fff;
    }

    .avatar-edit-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 36px;
        height: 36px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #fff;
        border: 3px solid #fff;
        transition: var(--transition-fast);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .avatar-edit-btn:hover {
        background: var(--primary-dark);
        transform: scale(1.1);
    }

    .profile-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 0.35rem 0;
    }

    .profile-email {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0 0 1rem 0;
    }

    .profile-roles {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        background: rgba(14, 165, 233, 0.1);
        color: var(--info);
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .profile-status {
        border-top: 1px solid var(--border-color);
        padding-top: 1rem;
    }

    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
    }

    .status-label {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .status-value {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge i {
        font-size: 0.6rem;
    }

    /* Profile Stats Card */
    .profile-stats-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.25rem;
        box-shadow: var(--shadow);
    }

    .profile-stats-card h4 {
        font-size: 0.85rem;
        color: var(--primary);
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    .profile-stat-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 0;
    }

    .profile-stat-item .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .stat-icon-primary {
        background: linear-gradient(135deg, rgba(9, 28, 42, 0.15), rgba(9, 28, 42, 0.05));
        color: var(--primary);
    }

    .stat-icon-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05));
        color: var(--success);
    }

    .stat-icon-info {
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(14, 165, 233, 0.05));
        color: var(--info);
    }

    .profile-stat-item .stat-info {
        display: flex;
        flex-direction: column;
    }

    .profile-stat-item .stat-label {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .profile-stat-item .stat-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-main);
    }

    /* Profile Content */
    .profile-content {
        min-width: 0;
    }

    /* Profile Tabs Navigation */
    .profile-tabs-nav {
        display: flex;
        gap: 0.25rem;
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 0.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
    }

    .profile-tab-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border: none;
        background: transparent;
        border-radius: var(--radius);
        cursor: pointer;
        transition: var(--transition-fast);
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 500;
        font-family: 'Cairo', sans-serif;
    }

    .profile-tab-btn:hover {
        background: var(--bg-main);
        color: var(--primary);
    }

    .profile-tab-btn.active {
        background: var(--primary);
        color: #fff;
    }

    .profile-tab-btn i {
        font-size: 1rem;
    }

    /* Profile Tab Content */
    .profile-tab-content {
        display: none;
    }

    .profile-tab-content.active {
        display: block;
    }

    /* Profile Section */
    .profile-section {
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
        background: linear-gradient(135deg, var(--warning), #f59e0b);
    }

    .section-icon.info-icon {
        background: linear-gradient(135deg, var(--info), #0ea5e9);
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

    /* Profile Form Grid */
    .profile-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-group-full {
        grid-column: span 2;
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

    /* Avatar Preview Notice */
    .avatar-preview-notice {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: var(--radius);
        margin-top: 1.5rem;
    }

    .notice-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--info), #0ea5e9);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .notice-content {
        flex: 1;
    }

    .notice-content h4 {
        font-size: 0.9rem;
        color: var(--primary);
        margin: 0 0 0.25rem 0;
    }

    .notice-content p {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin: 0;
    }

    /* Profile Section Actions */
    .profile-section-actions {
        display: flex;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
        margin-top: 1.5rem;
    }

    /* Password Input */
    .password-input-wrapper {
        position: relative;
    }

    .password-toggle-btn {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-muted);
        padding: 0;
        transition: var(--transition-fast);
    }

    .password-toggle-btn:hover {
        color: var(--primary);
    }

    /* Password Tips */
    .password-tips {
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
        margin-top: 1.5rem;
    }

    .password-tips h5 {
        font-size: 0.9rem;
        color: var(--warning);
        margin: 0 0 0.75rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .password-tips ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
    }

    .password-tips li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-main);
    }

    .password-tips li i {
        color: var(--success);
    }

    /* Two Factor Option */
    .two-factor-option {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
    }

    .two-factor-option .option-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(14, 165, 233, 0.05));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--info);
        flex-shrink: 0;
    }

    .two-factor-option .option-content {
        flex: 1;
    }

    .two-factor-option .option-content h4 {
        font-size: 0.95rem;
        color: var(--primary);
        margin: 0 0 0.35rem 0;
    }

    .two-factor-option .option-content p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    /* Account Info Grid */
    .account-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .account-info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
    }

    .account-info-item .info-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .account-info-item .info-icon.success-icon {
        background: linear-gradient(135deg, var(--success), #10b981);
    }

    .account-info-item .info-icon.warning-icon {
        background: linear-gradient(135deg, var(--warning), #f59e0b);
    }

    .account-info-item .info-icon.primary-icon {
        background: linear-gradient(135deg, var(--info), #0ea5e9);
    }

    .account-info-item .info-content {
        display: flex;
        flex-direction: column;
    }

    .account-info-item .info-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }

    .account-info-item .info-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .info-value.verified {
        color: var(--success);
    }

    .info-value.not-verified {
        color: var(--warning);
    }

    /* Permissions Section */
    .permissions-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .permissions-group h4 {
        font-size: 0.9rem;
        color: var(--primary);
        margin: 0 0 0.75rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .permissions-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .permission-badge {
        padding: 0.35rem 0.75rem;
        background: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        font-size: 0.8rem;
        color: var(--text-main);
    }

    .role-badge-large {
        background: rgba(14, 165, 233, 0.1);
        border-color: transparent;
        color: var(--info);
        font-weight: 600;
    }

    .more-badge {
        background: rgba(180, 83, 9, 0.1);
        border-color: transparent;
        color: var(--warning);
        font-weight: 600;
    }

    .no-permissions {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .profile-container {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            order: -1;
        }

        .profile-avatar-card {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            text-align: right;
        }

        .avatar-wrapper {
            margin-bottom: 0;
        }

        .profile-avatar-img,
        .profile-avatar-placeholder {
            width: 80px;
            height: 80px;
        }

        .profile-avatar-placeholder span {
            font-size: 1.8rem;
        }

        .profile-name {
            margin: 0;
        }

        .profile-roles {
            justify-content: flex-start;
        }

        .profile-status {
            border-top: none;
            border-right: 1px solid var(--border-color);
            padding-top: 0;
            padding-right: 1rem;
            display: flex;
            gap: 1.5rem;
        }

        .profile-stats-card {
            display: none;
        }

        .profile-tabs-nav {
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .profile-tab-btn {
            flex-shrink: 0;
        }

        .password-tips ul {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .profile-form-grid {
            grid-template-columns: 1fr;
        }

        .form-group-full {
            grid-column: span 1;
        }

        .section-title {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-avatar-card {
            flex-direction: column;
            text-align: center;
        }

        .profile-status {
            flex-direction: column;
            border-right: none;
            padding-right: 0;
            gap: 0.75rem;
        }

        .account-info-grid {
            grid-template-columns: 1fr;
        }

        .two-factor-option {
            flex-direction: column;
            text-align: center;
        }

        .profile-section-actions {
            flex-direction: column;
        }

        .profile-section-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush
