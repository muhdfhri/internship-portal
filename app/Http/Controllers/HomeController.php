<?php

namespace App\Http\Controllers;

use App\Models\InternshipRequirement;
use App\Models\Pengumuman;

class HomeController extends Controller
{
    public function index()
    {
        // Beranda mengambil 6 lowongan magang aktif & belum kadaluarsa (WIB) terbaru untuk preview
        $requirements = InternshipRequirement::where('is_active', true)
            ->whereDate('deadline', '>=', now('Asia/Jakarta')->format('Y-m-d'))
            ->orderBy('deadline', 'asc')
            ->take(6)
            ->get();

        // Ambil pengumuman aktif untuk marquee banner (kolom DB: is_aktif)
        $pengumuman = Pengumuman::where('is_aktif', true)
            ->orderBy('urutan', 'asc')
            ->latest()
            ->get();

        return view('home', compact('requirements', 'pengumuman'));
    }
}