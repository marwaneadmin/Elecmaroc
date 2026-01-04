@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <h2>تسجيل الدخول</h2>
@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button type="submit">دخول</button>
    </form>
@if (session('success'))
    <div style="color:green; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

    <p>
        ما عندكش حساب؟
        <a href="{{ route('register') }}">سجل دابا</a>
    </p>
</div>
@endsection
