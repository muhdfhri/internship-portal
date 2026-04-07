@extends('layouts.app')

@push('styles')
    <style>
        /* Subtle shimmer animation untuk header & stats */
        @keyframes _shimmer {
            0% {
                background-position: -400px 0;
            }

            100% {
                background-position: 400px 0;
            }
        }

        .rw-header-bg {
            background: linear-gradient(135deg,
                    #FAFAFA 0%,
                    #F4F7FB 40%,
                    #FAFAFA 60%,
                    #EEF3FA 100%);
            background-size: 800px 100%;
            animation: _shimmer 6s ease-in-out infinite alternate;
        }

        .rw-stat-bg {
            background: linear-gradient(120deg,
                    #FFFFFF 0%,
                    #FAFAFA 50%,
                    #F4F7FB 100%);
            background-size: 600px 100%;
            animation: _shimmer 5s ease-in-out infinite alternate;
        }

        /* Row hover */
        .rw-row {
            transition: background-color 0.15s ease;
        }

        .rw-row:hover {
            background-color: #FAFAFA;
        }

        /* Kebab panel */
        .kpanel {
            display: none;
        }

        .kpanel.open {
            display: block;
        }
    </style>
@endpush

@section('content')
    <div class="bg-[#F4F7FB] min-h-screen pt-24 pb-12">
        <div class="container mx-auto px-4 max-w-5xl">

            {{-- ── Page Header (updated) ──────────────── --}}
            <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] shadow-sm p-6 mb-6 hover:shadow-md transition-all duration-300"
                data-aos="fade-up">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#033566]/10 rounded-xl flex items-center justify-center">
                        <i data-lucide="history" class="w-5 h-5 text-[#033566]"></i>
                    </div>
                    <div>
                        <h1 class="font-heading text-xl font-bold text-[#0A1F3F]">Riwayat Pendaftaran</h1>
                        <p class="text-[#6B7FA3] text-[13px] mt-0.5">Semua riwayat pendaftaran magang — lowongan regular
                            &amp;
                            pengajuan mandiri</p>
                    </div>
                </div>
            </div>

            @if($riwayat->count() > 0)

                {{-- ── Stats Cards (updated) ─────────────── --}}
                @php
                    $total = $riwayat->count();
                    $diterima = $riwayat->whereIn('status', ['diterima', 'disetujui'])->count();
                    $pending = $riwayat->where('status', 'pending')->count();
                    $ditolak = $riwayat->where('status', 'ditolak')->count();
                @endphp

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6" data-aos="fade-up" data-aos-delay="50">
                    <!-- Card 1: Total -->
                    <div
                        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                        <div class="text-2xl font-bold text-[#033566]">{{ $total }}</div>
                        <div class="text-[11px] text-[#6B7FA3] mt-1 uppercase tracking-wide">Total Pendaftaran</div>
                    </div>

                    <!-- Card 2: Diterima / Disetujui -->
                    <div
                        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                        <div class="text-2xl font-bold text-green-600">{{ $diterima }}</div>
                        <div class="text-[11px] text-[#6B7FA3] mt-1 uppercase tracking-wide">Diterima / Disetujui</div>
                    </div>

                    <!-- Card 3: Menunggu -->
                    <div
                        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                        <div class="text-2xl font-bold text-yellow-600">{{ $pending }}</div>
                        <div class="text-[11px] text-[#6B7FA3] mt-1 uppercase tracking-wide">Menunggu</div>
                    </div>

                    <!-- Card 4: Ditolak -->
                    <div
                        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] p-5 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                        <div class="text-2xl font-bold text-red-600">{{ $ditolak }}</div>
                        <div class="text-[11px] text-[#6B7FA3] mt-1 uppercase tracking-wide">Ditolak</div>
                    </div>
                </div>

                {{-- ── Stacked List ──────────────────────────────────── --}}
                @php
                    $statusMap = [
                        'pending' => ['label' => 'Menunggu', 'cls' => 'text-[#92400e] bg-[#fef9c3] border-[#fde68a]', 'dot' => 'bg-[#ca8a04]'],
                        'diterima' => ['label' => 'Diterima', 'cls' => 'text-[#14532d] bg-[#dcfce7] border-[#bbf7d0]', 'dot' => 'bg-[#16a34a]'],
                        'disetujui' => ['label' => 'Disetujui', 'cls' => 'text-[#14532d] bg-[#dcfce7] border-[#bbf7d0]', 'dot' => 'bg-[#16a34a]'],
                        'ditolak' => ['label' => 'Ditolak', 'cls' => 'text-[#7f1d1d] bg-[#fee2e2] border-[#fecaca]', 'dot' => 'bg-[#dc2626]'],
                    ];
                @endphp

                <div data-aos="fade-up" data-aos-delay="100">
                    <ul
                        class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] shadow-sm overflow-hidden divide-y divide-[rgba(3,53,102,0.06)]">
                        @foreach($riwayat as $item)
                            @php
                                $sc = $statusMap[$item['status']] ?? $statusMap['pending'];
                                $isLowongan = $item['type'] === 'lowongan';
                            @endphp
                            <li class="rw-row flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4">
                                {{-- Left --}}
                                <div class="flex items-start gap-3 min-w-0">
                                    {{-- Type icon --}}
                                    <div
                                        class="flex-shrink-0 mt-0.5 w-8 h-8 rounded-lg flex items-center justify-center {{ $isLowongan ? 'bg-[#EEF3FA]' : 'bg-purple-50' }}">
                                        @if($isLowongan)
                                            <svg class="w-4 h-4 text-[#033566]" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        {{-- Title + badges inline --}}
                                        <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                                            <span
                                                class="text-[14px] font-semibold text-[#0A1F3F] leading-snug">{{ $item['title'] }}</span>
                                            {{-- Status --}}
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-full border {{ $sc['cls'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                                {{ $sc['label'] }}
                                            </span>
                                            {{-- Type --}}
                                            @if($isLowongan)
                                                <span
                                                    class="text-[10px] font-semibold text-[#033566] bg-[#EEF3FA] px-2 py-0.5 rounded-full">Regular</span>
                                            @else
                                                <span
                                                    class="text-[10px] font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full">Mandiri</span>
                                            @endif
                                        </div>

                                        {{-- Meta --}}
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[12px] text-[#6B7FA3]">
                                            @if(!empty($item['location']))
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                                        <circle cx="12" cy="11" r="3" />
                                                    </svg>
                                                    {{ $item['location'] }}
                                                </span>
                                                <span class="text-[#D1D9E6]">·</span>
                                            @endif
                                            <span>{{ \Carbon\Carbon::parse($item['tanggal_mulai'])->translatedFormat('d M Y') }} –
                                                {{ \Carbon\Carbon::parse($item['tanggal_selesai'])->translatedFormat('d M Y') }}</span>
                                            <span class="text-[#D1D9E6]">·</span>
                                            <span>Dikirim
                                                {{ \Carbon\Carbon::parse($item['created_at'])->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Right: actions --}}
                                <div class="flex items-center gap-2 flex-shrink-0 sm:pl-4">
                                    <a href="{{ $item['detail_url'] }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 text-[13px] font-semibold text-[#033566] border border-[rgba(3,53,102,0.18)] rounded-xl hover:bg-[#EEF3FA] hover:border-[#033566] transition-all whitespace-nowrap">
                                        Lihat Detail
                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

            @else

                {{-- ── Empty State ─────────────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-[rgba(3,53,102,0.08)] px-8 py-16 text-center shadow-sm"
                    data-aos="fade-up">
                    <div class="w-14 h-14 mx-auto bg-[#EEF3FA] rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#6B7FA3]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2 M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-[#0A1F3F] mb-2">Belum Ada Riwayat</h3>
                    <p class="text-[#6B7FA3] text-sm max-w-sm mx-auto mb-6 leading-relaxed">Anda belum memiliki riwayat
                        pendaftaran. Mulai dengan memilih lowongan yang tersedia.</p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('user.pendaftaran') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#033566] text-white text-sm font-semibold rounded-full hover:bg-[#03305C] transition-all shadow-sm">
                            Lihat Lowongan
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <a href="{{ route('user.pengajuan') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 border border-[rgba(3,53,102,0.2)] text-[#033566] text-sm font-semibold rounded-full hover:bg-[#EEF3FA] transition-all">
                            Ajukan Mandiri
                        </a>
                    </div>
                </div>

            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Kebab menu toggle
                document.querySelectorAll('.kebab-wrap').forEach(function (wrap) {
                    var btn = wrap.querySelector('.kebab-btn');
                    var panel = wrap.querySelector('.kpanel');
                    if (!btn || !panel) return;

                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        var isOpen = panel.classList.contains('open');
                        // Close all
                        document.querySelectorAll('.kpanel.open').forEach(function (p) {
                            p.classList.remove('open');
                        });
                        if (!isOpen) panel.classList.add('open');
                    });
                });

                document.addEventListener('click', function () {
                    document.querySelectorAll('.kpanel.open').forEach(function (p) {
                        p.classList.remove('open');
                    });
                });

                // Reinit Lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        </script>
    @endpush

@endsection