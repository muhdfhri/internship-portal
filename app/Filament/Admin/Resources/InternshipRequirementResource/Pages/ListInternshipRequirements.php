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

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua Program')
                ->icon('heroicon-o-academic-cap')
                ->badge($this->getModel()::count())
                ->badgeColor('gray'),
            'aktif' => Tab::make('Program Aktif')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', true))
                ->badge($this->getModel()::where('is_active', true)->count())
                ->badgeColor('success'),
            'tidak_aktif' => Tab::make('Nonaktif')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', false))
                ->badge($this->getModel()::where('is_active', false)->count())
                ->badgeColor('danger'),
            'berlaku' => Tab::make('Masih Buka')
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_active', true)->where('deadline', '>=', now()))
                ->badge($this->getModel()::where('is_active', true)->where('deadline', '>=', now())->count())
                ->badgeColor('info'),
        ];
    }
}