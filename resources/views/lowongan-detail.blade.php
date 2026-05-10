@extends('layouts.app')

@section('content')
  @php
    $pendaftar = $requirement->pendaftaranMagang()->where('status', 'diterima')->count();
    $sisaKuota = $requirement->quota - $pendaftar;
    $percentage = $requirement->quota > 0 ? min(($pendaftar / $requirement->quota) * 100, 100) : 0;
    $daysLeft = now()->diffInDays($requirement->deadline, false);
    $isOpen = $requirement->is_active && $requirement->deadline >= now();

    // Cek status user jika sudah login
    $userStatus = null;
    $hasApplied = false;
    $canApply = false;
    $activeApplications = 0;
    $remainingQuota = 0;

    if (Auth::check()) {
      $userStatus = \App\Models\PendaftaranMagang::getUserApplicationStatus(Auth::id());
      $hasApplied = \App\Models\PendaftaranMagang::hasAppliedToRequirement(Auth::id(), $requirement->id);
      $canApply = \App\Models\PendaftaranMagang::canApply(Auth::id()) && !$hasApplied && $sisaKuota > 0 && $isOpen;
      $activeApplications = \App\Models\PendaftaranMagang::countUserActiveApplications(Auth::id());
      $remainingQuota = \App\Models\PendaftaranMagang::getRemainingApplicationQuota(Auth::id());
    }
  @endphp

  <!-- Breadcrumb Section -->
  <section class="relative overflow-hidden bg-gradient-to-br from-[#033566] via-[#03305C] to-[#0A1F3F] pt-32 pb-20">
    <div class="absolute inset-0 bg-[url('/images/pattern-dots.png')] opacity-5"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-[#E8C070]/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 max-w-6xl relative z-10">
      <div class="text-center" data-aos="fade-up">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full mb-4">
          <span class="w-1.5 h-1.5 bg-[#E8C070] rounded-full"></span>
          <span class="text-[10px] font-semibold text-[#E8C070] tracking-wide uppercase">Detail Lowongan</span>
        </div>
        <h1 class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 leading-tight">
          {{ $requirement->posisi ?? 'Lowongan Magang' }}
        </h1>
        <div class="flex flex-wrap items-center justify-center gap-3 text-white/60 text-sm">
          <div class="flex items-center gap-1.5">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>{{ $requirement->location ?? 'Lokasi' }}</span>
          </div>
          <span class="w-1 h-1 bg-white/30 rounded-full"></span>
          <div class="flex items-center gap-1.5">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span>{{ $requirement->period ?? 'Periode Magang' }}</span>
          </div>
          <span class="w-1 h-1 bg-white/30 rounded-full"></span>
          <div class="flex items-center gap-1.5">
            <i data-lucide="users" class="w-4 h-4"></i>
            <span>Kuota {{ $requirement->quota ?? '0' }} orang</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Detail Lowongan Section -->
  <section class="py-20 bg-[#F4F7FB]">
    <div class="container mx-auto px-6 max-w-6xl">

      <!-- Header Card -->
      <div
        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.1)] p-6 md:p-8 mb-8 shadow-sm hover:shadow-md transition-all duration-300"
        data-aos="fade-up">
        <div class="flex flex-col md:flex-row gap-6 items-start">
          <div
            class="w-20 h-20 bg-gradient-to-br from-[#033566] to-[#03305C] rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md">
            <i data-lucide="building" class="w-10 h-10 text-white"></i>
          </div>
          <div class="flex-1">
            <div class="flex flex-wrap items-center gap-3 mb-3">
              @if($isOpen && !$userStatus['is_accepted'] && $sisaKuota > 0)
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                  <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                  Pendaftaran Dibuka
                </span>
              @elseif($userStatus['is_accepted'])
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                  <i data-lucide="award" class="w-3.5 h-3.5"></i>
                  Anda Telah Diterima
                </span>
              @elseif(!$isOpen)
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                  <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                  Pendaftaran Ditutup
                </span>
              @elseif($sisaKuota <= 0)
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">
                  <i data-lucide="users" class="w-3.5 h-3.5"></i>
                  Kuota Penuh
                </span>
              @endif

              @if($daysLeft <= 7 && $daysLeft > 0 && $isOpen)
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#E8C070]/20 text-[#BD934C] text-xs font-semibold rounded-full">
                  <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                  H-{{ $daysLeft }} deadline
                </span>
              @endif
            </div>
            <h2 class="font-heading text-2xl md:text-3xl font-bold text-[#0A1F3F] mb-2">
              {{ $requirement->period ?? 'Program Magang' }}
            </h2>
            <p class="text-[#6B7FA3] text-sm flex items-center gap-2">
              <i data-lucide="briefcase" class="w-4 h-4"></i>
              {{ $requirement->location ?? 'Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara' }}
            </p>
            @if($requirement->jurusan)
              <div class="mt-3 flex flex-wrap gap-2">
                <span class="text-[10px] px-2 py-1 bg-[#EEF3FA] text-[#033566] rounded-full">
                  <i data-lucide="graduation-cap" class="w-3 h-3 inline mr-1"></i>
                  {{ $requirement->jurusan }}
                </span>
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Info Cards Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div
          class="bg-white rounded-xl border border-[rgba(3,53,102,0.08)] p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition-all duration-300 group">
          <div
            class="w-12 h-12 bg-[#EEF3FA] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
            <i data-lucide="calendar"
              class="w-6 h-6 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
          </div>
          <div>
            <p class="text-[11px] text-[#6B7FA3] uppercase tracking-wide">Periode Magang</p>
            <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->period ?? 'Belum ditentukan' }}</p>
          </div>
        </div>
        <div
          class="bg-white rounded-xl border border-[rgba(3,53,102,0.08)] p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition-all duration-300 group">
          <div
            class="w-12 h-12 bg-[#EEF3FA] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
            <i data-lucide="map-pin"
              class="w-6 h-6 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
          </div>
          <div>
            <p class="text-[11px] text-[#6B7FA3] uppercase tracking-wide">Lokasi</p>
            <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->location ?? 'Sumatera Utara' }}</p>
          </div>
        </div>
        <div
          class="bg-white rounded-xl border border-[rgba(3,53,102,0.08)] p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition-all duration-300 group">
          <div
            class="w-12 h-12 bg-[#EEF3FA] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
            <i data-lucide="users"
              class="w-6 h-6 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
          </div>
          <div>
            <p class="text-[11px] text-[#6B7FA3] uppercase tracking-wide">Kuota Tersedia</p>
            <p class="text-sm font-semibold text-[#0A1F3F]">{{ $sisaKuota }} dari {{ $requirement->quota }} orang</p>
          </div>
        </div>
        <div
          class="bg-white rounded-xl border border-[rgba(3,53,102,0.08)] p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition-all duration-300 group">
          <div
            class="w-12 h-12 bg-[#EEF3FA] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#033566] transition-colors duration-300">
            <i data-lucide="clock"
              class="w-6 h-6 text-[#033566] group-hover:text-white transition-colors duration-300"></i>
          </div>
          <div>
            <p class="text-[11px] text-[#6B7FA3] uppercase tracking-wide">Deadline</p>
            <p class="text-sm font-semibold text-[#BD934C]">
              {{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d F Y') }}
            </p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Details -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Deskripsi / Tentang Program -->
          <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.1)] p-6 shadow-sm" data-aos="fade-up"
            data-aos-delay="200">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-[rgba(3,53,102,0.08)]">
              <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                <i data-lucide="info" class="w-5 h-5 text-[#033566]"></i>
              </div>
              <h3 class="font-heading text-xl font-bold text-[#0A1F3F]">Tentang Program</h3>
            </div>
            <div class="prose prose-sm max-w-none text-[#6B7FA3] leading-relaxed">
              <p>Program magang {{ $requirement->posisi }} di {{ $requirement->location }} merupakan kesempatan berharga
                bagi mahasiswa untuk mengembangkan kompetensi profesional di lingkungan instansi pemerintah.</p>
              <p class="mt-2">Peserta akan mendapatkan pengalaman langsung dalam pelaksanaan tugas keimigrasian, bimbingan
                dari mentor berpengalaman, serta sertifikat magang resmi.</p>
            </div>
          </div>

          <!-- Dokumen yang Diperlukan -->
          <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.1)] p-6 shadow-sm" data-aos="fade-up"
            data-aos-delay="250">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-[rgba(3,53,102,0.08)]">
              <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                <i data-lucide="file-check" class="w-5 h-5 text-[#033566]"></i>
              </div>
              <h3 class="font-heading text-xl font-bold text-[#0A1F3F]">Dokumen yang Diperlukan</h3>
            </div>
            <div class="prose prose-sm max-w-none text-[#6B7FA3] leading-relaxed">
              {!! $requirement->documents ?? '<p class="text-[#6B7FA3]">Tidak ada dokumen yang diperlukan</p>' !!}
            </div>
          </div>

          <!-- Informasi Tambahan -->
          @if($requirement->additional_info)
            <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.1)] p-6 shadow-sm" data-aos="fade-up"
              data-aos-delay="300">
              <div class="flex items-center gap-3 mb-5 pb-4 border-b border-[rgba(3,53,102,0.08)]">
                <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                  <i data-lucide="info" class="w-5 h-5 text-[#033566]"></i>
                </div>
                <h3 class="font-heading text-xl font-bold text-[#0A1F3F]">Informasi Tambahan</h3>
              </div>
              <div class="prose prose-sm max-w-none text-[#6B7FA3] leading-relaxed">
                {!! $requirement->additional_info !!}
              </div>
            </div>
          @endif

        </div>

        <!-- Right Column: Sidebar -->
        <div class="lg:col-span-1">
          <div class="sticky top-24" data-aos="fade-up" data-aos-delay="150">
            <div class="bg-white rounded-2xl border-2 border-[#033566]/20 p-6 shadow-lg">
              <div class="text-center mb-4">
                <div class="w-16 h-16 mx-auto bg-[#033566]/10 rounded-full flex items-center justify-center mb-3">
                  <i data-lucide="clipboard-list" class="w-8 h-8 text-[#033566]"></i>
                </div>
                <h4 class="font-heading text-xl font-bold text-[#0A1F3F]">Tertarik dengan Program Ini?</h4>
                <p class="text-[#6B7FA3] text-sm mt-1">Segera daftarkan diri Anda sebelum kuota penuh!</p>
              </div>

              <!-- Info Batasan Pendaftaran (hanya untuk user yang login) -->
              @auth
                @if(!$userStatus['is_accepted'])
                  <div class="mb-4 p-3 bg-[#F8FAFE] rounded-xl border border-[rgba(3,53,102,0.08)]">
                    <div class="flex items-center justify-between text-sm mb-2">
                      <span class="text-[#6B7FA3]">Sisa kuota pendaftaran Anda:</span>
                      <span class="font-bold text-[#033566]">{{ $remainingQuota }} / 3</span>
                    </div>
                    <div class="w-full h-1.5 bg-[#EEF3FA] rounded-full overflow-hidden">
                      <div
                        class="h-full bg-gradient-to-r from-[#033566] to-[#03305C] rounded-full transition-all duration-500"
                        style="width: {{ (($userStatus['max_applications'] - $remainingQuota) / $userStatus['max_applications']) * 100 }}%">
                      </div>
                    </div>
                    <p class="text-[10px] text-[#6B7FA3] mt-2 flex items-center gap-1">
                      <i data-lucide="info" class="w-3 h-3"></i>
                      Maksimal {{ $userStatus['max_applications'] }} pendaftaran aktif
                    </p>
                  </div>
                @endif
              @endauth

              <!-- Stats -->
              <div class="flex items-center justify-around py-4 mb-4 bg-[#F8FAFE] rounded-xl">
                <div class="text-center">
                  <div class="text-2xl font-bold text-[#033566]">{{ $pendaftar }}</div>
                  <div class="text-[10px] text-[#6B7FA3] uppercase tracking-wide">Pendaftar</div>
                </div>
                <div class="w-px h-10 bg-[rgba(3,53,102,0.1)]"></div>
                <div class="text-center">
                  <div class="text-2xl font-bold text-[#033566]">{{ $requirement->quota }}</div>
                  <div class="text-[10px] text-[#6B7FA3] uppercase tracking-wide">Kuota</div>
                </div>
              </div>

              <!-- Progress Bar Kuota Lowongan -->
              <div class="mb-5">
                <div class="flex justify-between text-[11px] text-[#6B7FA3] mb-1">
                  <span>Kuota terisi</span>
                  <span>{{ $pendaftar }} / {{ $requirement->quota }}</span>
                </div>
                <div class="h-2 bg-[#EEF3FA] rounded-full overflow-hidden">
                  <div
                    class="h-full bg-gradient-to-r from-[#033566] to-[#03305C] rounded-full transition-all duration-500"
                    style="width: {{ $percentage }}%"></div>
                </div>
                <p class="text-right text-[11px] text-[#6B7FA3] mt-1">{{ number_format($percentage, 0) }}% terisi</p>
              </div>

              <!-- Ringkasan -->
              <div class="space-y-3 mb-5">
                <div class="flex items-center gap-3 p-3 bg-[#F8FAFE] rounded-xl">
                  <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                    <i data-lucide="calendar" class="w-4 h-4 text-[#033566]"></i>
                  </div>
                  <div class="flex-1">
                    <span class="text-[10px] text-[#6B7FA3] block">Batas Pendaftaran</span>
                    <strong
                      class="text-sm text-[#0A1F3F]">{{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d F Y') }}</strong>
                  </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-[#F8FAFE] rounded-xl">
                  <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4 text-[#033566]"></i>
                  </div>
                  <div class="flex-1">
                    <span class="text-[10px] text-[#6B7FA3] block">Sisa Kuota</span>
                    <strong class="text-sm text-[#0A1F3F]">{{ $sisaKuota }} orang</strong>
                  </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-[#F8FAFE] rounded-xl">
                  <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-4 h-4 text-[#033566]"></i>
                  </div>
                  <div class="flex-1">
                    <span class="text-[10px] text-[#6B7FA3] block">Lokasi</span>
                    <strong class="text-sm text-[#0A1F3F]">{{ $requirement->location ?? 'Medan, Sumut' }}</strong>
                  </div>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="space-y-3">
                @if($userStatus['is_accepted'] ?? false)
                  <!-- User sudah diterima -->
                  <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                    <i data-lucide="award" class="w-8 h-8 text-green-600 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-green-700">Selamat! Anda telah diterima</p>
                    <p class="text-xs text-green-600 mt-1">Anda tidak dapat mendaftar lagi karena sudah lulus seleksi.</p>
                    <a href="{{ route('riwayat.pendaftaran') }}"
                      class="inline-block mt-3 text-xs text-green-700 hover:underline">Lihat detail penerimaan →</a>
                  </div>
                @elseif($hasApplied ?? false)
                  <!-- User sudah apply ke lowongan ini -->
                  <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
                    <i data-lucide="clock" class="w-8 h-8 text-yellow-600 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-yellow-700">Anda sudah mendaftar</p>
                    <p class="text-xs text-yellow-600 mt-1">Pendaftaran Anda sedang diproses oleh tim kami.</p>
                    <a href="{{ route('riwayat.pendaftaran') }}"
                      class="inline-block mt-3 text-xs text-yellow-700 hover:underline">Lihat status pendaftaran →</a>
                  </div>
                @elseif($isOpen && $sisaKuota > 0)
                  @auth
                    @if($canApply)
                      <a href="{{ route('pendaftaran') }}?requirement_id={{ $requirement->id }}"
                        class="inline-flex items-center justify-center gap-2 w-full bg-[#033566] text-white font-semibold py-3 rounded-xl hover:bg-[#03305C] transition-all duration-300 hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        Daftar Sekarang
                      </a>
                    @else
                      <!-- User mencapai batas maksimal pendaftaran -->
                      <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
                        <i data-lucide="alert-circle" class="w-8 h-8 text-red-600 mx-auto mb-2"></i>
                        <p class="text-sm font-semibold text-red-700">Batas pendaftaran tercapai</p>
                        <p class="text-xs text-red-600 mt-1">Anda sudah memiliki {{ $activeApplications }} pendaftaran aktif.
                          Maksimal {{ $userStatus['max_applications'] }} pendaftaran.</p>
                        <a href="{{ route('riwayat.pendaftaran') }}"
                          class="inline-block mt-3 text-xs text-red-600 hover:underline">Kelola pendaftaran saya →</a>
                      </div>
                    @endif
                  @else
                    <!-- User belum login -->
                    <a href="{{ route('login') }}"
                      class="inline-flex items-center justify-center gap-2 w-full bg-[#033566] text-white font-semibold py-3 rounded-xl hover:bg-[#03305C] transition-all duration-300 hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                      <i data-lucide="log-in" class="w-4 h-4"></i>
                      Login untuk Mendaftar
                    </a>
                    <p class="text-center text-xs text-[#6B7FA3] mt-3">
                      Belum punya akun?
                      <a href="{{ route('register') }}" class="text-[#033566] font-semibold hover:underline">Daftar di
                        sini</a>
                    </p>
                  @endauth
                @elseif($sisaKuota <= 0)
                  <!-- Kuota penuh -->
                  <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-center">
                    <i data-lucide="users" class="w-8 h-8 text-orange-600 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-orange-700">Kuota Telah Penuh</p>
                    <p class="text-xs text-orange-600 mt-1">Maaf, kuota pendaftaran untuk posisi ini sudah terpenuhi.</p>
                    <a href="{{ route('daftar-magang') }}"
                      class="inline-block mt-3 text-xs text-orange-600 hover:underline">Cari lowongan lain →</a>
                  </div>
                @else
                  <!-- Pendaftaran ditutup -->
                  <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
                    <i data-lucide="x-circle" class="w-8 h-8 text-gray-500 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Pendaftaran Ditutup</p>
                    <p class="text-xs text-gray-500 mt-1">Periode pendaftaran untuk posisi ini telah berakhir.</p>
                    <a href="{{ route('daftar-magang') }}"
                      class="inline-block mt-3 text-xs text-[#033566] hover:underline">Lihat lowongan lainnya →</a>
                  </div>
                @endif

                <!-- Tombol Lihat Lowongan Lain -->
                <a href="{{ route('daftar-magang') }}"
                  class="inline-flex items-center justify-center gap-2 w-full bg-white border-2 border-[#033566] text-[#033566] font-semibold py-3 rounded-xl hover:bg-[#033566] hover:text-white transition-all duration-300">
                  <i data-lucide="arrow-left" class="w-4 h-4"></i>
                  Lihat Lowongan Lain
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
@endsection

@push('styles')
  <style>
    /* Prose styling for rich text content */
    .prose {
      color: #6B7FA3;
      line-height: 1.7;
    }

    .prose ul,
    .prose ol {
      padding-left: 1.5rem;
      margin: 0.75rem 0;
    }

    .prose li {
      margin: 0.25rem 0;
    }

    .prose p {
      margin: 0.75rem 0;
    }

    .prose strong {
      color: #0A1F3F;
      font-weight: 600;
    }

    /* Sticky sidebar */
    .sticky {
      position: sticky;
      top: 100px;
    }
  </style>
@endpush