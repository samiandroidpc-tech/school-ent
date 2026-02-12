<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم تعليق الحساب - نظام إدارة المدارس</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Same structure as auth pages */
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
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .auth-brand-icon i {
            font-size: 3.5rem;
        }

        .auth-brand-content h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
            color: #fff;
        }

        .auth-brand-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 400;
            max-width: 300px;
        }

        /* Right Side - Content */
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
            max-width: 450px;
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

        /* Suspended Content */
        .suspended-icon-container {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.2);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
            }
        }

        .suspended-icon-container i {
            font-size: 2.5rem;
            color: #ef4444;
        }

        .suspended-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
            text-align: center;
        }

        .suspended-subtitle {
            font-size: 1rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .suspended-alert {
            background: linear-gradient(135deg, #fef2f2, #fff5f5);
            border: 1px solid #fecaca;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .suspended-alert-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(239, 68, 68, 0.1);
        }

        .suspended-alert-header i {
            font-size: 1.25rem;
            color: #ef4444;
        }

        .suspended-alert-header span {
            font-weight: 700;
            color: #991b1b;
            font-size: 0.95rem;
        }

        .suspended-alert-body {
            color: #7f1d1d;
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .suspended-alert-body p {
            margin-bottom: 0.5rem;
        }

        .suspended-alert-body p:last-child {
            margin-bottom: 0;
        }

        .suspended-info {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .suspended-info-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .suspended-info-item:last-child {
            margin-bottom: 0;
        }

        .suspended-info-item i {
            color: var(--primary);
            font-size: 1rem;
            margin-top: 2px;
        }

        .suspended-info-item span {
            color: var(--text-main);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .btn-back-login {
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
            box-shadow: 0 4px 14px rgba(9, 28, 42, 0.3);
            text-decoration: none;
        }

        .btn-back-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(9, 28, 42, 0.4);
        }

        .btn-back-login i {
            font-size: 0.9rem;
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

            .suspended-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-creative-wrapper">
        <!-- Left Side - Brand -->
        <div class="auth-brand-side">
            <div class="auth-brand-content">
                <div class="auth-brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1>نظام إدارة المدارس</h1>
                <p>منصة تعليمية متكاملة لإدارة شؤون المدارس المصرية اليابانية</p>
            </div>
        </div>

        <!-- Right Side - Suspended Content -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <div class="auth-form-card">
                    <!-- Suspended Icon -->
                    <div class="suspended-icon-container">
                        <i class="fas fa-user-lock"></i>
                    </div>

                    <!-- Title -->
                    <h2 class="suspended-title">تم تعليق الحساب</h2>
                    <p class="suspended-subtitle">
                        عذراً، تم تعليق حسابك من قبل إدارة النظام
                    </p>

                    <!-- Alert Box -->
                    <div class="suspended-alert">
                        <div class="suspended-alert-header">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>تنبيه هام</span>
                        </div>
                        <div class="suspended-alert-body">
                            <p>تم تعليق حسابك ولا يمكنك الوصول إلى المنصة في الوقت الحالي.</p>
                            <p>يرجى التواصل مع إدارة النظام لمعرفة سبب التعليق.</p>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="suspended-info">
                        <div class="suspended-info-item">
                            <i class="fas fa-headset"></i>
                            <span>للحصول على المساعدة، تواصل مع فريق الدعم الفني</span>
                        </div>
                        <div class="suspended-info-item">
                            <i class="fas fa-clock"></i>
                            <span>سيتم الرد على استفساراتكم خلال 24 ساعة</span>
                        </div>
                        <div class="suspended-info-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>نظام إدارة المدارس - الأمان والموثوقية</span>
                        </div>
                    </div>

                    <!-- Back to Login Button -->
                    <a href="{{ route('login') }}" class="btn-back-login">
                        <i class="fas fa-sign-in-alt"></i>
                        محاولة تسجيل الدخول مرة أخرى
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
