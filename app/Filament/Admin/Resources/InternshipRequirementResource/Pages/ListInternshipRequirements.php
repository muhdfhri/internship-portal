<?php

namespace App\Filament\Admin\Resources\InternshipRequirementResource\Pages;

use App\Filament\Admin\Resources\InternshipRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListInternshipRequirements extends ListRecords
{
    protected static string $resource = InternshipRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Program Magang')
                ->icon('heroicon-o-plus'),
        ];
    }

    // Perbaikan: Ubah dari protected menjadi public
    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge($this->getModel()::count()),
            'aktif' => Tab::make('Aktif')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', true))
                ->badge($this->getModel()::where('is_active', true)->count()),
            'tidak_aktif' => Tab::make('Tidak Aktif')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', false))
                ->badge($this->getModel()::where('is_active', false)->count()),
            'berlaku' => Tab::make('Masih Berlaku')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', true)->where('deadline', '>=', now()))
                ->badge($this->getModel()::where('is_active', true)->where('deadline', '>=', now())->count()),
        ];
    }
}