<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PendaftaranMagangResource\Pages;
use App\Models\PendaftaranMagang;
use App\Models\InternshipRequirement;
use App\Models\Setting;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use App\Mail\PendaftaranMagangMail;
use Illuminate\Support\Facades\Mail;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Filament\Forms\Components\Tabs;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Actions\Action as FormAction;
use Illuminate\Support\HtmlString;
use App\Models\User;
use Filament\Tables\Grouping\Group;

class PendaftaranMagangResource extends Resource
{
    protected static ?string $model = PendaftaranMagang::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Pendaftaran Magang';
    protected static ?string $recordTitleAttribute = 'user.name';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Manajemen Magang';
    protected static ?string $activeNavigationIcon = 'heroicon-s-clipboard-document-list';

    protected static ?int $selectedPeriodeId = null;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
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

    public static function getGloballySearchableAttributes(): array
    {
        return ['user.name', 'asal_kampus', 'jurusan', 'user.email'];
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Tabs::make('Pendaftaran Magang')
                    ->tabs([
                        // Tab 1: Informasi Dasar
                        Tabs\Tab::make('Informasi Dasar')
                            ->icon('heroicon-o-user-circle')
                            ->badge(fn($record) => $record?->status ? ucfirst($record->status) : null)
                            ->badgeColor(fn($record) => match ($record?->status) {
                                'pending' => 'warning',
                                'diterima' => 'success',
                                'ditolak' => 'danger',
                                default => 'gray',
                            })
                            ->schema([
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        // Kolom Kiri & Tengah (2/3)
                                        Forms\Components\Group::make()
                                            ->schema([
                                                Forms\Components\Section::make('Informasi Pendaftar')
                                                    ->icon('heroicon-o-user')
                                                    ->description('Detail lengkap pendaftar magang')
                                                    ->collapsible()
                                                    ->schema([
                                                        Forms\Components\Grid::make(2)
                                                            ->schema([
                                                                Forms\Components\TextInput::make('user.name')
                                                                    ->label('Nama Lengkap')
                                                                    ->disabled()
                                                                    ->default(fn($record) => $record?->user?->name)
                                                                    ->prefixIcon('heroicon-o-user')
                                                                    ->helperText('Nama pendaftar magang'),

                                                                Forms\Components\TextInput::make('user.email')
                                                                    ->label('Alamat Email')
                                                                    ->disabled()
                                                                    ->default(fn($record) => $record?->user?->email)
                                                                    ->prefixIcon('heroicon-o-envelope')
                                                                    ->helperText('Email aktif pendaftar'),
                                                            ]),

                                                        Forms\Components\Grid::make(2)
                                                            ->schema([
                                                                Forms\Components\TextInput::make('asal_kampus')
                                                                    ->label('Asal Kampus / Institusi')
                                                                    ->disabled()
                                                                    ->prefixIcon('heroicon-o-academic-cap')
                                                                    ->helperText('Nama universitas atau institusi'),

                                                                Forms\Components\TextInput::make('jurusan')
                                                                    ->label('Jurusan / Program Studi')
                                                                    ->disabled()
                                                                    ->prefixIcon('heroicon-o-book-open')
                                                                    ->helperText('Program studi yang diambil'),
                                                            ]),

                                                        Forms\Components\Grid::make(2)
                                                            ->schema([
                                                                Forms\Components\DatePicker::make('tanggal_mulai')
                                                                    ->label('Tanggal Mulai Magang')
                                                                    ->disabled()
                                                                    ->displayFormat('d M Y')
                                                                    ->prefixIcon('heroicon-o-calendar')
                                                                    ->helperText('Tanggal dimulainya magang'),

                                                                Forms\Components\DatePicker::make('tanggal_selesai')
                                                                    ->label('Tanggal Selesai Magang')
                                                                    ->disabled()
                                                                    ->displayFormat('d M Y')
                                                                    ->prefixIcon('heroicon-o-calendar')
                                                                    ->helperText('Tanggal berakhirnya magang'),
                                                            ]),

                                                        Forms\Components\Placeholder::make('durasi_magang')
                                                            ->label('Durasi Magang')
                                                            ->content(function (?PendaftaranMagang $record): string {
                                                                if (!$record || !$record->tanggal_mulai || !$record->tanggal_selesai) {
                                                                    return '<span class="text-gray-400">Belum ditentukan</span>';
                                                                }

                                                                $start = Carbon::parse($record->tanggal_mulai);
                                                                $end = Carbon::parse($record->tanggal_selesai);
                                                                $diffInDays = $end->diffInDays($start) + 1;
                                                                $diffInWeeks = ceil($diffInDays / 7);
                                                                $diffInMonths = ceil($diffInDays / 30);

                                                                return new HtmlString("<div class='flex items-center gap-2'>
                                                                <span class='text-primary-600 font-semibold text-lg'>{$diffInDays} hari</span>
                                                                <span class='text-gray-400'>/</span>
                                                                <span class='text-primary-500'>{$diffInWeeks} minggu</span>
                                                                <span class='text-gray-400'>/</span>
                                                                <span class='text-primary-500'>{$diffInMonths} bulan</span>
                                                            </div>");
                                                            }),

                                                        Forms\Components\TextInput::make('created_at')
                                                            ->label('Tanggal Pendaftaran')
                                                            ->disabled()
                                                            ->prefixIcon('heroicon-o-clock')
                                                            ->helperText('Waktu pendaftaran diajukan'),
                                                    ]),
                                            ])
                                            ->columnSpan(2),

                                        // Kolom Kanan (1/3)
                                        Forms\Components\Group::make()
                                            ->schema([
                                                Forms\Components\Section::make('Status Pendaftaran')
                                                    ->icon('heroicon-o-check-circle')
                                                    ->description('Kelola status pendaftaran')
                                                    ->collapsible()
                                                    ->schema([
                                                        Forms\Components\Select::make('status')
                                                            ->label('Status')
                                                            ->options([
                                                                'pending' => '⏳ Menunggu Verifikasi',
                                                                'diterima' => '✅ Diterima',
                                                                'ditolak' => '❌ Ditolak',
                                                            ])
                                                            ->default('pending')
                                                            ->required()
                                                            ->live()
                                                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                                                if ($state === 'ditolak' && !$get('alasan_penolakan')) {
                                                                    $set('alasan_penolakan', '');
                                                                } elseif ($state !== 'ditolak') {
                                                                    $set('alasan_penolakan', null);
                                                                }
                                                            })
                                                            ->disabled(function ($record) {
                                                                if ($record && $record->status !== 'diterima') {
                                                                    $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                                                        ->where('created_at', '<=', $record->created_at)
                                                                        ->orderBy('deadline', 'asc')
                                                                        ->first();
                                                                    if ($periode) {
                                                                        $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                                                            ->where('created_at', '>=', $periode->created_at)
                                                                            ->where('created_at', '<=', $periode->deadline)
                                                                            ->count();
                                                                        if ($acceptedCount >= $periode->quota) {
                                                                            return true;
                                                                        }
                                                                    }
                                                                }
                                                                return false;
                                                            }),

                                                        Forms\Components\Textarea::make('alasan_penolakan')
                                                            ->label('Alasan Penolakan')
                                                            ->visible(fn($get) => $get('status') === 'ditolak')
                                                            ->required(fn($get) => $get('status') === 'ditolak')
                                                            ->rows(3)
                                                            ->placeholder('Masukkan alasan penolakan...')
                                                            ->helperText('Alasan ini akan ditampilkan kepada pendaftar.'),

                                                        Forms\Components\Placeholder::make('status_info')
                                                            ->label('Informasi Status')
                                                            ->content(function (PendaftaranMagang $record): string {
                                                                if (!$record->exists)
                                                                    return '-';

                                                                $statusTime = Carbon::parse($record->updated_at)->format('d M Y H:i');

                                                                return match ($record->status) {
                                                                    'pending' => "Menunggu verifikasi sejak {$statusTime}",
                                                                    'diterima' => "Pendaftaran disetujui pada {$statusTime}",
                                                                    'ditolak' => "Pendaftaran ditolak pada {$statusTime}",
                                                                    default => '-',
                                                                };
                                                            }),
                                                    ]),

                                                Forms\Components\Section::make('Notifikasi Email')
                                                    ->icon('heroicon-o-bell')
                                                    ->description('Pengaturan notifikasi')
                                                    ->collapsible()
                                                    ->schema([
                                                        Forms\Components\Checkbox::make('kirim_email')
                                                            ->label('Kirim notifikasi ke pendaftar')
                                                            ->helperText('Email akan dikirim saat status diubah')
                                                            ->default(true),
                                                    ]),
                                            ])
                                            ->columnSpan(1),
                                    ]),

                                // Periode Magang Section (Full Width)
                                Forms\Components\Section::make('Informasi Periode Magang')
                                    ->icon('heroicon-o-calendar')
                                    ->description('Detail periode magang yang terkait')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Placeholder::make('periode_magang')
                                                    ->label('Periode Magang')
                                                    ->content(function (?PendaftaranMagang $record) {
                                                        if (!$record)
                                                            return '-';

                                                        $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                                            ->where('created_at', '<=', $record->created_at)
                                                            ->orderBy('deadline', 'asc')
                                                            ->first();

                                                        if (!$periode) {
                                                            return new HtmlString('<span class="text-danger-500">Tidak dapat menentukan periode</span>');
                                                        }

                                                        return new HtmlString("<span class='font-medium'>{$periode->period}</span>");
                                                    }),

                                                Forms\Components\Placeholder::make('status_periode')
                                                    ->label('Status Periode')
                                                    ->content(function (PendaftaranMagang $record) {
                                                        $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                                            ->where('created_at', '<=', $record->created_at)
                                                            ->orderBy('deadline', 'asc')
                                                            ->first();

                                                        if (!$periode)
                                                            return '-';

                                                        $daysLeft = now()->diffInDays($periode->deadline, false);

                                                        if ($daysLeft < 0) {
                                                            return new HtmlString('<span class="text-danger-500">Periode telah berakhir</span>');
                                                        } elseif ($daysLeft <= 7) {
                                                            return new HtmlString("<span class='text-warning-500'>Berakhir dalam {$daysLeft} hari</span>");
                                                        }
                                                        return new HtmlString("<span class='text-success-500'>Masih berlangsung ({$daysLeft} hari)</span>");
                                                    }),
                                            ]),

