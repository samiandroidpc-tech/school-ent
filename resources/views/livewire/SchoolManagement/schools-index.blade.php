<div x-data="{ showGuidance: false }">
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

    <div class="page-header">
        <div class="page-header-info">
            <h2>إدارة الفروع المدرسية</h2>
            <p class="text-muted">التحكم في بيانات المدارس والفروع التابعة</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            @can('reports.export')
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" onclick="this.nextElementSibling.classList.toggle('show')">
                    <i class="fas fa-file-export"></i> تصدير واستيراد <i class="fas fa-chevron-down fs-xs"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ url('/schools/export?' . http_build_query(['search' => $search, 'governorate' => $governorate, 'type' => $type])) }}" class="dropdown-item">
                        <i class="fas fa-file-excel text-success ml-2"></i> تصدير إلى Excel
                    </a>
                    @can('schools.create')
                    <div class="dropdown-divider"></div>
                    <form action="{{ url('/schools/import') }}" method="POST" enctype="multipart/form-data" class="import-form">
                        @csrf
                        <label class="import-label">استيراد من Excel</label>
                        <input type="file" name="file" required class="import-input">
                        <button type="submit" class="btn btn-sm w-full">
                            <i class="fas fa-file-import"></i> بدء الاستيراد
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
            @endcan
            @can('schools.create')
            <a href="{{ url('/schools/create') }}" class="btn"><i class="fas fa-plus"></i> إضافة فرع جديد</a>
            @endcan
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-info-circle"></i> إرشادات إدارة الفروع</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-plus-circle"></i></div>
                    <h4>إضافة الفروع</h4>
                    <p>يمكنك إضافة فروع جديدة للمدرسة مع تحديد المحافظة والعنوان ونوع التعليم المتاح في هذا الفرع.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-filter"></i></div>
                    <h4>البحث والفلترة</h4>
                    <p>استخدم أدوات البحث السريع للوصول إلى فرع معين، أو قم بالفلترة حسب المحافظة أو المرحلة التعليمية.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-users"></i></div>
                    <h4>الإحصائيات</h4>
                    <p>يعرض الجدول عدد الطلاب المسجلين في كل فرع، مما يساعدك في متابعة الكثافة الطلابية وتوزيع الموارد.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>البحث السريع</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="اسم الفرع، المدينة، أو الكود...">
            </div>
            <div class="filter-group">
                <label>المحافظة</label>
                <input type="text" wire:model.live.debounce.300ms="governorate" placeholder="أدخل اسم المحافظة">
            </div>
            <div class="filter-group">
                <label>المرحلة</label>
                <select wire:model.live="type">
                    <option value="all_grades">جميع المراحل</option>
                    <option value="all">مجمع</option>
                    <option value="kindergarten">رياض أطفال</option>
                    <option value="primary">ابتدائي</option>
                    <option value="secondary">إعدادي</option>
                    <option value="high">ثانوي</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="resetFilters" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> إعادة تعيين</button>
            </div>
        </div>
    </div>

    <div class="tabs-container">
        <div class="tabs-content">
            <div class="tab-content active">
                @if($schools->count() == 0)
                    <div class="no-data text-center" style="padding: 3rem;">
                        <i class="fas fa-school no-data-icon"></i>
                        <p class="text-muted">لا توجد أي فروع مدرسية</p>
                        @can('schools.create')
                        <a href="{{ url('/schools/create') }}" class="btn btn-margin-top"><i class="fas fa-plus"></i> إضافة أول فرع</a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>اسم الفرع</th>
                                    <th>المحافظة</th>
                                    <th>العنوان</th>
                                    <th>المرحلة</th>
                                    <th>الحالة</th>
                                    <th>عدد الطلاب</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schools as $school)
                                <tr wire:key="school-{{ $school->id }}">
                                    <td><strong>#SCH-{{ $school->id }}</strong></td>
                                    <td>{{ $school->name }}</td>
                                    <td>{{ $school->governorate ?: 'غير محدد' }}</td>
                                    <td>{{ $school->address }}</td>
                                    <td>
                                        <span class="status-badge status-review">
                                            {{ match($school->type) {
                                                'primary' => 'ابتدائي',
                                                'secondary' => 'إعدادي',
                                                'high' => 'ثانوي',
                                                'all' => 'مجمع',
                                                'kindergarten' => 'رياض أطفال',
                                                default => 'غير محدد',
                                            } }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $school->status === 'Active' ? 'status-accepted' : 'status-rejected' }}">
                                            {{ $school->status === 'Active' ? 'نشط' : 'غير نشط' }}
                                        </span>
                                    </td>
                                    <td><span class="status-badge status-waiting">{{ $school->students()->count() }} طالب</span></td>
                                    <td class="text-center">
                                        <div class="table-actions">
                                            @can('schools.edit')
                                            <button wire:click="edit({{ $school->id }})" class="btn-icon text-info" title="تعديل"><i class="fas fa-edit"></i></button>
                                            @endcan
                                            @can('schools.delete')
                                            <button wire:click="confirmDelete({{ $school->id }})"
                                                    class="btn-icon text-danger"
                                                    title="حذف">
                                                <i class="fas fa-trash-alt"></i>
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
                        {{ $schools->links('vendor.pagination.custom') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($isOpen)
    <div class="modal-overlay show">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> تعديل بيانات الفرع</h3>
                <button type="button" wire:click="closeModal" class="modal-close">&times;</button>
            </div>
            
            <div class="modal-body">
                <form wire:submit.prevent="update">
                    <div class="form-grid">
                        <div class="form-group" style="grid-column: span 2;">
                            <label>اسم الفرع</label>
                            <input type="text" wire:model="name" class="form-control" required>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label>العنوان</label>
                            <textarea wire:model="address" class="form-control" rows="2" required></textarea>
                            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المحافظة</label>
                            <input type="text" wire:model="school_governorate" class="form-control">
                            @error('school_governorate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المرحلة</label>
                            <select wire:model="school_type" class="form-control">
                                <option value="all">مجمع</option>
                                <option value="kindergarten">رياض أطفال</option>
                                <option value="primary">ابتدائي</option>
                                <option value="secondary">إعدادي</option>
                                <option value="high">ثانوي</option>
                            </select>
                            @error('school_type') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>الحالة</label>
                            <select wire:model="status" class="form-control">
                                <option value="Active">نشط</option>
                                <option value="Inactive">غير نشط</option>
                            </select>
                            @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-actions modal-form-actions">
                        <button type="button" wire:click="closeModal" class="btn btn-secondary">إلغاء</button>
                        <button type="submit" class="btn">
                            <span wire:loading.remove wire:target="update">حفظ التغييرات</span>
                            <span wire:loading wire:target="update"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if($isDeleteOpen)
    <div class="modal-overlay show" x-show="{{ $isDeleteOpen }}" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="$wire.closeDeleteModal">
        <div class="modal-content" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" @click.stop>
            <div class="modal-header">
                <h3>
                    <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                    تأكيد الحذف
                </h3>
                <button type="button" wire:click="closeDeleteModal" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1rem;">
                    هل أنت متأكد من حذف الفرع التالي؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-school"></i> {{ $deleteSchoolName }}
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button type="button" wire:click="closeDeleteModal" class="btn btn-secondary">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button type="button" wire:click="delete" class="btn btn-danger">
                    <span wire:loading.remove wire:target="delete"><i class="fas fa-trash-alt"></i> نعم، احذف</span>
                    <span wire:loading wire:target="delete"><i class="fas fa-spinner fa-spin"></i> جاري الحذف...</span>
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
