<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Auth')</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

    <!-- Background animation -->
    <div class="bg-election"></div>

    <!-- Page Content -->
    <div class="auth-wrapper">
        @yield('content')
    </div>

</body>
</html>
