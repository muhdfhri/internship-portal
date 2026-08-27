@extends('layouts.app')

@section('content')
  <!-- Hero Section - Clean & Minimalis dengan Background Image -->
  <section id="hero" class="relative min-h-[60vh] flex items-center justify-center overflow-hidden pt-28 pb-20">

    <!-- Background Image dengan Gradient Shadow Tipis -->
    <div class="absolute inset-0 z-0">
      <img src="{{ asset('/images/gedung.jpeg') }}" alt="Hero Background" class="w-full h-full object-cover">
      <!-- Gradient Shadow Overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-black/30"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-transparent to-black/50"></div>
    </div>

    <!-- Decorative Elements - Minimalis -->
    <div class="absolute top-10 right-10 w-64 h-64 bg-[#E8C070]/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-10 left-10 w-80 h-80 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6 max-w-5xl text-center py-12" data-aos="fade-up">

      <!-- Badge -->
      <div
        class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white/90 text-[11px] font-semibold px-4 py-1.5 rounded-full mb-6 border border-white/20">
        <span class="w-1.5 h-1.5 bg-[#E8C070] rounded-full"></span>
        Informasi Program
      </div>

      <!-- Main Heading -->
      <h1
        class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white leading-[1.15] tracking-tight mb-5 drop-shadow-lg">
        Sistem Informasi &amp;<br>
        Aplikasi <span class="text-[#E8C070]">Anak Magang</span> (SiAMang)
      </h1>

      <!-- Subheading -->
      <p class="text-white/70 text-base sm:text-lg max-w-3xl mx-auto leading-relaxed mb-8 drop-shadow px-4">
        Portal terpadu pengajuan dan pengelolaan magang di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara.
      </p>

      <!-- CTA Buttons -->
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="{{ route('user.pendaftaran') }}"
          class="inline-flex items-center gap-2 bg-white text-[#033566] font-semibold text-[14px] px-6 py-3 rounded-xl hover:bg-gray-100 transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5">
          <i data-lucide="briefcase" class="w-4 h-4"></i> Lihat Lowongan Magang
        </a>
        <a href="{{ route('user.pengajuan') }}"
          class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white font-semibold text-[14px] px-6 py-3 rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-200">
          <i data-lucide="file-plus" class="w-4 h-4"></i> Pengajuan Magang Mandiri
        </a>
      </div>

    </div>
  </section>

  <!-- Overview & Visi Misi Section (Corporate Style) -->
  <section class="py-24 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Section Header -->
      <div class="mb-6" data-aos="fade-up">
        <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Tentang SiAMang</span>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#0A1F3F] mt-2 mb-3">Visi &amp; Komitmen Pelayanan</h2>
        <p class="text-[#6B7FA3] max-w-3xl text-base md:text-lg leading-relaxed">
          SiAMang dikembangkan untuk memberikan kemudahan, transparansi, serta kepastian administrasi bagi seluruh calon peserta magang.
        </p>
      </div>

      <!-- Divider -->
      <div class="border-t border-[#E8E8F0] mb-12"></div>

      <!-- 2 Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-10" data-aos="fade-up" data-aos-delay="100">
        <!-- Card 1 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="target"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Tujuan Utama</span>
          </div>
          <h3 class="text-lg font-bold text-[#0A1F3F] mb-2">Digitalisasi Administrasi Magang</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Mentransformasi proses pendaftaran magang konvensional menjadi ekosistem digital terintegrasi. Sistem ini memastikan setiap calon peserta mendapatkan kepastian informasi kuota, kejelasan jadwal, serta kemudahan pelacakan berkas secara real-time.
          </p>
        </div>

        <!-- Card 2 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="sparkles"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Standar Pelayanan</span>
          </div>
          <h3 class="text-lg font-bold text-[#0A1F3F] mb-2">Transparan &amp; Profesional</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara berkomitmen menyediakan fasilitas pembelajaran kerja lapangan yang profesional, aman, dan inklusif bagi pelajar serta mahasiswa di seluruh Indonesia.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Jalur Pendaftaran Section (Corporate Style) -->
  <section class="py-24" style="background-color: #FAFAFA;">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Section Header -->
      <div class="mb-6" data-aos="fade-up">
        <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Pilihan Program</span>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#0A1F3F] mt-2 mb-3">Dua Jalur Pendaftaran</h2>
        <p class="text-[#6B7FA3] max-w-3xl text-base leading-relaxed">
          Pilih jalur magang yang paling sesuai dengan kebutuhan akademik atau instansi Anda.
        </p>
      </div>

      <!-- Divider -->
      <div class="border-t border-[#E8E8F0] mb-12"></div>

      <!-- Jalur Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8" data-aos="fade-up" data-aos-delay="100">

        <!-- Jalur Resmi / Non-Mandiri -->
        <div
          class="group border border-[rgba(3,53,102,0.1)] bg-white rounded-2xl p-8 transition-all duration-300 hover:border-[#033566] hover:shadow-xl">
          <div class="flex items-center justify-between mb-5">
            <div
              class="w-10 h-10 rounded-lg bg-[#EEF3FA] flex items-center justify-center group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="briefcase"
                class="w-5 h-5 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#033566] bg-[#EEF3FA] px-3 py-1 rounded-full">
              Resmi / Non-Mandiri
            </span>
          </div>
          <h3 class="text-xl font-bold text-[#0A1F3F] mb-3 group-hover:text-[#033566] transition-colors">Lowongan Magang Resmi</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed mb-6">
            Program magang yang dibuka secara berkala dengan alokasi kuota, posisi spesifik, dan periode yang telah ditetapkan oleh pengelola instansi.
          </p>
          <ul class="space-y-2.5 text-xs text-[#6B7FA3] mb-6">
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Jadwal & Kuota Terstruktur</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Posisi & Spesifikasi Jurusan</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Pendaftaran Individu Berbasis Kuota</span>
            </li>
          </ul>
          <a href="{{ route('daftar-magang') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#033566] group-hover:gap-3 transition-all duration-300">
            <span>Lihat Daftar Lowongan</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <!-- Jalur Mandiri -->
        <div
          class="group border border-[rgba(3,53,102,0.1)] bg-white rounded-2xl p-8 transition-all duration-300 hover:border-[#033566] hover:shadow-xl">
          <div class="flex items-center justify-between mb-5">
            <div
              class="w-10 h-10 rounded-lg bg-[#EEF3FA] flex items-center justify-center group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="file-text"
                class="w-5 h-5 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#BD934C] bg-[rgba(232,192,112,0.15)] border border-[rgba(232,192,112,0.4)] px-3 py-1 rounded-full">
              Jalur Mandiri
            </span>
          </div>
          <h3 class="text-xl font-bold text-[#0A1F3F] mb-3 group-hover:text-[#033566] transition-colors">Pengajuan Magang Mandiri</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed mb-6">
            Jalur pengajuan fleksibel bagi mahasiswa atau sekolah yang ingin mengajukan permohonan magang dengan membawa proposal dan surat pengantar instansi.
          </p>
          <ul class="space-y-2.5 text-xs text-[#6B7FA3] mb-6">
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Jadwal Pelaksanaan Fleksibel</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Mendukung Tim Kelompok (s.d. 10 Anggota)</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
              <span>Permohonan Menggunakan Surat Pengantar Kampus</span>
            </li>
          </ul>
          <a href="{{ route('user.pengajuan') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#033566] group-hover:gap-3 transition-all duration-300">
            <span>Buat Pengajuan Mandiri</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Fitur Utama Section (Corporate Style Grid) -->
  <section class="py-24 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Section Header -->
      <div class="mb-6" data-aos="fade-up">
        <span class="text-sm font-semibold text-[#BD934C] tracking-wide uppercase">Layanan Terpadu</span>
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-[#0A1F3F] mt-2 mb-3">Keunggulan Sistem SiAMang</h2>
        <p class="text-[#6B7FA3] max-w-xl text-base leading-relaxed">
          Fitur-fitur unggulan yang memberikan kenyamanan dan kepastian bagi calon anak magang.
        </p>
      </div>

      <!-- Divider -->
      <div class="border-t border-[#E8E8F0] mb-12"></div>

      <!-- 6 Grid Items (Style Alur Pendaftaran) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10" data-aos="fade-up" data-aos-delay="100">

        <!-- Item 1 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="clock"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Real-Time</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Pelacakan Status</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Pantau status pendaftaran dari verifikasi berkas hingga pengumuman penerimaan secara transparan.
          </p>
        </div>

        <!-- Item 2 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="file-check"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Digital</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Manajemen PDF</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Unggah dan pratinjau CV, Transkrip Nilai, serta Surat Pengantar secara langsung dari aplikasi.
          </p>
        </div>

        <!-- Item 3 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="shield-check"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Keamanan</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Validasi Silang</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Sistem terintegrasi yang memproteksi dan mencegah bentrok pendaftaran ganda antar program magang.
          </p>
        </div>

        <!-- Item 4 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="printer"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Dokumen</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Cetak Bukti Otomatis</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Generasi bukti kelulusan & pendaftaran resmi dalam bentuk file PDF yang siap diunduh dan dicetak.
          </p>
        </div>

        <!-- Item 5 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="users"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Kolaborasi</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Dukungan Kelompok</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Dapat menambahkan hingga 10 anggota dalam satu kali pengajuan permohonan magang mandiri.
          </p>
        </div>

        <!-- Item 6 -->
        <div class="group">
          <div class="flex items-center gap-3 mb-3">
            <div
              class="w-9 h-9 rounded-lg bg-[#EEF3FA] flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
              <i data-lucide="lock"
                class="w-4 h-4 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
            </div>
            <span class="text-[13px] font-bold text-[#033566] tracking-wider uppercase">Autentikasi</span>
          </div>
          <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-2">Verifikasi OTP Email</h3>
          <p class="text-[#6B7FA3] text-sm leading-relaxed">
            Sistem registrasi terlindungi dengan pengiriman kode OTP ke email pengguna untuk menjamin keamanan akun.
          </p>
        </div>

      </div>

    </div>
  </section>
@endsection
