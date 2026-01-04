@php
use App\Models\Category;
$categories = new Category();
$categories = $categories->get();


@endphp 
@extends('admin.layout')
@section('content')
  <div class="container">
  <h3>posts</h3>
  <form action="{{ url('/admin/posts') }}" method="post" enctype="multipart/form-data">
    @csrf  <section class="page-section">
  <div class="section-title">
    <h2>أجندة الانتخابات</h2>
    <p>المواعيد الهامة</p>
  </div>


    <section id="infos" class="page-section">
      <div class="section-title">
        <h2>أجندة الانتخابات</h2>
        <p>المواعيد الهامة التي يجب عليك تذكرها</p>
      </div>
      <div class="timeline">
        <div class="time-box left">
          <div class="time-content">
            <span class="date-badge">1-30 يونيو 2026</span>
            <h3>التسجيل في اللوائح</h3>
            <p>فترة مراجعة اللوائح الانتخابية وتسجيل الناخبين الجدد.</p>
          </div>
        </div>
        <div class="time-box right">
          <div class="time-content">
            <span class="date-badge">غشت 2026</span>
            <h3>إيداع الترشيحات</h3>
            <p>الفترة المخصصة للأحزاب لتقديم مرشحيها.</p>
          </div>
        </div>
        <div class="time-box left">
          <div class="time-content">
            <span class="date-badge">26 غشت - 7 شتنبر</span>
            <h3>الحملة الانتخابية</h3>
            <p>الفترة الرسمية للدعاية الانتخابية وتقديم البرامج.</p>
          </div>
        </div>
        <div class="time-box right">
          <div class="time-content">
            <span class="date-badge active-date">8 شتنبر 2026</span>
            <h3>يوم الاقتراع</h3>
            <p>التوجه لصناديق الاقتراع من 8 صباحاً إلى 7 مساءً.</p>
          </div>
        </div>
      </div>
      <div class="search-box-container">
        <h3>التحقق من التسجيل</h3>
        <input type="text" placeholder="رقم البطاقة الوطنية (مثال: K123456)" />
        <button class="btn-main">بحث</button>
      </div>

      <!-- Map search: user enters city and region and gets a link to the polling station map -->
      <div class="map-box">
        <h3>العثور على مكتب التصويت حسب المدينة والجهة</h3>
        <input type="text" id="cityInput" placeholder="المدينة (مثال: طنجة)" />
        <input
          type="text"
          id="regionInput"
          placeholder="الجهة (مثال: طنجة-تطوان-الحسيمة)"
        />
        <button class="btn-main" onclick="generateMapLink()">
          أظهر موقع المكتب
        </button>
        <div id="mapResult"></div>
      </div>
    </section>

  </form>
  </div>
@endsection