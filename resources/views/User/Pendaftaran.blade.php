@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .step-line {
      flex: 1;
      height: 2px;
      background: #E2E8F4;
      margin: 0 6px;
      margin-top: -20px;
    }

    .step-line.done {
      background: #033566;
    }

    .drop-zone {
      transition: border-color .2s, background .2s;
    }

    .drop-zone:hover {
      border-color: #033566 !important;
      background: #EEF3FA;
    }

    .cd-box {
      background: #033566;
      color: #fff;
      border-radius: 14px;
      padding: 14px 10px;
      min-width: 72px;
      text-align: center;
    }

    .cd-val {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: #E8C070;
      line-height: 1;
      display: block;
    }

    .cd-lbl {
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: rgba(255, 255, 255, .55);
      margin-top: 4px;
      display: block;
    }

    .status-pending {
      background: #FEF9C3;
      color: #854D0E;
      border: 1px solid #FDE68A;
    }

    .status-diterima {
      background: #DCFCE7;
      color: #15803D;
      border: 1px solid #86EFAC;
    }

    .status-ditolak {
      background: #FEE2E2;
      color: #DC2626;
      border: 1px solid #FCA5A5;
    }

    .f-input {
      width: 100%;
      padding: 11px 14px;
      border: 1.5px solid #E2E8F4;
      border-radius: 12px;
      font-size: 13.5px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #0A1F3F;
      background: #fff;
      transition: border-color .2s, box-shadow .2s;
    }

    .f-input:focus {
      outline: none;
      border-color: #033566;
      box-shadow: 0 0 0 3px rgba(3, 53, 102, .08);
    }

    .f-input::placeholder {
      color: rgba(107, 127, 163, .5);
    }

    .f-label {
      display: block;
      font-size: 11px;
      font-weight: 700;
      color: #6B7FA3;
      text-transform: uppercase;
      letter-spacing: .6px;
      margin-bottom: 7px;
    }

    .required-star {
      color: #EF4444;
      margin-left: 2px;
    }

    .optional-text {
      color: #9CA3AF;
      font-size: 10px;
      font-weight: normal;
      margin-left: 5px;
    }

    .border-red-500 {
      border-color: #EF4444 !important;
    }

    .error-text {
      font-size: 0.75rem;
      margin-top: 0.25rem;
      display: flex;
      align-items: center;
      gap: 0.25rem;
    }
  </style>
@endpush

