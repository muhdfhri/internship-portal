<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\InternshipRequirementResource\Pages;
use App\Models\InternshipRequirement;
use App\Models\PendaftaranMagang;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Support\Colors\Color;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Support\HtmlString;

class InternshipRequirementResource extends Resource
{
    protected static ?string $model = InternshipRequirement::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Lowongan Magang';
    protected static ?string $recordTitleAttribute = 'posisi';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Manajemen Magang';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::currentlyActive()->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::currentlyActive()->count();
        return $count > 0 ? 'success' : 'warning';
    }

    private static function hitungTotalPendaftar($periode)
    {
        if (!$periode || !$periode->exists) {
            return 0;
        }

        return PendaftaranMagang::whereIn('status', ['diterima', 'disetujui'])
            ->where('requirement_id', $periode->id)
            ->count();
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Section::make('Informasi Program')
                            ->description('Informasi dasar tentang program magang')
                            ->icon('heroicon-o-information-circle')
                            ->collapsible()
                            ->schema([
                                TextInput::make('posisi')
                                    ->label('Posisi')
                                    ->placeholder('Contoh: Staff Administrasi, IT Support, Desain Grafis')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Posisi yang dibutuhkan dalam program magang ini'),

                                TextInput::make('period')
                                    ->label('Periode')
                                    ->placeholder('Contoh: Januari - Juni 2025')
                                    ->required()
                                    ->maxLength(100),

                                DatePicker::make('deadline')
                                    ->label('Batas Waktu Pendaftaran')
                                    ->required()
                                    ->beforeOrEqual('tanggal_mulai')
                                    ->helperText('Tanggal terakhir pendaftaran (wajib sebelum/sama dengan tanggal mulai magang)')
                                    ->weekStartsOnSunday(),
                            ])
                            ->columns(2),

                        Section::make('Jadwal Magang')
                            ->icon('heroicon-o-calendar')
                            ->collapsible()
                            ->schema([
                                DatePicker::make('tanggal_mulai')
                                    ->label('Tanggal Mulai Magang')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('d/m/Y')
                                    ->helperText('Tanggal dimulainya kegiatan magang'),

                                DatePicker::make('tanggal_selesai')
                                    ->label('Tanggal Selesai Magang')
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('d/m/Y')
                                    ->afterOrEqual('tanggal_mulai')
                                    ->helperText('Tanggal berakhirnya kegiatan magang (harus setelah/sama dengan tanggal mulai)'),
                            ])
                            ->columns(2),

                        Section::make('Kuota dan Jurusan')
                            ->icon('heroicon-o-users')
                            ->collapsible()
                            ->schema([
                                TextInput::make('quota')
                                    ->label('Kuota Pendaftar')
                                    ->numeric()
                                    ->minValue(function ($record) {
                                        if (!$record || !$record->exists) return 1;
                                        return max(1, self::hitungTotalPendaftar($record));
                                    })
                                    ->required()
                                    ->helperText(function ($record) {
                                        if (!$record || !$record->exists) return 'Jumlah maksimal pendaftar yang diterima';
                                        $diterima = self::hitungTotalPendaftar($record);
                                        return "Jumlah maksimal. Minimal {$diterima} (sesuai jumlah pendaftar yang sudah diterima saat ini).";
                                    }),

                                TextInput::make('jurusan')
                                    ->label('Jurusan')
                                    ->placeholder('Contoh: Teknik Informatika, Hukum, Manajemen')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Jurusan yang dibutuhkan (pisahkan dengan koma jika lebih dari satu)'),

                                Forms\Components\Placeholder::make('available_quota')
                                    ->label('Sisa Kuota')
                                    ->content(function (Model $record) {
                                        if (!$record->exists) {
                                            return '-';
                                        }

                                        $jumlahPendaftar = self::hitungTotalPendaftar($record);
                                        $sisaKuota = max(0, $record->quota - $jumlahPendaftar);
                                        $persentase = $record->quota > 0 ? round(($jumlahPendaftar / $record->quota) * 100) : 0;

                                        $detailHTML = "<div class='mt-1 text-sm'>";
                                        $detailHTML .= "<span class='font-medium'>Total Diterima:</span> {$jumlahPendaftar} orang<br>";
                                        $detailHTML .= "<span class='font-medium'>Total Kuota:</span> {$record->quota} orang<br>";
                                        $detailHTML .= "<span class='font-medium'>Sisa Kuota:</span> {$sisaKuota} orang<br>";
                                        $detailHTML .= "<span class='font-medium'>Persentase Terisi:</span> {$persentase}%";
                                        $detailHTML .= "</div>";

                                        return new HtmlString("{$sisaKuota} orang {$detailHTML}");
                                    })
                                    ->visibleOn('edit'),
                            ])
                            ->columns(2),

                        Section::make('Lokasi dan Dokumen')
                            ->icon('heroicon-o-document-text')
                            ->collapsible()
                            ->schema([
                                TextInput::make('location')
                                    ->label('Lokasi')
                                    ->required()
                                    ->maxLength(255),

                                RichEditor::make('documents')
                                    ->label('Dokumen yang Diperlukan')
                                    ->required()
                                    ->helperText('Daftar dokumen yang perlu disiapkan oleh pendaftar')
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'bulletList',
                                        'orderedList',
                                        'redo',
                                        'undo',
                                    ]),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Section::make('Status')
                            ->icon('heroicon-o-check-circle')
                            ->collapsible()
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Aktifkan periode magang ini')
                                    ->default(true)
                                    ->onIcon('heroicon-s-check')
                                    ->offIcon('heroicon-s-x-mark'),

                                Forms\Components\Placeholder::make('is_expired')
                                    ->label('Status Deadline')
                                    ->content(function (Model $record) {
                                        if (!$record->exists) {
                                            return '-';
                                        }

                                        return $record->is_expired
                                            ? 'Sudah Berakhir (Deadline: ' . $record->deadline->format('d M Y') . ')'
                                            : 'Masih Berlaku (Deadline: ' . $record->deadline->format('d M Y') . ')';
                                    })
                                    ->extraAttributes(['class' => 'font-medium'])
                                    ->visibleOn('edit'),

                                Forms\Components\Placeholder::make('status_aktual')
                                    ->label('Status Aktual')
                                    ->content(function (Model $record) {
                                        if (!$record->exists) {
                                            return '-';
                                        }

                                        return $record->isCurrentlyActive()
                                            ? 'Aktif dan Ditampilkan ke Pengguna'
                                            : 'Tidak Aktif (Tidak Ditampilkan ke Pengguna)';
                                    })
                                    ->extraAttributes(['class' => 'font-medium'])
                                    ->visibleOn('edit'),

                                Forms\Components\Placeholder::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->content(fn(Model $record): ?string => $record->created_at?->diffForHumans())
                                    ->visibleOn('edit'),

                                Forms\Components\Placeholder::make('updated_at')
                                    ->label('Terakhir Diperbarui')
                                    ->content(fn(Model $record): ?string => $record->updated_at?->diffForHumans())
                                    ->visibleOn('edit'),
                            ]),

                        Section::make('Informasi Tambahan')
                            ->icon('heroicon-o-information-circle')
                            ->collapsed()
                            ->schema([
                                RichEditor::make('additional_info')
                                    ->label('Info Tambahan')
                                    ->nullable()
                                    ->helperText('Informasi tambahan yang perlu diketahui oleh pendaftar (opsional)')
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'bulletList',
                                        'orderedList',
                                        'redo',
                                        'undo',
                                        'link',
                                    ]),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('posisi')
                    ->label('Posisi Lowongan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-briefcase')
                    ->limit(30)
                    ->tooltip(fn(Model $record): string => $record->posisi ?? '-'),

                TextColumn::make('period')
                    ->label('Periode')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(),

                TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable()
                    ->icon('heroicon-o-academic-cap')
                    ->limit(25)
                    ->tooltip(fn(Model $record): string => $record->jurusan ?? '-')
                    ->toggleable(),

                TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color(
                        fn($record) =>
                        $record->is_expired
                        ? 'danger'
                        : ($record->deadline->diffInDays(now()) <= 7 ? 'warning' : 'success')
                    )
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->is_expired) {
                            return 'Kadaluarsa (' . $record->deadline->format('d M') . ')';
                        }
                        $days = round(now()->diffInDays($record->deadline, false));
                        if ($days <= 0) {
                            return 'Hari Ini (' . $record->deadline->format('d M') . ')';
                        }
                        return $record->deadline->format('d M Y') . " ({$days}hr lagi)";
                    }),

                TextColumn::make('terisi')
                    ->label('Terisi / Kuota')
                    ->badge()
                    ->getStateUsing(function (Model $record) {
                        $jumlahPendaftar = self::hitungTotalPendaftar($record);
                        $persentase = $record->quota > 0 ? round(($jumlahPendaftar / $record->quota) * 100) : 0;
                        return "{$jumlahPendaftar}/{$record->quota} ({$persentase}%)";
                    })
                    ->color(function (Model $record) {
                        $jumlahPendaftar = self::hitungTotalPendaftar($record);
                        $persentase = $record->quota > 0 ? round(($jumlahPendaftar / $record->quota) * 100) : 0;
                        if ($persentase >= 100) return 'danger';
                        if ($persentase >= 75) return 'warning';
                        return 'success';
                    })
                    ->alignCenter(),

                TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->icon('heroicon-o-map-pin')
                    ->limit(20)
                    ->tooltip(function (Model $record): string {
                        return $record->location;
                    })
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('deadline', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        true => 'Aktif',
                        false => 'Tidak Aktif',
                    ]),

                Tables\Filters\Filter::make('currently_active')
                    ->label('Masih Berlaku')
                    ->query(
                        fn(Builder $query): Builder =>
                        $query->where('is_active', true)
                            ->whereDate('deadline', '>=', now())
                    )
                    ->toggle(),

                Tables\Filters\Filter::make('deadline')
                    ->form([
                        Forms\Components\DatePicker::make('deadline_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('deadline_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['deadline_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('deadline', '>=', $date),
                            )
                            ->when(
                                $data['deadline_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('deadline', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Lihat Detail')
                        ->icon('heroicon-o-eye')
                        ->color('info'),

                    Tables\Actions\EditAction::make()
                        ->label('Edit Lowongan')
                        ->icon('heroicon-o-pencil-square'),

                    Tables\Actions\Action::make('toggle_active')
                        ->label(fn(Model $record): string => $record->is_active ? 'Nonaktifkan Lowongan' : 'Aktifkan Lowongan')
                        ->icon(fn(Model $record): string => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-badge')
                        ->color(fn(Model $record): string => $record->is_active ? 'warning' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(
                            fn(Model $record): string =>
                            $record->is_active
                            ? 'Nonaktifkan Program Magang "' . ($record->posisi ?? $record->period) . '"?'
                            : 'Aktifkan Program Magang "' . ($record->posisi ?? $record->period) . '"?'
                        )
                        ->modalDescription(
                            fn(Model $record): string =>
                            $record->is_active
                            ? 'Program magang ini tidak akan ditampilkan kepada pengguna setelah dinonaktifkan.'
                            : 'Program magang ini akan ditampilkan kepada pengguna jika masih dalam deadline.'
                        )
                        ->modalSubmitActionLabel(
                            fn(Model $record): string =>
                            $record->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'
                        )
                        ->action(function (Model $record): void {
                            $record->update(['is_active' => !$record->is_active]);
                        }),

                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus Lowongan')
                        ->icon('heroicon-o-trash'),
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
                        ->label('Aktifkan')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation()
                        ->modalHeading('Aktifkan program magang yang dipilih?')
                        ->modalDescription('Program magang yang dipilih akan diaktifkan dan dapat ditampilkan kepada pengguna.')
                        ->modalSubmitActionLabel('Ya, Aktifkan Semua')
                        ->action(fn(Collection $records) => $records->each->update(['is_active' => true])),

                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Nonaktifkan')
                        ->color('danger')
                        ->icon('heroicon-o-x-circle')
                        ->requiresConfirmation()
                        ->modalHeading('Nonaktifkan program magang yang dipilih?')
                        ->modalDescription('Program magang yang dipilih akan dinonaktifkan dan tidak akan ditampilkan kepada pengguna.')
                        ->modalSubmitActionLabel('Ya, Nonaktifkan Semua')
                        ->action(fn(Collection $records) => $records->each->update(['is_active' => false])),
                ]),
            ])
            ->emptyStateHeading('Belum ada program magang')
            ->emptyStateDescription('Buat program magang baru untuk ditampilkan di halaman pendaftaran.')
            ->emptyStateIcon('heroicon-o-academic-cap')
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Buat Program Magang')
                    ->url(route('filament.admin.resources.internship-requirements.create'))
                    ->icon('heroicon-o-plus')
                    ->button(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Program')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('posisi')
                                    ->label('Posisi')
                                    ->weight('bold')
                                    ->size('text-xl')
                                    ->columnSpanFull(),

                                Infolists\Components\TextEntry::make('period')
                                    ->label('Periode'),

                                Infolists\Components\TextEntry::make('deadline')
                                    ->label('Batas Waktu Pendaftaran')
                                    ->date('d M Y')
                                    ->badge()
                                    ->color(fn($record) => $record->deadline < now() ? 'danger' : 'success'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('tanggal_mulai')
                                    ->label('Tanggal Mulai Magang')
                                    ->date('d M Y'),

                                Infolists\Components\TextEntry::make('tanggal_selesai')
                                    ->label('Tanggal Selesai Magang')
                                    ->date('d M Y'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('quota')
                                    ->label('Kuota'),

                                Infolists\Components\TextEntry::make('jurusan')
                                    ->label('Jurusan'),
                            ]),

                        Infolists\Components\TextEntry::make('location')
                            ->label('Lokasi'),
                    ]),

                Infolists\Components\Section::make('Detail Kuota')
                    ->icon('heroicon-o-users')
                    ->schema([
                        Infolists\Components\TextEntry::make('detail_kuota')
                            ->label(false)
                            ->getStateUsing(function (Model $record) {
                                $jumlahPendaftar = self::hitungTotalPendaftar($record);

                                $sisaKuota = max(0, $record->quota - $jumlahPendaftar);
                                $persentaseTerisi = $record->quota > 0 ? round(($jumlahPendaftar / $record->quota) * 100) : 0;

                                $html = '<div class="space-y-3">';
                                $html .= '<div class="p-4 bg-blue-50 rounded-lg border border-blue-100 mb-4">';
                                $html .= '<p class="text-blue-700 font-medium mb-2">Informasi Kuota</p>';
                                $html .= '<p class="text-sm text-blue-600">Sistem menghitung kuota berdasarkan jumlah pendaftar yang diterima/disetujui.</p>';
                                $html .= '</div>';

                                $html .= '<div class="grid grid-cols-2 gap-4">';
                                $html .= '<div><span class="font-medium">Total Diterima:</span> ' . $jumlahPendaftar . ' orang</div>';
                                $html .= '<div><span class="font-medium">Total Kuota:</span> ' . $record->quota . ' orang</div>';
                                $html .= '<div><span class="font-medium">Sisa Kuota:</span> ' . $sisaKuota . ' orang</div>';
                                $html .= '<div><span class="font-medium">Persentase Terisi:</span> ' . $persentaseTerisi . '%</div>';
                                $html .= '</div>';

                                $barClass = "mt-3 w-full h-4 bg-gray-200 rounded-full overflow-hidden";
                                $fillClass = "h-full rounded-full";

                                if ($persentaseTerisi <= 50) {
                                    $fillClass .= " bg-green-500";
                                } elseif ($persentaseTerisi <= 80) {
                                    $fillClass .= " bg-yellow-500";
                                } else {
                                    $fillClass .= " bg-red-500";
                                }

                                $html .= '<div class="' . $barClass . '">';
                                $html .= '<div class="' . $fillClass . '" style="width: ' . min(100, $persentaseTerisi) . '%"></div>';
                                $html .= '</div>';
                                $html .= '<div class="text-sm text-gray-500 mt-1">Terisi ' . $persentaseTerisi . '% dari total kuota</div>';
                                $html .= '</div>';

                                return new HtmlString($html);
                            }),
                    ]),

                Infolists\Components\Section::make('Dokumen yang Diperlukan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Infolists\Components\TextEntry::make('documents')
                            ->label(false)
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Informasi Tambahan')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Infolists\Components\TextEntry::make('additional_info')
                            ->label(false)
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->visible(fn($record) => !empty($record->additional_info)),

                Infolists\Components\Section::make('Metadata')
                    ->icon('heroicon-o-clock')
                    ->collapsed()
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d M Y, H:i'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y, H:i'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInternshipRequirements::route('/'),
            'create' => Pages\CreateInternshipRequirement::route('/create'),
            'edit' => Pages\EditInternshipRequirement::route('/{record}/edit'),
            'view' => Pages\ViewInternshipRequirement::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}