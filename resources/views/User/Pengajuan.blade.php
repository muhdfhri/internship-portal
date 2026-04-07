@extends('layouts.app')

@push('styles')
    <style>
        .drop-zone {
            transition: border-color .2s, background .2s;
        }

        .drop-zone:hover {
            border-color: #033566 !important;
            background: #EEF3FA;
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

        /* Alert animation */
        .alert-notification {
            animation: slideIn 0.3s ease-out;
        }
        .alert-hide {
            animation: slideOut 0.3s ease-out forwards;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-10px);
                display: none;
            }
        }

        /* Anggota Card Animation */
        .anggota-card {
            animation: fadeSlide .25s ease;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endpush

@section('content')
    <div class="bg-[#F4F7FB] min-h-screen pt-24 pb-12">
        <div class="container mx-auto px-4 max-w-3xl">

            <!-- Alert Notifikasi -->
            @if(session('success'))
            <div id="successAlert" class="alert-notification bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="closeAlert('successAlert')" class="text-green-500 hover:text-green-700">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div id="errorAlert" class="alert-notification bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                    <span class="text-sm">{{ session('error') }}</span>
                </div>
                <button onclick="closeAlert('errorAlert')" class="text-red-500 hover:text-red-700">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif

            @php
                $pengajuan = \App\Models\PengajuanMagang::where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'disetujui'])
                    ->first();
            @endphp

            {{-- SUDAH MENGAJUKAN --}}
            @if($pengajuan)
                <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-[#E2E8F4]">
                        <div class="w-9 h-9 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
                            <i data-lucide="file-text" class="w-4 h-4 text-[#033566]"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-extrabold text-[#0A1F3F] text-base">Status Pengajuan Magang Mandiri</h3>
                            <p class="text-[#6B7FA3] text-xs">Diajukan
                                {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $pengajuan->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                            {{ $pengajuan->status === 'pending' ? 'Menunggu' : '✓ Disetujui' }}
                        </span>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="bg-[#F8FAFE] rounded-xl p-5">
                            <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i data-lucide="info" class="w-3.5 h-3.5"></i> Detail Pengajuan
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="f-label">Asal Kampus</p>
                                    <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pengajuan->asal_kampus }}</p>
                                </div>
                                <div>
                                    <p class="f-label">Jurusan</p>
                                    <p class="text-sm font-semibold text-[#0A1F3F]">{{ $pengajuan->jurusan ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="f-label">Tanggal Mulai</p>
                                    <p class="text-sm font-semibold text-[#0A1F3F]">
                                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="f-label">Tanggal Selesai</p>
                                    <p class="text-sm font-semibold text-[#0A1F3F]">
                                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="f-label">Durasi</p>
                                    <p class="text-sm font-semibold text-[#0A1F3F]">
                                        {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->diffInDays($pengajuan->tanggal_selesai) + 1 }}
                                        hari</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#F8FAFE] rounded-xl p-5">
                            <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i> Dokumen
                            </p>
                            <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-[#E2E8F4]">
                                <i data-lucide="file-pdf" class="w-8 h-8 text-red-500 flex-shrink-0"></i>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-[#0A1F3F]">Surat_Pengantar.pdf</p>
                                    <a href="{{ asset('storage/' . $pengajuan->surat_pengantar) }}" download
                                        class="text-xs font-semibold text-[#033566] hover:underline flex items-center gap-1 mt-1">
                                        <i data-lucide="download" class="w-3 h-3"></i> Unduh
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Anggota Kelompok --}}
                        @if(isset($pengajuan->anggota) && $pengajuan->anggota->count() > 0)
                            <div class="bg-[#F8FAFE] rounded-xl p-5">
                                <p class="text-xs font-bold text-[#033566] uppercase tracking-wider mb-3 flex items-center gap-2">
                                    <i data-lucide="users" class="w-3.5 h-3.5"></i> Anggota Kelompok 
                                    <span class="text-[#6B7FA3] font-normal normal-case">({{ $pengajuan->anggota->count() }} orang)</span>
                                </p>
                                <div class="grid gap-3">
                                    @foreach($pengajuan->anggota as $ang)
                                        <div class="bg-white rounded-xl p-4 border border-[#E2E8F4] flex gap-3">
                                            <div class="w-9 h-9 bg-[#EEF3FA] rounded-full flex items-center justify-center flex-shrink-0">
                                                <i data-lucide="user" class="w-4 h-4 text-[#033566]"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-[#0A1F3F]">{{ $ang->nama_anggota }}</p>
                                                <p class="text-xs text-[#6B7FA3]">NIM: {{ $ang->nim_anggota ?? '-' }}</p>
                                                <p class="text-xs text-[#6B7FA3]">{{ $ang->jurusan_anggota ?? '-' }}</p>
                                                <p class="text-xs text-[#6B7FA3]">{{ $ang->email_anggota ?? '-' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($pengajuan->status === 'pending')
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 flex gap-4">
                                <div class="w-11 h-11 rounded-full bg-yellow-100 flex items-center justify-center">
                                    <i data-lucide="clock" class="w-5 h-5 text-yellow-600"></i>
                                </div>
                                <div>
                                    <h5 class="font-bold text-yellow-700 text-sm mb-1">Sedang Diproses</h5>
                                    <p class="text-xs text-yellow-600/80">Pengajuan Anda sedang ditinjau oleh tim kami.</p>
                                </div>
                            </div>
                            <div class="flex gap-3 pt-1">
                                <a href="{{ route('batalkan.pengajuan', $pengajuan->id) }}"
                                    onclick="return confirm('Yakin ingin membatalkan pengajuan?')"
                                    class="px-5 py-2.5 bg-red-50 text-red-600 font-semibold text-sm rounded-xl border border-red-200 hover:bg-red-100 transition-all flex items-center gap-2">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i> Batalkan
                                </a>
                            </div>
                        @elseif($pengajuan->status === 'disetujui')
                            <div class="bg-green-50 border border-green-200 rounded-xl p-5 flex gap-4">
                                <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                                </div>
                                <div>
                                    <h5 class="font-bold text-green-700 text-sm mb-1">Pengajuan Disetujui! 🎉</h5>
                                    <p class="text-xs text-green-600/80">Pengajuan magang mandiri Anda telah disetujui.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            {{-- FORM PENGAJUAN MAGANG MANDIRI --}}
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F4] overflow-hidden">
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-[#E2E8F4]">
                        <div class="w-9 h-9 rounded-xl bg-[#EEF3FA] flex items-center justify-center">
                            <i data-lucide="file-text" class="w-4 h-4 text-[#033566]"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-[#0A1F3F] text-base">Pengajuan Magang Mandiri</h3>
                            <p class="text-[#6B7FA3] text-xs">Ajukan permohonan magang dengan jadwal sesuai kebutuhan Anda</p>
                        </div>
                    </div>

                    <form action="{{ route('form.pengajuan') }}" method="POST" enctype="multipart/form-data"
                        class="p-6 space-y-5">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="f-label">Asal Kampus / Sekolah <span class="text-red-400">*</span></label>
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

                        <div>
                            <label class="f-label">No. Telepon</label>
                            <input type="tel" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" class="f-input"
                                placeholder="08xxxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            @error('no_hp')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="f-label">Tanggal Mulai <span class="text-red-400">*</span></label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="f-input" required>
                                @error('tanggal_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="f-label">Tanggal Selesai <span class="text-red-400">*</span></label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="f-input" required>
                                <p id="dateError" class="text-red-500 text-xs mt-1 hidden">Tanggal selesai harus setelah tanggal mulai</p>
                                @error('tanggal_selesai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="f-label">Deskripsi Tugas (Opsional)</label>
                            <textarea name="deskripsi_tugas" rows="3" class="f-input"
                                placeholder="Jelaskan secara singkat tugas yang akan dilakukan selama magang...">{{ old('deskripsi_tugas') }}</textarea>
                            @error('deskripsi_tugas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Data Anggota -->
                        <div class="bg-[#F8FAFE] rounded-xl p-5">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h5 class="font-bold text-[#0A1F3F] text-sm flex items-center gap-2">
                                        <i data-lucide="users" class="w-4 h-4 text-[#033566]"></i> Data Anggota
                                    </h5>
                                    <p class="text-xs text-[#6B7FA3] mt-0.5">Tambahkan anggota kelompok (maks. 6 orang)</p>
                                </div>
                                <button type="button" onclick="tambahAnggota()"
                                    class="flex items-center gap-2 px-4 py-2 bg-white border border-[rgba(3,53,102,0.2)] text-[#033566] font-semibold text-xs rounded-xl hover:bg-[#EEF3FA] transition-all">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah
                                </button>
                            </div>
                            <div id="anggota-container" class="space-y-3"></div>
                            <p class="text-xs text-[#6B7FA3] mt-3" id="anggota-hint">Belum ada anggota yang ditambahkan.</p>
                        </div>

                        <div>
                            <label class="f-label">Surat Pengantar (PDF) <span class="text-red-400">*</span></label>
                            <label
                                class="drop-zone flex items-center gap-3 px-4 py-3.5 bg-[#F8FAFE] border-2 border-dashed border-[#E2E8F4] rounded-xl cursor-pointer">
                                <div class="w-9 h-9 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                                    <i data-lucide="cloud-upload" class="w-4 h-4 text-[#033566]"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-[#0A1F3F]" id="file-name">Pilih file PDF</p>
                                    <p class="text-xs text-[#6B7FA3]">Ukuran maks. 5 MB</p>
                                </div>
                                <input type="file" name="surat_pengantar" id="surat_pengantar" accept="application/pdf" class="hidden"
                                    onchange="updateFileName(this)" required>
                            </label>
                            @error('surat_pengantar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="f-label">CV / Portofolio (PDF, Opsional)</label>
                            <label
                                class="drop-zone flex items-center gap-3 px-4 py-3.5 bg-[#F8FAFE] border-2 border-dashed border-[#E2E8F4] rounded-xl cursor-pointer">
                                <div class="w-9 h-9 bg-[#EEF3FA] rounded-lg flex items-center justify-center">
                                    <i data-lucide="file" class="w-4 h-4 text-[#033566]"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-[#0A1F3F]" id="cv-name">Pilih file PDF (Opsional)</p>
                                    <p class="text-xs text-[#6B7FA3]">Ukuran maks. 5 MB</p>
                                </div>
                                <input type="file" name="cv" id="cv" accept="application/pdf" class="hidden"
                                    onchange="updateCVName(this)">
                            </label>
                            @error('cv')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" id="submitBtn"
                            class="w-full py-3.5 bg-[#033566] text-white font-bold text-sm rounded-xl hover:bg-[#03305C] transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-4 h-4"></i> Ajukan Magang Mandiri
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>

    <script>
        // Auto hide alert after 5 seconds
        function closeAlert(alertId) {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.classList.add('alert-hide');
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }
        }

        // Auto close alerts after 5 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('successAlert');
            const errorAlert = document.getElementById('errorAlert');
            if (successAlert) closeAlert('successAlert');
            if (errorAlert) closeAlert('errorAlert');
        }, 5000);

        // Validasi tanggal
        const tglMulai = document.getElementById('tanggal_mulai');
        const tglSelesai = document.getElementById('tanggal_selesai');
        const dateError = document.getElementById('dateError');

        function validateDates() {
            if (tglMulai && tglSelesai && tglMulai.value && tglSelesai.value) {
                if (new Date(tglSelesai.value) <= new Date(tglMulai.value)) {
                    dateError.classList.remove('hidden');
                    tglSelesai.classList.add('border-red-500');
                    return false;
                } else {
                    dateError.classList.add('hidden');
                    tglSelesai.classList.remove('border-red-500');
                    return true;
                }
            }
            return true;
        }

        if (tglMulai && tglSelesai) {
            tglMulai.addEventListener('change', validateDates);
            tglSelesai.addEventListener('change', validateDates);
        }

        function updateFileName(input) {
            const label = document.getElementById('file-name');
            if (input.files && input.files[0]) {
                label.textContent = input.files[0].name;
            } else {
                label.textContent = 'Pilih file PDF';
            }
        }

        function updateCVName(input) {
            const label = document.getElementById('cv-name');
            if (input.files && input.files[0]) {
                label.textContent = input.files[0].name;
            } else {
                label.textContent = 'Pilih file PDF (Opsional)';
            }
        }

        // Anggota management - menggunakan pengajuan_id
        let anggotaCount = 0;
        
        function tambahAnggota() {
            if (anggotaCount >= 6) { 
                alert('Maksimal 6 anggota'); 
                return; 
            }
            anggotaCount++;
            document.getElementById('anggota-hint').style.display = 'none';
            
            const idx = anggotaCount;
            const div = document.createElement('div');
            div.className = 'anggota-card bg-white rounded-xl p-4 border border-[#E2E8F4]';
            div.id = `anggota-${idx}`;
            div.innerHTML = `
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs font-bold text-[#033566] uppercase tracking-wider">Anggota ${idx}</span>
                    <button type="button" onclick="hapusAnggota(${idx})" class="w-7 h-7 bg-red-50 text-red-500 rounded-lg flex items-center justify-center hover:bg-red-100 transition-all text-xs">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="f-label">Nama Lengkap *</label>
                        <input type="text" name="anggota[${idx}][nama_anggota]" class="f-input" placeholder="Nama lengkap" required>
                    </div>
                    <div>
                        <label class="f-label">NIM / NIS</label>
                        <input type="text" name="anggota[${idx}][nim_anggota]" class="f-input" placeholder="Nomor induk">
                    </div>
                    <div>
                        <label class="f-label">Jurusan *</label>
                        <input type="text" name="anggota[${idx}][jurusan_anggota]" class="f-input" placeholder="Program studi" required>
                    </div>
                    <div>
                        <label class="f-label">Email</label>
                        <input type="email" name="anggota[${idx}][email_anggota]" class="f-input" placeholder="email@contoh.com">
                    </div>
                </div>
                <div>
                    <label class="f-label">No. HP</label>
                    <input type="text" name="anggota[${idx}][no_hp_anggota]" class="f-input" placeholder="08xxxxxxxxxx">
                </div>
            `;
            document.getElementById('anggota-container').appendChild(div);
        }

        function hapusAnggota(idx) {
            const el = document.getElementById(`anggota-${idx}`);
            if (!el) return;
            el.style.cssText = 'opacity:0;transform:translateY(-6px);transition:all .2s';
            setTimeout(() => {
                el.remove();
                anggotaCount = Math.max(0, anggotaCount - 1);
                if (!anggotaCount) document.getElementById('anggota-hint').style.display = '';
            }, 200);
        }
    </script>
@endsection