@section('content')
  <div class="bg-[#F4F7FB] min-h-screen pt-24 pb-12">
    <div class="container mx-auto px-4 max-w-3xl">

      @php
        use App\Models\Setting;
        $settings = Setting::first();
      @endphp

      {{-- ═══════ WELCOME BANNER ═══════ --}}
      <div
        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#033566] to-[#021E42] p-7 mb-6 shadow-lg mt-2">
        <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full bg-[#E8C070]/10 pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="relative z-10 flex items-start justify-between flex-wrap gap-4">
          <div>
            <p class="text-[#E8C070] text-xs font-semibold uppercase tracking-widest mb-1">Dashboard Magang</p>
            <h2 class="text-white font-extrabold text-2xl">Halo, {{ Auth::user()->name }} 👋</h2>
            <p class="text-white/60 text-sm mt-1">Kelola dan pantau pendaftaran magang Anda di sini.</p>
          </div>
          @if($pendaftaran)
                <div class="px-4 py-2 rounded-full text-xs font-bold self-start
                                                        {{ $pendaftaran->status === 'pending' ? 'bg-yellow-400/20 text-yellow-300 border border-yellow-400/30' :
            ($pendaftaran->status === 'diterima' ? 'bg-green-400/20 text-green-300 border border-green-400/30' :
              'bg-red-400/20 text-red-300 border border-red-400/30') }}">
                  ●
                  {{ $pendaftaran->status === 'pending' ? 'Menunggu Validasi' : ($pendaftaran->status === 'diterima' ? 'Diterima' : 'Ditolak') }}
                </div>
          @elseif($requirement)
            <div
              class="px-4 py-2 rounded-full text-xs font-bold self-start bg-[#E8C070]/20 text-[#E8C070] border border-[#E8C070]/30">
              ● Pendaftaran Dibuka
            </div>
          @endif
        </div>
      </div>

      {{-- CASE 1 — Pendaftaran ditutup (setting off) --}}
      @if($settings && !$settings->status_pendaftaran)

        <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] overflow-hidden">
          <div class="flex items-center gap-3 px-6 py-4 border-b border-[#E2E8F4]">
            <div class="w-9 h-9 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
              <i class="fas fa-door-closed text-[#033566]"></i>
            </div>
            <div>
              <h3 class="font-extrabold text-[#0A1F3F] text-base">Pendaftaran Ditutup</h3>
              <p class="text-[#6B7FA3] text-xs">Periode ini tidak tersedia untuk pendaftaran baru</p>
            </div>
          </div>
          <div class="p-6">
            @if($requirement)
              <p class="text-center text-xs font-semibold text-[#6B7FA3] uppercase tracking-widest mb-4">Pendaftaran
                berikutnya dibuka dalam</p>
              <div class="flex justify-center gap-3 mb-6" id="countdown-container"
                data-deadline="{{ $requirement->deadline }}">
                <div class="cd-box"><span class="cd-val" id="cd-days">0</span><span class="cd-lbl">Hari</span></div>
                <div class="cd-box"><span class="cd-val" id="cd-hours">0</span><span class="cd-lbl">Jam</span></div>
                <div class="cd-box"><span class="cd-val" id="cd-minutes">0</span><span class="cd-lbl">Menit</span></div>
                <div class="cd-box"><span class="cd-val" id="cd-seconds">0</span><span class="cd-lbl">Detik</span></div>
              </div>
              <div class="bg-[#F8FAFE] rounded-xl p-5 mb-5">
                <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-4 flex items-center gap-2">
                  <i class="fas fa-info-circle"></i> Informasi Periode Mendatang
                </p>
                <div class="grid grid-cols-2 gap-4">
                  <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center flex-shrink-0">
                      <i class="fas fa-briefcase text-[#033566] text-xs"></i>
                    </div>
                    <div>
                      <p class="f-label">Posisi</p>
                      <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->posisi ?? '-' }}</p>
                    </div>
                  </div>
                  <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center flex-shrink-0">
                      <i class="fas fa-calendar-alt text-[#033566] text-xs"></i>
                    </div>
                    <div>
                      <p class="f-label">Periode</p>
                      <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->period }}</p>
                    </div>
                  </div>
                  <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center flex-shrink-0">
                      <i class="fas fa-map-marker-alt text-[#033566] text-xs"></i>
                    </div>
                    <div>
                      <p class="f-label">Lokasi</p>
                      <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->location }}</p>
                    </div>
                  </div>
                  <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-[#EEF3FA] rounded-lg flex items-center justify-center flex-shrink-0">
                      <i class="fas fa-users text-[#033566] text-xs"></i>
                    </div>
                    <div>
                      <p class="f-label">Kuota</p>
                      <p class="text-sm font-semibold text-[#0A1F3F]">{{ $requirement->quota }} orang</p>
                    </div>
                  </div>
                </div>
              </div>
            @endif
            <div class="bg-[#EEF3FA] rounded-xl p-5">
              <h5 class="font-bold text-sm text-[#0A1F3F] mb-1 flex items-center gap-2">
                <i class="fas fa-bell text-[#BD934C]"></i> Aktifkan Notifikasi
              </h5>
              <p class="text-xs text-[#6B7FA3] mb-3">Kami akan mengirim email saat pendaftaran dibuka kembali.</p>
              <div class="flex gap-3">
                <input type="text" value="{{ Auth::user()->email }}" disabled
                  class="flex-1 px-4 py-2 border border-[#E2E8F4] rounded-xl bg-white text-[#6B7FA3] text-sm">
                <button onclick="alert('Notifikasi diaktifkan!')"
                  class="px-5 py-2 bg-[#033566] text-white font-semibold text-sm rounded-xl hover:bg-[#03305C] transition-all">Aktifkan</button>
              </div>
            </div>
          </div>
        </div>

        {{-- CASE 2 — Sudah mendaftar --}}
      @elseif($pendaftaran)

        <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] overflow-hidden">
          <div class="flex items-center gap-3 px-6 py-4 border-b border-[#E2E8F4]">
            <div class="w-9 h-9 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
              <i class="fas fa-clipboard-check text-[#033566]"></i>
            </div>
            <div class="flex-1">
              <h3 class="font-extrabold text-[#0A1F3F] text-base">Status Pendaftaran</h3>
              <p class="text-[#6B7FA3] text-xs">Dikirim
                {{ \Carbon\Carbon::parse($pendaftaran->created_at)->translatedFormat('d M Y, H:i') }}
              </p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $pendaftaran->status === 'pending' ? 'status-pending' :
        ($pendaftaran->status === 'diterima' ? 'status-diterima' : 'status-ditolak') }}">
              {{ $pendaftaran->status === 'pending' ? 'Menunggu' : ($pendaftaran->status === 'diterima' ? '✓ Diterima' : '✕ Ditolak') }}
            </span>
          </div>

          <div class="p-6 space-y-5">

            {{-- Progress tracker --}}
            <div class="flex items-center justify-between px-2">
              @php
                $steps = [
                  ['icon' => 'fa-paper-plane', 'label' => 'Terkirim', 'done' => true],
                  ['icon' => 'fa-search', 'label' => 'Diverifikasi', 'done' => in_array($pendaftaran->status, ['diterima', 'ditolak'])],
                  ['icon' => 'fa-check-circle', 'label' => 'Diterima', 'done' => $pendaftaran->status === 'diterima'],
                ];
              @endphp
              @foreach($steps as $i => $step)
                <div class="flex flex-col items-center gap-1.5 z-10">
                  <div
                    class="w-10 h-10 rounded-full flex items-center justify-center text-sm transition-all
                                                      {{ $step['done'] ? 'bg-[#033566] text-white shadow-md' : 'bg-[#EEF3FA] text-[#6B7FA3]' }}">
                    <i class="fas {{ $step['icon'] }}"></i>
                  </div>
                  <span
                    class="text-[10px] font-bold {{ $step['done'] ? 'text-[#033566]' : 'text-[#6B7FA3]' }}">{{ $step['label'] }}</span>
                </div>
                @if($i < count($steps) - 1)
                  <div class="step-line {{ $step['done'] ? 'done' : '' }}"></div>
                @endif
              @endforeach
            </div>

            {{-- Lowongan yang didaftarkan --}}
            @if($pendaftaran->requirement)
              <div class="bg-[#F8FAFE] rounded-xl p-5">
                <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                  <i class="fas fa-briefcase"></i> Lowongan yang Didaftarkan
                </p>
                <div class="grid grid-cols-2 gap-3">
                  <div>
                    <p class="f-label">Posisi</p>
                    <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pendaftaran->requirement->posisi ?? 'Magang Umum' }}
                    </p>
                  </div>
                  <div>
                    <p class="f-label">Periode</p>
                    <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pendaftaran->requirement->period }}</p>
                  </div>
                  <div>
                    <p class="f-label">Lokasi</p>
                    <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pendaftaran->requirement->location }}</p>
                  </div>
                  <div>
                    <p class="f-label">Jurusan Dibutuhkan</p>
                    <p class="text-sm font-semibold text-[#0A1F3F]">
                      {{ $pendaftaran->requirement->jurusan ?? 'Semua Jurusan' }}
                    </p>
                  </div>
                </div>
              </div>
            @endif

            {{-- Data pendaftaran user --}}
            <div class="bg-[#F8FAFE] rounded-xl p-5">
              <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                <i class="fas fa-user-graduate"></i> Data Pendaftaran
              </p>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="f-label">Asal Kampus</p>
                  <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pendaftaran->asal_kampus }}</p>
                </div>
                <div>
                  <p class="f-label">Jurusan</p>
                  <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pendaftaran->jurusan ?? '-' }}</p>
                </div>
                <div>
                  <p class="f-label">Tanggal Mulai</p>
                  <p class="text-sm font-semibold text-[#0A1F3F]">
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->translatedFormat('d M Y') }}
                  </p>
                </div>
                <div>
                  <p class="f-label">Tanggal Selesai</p>
                  <p class="text-sm font-semibold text-[#0A1F3F]">
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_selesai)->translatedFormat('d M Y') }}
                  </p>
                </div>
                <div class="col-span-2">
                  <p class="f-label">Durasi</p>
                  <p class="text-sm font-semibold text-[#0A1F3F]">
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->diffInDays($pendaftaran->tanggal_selesai) + 1 }}
                    hari
                  </p>
                </div>
              </div>
            </div>

            {{-- Dokumen --}}
            <div class="bg-[#F8FAFE] rounded-xl p-5">
              <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                <i class="fas fa-file-alt"></i> Dokumen Pendaftaran
              </p>

              @if($pendaftaran->surat_pengantar)
                <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-[#E2E8F4] mb-3">
                  <i class="fas fa-file-pdf text-3xl text-red-500 flex-shrink-0"></i>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#0A1F3F] truncate">Surat_Pengantar.pdf</p>
                    <div class="flex gap-4 mt-2">
                      <a href="{{ route('view.pdf', Crypt::encryptString($pendaftaran->id)) }}" target="_blank"
                        class="text-xs font-semibold text-[#033566] hover:underline flex items-center gap-1"><i
                          class="fas fa-eye"></i> Lihat</a>
                      <a href="{{ asset('storage/' . $pendaftaran->surat_pengantar) }}" download
                        class="text-xs font-semibold text-[#033566] hover:underline flex items-center gap-1"><i
                          class="fas fa-download"></i> Unduh</a>
                    </div>
                  </div>
                </div>
              @endif

              @if($pendaftaran->cv)
                <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-[#E2E8F4] mb-3">
                  <i class="fas fa-file-pdf text-3xl text-red-500 flex-shrink-0"></i>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#0A1F3F] truncate">CV.pdf</p>
                    <div class="flex gap-4 mt-2">
                      <a href="{{ asset('storage/' . $pendaftaran->cv) }}" download
                        class="text-xs font-semibold text-[#033566] hover:underline flex items-center gap-1"><i
                          class="fas fa-download"></i> Unduh</a>
                    </div>
                  </div>
                </div>
              @endif

              @if($pendaftaran->transkrip_nilai)
                <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-[#E2E8F4]">
                  <i class="fas fa-file-pdf text-3xl text-red-500 flex-shrink-0"></i>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#0A1F3F] truncate">Transkrip_Nilai.pdf</p>
                    <div class="flex gap-4 mt-2">
                      <a href="{{ asset('storage/' . $pendaftaran->transkrip_nilai) }}" download
                        class="text-xs font-semibold text-[#033566] hover:underline flex items-center gap-1"><i
                          class="fas fa-download"></i> Unduh</a>
                    </div>
                  </div>
                </div>
              @endif
            </div>

            {{-- Status detail --}}
            @if($pendaftaran->status === 'pending')
              <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 flex gap-4">
                <div class="w-11 h-11 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0"><i
                    class="fas fa-clock text-yellow-600 text-lg"></i></div>
                <div>
                  <h5 class="font-bold text-yellow-700 text-sm mb-1">Sedang Diproses</h5>
                  <p class="text-xs text-yellow-600/80 leading-relaxed">Pendaftaran Anda sedang menunggu verifikasi dari tim
                    kami. Harap bersabar.</p>
                </div>
              </div>
            @elseif($pendaftaran->status === 'diterima')
              <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                <div class="flex gap-4 mb-4">
                  <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0"><i
                      class="fas fa-check-circle text-green-600 text-lg"></i></div>
                  <div>
                    <h5 class="font-bold text-green-700 text-sm mb-1">Selamat, Anda Diterima! 🎉</h5>
                    <p class="text-xs text-green-600/80">Diterima pada
                      {{ \Carbon\Carbon::parse($pendaftaran->updated_at)->translatedFormat('d M Y, H:i') }}
                    </p>
                  </div>
                </div>
                <div class="bg-white rounded-lg p-4">
                  <p class="text-xs font-bold text-green-700 mb-2 flex items-center gap-1"><i class="fas fa-info-circle"></i>
                    Langkah Selanjutnya</p>
                  <ol class="text-xs text-[#6B7FA3] list-decimal list-inside space-y-1.5">
                    <li>Hadir pada <strong
                        class="text-[#0A1F3F]">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->translatedFormat('d M Y') }}</strong>
                      pukul 08.00 WIB</li>
                    <li>Kenakan pakaian formal (kemeja putih, celana/rok hitam)</li>
                    <li>Bawa kartu identitas dan surat pengantar asli</li>
                  </ol>
                </div>
              </div>
            @elseif($pendaftaran->status === 'ditolak')
              <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                <div class="flex gap-4 mb-3">
                  <div class="w-11 h-11 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0"><i
                      class="fas fa-times-circle text-red-500 text-lg"></i></div>
                  <div>
                    <h5 class="font-bold text-red-600 text-sm mb-1">Pendaftaran Ditolak</h5>
                    <p class="text-xs text-red-400">
                      {{ \Carbon\Carbon::parse($pendaftaran->updated_at)->translatedFormat('d M Y, H:i') }}
                    </p>
                  </div>
                </div>
                @if($pendaftaran->alasan_penolakan)
                  <div class="bg-white rounded-lg p-4">
                    <p class="text-xs font-bold text-red-600 mb-1">Alasan Penolakan:</p>
                    <p class="text-sm text-[#6B7FA3]">{{ $pendaftaran->alasan_penolakan }}</p>
                  </div>
                @endif
              </div>
            @endif

            {{-- Actions --}}
            <div class="flex gap-3 pt-1">
              @if($pendaftaran->status === 'pending')
                <a href="{{ route('batalkan.pendaftaran', $pendaftaran->id) }}"
                  onclick="return confirm('Yakin ingin membatalkan pendaftaran?')"
                  class="px-5 py-2.5 bg-red-50 text-red-600 font-semibold text-sm rounded-xl border border-red-200 hover:bg-red-100 transition-all flex items-center gap-2"><i
                    class="fas fa-times"></i> Batalkan</a>
              @endif
              <a href="{{ route('cetak.bukti', $pendaftaran->id) }}" target="_blank"
                class="px-5 py-2.5 bg-[#033566] text-white font-semibold text-sm rounded-xl hover:bg-[#03305C] transition-all shadow-sm flex items-center gap-2"><i
                  class="fas fa-print"></i> Cetak Bukti</a>
            </div>
          </div>
        </div>

        {{-- CASE 3 — Form pendaftaran (ada requirement aktif) --}}
      @elseif($requirement)

        <div class="bg-[#EEF3FA] border border-[rgba(3,53,102,0.12)] rounded-2xl p-5 mb-5">
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-[#033566] flex items-center justify-center flex-shrink-0"><i
                class="fas fa-briefcase text-white"></i></div>
            <div class="flex-1">
              <div class="flex items-center gap-2 flex-wrap mb-1">
                <h4 class="font-bold text-[#0A1F3F] text-sm">{{ $requirement->posisi ?? 'Program Magang' }}</h4>
                <span
                  class="text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 px-2 py-0.5 rounded-full">Dibuka</span>
              </div>
              <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-[#6B7FA3] mb-2">
                <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $requirement->location }}</span>
                <span><i class="fas fa-users mr-1"></i>Kuota {{ $requirement->quota }} orang</span>
                <span><i class="fas fa-calendar-alt mr-1"></i>{{ $requirement->period }}</span>
                @if($requirement->jurusan)<span><i
                class="fas fa-graduation-cap mr-1"></i>{{ $requirement->jurusan }}</span>@endif
              </div>
              <span class="text-[10px] font-bold text-[#BD934C]"><i class="fas fa-clock mr-1"></i>Deadline:
                {{ \Carbon\Carbon::parse($requirement->deadline)->translatedFormat('d M Y') }}</span>
            </div>
          </div>
          @if($requirement->documents)
            <div class="mt-4 pt-4 border-t border-[rgba(3,53,102,0.1)]">
              <p class="f-label mb-2">Dokumen yang Dibutuhkan</p>
              <div class="text-xs text-[#6B7FA3] leading-relaxed">{!! $requirement->documents !!}</div>
            </div>
          @endif
          @if($requirement->additional_info)
            <div class="mt-3 pt-3 border-t border-[rgba(3,53,102,0.1)]">
              <p class="f-label mb-2">Informasi Tambahan</p>
              <div class="text-xs text-[#6B7FA3] leading-relaxed">{!! $requirement->additional_info !!}</div>
            </div>
          @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] overflow-hidden">
          <div class="flex items-center gap-3 px-6 py-4 border-b border-[#E2E8F4]">
            <div class="w-9 h-9 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
              <i data-lucide="file-text" class="w-4 h-4 text-[#033566]"></i>
            </div>
            <div>
              <h3 class="font-extrabold text-[#0A1F3F] text-base">Form Pendaftaran Magang</h3>
              <p class="text-[#6B7FA3] text-xs">Mendaftar untuk: <strong
                  class="text-[#033566]">{{ $requirement->posisi ?? 'Program Magang' }}</strong></p>
            </div>
          </div>

          <form action="{{ route('form.pendaftaran') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="requirement_id" value="{{ $requirement->id }}">

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="f-label">Asal Kampus / Sekolah <span class="required-star">*</span></label>
                <input type="text" name="asal_kampus" value="{{ old('asal_kampus') }}" class="f-input"
                  placeholder="Nama kampus / institusi" required>
                @error('asal_kampus')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
              </div>
              <div>
                <label class="f-label">Jurusan / Prodi</label>
                <input type="text" name="jurusan" value="{{ old('jurusan') }}" class="f-input"
                  placeholder="Contoh: Teknik Informatika">
                @error('jurusan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
              </div>
            </div>

            <!-- Informasi Tanggal dari Requirement (Readonly) -->
            <div class="bg-[#EEF3FA] rounded-xl p-4 mb-4">
              <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-calendar-alt text-[#033566]"></i>
                <span class="text-xs font-semibold text-[#033566] uppercase tracking-wider">Informasi Jadwal Magang</span>
              </div>
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <p class="text-[#6B7FA3]">Tanggal Mulai</p>
                  <p class="font-semibold text-[#0A1F3F]">
                    {{ \Carbon\Carbon::parse($requirement->tanggal_mulai)->translatedFormat('d F Y') }}
                  </p>
                </div>
                <div>
                  <p class="text-[#6B7FA3]">Tanggal Selesai</p>
                  <p class="font-semibold text-[#0A1F3F]">
                    {{ \Carbon\Carbon::parse($requirement->tanggal_selesai)->translatedFormat('d F Y') }}
                  </p>
                </div>
              </div>
              <p class="text-xs text-[#6B7FA3] mt-2">
                <i class="fas fa-info-circle mr-1"></i>
                Jadwal magang sudah ditentukan oleh admin dan tidak dapat diubah.
              </p>
            </div>

            <!-- Hidden input untuk tanggal -->
            <input type="hidden" name="tanggal_mulai" value="{{ $requirement->tanggal_mulai_magang }}">
            <input type="hidden" name="tanggal_selesai" value="{{ $requirement->tanggal_selesai_magang }}">

            <!-- CV (Wajib) -->
            <div>
              <label class="f-label">CV (PDF) <span class="required-star">*</span></label>
              <label
                class="drop-zone flex items-center gap-3 px-4 py-3.5 bg-[#F8FAFE] border-2 border-dashed border-[#E2E8F4] rounded-xl cursor-pointer">
                <div class="w-9 h-9 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                  <i class="fas fa-file-alt text-[#033566]"></i>
                </div>
                <div>
                  <p class="text-sm font-semibold text-[#0A1F3F]" id="cv-name">Pilih file PDF</p>
                  <p class="text-xs text-[#6B7FA3]">Ukuran maks. 2 MB</p>
                </div>
                <input type="file" name="cv" id="cv" accept="application/pdf" class="hidden"
                  onchange="validateFile(this, 'cv-name', true)" required>
              </label>
              <div class="error-text hidden text-red-500 text-xs mt-1" id="cv-error"></div>
              @error('cv')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Transkrip Nilai (Wajib) -->
            <div>
              <label class="f-label">Transkrip Nilai (PDF) <span class="required-star">*</span></label>
              <label
                class="drop-zone flex items-center gap-3 px-4 py-3.5 bg-[#F8FAFE] border-2 border-dashed border-[#E2E8F4] rounded-xl cursor-pointer">
                <div class="w-9 h-9 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                  <i class="fas fa-graduation-cap text-[#033566]"></i>
                </div>
                <div>
                  <p class="text-sm font-semibold text-[#0A1F3F]" id="transkrip-name">Pilih file PDF</p>
                  <p class="text-xs text-[#6B7FA3]">Ukuran maks. 2 MB</p>
                </div>
                <input type="file" name="transkrip_nilai" id="transkrip_nilai" accept="application/pdf" class="hidden"
                  onchange="validateFile(this, 'transkrip-name', true)" required>
              </label>
              <div class="error-text hidden text-red-500 text-xs mt-1" id="transkrip-error"></div>
              @error('transkrip_nilai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Surat Pengantar (Opsional) -->
            <div>
              <label class="f-label">Surat Pengantar (PDF) <span class="optional-text">(Opsional)</span></label>
              <label
                class="drop-zone flex items-center gap-3 px-4 py-3.5 bg-[#F8FAFE] border-2 border-dashed border-[#E2E8F4] rounded-xl cursor-pointer">
                <div class="w-9 h-9 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                  <i class="fas fa-cloud-upload-alt text-[#033566]"></i>
                </div>
                <div>
                  <p class="text-sm font-semibold text-[#0A1F3F]" id="surat-name">Pilih file PDF (Opsional)</p>
                  <p class="text-xs text-[#6B7FA3]">Ukuran maks. 2 MB</p>
                </div>
                <input type="file" name="surat_pengantar" id="surat_pengantar" accept="application/pdf" class="hidden"
                  onchange="validateFile(this, 'surat-name', false)">
              </label>
              <div class="error-text hidden text-red-500 text-xs mt-1" id="surat-error"></div>
              @error('surat_pengantar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
              class="w-full py-3.5 bg-[#033566] text-white font-bold text-sm rounded-xl hover:bg-[#03305C] transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
              <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
            </button>
          </form>
        </div>

        {{-- CASE 4 — Tidak ada lowongan aktif --}}
      @else

        <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] p-10 text-center">
          <div class="w-16 h-16 bg-[#EEF3FA] rounded-2xl flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-calendar-times text-[#033566] text-2xl"></i>
          </div>
          <h3 class="font-extrabold text-[#0A1F3F] text-lg mb-2">Belum Ada Lowongan Magang</h3>
          <p class="text-[#6B7FA3] text-sm max-w-sm mx-auto leading-relaxed">Saat ini belum ada periode magang yang aktif.
            Kami akan menginformasikan melalui email saat pendaftaran dibuka kembali.</p>
          <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 mt-6 px-6 py-2.5 bg-[#033566] text-white font-semibold text-sm rounded-xl hover:bg-[#03305C] transition-all">
            <i class="fas fa-home"></i> Kembali ke Beranda
          </a>
        </div>

      @endif

    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const c = document.getElementById('countdown-container');
      if (!c) return;
      function tick() {
        const diff = new Date(c.dataset.deadline).getTime() - Date.now();
        if (diff <= 0) return;
        document.getElementById('cd-days').textContent = Math.floor(diff / 86400000);
        document.getElementById('cd-hours').textContent = Math.floor((diff % 86400000) / 3600000);
        document.getElementById('cd-minutes').textContent = Math.floor((diff % 3600000) / 60000);
        document.getElementById('cd-seconds').textContent = Math.floor((diff % 60000) / 1000);
      }
      tick(); setInterval(tick, 1000);
    })();

    function updateCVName(input) {
      const label = document.getElementById('cv-name');
      label.textContent = input.files[0]?.name ?? 'Pilih file PDF';
    }

    function updateTranskripName(input) {
      const label = document.getElementById('transkrip-name');
      label.textContent = input.files[0]?.name ?? 'Pilih file PDF';
    }

    function updateSuratName(input) {
      const label = document.getElementById('surat-name');
      label.textContent = input.files[0]?.name ?? 'Pilih file PDF (Opsional)';
    }

    function validateFile(input, labelId, isRequired) {
      const file = input.files[0];
      const label = document.getElementById(labelId);
      const errorDiv = document.getElementById(`${input.id}-error`);

      if (!file) {
        if (isRequired) {
          label.textContent = 'Pilih file PDF';
          if (errorDiv) {
            errorDiv.textContent = 'File wajib diunggah';
            errorDiv.classList.remove('hidden');
          }
          input.classList.add('border-red-500');
          return false;
        } else {
          label.textContent = 'Pilih file PDF (Opsional)';
          if (errorDiv) errorDiv.classList.add('hidden');
          input.classList.remove('border-red-500');
          return true;
        }
      }

      // Validasi tipe file
      if (file.type !== 'application/pdf') {
        label.textContent = input.id === 'surat_pengantar' ? 'Pilih file PDF (Opsional)' : 'Pilih file PDF';
        if (errorDiv) {
          errorDiv.textContent = 'File harus berformat PDF';
          errorDiv.classList.remove('hidden');
        }
        input.classList.add('border-red-500');
        input.value = '';
        return false;
      }

      // Validasi ukuran file (2MB = 2 * 1024 * 1024 = 2097152 bytes)
      const maxSize = 2 * 1024 * 1024;
      if (file.size > maxSize) {
        label.textContent = input.id === 'surat_pengantar' ? 'Pilih file PDF (Opsional)' : 'Pilih file PDF';
        if (errorDiv) {
          errorDiv.textContent = 'Ukuran file maksimal 2 MB';
          errorDiv.classList.remove('hidden');
        }
        input.classList.add('border-red-500');
        input.value = '';
        return false;
      }

      // Validasi sukses
      label.textContent = file.name;
      if (errorDiv) errorDiv.classList.add('hidden');
      input.classList.remove('border-red-500');
      return true;
    }

    // Fungsi untuk validasi form sebelum submit
    function validateForm() {
      let isValid = true;

      // Validasi CV (wajib)
      const cvInput = document.getElementById('cv');
      if (!cvInput.files.length) {
        const errorDiv = document.getElementById('cv-error');
        if (errorDiv) {
          errorDiv.textContent = 'CV wajib diunggah';
          errorDiv.classList.remove('hidden');
        }
        cvInput.classList.add('border-red-500');
        isValid = false;
      } else {
        const file = cvInput.files[0];
        if (file.size > 2 * 1024 * 1024) {
          const errorDiv = document.getElementById('cv-error');
          if (errorDiv) {
            errorDiv.textContent = 'Ukuran CV maksimal 2 MB';
            errorDiv.classList.remove('hidden');
          }
          isValid = false;
        }
      }

      // Validasi Transkrip Nilai (wajib)
      const transkripInput = document.getElementById('transkrip_nilai');
      if (!transkripInput.files.length) {
        const errorDiv = document.getElementById('transkrip-error');
        if (errorDiv) {
          errorDiv.textContent = 'Transkrip nilai wajib diunggah';
          errorDiv.classList.remove('hidden');
        }
        transkripInput.classList.add('border-red-500');
        isValid = false;
      } else {
        const file = transkripInput.files[0];
        if (file.size > 2 * 1024 * 1024) {
          const errorDiv = document.getElementById('transkrip-error');
          if (errorDiv) {
            errorDiv.textContent = 'Ukuran transkrip nilai maksimal 2 MB';
            errorDiv.classList.remove('hidden');
          }
          isValid = false;
        }
      }

      // Validasi Asal Kampus
      const asalKampus = document.getElementById('asal_kampus');
      if (!asalKampus.value.trim()) {
        isValid = false;
      }

      return isValid;
    }

    // Event listener untuk form submit
    const form = document.querySelector('form');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (!validateForm()) {
          e.preventDefault();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    }
  </script>
@endpush