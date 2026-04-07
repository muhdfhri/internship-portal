<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#033566">
    <title>Verifikasi OTP - SiAMang</title>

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

        /* Page shell */
        .page {
            height: 100vh;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Card */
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

        /* LEFT - Carousel */
        .panel-left {
            flex: 0 0 44%;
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
                    rgba(0, 0, 0, 0.05) 40%,
                    rgba(0, 0, 0, 0.55) 75%,
                    rgba(0, 0, 0, 0.72) 100%);
            z-index: 2;
        }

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
        }

        .carousel-heading {
            font-family: 'Sora', sans-serif;
            font-size: clamp(20px, 2.4vw, 26px);
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 8px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        .carousel-sub {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.6;
            margin-bottom: 22px;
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

        /* RIGHT - OTP Form Panel */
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

        /* Icon */
        .otp-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--bg2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .otp-icon i {
            font-size: 24px;
            color: var(--p1);
        }

        /* Form Heading */
        .form-head {
            margin-bottom: 28px;
        }

        .form-head h1 {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .form-head p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
        }

        .form-head p strong {
            color: var(--p1);
            font-weight: 600;
        }

        /* Alerts */
        .alert-box {
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-box i {
            font-size: 16px;
            flex-shrink: 0;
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

        /* OTP Label */
        .otp-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 12px;
        }

        /* OTP Input Row */
        .otp-row {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 16px;
        }

        .otp-box {
            width: 52px;
            height: 56px;
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            border: 2px solid var(--border);
            border-radius: 14px;
            background: var(--white);
            color: var(--dark);
            transition: all 0.2s ease;
            caret-color: var(--p1);
        }

        .otp-box:focus {
            outline: none;
            border-color: var(--p1);
            box-shadow: 0 0 0 3px rgba(3, 53, 102, 0.1);
        }

        .otp-box.filled {
            border-color: var(--p1);
            background: var(--bg2);
        }

        /* Timer Row */
        .timer-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
            padding: 10px;
            background: var(--bg2);
            border-radius: 50px;
            font-size: 13px;
            color: var(--muted);
        }

        .timer-row i {
            color: var(--gold-dk);
            font-size: 14px;
        }

        #countdown {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            color: var(--p1);
            font-size: 14px;
        }

        #countdown.expired {
            color: #DC2626;
        }

        /* Verify Button */
        .btn-verify {
            width: 100%;
            padding: 14px;
            background: var(--p1);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-bottom: 20px;
        }

        .btn-verify:hover {
            background: var(--p2);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(3, 53, 102, 0.3);
        }

        .btn-verify:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Resend Row */
        .resend-row {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 16px;
        }

        .resend-row a {
            color: var(--p1);
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        .resend-row a:hover {
            text-decoration: underline;
        }

        .resend-row a.disabled {
            color: var(--muted);
            pointer-events: none;
            opacity: 0.6;
        }

        /* Security Note */
        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            border-top: 1px solid var(--border);
            padding-top: 16px;
        }

        .security-note i {
            font-size: 12px;
            color: var(--gold-dk);
        }

        /* Responsive */
        @media (max-width: 820px) {
            .panel-left {
                display: none;
            }

            .card {
                max-width: 450px;
                height: auto;
                border-radius: 24px;
            }

            .panel-right {
                padding: 36px 32px;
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

        @media (max-width: 480px) {
            .panel-right {
                padding: 28px 24px;
            }

            .otp-row {
                gap: 8px;
            }

            .otp-box {
                width: 45px;
                height: 50px;
                font-size: 20px;
            }

            .form-head h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 380px) {
            .otp-row {
                gap: 6px;
            }

            .otp-box {
                width: 40px;
                height: 48px;
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="card">

            <!-- LEFT: CAROUSEL -->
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
                    <span class="carousel-brand-name">SiAMang</span>
                </div>

                <div class="carousel-content">
                    <div class="carousel-badge">
                        <span class="badge-dot"></span>
                        <span id="carouselBadge">Keamanan Akun</span>
                    </div>
                    <h2 class="carousel-heading" id="carouselHeading">
                        Verifikasi Identitas<br>Anda Sekarang
                    </h2>
                    <p class="carousel-sub" id="carouselSub">
                        Kode OTP dikirim ke email Anda sebagai lapisan keamanan tambahan.
                    </p>
                    <div class="carousel-dots">
                        <button class="c-dot active" data-idx="0" aria-label="Slide 1"></button>
                        <button class="c-dot" data-idx="1" aria-label="Slide 2"></button>
                        <button class="c-dot" data-idx="2" aria-label="Slide 3"></button>
                    </div>
                </div>
            </div>

            <!-- RIGHT: OTP FORM -->
            <div class="panel-right">

                <!-- Mobile brand -->
                <div class="mobile-brand">
                    <div class="mobile-brand-logo">
                        <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo">
                    </div>
                    <h2>SiAMang</h2>
                </div>

                <!-- Icon -->
                <div class="otp-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <!-- Heading -->
                <div class="form-head">
                    <h1>Verifikasi OTP</h1>
                    <p>Masukkan 6 digit kode yang telah dikirim ke<br>
                        <strong>email yang Anda daftarkan</strong>. Kode berlaku 10 menit.
                    </p>
                </div>

                <!-- Alerts -->
                @if(session('error'))
                    <div class="alert-box danger" id="alertErr">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert-box success" id="alertOk">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- OTP Form -->
                <form action="{{ route('otp.verify') }}" method="POST" id="otpForm">
                    @csrf

                    <label class="otp-label">Kode OTP</label>

                    <div class="otp-row">
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                            autocomplete="one-time-code" required>
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                        <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" required>
                    </div>

                    <input type="hidden" name="otp" id="otpValue">

                    <div class="timer-row">
                        <i class="far fa-clock"></i>
                        <span>Kode berlaku selama</span>
                        <span id="countdown">10:00</span>
                    </div>

                    <button type="submit" class="btn-verify" id="submitBtn">
                        <i class="fas fa-check-circle me-2"></i> Verifikasi
                    </button>
                </form>

                <div class="resend-row">
                    Tidak menerima kode?
                    <a href="{{ route('otp.resend') }}" id="resendLink">Kirim ulang OTP</a>
                </div>

                <div class="security-note">
                    <i class="fas fa-lock"></i>
                    Jangan bagikan kode OTP kepada siapapun
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* CAROUSEL */
            const slides = document.querySelectorAll('.carousel-slide');
            const dots = document.querySelectorAll('.c-dot');
            const heading = document.getElementById('carouselHeading');
            const sub = document.getElementById('carouselSub');
            const badge = document.getElementById('carouselBadge');

            const carouselContent = [
                {
                    badge: 'Keamanan Akun',
                    heading: 'Verifikasi Identitas<br>Anda Sekarang',
                    sub: 'Kode OTP dikirim ke email Anda sebagai lapisan keamanan tambahan.'
                },
                {
                    badge: 'Proses Aman',
                    heading: 'Lindungi Akun<br>Magang Anda',
                    sub: 'Sistem verifikasi dua langkah memastikan keamanan akun pendaftaran Anda.'
                },
                {
                    badge: 'Hampir Selesai',
                    heading: 'Satu Langkah Lagi<br>Menuju Magang',
                    sub: 'Setelah verifikasi berhasil, Anda dapat melanjutkan pendaftaran magang.'
                }
            ];

            let current = 0, carouselTimer;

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
                    heading.innerHTML = carouselContent[current].heading;
                    sub.textContent = carouselContent[current].sub;
                    badge.textContent = carouselContent[current].badge;
                    [heading, sub, badge].forEach(el => { el.style.opacity = '1'; });
                }, 280);
            }

            function startCarouselTimer() {
                clearInterval(carouselTimer);
                carouselTimer = setInterval(() => goTo((current + 1) % slides.length), 4500);
            }

            dots.forEach(dot => {
                dot.addEventListener('click', () => { goTo(parseInt(dot.dataset.idx)); startCarouselTimer(); });
            });

            startCarouselTimer();

            /* OTP INPUT HANDLING */
            const inputs = document.querySelectorAll('.otp-box');
            const hiddenInput = document.getElementById('otpValue');
            const otpForm = document.getElementById('otpForm');
            const submitBtn = document.getElementById('submitBtn');

            function syncOtpValue() {
                let val = '';
                inputs.forEach(input => val += input.value);
                hiddenInput.value = val;
            }

            function markFilled() {
                inputs.forEach(input => {
                    if (input.value !== '') {
                        input.classList.add('filled');
                    } else {
                        input.classList.remove('filled');
                    }
                });
            }

            inputs.forEach((input, idx) => {
                input.addEventListener('keydown', function (e) {
                    // Only allow numbers, backspace, delete, tab, arrow keys
                    if (!/^\d$/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                        e.preventDefault();
                    }
                });

                input.addEventListener('input', function () {
                    // Limit to single digit
                    this.value = this.value.replace(/\D/g, '').slice(-1);
                    syncOtpValue();
                    markFilled();

                    // Auto focus next input
                    if (this.value && idx < inputs.length - 1) {
                        inputs[idx + 1].focus();
                    }
                });

                input.addEventListener('keyup', function (e) {
                    if (e.key === 'Backspace' && !this.value && idx > 0) {
                        inputs[idx - 1].focus();
                        inputs[idx - 1].value = '';
                        syncOtpValue();
                        markFilled();
                    }
                });

                input.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                    const digits = text.split('').slice(0, 6);
                    digits.forEach((digit, i) => {
                        if (inputs[i]) inputs[i].value = digit;
                    });
                    syncOtpValue();
                    markFilled();
                    inputs[Math.min(digits.length, 5)].focus();
                });
            });

            // Focus first input on load
            inputs[0].focus();

            otpForm.addEventListener('submit', function (e) {
                e.preventDefault();
                syncOtpValue();

                if (hiddenInput.value.length === 6) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memverifikasi...';
                    otpForm.submit();
                }
            });

            /* COUNTDOWN TIMER */
            let timeLeft = 600; // 10 minutes in seconds
            const countdownEl = document.getElementById('countdown');
            const resendLink = document.getElementById('resendLink');

            const countdownInterval = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    countdownEl.textContent = 'Habis';
                    countdownEl.classList.add('expired');
                    if (resendLink) {
                        resendLink.classList.add('disabled');
                    }
                } else {
                    timeLeft--;
                    const minutes = Math.floor(timeLeft / 60);
                    const seconds = String(timeLeft % 60).padStart(2, '0');
                    countdownEl.textContent = `${minutes}:${seconds}`;
                }
            }, 1000);

            // Auto dismiss alerts
            const alertErr = document.getElementById('alertErr');
            const alertOk = document.getElementById('alertOk');

            if (alertErr) {
                setTimeout(() => {
                    alertErr.style.transition = 'opacity 0.3s';
                    alertErr.style.opacity = '0';
                    setTimeout(() => alertErr.remove(), 300);
                }, 5000);
            }

            if (alertOk) {
                setTimeout(() => {
                    alertOk.style.transition = 'opacity 0.3s';
                    alertOk.style.opacity = '0';
                    setTimeout(() => alertOk.remove(), 300);
                }, 5000);
            }
        });
    </script>

</body>

</html>