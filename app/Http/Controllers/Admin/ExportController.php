<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;

class ExportController extends Controller
{
    public function exportPdf(Request $request, $type)
    {
        if ($type === 'pendaftaran') {
            $data = PendaftaranMagang::with(['user', 'requirement'])->latest()->get();
            $title = 'Laporan Pendaftaran Program Magang';
        } else {
            $data = PengajuanMagang::with('user')->latest()->get();
            $title = 'Laporan Pengajuan Magang Mandiri';
        }

        $pdf = Pdf::loadView('admin.exports.pdf_report', [
            'data' => $data,
            'type' => $type,
            'title' => $title
        ]);

        return $pdf->download(time() . '_laporan_' . $type . '.pdf');
    }

    public function exportExcel(Request $request, $type)
    {
        if ($type === 'pendaftaran') {
            $data = PendaftaranMagang::with(['user', 'requirement'])->latest()->get();
            $fields = [
                'Nama Mahasiswa' => fn($row) => $row->user->name ?? '-',
                'Email' => fn($row) => $row->user->email ?? '-',
                'Posisi Lowongan' => fn($row) => $row->requirement->posisi ?? '-',
                'Asal Kampus' => 'asal_kampus',
                'Jurusan' => 'jurusan',
                'Status' => fn($row) => strtoupper($row->status ?? 'pending'),
                'Tanggal Daftar' => fn($row) => optional($row->created_at)?->format('d/m/Y H:i') ?? '-',
            ];
        } else {
            $data = PengajuanMagang::with('user')->latest()->get();
            $fields = [
                'Nama Pemohon' => fn($row) => $row->user->name ?? '-',
                'Email' => fn($row) => $row->user->email ?? '-',
                'No HP' => fn($row) => $row->no_hp ?? '-',
                'Asal Kampus' => 'asal_kampus',
                'Jurusan' => 'jurusan',
                'Tanggal Mulai' => fn($row) => optional($row->tanggal_mulai)?->format('d/m/Y') ?? '-',
                'Tanggal Selesai' => fn($row) => optional($row->tanggal_selesai)?->format('d/m/Y') ?? '-',
                'Status' => fn($row) => strtoupper($row->status ?? 'pending'),
                'Diajukan Pada' => fn($row) => optional($row->created_at)?->format('d/m/Y H:i') ?? '-',
            ];
        }

        return Excel::download(new GeneralExport($data, $fields), time() . '_laporan_' . $type . '.xlsx');
    }
}
