<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\PendaftaranMagang;
use App\Models\InternshipRequirement;
use App\Models\Setting;
use App\Models\Universitas;
use Illuminate\Support\Facades\Crypt;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan form pendaftaran berdasarkan requirement_id.
     * Dipanggil dari tombol "Daftar Sekarang" di halaman detail lowongan:
     *   route('pendaftaran') + query ?requirement_id=X
     * Atau dari route('user.pendaftaran') tanpa query (dashboard).
     */
    public function create(Request $request)
    {
        $user = Auth::user();

        // ── Universitas dropdown ──────────────────────────────────────
        $universitas = Universitas::orderBy('nama_universitas')->get()
            ->map(function ($u) {
                $u->nama_universitas = trim(preg_replace('/[\r\n\t]+/', '', $u->nama_universitas));
                return $u;
            });

        // ── Pendaftaran terakhir user ─────────────────────────────────
        $pendaftaran = PendaftaranMagang::with(['requirement'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        // ── Requirement yang ingin didaftar ───────────────────────────
        // Prioritas: query string → session → null
        $requirementId = $request->query('requirement_id', session('requirement_id'));
        $requirement = null;

        if ($requirementId) {
            $requirement = InternshipRequirement::where('id', $requirementId)
                ->where('is_active', true)
                ->whereDate('deadline', '>=', now()->toDateString())
                ->first();

            // Simpan ke session agar tetap ada saat redirect balik setelah validasi gagal
            if ($requirement) {
                session(['requirement_id' => $requirement->id]);
            }
        }

        // Fallback: kalau tidak ada requirement_id di URL, ambil yang aktif pertama
        if (!$requirement) {
            $requirement = InternshipRequirement::where('is_active', true)
                ->whereDate('deadline', '>=', now()->toDateString())
                ->orderBy('deadline', 'asc')
                ->first();
        }

        // ── Pengajuan Mandiri disetujui ───────────────────────────────
        $pengajuanMandiri = \App\Models\PengajuanMagang::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        return view('user.pendaftaran', compact('pendaftaran', 'universitas', 'requirement', 'pengajuanMandiri'));
    }

    /**
     * Menyimpan pendaftaran baru — requirement_id wajib ada di request.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // ── Cek apakah user sudah diterima/disetujui di program magang manapun ───
        if ($user->hasActiveAcceptedInternship()) {
            return redirect()->back()->with('error', 'Anda sudah dinyatakan diterima/disetujui pada program magang. Tidak dapat mendaftar lagi.');
        }

        // ── Validasi requirement ──────────────────────────────────────
        $requirementId = $request->input('requirement_id');
        $requirement = InternshipRequirement::where('id', $requirementId)
            ->where('is_active', true)
            ->whereDate('deadline', '>=', now()->toDateString())
            ->first();

        if (!$requirement) {
            return redirect()->back()->with('error', 'Lowongan tidak ditemukan atau sudah ditutup.');
        }

        // Cek kuota
        $terisi = $requirement->pendaftaranMagang()->whereIn('status', ['diterima', 'disetujui'])->count();
        if ($terisi >= $requirement->quota) {
            return redirect()->back()->with('error', 'Maaf, kuota lowongan ini sudah penuh.');
        }

        // ── Cek batas maksimal aplikasi (3 pending) ───────────────────
        if (!PendaftaranMagang::canApply(Auth::id())) {
            $activeCount = PendaftaranMagang::countUserActiveApplications(Auth::id());
            return redirect()->back()->with('error', "Anda sudah memiliki {$activeCount} pendaftaran aktif. Maksimal 3 pendaftaran.");
        }

        // ── Cek apakah sudah apply ke lowongan ini ────────────────────
        if (PendaftaranMagang::hasAppliedToRequirement(Auth::id(), $requirement->id)) {
            return redirect()->back()->with('error', 'Anda sudah mendaftar di lowongan ini sebelumnya.');
        }

        // ── Cek pendaftaran existing user ─────────────────────────────
        $pendaftaranLama = PendaftaranMagang::where('user_id', Auth::id())->latest()->first();

        if ($pendaftaranLama) {
            if ($pendaftaranLama->status === 'pending') {
                return redirect()->back()->with('error', 'Anda sudah memiliki pendaftaran yang sedang diproses.');
            }
            if ($pendaftaranLama->status === 'diterima') {
                return redirect()->back()->with('error', 'Anda sudah diterima di program magang, tidak dapat mendaftar ulang.');
            }
            // Jika ditolak, hapus lama agar bisa daftar ulang
            if ($pendaftaranLama->status === 'ditolak') {
                $pendaftaranLama->delete();
            }
        }

        // ── Validasi Form ──────────────────────────────────────────────
        $request->validate([
            'asal_kampus'     => 'required|string|max:255',
            'jurusan'         => 'nullable|string|max:255',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'cv'              => 'required|file|mimes:pdf|max:2048',
            'transkrip_nilai' => 'required|file|mimes:pdf|max:2048',
            'surat_pengantar' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // Fallback tanggal dari requirement jika form tidak mengirimkannya
        $tanggalMulai = $request->input('tanggal_mulai') ?: $requirement->tanggal_mulai;
        $tanggalSelesai = $request->input('tanggal_selesai') ?: $requirement->tanggal_selesai;

        // ── Upload Files ───────────────────────────────────────────────
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvFile = $request->file('cv');
            $cvName = time() . '_cv_' . str_replace(' ', '_', $cvFile->getClientOriginalName());
            $cvPath = $cvFile->storeAs('pendaftaran/cv', $cvName, 'public');
        }

        $transkripPath = null;
        if ($request->hasFile('transkrip_nilai')) {
            $transkripFile = $request->file('transkrip_nilai');
            $transkripName = time() . '_transkrip_' . str_replace(' ', '_', $transkripFile->getClientOriginalName());
            $transkripPath = $transkripFile->storeAs('pendaftaran/transkrip', $transkripName, 'public');
        }

        $suratPengantarPath = null;
        if ($request->hasFile('surat_pengantar')) {
            $suratFile = $request->file('surat_pengantar');
            $suratName = time() . '_surat_' . str_replace(' ', '_', $suratFile->getClientOriginalName());
            $suratPengantarPath = $suratFile->storeAs('pendaftaran/surat', $suratName, 'public');
        }

        // ── Simpan Data Pendaftaran Magang ─────────────────────────────
        PendaftaranMagang::create([
            'user_id'         => Auth::id(),
            'requirement_id'  => $requirement->id,
            'asal_kampus'     => $request->input('asal_kampus'),
            'jurusan'         => $request->input('jurusan'),
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'cv'              => $cvPath,
            'transkrip_nilai' => $transkripPath,
            'surat_pengantar' => $suratPengantarPath,
            'status'          => 'pending',
        ]);

        return redirect()->route('pendaftaran')->with('success', 'Pendaftaran magang berhasil dikirim!');
    }
    // ─────────────────────────────────────────────────────────────────
    // Batalkan pendaftaran
    // ─────────────────────────────────────────────────────────────────
    public function batalkanPendaftaran($id)
    {
        try {
            $pendaftaran = PendaftaranMagang::findOrFail($id);

            if ($pendaftaran->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk membatalkan pendaftaran ini.');
            }
            if ($pendaftaran->status !== 'pending') {
                return redirect()->back()->with('error', 'Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.');
            }

            // Hapus file-file terkait
            if ($pendaftaran->surat_pengantar && Storage::disk('public')->exists($pendaftaran->surat_pengantar)) {
                Storage::disk('public')->delete($pendaftaran->surat_pengantar);
            }
            if ($pendaftaran->cv && Storage::disk('public')->exists($pendaftaran->cv)) {
                Storage::disk('public')->delete($pendaftaran->cv);
            }
            if ($pendaftaran->transkrip_nilai && Storage::disk('public')->exists($pendaftaran->transkrip_nilai)) {
                Storage::disk('public')->delete($pendaftaran->transkrip_nilai);
            }

            $pendaftaran->delete();

            return redirect()->route('pendaftaran')->with('success', 'Pendaftaran berhasil dibatalkan.');
        } catch (\Exception $e) {
            Log::error('batalkanPendaftaran: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan pendaftaran.');
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // Hapus pendaftaran yang ditolak
    // ─────────────────────────────────────────────────────────────────
    public function hapusPendaftaran($id)
    {
        try {
            $pendaftaran = PendaftaranMagang::findOrFail($id);

            if ($pendaftaran->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }
            if ($pendaftaran->status !== 'ditolak') {
                return redirect()->back()->with('error', 'Hanya pendaftaran yang ditolak yang dapat dihapus.');
            }

            // Hapus file-file terkait
            if ($pendaftaran->surat_pengantar && Storage::disk('public')->exists($pendaftaran->surat_pengantar)) {
                Storage::disk('public')->delete($pendaftaran->surat_pengantar);
            }
            if ($pendaftaran->cv && Storage::disk('public')->exists($pendaftaran->cv)) {
                Storage::disk('public')->delete($pendaftaran->cv);
            }
            if ($pendaftaran->transkrip_nilai && Storage::disk('public')->exists($pendaftaran->transkrip_nilai)) {
                Storage::disk('public')->delete($pendaftaran->transkrip_nilai);
            }

            $pendaftaran->delete();

            return redirect()->route('pendaftaran')->with('success', 'Data pendaftaran dihapus. Silakan mendaftar ulang.');
        } catch (\Exception $e) {
            Log::error('hapusPendaftaran: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus pendaftaran.');
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // Cetak bukti pendaftaran
    // ─────────────────────────────────────────────────────────────────
    public function cetakBukti($id)
    {
        try {
            $pendaftaran = PendaftaranMagang::with(['requirement'])->findOrFail($id);

            if ($pendaftaran->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }

            return view('user.cetak-bukti', compact('pendaftaran'));
        } catch (\Exception $e) {
            Log::error('cetakBukti: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mencetak bukti.');
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // View PDF surat pengantar
    // ─────────────────────────────────────────────────────────────────
    public function viewPdf($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $pendaftaran = PendaftaranMagang::findOrFail($id);

            if ($pendaftaran->user_id !== Auth::id()) {
                abort(403);
            }

            // Cek file surat pengantar
            if (!$pendaftaran->surat_pengantar) {
                abort(404, 'File tidak ditemukan.');
            }

            $path = storage_path('app/public/' . $pendaftaran->surat_pengantar);
            if (!file_exists($path))
                abort(404);

            return response()->file($path, ['Content-Type' => 'application/pdf']);
        } catch (\Exception $e) {
            Log::error('viewPdf: ' . $e->getMessage());
            abort(404, 'File tidak ditemukan.');
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // Print (admin)
    // ─────────────────────────────────────────────────────────────────
    public function print($id)
    {
        try {
            $pendaftaran = PendaftaranMagang::with(['user', 'requirement'])->findOrFail($id);
            return view('admin.cetak-pendaftaran', compact('pendaftaran'));
        } catch (\Exception $e) {
            Log::error('print: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mencetak data.');
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // Print bulanan (admin)
    // ─────────────────────────────────────────────────────────────────
    public function printMonthly($year, $month)
    {
        try {
            $pendaftaranMagangs = PendaftaranMagang::with(['user', 'requirement'])
                ->where(function ($q) use ($year, $month) {
                    $q->whereYear('tanggal_mulai', $year)->whereMonth('tanggal_mulai', $month);
                })
                ->orWhere(function ($q) use ($year, $month) {
                    $q->whereYear('tanggal_selesai', $year)->whereMonth('tanggal_selesai', $month);
                })
                ->get();

            return view('admin.cetak-pendaftaran-bulanan', compact('pendaftaranMagangs', 'year', 'month'));
        } catch (\Exception $e) {
            Log::error('printMonthly: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mencetak data bulanan.');
        }
    }

    /**
     * Menampilkan riwayat pendaftaran (lowongan magang + pengajuan magang)
     */
    public function riwayat()
    {
        // Ambil semua pendaftaran magang (lowongan resmi)
        $pendaftaranMagang = PendaftaranMagang::with(['requirement'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil semua pengajuan magang (mandiri)
        $pengajuanMagang = \App\Models\PengajuanMagang::with([])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Gabungkan dan urutkan berdasarkan created_at
        $riwayat = collect();

        foreach ($pendaftaranMagang as $item) {
            $riwayat->push([
                'id' => $item->id,
                'type' => 'lowongan',
                'title' => $item->requirement->posisi ?? 'Program Magang',
                'location' => $item->requirement->location ?? $item->asal_kampus,
                'tanggal_mulai' => $item->tanggal_mulai,
                'tanggal_selesai' => $item->tanggal_selesai,
                'status' => $item->status,
                'created_at' => $item->created_at,
                'icon' => 'briefcase',
                'icon_color' => 'blue',
                'detail_url' => route('user.pendaftaran'),
            ]);
        }

        foreach ($pengajuanMagang as $item) {
            $riwayat->push([
                'id' => $item->id,
                'type' => 'pengajuan',
                'title' => 'Pengajuan Magang Mandiri',
                'location' => $item->asal_kampus,
                'tanggal_mulai' => $item->tanggal_mulai,
                'tanggal_selesai' => $item->tanggal_selesai,
                'status' => $item->status,
                'created_at' => $item->created_at,
                'icon' => 'file-text',
                'icon_color' => 'purple',
                'detail_url' => route('user.pengajuan'),
            ]);
        }

        // Urutkan berdasarkan created_at terbaru
        $riwayat = $riwayat->sortByDesc('created_at')->values();

        return view('user.riwayat', compact('riwayat'));
    }

}