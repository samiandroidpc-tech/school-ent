@extends('auth.layout')

@section('title', 'استعادة كلمة المرور')
@section('header-title', 'استعادة كلمة المرور')
@section('header-subtitle', 'أدخل بريدك الإلكتروني لاستعادة حسابك')

@section('header-icon')
<i class="fas fa-key"></i>
@endsection

@section('content')
<div style="padding: 1rem; background: #eff6ff; border-radius: 12px; margin-bottom: 1.5rem; border: 1px solid #bfdbfe;">
    <p style="margin: 0; font-size: 0.9rem; color: #1e40af;">
        <i class="fas fa-info-circle" style="margin-left: 0.5rem;"></i>
        أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور.
    </p>
</div>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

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

    <button type="submit" class="btn btn-auth">
        <i class="fas fa-paper-plane"></i>
        إرسال رابط استعادة كلمة المرور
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
