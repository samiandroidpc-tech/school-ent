<header class="site-header">
    <div class="header-right">
        <button id="sidebarToggle" class="sidebar-toggle" @click="if (window.innerWidth <= 1024) { sidebarOpen = !sidebarOpen } else { sidebarCollapsed = !sidebarCollapsed }">
            <i class="fas fa-bars"></i>
        </button>
        <div class="header-brand">
            @php
                $logoImage = \App\Models\Setting::get('logo_image');
                $logoIcon = \App\Models\Setting::get('logo_icon', 'fas fa-graduation-cap');
            @endphp
            <div class="brand-icon">
                @if($logoImage)
                    <img src="{{ asset('storage/' . $logoImage) }}" alt="Logo" class="brand-logo-img">
                @else
                    <i class="{{ $logoIcon }}"></i>
                @endif
            </div>
            <div class="brand-text">
                <span class="brand-title">{{ \App\Models\Setting::get('school_name', 'إدارة المدرسة') }}</span>
                <span class="brand-subtitle">{{ \App\Models\Setting::get('header_subtitle', 'نظام إدارة المدارس') }}</span>
            </div>
        </div>
    </div>
    <nav class="header-nav">
        <a href="#" class="nav-btn notification-btn" title="الإشعارات">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">3</span>
        </a>
        <div class="user-dropdown" x-data="{ open: false }" @click.outside="open = false">
            <button class="user-dropdown-btn" @click="open = !open">
                <div class="user-avatar">
                    @php $user = auth()->user(); @endphp
                    @if($user && $user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists('avatars/' . $user->avatar))
                        <img src="{{ asset('storage/avatars/' . $user->avatar) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; border-radius: 8px; object-fit: cover;">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <span class="user-name">{{ auth()->user()->name ?? 'المستخدم' }}</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="user-dropdown-menu" :class="{ 'show': open }">
                <a href="{{ url('/profile') }}" class="dropdown-item">
                    <i class="fas fa-user"></i> الملف الشخصي
                </a>
                <a href="{{ url('/settings') }}" class="dropdown-item">
                    <i class="fas fa-cog"></i> الإعدادات
                </a>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="dropdown-item logout-item logout-btn">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>
    </nav>
</header>
