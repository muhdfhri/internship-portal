<?php

namespace App\Filament\Admin\Resources\PengajuanMagangResource\Pages;

use App\Filament\Admin\Resources\PengajuanMagangResource;
use App\Models\PengajuanMagang;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPengajuanMagangs extends ListRecords
{
    protected static string $resource = PengajuanMagangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Pengajuan')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua Pengajuan')
                ->icon('heroicon-o-academic-cap')
                ->badge(PengajuanMagang::count()),

            'pending' => Tab::make('Menunggu Verifikasi')
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending'))
                ->badge(PengajuanMagang::where('status', 'pending')->count())
                ->badgeColor('warning'),

            'disetujui' => Tab::make('Disetujui')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'disetujui'))
                ->badge(PengajuanMagang::where('status', 'disetujui')->count())
                ->badgeColor('success'),

            'ditolak' => Tab::make('Ditolak')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'ditolak'))
                ->badge(PengajuanMagang::where('status', 'ditolak')->count())
                ->badgeColor('danger'),
        ];
    }
}