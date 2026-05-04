<?php

namespace App\Filament\Admin\Resources\PengajuanMagangResource\Pages;

use App\Filament\Admin\Resources\PengajuanMagangResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengajuanMagangStatusMail;
use Filament\Notifications\Notification;

class EditPengajuanMagang extends EditRecord
{
    protected static string $resource = PengajuanMagangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}