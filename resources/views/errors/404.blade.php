<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>404 - Halaman Tidak Ditemukan | SiAMang</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-favicon.png') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800;900&display=swap"
        rel="stylesheet">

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
            --dark: #0A1F3F;
            --muted: #6B7FA3;
            --light: #D1D9E6;
        }

        /* ── Lock to exactly one viewport, no scroll ── */
        html,
        body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: var(--dark);
        }

        .page {
            height: 100vh;
            height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* tight vertical padding so both pieces fit */
            padding: 16px 24px;
            text-align: center;
            gap: 0;
        }

        /* ── Illustration — fills available space above text ── */
        .illus-wrap {
            /* flex-grow eats leftover height, illustration scales inside */
            flex: 1 1 0;
            min-height: 0;
            /* allow shrinking below natural size */
            display: flex;
            align-items: flex-end;
            /* pin image to bottom of its zone */
            justify-content: center;
            width: 100%;
            max-width: 440px;
        }

        .illus-wrap img,
        .illus-wrap svg {
            /* never taller than the space given */
            max-height: 100%;
            width: auto;
            max-width: 100%;
            display: block;
            filter: drop-shadow(0 20px 36px rgba(10, 31, 63, 0.09));
        }

        /* ── Text block — fixed compact height ── */
        .text-block {
            flex: 0 0 auto;
            max-width: 460px;
            width: 100%;
            padding-top: 20px;
        }

        .err-label {
            display: inline-block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--p1);
            letter-spacing: 0.2px;
            margin-bottom: 8px;
        }

        .err-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(22px, 4vw, 34px);
            font-weight: 800;
            color: var(--dark);
            line-height: 1.18;
            letter-spacing: -0.4px;
            margin-bottom: 10px;
        }

        .err-sub {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--p1);
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            padding: 10px 26px;
            border-radius: 50px;
            text-decoration: none;
            transition: all .2s ease;
            box-shadow: 0 4px 14px rgba(3, 53, 102, 0.2);
            margin-bottom: 18px;
        }

        .btn-home:hover {
            background: #03305C;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(3, 53, 102, 0.28);
        }

        .quick-links {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: var(--muted);
        }

        .quick-links .ql-label {
            width: 100%;
            margin-bottom: 7px;
            font-size: 12.5px;
        }

        .quick-links a {
            color: var(--muted);
            text-decoration: underline;
            text-underline-offset: 2px;
            text-decoration-color: var(--light);
            padding: 2px 8px;
            border-radius: 20px;
            transition: color .15s, background .15s;
            white-space: nowrap;
        }

        .quick-links a:hover {
            color: var(--p1);
            background: rgba(3, 53, 102, 0.05);
            text-decoration-color: var(--p1);
        }

        .quick-links .sep {
            color: var(--light);
            padding: 0 2px;
            user-select: none;
        }

        /* ── Mobile fine-tune ── */
        @media (max-height: 600px) {
            .err-heading {
                font-size: 20px;
            }

            .err-sub {
                display: none;
            }

            .text-block {
                padding-top: 12px;
            }

            .quick-links {
                display: none;
            }
        }

        @media (max-width: 400px) {
            .err-heading {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>
    <div class="page">

        <!-- ── Illustration ── -->
        <div class="illus-wrap">
            <img src="{{ asset('images/maskot-404-3d.png') }}" alt="Ilustrasi 404"
                onerror="this.style.display='none'; document.getElementById('svg-fallback').style.display='block';">

            <!-- SVG fallback -->
            <svg id="svg-fallback" style="display:none;" viewBox="0 0 340 260" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <!-- Desk surface -->
                <rect x="40" y="160" width="260" height="12" rx="6" fill="#E2E8F4" />
                <rect x="80" y="172" width="10" height="50" rx="5" fill="#D1D9E6" />
                <rect x="250" y="172" width="10" height="50" rx="5" fill="#D1D9E6" />
                <!-- Monitor stand -->
                <rect x="153" y="130" width="14" height="32" rx="4" fill="#C4CEDF" />
                <rect x="138" y="158" width="44" height="8" rx="4" fill="#B0BCCE" />
                <!-- Monitor body -->
                <rect x="108" y="72" width="104" height="62" rx="12" fill="#0A1F3F" />
                <rect x="114" y="78" width="92" height="50" rx="8" fill="#EEF3FA" />
                <!-- 404 on screen -->
                <text x="160" y="108" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="18"
                    fill="#033566" text-anchor="middle">404</text>
                <!-- Cactus -->
                <rect x="55" y="130" width="10" height="32" rx="5" fill="#4CAF50" />
                <rect x="48" y="120" width="10" height="18" rx="5" fill="#4CAF50" transform="rotate(-15 53 129)" />
                <rect x="62" y="118" width="10" height="16" rx="5" fill="#4CAF50" transform="rotate(15 67 126)" />
                <rect x="50" y="158" width="20" height="14" rx="5" fill="#E2E8F4" />
                <!-- Character -->
                <ellipse cx="255" cy="140" rx="42" ry="48" fill="#E2E8F4" />
                <circle cx="255" cy="98" r="22" fill="#D4C5A9" />
                <ellipse cx="255" cy="155" rx="28" ry="22" fill="#4FC3F7" />
                <path d="M225 130 Q200 125 175 120" stroke="#D4C5A9" stroke-width="14" stroke-linecap="round"
                    fill="none" />
                <!-- Chair -->
                <ellipse cx="270" cy="196" rx="28" ry="8" fill="#EFD5C8" />
                <rect x="285" y="196" width="10" height="40" rx="5" fill="#D4B8AB" />
            </svg>
        </div>

        <!-- ── Text block ── -->
        <div class="text-block">
            <span class="err-label">404 Not Found</span>

            <h1 class="err-heading">Whoops! Halaman tidak ditemukan.</h1>

            <p class="err-sub">
                Halaman yang Anda cari tidak tersedia.
            </p>

            <div>
                <a href="{{ url('/') }}" class="btn-home">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-5v-7H9v7H4a2 2 0 0 1-2-2z" />
                    </svg>
                    Beranda
                </a>
            </div>
        </div>

    </div>
</body>

</html>