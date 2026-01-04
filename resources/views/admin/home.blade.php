@extends('admin.layout')

@section('content')
<section class="page-section active-page">

  <div class="hero">

    <div class="hero-text">
      <span class="badge-hash">#استحقاقات_2026</span>

      <h1>
        كل ما تحتاج معرفته عن <br />
        <span>الانتخابات بالمغرب</span>
      </h1>

      <p>
        البوابة الرقمية الموحدة التي تضع بين يديك المعلومات الدقيقة، المساطر
        القانونية، وأدوات المحاكاة لفهم المشهد السياسي والمشاركة بفعالية.
      </p>

      <div class="cta-buttons">
        <a href="{{ url('/infos') }}" class="btn-main">
          أين أصوت؟
        </a>

        <a href="{{ url('/ahzab') }}" class="btn-sec">
          تصفح الأحزاب
        </a>
      </div>
    </div>

    <!-- ✅ HERO VISUAL -->
    <div class="hero-visual-container">
      <div class="hero-card">
        <div style="font-size: 50px; margin-bottom: 15px">🗳️</div>

        <h3>صوتك أمانة</h3>
        <p>8 شتنبر 2026</p>

        <!-- ⏳ TIMER -->
        <div id="election-timer" class="timer">
          <div><span id="days">--</span><small>يوم</small></div>
          <div><span id="hours">--</span><small>ساعة</small></div>
          <div><span id="minutes">--</span><small>دقيقة</small></div>
          <div><span id="seconds">--</span><small>ثانية</small></div>
        </div>
      </div>
    </div>

  </div> <!-- ✅ CLOSE .hero -->

  <!-- ✅ STATS -->
  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
      <span class="stat-number">34</span>
      <span class="stat-label">حزباً سياسياً</span>
    </div>

    <div class="stat-item">
      <div class="stat-icon"><i class="fa-solid fa-chair"></i></div>
      <span class="stat-number">395</span>
      <span class="stat-label">مقعد برلماني</span>
    </div>

    <div class="stat-item">
      <div class="stat-icon"><i class="fa-solid fa-map"></i></div>
      <span class="stat-number">12</span>
      <span class="stat-label">جهة ترابية</span>
    </div>

    <div class="stat-item">
      <div class="stat-icon"><i class="fa-solid fa-id-card"></i></div>
      <span class="stat-number">17M+</span>
      <span class="stat-label">ناخب مسجل</span>
    </div>
  </div>

  <!-- ✅ SERVICES -->
  <div class="section-title"><h2>خدمات سريعة</h2></div>

  <div class="info-grid">
    <a href="{{ url('/admin/posts') }}" class="info-card">
      <i class="fa-solid fa-search card-icon-bg"></i>
      <h3>البحث عن المكتب</h3>
      <p>أدخل رقم بطاقتك الوطنية لمعرفة مكتب التصويت.</p>
    </a>

    <div class="info-card" onclick="toggleChat()">
      <i class="fa-solid fa-robot card-icon-bg"></i>
      <h3>مساعد الانتخابات</h3>
      <p>اسأل أي سؤال حول الانتخابات.</p>
    </div>

    <a href="{{ url('/guide') }}" class="info-card">
      <i class="fa-solid fa-book card-icon-bg"></i>
      <h3>القوانين التنظيمية</h3>
      <p>شرح مبسط لنمط الاقتراع.</p>
    </a>
  </div>
  
    <link
      href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css"
      rel="stylesheet"
    />
    <script type="module">
      import { createChat } from "https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js";

      createChat({
        webhookUrl:
          "https://electionmaroc.app.n8n.cloud/webhook/aa248976-883e-48ec-90c7-6cd9d701872c/chat",
        target: "#n8n-chat",
        showWelcomeScreen: false,

        // ✅ Replace English intro
        initialMessages: [
          "🗳️ مرحبا! أنا مساعد خاص بالانتخابات المغربية. كيف نقدر نعاونك؟",
        ],

        // ✅ Replace UI texts
        i18n: {
          en: {
            title: "🤖 مساعد الانتخابات",
            subtitle: "اسألني أي سؤال حول الانتخابات المغربية",
            inputPlaceholder: "اكتب سؤالك حول الانتخابات...",
          },
        },
      });
    </script>

</section>
@endsection
