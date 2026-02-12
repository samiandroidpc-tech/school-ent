@extends('auth.layout')

@section('title', 'تسجيل الدخول')
@section('header-title', 'مرحباً بعودتك')
@section('header-subtitle', 'أدخل بياناتك للوصول إلى حسابك')

@section('header-icon')
<i class="fas fa-sign-in-alt"></i>
@endsection

@section('content')
<form method="POST" action="{{ route('login') }}">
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
                   required
                   autofocus>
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
                   placeholder="أدخل كلمة المرور"
                   required>
            <i class="fas fa-lock"></i>
        </div>
    </div>

    <div class="remember-me">
        <label class="remember-me-label">
            <input type="checkbox" id="remember" name="remember">
            تذكرني
        </label>
        <a href="{{ route('password.request') }}" class="forgot-link">
            نسيت كلمة المرور؟
        </a>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="fas fa-sign-in-alt"></i>
        تسجيل الدخول
    </button>
</form>

@endsection
