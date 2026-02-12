<div class="sidebar" :class="{ 'collapsed': sidebarCollapsed, 'sidebar-open': sidebarOpen }">
    <div class="sidebar-header">
        <i class="fas fa-school-flag"></i>
        <span>القائمة الرئيسية</span>
    </div>
    <ul>
        <li><a href="/dashboard" wire:navigate><i class="fas fa-th-large"></i> <span>لوحة التحكم</span></a></li>
        
        @can('users.view')
        <li class="sidebar-label"><span>الإدارة العامة</span></li>
        <li class="has-submenu" x-data="{ open: {{ request()->is('users*') ? 'true' : 'false' }} }" :class="{ 'open': open }">
            <a href="javascript:void(0)" @click="open = !open"><i class="fas fa-users-cog"></i> <span>إدارة المستخدمين</span> <i class="fas fa-chevron-down submenu-arrow"></i></a>
            <ul class="submenu" :style="open ? 'display: block' : 'display: none'">
                <li><a href="/users" wire:navigate><i class="fas fa-list"></i> <span>قائمة المستخدمين</span></a></li>
                @can('roles.view')
                <li><a href="/users/roles" wire:navigate><i class="fas fa-user-shield"></i> <span>إدارة الصلاحيات</span></a></li>
                @endcan
                <li><a href="/users/statistics" wire:navigate><i class="fas fa-chart-line"></i> <span>إحصائيات المستخدمين</span></a></li>
            </ul>
        </li>
        @endcan

        @can('schools.view')
        <li class="has-submenu" x-data="{ open: {{ request()->is('schools*') ? 'true' : 'false' }} }" :class="{ 'open': open }">
            <a href="javascript:void(0)" @click="open = !open"><i class="fas fa-city"></i> <span>هيئة المدارس</span> <i class="fas fa-chevron-down submenu-arrow"></i></a>
            <ul class="submenu" :style="open ? 'display: block' : 'display: none'">
                <li><a href="/schools" wire:navigate><i class="fas fa-school"></i> <span>قائمة المدارس</span></a></li>
                <li><a href="/schools/statistics" wire:navigate><i class="fas fa-chart-pie"></i> <span>إحصائيات المدارس</span></a></li>
            </ul>
        </li>
        @endcan

        @can('students.view')
        <li class="sidebar-label"><span>الشؤون الأكاديمية</span></li>
        <li class="has-submenu" x-data="{ open: {{ request()->is('students*') ? 'true' : 'false' }} }" :class="{ 'open': open }">
            <a href="javascript:void(0)" @click="open = !open"><i class="fas fa-user-graduate"></i> <span>إدارة القبول والتسجيل</span> <i class="fas fa-chevron-down submenu-arrow"></i></a>
            <ul class="submenu" :style="open ? 'display: block' : 'display: none'">
                <li><a href="/students" wire:navigate><i class="fas fa-user-check"></i> <span>الطلبة المقبولين</span></a></li>
                <li><a href="/students/submissions" wire:navigate><i class="fas fa-file-import"></i> <span>تقديمات الطلبة</span></a></li>
                @can('grades.view')
                <li><a href="/students/semesters" wire:navigate><i class="fas fa-calendar-check"></i> <span>الفصل الدراسي</span></a></li>
                @endcan
                <li><a href="/students/statistics" wire:navigate><i class="fas fa-chart-bar"></i> <span>الإحصائيات</span></a></li>
            </ul>
        </li>
        @endcan

        <li class="sidebar-label"><span>الإعدادات والنظام</span></li>
        @can('settings.view')
        <li><a href="/settings" wire:navigate><i class="fas fa-sliders-h"></i> <span>الإعدادات</span></a></li>
        @endcan
        @can('instructions.view')
        <li><a href="/instructions" wire:navigate><i class="fas fa-info-circle"></i> <span>التعليمات</span></a></li>
        @endcan
    </ul>
</div>