                                        Forms\Components\Placeholder::make('kuota_periode')
                                            ->label('Kuota Pendaftaran')
                                            ->content(function (PendaftaranMagang $record) {
                                                $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                                    ->where('created_at', '<=', $record->created_at)
                                                    ->orderBy('deadline', 'asc')
                                                    ->first();

                                                if (!$periode)
                                                    return '-';

                                                $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                                    ->where('created_at', '>=', $periode->created_at)
                                                    ->where('created_at', '<=', $periode->deadline)
                                                    ->count();

                                                $percentage = $periode->quota > 0 ? round(($acceptedCount / $periode->quota) * 100) : 0;
                                                $color = $acceptedCount >= $periode->quota ? 'danger' : ($percentage > 80 ? 'warning' : 'success');

                                                return new HtmlString("
                                                <div class='flex items-center gap-3'>
                                                    <span class='font-medium'>{$acceptedCount} / {$periode->quota} pendaftar</span>
                                                    <span class='text-{$color}-500'>({$percentage}%)</span>
                                                </div>
                                                <div class='w-full bg-gray-200 rounded-full h-2 mt-2'>
                                                    <div class='bg-{$color}-500 h-2 rounded-full' style='width: {$percentage}%'></div>
                                                </div>
                                            ");
                                            }),
                                    ]),
                            ]),

                        // Tab 2: Dokumen
                        Tabs\Tab::make('Dokumen')
                            ->icon('heroicon-o-document-text')
                            ->badge(fn($record) => collect([
                                $record?->surat_pengantar,
                                $record?->cv,
                                $record?->transkrip_nilai
                            ])->filter()->count())
                            ->schema([
                                Forms\Components\Section::make('Dokumen Pendaftaran')
                                    ->icon('heroicon-o-folder')
                                    ->description('Dokumen yang diunggah oleh pendaftar')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\FileUpload::make('surat_pengantar')
                                                    ->label('📄 Surat Pengantar')
                                                    ->downloadable()
                                                    ->openable()
                                                    ->directory('surat-pengantar')
                                                    ->visibility('private')
                                                    ->acceptedFileTypes(['application/pdf'])
                                                    ->maxSize(2048)
                                                    ->helperText('File PDF surat pengantar dari universitas/institusi (maks. 2MB)'),

                                                Forms\Components\FileUpload::make('cv')
                                                    ->label('📄 CV (Curriculum Vitae)')
                                                    ->downloadable()
                                                    ->openable()
                                                    ->directory('cv')
                                                    ->visibility('private')
                                                    ->acceptedFileTypes(['application/pdf'])
                                                    ->maxSize(2048)
                                                    ->helperText('File PDF CV atau portofolio (maks. 2MB)'),

                                                Forms\Components\FileUpload::make('transkrip_nilai')
                                                    ->label('📄 Transkrip Nilai')
                                                    ->downloadable()
                                                    ->openable()
                                                    ->directory('transkrip')
                                                    ->visibility('private')
                                                    ->acceptedFileTypes(['application/pdf'])
                                                    ->maxSize(2048)
                                                    ->helperText('File PDF transkrip nilai akademik (maks. 2MB)'),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->user->email)
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('asal_kampus')
                    ->label('Asal Kampus')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_selesai')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('durasi_display')
                    ->label('Durasi')
                    ->getStateUsing(function (PendaftaranMagang $record) {
                        if (!$record->tanggal_mulai || !$record->tanggal_selesai) {
                            return '-';
                        }

                        $start = Carbon::parse($record->tanggal_mulai);
                        $end = Carbon::parse($record->tanggal_selesai);
                        $diffInDays = $end->diffInDays($start) + 1;
                        $diffInWeeks = ceil($diffInDays / 7);

                        return "{$diffInWeeks} minggu";
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('periode_magang')
                    ->label('Periode')
                    ->getStateUsing(function (PendaftaranMagang $record) {
                        $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                            ->where('created_at', '<=', $record->created_at)
                            ->orderBy('deadline', 'asc')
                            ->first();

                        if (!$periode) {
                            return '-';
                        }

                        $isActive = $periode->isCurrentlyActive();
                        $indicator = $isActive ? '🟢' : '🔴';

                        return "{$indicator} {$periode->period}";
                    })
                    ->tooltip(function ($record) {
                        $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                            ->where('created_at', '<=', $record->created_at)
                            ->orderBy('deadline', 'asc')
                            ->first();

                        if (!$periode) {
                            return 'Tidak ada periode terkait';
                        }

                        $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                            ->where('created_at', '>=', $periode->created_at)
                            ->where('created_at', '<=', $periode->deadline)
                            ->count();

                        return "Kuota: {$acceptedCount}/{$periode->quota}";
                    })
                    ->searchable(false)
                    ->sortable(false),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'diterima' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'diterima' => 'heroicon-o-check-circle',
                        'ditolak' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tgl Daftar')
                    ->date('d M Y')
                    ->sortable()
                    ->tooltip(fn($record) => $record->created_at->format('d M Y H:i:s')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->multiple()
                    ->options([
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                    ])
                    ->indicator('Status'),

                SelectFilter::make('asal_kampus')
                    ->options(function () {
                        return PendaftaranMagang::distinct('asal_kampus')
                            ->pluck('asal_kampus', 'asal_kampus')
                            ->toArray();
                    })
                    ->searchable()
                    ->indicator('Kampus'),

                SelectFilter::make('periode_magang')
                    ->label('Periode Magang')
                    ->options(function () {
                        return InternshipRequirement::orderBy('deadline', 'desc')
                            ->get()
                            ->mapWithKeys(function ($item) {
                                $isActive = $item->isCurrentlyActive() ? '🟢 ' : '🔴 ';
                                return [$item->id => $isActive . $item->period . ' (' . $item->deadline->format('d M Y') . ')'];
                            });
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }

                        $periode = InternshipRequirement::find($data['value']);
                        if (!$periode) {
                            return $query;
                        }

                        return $query
                            ->where('created_at', '>=', $periode->created_at)
                            ->where('created_at', '<=', $periode->deadline);
                    })
                    ->indicator('Periode'),

                Filter::make('durasi')
                    ->form([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\TextInput::make('min_durasi')
                                    ->label('Durasi Minimal (hari)')
                                    ->numeric()
                                    ->minValue(1),
                                Forms\Components\TextInput::make('max_durasi')
                                    ->label('Durasi Maksimal (hari)')
                                    ->numeric()
                                    ->minValue(1),
                            ])
                            ->columns(2),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min_durasi'],
                                function (Builder $query, $min): Builder {
                                    return $query->whereRaw('DATEDIFF(tanggal_selesai, tanggal_mulai) + 1 >= ?', [$min]);
                                },
                            )
                            ->when(
                                $data['max_durasi'],
                                function (Builder $query, $max): Builder {
                                    return $query->whereRaw('DATEDIFF(tanggal_selesai, tanggal_mulai) + 1 <= ?', [$max]);
                                },
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['min_durasi'] ?? null) {
                            $indicators[] = "Durasi min: {$data['min_durasi']} hari";
                        }

                        if ($data['max_durasi'] ?? null) {
                            $indicators[] = "Durasi max: {$data['max_durasi']} hari";
                        }

                        return $indicators;
                    }),

                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->displayFormat('d M Y'),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->displayFormat('d M Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['dari_tanggal'] ?? null) {
                            $indicators[] = 'Daftar dari ' . Carbon::parse($data['dari_tanggal'])->format('d M Y');
                        }

                        if ($data['sampai_tanggal'] ?? null) {
                            $indicators[] = 'Daftar sampai ' . Carbon::parse($data['sampai_tanggal'])->format('d M Y');
                        }

                        return $indicators;
                    }),

                Filter::make('tanggal_magang')
                    ->form([
                        Forms\Components\DatePicker::make('mulai_magang')
                            ->label('Mulai Magang')
                            ->displayFormat('d M Y'),
                        Forms\Components\DatePicker::make('selesai_magang')
                            ->label('Selesai Magang')
                            ->displayFormat('d M Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['mulai_magang'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_mulai', '>=', $date),
                            )
                            ->when(
                                $data['selesai_magang'],
                                fn(Builder $query, $date): Builder => $query->whereDate('tanggal_selesai', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['mulai_magang'] ?? null) {
                            $indicators[] = 'Mulai dari ' . Carbon::parse($data['mulai_magang'])->format('d M Y');
                        }

                        if ($data['selesai_magang'] ?? null) {
                            $indicators[] = 'Selesai sebelum ' . Carbon::parse($data['selesai_magang'])->format('d M Y');
                        }

                        return $indicators;
                    }),
            ])

            ->actions([
                Tables\Actions\ActionGroup::make([
                    ViewAction::make()
                        ->color('info')
                        ->icon('heroicon-o-eye')
                        ->tooltip('Lihat detail'),

                    EditAction::make()
                        ->icon('heroicon-o-pencil')
                        ->color('warning')
                        ->tooltip('Edit pendaftaran'),

                    DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->tooltip('Hapus pendaftaran'),

                    Action::make('terima')
                        ->label('Terima')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Terima Pendaftaran')
                        ->modalDescription('Apakah Anda yakin ingin menerima pendaftaran ini?')
                        ->modalSubmitActionLabel('Ya, Terima Pendaftaran')
                        ->visible(function ($record) {
                            if ($record->status === 'diterima') {
                                return false;
                            }

                            $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                ->where('created_at', '<=', $record->created_at)
                                ->orderBy('deadline', 'asc')
                                ->first();

                            if ($periode) {
                                $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                    ->where('created_at', '>=', $periode->created_at)
                                    ->where('created_at', '<=', $periode->deadline)
                                    ->count();

                                if ($acceptedCount >= $periode->quota) {
                                    return false;
                                }
                            }

                            return true;
                        })
                        ->action(function ($record) {
                            $record->update(['status' => 'diterima']);
                            Mail::to($record->user->email)->send(new PendaftaranMagangMail('diterima'));

                            Notification::make()
                                ->title('Pendaftaran berhasil disetujui')
                                ->success()
                                ->send();
                        }),

                    Action::make('tolak')
                        ->label('Tolak')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Pendaftaran')
                        ->modalDescription('Apakah Anda yakin ingin menolak pendaftaran ini?')
                        ->modalSubmitActionLabel('Ya, Tolak Pendaftaran')
                        ->visible(fn($record) => $record->status !== 'ditolak')
                        ->form([
                            Forms\Components\Textarea::make('alasan_penolakan')
                                ->label('Alasan Penolakan')
                                ->required()
                                ->rows(3)
                                ->helperText('Alasan penolakan akan ditampilkan kepada pendaftar.')
                                ->default('Mohon maaf, pendaftaran Anda tidak dapat diproses karena:'),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status' => 'ditolak',
                                'alasan_penolakan' => $data['alasan_penolakan'],
                            ]);

                            Mail::to($record->user->email)->send(new PendaftaranMagangMail('ditolak', $data['alasan_penolakan']));

                            Notification::make()
                                ->title('Pendaftaran telah ditolak')
                                ->warning()
                                ->send();
                        }),

                    Action::make('view_document')
                        ->label('Dokumen')
                        ->icon('heroicon-o-document-text')
                        ->color('gray')
                        ->modalContent(function ($record) {
                            $html = '<div class="space-y-4">';

                            if ($record->surat_pengantar) {
                                $url = asset('storage/' . $record->surat_pengantar);
                                $html .= '<div class="bg-gray-100 p-4 rounded-lg">';
                                $html .= '<p class="font-semibold mb-2">📄 Surat Pengantar</p>';
                                $html .= '<iframe src="' . $url . '" style="width: 100%; height: 400px; border: none;"></iframe>';
                                $html .= '<div class="mt-2"><a href="' . $url . '" download class="text-primary-500 hover:underline">⬇️ Unduh Surat Pengantar</a></div>';
                                $html .= '</div>';
                            }

                            if ($record->cv) {
                                $url = asset('storage/' . $record->cv);
                                $html .= '<div class="bg-gray-100 p-4 rounded-lg mt-4">';
                                $html .= '<p class="font-semibold mb-2">📄 CV</p>';
                                $html .= '<iframe src="' . $url . '" style="width: 100%; height: 400px; border: none;"></iframe>';
                                $html .= '<div class="mt-2"><a href="' . $url . '" download class="text-primary-500 hover:underline">⬇️ Unduh CV</a></div>';
                                $html .= '</div>';
                            }

                            if ($record->transkrip_nilai) {
                                $url = asset('storage/' . $record->transkrip_nilai);
                                $html .= '<div class="bg-gray-100 p-4 rounded-lg mt-4">';
                                $html .= '<p class="font-semibold mb-2">📄 Transkrip Nilai</p>';
                                $html .= '<iframe src="' . $url . '" style="width: 100%; height: 400px; border: none;"></iframe>';
                                $html .= '<div class="mt-2"><a href="' . $url . '" download class="text-primary-500 hover:underline">⬇️ Unduh Transkrip Nilai</a></div>';
                                $html .= '</div>';
                            }

                            $html .= '</div>';

                            if (!$record->surat_pengantar && !$record->cv && !$record->transkrip_nilai) {
                                $html = '<div class="text-center text-gray-500">Tidak ada dokumen yang diunggah.</div>';
                            }

                            return new HtmlString($html);
                        })
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                        ->modalWidth('4xl')
                        ->visible(fn($record) => $record->surat_pengantar || $record->cv || $record->transkrip_nilai)
                        ->tooltip('Lihat dokumen pendaftaran'),

                    Action::make('force_accept')
                        ->label('Force Accept')
                        ->icon('heroicon-o-shield-check')
                        ->color('warning')
                        ->outlined()
                        ->tooltip('Terima paksa (bypass kuota)')
                        ->requiresConfirmation()
                        ->modalHeading('Force Accept Pendaftaran')
                        ->modalDescription(function ($record) {
                            $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                ->where('created_at', '<=', $record->created_at)
                                ->orderBy('deadline', 'asc')
                                ->first();

                            if (!$periode) {
                                return "Tindakan ini akan menerima pendaftaran meskipun kuota penuh! Lanjutkan?";
                            }

                            $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                ->where('created_at', '>=', $periode->created_at)
                                ->where('created_at', '<=', $periode->deadline)
                                ->count();

                            $newTotal = $acceptedCount + 1;
                            $overQuota = $newTotal - $periode->quota;

                            return "Tindakan ini akan menerima pendaftaran meskipun kuota sudah penuh! Kuota saat ini: {$acceptedCount}/{$periode->quota}. Setelah diterima akan menjadi: {$newTotal}/{$periode->quota} (kelebihan {$overQuota} orang). Lanjutkan?";
                        })
                        ->modalSubmitActionLabel('Ya, Terima Paksa')
                        ->visible(function ($record) {
                            if ($record->status === 'diterima') {
                                return false;
                            }

                            $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                ->where('created_at', '<=', $record->created_at)
                                ->orderBy('deadline', 'asc')
                                ->first();

                            if ($periode) {
                                $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                    ->where('created_at', '>=', $periode->created_at)
                                    ->where('created_at', '<=', $periode->deadline)
                                    ->count();

                                if ($acceptedCount >= $periode->quota) {
                                    return true;
                                }
                            }

                            return false;
                        })
                        ->action(function ($record) {
                            $record->update(['status' => 'diterima']);
                            Mail::to($record->user->email)->send(new PendaftaranMagangMail('diterima'));

                            Notification::make()
                                ->title('Pendaftaran berhasil disetujui secara paksa')
                                ->warning()
                                ->body('Pendaftaran ini disetujui meskipun kuota sudah penuh.')
                                ->send();
                        }),
                ])
                    ->label('Aksi')  // <-- INI MEMBUAT LABEL "Aksi" MUNCUL
                    ->icon('heroicon-o-cog-6-tooth')
                    ->tooltip('Kelola pendaftaran')
                    ->button()  // Membuat tombol dropdown terlihat seperti tombol
                    ->color('gray'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->modalHeading('Hapus Pendaftaran')
                        ->modalDescription('Apakah Anda yakin ingin menghapus pendaftaran yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Hapus Pendaftaran'),

                    Tables\Actions\BulkAction::make('terima_batch')
                        ->label('Terima Pendaftar')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->modalHeading('Terima Pendaftaran Batch')
                        ->modalDescription('Sistem akan menerima pendaftaran sesuai kuota yang tersedia.')
                        ->modalSubmitActionLabel('Ya, Terima Pendaftaran')
                        ->action(function (Collection $records) {
                            $recordsByPeriode = [];
                            foreach ($records as $record) {
                                if ($record->status === 'diterima') {
                                    continue;
                                }

                                $periode = InternshipRequirement::where('deadline', '>=', $record->created_at)
                                    ->where('created_at', '<=', $record->created_at)
                                    ->orderBy('deadline', 'asc')
                                    ->first();

                                if (!$periode) {
                                    continue;
                                }

                                if (!isset($recordsByPeriode[$periode->id])) {
                                    $recordsByPeriode[$periode->id] = [
                                        'periode' => $periode,
                                        'records' => [],
                                    ];
                                }

                                $recordsByPeriode[$periode->id]['records'][] = $record;
                            }

                            $totalDiterima = 0;
                            $totalKurangKuota = 0;

                            foreach ($recordsByPeriode as $periodeId => $data) {
                                $periode = $data['periode'];
                                $periodeRecords = $data['records'];

                                $acceptedCount = PendaftaranMagang::where('status', 'diterima')
                                    ->where('created_at', '>=', $periode->created_at)
                                    ->where('created_at', '<=', $periode->deadline)
                                    ->count();

                                $sisaKuota = $periode->quota - $acceptedCount;

                                if ($sisaKuota > 0) {
                                    $jumlahDiterima = min(count($periodeRecords), $sisaKuota);
                                    $recordsDiterima = array_slice($periodeRecords, 0, $jumlahDiterima);

                                    foreach ($recordsDiterima as $record) {
                                        $record->update(['status' => 'diterima']);
                                        Mail::to($record->user->email)->send(new PendaftaranMagangMail('diterima'));
                                        $totalDiterima++;
                                    }

                                    if (count($periodeRecords) > $sisaKuota) {
                                        $totalKurangKuota += (count($periodeRecords) - $sisaKuota);
                                    }
                                } else {
                                    $totalKurangKuota += count($periodeRecords);
                                }
                            }

                            if ($totalDiterima > 0) {
                                $message = "{$totalDiterima} pendaftaran berhasil diterima.";
                                if ($totalKurangKuota > 0) {
                                    $message .= " {$totalKurangKuota} pendaftaran tidak dapat diterima karena kuota penuh.";
                                    Notification::make()
                                        ->title('Pendaftaran Batch Diproses')
                                        ->warning()
                                        ->body($message)
                                        ->persistent()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title('Pendaftaran Batch Diterima')
                                        ->success()
                                        ->body($message)
                                        ->send();
                                }
                            } else if ($totalKurangKuota > 0) {
                                Notification::make()
                                    ->title('Tidak Ada Pendaftaran yang Diterima')
                                    ->danger()
                                    ->body("Semua pendaftaran ({$totalKurangKuota}) tidak dapat diterima karena kuota penuh.")
                                    ->persistent()
                                    ->send();
                            }
                        }),

                    Tables\Actions\BulkAction::make('force_approve_batch')
                        ->label('Force Approve')
                        ->icon('heroicon-o-shield-check')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->modalHeading('Force Approve Pendaftaran')
                        ->modalDescription('Tindakan ini akan menerima semua pendaftaran yang dipilih meskipun kuota penuh! Lanjutkan?')
                        ->modalSubmitActionLabel('Ya, Approve Paksa')
                        ->action(function (Collection $records) {
                            $approved = 0;

                            foreach ($records as $record) {
                                if ($record->status !== 'diterima') {
                                    $record->update(['status' => 'diterima']);
                                    Mail::to($record->user->email)->send(new PendaftaranMagangMail('diterima'));
                                    $approved++;
                                }
                            }

                            Notification::make()
                                ->title("{$approved} Pendaftaran Disetujui Secara Paksa")
                                ->warning()
                                ->body('Pendaftaran telah disetujui meskipun mungkin melebihi kuota.')
                                ->persistent()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('tolak_batch')
                        ->label('Tolak Pendaftar')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->modalHeading('Tolak Pendaftaran Batch')
                        ->modalDescription('Apakah Anda yakin ingin menolak semua pendaftaran yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Tolak Pendaftaran')
                        ->form([
                            Forms\Components\Textarea::make('alasan_penolakan')
                                ->label('Alasan Penolakan')
                                ->required()
                                ->rows(3)
                                ->helperText('Alasan penolakan akan ditampilkan kepada semua pendaftar yang dipilih.')
                                ->default('Mohon maaf, pendaftaran Anda tidak dapat diproses karena:'),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $rejected = 0;

                            foreach ($records as $record) {
                                if ($record->status !== 'ditolak') {
                                    $record->update([
                                        'status' => 'ditolak',
                                        'alasan_penolakan' => $data['alasan_penolakan'],
                                    ]);
                                    Mail::to($record->user->email)->send(new PendaftaranMagangMail('ditolak', $data['alasan_penolakan']));
                                    $rejected++;
                                }
                            }

                            Notification::make()
                                ->title("{$rejected} Pendaftaran Ditolak")
                                ->warning()
                                ->body('Email notifikasi telah dikirim ke semua pendaftar.')
                                ->send();
                        }),
                ]),
            ])
            ->headerActions([
                Action::make('toggle_pendaftaran')
                    ->label(fn() => Setting::first()?->status_pendaftaran ? 'Tutup Pendaftaran' : 'Buka Pendaftaran')
                    ->icon(fn() => Setting::first()?->status_pendaftaran ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                    ->color(fn() => Setting::first()?->status_pendaftaran ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->modalHeading(fn() => Setting::first()?->status_pendaftaran ? 'Tutup Pendaftaran Magang' : 'Buka Pendaftaran Magang')
                    ->modalDescription(fn() => Setting::first()?->status_pendaftaran
                        ? 'Menutup pendaftaran akan mencegah mahasiswa baru mendaftar. Yakin ingin menutup pendaftaran?'
                        : 'Membuka pendaftaran akan memungkinkan mahasiswa baru mendaftar. Yakin ingin membuka pendaftaran?')
                    ->modalSubmitActionLabel(fn() => Setting::first()?->status_pendaftaran ? 'Ya, Tutup Pendaftaran' : 'Ya, Buka Pendaftaran')
                    ->action(function () {
                        $setting = Setting::first();
                        if (!$setting) {
                            $setting = Setting::create(['status_pendaftaran' => 1]);
                        }

                        $oldStatus = $setting->status_pendaftaran;
                        $setting->update(['status_pendaftaran' => !$oldStatus]);

                        Notification::make()
                            ->title($oldStatus ? 'Pendaftaran Ditutup' : 'Pendaftaran Dibuka')
                            ->icon($oldStatus ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                            ->color($oldStatus ? 'danger' : 'success')
                            ->send();
                    }),

                Action::make('dashboard_stats')
                    ->label('Statistik Pendaftaran')
                    ->icon('heroicon-o-chart-bar')
                    ->color('gray')
                    ->action(function () {
                        $pendingCount = PendaftaranMagang::where('status', 'pending')->count();
                        $acceptedCount = PendaftaranMagang::where('status', 'diterima')->count();
                        $rejectedCount = PendaftaranMagang::where('status', 'ditolak')->count();
                        $totalCount = PendaftaranMagang::count();

                        $acceptRate = $totalCount > 0 ? round(($acceptedCount / $totalCount) * 100) : 0;

                        $periode = InternshipRequirement::where('is_active', true)->first();

                        $currentPeriodCount = 0;
                        $currentPeriodAccepted = 0;
                        $kuotaRemainingText = 'Tidak ada periode aktif';

                        if ($periode) {
                            $currentPeriodCount = PendaftaranMagang::where('created_at', '>=', $periode->created_at)
                                ->where('created_at', '<=', $periode->deadline)
                                ->count();

                            $currentPeriodAccepted = PendaftaranMagang::where('status', 'diterima')
                                ->where('created_at', '>=', $periode->created_at)
                                ->where('created_at', '<=', $periode->deadline)
                                ->count();

                            $remaining = $periode->quota - $currentPeriodAccepted;
                            $kuotaRemainingText = "Kuota tersisa: {$remaining} dari {$periode->quota}";
                        }

                        $message = "<div class='space-y-3'>";
                        $message .= "<div><span class='font-medium'>Total Pendaftaran:</span> {$totalCount}</div>";
                        $message .= "<div><span class='font-medium'>Pending:</span> {$pendingCount}</div>";
                        $message .= "<div><span class='font-medium'>Diterima:</span> {$acceptedCount}</div>";
                        $message .= "<div><span class='font-medium'>Ditolak:</span> {$rejectedCount}</div>";
                        $message .= "<div><span class='font-medium'>Tingkat Penerimaan:</span> {$acceptRate}%</div>";

                        if ($periode) {
                            $message .= "<hr class='my-2'>";
                            $message .= "<div><span class='font-medium'>Periode Saat Ini:</span> {$periode->period}</div>";
                            $message .= "<div><span class='font-medium'>Pendaftar Periode Ini:</span> {$currentPeriodCount}</div>";
                            $message .= "<div><span class='font-medium'>Diterima Periode Ini:</span> {$currentPeriodAccepted}</div>";
                            $message .= "<div><span class='font-medium'>{$kuotaRemainingText}</span></div>";
                        }

                        $message .= "</div>";

                        Notification::make()
                            ->title('Statistik Pendaftaran Magang')
                            ->body(new HtmlString($message))
                            ->icon('heroicon-o-chart-bar')
                            ->color('primary')
                            ->persistent()
                            ->send();
                    }),

                Action::make('print_monthly')
                    ->label('Print Bulanan')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->form([
                        Forms\Components\TextInput::make('year')
                            ->label('Tahun')
                            ->required()
                            ->default(date('Y'))
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(date('Y')),
                        Forms\Components\Select::make('month')
                            ->label('Bulan')
                            ->required()
                            ->options([
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ]),
                    ])
                    ->modal()
                    ->action(function (array $data, $livewire) {
                        $url = route('pendaftaran.printMonthly', ['year' => $data['year'], 'month' => $data['month']]);
                        $livewire->redirect($url, true);
                    }),
            ])
            ->groups([
                Group::make('status')
                    ->getTitleFromRecordUsing(fn(PendaftaranMagang $record): string => match ($record->status) {
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                        default => $record->status,
                    })
                    ->collapsible(),
                Group::make('created_at')
                    ->date()
                    ->label('Bulan Pendaftaran')
                    ->collapsible(),
                Group::make('asal_kampus')
                    ->label('Kampus')
                    ->collapsible(),
            ])
            ->emptyStateIcon('heroicon-o-clipboard')
            ->emptyStateHeading('Belum ada pendaftaran')
            ->emptyStateDescription('Belum ada mahasiswa yang mendaftar magang untuk periode ini.')
            ->emptyStateActions([
                Action::make('buka_pendaftaran')
                    ->label('Buka Pendaftaran')
                    ->icon('heroicon-o-lock-open')
                    ->color('primary')
                    ->action(function () {
                        $setting = Setting::first();
                        if (!$setting) {
                            $setting = Setting::create(['status_pendaftaran' => 1]);
                        } else {
                            $setting->update(['status_pendaftaran' => 1]);
                        }

                        Notification::make()
                            ->title('Pendaftaran Dibuka')
                            ->icon('heroicon-o-lock-open')
                            ->color('success')
                            ->send();
                    })
                    ->visible(fn() => !Setting::first()?->status_pendaftaran),
            ])
            ->recordClasses(fn(PendaftaranMagang $record) => match ($record->status) {
                'pending' => 'border-l-4 border-warning-500',
                'diterima' => 'border-l-4 border-success-500',
                'ditolak' => 'border-l-4 border-danger-500',
                default => null,
            })
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Grid::make(3)
                    ->schema([
                        Infolists\Components\Section::make('Informasi Pendaftar')
                            ->icon('heroicon-o-user')
                            ->collapsible()
                            ->description('Detail mahasiswa yang mendaftar magang')
                            ->schema([
                                Infolists\Components\TextEntry::make('user.name')
                                    ->label('Nama Lengkap')
                                    ->icon('heroicon-m-user')
                                    ->weight('bold')
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                                Infolists\Components\TextEntry::make('user.email')
                                    ->label('Email')
                                    ->icon('heroicon-m-envelope')
                                    ->copyable()
                                    ->url(fn($record) => "mailto:{$record->user->email}"),

                                Infolists\Components\TextEntry::make('asal_kampus')
                                    ->label('Asal Kampus')
                                    ->icon('heroicon-m-academic-cap'),

                                Infolists\Components\TextEntry::make('jurusan')
                                    ->label('Jurusan')
                                    ->icon('heroicon-m-book-open'),

                                Infolists\Components\Grid::make(2)
                                    ->schema([
                                        Infolists\Components\TextEntry::make('tanggal_mulai')
                                            ->label('Tanggal Mulai')
                                            ->icon('heroicon-m-calendar')
                                            ->date(),

                                        Infolists\Components\TextEntry::make('tanggal_selesai')
                                            ->label('Tanggal Selesai')
                                            ->icon('heroicon-m-calendar')
                                            ->date(),
                                    ]),

                                Infolists\Components\TextEntry::make('durasi_magang')
                                    ->label('Durasi Magang')
                                    ->icon('heroicon-m-clock')
                                    ->getStateUsing(function (PendaftaranMagang $record): string {
                                        if (!$record->tanggal_mulai || !$record->tanggal_selesai) {
                                            return '-';
                                        }

                                        $start = Carbon::parse($record->tanggal_mulai);
                                        $end = Carbon::parse($record->tanggal_selesai);
                                        $diffInDays = $end->diffInDays($start) + 1;
                                        $diffInWeeks = ceil($diffInDays / 7);
                                        $diffInMonths = ceil($diffInDays / 30);

                                        $result = "{$diffInDays} hari ";
                                        $result .= "({$diffInWeeks} minggu";

                                        if ($diffInMonths > 0) {
                                            $result .= " / {$diffInMonths} bulan";
                                        }

                                        $result .= ")";

                                        return $result;
                                    }),
                            ])
                            ->columnSpan(2),

                        Infolists\Components\Section::make('Status Pendaftaran')
                            ->icon('heroicon-o-check-circle')
                            ->collapsible()
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'diterima' => 'success',
                                        'ditolak' => 'danger',
                                        default => 'warning',
                                    })
                                    ->icon(fn(string $state): string => match ($state) {
                                        'diterima' => 'heroicon-m-check-circle',
                                        'ditolak' => 'heroicon-m-x-circle',
                                        default => 'heroicon-m-clock',
                                    })
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Tanggal Pendaftaran')
                                    ->icon('heroicon-m-calendar')
                                    ->dateTime('d M Y H:i'),

                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Terakhir Diperbarui')
                                    ->icon('heroicon-m-arrow-path')
                                    ->dateTime('d M Y H:i'),

                                Infolists\Components\TextEntry::make('alasan_penolakan')
                                    ->label('Alasan Penolakan')
                                    ->icon('heroicon-m-exclamation-circle')
                                    ->visible(fn($record) => $record->status === 'ditolak')
                                    ->color('danger')
                                    ->markdown()
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(1),
                    ]),

                Infolists\Components\Section::make('Dokumen Pendaftaran')
                    ->icon('heroicon-o-document')
                    ->collapsible()
                    ->collapsed(false)
                    ->schema([
                        Infolists\Components\TextEntry::make('surat_pengantar_info')
                            ->label('Surat Pengantar')
                            ->getStateUsing(function (PendaftaranMagang $record) {
                                if (!$record->surat_pengantar) {
                                    return new HtmlString('<span class="text-danger-500">Tidak ada file surat pengantar</span>');
                                }

                                $url = asset('storage/' . $record->surat_pengantar);

                                $html = "<div class='space-y-2'>";
                                $html .= "<div class='flex items-center gap-3'>";
                                $html .= "<span class='inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800'>PDF</span>";
                                $html .= "<span>Surat Pengantar Magang</span>";
                                $html .= "</div>";
                                $html .= "<div class='flex gap-2 mt-2'>";
                                $html .= "<a href='{$url}' target='_blank' class='inline-flex items-center justify-center gap-1 px-4 py-2 bg-primary-500 text-white rounded-md text-xs hover:bg-primary-600 transition-colors'>";
                                $html .= "Lihat Dokumen";
                                $html .= "</a>";
                                $html .= "</div>";
                                $html .= "</div>";

                                return new HtmlString($html);
                            }),

                        Infolists\Components\TextEntry::make('cv_info')
                            ->label('CV')
                            ->getStateUsing(function (PendaftaranMagang $record) {
                                if (!$record->cv) {
                                    return new HtmlString('<span class="text-danger-500">Tidak ada file CV</span>');
                                }

                                $url = asset('storage/' . $record->cv);

                                $html = "<div class='space-y-2'>";
                                $html .= "<div class='flex items-center gap-3'>";
                                $html .= "<span class='inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800'>PDF</span>";
                                $html .= "<span>CV</span>";
                                $html .= "</div>";
                                $html .= "<div class='flex gap-2 mt-2'>";
                                $html .= "<a href='{$url}' target='_blank' class='inline-flex items-center justify-center gap-1 px-4 py-2 bg-primary-500 text-white rounded-md text-xs hover:bg-primary-600 transition-colors'>";
                                $html .= "Lihat CV";
                                $html .= "</a>";
                                $html .= "</div>";
                                $html .= "</div>";

                                return new HtmlString($html);
                            }),

                        Infolists\Components\TextEntry::make('transkrip_nilai_info')
                            ->label('Transkrip Nilai')
                            ->getStateUsing(function (PendaftaranMagang $record) {
                                if (!$record->transkrip_nilai) {
                                    return new HtmlString('<span class="text-danger-500">Tidak ada file transkrip nilai</span>');
                                }

                                $url = asset('storage/' . $record->transkrip_nilai);

                                $html = "<div class='space-y-2'>";
                                $html .= "<div class='flex items-center gap-3'>";
                                $html .= "<span class='inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800'>PDF</span>";
                                $html .= "<span>Transkrip Nilai</span>";
                                $html .= "</div>";
                                $html .= "<div class='flex gap-2 mt-2'>";
                                $html .= "<a href='{$url}' target='_blank' class='inline-flex items-center justify-center gap-1 px-4 py-2 bg-primary-500 text-white rounded-md text-xs hover:bg-primary-600 transition-colors'>";
                                $html .= "Lihat Transkrip";
                                $html .= "</a>";
                                $html .= "</div>";
                                $html .= "</div>";

                                return new HtmlString($html);
                            }),
                    ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('user');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPendaftaranMagangs::route('/'),
            'edit' => Pages\EditPendaftaranMagang::route('/{record}/edit'),
            'view' => Pages\ViewPendaftaranMagang::route('/{record}'),
        ];
    }
}