<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelasResource\Pages;
use App\Filament\Resources\KelasResource\RelationManagers;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Senarai Kelas';
    protected static ?string $navigationGroup = 'Pelajar';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = 'Kelas';
    protected static ?string $pluralModelLabel = 'Kelas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Kelas')
                    ->placeholder('Contoh: Kelas Bahasa Melayu')
                    ->required()
                    ->maxLength(255)
                    ->live(),
                Forms\Components\Select::make('tingkatan')
                    ->label('Tingkatan/Darjah')
                    ->options([
                        'Tahun 3' => 'Tahun 3',
                        'Tahun 4' => 'Tahun 4',
                        'Tahun 5' => 'Tahun 5',
                        'Tahun 6' => 'Tahun 6',
                        'Tingkatan 1' => 'Tingkatan 1',
                        'Tingkatan 2' => 'Tingkatan 2',
                        'Tingkatan 3' => 'Tingkatan 3',
                        'Tingkatan 4' => 'Tingkatan 4',
                        'Tingkatan 5' => 'Tingkatan 5',
                    ])
                    ->hidden(fn (Forms\Get $get) => str_contains(strtolower($get('nama')), 'membaca'))
                    ->required(fn (Forms\Get $get) => !str_contains(strtolower($get('nama')), 'membaca'))
                    ->live(),
                Forms\Components\TextInput::make('harga_pendaftaran')
                    ->numeric()
                    ->prefix('RM')
                    ->required(),
                Forms\Components\TextInput::make('yuran_bulanan')
                    ->numeric()
                    ->prefix('RM')
                    ->required(),
                Forms\Components\Select::make('guru_id')
                    ->label('Guru Pengajar')
                    ->relationship('guru', 'nama', function (Builder $query, Forms\Get $get) {
                        $tingkatan = $get('tingkatan');
                        $nama = $get('nama');
                        
                        // Jika kelas membaca, cari guru subjek Kelas Membaca
                        if (str_contains(strtolower($nama), 'membaca')) {
                            return $query->where('subjek', 'Kelas Membaca');
                        }
                        
                        // Jika ada tingkatan dipilih, tapis guru mengikut tingkatan
                        if ($tingkatan) {
                            return $query->where('tingkatan', $tingkatan);
                        }
                        
                        return $query;
                    })
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama} ({$record->subjek}" . ($record->tingkatan ? " - {$record->tingkatan}" : "") . ")")
                    ->helperText('Guru yang dipaparkan adalah berdasarkan Tingkatan yang dipilih.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('tingkatan')
                //     ->label('Tingkatan/Darjah')
                //     ->placeholder('N/A')
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('guru.nama')
                //     ->label('Guru Pengajar')
                //     ->description(fn (Kelas $record): string => $record->guru ? "{$record->guru->subjek}" : 'Tiada guru set')
                //     ->sortable(),
                Tables\Columns\TextColumn::make('harga_pendaftaran')
                    ->money('MYR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('yuran_bulanan')
                    ->money('MYR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pelajars_count')
                    ->label('Jumlah Pelajar')
                    ->counts('pelajars')
                    ->badge()
                    ->color('success'),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            RelationManagers\PelajarsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKelas::route('/'),
            'create' => Pages\CreateKelas::route('/create'),
            'edit' => Pages\EditKelas::route('/{record}/edit'),
        ];
    }
}
