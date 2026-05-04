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
            $data = PendaftaranMagang::with('user')->latest()->get();
            $title = 'Laporan Pendaftaran Program Magang';
        } else {
            $data = PengajuanMagang::with('user')->latest()->get();
            $title = 'Laporan Pengajuan Magang Mandiri';
        }

        $pdf = Pdf::loadView('admin.exports.pdf_report', [
            'data' => $data,
            'title' => $title
        ]);

        return $pdf->download(time() . '_laporan_' . $type . '.pdf');
    }

    public function exportExcel(Request $request, $type)
    {
        if ($type === 'pendaftaran') {
            $data = PendaftaranMagang::with('user')->latest()->get();
            $fields = [
                'Nama' => fn($row) => $row->user->name ?? '-',
                'Email' => fn($row) => $row->user->email ?? '-',
                'Asal Kampus' => 'asal_kampus',
                'Status' => 'status',
                'Tanggal Daftar' => fn($row) => $row->created_at->format('d/m/Y'),
            ];
        } else {
            $data = PengajuanMagang::with('user')->latest()->get();
            $fields = [
                'Nama' => fn($row) => $row->user->name ?? '-',
                'No HP' => 'no_hp',
                'Asal Kampus' => 'asal_kampus',
                'Jurusan' => 'jurusan',
                'Mulai' => 'tanggal_mulai',
                'Selesai' => 'tanggal_selesai',
                'Status' => 'status',
            ];
        }

        return Excel::download(new GeneralExport($data, $fields), time() . '_laporan_' . $type . '.xlsx');
    }
}
