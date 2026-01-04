@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-container">
    <h2>إنشاء حساب</h2>
@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST" action="{{ route('register') }}">
    @csrf

    <input type="text" name="name" placeholder="الاسم الكامل" required>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required>

    <button type="submit">تسجيل</button>
</form>


    <p>
        عندك حساب؟
        <a href="{{ route('login') }}">تسجيل الدخول</a>
    </p>
</div>
@endsection
