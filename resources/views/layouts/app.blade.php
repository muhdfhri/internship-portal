<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SiAMang - Sistem Informasi Anak Magang</title>
    <meta name="description" content="Pendaftaran Magang untuk mahasiswa di Kantor Wilayah Imigrasi Sumatera Utara">
    <meta name="keywords" content="Magang, Pendaftaran, Imigrasi, Sumatera Utara">

    <!-- Favicon -->
    <!-- Standard favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-favicon.png') }}">

    <!-- Apple Touch Icon (for iOS devices) -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo-favicon.png') }}">

    <!-- Android Chrome Icons -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-favicon.png') }}">

    <!-- Fallback untuk browser lama -->
    <link href="{{ asset('images/logo-favicon.png') }}" rel="icon">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-background font-body text-on-surface selection:bg-tertiary-fixed-dim selection:text-primary">
    <div id="app">
        @include('layouts.navbar')

        <main class="overflow-x-hidden">
            @if(session('success'))
                <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 animate-slide-down">
                    <div class="bg-success/10 text-success px-6 py-4 rounded-xl shadow-lg border border-success/20">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 animate-slide-down">
                    <div class="bg-error/10 text-error px-6 py-4 rounded-xl shadow-lg border border-error/20">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        @include('layouts.footer')
    </div>

    <!-- Scroll to Top Button -->
    <button id="scroll-top"
        class="fixed bottom-8 right-8 z-50 w-12 h-12 rounded-full bg-primary text-white shadow-lg hover:shadow-xl transition-all duration-300 opacity-0 invisible hover:-translate-y-1">
        <span class="material-symbols-outlined">arrow_upward</span>
    </button>

    <script>
        // Inisialisasi Lucide Icons
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // Fungsi global untuk re-inisialisasi Lucide (untuk AJAX)
        window.reinitLucide = function () {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        };
    </script>

    @stack('scripts')
</body>

</html>