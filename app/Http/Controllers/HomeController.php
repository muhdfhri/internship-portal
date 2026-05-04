<?php

namespace App\Http\Controllers;

use App\Models\InternshipRequirement;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));
        $jurusan_filter = trim($request->get('jurusan', 'all'));

        /*
         * Kolom DB yang tersedia:
         * id, posisi, documents, deadline, quota,
         * jurusan, period, location, additional_info,
         * is_active, created_at, updated_at
         *
         * TIDAK ADA: title, company, start_date, end_date
         */

        $query = InternshipRequirement::where('is_active', true)
            ->where('deadline', '>=', now());

        // Search di kolom: posisi, location, period
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('posisi', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('period', 'like', "%{$search}%");
            });
        }

        // Filter jurusan — kolom bisa berisi comma-separated value
        if ($jurusan_filter !== '' && $jurusan_filter !== 'all') {
            $query->where('jurusan', 'like', "%{$jurusan_filter}%");
        }

        // withQueryString() WAJIB agar link pagination
        // tetap membawa ?search= dan ?jurusan=
        $requirements = $query
            ->orderBy('deadline', 'asc')
            ->paginate(6)
            ->withQueryString();

        // Dropdown jurusan — ambil dari semua data aktif,
        // pecah per koma, unik, sort
        $jurusanList = InternshipRequirement::where('is_active', true)
            ->where('deadline', '>=', now())
            ->whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->pluck('jurusan')
            ->flatMap(fn($v) => array_map('trim', explode(',', $v)))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $pengumuman = \App\Models\Pengumuman::aktif()->get();

        return view('home', compact('requirements', 'jurusanList', 'pengumuman'));
    }
}