<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InternshipRequirementSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('internship_requirements')->delete();
        DB::statement('ALTER TABLE internship_requirements AUTO_INCREMENT = 1');

        $year = Carbon::now()->year;

        $data = [
            [
                'posisi' => 'Staff Administrasi Keimigrasian',
                'jurusan' => 'Hukum, Administrasi Publik, Manajemen',
                'documents' => 'CV, Transkrip Nilai, Surat Pengantar, Proposal Magang, Pas Foto, KTP',
                'deadline' => Carbon::create($year, 4, 30),
                'tanggal_mulai' => Carbon::create($year, 5, 1),
                'tanggal_selesai' => Carbon::create($year, 7, 31),
                'quota' => 10,
                'period' => "April - Juni {$year}",
                'location' => 'Kanwil Imigrasi Sumut, Medan',
                'additional_info' => 'Minimal semester 6',
                'is_active' => 1,
            ],
            [
                'posisi' => 'IT Support',
                'jurusan' => 'Teknik Informatika, Sistem Informasi',
                'documents' => 'CV, Transkrip, Portofolio, Sertifikat',
                'deadline' => Carbon::create($year, 5, 31),
                'tanggal_mulai' => Carbon::create($year, 6, 1),
                'tanggal_selesai' => Carbon::create($year, 8, 31),
                'quota' => 15,
                'period' => "Mei - Juli {$year}",
                'location' => 'Imigrasi Kelas I Khusus Medan',
                'additional_info' => 'Menguasai Laravel/PHP',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Desain Grafis',
                'jurusan' => 'DKV, Multimedia',
                'documents' => 'CV, Portofolio, Transkrip',
                'deadline' => Carbon::create($year, 6, 30),
                'tanggal_mulai' => Carbon::create($year, 7, 1),
                'tanggal_selesai' => Carbon::create($year, 9, 30),
                'quota' => 8,
                'period' => "Juni - Agustus {$year}",
                'location' => 'Imigrasi Kelas I TPI Medan',
                'additional_info' => 'Menguasai Adobe Photoshop/Illustrator',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Humas',
                'jurusan' => 'Ilmu Komunikasi, Humas',
                'documents' => 'CV, Transkrip, Surat Pengantar',
                'deadline' => Carbon::create($year, 7, 31),
                'tanggal_mulai' => Carbon::create($year, 8, 1),
                'tanggal_selesai' => Carbon::create($year, 10, 31),
                'quota' => 12,
                'period' => "Juli - September {$year}",
                'location' => 'Imigrasi Pematangsiantar',
                'additional_info' => 'Public speaking baik',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Analis Data',
                'jurusan' => 'Statistika, Matematika',
                'documents' => 'CV, Transkrip, Sertifikat Excel',
                'deadline' => Carbon::create($year, 8, 31),
                'tanggal_mulai' => Carbon::create($year, 9, 1),
                'tanggal_selesai' => Carbon::create($year, 11, 30),
                'quota' => 6,
                'period' => "Agustus - Oktober {$year}",
                'location' => 'Imigrasi Tanjung Balai',
                'additional_info' => 'Menguasai Excel/SPSS',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Legal Officer',
                'jurusan' => 'Hukum, Ilmu Hukum',
                'documents' => 'CV, Transkrip, Surat Rekomendasi, Sertifikat PKPA',
                'deadline' => Carbon::create($year, 9, 30),
                'tanggal_mulai' => Carbon::create($year, 10, 1),
                'tanggal_selesai' => Carbon::create($year, 12, 31),
                'quota' => 7,
                'period' => "September - November {$year}",
                'location' => 'Imigrasi Kelas I Khusus Medan',
                'additional_info' => 'Memahami hukum keimigrasian',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Sekretaris',
                'jurusan' => 'Manajemen Perkantoran, Administrasi Perkantoran',
                'documents' => 'CV, Transkrip, Sertifikat Kesekretariatan',
                'deadline' => Carbon::create($year, 10, 31),
                'tanggal_mulai' => Carbon::create($year, 11, 1),
                'tanggal_selesai' => Carbon::create($year, 12, 31),
                'quota' => 5,
                'period' => "Oktober - Desember {$year}",
                'location' => 'Kanwil Imigrasi Sumut, Medan',
                'additional_info' => 'Menguasai Microsoft Office',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Keamanan Informasi',
                'jurusan' => 'Teknik Informatika, Keamanan Siber',
                'documents' => 'CV, Transkrip, Sertifikat Keamanan Siber, Portofolio',
                'deadline' => Carbon::create($year, 11, 30),
                'tanggal_mulai' => Carbon::create($year, 12, 1),
                'tanggal_selesai' => Carbon::create($year + 1, 2, 28),
                'quota' => 4,
                'period' => "November {$year} - Januari " . ($year + 1),
                'location' => 'Imigrasi Kelas I TPI Medan',
                'additional_info' => 'Paham tentang cybersecurity',
                'is_active' => 1,
            ],
            [
                'posisi' => 'Customer Service',
                'jurusan' => 'Ilmu Komunikasi, Psikologi, Manajemen',
                'documents' => 'CV, Transkrip, Surat Pengantar, Sertifikat Pelayanan',
                'deadline' => Carbon::create($year, 12, 31),
                'tanggal_mulai' => Carbon::create($year + 1, 1, 2),
                'tanggal_selesai' => Carbon::create($year + 1, 3, 31),
                'quota' => 20,
                'period' => "Desember {$year} - Februari " . ($year + 1),
                'location' => 'Imigrasi Kelas II TPI Tanjung Balai',
                'additional_info' => 'Ramah dan komunikatif',
                'is_active' => 1,
            ],
        ];

        foreach ($data as $item) {
            DB::table('internship_requirements')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}