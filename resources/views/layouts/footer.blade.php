<footer class="site-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <i class="fas fa-school"></i>
            <span>{{ \App\Models\Setting::get('school_name', 'نظام إدارة المدارس') }} {{ date('Y') }}</span>
        </div>
        <div class="footer-links">
            <span>جميع الحقوق محفوظة</span>
            <span class="separator">|</span>
            <span>برمجة PHP Laravel بواسطة <a href="#" target="_blank">قسم نظم المعلومات</a></span>
        </div>
    </div>
</footer>