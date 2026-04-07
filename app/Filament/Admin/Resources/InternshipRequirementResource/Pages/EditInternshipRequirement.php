<?php

namespace App\Filament\Admin\Resources\InternshipRequirementResource\Pages;

use App\Filament\Admin\Resources\InternshipRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInternshipRequirement extends EditRecord
{
    protected static string $resource = InternshipRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\Action::make('toggle_active')
                ->label(fn() => $this->record->is_active ? 'Nonaktifkan' : 'Aktifkan')
                ->icon(fn() => $this->record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                ->color(fn() => $this->record->is_active ? 'danger' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn() => $this->record->is_active ? 'Nonaktifkan Program Magang' : 'Aktifkan Program Magang')
                ->modalDescription(fn() => $this->record->is_active
                    ? 'Apakah Anda yakin ingin menonaktifkan program magang ini?'
                    : 'Apakah Anda yakin ingin mengaktifkan program magang ini?')
                ->action(function () {
                    $this->record->update(['is_active' => !$this->record->is_active]);
                    $status = $this->record->is_active ? 'diaktifkan' : 'dinonaktifkan';
                    $posisi = $this->record->posisi ?? 'Program Magang';
                    $this->notify('success', "{$posisi} telah {$status}");
                }),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        $posisi = $this->record->posisi ?? 'Program Magang';
        return "{$posisi} telah berhasil diperbarui";
    }
}