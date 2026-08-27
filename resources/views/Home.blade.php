@extends('layouts.app')

@section('content')

  <!-- Hero Section - Clean & Minimalis dengan Background Image -->
  <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden">

    <!-- Background Image dengan Gradient Shadow Tipis -->
    <div class="absolute inset-0 z-0">
      <img src="{{ asset('/images/gedung.jpeg') }}" alt="Hero Background" class="w-full h-full object-cover">
      <!-- Gradient Shadow Tipis - Overlay halus -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/40"></div>
    </div>

    <!-- Decorative Elements - Minimalis -->
    <div class="absolute top-20 right-10 w-64 h-64 bg-[#E8C070]/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-20 left-10 w-80 h-80 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6 max-w-5xl text-center py-20 lg:py-32" data-aos="fade-up">

      <!-- Badge -->
      <div
        class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white/90 text-[11px] font-semibold px-4 py-1.5 rounded-full mb-6 border border-white/20">
        <span class="w-1.5 h-1.5 bg-[#E8C070] rounded-full"></span>
        Program Magang
      </div>

      <!-- Main Heading -->
      <h1
        class="font-heading text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.15] tracking-tight mb-5 drop-shadow-lg">
        Platform Pendaftaran<br>
        Magang <span class="text-[#E8C070]">Bersertifikat</span>
      </h1>

      <!-- Subheading - Extra Wide -->
      <p class="text-white/70 text-base sm:text-lg max-w-5xl mx-auto leading-relaxed mb-8 drop-shadow px-6">
        Daftarkan dirimu sekarang untuk mengikuti program magang<br>
        di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara
      </p>

      <!-- CTA Buttons -->
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-12">
        <a href="{{ route('user.pendaftaran') }}"
          class="inline-flex items-center gap-2 bg-white text-[#033566] font-semibold text-[14px] px-6 py-3 rounded-xl hover:bg-gray-100 transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5">
          Mulai Pendaftaran
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </a>
        <a href="#about"
          class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white font-semibold text-[14px] px-6 py-3 rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-200">
          Tentang Program
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </a>
      </div>

      <!-- STATS MINIMALIS - DIHAPUS SESUAI PERMINTAAN -->

    </div>

    <!-- Marquee Seamless -->
    <div class="absolute bottom-0 left-0 right-0 bg-black/40 backdrop-blur-sm py-2.5 border-t border-white/10">
      <div class="marquee-wrapper overflow-hidden">
        <div class="marquee-track">
          @php
            $marqueeItems = (isset($pengumuman) && $pengumuman && $pengumuman->count() > 0)
              ? $pengumuman->pluck('judul')->toArray()
              : [
                'PENDAFTARAN DIBUKA',
                'KUOTA TERBATAS',
                'BATCH OKTOBER 2024',
                'MAHASISWA AKTIF MINIMAL SEMESTER 5',
                'PERSYARATAN LENGKAP',
                'DAFTAR SEKARANG JUGA'
              ];
          @endphp

          @foreach($marqueeItems as $item)
            <span class="marquee-item">
              <span class="w-1.5 h-1.5 bg-[#E8C070] rounded-full"></span>
              {{ $item }}
            </span>
          @endforeach

          {{-- Duplicate for seamless effect --}}
          @foreach($marqueeItems as $item)
            <span class="marquee-item">
              <span class="w-1.5 h-1.5 bg-[#E8C070] rounded-full"></span>
              {{ $item }}
            </span>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  @push('styles')
    <style>
      /* Marquee Seamless Styles */
      .marquee-wrapper {
        width: 100%;
        overflow: hidden;
        position: relative;
      }

      .marquee-track {
        display: inline-flex;
        align-items: center;
        gap: 2rem;
        white-space: nowrap;
        animation: marqueeScroll 25s linear infinite;
      }

      .marquee-item {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.5px;
        text-transform: uppercase;
      }

      @keyframes marqueeScroll {
        0% {
          transform: translateX(0);
        }

        100% {
          transform: translateX(-50%);
        }
      }

      .marquee-wrapper:hover .marquee-track {
        animation-play-state: paused;
      }

      /* Smooth edges for marquee */
      .marquee-wrapper::before,
      .marquee-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 40px;
        z-index: 2;
        pointer-events: none;
      }

      .marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, rgba(0, 0, 0, 0.4), transparent);
      }

      .marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, rgba(0, 0, 0, 0.4), transparent);
      }
    </style>
  @endpush

  <section class="py-24 md:py-32" style="background-color: #FAFAFA;">
    <div class="container mx-auto px-6 max-w-6xl text-center">

      <!-- Heading -->
      <h2 class="font-heading text-5xl md:text-6xl lg:text-7xl font-bold text-[#0A1F3F] mb-4 leading-tight">
        Ajukan Magang <span class="text-[#033566] relative inline-block">
          Mandiri Sekarang!
          <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 8" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M0 4 Q 50 0 100 4 Q 150 8 200 4" stroke="#E8C070" stroke-width="2.5" fill="none"
              stroke-linecap="round" />
          </svg>
        </span>
      </h2>

      <!-- Description -->
      <p class="text-[#6B7FA3] text-base max-w-lg mx-auto mb-8 leading-relaxed">
        Raih kesempatan magang impianmu, Ajukan permohonan magang mandiri dan wujudkan karirmu bersama kami.
      </p>

      <!-- Buttons -->
      <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ route('user.pengajuan') }}"
          class="group inline-flex items-center gap-2 bg-[#033566] text-white font-semibold text-sm px-7 py-3 rounded-full hover:bg-[#03305C] transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
          <span>Ajukan Magang Mandiri</span>
          <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- About Section (Alur Pendaftaran) -->
  <section id="about" class="py-24 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Section Header -->
      <div class="mb-6" data-aos="fade-up">
        <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Alur Pendaftaran</span>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#0A1F3F] mt-2 mb-3">Mudah &amp; Cepat</h2>
        <p class="text-[#6B7FA3] max-w-xl text-base leading-relaxed">
          Ikuti 4 langkah mudah untuk memulai perjalanan magang Anda di Kantor Wilayah Direktorat Jenderal Imigrasi
          Sumatera Utara.
        </p>
      </div>

      <!-- Divider -->
      <div class="border-t border-[#E8E8F0] mb-12"></div>

      <!-- 4 Steps Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10" data-aos="fade-up" data-aos-delay="100">

        <!-- Step 1 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="user-plus"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Langkah 1</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Registrasi Akun</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Perwakilan kelompok mendaftar akun dengan mengisi data diri lengkap melalui website kami.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="file-text"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Langkah 2</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Lengkapi Form</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Isi form pendaftaran kelompok beserta data anggota (maksimal 6 orang) secara lengkap dan benar.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="hourglass"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Langkah 3</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Proses Seleksi</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Tim kami akan melakukan seleksi dan menginformasikan hasilnya melalui WhatsApp atau email.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="calendar-check"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Langkah 4</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Konfirmasi &amp; Mulai</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Jika lolos seleksi, lakukan konfirmasi kehadiran dan ikuti arahan teknis dari tim kami.
          </p>
        </div>

      </div>

      <!-- Internship Opportunities -->
      <!-- Internship Opportunities Preview -->
      <div id="internship" class="mt-24" data-aos="fade-up">

        <!-- Section Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
          <div>
            <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Kesempatan Terbuka</span>
            <h2 class="font-heading text-3xl font-bold text-[#0A1F3F] mt-2 mb-3">Lowongan Magang Tersedia</h2>
            <p class="text-[#6B7FA3] max-w-xl text-base leading-relaxed">
              Temukan kesempatan magang resmi yang sesuai dengan minat dan kompetensi Anda.
            </p>
          </div>
          <a href="{{ route('daftar-magang') }}"
            class="inline-flex items-center gap-2 text-sm font-bold text-[#033566] hover:text-[#03305C] hover:underline transition-all self-start md:self-auto">
            <span>Lihat Semua Lowongan</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <!-- Lowongan Grid Preview (6 Latest) -->
        <div id="internship-grid">
          @if(isset($requirements) && $requirements->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
              @foreach($requirements as $index => $req)
                <a href="{{ route('lowongan.detail', $req->id) }}"
                  class="group flex flex-col justify-between border border-[rgba(3,53,102,0.1)] rounded-2xl p-6 transition-all duration-300 bg-white hover:border-[#033566] hover:shadow-xl hover:-translate-y-1.5"
                  data-aos="fade-up" data-aos-delay="{{ min(100 * ($index % 6), 500) }}">

                  <div>
                    <!-- Header with Icon and Badge -->
                    <div class="flex items-start justify-between mb-4">
                      <div
                        class="w-12 h-12 bg-gradient-to-br from-[#033566] to-[#03305C] rounded-xl flex items-center justify-center flex-shrink-0 shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="briefcase" class="w-6 h-6 text-white"></i>
                      </div>
                      <span
                        class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#BD934C] bg-[rgba(232,192,112,0.15)] border border-[rgba(232,192,112,0.4)] px-3 py-1 rounded-full">
                        Terbaru
                      </span>
                    </div>

                    <!-- Posisi -->
                    <h3 class="text-lg font-bold text-[#0A1F3F] mb-2 group-hover:text-[#033566] transition-colors leading-snug">
                      {{ $req->posisi ?? 'Program Magang' }}
                    </h3>

                    <!-- Periode -->
                    <p class="text-[12px] text-[#6B7FA3] mb-3 flex items-center gap-1.5">
                      <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                      {{ $req->period ?? 'Periode Magang' }}
                    </p>

                    <!-- Jurusan -->
                    <div class="flex flex-wrap gap-1.5 mb-4">
                      @php
                        $jurusanItems = explode(',', $req->jurusan ?? '');
                      @endphp
                      @foreach(array_slice($jurusanItems, 0, 2) as $jurusan)
                        <span class="text-[10px] px-2 py-1 bg-[#EEF3FA] text-[#033566] rounded-full font-medium">
                          {{ trim($jurusan) }}
                        </span>
                      @endforeach
                      @if(count($jurusanItems) > 2)
                        <span class="text-[10px] px-2 py-1 bg-[#EEF3FA] text-[#6B7FA3] rounded-full font-medium">
                          +{{ count($jurusanItems) - 2 }}
                        </span>
                      @endif
                    </div>
                  </div>

                  <div>
                    <!-- Footer Info -->
                    <div class="border-t border-[#E8E8F0] pt-3 flex items-center justify-between text-[13px]">
                      <div class="flex items-center gap-3 text-[#6B7FA3]">
                        <span class="flex items-center gap-1.5">
                          <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                          {{ $req->location ?? 'Medan' }}
                        </span>
                        <span class="flex items-center gap-1.5">
                          <i data-lucide="users" class="w-3.5 h-3.5"></i>
                          {{ $req->quota }} kuota
                        </span>
                      </div>
                      <span class="flex items-center gap-1.5 text-[#BD934C] font-semibold text-xs">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        {{ \Carbon\Carbon::parse($req->deadline)->translatedFormat('d M Y') }}
                      </span>
                    </div>

                    <!-- Lihat Detail -->
                    <div class="mt-4 pt-1">
                      <div
                        class="inline-flex items-center gap-2 text-[#033566] font-semibold text-sm group-hover:gap-3 transition-all duration-300">
                        Lihat Detail
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                      </div>
                    </div>
                  </div>
                </a>
              @endforeach
            </div>

            <!-- Prominent CTA Button -->
            <div class="mt-12 text-center">
              <a href="{{ route('daftar-magang') }}"
                class="inline-flex items-center gap-3 px-8 py-3.5 bg-[#033566] text-white font-bold text-sm rounded-full hover:bg-[#03305C] transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                <span>Lihat Semua Lowongan Magang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
            </div>
          @else
            <!-- Empty State Inside Grid -->
            <div class="text-center py-16 bg-white rounded-2xl border border-[rgba(3,53,102,0.1)]">
              <div class="w-20 h-20 mx-auto bg-[#EEF3FA] rounded-full flex items-center justify-center mb-4">
                <i data-lucide="calendar-x" class="w-8 h-8 text-[#6B7FA3]"></i>
              </div>
              <h3 class="text-lg font-bold text-[#0A1F3F] mb-2">Belum Ada Lowongan Magang Tersedia</h3>
              <p class="text-[#6B7FA3] text-sm max-w-md mx-auto mb-6">
                Saat ini belum ada posisi magang aktif. Silakan cek kembali secara berkala atau ajukan magang mandiri.
              </p>
              <a href="{{ route('user.pengajuan') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-[#033566] text-white text-sm font-semibold rounded-xl hover:bg-[#03305C] transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Ajukan Magang Mandiri
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  @include('sections.faq')

@endsection

@push('scripts')
  <script>
    // Active nav link highlighting
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', () => {
      const scrollPos = window.scrollY + 100;
      let current = '';

      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
          current = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active', 'text-primary', 'font-semibold');
        if (link.getAttribute('href') === `#${current}`) {
          link.classList.add('active', 'text-primary', 'font-semibold');
        }
      });
    });
  </script>
@endpush