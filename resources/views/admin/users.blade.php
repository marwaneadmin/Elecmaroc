@php
use App\Models\User;
$users = new User();
$users = $users->get();


@endphp 
@extends('admin.layout')
@section('content')
  <div class="container">
  <h3>categories</h3>
  <form action="{{ url('/create_category') }}" method="post">
    @csrf<section class="page-section">
  <div class="section-title">
    <h2>الأحزاب السياسية</h2>
  </div>

  <div class="info-grid">
    <!-- CARDS الأحزاب -->
  </div>
 
    <section id="ahzab" class="page-section">
      <div class="section-title"><h2>الأحزاب السياسية</h2></div>
      <div class="info-grid">
        <!-- Authenticity and Modernity Party -->
        <a
          href="parties/pam.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/mansouri.jpg"
            alt="فاطمة الزهراء المنصوري"
            class="leader-photo"
          />
          <div class="party-icon">🚜</div>
          <h3>الأصالة والمعاصرة</h3>
          <p>الأمين العام: فاطمة الزهراء المنصوري</p>
          <p>تيار: اجتماعي ليبرالي وسطي</p>
        </a>
        <!-- National Rally of Independents -->
        <a
          href="parties/rni.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/akhannouch.webp"
            alt="عزيز أخنوش"
            class="leader-photo"
          />
          <div class="party-icon">🕊️</div>
          <h3>التجمع الوطني للأحرار</h3>
          <p>الرئيس: عزيز أخنوش</p>
          <p>تيار: ليبرالي (وسط-يمين)</p>
        </a>
        <!-- Istiqlal Party -->
        <a
          href="parties/istiqlal.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/nizar.jpg"
            alt="نزار بركة"
            class="leader-photo"
          />
          <div class="party-icon">⚖️</div>
          <h3>حزب الاستقلال</h3>
          <p>الأمين العام: نزار بركة</p>
          <p>تيار: محافظ وطني</p>
        </a>
        <!-- Socialist Union of Popular Forces -->
        <a
          href="parties/usfp.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/lachgar.jpg"
            alt="إدريس لشكر"
            class="leader-photo"
          />
          <div class="party-icon">🌹</div>
          <h3>الاتحاد الاشتراكي للقوات الشعبية</h3>
          <p>الأمين العام: إدريس لشكر</p>
          <p>تيار: اجتماعي ديمقراطي (يسار وسط)</p>
        </a>
        <!-- Party of Progress and Socialism -->
        <a
          href="parties/pps.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/benabdallah.jpg"
            alt="نبيل بنعبد الله"
            class="leader-photo"
          />
          <div class="party-icon">📖</div>
          <h3>التقدم والاشتراكية</h3>
          <p>الأمين العام: نبيل بنعبد الله</p>
          <p>تيار: يساري اشتراكي</p>
        </a>
        <!-- Justice and Development Party -->
        <a
          href="parties/pjd.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/benkirane.jpg"
            alt="عبد الإله بنكيران"
            class="leader-photo"
          />
          <div class="party-icon">🕯️</div>
          <h3>العدالة والتنمية</h3>
          <p>الأمين العام: عبد الإله بنكيران</p>
          <p>تيار: إسلامي معتدل</p>
        </a>
        <!-- Popular Movement -->
        <a
          href="parties/mp.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/ouzzine.jpg"
            alt="محمد أوزين"
            class="leader-photo"
          />
          <div class="party-icon">🏇</div>
          <h3>الحركة الشعبية</h3>
          <p>الأمين العام: محمد أوزين</p>
          <p>تيار: ليبرالي يهتم بالعالم القروي</p>
        </a>
        <!-- Constitutional Union -->
        <a
          href="parties/uc.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <img
            src="images/leaders/joudar.jpg"
            alt="محمد جودار"
            class="leader-photo"
          />
          <div class="party-icon">🏛️</div>
          <h3>الاتحاد الدستوري</h3>
          <p>الأمين العام: محمد جودار</p>
          <p>تيار: ليبرالي (يمين وسط)</p>
        </a>

        <!-- Democratic and Social Movement (MDS) -->
        <a
          href="parties/mds.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">🟢</div>
          <h3>الحركة الديمقراطية والاجتماعية</h3>
          <p>الأمين العام: عبد الصمد عرشان</p>
          <p>تيار: ملكي محافظ (يمين وسط)</p>
        </a>
        <!-- Unified Socialist Party (PSU) -->
        <a
          href="parties/psu.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">🎓</div>
          <h3>الحزب الاشتراكي الموحد</h3>
          <p>الأمين العام: نبيلة منيب</p>
          <p>تيار: يساري ديمقراطي</p>
        </a>
        <!-- Party of Renaissance and Virtue (PRV) -->
        <a
          href="parties/prv.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">✨</div>
          <h3>حزب النهضة والفضيلة</h3>
          <p>الأمين العام: محمد خالدي</p>
          <p>تيار: إسلامي معتدل</p>
        </a>
        <!-- Moroccan Liberal Party (PML) -->
        <a
          href="parties/pml.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">⚖️</div>
          <h3>الحزب الليبرالي المغربي</h3>
          <p>الأمين العام: غير متوفر</p>
          <p>تيار: ليبرالي</p>
        </a>
        <!-- Moroccan Greens Party (PVM) -->
        <a
          href="parties/pvm.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">🌿</div>
          <h3>حزب الخضر المغربي</h3>
          <p>الأمين العام: غير متوفر</p>
          <p>تيار: بيئي / أخضر</p>
        </a>
        <!-- Green Left Party (PGV) -->
        <a
          href="parties/pgv.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">🌱</div>
          <h3>حزب اليسار الأخضر</h3>
          <p>الأمين العام: غير متوفر</p>
          <p>تيار: يساري بيئي</p>
        </a>
        <!-- Al Ahd Addimocrati Party -->
        <a
          href="parties/al_ahd.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">📜</div>
          <h3>حزب العهد الديمقراطي</h3>
          <p>الأمين العام: غير متوفر</p>
          <p>تيار: غير محدد</p>
        </a>
        <!-- Democratic Society Party (PSD) -->
        <a
          href="parties/psd.html"
          class="info-card center-text"
          style="text-decoration: none; color: inherit"
        >
          <div class="party-icon">🤝</div>
          <h3>حزب المجتمع الديمقراطي</h3>
          <p>الأمين العام: غير متوفر</p>
          <p>تيار: اجتماعي ديمقراطي</p>
        </a>
      </div>
    </section>

  </div>
@endsection