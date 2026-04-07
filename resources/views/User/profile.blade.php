@extends('layouts.app')

@section('content')
    <div class="bg-[#F4F7FB] min-h-screen py-12">
        <div class="container mx-auto px-6 max-w-6xl">

            <!-- Header -->
            <div class="mb-8" data-aos="fade-up">
                <h1 class="font-heading text-3xl font-bold text-[#0A1F3F]">Profil Saya</h1>
                <p class="text-[#6B7FA3] mt-2">Kelola informasi akun dan keamanan Anda</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Sidebar - Info Card -->
                <div class="lg:col-span-1" data-aos="fade-right">
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-[rgba(3,53,102,0.08)] p-6 text-center sticky top-24">
                        <div
                            class="w-24 h-24 mx-auto bg-gradient-to-br from-[#033566] to-[#03305C] rounded-full flex items-center justify-center mb-4 shadow-md">
                            <span class="text-3xl font-bold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-[#0A1F3F]">{{ Auth::user()->name }}</h3>
                        <p class="text-[#6B7FA3] text-sm mt-1">{{ Auth::user()->email }}</p>
                        <div class="mt-4">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#EEF3FA] text-[#033566]">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                        <div class="mt-6 pt-6 border-t border-[rgba(3,53,102,0.08)]">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#6B7FA3]">Bergabung sejak</span>
                                <span
                                    class="font-semibold text-[#0A1F3F]">{{ Auth::user()->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-[#6B7FA3]">Status Akun</span>
                                <span class="font-semibold text-green-600">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content - Forms -->
                <div class="lg:col-span-2 space-y-6" data-aos="fade-left">

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Informasi Profil -->
                    <div class="bg-white rounded-2xl shadow-sm border border-[rgba(3,53,102,0.08)] p-6">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[rgba(3,53,102,0.08)]">
                            <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                                <i data-lucide="user" class="w-5 h-5 text-[#033566]"></i>
                            </div>
                            <h2 class="font-heading text-xl font-bold text-[#0A1F3F]">Informasi Profil</h2>
                        </div>

                        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="name" class="block text-sm font-semibold text-[#0A1F3F] mb-2">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all"
                                    required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-[#0A1F3F] mb-2">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all"
                                    required>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-[#0A1F3F] mb-2">Nomor
                                    Telepon</label>
                                <input type="text" name="phone" id="phone"
                                    value="{{ old('phone', Auth::user()->phone ?? '') }}" placeholder="Contoh: 081234567890"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all">
                            </div>

                            <div>
                                <label for="institution" class="block text-sm font-semibold text-[#0A1F3F] mb-2">Asal
                                    Institusi / Kampus</label>
                                <input type="text" name="institution" id="institution"
                                    value="{{ old('institution', Auth::user()->institution ?? '') }}"
                                    placeholder="Contoh: Universitas Sumatera Utara"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all">
                            </div>

                            <div class="pt-4">
                                <button type="submit"
                                    class="px-6 py-3 bg-[#033566] text-white font-semibold rounded-xl hover:bg-[#03305C] transition-all duration-300 shadow-md hover:shadow-lg">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Form Ubah Password -->
                    <div class="bg-white rounded-2xl shadow-sm border border-[rgba(3,53,102,0.08)] p-6">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[rgba(3,53,102,0.08)]">
                            <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                                <i data-lucide="lock" class="w-5 h-5 text-[#033566]"></i>
                            </div>
                            <h2 class="font-heading text-xl font-bold text-[#0A1F3F]">Ubah Password</h2>
                        </div>

                        <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password"
                                    class="block text-sm font-semibold text-[#0A1F3F] mb-2">Password Saat Ini</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all"
                                    required>
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-semibold text-[#0A1F3F] mb-2">Password
                                    Baru</label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all"
                                    required>
                                <p class="text-xs text-[#6B7FA3] mt-1">Minimal 8 karakter</p>
                            </div>

                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-semibold text-[#0A1F3F] mb-2">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-3 border border-[rgba(3,53,102,0.15)] rounded-xl focus:outline-none focus:border-[#033566] focus:ring-2 focus:ring-[#033566]/20 transition-all"
                                    required>
                            </div>

                            <div class="pt-4">
                                <button type="submit"
                                    class="px-6 py-3 bg-[#033566] text-white font-semibold rounded-xl hover:bg-[#03305C] transition-all duration-300 shadow-md hover:shadow-lg">
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Informasi Akun -->
                    <div class="bg-white rounded-2xl shadow-sm border border-[rgba(3,53,102,0.08)] p-6">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[rgba(3,53,102,0.08)]">
                            <div class="w-10 h-10 bg-[#EEF3FA] rounded-xl flex items-center justify-center">
                                <i data-lucide="info" class="w-5 h-5 text-[#033566]"></i>
                            </div>
                            <h2 class="font-heading text-xl font-bold text-[#0A1F3F]">Informasi Akun</h2>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between py-2 border-b border-[rgba(3,53,102,0.05)]">
                                <span class="text-[#6B7FA3]">ID Pengguna</span>
                                <span class="font-medium text-[#0A1F3F]">#{{ Auth::user()->id }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-[rgba(3,53,102,0.05)]">
                                <span class="text-[#6B7FA3]">Email Terverifikasi</span>
                                <span class="font-medium text-green-600">
                                    {{ Auth::user()->email_verified_at ? 'Ya' : 'Belum' }}
                                </span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-[#6B7FA3]">Terakhir Login</span>
                                <span
                                    class="font-medium text-[#0A1F3F]">{{ Auth::user()->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Reinit Lucide icons after page load
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.reinitLucide === 'function') {
                window.reinitLucide();
            }
        });
    </script>
@endpush