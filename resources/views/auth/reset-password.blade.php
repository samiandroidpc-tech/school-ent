@extends('auth.layout')

@section('title', 'إعادة تعيين كلمة المرور')
@section('header-title', 'إعادة تعيين كلمة المرور')
@section('header-subtitle', 'أدخل كلمة المرور الجديدة')

@section('header-icon')
<i class="fas fa-key"></i>
@endsection

@section('content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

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
                   value="{{ $email ?? old('email') }}"
                   placeholder="أدخل بريدك الإلكتروني"
                   required
                   readonly>
            <i class="fas fa-envelope"></i>
        </div>
    </div>

    <div class="form-group">
        <label for="password">
            <i class="fas fa-lock"></i>
            كلمة المرور الجديدة
        </label>
        <div class="input-icon-wrapper">
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control"
                   placeholder="أدخل كلمة المرور الجديدة (8 أحرف على الأقل)"
                   required>
            <i class="fas fa-lock"></i>
        </div>
    </div>

    <div class="form-group">
        <label for="password_confirmation">
            <i class="fas fa-lock"></i>
            تأكيد كلمة المرور الجديدة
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
        <i class="fas fa-key"></i>
        إعادة تعيين كلمة المرور
    </button>
</form>

<div class="divider">
    <span>أو</span>
</div>

<div class="auth-footer-link">
    <p style="margin: 0;">
        تذكرت كلمة المرور؟
        <a href="{{ route('login') }}">تسجيل الدخول</a>
    </p>
</div>
@endsection
