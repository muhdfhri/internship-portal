<?php

namespace App\Http\Controllers;

use App\Models\InternshipRequirement;
use Illuminate\Http\Request;

class DaftarMagangController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));
        $jurusan_filter = trim($request->get('jurusan', 'all'));
        $sort = trim($request->get('sort', 'deadline_asc'));

        // Query lowongan magang yang aktif dan deadline >= hari ini (WIB)
        $query = InternshipRequirement::where('is_active', true)
            ->whereDate('deadline', '>=', now('Asia/Jakarta')->format('Y-m-d'));

        // Search di kolom: posisi, location, period, jurusan, additional_info
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('posisi', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('period', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%")
                    ->orWhere('additional_info', 'like', "%{$search}%");
            });
        }

        // Filter jurusan
        if ($jurusan_filter !== '' && $jurusan_filter !== 'all') {
            $query->where('jurusan', 'like', "%{$jurusan_filter}%");
        }

        // Sorting
        if ($sort === 'created_desc') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'quota_desc') {
            $query->orderBy('quota', 'desc');
        } else {
            $query->orderBy('deadline', 'asc');
        }

        $requirements = $query->paginate(6)->withQueryString();

        // Ambil daftar jurusan unik untuk dropdown filter
        $jurusanList = InternshipRequirement::where('is_active', true)
            ->whereDate('deadline', '>=', now('Asia/Jakarta')->format('Y-m-d'))
            ->whereNotNull('jurusan')
            ->pluck('jurusan')
            ->flatMap(fn ($item) => array_map('trim', explode(',', $item)))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('daftar-magang', compact(
            'requirements',
            'jurusanList',
            'search',
            'jurusan_filter',
            'sort'
        ));
    }
}
