<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class MagangChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Tren & Analytics Magang';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    public ?string $chartType = 'line';
    public ?string $filter = 'last_6_months';

    protected static string $view = 'filament.admin.widgets.interactive-chart-widget';

    public function getColumnSpan(): int|string|array
    {
        return 'full';
    }

    public function getType(): string
    {
        return match ($this->chartType) {
            'bar' => 'bar',
            'pie', 'doughnut' => 'doughnut',
            default => 'line',
        };
    }

    protected function getFilters(): ?array
    {
        return [
            'last_6_months' => '6 Bulan Terakhir',
            'this_year' => 'Tahun Ini (' . date('Y') . ')',
            'last_12_months' => '12 Bulan Terakhir',
            'this_month' => 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')',
        ];
    }

    protected function getOptions(): array
    {
        if ($this->chartType === 'pie' || $this->chartType === 'doughnut') {
            return [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                    ],
                ],
                'scales' => (object) [],
            ];
        }

        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter;

        if ($activeFilter === 'this_year') {
            $periods = collect(range(1, 12))->map(fn($m) => Carbon::create(date('Y'), $m, 1));
            $labelFormat = 'M Y';
        } elseif ($activeFilter === 'last_12_months') {
            $periods = collect(range(11, 0))->map(fn($i) => Carbon::today()->subMonths($i)->firstOfMonth());
            $labelFormat = 'M Y';
        } elseif ($activeFilter === 'this_month') {
            $daysInMonth = Carbon::now()->daysInMonth;
            $periods = collect(range(1, $daysInMonth))->map(fn($d) => Carbon::now()->day($d));
            $labelFormat = 'd M';
        } else { // last_6_months
            $periods = collect(range(5, 0))->map(fn($i) => Carbon::today()->subMonths($i)->firstOfMonth());
            $labelFormat = 'M Y';
        }

        // Jika tipe grafik adalah Pie / Doughnut Chart
        if ($this->chartType === 'pie' || $this->chartType === 'doughnut') {
            $pendaftaranQuery = PendaftaranMagang::query();
            $pengajuanQuery = PengajuanMagang::query();

            if ($activeFilter === 'this_year') {
                $pendaftaranQuery->whereYear('created_at', date('Y'));
                $pengajuanQuery->whereYear('created_at', date('Y'));
            } elseif ($activeFilter === 'last_12_months') {
                $pendaftaranQuery->whereDate('created_at', '>=', Carbon::now()->subMonths(12));
                $pengajuanQuery->whereDate('created_at', '>=', Carbon::now()->subMonths(12));
            } elseif ($activeFilter === 'this_month') {
                $pendaftaranQuery->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
                $pengajuanQuery->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
            } else { // last_6_months
                $pendaftaranQuery->whereDate('created_at', '>=', Carbon::now()->subMonths(6));
                $pengajuanQuery->whereDate('created_at', '>=', Carbon::now()->subMonths(6));
            }

            $diterima = (clone $pendaftaranQuery)->whereIn('status', ['diterima', 'disetujui'])->count()
                + (clone $pengajuanQuery)->whereIn('status', ['disetujui', 'diterima'])->count();

            $pending = (clone $pendaftaranQuery)->where('status', 'pending')->count()
                + (clone $pengajuanQuery)->where('status', 'pending')->count();

            $ditolak = (clone $pendaftaranQuery)->where('status', 'ditolak')->count()
                + (clone $pengajuanQuery)->where('status', 'ditolak')->count();

            return [
                'datasets' => [
                    [
                        'label' => 'Jumlah Status',
                        'data' => [$diterima, $pending, $ditolak],
                        'backgroundColor' => ['#10B981', '#F59E0B', '#EF4444'],
                        'borderWidth' => 2,
                        'hoverOffset' => 6,
                    ],
                ],
                'labels' => [
                    'Disetujui / Diterima (' . $diterima . ')',
                    'Menunggu Verifikasi (' . $pending . ')',
                    'Ditolak (' . $ditolak . ')',
                ],
            ];
        }

        // Tipe Line atau Bar Chart
        $pendaftaranData = $periods->map(function ($date) use ($activeFilter) {
            if ($activeFilter === 'this_month') {
                return PendaftaranMagang::whereDate('created_at', $date->toDateString())->count();
            }
            return PendaftaranMagang::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        });

        $pengajuanData = $periods->map(function ($date) use ($activeFilter) {
            if ($activeFilter === 'this_month') {
                return PengajuanMagang::whereDate('created_at', $date->toDateString())->count();
            }
            return PengajuanMagang::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        });

        $isBar = $this->chartType === 'bar';

        return [
            'datasets' => [
                [
                    'label' => 'Pendaftaran Program',
                    'data' => $pendaftaranData->toArray(),
                    'borderColor' => '#10B981',
                    'backgroundColor' => $isBar ? '#10B981' : 'rgba(16, 185, 129, 0.15)',
                    'borderRadius' => $isBar ? 6 : 0,
                    'fill' => !$isBar,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Pengajuan Mandiri',
                    'data' => $pengajuanData->toArray(),
                    'borderColor' => '#03305C',
                    'backgroundColor' => $isBar ? '#03305C' : 'rgba(3, 48, 92, 0.15)',
                    'borderRadius' => $isBar ? 6 : 0,
                    'fill' => !$isBar,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $periods->map(fn($date) => $date->translatedFormat($labelFormat))->toArray(),
        ];
    }
}
