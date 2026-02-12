<div>
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif
    <div class="page-header">
        <div class="page-header-info">
            <h2>تعديل المرحلة الدراسية</h2>
            <p class="text-muted">تحديث بيانات المستوى التعليمي في النظام</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('grades.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-edit"></i> ملاحظات التعديل</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-sync-alt"></i></div>
                    <h4>تأثير التعديل</h4>
                    <p>تغيير اسم المرحلة سيظهر فوراً في كافة الملفات الأكاديمية وشهادات الطلاب المسجلين بها.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-sort-amount-up"></i></div>
                    <h4>تعديل المستوى</h4>
                    <p>احذر عند تغيير رقم المستوى، فقد يؤثر ذلك على ترتيب المرحلة في القوائم المنسدلة وعمليات الترفيع الآلي.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-lock"></i></div>
                    <h4>سلامة البيانات</h4>
                    <p>يُنصح بعدم تغيير مسميات المراحل بشكل جذري إذا كان هناك طلاب مسجلون بالفعل لضمان استقرار السجلات.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-form">
        <div class="info-section">
            <div class="section-header">
                <i class="fas fa-edit"></i>
                <h3>بيانات المرحلة الدراسية</h3>
            </div>
            <div class="p-4">
                <form wire:submit.prevent="update">
                    @csrf
                    @method('PUT')
                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label>اسم المرحلة الدراسية</label>
                            <input type="text" wire:model="name" class="form-control" required placeholder="مثال: الصف الأول الابتدائي">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المستوى (رقم)</label>
                            <input type="number" wire:model="level" class="form-control" required placeholder="مثال: 1" min="1">
                            @error('level') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-actions mt-4">
                        <button type="submit" class="btn">
                            <span wire:loading.remove wire:target="update">حفظ التغييرات</span>
                            <span wire:loading wire:target="update"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
