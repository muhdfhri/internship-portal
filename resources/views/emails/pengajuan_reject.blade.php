<!DOCTYPE html>
<html>
<head>
    <title>Informasi Status Pengajuan Magang</title>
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
            background-color: #dc2626;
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
            color: #dc2626;
            font-size: 20px;
            margin-top: 0;
        }
        .rejection-box {
            background-color: #fef2f2;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #dc2626;
        }
        .detail-box {
            background-color: #f1f5f9;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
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
            background-color: #1e293b;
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
            <h1>Maaf Pengajuan Anda Ditolak</h1>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $pengajuan->user->name }}</strong>,</p>
            
            <p>Terima kasih atas minat Anda untuk mengikuti program magang di <strong>Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara</strong>.</p>
            
            <p>Setelah melakukan peninjauan terhadap berkas dan jadwal yang Anda ajukan, dengan berat hati kami menginformasikan bahwa saat ini kami <strong>BELUM DAPAT MENERIMA</strong> pengajuan Anda.</p>
            
            @if($pengajuan->alasan_penolakan)
                <div class="rejection-box">
                    <p style="margin-top: 0; font-weight: bold; color: #991b1b;">Alasan Penolakan:</p>
                    <p style="margin-bottom: 0; font-size: 14px; color: #991b1b;">{{ $pengajuan->alasan_penolakan }}</p>
                </div>
            @endif

            @if($pengajuan->anggota && $pengajuan->anggota->count() > 0)
                <div class="detail-box" style="background-color: #f1f5f9; padding: 20px; border-radius: 8px; margin: 20px 0;">
                    <h2 style="margin-top: 0; font-size: 18px; color: #334155;">Data Anggota yang Diajukan</h2>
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
            
            <p>Jangan berkecil hati, Anda dapat mencoba mengajukan kembali di waktu yang akan datang atau untuk periode yang berbeda.</p>
            
            <center>
                <a href="{{ config('app.url') }}" class="button">Ajukan Kembali</a>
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
