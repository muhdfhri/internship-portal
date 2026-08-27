<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\PendaftaranMagang;
use App\Models\PengajuanMagang;
use App\Mail\OtpMail;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Support\Collection;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Pengguna';
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        $unverifiedCount = static::getModel()::where('is_verified', false)->count();
        if ($unverifiedCount > 0) {
            return (string) $unverifiedCount;
        }

        $totalCount = static::getModel()::count();
        return $totalCount > 0 ? (string) $totalCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $unverifiedCount = static::getModel()::where('is_verified', false)->count();
        return $unverifiedCount > 0 ? 'warning' : 'info';
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Akun')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignorable: fn ($record) => $record),
                        
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => !empty($state) ? bcrypt($state) : null)
                            ->required(fn ($record) => !$record)
                            ->dehydrated(fn ($state) => filled($state))
                            ->helperText(fn ($record) => $record ? 'Kosongkan jika tidak ingin mengubah password saat ini.' : 'Password wajib diisi untuk akun baru.')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Status & Hak Akses')
                    ->icon('heroicon-o-shield-check')
                    ->schema([
                        Toggle::make('is_verified')
                            ->label('Terverifikasi')
                            ->helperText('Status verifikasi akun pengguna')
                            ->default(false),
                        
                        Select::make('role')
                            ->label('Role Akses')
                            ->options([
                                'admin' => 'Admin (Pengelola)',
                                'user' => 'User (Mahasiswa)',
                            ])
                            ->default('user')
                            ->disabled(fn ($record) => $record && $record->id === auth()->id())
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pemohon')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope'),
                
                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn ($state) => $state === 'admin' ? 'danger' : 'info')
                    ->icon(fn ($state) => $state === 'admin' ? 'heroicon-m-shield-check' : 'heroicon-m-academic-cap')
                    ->formatStateUsing(fn ($state) => strtoupper($state)),

                IconColumn::make('is_verified')
                    ->label('Terverifikasi')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignCenter(),
                
                TextColumn::make('aktivitas_magang')
                    ->label('Aktivitas Magang')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        $p = PendaftaranMagang::where('user_id', $record->id)->count();
                        $m = PengajuanMagang::where('user_id', $record->id)->count();
                        if ($p == 0 && $m == 0) return 'Belum Mendaftar';
                        
                        $items = [];
                        if ($p > 0) $items[] = "{$p} Program";
                        if ($m > 0) $items[] = "{$m} Mandiri";
                        return implode(' | ', $items);
                    })
                    ->color(fn ($state) => $state === 'Belum Mendaftar' ? 'gray' : 'primary')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('is_verified')
                    ->label('Terverifikasi')
                    ->query(fn (Builder $query) => $query->where('is_verified', true)),
                
                Filter::make('not_verified')
                    ->label('Belum Terverifikasi')
                    ->query(fn (Builder $query) => $query->where('is_verified', false)),
                
                SelectFilter::make('role')
                    ->label('Role')
                    ->options([
                        'admin' => 'Admin',
                        'user' => 'User',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    ViewAction::make()->label('Lihat Detail')->icon('heroicon-o-eye')->color('info'),
                    EditAction::make()->label('Edit Pengguna')->icon('heroicon-o-pencil-square'),
                    
                    Tables\Actions\Action::make('resend_otp')
                        ->label('Kirim Ulang OTP')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Kirim Ulang Kode OTP')
                        ->modalDescription('Generate kode OTP 6-digit baru dan kirimkan langsung ke email pengguna.')
                        ->modalSubmitActionLabel('Ya, Kirim OTP')
                        ->action(function ($record) {
                            $otp = sprintf('%06d', mt_rand(1, 999999));
                            $record->update([
                                'otp_code' => $otp,
                                'otp_expires_at' => now()->addMinutes(15),
                            ]);
                            try {
                                Mail::to($record->email)->send(new OtpMail($otp, $record->email, $record->name));
                                Notification::make()
                                    ->title('OTP Berhasil Dikirim')
                                    ->body("Kode OTP baru ({$otp}) telah dikirimkan ke {$record->email}")
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Gagal Mengirim Email OTP')
                                    ->body('Terjadi kesalahan: ' . $e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Tables\Actions\Action::make('toggle_verify')
                        ->label(fn ($record) => $record->is_verified ? 'Batalkan Verifikasi' : 'Verifikasi Akun')
                        ->icon(fn ($record) => $record->is_verified ? 'heroicon-o-x-circle' : 'heroicon-o-check-badge')
                        ->color(fn ($record) => $record->is_verified ? 'gray' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(fn ($record) => $record->is_verified ? 'Batalkan Verifikasi Akun?' : 'Verifikasi Akun Pengguna?')
                        ->action(function ($record) {
                            $newStatus = !$record->is_verified;
                            $record->update(['is_verified' => $newStatus]);
                            Notification::make()
                                ->title($newStatus ? 'Akun Berhasil Diverifikasi' : 'Verifikasi Akun Dibatalkan')
                                ->success()
                                ->send();
                        }),

                    DeleteAction::make()
                        ->label('Hapus Akun')
                        ->icon('heroicon-o-trash')
                        ->hidden(fn ($record) => $record->id === auth()->id()),
                ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->color('gray')
                ->tooltip('Menu Aksi')
                ->iconButton()
            ])
            ->actionsColumnLabel('Aksi')
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    BulkAction::make('verify_bulk')
                        ->label('Verifikasi Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            foreach ($records as $record) {
                                if (!$record->is_verified) {
                                    $record->update(['is_verified' => true]);
                                }
                            }
                        }),
                ]),
            ]);
    }
    
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Akun Pengguna')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('Nama Lengkap')
                            ->weight('bold'),
                        
                        Infolists\Components\TextEntry::make('email')
                            ->label('Alamat Email'),
                        
                        Infolists\Components\IconEntry::make('is_verified')
                            ->label('Status Terverifikasi')
                            ->boolean(),
                        
                        Infolists\Components\TextEntry::make('role')
                            ->label('Role Akses')
                            ->badge()
                            ->color(fn ($state) => $state === 'admin' ? 'danger' : 'info')
                            ->formatStateUsing(fn ($state) => strtoupper($state)),
                    ])
                    ->columns(2),
                
                Infolists\Components\Section::make('Status Kode OTP')
                    ->icon('heroicon-o-key')
                    ->schema([
                        Infolists\Components\TextEntry::make('otp_code')
                            ->label('Kode OTP Terakhir')
                            ->placeholder('Tidak ada OTP aktif')
                            ->badge()
                            ->color('warning'),
                        
                        Infolists\Components\TextEntry::make('otp_expires_at')
                            ->label('Masa Berlaku OTP')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
                
                Infolists\Components\Section::make('Metadata Waktu')
                    ->icon('heroicon-o-clock')
                    ->collapsed()
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Mendaftar Akun')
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
            'view' => Pages\ViewUser::route('/{record}'),
        ];
    }
}