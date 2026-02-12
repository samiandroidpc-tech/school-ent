<div x-data="{ showDeleteModal: false, submissionNameToDelete: '', showGuidance: false }">
    <div class="page-header">
        <div class="page-header-info">
            <h2>طلبات انضمام طلبة للمدارس</h2>
            <p class="text-muted">متابعة ومعالجة طلبات الطلاب الجدد</p>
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
                    <a href="{{ url('/students/submissions/export?' . http_build_query(['status' => $status, 'search' => $search, 'school_id' => $school_id, 'grade_id' => $grade_id, 'submission_stage' => $submission_stage, 'from_date' => $fromDate, 'to_date' => $toDate])) }}" class="dropdown-item">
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
            @can('submissions.create')
            <a href="{{ url('/students/submissions/create') }}" class="btn"><i class="fas fa-plus"></i> تقديم طلب جديد</a>
            @endcan
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-tasks"></i> دورة عمل طلبات الالتحاق</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-clock"></i></div>
                    <h4>قائمة الانتظار والمقابلة</h4>
                    <p>تبدأ الطلبات في "الانتظار"، ثم يتم تحديد مواعيد "المقابلة" لتقييم الطالب وولي الأمر أكاديمياً وسلوكياً.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-clipboard-check"></i></div>
                    <h4>المراجعة والاعتماد</h4>
                    <p>بعد المقابلات، يتم "مراجعة" التقييمات بواسطة اللجنة المختصة قبل رفعها لـ "الاعتماد" النهائي من الإدارة.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-check"></i></div>
                    <h4>القبول والتحصيل</h4>
                    <p>بمجرد "القبول"، يمكن البدء في إجراءات تحصيل الرسوم وتسجيل الطالب رسمياً في قوائم الفصول.</p>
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
                <label>الفرع الأكاديمي</label>
                <select wire:model.live="school_id">
                    <option value="">جميع الفروع</option>
                    @foreach($this->schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>المرحلة الدراسية</label>
                <select wire:model.live="grade_id">
                    <option value="">جميع المراحل</option>
                    @foreach($this->grades as $grade)
                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>مرحلة التقديم</label>
                <select wire:model.live="submission_stage">
                    <option value="">جميع المراحل</option>
                    <option value="stage_1">مرحلة أولى</option>
                    <option value="stage_2">مرحلة ثانية</option>
                    <option value="stage_3">مرحلة ثالثة</option>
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
                    <option value="created_at">تاريخ التقديم</option>
                    <option value="student_name">اسم الطالب</option>
                    <option value="birth_date">سن الطالب (تاريخ الميلاد)</option>
                    <option value="student_interview_result">نتيجة مقابلة الطالب</option>
                </select>
            </div>
            <div class="filter-group">
                <label>الاتجاه</label>
                <select wire:model.live="sortDirection">
                    <option value="desc">تنازلي</option>
                    <option value="asc">تصاعدي</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="resetFilters" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> إعادة تعيين</button>
            </div>
        </div>
    </div>

    <div class="tabs-container">
        <div class="tabs-header">
            @foreach(['waiting' => 'قائمة الانتظار', 're-interview' => 'اعادة المقابلة', 'interview' => 'المقابلة', 'review' => 'المراجعة', 'accreditation' => 'الاعتماد', 'accepted' => 'المقبولين', 'rejected' => 'استنفاذ المحاولات'] as $key => $label)
                @can('submissions.tabs.' . $key)
                    @php 
                        $count = $counts[$key] ?? 0; 
                        $isActive = $status == $key;
                    @endphp
                    <button type="button" class="tab-btn {{ $isActive ? 'active' : '' }}" wire:click="setStatus('{{ $key }}')">
                        <span class="tab-badge">{{ $count }}</span> {{ $label }}
                    </button>
                @endcan
            @endforeach
        </div>

        @if($status === 'accepted')
        <div class="sub-tabs">
            <button type="button" class="btn btn-sm {{ $payment_status === '' ? 'btn-primary' : 'btn-secondary' }}" wire:click="$set('payment_status', '')">الكل</button>
            <button type="button" class="btn btn-sm {{ $payment_status === 'paid' ? 'btn-primary' : 'btn-secondary' }}" wire:click="$set('payment_status', 'paid')">تم تحصيل الرسوم</button>
            <button type="button" class="btn btn-sm {{ $payment_status === 'pending' ? 'btn-primary' : 'btn-secondary' }}" wire:click="$set('payment_status', 'pending')">لم يتم التحصيل</button>
        </div>
        @endif

        <div class="tabs-content">
            <div class="tab-content active">
                @if($submissions->count() > 0)
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th class="cursor-pointer" wire:click="sortBy('id')">
                                        رقم الطلب
                                        @if($sortField === 'id') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    <th class="cursor-pointer" wire:click="sortBy('student_name')">
                                        الطالب
                                        @if($sortField === 'student_name') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    <th>الصف الدراسي</th>
                                    <th>مرحلة التقديم</th>
                                    <th class="cursor-pointer" wire:click="sortBy('created_at')">
                                        تاريخ التقديم
                                        @if($sortField === 'created_at') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    <th>الفرع</th>
                                    <th class="cursor-pointer" wire:click="sortBy('birth_date')">
                                        سن الطالب
                                        @if($sortField === 'birth_date') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    <th class="cursor-pointer" wire:click="sortBy('student_interview_result')">
                                        درجة مقابلة الطالب
                                        @if($sortField === 'student_interview_result') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    <th class="cursor-pointer" wire:click="sortBy('father_interview_result')">
                                        درجة مقابلة الأب
                                        @if($sortField === 'father_interview_result') <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i> @endif
                                    </th>
                                    @if($status === 'accepted')
                                    <th>تحصيل الرسوم</th>
                                    @endif
                                    <th>تحديث الحالة</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                <tr wire:key="submission-{{ $submission->id }}">
                                    <td data-label="رقم الطلب"><strong>#ADM-{{ 2400 + $submission->id }}</strong></td>
                                    <td data-label="الطالب">{{ $submission->student_name }}</td>
                                    <td data-label="الصف الدراسي">{{ $submission->grade->name }}</td>
                                    <td data-label="مرحلة التقديم">
                                        <span class="status-badge {{ $submission->submission_stage == 'stage_1' ? 'status-review' : ($submission->submission_stage == 'stage_2' ? 'status-interview' : 'status-waiting') }}">
                                            {{ $submission->submission_stage_label }}
                                        </span>
                                    </td>
                                    <td data-label="تاريخ التقديم">{{ $submission->created_at->format('Y-m-d') }}</td>
                                    <td data-label="الفرع">{{ $submission->school->name }}</td>
                                    <td data-label="سن الطالب">{{ $submission->age_text }}</td>
                                    <td data-label="درجة مقابلة الطالب">{{ $submission->student_interview_result ?: '-' }}</td>
                                    <td data-label="درجة مقابلة الأب">{{ $submission->father_interview_result ?: '-' }}</td>
                                    @if($status === 'accepted')
                                    <td data-label="تحصيل الرسوم">
                                        @can('submissions.edit')
                                        <button wire:click="togglePaymentStatus({{ $submission->id }})" class="status-badge {{ $submission->payment_status_badge_class }} payment-badge-btn">
                                            {{ $submission->payment_status_label }}
                                        </button>
                                        @else
                                        <span class="status-badge {{ $submission->payment_status_badge_class }}">
                                            {{ $submission->payment_status_label }}
                                        </span>
                                        @endcan
                                    </td>
                                    @endif
                                    <td data-label="تحديث الحالة">
                                        <select wire:change="updateStatus({{ $submission->id }}, $event.target.value)" class="status-select status-select-fixed">
                                            @foreach(['waiting' => 'قائمة الانتظار', 're-interview' => 'اعادة المقابلة', 'interview' => 'المقابلة', 'review' => 'المراجعة', 'accreditation' => 'الاعتماد', 'accepted' => 'المقبولين', 'rejected' => 'استنفاذ المحاولات'] as $key => $label)
                                                @if(auth()->user()->can('submissions.move.' . $key) || $submission->status == $key)
                                                    <option value="{{ $key }}" {{ $submission->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="text-center" data-label="الإجراءات">
                                        <div class="table-actions">
                                            <button wire:click="openReview({{ $submission->id }})" class="btn-icon text-info" title="مراجعة سريعة"><i class="fas fa-eye"></i></button>
                                            <a href="{{ url('/students/submissions/' . $submission->id . '/review?return_status=' . $status) }}" class="btn-icon text-primary" title="تفاصيل كاملة"><i class="fas fa-arrow-left"></i></a>
                                            @can('submissions.delete')
                                            <button class="btn-icon text-danger" title="{{ $submission->notes ?: 'لا توجد ملاحظات' }}" @click="showDeleteModal = true; submissionNameToDelete = '{{ $submission->student_name }}'; $wire.confirmDeleteSubmission({{ $submission->id }})"><i class="fas fa-trash-alt"></i></button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="no-data text-center">
                        <i class="fas fa-folder-open"></i>
                        <p>لا توجد طلبات في هذه الفئة</p>
                    </div>
                @endif

                {{-- Pagination --}}
                <div class="pagination-wrapper">
                    {{ $submissions->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    </div>

    @if($isReviewOpen)
    <div class="modal-overlay show">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h3><i class="fas fa-search"></i> مراجعة طلب: {{ $selectedSubmission['student_name'] }}</h3>
                <button type="button" wire:click="closeReview" class="modal-close">&times;</button>
            </div>

            <div class="modal-body">
                <div class="info-grid-simple mb-6">
                    <div>
                        <h4 class="info-box-header">بيانات الطالب</h4>
                        <div class="info-item">
                            <span class="info-label">الاسم بالكامل</span>
                            <span class="info-value"><strong>{{ $selectedSubmission['student_name'] }}</strong></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">الرقم القومي</span>
                            <span class="info-value">{{ $selectedSubmission['national_id'] }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">سن الطالب</span>
                            <span class="info-value text-primary"><strong>{{ $selectedSubmission['age_text'] }}</strong></span>
                        </div>
                    </div>
                    <div>
                        <h4 class="info-box-header">التفاصيل الأكاديمية</h4>
                        <div class="info-item">
                            <span class="info-label">المدرسة</span>
                            <span class="info-value">{{ $selectedSubmission['school_name'] }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">الصف الدراسي</span>
                            <span class="info-value">{{ $selectedSubmission['grade_name'] }}</span>
                        </div>
                    </div>
                </div>

                @can('submissions.edit')
                @if(session('error'))
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
                <form wire:submit.prevent="saveReview">
                    <div class="form-grid bg-main-light p-4 rounded-8">
                        <div class="form-group">
                            <label>حالة الطلب</label>
                            <select wire:model="newStatus" class="form-control">
                                @foreach(['waiting' => 'قائمة الانتظار', 're-interview' => 'اعادة المقابلة', 'interview' => 'المقابلة', 'review' => 'المراجعة', 'accreditation' => 'الاعتماد', 'accepted' => 'المقبولين', 'rejected' => 'استنفاذ المحاولات'] as $key => $label)
                                    @if(auth()->user()->can('submissions.move.' . $key) || $newStatus == $key)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>مرحلة التقديم</label>
                            <select wire:model="newSubmissionStage" class="form-control">
                                <option value="stage_1">مرحلة أولى</option>
                                <option value="stage_2">مرحلة ثانية</option>
                                <option value="stage_3">مرحلة ثالثة</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>درجة مقابلة الطالب</label>
                            <input type="number" wire:model="studentInterviewResult" class="form-control" min="0" max="100">
                        </div>
                        <div class="form-group">
                            <label>درجة مقابلة الأب</label>
                            <input type="number" wire:model="fatherInterviewResult" class="form-control" min="0" max="100">
                        </div>
                        <div class="form-group span-2">
                            <label>ملاحظات</label>
                            <textarea wire:model="newNotes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="form-actions modal-form-actions" style="margin-top: 1.5rem;">
                        <button type="button" wire:click="closeReview" class="btn btn-secondary">إلغاء</button>
                        <button type="submit" class="btn">
                            <span wire:loading.remove wire:target="saveReview">حفظ التعديلات</span>
                            <span wire:loading wire:target="saveReview"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> لا تملك صلاحية تعديل بيانات الطلب. يمكنك فقط عرض البيانات.
                </div>
                <div class="form-actions modal-form-actions" style="margin-top: 1.5rem;">
                    <button type="button" wire:click="closeReview" class="btn btn-secondary">إغلاق</button>
                </div>
                @endcan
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
                    هل أنت متأكد من حذف الطلب التالي؟
                </p>
                <p style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    <i class="fas fa-user-graduate"></i> <span x-text="submissionNameToDelete"></span>
                </p>
                <p style="font-size: 0.85rem; color: var(--danger); font-weight: 600;">
                    <i class="fas fa-info-circle"></i> هذا الإجراء لا يمكن التراجع عنه
                </p>
            </div>
            <div style="padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button class="btn btn-secondary" @click="showDeleteModal = false">
                    <i class="fas fa-times"></i> إلغاء
                </button>
                <button class="btn btn-danger" wire:click="deleteSubmission" @click="showDeleteModal = false">
                    <i class="fas fa-trash-alt"></i> نعم، احذف
                </button>
            </div>
        </div>
    </div>
</div>
