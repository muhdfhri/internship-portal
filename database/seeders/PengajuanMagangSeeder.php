<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PengajuanMagang;
use App\Models\AnggotaMagang;
use Carbon\Carbon;

class PengajuanMagangSeeder extends Seeder
{
    public function run(): void
    {
        // Cari atau buat user Muhammad Fahri
        $user = User::firstOrCreate(
            ['email' => 'fahri@example.com'],
            [
                'name' => 'Muhammad Fahri',
                'password' => bcrypt('password123'),
                'role' => 'user',
            ]
        );

        // Hapus pengajuan lama user ini jika ada (opsional)
        PengajuanMagang::where('user_id', $user->id)->delete();

        // Buat pengajuan baru
        $pengajuan = PengajuanMagang::create([
            'user_id' => $user->id,
            'asal_kampus' => 'Universitas Sumatera Utara',
            'jurusan' => 'Teknik Informatika',
            'no_hp' => '081234567890',
            'tanggal_mulai' => Carbon::now()->addDays(7),
            'tanggal_selesai' => Carbon::now()->addDays(60),
            'deskripsi_tugas' => 'Membantu pengembangan sistem informasi, melakukan testing dan debugging, serta mendokumentasikan hasil pengembangan.',
            'surat_pengantar' => 'pengajuan/surat/surat_pengantar_' . $user->id . '.pdf',
            'cv' => 'pengajuan/cv/cv_' . $user->id . '.pdf',
            'status' => 'pending',
        ]);

        // Data anggota
        $anggotaData = [
            ['nama_anggota' => 'Ahmad Rizki', 'nim_anggota' => '200101001', 'jurusan_anggota' => 'Teknik Informatika'],
            ['nama_anggota' => 'Budi Santoso', 'nim_anggota' => '200101002', 'jurusan_anggota' => 'Sistem Informasi'],
            ['nama_anggota' => 'Citra Dewi', 'nim_anggota' => '200101003', 'jurusan_anggota' => 'Teknik Informatika'],
            ['nama_anggota' => 'Dian Pratama', 'nim_anggota' => '200101004', 'jurusan_anggota' => 'Manajemen Informatika'],
            ['nama_anggota' => 'Eka Putri', 'nim_anggota' => '200101005', 'jurusan_anggota' => 'Teknik Komputer'],
            ['nama_anggota' => 'Fajar Nugroho', 'nim_anggota' => '200101006', 'jurusan_anggota' => 'Sistem Informasi'],
        ];

        foreach ($anggotaData as $index => $ang) {
            AnggotaMagang::create([
                'pengajuan_id' => $pengajuan->id,
                'nama_anggota' => $ang['nama_anggota'],
                'nim_anggota' => $ang['nim_anggota'],
                'jurusan_anggota' => $ang['jurusan_anggota'],
                'email_anggota' => strtolower(str_replace(' ', '.', $ang['nama_anggota'])) . '@example.com',
                'no_hp_anggota' => '08123456789' . (1 + $index),
                'urutan' => $index + 1,
            ]);
        }

        $this->command->info("✅ Seeder berhasil!");
        $this->command->info("   User: Muhammad Fahri (ID: {$user->id})");
        $this->command->info("   Email: fahri@example.com");
        $this->command->info("   Password: password123");
        $this->command->info("   Anggota: 6 orang");
    }
}