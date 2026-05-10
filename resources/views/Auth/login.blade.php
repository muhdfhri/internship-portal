<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#033566">
    <title>Masuk - AMang</title>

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

        /* ── Outer shell ── */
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
            height: min(620px, calc(100vh - 40px));
            background: var(--white);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(3, 53, 102, 0.16);
        }

        /* ════════════════════════════
           LEFT — carousel panel
        ════════════════════════════ */
        .panel-left {
            flex: 0 0 44%;
            position: relative;
            overflow: hidden;
            border-radius: 28px 0 0 28px;
        }

        /* Slides */
        .carousel-track {
            position: absolute;
            inset: 0;
            display: flex;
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

        /* Bottom gradient shadow for text legibility */
        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.08) 0%,
                    rgba(0, 0, 0, 0.05) 40%,
                    rgba(0, 0, 0, 0.55) 75%,
                    rgba(0, 0, 0, 0.72) 100%);
            z-index: 2;
        }

        /* Top brand badge */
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

        /* Bottom text content */
        .carousel-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 32px 32px 28px;
            z-index: 4;
        }

        /* Badge pill */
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

        /* Heading */
        .carousel-heading {
            font-family: 'Sora', sans-serif;
            font-size: clamp(20px, 2.4vw, 26px);
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 8px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        /* Sub text */
        .carousel-sub {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.6;
            margin-bottom: 22px;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.3);
        }

        /* Dots */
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

        /* Slide-specific labels (data injected via JS) */
        .slide-labels {
            display: none;
            /* handled via JS */
        }

        /* ════════════════════════════
           RIGHT — form panel
        ════════════════════════════ */
        .panel-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 52px;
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
            margin-bottom: 28px;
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

        /* Form heading */
        .form-head {
            margin-bottom: 26px;
        }

        .form-head h1 {
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -.4px;
            margin-bottom: 5px;
        }

        .form-head p {
            font-size: 13px;
            color: var(--muted);
        }

        /* Error */
        .alert-err {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            border-radius: 10px;
            padding: 11px 14px;
            margin-bottom: 18px;
            font-size: 12.5px;
            color: #DC2626;
        }

        .alert-err ul {
            margin: 0;
            padding-left: 18px;
        }

        /* Form group */
        .fg {
            margin-bottom: 15px;
        }

        .fg label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .fi {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: var(--muted);
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 40px 12px 40px;
            font-size: 13.5px;
            font-family: 'DM Sans', sans-serif;
            border: 1.5px solid var(--border);
            border-radius: 12px;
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
            color: rgba(107, 127, 163, .5);
            font-size: 12.5px;
        }

        .toggle-pw {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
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

        /* Options */
        .opt-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0 20px;
        }

        .chk {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .chk input {
            width: 14px;
            height: 14px;
            accent-color: var(--p1);
            cursor: pointer;
        }

        .chk span {
            font-size: 12px;
            color: var(--muted);
        }

        .lupa {
            font-size: 12px;
            color: var(--p1);
            font-weight: 600;
            text-decoration: none;
        }

        .lupa:hover {
            text-decoration: underline;
        }

        /* Submit */
        .btn-masuk {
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
            margin-bottom: 14px;
            position: relative;
            overflow: hidden;
        }

        .btn-masuk::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .1) 0%, transparent 60%);
        }

        .btn-masuk:hover {
            background: var(--p2);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(3, 53, 102, .3);
        }

        .btn-masuk:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 2px 0 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider span {
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
        }

        /* Google */
        .btn-google {
            width: 100%;
            padding: 11px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            color: var(--dark);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-family: 'DM Sans', sans-serif;
            transition: all .2s ease;
        }

        .btn-google:hover {
            border-color: var(--p1);
            background: var(--bg);
        }

        .btn-google i {
            color: #DB4437;
            font-size: 15px;
        }

        /* Signup */
        .daftar-link {
            text-align: center;
            margin-top: 16px;
            font-size: 12.5px;
            color: var(--muted);
        }

        .daftar-link a {
            color: var(--p1);
            font-weight: 700;
            text-decoration: none;
        }

        .daftar-link a:hover {
            text-decoration: underline;
        }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 820px) {
            .panel-left {
                display: none;
            }

            .card {
                max-width: 420px;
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

                <!-- Slides -->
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

                <!-- Top brand -->
                <div class="carousel-brand">
                    <div class="carousel-brand-logo">
                        <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo Imigrasi">
                    </div>
                    <span class="carousel-brand-name">AMang</span>
                </div>

                <!-- Bottom content -->
                <div class="carousel-content">
                    <div class="carousel-badge">
                        <span class="badge-dot"></span>
                        <span id="carouselBadge">Program Magang</span>
                    </div>

                    <h2 class="carousel-heading" id="carouselHeading">
                        Mulai Karir Impianmu<br>Bersama Imigrasi
                    </h2>

                    <p class="carousel-sub" id="carouselSub">
                        Daftarkan dirimu dalam program magang di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera
                        Utara.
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
                    <h1>Selamat Datang!</h1>
                    <p>Masuk ke akun AMang Anda untuk melanjutkan</p>
                </div>

                @if($errors->any())
                    <div class="alert-err" id="errAlert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <div class="fg">
                        <label>Alamat Email</label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope fi"></i>
                            <input type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}"
                                required autofocus>
                        </div>
                    </div>

                    <div class="fg">
                        <label>Kata Sandi</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock fi"></i>
                            <input type="password" name="password" id="pwField" placeholder="Masukkan kata sandi"
                                required>
                            <button type="button" class="toggle-pw" id="togglePw">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="opt-row">
                        <label class="chk">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="lupa">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="btn-masuk" id="submitBtn">Masuk</button>
                </form>
                <!-- 
                <div class="divider"><span>atau lanjutkan dengan</span></div>

                <button class="btn-google" id="googleBtn">
                    <i class="fab fa-google"></i> Masuk dengan Google
                </button> -->

                <p class="daftar-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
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
                badge: 'Program Magang',
                heading: 'Mulai Karir Impianmu\nBersama Imigrasi',
                sub: 'Daftarkan dirimu dalam program magang di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara.'
            },
            {
                badge: 'Pengalaman Profesional',
                heading: 'Tingkatkan Kompetensi\ndi Instansi Pemerintah',
                sub: 'Dapatkan pengalaman kerja nyata di lingkungan imigrasi.'
            },
            {
                badge: 'Bersertifikat Nasional',
                heading: 'Diakui Direktorat Jenderal\nImigrasi Republik Indonesia',
                sub: 'Sertifikat magang yang diakui dan ditandatangani pimpinan Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara Imigrasi Sumut.'
            }
        ];

        let current = 0;
        let timer;

        function goTo(idx, animate = true) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');

            current = idx;

            slides[current].classList.add('active');
            dots[current].classList.add('active');

            if (animate) {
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
            } else {
                heading.innerHTML = content[current].heading.replace('\n', '<br>');
                sub.textContent = content[current].sub;
                badge.textContent = content[current].badge;
            }
        }

        function next() { goTo((current + 1) % slides.length); }

        function startTimer() {
            clearInterval(timer);
            timer = setInterval(next, 4500);
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                goTo(parseInt(dot.dataset.idx));
                startTimer();
            });
        });

        startTimer();

        /* ── Password toggle ── */
        document.getElementById('togglePw')?.addEventListener('click', function () {
            const pw = document.getElementById('pwField');
            const ic = document.getElementById('eyeIcon');
            if (pw.type === 'password') {
                pw.type = 'text';
                ic.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pw.type = 'password';
                ic.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        /* ── Loading on submit ── */
        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });

        /* ── Google placeholder ── */
        document.getElementById('googleBtn')?.addEventListener('click', () => {
            alert('Masuk dengan Google akan segera tersedia.');
        });

        /* ── Auto dismiss error ── */
        const errAlert = document.getElementById('errAlert');
        if (errAlert) {
            setTimeout(() => {
                errAlert.style.transition = 'opacity .3s';
                errAlert.style.opacity = '0';
                setTimeout(() => errAlert.remove(), 300);
            }, 5000);
        }
    </script>
</body>

</html>