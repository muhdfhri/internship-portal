<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Daftar Lowongan Magang - SiAMang</title>
  <meta name="description" content="Daftar Lowongan Magang">
  <meta name="keywords" content="Magang, Pendaftaran, Imigrasi">
  <link href="{{ asset('bootslander/assets/img/Logo.png') }}" rel="icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <link href="{{ asset('bootslander/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('bootslander/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('bootslander/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('bootslander/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('bootslander/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('Bootslander/assets/css/main.css') }}">
</head>

<body class="index-page">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="{{ url('/') }}" class="logo d-flex align-items-center">
        <img src="{{ asset('bootslander/assets/img/fix.jpg') }}" alt="Logo">

        <div class="text-container d-flex flex-column align-items-start ms-2">
          <h1 class="sitename">SiAMang</h1>
          <span class="description-title">Sistem Informasi Anak Magang</span>
        </div>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero">Beranda</a></li>
          <li><a href="#about">Alur Pendaftaran</a></li>

          @auth
            <li>
              <a href="{{ route('user.pendaftaran') }}" class="btn-user">
                <i class="bi bi-speedometer2 me-1"></i>
                <span>Dashboard</span>
              </a>
            </li>
          @else
            <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
            <li><a href="{{ route('register') }}" class="btn-register">Daftar</a></li>
          @endauth
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">

    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section">
      <div class="container">
        <div class="breadcrumb-title" data-aos="fade-up" data-aos-delay="100">
          <h1>Daftar Lowongan Magang</h1>
          <p>Temukan berbagai kesempatan magang resmi dari Kantor Wilayah Imigrasi Sumatera Utara</p>
        </div>
      </div>
    </section>

    <!-- Daftar Lowongan Section -->
    <section id="daftar-lowongan" class="daftar-lowongan section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Filter & Stats Header -->
        <div class="filter-header" data-aos="fade-up">
          <div class="stats-info">
            <i class="bi bi-briefcase-fill"></i>
            <span><strong>{{ $requirements->count() }}</strong> Lowongan Tersedia</span>
          </div>
          <div class="view-options">
            <button class="view-btn active" data-view="grid">
              <i class="bi bi-grid-3x3-gap-fill"></i>
            </button>
            <button class="view-btn" data-view="list">
              <i class="bi bi-list-ul"></i>
            </button>
          </div>
        </div>

        @if($requirements->count() > 0)
          <!-- Grid Lowongan -->
          <div class="lowongan-grid-container" data-aos="fade-up" data-aos-delay="200">
            @foreach($requirements as $index => $requirement)
              <a href="{{ route('lowongan.detail', $requirement->id) }}" class="text-decoration-none">
                <div class="lowongan-grid-card" data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 50) }}">
                  <!-- Badge Status -->
                  <div class="badge-container">
                    @if(\Carbon\Carbon::parse($requirement->deadline)->isFuture())
                      <span class="badge-status-open">Dibuka</span>
                    @else
                      <span class="badge-status-closed">Ditutup</span>
                    @endif
                  </div>

                  <!-- Logo Section -->
                  <div class="card-logo-section">
                    <div class="logo-circle-medium">
                      <i class="bi bi-building"></i>
                    </div>
                  </div>

                  <!-- Content Section -->
                  <div class="card-content">
                    <!-- Company Info -->
                    <div class="company-badge">
                      <i class="bi bi-briefcase"></i>
                      <span>{{ Str::limit($requirement->company ?? 'Kanwil Imigrasi Sumut', 30) }}</span>
                    </div>

                    <!-- Title -->
                    <h3 class="card-title">{{ Str::limit($requirement->title ?? 'Program Magang', 60) }}</h3>

                    <!-- Info Details -->
                    <div class="card-details">
                      <div class="detail-row">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>{{ Str::limit($requirement->location, 25) }}</span>
                      </div>
                      <div class="detail-row">
                        <i class="bi bi-calendar-week"></i>
                        <span>{{ $requirement->period }}</span>
                      </div>
                      <div class="detail-row">
                        <i class="bi bi-people-fill"></i>
                        <span>{{ $requirement->quota }} kuota • {{ $requirement->pendaftaranMagang->count() ?? 0 }}
                          pendaftar</span>
                      </div>
                    </div>

                    <!-- Deadline -->
                    <div class="card-deadline">
                      <i class="bi bi-clock-fill"></i>
                      <span>Berakhir: {{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d M Y') }}</span>
                    </div>

                    <!-- Progress Bar -->
                    @php
                      $pendaftar = $requirement->pendaftaranMagang->count() ?? 0;
                      $percentage = $requirement->quota > 0 ? min(($pendaftar / $requirement->quota) * 100, 100) : 0;
                    @endphp
                    <div class="card-progress">
                      <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $percentage }}%"></div>
                      </div>
                      <span class="progress-text">{{ number_format($percentage, 0) }}% terisi</span>
                    </div>
                  </div>

                  <!-- Action Footer -->
                  <div class="card-footer-action">
                    <span class="view-detail-link">
                      Lihat Detail <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
              </a>
            @endforeach
          </div>

          <!-- Pagination -->
          <div class="pagination-container" data-aos="fade-up" data-aos-delay="300">
            {{ $requirements->links('pagination::bootstrap-5') }}
          </div>

        @else
          <!-- Empty State -->
          <div class="empty-state" data-aos="fade-up">
            <div class="empty-icon">
              <i class="bi bi-inbox"></i>
            </div>
            <h3>Tidak Ada Lowongan Tersedia</h3>
            <p>Saat ini belum ada lowongan magang yang dibuka. Silakan cek kembali di lain waktu.</p>
            <a href="{{ route('home') }}" class="btn-back-home">
              <i class="bi bi-house-door"></i> Kembali ke Beranda
            </a>
          </div>
        @endif

      </div>
    </section>

  </main>

  <footer id="footer" class="footer dark-background">
    <div class="container copyright text-center">
      <p>© <strong class="px-1 sitename">Pendaftaran Magang</strong> All Rights Reserved</p>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>

  <script src="{{ asset('bootslander/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('bootslander/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('bootslander/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('bootslander/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('Bootslander/assets/js/main.js') }}"></script>


  <style>
    /* Breadcrumb Section */
    .breadcrumb-section {
      padding: 60px 0 60px;
      background: linear-gradient(135deg, var(--imigrasi-navy) 0%, var(--imigrasi-blue) 50%, var(--imigrasi-light-blue) 100%);
      position: relative;
      overflow: hidden;
    }

    .breadcrumb-section::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 100%;
      height: 200%;
      background: radial-gradient(circle, rgba(26, 204, 141, 0.15) 0%, transparent 70%);
      pointer-events: none;
    }

    .breadcrumb-custom {
      background: transparent;
      padding: 0;
      margin: 0 0 25px 0;
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .breadcrumb-custom .breadcrumb-item {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
    }

    .breadcrumb-custom .breadcrumb-item a {
      color: #ffffff;
      text-decoration: none;
      transition: all 0.3s;
    }

    .breadcrumb-custom .breadcrumb-item a:hover {
      color: var(--imigrasi-green);
    }

    .breadcrumb-custom .breadcrumb-item.active {
      color: var(--imigrasi-green);
    }

    .breadcrumb-custom .breadcrumb-item+.breadcrumb-item::before {
      content: "›";
      color: rgba(255, 255, 255, 0.6);
      padding: 0 8px;
    }

    .breadcrumb-title h1 {
      color: white;
      font-size: 42px;
      font-weight: 800;
      margin-bottom: 12px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .breadcrumb-title p {
      color: rgba(255, 255, 255, 0.9);
      font-size: 18px;
      margin: 0;
    }

    /* Daftar Lowongan Section */
    .daftar-lowongan {
      padding: 80px 0;
      background: linear-gradient(135deg, #f8f9fe 0%, #ffffff 50%, #f8f9fe 100%);
    }

    /* Filter Header */
    .filter-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
      padding: 25px 30px;
      background: var(--surface-color);
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      border: 2px solid #e8e8e8;
    }

    .stats-info {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 16px;
      color: #555;
    }

    .stats-info i {
      font-size: 24px;
      color: var(--imigrasi-green);
    }

    .view-options {
      display: flex;
      gap: 10px;
    }

    .view-btn {
      width: 42px;
      height: 42px;
      border: 2px solid #e0e0e0;
      background: white;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
      color: #999;
      font-size: 18px;
    }

    .view-btn:hover {
      border-color: var(--imigrasi-light-blue);
      color: var(--imigrasi-light-blue);
    }

    .view-btn.active {
      background: var(--imigrasi-light-blue);
      border-color: var(--imigrasi-light-blue);
      color: white;
    }

    /* Grid Container - 4 kolom */
    .lowongan-grid-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-bottom: 50px;
    }

    /* Card Design */
    .lowongan-grid-card {
      background: var(--surface-color);
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      border: 2px solid #e8e8e8;
      position: relative;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .lowongan-grid-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 35px rgba(7, 88, 187, 0.15);
      border-color: var(--imigrasi-light-blue);
    }

    /* Badge Status */
    .badge-container {
      position: absolute;
      top: 15px;
      right: 15px;
      z-index: 2;
    }

    .badge-status-open {
      background: linear-gradient(135deg, #00d4aa 0%, #1acc8d 100%);
      color: white;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      box-shadow: 0 3px 10px rgba(26, 204, 141, 0.3);
    }

    .badge-status-closed {
      background: linear-gradient(135deg, #ff6b6b 0%, #d63031 100%);
      color: white;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      box-shadow: 0 3px 10px rgba(214, 48, 49, 0.3);
    }

    /* Logo Section */
    .card-logo-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 40px 20px 30px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .logo-circle-medium {
      width: 85px;
      height: 85px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      border: 3px solid var(--imigrasi-light-blue);
    }

    .logo-circle-medium i {
      font-size: 36px;
      color: var(--imigrasi-light-blue);
    }

    /* Content */
    .card-content {
      padding: 22px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .company-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      background: color-mix(in srgb, var(--imigrasi-light-blue), transparent 95%);
      border-radius: 8px;
      width: fit-content;
      margin-bottom: 12px;
    }

    .company-badge i {
      font-size: 13px;
      color: var(--imigrasi-light-blue);
    }

    .company-badge span {
      font-size: 12px;
      font-weight: 600;
      color: var(--imigrasi-blue);
    }

    .card-title {
      font-size: 17px;
      font-weight: 700;
      color: var(--heading-color);
      margin-bottom: 16px;
      line-height: 1.4;
      min-height: 48px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .card-details {
      margin-bottom: 16px;
    }

    .detail-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
      font-size: 13px;
      color: #666;
    }

    .detail-row:last-child {
      margin-bottom: 0;
    }

    .detail-row i {
      font-size: 14px;
      color: var(--imigrasi-green);
      width: 18px;
    }

    .card-deadline {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 14px;
      background: linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);
      border-radius: 8px;
      border-left: 3px solid #ff6b6b;
      margin-bottom: 16px;
    }

    .card-deadline i {
      font-size: 15px;
      color: #ff6b6b;
    }

    .card-deadline span {
      font-size: 12px;
      font-weight: 600;
      color: #d63031;
    }

    /* Progress */
    .card-progress {
      margin-top: auto;
    }

    .progress-bar {
      width: 100%;
      height: 8px;
      background: #e0e0e0;
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 6px;
    }

    .progress-fill {
      height: 100%;
      background: linear-gradient(to right, var(--imigrasi-green), var(--imigrasi-light-blue));
      transition: width 0.5s ease;
      border-radius: 10px;
    }

    .progress-text {
      font-size: 11px;
      color: #999;
    }

    /* Card Footer */
    .card-footer-action {
      padding: 18px 22px;
      background: linear-gradient(135deg, #f8f9fe 0%, #ffffff 100%);
      border-top: 2px solid #f0f0f0;
    }

    .view-detail-link {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      color: var(--imigrasi-light-blue);
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s;
    }

    .lowongan-grid-card:hover .view-detail-link {
      color: var(--imigrasi-green);
      gap: 12px;
    }

    /* Pagination */
    .pagination-container {
      display: flex;
      justify-content: center;
      margin-top: 50px;
    }

    .pagination-container .pagination {
      gap: 8px;
    }

    .pagination-container .page-link {
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      color: var(--imigrasi-blue);
      padding: 10px 16px;
      font-weight: 600;
      transition: all 0.3s;
    }

    .pagination-container .page-link:hover {
      background: var(--imigrasi-light-blue);
      border-color: var(--imigrasi-light-blue);
      color: white;
    }

    .pagination-container .page-item.active .page-link {
      background: var(--imigrasi-blue);
      border-color: var(--imigrasi-blue);
      color: white;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
    }

    .empty-icon {
      width: 120px;
      height: 120px;
      background: linear-gradient(135deg, var(--imigrasi-light-blue) 0%, var(--imigrasi-blue) 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 30px;
      box-shadow: 0 10px 30px rgba(7, 88, 187, 0.2);
    }

    .empty-icon i {
      font-size: 55px;
      color: white;
    }

    .empty-state h3 {
      font-size: 28px;
      font-weight: 700;
      color: var(--heading-color);
      margin-bottom: 15px;
    }

    .empty-state p {
      font-size: 16px;
      color: #666;
      margin-bottom: 30px;
    }

    .btn-back-home {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 30px;
      background: var(--imigrasi-green);
      color: white;
      text-decoration: none;
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s;
      box-shadow: 0 6px 20px rgba(26, 204, 141, 0.3);
    }

    .btn-back-home:hover {
      background: #00d4aa;
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(26, 204, 141, 0.4);
      color: white;
    }

    /* Responsive */
    @media (max-width: 1400px) {
      .lowongan-grid-container {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media (max-width: 992px) {
      .lowongan-grid-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
      }

      .breadcrumb-title h1 {
        font-size: 32px;
      }

      .breadcrumb-title p {
        font-size: 16px;
      }

      .filter-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
    }

    @media (max-width: 576px) {
      .lowongan-grid-container {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .breadcrumb-title h1 {
        font-size: 26px;
      }

      .card-title {
        font-size: 16px;
        min-height: auto;
      }

      .logo-circle-medium {
        width: 70px;
        height: 70px;
      }

      .logo-circle-medium i {
        font-size: 30px;
      }
    }
  </style>

</body>

</html>