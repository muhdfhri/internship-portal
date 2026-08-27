<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #03305C;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #03305C;
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th {
            background-color: #03305C;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #03305C;
        }

        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }

        .bg-pending {
            background: #FEF3C7;
            color: #B45309;
        }

        .bg-success {
            background: #DCFCE7;
            color: #15803D;
        }

        .bg-danger {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #999;
            text-align: right;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Aplikasi Anak Magang (SiAMang)</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Nama Mahasiswa</th>
                @if(isset($type) && $type === 'pendaftaran')
                    <th>Posisi Lowongan</th>
                @endif
                <th>Asal Kampus</th>
                <th>Jurusan</th>
                <th width="14%">Periode</th>
                <th width="12%">Status</th>
                <th width="14%">Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->user->name ?? '-' }}</strong>
                        <div style="font-size: 8px; color: #777">{{ $item->user->email ?? $item->no_hp ?? '-' }}</div>
                    </td>
                    @if(isset($type) && $type === 'pendaftaran')
                        <td><strong>{{ $item->requirement->posisi ?? '-' }}</strong></td>
                    @endif
                    <td>{{ $item->asal_kampus }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td class="text-center">
                        @if($item->tanggal_mulai && $item->tanggal_selesai)
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/y') }} -
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @php
                            $status = $item->status ?? 'pending';
                            $class = match ($status) {
                                'disetujui' => 'bg-success',
                                'diterima' => 'bg-success',
                                'ditolak' => 'bg-danger',
                                default => 'bg-pending',
                            };
                        @endphp
                        <span class="badge {{ $class }}">{{ strtoupper($status) }}</span>
                    </td>
                    <td class="text-center">{{ optional($item->created_at)?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem SiAMang.
    </div>
</body>

</html>