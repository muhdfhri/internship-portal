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
        Program Magang Resmi
      </div>

      <!-- Main Heading -->
      <h1
        class="font-heading text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.15] tracking-tight mb-5 drop-shadow-lg">
        Platform Pendaftaran<br>
        Magang <span class="text-[#E8C070]">Resmi & Terpercaya</span>
      </h1>

      <!-- Subheading - Extra Wide -->
      <p class="text-white/70 text-base sm:text-lg max-w-5xl mx-auto leading-relaxed mb-8 drop-shadow px-6">
        Platform pendaftaran magang resmi untuk mahasiswa.<br>
        Mudah, cepat, dan terintegrasi.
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

      <!-- Stats - Minimalis -->
      <div class="flex flex-wrap items-center justify-center gap-8 pt-8 border-t border-white/10 max-w-md mx-auto">
        <div class="text-center">
          <div class="text-2xl font-bold text-white drop-shadow">500+</div>
          <div class="text-[11px] text-white/50 uppercase tracking-wider">Alumni</div>
        </div>
        <div class="w-px h-8 bg-white/20"></div>
        <div class="text-center">
          <div class="text-2xl font-bold text-white drop-shadow">12+</div>
          <div class="text-[11px] text-white/50 uppercase tracking-wider">Unit Kerja</div>
        </div>
        <div class="w-px h-8 bg-white/20"></div>
        <div class="text-center">
          <div class="text-2xl font-bold text-white drop-shadow">98%</div>
          <div class="text-[11px] text-white/50 uppercase tracking-wider">Kepuasan</div>
        </div>
      </div>
    </div>

    <!-- Marquee Seamless -->
    <div class="absolute bottom-0 left-0 right-0 bg-black/40 backdrop-blur-sm py-2.5 border-t border-white/10">
      <div class="marquee-wrapper overflow-hidden">
        <div class="marquee-track">
          @php
            $marqueeItems = [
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

  <!-- About Section -->
  <section id="about" class="py-24 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Section Header -->
      <div class="mb-6" data-aos="fade-up">
        <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Alur Pendaftaran</span>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#0A1F3F] mt-2 mb-3">Mudah &amp; Cepat</h2>
        <p class="text-[#6B7FA3] max-w-xl text-base leading-relaxed">
          Ikuti 4 langkah mudah untuk memulai perjalanan magang Anda di Kantor Imigrasi Sumatera Utara.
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
      @if(isset($requirements) && $requirements->count() > 0)
        <div id="internship" class="mt-24" data-aos="fade-up">

          <!-- Section Header -->
          <div class="mb-8">
            <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Kesempatan Terbuka</span>
            <h2 class="font-heading text-3xl font-bold text-[#0A1F3F] mt-2 mb-3">Lowongan Magang Tersedia</h2>
            <p class="text-[#6B7FA3] max-w-xl text-base leading-relaxed">
              Temukan kesempatan magang yang sesuai dengan minat dan kompetensi Anda.
            </p>
          </div>

          <!-- Search and Filter Section -->
          <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.1)] p-5 mb-8 shadow-sm">
            <form id="search-form" method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row gap-4">
              <!-- Search Input -->
              <div class="flex-1">
                <div class="relative">
                  <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#6B7FA3]"></i>
                  <input type="text" name="search" id="search-input" value="{{ request('search') }}"
                    placeholder="Cari berdasarkan posisi..."
                    class="w-full pl-10 pr-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all">
                </div>
              </div>

              <!-- Jurusan Filter -->
              <div class="w-full md:w-64">
                <select name="jurusan" id="jurusan-filter"
                  class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all bg-white">
                  <option value="all">Semua Jurusan</option>
                  @php
                    $allRequirements = \App\Models\InternshipRequirement::where('is_active', true)
                      ->where('deadline', '>=', now())
                      ->get();
                    $jurusanList = collect();
                    foreach ($allRequirements as $req) {
                      $items = explode(',', $req->jurusan ?? '');
                      foreach ($items as $item) {
                        if (trim($item))
                          $jurusanList->push(trim($item));
                      }
                    }
                    $jurusanList = $jurusanList->unique()->sort()->values();
                  @endphp
                  @foreach($jurusanList as $jurusan)
                    <option value="{{ $jurusan }}" {{ request('jurusan') == $jurusan ? 'selected' : '' }}>
                      {{ $jurusan }}
                    </option>
                  @endforeach
                </select>
              </div>

              <!-- Action Buttons -->
              <div class="flex gap-2">
                <button type="submit" id="search-btn"
                  class="px-6 py-3 bg-[#033566] text-white font-semibold rounded-xl hover:bg-[#03305C] transition-all duration-300 shadow-md hover:shadow-lg">
                  <i data-lucide="search" class="w-4 h-4 inline mr-2"></i>
                  Cari
                </button>
                <button type="button" id="reset-btn"
                  class="px-6 py-3 border border-[rgba(3,53,102,0.2)] text-[#033566] font-semibold rounded-xl hover:bg-[#EEF3FA] transition-all duration-300 {{ request('search') || request('jurusan') ? '' : 'hidden' }}">
                  <i data-lucide="x" class="w-4 h-4 inline mr-2"></i>
                  Reset
                </button>
              </div>
            </form>
          </div>

          <!-- Loading Indicator -->
          <div id="grid-loader" class="hidden py-20 flex justify-center items-center">
            <div class="flex flex-col items-center gap-3">
              <div class="w-12 h-12 border-4 border-[#EEF3FA] border-t-[#033566] rounded-full animate-spin"></div>
              <p class="text-[#6B7FA3] text-sm">Memuat data lowongan...</p>
            </div>
          </div>

          <!-- Lowongan Grid -->
          <div id="internship-grid">
            <div class="grid md:grid-cols-2 gap-6">
              @foreach($requirements as $index => $req)
                <a href="{{ route('lowongan.detail', $req->id) }}"
                  class="group block border border-[rgba(3,53,102,0.1)] rounded-2xl p-6 transition-all duration-300 bg-white hover:border-[#033566] hover:shadow-2xl hover:-translate-y-1.5"
                  data-aos="fade-up" data-aos-delay="{{ min(100 * ($index % 6), 500) }}">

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
                      <span class="text-[10px] px-2 py-1 bg-[#EEF3FA] text-[#033566] rounded-full">
                        {{ trim($jurusan) }}
                      </span>
                    @endforeach
                    @if(count($jurusanItems) > 2)
                      <span class="text-[10px] px-2 py-1 bg-[#EEF3FA] text-[#6B7FA3] rounded-full">
                        +{{ count($jurusanItems) - 2 }}
                      </span>
                    @endif
                  </div>

                  <!-- Footer Info -->
                  <div class="border-t border-[#E8E8F0] pt-3 flex items-center justify-between text-[13px]">
                    <div class="flex items-center gap-3 text-[#6B7FA3]">
                      <span class="flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        {{ $req->location ?? 'Medan, Sumut' }}
                      </span>
                      <span class="flex items-center gap-1.5">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        {{ $req->quota }} kuota
                      </span>
                    </div>
                    <span class="flex items-center gap-1.5 text-[#BD934C] font-semibold">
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
                </a>
              @endforeach
            </div>
          </div>

          <!-- Pagination -->
          @if(method_exists($requirements, 'links') && $requirements->hasPages())
            <div class="mt-10">
              <div class="flex justify-center">
                <nav class="inline-flex items-center" aria-label="Page navigation">
                  <ul class="flex items-center gap-2 text-sm" id="pagination-list">
                    {{-- Previous Page Link --}}
                    @if ($requirements->onFirstPage())
                      <li>
                        <span
                          class="flex items-center justify-center text-[#6B7FA3] bg-white border border-[rgba(3,53,102,0.15)] rounded-xl font-medium leading-5 text-sm px-4 py-2 cursor-not-allowed opacity-50">
                          <i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i>
                          Previous
                        </span>
                      </li>
                    @else
                      <li>
                        <a href="javascript:void(0)" data-page="{{ $requirements->currentPage() - 1 }}"
                          class="pagination-link flex items-center justify-center text-[#0A1F3F] bg-white border border-[rgba(3,53,102,0.15)] hover:bg-[#EEF3FA] hover:text-[#033566] hover:border-[#033566] rounded-xl font-medium leading-5 text-sm px-4 py-2 transition-all duration-200">
                          <i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i>
                          Previous
                        </a>
                      </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @php
                      $start = max(1, $requirements->currentPage() - 2);
                      $end = min($requirements->lastPage(), $requirements->currentPage() + 2);

                      if ($start > 1) {
                        echo '<li><a href="javascript:void(0)" data-page="1" class="pagination-link flex items-center justify-center text-[#0A1F3F] bg-white border border-[rgba(3,53,102,0.15)] hover:bg-[#EEF3FA] hover:text-[#033566] hover:border-[#033566] font-medium leading-5 text-sm w-10 h-10 rounded-xl transition-all duration-200">1</a></li>';
                        if ($start > 2) {
                          echo '<li><span class="flex items-center justify-center text-[#6B7FA3] font-medium leading-5 text-sm w-10 h-10">...</span></li>';
                        }
                      }
                    @endphp

                    @for($i = $start; $i <= $end; $i++)
                      @if($i == $requirements->currentPage())
                        <li>
                          <span aria-current="page"
                            class="flex items-center justify-center text-white bg-[#033566] border border-[#033566] font-semibold text-sm w-10 h-10 rounded-xl shadow-md">
                            {{ $i }}
                          </span>
                        </li>
                      @else
                        <li>
                          <a href="javascript:void(0)" data-page="{{ $i }}"
                            class="pagination-link flex items-center justify-center text-[#0A1F3F] bg-white border border-[rgba(3,53,102,0.15)] hover:bg-[#EEF3FA] hover:text-[#033566] hover:border-[#033566] font-medium leading-5 text-sm w-10 h-10 rounded-xl transition-all duration-200">
                            {{ $i }}
                          </a>
                        </li>
                      @endif
                    @endfor

                    @php
                      if ($end < $requirements->lastPage()) {
                        if ($end < $requirements->lastPage() - 1) {
                          echo '<li><span class="flex items-center justify-center text-[#6B7FA3] font-medium leading-5 text-sm w-10 h-10">...</span></li>';
                        }
                        echo '<li><a href="javascript:void(0)" data-page="' . $requirements->lastPage() . '" class="pagination-link flex items-center justify-center text-[#0A1F3F] bg-white border border-[rgba(3,53,102,0.15)] hover:bg-[#EEF3FA] hover:text-[#033566] hover:border-[#033566] font-medium leading-5 text-sm w-10 h-10 rounded-xl transition-all duration-200">' . $requirements->lastPage() . '</a></li>';
                      }
                    @endphp

                    {{-- Next Page Link --}}
                    @if ($requirements->hasMorePages())
                      <li>
                        <a href="javascript:void(0)" data-page="{{ $requirements->currentPage() + 1 }}"
                          class="pagination-link flex items-center justify-center text-[#0A1F3F] bg-white border border-[rgba(3,53,102,0.15)] hover:bg-[#EEF3FA] hover:text-[#033566] hover:border-[#033566] rounded-xl font-medium leading-5 text-sm px-4 py-2 transition-all duration-200">
                          Next
                          <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                        </a>
                      </li>
                    @else
                      <li>
                        <span
                          class="flex items-center justify-center text-[#6B7FA3] bg-white border border-[rgba(3,53,102,0.15)] rounded-xl font-medium leading-5 text-sm px-4 py-2 cursor-not-allowed opacity-50">
                          Next
                          <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                        </span>
                      </li>
                    @endif
                  </ul>
                </nav>
              </div>
            </div>
          @endif
        </div>

        <script>
          document.addEventListener('DOMContentLoaded', function () {
            const gridContainer = document.getElementById('internship-grid');
            const gridLoader = document.getElementById('grid-loader');
            const searchForm = document.getElementById('search-form');
            const searchInput = document.getElementById('search-input');
            const jurusanFilter = document.getElementById('jurusan-filter');
            const resetBtn = document.getElementById('reset-btn');
            const internshipSection = document.getElementById('internship');

            let isLoading = false;

            // Function to reinitialize Lucide icons
            function reinitIcons() {
              // Cek apakah lucide tersedia
              if (typeof lucide !== 'undefined' && lucide.createIcons) {
                lucide.createIcons();
              }
              // Fallback: cek apakah ada window.lucide
              if (typeof window.lucide !== 'undefined' && window.lucide.createIcons) {
                window.lucide.createIcons();
              }
            }

            function loadPage(page, preserveScroll = false) {
              if (isLoading) return;
              isLoading = true;

              // Tampilkan loader, sembunyikan grid
              if (gridContainer) {
                gridContainer.style.minHeight = gridContainer.offsetHeight + 'px';
                gridContainer.style.display = 'none';
              }
              if (gridLoader) gridLoader.classList.remove('hidden');

              // Build URL
              const url = new URL('{{ route("home") }}', window.location.origin);
              url.searchParams.set('page', page);
              if (searchInput && searchInput.value) url.searchParams.set('search', searchInput.value);
              if (jurusanFilter && jurusanFilter.value && jurusanFilter.value !== 'all') url.searchParams.set('jurusan', jurusanFilter.value);

              fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
              })
                .then(response => response.text())
                .then(html => {
                  const parser = new DOMParser();
                  const doc = parser.parseFromString(html, 'text/html');

                  // Update grid
                  const newGrid = doc.getElementById('internship-grid');
                  if (newGrid && gridContainer) {
                    gridContainer.innerHTML = newGrid.innerHTML;
                  }

                  // Update pagination
                  const newPaginationList = doc.getElementById('pagination-list');
                  if (newPaginationList) {
                    const oldPaginationList = document.getElementById('pagination-list');
                    if (oldPaginationList) {
                      oldPaginationList.innerHTML = newPaginationList.innerHTML;
                    }
                  }

                  // Update URL
                  window.history.pushState({ page: page }, '', url.toString());

                  // Re-attach events
                  attachPaginationEvents();

                  // Re-initialize Lucide icons - IMPORTANT!
                  setTimeout(() => {
                    reinitIcons();
                  }, 50);

                  // Re-initialize AOS for new elements
                  if (typeof AOS !== 'undefined') {
                    AOS.refresh();
                  }

                  // Scroll to section
                  if (!preserveScroll && internshipSection) {
                    setTimeout(() => {
                      const offset = 90;
                      const rect = internshipSection.getBoundingClientRect();
                      const scrollTop = window.pageYOffset + rect.top - offset;
                      window.scrollTo({ top: scrollTop, behavior: 'smooth' });
                    }, 150);
                  }
                })
                .catch(error => {
                  console.error('Error:', error);
                  window.location.href = url.toString();
                })
                .finally(() => {
                  isLoading = false;
                  if (gridContainer) {
                    gridContainer.style.display = 'block';
                    gridContainer.style.minHeight = '';
                  }
                  if (gridLoader) gridLoader.classList.add('hidden');
                });
            }

            function attachPaginationEvents() {
              document.querySelectorAll('.pagination-link').forEach(link => {
                const newLink = link.cloneNode(true);
                link.parentNode.replaceChild(newLink, link);
                newLink.addEventListener('click', function (e) {
                  e.preventDefault();
                  const page = this.getAttribute('data-page');
                  if (page && !isLoading) loadPage(parseInt(page), false);
                });
              });
            }

            // Form submit
            if (searchForm) {
              searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                loadPage(1, false);
                if (resetBtn) resetBtn.classList.remove('hidden');
              });
            }

            // Reset button
            if (resetBtn) {
              resetBtn.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                if (jurusanFilter) jurusanFilter.value = 'all';
                loadPage(1, false);
                resetBtn.classList.add('hidden');
              });
            }

            // Show/hide reset button
            function updateResetBtn() {
              if (resetBtn) {
                const hasFilter = (searchInput && searchInput.value) || (jurusanFilter && jurusanFilter.value !== 'all');
                resetBtn.classList.toggle('hidden', !hasFilter);
              }
            }

            if (searchInput) searchInput.addEventListener('input', updateResetBtn);
            if (jurusanFilter) jurusanFilter.addEventListener('change', updateResetBtn);

            attachPaginationEvents();
            updateResetBtn();

            // Browser back/forward
            window.addEventListener('popstate', function (event) {
              const page = event.state?.page || 1;
              loadPage(page, true);
            });

            // Initial icons
            setTimeout(() => {
              reinitIcons();
            }, 100);
          });
        </script>

        <!-- Custom Styling -->
        @push('styles')
          <style>
            @keyframes spin {
              to {
                transform: rotate(360deg);
              }
            }

            .animate-spin {
              animation: spin 0.8s linear infinite;
            }

            .pagination-link {
              cursor: pointer;
              transition: all 0.2s ease;
            }

            #internship-grid {
              transition: opacity 0.3s ease;
              min-height: 400px;
            }

            #grid-loader {
              min-height: 400px;
            }
          </style>
        @endpush

      @else
        <!-- Empty State -->
        <div id="internship" class="mt-24 text-center py-16" data-aos="fade-up">
          <div class="w-24 h-24 mx-auto bg-[#EEF3FA] rounded-full flex items-center justify-center mb-4">
            <i data-lucide="briefcase" class="w-10 h-10 text-[#6B7FA3]"></i>
          </div>
          <h3 class="text-xl font-bold text-[#0A1F3F] mb-2">Tidak Ada Lowongan</h3>
          <p class="text-[#6B7FA3] max-w-md mx-auto">
            @if(request('search') || request('jurusan'))
              Tidak ditemukan lowongan yang sesuai dengan pencarian Anda.
            @else
              Saat ini belum ada program magang yang tersedia. Silakan cek kembali secara berkala.
            @endif
          </p>
          @if(request('search') || request('jurusan'))
            <div class="mt-4">
              <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-[#033566] font-semibold hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Lihat semua lowongan
              </a>
            </div>
          @endif
        </div>
      @endif
    </div>
  </section>

  <!-- FAQ Section -->
  @include('sections.faq')

  <!-- CTA Section - Pengajuan Magang Mandiri -->
  <section class="py-16" style="background-color: #FAFAFA;">
    <div class="container mx-auto px-6 max-w-5xl text-center">

      <!-- Heading -->
      <h2 class="font-heading text-5xl md:text-6xl lg:text-7xl font-bold text-[#0A1F3F] mb-4 leading-tight">
        Butuh Magang <span class="text-[#033566] relative inline-block">
          Lebih Cepat?
          <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 8" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M0 4 Q 50 0 100 4 Q 150 8 200 4" stroke="#E8C070" stroke-width="2.5" fill="none"
              stroke-linecap="round" />
          </svg>
        </span>
      </h2>

      <!-- Description -->
      <p class="text-[#6B7FA3] text-base max-w-lg mx-auto mb-8 leading-relaxed">
        Tidak menemukan lowongan yang sesuai? Ajukan permohonan magang mandiri Anda sekarang.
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