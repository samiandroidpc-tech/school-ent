<div x-data="{ showDeleteModal: false, gradeNameToDelete: '', showGuidance: false }">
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
            <h2>إدارة المراحل الدراسية</h2>
            <p class="text-muted">عرض وتعديل المراحل التعليمية في النظام</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            @can('grades.create')
            <a href="{{ route('grades.create') }}" class="btn"><i class="fas fa-plus"></i> إضافة مرحلة جديدة</a>
            @endcan
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-graduation-cap"></i> دليل إدارة المراحل الدراسية</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-sort-numeric-up"></i></div>
                    <h4>مستويات الصفوف</h4>
                    <p>يتم تنظيم الصفوف حسب المستوى الأكاديمي، مما يسهل عملية تدرج الطلاب وانتقالهم من مرحلة لأخرى.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-link"></i></div>
                    <h4>الربط الأكاديمي</h4>
                    <p>ترتبط كل مرحلة دراسية بمجموعة من المعايير والتقييمات التي تحدد أهلية الطالب للقبول أو الترفيع.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-chart-pie"></i></div>
                    <h4>توزيع الطلاب</h4>
                    <p>يمكنك مراقبة عدد الطلاب في كل صف دراسي لضمان توزيع عادل ومتوازن في جميع فروع المدارس.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>البحث السريع</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="اسم المرحلة الدراسية...">
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="$set('search', '')" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> إعادة تعيين</button>
            </div>
        </div>
    </div>

    <div class="tabs-container">
        <div class="tabs-content">
            <div class="tab-content active">
                @if($grades->count() == 0)
                    <div class="no-data text-center" style="padding: 3rem;">
                        <i class="fas fa-graduation-cap no-data-icon"></i>
                        <p class="text-muted">لا توجد أي مراحل دراسية</p>
                        @can('grades.create')
                        <a href="{{ route('grades.create') }}" class="btn btn-margin-top"><i class="fas fa-plus"></i> إضافة أول مرحلة</a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>اسم المرحلة الدراسية</th>
                                    <th>المستوى</th>
                                    <th>عدد الطلاب</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($grades as $grade)
                                <tr wire:key="grade-{{ $grade->id }}">
                                    <td><strong>#{{ $grade->id }}</strong></td>
                                    <td>{{ $grade->name }}</td>
                                    <td><span class="status-badge status-review">المستوى {{ $grade->level }}</span></td>
                                    <td><span class="status-badge status-waiting">{{ $grade->students()->count() }} طالب</span></td>
                                    <td class="text-center">
                                        <div class="table-actions">
                                            @can('grades.edit')
                                            <a href="{{ route('grades.edit', $grade->id) }}" class="btn-icon text-info" title="تعديل"><i class="fas fa-edit"></i></a>
                                            @endcan
                                            @can('grades.delete')
                                            <button class="btn-icon text-danger" title="حذف" @click="showDeleteModal = true; gradeNameToDelete = '{{ $grade->name }}'; $wire.confirmDelete({{ $grade->id }})"><i class="fas fa-trash-alt"></i></button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-wrapper">
                        {{ $grades->links('vendor.pagination.custom') }}
                    </div>
                @endif
            </div>
        </div>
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
                    هل أنت متأكد من حذف المرحلة التالية؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-graduation-cap"></i> <span x-text="gradeNameToDelete"></span>
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button class="btn btn-secondary" @click="showDeleteModal = false">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button class="btn btn-danger" wire:click="delete" @click="showDeleteModal = false">
                    <i class="fas fa-trash-alt"></i> نعم، احذف
                </button>
            </div>
        </div>
    </div>
</div>
