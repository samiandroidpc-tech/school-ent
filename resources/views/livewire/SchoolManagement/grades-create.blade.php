<div>
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif
    <div class="page-header">
        <div class="page-header-info">
            <h2>إضافة مرحلة دراسية جديدة</h2>
            <p class="text-muted">تعريف مستوى تعليمي جديد في النظام</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('grades.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-plus-square"></i> إرشادات إضافة مرحلة</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-signature"></i></div>
                    <h4>تسمية المرحلة</h4>
                    <p>استخدم مسميات واضحة ومعيارية (مثل "الصف الأول") لضمان سهولة التعرف عليها في التقارير والشهادات.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-layer-group"></i></div>
                    <h4>تحديد المستوى</h4>
                    <p>رقم المستوى يستخدم لترتيب المراحل منطقياً (مثلاً الابتدائي يبدأ من 1، الإعدادي من 7، وهكذا).</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-info-circle"></i></div>
                    <h4>الاستمرارية</h4>
                    <p>بمجرد إضافة المرحلة، ستتمكن من ربط الطلاب والنتائج بها، لذا يرجى التأكد من صحة الترتيب الأكاديمي.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-form">
        <div class="info-section">
            <div class="section-header">
                <i class="fas fa-plus-circle"></i>
                <h3>بيانات المرحلة الدراسية</h3>
            </div>
            <div class="p-4">
                <form wire:submit.prevent="save">
                    @csrf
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
                            <span wire:loading.remove wire:target="save">حفظ المرحلة الدراسية</span>
                            <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
