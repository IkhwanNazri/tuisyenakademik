<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamQuestionResource\Pages;
use App\Filament\Resources\ExamQuestionResource\RelationManagers;
use App\Models\ExamQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExamQuestionResource extends Resource
{
    protected static ?string $model = ExamQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
     protected static ?string $navigationGroup = 'Ujian';
     protected static ?string $navigationLabel = 'Buat Soalan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                ->schema([
                    Forms\Components\Section::make('Informasi Ujian')
                        ->schema([
                            Forms\Components\TextInput::make('judul')
                                ->label('Judul Ujian/Latihan')
                                ->required(),
                            Forms\Components\Select::make('subjek')
                                ->label('Subjek')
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
                            Forms\Components\Textarea::make('deskripsi'),
                        ])->columnSpan(2),

                    Forms\Components\Section::make('Pengaturan')
                        ->schema([
                            Forms\Components\TextInput::make('durasi_menit')
                                ->label('Durasi (menit)')
                                ->numeric()->required(),
                            Forms\Components\TextInput::make('passing_grade')
                                ->numeric()->suffix('%')->default(70),
                            Forms\Components\Toggle::make('is_aktif')->label('Status Aktif'),
                        ])->columnSpan(1),
                ]),
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->searchable()->sortable(),
                TextColumn::make('subjek')->badge()->color('info')->sortable(),
                TextColumn::make('tingkatan')->placeholder('N/A')->sortable(),
                TextColumn::make('durasi_menit')
                    ->label('Durasi')
                    ->suffix(' min'),
                TextColumn::make('passing_grade')
                    ->suffix('%'),
                IconColumn::make('is_aktif')
                    ->label('Status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subjek')
                    ->options([
                        'Kelas Membaca' => 'Kelas Membaca',
                        'Bahasa Melayu' => 'Bahasa Melayu',
                        'Bahasa Inggeris' => 'Bahasa Inggeris',
                        'Sains' => 'Sains',
                        'Matematik' => 'Matematik',
                    ]),
                Tables\Filters\SelectFilter::make('tingkatan')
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
                    ]),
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
             RelationManagers\QuestionsRelationManager::class,
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamQuestions::route('/'),
            'create' => Pages\CreateExamQuestion::route('/create'),
            'edit' => Pages\EditExamQuestion::route('/{record}/edit'),
        ];
    }

}
