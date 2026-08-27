<header id="header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
    style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.88) 100%); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(6,33,62,0.06);">

    <!-- Soft gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#06213E]/5 via-transparent to-[#06213E]/5 pointer-events-none">
    </div>

    <div class="container mx-auto px-6 max-w-6xl relative">
        <div class="flex items-center justify-between h-16 lg:h-[70px]">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 flex-shrink-0 group">
                <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo"
                    class="h-9 w-auto rounded-lg transition-transform duration-300 group-hover:scale-105">
                <div class="flex flex-col leading-tight">
                    <span
                        class="font-heading text-[17px] font-extrabold bg-gradient-to-r from-[#06213E] to-[#06213E]/80 bg-clip-text text-transparent tracking-tight">AMang</span>
                    <span class="text-[10px] text-[#6B7FA3] font-normal tracking-wide">Aplikasi Anak
                        Magang</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}"
                    class="nav-link px-4 py-2 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] rounded-lg hover:bg-[#06213E]/5 transition-all duration-200 {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('tentang-program') }}"
                    class="nav-link px-4 py-2 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] rounded-lg hover:bg-[#06213E]/5 transition-all duration-200 {{ request()->routeIs('tentang-program') ? 'active' : '' }}">Tentang Program</a>
                <a href="{{ url('/') }}#about"
                    class="nav-link px-4 py-2 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] rounded-lg hover:bg-[#06213E]/5 transition-all duration-200">Alur
                    Pendaftaran</a>
                <a href="{{ url('/') }}#faq"
                    class="nav-link px-4 py-2 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] rounded-lg hover:bg-[#06213E]/5 transition-all duration-200">FAQ</a>
                @auth
                    <div class="w-px h-5 bg-gradient-to-b from-transparent via-[rgba(6,33,62,0.15)] to-transparent mx-2">
                    </div>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/admin') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#06213E] border border-[rgba(6,33,62,0.12)] px-4 py-2 rounded-full hover:bg-[#06213E]/5 hover:border-[#06213E] transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Admin Panel
                        </a>
                    @else
                        <a href="{{ route('user.pendaftaran') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#06213E] border border-[rgba(6,33,62,0.12)] px-4 py-2 rounded-full hover:bg-[#06213E]/5 hover:border-[#06213E] transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    <!-- User dropdown -->
                    <div class="relative ml-1" id="user-dropdown-wrap">
                        <button id="user-dropdown-btn"
                            class="flex items-center gap-2 pl-1 pr-3 py-1.5 rounded-full border border-[rgba(6,33,62,0.1)] hover:border-[rgba(6,33,62,0.2)] bg-white/40 hover:bg-white/60 transition-all duration-200 text-sm font-medium text-[#0A1F3F]">
                            <div
                                class="w-7 h-7 rounded-full bg-gradient-to-br from-[#06213E] to-[#06213E]/80 flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <span class="max-w-[100px] truncate text-[13px]">{{ Auth::user()->name }}</span>
                            <svg id="user-chevron" xmlns="http://www.w3.org/2000/svg"
                                class="w-3.5 h-3.5 text-[#6B7FA3] transition-transform duration-200" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown panel -->
                        <div id="user-dropdown-panel"
                            class="hidden absolute right-0 top-full mt-3 w-56 bg-white border border-[rgba(6,33,62,0.1)] rounded-2xl shadow-2xl py-2 z-[100] transform transition-all duration-200">
                            <div class="px-4 py-3 border-b border-[rgba(6,33,62,0.06)]">
                                <p class="text-[13px] font-semibold text-[#0A1F3F] truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-[#6B7FA3] truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-[#0A1F3F] hover:bg-[#06213E]/5 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#6B7FA3]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil Saya
                            </a>
                            @if(auth()->user()->role === 'user')
                                <a href="{{ route('riwayat.pendaftaran') }}"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-[#0A1F3F] hover:bg-[#06213E]/5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#6B7FA3]" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Riwayat Pendaftaran
                                </a>
                            @endif
                            <div class="border-t border-[rgba(6,33,62,0.06)] mt-1 pt-1">
                                <a href="#" id="logout-btn"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-red-500 hover:bg-red-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

                @else
                    <div class="w-px h-5 bg-gradient-to-b from-transparent via-[rgba(6,33,62,0.15)] to-transparent mx-2">
                    </div>
                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-[#06213E] px-4 py-2 rounded-full border border-[rgba(6,33,62,0.12)] hover:bg-[#06213E]/5 hover:border-[#06213E] transition-all duration-200">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="text-sm font-semibold text-white bg-gradient-to-r from-[#06213E] to-[#06213E]/80 px-5 py-2 rounded-full hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 ml-1 shadow-sm">
                        Daftar
                    </a>
                @endauth
            </nav>

            <!-- Mobile: right side -->
            <div class="flex items-center gap-2 lg:hidden">
                <!-- Hamburger -->
                <button id="mobile-menu-btn"
                    class="w-9 h-9 flex flex-col items-center justify-center gap-[5px] rounded-lg hover:bg-[#06213E]/5 transition-colors"
                    aria-label="Toggle menu">
                    <span
                        class="hamburger-bar block w-5 h-[1.8px] bg-[#0A1F3F] rounded-full transition-all duration-300 origin-center"></span>
                    <span
                        class="hamburger-bar block w-5 h-[1.8px] bg-[#0A1F3F] rounded-full transition-all duration-300 origin-center"></span>
                    <span
                        class="hamburger-bar block w-5 h-[1.8px] bg-[#0A1F3F] rounded-full transition-all duration-300 origin-center"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden overflow-hidden transition-all duration-300 ease-in-out"
        style="max-height: 0; opacity: 0;">
        <div class="container mx-auto px-4 max-w-6xl pb-5 pt-2">
            <div class="bg-white rounded-2xl border border-[rgba(6,33,62,0.1)] p-4 shadow-xl flex flex-col gap-2">
                @auth
                    <!-- User Profile Banner in Mobile Menu -->
                    <div class="flex items-center gap-3 px-3 py-2.5 bg-[#F4F7FB] rounded-xl mb-1 border border-[rgba(6,33,62,0.06)]">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#06213E] to-[#06213E]/80 flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-extrabold text-[#0A1F3F] truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-[#6B7FA3] truncate">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                @endauth

                <!-- Main Nav Links -->
                <div class="flex flex-col gap-1">
                    <a href="{{ route('home') }}"
                        class="mobile-nav-link flex items-center gap-3 px-3.5 py-2.5 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all duration-200 {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i data-lucide="home" class="w-4 h-4 text-[#6B7FA3]"></i> Beranda
                    </a>
                    <a href="{{ route('tentang-program') }}"
                        class="mobile-nav-link flex items-center gap-3 px-3.5 py-2.5 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all duration-200 {{ request()->routeIs('tentang-program') ? 'active' : '' }}">
                        <i data-lucide="info" class="w-4 h-4 text-[#6B7FA3]"></i> Tentang Program
                    </a>
                    <a href="{{ url('/') }}#about"
                        class="mobile-nav-link flex items-center gap-3 px-3.5 py-2.5 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all duration-200">
                        <i data-lucide="compass" class="w-4 h-4 text-[#6B7FA3]"></i> Alur Pendaftaran
                    </a>
                    <a href="{{ url('/') }}#faq"
                        class="mobile-nav-link flex items-center gap-3 px-3.5 py-2.5 text-sm font-medium text-[#6B7FA3] hover:text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all duration-200">
                        <i data-lucide="help-circle" class="w-4 h-4 text-[#6B7FA3]"></i> FAQ
                    </a>
                </div>

                <div class="border-t border-[rgba(6,33,62,0.08)] pt-2 flex flex-col gap-1">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ url('/admin') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all">
                                <i data-lucide="shield" class="w-4 h-4 text-[#06213E]"></i> Admin Panel
                            </a>
                        @else
                            <a href="{{ route('user.pendaftaran') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#06213E]"></i> Dashboard
                            </a>
                            <a href="{{ route('profile') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all">
                                <i data-lucide="user" class="w-4 h-4 text-[#06213E]"></i> Profil Saya
                            </a>
                            <a href="{{ route('riwayat.pendaftaran') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold text-[#06213E] hover:bg-[#06213E]/5 rounded-xl transition-all">
                                <i data-lucide="history" class="w-4 h-4 text-[#06213E]"></i> Riwayat Pendaftaran
                            </a>
                        @endif

                        <div class="border-t border-[rgba(6,33,62,0.06)] mt-1 pt-1">
                            <a href="#" id="mobile-logout-btn"
                                class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                <i data-lucide="log-out" class="w-4 h-4 text-red-500"></i> Keluar / Logout
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <a href="{{ route('login') }}"
                                class="flex items-center justify-center text-sm font-semibold text-[#06213E] border border-[rgba(6,33,62,0.12)] py-2.5 rounded-xl hover:bg-[#06213E]/5 transition-all">Login</a>
                            <a href="{{ route('register') }}"
                                class="flex items-center justify-center text-sm font-semibold text-white bg-gradient-to-r from-[#06213E] to-[#06213E]/80 py-2.5 rounded-xl hover:shadow-md transition-all">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

@push('styles')
    <style>
        /* Desktop Nav Active State */
        #header .nav-link.active,
        #header .mobile-nav-link.active,
        .navmenu #header .nav-link.active {
            color: #06213E !important;
            font-weight: 600 !important;
            background: rgba(6, 33, 62, 0.08) !important;
        }

        /* Hamburger open state */
        #mobile-menu-btn.open .hamburger-bar:nth-child(1) {
            transform: translateY(6.8px) rotate(45deg);
        }

        #mobile-menu-btn.open .hamburger-bar:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        #mobile-menu-btn.open .hamburger-bar:nth-child(3) {
            transform: translateY(-6.8px) rotate(-45deg);
        }
    </style>
