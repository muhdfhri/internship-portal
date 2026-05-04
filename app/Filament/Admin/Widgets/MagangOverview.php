<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use App\Models\Pengumuman;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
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

        return [
            Stat::make('Pengajuan Mandiri', PengajuanMagang::count())
                ->description('Pendaftar mandiri via website')
                ->descriptionIcon('heroicon-m-document-text')
                ->chart($pengajuanTrend)
                ->color('primary')
                ->extraAttributes([
                    'class' => 'cursor-pointer hover:scale-105 transition-transform duration-300',
                ]),

            Stat::make('Pendaftaran Program', PendaftaranMagang::count())
                ->description('Pendaftar dari lowongan aktif')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart($pendaftaranTrend)
                ->color('success'),

            Stat::make('Total Pengumuman', Pengumuman::count())
                ->description('Teks marquee yang terdaftar')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'),

            Stat::make('Total Mahasiswa', User::where('role', 'user')->count())
                ->description('User aktif di sistem')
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