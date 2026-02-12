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

    <div class="dashboard-header">
        <div class="header-center-items">
            <h2><i class="fas fa-id-card"></i> ملف طلب الالتحاق</h2>
            <span class="status-badge status-{{ $submission->status }}">
                @switch($submission->status)
                    @case('waiting') قائمة الانتظار @break
                    @case('re-interview') اعادة المقابلة @break
                    @case('interview') المقابلة @break
                    @case('review') المراجعة @break
                    @case('accreditation') الاعتماد @break
                    @case('accepted') مقبولين @break
                    @case('rejected') استنفاذ المحاولات @break
                @endswitch
            </span>
            <span class="status-badge status-badge-dynamic" style="background-color: {{ $submission->payment_status == 'paid' ? '#dcfce7' : '#fee2e2' }}; color: {{ $submission->payment_status == 'paid' ? '#166534' : '#991b1b' }}; border: 1px solid currentColor;">
                <i class="fas fa-money-bill-wave"></i> {{ $submission->payment_status_label }}
            </span>
        </div>
        <div class="header-actions">
            <a href="{{ url('/students/submissions' . ($return_status ? '?status=' . $return_status : '')) }}" class="btn btn-secondary"><i class="fas fa-chevron-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-search"></i> مراجعة وتقييم الطلب</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-check"></i></div>
                    <h4>دقة التقييم</h4>
                    <p>يرجى رصد درجات المقابلات بدقة وموضوعية، حيث أن هذه الدرجات هي المعيار الأساسي للقبول النهائي.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h4>الحالة المالية</h4>
                    <p>تأكد من تحديث حالة تحصيل الرسوم بمجرد السداد لضمان تفعيل ملف الطالب في قوائم الفصول الدراسية.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-comment-dots"></i></div>
                    <h4>الملاحظات الإدارية</h4>
                    <p>الملاحظات المدونة هنا ستكون مرجعاً للجنة الاعتماد وللإدارة عند مراجعة الملف لاحقاً في أي وقت.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="review-grid">
        <div class="main-info">
            <!-- Student Info -->
            <div class="info-section">
                <div class="section-header">
                    <i class="fas fa-user-graduate"></i>
                    <h3>البيانات الشخصية للطالب</h3>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">اسم الطالب</span>
                        <span class="info-value">{{ $submission->student_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">رقم الهوية (القومي)</span>
                        <span class="info-value">{{ $submission->national_id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">تاريخ الميلاد</span>
                        <span class="info-value">{{ $submission->birth_date }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">المرحلة الدراسية</span>
                        <span class="info-value">{{ $submission->grade->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">مرحلة التقديم</span>
                        <span class="info-value">{{ $submission->submission_stage_label }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">الفرع المختار</span>
                        <span class="info-value">{{ $submission->school->name }}</span>
                    </div>
                    <div class="info-item info-item-full">
                        <div class="age-highlight">
                            <i class="fas fa-birthday-cake age-highlight-icon"></i>
                            <div>
                                <span class="info-label info-label-block">العمر المحسوب (تلقائياً)</span>
                                <span class="info-value age-value-large">{{ $submission->age_text }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parents Info -->
            <div class="info-section">
                <div class="section-header">
                    <i class="fas fa-users"></i>
                    <h3>بيانات ولي الأمر والعنوان</h3>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">اسم الأب</span>
                        <span class="info-value">{{ $submission->father_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">هاتف الأب</span>
                        <span class="info-value">{{ $submission->father_phone }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">رقم قومي الأب</span>
                        <span class="info-value">{{ $submission->father_national_id ?: 'غير مسجل' }}</span>
                    </div>
                </div>
            </div>

            <!-- Confirmations -->
            <div class="info-section">
                <div class="section-header">
                    <i class="fas fa-clipboard-check"></i>
                    <h3>التأكيدات</h3>
                </div>
                <div class="section-padding">
                        <span class="info-label">شهادة الميلاد</span>
                        <span class="info-value">{{ $submission->birth_certificate ? 'متوفرة' : 'غير متوفرة' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="side-actions">
            <!-- Status & Decision Card -->
            @can('submissions.edit')
            <div class="info-section action-card">
                <div class="section-header action-card-dark">
                    <i class="fas fa-gavel"></i>
                    <h3>اتخاذ إجراء</h3>
                </div>
                <div style="padding: 1.5rem;">
                    <form wire:submit.prevent="updateStatus">
                        @csrf
                        @if($return_status)
                            <input type="hidden" name="return_status" value="{{ $return_status }}">
                        @endif
                        <div class="form-group">
                            <label class="info-label form-label-block">الحالة الجديدة</label>
                            <select wire:model="status" class="form-control" required>
                                @foreach(['waiting' => 'قائمة الانتظار', 're-interview' => 'اعادة المقابلة', 'interview' => 'المقابلة', 'review' => 'المراجعة', 'accreditation' => 'الاعتماد', 'accepted' => 'المقبولين', 'rejected' => 'استنفاذ المحاولات'] as $key => $label)
                                    @if(auth()->user()->can('submissions.move.' . $key) || $status == $key)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block">مرحلة التقديم</label>
                            <select wire:model="submission_stage" class="form-control" required>
                                <option value="stage_1">مرحلة أولى</option>
                                <option value="stage_2">مرحلة ثانية</option>
                                <option value="stage_3">مرحلة ثالثة</option>
                            </select>
                            @error('submission_stage') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block">حالة تحصيل الرسوم</label>
                            <select wire:model="payment_status" class="form-control" required>
                                <option value="pending">لم يتم التحصيل</option>
                                <option value="paid">تم التحصيل</option>
                            </select>
                            @error('payment_status') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block checkbox-label">
                                <input type="checkbox" 
                                       wire:change="$set('birth_certificate', $event.target.checked)"
                                       @checked($birth_certificate)>
                                <span>شهادة الميلاد متوفرة</span>
                            </label>
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block">درجة مقابلة الطالب (0-100)</label>
                            <input type="number" wire:model="student_interview_result" class="form-control" min="0" max="100" placeholder="أدخل الدرجة">
                            @error('student_interview_result') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block">درجة مقابلة الأب (0-100)</label>
                            <input type="number" wire:model="father_interview_result" class="form-control" min="0" max="100" placeholder="أدخل الدرجة">
                            @error('father_interview_result') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group form-group-margin">
                            <label class="info-label form-label-block">ملاحظات عامة</label>
                            <textarea wire:model="notes" class="form-control" rows="3" placeholder="أي ملاحظات إضافية..."></textarea>
                            @error('notes') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-lg btn-full-width">
                            <span wire:loading.remove wire:target="updateStatus"><i class="fas fa-save"></i> حفظ ومعالجة الطلب</span>
                            <span wire:loading wire:target="updateStatus"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="info-section action-card">
                <div class="section-header">
                    <i class="fas fa-info-circle"></i>
                    <h3>تفاصيل القرار</h3>
                </div>
                <div style="padding: 1.5rem;">
                    <div class="info-item mb-3">
                        <span class="info-label">حالة تحصيل الرسوم</span>
                        <span class="status-badge {{ $submission->payment_status == 'paid' ? 'status-accepted' : 'status-rejected' }}">
                            {{ $submission->payment_status_label }}
                        </span>
                    </div>
                    <div class="info-item mb-3">
                        <span class="info-label">درجة مقابلة الطالب</span>
                        <span class="info-value">{{ $submission->student_interview_result ?: 'لم ترصد' }}</span>
                    </div>
                    <div class="info-item mb-3">
                        <span class="info-label">درجة مقابلة الأب</span>
                        <span class="info-value">{{ $submission->father_interview_result ?: 'لم ترصد' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">ملاحظات الإدارة</span>
                        <p class="text-muted" style="margin-top: 0.5rem; font-size: 0.9rem;">{{ $submission->notes ?: 'لا توجد ملاحظات' }}</p>
                    </div>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
