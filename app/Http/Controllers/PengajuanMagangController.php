<?php

namespace App\Http\Controllers;

use App\Models\PengajuanMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanMagangController extends Controller
{
    public function create()
    {
        $pengajuan = PengajuanMagang::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'disetujui'])
            ->first();

        return view('user.pengajuan', compact('pengajuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asal_kampus' => 'required|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi_tugas' => 'nullable|string',
            'surat_pengantar' => 'required|file|mimes:pdf|max:5120',
            'cv' => 'nullable|file|mimes:pdf|max:5120',
            'anggota' => 'nullable|array|max:6',
            'anggota.*.nama_anggota' => 'required_with:anggota|string|max:255',
            'anggota.*.jurusan_anggota' => 'required_with:anggota|string|max:255',
        ]);

        // Upload surat pengantar
        $suratPath = $request->file('surat_pengantar')->store('pengajuan/surat', 'public');

        // Upload CV jika ada
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('pengajuan/cv', 'public');
        }

        $pengajuan = PengajuanMagang::create([
            'user_id' => Auth::id(),
            'asal_kampus' => $request->asal_kampus,
            'jurusan' => $request->jurusan,
            'no_hp' => $request->no_hp,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi_tugas' => $request->deskripsi_tugas,
            'surat_pengantar' => $suratPath,
            'cv' => $cvPath,
            'status' => 'pending',
        ]);

        // Simpan anggota jika ada (menggunakan model AnggotaMagang)
        if ($request->has('anggota')) {
            $urutan = 1;
            foreach ($request->anggota as $anggota) {
                $pengajuan->anggota()->create([
                    'nama_anggota' => $anggota['nama_anggota'],
                    'nim_anggota' => $anggota['nim_anggota'] ?? null,
                    'jurusan_anggota' => $anggota['jurusan_anggota'],
                    'email_anggota' => $anggota['email_anggota'] ?? null,
                    'no_hp_anggota' => $anggota['no_hp_anggota'] ?? null,
                    'urutan' => $urutan++,
                ]);
            }
        }

        return redirect()->route('user.pengajuan')
            ->with('success', 'Pengajuan magang berhasil dikirim!');
    }
    public function batalkan($id)
    {
        $pengajuan = PengajuanMagang::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        // Hapus file
        if ($pengajuan->surat_pengantar) {
            Storage::disk('public')->delete($pengajuan->surat_pengantar);
        }
        if ($pengajuan->cv) {
            Storage::disk('public')->delete($pengajuan->cv);
        }

        $pengajuan->delete();

        return redirect()->route('user.pengajuan')
            ->with('success', 'Pengajuan magang berhasil dibatalkan.');
    }
}