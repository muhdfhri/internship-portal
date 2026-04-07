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

                Forms\Components\Section::make('Dokumen Pendukung')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\FileUpload::make('surat_pengantar')
                            ->label('Surat Pengantar')
                            ->directory('pengajuan/surat')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->required()
                            ->helperText('Upload surat pengantar dari kampus/institusi (PDF, maks. 5MB)'),
                        Forms\Components\FileUpload::make('cv')
                            ->label('CV / Portofolio')
                            ->directory('pengajuan/cv')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->helperText('Upload CV atau portofolio (PDF, maks. 5MB) - Opsional'),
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
                            ->helperText('Otomatis terisi saat menyetujui'),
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
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('asal_kampus')
                    ->label('Asal Kampus')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->limit(25)
                    ->toggleable(),
                // Hapus kolom anggota_count karena tidak ada relasi anggota
                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_selesai')
                    ->label('Tanggal Selesai')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('durasi')
                    ->label('Durasi')
                    ->getStateUsing(fn($record) => $record->durasi . ' hari')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'disetujui',
                        'danger' => 'ditolak',
                    ])
                    ->formatStateUsing(fn($state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'disetujui' => '✓ Disetujui',
                        'ditolak' => '✗ Ditolak',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'pending' => 'Menunggu',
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
                Tables\Actions\ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye'),
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('approve')
                        ->label('Setujui Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn($records) => $records->each->update(['status' => 'disetujui', 'disetujui_pada' => now()]))
                        ->requiresConfirmation()
                        ->modalHeading('Setujui Pengajuan'),
                    Tables\Actions\BulkAction::make('reject')
                        ->label('Tolak Terpilih')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn($records) => $records->each->update(['status' => 'ditolak']))
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Pengajuan'),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Pengajuan Magang')
            ->emptyStateDescription('Pengajuan magang dari mahasiswa akan muncul di sini.')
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