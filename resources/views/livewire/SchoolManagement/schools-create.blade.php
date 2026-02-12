<div>
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif
    <div class="page-header">
        <div class="page-header-info">
            <h2>إضافة فرع مدرسي جديد</h2>
            <p class="text-muted">تعريف منشأة تعليمية جديدة تابعة للمؤسسة</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('schools.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-lightbulb"></i> تنبيهات هامة عند الإضافة</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-tag"></i></div>
                    <h4>دقة المسميات</h4>
                    <p>يرجى التأكد من كتابة اسم الفرع بشكل رسمي وواضح كما سيظهر في الشهادات والوثائق الرسمية.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h4>العنوان الجغرافي</h4>
                    <p>تحديد المحافظة والعنوان الدقيق يساعد في توزيع الطلاب جغرافياً بشكل صحيح داخل النظام.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-layer-group"></i></div>
                    <h4>نوع المرحلة</h4>
                    <p>اختيار المرحلة (ابتدائي، ثانوي، إلخ) يحدد الصلاحيات والخيارات المتاحة لهذا الفرع لاحقاً.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-form">
        <div class="info-section">
            <div class="section-header">
                <i class="fas fa-plus-circle"></i>
                <h3>بيانات الفرع المدرسي</h3>
            </div>
            <div class="p-4">
                <form wire:submit.prevent="save">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>اسم الفرع</label>
                            <input type="text" wire:model="name" class="form-control" required placeholder="أدخل اسم الفرع">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المحافظة</label>
                            <input type="text" wire:model="governorate" class="form-control" placeholder="أدخل اسم المحافظة">
                            @error('governorate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المرحلة</label>
                            <select wire:model="type" class="form-control">
                                <option value="all">مجمع</option>
                                <option value="kindergarten">رياض أطفال</option>
                                <option value="primary">ابتدائي</option>
                                <option value="secondary">إعدادي</option>
                                <option value="high">ثانوي</option>
                            </select>
                            @error('type') <span class="text-danger">{{ $message }}</span> @enderror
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
                    <div class="form-group mt-3">
                        <label>العنوان بالتفصيل</label>
                        <textarea wire:model="address" class="form-control" required rows="3" placeholder="أدخل العنوان بالتفصيل"></textarea>
                        @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-actions mt-4">
                        <button type="submit" class="btn">
                            <span wire:loading.remove wire:target="save">حفظ الفرع المدرسي</span>
                            <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                        <a href="{{ route('schools.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
