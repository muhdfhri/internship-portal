<?php

namespace App\Filament\Admin\Resources\PengajuanMagangResource\RelationManagers;

use App\Models\AnggotaMagang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AnggotaRelationManager extends RelationManager
{
    protected static string $relationship = 'anggota';
    protected static ?string $recordTitleAttribute = 'nama_anggota';
    protected static ?string $title = 'Anggota Kelompok';
    protected static ?string $label = 'Anggota';
    protected static ?string $pluralLabel = 'Anggota';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_anggota')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nim_anggota')
                    ->label('NIM / NIS')
                    ->maxLength(255),
                Forms\Components\TextInput::make('jurusan_anggota')
                    ->label('Jurusan')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email_anggota')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),
                Forms\Components\TextInput::make('no_hp_anggota')
                    ->label('No. HP')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\TextInput::make('urutan')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
            ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_anggota')
            ->columns([
                Tables\Columns\TextColumn::make('nama_anggota')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nim_anggota')
                    ->label('NIM / NIS')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jurusan_anggota')
                    ->label('Jurusan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email_anggota')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_hp_anggota')
                    ->label('No. HP'),
                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('urutan', 'asc')
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}