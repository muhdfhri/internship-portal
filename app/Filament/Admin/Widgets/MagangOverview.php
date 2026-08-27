<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use App\Models\InternshipRequirement;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class MagangOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int $refreshInterval = 30;

    protected function getStats(): array
    {
        // Data tren pengajuan 7 hari terakhir
        $pengajuanTrend = $this->getTrendData(PengajuanMagang::class);
        $pendaftaranTrend = $this->getTrendData(PendaftaranMagang::class);

        $pendingPengajuan = PengajuanMagang::where('status', 'pending')->count();
        $pendingPendaftaran = PendaftaranMagang::where('status', 'pending')->count();
        $verifiedUsers = User::where('role', 'user')->where('is_verified', true)->count();
        $activeLowongan = InternshipRequirement::currentlyActive()->count();

        return [
            Stat::make('Pengajuan Mandiri', PengajuanMagang::count())
                ->description($pendingPengajuan > 0 ? "{$pendingPengajuan} Menunggu Verifikasi" : 'Semua terverifikasi')
                ->descriptionIcon('heroicon-m-document-text')
                ->chart($pengajuanTrend)
                ->color($pendingPengajuan > 0 ? 'warning' : 'primary'),

            Stat::make('Pendaftaran Program', PendaftaranMagang::count())
                ->description($pendingPendaftaran > 0 ? "{$pendingPendaftaran} Menunggu Approval" : 'Semua telah diproses')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart($pendaftaranTrend)
                ->color($pendingPendaftaran > 0 ? 'warning' : 'success'),

            Stat::make('Lowongan Magang Aktif', $activeLowongan)
                ->description('Batas waktu pendaftaran masih berlangsung')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color($activeLowongan > 0 ? 'success' : 'gray'),

            Stat::make('Total Mahasiswa', User::where('role', 'user')->count())
                ->description("{$verifiedUsers} Mahasiswa Terverifikasi")
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }

    private function getTrendData($model): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = $model::whereDate('created_at', Carbon::today()->subDays($i))->count();
        }
        return $data;
    }
}