<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Models\Setting::get('school_name', 'نظام إدارة المدارس'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    @livewireStyles
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false, sidebarCollapsed: false }">
    @include('layouts.header')
    <div class="sidebar-overlay" id="sidebarOverlay" :class="{ 'show': sidebarOpen }" @click="sidebarOpen = false"></div>
    <div class="main-container">
        @include('layouts.sidebar')
        <main class="content">
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script src="{{ asset('js/main.js') }}?v={{ time() }}"></script>
    @livewireScripts
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>