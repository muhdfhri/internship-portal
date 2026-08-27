<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AMANG - Aplikasi Anak Magang</title>
    <meta name="description"
        content="Pendaftaran Magang untuk mahasiswa di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara">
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

        {{-- ── Global Alert Toast (DaisyUI) ──────────────────────── --}}
        @if(session('success') || session('error') || session('warning') || session('info'))
            <div id="global-alert-wrapper"
                class="fixed top-20 right-4 z-[9999] flex flex-col gap-2 w-full max-w-sm pointer-events-none"
                style="animation: globalAlertSlideIn .35s cubic-bezier(.21,1.02,.73,1) forwards;">

                @if(session('success'))
                    <div role="alert" class="alert alert-success alert-soft pointer-events-auto shadow-lg" id="g-alert-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                        <button onclick="dismissAlert('g-alert-success')" class="btn btn-ghost btn-xs ml-auto">✕</button>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="alert alert-error alert-soft pointer-events-auto shadow-lg" id="g-alert-error">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                        <button onclick="dismissAlert('g-alert-error')" class="btn btn-ghost btn-xs ml-auto">✕</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div role="alert" class="alert alert-warning alert-soft pointer-events-auto shadow-lg" id="g-alert-warning">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('warning') }}</span>
                        <button onclick="dismissAlert('g-alert-warning')" class="btn btn-ghost btn-xs ml-auto">✕</button>
                    </div>
                @endif

                @if(session('info'))
                    <div role="alert" class="alert alert-info alert-soft pointer-events-auto shadow-lg" id="g-alert-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('info') }}</span>
                        <button onclick="dismissAlert('g-alert-info')" class="btn btn-ghost btn-xs ml-auto">✕</button>
                    </div>
                @endif

            </div>

            <style>
                @keyframes globalAlertSlideIn {
                    from {
                        opacity: 0;
                        transform: translateX(60px);
                    }

                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                }

                @keyframes globalAlertSlideOut {
                    from {
                        opacity: 1;
                        transform: translateX(0);
                    }

                    to {
                        opacity: 0;
                        transform: translateX(60px);
                    }
                }
            </style>

            <script>
                function dismissAlert(id) {
                    const el = document.getElementById(id);
                    if (!el) return;
                    el.style.animation = 'globalAlertSlideOut .3s ease forwards';
                    setTimeout(() => {
                        el.remove();
                        // Hapus wrapper jika kosong
                        const wrapper = document.getElementById('global-alert-wrapper');
                        if (wrapper && wrapper.querySelectorAll('[role="alert"]').length === 0) {
                            wrapper.remove();
                        }
                    }, 300);
                }

                // Auto-dismiss setelah 4 detik
                document.addEventListener('DOMContentLoaded', function () {
                    const ids = ['g-alert-success', 'g-alert-error', 'g-alert-warning', 'g-alert-info'];
                    ids.forEach(function (id) {
                        const el = document.getElementById(id);
                        if (el) setTimeout(() => dismissAlert(id), 4000);
                    });
                });
            </script>
        @endif

        <main class="overflow-x-hidden">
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

        // Realtime Time Update Logic
        function timeSince(date) {
            const seconds = Math.floor((new Date() - date) / 1000);
            if (seconds < 5) return "baru saja";

            let interval = seconds / 31536000;
            if (interval > 1) return Math.floor(interval) + " tahun";
            interval = seconds / 2592000;
            if (interval > 1) return Math.floor(interval) + " bulan";
            interval = seconds / 86400;
            if (interval > 1) return Math.floor(interval) + " hari";
            interval = seconds / 3600;
            if (interval > 1) return Math.floor(interval) + " jam";
            interval = seconds / 60;
            if (interval > 1) return Math.floor(interval) + " menit";
            return Math.floor(seconds) + " detik";
        }

        function updateRealtimeTimes() {
            document.querySelectorAll('.realtime-time').forEach(el => {
                const timestamp = el.getAttribute('data-timestamp');
                if (timestamp) {
                    const date = new Date(timestamp);
                    el.textContent = timeSince(date) + ' yang lalu';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateRealtimeTimes();
            setInterval(updateRealtimeTimes, 10000);

            // Clean URL hash (e.g. #hero) automatically without reloading
            if (window.location.hash === '#hero' || window.location.hash === '#') {
                history.replaceState(null, null, window.location.pathname + window.location.search);
            }
        });
    </script>

    @stack('scripts')
</body>

</html>