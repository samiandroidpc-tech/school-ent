<div>
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif
    <div class="page-header">
        <div class="page-header-info">
            <h2>تعديل بيانات الفرع المدرسى</h2>
            <p class="text-muted">تحديث المعلومات الأساسية والموقع الجغرافي للمنشأة</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('schools.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>
    </div>

    <div class="guidance-panel">
        <div class="guidance-header">
            <h3><i class="fas fa-edit"></i> ملاحظات التعديل</h3>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-history"></i></div>
                    <h4>تحديث البيانات</h4>
                    <p>سيتم تحديث البيانات في جميع التقارير والوثائق المرتبطة بهذا الفرع بأثر فوري بمجرد الحفظ.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-exclamation-circle"></i></div>
                    <h4>تغيير المرحلة</h4>
                    <p>انتبه عند تغيير نوع المرحلة التعليمية، فقد يؤثر ذلك على الصفوف الدراسية المربوطة بهذا الفرع.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>تأمين البيانات</h4>
                    <p>تأكد من مراجعة التعديلات جيداً قبل الحفظ لضمان عدم حدوث تعارض في توزيع الطلاب أو الجداول.</p>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> يرجى تصحيح الأخطاء التالية:
            <ul class="alert-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="main-form">
        <div class="info-section">
            <div class="section-header">
                <i class="fas fa-school"></i>
                <h3>بيانات الفرع المدرسي</h3>
            </div>
            <div class="p-4">
                <form wire:submit.prevent="update">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>اسم الفرع</label>
                            <input type="text" wire:model="name" required class="form-control" placeholder="أدخل اسم الفرع">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>المحافظة</label>
                            <input type="text" wire:model="governorate" class="form-control" placeholder="أدخل اسم المحافظة">
                            @error('governorate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>نوع الفرع (المراحل الدراسية)</label>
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
                        <textarea wire:model="address" required class="form-control" rows="3" placeholder="أدخل العنوان التفصيلي للفرع"></textarea>
                        @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-actions mt-4">
                        <button type="submit" class="btn">
                            <span wire:loading.remove wire:target="update"><i class="fas fa-save"></i> حفظ التغييرات</span>
                            <span wire:loading wire:target="update"><i class="fas fa-spinner fa-spin"></i> جاري الحفظ...</span>
                        </button>
                        <a href="{{ route('schools.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