@endpush

<!-- Navbar scripts -->
<script>
    (function () {
        // DOM Elements
        let mobileMenuBtn = document.getElementById('mobile-menu-btn');
        let mobileMenu = document.getElementById('mobile-menu');
        let userDropdownBtn = document.getElementById('user-dropdown-btn');
        let userDropdownPanel = document.getElementById('user-dropdown-panel');
        let userChevron = document.getElementById('user-chevron');
        let logoutBtn = document.getElementById('logout-btn');
        let mobileLogoutBtn = document.getElementById('mobile-logout-btn');
        let header = document.getElementById('header');

        let mobileOpen = false;

        // ── Mobile menu toggle ──
        function toggleMobileMenu() {
            mobileOpen = !mobileOpen;
            if (mobileMenuBtn) {
                mobileMenuBtn.classList.toggle('open', mobileOpen);
            }
            if (mobileMenu) {
                if (mobileOpen) {
                    mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                    mobileMenu.style.opacity = '1';
                } else {
                    mobileMenu.style.maxHeight = '0';
                    mobileMenu.style.opacity = '0';
                }
            }
        }

        function closeMobileMenu() {
            if (!mobileOpen) return;
            mobileOpen = false;
            if (mobileMenuBtn) {
                mobileMenuBtn.classList.remove('open');
            }
            if (mobileMenu) {
                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';
            }
        }

        // ── User dropdown toggle ──
        function toggleUserDropdown() {
            if (!userDropdownPanel) return;
            const isHidden = userDropdownPanel.classList.contains('hidden');
            userDropdownPanel.classList.toggle('hidden', !isHidden);
            if (userChevron) {
                userChevron.style.transform = isHidden ? 'rotate(180deg)' : '';
            }
        }

        // ── Event Listeners ──
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }

        if (userDropdownBtn) {
            userDropdownBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleUserDropdown();
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('user-dropdown-wrap');
            if (wrap && !wrap.contains(e.target)) {
                if (userDropdownPanel) {
                    userDropdownPanel.classList.add('hidden');
                }
                if (userChevron) {
                    userChevron.style.transform = '';
                }
            }
        });

        // Logout handlers
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function (e) {
                e.preventDefault();
                document.getElementById('logout-form')?.submit();
            });
        }

        if (mobileLogoutBtn) {
            mobileLogoutBtn.addEventListener('click', function (e) {
                e.preventDefault();
                document.getElementById('logout-form')?.submit();
            });
        }

        // ── Scroll effects ──
        if (header) {
            window.addEventListener('scroll', function () {
                header.style.boxShadow = window.scrollY > 10
                    ? '0 4px 24px rgba(6,33,62,0.08)'
                    : 'none';
            });
        }

        // ── Active nav link on scroll (Desktop & Mobile) ──
        const headerNavLinks = document.querySelectorAll('#header .nav-link');
        const mobileNavLinks = document.querySelectorAll('#header .mobile-nav-link');

        window.addEventListener('scroll', function () {
            const pos = window.scrollY + 90;
            document.querySelectorAll('section[id]').forEach(function (section) {
                const id = section.getAttribute('id');

                // Update desktop nav links
                headerNavLinks.forEach(function (link) {
                    if (link.getAttribute('href')?.includes('#' + id)) {
                        const inView = pos >= section.offsetTop && pos < section.offsetTop + section.offsetHeight;
                        link.classList.toggle('active', inView);
                    }
                });

                // Update mobile nav links
                mobileNavLinks.forEach(function (link) {
                    if (link.getAttribute('href')?.includes('#' + id)) {
                        const inView = pos >= section.offsetTop && pos < section.offsetTop + section.offsetHeight;
                        link.classList.toggle('active', inView);
                    }
                });
            });
        });

        // Close mobile menu on resize
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                closeMobileMenu();
            }
        });

        // Expose functions globally if needed (for inline onclick)
        window.toggleMobileMenu = toggleMobileMenu;
        window.closeMobileMenu = closeMobileMenu;
        window.toggleUserDropdown = toggleUserDropdown;
    })();
</script>