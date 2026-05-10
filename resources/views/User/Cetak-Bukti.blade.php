@extends('layouts.app')

@section('content')
    <div class="bg-[#F4F7FB] min-h-screen pt-20 pb-12">
        <div class="container mx-auto px-4 max-w-4xl">

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 mb-6 print:hidden">
                <a href="{{ route('user.pendaftaran') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all text-sm font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#033566] text-white rounded-lg hover:bg-[#03305C] transition-all text-sm font-medium shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Cetak / Simpan PDF
                </button>
            </div>

            <!-- Dokumen Bukti -->
            <div id="buktiPDF" class="bg-white shadow-md rounded-xl overflow-hidden">
                <div class="p-8 md:p-10">

                    <!-- Kop Surat -->
                    <div class="text-center border-b border-gray-200 pb-6 mb-6">
                        <div class="flex items-center justify-center gap-4 mb-4">
                            <img src="{{ asset('bootslander/assets/img/Logo.png') }}" alt="Logo" class="h-14 w-auto">
                            <div class="w-px h-10 bg-gray-300"></div>
                            <div class="text-left">
                                <div class="text-[10px] text-gray-500 uppercase tracking-wider">KANTOR WILAYAH</div>
                                <div class="text-sm font-bold text-[#033566]">DIREKTORAT JENDERAL IMIGRASI</div>
                                <div class="text-[10px] text-gray-500">Sumatera Utara</div>
                            </div>
                        </div>
                        <h1 class="text-lg font-bold text-[#033566] mt-2">BUKTI PENDAFTARAN MAGANG</h1>
                        <p class="text-[11px] text-gray-500 mt-1">Aplikasi Anak Magang (AMang)</p>
                    </div>

                    <!-- Nomor dan Tanggal -->
                    <div class="flex justify-between items-center text-sm mb-5">
                        <div>
                            <span class="text-gray-500 text-xs">No. Registrasi:</span>
                            <span
                                class="font-semibold text-[#033566] text-sm">#{{ str_pad($pendaftaran->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 text-xs">Tanggal Cetak:</span>
                            <span class="font-medium text-sm">{{ now()->format('d/m/Y H:i') }} WIB</span>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-5">
                        @if($pendaftaran->status == 'pending')
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 bg-yellow-50 text-yellow-700 rounded-full text-[11px] font-semibold border border-yellow-200">
                                <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                Menunggu Verifikasi
                            </div>
                        @elseif($pendaftaran->status == 'diterima')
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 bg-green-50 text-green-700 rounded-full text-[11px] font-semibold border border-green-200">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Diterima
                            </div>
                        @else
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 bg-red-50 text-red-700 rounded-full text-[11px] font-semibold border border-red-200">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Ditolak
                            </div>
                        @endif
                    </div>

                    <!-- Informasi Pendaftar -->
                    <div class="mb-5">
                        <h2
                            class="text-xs font-bold text-[#033566] uppercase tracking-wider border-b border-gray-200 pb-2 mb-3">
                            INFORMASI PENDAFTAR
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Nama Lengkap</div>
                                <div class="font-medium">{{ Auth::user()->name }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Email</div>
                                <div class="font-medium">{{ Auth::user()->email }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Asal Kampus</div>
                                <div class="font-medium">{{ $pendaftaran->asal_kampus }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Jurusan / Prodi</div>
                                <div class="font-medium">{{ $pendaftaran->jurusan ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Magang -->
                    <div class="mb-5">
                        <h2
                            class="text-xs font-bold text-[#033566] uppercase tracking-wider border-b border-gray-200 pb-2 mb-3">
                            INFORMASI MAGANG
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Tanggal Mulai</div>
                                <div class="font-medium">
                                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->translatedFormat('d F Y') }}
                                </div>
                            </div>
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Tanggal Selesai</div>
                                <div class="font-medium">
                                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_selesai)->translatedFormat('d F Y') }}
                                </div>
                            </div>
                            <div>
                                <div class="text-gray-500 text-[10px] mb-0.5">Durasi</div>
                                <div class="font-medium">
                                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->diffInDays($pendaftaran->tanggal_selesai) + 1 }}
                                    Hari
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dokumen Pendaftaran -->
                    <div class="mb-5">
                        <h2
                            class="text-xs font-bold text-[#033566] uppercase tracking-wider border-b border-gray-200 pb-2 mb-3">
                            DOKUMEN PENDAFTARAN
                        </h2>
                        <div class="space-y-1.5 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="w-28 text-gray-500 text-xs">Surat Pengantar</span>
                                <span class="text-sm">:
                                    {{ $pendaftaran->surat_pengantar ? '✓ Terupload' : '✗ Tidak ada' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-28 text-gray-500 text-xs">CV / Portofolio</span>
                                <span class="text-sm">: {{ $pendaftaran->cv ? '✓ Terupload' : '✗ Tidak ada' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-28 text-gray-500 text-xs">Transkrip Nilai</span>
                                <span class="text-sm">:
                                    {{ $pendaftaran->transkrip_nilai ? '✓ Terupload' : '✗ Tidak ada' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Alasan Penolakan -->
                    @if($pendaftaran->status == 'ditolak' && $pendaftaran->alasan_penolakan)
                        <div class="mb-5 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <div class="text-[10px] font-semibold text-red-600 uppercase tracking-wider mb-1">Alasan Penolakan
                            </div>
                            <div class="text-sm text-red-700">{{ $pendaftaran->alasan_penolakan }}</div>
                        </div>
                    @endif

                    <!-- Tanda Tangan -->
                    @if($pendaftaran->status == 'diterima')
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="grid grid-cols-2 gap-8">
                                <div class="text-center">
                                    <div class="text-[10px] text-gray-500 mb-6">Pendaftar,</div>
                                    <div class="mt-8 pt-2">
                                        <div class="border-t border-gray-400 w-32 mx-auto"></div>
                                        <div class="text-[11px] font-medium mt-1">{{ Auth::user()->name }}</div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="text-[10px] text-gray-500 mb-6">Pejabat Berwenang,</div>
                                    <div class="mt-8 pt-2">
                                        <div class="border-t border-gray-400 w-32 mx-auto"></div>
                                        <div class="text-[11px] font-medium mt-1">Kantor Wilayah Imigrasi Sumut</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Footer -->
                    <div class="mt-6 pt-4 border-t border-gray-200 text-center">
                        <p class="text-[9px] text-gray-400">
                            Dokumen ini dibuat secara otomatis oleh sistem AMang<br>
                            dan merupakan bukti sah pendaftaran magang.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {

            /* Sembunyikan navbar dan tombol saat print */
            header,
            footer,
            .print\:hidden,
            .flex.justify-end,
            button,
            .fixed,
            nav,
            .navbar,
            #header,
            .bg-\[#F4F7FB\] .flex.justify-end {
                display: none !important;
            }

            /* Reset background */
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .bg-\[#F4F7FB\] {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .bg-white {
                background: white !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Setting ukuran kertas A4 */
            @page {
                size: A4;
                margin: 1.5cm;
            }

            /* Warna untuk print */
            .bg-yellow-50 {
                background-color: #fefce8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .bg-green-50 {
                background-color: #f0fdf4 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .bg-red-50 {
                background-color: #fef2f2 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .text-\[#033566\] {
                color: #033566 !important;
            }
        }
    </style>
@endsection