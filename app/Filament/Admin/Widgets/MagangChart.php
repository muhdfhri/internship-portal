<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class MagangChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Aktivitas Magang (6 Bulan Terakhir)';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(function ($i) {
            return Carbon::today()->subMonths($i);
        });

        $pendaftaranData = $months->map(function ($date) {
            return PendaftaranMagang::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        });

        $pengajuanData = $months->map(function ($date) {
            return PengajuanMagang::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Pendaftaran Program',
                    'data' => $pendaftaranData->toArray(),
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Pengajuan Mandiri',
                    'data' => $pengajuanData->toArray(),
                    'borderColor' => '#03305C',
                    'backgroundColor' => 'rgba(3, 48, 92, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $months->map(fn($date) => $date->translatedFormat('M Y'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
