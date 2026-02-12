<div x-data="{ showDeleteModal: false, studentNameToDelete: '', showGuidance: false }">
    <div class="page-header">
        <div class="page-header-info">
            <h2>قائمة الطلاب المقبولين (تم تحصيل الرسوم)</h2>
            <p class="text-muted">عرض بيانات الطلاب الذين تم قبولهم وتم تحصيل الرسوم منهم</p>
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
                    <a href="{{ url('/students/submissions/export?' . http_build_query(['status' => 'accepted', 'payment_status' => 'paid', 'search' => $search, 'school_id' => $school_id, 'grade_id' => $grade_id, 'from_date' => $fromDate, 'to_date' => $toDate])) }}" class="dropdown-item">
                        <i class="fas fa-file-excel text-success ml-2"></i> تصدير إلى Excel
                    </a>
                    @can('submissions.create')
                    <div class="dropdown-divider"></div>
                    <form action="{{ url('/students/submissions/import') }}" method="POST" enctype="multipart/form-data" class="import-form">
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
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-user-graduate"></i> إدارة شؤون الطلاب المقبولين</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-check-double"></i></div>
                    <h4>الطلاب المقبولين</h4>
                    <p>تظهر هذه القائمة فقط الطلاب الذين حصلوا على حالة "مقبول" وتم التأشير على "تم تحصيل الرسوم" في ملفهم.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-file-download"></i></div>
                    <h4>التصدير والمتابعة</h4>
                    <p>يمكنك تصدير هذه القائمة النهائية لملفات Excel لاستخدامها في توزيع الفصول أو كشوف الحضور الرسمية.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-edit"></i></div>
                    <h4>تحديث البيانات</h4>
                    <p>يمكنك عرض تفاصيل كل طالب لمراجعة سجل المقابلات، ملاحظات المراجعة، والبيانات الشخصية الكاملة.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>البحث السريع</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="اسم الطالب، رقم الهوية، أو الكود...">
            </div>
            <div class="filter-group">
                <label>الفرع</label>
                <select wire:model.live="school_id">
                    <option value="">جميع الفروع</option>
                    @foreach($this->schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>الصف الدراسي</label>
                <select wire:model.live="grade_id">
                    <option value="">جميع الصفوف</option>
                    @foreach($this->grades as $grade)
                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>من تاريخ</label>
                <input type="date" wire:model.live="fromDate">
            </div>
            <div class="filter-group">
                <label>إلى تاريخ</label>
                <input type="date" wire:model.live="toDate">
            </div>
            <div class="filter-group">
                <label>الترتيب حسب</label>
                <select wire:model.live="sortField">
                    <option value="student_name">اسم الطالب</option>
                    <option value="id">رقم التعريف</option>
                    <option value="national_id">الرقم القومي</option>
                    <option value="updated_at">تاريخ الانضمام</option>
                </select>
            </div>
            <div class="filter-group">
                <label>الاتجاه</label>
                <select wire:model.live="sortDirection">
                    <option value="asc">تصاعدي</option>
                    <option value="desc">تنازلي</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="resetFilters" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> إعادة تعيين</button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        @if($students->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th class="cursor-pointer" wire:click="sortBy('id')">
                            ID
                            @if($sortField === 'id') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                        </th>
                        <th class="cursor-pointer" wire:click="sortBy('student_name')">
                            اسم الطالب
                            @if($sortField === 'student_name') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                        </th>
                        <th class="cursor-pointer" wire:click="sortBy('national_id')">
                            الرقم القومي
                            @if($sortField === 'national_id') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                        </th>
                        <th>الفرع</th>
                        <th>الصف</th>
                        <th class="cursor-pointer" wire:click="sortBy('updated_at')">
                            تاريخ الانضمام
                            @if($sortField === 'updated_at') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                        </th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr wire:key="student-{{ $student->id }}">
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->student_name }}</td>
                        <td>{{ $student->national_id }}</td>
                        <td>{{ $student->school->name }}</td>
                        <td>{{ $student->grade->name }}</td>
                        <td>{{ $student->updated_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ url('/students/submissions/' . $student->id . '/review') }}" class="btn btn-sm"><i class="fas fa-eye"></i> عرض</a>
                            @can('students.delete')
                            <button class="btn btn-sm btn-danger" @click="showDeleteModal = true; studentNameToDelete = '{{ $student->student_name }}'; $wire.confirmDeleteStudent({{ $student->id }})"><i class="fas fa-trash-alt"></i> حذف</button>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination-wrapper">
                {{ $students->links('vendor.pagination.custom') }}
            </div>
        @else
            <div class="no-data text-center p-6">
                <i class="fas fa-user-graduate"></i>
                <p style="color: var(--text-muted);">لا يوجد طلاب مقبولين حالياً</p>
            </div>
        @endif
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
                    هل أنت متأكد من حذف الطالب التالي؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-user-graduate"></i> <span x-text="studentNameToDelete"></span>
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button class="btn btn-secondary" @click="showDeleteModal = false">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button class="btn btn-danger" wire:click="deleteStudent" @click="showDeleteModal = false">
                    <i class="fas fa-trash-alt"></i> نعم، احذف
                </button>
            </div>
        </div>
    </div>
</div>
