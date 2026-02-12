@extends('auth.layout')

@section('title', 'إنشاء حساب جديد')
@section('header-title', 'إنشاء حساب جديد')
@section('header-subtitle', 'سجل الآن وابدأ استخدام المنصة')

@section('header-icon')
<i class="fas fa-user-plus"></i>
@endsection

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label for="name">
            <i class="fas fa-user"></i>
            الاسم الكامل
        </label>
        <div class="input-icon-wrapper">
            <input type="text"
                   id="name"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="أدخل اسمك الكامل"
                   required
                   autofocus>
            <i class="fas fa-user"></i>
        </div>
    </div>

    <div class="form-group">
        <label for="email">
            <i class="fas fa-envelope"></i>
            البريد الإلكتروني
        </label>
        <div class="input-icon-wrapper">
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="أدخل بريدك الإلكتروني"
                   required>
            <i class="fas fa-envelope"></i>
        </div>
    </div>

    <div class="form-group">
        <label for="password">
            <i class="fas fa-lock"></i>
            كلمة المرور
        </label>
        <div class="input-icon-wrapper">
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control"
                   placeholder="أدخل كلمة المرور (8 أحرف على الأقل)"
                   required>
            <i class="fas fa-lock"></i>
        </div>
    </div>

    <div class="form-group">
        <label for="password_confirmation">
            <i class="fas fa-lock"></i>
            تأكيد كلمة المرور
        </label>
        <div class="input-icon-wrapper">
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="أعد إدخال كلمة المرور"
                   required>
            <i class="fas fa-lock"></i>
        </div>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="fas fa-user-plus"></i>
        إنشاء حساب
    </button>
</form>

<div class="divider">
    <span>أو</span>
</div>

<div class="auth-footer-link">
    <p style="margin: 0;">
        لديك حساب بالفعل؟
        <a href="{{ route('login') }}">تسجيل الدخول</a>
    </p>
</div>
@endsection
