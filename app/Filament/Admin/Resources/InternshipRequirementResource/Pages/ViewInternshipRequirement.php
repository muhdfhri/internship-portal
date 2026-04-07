<?php

namespace App\Filament\Admin\Resources\InternshipRequirementResource\Pages;

use App\Filament\Admin\Resources\InternshipRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;

class ViewInternshipRequirement extends ViewRecord
{
    protected static string $resource = InternshipRequirementResource::class;

    public function notify(string $type, string $message): void
    {
        Notification::make()
                    ->title($message)
            ->{$type}()
                ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),

            Actions\Action::make('toggleActive')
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

                    // Refresh the page to show updated status
                    $this->redirect(request()->url());
                }),
        ];
    }
}