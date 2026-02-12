<div>
    <div class="page-header" style="margin-bottom: 1rem; padding-bottom: 0.5rem;">
        <div class="page-header-info">
            <div class="flex items-center gap-2">
                <a href="{{ url('/users/roles') }}" class="btn-icon text-muted" style="width: 32px; height: 32px;"><i class="fas fa-arrow-right"></i></a>
                <div>
                    <h2 style="font-size: 1.25rem; margin-bottom: 0;">تعديل صلاحيات الدور: <span class="text-primary">{{ $role->name }}</span></h2>
                    <p class="text-muted" style="font-size: 0.8rem; margin: 0;">قم بتحديد الصلاحيات المخصصة لهذا الدور عبر الأقسام المختلفة</p>
                </div>
            </div>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-sm btn-secondary" onclick="window.location.href='{{ url('/users/roles') }}'">إلغاء</button>
            <button class="btn btn-sm" wire:click="save">
                <i class="fas fa-save"></i> حفظ التغييرات
            </button>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-shield-alt"></i> إرشادات تخصيص الصلاحيات</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-check-double"></i></div>
                    <h4>تحديد سريع</h4>
                    <p>يمكنك استخدام زر "تحديد الكل" في رأس كل قسم لاختيار كافة صلاحيات هذا القسم بضغطة واحدة لتوفير الوقت.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-search-plus"></i></div>
                    <h4>دقة الاختيار</h4>
                    <p>راجع مسميات الصلاحيات البرمجية (المكتوبة بالخط الصغير) للتأكد من الوظيفة الدقيقة التي ستسمح بها للمستخدم.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-save"></i></div>
                    <h4>تأكيد الحفظ</h4>
                    <p>لا تنسَ الضغط على زر "حفظ التغييرات" في الأعلى بعد الانتهاء، وإلا فستفقد كافة التعديلات التي قمت بها عند مغادرة الصفحة.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="permissions-content" style="display: flex; flex-direction: column; gap: 1rem; width: 100%;">
        @foreach($allPermissions as $group => $permissions)
            @php $groupData = $this->getGroupLabel($group); @endphp
            <div id="group-{{ $group }}" class="info-section scroll-mt-8" style="margin-bottom: 0; border-radius: 12px; overflow: hidden; border: 1px solid #edf2f7;">
                    <div class="section-header flex items-center justify-between" style="padding: 0.75rem 1.25rem; background: #f8fafc; border-bottom: 1px solid #edf2f7;">
                        <div class="flex items-center gap-3">
                            <div class="p-1.5 rounded-lg bg-primary-light text-primary" style="font-size: 0.9rem;">
                                <i class="{{ $groupData['icon'] }}"></i>
                            </div>
                            <h3 style="margin: 0; font-size: 1rem; font-weight: 700;">{{ $groupData['label'] }}</h3>
                        </div>
                        <button type="button" 
                                wire:click="toggleGroup('{{ $group }}')"
                                class="btn btn-sm btn-secondary"
                                style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                            <i class="fas fa-check-double"></i> تحديد / إلغاء الكل
                        </button>
                    </div>
                    
                    <div style="padding: 0.75rem; background: #fff;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.5rem;">
                            @foreach($permissions as $permission)
                                <div class="permission-checkbox-card" 
                                     style="border: 1px solid #f1f5f9; padding: 0.5rem 0.75rem; border-radius: 6px; transition: all 0.2s; background: #fdfdfd;">
                                    <label class="flex items-center gap-2 cursor-pointer mb-0">
                                        <input type="checkbox" 
                                               wire:model="selectedPermissions" 
                                               value="{{ $permission->name }}" 
                                               style="width: 1rem; height: 1rem; border-radius: 4px;">
                                        <div style="overflow: hidden;">
                                            <span style="display: block; font-weight: 600; color: #334155; font-size: 0.8rem; line-height: 1.2; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;" title="{{ $permission->label }}">{{ $permission->label }}</span>
                                            <span style="display: block; font-size: 0.6rem; color: #94a3b8; font-family: monospace; margin-top: 0; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;" title="{{ $permission->name }}">{{ $permission->name }}</span>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
    </div>

    <style>
        .permissions-sidebar nav a:hover {
            background-color: #f1f5f9;
            color: var(--primary-color) !important;
        }
        .permission-checkbox-card:hover {
            border-color: var(--primary-color) !important;
            background-color: #f8fafc !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .scroll-mt-8 {
            scroll-margin-top: 2rem;
        }
        .sticky-top {
            position: sticky;
            top: 2rem;
        }
    </style>
</div>
