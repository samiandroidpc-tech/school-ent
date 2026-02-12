<div x-data="{ showDeleteModal: false, userNameToDelete: '', showGuidance: false }">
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
            <h2>إدارة المستخدمين</h2>
            <p class="text-muted">إدارة حسابات الموظفين والمديرين والتحكم في صلاحيات دخولهم للنظام</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            @can('users.create')
            <a href="/users/create" class="btn">
                <i class="fas fa-user-plus"></i> إضافة مستخدم جديد
            </a>
            @endcan
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-user-shield"></i> ميثاق إدارة أمن المستخدمين</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-lock"></i></div>
                    <h4>توزيع الصلاحيات</h4>
                    <p>احرص على إعطاء كل موظف الصلاحيات التي يحتاجها فقط لأداء عمله، لتقليل مخاطر الوصول غير المصرح به للبيانات الحساسة.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-check"></i></div>
                    <h4>تفعيل الحسابات</h4>
                    <p>يُنصح بتعطيل حسابات الموظفين الذين غادروا العمل بدلاً من حذفهم نهائياً للحفاظ على سلامة سجلات العمليات التاريخية.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-id-badge"></i></div>
                    <h4>أدوار النظام</h4>
                    <p>الأدوار (Roles) هي الطريقة المثلى لإدارة مجموعات المستخدمين؛ تغيير صلاحيات الدور سيطبق تلقائياً على كافة المنضمين له.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>البحث السريع</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="اسم المستخدم، البريد، أو اسم الدخول...">
            </div>
            <div class="filter-group">
                <label>دور المستخدم</label>
                <select wire:model="role">
                    <option value="">جميع الأدوار</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="$set('search', '')" class="btn btn-secondary"><i class="fas fa-sync-alt"></i></button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>ID</th>
                    <th>اسم الدخول</th>
                    <th>اسم المستخدم</th>
                    <th>بريد المستخدم</th>
                    <th>الدور</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr wire:key="user-{{ $user->id }}">
                    <td>
                        @if($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists('avatars/' . $user->avatar))
                            <img src="{{ asset('storage/avatars/' . $user->avatar) }}" alt="{{ $user->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                    </td>
                    <td><strong>#{{ $user->id }}</strong></td>
                    <td>{{ $user->username ?? 'غير محدد' }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->roles && $user->roles->count() > 0)
                            @foreach($user->roles as $role)
                                <span class="status-badge status-review">{{ $role->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">لا يوجد دور</span>
                        @endif
                    </td>
                    <td>
                        @if(strtolower($user->status) == 'active')
                            <span class="status-badge status-accepted">نشط</span>
                        @else
                            <span class="status-badge status-rejected">غير نشط</span>
                        @endif
                    </td>
                    <td>
                        <div class="table-actions">
                            @can('users.edit')
                            <a href="/users/{{ $user->id }}/edit" class="btn-icon text-info" title="تعديل"><i class="fas fa-edit"></i></a>
                            @endcan
                            @if($user->id !== auth()->id())
                                @can('users.delete')
                                <button class="btn-icon text-danger" title="حذف" @click="showDeleteModal = true; userNameToDelete = '{{ $user->name }}'; $wire.confirmDelete({{ $user->id }})"><i class="fas fa-trash-alt"></i></button>
                                @endcan
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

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
                    هل أنت متأكد من حذف المستخدم التالي؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-user"></i> <span x-text="userNameToDelete"></span>
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button class="btn btn-secondary" @click="showDeleteModal = false">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button class="btn btn-danger" wire:click="deleteUser" @click="showDeleteModal = false">
                    <i class="fas fa-trash-alt"></i> نعم، احذف
                </button>
            </div>
        </div>
    </div>
</div>
