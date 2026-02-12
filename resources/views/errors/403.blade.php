<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تنبيه: صلاحية محدودة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { background: #f1f5f9; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 1rem; }
        .error-card { background: white; width: 100%; max-width: 400px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; overflow: hidden; }
        .error-header { padding: 1rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem; font-weight: 700; color: #1e293b; }
        .error-body { padding: 2rem 1.5rem; text-align: center; }
        .error-icon { font-size: 3rem; color: #ef4444; margin-bottom: 1rem; }
        .error-title { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .error-text { color: #64748b; font-size: 0.95rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-header">
            <i class="fas fa-shield-alt"></i> تنبيه نظام الصلاحيات
        </div>
        <div class="error-body">
            <div class="error-icon"><i class="fas fa-lock"></i></div>
            <div class="error-title">غير مصرح لك</div>
            <div class="error-text">عذراً، لا تملك الصلاحية الكافية لتنفيذ هذا الإجراء.</div>
            <a href="{{ url()->previous() }}" class="btn" style="width: 100%;">
                <i class="fas fa-arrow-right"></i> العودة للخلف
            </a>
        </div>
    </div>
</body>
</html>
