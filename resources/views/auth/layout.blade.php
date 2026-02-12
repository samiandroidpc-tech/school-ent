<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ \App\Models\Setting::get('school_name', 'نظام إدارة المدارس') }} - منصة تعليمية متكاملة">
    <title>@yield('title', \App\Models\Setting::get('school_name', 'نظام إدارة المدارس'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Creative Auth Design */
        .auth-creative-wrapper {
            min-height: 100vh;
            display: flex;
            background: #f8fafc;
        }

        /* Left Side - Brand */
        .auth-brand-side {
            flex: 1;
            background: linear-gradient(160deg, var(--bg-sidebar) 0%, var(--primary) 50%, var(--primary-light) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .auth-brand-side::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .auth-brand-content {
            position: relative;
            z-index: 10;
            text-align: center;
            color: #fff;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .auth-brand-icon {
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3);
            animation: float 6s ease-in-out infinite;
            overflow: hidden;
            flex-shrink: 0;
        }

        .auth-brand-icon img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .auth-brand-icon i {
            font-size: 3.5rem;
        }

        .auth-brand-content h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
            color: #fff;
            line-height: 1.4;
            max-width: 90%;
            word-wrap: break-word;
        }

        .auth-brand-content p {
            font-size: 1rem;
            opacity: 0.9;
            font-weight: 400;
            max-width: 80%;
            line-height: 1.6;
        }

        /* Right Side - Form */
        .auth-form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            background: #fff;
        }

        .auth-form-container {
            width: 100%;
            max-width: 400px;
        }

        .auth-form-card {
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .auth-form-header {
            margin-bottom: 2rem;
        }

        .auth-form-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .auth-form-header h2 i {
            color: var(--primary);
        }

        .auth-form-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .auth-alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.9rem;
        }

        .auth-alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .auth-alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .form-group label i {
            color: var(--primary);
            margin-left: 5px;
        }

        .form-control {
            padding: 0.875rem 1rem;
            padding-right: 2.75rem;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.2s;
            background: #f8fafc;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .form-control:focus + i {
            color: var(--primary);
        }

        .remember-me {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .remember-me-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .remember-me-label input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.9rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: var(--primary-dark);
        }

        .btn-auth {
            width: 100%;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Cairo', sans-serif;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
        }

        .btn-auth:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .divider span {
            padding: 0 1rem;
        }

        .auth-footer-link {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .auth-footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .auth-creative-wrapper {
                flex-direction: column;
            }

            .auth-brand-side {
                padding: 4rem 2rem;
            }

            .auth-brand-icon {
                width: 100px;
                height: 100px;
            }

            .auth-brand-icon i {
                font-size: 2.5rem;
            }

            .auth-brand-content h1 {
                font-size: 2rem;
            }

            .auth-form-side {
                padding: 3rem 2rem;
            }
        }

        @media (max-width: 480px) {
            .auth-brand-side {
                padding: 3rem 1.5rem;
            }

            .auth-form-side {
                padding: 2rem 1.5rem;
            }

            .auth-form-container {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    @php
        $schoolName = \App\Models\Setting::get('school_name', 'نظام إدارة المدارس');
        $headerSubtitle = \App\Models\Setting::get('header_subtitle', 'منصة تعليمية متكاملة لإدارة شؤون المدارس');
        $logoImage = \App\Models\Setting::get('logo_image');
        $logoIcon = \App\Models\Setting::get('logo_icon', 'fas fa-graduation-cap');
    @endphp
    <div class="auth-creative-wrapper">
        <!-- Left Side - Brand -->
        <div class="auth-brand-side">
            <div class="auth-brand-content">
                <div class="auth-brand-icon">
                    @if($logoImage)
                        <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ $schoolName }}">
                    @else
                        <i class="{{ $logoIcon }}"></i>
                    @endif
                </div>
                <h1>{{ $schoolName }}</h1>
                <p>{{ $headerSubtitle }}</p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <div class="auth-form-card">
                    <div class="auth-form-header">
                        <h2>
                            @hasSection('header-icon')
                                @yield('header-icon')
                            @else
                                <i class="fas fa-sign-in-alt"></i>
                            @endif
                            @yield('header-title', 'تسجيل الدخول')
                        </h2>
                        <p>@yield('header-subtitle', 'أدخل بياناتك للوصول إلى حسابك')</p>
                    </div>

                    @if (session('status'))
                        <div class="auth-alert auth-alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="auth-alert auth-alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <ul style="margin: 0; padding-right: 1.25rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
