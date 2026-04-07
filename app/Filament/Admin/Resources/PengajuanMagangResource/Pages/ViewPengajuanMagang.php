<?php

namespace App\Filament\Admin\Resources\PengajuanMagangResource\Pages;

use App\Filament\Admin\Resources\PengajuanMagangResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPengajuanMagang extends ViewRecord
{
    protected static string $resource = PengajuanMagangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}