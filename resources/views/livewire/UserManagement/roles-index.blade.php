<div x-data="{ showDeleteModal: false, roleNameToDelete: '', showGuidance: false }">
    <div class="page-header">
        <div class="page-header-info">
            <h2>إدارة الصلاحيات والأدوار</h2>
            <p class="text-muted">تعريف الأدوار الوظيفية وتحديد صلاحيات الوصول لكل دور في النظام</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            @can('roles.create')
            <button class="btn" wire:click="createRole">
                <i class="fas fa-plus"></i> إضافة دور جديد
            </button>
            @endcan
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-user-lock"></i> دليل هيكلة الصلاحيات</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-id-card-alt"></i></div>
                    <h4>الأدوار الوظيفية</h4>
                    <p>استخدم الأدوار لتجميع الموظفين ذوي المهام المتشابهة (مثل "المحاسبين") بدلاً من تخصيص صلاحيات لكل فرد على حدة.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-key"></i></div>
                    <h4>مبدأ الحد الأدنى</h4>
                    <p>يُنصح دائماً بمنح أقل قدر ممكن من الصلاحيات الكافية لأداء العمل، لضمان أعلى مستوى من أمان البيانات.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-history"></i></div>
                    <h4>التحديث الفوري</h4>
                    <p>أي تغيير في صلاحيات الدور يتم تطبيقه لحظياً على كافة المستخدمين المسند إليهم هذا الدور في جميع أقسام النظام.</p>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="info-section">
        <div class="section-header">
            <i class="fas fa-shield-alt"></i>
            <h3>الأدوار الحالية</h3>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="w-80">الترتيب</th>
                        <th>اسم الدور</th>
                        <th>عدد الصلاحيات</th>
                        <th>عدد المستخدمين</th>
                        <th class="w-120">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td><span class="status-badge status-waiting">{{ $role->order }}</span></td>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td><span class="status-badge status-review">{{ $role->permissions_count }} صلاحية</span></td>
                            <td><span class="status-badge status-waiting">{{ $role->users_count }} مستخدم</span></td>
                            <td>
                                <div class="table-actions">
                                    @can('roles.edit')
                                    <a href="{{ route('roles.permissions', $role->id) }}" class="btn btn-sm" title="تعديل الصلاحيات">
                                        <i class="fas fa-user-shield"></i>
                                    </a>
                                    @endcan
                                    @can('roles.edit')
                                    <button class="btn btn-secondary btn-sm" title="تعديل" wire:click="editRole({{ $role->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endcan
                                    @can('roles.delete')
                                    <button class="btn btn-danger btn-sm" title="حذف" @click="showDeleteModal = true; roleNameToDelete = '{{ $role->name }}'; $wire.confirmDeleteRole({{ $role->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="pagination-wrapper">
            {{ $roles->links() }}
        </div>
    </div>

    {{-- Role Modal --}}
    @if($showRoleModal)
    <div class="modal-overlay show">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{ $isEditMode ? 'تعديل دور' : 'إضافة دور جديد' }}</h3>
                <button class="modal-close" wire:click="$set('showRoleModal', false)">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label>اسم الدور</label>
                    <input type="text" wire:model="name" class="form-control" placeholder="أدخل اسم الدور...">
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>رقم الترتيب</label>
                    <input type="number" wire:model="order" class="form-control" placeholder="0">
                    <p class="text-muted small">الأرقام الأقل تظهر أولاً في القوائم.</p>
                    @error('order') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                <div class="modal-form-actions">
                    <button class="btn" wire:click="saveRole">حفظ</button>
                    <button class="btn btn-secondary" wire:click="$set('showRoleModal', false)">إلغاء</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" :class="{ 'show': showDeleteModal }" x-show="showDeleteModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="showDeleteModal = false">
        <div class="modal-content" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" @click.stop>
            <div class="modal-header">
                <h3>
                    <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                    تأكيد الحذف
                </h3>
                <button class="modal-close" @click="showDeleteModal = false">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1rem;">
                    هل أنت متأكد من حذف الدور التالي؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-shield-alt"></i> <span x-text="roleNameToDelete"></span>
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button class="btn btn-secondary" @click="showDeleteModal = false">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button class="btn btn-danger" wire:click="deleteRole" @click="showDeleteModal = false">
                    <i class="fas fa-trash"></i> نعم، احذف
                </button>
            </div>
        </div>
    </div>
</div>
