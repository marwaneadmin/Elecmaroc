<nav class="navbar">
    <a href="{{ route('home') }}" class="logo">
        ElecMaroc <span>2026</span>
    </a>

    <div class="nav-links">
        <a class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">الرئيسية</a>
        <a class="nav-item {{ request()->routeIs('infos') ? 'active' : '' }}" href="{{ route('infos') }}">معلومات عامة</a>
        <a class="nav-item {{ request()->routeIs('ahzab') ? 'active' : '' }}" href="{{ route('ahzab') }}">الأحزاب</a>
        <a class="nav-item {{ request()->routeIs('results') ? 'active' : '' }}" href="{{ route('results') }}">النتائج</a>
        <a class="nav-item {{ request()->routeIs('guide') ? 'active' : '' }}" href="{{ route('guide') }}">دليل الناخب</a>

      @auth
<form method="POST" action="{{ route('logout') }}" class="logout-form">
    @csrf
    <button type="submit" class="logout-btn">تسجيل الخروج</button>
</form>
@endauth

    </div>
</nav>
