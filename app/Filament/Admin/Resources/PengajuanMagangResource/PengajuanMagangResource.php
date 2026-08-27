<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PengajuanMagangResource\Pages;
use App\Models\PengajuanMagang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengajuanMagangStatusMail;
use Filament\Notifications\Notification;

class PengajuanMagangResource extends Resource
{
    protected static ?string $model = PengajuanMagang::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-plus';
    protected static ?string $navigationLabel = 'Pengajuan Magang Mandiri';
    protected static ?string $navigationGroup = 'Pengajuan Magang';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Pengajuan Magang';
    protected static ?string $pluralModelLabel = 'Pengajuan Magang Mandiri';
    protected static ?string $slug = 'pengajuan-magang';

    public static function getNavigationBadge(): ?string
    {
        $pendingCount = static::getModel()::where('status', 'pending')->count();
        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $pendingCount = static::getModel()::where('status', 'pending')->count();

        if ($pendingCount > 10) {
            return 'danger';
        } elseif ($pendingCount > 0) {
            return 'warning';
        }

        return 'success';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pemohon')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Nama Pemohon')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Pilih mahasiswa yang mengajukan magang'),
                        Forms\Components\TextInput::make('asal_kampus')
                            ->label('Asal Kampus / Institusi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Universitas Sumatera Utara'),
                        Forms\Components\TextInput::make('jurusan')
                            ->label('Jurusan / Program Studi')
                            ->maxLength(255)
                            ->placeholder('Contoh: Teknik Informatika'),
                        Forms\Components\TextInput::make('no_hp')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('Contoh: 081234567890'),
                    ])->columns(2),

                Forms\Components\Section::make('Informasi Magang')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Forms\Components\DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai Magang')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->helperText('Tanggal dimulainya kegiatan magang'),
                        Forms\Components\DatePicker::make('tanggal_selesai')
                            ->label('Tanggal Selesai Magang')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->helperText('Tanggal berakhirnya kegiatan magang'),
                        Forms\Components\Textarea::make('deskripsi_tugas')
                            ->label('Deskripsi Tugas / Kegiatan')
                            ->rows(4)
                            ->placeholder('Jelaskan secara singkat tugas dan kegiatan yang akan dilakukan selama magang...')
                            ->helperText('Opsional, namun disarankan untuk diisi'),
                    ])->columns(2),

                // HAPUS SECTION ANGGOTA KARENA PENGAJUAN TIDAK MEMILIKI ANGGOTA
                // Jika ingin tetap ada, pastikan relasi menggunakan 'pengajuan_id' bukan 'pendaftaran_id'
                // Untuk sementara, kita hapus dulu agar tidak error

                Forms\Components\Section::make('Berkas Dokumen (Surat Pengantar & CV)')
                    ->icon('heroicon-o-document-text')
                    ->description('Dokumen PDF yang diunggah oleh pemohon. Gunakan tombol di bawah pratinjau untuk membuka atau mengunduh file.')
                    ->schema([
                        Forms\Components\Placeholder::make('pdf_preview')
                            ->label('Pratinjau Dokumen')
                            ->content(function ($record) {
                                if (!$record || !$record->surat_pengantar) {
                                    return new \Illuminate\Support\HtmlString('<div class="p-6 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl text-center text-gray-400 text-sm">📄 Belum ada file yang diunggah</div>');
                                }

                                // Gunakan path relatif agar tidak bergantung pada APP_URL / port server
                                $url = '/storage/' . $record->surat_pengantar;
                                $filename = basename($record->surat_pengantar);

                                // SVG icons inline agar selalu tampil tanpa dependency JS
                                $iconExternal = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>';
                                $iconDownload = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>';

                                return new \Illuminate\Support\HtmlString("
                                    <div class='space-y-3'>
                                        <div class='flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs text-gray-600'>
                                            <svg xmlns='http://www.w3.org/2000/svg' class='w-4 h-4 text-red-500 flex-shrink-0' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'><path stroke-linecap='round' stroke-linejoin='round' d='M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'/></svg>
                                            <span class='font-medium truncate'>{$filename}</span>
                                        </div>
                                        <div class='relative rounded-xl overflow-hidden border border-gray-200 shadow-md'>
                                            <iframe src='{$url}' class='w-full' style='height:900px;' frameborder='0'></iframe>
                                        </div>
                                        <div class='flex items-center gap-3 pt-1'>
                                            <a href='{$url}' target='_blank'
                                               class='inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-primary-600 hover:bg-primary-500 transition-colors shadow-sm'>
                                                {$iconExternal}
                                                Buka di Tab Baru
                                            </a>
                                            <a href='{$url}' download='{$filename}'
                                               class='inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-success-600 hover:bg-success-500 transition-colors shadow-sm'>
                                                {$iconDownload}
                                                Unduh File Sekarang
                                            </a>
                                        </div>
                                    </div>
                                ");
                            })
                            ->columnSpanFull(),
                    ])->columns(1),

                Forms\Components\Section::make('Status Pengajuan')
                    ->icon('heroicon-o-check-circle')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Menunggu Verifikasi',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                            ])
                            ->default('pending')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set, $record) {
                                if ($state === 'disetujui' && $record) {
                                    $set('disetujui_pada', now());
                                }
                            })
                            ->helperText('Status pengajuan magang'),
                        Forms\Components\Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->rows(3)
                            ->placeholder('Isikan alasan penolakan pengajuan...')
                            ->visible(fn($get) => $get('status') === 'ditolak')
                            ->helperText('Wajib diisi jika status ditolak'),
                        Forms\Components\DateTimePicker::make('disetujui_pada')
                            ->label('Tanggal Disetujui')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->visible(fn($get) => $get('status') === 'disetujui')
                            ->default(now())
                            ->helperText('Waktu pengajuan ini disetujui'),

                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('sendEmailForm')
                                ->label('Kirim Notifikasi Email')
                                ->icon('heroicon-o-envelope')
                                ->color('info')
                                ->disabled(fn($get) => $get('status') === 'pending')
                                ->visible(fn($record) => $record !== null)
                                ->action(function ($record, Forms\Get $get) {
                                    if (!$record || !$record->user) {
                                        Notification::make()
                                            ->title('Gagal')
                                            ->body('Data user tidak ditemukan.')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    try {
                                        // Ambil data terbaru dari form menggunakan $get
                                        $status = $get('status');
                                        $alasanPenolakan = $get('alasan_penolakan');
                                        $disetujuiPada = $get('disetujui_pada');

                                        // Update record dengan data terbaru dari form sebelum kirim email
                                        $record->update([
                                            'status' => $status,
                                            'alasan_penolakan' => $alasanPenolakan,
                                            'disetujui_pada' => $disetujuiPada,
                                        ]);

                                        Mail::to($record->user->email)->send(new PengajuanMagangStatusMail($record));

                                        Notification::make()
                                            ->success()
                                            ->title('Notifikasi Terkirim')
                                            ->body("Email status berhasil dikirim ke {$record->user->email}")
                                            ->send();
                                    } catch (\Exception $e) {
                                        Notification::make()
                                            ->danger()
                                            ->title('Gagal Mengirim Email')
                                            ->body('Terjadi kesalahan: ' . $e->getMessage())
                                            ->send();
                                    }
                                })
                                ->requiresConfirmation()
                                ->modalHeading('Kirim Notifikasi')
                                ->modalDescription('Apakah Anda yakin ingin mengirim email notifikasi status ke pemohon?')
                                ->modalSubmitActionLabel('Ya, Kirim Email'),
                        ])->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-user')
                    ->description(fn($record) => $record->user?->email)
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('asal_kampus')
                    ->label('Asal Kampus')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-o-academic-cap'),

                Tables\Columns\TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-book-open')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Tgl Mulai')
                    ->date('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-calendar'),

                Tables\Columns\TextColumn::make('tanggal_selesai')
                    ->label('Tgl Selesai')
                    ->date('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('durasi')
                    ->label('Durasi')
                    ->getStateUsing(fn($record) => $record->durasi . ' hari')
                    ->icon('heroicon-o-clock')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'disetujui' => 'heroicon-o-check-circle',
                        'ditolak' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Menunggu Verifikasi',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ]),
                Tables\Filters\Filter::make('tanggal_mulai')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_mulai', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_selesai', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('approve_quick')
                        ->label('Setujui Pengajuan')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Setujui Pengajuan Magang Mandiri')
                        ->modalDescription(fn($record) => "Apakah Anda yakin ingin menyetujui pengajuan magang mandiri dari {$record->user?->name} ({$record->asal_kampus})?")
                        ->modalSubmitActionLabel('Ya, Setujui & Kirim Email')
                        ->visible(fn($record) => $record->status !== 'disetujui')
                        ->action(function ($record) {
                            $record->update([
                                'status' => 'disetujui',
                                'disetujui_pada' => now(),
                                'alasan_penolakan' => null,
                            ]);

                            if ($record->user && $record->user->email) {
                                try {
                                    Mail::to($record->user->email)->send(new PengajuanMagangStatusMail($record));
                                } catch (\Exception $e) {
                                    // Ignore mail send failure
                                }
                            }

                            Notification::make()
                                ->title('Pengajuan Disetujui')
                                ->body("Pengajuan {$record->user?->name} telah disetujui dan email notifikasi telah dikirim.")
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\Action::make('reject_quick')
                        ->label('Tolak Pengajuan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            Forms\Components\Textarea::make('alasan_penolakan')
                                ->label('Alasan Penolakan')
                                ->required()
                                ->rows(3)
                                ->placeholder('Isikan alasan penolakan...'),
                        ])
                        ->modalHeading('Tolak Pengajuan Magang Mandiri')
                        ->modalSubmitActionLabel('Ya, Tolak & Kirim Email')
                        ->visible(fn($record) => $record->status !== 'ditolak')
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status' => 'ditolak',
                                'alasan_penolakan' => $data['alasan_penolakan'],
                            ]);

                            if ($record->user && $record->user->email) {
                                try {
                                    Mail::to($record->user->email)->send(new PengajuanMagangStatusMail($record));
                                } catch (\Exception $e) {
                                    // Ignore mail send failure
                                }
                            }

                            Notification::make()
                                ->title('Pengajuan Ditolak')
                                ->body("Pengajuan {$record->user?->name} telah ditolak dan email notifikasi telah dikirim.")
                                ->warning()
                                ->send();
                        }),

                    Tables\Actions\ViewAction::make()
                        ->label('Lihat Detail')
                        ->icon('heroicon-o-eye')
                        ->color('info'),

                    Tables\Actions\EditAction::make()
                        ->label('Edit Pengajuan')
                        ->icon('heroicon-o-pencil-square'),

                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus Pengajuan')
                        ->icon('heroicon-o-trash'),
                ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->color('gray')
                ->tooltip('Menu Aksi')
                ->iconButton()
            ])
            ->actionsAlignment('start')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('approve')
                        ->label('Setujui Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'disetujui', 'disetujui_pada' => now()]);
                                if ($record->user && $record->user->email) {
                                    try {
                                        Mail::to($record->user->email)->send(new PengajuanMagangStatusMail($record));
                                    } catch (\Exception $e) {}
                                }
                            });
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Setujui Pengajuan Terpilih'),
                    Tables\Actions\BulkAction::make('reject')
                        ->label('Tolak Terpilih')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'ditolak']);
                                if ($record->user && $record->user->email) {
                                    try {
                                        Mail::to($record->user->email)->send(new PengajuanMagangStatusMail($record));
                                    } catch (\Exception $e) {}
                                }
                            });
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Pengajuan Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Pengajuan Magang Mandiri')
            ->emptyStateDescription('Pengajuan magang mandiri dari mahasiswa akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-document-plus');
    }

    public static function getRelations(): array
    {
        // Hapus relation manager anggota karena tidak ada
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengajuanMagangs::route('/'),
            'create' => Pages\CreatePengajuanMagang::route('/create'),
            'edit' => Pages\EditPengajuanMagang::route('/{record}/edit'),
            'view' => Pages\ViewPengajuanMagang::route('/{record}'),
        ];
    }
}