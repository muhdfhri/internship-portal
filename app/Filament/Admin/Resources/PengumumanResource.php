<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PengumumanResource\Pages;
use App\Models\Pengumuman;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PengumumanResource extends Resource
{
    protected static ?string $model = Pengumuman::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Pengumuman (Marquee)';
    protected static ?string $navigationGroup = 'Pengumuman';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Pengumuman';
    protected static ?string $pluralModelLabel = 'Daftar Pengumuman';
    protected static ?string $slug = 'pengumuman';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('is_aktif', true)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::where('is_aktif', true)->count();
        return $count > 0 ? 'success' : 'gray';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Pengumuman')
                ->icon('heroicon-o-megaphone')
                ->description('Pengumuman yang aktif akan ditampilkan di marquee halaman utama.')
                ->schema([
                    Forms\Components\TextInput::make('judul')
                        ->label('Judul / Teks Marquee')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Contoh: PENDAFTARAN MAGANG DIBUKA')
                        ->helperText('Teks ini akan tampil di marquee pada halaman beranda.')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('isi')
                        ->label('Keterangan (Opsional)')
                        ->rows(3)
                        ->placeholder('Keterangan tambahan pengumuman ini...')
                        ->helperText('Hanya untuk catatan internal admin, tidak ditampilkan di marquee.')
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->helperText('Angka lebih kecil = tampil lebih awal. Angka sama akan diurutkan berdasarkan waktu dibuat.'),

                    Forms\Components\Toggle::make('is_aktif')
                        ->label('Aktifkan Pengumuman')
                        ->helperText('Jika aktif, teks ini akan tampil di marquee halaman beranda.')
                        ->default(true)
                        ->inline(false),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('urutan')
                    ->label('#')
                    ->sortable()
                    ->width(50),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Teks Marquee')
                    ->searchable()
                    ->limit(60)
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('isi')
                    ->label('Keterangan')
                    ->limit(40)
                    ->color('gray')
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_aktif')
                    ->label('Aktif')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_aktif')
                    ->label('Status')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif')
                    ->placeholder('Semua'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->label('Edit Pengumuman')->icon('heroicon-o-pencil-square'),
                    Tables\Actions\DeleteAction::make()->label('Hapus Pengumuman')->icon('heroicon-o-trash'),
                ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->color('gray')
                ->tooltip('Menu Aksi')
                ->iconButton()
            ])
            ->actionsColumnLabel('Aksi')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Aktifkan Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn($records) => $records->each->update(['is_aktif' => true]))
                        ->requiresConfirmation()
                        ->modalHeading('Aktifkan Pengumuman?'),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Nonaktifkan Terpilih')
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->action(fn($records) => $records->each->update(['is_aktif' => false]))
                        ->requiresConfirmation()
                        ->modalHeading('Nonaktifkan Pengumuman?'),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Pengumuman')
            ->emptyStateDescription('Tambahkan teks pengumuman yang akan ditampilkan di marquee halaman beranda.')
            ->emptyStateIcon('heroicon-o-megaphone');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengumuman::route('/'),
            'create' => Pages\CreatePengumuman::route('/create'),
            'edit' => Pages\EditPengumuman::route('/{record}/edit'),
        ];
    }
}
