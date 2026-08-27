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
        $user = Auth::user();

        // Ambil semua status termasuk 'ditolak' agar user bisa melihat keterangan penolakan
        $pengajuan = PengajuanMagang::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'disetujui', 'ditolak'])
            ->latest()
            ->first();

        // Ambil data Pendaftaran Magang resmi (non-mandiri) yang diterima jika ada
        $pendaftaranResmi = \App\Models\PendaftaranMagang::where('user_id', $user->id)
            ->where('status', 'diterima')
            ->latest()
            ->first();

        return view('user.pengajuan', compact('pengajuan', 'pendaftaranResmi'));
    }

    public function store(Request $request)
    {
        // ── Cek apakah user sudah diterima/disetujui di program magang manapun ───
        if (Auth::user()->hasActiveAcceptedInternship()) {
            return redirect()->back()->with('error', 'Anda sudah dinyatakan diterima/disetujui pada program magang. Tidak dapat membuat pengajuan baru.');
        }
        $request->validate([
            'asal_kampus' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi_tugas' => 'nullable|string',
            'surat_pengantar' => 'required|file|mimes:pdf|max:5120',
            'anggota' => 'nullable|array|max:10',
            'anggota.*.nama_anggota' => 'required_with:anggota|string|max:255',
            'anggota.*.jurusan_anggota' => 'required_with:anggota|string|max:255',
        ]);

        // Upload surat pengantar (Sekarang berisi Surat Pengantar + CV Gabungan)
        $file = $request->file('surat_pengantar');
        $originalName = $file->getClientOriginalName();
        $fileName = time() . '_' . str_replace(' ', '_', $originalName);
        $filePath = $file->storeAs('pengajuan/surat', $fileName, 'public');

        $pengajuan = PengajuanMagang::create([
            'user_id' => Auth::id(),
            'asal_kampus' => $request->asal_kampus,
            'jurusan' => $request->jurusan,
            'no_hp' => $request->no_hp,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi_tugas' => $request->deskripsi_tugas,
            'surat_pengantar' => $filePath,
            'cv' => $filePath, // Simpan path yang sama untuk CV/Portofolio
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

    /**
     * Hapus pengajuan yang ditolak agar user dapat mengajukan kembali.
     */
    public function hapusPengajuan($id)
    {
        $pengajuan = PengajuanMagang::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'ditolak')
            ->firstOrFail();

        // Hapus file terkait
        if ($pengajuan->surat_pengantar) {
            Storage::disk('public')->delete($pengajuan->surat_pengantar);
        }
        if ($pengajuan->cv) {
            Storage::disk('public')->delete($pengajuan->cv);
        }

        $pengajuan->delete();

        return redirect()->route('user.pengajuan')
            ->with('success', 'Pengajuan lama telah dihapus. Silakan ajukan kembali.');
    }
}