<div>
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif
    <div class="page-header">
        <div class="page-header-info">
            <h2>تقديم طلب التحاق جديد</h2>
            <p class="text-muted">يرجى ملء كافة البيانات المطلوبة بدقة لضمان سرعة المعالجة</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ url('/students/submissions') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-file-signature"></i> متطلبات التقديم الناجح</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-id-card"></i></div>
                    <h4>الرقم القومي</h4>
                    <p>إدخال الرقم القومي الصحيح للطالب يضمن حساب السن بدقة وتحديد الصف الدراسي المناسب آلياً.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-friends"></i></div>
                    <h4>بيانات التواصل</h4>
                    <p>يرجى التأكد من صحة أرقام الهواتف؛ حيث يتم إرسال مواعيد المقابلات والنتائج عبر رسائل نصية أو مكالمات.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-certificate"></i></div>
                    <h4>المرفقات الورقية</h4>
                    <p>يجب إحضار أصل شهادة الميلاد والوثائق المطلوبة في يوم المقابلة الشخصية للمطابقة والتحقق.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="review-grid">
        <div class="main-form">
            <div class="settings-form">
                <form wire:submit.prevent="save">
                    <div class="form-section">
                        <h3><i class="fas fa-user-graduate"></i> بيانات الطالب والوالدين</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>الرقم القومي</label>
                                <input type="text" wire:model.live="national_id" class="form-control @error('national_id') is-invalid @enderror" placeholder="14 رقم" maxlength="14">
                                <div wire:loading wire:target="national_id" class="loading-indicator text-muted">جاري التحقق وحساب السن...</div>
                                @error('national_id') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>تاريخ الميلاد</label>
                                <input type="date" wire:model.live="birth_date" class="form-control @error('birth_date') is-invalid @enderror">
                                @if($age_display)
                                    <div class="status-badge status-review mt-2">{{ $age_display }}</div>
                                @endif
                                @if($age_error)
                                    <div class="text-danger mt-1 font-size-small text-primary-bold">
                                        <i class="fas fa-exclamation-triangle"></i> {{ $age_error }}
                                    </div>
                                @endif
                                @error('birth_date') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>الصف الدراسي</label>
                                <select wire:model="grade_id" class="form-control @error('grade_id') is-invalid @enderror" {{ $is_grade_locked ? 'disabled' : '' }}>
                                    <option value="">اختر الصف</option>
                                    @foreach($this->grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                                @if($is_grade_locked)
                                    <div class="text-success lock-indicator mt-1">
                                        <i class="fas fa-lock"></i> تم تحديد الصف تلقائياً بناءً على السن الحالي
                                    </div>
                                @endif
                                @error('grade_id') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>الاسم بالكامل</label>
                                <input type="text" wire:model="student_name" class="form-control @error('student_name') is-invalid @enderror" placeholder="أدخل اسم الطالب رباعي">
                                @error('student_name') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>رقم قومي الأب</label>
                                <input type="text" wire:model="father_national_id" class="form-control @error('father_national_id') is-invalid @enderror" placeholder="14 رقم" maxlength="14">
                                @error('father_national_id') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>رقم هاتف الأب</label>
                                <input type="text" wire:model="father_phone" class="form-control @error('father_phone') is-invalid @enderror">
                                @error('father_phone') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>البريد الإلكتروني (اختياري)</label>
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" placeholder="example@mail.com">
                                @error('email') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>اسم الأب بالكامل</label>
                                <input type="text" wire:model="father_name" class="form-control @error('father_name') is-invalid @enderror">
                                @error('father_name') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>المدرسة / الفرع</label>
                                <select wire:model="school_id" class="form-control @error('school_id') is-invalid @enderror">
                                    <option value="">اختر المدرسة</option>
                                    @foreach($this->schools as $school)
                                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                                    @endforeach
                                </select>
                                @error('school_id') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>مرحلة التقديم</label>
                                <select wire:model="submission_stage" class="form-control @error('submission_stage') is-invalid @enderror">
                                    <option value="stage_1">مرحلة أولى</option>
                                    <option value="stage_2">مرحلة ثانية</option>
                                    <option value="stage_3">مرحلة ثالثة</option>
                                </select>
                                @error('submission_stage') <span class="text-danger font-size-small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-clipboard-check"></i> التأكيدات</h3>
                        <div class="form-grid">
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="checkbox-label">
                                    <input type="checkbox" wire:model="birth_certificate" value="1" class="checkbox-input"> شهادة الميلاد متوفرة
                                </label>
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label>ملاحظات إضافية</label>
                                <textarea wire:model="notes" class="form-control" rows="3" placeholder="أدخل أي ملاحظات إضافية هنا..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-lg" wire:loading.attr="disabled">
                            <span wire:loading.remove>إرسال الطلب</span>
                            <span wire:loading><i class="fas fa-spinner fa-spin"></i> جاري الإرسال...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="side-instructions">
            <div class="instruction-card">
                <h3 class="text-primary-bold instructions-title">
                    <i class="fas fa-info-circle"></i> تعليمات هامة
                </h3>
                <ul class="instruction-list">
                    <li><i class="fas fa-check-circle"></i> يرجى كتابة اسم الطالب رباعياً كما هو موضح في شهادة الميلاد.</li>
                    <li><i class="fas fa-id-card"></i> عند إدخال الرقم القومي، سيتم استخراج تاريخ الميلاد والسن تلقائياً.</li>
                    <li><i class="fas fa-exclamation-triangle"></i> تأكد من اختيار الفرع الأكاديمي والصف الدراسي الصحيح.</li>
                    <li><i class="fas fa-phone-alt"></i> رقم هاتف الأب ضروري جداً للتواصل بخصوص موعد المقابلة.</li>
                    <li><i class="fas fa-clock"></i> يتم مراجعة الطلبات خلال 3-5 أيام عمل من تاريخ التقديم.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
