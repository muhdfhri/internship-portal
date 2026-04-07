@php
    $hasItems = $requirements->count() > 0;
    $cur = $requirements->currentPage();
    $last = $requirements->lastPage();
@endphp

@if($hasItems)

    <div class="grid md:grid-cols-2 gap-5">
        @foreach($requirements as $req)
            <a href="{{ route('lowongan.detail', $req->id) }}" class="group block border border-[rgba(3,53,102,0.1)] rounded-2xl p-6
                                    transition-all duration-300 bg-white
                                    hover:border-[#033566] hover:shadow-xl hover:-translate-y-1">

                {{-- Header row --}}
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 bg-gradient-to-br from-[#033566] to-[#03305C] rounded-xl
                                          flex items-center justify-center flex-shrink-0 shadow-sm
                                          group-hover:scale-105 transition-transform duration-300">
                        <i data-lucide="briefcase" class="w-5 h-5 text-white"></i>
                    </div>

                    {{-- Badge: "Segera Tutup" jika ≤ 7 hari, else "Terbaru" --}}
                    @php $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($req->deadline), false); @endphp
                    @if($daysLeft <= 7)
                        <span class="text-[10px] font-bold uppercase tracking-wider text-red-500
                                                       bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">
                            Segera Tutup
                        </span>
                    @else
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#BD934C]
                                                       bg-[rgba(232,192,112,0.15)] border border-[rgba(232,192,112,0.4)]
                                                       px-2.5 py-1 rounded-full">
                            Terbaru
                        </span>
                    @endif
                </div>

                {{-- Posisi (nama lowongan) --}}
                <h3 class="text-[16px] font-bold text-[#0A1F3F] mb-1.5
                                       group-hover:text-[#033566] transition-colors leading-snug">
                    {{ $req->posisi ?? 'Program Magang' }}
                </h3>

                {{-- Period --}}
                <p class="text-[12px] text-[#6B7FA3] mb-3 flex items-center gap-1.5">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 flex-shrink-0"></i>
                    {{ $req->period ?? '-' }}
                </p>

                {{-- Jurusan badges (comma-separated) --}}
                @if($req->jurusan)
                    @php $jItems = array_filter(array_map('trim', explode(',', $req->jurusan))); @endphp
                    @if(count($jItems) > 0)
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @foreach(array_slice($jItems, 0, 3) as $j)
                                <span class="text-[10px] px-2.5 py-1 bg-[#EEF3FA] text-[#033566] font-medium rounded-full">
                                    {{ $j }}
                                </span>
                            @endforeach
                            @if(count($jItems) > 3)
                                <span class="text-[10px] px-2.5 py-1 bg-[#F4F7FB] text-[#6B7FA3] rounded-full">
                                    +{{ count($jItems) - 3 }} lainnya
                                </span>
                            @endif
                        </div>
                    @endif
                @else
                    <div class="mb-4"></div>
                @endif

                {{-- Footer: location, quota, deadline --}}
                <div class="border-t border-[#E8E8F0] pt-3 flex items-center justify-between text-[12px]">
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

                {{-- CTA --}}
                <div class="mt-3 inline-flex items-center gap-2 text-[#033566] font-semibold text-sm
                                        group-hover:gap-3 transition-all duration-300">
                    Lihat Detail
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($requirements->hasPages())
        <div class="mt-10">
            <div class="flex flex-col items-center gap-3">
                <nav class="flex items-center gap-1.5 flex-wrap justify-center">

                    {{-- Prev --}}
                    @if($requirements->onFirstPage())
                        <span class="px-4 py-2 text-[13px] text-[#6B7FA3] border border-[rgba(3,53,102,0.1)]
                                                       rounded-xl opacity-40 cursor-not-allowed select-none">← Prev</span>
                    @else
                        <button type="button" data-page="{{ $cur - 1 }}" class="pag-btn px-4 py-2 text-[13px] font-medium text-[#033566]
                                                         border border-[rgba(3,53,102,0.15)] rounded-xl
                                                         hover:bg-[#EEF3FA] hover:border-[#033566] transition-all">
                            ← Prev
                        </button>
                    @endif

                    {{-- Page numbers --}}
                    @for($p = 1; $p <= $last; $p++)
                        @if($p == 1 || $p == $last || abs($p - $cur) <= 1)
                            @if($p == $cur)
                                <span
                                    class="w-9 h-9 flex items-center justify-center text-[13px] font-bold
                                                                                   text-white bg-[#033566] rounded-xl shadow-sm select-none">{{ $p }}</span>
                            @else
                                <button type="button" data-page="{{ $p }}" class="pag-btn w-9 h-9 flex items-center justify-center text-[13px]
                                                                                     font-medium text-[#6B7FA3] border border-[rgba(3,53,102,0.1)]
                                                                                     rounded-xl hover:border-[#033566] hover:text-[#033566]
                                                                                     hover:bg-[#EEF3FA] transition-all">{{ $p }}</button>
                            @endif
                        @elseif(abs($p - $cur) == 2)
                            <span class="w-9 h-9 flex items-center justify-center text-[13px]
                                                                     text-[#6B7FA3] select-none">…</span>
                        @endif
                    @endfor

                    {{-- Next --}}
                    @if($requirements->hasMorePages())
                        <button type="button" data-page="{{ $cur + 1 }}" class="pag-btn px-4 py-2 text-[13px] font-medium text-[#033566]
                                                         border border-[rgba(3,53,102,0.15)] rounded-xl
                                                         hover:bg-[#EEF3FA] hover:border-[#033566] transition-all">
                            Next →
                        </button>
                    @else
                        <span class="px-4 py-2 text-[13px] text-[#6B7FA3] border border-[rgba(3,53,102,0.1)]
                                                       rounded-xl opacity-40 cursor-not-allowed select-none">Next →</span>
                    @endif

                </nav>
                <p class="text-[12px] text-[#6B7FA3]">
                    Halaman {{ $cur }} dari {{ $last }}
                    &nbsp;·&nbsp; {{ $requirements->total() }} lowongan total
                </p>
            </div>
        </div>
    @endif

@else
    {{-- Empty state --}}
    <div class="text-center py-16">
        <div class="w-20 h-20 mx-auto bg-[#EEF3FA] rounded-full flex items-center justify-center mb-4">
            <i data-lucide="search-x" class="w-9 h-9 text-[#6B7FA3]"></i>
        </div>
        <h3 class="text-lg font-bold text-[#0A1F3F] mb-2">Tidak Ada Lowongan Ditemukan</h3>
        <p class="text-[#6B7FA3] text-sm max-w-sm mx-auto mb-5">
            Tidak ada lowongan yang sesuai. Coba ubah kata kunci atau pilih jurusan lain.
        </p>
    </div>
@endif