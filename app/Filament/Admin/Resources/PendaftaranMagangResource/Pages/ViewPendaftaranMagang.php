<?php

namespace App\Filament\Admin\Resources\PendaftaranMagangResource\Pages;

use App\Filament\Admin\Resources\PendaftaranMagangResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\HtmlString;
use Carbon\Carbon;

class ViewPendaftaranMagang extends ViewRecord
{
    protected static string $resource = PendaftaranMagangResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                // Header dengan Status
                Infolists\Components\Section::make('Status Pendaftaran')
                    ->icon('heroicon-o-check-circle')
                    ->collapsible(false)
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->label('Status Saat Ini')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'diterima' => 'success',
                                        'ditolak' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'pending' => '⏳ Menunggu Verifikasi',
                                        'diterima' => '✅ Diterima',
                                        'ditolak' => '❌ Ditolak',
                                        default => $state,
                                    })
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Tanggal Pendaftaran')
                                    ->dateTime('d M Y, H:i')
                                    ->icon('heroicon-m-calendar'),

                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Terakhir Diperbarui')
                                    ->dateTime('d M Y, H:i')
                                    ->icon('heroicon-m-arrow-path'),
                            ]),

                        Infolists\Components\TextEntry::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->visible(fn($record) => $record->status === 'ditolak' && $record->alasan_penolakan)
                            ->color('danger')
                            ->columnSpanFull(),
                    ]),

                // Informasi Pendaftar
                Infolists\Components\Section::make('Informasi Pendaftar')
                    ->icon('heroicon-o-user-circle')
                    ->description('Data diri pendaftar magang')
                    ->collapsible()
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\Group::make()
                                    ->schema([
                                        Infolists\Components\TextEntry::make('user.name')
                                            ->label('Nama Lengkap')
                                            ->icon('heroicon-m-user')
                                            ->weight('bold')
                                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                                        Infolists\Components\TextEntry::make('user.email')
                                            ->label('Alamat Email')
                                            ->icon('heroicon-m-envelope')
                                            ->copyable()
                                            ->url(fn($record) => "mailto:{$record->user->email}"),
                                    ]),

                                Infolists\Components\Group::make()
                                    ->schema([
                                        Infolists\Components\TextEntry::make('asal_kampus')
                                            ->label('Asal Kampus / Institusi')
                                            ->icon('heroicon-m-academic-cap'),

                                        Infolists\Components\TextEntry::make('jurusan')
                                            ->label('Jurusan / Program Studi')
                                            ->icon('heroicon-m-book-open'),
                                    ]),
                            ]),
                    ]),

                // Informasi Magang
                Infolists\Components\Section::make('Informasi Magang')
                    ->icon('heroicon-o-briefcase')
                    ->description('Detail jadwal dan durasi magang')
                    ->collapsible()
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('tanggal_mulai')
                                    ->label('Tanggal Mulai')
                                    ->date('d F Y')
                                    ->icon('heroicon-m-calendar-days')
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('tanggal_selesai')
                                    ->label('Tanggal Selesai')
                                    ->date('d F Y')
                                    ->icon('heroicon-m-calendar-days')
                                    ->color('danger'),

                                Infolists\Components\TextEntry::make('durasi')
                                    ->label('Durasi Magang')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->tanggal_mulai || !$record->tanggal_selesai) {
                                            return '-';
                                        }
                                        $days = Carbon::parse($record->tanggal_mulai)->diffInDays(Carbon::parse($record->tanggal_selesai)) + 1;
                                        $weeks = ceil($days / 7);
                                        $months = ceil($days / 30);
                                        return new HtmlString("
                                            <div class='flex flex-col'>
                                                <span class='text-lg font-semibold text-primary-600'>{$days} hari</span>
                                                <span class='text-xs text-gray-500'>({$weeks} minggu / {$months} bulan)</span>
                                            </div>
                                        ");
                                    })
                                    ->icon('heroicon-m-clock'),
                            ]),
                    ]),

                // Informasi Periode Magang
                Infolists\Components\Section::make('Informasi Periode Magang')
                    ->icon('heroicon-o-calendar')
                    ->description('Periode magang yang terkait dengan pendaftaran ini')
                    ->collapsible()
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('periode_info')
                                    ->label('Periode')
                                    ->getStateUsing(function ($record) {
                                        $periode = \App\Models\InternshipRequirement::where('deadline', '>=', $record->created_at)
                                            ->where('created_at', '<=', $record->created_at)
                                            ->orderBy('deadline', 'asc')
                                            ->first();

                                        if (!$periode) {
                                            return new HtmlString('<span class="text-danger-500">Tidak dapat menentukan periode</span>');
                                        }

                                        $statusIcon = $periode->isCurrentlyActive() ? '🟢' : '🔴';
                                        $statusText = $periode->isCurrentlyActive()
                                            ? '<span class="text-success-500">Aktif</span>'
                                            : '<span class="text-danger-500">Tidak Aktif</span>';

                                        return new HtmlString("
                                            <div class='space-y-1'>
                                                <div><strong>{$periode->period}</strong> {$statusIcon} {$statusText}</div>
                                                <div class='text-sm text-gray-500'>Deadline: " . $periode->deadline->format('d F Y') . "</div>
                                            </div>
                                        ");
                                    }),

                                Infolists\Components\TextEntry::make('kuota_periode')
                                    ->label('Kuota Pendaftaran')
                                    ->getStateUsing(function ($record) {
                                        $periode = \App\Models\InternshipRequirement::where('deadline', '>=', $record->created_at)
                                            ->where('created_at', '<=', $record->created_at)
                                            ->orderBy('deadline', 'asc')
                                            ->first();

                                        if (!$periode)
                                            return '-';

                                        $acceptedCount = \App\Models\PendaftaranMagang::where('status', 'diterima')
                                            ->where('created_at', '>=', $periode->created_at)
                                            ->where('created_at', '<=', $periode->deadline)
                                            ->count();

                                        $percentage = $periode->quota > 0 ? round(($acceptedCount / $periode->quota) * 100) : 0;
                                        $color = $acceptedCount >= $periode->quota ? 'danger' : ($percentage > 80 ? 'warning' : 'success');

                                        return new HtmlString("
                                            <div class='space-y-2'>
                                                <div class='flex items-center gap-2'>
                                                    <span class='font-medium'>{$acceptedCount} / {$periode->quota} pendaftar</span>
                                                    <span class='text-{$color}-500'>({$percentage}%)</span>
                                                </div>
                                                <div class='w-full bg-gray-200 rounded-full h-2'>
                                                    <div class='bg-{$color}-500 h-2 rounded-full' style='width: {$percentage}%'></div>
                                                </div>
                                            </div>
                                        ");
                                    }),
                            ]),
                    ]),

                // Dokumen Pendaftaran
                Infolists\Components\Section::make('Dokumen Pendaftaran')
                    ->icon('heroicon-o-document-text')
                    ->description('Dokumen yang diunggah oleh pendaftar')
                    ->collapsible()
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('surat_pengantar')
                                    ->label('📄 Surat Pengantar')
                                    ->formatStateUsing(function ($state, $record) {
                                        if (!$record->surat_pengantar) {
                                            return '<span class="text-gray-400">Tidak ada file</span>';
                                        }
                                        $url = asset('storage/' . $record->surat_pengantar);
                                        return new HtmlString("
                                            <div class='flex items-center gap-2'>
                                                <span class='text-success-600'>✓ Terupload</span>
                                                <a href='{$url}' target='_blank' class='text-primary-500 hover:underline text-sm'>Lihat Dokumen</a>
                                            </div>
                                        ");
                                    })
                                    ->html(),

                                Infolists\Components\TextEntry::make('cv')
                                    ->label('📄 CV')
                                    ->formatStateUsing(function ($state, $record) {
                                        if (!$record->cv) {
                                            return '<span class="text-gray-400">Tidak ada file</span>';
                                        }
                                        $url = asset('storage/' . $record->cv);
                                        return new HtmlString("
                                            <div class='flex items-center gap-2'>
                                                <span class='text-success-600'>✓ Terupload</span>
                                                <a href='{$url}' target='_blank' class='text-primary-500 hover:underline text-sm'>Lihat Dokumen</a>
                                            </div>
                                        ");
                                    })
                                    ->html(),

                                Infolists\Components\TextEntry::make('transkrip_nilai')
                                    ->label('📄 Transkrip Nilai')
                                    ->formatStateUsing(function ($state, $record) {
                                        if (!$record->transkrip_nilai) {
                                            return '<span class="text-gray-400">Tidak ada file</span>';
                                        }
                                        $url = asset('storage/' . $record->transkrip_nilai);
                                        return new HtmlString("
                                            <div class='flex items-center gap-2'>
                                                <span class='text-success-600'>✓ Terupload</span>
                                                <a href='{$url}' target='_blank' class='text-primary-500 hover:underline text-sm'>Lihat Dokumen</a>
                                            </div>
                                        ");
                                    })
                                    ->html(),
                            ]),
                    ]),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // Tombol Edit
            Actions\EditAction::make()
                ->label('Edit Pendaftaran')
                ->icon('heroicon-o-pencil')
                ->color('warning'),

            // Tombol Hapus
            Actions\DeleteAction::make()
                ->label('Hapus Pendaftaran')
                ->icon('heroicon-o-trash')
                ->color('danger'),

            // Tombol Terima (hanya untuk pending)
            Actions\Action::make('terima')
                ->label('Terima Pendaftaran')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn($record) => $record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Terima Pendaftaran')
                ->modalDescription('Apakah Anda yakin ingin menerima pendaftaran magang ini?')
                ->modalSubmitActionLabel('Ya, Terima')
                ->action(function () {
                    $this->record->update(['status' => 'diterima']);

                    Notification::make()
                        ->success()
                        ->title('Pendaftaran diterima')
                        ->body('Status pendaftaran telah diubah menjadi Diterima.')
                        ->send();
                }),

            // Tombol Tolak (hanya untuk pending)
            Actions\Action::make('tolak')
                ->label('Tolak Pendaftaran')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn($record) => $record->status === 'pending')
                ->requiresConfirmation()
                ->form([
                    \Filament\Forms\Components\Textarea::make('alasan_penolakan')
                        ->label('Alasan Penolakan')
                        ->required()
                        ->rows(3)
                        ->placeholder('Masukkan alasan penolakan...'),
                ])
                ->modalHeading('Tolak Pendaftaran')
                ->modalSubmitActionLabel('Ya, Tolak')
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'ditolak',
                        'alasan_penolakan' => $data['alasan_penolakan'],
                    ]);

                    Notification::make()
                        ->warning()
                        ->title('Pendaftaran ditolak')
                        ->body('Status pendaftaran telah diubah menjadi Ditolak.')
                        ->send();
                }),

            // Tombol Cetak Detail
            Actions\Action::make('printDetail')
                ->label('Cetak Detail')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->openUrlInNewTab()
                ->url(fn($record) => route('pendaftaran.print', $record)),
        ];
    }
}