<!DOCTYPE html>
<html>
<head>
    <title>Selamat! Pengajuan Magang Anda Diterima</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #1e293b;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8fafc;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        .header {
            background-color: #033566;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: -0.5px;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            color: #033566;
            font-size: 20px;
            margin-top: 0;
        }
        .detail-box {
            background-color: #f1f5f9;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .detail-item {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .detail-item strong {
            color: #334155;
            width: 120px;
            display: inline-block;
        }
        .footer {
            padding: 20px;
            font-size: 12px;
            color: #64748b;
            text-align: center;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #033566;
            color: white !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Anda Diterima! 🎉</h1>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $pengajuan->user->name }}</strong>,</p>
            
            <p>Kami dengan senang hati memberitahukan bahwa pengajuan magang mandiri Anda di <strong>Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara</strong> telah <strong>DISETUJUI</strong>.</p>
            
            <div class="detail-box">
                <h2>Detail Pengajuan</h2>
                <div class="detail-item"><strong>Asal Kampus:</strong> {{ $pengajuan->asal_kampus }}</div>
                <div class="detail-item"><strong>Jurusan:</strong> {{ $pengajuan->jurusan }}</div>
                <div class="detail-item"><strong>Periode:</strong> 
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d F Y') }} - 
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d F Y') }}
                </div>
                <div class="detail-item"><strong>Durasi:</strong> {{ $pengajuan->durasi }} Hari</div>
            </div>

            @if($pengajuan->anggota && $pengajuan->anggota->count() > 0)
                <div class="detail-box">
                    <h2 style="margin-bottom: 15px;">Daftar Anggota Kelompok</h2>
                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                        <thead>
                            <tr style="background-color: #e2e8f0; text-align: left;">
                                <th style="padding: 10px; border: 1px solid #cbd5e1;">Nama</th>
                                <th style="padding: 10px; border: 1px solid #cbd5e1;">Jurusan</th>
                                <th style="padding: 10px; border: 1px solid #cbd5e1;">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengajuan->anggota as $anggota)
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $anggota->nama_anggota }}</td>
                                    <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $anggota->jurusan_anggota }}</td>
                                    <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $anggota->email_anggota }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            
            <p>Silakan login ke dashboard untuk melihat informasi lebih lanjut atau mengunduh bukti penerimaan jika tersedia.</p>
            
            <center>
                <a href="{{ config('app.url') }}" class="button">Buka Dashboard</a>
            </center>
            
            <p style="margin-top: 30px;">Hormat kami,<br>
            <strong>Tim Administrasi Magang</strong><br>
            {{ config('app.name') }}</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh sistem AMang. Mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
