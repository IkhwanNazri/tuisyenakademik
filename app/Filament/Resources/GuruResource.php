<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuruResource\Pages;
use App\Filament\Resources\GuruResource\RelationManagers;
use App\Models\Guru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Senarai Guru';
    protected static ?string $navigationGroup = 'Sistem';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Peribadi Guru')
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('no_tel')
                            ->tel()
                            ->maxLength(20),
                        Forms\Components\Select::make('subjek')
                            ->label('Subjek Kepakaran')
                            ->options([
                                'Kelas Membaca' => 'Kelas Membaca',
                                'Bahasa Melayu' => 'Bahasa Melayu',
                                'Bahasa Inggeris' => 'Bahasa Inggeris',
                                'Sains' => 'Sains',
                                'Matematik' => 'Matematik',
                            ])
                            ->required()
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
                            ->hidden(fn (Forms\Get $get) => $get('subjek') === 'Kelas Membaca')
                            ->required(fn (Forms\Get $get) => $get('subjek') !== 'Kelas Membaca'),
                        Forms\Components\Textarea::make('alamat')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Akaun Login Guru')
                    ->description('Email dan password ini digunakan oleh guru untuk login ke Portal Guru.')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->label('Email Login')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique('users', 'email', fn ($record) => $record?->user)
                            ->afterStateHydrated(fn ($component, $record) => $component->state($record?->user?->email)),
                        Forms\Components\TextInput::make('password')
                            ->label('Password Baru')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->helperText('Kosongkan jika tidak mahu tukar password (semasa edit).'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email Login')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_tel')
                    ->label('No. Telefon'),
                Tables\Columns\TextColumn::make('subjek')
                    ->label('Subjek'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function (array $data, Guru $record): array {
                        // Update akaun user berkaitan
                        $updateData = [
                            'name' => $data['nama'],
                            'email' => $data['email'],
                        ];
                        
                        if (filled($data['password'])) {
                            $updateData['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
                        }

                        $record->user?->update($updateData);
                        $data['emel'] = $data['email'];

                        return $data;
                    }),
                Tables\Actions\DeleteAction::make()
                    ->after(fn (Guru $record) => $record->user?->delete()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageGurus::route('/'),
        ];
    }
}
