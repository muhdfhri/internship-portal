<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAMang - Status Pendaftaran</title>
    <link href="{{ asset('bootslander/assets/img/Logo.png') }}" rel="icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('bootslander/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bootslander/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-1: #033566;
            --primary-2: #03305C;
            --secondary: #E8C070;
            --additional: #BD934C;
            --white: #FFFFFF;
            --light-bg: #F4F7FB;
            --light-bg-2: #EEF3FA;
            --text-dark: #0A1F3F;
            --text-muted: #6B7FA3;
            --border: rgba(3, 53, 102, 0.1);
            --shadow-md: 0 8px 32px rgba(3, 53, 102, 0.12);
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --success: #16a34a;
            --warning: #ca8a04;
            --danger: #dc2626;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
        }

        .status-page-wrap {
            width: 100%;
            max-width: 640px;
        }

        /* Logo header */
        .page-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 32px;
            justify-content: center;
        }

        .page-logo img {
            height: 44px;
            border-radius: 8px;
        }

        .page-logo .sitename {
            font-size: 22px;
            font-weight: 800;
            color: var(--primary-1);
        }

        .page-logo .subtitle {
            font-size: 11px;
            color: var(--text-muted);
            display: block;
        }

        /* Main card */
        .status-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .status-card-header {
            background: linear-gradient(135deg, var(--primary-1) 0%, var(--primary-2) 100%);
            padding: 28px 32px;
            position: relative;
            overflow: hidden;
        }

        .status-card-header::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 180px;
            height: 180px;
            background: rgba(232, 192, 112, 0.15);
            border-radius: 50%;
        }

        .status-card-header h3 {
            color: var(--white);
            font-size: 20px;
            margin: 0;
        }

        .status-card-header p {
            color: rgba(255, 255, 255, 0.65);
            font-size: 13px;
            margin: 6px 0 0;
        }

        .status-card-body {
            padding: 32px;
        }

        /* Info rows */
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            gap: 16px;
        }

        .info-row:last-of-type {
            border-bottom: none;
        }

        .info-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            flex-shrink: 0;
            min-width: 150px;
        }

        .info-value {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 500;
            text-align: right;
        }

        .info-value a {
            color: var(--primary-1);
            font-weight: 600;
        }

        .info-value a:hover {
            text-decoration: underline;
        }

        /* Status badge */
        .status-badge-wrap {
            margin: 24px 0;
        }

        .status-badge-box {
            border-radius: var(--radius-md);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .status-badge-box.pending {
            background: #fefce8;
            border: 1.5px solid #fde68a;
        }

        .status-badge-box.diterima {
            background: #f0fdf4;
            border: 1.5px solid #bbf7d0;
        }

        .status-badge-box.ditolak {
            background: #fef2f2;
            border: 1.5px solid #fecaca;
        }

        .badge-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .pending .badge-icon {
            background: #fef9c3;
            color: #a16207;
        }

        .diterima .badge-icon {
            background: #dcfce7;
            color: var(--success);
        }

        .ditolak .badge-icon {
            background: #fee2e2;
            color: var(--danger);
        }

        .badge-text h4 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .pending .badge-text h4 {
            color: #92400e;
        }

        .diterima .badge-text h4 {
            color: #14532d;
        }

        .ditolak .badge-text h4 {
            color: #7f1d1d;
        }

        .badge-text p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .rejection-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            margin-top: 14px;
        }

        .rejection-box h6 {
            font-size: 13px;
            color: var(--danger);
            font-weight: 700;
            margin-bottom: 6px;
        }

        .rejection-box p {
            font-size: 14px;
            color: var(--text-dark);
            margin: 0;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: var(--light-bg-2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: var(--text-muted);
            margin: 0 auto 20px;
        }

        .empty-state h4 {
            font-size: 18px;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* Actions */
        .action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 24px;
            margin-top: 8px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 11px 24px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-primary {
            background: var(--primary-1);
            color: var(--white);
            box-shadow: 0 4px 14px rgba(3, 53, 102, 0.25);
        }

        .btn-primary:hover {
            background: var(--primary-2);
            transform: translateY(-1px);
            color: var(--white);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-1);
            border: 1.5px solid var(--border);
        }

        .btn-outline:hover {
            border-color: var(--primary-1);
            background: var(--light-bg);
        }

        /* Back link */
        .back-link {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            margin-top: 20px;
            justify-content: center;
        }

        .back-link:hover {
            color: var(--primary-1);
        }
    </style>
</head>

<body>
    <div class="status-page-wrap">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="page-logo">
            <img src="{{ asset('bootslander/assets/img/fix.jpg') }}" alt="Logo">
            <div>
                <span class="sitename">SiAMang</span>
                <span class="subtitle">Sistem Informasi Anak Magang</span>
            </div>
        </a>

        <!-- Card -->
        <div class="status-card">
            <div class="status-card-header">
                <h3><i class="bi bi-clipboard-check me-2"></i>Status Pendaftaran Magang</h3>
                <p>Pantau perkembangan pendaftaran magang Anda</p>
            </div>

            <div class="status-card-body">
                @if($pendaftaran)

                    <!-- Info rows -->
                    <div class="info-row">
                        <span class="info-label">Asal Kampus</span>
                        <span class="info-value">{{ $pendaftaran->asal_kampus }}</span>
                    </div>
                    @if(isset($pendaftaran->jurusan) && $pendaftaran->jurusan)
                        <div class="info-row">
                            <span class="info-label">Jurusan</span>
                            <span class="info-value">{{ $pendaftaran->jurusan }}</span>
                        </div>
                    @endif
                    <div class="info-row">
                        <span class="info-label">Tanggal Mulai</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->format('d F Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Selesai</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_selesai)->format('d F Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Surat Pengantar</span>
                        <span class="info-value">
                            <a href="{{ asset('storage/' . $pendaftaran->surat_pengantar) }}" target="_blank">
                                <i class="fas fa-file-pdf me-1"></i>Lihat File
                            </a>
                        </span>
                    </div>

                    <!-- Status Badge -->
                    <div class="status-badge-wrap">
                        <div class="status-badge-box {{ $pendaftaran->status }}">
                            @if($pendaftaran->status == 'pending')
                                <div class="badge-icon"><i class="fas fa-clock"></i></div>
                                <div class="badge-text">
                                    <h4>Menunggu Validasi</h4>
                                    <p>Pendaftaran Anda sedang diproses. Mohon tunggu konfirmasi dari tim kami.</p>
                                </div>
                            @elseif($pendaftaran->status == 'diterima')
                                <div class="badge-icon"><i class="fas fa-check-circle"></i></div>
                                <div class="badge-text">
                                    <h4>Diterima ✓</h4>
                                    <p>Selamat! Pendaftaran Anda telah diterima. Silakan cek detail selanjutnya.</p>
                                </div>
                            @elseif($pendaftaran->status == 'ditolak')
                                <div class="badge-icon"><i class="fas fa-times-circle"></i></div>
                                <div class="badge-text">
                                    <h4>Ditolak</h4>
                                    <p>Pendaftaran Anda tidak dapat diterima pada periode ini.</p>
                                    @if($pendaftaran->alasan_penolakan)
                                        <div class="rejection-box">
                                            <h6><i class="fas fa-exclamation-triangle me-1"></i>Alasan Penolakan</h6>
                                            <p>{{ $pendaftaran->alasan_penolakan }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="action-row">
                        <a href="{{ route('cetak.bukti', $pendaftaran->id) }}" class="btn btn-primary" target="_blank">
                            <i class="fas fa-print"></i> Cetak Bukti
                        </a>
                        <a href="{{ route('user.pendaftaran') }}" class="btn btn-outline">
                            <i class="bi bi-speedometer2"></i> Ke Dashboard
                        </a>
                    </div>

                @else
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-clipboard-x"></i></div>
                        <h4>Belum Ada Pendaftaran</h4>
                        <p>Anda belum mengajukan pendaftaran magang. Mulai sekarang dan dapatkan pengalaman berharga!</p>
                        <a href="{{ route('user.pendaftaran') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Ajukan Pendaftaran
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ url('/') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <script src="{{ asset('bootslander/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>