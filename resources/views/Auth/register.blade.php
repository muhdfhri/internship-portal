<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#033566">
    <title>Daftar - AMang</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-favicon.png') }}">

    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --p1: #033566;
            --p2: #03305C;
            --gold: #E8C070;
            --gold-dk: #BD934C;
            --white: #ffffff;
            --bg: #F0F4FA;
            --bg2: #EEF3FA;
            --dark: #0A1F3F;
            --muted: #6B7FA3;
            --border: #E2E8F4;
        }

        html,
        body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
        }

        .page {
            height: 100vh;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* ── Card ── */
        .card {
            display: flex;
            width: 100%;
            max-width: 1040px;
            /* taller than login to fit register fields */
            height: min(700px, calc(100vh - 40px));
            background: var(--white);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(3, 53, 102, 0.16);
        }

        /* ════════════════════
           LEFT — carousel
        ════════════════════ */
        .panel-left {
            flex: 0 0 42%;
            position: relative;
            overflow: hidden;
            border-radius: 28px 0 0 28px;
        }

        .carousel-track {
            position: absolute;
            inset: 0;
        }

        .carousel-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s ease;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.08) 0%,
                    rgba(0, 0, 0, 0.04) 38%,
                    rgba(0, 0, 0, 0.52) 72%,
                    rgba(0, 0, 0, 0.72) 100%);
            z-index: 2;
        }

        /* Top brand */
        .carousel-brand {
            position: absolute;
            top: 28px;
            left: 28px;
            z-index: 4;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .carousel-brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .carousel-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-brand-name {
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.92);
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.3);
        }

        /* Bottom content */
        .carousel-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 32px 32px 28px;
            z-index: 4;
        }

        .carousel-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 5px 13px 5px 9px;
            margin-bottom: 14px;
        }

        .badge-dot {
            width: 7px;
            height: 7px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulseDot 2s ease-in-out infinite;
        }

        @keyframes pulseDot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1)
            }

            50% {
                opacity: .5;
                transform: scale(.75)
            }
        }

        .carousel-badge span {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            letter-spacing: .3px;
        }

        .carousel-heading {
            font-family: 'Sora', sans-serif;
            font-size: clamp(19px, 2.3vw, 25px);
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 8px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        .carousel-sub {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.62);
            line-height: 1.6;
            margin-bottom: 20px;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.3);
        }

        .carousel-dots {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .c-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.35);
            cursor: pointer;
            transition: all .35s ease;
            border: none;
            padding: 0;
        }

        .c-dot.active {
            width: 24px;
            border-radius: 4px;
            background: var(--gold);
        }

        /* ════════════════════
           RIGHT — form
        ════════════════════ */
        .panel-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px 48px;
            overflow-y: auto;
        }

        .panel-right::-webkit-scrollbar {
            display: none;
        }

        /* Mobile brand */
        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .mobile-brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--bg2);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .mobile-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mobile-brand h2 {
            font-family: 'Sora', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--p1);
        }

        /* Heading */
        .form-head {
            margin-bottom: 22px;
        }

        .form-head h1 {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -.4px;
            margin-bottom: 4px;
        }

        .form-head p {
            font-size: 13px;
            color: var(--muted);
        }

        /* Alerts */
        .alert-box {
            border-radius: 10px;
            padding: 11px 14px;
            margin-bottom: 16px;
            font-size: 12.5px;
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .alert-box i {
            margin-top: 1px;
            flex-shrink: 0;
            font-size: 13px;
        }

        .alert-box.success {
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #15803D;
        }

        .alert-box.danger {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            color: #DC2626;
        }

        .alert-box ul {
            margin: 0;
            padding-left: 16px;
        }

        /* Two-column row */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Form group */
        .fg {
            margin-bottom: 13px;
        }

        .fg label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .fi {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12.5px;
            color: var(--muted);
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 11px 36px 11px 38px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            background: var(--white);
            color: var(--dark);
            transition: border-color .2s, box-shadow .2s;
        }

        .input-wrap input:focus {
            outline: none;
            border-color: var(--p1);
            box-shadow: 0 0 0 3px rgba(3, 53, 102, .07);
        }

        .input-wrap input::placeholder {
            color: rgba(107, 127, 163, .48);
            font-size: 12.5px;
        }

        .input-wrap input.is-invalid {
            border-color: #FCA5A5;
        }

        .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12.5px;
            color: var(--muted);
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            transition: color .2s;
        }

        .toggle-pw:hover {
            color: var(--p1);
        }

        .field-error {
            font-size: 11px;
            color: #DC2626;
            margin-top: 4px;
            display: block;
        }

        /* Submit */
        .btn-daftar {
            width: 100%;
            padding: 13px;
            background: var(--p1);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            cursor: pointer;
            transition: all .25s ease;
            margin-top: 4px;
            position: relative;
            overflow: hidden;
        }

        .btn-daftar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .1) 0%, transparent 60%);
        }

        .btn-daftar:hover {
            background: var(--p2);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(3, 53, 102, .3);
        }

        .btn-daftar:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* Login link */
        .login-link {
            text-align: center;
            margin-top: 14px;
            font-size: 12.5px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--p1);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 820px) {
            .panel-left {
                display: none;
            }

            .card {
                max-width: 440px;
                height: auto;
                border-radius: 24px;
            }

            .panel-right {
                padding: 32px 28px;
                overflow-y: visible;
            }

            .mobile-brand {
                display: flex;
            }

            html,
            body {
                overflow: auto;
            }

            .page {
                align-items: flex-start;
                padding: 24px 16px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        @media (max-width: 380px) {
            .panel-right {
                padding: 26px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="card">

            <!-- ── LEFT: CAROUSEL ── -->
            <div class="panel-left">
                <div class="carousel-overlay"></div>

                <div class="carousel-track">
                    <div class="carousel-slide active">
                        <img src="{{ asset('images/maskot-imigrasi.png') }}" alt="Kantor Imigrasi">
                    </div>
                    <div class="carousel-slide">
                        <img src="{{ asset('images/carousel-1.jpeg') }}" alt="Program Magang">
                    </div>
                    <div class="carousel-slide">
                        <img src="{{ asset('images/carousel-2.jpeg') }}" alt="Pengalaman Kerja">
                    </div>
                </div>

                <div class="carousel-brand">
                    <div class="carousel-brand-logo">
                        <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo Imigrasi">
                    </div>
                    <span class="carousel-brand-name">AMang</span>
                </div>

                <div class="carousel-content">
                    <div class="carousel-badge">
                        <span class="badge-dot"></span>
                        <span id="carouselBadge">Daftar Sekarang</span>
                    </div>
                    <h2 class="carousel-heading" id="carouselHeading">
                        Bergabunglah &amp;<br>Raih Pengalaman Terbaik
                    </h2>
                    <p class="carousel-sub" id="carouselSub">
                        Buat akun dan mulai daftarkan dirimu ke program magang resmi Kantor Wilayah Direktorat Jenderal
                        Imigrasi Sumatera Utara.
                    </p>
                    <div class="carousel-dots">
                        <button class="c-dot active" data-idx="0" aria-label="Slide 1"></button>
                        <button class="c-dot" data-idx="1" aria-label="Slide 2"></button>
                        <button class="c-dot" data-idx="2" aria-label="Slide 3"></button>
                    </div>
                </div>
            </div>

            <!-- ── RIGHT: FORM ── -->
            <div class="panel-right">

                <div class="mobile-brand">
                    <div class="mobile-brand-logo">
                        <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo">
                    </div>
                    <h2>AMang</h2>
                </div>

                <div class="form-head">
                    <h1>Buat Akun Baru</h1>
                    <p>Isi data di bawah untuk memulai pendaftaran magang</p>
                </div>

                {{-- Success / Error alerts --}}
                @if(session('success'))
                    <div class="alert-box success" id="alertSuccess">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error') || $errors->any())
                    <div class="alert-box danger" id="alertError">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            @if(session('error'))
                                <span>{{ session('error') }}</span>
                            @else
                                <ul>
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="regForm">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="fg">
                        <label>Nama Lengkap</label>
                        <div class="input-wrap">
                            <i class="fas fa-user fi"></i>
                            <input type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}"
                                class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required autofocus>
                        </div>
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="fg">
                        <label>Alamat Email</label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope fi"></i>
                            <input type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}"
                                class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
                        </div>
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- No HP/WA --}}
                    <div class="fg">
                        <label>No. Telepon / WhatsApp</label>
                        <div class="input-wrap">
                            <i class="fas fa-phone fi"></i>
                            <input type="tel" name="no_hp" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}"
                                class="{{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')">
                        </div>
                        @error('no_hp')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- Password & Konfirmasi — side by side on desktop --}}
                    <div class="form-row">
                        <div class="fg">
                            <label>Kata Sandi</label>
                            <div class="input-wrap">
                                <i class="fas fa-lock fi"></i>
                                <input type="password" name="password" id="pwField" placeholder="Min. 8 karakter"
                                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                                <button type="button" class="toggle-pw" data-target="pwField" aria-label="Tampilkan">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="fg">
                            <label>Konfirmasi Kata Sandi</label>
                            <div class="input-wrap">
                                <i class="fas fa-check-circle fi"></i>
                                <input type="password" name="password_confirmation" id="pwConfField"
                                    placeholder="Ulangi kata sandi" required>
                                <button type="button" class="toggle-pw" data-target="pwConfField"
                                    aria-label="Tampilkan">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-daftar" id="submitBtn">
                        <i class="fas fa-user-plus me-1"></i> Daftar Sekarang
                    </button>
                </form>

                <p class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>

        </div>
    </div>

    <script>
        /* ── Carousel ── */
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.c-dot');
        const heading = document.getElementById('carouselHeading');
        const sub = document.getElementById('carouselSub');
        const badge = document.getElementById('carouselBadge');

        const content = [
            {
                badge: 'Daftar Sekarang',
                heading: 'Bergabunglah &\nRaih Pengalaman Terbaik',
                sub: 'Buat akun dan mulai daftarkan dirimu ke program magang resmi Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara.'
            },
            {
                badge: 'Pengalaman Profesional',
                heading: 'Tingkatkan Kompetensi\ndi Instansi Resmi',
                sub: 'Dapatkan pengalaman kerja nyata bersama lebih dari 12 unit kerja di lingkungan imigrasi.'
            },
            {
                badge: 'Bersertifikat Nasional',
                heading: 'Sertifikat Resmi\nDirektorat Jenderal Imigrasi RI',
                sub: 'Sertifikat magang resmi yang diakui dan ditandatangani pimpinan Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara.'
            }
        ];

        let current = 0, timer;

        function goTo(idx) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            current = idx;
            slides[current].classList.add('active');
            dots[current].classList.add('active');

            [heading, sub, badge].forEach(el => {
                el.style.transition = 'opacity .35s';
                el.style.opacity = '0';
            });
            setTimeout(() => {
                heading.innerHTML = content[current].heading.replace('\n', '<br>');
                sub.textContent = content[current].sub;
                badge.textContent = content[current].badge;
                [heading, sub, badge].forEach(el => { el.style.opacity = '1'; });
            }, 280);
        }

        function startTimer() {
            clearInterval(timer);
            timer = setInterval(() => goTo((current + 1) % slides.length), 4500);
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => { goTo(parseInt(dot.dataset.idx)); startTimer(); });
        });

        startTimer();

        /* ── Password toggles ── */
        document.querySelectorAll('.toggle-pw').forEach(btn => {
            btn.addEventListener('click', function () {
                const field = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });

        /* ── Loading on submit ── */
        document.getElementById('regForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
        });

        /* ── Auto dismiss alerts ── */
        ['alertSuccess', 'alertError'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                setTimeout(() => {
                    el.style.transition = 'opacity .3s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 300);
                }, 5000);
            }
        });
    </script>
</body>

</html>