@extends('layouts.app')

@section('content')
  <div class="bg-[#F4F7FB] min-h-screen pt-24 pb-12">
    <div class="container mx-auto px-4 max-w-7xl">

      <!-- Header Section -->
      <div class="bg-white rounded-lg border border-slate-200 overflow-hidden mb-8" data-aos="fade-up">
        <!-- Header Top -->
        <div class="p-5">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
              <i data-lucide="briefcase" class="w-5 h-5 text-[#033566]"></i>
            </div>
            <div>
              <h1 class="text-base font-semibold text-slate-800">Daftar Lowongan Magang</h1>
              <p class="text-xs text-slate-500 mt-0.5">Temukan kesempatan magang resmi dari Kantor Wilayah Direktorat
                Jenderal Imigrasi Sumatera Utara
              </p>
            </div>
          </div>
        </div>

        <!-- Search Form -->
        <div class="border-t border-slate-100 px-5 py-4 bg-slate-50/50">
          <form method="GET" action="{{ route('daftar-magang') }}" class="flex flex-col md:flex-row gap-3">
            <!-- Search Input -->
            <div class="flex-1">
              <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan posisi..."
                  class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#033566] focus:ring-1 focus:ring-[#033566] transition-all bg-white">
              </div>
            </div>

            <!-- Jurusan Filter -->
            <div class="w-full md:w-64">
              <select name="jurusan"
                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#033566] focus:ring-1 focus:ring-[#033566] transition-all bg-white">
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
              <button type="submit"
                class="px-5 py-2.5 bg-[#033566] text-white text-sm font-semibold rounded-lg hover:bg-[#03305C] transition-all duration-200 flex items-center gap-1">
                <i data-lucide="search" class="w-4 h-4"></i>
                Cari
              </button>
              @if(request('search') || request('jurusan'))
                <a href="{{ route('daftar-magang') }}"
                  class="px-5 py-2.5 border border-slate-200 text-slate-600 text-sm font-semibold rounded-lg hover:bg-slate-50 transition-all duration-200 flex items-center gap-1">
                  <i data-lucide="x" class="w-4 h-4"></i>
                  Reset
                </a>
              @endif
            </div>
          </form>
        </div>

        <!-- Stats Footer -->
        <div class="border-t border-slate-100 px-5 py-3 bg-slate-50/50">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <i data-lucide="info" class="w-3.5 h-3.5 text-slate-400"></i>
              <span class="text-xs text-slate-500">{{ $requirements->total() }} lowongan ditemukan</span>
            </div>
            <div class="flex items-center gap-3">
              <div class="text-xs text-slate-400">
                Halaman {{ $requirements->currentPage() }} dari {{ $requirements->lastPage() }}
              </div>
              <!-- Grid/List View Buttons - Pindah ke sini -->
              <div class="flex items-center gap-1">
                <button id="gridViewBtn"
                  class="w-7 h-7 rounded-md bg-[#033566] text-white flex items-center justify-center transition-all duration-200 hover:bg-[#03305C]">
                  <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                </button>
                <button id="listViewBtn"
                  class="w-7 h-7 rounded-md bg-white border border-slate-200 text-[#6B7FA3] flex items-center justify-center transition-all duration-200 hover:bg-[#EEF3FA] hover:text-[#033566]">
                  <i data-lucide="list" class="w-3.5 h-3.5"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if($requirements->count() > 0)
        <!-- Grid View -->
        <div id="gridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" data-aos="fade-up"
          data-aos-delay="100">
          @foreach($requirements as $requirement)
            @php
              $pendaftar = $requirement->pendaftaranMagang()->whereIn('status', ['diterima', 'disetujui'])->count();
              $percentage = $requirement->quota > 0 ? min(($pendaftar / $requirement->quota) * 100, 100) : 0;
              $isOpen = $requirement->is_active && $requirement->deadline->format('Y-m-d') >= now('Asia/Jakarta')->format('Y-m-d');
            @endphp
            <div
              class="relative flex flex-col bg-white shadow-sm border border-slate-200 rounded-lg p-6 hover:shadow-md transition-all duration-300 group">
              <!-- Header Icon & Title -->
              <div class="flex items-center mb-4">
                <div class="w-10 h-10 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
                  <i data-lucide="building" class="w-5 h-5 text-[#033566]"></i>
                </div>
                <h5 class="ml-3 text-slate-800 text-base font-semibold line-clamp-1">
                  {{ $requirement->posisi ?? 'Program Magang' }}
                </h5>
              </div>

              <!-- Deskripsi -->
              <p class="block text-slate-600 leading-normal font-light text-sm mb-3 line-clamp-2">
                {{ $requirement->location ?? 'Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara' }}
              </p>

              <!-- Detail Info -->
              <div class="space-y-2 mb-4">
                <div class="flex items-center gap-2 text-xs text-slate-500">
                  <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                  <span>{{ $requirement->period ?? 'Periode Magang' }}</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                  <i data-lucide="users" class="w-3.5 h-3.5"></i>
                  <span>Kuota: {{ $requirement->quota }} orang</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                  <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                  <span>Batas Pendaftaran: {{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d M Y') }}</span>
                </div>
              </div>

              <!-- Progress Bar -->
              <div class="mb-4">
                <div class="flex justify-between text-[10px] text-slate-500 mb-1">
                  <span>Kuota terisi</span>
                  <span>{{ $pendaftar }}/{{ $requirement->quota }} ({{ number_format($percentage, 0) }}%)</span>
                </div>
                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                  <div class="h-full bg-gradient-to-r from-[#033566] to-[#03305C] rounded-full transition-all duration-500"
                    style="width: {{ $percentage }}%"></div>
                </div>
              </div>

              <!-- Status Badge -->
              <div class="absolute top-4 right-4">
                @if($isOpen)
                  <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-600 text-[10px] font-semibold rounded-full border border-green-200">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                    Dibuka
                  </span>
                @else
                  <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 text-red-600 text-[10px] font-semibold rounded-full border border-red-200">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                    Ditutup
                  </span>
                @endif
              </div>

              <!-- Tombol Learn More -->
              <div class="mt-2 pt-2 border-t border-slate-100">
                <a href="{{ route('lowongan.detail', $requirement->id) }}"
                  class="text-slate-800 font-semibold text-sm hover:text-[#033566] transition-colors flex items-center group">
                  Lihat Detail
                  <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                </a>
              </div>
            </div>
          @endforeach
        </div>

        <!-- List View (Hidden by default) -->
        <div id="listView" class="hidden space-y-4" data-aos="fade-up" data-aos-delay="100">
          @foreach($requirements as $requirement)
            @php
              $pendaftar = $requirement->pendaftaranMagang()->whereIn('status', ['diterima', 'disetujui'])->count();
              $percentage = $requirement->quota > 0 ? min(($pendaftar / $requirement->quota) * 100, 100) : 0;
              $isOpen = $requirement->is_active && $requirement->deadline->format('Y-m-d') >= now('Asia/Jakarta')->format('Y-m-d');
            @endphp
            <div
              class="bg-white shadow-sm border border-slate-200 rounded-lg p-5 hover:shadow-md transition-all duration-300">
              <a href="{{ route('lowongan.detail', $requirement->id) }}" class="block">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
                      <i data-lucide="building" class="w-6 h-6 text-[#033566]"></i>
                    </div>
                    <div>
                      <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h3 class="font-semibold text-[#0A1F3F] text-base">
                          {{ $requirement->posisi ?? 'Program Magang' }}
                        </h3>
                        @if($isOpen)
                          <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-600 text-[10px] font-semibold rounded-full border border-green-200">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            Dibuka
                          </span>
                        @else
                          <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 text-red-600 text-[10px] font-semibold rounded-full border border-red-200">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Ditutup
                          </span>
                        @endif
                      </div>
                      <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#6B7FA3]">
                        <div class="flex items-center gap-1.5">
                          <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                          <span>{{ $requirement->location ?? 'Kantor Imigrasi' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                          <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                          <span>{{ $requirement->period ?? 'Periode Magang' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                          <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                          <span>Deadline:
                            {{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d M Y') }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="flex items-center gap-4 flex-shrink-0">
                    <div class="text-right">
                      <div class="text-sm font-semibold text-[#033566]">{{ $requirement->quota }} Kuota</div>
                      <div class="text-[10px] text-[#6B7FA3]">{{ number_format($percentage, 0) }}% terisi</div>
                    </div>
                    <div
                      class="inline-flex items-center gap-2 px-4 py-2 bg-[#033566] text-white text-sm font-semibold rounded-lg hover:bg-[#03305C] transition-all duration-300">
                      Lihat
                      <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </div>
                  </div>
                </div>
                <div class="mt-3 sm:ml-16">
                  <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#033566] to-[#03305C] rounded-full transition-all duration-500"
                      style="width: {{ $percentage }}%"></div>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10 flex justify-center" data-aos="fade-up" data-aos-delay="150">
          {{ $requirements->appends(request()->query())->links() }}
        </div>
      @else
        <!-- Empty State -->
        <div class="bg-white rounded-lg border border-slate-200 p-12 text-center" data-aos="fade-up">
          <div class="flex flex-col items-center">
            <div class="w-20 h-20 rounded-full bg-[#EEF3FA] flex items-center justify-center mb-4">
              <i data-lucide="inbox" class="w-10 h-10 text-[#6B7FA3]"></i>
            </div>
            <h3 class="text-xl font-bold text-[#0A1F3F] mb-2">
              @if(request('search') || request('jurusan'))
                Tidak Ditemukan
              @else
                Belum Ada Lowongan
              @endif
            </h3>
            <p class="text-[#6B7FA3] text-sm max-w-md mx-auto">
              @if(request('search') || request('jurusan'))
                Tidak ditemukan lowongan yang sesuai dengan pencarian Anda.
              @else
                Saat ini belum ada lowongan magang yang tersedia. Silakan cek kembali secara berkala.
              @endif
            </p>
            @if(request('search') || request('jurusan'))
              <div class="mt-6">
                <a href="{{ route('daftar-magang') }}"
                  class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#033566] text-white font-semibold text-sm rounded-lg hover:bg-[#03305C] transition-all shadow-sm">
                  <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                  Reset Filter
                </a>
              </div>
            @else
              <div class="mt-6">
                <a href="{{ route('home') }}"
                  class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#033566] text-white font-semibold text-sm rounded-lg hover:bg-[#03305C] transition-all shadow-sm">
                  <i data-lucide="home" class="w-4 h-4"></i>
                  Kembali ke Beranda
                </a>
              </div>
            @endif
          </div>
        </div>
      @endif

    </div>
  </div>

  @push('scripts')
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // Grid/List View Toggle
        const gridViewBtn = document.getElementById('gridViewBtn');
        const listViewBtn = document.getElementById('listViewBtn');
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');

        function setGridView() {
          gridView.classList.remove('hidden');
          listView.classList.add('hidden');
          gridViewBtn.classList.add('bg-[#033566]', 'text-white');
          gridViewBtn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-[#6B7FA3]');
          listViewBtn.classList.remove('bg-[#033566]', 'text-white');
          listViewBtn.classList.add('bg-white', 'border', 'border-slate-200', 'text-[#6B7FA3]');
          localStorage.setItem('lowonganView', 'grid');
        }

        function setListView() {
          gridView.classList.add('hidden');
          listView.classList.remove('hidden');
          listViewBtn.classList.add('bg-[#033566]', 'text-white');
          listViewBtn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-[#6B7FA3]');
          gridViewBtn.classList.remove('bg-[#033566]', 'text-white');
          gridViewBtn.classList.add('bg-white', 'border', 'border-slate-200', 'text-[#6B7FA3]');
          localStorage.setItem('lowonganView', 'list');
        }

        if (gridViewBtn && listViewBtn && gridView && listView) {
          gridViewBtn.addEventListener('click', setGridView);
          listViewBtn.addEventListener('click', setListView);

          // Load saved preference
          const savedView = localStorage.getItem('lowonganView');
          if (savedView === 'list') {
            setListView();
          } else {
            setGridView();
          }
        }

        // Reinit Lucide icons
        if (typeof lucide !== 'undefined') {
          lucide.createIcons();
        }
      });
    </script>
  @endpush

  @push('styles')
    <style>
      /* Line clamp utility */
      .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }

      .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }

      /* Pagination styling */
      nav[role="navigation"] .flex {
        justify-content: center;
        gap: 6px;
      }

      nav[role="navigation"] .rounded-md {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #0A1F3F;
        font-weight: 500;
        transition: all 0.2s;
        min-width: 36px;
        text-align: center;
      }

      nav[role="navigation"] .rounded-md:hover:not(.active) {
        background: #EEF3FA;
        border-color: #033566;
        color: #033566;
      }

      nav[role="navigation"] .active {
        background: #033566;
        border-color: #033566;
        color: white;
      }

      nav[role="navigation"] .relative .flex {
        gap: 6px;
      }
    </style>
  @endpush

@endsection