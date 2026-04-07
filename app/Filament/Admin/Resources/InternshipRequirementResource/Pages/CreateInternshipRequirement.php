<?php

namespace App\Filament\Admin\Resources\InternshipRequirementResource\Pages;

use App\Filament\Admin\Resources\InternshipRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInternshipRequirement extends CreateRecord
{
    protected static string $resource = InternshipRequirementResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        $posisi = $this->record->posisi ?? 'Program Magang';
        return "{$posisi} telah berhasil ditambahkan";
    }
}