<div>
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-info">
            <h2><i class="fas fa-info-circle"></i> التعليمات والدعم الفني</h2>
            <p class="text-muted">دليل شامل لاستخدام النظام وحل المشكلات التقنية</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> طباعة الدليل
            </button>
        </div>
    </div>

    <!-- Search Section -->
    <div class="instructions-search-section">
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" 
                   wire:model.live.debounce.300ms="search" 
                   placeholder="ابحث في التعليمات (مثلاً: استيراد، صلاحيات، تقديم)..."
                   class="search-input">
            @if($search)
                <button type="button" wire:click="$set('search', '')" class="search-clear-btn">
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
        <div class="search-shortcuts">
            <span class="shortcut-label">بحث سريع:</span>
            <button type="button" wire:click="$set('search', 'استيراد')" class="shortcut-btn">استيراد</button>
            <button type="button" wire:click="$set('search', 'صلاحيات')" class="shortcut-btn">صلاحيات</button>
            <button type="button" wire:click="$set('search', 'تقديم')" class="shortcut-btn">تقديم</button>
            <button type="button" wire:click="$set('search', 'مدرسة')" class="shortcut-btn">مدرسة</button>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="instructions-container">
        <!-- Sidebar Navigation -->
        <div class="instructions-sidebar">
            <div class="sidebar-nav-card">
                <h4><i class="fas fa-list"></i> الأقسام</h4>
                <nav class="sidebar-nav">
                    <a href="#guides" class="nav-item active">
                        <i class="fas fa-book-open"></i>
                        <span>الأدلة الأساسية</span>
                    </a>
                    <a href="#faq" class="nav-item">
                        <i class="fas fa-question-circle"></i>
                        <span>الأسئلة الشائعة</span>
                    </a>
                    <a href="#support" class="nav-item">
                        <i class="fas fa-headset"></i>
                        <span>الدعم الفني</span>
                    </a>
                    <a href="#updates" class="nav-item">
                        <i class="fas fa-sync-alt"></i>
                        <span>تحديثات النظام</span>
                    </a>
                </nav>
            </div>

            <!-- Quick Help Card -->
            <div class="quick-help-card">
                <div class="help-icon">
                    <i class="fas fa-life-ring"></i>
                </div>
                <h4>تحتاج مساعدة؟</h4>
                <p>فريق الدعم متاح لمساعدتك في أي وقت</p>
                <a href="mailto:support@school-system.com" class="btn btn-primary btn-sm btn-full">
                    <i class="fas fa-envelope"></i> تواصل معنا
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="instructions-main">
            <!-- Guides Section -->
            <section id="guides" class="instructions-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h3>الأدلة والوثائق الأساسية</h3>
                        <p>شروحات تفصيلية لجميع أقسام النظام</p>
                    </div>
                </div>

                <div class="guides-grid">
                    <!-- Student Affairs Guide -->
                    <div class="guide-card">
                        <div class="guide-header">
                            <div class="guide-icon student-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="guide-badge">شئون الطلاب</div>
                        </div>
                        <div class="guide-content">
                            <h4>دليل شئون الطلاب</h4>
                            <p>شرح كامل لدورة حياة طلب الالتحاق من التقديم وحتى القبول النهائي وإدارة شؤونهم اليومية.</p>
                            <ul class="guide-features">
                                <li><i class="fas fa-check-circle"></i> كيفية مراجعة الطلبات بدقة</li>
                                <li><i class="fas fa-check-circle"></i> إدارة قائمة الانتظار والفرز</li>
                                <li><i class="fas fa-check-circle"></i> تصدير البيانات والتقارير</li>
                            </ul>
                            <a href="#" class="guide-link">
                                <span>فتح الدليل التفصيلي</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Schools Management Guide -->
                    <div class="guide-card">
                        <div class="guide-header">
                            <div class="guide-icon school-icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <div class="guide-badge">إدارة المدارس</div>
                        </div>
                        <div class="guide-content">
                            <h4>دليل إدارة المدارس</h4>
                            <p>دليل إدارة الفروع والمراحل الدراسية وتوزيع الطلاب وتكوين الهيكل الأكاديمي.</p>
                            <ul class="guide-features">
                                <li><i class="fas fa-check-circle"></i> إضافة وتعديل بيانات الفروع</li>
                                <li><i class="fas fa-check-circle"></i> تعريف المراحل التعليمية</li>
                                <li><i class="fas fa-check-circle"></i> ربط الصفوف الدراسية بالمدارس</li>
                            </ul>
                            <a href="#" class="guide-link">
                                <span>فتح الدليل التفصيلي</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Users & Permissions Guide -->
                    <div class="guide-card">
                        <div class="guide-header">
                            <div class="guide-icon users-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="guide-badge">المستخدمين والصلاحيات</div>
                        </div>
                        <div class="guide-content">
                            <h4>دليل المستخدمين والصلاحيات</h4>
                            <p>إرشادات إدارة حسابات الموظفين وتوزيع الأدوار الوظيفية لضمان أمن البيانات.</p>
                            <ul class="guide-features">
                                <li><i class="fas fa-check-circle"></i> إنشاء وإدارة حسابات الموظفين</li>
                                <li><i class="fas fa-check-circle"></i> تخصيص الصلاحيات والأدوار</li>
                                <li><i class="fas fa-check-circle"></i> مراقبة سجلات النشاط</li>
                            </ul>
                            <a href="#" class="guide-link">
                                <span>فتح الدليل التفصيلي</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ Section -->
            <section id="faq" class="instructions-section">
                <div class="section-header">
                    <div class="section-icon faq-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div>
                        <h3>الأسئلة الشائعة (FAQ)</h3>
                        <p>إجابات على أكثر الأسئلة تكراراً</p>
                    </div>
                </div>

                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <div class="question-icon">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <h4>كيف يمكنني استيراد بيانات الطلاب من ملف إكسيل؟</h4>
                        </div>
                        <div class="faq-answer">
                            <p>يمكنك ذلك من خلال الخطوات التالية:</p>
                            <ol>
                                <li>انتقل إلى صفحة "تقديمات الطلبة"</li>
                                <li>اضغط على زر "تصدير واستيراد"</li>
                                <li>اختر ملف Excel المناسب</li>
                                <li>تأكد من مطابقة رؤوس الأعمدة مع النموذج المتاح للتحميل</li>
                            </ol>
                            <div class="faq-tip">
                                <i class="fas fa-lightbulb"></i>
                                <span>نصيحة: قم بتحميل النموذج أولاً وتعبئة البيانات فيه لتجنب أخطاء الاستيراد</span>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <div class="question-icon">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <h4>هل يمكنني استعادة طلب طالب تم حذفه؟</h4>
                        </div>
                        <div class="faq-answer">
                            <p>للأسف، الحذف نهائي في النظام لضمان سلامة الأرشيف.</p>
                            <div class="faq-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>تنبيه: نوصي بتغيير حالة الطلب إلى "مرفوض" أو "منسحب" بدلاً من الحذف إذا كنت تريد الاحتفاظ بالسجل.</span>
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <div class="question-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h4>كيف أقوم بتغيير كلمة المرور الخاصة بي؟</h4>
                        </div>
                        <div class="faq-answer">
                            <p>يمكنك تغيير كلمة المرور من خلال:</p>
                            <ol>
                                <li>اضغط على صورة ملفك الشخصي في أعلى الصفحة</li>
                                <li>اختر "الملف الشخصي" من القائمة</li>
                                <li>انتقل إلى تبويب "الأمان والخصوصية"</li>
                                <li>أدخل كلمة المرور الحالية والجديدة</li>
                                <li>اضغط "تغيير كلمة المرور"</li>
                            </ol>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <div class="question-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h4>كيف أضيف مستخدماً جديداً للنظام؟</h4>
                        </div>
                        <div class="faq-answer">
                            <p>لإضافة مستخدم جديد:</p>
                            <ol>
                                <li>انتقل إلى "إدارة المستخدمين" من القائمة الجانبية</li>
                                <li>اضغط على زر "إضافة مستخدم جديد"</li>
                                <li>املأ البيانات المطلوبة (الاسم، البريد، اسم الدخول)</li>
                                <li>حدد الدور والصلاحيات المناسبة</li>
                                <li>اضغط "حفظ" لإنشاء الحساب</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Support Section -->
            <section id="support" class="instructions-section">
                <div class="section-header">
                    <div class="section-icon support-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div>
                        <h3>الدعم الفني والتواصل</h3>
                        <p>نحن هنا لمساعدتك</p>
                    </div>
                </div>

                <div class="support-grid">
                    <div class="support-card">
                        <div class="support-icon email-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>البريد الإلكتروني</h4>
                        <p>support@school-system.com</p>
                        <a href="mailto:support@school-system.com" class="btn btn-secondary btn-sm">
                            إرسال بريد
                        </a>
                    </div>

                    <div class="support-card">
                        <div class="support-icon phone-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>الهاتف</h4>
                        <p dir="ltr">+20 123 456 7890</p>
                        <span class="support-note">متاح خلال ساعات العمل</span>
                    </div>

                    <div class="support-card">
                        <div class="support-icon time-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>ساعات العمل</h4>
                        <p>الأحد - الخميس</p>
                        <span class="support-note">9:00 ص - 4:00 م</span>
                    </div>
                </div>
            </section>

            <!-- Updates Section -->
            <section id="updates" class="instructions-section">
                <div class="section-header">
                    <div class="section-icon updates-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div>
                        <h3>تحديثات النظام</h3>
                        <p>آخر التحسينات والإضافات</p>
                    </div>
                </div>

                <div class="updates-timeline">
                    <div class="update-item latest">
                        <div class="update-badge">الأحدث</div>
                        <div class="update-date">
                            <span class="day">02</span>
                            <span class="month">فبراير</span>
                            <span class="year">2026</span>
                        </div>
                        <div class="update-content">
                            <h4>الإصدار 2.0.0</h4>
                            <ul class="update-changes">
                                <li><i class="fas fa-plus-circle"></i> تحسين واجهات المستخدم بالكامل</li>
                                <li><i class="fas fa-plus-circle"></i> إضافة لوحات إرشادية جديدة</li>
                                <li><i class="fas fa-plus-circle"></i> تحسين أداء النظام</li>
                                <li><i class="fas fa-bug"></i> إصلاح مشاكل العرض على الأجهزة المحمولة</li>
                            </ul>
                        </div>
                    </div>

                    <div class="update-item">
                        <div class="update-date">
                            <span class="day">15</span>
                            <span class="month">يناير</span>
                            <span class="year">2026</span>
                        </div>
                        <div class="update-content">
                            <h4>الإصدار 1.5.2</h4>
                            <ul class="update-changes">
                                <li><i class="fas fa-plus-circle"></i> إضافة نظام الإشعارات</li>
                                <li><i class="fas fa-plus-circle"></i> تحسين نظام البحث</li>
                                <li><i class="fas fa-bug"></i> إصلاح مشاكل الاستيراد</li>
                            </ul>
                        </div>
                    </div>

                    <div class="update-item">
                        <div class="update-date">
                            <span class="day">01</span>
                            <span class="month">يناير</span>
                            <span class="year">2026</span>
                        </div>
                        <div class="update-content">
                            <h4>الإصدار 1.5.0</h4>
                            <ul class="update-changes">
                                <li><i class="fas fa-plus-circle"></i> إطلاق النظام رسمياً</li>
                                <li><i class="fas fa-plus-circle"></i> إدارة المدارس والصفوف</li>
                                <li><i class="fas fa-plus-circle"></i> نظام تقديم الطلاب</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Instructions Container Layout */
    .instructions-container {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Search Section */
    .instructions-search-section {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
    }

    .search-box {
        position: relative;
        margin-bottom: 1rem;
    }

    .search-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 1rem;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 2.5rem 0.875rem 2.5rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-lg);
        font-size: 1rem;
        font-family: 'Cairo', sans-serif;
        transition: var(--transition-fast);
        background: var(--bg-main);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(9, 28, 42, 0.1);
    }

    .search-clear-btn {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 0.25rem;
        transition: var(--transition-fast);
    }

    .search-clear-btn:hover {
        color: var(--danger);
    }

    .search-shortcuts {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .shortcut-label {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .shortcut-btn {
        padding: 0.35rem 0.75rem;
        background: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        font-size: 0.8rem;
        color: var(--text-main);
        cursor: pointer;
        transition: var(--transition-fast);
        font-family: 'Cairo', sans-serif;
    }

    .shortcut-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    /* Sidebar */
    .instructions-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .sidebar-nav-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1rem;
        box-shadow: var(--shadow);
    }

    .sidebar-nav-card h4 {
        font-size: 0.85rem;
        color: var(--primary);
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .sidebar-nav .nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: var(--radius);
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.85rem;
        transition: var(--transition-fast);
    }

    .sidebar-nav .nav-item:hover {
        background: var(--bg-main);
        color: var(--primary);
    }

    .sidebar-nav .nav-item.active {
        background: var(--primary);
        color: #fff;
    }

    .sidebar-nav .nav-item i {
        width: 18px;
        text-align: center;
    }

    /* Quick Help Card */
    .quick-help-card {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        text-align: center;
        color: #fff;
    }

    .quick-help-card .help-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.3rem;
    }

    .quick-help-card h4 {
        font-size: 1rem;
        margin: 0 0 0.5rem 0;
        color: #fff;
    }

    .quick-help-card p {
        font-size: 0.85rem;
        opacity: 0.9;
        margin: 0 0 1rem 0;
    }

    .quick-help-card .btn {
        background: #fff;
        color: var(--primary);
    }

    .quick-help-card .btn:hover {
        background: rgba(255, 255, 255, 0.9);
    }

    /* Main Content */
    .instructions-main {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Instructions Section */
    .instructions-section {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        box-shadow: var(--shadow);
    }

    .section-header {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .section-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .section-icon.faq-icon {
        background: linear-gradient(135deg, var(--info), #0ea5e9);
    }

    .section-icon.support-icon {
        background: linear-gradient(135deg, var(--success), #10b981);
    }

    .section-icon.updates-icon {
        background: linear-gradient(135deg, var(--warning), #f59e0b);
    }

    .section-header h3 {
        font-size: 1.05rem;
        color: var(--primary);
        margin: 0 0 0.25rem 0;
    }

    .section-header p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
    }

    /* Guides Grid */
    .guides-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .guide-card {
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        overflow: hidden;
        transition: var(--transition);
    }

    .guide-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary);
    }

    .guide-header {
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .guide-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #fff;
    }

    .guide-icon.student-icon {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .guide-icon.school-icon {
        background: linear-gradient(135deg, #0891b2, #06b6d4);
    }

    .guide-icon.users-icon {
        background: linear-gradient(135deg, #059669, #10b981);
    }

    .guide-badge {
        padding: 0.25rem 0.75rem;
        background: rgba(9, 28, 42, 0.1);
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--primary);
    }

    .guide-content {
        padding: 0 1.25rem 1.25rem;
    }

    .guide-content h4 {
        font-size: 1rem;
        color: var(--primary);
        margin: 0 0 0.5rem 0;
    }

    .guide-content p {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0 0 1rem 0;
        line-height: 1.5;
    }

    .guide-features {
        list-style: none;
        padding: 0;
        margin: 0 0 1rem 0;
    }

    .guide-features li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: var(--text-main);
        padding: 0.35rem 0;
    }

    .guide-features li i {
        color: var(--success);
        font-size: 0.85rem;
    }

    .guide-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        background: #fff;
        border-radius: var(--radius);
        color: var(--primary);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        transition: var(--transition-fast);
    }

    .guide-link:hover {
        background: var(--primary);
        color: #fff;
    }

    /* FAQ List */
    .faq-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .faq-item {
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .faq-question {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: #fff;
        border-bottom: 1px solid var(--border-color);
    }

    .question-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--info), #0ea5e9);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .faq-question h4 {
        font-size: 0.95rem;
        color: var(--primary);
        margin: 0;
    }

    .faq-answer {
        padding: 1.25rem;
    }

    .faq-answer p {
        font-size: 0.9rem;
        color: var(--text-main);
        margin: 0 0 0.75rem 0;
        line-height: 1.6;
    }

    .faq-answer ol {
        margin: 0;
        padding-right: 1.5rem;
    }

    .faq-answer ol li {
        font-size: 0.85rem;
        color: var(--text-main);
        padding: 0.35rem 0;
        line-height: 1.5;
    }

    .faq-tip {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: var(--radius);
        margin-top: 1rem;
    }

    .faq-tip i {
        color: var(--success);
        font-size: 1rem;
        margin-top: 0.1rem;
    }

    .faq-tip span {
        font-size: 0.85rem;
        color: #065f46;
    }

    .faq-warning {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        background: #fffbeb;
        border: 1px solid #fcd34d;
        border-radius: var(--radius);
        margin-top: 0.75rem;
    }

    .faq-warning i {
        color: var(--warning);
        font-size: 1rem;
        margin-top: 0.1rem;
    }

    .faq-warning span {
        font-size: 0.85rem;
        color: #92400e;
    }

    /* Support Grid */
    .support-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .support-card {
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        text-align: center;
        transition: var(--transition);
    }

    .support-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow);
        border-color: var(--primary);
    }

    .support-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.2rem;
        color: #fff;
    }

    .support-icon.email-icon {
        background: linear-gradient(135deg, var(--info), #0ea5e9);
    }

    .support-icon.phone-icon {
        background: linear-gradient(135deg, var(--success), #10b981);
    }

    .support-icon.time-icon {
        background: linear-gradient(135deg, var(--warning), #f59e0b);
    }

    .support-card h4 {
        font-size: 0.95rem;
        color: var(--primary);
        margin: 0 0 0.5rem 0;
    }

    .support-card p {
        font-size: 0.9rem;
        color: var(--text-main);
        margin: 0 0 0.75rem 0;
        font-weight: 600;
    }

    .support-note {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* Updates Timeline */
    .updates-timeline {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .update-item {
        display: flex;
        gap: 1.25rem;
        padding: 1.25rem;
        background: var(--bg-main);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        position: relative;
    }

    .update-item.latest {
        background: linear-gradient(to right, #ecfdf5, var(--bg-main));
        border-color: #a7f3d0;
    }

    .update-badge {
        position: absolute;
        top: -8px;
        right: 1rem;
        padding: 0.2rem 0.75rem;
        background: var(--success);
        color: #fff;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .update-date {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 70px;
        padding: 0.75rem;
        background: #fff;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
    }

    .update-date .day {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
        line-height: 1;
    }

    .update-date .month {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    .update-date .year {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .update-content {
        flex: 1;
    }

    .update-content h4 {
        font-size: 1rem;
        color: var(--primary);
        margin: 0 0 0.75rem 0;
    }

    .update-changes {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .update-changes li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-main);
    }

    .update-changes li i.fa-plus-circle {
        color: var(--success);
    }

    .update-changes li i.fa-bug {
        color: var(--warning);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .guides-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 1024px) {
        .instructions-container {
            grid-template-columns: 1fr;
        }

        .instructions-sidebar {
            order: -1;
            flex-direction: row;
        }

        .sidebar-nav-card {
            flex: 1;
        }

        .sidebar-nav {
            flex-direction: row;
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .sidebar-nav .nav-item {
            flex-shrink: 0;
        }

        .quick-help-card {
            display: none;
        }

        .support-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .guides-grid {
            grid-template-columns: 1fr;
        }

        .support-grid {
            grid-template-columns: 1fr;
        }

        .update-item {
            flex-direction: column;
        }

        .update-date {
            flex-direction: row;
            gap: 0.5rem;
            min-width: auto;
            width: fit-content;
        }

        .update-date .day {
            font-size: 1rem;
        }

        .instructions-sidebar {
            flex-direction: column;
        }

        .sidebar-nav {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .search-shortcuts {
            display: none;
        }

        .guide-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for sidebar navigation
        const navItems = document.querySelectorAll('.sidebar-nav .nav-item');
        
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all items
                navItems.forEach(nav => nav.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');
                
                // Scroll to section
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Highlight active section on scroll
        const sections = document.querySelectorAll('.instructions-section');
        
        window.addEventListener('scroll', function() {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (window.pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });
            
            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') === '#' + current) {
                    item.classList.add('active');
                }
            });
        });
    });
</script>
@endpush
