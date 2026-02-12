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

    <div class="page-header">
        <div class="page-header-info">
            <h2><i class="fas fa-user-edit"></i> تعديل المستخدم: {{ $user->name }}</h2>
            <p class="text-muted">تعديل بيانات المستخدم وصلاحياته</p>
        </div>
        <div class="page-header-actions">
            <a href="/users" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <form wire:submit.prevent="save" class="form-container">
        @csrf
        <div class="form-grid">
            <div class="form-section">
                <h3 class="form-section-title">المعلومات الأساسية</h3>

                <div class="form-group">
                    <label class="form-label">اسم المستخدم الكامل *</label>
                    <input type="text" wire:model="name" class="form-control" required>
                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">اسم الدخول *</label>
                    <input type="text" wire:model="username" class="form-control" required>
                    @error('username') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني *</label>
                    <input type="email" wire:model="email" class="form-control" required>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">كلمة المرور (اتركها فارغة لعدم التغيير)</h3>

                <div class="form-group">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" wire:model="password" class="form-control">
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">تأكيد كلمة المرور الجديدة</label>
                    <input type="password" wire:model="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">الأدوار والحالة</h3>

                <div class="form-group">
                    <label class="form-label">الحالة</label>
                    <select wire:model="status" class="form-control">
                        <option value="Active" {{ $status == 'Active' ? 'selected' : '' }}>نشط</option>
                        <option value="Inactive" {{ $status == 'Inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">الأدوار والوظائف</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; background: #f8f9fa; padding: 1rem; border-radius: 8px;">
                        @foreach($roles as $role)
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; background: white; border-radius: 4px; border: 1px solid #eee;">
                                <input type="checkbox" 
                                       wire:model="selectedRoles" 
                                       value="{{ $role->name }}"
                                       style="width: 18px; height: 18px;">
                                <span style="font-weight: 500;">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedRoles') <span class="text-danger small">{{ $message }}</span> @enderror
                    <p class="text-muted small mt-2">اختر الأدوار التي سيتم منحها لهذا المستخدم للتحكم في صلاحياته.</p>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-lg">
                <i class="fas fa-save"></i> حفظ التغييرات
            </button>
            <a href="/users" class="btn btn-secondary btn-lg">إلغاء</a>
        </div>
    </form>
</div>
